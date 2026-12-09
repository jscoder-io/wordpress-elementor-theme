<?php
/**
 * Firman Dev theme bootstrap.
 *
 * @package FirmanDev
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FIRMAN_DEV_VERSION', '1.0.0' );
define( 'FIRMAN_DEV_DIR', get_template_directory() );
define( 'FIRMAN_DEV_URI', get_template_directory_uri() );

/**
 * Autoload classes within the FirmanDev namespace.
 *
 * Maps `FirmanDev\Sub\Class_Name` to `inc/sub/class-class-name.php`.
 *
 * @since 1.0.0
 *
 * @param string $class_name Fully-qualified class name.
 * @return void
 */
spl_autoload_register(
	static function ( string $class_name ): void {
		$prefix = 'FirmanDev\\';

		if ( 0 !== strpos( $class_name, $prefix ) ) {
			return;
		}

		$relative_class = substr( $class_name, strlen( $prefix ) );
		$segments       = explode( '\\', $relative_class );
		$raw_class      = array_pop( $segments );

		if ( null === $raw_class || '' === $raw_class ) {
			return;
		}

		$file_name = 'class-' . strtolower( str_replace( '_', '-', $raw_class ) ) . '.php';
		$sub_path  = '';

		if ( ! empty( $segments ) ) {
			$normalized = array_map(
				static function ( string $segment ): string {
					return strtolower( str_replace( '_', '-', $segment ) );
				},
				$segments
			);
			$sub_path   = implode( '/', $normalized ) . '/';
		}

		$file_path = FIRMAN_DEV_DIR . '/inc/' . $sub_path . $file_name;

		if ( is_readable( $file_path ) ) {
			require_once $file_path;
		}
	}
);

FirmanDev\Theme::init();
