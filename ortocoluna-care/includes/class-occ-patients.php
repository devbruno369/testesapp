<?php
/**
 * CRUD de pacientes.
 *
 * @package OrtoColunaCare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Cadastro do paciente (feito uma única vez).
 */
class OCC_Patients {

	/**
	 * Busca um paciente pelo CPF.
	 *
	 * @param string $cpf CPF em qualquer formato.
	 * @return array|null
	 */
	public static function get_by_cpf( $cpf ) {
		global $wpdb;

		$cpf   = OCC_Helpers::only_digits( $cpf );
		$table = OCC_Install::patients_table();

		if ( 11 !== strlen( $cpf ) ) {
			return null;
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE cpf = %s", $cpf ), ARRAY_A );

		return $row ? self::normalize( $row ) : null;
	}

	/**
	 * Busca um paciente pelo ID.
	 *
	 * @param int $id ID.
	 * @return array|null
	 */
	public static function get( $id ) {
		global $wpdb;

		$table = OCC_Install::patients_table();

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", (int) $id ), ARRAY_A );

		return $row ? self::normalize( $row ) : null;
	}

	/**
	 * Normaliza a linha do banco.
	 *
	 * @param array $row Linha.
	 * @return array
	 */
	public static function normalize( $row ) {
		return array(
			'id'                 => (int) $row['id'],
			'cpf'                => (string) $row['cpf'],
			'cpf_formatado'      => OCC_Helpers::format_cpf( $row['cpf'] ),
			'cpf_mascarado'      => OCC_Helpers::mask_cpf( $row['cpf'] ),
			'nome'               => (string) $row['nome'],
			'idade'              => null !== $row['idade'] ? (int) $row['idade'] : null,
			'data_nascimento'    => $row['data_nascimento'],
			'sexo'               => (string) $row['sexo'],
			'telefone'           => (string) $row['telefone'],
			'email'              => (string) $row['email'],
			'diagnostico'        => (string) $row['diagnostico'],
			'procedimento'       => (string) $row['procedimento'],
			'data_procedimento'  => $row['data_procedimento'],
			'consentimento'      => (int) $row['consentimento'],
			'criado_em'          => $row['criado_em'],
		);
	}

	/**
	 * Cria um novo paciente.
	 *
	 * @param array $data Dados vindos do formulário (já com o CPF validado).
	 * @return int|WP_Error ID do paciente.
	 */
	public static function create( $data ) {
		global $wpdb;

		$cpf = OCC_Helpers::only_digits( isset( $data['cpf'] ) ? $data['cpf'] : '' );

		if ( ! OCC_Helpers::is_valid_cpf( $cpf ) ) {
			return new WP_Error( 'occ_cpf_invalido', __( 'CPF inválido. Confira os números digitados.', 'ortocoluna-care' ) );
		}

		if ( self::get_by_cpf( $cpf ) ) {
			return new WP_Error( 'occ_cpf_duplicado', __( 'Este CPF já possui cadastro.', 'ortocoluna-care' ) );
		}

		$nome = isset( $data['nome'] ) ? sanitize_text_field( $data['nome'] ) : '';

		if ( mb_strlen( $nome ) < 3 ) {
			return new WP_Error( 'occ_nome_invalido', __( 'Informe o nome completo.', 'ortocoluna-care' ) );
		}

		$procedimento = isset( $data['procedimento'] ) ? sanitize_text_field( $data['procedimento'] ) : '';
		$procedimentos = OCC_Settings::get_procedures_flat();

		if ( '' === $procedimento || ! in_array( $procedimento, $procedimentos, true ) ) {
			return new WP_Error( 'occ_procedimento_invalido', __( 'Selecione um procedimento válido.', 'ortocoluna-care' ) );
		}

		$data_nascimento = isset( $data['data_nascimento'] ) ? sanitize_text_field( $data['data_nascimento'] ) : '';

		if ( '' !== $data_nascimento && ! OCC_Helpers::is_valid_date( $data_nascimento ) ) {
			return new WP_Error( 'occ_nascimento_invalido', __( 'Data de nascimento inválida.', 'ortocoluna-care' ) );
		}

		if ( OCC_Settings::get( 'exigir_nascimento' ) && '' === $data_nascimento ) {
			return new WP_Error( 'occ_nascimento_obrigatorio', __( 'Informe a sua data de nascimento.', 'ortocoluna-care' ) );
		}

		$idade = isset( $data['idade'] ) ? (int) $data['idade'] : 0;

		if ( '' !== $data_nascimento ) {
			$calculada = OCC_Helpers::age_from_birth_date( $data_nascimento );
			if ( null !== $calculada ) {
				$idade = $calculada;
			}
		}

		if ( $idade < 0 || $idade > 130 ) {
			return new WP_Error( 'occ_idade_invalida', __( 'Idade inválida.', 'ortocoluna-care' ) );
		}

		$consentimento = ! empty( $data['consentimento'] ) ? 1 : 0;

		if ( OCC_Settings::get( 'exigir_consentimento' ) && ! $consentimento ) {
			return new WP_Error( 'occ_sem_consentimento', __( 'É necessário aceitar o termo de consentimento para continuar.', 'ortocoluna-care' ) );
		}

		$data_procedimento = isset( $data['data_procedimento'] ) ? sanitize_text_field( $data['data_procedimento'] ) : '';

		if ( '' !== $data_procedimento && ! OCC_Helpers::is_valid_date( $data_procedimento ) ) {
			return new WP_Error( 'occ_data_procedimento_invalida', __( 'Data do procedimento inválida.', 'ortocoluna-care' ) );
		}

		$email = isset( $data['email'] ) ? sanitize_email( $data['email'] ) : '';
		$now   = current_time( 'mysql' );

		$row = array(
			'cpf'                => $cpf,
			'nome'               => $nome,
			'idade'              => $idade,
			'data_nascimento'    => '' !== $data_nascimento ? $data_nascimento : null,
			'sexo'               => isset( $data['sexo'] ) ? sanitize_text_field( $data['sexo'] ) : '',
			'telefone'           => isset( $data['telefone'] ) ? sanitize_text_field( $data['telefone'] ) : '',
			'email'              => $email,
			'diagnostico'        => isset( $data['diagnostico'] ) ? sanitize_textarea_field( $data['diagnostico'] ) : '',
			'procedimento'       => $procedimento,
			'data_procedimento'  => '' !== $data_procedimento ? $data_procedimento : null,
			'consentimento'      => $consentimento,
			'consentimento_data' => $consentimento ? $now : null,
			'criado_em'          => $now,
			'atualizado_em'      => $now,
		);

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$inserted = $wpdb->insert(
			OCC_Install::patients_table(),
			$row,
			array( '%s', '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%s', '%s', '%s' )
		);

		if ( ! $inserted ) {
			return new WP_Error( 'occ_erro_cadastro', __( 'Não foi possível concluir o cadastro. Tente novamente.', 'ortocoluna-care' ) );
		}

		$patient_id = (int) $wpdb->insert_id;

		do_action( 'occ_paciente_cadastrado', $patient_id, $row );

		return $patient_id;
	}

	/**
	 * Atualiza os dados cadastrais de um paciente (uso administrativo).
	 *
	 * @param int   $id   ID do paciente.
	 * @param array $data Campos a atualizar.
	 * @return bool|WP_Error
	 */
	public static function update( $id, $data ) {
		global $wpdb;

		$patient = self::get( $id );

		if ( ! $patient ) {
			return new WP_Error( 'occ_paciente_inexistente', __( 'Paciente não encontrado.', 'ortocoluna-care' ) );
		}

		$fields  = array();
		$formats = array();
		$map     = array(
			'nome'              => '%s',
			'idade'             => '%d',
			'data_nascimento'   => '%s',
			'sexo'              => '%s',
			'telefone'          => '%s',
			'email'             => '%s',
			'diagnostico'       => '%s',
			'procedimento'      => '%s',
			'data_procedimento' => '%s',
		);

		foreach ( $map as $key => $format ) {
			if ( ! array_key_exists( $key, $data ) ) {
				continue;
			}

			$value = $data[ $key ];

			if ( 'diagnostico' === $key ) {
				$value = sanitize_textarea_field( $value );
			} elseif ( 'email' === $key ) {
				$value = sanitize_email( $value );
			} elseif ( '%d' === $format ) {
				$value = (int) $value;
			} else {
				$value = sanitize_text_field( $value );
			}

			if ( in_array( $key, array( 'data_nascimento', 'data_procedimento' ), true ) ) {
				if ( '' === $value ) {
					$value = null;
				} elseif ( ! OCC_Helpers::is_valid_date( $value ) ) {
					return new WP_Error( 'occ_data_invalida', __( 'Data inválida.', 'ortocoluna-care' ) );
				}
			}

			$fields[ $key ] = $value;
			$formats[]      = $format;
		}

		if ( empty( $fields ) ) {
			return true;
		}

		$fields['atualizado_em'] = current_time( 'mysql' );
		$formats[]               = '%s';

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->update( OCC_Install::patients_table(), $fields, array( 'id' => (int) $id ), $formats, array( '%d' ) );

		return true;
	}

	/**
	 * Exclui um paciente e todo o seu histórico.
	 *
	 * @param int $id ID do paciente.
	 * @return bool
	 */
	public static function delete( $id ) {
		global $wpdb;

		$id          = (int) $id;
		$evaluations = OCC_Install::evaluations_table();
		$answers     = OCC_Install::answers_table();

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
		$wpdb->query(
			$wpdb->prepare(
				"DELETE a FROM {$answers} a INNER JOIN {$evaluations} e ON e.id = a.evaluation_id WHERE e.patient_id = %d",
				$id
			)
		);

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->delete( $evaluations, array( 'patient_id' => $id ), array( '%d' ) );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return (bool) $wpdb->delete( OCC_Install::patients_table(), array( 'id' => $id ), array( '%d' ) );
	}

	/**
	 * Lista paginada de pacientes para o painel médico.
	 *
	 * @param array $args Argumentos: busca, pagina, por_pagina, procedimento.
	 * @return array Com 'itens', 'total', 'paginas'.
	 */
	public static function query( $args = array() ) {
		global $wpdb;

		$args = wp_parse_args(
			$args,
			array(
				'busca'        => '',
				'pagina'       => 1,
				'por_pagina'   => 10,
				'procedimento' => '',
				'orderby'      => 'nome',
				'order'        => 'ASC',
			)
		);

		$table  = OCC_Install::patients_table();
		$where  = array( '1=1' );
		$params = array();

		if ( '' !== trim( (string) $args['busca'] ) ) {
			$busca        = trim( (string) $args['busca'] );
			$busca_digits = OCC_Helpers::only_digits( $busca );
			$like_nome    = '%' . $wpdb->esc_like( $busca ) . '%';

			if ( '' !== $busca_digits ) {
				$where[]  = '(nome LIKE %s OR cpf LIKE %s)';
				$params[] = $like_nome;
				$params[] = '%' . $wpdb->esc_like( $busca_digits ) . '%';
			} else {
				$where[]  = 'nome LIKE %s';
				$params[] = $like_nome;
			}
		}

		if ( '' !== $args['procedimento'] ) {
			$where[]  = 'procedimento = %s';
			$params[] = sanitize_text_field( $args['procedimento'] );
		}

		$where_sql = implode( ' AND ', $where );

		$count_sql = "SELECT COUNT(*) FROM {$table} WHERE {$where_sql}";
		if ( ! empty( $params ) ) {
			// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			$count_sql = $wpdb->prepare( $count_sql, $params );
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
		$total = (int) $wpdb->get_var( $count_sql );

		$allowed_orderby = array( 'nome', 'idade', 'criado_em', 'procedimento' );
		$orderby         = in_array( $args['orderby'], $allowed_orderby, true ) ? $args['orderby'] : 'nome';
		$order           = 'DESC' === strtoupper( $args['order'] ) ? 'DESC' : 'ASC';

		$por_pagina = max( 1, min( 100, (int) $args['por_pagina'] ) );
		$pagina     = max( 1, (int) $args['pagina'] );
		$offset     = ( $pagina - 1 ) * $por_pagina;

		$list_params   = $params;
		$list_params[] = $por_pagina;
		$list_params[] = $offset;

		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		$list_sql = $wpdb->prepare(
			"SELECT * FROM {$table} WHERE {$where_sql} ORDER BY {$orderby} {$order} LIMIT %d OFFSET %d",
			$list_params
		);

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
		$rows = $wpdb->get_results( $list_sql, ARRAY_A );

		return array(
			'itens'   => array_map( array( __CLASS__, 'normalize' ), (array) $rows ),
			'total'   => $total,
			'paginas' => (int) ceil( $total / $por_pagina ),
			'pagina'  => $pagina,
		);
	}

	/**
	 * Todos os pacientes, usado nos relatórios agregados.
	 *
	 * @param array $args Filtros de mês/ano sobre a data do procedimento.
	 * @return array
	 */
	public static function get_for_report( $args = array() ) {
		global $wpdb;

		$args = wp_parse_args(
			$args,
			array(
				'mes' => '',
				'ano' => '',
			)
		);

		$table  = OCC_Install::patients_table();
		$where  = array( '1=1' );
		$params = array();

		if ( '' !== $args['mes'] && 'todos' !== $args['mes'] ) {
			$where[]  = 'MONTH(COALESCE(data_procedimento, criado_em)) = %d';
			$params[] = (int) $args['mes'];
		}

		if ( '' !== $args['ano'] && 'todos' !== $args['ano'] ) {
			$where[]  = 'YEAR(COALESCE(data_procedimento, criado_em)) = %d';
			$params[] = (int) $args['ano'];
		}

		$sql = "SELECT * FROM {$table} WHERE " . implode( ' AND ', $where ) . ' ORDER BY nome ASC';

		if ( ! empty( $params ) ) {
			// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			$sql = $wpdb->prepare( $sql, $params );
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
		$rows = $wpdb->get_results( $sql, ARRAY_A );

		return array_map( array( __CLASS__, 'normalize' ), (array) $rows );
	}

	/**
	 * Anos disponíveis para o filtro do relatório.
	 *
	 * @return array
	 */
	public static function available_years() {
		global $wpdb;

		$table = OCC_Install::patients_table();

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$years = $wpdb->get_col(
			"SELECT DISTINCT YEAR(COALESCE(data_procedimento, criado_em)) AS ano
			 FROM {$table}
			 WHERE COALESCE(data_procedimento, criado_em) IS NOT NULL
			 ORDER BY ano DESC"
		);

		$years = array_values( array_filter( array_map( 'intval', (array) $years ) ) );

		if ( empty( $years ) ) {
			$years = array( (int) current_time( 'Y' ) );
		}

		return $years;
	}

	/**
	 * Total de pacientes cadastrados.
	 *
	 * @return int
	 */
	public static function count() {
		global $wpdb;

		$table = OCC_Install::patients_table();

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );
	}
}
