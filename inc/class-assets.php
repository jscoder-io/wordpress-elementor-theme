<?php
/**
 * Asset registration and enqueueing.
 *
 * @package FirmanDev
 * @since   1.0.0
 */

namespace FirmanDev;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles stylesheets, web fonts, and deferred JavaScript assets.
 *
 * @since 1.0.0
 */
final class Assets {

	/**
	 * Register asset hooks.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init(): void {
		add_action( 'wp_enqueue_scripts', [ self::class, 'register_styles' ], 5 );
		add_action( 'wp_enqueue_scripts', [ self::class, 'enqueue_frontend_assets' ], 15 );
		add_action( 'elementor/frontend/after_register_styles', [ self::class, 'register_styles' ] );
		add_action( 'wp_head', [ self::class, 'render_default_favicon' ], 2 );
		add_filter( 'wp_resource_hints', [ self::class, 'add_font_resource_hints' ], 10, 2 );
	}

	/**
	 * Register reusable theme and widget stylesheets.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function register_styles(): void {
		wp_register_style(
			'firman-dev-fonts',
			'https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
			[],
			null
		);

		wp_register_style(
			'firman-dev-tokens',
			FIRMAN_DEV_URI . '/assets/css/tokens.css',
			[ 'firman-dev-fonts' ],
			self::asset_version( '/assets/css/tokens.css' )
		);

		wp_register_style(
			'firman-dev-theme',
			FIRMAN_DEV_URI . '/assets/css/theme.css',
			[ 'firman-dev-tokens' ],
			self::asset_version( '/assets/css/theme.css' )
		);

		wp_register_style(
			'firman-dev-widgets',
			FIRMAN_DEV_URI . '/assets/css/elementor-widgets.css',
			[ 'firman-dev-tokens' ],
			self::asset_version( '/assets/css/elementor-widgets.css' )
		);
	}

	/**
	 * Enqueue frontend stylesheets and deferred Vanilla JS.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function enqueue_frontend_assets(): void {
		wp_enqueue_style( 'firman-dev-fonts' );
		wp_enqueue_style( 'firman-dev-tokens' );
		wp_enqueue_style( 'firman-dev-theme' );

		if ( Theme::is_elementor_page() || is_front_page() ) {
			wp_enqueue_style( 'firman-dev-widgets' );
		}

		wp_enqueue_script(
			'firman-dev-navigation',
			FIRMAN_DEV_URI . '/assets/js/navigation.js',
			[],
			self::asset_version( '/assets/js/navigation.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);
	}

	/**
	 * Add preconnect hints for Google Fonts.
	 *
	 * @since 1.0.0
	 *
	 * @param array<int, string|array<string, string>> $urls          Resource hint URLs.
	 * @param string                                   $relation_type Relation type.
	 * @return array<int, string|array<string, string>>
	 */
	public static function add_font_resource_hints( array $urls, string $relation_type ): array {
		if ( 'preconnect' !== $relation_type ) {
			return $urls;
		}

		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = [
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		];

		return $urls;
	}

	/**
	 * Output a lightweight SVG data-URI favicon when no Site Icon is configured.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function render_default_favicon(): void {
		if ( has_site_icon() ) {
			return;
		}

		$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" rx="14" fill="#080c14"/><rect x="3" y="3" width="58" height="58" rx="12" fill="none" stroke="#22d3ee" stroke-opacity=".45" stroke-width="2"/><text x="50%" y="54%" dominant-baseline="middle" text-anchor="middle" fill="#22d3ee" font-family="monospace" font-size="28" font-weight="700">&gt;_</text></svg>';

		echo '<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,' . esc_attr( rawurlencode( $svg ) ) . '">' . "\n";
	}

	/**
	 * Resolve cache-busting asset version based on file modification time.
	 *
	 * @since 1.0.0
	 *
	 * @param string $relative_path Path relative to theme directory.
	 * @return string
	 */
	private static function asset_version( string $relative_path ): string {
		$full_path = FIRMAN_DEV_DIR . $relative_path;

		if ( file_exists( $full_path ) ) {
			return (string) filemtime( $full_path );
		}

		return FIRMAN_DEV_VERSION;
	}
}
