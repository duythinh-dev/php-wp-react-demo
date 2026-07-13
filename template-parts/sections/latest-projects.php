<?php
/** Latest projects section. */
$projects = new WP_Query( array( 'post_type' => 'project', 'post_status' => 'publish', 'posts_per_page' => 6 ) );
?>
<section id="latest-projects" class="section section--projects">
	<div class="site-shell">
		<div class="section-heading"><div><p class="eyebrow"><?php esc_html_e( 'Selected work', 'theme-react-wp' ); ?></p><h2><?php esc_html_e( 'Latest projects', 'theme-react-wp' ); ?></h2></div><a class="text-link" href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>"><?php esc_html_e( 'View all projects', 'theme-react-wp' ); ?> <span aria-hidden="true">→</span></a></div>
		<?php if ( $projects->have_posts() ) : ?><div class="project-grid project-grid--latest"><?php while ( $projects->have_posts() ) : $projects->the_post(); get_template_part( 'template-parts/content', 'project-card' ); endwhile; ?></div><?php else : ?><p class="section-empty"><?php esc_html_e( 'New work is on its way.', 'theme-react-wp' ); ?></p><?php endif; ?>
		<?php wp_reset_postdata(); ?>
	</div>
</section>
