<?php
/**
 * Shortcodes do front-end e renderização das perguntas dinâmicas.
 *
 * @package OrtoColunaCare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Shortcodes: portal do paciente, painel médico e formulário do médico.
 */
class OCC_Shortcodes {

	/**
	 * Registra os shortcodes.
	 */
	public static function init() {
		add_shortcode( 'occ_portal_paciente', array( __CLASS__, 'portal_paciente' ) );
		add_shortcode( 'occ_painel_medico', array( __CLASS__, 'painel_medico' ) );
		add_shortcode( 'occ_formulario_avaliacao', array( __CLASS__, 'formulario_avaliacao' ) );
	}

	/**
	 * [occ_portal_paciente]
	 *
	 * @param array $atts Atributos.
	 * @return string
	 */
	public static function portal_paciente( $atts ) {
		$atts = shortcode_atts(
			array(
				'titulo' => '',
			),
			$atts,
			'occ_portal_paciente'
		);

		OCC_Assets::enqueue_portal();

		$questions = OCC_Questions::get_active();

		if ( empty( $questions ) ) {
			return self::notice(
				__( 'O questionário ainda não foi configurado. Acesse Avaliações → Perguntas no painel do WordPress para cadastrar as perguntas.', 'ortocoluna-care' ),
				'warning'
			);
		}

		return self::render_template(
			'portal-paciente.php',
			array(
				'atts'          => $atts,
				'questions'     => $questions,
				'procedimentos' => OCC_Settings::get_procedure_groups(),
				'general'       => OCC_Settings::get_general(),
				'hoje'          => current_time( 'Y-m-d' ),
			)
		);
	}

	/**
	 * [occ_painel_medico]
	 *
	 * @param array $atts Atributos.
	 * @return string
	 */
	public static function painel_medico( $atts ) {
		$atts = shortcode_atts(
			array(
				'por_pagina' => 10,
			),
			$atts,
			'occ_painel_medico'
		);

		if ( ! is_user_logged_in() ) {
			return self::notice(
				sprintf(
					/* translators: %s: link de login. */
					__( 'Área restrita à equipe clínica. <a href="%s">Faça login</a> para continuar.', 'ortocoluna-care' ),
					esc_url( wp_login_url( get_permalink() ) )
				),
				'info'
			);
		}

		if ( ! OCC_Helpers::current_user_can_view_reports() ) {
			return self::notice( __( 'Você não tem permissão para acessar o painel de gestão de pacientes.', 'ortocoluna-care' ), 'danger' );
		}

		OCC_Assets::enqueue_painel();

		return self::render_template(
			'painel-medico.php',
			array(
				'atts'    => $atts,
				'anos'    => OCC_Patients::available_years(),
				'general' => OCC_Settings::get_general(),
				'periodos' => OCC_Settings::get_periods(),
			)
		);
	}

	/**
	 * [occ_formulario_avaliacao]
	 *
	 * @param array $atts Atributos.
	 * @return string
	 */
	public static function formulario_avaliacao( $atts ) {
		$atts = shortcode_atts( array(), $atts, 'occ_formulario_avaliacao' );

		if ( ! is_user_logged_in() || ! OCC_Helpers::current_user_can_view_reports() ) {
			return self::notice( __( 'Área restrita à equipe clínica.', 'ortocoluna-care' ), 'danger' );
		}

		$questions = OCC_Questions::get_active();

		if ( empty( $questions ) ) {
			return self::notice( __( 'Cadastre as perguntas do questionário antes de usar este formulário.', 'ortocoluna-care' ), 'warning' );
		}

		OCC_Assets::enqueue_painel();

		return self::render_template(
			'formulario-avaliacao.php',
			array(
				'atts'          => $atts,
				'questions'     => $questions,
				'procedimentos' => OCC_Settings::get_procedure_groups(),
				'periodos'      => OCC_Settings::get_periods(),
				'general'       => OCC_Settings::get_general(),
				'hoje'          => current_time( 'Y-m-d' ),
			)
		);
	}

