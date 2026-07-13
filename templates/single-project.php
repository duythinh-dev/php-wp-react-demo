<?php
/** Single Project remains fully server rendered. */
get_header();
while ( have_posts() ) : the_post();
	?>
	<main class="single-project">
		<article <?php post_class(); ?>>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_post_thumbnail() ) : ?><div class="single-project__image"><?php the_post_thumbnail( 'large' ); ?></div><?php endif; ?>
			<?php if ( get_post_meta( get_the_ID(), 'client', true ) ) : ?><p><strong><?php esc_html_e( 'Client:', 'theme-react-wp' ); ?></strong> <?php echo esc_html( get_post_meta( get_the_ID(), 'client', true ) ); ?></p><?php endif; ?>
			<div class="single-project__content"><?php the_content(); ?></div>
		</article>
	</main>
	<?php
endwhile;
get_footer();
