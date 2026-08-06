<?php
/**
 * Plugin Name:       OrtoColuna Care - Avaliação de Pacientes
 * Plugin URI:        https://github.com/devbruno369/testesapp
 * Description:       Portal de avaliação longitudinal pós-procedimento. O paciente se identifica pelo CPF, faz o cadastro uma única vez e responde o questionário a cada período de retorno. Inclui shortcode para o paciente, shortcode do painel médico e área administrativa para gerenciar as perguntas.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            OrtoColuna Care
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       ortocoluna-care
 * Domain Path:       /languages
 *
 * @package OrtoColunaCare
 */

defined( 'ABSPATH' ) || exit;

define( 'OCC_VERSION', '1.0.0' );
define( 'OCC_PLUGIN_FILE', __FILE__ );
define( 'OCC_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'OCC_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'OCC_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

require_once OCC_PLUGIN_DIR . 'includes/class-occ-helpers.php';
require_once OCC_PLUGIN_DIR . 'includes/class-occ-install.php';
require_once OCC_PLUGIN_DIR . 'includes/class-occ-settings.php';
require_once OCC_PLUGIN_DIR . 'includes/class-occ-questions.php';
require_once OCC_PLUGIN_DIR . 'includes/class-occ-patients.php';
require_once OCC_PLUGIN_DIR . 'includes/class-occ-evaluations.php';
require_once OCC_PLUGIN_DIR . 'includes/class-occ-reports.php';
require_once OCC_PLUGIN_DIR . 'includes/class-occ-session.php';
require_once OCC_PLUGIN_DIR . 'includes/class-occ-assets.php';
require_once OCC_PLUGIN_DIR . 'includes/class-occ-ajax.php';
require_once OCC_PLUGIN_DIR . 'includes/class-occ-shortcodes.php';

if ( is_admin() ) {
	require_once OCC_PLUGIN_DIR . 'admin/class-occ-admin.php';
}

register_activation_hook( __FILE__, array( 'OCC_Install', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'OCC_Install', 'deactivate' ) );

/**
 * Boot the plugin.
 */
function occ_bootstrap() {
	load_plugin_textdomain( 'ortocoluna-care', false, dirname( OCC_PLUGIN_BASENAME ) . '/languages' );

	OCC_Install::maybe_upgrade();
	OCC_Assets::init();
	OCC_Ajax::init();
	OCC_Shortcodes::init();

	if ( is_admin() ) {
		OCC_Admin::init();
	}
}
add_action( 'plugins_loaded', 'occ_bootstrap' );