	/**
	 * Carrega um template do plugin, permitindo sobrescrita pelo tema
	 * em "seu-tema/ortocoluna-care/nome-do-template.php".
	 *
	 * @param string $template Nome do arquivo.
	 * @param array  $vars     Variáveis disponíveis no template.
	 * @return string
	 */
	public static function render_template( $template, $vars = array() ) {
		$theme_file = locate_template( array( 'ortocoluna-care/' . $template ) );
		$file       = $theme_file ? $theme_file : OCC_PLUGIN_DIR . 'templates/' . $template;

		if ( ! file_exists( $file ) ) {
			return '';
		}

		// phpcs:ignore WordPress.PHP.DontExtract.extract_extract -- variáveis controladas.
		extract( $vars, EXTR_SKIP );

		ob_start();
		include $file;

		return ob_get_clean();
	}

	/**
	 * Alerta simples reaproveitando as classes do Bootstrap.
	 *
	 * @param string $message Mensagem (permite <a>).
	 * @param string $type    Tipo do alerta.
	 * @return string
	 */
	public static function notice( $message, $type = 'info' ) {
		OCC_Assets::enqueue_portal();

		return sprintf(
			'<div class="occ-wrap"><div class="alert alert-%1$s">%2$s</div></div>',
			esc_attr( $type ),
			wp_kses( $message, array( 'a' => array( 'href' => array() ), 'strong' => array(), 'br' => array() ) )
		);
	}

	/* --------------------------------------------------------------------- */
	/* Renderização das perguntas dinâmicas                                  */
	/* --------------------------------------------------------------------- */

	/**
	 * Renderiza o campo de uma pergunta.
	 *
	 * @param array  $question Pergunta normalizada.
	 * @param string $layout   'compacto' (portal) ou 'cartao' (formulário completo).
	 */
	public static function render_question( $question, $layout = 'compacto' ) {
		$name     = 'respostas[' . OCC_Questions::field_name( $question ) . ']';
		$id       = 'occ-q-' . (int) $question['id'];
		$required = ! empty( $question['obrigatoria'] );

		if ( 'cartao' === $layout ) {
			self::open_card( $question );
		} else {
			echo '<div class="mb-3 occ-question" data-question-id="' . esc_attr( $question['id'] ) . '">';
			echo '<label class="form-label fw-bold small" for="' . esc_attr( $id ) . '">' . esc_html( $question['titulo'] );
			if ( $required ) {
				echo ' <span class="text-danger" aria-hidden="true">*</span>';
			}
			echo '</label>';

			if ( '' !== $question['descricao'] ) {
				echo '<div class="form-text mb-2">' . esc_html( $question['descricao'] ) . '</div>';
			}
		}

		switch ( $question['tipo'] ) {
			case 'range':
				self::render_range( $question, $name, $id, $required );
				break;

			case 'radio':
				self::render_choices( $question, $name, $id, $required, 'radio' );
				break;

			case 'checkbox':
				self::render_choices( $question, $name . '[]', $id, false, 'checkbox' );
				break;

			case 'textarea':
				printf(
					'<textarea class="form-control" id="%1$s" name="%2$s" rows="3" %3$s></textarea>',
					esc_attr( $id ),
					esc_attr( $name ),
					$required ? 'required' : ''
				);
				break;

			case 'number':
				printf(
					'<input type="number" step="any" class="form-control" id="%1$s" name="%2$s" %3$s>',
					esc_attr( $id ),
					esc_attr( $name ),
					$required ? 'required' : ''
				);
				break;

			case 'date':
				printf(
					'<input type="date" class="form-control" id="%1$s" name="%2$s" %3$s>',
					esc_attr( $id ),
					esc_attr( $name ),
					$required ? 'required' : ''
				);
				break;

			case 'text':
				printf(
					'<input type="text" class="form-control" id="%1$s" name="%2$s" %3$s>',
					esc_attr( $id ),
					esc_attr( $name ),
					$required ? 'required' : ''
				);
				break;

			case 'select':
			default:
				self::render_select( $question, $name, $id, $required );
				break;
		}

		if ( 'cartao' === $layout ) {
			self::close_card();
		} else {
			echo '</div>';
		}
	}

