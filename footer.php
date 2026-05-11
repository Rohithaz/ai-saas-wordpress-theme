<?php
/**
 * Theme footer.
 *
 * @package AISaaS
 */
?>

<footer class="footer">
	<div class="container">
		<div class="footer-grid">
			<div class="footer-about">
				<h3><?php esc_html_e( 'About Us', 'ai-saas' ); ?></h3>
				<p><?php esc_html_e( 'We are a team of designers, engineers, and innovators building AI tools that empower anyone to turn imagination into stunning visuals--faster, smarter, and effortlessly.', 'ai-saas' ); ?></p>
			</div>

			<div class="footer-col">
				<h4><?php esc_html_e( 'Useful Links', 'ai-saas' ); ?></h4>
				<a href="#"><?php esc_html_e( 'About', 'ai-saas' ); ?></a>
				<a href="#"><?php esc_html_e( 'Services', 'ai-saas' ); ?></a>
				<a href="#"><?php esc_html_e( 'Team', 'ai-saas' ); ?></a>
				<a href="#"><?php esc_html_e( 'Prices', 'ai-saas' ); ?></a>
			</div>

			<div class="footer-col">
				<h4><?php esc_html_e( 'Help', 'ai-saas' ); ?></h4>
				<a href="#"><?php esc_html_e( 'Customer Support', 'ai-saas' ); ?></a>
				<a href="#"><?php esc_html_e( 'Terms & Conditions', 'ai-saas' ); ?></a>
				<a href="#"><?php esc_html_e( 'Privacy Policy', 'ai-saas' ); ?></a>
				<a href="#"><?php esc_html_e( 'Contact Us', 'ai-saas' ); ?></a>
			</div>

			<div class="footer-col footer-contact">
				<h4><?php esc_html_e( 'Connect With Us', 'ai-saas' ); ?></h4>
				<p><?php esc_html_e( '27 Division St, New York,', 'ai-saas' ); ?><br><?php esc_html_e( 'NY 10002, USA', 'ai-saas' ); ?></p>
				<a href="tel:+12332426063">+123 324 26063</a>
				<a href="mailto:username@gmail.com">username@gmail.com</a>
			</div>
		</div>

		<div class="footer-bottom">
			<p>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php esc_html_e( 'All Right Reserved.', 'ai-saas' ); ?></p>

			<div class="social-links">
				<a href="#" aria-label="<?php esc_attr_e( 'Facebook', 'ai-saas' ); ?>">f</a>
				<a href="#" aria-label="<?php esc_attr_e( 'X', 'ai-saas' ); ?>">x</a>
				<a href="#" aria-label="<?php esc_attr_e( 'LinkedIn', 'ai-saas' ); ?>">in</a>
				<a href="#" aria-label="<?php esc_attr_e( 'Google', 'ai-saas' ); ?>">G</a>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

