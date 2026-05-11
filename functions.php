<?php
/**
 * AI SaaS theme setup and assets.
 *
 * @package AISaaS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ai_saas_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'ai-saas' ),
		)
	);
}
add_action( 'after_setup_theme', 'ai_saas_setup' );

function ai_saas_assets() {
	$theme_version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'ai-saas-style',
		get_stylesheet_uri(),
		array(),
		$theme_version
	);

	wp_enqueue_style(
		'ai-saas-faq-fix',
		get_template_directory_uri() . '/faq-fix.css',
		array( 'ai-saas-style' ),
		$theme_version
	);

	wp_enqueue_script(
		'ai-saas-script',
		get_template_directory_uri() . '/script.js',
		array(),
		$theme_version,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'ai_saas_assets' );

function ai_saas_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'ai_saas_hero_content',
		array(
			'title'    => __( 'Hero Content', 'ai-saas' ),
			'priority' => 30,
		)
	);

	$hero_settings = array(
		'ai_saas_hero_title_prefix'    => array( 'Automate', __( 'Hero Title Prefix', 'ai-saas' ) ),
		'ai_saas_hero_title_highlight' => array( 'Intelligence.', __( 'Hero Highlight Text', 'ai-saas' ) ),
		'ai_saas_hero_title_suffix'    => array( 'Accelerate Growth.', __( 'Hero Title Suffix', 'ai-saas' ) ),
	);

	foreach ( $hero_settings as $setting_id => $setting ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $setting[0],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $setting[1],
				'section' => 'ai_saas_hero_content',
				'type'    => 'text',
			)
		);
	}
}
add_action( 'customize_register', 'ai_saas_customize_register' );

function ai_saas_asset( $path ) {
	return get_template_directory_uri() . '/' . ltrim( $path, '/' );
}

function ai_saas_primary_menu_fallback() {
	?>
	<ul class="nav-links">
		<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="active"><?php esc_html_e( 'Home', 'ai-saas' ); ?></a></li>
		<li><a href="#services"><?php esc_html_e( 'Services', 'ai-saas' ); ?></a></li>
		<li><a href="#contact"><?php esc_html_e( 'Contact Us', 'ai-saas' ); ?></a></li>
		<li><a href="#about"><?php esc_html_e( 'About Us', 'ai-saas' ); ?></a></li>
	</ul>
	<?php
}
