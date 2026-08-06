<?php
/**
 * Tela de listagem das perguntas do questionário.
 *
 * @package OrtoColunaCare
 *
 * @var array $questions Perguntas cadastradas.
 */

defined( 'ABSPATH' ) || exit;

$occ_tipos  = OCC_Questions::types();
$occ_papeis = OCC_Questions::roles();
$occ_total  = count( $questions );
?>
<div class="wrap occ-admin">
	<h1 class="wp-heading-inline"><?php esc_html_e( 'Perguntas do Questionário', 'ortocoluna-care' ); ?></h1>
	<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . OCC_Admin::SLUG_PERGUNTAS . '&acao=nova' ) ); ?>" class="page-title-action">
		<?php esc_html_e( 'Adicionar pergunta', 'ortocoluna-care' ); ?>
	</a>
	<hr class="wp-header-end">

	<?php OCC_Admin::render_notice(); ?>

	<p class="description">
		<?php esc_html_e( 'Estas perguntas aparecem para o paciente a cada período de retorno, na ordem definida abaixo. Perguntas desativadas somem do formulário, mas as respostas já registradas continuam no histórico.', 'ortocoluna-care' ); ?>
	</p>

	<table class="wp-list-table widefat fixed striped">
		<thead>
			<tr>
				<th style="width:70px;"><?php esc_html_e( 'Ordem', 'ortocoluna-care' ); ?></th>
				<th><?php esc_html_e( 'Enunciado', 'ortocoluna-care' ); ?></th>
				<th style="width:180px;"><?php esc_html_e( 'Tipo', 'ortocoluna-care' ); ?></th>
				<th style="width:200px;"><?php esc_html_e( 'Papel especial', 'ortocoluna-care' ); ?></th>
				<th style="width:110px;"><?php esc_html_e( 'Alternativas', 'ortocoluna-care' ); ?></th>
				<th style="width:100px;"><?php esc_html_e( 'Situação', 'ortocoluna-care' ); ?></th>
				<th style="width:240px;"><?php esc_html_e( 'Ações', 'ortocoluna-care' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php if ( empty( $questions ) ) : ?>
				<tr>
					<td colspan="7">
						<?php esc_html_e( 'Nenhuma pergunta cadastrada ainda.', 'ortocoluna-care' ); ?>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . OCC_Admin::SLUG_PERGUNTAS . '&acao=nova' ) ); ?>"><?php esc_html_e( 'Adicionar a primeira.', 'ortocoluna-care' ); ?></a>
					</td>
				</tr>
			<?php endif; ?>

			<?php foreach ( $questions as $occ_i => $occ_q ) : ?>
				<?php
				$occ_editar   = admin_url( 'admin.php?page=' . OCC_Admin::SLUG_PERGUNTAS . '&acao=editar&pergunta=' . $occ_q['id'] );
				$occ_excluir  = wp_nonce_url( admin_url( 'admin-post.php?action=occ_excluir_pergunta&pergunta=' . $occ_q['id'] ), 'occ_excluir_pergunta' );
				$occ_alternar = wp_nonce_url( admin_url( 'admin-post.php?action=occ_alternar_pergunta&pergunta=' . $occ_q['id'] ), 'occ_alternar_pergunta' );
				$occ_subir    = wp_nonce_url( admin_url( 'admin-post.php?action=occ_mover_pergunta&direcao=up&pergunta=' . $occ_q['id'] ), 'occ_mover_pergunta' );
				$occ_descer   = wp_nonce_url( admin_url( 'admin-post.php?action=occ_mover_pergunta&direcao=down&pergunta=' . $occ_q['id'] ), 'occ_mover_pergunta' );
				?>
				<tr>
					<td>
						<?php if ( $occ_i > 0 ) : ?>
							<a href="<?php echo esc_url( $occ_subir ); ?>" title="<?php esc_attr_e( 'Subir', 'ortocoluna-care' ); ?>">&uarr;</a>
						<?php endif; ?>
						<?php if ( $occ_i < $occ_total - 1 ) : ?>
							<a href="<?php echo esc_url( $occ_descer ); ?>" title="<?php esc_attr_e( 'Descer', 'ortocoluna-care' ); ?>">&darr;</a>
						<?php endif; ?>
					</td>
					<td>
						<strong><a href="<?php echo esc_url( $occ_editar ); ?>"><?php echo esc_html( $occ_q['titulo'] ); ?></a></strong>
						<?php if ( '' !== $occ_q['descricao'] ) : ?>
							<div class="row-actions"><span><?php echo esc_html( $occ_q['descricao'] ); ?></span></div>
						<?php endif; ?>
						<?php if ( $occ_q['obrigatoria'] ) : ?>
							<span class="occ-tag occ-tag-req"><?php esc_html_e( 'obrigatória', 'ortocoluna-care' ); ?></span>
						<?php endif; ?>
						<?php if ( $occ_q['pontua'] ) : ?>
							<span class="occ-tag"><?php esc_html_e( 'pontua', 'ortocoluna-care' ); ?></span>
						<?php endif; ?>
					</td>
					<td><?php echo esc_html( isset( $occ_tipos[ $occ_q['tipo'] ] ) ? $occ_tipos[ $occ_q['tipo'] ] : $occ_q['tipo'] ); ?></td>
					<td>
						<?php if ( '' === $occ_q['papel'] ) : ?>
							<span class="description">—</span>
						<?php else : ?>
							<span class="occ-tag occ-tag-papel"><?php echo esc_html( 'vas' === $occ_q['papel'] ? __( 'Nível de dor (VAS)', 'ortocoluna-care' ) : __( 'Desfecho (Macnab)', 'ortocoluna-care' ) ); ?></span>
						<?php endif; ?>
					</td>
					<td>
						<?php
						if ( 'range' === $occ_q['tipo'] ) {
							echo esc_html( $occ_q['opcoes']['min'] . ' – ' . $occ_q['opcoes']['max'] );
						} elseif ( in_array( $occ_q['tipo'], OCC_Questions::option_types(), true ) ) {
							echo esc_html( count( $occ_q['opcoes'] ) );
						} else {
							echo '—';
						}
						?>
					</td>
					<td>
						<?php if ( $occ_q['ativa'] ) : ?>
							<span class="occ-status occ-status-on"><?php esc_html_e( 'Ativa', 'ortocoluna-care' ); ?></span>
						<?php else : ?>
							<span class="occ-status occ-status-off"><?php esc_html_e( 'Inativa', 'ortocoluna-care' ); ?></span>
						<?php endif; ?>
					</td>
					<td>
						<a class="button button-small" href="<?php echo esc_url( $occ_editar ); ?>"><?php esc_html_e( 'Editar', 'ortocoluna-care' ); ?></a>
						<a class="button button-small" href="<?php echo esc_url( $occ_alternar ); ?>">
							<?php echo $occ_q['ativa'] ? esc_html__( 'Desativar', 'ortocoluna-care' ) : esc_html__( 'Ativar', 'ortocoluna-care' ); ?>
						</a>
						<a class="button button-small occ-excluir-pergunta" href="<?php echo esc_url( $occ_excluir ); ?>"><?php esc_html_e( 'Excluir', 'ortocoluna-care' ); ?></a>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<div class="card occ-card" style="margin-top:24px;max-width:none;">
		<h2><?php esc_html_e( 'Como publicar as telas', 'ortocoluna-care' ); ?></h2>
		<table class="widefat striped">
			<tbody>
				<tr>
					<td style="width:280px;"><code>[occ_portal_paciente]</code></td>
					<td><?php esc_html_e( 'Página pública do paciente: identificação por CPF, cadastro no primeiro acesso, questionário do período e histórico.', 'ortocoluna-care' ); ?></td>
				</tr>
				<tr>
					<td><code>[occ_painel_medico]</code></td>
					<td><?php esc_html_e( 'Painel do médico: lista de pacientes, prontuário com curva de dor e relatório global de indicadores. Exige login com permissão.', 'ortocoluna-care' ); ?></td>
				</tr>
				<tr>
					<td><code>[occ_formulario_avaliacao]</code></td>
					<td><?php esc_html_e( 'Formulário completo para a equipe clínica registrar a avaliação em nome do paciente. Exige login com permissão.', 'ortocoluna-care' ); ?></td>
				</tr>
			</tbody>
		</table>
	</div>
</div>
