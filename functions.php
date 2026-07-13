<?php
/**
 * Theme bootstrap file.
 *
 * @package FreelanceProjects
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

spl_autoload_register(
	static function ( string $class_name ): void {
		$prefix = 'FreelanceProjects\\';
		if ( 0 !== strpos( $class_name, $prefix ) ) {
			return;
		}

		$relative_class = substr( $class_name, strlen( $prefix ) );
		$file           = __DIR__ . '/inc/' . str_replace( '\\', '/', $relative_class ) . '.php';
		if ( is_readable( $file ) ) {
			require_once $file;
		}
	}
);

( new FreelanceProjects\Setup() )->register();
( new FreelanceProjects\Api\ProjectApi( new FreelanceProjects\Repositories\ProjectRepository() ) )->register();
