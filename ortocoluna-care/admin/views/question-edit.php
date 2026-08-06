<?php
/**
 * Formulário de criação/edição de pergunta.
 *
 * @package OrtoColunaCare
 *
 * @var array|null $question Pergunta em edição (null para nova).
 */

defined( 'ABSPATH' ) || exit;

$occ_tipos  = OCC_Questions::types();
$occ_papeis = OCC_Questions::roles();

$occ_q = wp_parse_args(
	(array) $question,
	array(
		'id'          => 0,
		'titulo'      => '',
		'descricao'   => '',
		'tipo'        => 'select',
		'papel'       => '',
		'opcoes'      => array(),
		'obrigatoria' => 1,
		'pontua'      => 1,
		'ordem'       => 0,
		'ativa'       => 1,
	)
);

$occ_range = wp_parse_args(
	'range' === $occ_q['tipo'] && is_array( $occ_q['opcoes'] ) ? $occ_q['opcoes'] : array(),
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

$occ_lista = in_array( $occ_q['tipo'], OCC_Questions::option_types(), true ) && is_array( $occ_q['opcoes'] ) ? $occ_q['opcoes'] : array();
?>
<div class="wrap occ-admin">
	<h1><?php echo $occ_q['id'] ? esc_html__( 'Editar pergunta', 'ortocoluna-care' ) : esc_html__( 'Nova pergunta', 'ortocoluna-care' ); ?></h1>

	<?php OCC_Admin::render_notice(); ?>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="occ-form-pergunta">
		<?php wp_nonce_field( 'occ_salvar_pergunta' ); ?>
		<input type="hidden" name="action" value="occ_salvar_pergunta">
		<input type="hidden" name="id" value="<?php echo esc_attr( $occ_q['id'] ); ?>">
		<input type="hidden" name="ordem" value="<?php echo esc_attr( $occ_q['ordem'] ); ?>">

		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="occ-titulo"><?php esc_html_e( 'Enunciado', 'ortocoluna-care' ); ?></label></th>
				<td>
					<input name="titulo" id="occ-titulo" type="text" class="regular-text" value="<?php echo esc_attr( $occ_q['titulo'] ); ?>" required style="width:100%;max-width:640px;">
					<p class="description"><?php esc_html_e( 'Ex.: "Seção 1: Intensidade da Dor".', 'ortocoluna-care' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="occ-descricao"><?php esc_html_e( 'Texto de apoio', 'ortocoluna-care' ); ?></label></th>
				<td>
					<textarea name="descricao" id="occ-descricao" rows="2" class="large-text"><?php echo esc_textarea( $occ_q['descricao'] ); ?></textarea>
					<p class="description"><?php esc_html_e( 'Opcional. Aparece abaixo do enunciado.', 'ortocoluna-care' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="occ-tipo"><?php esc_html_e( 'Tipo de resposta', 'ortocoluna-care' ); ?></label></th>
				<td>
					<select name="tipo" id="occ-tipo">
						<?php foreach ( $occ_tipos as $occ_valor => $occ_rotulo ) : ?>
							<option value="<?php echo esc_attr( $occ_valor ); ?>" <?php selected( $occ_q['tipo'], $occ_valor ); ?>><?php echo esc_html( $occ_rotulo ); ?></option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="occ-papel"><?php esc_html_e( 'Papel especial', 'ortocoluna-care' ); ?></label></th>
				<td>
					<select name="papel" id="occ-papel">
						<?php foreach ( $occ_papeis as $occ_valor => $occ_rotulo ) : ?>
							<option value="<?php echo esc_attr( $occ_valor ); ?>" <?php selected( $occ_q['papel'], $occ_valor ); ?>><?php echo esc_html( $occ_rotulo ); ?></option>
						<?php endforeach; ?>
					</select>
					<p class="description">
						<?php esc_html_e( 'A pergunta marcada como "Nível de dor (VAS)" alimenta a curva de evolução e a redução média de dor. A marcada como "Desfecho (Macnab)" alimenta a taxa de sucesso — use exatamente os valores Excelente, Bom, Satisfatório e Insatisfatório nas alternativas. Só pode haver uma pergunta de cada papel.', 'ortocoluna-care' ); ?>
					</p>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Comportamento', 'ortocoluna-care' ); ?></th>
				<td>
					<label><input type="checkbox" name="obrigatoria" value="1" <?php checked( $occ_q['obrigatoria'], 1 ); ?>> <?php esc_html_e( 'Resposta obrigatória', 'ortocoluna-care' ); ?></label><br>
					<label><input type="checkbox" name="pontua" value="1" <?php checked( $occ_q['pontua'], 1 ); ?>> <?php esc_html_e( 'Somar os pontos das alternativas na pontuação total', 'ortocoluna-care' ); ?></label><br>
					<label><input type="checkbox" name="ativa" value="1" <?php checked( $occ_q['ativa'], 1 ); ?>> <?php esc_html_e( 'Ativa (aparece para o paciente)', 'ortocoluna-care' ); ?></label>
				</td>
			</tr>
		</table>

		<!-- Alternativas (select / radio / checkbox) -->
		<div id="occ-bloco-opcoes" class="occ-bloco">
			<h2><?php esc_html_e( 'Alternativas de resposta', 'ortocoluna-care' ); ?></h2>
			<p class="description">
				<?php esc_html_e( 'O "valor" é o que fica gravado no banco (use algo curto e estável); o "texto" é o que o paciente lê. Os "pontos" entram na pontuação total quando a pergunta pontua.', 'ortocoluna-care' ); ?>
			</p>

			<table class="widefat striped" id="occ-tabela-opcoes">
				<thead>
					<tr>
						<th style="width:160px;"><?php esc_html_e( 'Valor', 'ortocoluna-care' ); ?></th>
						<th><?php esc_html_e( 'Texto exibido ao paciente', 'ortocoluna-care' ); ?></th>
						<th style="width:100px;"><?php esc_html_e( 'Pontos', 'ortocoluna-care' ); ?></th>
						<th style="width:90px;"></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $occ_lista as $occ_index => $occ_opcao ) : ?>
						<tr class="occ-linha-opcao">
							<td><input type="text" name="opcoes[<?php echo esc_attr( $occ_index ); ?>][valor]" value="<?php echo esc_attr( $occ_opcao['valor'] ); ?>" class="widefat"></td>
							<td><input type="text" name="opcoes[<?php echo esc_attr( $occ_index ); ?>][rotulo]" value="<?php echo esc_attr( $occ_opcao['rotulo'] ); ?>" class="widefat"></td>
							<td><input type="number" step="any" name="opcoes[<?php echo esc_attr( $occ_index ); ?>][pontos]" value="<?php echo esc_attr( null === $occ_opcao['pontos'] ? '' : $occ_opcao['pontos'] ); ?>" class="widefat"></td>
							<td><button type="button" class="button-link delete occ-remover-opcao"><?php esc_html_e( 'Remover', 'ortocoluna-care' ); ?></button></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>

			<p><button type="button" class="button" id="occ-adicionar-opcao"><?php esc_html_e( '+ Adicionar alternativa', 'ortocoluna-care' ); ?></button></p>
		</div>

		<!-- Escala deslizante -->
		<div id="occ-bloco-range" class="occ-bloco">
			<h2><?php esc_html_e( 'Configuração da escala', 'ortocoluna-care' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Faixa', 'ortocoluna-care' ); ?></th>
					<td>
						<label><?php esc_html_e( 'Mínimo', 'ortocoluna-care' ); ?> <input type="number" step="any" name="range_min" value="<?php echo esc_attr( $occ_range['min'] ); ?>" class="small-text"></label>
						<label><?php esc_html_e( 'Máximo', 'ortocoluna-care' ); ?> <input type="number" step="any" name="range_max" value="<?php echo esc_attr( $occ_range['max'] ); ?>" class="small-text"></label>
						<label><?php esc_html_e( 'Passo', 'ortocoluna-care' ); ?> <input type="number" step="any" name="range_step" value="<?php echo esc_attr( $occ_range['step'] ); ?>" class="small-text"></label>
						<label><?php esc_html_e( 'Valor inicial', 'ortocoluna-care' ); ?> <input type="number" step="any" name="range_padrao" value="<?php echo esc_attr( $occ_range['padrao'] ); ?>" class="small-text"></label>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Legendas', 'ortocoluna-care' ); ?></th>
					<td>
						<input type="text" name="range_label_min" value="<?php echo esc_attr( $occ_range['label_min'] ); ?>" placeholder="<?php esc_attr_e( 'Início (ex.: 0 Nenhuma)', 'ortocoluna-care' ); ?>" class="regular-text">
						<input type="text" name="range_label_meio" value="<?php echo esc_attr( $occ_range['label_meio'] ); ?>" placeholder="<?php esc_attr_e( 'Meio (ex.: 5 Moderada)', 'ortocoluna-care' ); ?>" class="regular-text">
						<input type="text" name="range_label_max" value="<?php echo esc_attr( $occ_range['label_max'] ); ?>" placeholder="<?php esc_attr_e( 'Fim (ex.: 10 Pior possível)', 'ortocoluna-care' ); ?>" class="regular-text">
					</td>
				</tr>
			</table>
		</div>

		<p class="submit">
			<button type="submit" class="button button-primary"><?php esc_html_e( 'Salvar pergunta', 'ortocoluna-care' ); ?></button>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . OCC_Admin::SLUG_PERGUNTAS ) ); ?>" class="button"><?php esc_html_e( 'Cancelar', 'ortocoluna-care' ); ?></a>
		</p>
	</form>
</div>
