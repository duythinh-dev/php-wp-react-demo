<?php
/** Project card used by server-rendered lists. */
$terms  = get_the_terms( get_the_ID(), 'project_category' );
$client = (string) get_post_meta( get_the_ID(), 'client', true );
?>
<article <?php post_class( 'project-card' ); ?>>
	<a class="project-card__image" href="<?php echo esc_url( get_permalink() ); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
		<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'medium_large' ); else : ?><span class="project-card__placeholder"></span><?php endif; ?>
	</a>
	<div class="project-card__body">
		<?php if ( $terms && ! is_wp_error( $terms ) ) : ?><p class="project-card__categories"><?php echo esc_html( implode( ' · ', wp_list_pluck( $terms, 'name' ) ) ); ?></p><?php endif; ?>
		<h3><a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_title(); ?></a></h3>
		<?php if ( $client ) : ?><p class="project-card__client"><?php echo esc_html( $client ); ?></p><?php endif; ?>
		<p class="project-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
	</div>
</article>
