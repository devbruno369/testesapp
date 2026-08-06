<?php
/**
 * CRUD e validação das perguntas do questionário.
 *
 * @package OrtoColunaCare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Perguntas dinâmicas configuradas pelo administrador.
 */
class OCC_Questions {

	/**
	 * Tipos de campo suportados.
	 *
	 * @return array
	 */
	public static function types() {
		return array(
			'select'   => __( 'Lista suspensa (uma resposta)', 'ortocoluna-care' ),
			'radio'    => __( 'Múltipla escolha (uma resposta)', 'ortocoluna-care' ),
			'checkbox' => __( 'Caixas de seleção (várias respostas)', 'ortocoluna-care' ),
			'range'    => __( 'Escala deslizante (0 a 10)', 'ortocoluna-care' ),
			'number'   => __( 'Número', 'ortocoluna-care' ),
			'text'     => __( 'Texto curto', 'ortocoluna-care' ),
			'textarea' => __( 'Texto longo', 'ortocoluna-care' ),
			'date'     => __( 'Data', 'ortocoluna-care' ),
		);
	}

	/**
	 * Papéis especiais que alimentam os gráficos e indicadores.
	 *
	 * @return array
	 */
	public static function roles() {
		return array(
			''       => __( 'Nenhum (pergunta comum)', 'ortocoluna-care' ),
			'vas'    => __( 'Nível de dor (VAS) — alimenta a curva de evolução', 'ortocoluna-care' ),
			'macnab' => __( 'Classificação de desfecho (Macnab) — alimenta os indicadores', 'ortocoluna-care' ),
		);
	}

	/**
	 * Tipos que exigem lista de opções.
	 *
	 * @return array
	 */
	public static function option_types() {
		return array( 'select', 'radio', 'checkbox' );
	}

