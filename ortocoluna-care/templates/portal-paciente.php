<?php
/**
 * Template do shortcode [occ_portal_paciente].
 *
 * Pode ser sobrescrito em: seu-tema/ortocoluna-care/portal-paciente.php
 *
 * @package OrtoColunaCare
 *
 * @var array  $atts          Atributos do shortcode.
 * @var array  $questions     Perguntas ativas.
 * @var array  $procedimentos Grupos de procedimentos.
 * @var array  $general       Configurações gerais.
 * @var string $hoje          Data de hoje (Y-m-d).
 */

defined( 'ABSPATH' ) || exit;

$occ_exige_nascimento  = ! empty( $general['exigir_nascimento'] );
$occ_exige_consent     = ! empty( $general['exigir_consentimento'] );
$occ_texto_consent     = isset( $general['texto_consentimento'] ) ? $general['texto_consentimento'] : '';
$occ_titulo            = '' !== $atts['titulo'] ? $atts['titulo'] : __( 'Portal do Paciente', 'ortocoluna-care' );
?>
<div class="occ-wrap occ-portal" id="occ-portal">

	<!-- Mensagens -->
	<div class="alert d-none" id="occ-alerta" role="alert" aria-live="polite"></div>

	<!-- Tela 1: Identificação por CPF -->
	<div class="occ-tela" id="occ-tela-identificacao">
		<div class="row justify-content-center">
			<div class="col-md-6 col-lg-5">
				<div class="card shadow-sm border-0 p-4 rounded-4 bg-white">
					<div class="text-center mb-4">
						<div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm mb-3 occ-avatar">
							<i class="bi bi-shield-lock fs-2"></i>
						</div>
						<h3 class="fw-bold text-dark"><?php echo esc_html( $occ_titulo ); ?></h3>
						<p class="text-muted small"><?php esc_html_e( 'Insira o seu CPF para acessar ou iniciar seu diário de evolução.', 'ortocoluna-care' ); ?></p>
					</div>
					<form id="occ-form-identificacao" novalidate>
						<div class="mb-3">
							<label for="occ-cpf-login" class="form-label fw-bold small text-secondary"><?php esc_html_e( 'CPF', 'ortocoluna-care' ); ?></label>
							<input type="text" inputmode="numeric" autocomplete="off" class="form-control form-control-lg text-center fw-semibold occ-cpf" id="occ-cpf-login" placeholder="000.000.000-00" maxlength="14" required>
						</div>

						<?php if ( $occ_exige_nascimento ) : ?>
							<div class="mb-3">
								<label for="occ-nascimento-login" class="form-label fw-bold small text-secondary"><?php esc_html_e( 'Data de Nascimento', 'ortocoluna-care' ); ?></label>
								<input type="date" class="form-control form-control-lg text-center" id="occ-nascimento-login" required>
							</div>
						<?php endif; ?>

						<button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-sm">
							<i class="bi bi-box-arrow-in-right me-1"></i> <?php esc_html_e( 'Continuar', 'ortocoluna-care' ); ?>
						</button>
					</form>
				</div>
			</div>
		</div>
	</div>

	<!-- Tela 1.1: Cadastro Inicial (apenas se o CPF não existir) -->
	<div class="occ-tela d-none" id="occ-tela-cadastro">
		<div class="row justify-content-center">
			<div class="col-md-9 col-lg-7">
				<div class="card shadow-sm border-0 p-4 rounded-4 bg-white">
					<div class="text-center mb-4">
						<span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold mb-2"><?php esc_html_e( 'Primeiro Acesso', 'ortocoluna-care' ); ?></span>
						<h3 class="fw-bold text-dark"><?php esc_html_e( 'Complete seu Cadastro', 'ortocoluna-care' ); ?></h3>
						<p class="text-muted small">
							<?php esc_html_e( 'Notamos que este CPF ainda não possui cadastro. Preencha seus dados clínicos iniciais abaixo — isso é feito uma única vez.', 'ortocoluna-care' ); ?>
						</p>
						<p class="fw-semibold mb-0"><?php esc_html_e( 'CPF:', 'ortocoluna-care' ); ?> <span id="occ-cad-cpf-visivel">—</span></p>
					</div>

					<form id="occ-form-cadastro" novalidate>
						<div class="row g-3">
							<div class="col-md-12">
								<label for="occ-cad-nome" class="form-label fw-bold small"><?php esc_html_e( 'Nome Completo', 'ortocoluna-care' ); ?></label>
								<input type="text" class="form-control" id="occ-cad-nome" name="nome" required>
							</div>

							<?php if ( $occ_exige_nascimento ) : ?>
								<div class="col-md-4">
									<label for="occ-cad-nascimento" class="form-label fw-bold small"><?php esc_html_e( 'Data de Nascimento', 'ortocoluna-care' ); ?></label>
									<input type="date" class="form-control" id="occ-cad-nascimento" name="data_nascimento" required>
								</div>
							<?php else : ?>
								<div class="col-md-4">
									<label for="occ-cad-idade" class="form-label fw-bold small"><?php esc_html_e( 'Idade', 'ortocoluna-care' ); ?></label>
									<input type="number" min="0" max="130" class="form-control" id="occ-cad-idade" name="idade" required>
								</div>
							<?php endif; ?>

							<div class="col-md-4">
								<label for="occ-cad-sexo" class="form-label fw-bold small"><?php esc_html_e( 'Sexo', 'ortocoluna-care' ); ?></label>
								<select class="form-select" id="occ-cad-sexo" name="sexo" required>
									<option value="" selected disabled><?php esc_html_e( 'Selecione...', 'ortocoluna-care' ); ?></option>
									<option value="Masculino"><?php esc_html_e( 'Masculino', 'ortocoluna-care' ); ?></option>
									<option value="Feminino"><?php esc_html_e( 'Feminino', 'ortocoluna-care' ); ?></option>
									<option value="Outro"><?php esc_html_e( 'Outro', 'ortocoluna-care' ); ?></option>
								</select>
							</div>

							<div class="col-md-4">
								<label for="occ-cad-telefone" class="form-label fw-bold small"><?php esc_html_e( 'Telefone / WhatsApp', 'ortocoluna-care' ); ?></label>
								<input type="text" class="form-control" id="occ-cad-telefone" name="telefone" placeholder="(00) 00000-0000" required>
							</div>

							<div class="col-md-12">
								<label for="occ-cad-diagnostico" class="form-label fw-bold small"><?php esc_html_e( 'Diagnóstico Principal (História Clínica e Imagem)', 'ortocoluna-care' ); ?></label>
								<textarea class="form-control" id="occ-cad-diagnostico" name="diagnostico" rows="2" placeholder="<?php esc_attr_e( 'Ex.: Hérnia de disco lombar L5-S1...', 'ortocoluna-care' ); ?>" required></textarea>
							</div>

							<div class="col-md-8">
								<label for="occ-cad-procedimento" class="form-label fw-bold small"><?php esc_html_e( 'Tipo de Procedimento Realizado', 'ortocoluna-care' ); ?></label>
								<select class="form-select" id="occ-cad-procedimento" name="procedimento" required>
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
								<label for="occ-cad-data-procedimento" class="form-label fw-bold small"><?php esc_html_e( 'Data do Procedimento', 'ortocoluna-care' ); ?></label>
								<input type="date" class="form-control" id="occ-cad-data-procedimento" name="data_procedimento" max="<?php echo esc_attr( $hoje ); ?>">
							</div>

							<?php if ( $occ_exige_consent && '' !== $occ_texto_consent ) : ?>
								<div class="col-12">
									<div class="form-check border rounded p-3 bg-light">
										<input class="form-check-input ms-0 me-2" type="checkbox" value="1" id="occ-cad-consentimento" required>
										<label class="form-check-label small" for="occ-cad-consentimento">
											<?php echo esc_html( $occ_texto_consent ); ?>
										</label>
									</div>
								</div>
							<?php endif; ?>
						</div>

						<div class="d-flex gap-2 mt-4">
							<button type="button" class="btn btn-light px-4" id="occ-cancelar-cadastro">
								<i class="bi bi-arrow-left me-1"></i> <?php esc_html_e( 'Voltar', 'ortocoluna-care' ); ?>
							</button>
							<button type="submit" class="btn btn-success flex-grow-1 py-3 fw-bold shadow-sm">
								<i class="bi bi-check-circle me-1"></i> <?php esc_html_e( 'Salvar e Ir para o Portal', 'ortocoluna-care' ); ?>
							</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>

	<!-- Tela 2: Portal do Paciente -->
	<div class="occ-tela d-none" id="occ-tela-portal">

		<div class="card bg-white shadow-sm border-0 mb-4 rounded-4 p-4">
			<div class="row align-items-center">
				<div class="col-md-9">
					<span class="badge bg-primary bg-opacity-10 text-primary mb-2 px-3 py-1 rounded-pill fw-bold">
						<i class="bi bi-heart-pulse-fill me-1"></i> <?php esc_html_e( 'Jornada de Recuperação', 'ortocoluna-care' ); ?>
					</span>
					<h2 class="fw-bold mb-1 text-dark" id="occ-saudacao"><?php esc_html_e( 'Olá!', 'ortocoluna-care' ); ?></h2>
					<p class="text-muted mb-0" id="occ-subtitulo">
						<?php esc_html_e( 'Que bom ter você por aqui. Vamos registrar como tem sido sua evolução?', 'ortocoluna-care' ); ?>
					</p>
				</div>
				<div class="col-md-3 text-md-end mt-3 mt-md-0">
					<button type="button" class="btn btn-outline-danger btn-sm fw-semibold px-3 py-2" id="occ-sair">
						<i class="bi bi-box-arrow-left me-1"></i> <?php esc_html_e( 'Sair / Outro CPF', 'ortocoluna-care' ); ?>
					</button>
				</div>
			</div>
		</div>

		<div class="row g-4">
			<!-- Nova avaliação -->
			<div class="col-lg-5">
				<div class="card shadow-sm border-0 h-100">
					<div class="card-header bg-white py-3">
						<h5 class="mb-0 fw-bold text-dark"><i class="bi bi-plus-circle me-2 text-primary"></i><?php esc_html_e( 'Nova Avaliação', 'ortocoluna-care' ); ?></h5>
						<small class="text-muted"><?php esc_html_e( 'Responda ao questionário do seu período de retorno', 'ortocoluna-care' ); ?></small>
					</div>
					<div class="card-body">
						<form id="occ-form-avaliacao" novalidate>
							<div class="mb-3">
								<label for="occ-reg-data" class="form-label fw-bold small"><?php esc_html_e( 'Data da Avaliação', 'ortocoluna-care' ); ?></label>
								<input type="date" class="form-control" id="occ-reg-data" name="data" value="<?php echo esc_attr( $hoje ); ?>" max="<?php echo esc_attr( $hoje ); ?>" required>
							</div>

							<div class="mb-3">
								<label for="occ-reg-periodo" class="form-label fw-bold small"><?php esc_html_e( 'Período de Retorno', 'ortocoluna-care' ); ?></label>
								<select class="form-select" id="occ-reg-periodo" name="periodo" required>
									<!-- Preenchido dinamicamente: exibe o próximo período pendente -->
								</select>
							</div>

							<?php foreach ( $questions as $occ_question ) : ?>
								<?php OCC_Shortcodes::render_question( $occ_question, 'compacto' ); ?>
							<?php endforeach; ?>

							<button type="submit" class="btn btn-primary w-100 py-2 fw-bold" id="occ-btn-salvar">
								<i class="bi bi-check2-circle me-1"></i> <?php esc_html_e( 'Salvar Avaliação', 'ortocoluna-care' ); ?>
							</button>
						</form>
					</div>
				</div>
			</div>

			<!-- Histórico -->
			<div class="col-lg-7">
				<div class="card shadow-sm border-0 h-100">
					<div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
						<div>
							<h5 class="mb-0 fw-bold text-dark"><i class="bi bi-clock-history me-2 text-primary"></i><?php esc_html_e( 'Seu Histórico de Registros', 'ortocoluna-care' ); ?></h5>
							<small class="text-muted"><?php esc_html_e( 'Acompanhamento longitudinal das suas avaliações', 'ortocoluna-care' ); ?></small>
						</div>
						<span class="badge bg-secondary" id="occ-contador">0</span>
					</div>
					<div class="card-body p-0">
						<div class="table-responsive">
							<table class="table table-hover align-middle mb-0">
								<thead class="table-light">
									<tr>
										<th class="ps-3"><?php esc_html_e( 'Data', 'ortocoluna-care' ); ?></th>
										<th><?php esc_html_e( 'Período', 'ortocoluna-care' ); ?></th>
										<th><?php esc_html_e( 'Dor', 'ortocoluna-care' ); ?></th>
										<th><?php esc_html_e( 'Detalhes do Questionário', 'ortocoluna-care' ); ?></th>
									</tr>
								</thead>
								<tbody id="occ-tabela-registros"></tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
