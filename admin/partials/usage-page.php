<?php
/**
 * Admin usage statistics page template.
 *
 * @package AI_Content_Helper
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings      = get_option( 'ai_content_helper_settings', array() );
$request_count = $settings['request_count'] ?? 0;
$request_limit = $settings['monthly_request_limit'] ?? 50;
$usage_percent = $request_limit > 0 ? ( $request_count / $request_limit ) * 100 : 0;
?>

<div class="wrap">
	<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

	<div class="ai-content-helper-usage-stats">
		<div class="usage-card">
			<h2><?php esc_html_e( 'Monthly Usage', 'ai-content-helper' ); ?></h2>
			<div class="usage-meter">
				<div class="usage-progress" style="width: <?php echo esc_attr( min( $usage_percent, 100 ) ); ?>%"></div>
			</div>
			<p class="usage-text">
				<strong><?php echo esc_html( $request_count ); ?></strong> / 
				<?php echo esc_html( $request_limit ); ?> 
				<?php esc_html_e( 'requests used', 'ai-content-helper' ); ?>
			</p>
			
			<?php if ( $usage_percent >= 80 ) : ?>
				<div class="notice notice-warning inline">
					<p>
						<?php esc_html_e( 'You are approaching your monthly limit.', 'ai-content-helper' ); ?>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=ai-content-helper-upgrade' ) ); ?>">
							<?php esc_html_e( 'Upgrade to Pro for unlimited requests', 'ai-content-helper' ); ?>
						</a>
					</p>
				</div>
			<?php endif; ?>
		</div>

		<div class="usage-card">
			<h2><?php esc_html_e( 'Recent Activity', 'ai-content-helper' ); ?></h2>
			<?php
			global $wpdb;
			$table_name = $wpdb->prefix . 'ai_content_helper_logs';
			$logs       = $wpdb->get_results(
				"SELECT * FROM $table_name ORDER BY created_at DESC LIMIT 10"
			);

			if ( ! empty( $logs ) ) :
				?>
				<table class="widefat">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Date', 'ai-content-helper' ); ?></th>
							<th><?php esc_html_e( 'Action', 'ai-content-helper' ); ?></th>
							<th><?php esc_html_e( 'Provider', 'ai-content-helper' ); ?></th>
							<th><?php esc_html_e( 'Tokens', 'ai-content-helper' ); ?></th>
							<th><?php esc_html_e( 'Status', 'ai-content-helper' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $logs as $log ) : ?>
							<tr>
								<td><?php echo esc_html( date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), strtotime( $log->created_at ) ) ); ?></td>
								<td><?php echo esc_html( ucfirst( str_replace( '_', ' ', $log->action_type ) ) ); ?></td>
								<td><?php echo esc_html( ucfirst( $log->provider ) ); ?></td>
								<td><?php echo esc_html( $log->tokens_used ); ?></td>
								<td>
									<span class="status-<?php echo esc_attr( $log->status ); ?>">
										<?php echo esc_html( ucfirst( $log->status ) ); ?>
									</span>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php else : ?>
				<p><?php esc_html_e( 'No activity yet. Start using AI Content Helper in your posts!', 'ai-content-helper' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</div>

<style>
.ai-content-helper-usage-stats {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
	gap: 20px;
	margin-top: 20px;
}

.usage-card {
	background: #fff;
	padding: 20px;
	border: 1px solid #ccd0d4;
	box-shadow: 0 1px 1px rgba(0,0,0,.04);
}

.usage-card h2 {
	margin-top: 0;
	font-size: 18px;
}

.usage-meter {
	width: 100%;
	height: 30px;
	background: #f0f0f1;
	border-radius: 3px;
	overflow: hidden;
	margin: 15px 0;
}

.usage-progress {
	height: 100%;
	background: linear-gradient(90deg, #2271b1 0%, #135e96 100%);
	transition: width 0.3s ease;
}

.usage-text {
	font-size: 16px;
	margin: 10px 0;
}

.status-success {
	color: #00a32a;
}

.status-error {
	color: #d63638;
}
</style>
