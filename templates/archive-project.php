<?php
/** Project archive template; React enhances only the filter region. */
get_header();
?>
<main class="projects-archive">
	<header class="projects-archive__header"><h1><?php post_type_archive_title(); ?></h1></header>
	<div id="project-filter" aria-live="polite"></div>
</main>
<?php get_footer(); ?>
