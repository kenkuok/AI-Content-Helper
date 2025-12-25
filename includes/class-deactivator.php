<?php
/**
 * Fired during plugin deactivation.
 *
 * @package AI_Content_Helper
 */

/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 */
class AI_Content_Helper_Deactivator {

	/**
	 * Deactivate the plugin.
	 *
	 * Performs cleanup tasks when the plugin is deactivated.
	 * Note: Does not delete data - that's done on uninstall.
	 */
	public static function deactivate() {
		// Clear any scheduled cron jobs.
		self::clear_scheduled_events();

		// Flush rewrite rules.
		flush_rewrite_rules();

		// Set deactivation timestamp.
		update_option( 'ai_content_helper_deactivated_time', time() );
	}

	/**
	 * Clear scheduled cron events.
	 */
	private static function clear_scheduled_events() {
		// Clear usage reset cron if exists.
		$timestamp = wp_next_scheduled( 'ai_content_helper_reset_monthly_usage' );
		if ( $timestamp ) {
			wp_unschedule_event( $timestamp, 'ai_content_helper_reset_monthly_usage' );
		}

		// Clear license check cron if exists.
		$timestamp = wp_next_scheduled( 'ai_content_helper_check_license' );
		if ( $timestamp ) {
			wp_unschedule_event( $timestamp, 'ai_content_helper_check_license' );
		}
	}
}
