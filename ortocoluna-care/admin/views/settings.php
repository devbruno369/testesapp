<?php
/**
 * Tela de configurações: períodos, procedimentos e opções gerais.
 *
 * @package OrtoColunaCare
 *
 * @var array  $general    Opções gerais.
 * @var array  $periods    Períodos de retorno.
 * @var string $procedures Lista de procedimentos (texto).
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="wrap occ-admin">
	<h1><?php esc_html_e( 'Configurações — Avaliação de Pacientes', 'ortocoluna-care' ); ?></h1>

	<?php OCC_Admin::render_notice(); ?>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php wp_nonce_field( 'occ_salvar_configuracoes' ); ?>
		<input type="hidden" name="action" value="occ_salvar_configuracoes">

		<h2><?php esc_html_e( 'Períodos de retorno', 'ortocoluna-care' ); ?></h2>
		<p class="description">
			<?php esc_html_e( 'A ordem define a sequência que o paciente segue: a cada acesso ele responde apenas o próximo período ainda pendente. O identificador é gravado no banco — evite alterá-lo depois que já houver respostas.', 'ortocoluna-care' ); ?>
		</p>

		<table class="widefat striped" id="occ-tabela-periodos" style="max-width:760px;">
			<thead>
				<tr>
					<th style="width:200px;"><?php esc_html_e( 'Identificador', 'ortocoluna-care' ); ?></th>
					<th><?php esc_html_e( 'Nome exibido', 'ortocoluna-care' ); ?></th>
					<th style="width:90px;"></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $periods as $occ_i => $occ_periodo ) : ?>
					<tr class="occ-linha-periodo">
						<td><input type="text" name="periodos[<?php echo esc_attr( $occ_i ); ?>][slug]" value="<?php echo esc_attr( $occ_periodo['slug'] ); ?>" class="widefat"></td>
						<td><input type="text" name="periodos[<?php echo esc_attr( $occ_i ); ?>][label]" value="<?php echo esc_attr( $occ_periodo['label'] ); ?>" class="widefat"></td>
						<td><button type="button" class="button-link delete occ-remover-periodo"><?php esc_html_e( 'Remover', 'ortocoluna-care' ); ?></button></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<p><button type="button" class="button" id="occ-adicionar-periodo"><?php esc_html_e( '+ Adicionar período', 'ortocoluna-care' ); ?></button></p>

		<hr>

		<h2><?php esc_html_e( 'Procedimentos', 'ortocoluna-care' ); ?></h2>
		<p class="description">
			<?php esc_html_e( 'Uma opção por linha. Para criar um grupo no menu suspenso, comece a linha com ## — por exemplo: ## Artrodeses.', 'ortocoluna-care' ); ?>
		</p>
		<textarea name="procedimentos" rows="16" class="large-text code"><?php echo esc_textarea( $procedures ); ?></textarea>

		<hr>

		<h2><?php esc_html_e( 'Opções gerais', 'ortocoluna-care' ); ?></h2>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="occ-clinica"><?php esc_html_e( 'Nome da clínica', 'ortocoluna-care' ); ?></label></th>
				<td>
					<input type="text" id="occ-clinica" name="clinica_nome" class="regular-text" value="<?php echo esc_attr( $general['clinica_nome'] ); ?>">
					<p class="description"><?php esc_html_e( 'Aparece no cabeçalho dos relatórios impressos.', 'ortocoluna-care' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Estilos', 'ortocoluna-care' ); ?></th>
				<td>
					<label><input type="checkbox" name="carregar_bootstrap" value="1" <?php checked( $general['carregar_bootstrap'], 1 ); ?>> <?php esc_html_e( 'Carregar o Bootstrap 5 (desmarque se o seu tema já usa Bootstrap)', 'ortocoluna-care' ); ?></label><br>
					<label><input type="checkbox" name="carregar_icones" value="1" <?php checked( $general['carregar_icones'], 1 ); ?>> <?php esc_html_e( 'Carregar os Bootstrap Icons', 'ortocoluna-care' ); ?></label>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Acesso do paciente', 'ortocoluna-care' ); ?></th>
				<td>
					<label><input type="checkbox" name="exigir_nascimento" value="1" <?php checked( $general['exigir_nascimento'], 1 ); ?>> <?php esc_html_e( 'Exigir data de nascimento junto com o CPF', 'ortocoluna-care' ); ?></label>
					<p class="description">
						<?php esc_html_e( 'Recomendado. O CPF sozinho não é um segredo: qualquer pessoa que o conheça consegue abrir o histórico clínico do paciente. Com esta opção ativa, é preciso acertar CPF e data de nascimento.', 'ortocoluna-care' ); ?>
					</p>
					<br>
					<label><input type="checkbox" name="permitir_reenvio" value="1" <?php checked( $general['permitir_reenvio'], 1 ); ?>> <?php esc_html_e( 'Permitir mais de uma resposta para o mesmo período', 'ortocoluna-care' ); ?></label>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Limite de tentativas', 'ortocoluna-care' ); ?></th>
				<td>
					<label><?php esc_html_e( 'Tentativas', 'ortocoluna-care' ); ?> <input type="number" min="0" name="max_tentativas" value="<?php echo esc_attr( $general['max_tentativas'] ); ?>" class="small-text"></label>
					<label><?php esc_html_e( 'a cada', 'ortocoluna-care' ); ?> <input type="number" min="1" max="120" name="janela_tentativas" value="<?php echo esc_attr( $general['janela_tentativas'] ); ?>" class="small-text"> <?php esc_html_e( 'minutos', 'ortocoluna-care' ); ?></label>
					<p class="description"><?php esc_html_e( 'Bloqueia tentativas repetidas de adivinhar CPFs a partir do mesmo IP. Use 0 para desativar.', 'ortocoluna-care' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="occ-sessao"><?php esc_html_e( 'Duração da sessão', 'ortocoluna-care' ); ?></label></th>
				<td>
					<input type="number" id="occ-sessao" min="5" max="480" name="sessao_minutos" value="<?php echo esc_attr( $general['sessao_minutos'] ); ?>" class="small-text"> <?php esc_html_e( 'minutos', 'ortocoluna-care' ); ?>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Desinstalação', 'ortocoluna-care' ); ?></th>
				<td>
					<label><input type="checkbox" name="remover_dados" value="1" <?php checked( $general['remover_dados'], 1 ); ?>> <?php esc_html_e( 'Apagar pacientes, avaliações e perguntas ao excluir o plugin', 'ortocoluna-care' ); ?></label>
					<p class="description"><?php esc_html_e( 'Desmarcado (padrão), os dados clínicos permanecem no banco mesmo se o plugin for removido.', 'ortocoluna-care' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="occ-consentimento"><?php esc_html_e( 'Consentimento', 'ortocoluna-care' ); ?></label></th>
				<td>
					<label><input type="checkbox" name="exigir_consentimento" value="1" <?php checked( $general['exigir_consentimento'], 1 ); ?>> <?php esc_html_e( 'Exigir aceite do termo no cadastro', 'ortocoluna-care' ); ?></label>
					<textarea id="occ-consentimento" name="texto_consentimento" rows="3" class="large-text"><?php echo esc_textarea( $general['texto_consentimento'] ); ?></textarea>
				</td>
			</tr>
		</table>

		<?php submit_button( __( 'Salvar configurações', 'ortocoluna-care' ) ); ?>
	</form>
</div>
