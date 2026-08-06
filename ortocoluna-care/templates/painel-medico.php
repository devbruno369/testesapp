<?php
/**
 * Template do shortcode [occ_painel_medico].
 *
 * Pode ser sobrescrito em: seu-tema/ortocoluna-care/painel-medico.php
 *
 * @package OrtoColunaCare
 *
 * @var array $atts     Atributos do shortcode.
 * @var array $anos     Anos disponíveis para filtro.
 * @var array $general  Configurações gerais.
 * @var array $periodos Períodos de retorno configurados.
 */

defined( 'ABSPATH' ) || exit;

$occ_clinica = isset( $general['clinica_nome'] ) ? $general['clinica_nome'] : 'OrtoColuna Care';
$occ_meses   = array(
	'01' => __( 'Janeiro', 'ortocoluna-care' ),
	'02' => __( 'Fevereiro', 'ortocoluna-care' ),
	'03' => __( 'Março', 'ortocoluna-care' ),
	'04' => __( 'Abril', 'ortocoluna-care' ),
	'05' => __( 'Maio', 'ortocoluna-care' ),
	'06' => __( 'Junho', 'ortocoluna-care' ),
	'07' => __( 'Julho', 'ortocoluna-care' ),
	'08' => __( 'Agosto', 'ortocoluna-care' ),
	'09' => __( 'Setembro', 'ortocoluna-care' ),
	'10' => __( 'Outubro', 'ortocoluna-care' ),
	'11' => __( 'Novembro', 'ortocoluna-care' ),
	'12' => __( 'Dezembro', 'ortocoluna-care' ),
);
?>
<div class="occ-wrap occ-painel" id="occ-painel"
	data-por-pagina="<?php echo esc_attr( (int) $atts['por_pagina'] ); ?>"
	data-clinica="<?php echo esc_attr( $occ_clinica ); ?>">

	<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
		<div>
			<h2 class="fw-bold text-dark"><i class="bi bi-clipboard2-pulse me-2 text-primary"></i><?php esc_html_e( 'Painel de Gestão de Pacientes', 'ortocoluna-care' ); ?></h2>
			<p class="text-muted mb-0"><?php esc_html_e( 'Acompanhamento longitudinal, evolução da dor e inteligência de dados para tomada de decisão médica.', 'ortocoluna-care' ); ?></p>
		</div>
	</div>

	<div class="alert d-none" id="occ-painel-alerta" role="alert" aria-live="polite"></div>

	<!-- Busca e relatório geral -->
	<div class="row g-3 mb-4">
		<div class="col-md-6">
			<div class="input-group">
				<span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
				<label class="visually-hidden" for="occ-busca"><?php esc_html_e( 'Buscar paciente', 'ortocoluna-care' ); ?></label>
				<input type="search" id="occ-busca" class="form-control" placeholder="<?php esc_attr_e( 'Buscar por Nome ou CPF do Paciente...', 'ortocoluna-care' ); ?>">
			</div>
		</div>
		<div class="col-md-6 text-md-end">
			<button class="btn btn-primary" type="button" id="occ-abrir-relatorio">
				<i class="bi bi-pie-chart-fill me-1"></i> <?php esc_html_e( 'Gráficos e Relatório Completo', 'ortocoluna-care' ); ?>
			</button>
		</div>
	</div>

	<!-- Tabela de pacientes -->
	<div class="card shadow-sm border-0 mb-4">
		<div class="card-body p-0">
			<div class="table-responsive">
				<table class="table table-hover align-middle mb-0">
					<thead class="table-dark">
						<tr>
							<th class="py-3 ps-3"><?php esc_html_e( 'Nome do Paciente', 'ortocoluna-care' ); ?></th>
							<th class="py-3"><?php esc_html_e( 'CPF', 'ortocoluna-care' ); ?></th>
							<th class="py-3"><?php esc_html_e( 'Idade', 'ortocoluna-care' ); ?></th>
							<th class="py-3"><?php esc_html_e( 'Diagnóstico Principal', 'ortocoluna-care' ); ?></th>
							<th class="py-3"><?php esc_html_e( 'Procedimento Realizado', 'ortocoluna-care' ); ?></th>
							<th class="py-3 text-end pe-3"><?php esc_html_e( 'Ações / Histórico', 'ortocoluna-care' ); ?></th>
						</tr>
					</thead>
					<tbody id="occ-tabela-pacientes">
						<tr><td colspan="6" class="text-center text-muted py-4"><?php esc_html_e( 'Carregando...', 'ortocoluna-care' ); ?></td></tr>
					</tbody>
				</table>
			</div>
		</div>
	</div>

	<nav aria-label="<?php esc_attr_e( 'Navegação da tabela de pacientes', 'ortocoluna-care' ); ?>">
		<ul class="pagination justify-content-center" id="occ-paginacao"></ul>
	</nav>

	<!-- Modal: prontuário do paciente -->
	<div class="modal fade" id="occ-modal-detalhes" tabindex="-1" aria-labelledby="occ-modal-detalhes-label" aria-hidden="true">
		<div class="modal-dialog modal-xl modal-dialog-scrollable">
			<div class="modal-content">
				<div class="modal-header bg-primary text-white">
					<h5 class="modal-title" id="occ-modal-detalhes-label">
						<i class="bi bi-file-medical me-2"></i><?php esc_html_e( 'Prontuário: Detalhes, Gráficos e Histórico de Avaliações', 'ortocoluna-care' ); ?>
					</h5>
					<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="<?php esc_attr_e( 'Fechar', 'ortocoluna-care' ); ?>"></button>
				</div>
				<div class="modal-body bg-light" id="occ-conteudo-prontuario">

					<div class="mb-4 bg-white p-3 rounded border shadow-sm">
						<h6 class="text-primary fw-bold mb-3"><i class="bi bi-person-lines-fill me-2"></i><?php esc_html_e( 'Informações do Paciente e Procedimento', 'ortocoluna-care' ); ?></h6>
						<div class="row g-3">
							<div class="col-md-5">
								<span class="text-muted small"><?php esc_html_e( 'Nome do Paciente:', 'ortocoluna-care' ); ?></span>
								<strong id="occ-res-nome" class="d-block text-dark">—</strong>
							</div>
							<div class="col-md-2">
								<span class="text-muted small"><?php esc_html_e( 'CPF:', 'ortocoluna-care' ); ?></span>
								<strong id="occ-res-cpf" class="d-block text-dark">—</strong>
							</div>
							<div class="col-md-2">
								<span class="text-muted small"><?php esc_html_e( 'Idade:', 'ortocoluna-care' ); ?></span>
								<strong id="occ-res-idade" class="d-block text-dark">—</strong>
							</div>
							<div class="col-md-3">
								<span class="text-muted small"><?php esc_html_e( 'Desfecho Atual (Macnab):', 'ortocoluna-care' ); ?></span>
								<strong id="occ-res-macnab" class="d-block text-success">—</strong>
							</div>
							<div class="col-12">
								<span class="text-muted small"><?php esc_html_e( 'Diagnóstico Principal (História Clínica e Imagem):', 'ortocoluna-care' ); ?></span>
								<strong id="occ-res-diagnostico" class="d-block text-dark fw-normal">—</strong>
							</div>
							<div class="col-md-8">
								<span class="text-muted small"><?php esc_html_e( 'Tipo de Procedimento Realizado:', 'ortocoluna-care' ); ?></span>
								<strong id="occ-res-procedimento" class="d-block text-primary">—</strong>
							</div>
							<div class="col-md-4">
								<span class="text-muted small"><?php esc_html_e( 'Data do Procedimento:', 'ortocoluna-care' ); ?></span>
								<strong id="occ-res-data-procedimento" class="d-block text-dark">—</strong>
							</div>
						</div>
					</div>

					<div class="row g-4 mb-4">
						<div class="col-xl-7">
							<div class="card shadow-sm border-0 h-100">
								<div class="card-body">
									<h6 class="text-secondary fw-bold mb-3"><i class="bi bi-graph-down me-1"></i> <?php esc_html_e( 'Curva de Evolução da Dor (VAS 0-10)', 'ortocoluna-care' ); ?></h6>
									<div class="occ-chart-box">
										<canvas id="occ-grafico-dor"></canvas>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xl-5">
							<div class="card shadow-sm border-0 h-100">
								<div class="card-body">
									<h6 class="text-secondary fw-bold mb-3"><i class="bi bi-table me-1"></i> <?php esc_html_e( 'Histórico de Retornos', 'ortocoluna-care' ); ?></h6>
									<div class="table-responsive">
										<table class="table table-bordered table-sm text-center align-middle">
											<thead class="table-light">
												<tr id="occ-hist-cabecalho">
													<?php foreach ( $periodos as $occ_periodo ) : ?>
														<th><?php echo esc_html( $occ_periodo['label'] ); ?></th>
													<?php endforeach; ?>
												</tr>
											</thead>
											<tbody>
												<tr id="occ-hist-valores"></tr>
											</tbody>
										</table>
									</div>
									<p class="text-muted small mt-3 mb-0">
										<?php esc_html_e( '* Acompanhamento longitudinal estruturado para mensurar a eficácia a longo prazo do procedimento.', 'ortocoluna-care' ); ?>
									</p>
								</div>
							</div>
						</div>
					</div>

					<div class="card shadow-sm border-0">
						<div class="card-header bg-white py-3">
							<h5 class="mb-0 fw-bold text-dark"><i class="bi bi-journal-text me-2 text-primary"></i><?php esc_html_e( 'Histórico de Avaliações (Respostas e Pontuação)', 'ortocoluna-care' ); ?></h5>
							<small class="text-muted"><?php esc_html_e( 'Detalhamento das respostas preenchidas em cada período avaliado', 'ortocoluna-care' ); ?></small>
						</div>
						<div class="card-body bg-white">
							<div class="table-responsive">
								<table class="table table-striped table-hover align-middle mb-0">
									<thead class="table-light">
										<tr>
											<th><?php esc_html_e( 'Data', 'ortocoluna-care' ); ?></th>
											<th><?php esc_html_e( 'Período Avaliado', 'ortocoluna-care' ); ?></th>
											<th><?php esc_html_e( 'Dor (VAS)', 'ortocoluna-care' ); ?></th>
											<th><?php esc_html_e( 'Macnab', 'ortocoluna-care' ); ?></th>
											<th><?php esc_html_e( 'Respostas / Descrição do Paciente', 'ortocoluna-care' ); ?></th>
										</tr>
									</thead>
									<tbody id="occ-tabela-historico"></tbody>
								</table>
							</div>
						</div>
					</div>

				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-outline-secondary" id="occ-imprimir-prontuario">
						<i class="bi bi-download me-1"></i> <?php esc_html_e( 'Baixar Diagnóstico (PDF)', 'ortocoluna-care' ); ?>
					</button>
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php esc_html_e( 'Fechar', 'ortocoluna-care' ); ?></button>
				</div>
			</div>
		</div>
	</div>

	<!-- Modal: relatório global -->
	<div class="modal fade" id="occ-modal-relatorio" tabindex="-1" aria-labelledby="occ-modal-relatorio-label" aria-hidden="true">
		<div class="modal-dialog modal-xl modal-dialog-scrollable">
			<div class="modal-content">
				<div class="modal-header bg-primary text-white">
					<h5 class="modal-title" id="occ-modal-relatorio-label">
						<i class="bi bi-file-earmark-bar-graph me-2"></i><?php esc_html_e( 'Relatório Global de Indicadores Clínicos', 'ortocoluna-care' ); ?>
					</h5>
					<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="<?php esc_attr_e( 'Fechar', 'ortocoluna-care' ); ?>"></button>
				</div>
				<div class="modal-body bg-light" id="occ-conteudo-relatorio">

					<div class="card shadow-sm border-0 mb-4 p-3 bg-white">
						<div class="row align-items-center g-3">
							<div class="col-md-4">
								<label for="occ-filtro-mes" class="form-label fw-bold text-secondary small mb-1"><i class="bi bi-calendar-month me-1"></i> <?php esc_html_e( 'Mês de Referência', 'ortocoluna-care' ); ?></label>
								<select id="occ-filtro-mes" class="form-select">
									<option value="todos"><?php esc_html_e( 'Todos os Meses', 'ortocoluna-care' ); ?></option>
									<?php foreach ( $occ_meses as $occ_num => $occ_nome ) : ?>
										<option value="<?php echo esc_attr( $occ_num ); ?>"><?php echo esc_html( $occ_nome ); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
							<div class="col-md-4">
								<label for="occ-filtro-ano" class="form-label fw-bold text-secondary small mb-1"><i class="bi bi-calendar-range me-1"></i> <?php esc_html_e( 'Ano de Referência', 'ortocoluna-care' ); ?></label>
								<select id="occ-filtro-ano" class="form-select">
									<option value="todos"><?php esc_html_e( 'Todos os Anos', 'ortocoluna-care' ); ?></option>
									<?php foreach ( $anos as $occ_ano ) : ?>
										<option value="<?php echo esc_attr( $occ_ano ); ?>"><?php echo esc_html( $occ_ano ); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
							<div class="col-md-4 text-md-end pt-md-4">
								<span class="badge bg-info text-dark p-2 w-100 fs-6" id="occ-badge-total"><?php esc_html_e( 'Tratamentos no período: —', 'ortocoluna-care' ); ?></span>
							</div>
						</div>
					</div>

					<div class="row text-center mb-4">
						<div class="col-md-4 mb-3 mb-md-0">
							<div class="p-3 border rounded bg-white shadow-sm h-100">
								<span class="text-muted d-block small"><?php esc_html_e( 'Taxa de Sucesso (Macnab: Excelente/Bom)', 'ortocoluna-care' ); ?></span>
								<h3 class="fw-bold text-primary mb-0" id="occ-kpi-sucesso">—</h3>
								<small class="text-muted" id="occ-kpi-sucesso-base"></small>
							</div>
						</div>
						<div class="col-md-4 mb-3 mb-md-0">
							<div class="p-3 border rounded bg-white shadow-sm h-100">
								<span class="text-muted d-block small"><?php esc_html_e( 'Procedimento Mais Realizado', 'ortocoluna-care' ); ?></span>
								<h5 class="fw-bold text-success mb-0 mt-1" id="occ-kpi-procedimento">—</h5>
							</div>
						</div>
						<div class="col-md-4">
							<div class="p-3 border rounded bg-white shadow-sm h-100">
								<span class="text-muted d-block small"><?php esc_html_e( 'Redução Média de Dor (VAS)', 'ortocoluna-care' ); ?></span>
								<h3 class="fw-bold text-info mb-0" id="occ-kpi-reducao">—</h3>
								<small class="text-muted"><?php esc_html_e( 'primeira vs. última avaliação', 'ortocoluna-care' ); ?></small>
							</div>
						</div>
					</div>

					<div class="row g-4 mb-4">
						<div class="col-md-6">
							<div class="p-3 border rounded bg-white shadow-sm">
								<h6 class="text-center fw-bold text-secondary mb-3"><?php esc_html_e( 'Resultados por Procedimento (Macnab)', 'ortocoluna-care' ); ?></h6>
								<div class="occ-chart-box occ-chart-box-sm"><canvas id="occ-grafico-macnab"></canvas></div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="p-3 border rounded bg-white shadow-sm">
								<h6 class="text-center fw-bold text-secondary mb-3"><?php esc_html_e( 'Redução de Dor vs. Idade do Paciente', 'ortocoluna-care' ); ?></h6>
								<div class="occ-chart-box occ-chart-box-sm"><canvas id="occ-grafico-idade"></canvas></div>
							</div>
						</div>
					</div>

					<div class="row g-4 mb-3">
						<div class="col-md-6">
							<div class="p-3 border rounded bg-white shadow-sm">
								<h6 class="text-center fw-bold text-success mb-3"><i class="bi bi-award me-1"></i> <?php esc_html_e( 'Tratamentos com Melhor Desempenho', 'ortocoluna-care' ); ?></h6>
								<div class="occ-chart-box occ-chart-box-sm"><canvas id="occ-grafico-melhores"></canvas></div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="p-3 border rounded bg-white shadow-sm">
								<h6 class="text-center fw-bold text-danger mb-3"><i class="bi bi-exclamation-triangle me-1"></i> <?php esc_html_e( 'Maior Taxa de Desfecho Desfavorável', 'ortocoluna-care' ); ?></h6>
								<div class="occ-chart-box occ-chart-box-sm"><canvas id="occ-grafico-piores"></canvas></div>
							</div>
						</div>
					</div>

				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-outline-danger" id="occ-imprimir-relatorio">
						<i class="bi bi-file-pdf me-1"></i> <?php esc_html_e( 'Baixar Relatório (PDF)', 'ortocoluna-care' ); ?>
					</button>
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php esc_html_e( 'Fechar', 'ortocoluna-care' ); ?></button>
				</div>
			</div>
		</div>
	</div>
</div>
