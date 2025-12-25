<?php
/**
 * Admin upgrade page template.
 *
 * @package AI_Content_Helper
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="wrap ai-content-helper-upgrade">
	<h1><?php esc_html_e( 'Upgrade to AI Content Helper Pro', 'ai-content-helper' ); ?></h1>

	<div class="upgrade-hero">
		<h2><?php esc_html_e( 'Unlock Premium AI-Powered Features', 'ai-content-helper' ); ?></h2>
		<p class="subtitle"><?php esc_html_e( 'Take your content creation to the next level with advanced AI capabilities', 'ai-content-helper' ); ?></p>
	</div>

	<div class="pricing-cards">
		<div class="pricing-card">
			<h3><?php esc_html_e( 'Pro Annual', 'ai-content-helper' ); ?></h3>
			<div class="price">
				<span class="currency">$</span>
				<span class="amount">99</span>
				<span class="period">/year</span>
			</div>
			<ul class="features-list">
				<li>✓ <?php esc_html_e( 'Unlimited AI requests', 'ai-content-helper' ); ?></li>
				<li>✓ <?php esc_html_e( 'Advanced SEO optimization', 'ai-content-helper' ); ?></li>
				<li>✓ <?php esc_html_e( 'Bulk content operations', 'ai-content-helper' ); ?></li>
				<li>✓ <?php esc_html_e( 'Custom tone & style controls', 'ai-content-helper' ); ?></li>
				<li>✓ <?php esc_html_e( 'Brand voice customization', 'ai-content-helper' ); ?></li>
				<li>✓ <?php esc_html_e( 'Content templates library', 'ai-content-helper' ); ?></li>
				<li>✓ <?php esc_html_e( 'Priority support', 'ai-content-helper' ); ?></li>
				<li>✓ <?php esc_html_e( '1 year of updates', 'ai-content-helper' ); ?></li>
			</ul>
			<a href="https://aicontenthelper.com/pricing/" target="_blank" class="button button-primary button-hero">
				<?php esc_html_e( 'Get Pro Now →', 'ai-content-helper' ); ?>
			</a>
		</div>

		<div class="pricing-card featured">
			<div class="badge"><?php esc_html_e( 'Best Value', 'ai-content-helper' ); ?></div>
			<h3><?php esc_html_e( 'Pro Starter', 'ai-content-helper' ); ?></h3>
			<div class="price">
				<span class="currency">$</span>
				<span class="amount">49</span>
				<span class="period">/year</span>
			</div>
			<ul class="features-list">
				<li>✓ <?php esc_html_e( '500 AI requests/month', 'ai-content-helper' ); ?></li>
				<li>✓ <?php esc_html_e( 'Advanced SEO optimization', 'ai-content-helper' ); ?></li>
				<li>✓ <?php esc_html_e( 'Custom tone & style controls', 'ai-content-helper' ); ?></li>
				<li>✓ <?php esc_html_e( 'Content templates library', 'ai-content-helper' ); ?></li>
				<li>✓ <?php esc_html_e( 'Priority support', 'ai-content-helper' ); ?></li>
				<li>✓ <?php esc_html_e( '1 year of updates', 'ai-content-helper' ); ?></li>
			</ul>
			<a href="https://aicontenthelper.com/pricing/" target="_blank" class="button button-primary button-hero">
				<?php esc_html_e( 'Get Started →', 'ai-content-helper' ); ?>
			</a>
		</div>
	</div>

	<div class="features-showcase">
		<h2><?php esc_html_e( 'Premium Features in Detail', 'ai-content-helper' ); ?></h2>
		
		<div class="feature-grid">
			<div class="feature-item">
				<h3><?php esc_html_e( '🎯 Advanced SEO Optimization', 'ai-content-helper' ); ?></h3>
				<p><?php esc_html_e( 'Keyword analysis, meta descriptions, title optimization, readability scores, and actionable SEO improvements.', 'ai-content-helper' ); ?></p>
			</div>

			<div class="feature-item">
				<h3><?php esc_html_e( '⚡ Bulk Operations', 'ai-content-helper' ); ?></h3>
				<p><?php esc_html_e( 'Process multiple posts at once. Batch rewrite, optimize SEO across your entire site, and audit content efficiently.', 'ai-content-helper' ); ?></p>
			</div>

			<div class="feature-item">
				<h3><?php esc_html_e( '🎨 Custom Tone & Style', 'ai-content-helper' ); ?></h3>
				<p><?php esc_html_e( 'Professional, conversational, technical, friendly - choose from multiple tones and save custom brand voice profiles.', 'ai-content-helper' ); ?></p>
			</div>

			<div class="feature-item">
				<h3><?php esc_html_e( '📚 Content Templates', 'ai-content-helper' ); ?></h3>
				<p><?php esc_html_e( 'Access a library of proven content templates for blog posts, product descriptions, landing pages, and more.', 'ai-content-helper' ); ?></p>
			</div>

			<div class="feature-item">
				<h3><?php esc_html_e( '🚀 Priority Support', 'ai-content-helper' ); ?></h3>
				<p><?php esc_html_e( 'Get help when you need it with priority email support and access to exclusive documentation.', 'ai-content-helper' ); ?></p>
			</div>

			<div class="feature-item">
				<h3><?php esc_html_e( '🔄 Regular Updates', 'ai-content-helper' ); ?></h3>
				<p><?php esc_html_e( 'Stay ahead with regular feature updates, new AI models support, and continuous improvements.', 'ai-content-helper' ); ?></p>
			</div>
		</div>
	</div>

	<div class="upgrade-cta">
		<h2><?php esc_html_e( 'Ready to Transform Your Content Creation?', 'ai-content-helper' ); ?></h2>
		<p><?php esc_html_e( 'Join thousands of content creators using AI Content Helper Pro', 'ai-content-helper' ); ?></p>
		<a href="https://aicontenthelper.com/pricing/" target="_blank" class="button button-primary button-hero">
			<?php esc_html_e( 'Upgrade Now →', 'ai-content-helper' ); ?>
		</a>
		<p class="guarantee"><?php esc_html_e( '30-day money-back guarantee • No questions asked', 'ai-content-helper' ); ?></p>
	</div>
</div>

<style>
.ai-content-helper-upgrade {
	max-width: 1200px;
}

.upgrade-hero {
	text-align: center;
	padding: 40px 20px;
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	color: white;
	border-radius: 8px;
	margin: 20px 0;
}

.upgrade-hero h2 {
	color: white;
	font-size: 32px;
	margin: 0 0 10px 0;
}

.upgrade-hero .subtitle {
	font-size: 18px;
	opacity: 0.9;
}

.pricing-cards {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
	gap: 30px;
	margin: 40px 0;
}

.pricing-card {
	background: white;
	border: 2px solid #ddd;
	border-radius: 8px;
	padding: 30px;
	text-align: center;
	position: relative;
	transition: transform 0.3s ease;
}

.pricing-card:hover {
	transform: translateY(-5px);
	box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.pricing-card.featured {
	border-color: #667eea;
	box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
}

.pricing-card .badge {
	position: absolute;
	top: -15px;
	right: 20px;
	background: #f18500;
	color: white;
	padding: 5px 15px;
	border-radius: 20px;
	font-size: 12px;
	font-weight: bold;
}

.pricing-card h3 {
	font-size: 24px;
	margin: 0 0 20px 0;
}

.price {
	margin: 20px 0;
}

.price .currency {
	font-size: 24px;
	vertical-align: top;
}

.price .amount {
	font-size: 48px;
	font-weight: bold;
	color: #667eea;
}

.price .period {
	font-size: 18px;
	color: #666;
}

.features-list {
	text-align: left;
	list-style: none;
	padding: 0;
	margin: 30px 0;
}

.features-list li {
	padding: 10px 0;
	border-bottom: 1px solid #f0f0f0;
}

.features-showcase {
	margin: 60px 0;
}

.features-showcase h2 {
	text-align: center;
	font-size: 28px;
	margin-bottom: 40px;
}

.feature-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
	gap: 30px;
}

.feature-item {
	background: white;
	padding: 25px;
	border: 1px solid #ddd;
	border-radius: 8px;
}

.feature-item h3 {
	margin-top: 0;
	color: #667eea;
}

.upgrade-cta {
	text-align: center;
	padding: 60px 20px;
	background: #f9f9f9;
	border-radius: 8px;
	margin: 40px 0;
}

.upgrade-cta h2 {
	font-size: 32px;
	margin-bottom: 10px;
}

.upgrade-cta .guarantee {
	margin-top: 20px;
	font-size: 14px;
	color: #666;
}
</style>
