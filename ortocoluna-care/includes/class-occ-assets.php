<?php
/**
 * Registro e carregamento de CSS/JS no front-end.
 *
 * @package OrtoColunaCare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Assets do plugin.
 */
class OCC_Assets {

	const BOOTSTRAP_VERSION = '5.3.2';
	const ICONS_VERSION     = '1.11.1';
	const CHARTJS_VERSION   = '4.4.1';

	/**
	 * Registra os hooks.
	 */
	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register' ) );
	}

	/**
	 * Registra (sem enfileirar) todos os handles.
	 */
	public static function register() {
		$general = OCC_Settings::get_general();

		if ( ! empty( $general['carregar_bootstrap'] ) ) {
			wp_register_style(
				'occ-bootstrap',
				'https://cdn.jsdelivr.net/npm/bootstrap@' . self::BOOTSTRAP_VERSION . '/dist/css/bootstrap.min.css',
				array(),
				self::BOOTSTRAP_VERSION
			);

			wp_register_script(
				'occ-bootstrap',
				'https://cdn.jsdelivr.net/npm/bootstrap@' . self::BOOTSTRAP_VERSION . '/dist/js/bootstrap.bundle.min.js',
				array(),
				self::BOOTSTRAP_VERSION,
				true
			);
		}

		if ( ! empty( $general['carregar_icones'] ) ) {
			wp_register_style(
				'occ-bootstrap-icons',
				'https://cdn.jsdelivr.net/npm/bootstrap-icons@' . self::ICONS_VERSION . '/font/bootstrap-icons.css',
				array(),
				self::ICONS_VERSION
			);
		}

		wp_register_script(
			'occ-chartjs',
			'https://cdn.jsdelivr.net/npm/chart.js@' . self::CHARTJS_VERSION . '/dist/chart.umd.min.js',
			array(),
			self::CHARTJS_VERSION,
			true
		);

		wp_register_style(
			'occ-front',
			OCC_PLUGIN_URL . 'assets/css/occ-front.css',
			self::style_deps(),
			OCC_VERSION
		);

		wp_register_script(
			'occ-portal',
			OCC_PLUGIN_URL . 'assets/js/occ-portal.js',
			self::script_deps(),
			OCC_VERSION,
			true
		);

		wp_register_script(
			'occ-painel',
			OCC_PLUGIN_URL . 'assets/js/occ-painel.js',
			array_merge( self::script_deps(), array( 'occ-chartjs' ) ),
			OCC_VERSION,
			true
		);
	}

	/**
	 * Dependências de estilo conforme as configurações.
	 *
	 * @return array
	 */
	private static function style_deps() {
		$deps    = array();
		$general = OCC_Settings::get_general();

		if ( ! empty( $general['carregar_bootstrap'] ) ) {
			$deps[] = 'occ-bootstrap';
		}

		if ( ! empty( $general['carregar_icones'] ) ) {
			$deps[] = 'occ-bootstrap-icons';
		}

		return $deps;
	}

	/**
	 * Dependências de script conforme as configurações.
	 *
	 * @return array
	 */
	private static function script_deps() {
		$general = OCC_Settings::get_general();

		return ! empty( $general['carregar_bootstrap'] ) ? array( 'occ-bootstrap' ) : array();
	}

	/**
	 * Enfileira os assets do portal do paciente.
	 */
	public static function enqueue_portal() {
		wp_enqueue_style( 'occ-front' );
		wp_enqueue_script( 'occ-portal' );

		wp_localize_script(
			'occ-portal',
			'OCC_PORTAL',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'occ_portal' ),
				'i18n'    => array(
					'erroGenerico' => __( 'Não foi possível concluir a operação. Tente novamente.', 'ortocoluna-care' ),
					'processando'  => __( 'Processando...', 'ortocoluna-care' ),
					'sucesso'      => __( 'Sua avaliação foi registrada com sucesso!', 'ortocoluna-care' ),
					'semRegistros' => __( 'Nenhum registro encontrado. Realize sua primeira avaliação ao lado!', 'ortocoluna-care' ),
					'concluido'    => __( 'Todos os períodos de retorno já foram concluídos!', 'ortocoluna-care' ),
					'registros'    => __( 'registro(s)', 'ortocoluna-care' ),
				),
			)
		);
	}

	/**
	 * Enfileira os assets do painel médico.
	 */
	public static function enqueue_painel() {
		wp_enqueue_style( 'occ-front' );
		wp_enqueue_script( 'occ-chartjs' );
		wp_enqueue_script( 'occ-painel' );

		wp_localize_script(
			'occ-painel',
			'OCC_PAINEL',
			array(
				'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
				'nonce'        => wp_create_nonce( 'occ_painel' ),
				'clinica'      => OCC_Settings::get( 'clinica_nome', 'OrtoColuna Care' ),
				'bootstrapCss' => 'https://cdn.jsdelivr.net/npm/bootstrap@' . self::BOOTSTRAP_VERSION . '/dist/css/bootstrap.min.css',
				'i18n'    => array(
					'erroGenerico'  => __( 'Não foi possível carregar os dados.', 'ortocoluna-care' ),
					'semPacientes'  => __( 'Nenhum paciente encontrado.', 'ortocoluna-care' ),
					'semHistorico'  => __( 'Nenhum histórico de avaliação registrado.', 'ortocoluna-care' ),
					'carregando'    => __( 'Carregando...', 'ortocoluna-care' ),
					'anterior'      => __( 'Anterior', 'ortocoluna-care' ),
					'proximo'       => __( 'Próximo', 'ortocoluna-care' ),
					'pacientes'     => __( 'paciente(s)', 'ortocoluna-care' ),
					'confirmarExcl' => __( 'Excluir definitivamente este paciente e todo o seu histórico?', 'ortocoluna-care' ),
				),
			)
		);
	}
}