	/**
	 * Busca perguntas.
	 *
	 * @param array $args Argumentos: 'ativa' (bool|null), 'papel'.
	 * @return array Lista de perguntas normalizadas.
	 */
	public static function get_all( $args = array() ) {
		global $wpdb;

		$args = wp_parse_args(
			$args,
			array(
				'ativa' => null,
				'papel' => null,
			)
		);

		$table = OCC_Install::questions_table();
		$where = array( '1=1' );
		$prep  = array();

		if ( null !== $args['ativa'] ) {
			$where[] = 'ativa = %d';
			$prep[]  = $args['ativa'] ? 1 : 0;
		}

		if ( null !== $args['papel'] ) {
			$where[] = 'papel = %s';
			$prep[]  = (string) $args['papel'];
		}

		$sql = "SELECT * FROM {$table} WHERE " . implode( ' AND ', $where ) . ' ORDER BY ordem ASC, id ASC';

		if ( ! empty( $prep ) ) {
			// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- placeholders montados acima.
			$sql = $wpdb->prepare( $sql, $prep );
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
		$rows = $wpdb->get_results( $sql, ARRAY_A );

		return array_map( array( __CLASS__, 'normalize' ), (array) $rows );
	}

	/**
	 * Perguntas ativas, na ordem definida.
	 *
	 * @return array
	 */
	public static function get_active() {
		return self::get_all( array( 'ativa' => true ) );
	}

	/**
	 * Busca uma pergunta pelo ID.
	 *
	 * @param int $id ID.
	 * @return array|null
	 */
	public static function get( $id ) {
		global $wpdb;

		$table = OCC_Install::questions_table();

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", (int) $id ), ARRAY_A );

		return $row ? self::normalize( $row ) : null;
	}

	/**
	 * Converte a linha do banco em um array pronto para uso.
	 *
	 * @param array $row Linha do banco.
	 * @return array
	 */
	public static function normalize( $row ) {
		$opcoes = array();

		if ( ! empty( $row['opcoes'] ) ) {
			$decoded = json_decode( $row['opcoes'], true );
			if ( is_array( $decoded ) ) {
				$opcoes = $decoded;
			}
		}

		if ( 'range' === $row['tipo'] ) {
			$opcoes = wp_parse_args(
				$opcoes,
				array(
					'min'        => 0,
					'max'        => 10,
					'step'       => 1,
					'padrao'     => 5,
					'label_min'  => '',
					'label_meio' => '',
					'label_max'  => '',
				)
			);
		}

		return array(
			'id'          => (int) $row['id'],
			'titulo'      => (string) $row['titulo'],
			'descricao'   => (string) $row['descricao'],
			'tipo'        => (string) $row['tipo'],
			'papel'       => (string) $row['papel'],
			'opcoes'      => $opcoes,
			'obrigatoria' => (int) $row['obrigatoria'],
			'pontua'      => (int) $row['pontua'],
			'ordem'       => (int) $row['ordem'],
			'ativa'       => (int) $row['ativa'],
		);
	}

	/**
	 * Cria ou atualiza uma pergunta.
	 *
	 * @param array $data Dados da pergunta.
	 * @return int|WP_Error ID da pergunta.
	 */
	public static function save( $data ) {
		global $wpdb;

		$table  = OCC_Install::questions_table();
		$id     = isset( $data['id'] ) ? (int) $data['id'] : 0;
		$titulo = isset( $data['titulo'] ) ? sanitize_text_field( $data['titulo'] ) : '';

		if ( '' === $titulo ) {
			return new WP_Error( 'occ_titulo_vazio', __( 'Informe o enunciado da pergunta.', 'ortocoluna-care' ) );
		}

		$tipo = isset( $data['tipo'] ) ? sanitize_key( $data['tipo'] ) : 'select';
		if ( ! array_key_exists( $tipo, self::types() ) ) {
			$tipo = 'select';
		}

		$papel = isset( $data['papel'] ) ? sanitize_key( $data['papel'] ) : '';
		if ( ! array_key_exists( $papel, self::roles() ) ) {
			$papel = '';
		}

		// O papel VAS só faz sentido em escala ou número.
		if ( 'vas' === $papel && ! in_array( $tipo, array( 'range', 'number' ), true ) ) {
			return new WP_Error(
				'occ_papel_invalido',
				__( 'O papel "Nível de dor (VAS)" só pode ser usado com os tipos Escala deslizante ou Número.', 'ortocoluna-care' )
			);
		}

		if ( 'macnab' === $papel && ! in_array( $tipo, array( 'select', 'radio' ), true ) ) {
			return new WP_Error(
				'occ_papel_invalido',
				__( 'O papel "Classificação de desfecho (Macnab)" só pode ser usado com Lista suspensa ou Múltipla escolha.', 'ortocoluna-care' )
			);
		}

		$opcoes = self::sanitize_options( $tipo, isset( $data['opcoes'] ) ? $data['opcoes'] : array() );

		if ( in_array( $tipo, self::option_types(), true ) && empty( $opcoes ) ) {
			return new WP_Error( 'occ_sem_opcoes', __( 'Adicione ao menos uma alternativa de resposta.', 'ortocoluna-care' ) );
		}

		$now = current_time( 'mysql' );

		$fields = array(
			'titulo'        => $titulo,
			'descricao'     => isset( $data['descricao'] ) ? sanitize_textarea_field( $data['descricao'] ) : '',
			'tipo'          => $tipo,
			'papel'         => $papel,
			'opcoes'        => wp_json_encode( $opcoes ),
			'obrigatoria'   => ! empty( $data['obrigatoria'] ) ? 1 : 0,
			'pontua'        => ! empty( $data['pontua'] ) ? 1 : 0,
			'ordem'         => isset( $data['ordem'] ) ? (int) $data['ordem'] : 0,
			'ativa'         => isset( $data['ativa'] ) ? ( $data['ativa'] ? 1 : 0 ) : 1,
			'atualizado_em' => $now,
		);

		$formats = array( '%s', '%s', '%s', '%s', '%s', '%d', '%d', '%d', '%d', '%s' );

		// Só pode existir uma pergunta ativa por papel especial.
		if ( '' !== $papel ) {
			self::clear_role( $papel, $id );
		}

		if ( $id > 0 ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$wpdb->update( $table, $fields, array( 'id' => $id ), $formats, array( '%d' ) );

			return $id;
		}

		$fields['criado_em'] = $now;
		$formats[]           = '%s';

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->insert( $table, $fields, $formats );

		return (int) $wpdb->insert_id;
	}

	/**
	 * Remove o papel especial de outras perguntas.
	 *
	 * @param string $papel   Papel.
	 * @param int    $keep_id ID que deve manter o papel.
	 */
	private static function clear_role( $papel, $keep_id = 0 ) {
		global $wpdb;

		$table = OCC_Install::questions_table();

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
		$wpdb->query(
			$wpdb->prepare(
				"UPDATE {$table} SET papel = '' WHERE papel = %s AND id <> %d",
				$papel,
				(int) $keep_id
			)
		);
	}

	/**
	 * Sanitiza as opções conforme o tipo do campo.
	 *
	 * @param string $tipo   Tipo do campo.
	 * @param mixed  $opcoes Opções brutas.
	 * @return array
	 */
	public static function sanitize_options( $tipo, $opcoes ) {
		if ( 'range' === $tipo ) {
			$opcoes = is_array( $opcoes ) ? $opcoes : array();
			$min    = isset( $opcoes['min'] ) ? (float) $opcoes['min'] : 0;
			$max    = isset( $opcoes['max'] ) ? (float) $opcoes['max'] : 10;

			if ( $max <= $min ) {
				$max = $min + 10;
			}

			$step   = isset( $opcoes['step'] ) ? (float) $opcoes['step'] : 1.0;
			$step   = $step > 0 ? $step : 1.0;
			$padrao = isset( $opcoes['padrao'] ) ? (float) $opcoes['padrao'] : ( $min + $max ) / 2;
			$padrao = max( $min, min( $max, $padrao ) );

			return array(
				'min'        => $min,
				'max'        => $max,
				'step'       => $step,
				'padrao'     => $padrao,
				'label_min'  => isset( $opcoes['label_min'] ) ? sanitize_text_field( $opcoes['label_min'] ) : '',
				'label_meio' => isset( $opcoes['label_meio'] ) ? sanitize_text_field( $opcoes['label_meio'] ) : '',
				'label_max'  => isset( $opcoes['label_max'] ) ? sanitize_text_field( $opcoes['label_max'] ) : '',
			);
		}

		if ( ! in_array( $tipo, self::option_types(), true ) ) {
			return array();
		}

		$clean = array();

		foreach ( (array) $opcoes as $option ) {
			if ( ! is_array( $option ) ) {
				continue;
			}

			$rotulo = isset( $option['rotulo'] ) ? sanitize_text_field( $option['rotulo'] ) : '';

			if ( '' === $rotulo ) {
				continue;
			}

			$valor = isset( $option['valor'] ) ? sanitize_text_field( $option['valor'] ) : '';

			if ( '' === $valor ) {
				$valor = $rotulo;
			}

			$pontos = isset( $option['pontos'] ) && '' !== $option['pontos'] ? (float) $option['pontos'] : null;

			$clean[] = array(
				'valor'  => $valor,
				'rotulo' => $rotulo,
				'pontos' => $pontos,
			);
		}

		return $clean;
	}

	/**
	 * Exclui uma pergunta. As respostas já registradas permanecem no histórico.
	 *
	 * @param int $id ID da pergunta.
	 * @return bool
	 */
	public static function delete( $id ) {
		global $wpdb;

		$table   = OCC_Install::questions_table();
		$answers = OCC_Install::answers_table();

		// Desvincula as respostas, preservando o texto da pergunta no histórico.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->update( $answers, array( 'question_id' => null ), array( 'question_id' => (int) $id ), array( '%d' ), array( '%d' ) );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return (bool) $wpdb->delete( $table, array( 'id' => (int) $id ), array( '%d' ) );
	}

	/**
	 * Ativa ou desativa uma pergunta.
	 *
	 * @param int  $id    ID.
	 * @param bool $ativa Novo estado.
	 */
	public static function set_active( $id, $ativa ) {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->update(
			OCC_Install::questions_table(),
			array(
				'ativa'         => $ativa ? 1 : 0,
				'atualizado_em' => current_time( 'mysql' ),
			),
			array( 'id' => (int) $id ),
			array( '%d', '%s' ),
			array( '%d' )
		);
	}

	/**
	 * Move uma pergunta para cima ou para baixo trocando a ordem com a vizinha.
	 *
	 * @param int    $id        ID da pergunta.
	 * @param string $direction 'up' ou 'down'.
	 */
	public static function move( $id, $direction ) {
		$questions = self::get_all();
		$index     = null;

		foreach ( $questions as $i => $question ) {
			if ( $question['id'] === (int) $id ) {
				$index = $i;
				break;
			}
		}

		if ( null === $index ) {
			return;
		}

		$target = 'up' === $direction ? $index - 1 : $index + 1;

		if ( $target < 0 || $target >= count( $questions ) ) {
			return;
		}

		$tmp                       = $questions[ $index ];
		$questions[ $index ]       = $questions[ $target ];
		$questions[ $target ]      = $tmp;

		self::reorder( wp_list_pluck( $questions, 'id' ) );
	}

	/**
	 * Regrava a coluna de ordem a partir de uma lista de IDs.
	 *
	 * @param array $ids IDs na ordem desejada.
	 */
	public static function reorder( $ids ) {
		global $wpdb;

		$table = OCC_Install::questions_table();
		$order = 10;

		foreach ( (array) $ids as $id ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$wpdb->update( $table, array( 'ordem' => $order ), array( 'id' => (int) $id ), array( '%d' ), array( '%d' ) );
			$order += 10;
		}
	}

	/**
	 * Busca a opção correspondente a um valor.
	 *
	 * @param array  $question Pergunta normalizada.
	 * @param string $valor    Valor enviado.
	 * @return array|null
	 */
	public static function find_option( $question, $valor ) {
		if ( ! in_array( $question['tipo'], self::option_types(), true ) ) {
			return null;
		}

		foreach ( $question['opcoes'] as $option ) {
			if ( (string) $option['valor'] === (string) $valor ) {
				return $option;
			}
		}

		return null;
	}

	/**
	 * Valida e normaliza a resposta enviada para uma pergunta.
	 *
	 * @param array $question Pergunta normalizada.
	 * @param mixed $raw      Valor enviado pelo formulário.
	 * @return array|WP_Error Array com valor, rotulo e pontos.
	 */
	public static function validate_answer( $question, $raw ) {
		$tipo        = $question['tipo'];
		$obrigatoria = ! empty( $question['obrigatoria'] );
		$empty       = ( null === $raw || '' === $raw || ( is_array( $raw ) && empty( $raw ) ) );

		if ( $empty ) {
			if ( $obrigatoria ) {
				/* translators: %s: enunciado da pergunta. */
				return new WP_Error( 'occ_resposta_obrigatoria', sprintf( __( 'Responda: %s', 'ortocoluna-care' ), $question['titulo'] ) );
			}

			return array(
				'valor'  => '',
				'rotulo' => '',
				'pontos' => null,
			);
		}

		if ( 'checkbox' === $tipo ) {
			$values  = is_array( $raw ) ? $raw : array( $raw );
			$valores = array();
			$rotulos = array();
			$pontos  = null;

			foreach ( $values as $value ) {
				$option = self::find_option( $question, $value );

				if ( ! $option ) {
					return new WP_Error( 'occ_opcao_invalida', __( 'Alternativa inválida selecionada.', 'ortocoluna-care' ) );
				}

				$valores[] = $option['valor'];
				$rotulos[] = $option['rotulo'];

				if ( null !== $option['pontos'] ) {
					$pontos = (float) $pontos + (float) $option['pontos'];
				}
			}

			return array(
				'valor'  => implode( '|', $valores ),
				'rotulo' => implode( '; ', $rotulos ),
				'pontos' => $question['pontua'] ? $pontos : null,
			);
		}

		if ( in_array( $tipo, array( 'select', 'radio' ), true ) ) {
			$option = self::find_option( $question, $raw );

			if ( ! $option ) {
				return new WP_Error( 'occ_opcao_invalida', __( 'Alternativa inválida selecionada.', 'ortocoluna-care' ) );
			}

			return array(
				'valor'  => $option['valor'],
				'rotulo' => $option['rotulo'],
				'pontos' => $question['pontua'] ? $option['pontos'] : null,
			);
		}

		if ( in_array( $tipo, array( 'range', 'number' ), true ) ) {
			if ( ! is_numeric( $raw ) ) {
				/* translators: %s: enunciado da pergunta. */
				return new WP_Error( 'occ_valor_invalido', sprintf( __( 'Valor numérico inválido em: %s', 'ortocoluna-care' ), $question['titulo'] ) );
			}

			$value = (float) $raw;

			if ( 'range' === $tipo ) {
				$min = (float) $question['opcoes']['min'];
				$max = (float) $question['opcoes']['max'];

				if ( $value < $min || $value > $max ) {
					/* translators: %s: enunciado da pergunta. */
					return new WP_Error( 'occ_valor_fora', sprintf( __( 'Valor fora da escala em: %s', 'ortocoluna-care' ), $question['titulo'] ) );
				}
			}

			$formatted = ( floor( $value ) === $value ) ? (string) (int) $value : (string) $value;

			return array(
				'valor'  => $formatted,
				'rotulo' => $formatted,
				'pontos' => $question['pontua'] ? $value : null,
			);
		}

		if ( 'date' === $tipo ) {
			$value = sanitize_text_field( $raw );

			if ( ! OCC_Helpers::is_valid_date( $value ) ) {
				/* translators: %s: enunciado da pergunta. */
				return new WP_Error( 'occ_data_invalida', sprintf( __( 'Data inválida em: %s', 'ortocoluna-care' ), $question['titulo'] ) );
			}

			return array(
				'valor'  => $value,
				'rotulo' => OCC_Helpers::date_br( $value ),
				'pontos' => null,
			);
		}

		$value = 'textarea' === $tipo ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );

		return array(
			'valor'  => $value,
			'rotulo' => $value,
			'pontos' => null,
		);
	}

	/**
	 * Nome do campo do formulário para uma pergunta.
	 *
	 * @param array $question Pergunta.
	 * @return string
	 */
	public static function field_name( $question ) {
		return 'q_' . (int) $question['id'];
	}
}
