<?php
/**
 * Área administrativa: perguntas, períodos, procedimentos e configurações.
 *
 * @package OrtoColunaCare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Menus e ações do wp-admin.
 */
class OCC_Admin {

	const SLUG_PACIENTES = 'occ-pacientes';
	const SLUG_PERGUNTAS = 'occ-perguntas';
	const SLUG_CONFIG    = 'occ-configuracoes';

	/**
	 * Registra os hooks do admin.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'register_menu' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );

		add_action( 'admin_post_occ_salvar_pergunta', array( __CLASS__, 'handle_save_question' ) );
		add_action( 'admin_post_occ_excluir_pergunta', array( __CLASS__, 'handle_delete_question' ) );
		add_action( 'admin_post_occ_alternar_pergunta', array( __CLASS__, 'handle_toggle_question' ) );
		add_action( 'admin_post_occ_mover_pergunta', array( __CLASS__, 'handle_move_question' ) );
		add_action( 'admin_post_occ_salvar_configuracoes', array( __CLASS__, 'handle_save_settings' ) );
		add_action( 'admin_post_occ_excluir_paciente_admin', array( __CLASS__, 'handle_delete_patient' ) );
		add_action( 'admin_post_occ_exportar_csv', array( __CLASS__, 'handle_export_csv' ) );
	}

	/**
	 * Cria os menus.
	 */
	public static function register_menu() {
		$view   = OCC_Helpers::current_user_can_view_reports() ? OCC_Helpers::reports_capability() : 'manage_options';
		$manage = OCC_Helpers::current_user_can_manage() ? OCC_Helpers::manage_capability() : 'manage_options';

		add_menu_page(
			__( 'Avaliação de Pacientes', 'ortocoluna-care' ),
			__( 'Avaliações', 'ortocoluna-care' ),
			$view,
			self::SLUG_PACIENTES,
			array( __CLASS__, 'render_patients' ),
			'dashicons-clipboard',
			26
		);

		add_submenu_page(
			self::SLUG_PACIENTES,
			__( 'Pacientes e Avaliações', 'ortocoluna-care' ),
			__( 'Pacientes', 'ortocoluna-care' ),
			$view,
			self::SLUG_PACIENTES,
			array( __CLASS__, 'render_patients' )
		);

		add_submenu_page(
			self::SLUG_PACIENTES,
			__( 'Perguntas do Questionário', 'ortocoluna-care' ),
			__( 'Perguntas', 'ortocoluna-care' ),
			$manage,
			self::SLUG_PERGUNTAS,
			array( __CLASS__, 'render_questions' )
		);

		add_submenu_page(
			self::SLUG_PACIENTES,
			__( 'Configurações', 'ortocoluna-care' ),
			__( 'Configurações', 'ortocoluna-care' ),
			$manage,
			self::SLUG_CONFIG,
			array( __CLASS__, 'render_settings' )
		);
	}

	/**
	 * Assets do admin.
	 *
	 * @param string $hook Hook da tela atual.
	 */
	public static function enqueue( $hook ) {
		if ( false === strpos( $hook, 'occ-' ) ) {
			return;
		}

		wp_enqueue_style( 'occ-admin', OCC_PLUGIN_URL . 'assets/css/occ-admin.css', array(), OCC_VERSION );
		wp_enqueue_script( 'occ-admin', OCC_PLUGIN_URL . 'assets/js/occ-admin.js', array(), OCC_VERSION, true );

		wp_localize_script(
			'occ-admin',
			'OCC_ADMIN',
			array(
				'i18n' => array(
					'removerOpcao'   => __( 'Remover esta alternativa?', 'ortocoluna-care' ),
					'confirmarExcl'  => __( 'Excluir esta pergunta? As respostas já registradas continuam no histórico.', 'ortocoluna-care' ),
					'confirmarPac'   => __( 'Excluir este paciente e todo o seu histórico? Esta ação não pode ser desfeita.', 'ortocoluna-care' ),
					'valor'          => __( 'Valor', 'ortocoluna-care' ),
					'rotulo'         => __( 'Texto exibido ao paciente', 'ortocoluna-care' ),
					'pontos'         => __( 'Pontos', 'ortocoluna-care' ),
					'remover'        => __( 'Remover', 'ortocoluna-care' ),
				),
			)
		);
	}

	/* --------------------------------------------------------------------- */
	/* Telas                                                                 */
	/* --------------------------------------------------------------------- */

