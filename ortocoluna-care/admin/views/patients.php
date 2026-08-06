<?php
/**
 * Lista de pacientes e avaliações no wp-admin.
 *
 * @package OrtoColunaCare
 *
 * @var array $resultado   Resultado paginado de OCC_Patients::query().
 * @var array $evaluations Mapa patient_id => avaliações.
 * @var string $busca      Termo de busca.
 */

defined( 'ABSPATH' ) || exit;

$occ_periodos = OCC_Settings::get_periods();
$occ_pode_gerenciar = OCC_Helpers::current_user_can_manage();
?>
<div class="wrap occ-admin">
	<h1 class="wp-heading-inline"><?php esc_html_e( 'Pacientes e Avaliações', 'ortocoluna-care' ); ?></h1>
	<a class="page-title-action" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=occ_exportar_csv' ), 'occ_exportar_csv' ) ); ?>">
		<?php esc_html_e( 'Exportar CSV', 'ortocoluna-care' ); ?>
	</a>
	<hr class="wp-header-end">

	<?php OCC_Admin::render_notice(); ?>

	<div class="occ-resumo-cards">
		<div class="occ-resumo-card">
			<span><?php esc_html_e( 'Pacientes cadastrados', 'ortocoluna-care' ); ?></span>
			<strong><?php echo esc_html( OCC_Patients::count() ); ?></strong>
		</div>
		<div class="occ-resumo-card">
			<span><?php esc_html_e( 'Avaliações registradas', 'ortocoluna-care' ); ?></span>
			<strong><?php echo esc_html( OCC_Evaluations::count() ); ?></strong>
		</div>
		<div class="occ-resumo-card">
			<span><?php esc_html_e( 'Períodos configurados', 'ortocoluna-care' ); ?></span>
			<strong><?php echo esc_html( count( $occ_periodos ) ); ?></strong>
		</div>
	</div>

	<form method="get" style="margin:16px 0;">
		<input type="hidden" name="page" value="<?php echo esc_attr( OCC_Admin::SLUG_PACIENTES ); ?>">
		<p class="search-box">
			<label class="screen-reader-text" for="occ-busca-admin"><?php esc_html_e( 'Buscar paciente', 'ortocoluna-care' ); ?></label>
			<input type="search" id="occ-busca-admin" name="s" value="<?php echo esc_attr( $busca ); ?>" placeholder="<?php esc_attr_e( 'Nome ou CPF', 'ortocoluna-care' ); ?>">
			<?php submit_button( __( 'Buscar', 'ortocoluna-care' ), '', '', false ); ?>
		</p>
	</form>

	<table class="wp-list-table widefat fixed striped">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Paciente', 'ortocoluna-care' ); ?></th>
				<th style="width:140px;"><?php esc_html_e( 'CPF', 'ortocoluna-care' ); ?></th>
				<th style="width:70px;"><?php esc_html_e( 'Idade', 'ortocoluna-care' ); ?></th>
				<th><?php esc_html_e( 'Procedimento', 'ortocoluna-care' ); ?></th>
				<th style="width:300px;"><?php esc_html_e( 'Avaliações (período: dor)', 'ortocoluna-care' ); ?></th>
				<?php if ( $occ_pode_gerenciar ) : ?>
					<th style="width:90px;"><?php esc_html_e( 'Ações', 'ortocoluna-care' ); ?></th>
				<?php endif; ?>
			</tr>
		</thead>
		<tbody>
			<?php if ( empty( $resultado['itens'] ) ) : ?>
				<tr><td colspan="6"><?php esc_html_e( 'Nenhum paciente encontrado.', 'ortocoluna-care' ); ?></td></tr>
			<?php endif; ?>

			<?php foreach ( $resultado['itens'] as $occ_paciente ) : ?>
				<?php $occ_lista = isset( $evaluations[ $occ_paciente['id'] ] ) ? $evaluations[ $occ_paciente['id'] ] : array(); ?>
				<tr>
					<td>
						<strong><?php echo esc_html( $occ_paciente['nome'] ); ?></strong>
						<?php if ( '' !== $occ_paciente['diagnostico'] ) : ?>
							<div class="row-actions"><span><?php echo esc_html( wp_trim_words( $occ_paciente['diagnostico'], 14 ) ); ?></span></div>
						<?php endif; ?>
					</td>
					<td><?php echo esc_html( $occ_paciente['cpf_mascarado'] ); ?></td>
					<td><?php echo esc_html( null !== $occ_paciente['idade'] ? $occ_paciente['idade'] : '—' ); ?></td>
					<td><?php echo esc_html( $occ_paciente['procedimento'] ); ?></td>
					<td>
						<?php if ( empty( $occ_lista ) ) : ?>
							<span class="description"><?php esc_html_e( 'Sem avaliações', 'ortocoluna-care' ); ?></span>
						<?php else : ?>
							<?php foreach ( $occ_lista as $occ_avaliacao ) : ?>
								<span class="occ-tag">
									<?php echo esc_html( $occ_avaliacao['periodo_label'] ); ?>:
									<?php echo esc_html( null !== $occ_avaliacao['dor'] ? $occ_avaliacao['dor'] : '—' ); ?>
								</span>
							<?php endforeach; ?>
						<?php endif; ?>
					</td>
					<?php if ( $occ_pode_gerenciar ) : ?>
						<td>
							<a class="button button-small occ-excluir-paciente"
								href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=occ_excluir_paciente_admin&paciente=' . $occ_paciente['id'] ), 'occ_excluir_paciente_admin' ) ); ?>">
								<?php esc_html_e( 'Excluir', 'ortocoluna-care' ); ?>
							</a>
						</td>
					<?php endif; ?>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<?php if ( $resultado['paginas'] > 1 ) : ?>
		<div class="tablenav bottom">
			<div class="tablenav-pages">
				<?php
				echo wp_kses_post(
					paginate_links(
						array(
							'base'      => add_query_arg( 'paged', '%#%' ),
							'format'    => '',
							'current'   => $resultado['pagina'],
							'total'     => $resultado['paginas'],
							'prev_text' => '&laquo;',
							'next_text' => '&raquo;',
						)
					)
				);
				?>
			</div>
		</div>
	<?php endif; ?>

	<p class="description" style="margin-top:16px;">
		<?php esc_html_e( 'O painel completo, com gráficos e relatório de indicadores, fica na página do site onde você publicou o shortcode [occ_painel_medico].', 'ortocoluna-care' ); ?>
	</p>
</div>