	/**
	 * Abre o cartão usado no formulário completo.
	 *
	 * @param array $question Pergunta.
	 */
	private static function open_card( $question ) {
		echo '<div class="card shadow-sm border-0 mb-4 occ-question" data-question-id="' . esc_attr( $question['id'] ) . '">';
		echo '<div class="card-header bg-white py-3">';
		echo '<h5 class="mb-0 fw-bold text-primary"><i class="bi bi-journal-text me-2"></i>' . esc_html( $question['titulo'] );
		if ( ! empty( $question['obrigatoria'] ) ) {
			echo ' <span class="text-danger" aria-hidden="true">*</span>';
		}
		echo '</h5>';

		if ( '' !== $question['descricao'] ) {
			echo '<small class="text-muted">' . esc_html( $question['descricao'] ) . '</small>';
		}

		echo '</div><div class="card-body">';
	}

	/**
	 * Fecha o cartão.
	 */
	private static function close_card() {
		echo '</div></div>';
	}

	/**
	 * Escala deslizante com o valor exibido ao lado.
	 *
	 * @param array  $question Pergunta.
	 * @param string $name     Nome do campo.
	 * @param string $id       ID do campo.
	 * @param bool   $required Obrigatória.
	 */
	private static function render_range( $question, $name, $id, $required ) {
		$opts = $question['opcoes'];
		?>
		<div class="d-flex align-items-center gap-2 mb-1">
			<input
				type="range"
				class="form-range occ-range"
				id="<?php echo esc_attr( $id ); ?>"
				name="<?php echo esc_attr( $name ); ?>"
				min="<?php echo esc_attr( $opts['min'] ); ?>"
				max="<?php echo esc_attr( $opts['max'] ); ?>"
				step="<?php echo esc_attr( $opts['step'] ); ?>"
				value="<?php echo esc_attr( $opts['padrao'] ); ?>"
				data-output="<?php echo esc_attr( $id ); ?>-out"
				<?php echo $required ? 'required' : ''; ?>>
			<span class="badge bg-primary fs-6" id="<?php echo esc_attr( $id ); ?>-out"><?php echo esc_html( $opts['padrao'] ); ?></span>
		</div>
		<?php if ( '' !== $opts['label_min'] || '' !== $opts['label_meio'] || '' !== $opts['label_max'] ) : ?>
			<div class="d-flex justify-content-between text-muted small px-1">
				<span><?php echo esc_html( $opts['label_min'] ); ?></span>
				<span><?php echo esc_html( $opts['label_meio'] ); ?></span>
				<span><?php echo esc_html( $opts['label_max'] ); ?></span>
			</div>
		<?php endif; ?>
		<?php
	}

	/**
	 * Lista suspensa.
	 *
	 * @param array  $question Pergunta.
	 * @param string $name     Nome do campo.
	 * @param string $id       ID do campo.
	 * @param bool   $required Obrigatória.
	 */
	private static function render_select( $question, $name, $id, $required ) {
		?>
		<select class="form-select" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" <?php echo $required ? 'required' : ''; ?>>
			<option value="" selected disabled><?php esc_html_e( 'Selecione...', 'ortocoluna-care' ); ?></option>
			<?php foreach ( $question['opcoes'] as $option ) : ?>
				<option value="<?php echo esc_attr( $option['valor'] ); ?>"><?php echo esc_html( $option['rotulo'] ); ?></option>
			<?php endforeach; ?>
		</select>
		<?php
	}

	/**
	 * Alternativas em lista (radio ou checkbox).
	 *
	 * @param array  $question Pergunta.
	 * @param string $name     Nome do campo.
	 * @param string $id       ID base.
	 * @param bool   $required Obrigatória.
	 * @param string $type     'radio' ou 'checkbox'.
	 */
	private static function render_choices( $question, $name, $id, $required, $type ) {
		echo '<div class="list-group">';

		foreach ( $question['opcoes'] as $index => $option ) {
			$option_id = $id . '-' . $index;
			?>
			<label class="list-group-item d-flex gap-2 align-items-start" for="<?php echo esc_attr( $option_id ); ?>">
				<input
					class="form-check-input flex-shrink-0 mt-1"
					type="<?php echo esc_attr( $type ); ?>"
					name="<?php echo esc_attr( $name ); ?>"
					id="<?php echo esc_attr( $option_id ); ?>"
					value="<?php echo esc_attr( $option['valor'] ); ?>"
					<?php echo ( $required && 0 === $index ) ? 'required' : ''; ?>>
				<span><?php echo esc_html( $option['rotulo'] ); ?></span>
			</label>
			<?php
		}

		echo '</div>';
	}
}
