<?php
/**
 * Main template file.
 *
 * @package AISaaS
 */

get_header();
?>

<main class="container" style="padding: 160px 0 100px;">
	<?php
	if ( have_posts() ) {
		while ( have_posts() ) {
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<h1><?php the_title(); ?></h1>
				<div><?php the_content(); ?></div>
			</article>
			<?php
		}
	} else {
		?>
		<h1><?php esc_html_e( 'Nothing Found', 'ai-saas' ); ?></h1>
		<?php
	}
	?>
</main>

<?php
get_footer();

