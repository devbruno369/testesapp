<?php
/**
 * Registro e leitura das avaliações periódicas.
 *
 * @package OrtoColunaCare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Avaliações longitudinais do paciente.
 */
class OCC_Evaluations {

	/**
	 * Normaliza a linha da avaliação.
	 *
	 * @param array $row Linha do banco.
	 * @return array
	 */
	public static function normalize( $row ) {
		return array(
			'id'             => (int) $row['id'],
			'patient_id'     => (int) $row['patient_id'],
			'periodo_slug'   => (string) $row['periodo_slug'],
			'periodo_label'  => (string) $row['periodo_label'],
			'periodo_ordem'  => (int) $row['periodo_ordem'],
			'data_avaliacao' => (string) $row['data_avaliacao'],
			'data_br'        => OCC_Helpers::date_br( $row['data_avaliacao'] ),
			'dor'            => null !== $row['dor'] ? (int) $row['dor'] : null,
			'macnab'         => (string) $row['macnab'],
			'score_total'    => null !== $row['score_total'] ? (float) $row['score_total'] : null,
			'origem'         => (string) $row['origem'],
			'criado_em'      => (string) $row['criado_em'],
			'respostas'      => array(),
		);
	}

	/**
	 * Avaliações de um paciente, da mais antiga para a mais recente.
	 *
	 * @param int  $patient_id    ID do paciente.
	 * @param bool $with_answers  Carregar as respostas detalhadas.
	 * @return array
	 */
	public static function get_by_patient( $patient_id, $with_answers = true ) {
		global $wpdb;

		$table = OCC_Install::evaluations_table();

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$table} WHERE patient_id = %d ORDER BY periodo_ordem ASC, data_avaliacao ASC, id ASC",
				(int) $patient_id
			),
			ARRAY_A
		);

		$evaluations = array_map( array( __CLASS__, 'normalize' ), (array) $rows );

		if ( $with_answers && ! empty( $evaluations ) ) {
			$answers = self::get_answers_for( wp_list_pluck( $evaluations, 'id' ) );

			foreach ( $evaluations as &$evaluation ) {
				$evaluation['respostas'] = isset( $answers[ $evaluation['id'] ] ) ? $answers[ $evaluation['id'] ] : array();
				$evaluation['resumo']    = self::build_summary( $evaluation['respostas'] );
			}
			unset( $evaluation );
		}

		return $evaluations;
	}

	/**
	 * Carrega as respostas agrupadas por avaliação.
	 *
	 * @param array $evaluation_ids IDs das avaliações.
	 * @return array Mapa evaluation_id => lista de respostas.
	 */
	public static function get_answers_for( $evaluation_ids ) {
		global $wpdb;

		$ids = array_map( 'intval', (array) $evaluation_ids );
		$ids = array_values( array_filter( $ids ) );

		if ( empty( $ids ) ) {
			return array();
		}

		$table         = OCC_Install::answers_table();
		$placeholders  = implode( ',', array_fill( 0, count( $ids ), '%d' ) );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$table} WHERE evaluation_id IN ({$placeholders}) ORDER BY ordem ASC, id ASC",
				$ids
			),
			ARRAY_A
		);

		$map = array();

		foreach ( (array) $rows as $row ) {
			$eval_id = (int) $row['evaluation_id'];

			if ( ! isset( $map[ $eval_id ] ) ) {
				$map[ $eval_id ] = array();
			}

			$map[ $eval_id ][] = array(
				'question_id' => null !== $row['question_id'] ? (int) $row['question_id'] : null,
				'titulo'      => (string) $row['question_titulo'],
				'tipo'        => (string) $row['question_tipo'],
				'valor'       => (string) $row['valor'],
				'rotulo'      => (string) $row['rotulo'],
				'pontos'      => null !== $row['pontos'] ? (float) $row['pontos'] : null,
			);
		}

		return $map;
	}

	/**
	 * Monta a linha-resumo exibida nas tabelas ("Pergunta: resposta | ...").
	 *
	 * @param array $answers Respostas.
	 * @return string
	 */
	public static function build_summary( $answers ) {
		$parts = array();

		foreach ( (array) $answers as $answer ) {
			if ( '' === $answer['rotulo'] ) {
				continue;
			}

			$parts[] = $answer['titulo'] . ': ' . $answer['rotulo'];
		}

		return implode( ' | ', $parts );
	}

	/**
	 * Períodos que o paciente ainda não respondeu.
	 *
	 * @param int $patient_id ID do paciente.
	 * @return array
	 */
	public static function get_available_periods( $patient_id ) {
		global $wpdb;

		// Com o reenvio liberado, todos os períodos continuam disponíveis.
		if ( OCC_Settings::get( 'permitir_reenvio' ) ) {
			return OCC_Settings::get_periods();
		}

		$table = OCC_Install::evaluations_table();

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$done = $wpdb->get_col(
			$wpdb->prepare( "SELECT periodo_slug FROM {$table} WHERE patient_id = %d", (int) $patient_id )
		);

		$done      = array_map( 'strval', (array) $done );
		$available = array();

		foreach ( OCC_Settings::get_periods() as $period ) {
			if ( ! in_array( $period['slug'], $done, true ) ) {
				$available[] = $period;
			}
		}

		return $available;
	}

	/**
	 * O paciente já respondeu esse período?
	 *
	 * @param int    $patient_id ID do paciente.
	 * @param string $slug       Slug do período.
	 * @return bool
	 */
	public static function period_exists( $patient_id, $slug ) {
		global $wpdb;

		$table = OCC_Install::evaluations_table();

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$found = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT id FROM {$table} WHERE patient_id = %d AND periodo_slug = %s",
				(int) $patient_id,
				sanitize_key( $slug )
			)
		);

		return ! empty( $found );
	}

	/**
	 * Grava uma nova avaliação com as respostas do questionário dinâmico.
	 *
	 * @param int   $patient_id ID do paciente.
	 * @param array $data       Dados: periodo, data, respostas, origem.
	 * @return int|WP_Error ID da avaliação.
	 */
	public static function create( $patient_id, $data ) {
		global $wpdb;

		$patient_id = (int) $patient_id;
		$patient    = OCC_Patients::get( $patient_id );

		if ( ! $patient ) {
			return new WP_Error( 'occ_paciente_inexistente', __( 'Paciente não encontrado.', 'ortocoluna-care' ) );
		}

		$slug   = isset( $data['periodo'] ) ? sanitize_key( $data['periodo'] ) : '';
		$period = OCC_Settings::get_period( $slug );

		if ( ! $period ) {
			return new WP_Error( 'occ_periodo_invalido', __( 'Selecione um período de retorno válido.', 'ortocoluna-care' ) );
		}

		if ( self::period_exists( $patient_id, $slug ) && ! OCC_Settings::get( 'permitir_reenvio' ) ) {
			return new WP_Error( 'occ_periodo_respondido', __( 'Você já respondeu a avaliação deste período.', 'ortocoluna-care' ) );
		}

		$data_avaliacao = isset( $data['data'] ) ? sanitize_text_field( $data['data'] ) : '';

		if ( ! OCC_Helpers::is_valid_date( $data_avaliacao ) ) {
			return new WP_Error( 'occ_data_invalida', __( 'Informe uma data de avaliação válida.', 'ortocoluna-care' ) );
		}

		if ( strtotime( $data_avaliacao ) > strtotime( current_time( 'Y-m-d' ) ) ) {
			return new WP_Error( 'occ_data_futura', __( 'A data da avaliação não pode ser no futuro.', 'ortocoluna-care' ) );
		}

		$questions = OCC_Questions::get_active();

		if ( empty( $questions ) ) {
			return new WP_Error( 'occ_sem_perguntas', __( 'Nenhuma pergunta está configurada. Fale com a clínica.', 'ortocoluna-care' ) );
		}

		$respostas = isset( $data['respostas'] ) && is_array( $data['respostas'] ) ? $data['respostas'] : array();

		$validated   = array();
		$dor         = null;
		$macnab      = '';
		$score_total = null;

		foreach ( $questions as $index => $question ) {
			$key = OCC_Questions::field_name( $question );
			$raw = array_key_exists( $key, $respostas ) ? $respostas[ $key ] : null;

			$answer = OCC_Questions::validate_answer( $question, $raw );

			if ( is_wp_error( $answer ) ) {
				return $answer;
			}

			if ( 'vas' === $question['papel'] && '' !== $answer['valor'] ) {
				$dor = (int) round( (float) $answer['valor'] );
			}

			if ( 'macnab' === $question['papel'] && '' !== $answer['valor'] ) {
				$macnab = $answer['valor'];
			}

			if ( null !== $answer['pontos'] ) {
				$score_total = (float) $score_total + (float) $answer['pontos'];
			}

			$validated[] = array(
				'question_id'     => $question['id'],
				'question_titulo' => $question['titulo'],
				'question_tipo'   => $question['tipo'],
				'valor'           => $answer['valor'],
				'rotulo'          => $answer['rotulo'],
				'pontos'          => $answer['pontos'],
				'ordem'           => $index,
			);
		}

		$origem = isset( $data['origem'] ) && 'medico' === $data['origem'] ? 'medico' : 'paciente';
		$now    = current_time( 'mysql' );

		$evaluation = array(
			'patient_id'     => $patient_id,
			'periodo_slug'   => $period['slug'],
			'periodo_label'  => $period['label'],
			'periodo_ordem'  => $period['ordem'],
			'data_avaliacao' => $data_avaliacao,
			'dor'            => $dor,
			'macnab'         => $macnab,
			'score_total'    => $score_total,
			'origem'         => $origem,
			'criado_por'     => get_current_user_id() ? get_current_user_id() : null,
			'criado_em'      => $now,
		);

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$inserted = $wpdb->insert(
			OCC_Install::evaluations_table(),
			$evaluation,
			array( '%d', '%s', '%s', '%d', '%s', '%d', '%s', '%f', '%s', '%d', '%s' )
		);

		if ( ! $inserted ) {
			return new WP_Error( 'occ_erro_avaliacao', __( 'Não foi possível salvar a avaliação. Tente novamente.', 'ortocoluna-care' ) );
		}

		$evaluation_id = (int) $wpdb->insert_id;

		foreach ( $validated as $answer ) {
			$answer['evaluation_id'] = $evaluation_id;

			// phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$wpdb->insert(
				OCC_Install::answers_table(),
				$answer,
				array( '%d', '%s', '%s', '%s', '%s', '%f', '%d', '%d' )
			);
		}

		do_action( 'occ_avaliacao_registrada', $evaluation_id, $patient_id, $evaluation );

		return $evaluation_id;
	}

	/**
	 * Exclui uma avaliação e suas respostas.
	 *
	 * @param int $evaluation_id ID.
	 * @return bool
	 */
	public static function delete( $evaluation_id ) {
		global $wpdb;

		$evaluation_id = (int) $evaluation_id;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->delete( OCC_Install::answers_table(), array( 'evaluation_id' => $evaluation_id ), array( '%d' ) );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return (bool) $wpdb->delete( OCC_Install::evaluations_table(), array( 'id' => $evaluation_id ), array( '%d' ) );
	}

	/**
	 * Série de dor alinhada com todos os períodos configurados.
	 *
	 * @param array $evaluations Avaliações do paciente.
	 * @return array Com 'labels' e 'valores' (null onde não houver registro).
	 */
	public static function build_pain_series( $evaluations ) {
		$periods = OCC_Settings::get_periods();
		$labels  = array();
		$valores = array();
		$by_slug = array();

		foreach ( $evaluations as $evaluation ) {
			$by_slug[ $evaluation['periodo_slug'] ] = $evaluation;
		}

		foreach ( $periods as $period ) {
			$labels[] = $period['label'];

			if ( isset( $by_slug[ $period['slug'] ] ) && null !== $by_slug[ $period['slug'] ]['dor'] ) {
				$valores[] = (int) $by_slug[ $period['slug'] ]['dor'];
			} else {
				$valores[] = null;
			}
		}

		return array(
			'labels'  => $labels,
			'valores' => $valores,
			'slugs'   => wp_list_pluck( $periods, 'slug' ),
		);
	}

	/**
	 * Avaliações de vários pacientes de uma vez (usado nos relatórios).
	 *
	 * @param array $patient_ids IDs.
	 * @return array Mapa patient_id => lista de avaliações.
	 */
	public static function get_by_patients( $patient_ids ) {
		global $wpdb;

		$ids = array_values( array_filter( array_map( 'intval', (array) $patient_ids ) ) );

		if ( empty( $ids ) ) {
			return array();
		}

		$table        = OCC_Install::evaluations_table();
		$placeholders = implode( ',', array_fill( 0, count( $ids ), '%d' ) );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$table} WHERE patient_id IN ({$placeholders}) ORDER BY patient_id ASC, periodo_ordem ASC, data_avaliacao ASC",
				$ids
			),
			ARRAY_A
		);

		$map = array();

		foreach ( (array) $rows as $row ) {
			$pid = (int) $row['patient_id'];

			if ( ! isset( $map[ $pid ] ) ) {
				$map[ $pid ] = array();
			}

			$map[ $pid ][] = self::normalize( $row );
		}

		return $map;
	}

	/**
	 * Total de avaliações registradas.
	 *
	 * @return int
	 */
	public static function count() {
		global $wpdb;

		$table = OCC_Install::evaluations_table();

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );
	}
}
