<?php
/**
 * Configurações: períodos de retorno, procedimentos e opções gerais.
 *
 * @package OrtoColunaCare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Leitura e escrita das opções do plugin.
 */
class OCC_Settings {

	const OPTION_PERIODS    = 'occ_periodos';
	const OPTION_PROCEDURES = 'occ_procedimentos';
	const OPTION_GENERAL    = 'occ_settings';

	/**
	 * Cria as opções padrão se ainda não existirem.
	 */
	public static function install_defaults() {
		if ( false === get_option( self::OPTION_PERIODS, false ) ) {
			update_option( self::OPTION_PERIODS, self::default_periods() );
		}

		if ( false === get_option( self::OPTION_PROCEDURES, false ) ) {
			update_option( self::OPTION_PROCEDURES, self::default_procedures_raw() );
		}

		if ( false === get_option( self::OPTION_GENERAL, false ) ) {
			update_option( self::OPTION_GENERAL, self::default_general() );
		}
	}

	/**
	 * Opções gerais padrão.
	 *
	 * @return array
	 */
	public static function default_general() {
		return array(
			'clinica_nome'         => 'OrtoColuna Care',
			'carregar_bootstrap'   => 1,
			'carregar_icones'      => 1,
			'exigir_nascimento'    => 0,
			'exigir_consentimento' => 1,
			'max_tentativas'       => 5,
			'janela_tentativas'    => 15,
			'sessao_minutos'       => 60,
			'permitir_reenvio'     => 0,
			'remover_dados'        => 0,
			'texto_consentimento'  =>'Autorizo o registro das minhas respostas para acompanhamento clínico da minha recuperação, conforme a Política de Privacidade da clínica.',
		);
	}

	/**
	 * Retorna as opções gerais já mescladas com os padrões.
	 *
	 * @return array
	 */
	public static function get_general() {
		$saved = get_option( self::OPTION_GENERAL, array() );

		if ( ! is_array( $saved ) ) {
			$saved = array();
		}

		return wp_parse_args( $saved, self::default_general() );
	}

	/**
	 * Lê uma opção geral específica.
	 *
	 * @param string $key     Chave.
	 * @param mixed  $default Valor padrão.
	 * @return mixed
	 */
	public static function get( $key, $default = null ) {
		$general = self::get_general();

		return array_key_exists( $key, $general ) ? $general[ $key ] : $default;
	}

	/**
	 * Salva as opções gerais.
	 *
	 * @param array $values Valores já sanitizados.
	 */
	public static function update_general( $values ) {
		update_option( self::OPTION_GENERAL, wp_parse_args( $values, self::default_general() ) );
	}

	/**
	 * Períodos de retorno padrão.
	 *
	 * @return array
	 */
	public static function default_periods() {
		return array(
			array(
				'slug'  => 'pre',
				'label' => 'Pré-Procedimento',
			),
			array(
				'slug'  => '2m',
				'label' => '2º Mês',
			),
			array(
				'slug'  => '3m',
				'label' => '3º Mês',
			),
			array(
				'slug'  => '6m',
				'label' => '6º Mês',
			),
			array(
				'slug'  => '12m',
				'label' => '12º Mês',
			),
		);
	}

	/**
	 * Lista de períodos configurados, com a ordem preservada.
	 *
	 * @return array Lista de arrays com slug, label e ordem.
	 */
	public static function get_periods() {
		$periods = get_option( self::OPTION_PERIODS, array() );

		if ( ! is_array( $periods ) || empty( $periods ) ) {
			$periods = self::default_periods();
		}

		$out   = array();
		$order = 0;

		foreach ( $periods as $period ) {
			if ( empty( $period['slug'] ) || empty( $period['label'] ) ) {
				continue;
			}

			$out[] = array(
				'slug'  => sanitize_key( $period['slug'] ),
				'label' => (string) $period['label'],
				'ordem' => $order,
			);

			$order++;
		}

		return $out;
	}

