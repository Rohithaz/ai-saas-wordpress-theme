<?php
/**
 * Front page template.
 *
 * @package AISaaS
 */

get_header();

$hero_title_prefix    = get_theme_mod( 'ai_saas_hero_title_prefix', 'Automate' );
$hero_title_highlight = get_theme_mod( 'ai_saas_hero_title_highlight', 'Intelligence.' );
$hero_title_suffix    = get_theme_mod( 'ai_saas_hero_title_suffix', 'Accelerate Growth.' );
?>

<main>
	<section class="hero">
		<div class="hero-bg"></div>
		<div class="container">
			<div class="hero-wrapper">
				<div class="hero-badge">
					<div class="badge-users">
						<img src="<?php echo esc_url( ai_saas_asset( 'assets/images/client-group.png' ) ); ?>" alt="<?php esc_attr_e( 'Clients', 'ai-saas' ); ?>">
					</div>
					<div class="badge-content">
						<img src="<?php echo esc_url( ai_saas_asset( 'assets/icons/stars.svg' ) ); ?>" alt="<?php esc_attr_e( 'Stars', 'ai-saas' ); ?>" class="stars-img">
						<span><?php esc_html_e( '115+ Happy Clients', 'ai-saas' ); ?></span>
					</div>
				</div>

				<div class="hero-content">
					<h1><?php echo esc_html( $hero_title_prefix ); ?> <span><?php echo esc_html( $hero_title_highlight ); ?></span> <?php echo esc_html( $hero_title_suffix ); ?></h1>
					<p><?php esc_html_e( 'Our AI-powered SaaS platform empowers businesses to streamline operations, automate repetitive tasks, and make smarter, data-driven decisions.', 'ai-saas' ); ?></p>
					<div class="hero-buttons">
						<a href="#" class="primary-btn"><?php esc_html_e( 'Get Started', 'ai-saas' ); ?></a>
						<a href="#" class="secondary-btn"><?php esc_html_e( 'See Details', 'ai-saas' ); ?></a>
					</div>
				</div>

				<div class="hero-stats">
					<div class="stat-box"><span><?php esc_html_e( 'Clients', 'ai-saas' ); ?></span><h3>120K+</h3></div>
					<div class="stat-box"><span><?php esc_html_e( 'Projects', 'ai-saas' ); ?></span><h3>150+</h3></div>
					<div class="stat-box"><span><?php esc_html_e( '5-Star Reviews', 'ai-saas' ); ?></span><h3>32K+</h3></div>
				</div>
			</div>
		</div>
	</section>

	<section class="features-section" id="services">
		<div class="container">
			<div class="features-top">
				<div class="features-heading">
					<h2><?php esc_html_e( 'Designed for Designers.', 'ai-saas' ); ?><br><?php esc_html_e( 'Powered by', 'ai-saas' ); ?> <span><?php esc_html_e( 'AI.', 'ai-saas' ); ?></span></h2>
					<p><?php esc_html_e( 'Unlock the full potential of your creativity with our AI-powered design assistant. Explore new dimensions of design', 'ai-saas' ); ?></p>
				</div>
				<div class="features-icon">
					<img src="<?php echo esc_url( ai_saas_asset( 'assets/icons/sec-2-icon.png' ) ); ?>" alt="<?php esc_attr_e( 'Shape', 'ai-saas' ); ?>">
				</div>
			</div>

			<div class="features-grid">
				<?php
				$features = array(
					array( 'Instant Ideation', 'Skip the blank canvas and spark creativity instantly. Our AI generates high-quality, on-brand design concepts within seconds', '' ),
					array( 'Smart Adaptability', 'No two creators are the same, and neither are their styles. Our AI learns from your inputs, understands your aesthetic preferences, and fine-tunes every design', 'large-card' ),
					array( 'Multi-Format Export', 'Design once, export anywhere. Whether you need high-res graphics for print, responsive visuals for the web, mobile-optimized assets,', 'large-card' ),
					array( 'Seamless Revisions', 'Say goodbye to repetitive tweaks and endless back-and-forths. With intuitive prompt-based editing', '' ),
				);

				foreach ( $features as $feature ) :
					?>
					<div class="feature-card <?php echo esc_attr( $feature[2] ); ?>">
						<div class="feature-arrow"><img src="<?php echo esc_url( ai_saas_asset( 'assets/icons/arrow-top.png' ) ); ?>" alt=""></div>
						<p><?php echo esc_html( $feature[1] ); ?></p>
						<h3><?php echo esc_html( $feature[0] ); ?></h3>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="stats-section" id="about">
		<div class="container">
			<div class="stats-top">
				<span class="year-text">2025</span>
				<div class="stats-description">
					<p><?php esc_html_e( 'Whether you are designing for personal projects, creative teams, or large-scale campaigns, our AI-powered platform is built to bring your ideas to life--quickly, beautifully, and intelligently.', 'ai-saas' ); ?><br><br><?php esc_html_e( 'And the results? The numbers speak for themselves:', 'ai-saas' ); ?></p>
				</div>
			</div>

			<div class="timeline-grid">
				<?php
				$timeline_items = array(
					array( '2014', 'Year of establishment', 'More than 10 years in the field', 'avatar-grp-1.png' ),
					array( '304', 'Projects are launched', 'A lot of projects are done', 'avatar-grp-2.png' ),
					array( '189', 'Clients are satisfied', 'These people love us', 'avatar-grp-3.png' ),
					array( '12', 'Projects in work', 'What we do right now', 'avatar-grp-4.png' ),
				);

				foreach ( $timeline_items as $item ) :
					?>
					<div class="timeline-item">
						<h2><?php echo esc_html( $item[0] ); ?></h2>
						<h4><?php echo esc_html( $item[1] ); ?></h4>
						<span><?php echo esc_html( $item[2] ); ?></span>
						<div class="timeline-line"><img src="<?php echo esc_url( ai_saas_asset( 'assets/images/' . $item[3] ) ); ?>" alt=""></div>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="stats-cta">
				<a href="#" class="primary-btn"><?php esc_html_e( 'Get Started', 'ai-saas' ); ?><img src="<?php echo esc_url( ai_saas_asset( 'assets/icons/arrow-right.png' ) ); ?>" alt=""></a>
				<div class="slots"><?php esc_html_e( 'Slots are available', 'ai-saas' ); ?><span></span></div>
			</div>
		</div>
	</section>

	<section class="pricing-section">
		<div class="pricing-bg"></div>
		<div class="container">
			<div class="section-heading pricing-heading">
				<h2><?php esc_html_e( 'Choose the Plan', 'ai-saas' ); ?><br><?php esc_html_e( 'That is Right for You', 'ai-saas' ); ?></h2>
				<p><?php esc_html_e( 'Giving you access to essential features and over 1,000 creative tools. Upgrade to the Pro Plan to unlock powerful AI capabilities, cloud syncing, and a whole new level of creative freedom.', 'ai-saas' ); ?></p>
			</div>

			<div class="billing-toggle">
				<button class="active" type="button"><?php esc_html_e( 'Monthly', 'ai-saas' ); ?></button>
				<button type="button"><?php esc_html_e( 'Yearly', 'ai-saas' ); ?></button>
			</div>

			<div class="pricing-grid">
				<?php
				$plans = array(
					array( 'Free', 'Everything you need to supercharge your productivity.', '$0', '', array( '20 design generations/month', 'Low-res downloads', 'Basic style presets', 'Limited customization options' ), '' ),
					array( 'Pro', 'Unlock a new level of your personal productivity.', '$17', '-30%', array( 'Everything in Free', 'Enigma AI', 'Unlimited design generations', 'Custom Themes', 'High-resolution exports', 'Custom Extensions', 'Developer Tools' ), 'featured-plan' ),
					array( 'Team', 'Everything you need to supercharge your productivity.', '$37', '-30%', array( 'Everything in Free', 'Unlimited Shared Commands', 'Unlimited Shared Quicklinks', 'Priority support' ), '' ),
				);

				foreach ( $plans as $plan ) :
					?>
					<div class="plan-card <?php echo esc_attr( $plan[5] ); ?>">
						<h3><?php echo esc_html( $plan[0] ); ?></h3>
						<p><?php echo esc_html( $plan[1] ); ?></p>
						<div class="plan-price">
							<strong><?php echo esc_html( $plan[2] ); ?></strong>
							<span><?php esc_html_e( '/ month', 'ai-saas' ); ?></span>
							<?php if ( $plan[3] ) : ?><em><?php echo esc_html( $plan[3] ); ?></em><?php endif; ?>
						</div>
						<div class="plan-divider"></div>
						<h4><?php esc_html_e( "What's included", 'ai-saas' ); ?></h4>
						<ul class="plan-features">
							<?php foreach ( $plan[4] as $feature ) : ?>
								<li><span></span><?php echo esc_html( $feature ); ?></li>
							<?php endforeach; ?>
						</ul>
						<a href="#" class="plan-btn"><?php esc_html_e( 'Subscribe', 'ai-saas' ); ?><img src="<?php echo esc_url( ai_saas_asset( 'assets/icons/arrow-right.png' ) ); ?>" alt=""></a>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="faq-section">
		<div class="faq-ring faq-ring-left"></div>
		<div class="faq-ring faq-ring-right"></div>
		<div class="faq-ring faq-ring-bottom"></div>

		<div class="container">
			<div class="section-heading faq-heading">
				<h2><?php esc_html_e( 'Frequently Asked', 'ai-saas' ); ?><br><?php esc_html_e( 'Questions', 'ai-saas' ); ?></h2>
				<p><?php esc_html_e( 'Got questions? We have got answers. Find everything you need to know about using our platform, plans, and features.', 'ai-saas' ); ?></p>
			</div>

			<div class="faq-list">
				<?php
				$faqs = array(
					array( 'What is this platform used for?', 'It is an AI-powered design assistant that helps you generate, customize, and export creative assets in seconds--whether for personal projects, brand work, or commercial use.', true ),
					array( 'What happens if I hit my free generation limit?', 'You can wait for your monthly limit to refresh or upgrade to Pro for unlimited design generations and high-resolution exports.', false ),
					array( 'Do I need design experience to use it?', 'No. The platform is built to help beginners move quickly while still giving experienced designers control over style, format, and revisions.', false ),
					array( 'Can I collaborate with my team?', 'Yes. Team plans include shared commands, shared quicklinks, and features made for collaborative creative workflows.', false ),
					array( 'Is it really free to use?', 'Yes. The free plan includes monthly generations, basic presets, and low-resolution downloads so you can try the product before upgrading.', false ),
				);

				foreach ( $faqs as $faq ) :
					?>
					<details class="faq-item" <?php if ( $faq[2] ) : ?>open<?php endif; ?>>
						<summary><?php echo esc_html( $faq[0] ); ?></summary>
						<p><?php echo esc_html( $faq[1] ); ?></p>
					</details>
				<?php endforeach; ?>
			</div>

			<div class="final-cta" id="contact">
				<h2><?php esc_html_e( 'Ready to Design Smarter?', 'ai-saas' ); ?></h2>
				<p><?php esc_html_e( 'Whether you are a freelancer, a team, or a growing agency--our tools adapt to your workflow. Design faster. Deliver better.', 'ai-saas' ); ?></p>
				<a href="#" class="primary-btn"><?php esc_html_e( 'Get Started', 'ai-saas' ); ?><img src="<?php echo esc_url( ai_saas_asset( 'assets/icons/arrow-right.png' ) ); ?>" alt=""></a>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
