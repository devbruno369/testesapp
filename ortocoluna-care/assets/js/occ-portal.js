/**
 * Portal do Paciente - OrtoColuna Care.
 *
 * Fluxo: identificação por CPF -> cadastro (apenas no primeiro acesso) ->
 * questionário do período de retorno -> histórico longitudinal.
 */
( function () {
	'use strict';

	var cfg = window.OCC_PORTAL || {};
	var root = document.getElementById( 'occ-portal' );

	if ( ! root || ! cfg.ajaxUrl ) {
		return;
	}

	var STORAGE_KEY = 'occ_portal_token';

	var telaIdentificacao = document.getElementById( 'occ-tela-identificacao' );
	var telaCadastro = document.getElementById( 'occ-tela-cadastro' );
	var telaPortal = document.getElementById( 'occ-tela-portal' );
	var alerta = document.getElementById( 'occ-alerta' );

	var formIdentificacao = document.getElementById( 'occ-form-identificacao' );
	var formCadastro = document.getElementById( 'occ-form-cadastro' );
	var formAvaliacao = document.getElementById( 'occ-form-avaliacao' );

	var selectPeriodo = document.getElementById( 'occ-reg-periodo' );
	var tabelaRegistros = document.getElementById( 'occ-tabela-registros' );
	var contador = document.getElementById( 'occ-contador' );

	var cpfPendente = '';

	/* --------------------------------------------------------------------- */
	/* Utilidades                                                            */
	/* --------------------------------------------------------------------- */

	function texto( chave, alternativo ) {
		return ( cfg.i18n && cfg.i18n[ chave ] ) || alternativo || '';
	}

	function lerToken() {
		try {
			return window.sessionStorage.getItem( STORAGE_KEY ) || '';
		} catch ( e ) {
			return '';
		}
	}

	function gravarToken( token ) {
		try {
			if ( token ) {
				window.sessionStorage.setItem( STORAGE_KEY, token );
			} else {
				window.sessionStorage.removeItem( STORAGE_KEY );
			}
		} catch ( e ) {
			/* sessionStorage indisponível (navegação privada): segue sem persistir. */
		}
	}

	function mostrarAlerta( mensagem, tipo ) {
		if ( ! alerta ) {
			return;
		}

		alerta.className = 'alert alert-' + ( tipo || 'info' );
		alerta.textContent = mensagem;
		alerta.classList.remove( 'd-none' );
		alerta.scrollIntoView( { behavior: 'smooth', block: 'nearest' } );
	}

	function limparAlerta() {
		if ( alerta ) {
			alerta.classList.add( 'd-none' );
			alerta.textContent = '';
		}
	}

	function mostrarTela( tela ) {
		[ telaIdentificacao, telaCadastro, telaPortal ].forEach( function ( el ) {
			if ( el ) {
				el.classList.add( 'd-none' );
			}
		} );

		if ( tela ) {
			tela.classList.remove( 'd-none' );
		}
	}

	function ocupado( botao, ativo, rotuloOriginal ) {
		if ( ! botao ) {
			return;
		}

		botao.disabled = ativo;

		if ( ativo ) {
			botao.dataset.occLabel = botao.innerHTML;
			botao.innerHTML = '<span class="occ-spinner" aria-hidden="true"></span>' + texto( 'processando', 'Processando...' );
		} else if ( botao.dataset.occLabel ) {
			botao.innerHTML = rotuloOriginal || botao.dataset.occLabel;
			delete botao.dataset.occLabel;
		}
	}

	function enviar( dados ) {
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
					var erro = new Error( ( json && json.data && json.data.message ) || texto( 'erroGenerico', 'Erro inesperado.' ) );
					erro.expirou = !! ( json && json.data && json.data.expirou );
					throw erro;
				}

				return json.data;
			} );
	}

	function corpoBase( acao ) {
		var dados = new FormData();
		dados.append( 'action', acao );
		dados.append( 'nonce', cfg.nonce );

		return dados;
	}

	function tratarErro( erro ) {
		if ( erro && erro.expirou ) {
			gravarToken( '' );
			mostrarTela( telaIdentificacao );
		}

		mostrarAlerta( ( erro && erro.message ) || texto( 'erroGenerico', 'Erro inesperado.' ), 'danger' );
	}

	/* --------------------------------------------------------------------- */
	/* Máscara de CPF e escala de dor                                        */
	/* --------------------------------------------------------------------- */

	function mascararCpf( valor ) {
		var digitos = ( valor || '' ).replace( /\D/g, '' ).slice( 0, 11 );
		var saida = digitos;

		if ( digitos.length > 9 ) {
			saida = digitos.replace( /(\d{3})(\d{3})(\d{3})(\d{1,2})/, '$1.$2.$3-$4' );
		} else if ( digitos.length > 6 ) {
			saida = digitos.replace( /(\d{3})(\d{3})(\d{1,3})/, '$1.$2.$3' );
		} else if ( digitos.length > 3 ) {
			saida = digitos.replace( /(\d{3})(\d{1,3})/, '$1.$2' );
		}

		return saida;
	}

	document.addEventListener( 'input', function ( evento ) {
		var alvo = evento.target;

		if ( alvo.classList && alvo.classList.contains( 'occ-cpf' ) ) {
			alvo.value = mascararCpf( alvo.value );
		}

		if ( alvo.classList && alvo.classList.contains( 'occ-range' ) ) {
			var saida = document.getElementById( alvo.dataset.output );
			if ( saida ) {
				saida.textContent = alvo.value;
			}
		}
	} );

	/* --------------------------------------------------------------------- */
	/* Renderização do portal                                                */
	/* --------------------------------------------------------------------- */

	function aplicarPayload( dados ) {
		if ( dados.paciente ) {
			var saudacao = document.getElementById( 'occ-saudacao' );
			var subtitulo = document.getElementById( 'occ-subtitulo' );

			if ( saudacao ) {
				saudacao.textContent = 'Olá, ' + dados.paciente.nome + '!';
			}

			if ( subtitulo && dados.paciente.procedimento ) {
				subtitulo.textContent =
					'Procedimento realizado: ' + dados.paciente.procedimento +
					'. Vamos registrar sua evolução de hoje?';
			}
		}

		atualizarPeriodos( dados.periodos || [] );
		renderizarRegistros( dados.registros || [] );

		var campoData = document.getElementById( 'occ-reg-data' );
		if ( campoData && dados.hoje ) {
			campoData.value = dados.hoje;
			campoData.max = dados.hoje;
		}
	}

	function atualizarPeriodos( periodos ) {
		if ( ! selectPeriodo ) {
			return;
		}

		selectPeriodo.innerHTML = '';

		if ( ! periodos.length ) {
			var vazio = document.createElement( 'option' );
			vazio.value = '';
			vazio.disabled = true;
			vazio.selected = true;
			vazio.textContent = texto( 'concluido', 'Todos os períodos já foram concluídos!' );
			selectPeriodo.appendChild( vazio );
			selectPeriodo.disabled = true;
			desabilitarFormulario( true );
			return;
		}

		selectPeriodo.disabled = false;
		desabilitarFormulario( false );

		// Exibe apenas o próximo período pendente, como no fluxo original.
		var proximo = periodos[ 0 ];
		var opcao = document.createElement( 'option' );
		opcao.value = proximo.slug;
		opcao.textContent = proximo.label;
		opcao.selected = true;
		selectPeriodo.appendChild( opcao );
	}

	function desabilitarFormulario( desabilitar ) {
		if ( ! formAvaliacao ) {
			return;
		}

		var campos = formAvaliacao.querySelectorAll( 'input, select, textarea, button' );

		Array.prototype.forEach.call( campos, function ( campo ) {
			if ( campo === selectPeriodo ) {
				return;
			}

			campo.disabled = desabilitar;
		} );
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

	function renderizarRegistros( registros ) {
		if ( ! tabelaRegistros ) {
			return;
		}

		tabelaRegistros.innerHTML = '';

		if ( contador ) {
			contador.textContent = registros.length + ' ' + texto( 'registros', 'registro(s)' );
		}

		if ( ! registros.length ) {
			var linhaVazia = document.createElement( 'tr' );
			var celulaVazia = document.createElement( 'td' );
			celulaVazia.colSpan = 4;
			celulaVazia.className = 'text-center text-muted py-4';
			celulaVazia.textContent = texto( 'semRegistros', 'Nenhum registro encontrado.' );
			linhaVazia.appendChild( celulaVazia );
			tabelaRegistros.appendChild( linhaVazia );
			return;
		}

		registros.forEach( function ( registro ) {
			var linha = document.createElement( 'tr' );

			var tdData = document.createElement( 'td' );
			tdData.className = 'ps-3 text-muted small fw-semibold';
			tdData.textContent = registro.data;

			var tdPeriodo = document.createElement( 'td' );
			tdPeriodo.className = 'fw-semibold';
			tdPeriodo.textContent = registro.periodo;

			var tdDor = document.createElement( 'td' );
			var badge = document.createElement( 'span' );
			badge.className = 'badge ' + classeDor( registro.dor );
			badge.textContent = ( registro.dor === null || typeof registro.dor === 'undefined' ) ? '—' : registro.dor + ' pts';
			tdDor.appendChild( badge );

			var tdResumo = document.createElement( 'td' );
			tdResumo.className = 'text-muted small';
			var span = document.createElement( 'span' );
			span.className = 'occ-resumo';
			span.textContent = registro.resumo || '';
			tdResumo.appendChild( span );

			linha.appendChild( tdData );
			linha.appendChild( tdPeriodo );
			linha.appendChild( tdDor );
			linha.appendChild( tdResumo );
			tabelaRegistros.appendChild( linha );
		} );
	}

	/* --------------------------------------------------------------------- */
	/* Ações                                                                 */
	/* --------------------------------------------------------------------- */

	if ( formIdentificacao ) {
		formIdentificacao.addEventListener( 'submit', function ( evento ) {
			evento.preventDefault();
			limparAlerta();

			var botao = formIdentificacao.querySelector( 'button[type="submit"]' );
			var campoCpf = document.getElementById( 'occ-cpf-login' );
			var campoNascimento = document.getElementById( 'occ-nascimento-login' );

			var dados = corpoBase( 'occ_identificar' );
			dados.append( 'cpf', campoCpf ? campoCpf.value : '' );

			if ( campoNascimento ) {
				dados.append( 'nascimento', campoNascimento.value );
			}

			ocupado( botao, true );

			enviar( dados )
				.then( function ( resposta ) {
					if ( resposta.cadastrado ) {
						gravarToken( resposta.token );
						aplicarPayload( resposta );
						mostrarTela( telaPortal );
						return;
					}

					cpfPendente = resposta.cpf;
					var visivel = document.getElementById( 'occ-cad-cpf-visivel' );
					if ( visivel ) {
						visivel.textContent = resposta.cpf;
					}
					mostrarTela( telaCadastro );
				} )
				.catch( tratarErro )
				.finally( function () {
					ocupado( botao, false );
				} );
		} );
	}

	var botaoVoltar = document.getElementById( 'occ-cancelar-cadastro' );
	if ( botaoVoltar ) {
		botaoVoltar.addEventListener( 'click', function () {
			limparAlerta();
			mostrarTela( telaIdentificacao );
		} );
	}

	if ( formCadastro ) {
		formCadastro.addEventListener( 'submit', function ( evento ) {
			evento.preventDefault();
			limparAlerta();

			if ( ! formCadastro.checkValidity() ) {
				formCadastro.reportValidity();
				return;
			}

			var botao = formCadastro.querySelector( 'button[type="submit"]' );
			var dados = corpoBase( 'occ_cadastrar' );

			new FormData( formCadastro ).forEach( function ( valor, chave ) {
				dados.append( chave, valor );
			} );

			dados.append( 'cpf', cpfPendente );

			var consentimento = document.getElementById( 'occ-cad-consentimento' );
			if ( consentimento && consentimento.checked ) {
				dados.append( 'consentimento', '1' );
			}

			ocupado( botao, true );

			enviar( dados )
				.then( function ( resposta ) {
					gravarToken( resposta.token );
					aplicarPayload( resposta );
					mostrarTela( telaPortal );
				} )
				.catch( tratarErro )
				.finally( function () {
					ocupado( botao, false );
				} );
		} );
	}

	if ( formAvaliacao ) {
		formAvaliacao.addEventListener( 'submit', function ( evento ) {
			evento.preventDefault();
			limparAlerta();

			if ( ! formAvaliacao.checkValidity() ) {
				formAvaliacao.reportValidity();
				return;
			}

			var botao = document.getElementById( 'occ-btn-salvar' );
			var dados = corpoBase( 'occ_salvar_avaliacao' );

			new FormData( formAvaliacao ).forEach( function ( valor, chave ) {
				dados.append( chave, valor );
			} );

			dados.append( 'token', lerToken() );

			ocupado( botao, true );

			enviar( dados )
				.then( function ( resposta ) {
					formAvaliacao.reset();
					reiniciarEscalas();
					aplicarPayload( resposta );
					mostrarAlerta( resposta.message || texto( 'sucesso', 'Avaliação registrada!' ), 'success' );
				} )
				.catch( tratarErro )
				.finally( function () {
					ocupado( botao, false );
				} );
		} );
	}

	function reiniciarEscalas() {
		var escalas = document.querySelectorAll( '.occ-range' );

		Array.prototype.forEach.call( escalas, function ( escala ) {
			var saida = document.getElementById( escala.dataset.output );
			if ( saida ) {
				saida.textContent = escala.value;
			}
		} );
	}

	var botaoSair = document.getElementById( 'occ-sair' );
	if ( botaoSair ) {
		botaoSair.addEventListener( 'click', function () {
			var dados = corpoBase( 'occ_logout' );
			dados.append( 'token', lerToken() );

			enviar( dados ).catch( function () {} ).finally( function () {
				gravarToken( '' );
				cpfPendente = '';
				limparAlerta();

				if ( formIdentificacao ) {
					formIdentificacao.reset();
				}

				mostrarTela( telaIdentificacao );
			} );
		} );
	}

	/* --------------------------------------------------------------------- */
	/* Restauração da sessão ao recarregar a página                          */
	/* --------------------------------------------------------------------- */

	( function restaurarSessao() {
		var token = lerToken();

		if ( ! token ) {
			return;
		}

		var dados = corpoBase( 'occ_sessao' );
		dados.append( 'token', token );

		enviar( dados )
			.then( function ( resposta ) {
				aplicarPayload( resposta );
				mostrarTela( telaPortal );
			} )
			.catch( function () {
				gravarToken( '' );
			} );
	} )();
} )();
