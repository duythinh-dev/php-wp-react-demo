<?php
/** REST endpoint for the progressively enhanced project archive. */

declare( strict_types=1 );

namespace FreelanceProjects\Api;

use FreelanceProjects\Repositories\ProjectRepository;
use WP_Post;
use WP_REST_Request;
use WP_REST_Response;

class ProjectApi {
	private ProjectRepository $repository;

	public function __construct( ProjectRepository $repository ) {
		$this->repository = $repository;
	}

	/** Register the public projects endpoint. */
	public function register(): void {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	/** Define GET /theme/v1/projects. */
	public function register_routes(): void {
		register_rest_route(
			'theme/v1',
			'/projects',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'index' ),
				'permission_callback' => '__return_true',
				'args'                => array(
					'page'     => array( 'default' => 1, 'sanitize_callback' => 'absint', 'validate_callback' => static fn( $value ) => (int) $value > 0 ),
					'per_page' => array( 'default' => 9, 'sanitize_callback' => 'absint', 'validate_callback' => static fn( $value ) => (int) $value > 0 && (int) $value <= 24 ),
					'search'   => array( 'sanitize_callback' => 'sanitize_text_field', 'validate_callback' => static fn( $value ) => strlen( (string) $value ) <= 100 ),
					'category' => array( 'sanitize_callback' => 'sanitize_title' ),
				),
			)
		);
	}

	/** Return normalized project data with pagination metadata. */
	public function index( WP_REST_Request $request ): WP_REST_Response {
		$page     = max( 1, (int) $request->get_param( 'page' ) );
		$per_page = min( 24, max( 1, (int) ( $request->get_param( 'per_page' ) ?: 9 ) ) );
		$search   = sanitize_text_field( (string) $request->get_param( 'search' ) );
		$category = sanitize_title( (string) $request->get_param( 'category' ) );

		if ( $category && $search ) {
			$query = $this->repository->search( $search, $page, $per_page, $category );
		} elseif ( $category ) {
			$query = $this->repository->byCategory( $category, $page, $per_page );
		} elseif ( $search ) {
			$query = $this->repository->search( $search, $page, $per_page );
		} else {
			$query = $this->repository->all( $page, $per_page );
		}

		return new WP_REST_Response( array( 'data' => array_map( array( $this, 'transform' ), $query->posts ), 'meta' => array( 'page' => $page, 'perPage' => $per_page, 'total' => (int) $query->found_posts, 'totalPages' => (int) $query->max_num_pages ) ) );
	}

	/** Shape a post for a stable client contract. */
	private function transform( WP_Post $post ): array {
		$terms = get_the_terms( $post, 'project_category' ) ?: array();
		return array(
			'id'          => $post->ID,
			'title'       => get_the_title( $post ),
			'url'         => get_permalink( $post ),
			'image'       => get_the_post_thumbnail_url( $post, 'medium_large' ) ?: null,
			'client'      => (string) get_post_meta( $post->ID, 'client', true ),
			'description' => get_the_excerpt( $post ),
			'categories'  => array_map( static fn( $term ) => array( 'name' => $term->name, 'slug' => $term->slug ), $terms ),
		);
	}
}
