<?php
/**
 * Criação das tabelas, capacidades e dados iniciais.
 *
 * @package OrtoColunaCare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Rotinas de instalação/atualização.
 */
class OCC_Install {

	const DB_VERSION = '1.0.0';

	/**
	 * Nome da tabela de pacientes.
	 *
	 * @return string
	 */
	public static function patients_table() {
		global $wpdb;
		return $wpdb->prefix . 'occ_patients';
	}

	/**
	 * Nome da tabela de perguntas.
	 *
	 * @return string
	 */
	public static function questions_table() {
		global $wpdb;
		return $wpdb->prefix . 'occ_questions';
	}

	/**
	 * Nome da tabela de avaliações.
	 *
	 * @return string
	 */
	public static function evaluations_table() {
		global $wpdb;
		return $wpdb->prefix . 'occ_evaluations';
	}

	/**
	 * Nome da tabela de respostas.
	 *
	 * @return string
	 */
	public static function answers_table() {
		global $wpdb;
		return $wpdb->prefix . 'occ_answers';
	}

	/**
	 * Executada na ativação do plugin.
	 */
	public static function activate() {
		self::create_tables();
		self::add_capabilities();
		OCC_Settings::install_defaults();
		self::seed_questions();

		update_option( 'occ_db_version', self::DB_VERSION );
		flush_rewrite_rules();
	}

	/**
	 * Executada na desativação do plugin. Não remove dados.
	 */
	public static function deactivate() {
		flush_rewrite_rules();
	}

	/**
	 * Roda a migração quando o plugin é atualizado por FTP/upload.
	 */
	public static function maybe_upgrade() {
		if ( get_option( 'occ_db_version' ) === self::DB_VERSION ) {
			return;
		}

		self::create_tables();
		self::add_capabilities();
		OCC_Settings::install_defaults();
		self::seed_questions();

		update_option( 'occ_db_version', self::DB_VERSION );
	}

	/**
	 * Cria/atualiza as tabelas via dbDelta.
	 */
	public static function create_tables() {
		global $wpdb;

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$charset_collate = $wpdb->get_charset_collate();
		$patients        = self::patients_table();
		$questions       = self::questions_table();
		$evaluations     = self::evaluations_table();
		$answers         = self::answers_table();

		$sql_patients = "CREATE TABLE {$patients} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			cpf varchar(11) NOT NULL,
			nome varchar(190) NOT NULL,
			idade smallint(5) unsigned DEFAULT NULL,
			data_nascimento date DEFAULT NULL,
			sexo varchar(20) DEFAULT '',
			telefone varchar(30) DEFAULT '',
			email varchar(190) DEFAULT '',
			diagnostico text,
			procedimento varchar(190) DEFAULT '',
			data_procedimento date DEFAULT NULL,
			consentimento tinyint(1) NOT NULL DEFAULT 0,
			consentimento_data datetime DEFAULT NULL,
			criado_em datetime NOT NULL,
			atualizado_em datetime NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY cpf (cpf),
			KEY procedimento (procedimento),
			KEY data_procedimento (data_procedimento)
		) {$charset_collate};";

