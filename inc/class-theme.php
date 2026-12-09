<?php
/**
 * Core theme orchestrator.
 *
 * @package FirmanDev
 * @since   1.0.0
 */

namespace FirmanDev;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Coordinates initialization of all theme modules.
 *
 * @since 1.0.0
 */
final class Theme {

	/**
	 * Whether the theme has already been initialized.
	 *
	 * @var bool
	 */
	private static bool $initialized = false;

	/**
	 * Initialize all theme modules.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init(): void {
		if ( self::$initialized ) {
			return;
		}

		self::$initialized = true;

		Setup::init();
		Assets::init();
		Customizer::init();
		Elementor\Integration::init();
	}

	/**
	 * Determine whether the given post is built with Elementor.
	 *
	 * @since 1.0.0
	 *
	 * @param int|null $post_id Optional post ID. Defaults to current post.
	 * @return bool
	 */
	public static function is_elementor_page( ?int $post_id = null ): bool {
		$target_id = $post_id ?? get_queried_object_id();

		if ( ! $target_id ) {
			return false;
		}

		if ( did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' ) ) {
			$document = \Elementor\Plugin::$instance->documents->get( $target_id );
			if ( $document && $document->is_built_with_elementor() ) {
				return true;
			}
		}

		return 'builder' === get_post_meta( $target_id, '_elementor_edit_mode', true );
	}
}
