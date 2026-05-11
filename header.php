<?php
/**
 * Theme header.
 *
 * @package AISaaS
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="header">
	<div class="container">
		<nav class="navbar">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<?php
				if ( has_custom_logo() ) {
					echo wp_get_attachment_image(
						get_theme_mod( 'custom_logo' ),
						'full',
						false,
						array(
							'class' => 'custom-logo',
							'alt'   => get_bloginfo( 'name' ),
						)
					);
				} else {
					?>
					<img src="<?php echo esc_url( ai_saas_asset( 'assets/icons/Vector.png' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
					<?php
				}
				?>
			</a>

			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'nav-links',
					'fallback_cb'    => 'ai_saas_primary_menu_fallback',
				)
			);
			?>

			<a href="#" class="primary-btn">Login</a>
		</nav>
	</div>
</header>
