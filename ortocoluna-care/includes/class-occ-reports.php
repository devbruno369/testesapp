<?php
/**
 * Indicadores clínicos agregados do painel médico.
 *
 * @package OrtoColunaCare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Cálculo dos KPIs e das séries dos gráficos.
 */
class OCC_Reports {

	/**
	 * Monta o relatório global aplicando o filtro de mês/ano.
	 *
	 * @param array $args Filtros: 'mes' e 'ano'.
	 * @return array
	 */
	public static function build( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'mes' => 'todos',
				'ano' => 'todos',
			)
		);

		$patients    = OCC_Patients::get_for_report( $args );
		$evaluations = OCC_Evaluations::get_by_patients( wp_list_pluck( $patients, 'id' ) );
		$success     = OCC_Settings::success_outcomes();

		$total_pacientes  = count( $patients );
		$por_procedimento = array();
		$scatter          = array();
		$reducoes         = array();
		$sucessos         = 0;
		$com_desfecho     = 0;
		$total_avaliacoes = 0;

		foreach ( $patients as $patient ) {
			$list             = isset( $evaluations[ $patient['id'] ] ) ? $evaluations[ $patient['id'] ] : array();
			$total_avaliacoes += count( $list );
			$procedimento     = '' !== $patient['procedimento'] ? $patient['procedimento'] : __( 'Não informado', 'ortocoluna-care' );

			if ( ! isset( $por_procedimento[ $procedimento ] ) ) {
				$por_procedimento[ $procedimento ] = array(
					'pacientes'      => 0,
					'sucesso'        => 0,
					'insucesso'      => 0,
					'com_desfecho'   => 0,
					'reducoes'       => array(),
				);
			}

			$por_procedimento[ $procedimento ]['pacientes']++;

			$desfecho = self::latest_outcome( $list );

			if ( '' !== $desfecho ) {
				$com_desfecho++;
				$por_procedimento[ $procedimento ]['com_desfecho']++;

				if ( in_array( $desfecho, $success, true ) ) {
					$sucessos++;
					$por_procedimento[ $procedimento ]['sucesso']++;
				} else {
					$por_procedimento[ $procedimento ]['insucesso']++;
				}
			}

			$reducao = self::pain_reduction( $list );

			if ( null !== $reducao ) {
				$reducoes[] = $reducao;
				$por_procedimento[ $procedimento ]['reducoes'][] = $reducao;

				if ( null !== $patient['idade'] ) {
					$scatter[] = array(
						'x'     => (int) $patient['idade'],
						'y'     => round( $reducao, 1 ),
						'nome'  => $patient['nome'],
						'proc'  => $procedimento,
					);
				}
			}
		}

		$taxa_sucesso = $com_desfecho > 0 ? round( ( $sucessos / $com_desfecho ) * 100 ) : 0;
		$reducao_media = ! empty( $reducoes ) ? round( array_sum( $reducoes ) / count( $reducoes ), 1 ) : 0;

		return array(
			'filtros'          => $args,
			'total_pacientes'  => $total_pacientes,
			'total_avaliacoes' => $total_avaliacoes,
			'com_desfecho'     => $com_desfecho,
			'kpi'              => array(
				'taxa_sucesso'          => $taxa_sucesso,
				'reducao_media'         => $reducao_media,
				'procedimento_frequente' => self::most_frequent_procedure( $por_procedimento ),
			),
			'grafico_macnab'   => self::chart_macnab( $por_procedimento ),
			'grafico_scatter'  => $scatter,
			'grafico_melhores' => self::chart_ranking( $por_procedimento, 'desc' ),
			'grafico_piores'   => self::chart_worst( $por_procedimento ),
		);
	}

	/**
	 * Desfecho Macnab da avaliação mais recente que possui classificação.
	 *
	 * @param array $evaluations Avaliações do paciente (ordenadas por período).
	 * @return string
	 */
	public static function latest_outcome( $evaluations ) {
		$outcome = '';

		foreach ( $evaluations as $evaluation ) {
			if ( ! empty( $evaluation['macnab'] ) ) {
				$outcome = $evaluation['macnab'];
			}
		}

		return $outcome;
	}

	/**
	 * Redução de dor entre a primeira e a última avaliação com VAS registrado.
	 *
	 * @param array $evaluations Avaliações ordenadas por período.
	 * @return float|null Null quando não há dois pontos para comparar.
	 */
	public static function pain_reduction( $evaluations ) {
		$valores = array();

		foreach ( $evaluations as $evaluation ) {
			if ( null !== $evaluation['dor'] ) {
				$valores[] = (int) $evaluation['dor'];
			}
		}

		if ( count( $valores ) < 2 ) {
			return null;
		}

		return (float) ( $valores[0] - $valores[ count( $valores ) - 1 ] );
	}

	/**
	 * Procedimento com maior número de pacientes.
	 *
	 * @param array $por_procedimento Agregado por procedimento.
	 * @return string
	 */
	private static function most_frequent_procedure( $por_procedimento ) {
		$top   = '—';
		$maior = 0;

		foreach ( $por_procedimento as $nome => $dados ) {
			if ( $dados['pacientes'] > $maior ) {
				$maior = $dados['pacientes'];
				$top   = $nome;
			}
		}

		return $top;
	}

	/**
	 * Série empilhada Excelente/Bom x Satisfatório/Insatisfatório por procedimento.
	 *
	 * @param array $por_procedimento Agregado.
	 * @return array
	 */
	private static function chart_macnab( $por_procedimento ) {
		$rows = array();

		foreach ( $por_procedimento as $nome => $dados ) {
			if ( 0 === $dados['com_desfecho'] ) {
				continue;
			}

			$rows[] = array(
				'label'     => $nome,
				'sucesso'   => $dados['sucesso'],
				'insucesso' => $dados['insucesso'],
				'total'     => $dados['com_desfecho'],
			);
		}

		usort(
			$rows,
			static function ( $a, $b ) {
				return $b['total'] <=> $a['total'];
			}
		);

		$rows = array_slice( $rows, 0, 8 );

		return array(
			'labels'    => wp_list_pluck( $rows, 'label' ),
			'sucesso'   => array_map( 'intval', wp_list_pluck( $rows, 'sucesso' ) ),
			'insucesso' => array_map( 'intval', wp_list_pluck( $rows, 'insucesso' ) ),
		);
	}

	/**
	 * Ranking de procedimentos pela redução média de dor.
	 *
	 * @param array  $por_procedimento Agregado.
	 * @param string $order            'desc' para os melhores.
	 * @return array
	 */
	private static function chart_ranking( $por_procedimento, $order = 'desc' ) {
		$rows = array();

		foreach ( $por_procedimento as $nome => $dados ) {
			if ( empty( $dados['reducoes'] ) ) {
				continue;
			}

			$rows[] = array(
				'label' => $nome,
				'valor' => round( array_sum( $dados['reducoes'] ) / count( $dados['reducoes'] ), 1 ),
				'n'     => count( $dados['reducoes'] ),
			);
		}

		usort(
			$rows,
			static function ( $a, $b ) use ( $order ) {
				return 'asc' === $order ? $a['valor'] <=> $b['valor'] : $b['valor'] <=> $a['valor'];
			}
		);

		$rows = array_slice( $rows, 0, 6 );

		return array(
			'labels'  => wp_list_pluck( $rows, 'label' ),
			'valores' => wp_list_pluck( $rows, 'valor' ),
			'n'       => wp_list_pluck( $rows, 'n' ),
		);
	}

	/**
	 * Procedimentos com maior percentual de desfecho insatisfatório/satisfatório.
	 *
	 * @param array $por_procedimento Agregado.
	 * @return array
	 */
	private static function chart_worst( $por_procedimento ) {
		$rows = array();

		foreach ( $por_procedimento as $nome => $dados ) {
			if ( 0 === $dados['com_desfecho'] ) {
				continue;
			}

			$rows[] = array(
				'label' => $nome,
				'valor' => round( ( $dados['insucesso'] / $dados['com_desfecho'] ) * 100, 1 ),
				'n'     => $dados['com_desfecho'],
			);
		}

		usort(
			$rows,
			static function ( $a, $b ) {
				return $b['valor'] <=> $a['valor'];
			}
		);

		$rows = array_slice( $rows, 0, 6 );

		return array(
			'labels'  => wp_list_pluck( $rows, 'label' ),
			'valores' => wp_list_pluck( $rows, 'valor' ),
			'n'       => wp_list_pluck( $rows, 'n' ),
		);
	}
}