	/**
	 * Lista de pacientes e avaliações.
	 */
	public static function render_patients() {
		if ( ! OCC_Helpers::current_user_can_view_reports() ) {
			wp_die( esc_html__( 'Você não tem permissão para acessar esta página.', 'ortocoluna-care' ) );
		}

		$busca  = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$pagina = isset( $_GET['paged'] ) ? max( 1, (int) $_GET['paged'] ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		$resultado = OCC_Patients::query(
			array(
				'busca'      => $busca,
				'pagina'     => $pagina,
				'por_pagina' => 20,
			)
		);

		$evaluations = OCC_Evaluations::get_by_patients( wp_list_pluck( $resultado['itens'], 'id' ) );

		include OCC_PLUGIN_DIR . 'admin/views/patients.php';
	}

	/**
	 * Gerenciador de perguntas.
	 */
	public static function render_questions() {
		if ( ! OCC_Helpers::current_user_can_manage() ) {
			wp_die( esc_html__( 'Você não tem permissão para acessar esta página.', 'ortocoluna-care' ) );
		}

		$acao      = isset( $_GET['acao'] ) ? sanitize_key( wp_unslash( $_GET['acao'] ) ) : 'lista'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$editar_id = isset( $_GET['pergunta'] ) ? (int) $_GET['pergunta'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		if ( 'editar' === $acao || 'nova' === $acao ) {
			$question = $editar_id ? OCC_Questions::get( $editar_id ) : null;
			include OCC_PLUGIN_DIR . 'admin/views/question-edit.php';
			return;
		}

		$questions = OCC_Questions::get_all();
		include OCC_PLUGIN_DIR . 'admin/views/questions.php';
	}

	/**
	 * Configurações gerais, períodos e procedimentos.
	 */
	public static function render_settings() {
		if ( ! OCC_Helpers::current_user_can_manage() ) {
			wp_die( esc_html__( 'Você não tem permissão para acessar esta página.', 'ortocoluna-care' ) );
		}

		$general    = OCC_Settings::get_general();
		$periods    = OCC_Settings::get_periods();
		$procedures = OCC_Settings::get_procedures_raw();

		include OCC_PLUGIN_DIR . 'admin/views/settings.php';
	}

	/* --------------------------------------------------------------------- */
	/* Ações                                                                 */
	/* --------------------------------------------------------------------- */

	/**
	 * Confere permissão e nonce de uma ação administrativa.
	 *
	 * @param string $action Nome do nonce.
	 */
	private static function guard( $action ) {
		if ( ! OCC_Helpers::current_user_can_manage() ) {
			wp_die( esc_html__( 'Você não tem permissão para executar esta ação.', 'ortocoluna-care' ) );
		}

		check_admin_referer( $action );
	}

	/**
	 * Redireciona de volta para uma tela do plugin com uma mensagem.
	 *
	 * @param string $page  Slug da página.
	 * @param string $tipo  'sucesso' ou 'erro'.
	 * @param string $texto Mensagem.
	 * @param array  $extra Parâmetros adicionais.
	 */
	private static function redirect( $page, $tipo, $texto = '', $extra = array() ) {
		$args = array_merge(
			array(
				'page'        => $page,
				'occ_aviso'   => $tipo,
				'occ_mensagem' => rawurlencode( $texto ),
			),
			$extra
		);

		wp_safe_redirect( add_query_arg( $args, admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Salva (cria ou atualiza) uma pergunta.
	 */
	public static function handle_save_question() {
		self::guard( 'occ_salvar_pergunta' );

		$opcoes = array();
		$tipo   = isset( $_POST['tipo'] ) ? sanitize_key( wp_unslash( $_POST['tipo'] ) ) : 'select';

		if ( 'range' === $tipo ) {
			$opcoes = array(
				'min'        => isset( $_POST['range_min'] ) ? (float) $_POST['range_min'] : 0,
				'max'        => isset( $_POST['range_max'] ) ? (float) $_POST['range_max'] : 10,
				'step'       => isset( $_POST['range_step'] ) ? (float) $_POST['range_step'] : 1,
				'padrao'     => isset( $_POST['range_padrao'] ) ? (float) $_POST['range_padrao'] : 5,
				'label_min'  => isset( $_POST['range_label_min'] ) ? sanitize_text_field( wp_unslash( $_POST['range_label_min'] ) ) : '',
				'label_meio' => isset( $_POST['range_label_meio'] ) ? sanitize_text_field( wp_unslash( $_POST['range_label_meio'] ) ) : '',
				'label_max'  => isset( $_POST['range_label_max'] ) ? sanitize_text_field( wp_unslash( $_POST['range_label_max'] ) ) : '',
			);
		} elseif ( isset( $_POST['opcoes'] ) && is_array( $_POST['opcoes'] ) ) {
			// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitizado em OCC_Questions::sanitize_options().
			$opcoes = wp_unslash( $_POST['opcoes'] );
		}

		$data = array(
			'id'          => isset( $_POST['id'] ) ? (int) $_POST['id'] : 0,
			'titulo'      => isset( $_POST['titulo'] ) ? wp_unslash( $_POST['titulo'] ) : '', // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			'descricao'   => isset( $_POST['descricao'] ) ? wp_unslash( $_POST['descricao'] ) : '', // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			'tipo'        => $tipo,
			'papel'       => isset( $_POST['papel'] ) ? sanitize_key( wp_unslash( $_POST['papel'] ) ) : '',
			'opcoes'      => $opcoes,
			'obrigatoria' => ! empty( $_POST['obrigatoria'] ),
			'pontua'      => ! empty( $_POST['pontua'] ),
			'ativa'       => ! empty( $_POST['ativa'] ),
			'ordem'       => isset( $_POST['ordem'] ) ? (int) $_POST['ordem'] : 0,
		);

		if ( 0 === $data['id'] ) {
			$existentes    = OCC_Questions::get_all();
			$data['ordem'] = ( count( $existentes ) + 1 ) * 10;
		}

		$result = OCC_Questions::save( $data );

		if ( is_wp_error( $result ) ) {
			self::redirect( self::SLUG_PERGUNTAS, 'erro', $result->get_error_message(), array( 'acao' => 'nova' ) );
		}

		self::redirect( self::SLUG_PERGUNTAS, 'sucesso', __( 'Pergunta salva.', 'ortocoluna-care' ) );
	}

	/**
	 * Exclui uma pergunta.
	 */
	public static function handle_delete_question() {
		self::guard( 'occ_excluir_pergunta' );

		$id = isset( $_GET['pergunta'] ) ? (int) $_GET['pergunta'] : 0;

		if ( $id ) {
			OCC_Questions::delete( $id );
		}

		self::redirect( self::SLUG_PERGUNTAS, 'sucesso', __( 'Pergunta removida.', 'ortocoluna-care' ) );
	}

	/**
	 * Ativa/desativa uma pergunta.
	 */
	public static function handle_toggle_question() {
		self::guard( 'occ_alternar_pergunta' );

		$id       = isset( $_GET['pergunta'] ) ? (int) $_GET['pergunta'] : 0;
		$question = $id ? OCC_Questions::get( $id ) : null;

		if ( $question ) {
			OCC_Questions::set_active( $id, ! $question['ativa'] );
		}

		self::redirect( self::SLUG_PERGUNTAS, 'sucesso', __( 'Pergunta atualizada.', 'ortocoluna-care' ) );
	}

	/**
	 * Reordena as perguntas.
	 */
	public static function handle_move_question() {
		self::guard( 'occ_mover_pergunta' );

		$id      = isset( $_GET['pergunta'] ) ? (int) $_GET['pergunta'] : 0;
		$direcao = isset( $_GET['direcao'] ) && 'down' === $_GET['direcao'] ? 'down' : 'up';

		if ( $id ) {
			OCC_Questions::move( $id, $direcao );
		}

		self::redirect( self::SLUG_PERGUNTAS, 'sucesso', __( 'Ordem atualizada.', 'ortocoluna-care' ) );
	}

	/**
	 * Salva configurações gerais, períodos e procedimentos.
	 */
	public static function handle_save_settings() {
		self::guard( 'occ_salvar_configuracoes' );

		$general = array(
			'clinica_nome'         => isset( $_POST['clinica_nome'] ) ? sanitize_text_field( wp_unslash( $_POST['clinica_nome'] ) ) : '',
			'carregar_bootstrap'   => ! empty( $_POST['carregar_bootstrap'] ) ? 1 : 0,
			'carregar_icones'      => ! empty( $_POST['carregar_icones'] ) ? 1 : 0,
			'exigir_nascimento'    => ! empty( $_POST['exigir_nascimento'] ) ? 1 : 0,
			'exigir_consentimento' => ! empty( $_POST['exigir_consentimento'] ) ? 1 : 0,
			'permitir_reenvio'     => ! empty( $_POST['permitir_reenvio'] ) ? 1 : 0,
			'remover_dados'        => ! empty( $_POST['remover_dados'] ) ? 1 : 0,
			'max_tentativas'       => isset( $_POST['max_tentativas'] ) ? max( 0, (int) $_POST['max_tentativas'] ) : 5,
			'janela_tentativas'    => isset( $_POST['janela_tentativas'] ) ? max( 1, (int) $_POST['janela_tentativas'] ) : 15,
			'sessao_minutos'       => isset( $_POST['sessao_minutos'] ) ? max( 5, (int) $_POST['sessao_minutos'] ) : 60,
			'texto_consentimento'  => isset( $_POST['texto_consentimento'] ) ? sanitize_textarea_field( wp_unslash( $_POST['texto_consentimento'] ) ) : '',
		);

		OCC_Settings::update_general( $general );

		$periodos = array();

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitizado em update_periods().
		if ( isset( $_POST['periodos'] ) && is_array( $_POST['periodos'] ) ) {
			// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			$periodos = wp_unslash( $_POST['periodos'] );
		}

		OCC_Settings::update_periods( $periodos );

		if ( isset( $_POST['procedimentos'] ) ) {
			OCC_Settings::update_procedures( wp_unslash( $_POST['procedimentos'] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		}

		self::redirect( self::SLUG_CONFIG, 'sucesso', __( 'Configurações salvas.', 'ortocoluna-care' ) );
	}

	/**
	 * Exclui um paciente pelo admin.
	 */
	public static function handle_delete_patient() {
		self::guard( 'occ_excluir_paciente_admin' );

		$id = isset( $_GET['paciente'] ) ? (int) $_GET['paciente'] : 0;

		if ( $id ) {
			OCC_Patients::delete( $id );
		}

		self::redirect( self::SLUG_PACIENTES, 'sucesso', __( 'Paciente removido.', 'ortocoluna-care' ) );
	}

	/**
	 * Exporta todas as avaliações em CSV para análise externa.
	 */
	public static function handle_export_csv() {
		if ( ! OCC_Helpers::current_user_can_view_reports() ) {
			wp_die( esc_html__( 'Você não tem permissão para exportar estes dados.', 'ortocoluna-care' ) );
		}

		check_admin_referer( 'occ_exportar_csv' );

		$patients    = OCC_Patients::get_for_report();
		$evaluations = OCC_Evaluations::get_by_patients( wp_list_pluck( $patients, 'id' ) );
		$answers     = array();

		foreach ( $evaluations as $lista ) {
			$answers += OCC_Evaluations::get_answers_for( wp_list_pluck( $lista, 'id' ) );
		}

		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=avaliacoes-' . gmdate( 'Y-m-d' ) . '.csv' );

		$saida = fopen( 'php://output', 'w' );

		// BOM para o Excel reconhecer o UTF-8.
		fwrite( $saida, "\xEF\xBB\xBF" );

		fputcsv(
			$saida,
			array(
				__( 'Paciente', 'ortocoluna-care' ),
				__( 'CPF (mascarado)', 'ortocoluna-care' ),
				__( 'Idade', 'ortocoluna-care' ),
				__( 'Sexo', 'ortocoluna-care' ),
				__( 'Diagnóstico', 'ortocoluna-care' ),
				__( 'Procedimento', 'ortocoluna-care' ),
				__( 'Período', 'ortocoluna-care' ),
				__( 'Data da avaliação', 'ortocoluna-care' ),
				__( 'Dor (VAS)', 'ortocoluna-care' ),
				__( 'Macnab', 'ortocoluna-care' ),
				__( 'Pontuação total', 'ortocoluna-care' ),
				__( 'Respostas', 'ortocoluna-care' ),
			),
			';'
		);

		foreach ( $patients as $patient ) {
			$lista = isset( $evaluations[ $patient['id'] ] ) ? $evaluations[ $patient['id'] ] : array();

			foreach ( $lista as $evaluation ) {
				$respostas = isset( $answers[ $evaluation['id'] ] ) ? $answers[ $evaluation['id'] ] : array();

				fputcsv(
					$saida,
					array(
						$patient['nome'],
						$patient['cpf_mascarado'],
						$patient['idade'],
						$patient['sexo'],
						$patient['diagnostico'],
						$patient['procedimento'],
						$evaluation['periodo_label'],
						$evaluation['data_br'],
						$evaluation['dor'],
						$evaluation['macnab'],
						$evaluation['score_total'],
						OCC_Evaluations::build_summary( $respostas ),
					),
					';'
				);
			}
		}

		fclose( $saida );
		exit;
	}

	/**
	 * Exibe o aviso de sucesso/erro vindo do redirecionamento.
	 */
	public static function render_notice() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( empty( $_GET['occ_aviso'] ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$tipo = 'erro' === $_GET['occ_aviso'] ? 'error' : 'success';
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$texto = isset( $_GET['occ_mensagem'] ) ? sanitize_text_field( rawurldecode( wp_unslash( $_GET['occ_mensagem'] ) ) ) : '';

		if ( '' === $texto ) {
			return;
		}

		printf(
			'<div class="notice notice-%1$s is-dismissible"><p>%2$s</p></div>',
			esc_attr( $tipo ),
			esc_html( $texto )
		);
	}
}
