<?php
/**
 * Sessão temporária do paciente e limite de tentativas de identificação.
 *
 * @package OrtoColunaCare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Tokens de acesso do portal do paciente.
 *
 * O token é devolvido ao navegador e guardado no sessionStorage; o servidor
 * mantém apenas o hash, associado ao ID do paciente, em um transient.
 */
class OCC_Session {

	const TOKEN_PREFIX = 'occ_sess_';
	const TRIES_PREFIX = 'occ_try_';

	/**
	 * Duração da sessão em segundos.
	 *
	 * @return int
	 */
	public static function duration() {
		$minutes = (int) OCC_Settings::get( 'sessao_minutos', 60 );
		$minutes = max( 5, min( 480, $minutes ) );

		return $minutes * MINUTE_IN_SECONDS;
	}

	/**
	 * Gera um token de sessão para o paciente.
	 *
	 * @param int $patient_id ID do paciente.
	 * @return string Token em texto puro (só existe nesta resposta).
	 */
	public static function create( $patient_id ) {
		$token = wp_generate_password( 48, false, false );

		set_transient( self::TOKEN_PREFIX . self::hash( $token ), (int) $patient_id, self::duration() );

		return $token;
	}

	/**
	 * Resolve o token para o ID do paciente.
	 *
	 * @param string $token Token recebido do navegador.
	 * @return int 0 quando inválido ou expirado.
	 */
	public static function resolve( $token ) {
		$token = is_string( $token ) ? trim( $token ) : '';

		if ( '' === $token || strlen( $token ) > 128 ) {
			return 0;
		}

		$patient_id = get_transient( self::TOKEN_PREFIX . self::hash( $token ) );

		return $patient_id ? (int) $patient_id : 0;
	}

	/**
	 * Renova o tempo de vida do token.
	 *
	 * @param string $token      Token.
	 * @param int    $patient_id ID do paciente.
	 */
	public static function refresh( $token, $patient_id ) {
		set_transient( self::TOKEN_PREFIX . self::hash( $token ), (int) $patient_id, self::duration() );
	}

	/**
	 * Encerra a sessão.
	 *
	 * @param string $token Token.
	 */
	public static function destroy( $token ) {
		if ( ! is_string( $token ) || '' === $token ) {
			return;
		}

		delete_transient( self::TOKEN_PREFIX . self::hash( $token ) );
	}

	/**
	 * Hash do token usando as chaves do WordPress.
	 *
	 * @param string $token Token.
	 * @return string
	 */
	private static function hash( $token ) {
		return hash_hmac( 'sha256', $token, wp_salt( 'auth' ) );
	}

	/**
	 * Chave do contador de tentativas por IP.
	 *
	 * @return string
	 */
	private static function tries_key() {
		return self::TRIES_PREFIX . md5( OCC_Helpers::get_ip() );
	}

	/**
	 * O IP atual estourou o limite de tentativas de identificação?
	 *
	 * @return bool
	 */
	public static function is_rate_limited() {
		$max = (int) OCC_Settings::get( 'max_tentativas', 5 );

		if ( $max <= 0 ) {
			return false;
		}

		return (int) get_transient( self::tries_key() ) >= $max;
	}

	/**
	 * Registra uma tentativa de identificação.
	 */
	public static function register_attempt() {
		$key    = self::tries_key();
		$window = (int) OCC_Settings::get( 'janela_tentativas', 15 );
		$window = max( 1, min( 120, $window ) ) * MINUTE_IN_SECONDS;
		$tries  = (int) get_transient( $key );

		set_transient( $key, $tries + 1, $window );
	}

	/**
	 * Zera o contador após uma identificação bem-sucedida.
	 */
	public static function clear_attempts() {
		delete_transient( self::tries_key() );
	}

	/**
	 * Minutos restantes até liberar novas tentativas.
	 *
	 * @return int
	 */
	public static function lockout_minutes() {
		$window = (int) OCC_Settings::get( 'janela_tentativas', 15 );

		return max( 1, min( 120, $window ) );
	}
}
