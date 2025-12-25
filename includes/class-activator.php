<?php
/**
 * Fired during plugin activation.
 *
 * @package AI_Content_Helper
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 */
class AI_Content_Helper_Activator {

	/**
	 * Activate the plugin.
	 *
	 * Creates necessary database tables, sets default options, and performs
	 * any other setup required for the plugin to function.
	 */
	public static function activate() {
		// Set default options.
		self::set_default_options();

		// Create custom database tables if needed (for future use).
		self::create_tables();

		// Flush rewrite rules.
		flush_rewrite_rules();

		// Set activation timestamp.
		update_option( 'ai_content_helper_activated_time', time() );
	}

	/**
	 * Set default plugin options.
	 */
	private static function set_default_options() {
		$default_options = array(
			'openai_api_key'        => '',
			'claude_api_key'        => '',
			'default_provider'      => 'openai',
			'openai_model'          => 'gpt-3.5-turbo',
			'claude_model'          => 'claude-3-sonnet-20240229',
			'max_tokens'            => 1000,
			'temperature'           => 0.7,
			'enable_suggestions'    => true,
			'enable_rewriting'      => true,
			'enable_seo'            => false, // Premium feature.
			'monthly_request_limit' => 50,
			'request_count'         => 0,
			'license_key'           => '',
			'license_status'        => 'inactive',
		);

		// Only set if option doesn't exist.
		if ( false === get_option( 'ai_content_helper_settings' ) ) {
			add_option( 'ai_content_helper_settings', $default_options );
		}
	}

	/**
	 * Create custom database tables.
	 *
	 * For future use: tracking usage, storing content history, etc.
	 */
	private static function create_tables() {
		global $wpdb;

		$charset_collate = $wpdb->get_charset_collate();
		$table_name      = $wpdb->prefix . 'ai_content_helper_logs';

		$sql = "CREATE TABLE IF NOT EXISTS $table_name (
			id bigint(20) NOT NULL AUTO_INCREMENT,
			user_id bigint(20) NOT NULL,
			action_type varchar(50) NOT NULL,
			provider varchar(20) NOT NULL,
			tokens_used int(11) DEFAULT 0,
			cost decimal(10,6) DEFAULT 0,
			status varchar(20) NOT NULL,
			created_at datetime DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			KEY user_id (user_id),
			KEY created_at (created_at)
		) $charset_collate;";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );
	}
}
