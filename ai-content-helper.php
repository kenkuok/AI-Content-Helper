<?php
/**
 * Plugin Name: AI Content Helper
 * Plugin URI: https://aicontenthelper.com
 * Description: AI-powered content suggestions, rewriting, and SEO optimization using OpenAI and Claude APIs. Transform your content creation with intelligent AI assistance.
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://aicontenthelper.com
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: ai-content-helper
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 *
 * @package AI_Content_Helper
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Current plugin version.
 */
define( 'AI_CONTENT_HELPER_VERSION', '1.0.0' );

/**
 * Plugin directory path.
 */
define( 'AI_CONTENT_HELPER_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

/**
 * Plugin directory URL.
 */
define( 'AI_CONTENT_HELPER_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Plugin basename.
 */
define( 'AI_CONTENT_HELPER_BASENAME', plugin_basename( __FILE__ ) );

/**
 * The code that runs during plugin activation.
 */
function activate_ai_content_helper() {
	require_once AI_CONTENT_HELPER_PLUGIN_DIR . 'includes/class-activator.php';
	AI_Content_Helper_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 */
function deactivate_ai_content_helper() {
	require_once AI_CONTENT_HELPER_PLUGIN_DIR . 'includes/class-deactivator.php';
	AI_Content_Helper_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_ai_content_helper' );
register_deactivation_hook( __FILE__, 'deactivate_ai_content_helper' );

/**
 * Autoloader for plugin classes.
 */
require_once AI_CONTENT_HELPER_PLUGIN_DIR . 'includes/class-autoloader.php';
AI_Content_Helper_Autoloader::register();

/**
 * Begin execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 */
function run_ai_content_helper() {
	$plugin = AI_Content_Helper::get_instance();
	$plugin->run();
}

run_ai_content_helper();
