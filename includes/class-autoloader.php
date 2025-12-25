<?php
/**
 * Autoloader for plugin classes.
 *
 * @package AI_Content_Helper
 */

/**
 * Class Autoloader.
 */
class AI_Content_Helper_Autoloader {

	/**
	 * Register the autoloader.
	 */
	public static function register() {
		spl_autoload_register( array( __CLASS__, 'autoload' ) );
	}

	/**
	 * Autoload classes.
	 *
	 * @param string $class The fully-qualified class name.
	 */
	public static function autoload( $class ) {
		// Project-specific namespace prefix.
		$prefix = 'AI_Content_Helper_';

		// Does the class use the namespace prefix?
		$len = strlen( $prefix );
		if ( strncmp( $prefix, $class, $len ) !== 0 ) {
			// No, move to the next registered autoloader.
			return;
		}

		// Get the relative class name.
		$relative_class = substr( $class, $len );

		// Convert class name to file name.
		$file_name = 'class-' . strtolower( str_replace( '_', '-', $relative_class ) ) . '.php';

		// Check in includes directory.
		$file = AI_CONTENT_HELPER_PLUGIN_DIR . 'includes/' . $file_name;
		if ( file_exists( $file ) ) {
			require_once $file;
			return;
		}

		// Check in admin directory.
		$file = AI_CONTENT_HELPER_PLUGIN_DIR . 'admin/' . $file_name;
		if ( file_exists( $file ) ) {
			require_once $file;
			return;
		}

		// Check in API directory.
		$file = AI_CONTENT_HELPER_PLUGIN_DIR . 'includes/api/' . $file_name;
		if ( file_exists( $file ) ) {
			require_once $file;
		}
	}
}
