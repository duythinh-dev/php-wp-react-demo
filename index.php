<?php
/**
 * Fallback template required by WordPress for a classic theme.
 *
 * @package FreelanceProjects
 */

get_header();
?>
<main id="primary" class="site-main">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class(); ?>>
				<?php the_title( '<h1>', '</h1>' ); ?>
				<div class="entry-content"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<p><?php esc_html_e( 'No content found.', 'theme-react-wp' ); ?></p>
	<?php endif; ?>
</main>
<?php
get_footer();
