<?php
/**
 * Template do shortcode [occ_formulario_avaliacao] — preenchimento pela equipe clínica.
 *
 * Pode ser sobrescrito em: seu-tema/ortocoluna-care/formulario-avaliacao.php
 *
 * @package OrtoColunaCare
 *
 * @var array  $atts          Atributos do shortcode.
 * @var array  $questions     Perguntas ativas.
 * @var array  $procedimentos Grupos de procedimentos.
 * @var array  $periodos      Períodos de retorno.
 * @var array  $general       Configurações gerais.
 * @var string $hoje          Data de hoje (Y-m-d).
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="occ-wrap occ-form-medico" id="occ-form-medico">

	<div class="row mb-4">
		<div class="col-12">
			<h2 class="fw-bold text-dark"><i class="bi bi-clipboard2-pulse me-2 text-primary"></i><?php esc_html_e( 'Avaliação de Resultados Pós-Procedimento', 'ortocoluna-care' ); ?></h2>
			<p class="text-muted"><?php esc_html_e( 'Preencha as informações clínicas, o procedimento realizado e as escalas de dor e funcionalidade do paciente.', 'ortocoluna-care' ); ?></p>
		</div>
	</div>

	<div class="alert d-none" id="occ-medico-alerta" role="alert" aria-live="polite"></div>

	<form id="occ-medico-form" novalidate>

		<!-- Card 1: paciente e procedimento -->
		<div class="card shadow-sm border-0 mb-4">
			<div class="card-header bg-white py-3">
				<h5 class="mb-0 fw-bold text-primary"><i class="bi bi-person-lines-fill me-2"></i><?php esc_html_e( 'Informações do Paciente e Procedimento', 'ortocoluna-care' ); ?></h5>
				<small class="text-muted"><?php esc_html_e( 'Informe o CPF: se o paciente já tiver cadastro, os campos são preenchidos automaticamente.', 'ortocoluna-care' ); ?></small>
			</div>
			<div class="card-body">
				<div class="row g-3">
					<div class="col-md-4">
						<label class="form-label fw-bold" for="occ-med-cpf"><?php esc_html_e( 'CPF do Paciente:', 'ortocoluna-care' ); ?></label>
						<div class="input-group">
							<input type="text" inputmode="numeric" class="form-control occ-cpf" id="occ-med-cpf" name="cpf" placeholder="000.000.000-00" maxlength="14" required>
							<button class="btn btn-outline-secondary" type="button" id="occ-med-buscar"><i class="bi bi-search"></i></button>
						</div>
						<div class="form-text" id="occ-med-status-cpf"></div>
					</div>
					<div class="col-md-5">
						<label class="form-label fw-bold" for="occ-med-nome"><?php esc_html_e( 'Nome do Paciente:', 'ortocoluna-care' ); ?></label>
						<input type="text" class="form-control" id="occ-med-nome" name="nome" placeholder="<?php esc_attr_e( 'Nome completo do paciente', 'ortocoluna-care' ); ?>" required>
					</div>
					<div class="col-md-3">
						<label class="form-label fw-bold" for="occ-med-idade"><?php esc_html_e( 'Idade:', 'ortocoluna-care' ); ?></label>
						<input type="number" min="0" max="130" class="form-control" id="occ-med-idade" name="idade" placeholder="<?php esc_attr_e( 'Anos', 'ortocoluna-care' ); ?>" required>
					</div>

					<div class="col-md-3">
						<label class="form-label fw-bold" for="occ-med-sexo"><?php esc_html_e( 'Sexo:', 'ortocoluna-care' ); ?></label>
						<select class="form-select" id="occ-med-sexo" name="sexo">
							<option value=""><?php esc_html_e( 'Selecione...', 'ortocoluna-care' ); ?></option>
							<option value="Masculino"><?php esc_html_e( 'Masculino', 'ortocoluna-care' ); ?></option>
							<option value="Feminino"><?php esc_html_e( 'Feminino', 'ortocoluna-care' ); ?></option>
							<option value="Outro"><?php esc_html_e( 'Outro', 'ortocoluna-care' ); ?></option>
						</select>
					</div>
					<div class="col-md-3">
						<label class="form-label fw-bold" for="occ-med-telefone"><?php esc_html_e( 'Telefone:', 'ortocoluna-care' ); ?></label>
						<input type="text" class="form-control" id="occ-med-telefone" name="telefone" placeholder="(00) 00000-0000">
					</div>
					<div class="col-md-3">
						<label class="form-label fw-bold" for="occ-med-periodo"><?php esc_html_e( 'Período de Retorno:', 'ortocoluna-care' ); ?></label>
						<select class="form-select" id="occ-med-periodo" name="periodo" required>
							<option value="" selected disabled><?php esc_html_e( 'Selecione...', 'ortocoluna-care' ); ?></option>
							<?php foreach ( $periodos as $occ_periodo ) : ?>
								<option value="<?php echo esc_attr( $occ_periodo['slug'] ); ?>"><?php echo esc_html( $occ_periodo['label'] ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="col-md-3">
						<label class="form-label fw-bold" for="occ-med-data"><?php esc_html_e( 'Data da Avaliação:', 'ortocoluna-care' ); ?></label>
						<input type="date" class="form-control" id="occ-med-data" name="data" value="<?php echo esc_attr( $hoje ); ?>" max="<?php echo esc_attr( $hoje ); ?>" required>
					</div>

					<div class="col-12">
						<label class="form-label fw-bold" for="occ-med-diagnostico"><?php esc_html_e( 'Diagnóstico Principal (História Clínica e Imagem):', 'ortocoluna-care' ); ?></label>
						<textarea class="form-control" id="occ-med-diagnostico" name="diagnostico" rows="2" placeholder="<?php esc_attr_e( 'Descreva os achados de imagem, história clínica e patologia principal da coluna...', 'ortocoluna-care' ); ?>"></textarea>
					</div>

					<div class="col-md-8">
						<label class="form-label fw-bold" for="occ-med-procedimento"><?php esc_html_e( 'Tipo de Procedimento Realizado:', 'ortocoluna-care' ); ?></label>
						<select class="form-select" id="occ-med-procedimento" name="procedimento" required>
							<option value="" selected disabled><?php esc_html_e( '— Selecione o Procedimento —', 'ortocoluna-care' ); ?></option>
							<?php foreach ( $procedimentos as $occ_grupo ) : ?>
								<?php if ( '' !== $occ_grupo['grupo'] ) : ?>
									<optgroup label="<?php echo esc_attr( $occ_grupo['grupo'] ); ?>">
								<?php endif; ?>
								<?php foreach ( $occ_grupo['itens'] as $occ_item ) : ?>
									<option value="<?php echo esc_attr( $occ_item ); ?>"><?php echo esc_html( $occ_item ); ?></option>
								<?php endforeach; ?>
								<?php if ( '' !== $occ_grupo['grupo'] ) : ?>
									</optgroup>
								<?php endif; ?>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="col-md-4">
						<label class="form-label fw-bold" for="occ-med-data-procedimento"><?php esc_html_e( 'Data do Procedimento:', 'ortocoluna-care' ); ?></label>
						<input type="date" class="form-control" id="occ-med-data-procedimento" name="data_procedimento" max="<?php echo esc_attr( $hoje ); ?>">
					</div>
				</div>
			</div>
		</div>

		<!-- Perguntas dinâmicas -->
		<?php foreach ( $questions as $occ_question ) : ?>
			<?php OCC_Shortcodes::render_question( $occ_question, 'cartao' ); ?>
		<?php endforeach; ?>

		<div class="d-flex justify-content-end gap-2 mb-5">
			<button type="reset" class="btn btn-light px-4"><?php esc_html_e( 'Limpar Formulário', 'ortocoluna-care' ); ?></button>
			<button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-circle me-2"></i><?php esc_html_e( 'Salvar Avaliação', 'ortocoluna-care' ); ?></button>
		</div>
	</form>
</div>
