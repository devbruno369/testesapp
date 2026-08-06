<?php
/**
 * Endpoints AJAX do portal do paciente e do painel médico.
 *
 * @package OrtoColunaCare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Handlers de admin-ajax.
 */
class OCC_Ajax {

	/**
	 * Registra os endpoints.
	 */
	public static function init() {
		// Portal do paciente (visitante não logado).
		$public = array(
			'occ_identificar'      => 'identificar',
			'occ_cadastrar'        => 'cadastrar',
			'occ_salvar_avaliacao' => 'salvar_avaliacao',
			'occ_sessao'           => 'sessao',
			'occ_logout'           => 'logout',
		);

		foreach ( $public as $action => $method ) {
			add_action( 'wp_ajax_' . $action, array( __CLASS__, $method ) );
			add_action( 'wp_ajax_nopriv_' . $action, array( __CLASS__, $method ) );
		}

		// Painel médico (exige usuário logado com permissão).
		$private = array(
			'occ_listar_pacientes'        => 'listar_pacientes',
			'occ_detalhes_paciente'       => 'detalhes_paciente',
			'occ_relatorio_geral'         => 'relatorio_geral',
			'occ_excluir_paciente'        => 'excluir_paciente',
			'occ_medico_salvar_avaliacao' => 'medico_salvar_avaliacao',
			'occ_buscar_paciente_cpf'     => 'buscar_paciente_cpf',
		);

		foreach ( $private as $action => $method ) {
			add_action( 'wp_ajax_' . $action, array( __CLASS__, $method ) );
		}
	}

	/* --------------------------------------------------------------------- */
	/* Portal do paciente                                                    */
	/* --------------------------------------------------------------------- */

	/**
	 * Valida o nonce público do portal.
	 */
	private static function check_portal_nonce() {
		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';

		if ( ! wp_verify_nonce( $nonce, 'occ_portal' ) ) {
			wp_send_json_error(
				array( 'message' => __( 'Sessão expirada. Atualize a página e tente novamente.', 'ortocoluna-care' ) ),
				403
			);
		}
	}

	/**
	 * Recupera e valida a sessão do paciente a partir do token enviado.
	 *
	 * @return array Array com 'token' e 'patient'.
	 */
	private static function require_patient_session() {
		$token      = isset( $_POST['token'] ) ? sanitize_text_field( wp_unslash( $_POST['token'] ) ) : '';
		$patient_id = OCC_Session::resolve( $token );

		if ( ! $patient_id ) {
			wp_send_json_error(
				array(
					'message' => __( 'Sua sessão expirou. Informe o CPF novamente.', 'ortocoluna-care' ),
					'expirou' => true,
				),
				401
			);
		}

		$patient = OCC_Patients::get( $patient_id );

		if ( ! $patient ) {
			OCC_Session::destroy( $token );
			wp_send_json_error(
				array(
					'message' => __( 'Cadastro não encontrado.', 'ortocoluna-care' ),
					'expirou' => true,
				),
				404
			);
		}

		OCC_Session::refresh( $token, $patient_id );

		return array(
			'token'   => $token,
			'patient' => $patient,
		);
	}

