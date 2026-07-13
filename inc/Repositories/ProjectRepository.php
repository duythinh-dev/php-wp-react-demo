<?php
/**
 * Data-access layer for Project queries. Keeps WP_Query out of controllers.
 *
 * @package FreelanceProjects
 */

declare( strict_types=1 );

namespace FreelanceProjects\Repositories;

use WP_Query;

class ProjectRepository {
	/** Get a paginated set of published projects. */
	public function all( int $page = 1, int $per_page = 9 ): WP_Query {
		return $this->query( array( 'paged' => $page, 'posts_per_page' => $per_page ) );
	}

	/** Get the most recent projects. */
	public function latest( int $limit ): WP_Query {
		return $this->query( array( 'posts_per_page' => $limit ) );
	}

	/** Search projects by title and content. */
	public function search( string $keyword, int $page = 1, int $per_page = 9, string $category = '' ): WP_Query {
		$args = array( 's' => $keyword, 'paged' => $page, 'posts_per_page' => $per_page );
		if ( $category ) {
			$args['tax_query'] = array( array( 'taxonomy' => 'project_category', 'field' => 'slug', 'terms' => $category ) );
		}
		return $this->query( $args );
	}

	/** Find projects in a project category. */
	public function byCategory( string $slug, int $page = 1, int $per_page = 9 ): WP_Query {
		return $this->query(
			array(
				'paged'          => $page,
				'posts_per_page' => $per_page,
				'tax_query'      => array( array( 'taxonomy' => 'project_category', 'field' => 'slug', 'terms' => $slug ) ),
			)
		);
	}

	/** Build a safe base query. */
	private function query( array $args ): WP_Query {
		return new WP_Query( array_merge( array( 'post_type' => 'project', 'post_status' => 'publish', 'orderby' => 'date', 'order' => 'DESC' ), $args ) );
	}
}
