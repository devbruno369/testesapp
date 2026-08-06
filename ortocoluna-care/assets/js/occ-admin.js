/**
 * Telas administrativas: editor de perguntas e configurações.
 */
( function () {
	'use strict';

	var cfg = window.OCC_ADMIN || {};

	function texto( chave, alternativo ) {
		return ( cfg.i18n && cfg.i18n[ chave ] ) || alternativo || '';
	}

	/* --------------------------------------------------------------------- */
	/* Editor de perguntas                                                   */
	/* --------------------------------------------------------------------- */

	var selectTipo = document.getElementById( 'occ-tipo' );
	var blocoOpcoes = document.getElementById( 'occ-bloco-opcoes' );
	var blocoRange = document.getElementById( 'occ-bloco-range' );
	var tabelaOpcoes = document.getElementById( 'occ-tabela-opcoes' );
	var botaoAddOpcao = document.getElementById( 'occ-adicionar-opcao' );

	var TIPOS_COM_OPCOES = [ 'select', 'radio', 'checkbox' ];

	function alternarBlocos() {
		if ( ! selectTipo ) {
			return;
		}

		var tipo = selectTipo.value;

		if ( blocoOpcoes ) {
			blocoOpcoes.style.display = TIPOS_COM_OPCOES.indexOf( tipo ) !== -1 ? '' : 'none';
		}

		if ( blocoRange ) {
			blocoRange.style.display = tipo === 'range' ? '' : 'none';
		}
	}

	if ( selectTipo ) {
		selectTipo.addEventListener( 'change', alternarBlocos );
		alternarBlocos();
	}

	function proximoIndiceOpcao() {
		if ( ! tabelaOpcoes ) {
			return 0;
		}

		var maior = -1;

		Array.prototype.forEach.call( tabelaOpcoes.querySelectorAll( 'input[name^="opcoes["]' ), function ( campo ) {
			var achado = campo.name.match( /opcoes\[(\d+)\]/ );

			if ( achado ) {
				maior = Math.max( maior, parseInt( achado[ 1 ], 10 ) );
			}
		} );

		return maior + 1;
	}

	function criarCampo( tipo, nome, classe ) {
		var campo = document.createElement( 'input' );
		campo.type = tipo;
		campo.name = nome;
		campo.className = classe || 'widefat';

		if ( tipo === 'number' ) {
			campo.step = 'any';
		}

		return campo;
	}

	if ( botaoAddOpcao && tabelaOpcoes ) {
		botaoAddOpcao.addEventListener( 'click', function () {
			var indice = proximoIndiceOpcao();
			var corpo = tabelaOpcoes.querySelector( 'tbody' );
			var linha = document.createElement( 'tr' );
			linha.className = 'occ-linha-opcao';

			[ 'valor', 'rotulo' ].forEach( function ( chave ) {
				var td = document.createElement( 'td' );
				td.appendChild( criarCampo( 'text', 'opcoes[' + indice + '][' + chave + ']' ) );
				linha.appendChild( td );
			} );

			var tdPontos = document.createElement( 'td' );
			tdPontos.appendChild( criarCampo( 'number', 'opcoes[' + indice + '][pontos]' ) );
			linha.appendChild( tdPontos );

			var tdAcao = document.createElement( 'td' );
			var remover = document.createElement( 'button' );
			remover.type = 'button';
			remover.className = 'button-link delete occ-remover-opcao';
			remover.textContent = texto( 'remover', 'Remover' );
			tdAcao.appendChild( remover );
			linha.appendChild( tdAcao );

			corpo.appendChild( linha );
		} );
	}

	/* --------------------------------------------------------------------- */
	/* Períodos de retorno                                                   */
	/* --------------------------------------------------------------------- */

	var tabelaPeriodos = document.getElementById( 'occ-tabela-periodos' );
	var botaoAddPeriodo = document.getElementById( 'occ-adicionar-periodo' );

	if ( botaoAddPeriodo && tabelaPeriodos ) {
		botaoAddPeriodo.addEventListener( 'click', function () {
			var corpo = tabelaPeriodos.querySelector( 'tbody' );
			var indice = corpo.querySelectorAll( 'tr' ).length;

			// Usa um índice livre mesmo depois de remoções.
			while ( corpo.querySelector( 'input[name="periodos[' + indice + '][slug]"]' ) ) {
				indice++;
			}

			var linha = document.createElement( 'tr' );
			linha.className = 'occ-linha-periodo';

			[ 'slug', 'label' ].forEach( function ( chave ) {
				var td = document.createElement( 'td' );
				td.appendChild( criarCampo( 'text', 'periodos[' + indice + '][' + chave + ']' ) );
				linha.appendChild( td );
			} );

			var tdAcao = document.createElement( 'td' );
			var remover = document.createElement( 'button' );
			remover.type = 'button';
			remover.className = 'button-link delete occ-remover-periodo';
			remover.textContent = texto( 'remover', 'Remover' );
			tdAcao.appendChild( remover );
			linha.appendChild( tdAcao );

			corpo.appendChild( linha );
		} );
	}

	/* --------------------------------------------------------------------- */
	/* Remoções e confirmações                                               */
	/* --------------------------------------------------------------------- */

	document.addEventListener( 'click', function ( evento ) {
		var alvo = evento.target;

		if ( ! alvo.classList ) {
			return;
		}

		if ( alvo.classList.contains( 'occ-remover-opcao' ) || alvo.classList.contains( 'occ-remover-periodo' ) ) {
			evento.preventDefault();
			var linha = alvo.closest( 'tr' );

			if ( linha ) {
				linha.parentNode.removeChild( linha );
			}

			return;
		}

		if ( alvo.classList.contains( 'occ-excluir-pergunta' ) ) {
			if ( ! window.confirm( texto( 'confirmarExcl', 'Excluir esta pergunta?' ) ) ) {
				evento.preventDefault();
			}

			return;
		}

		if ( alvo.classList.contains( 'occ-excluir-paciente' ) ) {
			if ( ! window.confirm( texto( 'confirmarPac', 'Excluir este paciente?' ) ) ) {
				evento.preventDefault();
			}
		}
	} );
} )();
