<?php
/**
 * Admin settings page template.
 *
 * @package AI_Content_Helper
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="wrap">
	<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
	
	<?php settings_errors( 'ai_content_helper_settings' ); ?>
	
	<form method="post" action="options.php">
		<?php
		settings_fields( 'ai_content_helper_settings' );
		do_settings_sections( 'ai_content_helper_settings' );
		submit_button( __( 'Save Settings', 'ai-content-helper' ) );
		?>
	</form>

	<hr>

	<div class="ai-content-helper-info">
		<h2><?php esc_html_e( 'Quick Start Guide', 'ai-content-helper' ); ?></h2>
		<ol>
			<li><?php esc_html_e( 'Get an API key from OpenAI or Claude (or both)', 'ai-content-helper' ); ?></li>
			<li><?php esc_html_e( 'Enter your API key(s) above and save settings', 'ai-content-helper' ); ?></li>
			<li><?php esc_html_e( 'Open any post or page in the editor', 'ai-content-helper' ); ?></li>
			<li><?php esc_html_e( 'Use the AI Content Helper panel to generate and improve content', 'ai-content-helper' ); ?></li>
		</ol>

		<h3><?php esc_html_e( 'Free vs Pro Features', 'ai-content-helper' ); ?></h3>
		<table class="widefat">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Feature', 'ai-content-helper' ); ?></th>
					<th><?php esc_html_e( 'Free', 'ai-content-helper' ); ?></th>
					<th><?php esc_html_e( 'Pro', 'ai-content-helper' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td><?php esc_html_e( 'Content Suggestions', 'ai-content-helper' ); ?></td>
					<td>✓ <?php esc_html_e( 'Basic', 'ai-content-helper' ); ?></td>
					<td>✓ <?php esc_html_e( 'Advanced', 'ai-content-helper' ); ?></td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Content Rewriting', 'ai-content-helper' ); ?></td>
					<td>✓ <?php esc_html_e( 'Simple', 'ai-content-helper' ); ?></td>
					<td>✓ <?php esc_html_e( 'Advanced', 'ai-content-helper' ); ?></td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'SEO Optimization', 'ai-content-helper' ); ?></td>
					<td>✗</td>
					<td>✓</td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Bulk Operations', 'ai-content-helper' ); ?></td>
					<td>✗</td>
					<td>✓</td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Custom Tone/Style', 'ai-content-helper' ); ?></td>
					<td>✗</td>
					<td>✓</td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Monthly Requests', 'ai-content-helper' ); ?></td>
					<td>50</td>
					<td><?php esc_html_e( 'Unlimited', 'ai-content-helper' ); ?></td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Priority Support', 'ai-content-helper' ); ?></td>
					<td>✗</td>
					<td>✓</td>
				</tr>
			</tbody>
		</table>

		<p style="margin-top: 20px;">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=ai-content-helper-upgrade' ) ); ?>" class="button button-primary button-hero">
				<?php esc_html_e( 'Upgrade to Pro →', 'ai-content-helper' ); ?>
			</a>
		</p>
	</div>
</div>
