<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @package AI_Content_Helper
 */

/**
 * The admin-specific functionality of the plugin.
 */
class AI_Content_Helper_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @var string
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @var string
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @param string $plugin_name The name of this plugin.
	 * @param string $version     The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	/**
	 * Register the stylesheets for the admin area.
	 */
	public function enqueue_styles() {
		wp_enqueue_style(
			$this->plugin_name,
			AI_CONTENT_HELPER_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			$this->version,
			'all'
		);
	}

	/**
	 * Register the JavaScript for the admin area.
	 */
	public function enqueue_scripts() {
		wp_enqueue_script(
			$this->plugin_name,
			AI_CONTENT_HELPER_PLUGIN_URL . 'assets/js/admin.js',
			array( 'jquery' ),
			$this->version,
			false
		);

		// Localize script with data.
		wp_localize_script(
			$this->plugin_name,
			'aiContentHelper',
			array(
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'ai_content_helper_nonce' ),
				'strings'  => array(
					'error'      => __( 'An error occurred. Please try again.', 'ai-content-helper' ),
					'processing' => __( 'Processing...', 'ai-content-helper' ),
					'success'    => __( 'Success!', 'ai-content-helper' ),
				),
			)
		);
	}

	/**
	 * Add plugin admin menu.
	 */
	public function add_plugin_admin_menu() {
		add_menu_page(
			__( 'AI Content Helper', 'ai-content-helper' ),
			__( 'AI Content', 'ai-content-helper' ),
			'manage_options',
			$this->plugin_name,
			array( $this, 'display_plugin_setup_page' ),
			'dashicons-edit-large',
			30
		);

		add_submenu_page(
			$this->plugin_name,
			__( 'Settings', 'ai-content-helper' ),
			__( 'Settings', 'ai-content-helper' ),
			'manage_options',
			$this->plugin_name,
			array( $this, 'display_plugin_setup_page' )
		);

		add_submenu_page(
			$this->plugin_name,
			__( 'Usage Statistics', 'ai-content-helper' ),
			__( 'Usage', 'ai-content-helper' ),
			'manage_options',
			$this->plugin_name . '-usage',
			array( $this, 'display_usage_page' )
		);

		add_submenu_page(
			$this->plugin_name,
			__( 'Upgrade to Pro', 'ai-content-helper' ),
			'<span style="color:#f18500">' . __( 'Upgrade to Pro', 'ai-content-helper' ) . '</span>',
			'manage_options',
			$this->plugin_name . '-upgrade',
			array( $this, 'display_upgrade_page' )
		);
	}

	/**
	 * Register plugin settings.
	 */
	public function register_settings() {
		register_setting(
			'ai_content_helper_settings',
			'ai_content_helper_settings',
			array( $this, 'validate_settings' )
		);

		// API Settings Section.
		add_settings_section(
			'ai_content_helper_api_section',
			__( 'API Configuration', 'ai-content-helper' ),
			array( $this, 'api_section_callback' ),
			'ai_content_helper_settings'
		);

		// OpenAI API Key.
		add_settings_field(
			'openai_api_key',
			__( 'OpenAI API Key', 'ai-content-helper' ),
			array( $this, 'openai_api_key_callback' ),
			'ai_content_helper_settings',
			'ai_content_helper_api_section'
		);

		// Claude API Key.
		add_settings_field(
			'claude_api_key',
			__( 'Claude API Key', 'ai-content-helper' ),
			array( $this, 'claude_api_key_callback' ),
			'ai_content_helper_settings',
			'ai_content_helper_api_section'
		);

		// Default Provider.
		add_settings_field(
			'default_provider',
			__( 'Default AI Provider', 'ai-content-helper' ),
			array( $this, 'default_provider_callback' ),
			'ai_content_helper_settings',
			'ai_content_helper_api_section'
		);

		// Feature Settings Section.
		add_settings_section(
			'ai_content_helper_features_section',
			__( 'Feature Settings', 'ai-content-helper' ),
			array( $this, 'features_section_callback' ),
			'ai_content_helper_settings'
		);

		// Enable Suggestions.
		add_settings_field(
			'enable_suggestions',
			__( 'Enable Content Suggestions', 'ai-content-helper' ),
			array( $this, 'enable_suggestions_callback' ),
			'ai_content_helper_settings',
			'ai_content_helper_features_section'
		);

		// Enable Rewriting.
		add_settings_field(
			'enable_rewriting',
			__( 'Enable Content Rewriting', 'ai-content-helper' ),
			array( $this, 'enable_rewriting_callback' ),
			'ai_content_helper_settings',
			'ai_content_helper_features_section'
		);
	}

	/**
	 * Validate and sanitize settings.
	 *
	 * @param array $input The input settings.
	 * @return array Validated settings.
	 */
	public function validate_settings( $input ) {
		$validated = array();

		// Sanitize API keys.
		$validated['openai_api_key'] = sanitize_text_field( $input['openai_api_key'] ?? '' );
		$validated['claude_api_key'] = sanitize_text_field( $input['claude_api_key'] ?? '' );

		// Validate provider.
		$valid_providers               = array( 'openai', 'claude' );
		$validated['default_provider'] = in_array( $input['default_provider'] ?? '', $valid_providers, true )
			? $input['default_provider']
			: 'openai';

		// Sanitize booleans.
		$validated['enable_suggestions'] = isset( $input['enable_suggestions'] ) && $input['enable_suggestions'];
		$validated['enable_rewriting']   = isset( $input['enable_rewriting'] ) && $input['enable_rewriting'];

		// Preserve other settings.
		$current_settings = get_option( 'ai_content_helper_settings', array() );
		$validated        = array_merge( $current_settings, $validated );

		return $validated;
	}

	/**
	 * Display the plugin settings page.
	 */
	public function display_plugin_setup_page() {
		include_once AI_CONTENT_HELPER_PLUGIN_DIR . 'admin/partials/settings-page.php';
	}

	/**
	 * Display the usage statistics page.
	 */
	public function display_usage_page() {
		include_once AI_CONTENT_HELPER_PLUGIN_DIR . 'admin/partials/usage-page.php';
	}

	/**
	 * Display the upgrade page.
	 */
	public function display_upgrade_page() {
		include_once AI_CONTENT_HELPER_PLUGIN_DIR . 'admin/partials/upgrade-page.php';
	}

	/**
	 * API section callback.
	 */
	public function api_section_callback() {
		echo '<p>' . esc_html__( 'Configure your AI provider API keys. You need at least one API key to use this plugin.', 'ai-content-helper' ) . '</p>';
	}

	/**
	 * Features section callback.
	 */
	public function features_section_callback() {
		echo '<p>' . esc_html__( 'Enable or disable specific features.', 'ai-content-helper' ) . '</p>';
	}

	/**
	 * OpenAI API Key field callback.
	 */
	public function openai_api_key_callback() {
		$settings = get_option( 'ai_content_helper_settings', array() );
		$value    = $settings['openai_api_key'] ?? '';
		?>
		<input type="password" 
			   name="ai_content_helper_settings[openai_api_key]" 
			   value="<?php echo esc_attr( $value ); ?>" 
			   class="regular-text" 
			   placeholder="sk-..." />
		<p class="description">
			<?php esc_html_e( 'Get your API key from', 'ai-content-helper' ); ?> 
			<a href="https://platform.openai.com/api-keys" target="_blank">OpenAI Platform</a>
		</p>
		<?php
	}

	/**
	 * Claude API Key field callback.
	 */
	public function claude_api_key_callback() {
		$settings = get_option( 'ai_content_helper_settings', array() );
		$value    = $settings['claude_api_key'] ?? '';
		?>
		<input type="password" 
			   name="ai_content_helper_settings[claude_api_key]" 
			   value="<?php echo esc_attr( $value ); ?>" 
			   class="regular-text" 
			   placeholder="sk-ant-..." />
		<p class="description">
			<?php esc_html_e( 'Get your API key from', 'ai-content-helper' ); ?> 
			<a href="https://console.anthropic.com/settings/keys" target="_blank">Anthropic Console</a>
		</p>
		<?php
	}

	/**
	 * Default provider field callback.
	 */
	public function default_provider_callback() {
		$settings = get_option( 'ai_content_helper_settings', array() );
		$value    = $settings['default_provider'] ?? 'openai';
		?>
		<select name="ai_content_helper_settings[default_provider]">
			<option value="openai" <?php selected( $value, 'openai' ); ?>>OpenAI (GPT)</option>
			<option value="claude" <?php selected( $value, 'claude' ); ?>>Anthropic (Claude)</option>
		</select>
		<p class="description">
			<?php esc_html_e( 'Choose which AI provider to use by default.', 'ai-content-helper' ); ?>
		</p>
		<?php
	}

	/**
	 * Enable suggestions field callback.
	 */
	public function enable_suggestions_callback() {
		$settings = get_option( 'ai_content_helper_settings', array() );
		$value    = $settings['enable_suggestions'] ?? true;
		?>
		<label>
			<input type="checkbox" 
				   name="ai_content_helper_settings[enable_suggestions]" 
				   value="1" 
				   <?php checked( $value, true ); ?> />
			<?php esc_html_e( 'Enable AI content suggestions', 'ai-content-helper' ); ?>
		</label>
		<?php
	}

	/**
	 * Enable rewriting field callback.
	 */
	public function enable_rewriting_callback() {
		$settings = get_option( 'ai_content_helper_settings', array() );
		$value    = $settings['enable_rewriting'] ?? true;
		?>
		<label>
			<input type="checkbox" 
				   name="ai_content_helper_settings[enable_rewriting]" 
				   value="1" 
				   <?php checked( $value, true ); ?> />
			<?php esc_html_e( 'Enable AI content rewriting', 'ai-content-helper' ); ?>
		</label>
		<?php
	}
}