	/**
	 * Etapa 1: identificação pelo CPF.
	 */
	public static function identificar() {
		self::check_portal_nonce();

		if ( OCC_Session::is_rate_limited() ) {
			wp_send_json_error(
				array(
					'message' => sprintf(
						/* translators: %d: minutos de bloqueio. */
						__( 'Muitas tentativas seguidas. Aguarde %d minutos antes de tentar de novo.', 'ortocoluna-care' ),
						OCC_Session::lockout_minutes()
					),
				),
				429
			);
		}

		$cpf_raw = isset( $_POST['cpf'] ) ? sanitize_text_field( wp_unslash( $_POST['cpf'] ) ) : '';
		$cpf     = OCC_Helpers::only_digits( $cpf_raw );

		if ( ! OCC_Helpers::is_valid_cpf( $cpf ) ) {
			OCC_Session::register_attempt();
			wp_send_json_error( array( 'message' => __( 'CPF inválido. Confira os números digitados.', 'ortocoluna-care' ) ), 400 );
		}

		$patient = OCC_Patients::get_by_cpf( $cpf );

		if ( ! $patient ) {
			// Não é uma falha de autenticação: o CPF ainda não tem cadastro.
			wp_send_json_success(
				array(
					'cadastrado' => false,
					'cpf'        => OCC_Helpers::format_cpf( $cpf ),
				)
			);
		}

		// Segundo fator opcional: data de nascimento.
		if ( OCC_Settings::get( 'exigir_nascimento' ) && ! empty( $patient['data_nascimento'] ) ) {
			$nascimento = isset( $_POST['nascimento'] ) ? sanitize_text_field( wp_unslash( $_POST['nascimento'] ) ) : '';

			if ( $nascimento !== $patient['data_nascimento'] ) {
				OCC_Session::register_attempt();
				wp_send_json_error(
					array( 'message' => __( 'CPF e data de nascimento não conferem.', 'ortocoluna-care' ) ),
					401
				);
			}
		}

		OCC_Session::clear_attempts();
		$token = OCC_Session::create( $patient['id'] );

		wp_send_json_success(
			array_merge(
				array(
					'cadastrado' => true,
					'token'      => $token,
				),
				self::portal_payload( $patient )
			)
		);
	}

