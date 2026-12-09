<?php
/**
 * Theme supports, menus, and core WordPress setup.
 *
 * @package FirmanDev
 * @since   1.0.0
 */

namespace FirmanDev;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers theme supports and navigation menus.
 *
 * @since 1.0.0
 */
final class Setup {

	/**
	 * Register WordPress setup hooks.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init(): void {
		add_action( 'after_setup_theme', [ self::class, 'register_supports' ] );
		add_filter( 'body_class', [ self::class, 'filter_body_classes' ] );
	}

	/**
	 * Configure theme supports and menu locations.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function register_supports(): void {
		load_theme_textdomain( 'firman-dev', FIRMAN_DEV_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );

		add_theme_support(
			'html5',
			[
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
				'navigation-widgets',
			]
		);

		add_theme_support(
			'custom-logo',
			[
				'height'      => 48,
				'width'       => 180,
				'flex-height' => true,
				'flex-width'  => true,
			]
		);

		register_nav_menus(
			[
				'primary' => esc_html__( 'Primary Navigation', 'firman-dev' ),
				'footer'  => esc_html__( 'Footer Navigation', 'firman-dev' ),
			]
		);
	}

	/**
	 * Append theme utility classes to the document body.
	 *
	 * @since 1.0.0
	 *
	 * @param array<int, string> $classes Existing body classes.
	 * @return array<int, string>
	 */
	public static function filter_body_classes( array $classes ): array {
		$classes[] = 'firman-dark-theme';

		if ( Theme::is_elementor_page() ) {
			$classes[] = 'firman-elementor-active';
		}

		return $classes;
	}
}
