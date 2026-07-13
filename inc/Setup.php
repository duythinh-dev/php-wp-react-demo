<?php
/**
 * Theme setup, content registration, and front-end assets.
 *
 * @package FreelanceProjects
 */

declare( strict_types=1 );

namespace FreelanceProjects;

class Setup {
	/** Register WordPress hooks owned by the theme. */
	public function register(): void {
		add_action( 'after_setup_theme', array( $this, 'setup_theme' ) );
		add_action( 'init', array( $this, 'register_content_types' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'add_meta_boxes', array( $this, 'add_project_meta_box' ) );
		add_action( 'save_post_project', array( $this, 'save_project_meta' ) );
		add_filter( 'template_include', array( $this, 'select_project_template' ) );
		add_action( 'after_switch_theme', 'flush_rewrite_rules' );
	}

	/** Enable theme features. */
	public function setup_theme(): void {
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'custom-logo', array( 'height' => 56, 'width' => 180, 'flex-width' => true ) );
		register_nav_menus(
			array(
				'primary' => __( 'Primary Menu', 'theme-react-wp' ),
				'footer'  => __( 'Footer Menu', 'theme-react-wp' ),
			)
		);
	}

	/** Register the Project post type and its filter taxonomy. */
	public function register_content_types(): void {
		register_post_type(
			'project',
			array(
				'labels'       => array( 'name' => __( 'Projects', 'theme-react-wp' ), 'singular_name' => __( 'Project', 'theme-react-wp' ) ),
				'public'       => true,
				'has_archive'  => true,
				'rewrite'      => array( 'slug' => 'projects' ),
				'show_in_rest' => true,
				'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
				'menu_icon'    => 'dashicons-portfolio',
			)
		);

		register_taxonomy(
			'project_category',
			array( 'project' ),
			array(
				'labels'       => array( 'name' => __( 'Project Categories', 'theme-react-wp' ), 'singular_name' => __( 'Project Category', 'theme-react-wp' ) ),
				'public'       => true,
				'hierarchical' => true,
				'show_in_rest' => true,
				'rewrite'      => array( 'slug' => 'project-category' ),
			)
		);

		register_post_meta(
			'project',
			'client',
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => static fn( bool $allowed, string $meta_key, int $post_id ): bool => current_user_can( 'edit_post', $post_id ),
			)
		);
	}

	/** Render the small editorial field required by Project records. */
	public function add_project_meta_box(): void {
		add_meta_box( 'project-client', __( 'Project details', 'theme-react-wp' ), array( $this, 'render_project_meta_box' ), 'project', 'normal', 'default' );
	}

	/** Output the protected client field. */
	public function render_project_meta_box( \WP_Post $post ): void {
		wp_nonce_field( 'save_project_client', 'project_client_nonce' );
		$client = (string) get_post_meta( $post->ID, 'client', true );
		?>
		<p><label for="project-client"><strong><?php esc_html_e( 'Client', 'theme-react-wp' ); ?></strong></label></p>
		<input class="widefat" id="project-client" name="project_client" type="text" value="<?php echo esc_attr( $client ); ?>">
		<?php
	}

	/** Persist the client field only for an authorized editor and valid nonce. */
	public function save_project_meta( int $post_id ): void {
		$nonce = isset( $_POST['project_client_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['project_client_nonce'] ) ) : '';
		if ( ! $nonce || ! wp_verify_nonce( $nonce, 'save_project_client' ) || defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$client = isset( $_POST['project_client'] ) ? sanitize_text_field( wp_unslash( $_POST['project_client'] ) ) : '';
		if ( '' === $client ) {
			delete_post_meta( $post_id, 'client' );
			return;
		}
		update_post_meta( $post_id, 'client', $client );
	}

	/** Enqueue manifest assets, or an explicitly configured local Vite server. */
	public function enqueue_assets(): void {
		wp_enqueue_style( 'theme-react-wp', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );

		if ( ! is_post_type_archive( 'project' ) ) {
			return;
		}

		$dev_server = defined( 'FREELANCE_PROJECTS_VITE_URL' ) ? FREELANCE_PROJECTS_VITE_URL : '';
		$manifest   = get_theme_file_path( 'assets/dist/.vite/manifest.json' );
		if ( $dev_server ) {
			wp_enqueue_script( 'vite-client', $dev_server . '/@vite/client', array(), null, true );
			wp_enqueue_script( 'project-filter', $dev_server . '/src/main.tsx', array( 'vite-client' ), null, true );
			wp_script_add_data( 'vite-client', 'type', 'module' );
			wp_script_add_data( 'project-filter', 'type', 'module' );
		} elseif ( is_readable( $manifest ) ) {
			$entries = json_decode( (string) file_get_contents( $manifest ), true );
			if ( ! is_array( $entries ) ) {
				return;
			}
			$entry   = $entries['src/main.tsx'] ?? array();
			if ( ! empty( $entry['file'] ) ) {
				wp_enqueue_script( 'project-filter', get_theme_file_uri( 'assets/dist/' . $entry['file'] ), array(), null, true );
				wp_script_add_data( 'project-filter', 'type', 'module' );
			}
			foreach ( $entry['css'] ?? array() as $css ) {
				wp_enqueue_style( 'project-filter', get_theme_file_uri( 'assets/dist/' . $css ), array(), null );
			}
		} else {
			return;
		}

		$terms = get_terms( array( 'taxonomy' => 'project_category', 'hide_empty' => true ) );
		wp_localize_script( 'project-filter', 'projectFilterConfig', array( 'apiUrl' => esc_url_raw( rest_url( 'theme/v1/projects' ) ), 'categories' => is_wp_error( $terms ) ? array() : array_map( static fn( $term ) => array( 'name' => $term->name, 'slug' => $term->slug ), $terms ) ) );
	}

	/** Resolve the deliberately namespaced project templates. */
	public function select_project_template( string $template ): string {
		if ( is_post_type_archive( 'project' ) ) {
			return get_theme_file_path( 'templates/archive-project.php' );
		}
		if ( is_singular( 'project' ) ) {
			return get_theme_file_path( 'templates/single-project.php' );
		}
		return $template;
	}
}