	/**
	 * Etapa 1.1: cadastro inicial (feito uma única vez).
	 */
	public static function cadastrar() {
		self::check_portal_nonce();

		if ( OCC_Session::is_rate_limited() ) {
			wp_send_json_error(
				array( 'message' => __( 'Muitas tentativas seguidas. Aguarde alguns minutos.', 'ortocoluna-care' ) ),
				429
			);
		}

		$fields = array(
			'cpf'               => '',
			'nome'              => '',
			'idade'             => '',
			'data_nascimento'   => '',
			'sexo'              => '',
			'telefone'          => '',
			'email'             => '',
			'diagnostico'       => '',
			'procedimento'      => '',
			'data_procedimento' => '',
		);

		foreach ( $fields as $key => $default ) {
			// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado acima.
			$fields[ $key ] = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : $default;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado acima.
		$fields['diagnostico']   = isset( $_POST['diagnostico'] ) ? sanitize_textarea_field( wp_unslash( $_POST['diagnostico'] ) ) : '';
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado acima.
		$fields['consentimento'] = ! empty( $_POST['consentimento'] ) ? 1 : 0;

		$patient_id = OCC_Patients::create( $fields );

		if ( is_wp_error( $patient_id ) ) {
			OCC_Session::register_attempt();
			wp_send_json_error( array( 'message' => $patient_id->get_error_message() ), 400 );
		}

		OCC_Session::clear_attempts();

		$patient = OCC_Patients::get( $patient_id );
		$token   = OCC_Session::create( $patient_id );

		wp_send_json_success(
			array_merge(
				array(
					'cadastrado' => true,
					'token'      => $token,
				),
				self::portal_payload( $patient )
			)
		);
	}

	/**
	 * Etapa 2: gravação de uma nova avaliação.
	 */
	public static function salvar_avaliacao() {
		self::check_portal_nonce();

		$session = self::require_patient_session();
		$patient = $session['patient'];

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado acima.
		$periodo = isset( $_POST['periodo'] ) ? sanitize_key( wp_unslash( $_POST['periodo'] ) ) : '';
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado acima.
		$data = isset( $_POST['data'] ) ? sanitize_text_field( wp_unslash( $_POST['data'] ) ) : '';

		$evaluation_id = OCC_Evaluations::create(
			$patient['id'],
			array(
				'periodo'   => $periodo,
				'data'      => $data,
				'respostas' => self::collect_answers(),
				'origem'    => 'paciente',
			)
		);

		if ( is_wp_error( $evaluation_id ) ) {
			wp_send_json_error( array( 'message' => $evaluation_id->get_error_message() ), 400 );
		}

		wp_send_json_success(
			array_merge(
				array( 'message' => __( 'Sua avaliação foi registrada com sucesso!', 'ortocoluna-care' ) ),
				self::portal_payload( $patient )
			)
		);
	}

	/**
	 * Restaura a sessão do paciente após um recarregamento da página.
	 */
	public static function sessao() {
		self::check_portal_nonce();

		$session = self::require_patient_session();

		wp_send_json_success( self::portal_payload( $session['patient'] ) );
	}

	/**
	 * Encerra a sessão do paciente.
	 */
	public static function logout() {
		self::check_portal_nonce();

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado acima.
		$token = isset( $_POST['token'] ) ? sanitize_text_field( wp_unslash( $_POST['token'] ) ) : '';
		OCC_Session::destroy( $token );

		wp_send_json_success( array( 'message' => __( 'Sessão encerrada.', 'ortocoluna-care' ) ) );
	}

	/**
	 * Lê e sanitiza o array de respostas enviado pelo formulário.
	 *
	 * @return array
	 */
	private static function collect_answers() {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado pelo chamador.
		if ( ! isset( $_POST['respostas'] ) || ! is_array( $_POST['respostas'] ) ) {
			return array();
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$raw   = wp_unslash( $_POST['respostas'] );
		$clean = array();

		foreach ( (array) $raw as $key => $value ) {
			$key = sanitize_key( $key );

			if ( is_array( $value ) ) {
				$clean[ $key ] = array_map( 'sanitize_text_field', $value );
			} else {
				$clean[ $key ] = sanitize_textarea_field( $value );
			}
		}

		return $clean;
	}

	/**
	 * Dados que o portal precisa após cada operação bem-sucedida.
	 *
	 * @param array $patient Paciente normalizado.
	 * @return array
	 */
	private static function portal_payload( $patient ) {
		$evaluations = OCC_Evaluations::get_by_patient( $patient['id'] );
		$registros   = array();

		// Mais recentes primeiro, como no layout.
		foreach ( array_reverse( $evaluations ) as $evaluation ) {
			$registros[] = array(
				'data'    => $evaluation['data_br'],
				'periodo' => $evaluation['periodo_label'],
				'dor'     => $evaluation['dor'],
				'resumo'  => isset( $evaluation['resumo'] ) ? $evaluation['resumo'] : '',
			);
		}

		return array(
			'paciente'  => array(
				'nome'         => $patient['nome'],
				'procedimento' => $patient['procedimento'],
			),
			'periodos'  => OCC_Evaluations::get_available_periods( $patient['id'] ),
			'registros' => $registros,
			'hoje'      => current_time( 'Y-m-d' ),
		);
	}

	/* --------------------------------------------------------------------- */
	/* Painel médico                                                         */
	/* --------------------------------------------------------------------- */

	/**
	 * Valida nonce e permissão do painel médico.
	 */
	private static function check_painel_access() {
		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';

		if ( ! wp_verify_nonce( $nonce, 'occ_painel' ) ) {
			wp_send_json_error( array( 'message' => __( 'Sessão expirada. Atualize a página.', 'ortocoluna-care' ) ), 403 );
		}

		if ( ! OCC_Helpers::current_user_can_view_reports() ) {
			wp_send_json_error( array( 'message' => __( 'Você não tem permissão para ver estes dados.', 'ortocoluna-care' ) ), 403 );
		}
	}

	/**
	 * Lista paginada de pacientes.
	 */
	public static function listar_pacientes() {
		self::check_painel_access();

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado acima.
		$busca = isset( $_POST['busca'] ) ? sanitize_text_field( wp_unslash( $_POST['busca'] ) ) : '';
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado acima.
		$pagina = isset( $_POST['pagina'] ) ? (int) $_POST['pagina'] : 1;
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado acima.
		$por_pagina = isset( $_POST['por_pagina'] ) ? (int) $_POST['por_pagina'] : 10;

		$result = OCC_Patients::query(
			array(
				'busca'      => $busca,
				'pagina'     => $pagina,
				'por_pagina' => $por_pagina,
			)
		);

		$itens = array();

		foreach ( $result['itens'] as $patient ) {
			$itens[] = array(
				'id'           => $patient['id'],
				'nome'         => $patient['nome'],
				'cpf'          => $patient['cpf_mascarado'],
				'idade'        => $patient['idade'],
				'diagnostico'  => $patient['diagnostico'],
				'procedimento' => $patient['procedimento'],
			);
		}

		wp_send_json_success(
			array(
				'itens'      => $itens,
				'total'      => $result['total'],
				'paginas'    => $result['paginas'],
				'pagina'     => $result['pagina'],
				'podeExcluir' => OCC_Helpers::current_user_can_manage(),
			)
		);
	}

	/**
	 * Prontuário completo de um paciente.
	 */
	public static function detalhes_paciente() {
		self::check_painel_access();

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado acima.
		$id      = isset( $_POST['id'] ) ? (int) $_POST['id'] : 0;
		$patient = OCC_Patients::get( $id );

		if ( ! $patient ) {
			wp_send_json_error( array( 'message' => __( 'Paciente não encontrado.', 'ortocoluna-care' ) ), 404 );
		}

		$evaluations = OCC_Evaluations::get_by_patient( $patient['id'] );
		$serie       = OCC_Evaluations::build_pain_series( $evaluations );

		$historico = array();

		foreach ( $evaluations as $evaluation ) {
			$historico[] = array(
				'data'      => $evaluation['data_br'],
				'periodo'   => $evaluation['periodo_label'],
				'dor'       => $evaluation['dor'],
				'macnab'    => $evaluation['macnab'],
				'score'     => $evaluation['score_total'],
				'origem'    => $evaluation['origem'],
				'respostas' => isset( $evaluation['resumo'] ) ? $evaluation['resumo'] : '',
			);
		}

		wp_send_json_success(
			array(
				'paciente'  => array(
					'id'                => $patient['id'],
					'nome'              => $patient['nome'],
					'cpf'               => $patient['cpf_mascarado'],
					'idade'             => $patient['idade'],
					'sexo'              => $patient['sexo'],
					'telefone'          => $patient['telefone'],
					'diagnostico'       => $patient['diagnostico'],
					'procedimento'      => $patient['procedimento'],
					'data_procedimento' => OCC_Helpers::date_br( $patient['data_procedimento'] ),
				),
				'desfecho'  => OCC_Reports::latest_outcome( $evaluations ),
				'serie'     => $serie,
				'historico' => $historico,
			)
		);
	}

	/**
	 * Relatório global com KPIs e séries dos gráficos.
	 */
	public static function relatorio_geral() {
		self::check_painel_access();

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado acima.
		$mes = isset( $_POST['mes'] ) ? sanitize_text_field( wp_unslash( $_POST['mes'] ) ) : 'todos';
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado acima.
		$ano = isset( $_POST['ano'] ) ? sanitize_text_field( wp_unslash( $_POST['ano'] ) ) : 'todos';

		wp_send_json_success(
			OCC_Reports::build(
				array(
					'mes' => $mes,
					'ano' => $ano,
				)
			)
		);
	}

	/**
	 * Exclusão definitiva de um paciente.
	 */
	public static function excluir_paciente() {
		self::check_painel_access();

		if ( ! OCC_Helpers::current_user_can_manage() ) {
			wp_send_json_error( array( 'message' => __( 'Você não tem permissão para excluir pacientes.', 'ortocoluna-care' ) ), 403 );
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado acima.
		$id = isset( $_POST['id'] ) ? (int) $_POST['id'] : 0;

		if ( ! OCC_Patients::get( $id ) ) {
			wp_send_json_error( array( 'message' => __( 'Paciente não encontrado.', 'ortocoluna-care' ) ), 404 );
		}

		OCC_Patients::delete( $id );

		wp_send_json_success( array( 'message' => __( 'Paciente excluído.', 'ortocoluna-care' ) ) );
	}

	/**
	 * Busca um paciente pelo CPF no formulário do médico.
	 */
	public static function buscar_paciente_cpf() {
		self::check_painel_access();

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado acima.
		$cpf = isset( $_POST['cpf'] ) ? sanitize_text_field( wp_unslash( $_POST['cpf'] ) ) : '';

		if ( ! OCC_Helpers::is_valid_cpf( $cpf ) ) {
			wp_send_json_error( array( 'message' => __( 'CPF inválido.', 'ortocoluna-care' ) ), 400 );
		}

		$patient = OCC_Patients::get_by_cpf( $cpf );

		if ( ! $patient ) {
			wp_send_json_success( array( 'encontrado' => false ) );
		}

		wp_send_json_success(
			array(
				'encontrado' => true,
				'paciente'   => array(
					'id'           => $patient['id'],
					'nome'         => $patient['nome'],
					'idade'        => $patient['idade'],
					'sexo'         => $patient['sexo'],
					'telefone'     => $patient['telefone'],
					'diagnostico'  => $patient['diagnostico'],
					'procedimento' => $patient['procedimento'],
				),
				'periodos'   => OCC_Evaluations::get_available_periods( $patient['id'] ),
			)
		);
	}

	/**
	 * Gravação de avaliação feita pelo médico/equipe.
	 */
	public static function medico_salvar_avaliacao() {
		self::check_painel_access();

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado acima.
		$cpf = isset( $_POST['cpf'] ) ? sanitize_text_field( wp_unslash( $_POST['cpf'] ) ) : '';

		if ( ! OCC_Helpers::is_valid_cpf( $cpf ) ) {
			wp_send_json_error( array( 'message' => __( 'Informe um CPF válido para vincular a avaliação.', 'ortocoluna-care' ) ), 400 );
		}

		$patient = OCC_Patients::get_by_cpf( $cpf );

		if ( ! $patient ) {
			$fields = array(
				'cpf'           => $cpf,
				'consentimento' => 1,
			);

			foreach ( array( 'nome', 'idade', 'sexo', 'telefone', 'procedimento', 'data_procedimento', 'data_nascimento' ) as $key ) {
				// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado acima.
				$fields[ $key ] = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
			}

			// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado acima.
			$fields['diagnostico'] = isset( $_POST['diagnostico'] ) ? sanitize_textarea_field( wp_unslash( $_POST['diagnostico'] ) ) : '';

			$patient_id = OCC_Patients::create( $fields );

			if ( is_wp_error( $patient_id ) ) {
				wp_send_json_error( array( 'message' => $patient_id->get_error_message() ), 400 );
			}

			$patient = OCC_Patients::get( $patient_id );
		} else {
			// Atualiza dados clínicos que o médico tenha corrigido no formulário.
			$update = array();

			foreach ( array( 'nome', 'idade', 'sexo', 'telefone', 'procedimento', 'data_procedimento' ) as $key ) {
				// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado acima.
				if ( isset( $_POST[ $key ] ) && '' !== trim( (string) wp_unslash( $_POST[ $key ] ) ) ) {
					// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado acima.
					$update[ $key ] = sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
				}
			}

			// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado acima.
			if ( isset( $_POST['diagnostico'] ) && '' !== trim( (string) wp_unslash( $_POST['diagnostico'] ) ) ) {
				// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado acima.
				$update['diagnostico'] = sanitize_textarea_field( wp_unslash( $_POST['diagnostico'] ) );
			}

			if ( ! empty( $update ) ) {
				OCC_Patients::update( $patient['id'], $update );
			}
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado acima.
		$periodo = isset( $_POST['periodo'] ) ? sanitize_key( wp_unslash( $_POST['periodo'] ) ) : '';
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce validado acima.
		$data = isset( $_POST['data'] ) ? sanitize_text_field( wp_unslash( $_POST['data'] ) ) : '';

		$evaluation_id = OCC_Evaluations::create(
			$patient['id'],
			array(
				'periodo'   => $periodo,
				'data'      => $data,
				'respostas' => self::collect_answers(),
				'origem'    => 'medico',
			)
		);

		if ( is_wp_error( $evaluation_id ) ) {
			wp_send_json_error( array( 'message' => $evaluation_id->get_error_message() ), 400 );
		}

		wp_send_json_success(
			array(
				'message'  => __( 'Avaliação registrada com sucesso.', 'ortocoluna-care' ),
				'paciente' => $patient['nome'],
				'periodos' => OCC_Evaluations::get_available_periods( $patient['id'] ),
			)
		);
	}
}