	/**
	 * Salva a lista de períodos.
	 *
	 * @param array $periods Lista bruta de períodos.
	 */
	public static function update_periods( $periods ) {
		$clean = array();
		$seen  = array();

		foreach ( (array) $periods as $period ) {
			$label = isset( $period['label'] ) ? sanitize_text_field( $period['label'] ) : '';

			if ( '' === $label ) {
				continue;
			}

			$slug = isset( $period['slug'] ) ? sanitize_key( $period['slug'] ) : '';

			if ( '' === $slug ) {
				$slug = sanitize_key( sanitize_title( $label ) );
			}

			if ( '' === $slug || isset( $seen[ $slug ] ) ) {
				continue;
			}

			$seen[ $slug ] = true;
			$clean[]       = array(
				'slug'  => $slug,
				'label' => $label,
			);
		}

		if ( empty( $clean ) ) {
			$clean = self::default_periods();
		}

		update_option( self::OPTION_PERIODS, $clean );
	}

	/**
	 * Busca um período pelo slug.
	 *
	 * @param string $slug Slug do período.
	 * @return array|null
	 */
	public static function get_period( $slug ) {
		$slug = sanitize_key( $slug );

		foreach ( self::get_periods() as $period ) {
			if ( $period['slug'] === $slug ) {
				return $period;
			}
		}

		return null;
	}

	/**
	 * Texto padrão da lista de procedimentos (grupos com "## ").
	 *
	 * @return string
	 */
	public static function default_procedures_raw() {
		return "## Bloqueios e Terapias Minimamente Invasivas\n"
			. "Bloqueio Facetário Cervical\n"
			. "Bloqueio Facetário com Ortobiológico\n"
			. "Bloqueio Epidural\n"
			. "Denervação Facetária Lombar\n"
			. "## PEMF (Campos Eletromagnéticos Pulsados)\n"
			. "PEMF Pós-bloqueio\n"
			. "PEMF Pós-hérnia\n"
			. "PEMF Pós-artrodese\n"
			. "## Cirurgia Endoscópica e UBE\n"
			. "Endoscopia + Estenose\n"
			. "Endoscopia Lombar Hérnia de Disco\n"
			. "Endoscopia Cervical Foraminotomia\n"
			. "UBE Estenose Lombar\n"
			. "## Artrodeses e Cirurgias Abertas/MIS\n"
			. "Artrodese MIS TLIF\n"
			. "Artrodese OLIF\n"
			. "Escoliose Artrodese\n"
			. "Artrodese Anterior Cervical";
	}

	/**
	 * Texto bruto da lista de procedimentos.
	 *
	 * @return string
	 */
	public static function get_procedures_raw() {
		$raw = get_option( self::OPTION_PROCEDURES, '' );

		if ( ! is_string( $raw ) || '' === trim( $raw ) ) {
			$raw = self::default_procedures_raw();
		}

		return $raw;
	}

	/**
	 * Salva a lista de procedimentos.
	 *
	 * @param string $raw Texto com uma opção por linha.
	 */
	public static function update_procedures( $raw ) {
		update_option( self::OPTION_PROCEDURES, sanitize_textarea_field( $raw ) );
	}

	/**
	 * Procedimentos agrupados para montar o <select> com <optgroup>.
	 *
	 * @return array Lista de arrays com 'grupo' e 'itens'.
	 */
	public static function get_procedure_groups() {
		$lines  = preg_split( '/\r\n|\r|\n/', self::get_procedures_raw() );
		$groups = array();
		$curr   = array(
			'grupo' => '',
			'itens' => array(),
		);

		foreach ( $lines as $line ) {
			$line = trim( $line );

			if ( '' === $line ) {
				continue;
			}

			if ( 0 === strpos( $line, '##' ) ) {
				if ( ! empty( $curr['itens'] ) ) {
					$groups[] = $curr;
				}

				$curr = array(
					'grupo' => trim( substr( $line, 2 ) ),
					'itens' => array(),
				);
				continue;
			}

			$curr['itens'][] = $line;
		}

		if ( ! empty( $curr['itens'] ) ) {
			$groups[] = $curr;
		}

		return $groups;
	}

	/**
	 * Lista simples com todos os procedimentos.
	 *
	 * @return array
	 */
	public static function get_procedures_flat() {
		$flat = array();

		foreach ( self::get_procedure_groups() as $group ) {
			foreach ( $group['itens'] as $item ) {
				$flat[] = $item;
			}
		}

		return $flat;
	}

	/**
	 * Classificações Macnab consideradas sucesso nos indicadores.
	 *
	 * @return array
	 */
	public static function success_outcomes() {
		return apply_filters( 'occ_success_outcomes', array( 'Excelente', 'Bom' ) );
	}
}