		$sql_questions = "CREATE TABLE {$questions} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			titulo varchar(190) NOT NULL,
			descricao text,
			tipo varchar(20) NOT NULL DEFAULT 'select',
			papel varchar(20) NOT NULL DEFAULT '',
			opcoes longtext,
			obrigatoria tinyint(1) NOT NULL DEFAULT 1,
			pontua tinyint(1) NOT NULL DEFAULT 1,
			ordem int(11) NOT NULL DEFAULT 0,
			ativa tinyint(1) NOT NULL DEFAULT 1,
			criado_em datetime NOT NULL,
			atualizado_em datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY ativa_ordem (ativa,ordem),
			KEY papel (papel)
		) {$charset_collate};";

		$sql_evaluations = "CREATE TABLE {$evaluations} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			patient_id bigint(20) unsigned NOT NULL,
			periodo_slug varchar(50) NOT NULL,
			periodo_label varchar(100) NOT NULL,
			periodo_ordem int(11) NOT NULL DEFAULT 0,
			data_avaliacao date NOT NULL,
			dor tinyint(3) DEFAULT NULL,
			macnab varchar(50) DEFAULT '',
			score_total decimal(10,2) DEFAULT NULL,
			origem varchar(20) NOT NULL DEFAULT 'paciente',
			criado_por bigint(20) unsigned DEFAULT NULL,
			criado_em datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY patient_periodo (patient_id,periodo_slug),
			KEY data_avaliacao (data_avaliacao),
			KEY macnab (macnab)
		) {$charset_collate};";

		$sql_answers = "CREATE TABLE {$answers} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			evaluation_id bigint(20) unsigned NOT NULL,
			question_id bigint(20) unsigned DEFAULT NULL,
			question_titulo varchar(190) NOT NULL,
			question_tipo varchar(20) NOT NULL DEFAULT 'select',
			valor longtext,
			rotulo longtext,
			pontos decimal(10,2) DEFAULT NULL,
			ordem int(11) NOT NULL DEFAULT 0,
			PRIMARY KEY  (id),
			KEY evaluation_id (evaluation_id),
			KEY question_id (question_id)
		) {$charset_collate};";

		dbDelta( $sql_patients );
		dbDelta( $sql_questions );
		dbDelta( $sql_evaluations );
		dbDelta( $sql_answers );
	}

	/**
	 * Cria as capacidades e o perfil "Médico / Equipe Clínica".
	 */
	public static function add_capabilities() {
		$view   = OCC_Helpers::reports_capability();
		$manage = OCC_Helpers::manage_capability();

		$admin = get_role( 'administrator' );
		if ( $admin ) {
			$admin->add_cap( $view );
			$admin->add_cap( $manage );
		}

		if ( ! get_role( 'occ_medico' ) ) {
			add_role(
				'occ_medico',
				__( 'Médico / Equipe Clínica', 'ortocoluna-care' ),
				array(
					'read' => true,
					$view  => true,
				)
			);
		} else {
			$medico = get_role( 'occ_medico' );
			$medico->add_cap( $view );
		}
	}

	/**
	 * Insere o questionário padrão (baseado no layout original) apenas uma vez.
	 */
	public static function seed_questions() {
		global $wpdb;

		if ( get_option( 'occ_questions_seeded' ) ) {
			return;
		}

		$table = self::questions_table();
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- checagem única na instalação.
		$total = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );

		if ( $total > 0 ) {
			update_option( 'occ_questions_seeded', 1 );
			return;
		}

		foreach ( self::default_questions() as $index => $question ) {
			$question['ordem'] = ( $index + 1 ) * 10;
			OCC_Questions::save( $question );
		}

		update_option( 'occ_questions_seeded', 1 );
	}

	/**
	 * Questionário padrão extraído do layout entregue.
	 *
	 * @return array
	 */
	public static function default_questions() {
		return array(
			array(
				'titulo'      => 'Nível de Dor Atual (0 a 10)',
				'descricao'   => 'Escala numérica de 0 (Nenhuma dor) a 10 (Pior dor imaginável).',
				'tipo'        => 'range',
				'papel'       => 'vas',
				'obrigatoria' => 1,
				'pontua'      => 0,
				'ativa'       => 1,
				'opcoes'      => array(
					'min'         => 0,
					'max'         => 10,
					'step'        => 1,
					'padrao'      => 5,
					'label_min'   => '0 (Nenhuma)',
					'label_meio'  => '5 (Moderada)',
					'label_max'   => '10 (Pior possível)',
				),
			),
			array(
				'titulo'      => 'Seção 1: Intensidade da Dor',
				'descricao'   => '',
				'tipo'        => 'select',
				'papel'       => '',
				'obrigatoria' => 1,
				'pontua'      => 1,
				'ativa'       => 1,
				'opcoes'      => array(
					array(
						'valor'  => '0',
						'rotulo' => 'Eu não tenho dor neste momento.',
						'pontos' => 0,
					),
					array(
						'valor'  => '1',
						'rotulo' => 'A dor é leve neste momento.',
						'pontos' => 1,
					),
					array(
						'valor'  => '2',
						'rotulo' => 'A dor é moderada neste momento.',
						'pontos' => 2,
					),
					array(
						'valor'  => '3',
						'rotulo' => 'A dor é bastante intensa neste momento.',
						'pontos' => 3,
					),
					array(
						'valor'  => '4',
						'rotulo' => 'A dor é muito intensa neste momento.',
						'pontos' => 4,
					),
					array(
						'valor'  => '5',
						'rotulo' => 'A dor é a pior possível neste momento.',
						'pontos' => 5,
					),
				),
			),
			array(
				'titulo'      => 'Seção 2: Cuidados Pessoais (Lavar, Vestir, etc.)',
				'descricao'   => '',
				'tipo'        => 'select',
				'papel'       => '',
				'obrigatoria' => 1,
				'pontua'      => 1,
				'ativa'       => 1,
				'opcoes'      => array(
					array(
						'valor'  => '0',
						'rotulo' => 'Eu não sinto dor ao cuidar de mim.',
						'pontos' => 0,
					),
					array(
						'valor'  => '1',
						'rotulo' => 'Eu sinto dor ao cuidar de mim, mas consigo fazer tudo sem ajuda.',
						'pontos' => 1,
					),
					array(
						'valor'  => '2',
						'rotulo' => 'O cuidado pessoal é doloroso, levo tempo, mas não preciso de ajuda.',
						'pontos' => 2,
					),
					array(
						'valor'  => '3',
						'rotulo' => 'Eu preciso de ajuda para a maioria dos cuidados pessoais.',
						'pontos' => 3,
					),
					array(
						'valor'  => '4',
						'rotulo' => 'Eu preciso de ajuda todos os dias para cuidar de mim.',
						'pontos' => 4,
					),
					array(
						'valor'  => '5',
						'rotulo' => 'Eu não consigo me vestir, lavo-me com dificuldade e permaneço na cama.',
						'pontos' => 5,
					),
				),
			),
			array(
				'titulo'      => 'Classificação de Desfecho (Macnab)',
				'descricao'   => 'Avaliação geral do resultado do procedimento.',
				'tipo'        => 'select',
				'papel'       => 'macnab',
				'obrigatoria' => 1,
				'pontua'      => 0,
				'ativa'       => 1,
				'opcoes'      => array(
					array(
						'valor'  => 'Excelente',
						'rotulo' => 'Excelente – Sem dor, sem restrições de atividade, retorno total ao trabalho/esporte.',
						'pontos' => 4,
					),
					array(
						'valor'  => 'Bom',
						'rotulo' => 'Bom – Dor ocasional e leve, sem necessidade de medicação, capaz de realizar a maioria das atividades.',
						'pontos' => 3,
					),
					array(
						'valor'  => 'Satisfatório',
						'rotulo' => 'Satisfatório – Dor ocasional, controlada por medicação, trabalhos leves, alguma restrição.',
						'pontos' => 2,
					),
					array(
						'valor'  => 'Insatisfatório',
						'rotulo' => 'Insatisfatório – Dor grave ou persistente, incapaz de retornar ao trabalho, restrições significativas.',
						'pontos' => 1,
					),
				),
			),
		);
	}
}
