/**
 * Painel de Gestão de Pacientes e formulário da equipe clínica - OrtoColuna Care.
 */
( function () {
	'use strict';

	var cfg = window.OCC_PAINEL || {};

	if ( ! cfg.ajaxUrl ) {
		return;
	}

	var CORES = {
		primaria: 'rgba(13, 110, 253, 1)',
		primariaClara: 'rgba(13, 110, 253, 0.12)',
		sucesso: 'rgba(25, 135, 84, 0.75)',
		perigo: 'rgba(220, 53, 69, 0.75)'
	};

	function texto( chave, alternativo ) {
		return ( cfg.i18n && cfg.i18n[ chave ] ) || alternativo || '';
	}

	function enviar( acao, campos ) {
		var dados = new FormData();
		dados.append( 'action', acao );
		dados.append( 'nonce', cfg.nonce );

		Object.keys( campos || {} ).forEach( function ( chave ) {
			dados.append( chave, campos[ chave ] );
		} );

		return fetch( cfg.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			body: dados
		} )
			.then( function ( resposta ) {
				return resposta.json().catch( function () {
					throw new Error( texto( 'erroGenerico', 'Erro inesperado.' ) );
				} );
			} )
			.then( function ( json ) {
				if ( ! json || ! json.success ) {
					throw new Error( ( json && json.data && json.data.message ) || texto( 'erroGenerico', 'Erro inesperado.' ) );
				}

				return json.data;
			} );
	}

	function alertar( elemento, mensagem, tipo ) {
		if ( ! elemento ) {
			window.alert( mensagem );
			return;
		}

		elemento.className = 'alert alert-' + ( tipo || 'info' );
		elemento.textContent = mensagem;
		elemento.classList.remove( 'd-none' );
	}

	function limparAlerta( elemento ) {
		if ( elemento ) {
			elemento.classList.add( 'd-none' );
			elemento.textContent = '';
		}
	}

	function classeDor( dor ) {
		if ( dor === null || typeof dor === 'undefined' ) {
			return 'bg-secondary';
		}

		if ( dor <= 3 ) {
			return 'bg-success';
		}

		return dor <= 6 ? 'bg-warning text-dark' : 'bg-danger';
	}

	function classeDesfecho( desfecho ) {
		if ( desfecho === 'Excelente' || desfecho === 'Bom' ) {
			return 'text-success';
		}

		if ( desfecho === 'Satisfatório' ) {
			return 'text-warning';
		}

		if ( desfecho === 'Insatisfatório' ) {
			return 'text-danger';
		}

		return 'text-muted';
	}

	/**
	 * Abre uma janela de impressão com o conteúdo do modal, trocando os
	 * <canvas> por imagens PNG para que os gráficos apareçam no PDF.
	 */
	function imprimir( containerId, titulo, subtitulo ) {
		var container = document.getElementById( containerId );

		if ( ! container ) {
			return;
		}

		var imagens = {};

		Array.prototype.forEach.call( container.querySelectorAll( 'canvas' ), function ( canvas ) {
			try {
				imagens[ canvas.id ] = canvas.toDataURL( 'image/png' );
			} catch ( e ) {
				imagens[ canvas.id ] = '';
			}
		} );

		var clone = container.cloneNode( true );

		Array.prototype.forEach.call( clone.querySelectorAll( 'canvas' ), function ( canvas ) {
			var img = document.createElement( 'img' );
			img.src = imagens[ canvas.id ] || '';
			img.style.width = '100%';
			img.style.maxHeight = '250px';
			img.style.objectFit = 'contain';
			canvas.parentNode.replaceChild( img, canvas );
		} );

		// Remove os controles de filtro, que não fazem sentido no impresso.
		Array.prototype.forEach.call( clone.querySelectorAll( 'select, button, input' ), function ( el ) {
			if ( el.tagName === 'SELECT' ) {
				var estatico = document.createElement( 'strong' );
				estatico.textContent = el.options[ el.selectedIndex ] ? el.options[ el.selectedIndex ].text : '';
				el.parentNode.replaceChild( estatico, el );
				return;
			}

			el.parentNode.removeChild( el );
		} );

		var janela = window.open( '', '_blank', 'width=950,height=750' );

		if ( ! janela ) {
			window.alert( 'Permita janelas pop-up neste site para gerar o PDF.' );
			return;
		}

		var doc = janela.document;
		doc.open();
		doc.write( '<!DOCTYPE html><html lang="pt-br"><head><meta charset="utf-8"><title></title></head><body class="occ-print-body"></body></html>' );
		doc.close();

		doc.title = titulo;

		var link = doc.createElement( 'link' );
		link.rel = 'stylesheet';
		link.href = cfg.bootstrapCss || '';
		doc.head.appendChild( link );

		var estilo = doc.createElement( 'style' );
		estilo.textContent = 'body{padding:20px;background:#fff;color:#333}.card{border:1px solid #dee2e6!important;box-shadow:none!important}';
		doc.head.appendChild( estilo );

		var cabecalho = doc.createElement( 'h3' );
		cabecalho.className = 'text-primary mb-1';
		cabecalho.textContent = ( cfg.clinica || '' ) + ' — ' + titulo;
		doc.body.appendChild( cabecalho );

		if ( subtitulo ) {
			var sub = doc.createElement( 'p' );
			sub.className = 'text-muted mb-4';
			sub.textContent = subtitulo;
			doc.body.appendChild( sub );
		}

		doc.body.appendChild( doc.importNode( clone, true ) );

		janela.setTimeout( function () {
			janela.focus();
			janela.print();
		}, 600 );
	}

	/* ===================================================================== */
	/* Painel de gestão                                                      */
	/* ===================================================================== */

	var painel = document.getElementById( 'occ-painel' );

	if ( painel ) {
		iniciarPainel( painel );
	}

	function iniciarPainel( raiz ) {
		var alerta = document.getElementById( 'occ-painel-alerta' );
		var tbody = document.getElementById( 'occ-tabela-pacientes' );
		var paginacao = document.getElementById( 'occ-paginacao' );
		var busca = document.getElementById( 'occ-busca' );
		var porPagina = parseInt( raiz.dataset.porPagina, 10 ) || 10;

		var estado = {
			pagina: 1,
			busca: '',
			podeExcluir: false
		};

		var graficoDor = null;
		var graficosRelatorio = {};
		var pacienteAtual = null;

		var modalDetalhes = null;
		var modalRelatorio = null;

		if ( window.bootstrap && window.bootstrap.Modal ) {
			modalDetalhes = new window.bootstrap.Modal( document.getElementById( 'occ-modal-detalhes' ) );
			modalRelatorio = new window.bootstrap.Modal( document.getElementById( 'occ-modal-relatorio' ) );
		}

		/* --- Lista de pacientes --- */

		function carregarPacientes() {
			limparAlerta( alerta );
			tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">' + texto( 'carregando', 'Carregando...' ) + '</td></tr>';

			enviar( 'occ_listar_pacientes', {
				busca: estado.busca,
				pagina: estado.pagina,
				por_pagina: porPagina
			} )
				.then( function ( dados ) {
					estado.podeExcluir = !! dados.podeExcluir;
					renderizarPacientes( dados.itens );
					renderizarPaginacao( dados.pagina, dados.paginas );
				} )
				.catch( function ( erro ) {
					tbody.innerHTML = '';
					alertar( alerta, erro.message, 'danger' );
				} );
		}

		function celula( conteudo, classe ) {
			var td = document.createElement( 'td' );
			td.className = classe || '';
			td.textContent = conteudo === null || typeof conteudo === 'undefined' ? '—' : conteudo;
			return td;
		}

		function renderizarPacientes( itens ) {
			tbody.innerHTML = '';

			if ( ! itens.length ) {
				var linha = document.createElement( 'tr' );
				var td = document.createElement( 'td' );
				td.colSpan = 6;
				td.className = 'text-center text-muted py-4';
				td.textContent = texto( 'semPacientes', 'Nenhum paciente encontrado.' );
				linha.appendChild( td );
				tbody.appendChild( linha );
				return;
			}

			itens.forEach( function ( paciente ) {
				var tr = document.createElement( 'tr' );

				tr.appendChild( celula( paciente.nome, 'ps-3 fw-semibold' ) );
				tr.appendChild( celula( paciente.cpf, 'text-muted small' ) );
				tr.appendChild( celula( paciente.idade !== null ? paciente.idade + ' anos' : '—' ) );
				tr.appendChild( celula( paciente.diagnostico, 'small' ) );
				tr.appendChild( celula( paciente.procedimento, 'small' ) );

				var acoes = document.createElement( 'td' );
				acoes.className = 'text-end pe-3 text-nowrap';

				var verBtn = document.createElement( 'button' );
				verBtn.type = 'button';
				verBtn.className = 'btn btn-sm btn-outline-primary me-1';
				verBtn.innerHTML = '<i class="bi bi-eye me-1"></i> Detalhes';
				verBtn.addEventListener( 'click', function () {
					abrirDetalhes( paciente.id, false );
				} );
				acoes.appendChild( verBtn );

				var pdfBtn = document.createElement( 'button' );
				pdfBtn.type = 'button';
				pdfBtn.className = 'btn btn-sm btn-outline-secondary me-1';
				pdfBtn.innerHTML = '<i class="bi bi-download me-1"></i> Diagnóstico';
				pdfBtn.addEventListener( 'click', function () {
					abrirDetalhes( paciente.id, true );
				} );
				acoes.appendChild( pdfBtn );

				if ( estado.podeExcluir ) {
					var delBtn = document.createElement( 'button' );
					delBtn.type = 'button';
					delBtn.className = 'btn btn-sm btn-outline-danger';
					delBtn.title = 'Excluir paciente';
					delBtn.innerHTML = '<i class="bi bi-trash"></i>';
					delBtn.addEventListener( 'click', function () {
						if ( ! window.confirm( texto( 'confirmarExcl', 'Excluir este paciente?' ) ) ) {
							return;
						}

						enviar( 'occ_excluir_paciente', { id: paciente.id } )
							.then( function () {
								carregarPacientes();
							} )
							.catch( function ( erro ) {
								alertar( alerta, erro.message, 'danger' );
							} );
					} );
					acoes.appendChild( delBtn );
				}

				tr.appendChild( acoes );
				tbody.appendChild( tr );
			} );
		}

		function renderizarPaginacao( atual, total ) {
			paginacao.innerHTML = '';

			if ( total <= 1 ) {
				return;
			}

			function item( rotulo, pagina, desabilitado, ativo ) {
				var li = document.createElement( 'li' );
				li.className = 'page-item' + ( desabilitado ? ' disabled' : '' ) + ( ativo ? ' active' : '' );

				var a = document.createElement( 'button' );
				a.type = 'button';
				a.className = 'page-link';
				a.textContent = rotulo;

				if ( ! desabilitado && ! ativo ) {
					a.addEventListener( 'click', function () {
						estado.pagina = pagina;
						carregarPacientes();
					} );
				}

				li.appendChild( a );
				paginacao.appendChild( li );
			}

			item( texto( 'anterior', 'Anterior' ), atual - 1, atual <= 1, false );

			for ( var i = 1; i <= total; i++ ) {
				item( String( i ), i, false, i === atual );
			}

			item( texto( 'proximo', 'Próximo' ), atual + 1, atual >= total, false );
		}

		if ( busca ) {
			var timer = null;
			busca.addEventListener( 'input', function () {
				window.clearTimeout( timer );
				timer = window.setTimeout( function () {
					estado.busca = busca.value;
					estado.pagina = 1;
					carregarPacientes();
				}, 350 );
			} );
		}

		/* --- Prontuário --- */

		function abrirDetalhes( id, imprimirDepois ) {
			enviar( 'occ_detalhes_paciente', { id: id } )
				.then( function ( dados ) {
					pacienteAtual = dados;
					preencherProntuario( dados );

					if ( modalDetalhes ) {
						modalDetalhes.show();
					}

					window.setTimeout( function () {
						desenharCurvaDor( dados.serie );

						if ( imprimirDepois ) {
							window.setTimeout( function () {
								imprimir( 'occ-conteudo-prontuario', 'Prontuário Médico', dados.paciente.nome );
							}, 500 );
						}
					}, 200 );
				} )
				.catch( function ( erro ) {
					alertar( alerta, erro.message, 'danger' );
				} );
		}

		function definirTexto( id, valor ) {
			var el = document.getElementById( id );
			if ( el ) {
				el.textContent = ( valor === null || valor === '' || typeof valor === 'undefined' ) ? '—' : valor;
			}
		}

		function preencherProntuario( dados ) {
			var p = dados.paciente;

			definirTexto( 'occ-res-nome', p.nome );
			definirTexto( 'occ-res-cpf', p.cpf );
			definirTexto( 'occ-res-idade', p.idade !== null ? p.idade + ' anos' : '—' );
			definirTexto( 'occ-res-diagnostico', p.diagnostico );
			definirTexto( 'occ-res-procedimento', p.procedimento );
			definirTexto( 'occ-res-data-procedimento', p.data_procedimento );

			var macnab = document.getElementById( 'occ-res-macnab' );
			if ( macnab ) {
				macnab.textContent = dados.desfecho || '—';
				macnab.className = 'd-block fw-bold ' + classeDesfecho( dados.desfecho );
			}

			// Linha de badges com o VAS de cada período.
			var linha = document.getElementById( 'occ-hist-valores' );
			if ( linha ) {
				linha.innerHTML = '';
				( dados.serie.valores || [] ).forEach( function ( valor ) {
					var td = document.createElement( 'td' );
					var badge = document.createElement( 'span' );
					badge.className = 'badge ' + classeDor( valor );
					badge.textContent = ( valor === null || typeof valor === 'undefined' ) ? '—' : valor;
					td.appendChild( badge );
					linha.appendChild( td );
				} );
			}

			var historico = document.getElementById( 'occ-tabela-historico' );
			if ( ! historico ) {
				return;
			}

			historico.innerHTML = '';

			if ( ! dados.historico.length ) {
				var vazia = document.createElement( 'tr' );
				var td = document.createElement( 'td' );
				td.colSpan = 5;
				td.className = 'text-center text-muted';
				td.textContent = texto( 'semHistorico', 'Nenhum histórico registrado.' );
				vazia.appendChild( td );
				historico.appendChild( vazia );
				return;
			}

			dados.historico.forEach( function ( registro ) {
				var tr = document.createElement( 'tr' );

				tr.appendChild( celula( registro.data, 'text-muted small' ) );
				tr.appendChild( celula( registro.periodo, 'fw-semibold' ) );

				var tdDor = document.createElement( 'td' );
				var badge = document.createElement( 'span' );
				badge.className = 'badge ' + classeDor( registro.dor );
				badge.textContent = ( registro.dor === null || typeof registro.dor === 'undefined' ) ? '—' : registro.dor + ' pts';
				tdDor.appendChild( badge );
				tr.appendChild( tdDor );

				var tdMacnab = document.createElement( 'td' );
				tdMacnab.className = 'fw-semibold ' + classeDesfecho( registro.macnab );
				tdMacnab.textContent = registro.macnab || '—';
				tr.appendChild( tdMacnab );

				var tdResp = document.createElement( 'td' );
				tdResp.className = 'text-muted small';
				tdResp.textContent = registro.respostas || '—';
				tr.appendChild( tdResp );

				historico.appendChild( tr );
			} );
		}

		function desenharCurvaDor( serie ) {
			var canvas = document.getElementById( 'occ-grafico-dor' );

			if ( ! canvas || ! window.Chart ) {
				return;
			}

			if ( graficoDor ) {
				graficoDor.destroy();
			}

			graficoDor = new window.Chart( canvas.getContext( '2d' ), {
				type: 'line',
				data: {
					labels: serie.labels,
					datasets: [ {
						label: 'Nível de Dor (VAS 0-10)',
						data: serie.valores,
						borderColor: CORES.primaria,
						backgroundColor: CORES.primariaClara,
						borderWidth: 2.5,
						tension: 0.2,
						fill: true,
						spanGaps: true,
						pointBackgroundColor: CORES.primaria,
						pointRadius: 4
					} ]
				},
				options: {
					responsive: true,
					maintainAspectRatio: false,
					animation: false,
					scales: {
						y: { beginAtZero: true, max: 10, ticks: { stepSize: 2 } }
					}
				}
			} );
		}

		var botaoImprimirProntuario = document.getElementById( 'occ-imprimir-prontuario' );
		if ( botaoImprimirProntuario ) {
			botaoImprimirProntuario.addEventListener( 'click', function () {
				imprimir(
					'occ-conteudo-prontuario',
					'Prontuário Médico',
					pacienteAtual ? pacienteAtual.paciente.nome : ''
				);
			} );
		}

		/* --- Relatório global --- */

		var filtroMes = document.getElementById( 'occ-filtro-mes' );
		var filtroAno = document.getElementById( 'occ-filtro-ano' );
		var botaoRelatorio = document.getElementById( 'occ-abrir-relatorio' );

		function carregarRelatorio() {
			enviar( 'occ_relatorio_geral', {
				mes: filtroMes ? filtroMes.value : 'todos',
				ano: filtroAno ? filtroAno.value : 'todos'
			} )
				.then( function ( dados ) {
					preencherRelatorio( dados );
				} )
				.catch( function ( erro ) {
					alertar( alerta, erro.message, 'danger' );
				} );
		}

		function preencherRelatorio( dados ) {
			definirTexto( 'occ-badge-total', 'Tratamentos no período: ' + dados.total_pacientes );
			definirTexto( 'occ-kpi-sucesso', dados.kpi.taxa_sucesso + '%' );
			definirTexto( 'occ-kpi-sucesso-base', 'base: ' + dados.com_desfecho + ' paciente(s) com desfecho' );
			definirTexto( 'occ-kpi-procedimento', dados.kpi.procedimento_frequente );
			// Redução positiva = melhora (dor caiu); negativa = piora.
			var reducao = dados.kpi.reducao_media;
			var sinal = reducao > 0 ? '- ' : ( reducao < 0 ? '+ ' : '' );
			definirTexto( 'occ-kpi-reducao', sinal + Math.abs( reducao ).toFixed( 1 ) + ' pts' );

			desenharGraficosRelatorio( dados );
		}

		function destruirGrafico( chave ) {
			if ( graficosRelatorio[ chave ] ) {
				graficosRelatorio[ chave ].destroy();
				delete graficosRelatorio[ chave ];
			}
		}

		function contexto( id ) {
			var canvas = document.getElementById( id );
			return canvas ? canvas.getContext( '2d' ) : null;
		}

		function desenharGraficosRelatorio( dados ) {
			if ( ! window.Chart ) {
				return;
			}

			var opcoesBase = { responsive: true, maintainAspectRatio: false, animation: false };

			// 1. Macnab por procedimento (barras empilhadas).
			destruirGrafico( 'macnab' );
			var ctxMacnab = contexto( 'occ-grafico-macnab' );
			if ( ctxMacnab ) {
				graficosRelatorio.macnab = new window.Chart( ctxMacnab, {
					type: 'bar',
					data: {
						labels: dados.grafico_macnab.labels,
						datasets: [
							{ label: 'Excelente / Bom', data: dados.grafico_macnab.sucesso, backgroundColor: CORES.sucesso },
							{ label: 'Satisfatório / Insatisfatório', data: dados.grafico_macnab.insucesso, backgroundColor: CORES.perigo }
						]
					},
					options: Object.assign( {}, opcoesBase, {
						scales: {
							x: { stacked: true, ticks: { autoSkip: false, maxRotation: 30, minRotation: 0 } },
							y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } }
						}
					} )
				} );
			}

			// 2. Redução de dor vs. idade (dispersão).
			destruirGrafico( 'idade' );
			var ctxIdade = contexto( 'occ-grafico-idade' );
			if ( ctxIdade ) {
				graficosRelatorio.idade = new window.Chart( ctxIdade, {
					type: 'scatter',
					data: {
						datasets: [ {
							label: 'Pacientes',
							data: dados.grafico_scatter,
							backgroundColor: CORES.primaria,
							pointRadius: 6
						} ]
					},
					options: Object.assign( {}, opcoesBase, {
						plugins: {
							tooltip: {
								callbacks: {
									label: function ( item ) {
										var ponto = item.raw || {};
										return ( ponto.nome || '' ) + ' — ' + ponto.x + ' anos, redução de ' + ponto.y + ' pts';
									}
								}
							}
						},
						scales: {
							x: { title: { display: true, text: 'Idade (anos)' } },
							y: { title: { display: true, text: 'Redução da dor (pts)' }, beginAtZero: true }
						}
					} )
				} );
			}

			// 3. Melhor desempenho (barras horizontais).
			destruirGrafico( 'melhores' );
			var ctxMelhores = contexto( 'occ-grafico-melhores' );
			if ( ctxMelhores ) {
				graficosRelatorio.melhores = new window.Chart( ctxMelhores, {
					type: 'bar',
					data: {
						labels: dados.grafico_melhores.labels,
						datasets: [ {
							label: 'Redução média de dor (pts)',
							data: dados.grafico_melhores.valores,
							backgroundColor: CORES.sucesso
						} ]
					},
					options: Object.assign( {}, opcoesBase, {
						indexAxis: 'y',
						scales: { x: { beginAtZero: true, max: 10 } }
					} )
				} );
			}

			// 4. Pior desempenho (barras horizontais).
			destruirGrafico( 'piores' );
			var ctxPiores = contexto( 'occ-grafico-piores' );
			if ( ctxPiores ) {
				graficosRelatorio.piores = new window.Chart( ctxPiores, {
					type: 'bar',
					data: {
						labels: dados.grafico_piores.labels,
						datasets: [ {
							label: 'Desfecho satisfatório/insatisfatório (%)',
							data: dados.grafico_piores.valores,
							backgroundColor: CORES.perigo
						} ]
					},
					options: Object.assign( {}, opcoesBase, {
						indexAxis: 'y',
						scales: { x: { beginAtZero: true, max: 100 } }
					} )
				} );
			}
		}

		if ( botaoRelatorio ) {
			botaoRelatorio.addEventListener( 'click', function () {
				if ( filtroMes ) {
					filtroMes.value = 'todos';
				}

				if ( filtroAno ) {
					filtroAno.value = 'todos';
				}

				if ( modalRelatorio ) {
					modalRelatorio.show();
				}

				window.setTimeout( carregarRelatorio, 250 );
			} );
		}

		if ( filtroMes ) {
			filtroMes.addEventListener( 'change', carregarRelatorio );
		}

		if ( filtroAno ) {
			filtroAno.addEventListener( 'change', carregarRelatorio );
		}

		var botaoImprimirRelatorio = document.getElementById( 'occ-imprimir-relatorio' );
		if ( botaoImprimirRelatorio ) {
			botaoImprimirRelatorio.addEventListener( 'click', function () {
				var mes = filtroMes && filtroMes.options[ filtroMes.selectedIndex ] ? filtroMes.options[ filtroMes.selectedIndex ].text : '';
				var ano = filtroAno && filtroAno.options[ filtroAno.selectedIndex ] ? filtroAno.options[ filtroAno.selectedIndex ].text : '';

				imprimir( 'occ-conteudo-relatorio', 'Relatório Clínico Consolidado', 'Período analisado: ' + mes + ' / ' + ano );
			} );
		}

		carregarPacientes();
	}

	/* ===================================================================== */
	/* Formulário preenchido pela equipe clínica                             */
	/* ===================================================================== */

	var formMedicoRaiz = document.getElementById( 'occ-form-medico' );

	if ( formMedicoRaiz ) {
		iniciarFormularioMedico();
	}

	function iniciarFormularioMedico() {
		var form = document.getElementById( 'occ-medico-form' );
		var alerta = document.getElementById( 'occ-medico-alerta' );
		var campoCpf = document.getElementById( 'occ-med-cpf' );
		var statusCpf = document.getElementById( 'occ-med-status-cpf' );
		var selectPeriodo = document.getElementById( 'occ-med-periodo' );
		var todosPeriodos = selectPeriodo ? Array.prototype.slice.call( selectPeriodo.options ) : [];

		document.addEventListener( 'input', function ( evento ) {
			var alvo = evento.target;

			if ( alvo.classList && alvo.classList.contains( 'occ-cpf' ) ) {
				var digitos = ( alvo.value || '' ).replace( /\D/g, '' ).slice( 0, 11 );

				if ( digitos.length > 9 ) {
					alvo.value = digitos.replace( /(\d{3})(\d{3})(\d{3})(\d{1,2})/, '$1.$2.$3-$4' );
				} else if ( digitos.length > 6 ) {
					alvo.value = digitos.replace( /(\d{3})(\d{3})(\d{1,3})/, '$1.$2.$3' );
				} else if ( digitos.length > 3 ) {
					alvo.value = digitos.replace( /(\d{3})(\d{1,3})/, '$1.$2' );
				}
			}

			if ( alvo.classList && alvo.classList.contains( 'occ-range' ) ) {
				var saida = document.getElementById( alvo.dataset.output );
				if ( saida ) {
					saida.textContent = alvo.value;
				}
			}
		} );

		function definirValor( id, valor ) {
			var el = document.getElementById( id );
			if ( el && valor !== null && typeof valor !== 'undefined' && valor !== '' ) {
				el.value = valor;
			}
		}

		function filtrarPeriodos( disponiveis ) {
			if ( ! selectPeriodo ) {
				return;
			}

			var slugs = ( disponiveis || [] ).map( function ( periodo ) {
				return periodo.slug;
			} );

			selectPeriodo.innerHTML = '';

			todosPeriodos.forEach( function ( opcao ) {
				if ( opcao.value === '' ) {
					selectPeriodo.appendChild( opcao.cloneNode( true ) );
					return;
				}

				if ( ! disponiveis || slugs.indexOf( opcao.value ) !== -1 ) {
					selectPeriodo.appendChild( opcao.cloneNode( true ) );
				}
			} );
		}

		function buscarPorCpf() {
			if ( ! campoCpf || ( campoCpf.value || '' ).replace( /\D/g, '' ).length !== 11 ) {
				return;
			}

			enviar( 'occ_buscar_paciente_cpf', { cpf: campoCpf.value } )
				.then( function ( dados ) {
					if ( ! dados.encontrado ) {
						if ( statusCpf ) {
							statusCpf.className = 'form-text text-warning';
							statusCpf.textContent = 'CPF sem cadastro — o paciente será criado ao salvar.';
						}
						filtrarPeriodos( null );
						return;
					}

					if ( statusCpf ) {
						statusCpf.className = 'form-text text-success';
						statusCpf.textContent = 'Paciente encontrado: ' + dados.paciente.nome;
					}

					definirValor( 'occ-med-nome', dados.paciente.nome );
					definirValor( 'occ-med-idade', dados.paciente.idade );
					definirValor( 'occ-med-sexo', dados.paciente.sexo );
					definirValor( 'occ-med-telefone', dados.paciente.telefone );
					definirValor( 'occ-med-diagnostico', dados.paciente.diagnostico );
					definirValor( 'occ-med-procedimento', dados.paciente.procedimento );

					filtrarPeriodos( dados.periodos );
				} )
				.catch( function ( erro ) {
					if ( statusCpf ) {
						statusCpf.className = 'form-text text-danger';
						statusCpf.textContent = erro.message;
					}
				} );
		}

		var botaoBuscar = document.getElementById( 'occ-med-buscar' );
		if ( botaoBuscar ) {
			botaoBuscar.addEventListener( 'click', buscarPorCpf );
		}

		if ( campoCpf ) {
			campoCpf.addEventListener( 'blur', buscarPorCpf );
		}

		if ( form ) {
			form.addEventListener( 'submit', function ( evento ) {
				evento.preventDefault();
				limparAlerta( alerta );

				if ( ! form.checkValidity() ) {
					form.reportValidity();
					return;
				}

				var botao = form.querySelector( 'button[type="submit"]' );
				var dados = new FormData( form );
				dados.append( 'action', 'occ_medico_salvar_avaliacao' );
				dados.append( 'nonce', cfg.nonce );

				if ( botao ) {
					botao.disabled = true;
				}

				fetch( cfg.ajaxUrl, { method: 'POST', credentials: 'same-origin', body: dados } )
					.then( function ( resposta ) {
						return resposta.json();
					} )
					.then( function ( json ) {
						if ( ! json || ! json.success ) {
							throw new Error( ( json && json.data && json.data.message ) || texto( 'erroGenerico', 'Erro inesperado.' ) );
						}

						alertar( alerta, json.data.message + ' (' + json.data.paciente + ')', 'success' );
						form.reset();

						if ( statusCpf ) {
							statusCpf.textContent = '';
						}

						filtrarPeriodos( null );
						window.scrollTo( { top: formMedicoRaiz.offsetTop, behavior: 'smooth' } );
					} )
					.catch( function ( erro ) {
						alertar( alerta, erro.message, 'danger' );
					} )
					.finally( function () {
						if ( botao ) {
							botao.disabled = false;
						}
					} );
			} );
		}
	}
} )();
