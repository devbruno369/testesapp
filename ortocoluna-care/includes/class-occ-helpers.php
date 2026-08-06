<?php
/**
 * Funções utilitárias compartilhadas.
 *
 * @package OrtoColunaCare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Helpers gerais (CPF, datas, capacidades).
 */
class OCC_Helpers {

	/**
	 * Remove tudo que não for dígito.
	 *
	 * @param string $cpf CPF em qualquer formato.
	 * @return string Somente dígitos.
	 */
	public static function only_digits( $cpf ) {
		return preg_replace( '/\D+/', '', (string) $cpf );
	}

	/**
	 * Valida um CPF pelos dígitos verificadores.
	 *
	 * @param string $cpf CPF em qualquer formato.
	 * @return bool
	 */
	public static function is_valid_cpf( $cpf ) {
		$cpf = self::only_digits( $cpf );

		if ( 11 !== strlen( $cpf ) ) {
			return false;
		}

		// Rejeita sequências repetidas (00000000000, 11111111111, ...).
		if ( preg_match( '/^(\d)\1{10}$/', $cpf ) ) {
			return false;
		}

		for ( $t = 9; $t < 11; $t++ ) {
			$soma = 0;
			for ( $i = 0; $i < $t; $i++ ) {
				$soma += (int) $cpf[ $i ] * ( ( $t + 1 ) - $i );
			}
			$digito = ( ( $soma * 10 ) % 11 ) % 10;
			if ( (int) $cpf[ $t ] !== $digito ) {
				return false;
			}
		}

		return true;
	}

	/**
	 * Formata o CPF como 000.000.000-00.
	 *
	 * @param string $cpf CPF somente dígitos ou formatado.
	 * @return string
	 */
	public static function format_cpf( $cpf ) {
		$cpf = self::only_digits( $cpf );

		if ( 11 !== strlen( $cpf ) ) {
			return $cpf;
		}

		return substr( $cpf, 0, 3 ) . '.' . substr( $cpf, 3, 3 ) . '.' . substr( $cpf, 6, 3 ) . '-' . substr( $cpf, 9, 2 );
	}

	/**
	 * Máscara de CPF para exibição no painel médico (LGPD - minimização de dados).
	 *
	 * @param string $cpf CPF somente dígitos ou formatado.
	 * @return string Ex.: ***.***.789-01
	 */
	public static function mask_cpf( $cpf ) {
		$cpf = self::only_digits( $cpf );

		if ( 11 !== strlen( $cpf ) ) {
			return '***.***.***-**';
		}

		return '***.***.' . substr( $cpf, 6, 3 ) . '-' . substr( $cpf, 9, 2 );
	}

	/**
	 * Converte Y-m-d para d/m/Y.
	 *
	 * @param string $date Data no formato Y-m-d.
	 * @return string
	 */
	public static function date_br( $date ) {
		if ( empty( $date ) || '0000-00-00' === $date ) {
			return '';
		}

		$parts = explode( '-', substr( $date, 0, 10 ) );

		if ( 3 !== count( $parts ) ) {
			return $date;
		}

		return $parts[2] . '/' . $parts[1] . '/' . $parts[0];
	}

	/**
	 * Verifica se a string é uma data Y-m-d válida.
	 *
	 * @param string $date Data.
	 * @return bool
	 */
	public static function is_valid_date( $date ) {
		if ( ! is_string( $date ) || ! preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m ) ) {
			return false;
		}

		return checkdate( (int) $m[2], (int) $m[3], (int) $m[1] );
	}

	/**
	 * Capacidade exigida para ver o painel médico e os relatórios.
	 *
	 * @return string
	 */
	public static function reports_capability() {
		return apply_filters( 'occ_reports_capability', 'occ_view_reports' );
	}

	/**
	 * Capacidade exigida para administrar perguntas e configurações.
	 *
	 * @return string
	 */
	public static function manage_capability() {
		return apply_filters( 'occ_manage_capability', 'occ_manage_evaluations' );
	}

	/**
	 * O usuário atual pode ver os dados clínicos?
	 *
	 * @return bool
	 */
	public static function current_user_can_view_reports() {
		return current_user_can( self::reports_capability() ) || current_user_can( 'manage_options' );
	}

	/**
	 * O usuário atual pode administrar o plugin?
	 *
	 * @return bool
	 */
	public static function current_user_can_manage() {
		return current_user_can( self::manage_capability() ) || current_user_can( 'manage_options' );
	}

	/**
	 * IP do visitante, usado apenas para limitar tentativas de identificação.
	 *
	 * @return string
	 */
	public static function get_ip() {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '0.0.0.0';

		return $ip;
	}

	/**
	 * Calcula a idade a partir da data de nascimento.
	 *
	 * @param string $birth_date Data no formato Y-m-d.
	 * @return int|null
	 */
	public static function age_from_birth_date( $birth_date ) {
		if ( ! self::is_valid_date( $birth_date ) ) {
			return null;
		}

		try {
			$birth = new DateTime( $birth_date );
			$today = new DateTime( current_time( 'Y-m-d' ) );
		} catch ( Exception $e ) {
			return null;
		}

		return (int) $birth->diff( $today )->y;
	}

	/**
	 * Normaliza um valor numérico opcional.
	 *
	 * @param mixed $value Valor.
	 * @return float|null
	 */
	public static function to_float_or_null( $value ) {
		if ( null === $value || '' === $value ) {
			return null;
		}

		return (float) $value;
	}
}
