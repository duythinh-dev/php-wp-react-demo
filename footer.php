<?php
/**
 * Shared document footer.
 *
 * @package FreelanceProjects
 */
?>
<footer class="site-footer">
	<div class="site-shell site-footer__inner">
		<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'theme-react-wp' ); ?></p>
		<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'fallback_cb' => false, 'menu_class' => 'footer-menu' ) ); ?>
		<div class="social-links" aria-label="<?php esc_attr_e( 'Social media', 'theme-react-wp' ); ?>"><a href="#" aria-label="LinkedIn">in</a><a href="#" aria-label="Instagram">ig</a><a href="#" aria-label="Behance">be</a></div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
