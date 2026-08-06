<?php
/**
 * Rotina de desinstalação.
 *
 * Por padrão os dados clínicos são preservados. Marque
 * "Apagar pacientes, avaliações e perguntas ao excluir o plugin"
 * em Avaliações → Configurações para remover tudo.
 *
 * @package OrtoColunaCare
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

global $wpdb;

$occ_settings = get_option( 'occ_settings', array() );
$occ_apagar   = is_array( $occ_settings ) && ! empty( $occ_settings['remover_dados'] );

if ( $occ_apagar ) {
	$occ_tabelas = array(
		$wpdb->prefix . 'occ_answers',
		$wpdb->prefix . 'occ_evaluations',
		$wpdb->prefix . 'occ_questions',
		$wpdb->prefix . 'occ_patients',
	);

	foreach ( $occ_tabelas as $occ_tabela ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
		$wpdb->query( "DROP TABLE IF EXISTS {$occ_tabela}" );
	}

	delete_option( 'occ_periodos' );
	delete_option( 'occ_procedimentos' );
	delete_option( 'occ_settings' );
	delete_option( 'occ_questions_seeded' );
	delete_option( 'occ_db_version' );

	remove_role( 'occ_medico' );

	$occ_admin = get_role( 'administrator' );

	if ( $occ_admin ) {
		$occ_admin->remove_cap( 'occ_view_reports' );
		$occ_admin->remove_cap( 'occ_manage_evaluations' );
	}
}

// Limpa as sessões temporárias de pacientes em qualquer cenário.
// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
$wpdb->query(
	$wpdb->prepare(
		"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
		$wpdb->esc_like( '_transient_occ_sess_' ) . '%',
		$wpdb->esc_like( '_transient_timeout_occ_sess_' ) . '%'
	)
);
