<?php
/**
 * Elementor integration: custom widget category and widget registration.
 *
 * @package FirmanDev
 * @since   1.0.0
 */

namespace FirmanDev\Elementor;

use Elementor\Elements_Manager;
use Elementor\Widgets_Manager;
use FirmanDev\Elementor\Widgets\About_Stats_Widget;
use FirmanDev\Elementor\Widgets\Contact_Cta_Widget;
use FirmanDev\Elementor\Widgets\Experience_Widget;
use FirmanDev\Elementor\Widgets\Hero_Widget;
use FirmanDev\Elementor\Widgets\Projects_Widget;
use FirmanDev\Elementor\Widgets\Skills_Widget;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Connects custom portfolio widgets with Elementor when active.
 *
 * @since 1.0.0
 */
final class Integration {

	/**
	 * Custom Elementor widget category slug.
	 *
	 * @var string
	 */
	public const CATEGORY_SLUG = 'firman-profile';

	/**
	 * Hook into Elementor lifecycle if the plugin is loaded.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init(): void {
		add_action( 'after_setup_theme', [ self::class, 'bootstrap_elementor_hooks' ], 20 );
	}

	/**
	 * Register Elementor hooks safely after plugins are loaded.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function bootstrap_elementor_hooks(): void {
		if ( ! did_action( 'elementor/loaded' ) ) {
			return;
		}

		add_action( 'elementor/elements/categories_registered', [ self::class, 'register_category' ] );
		add_action( 'elementor/widgets/register', [ self::class, 'register_widgets' ] );
	}

	/**
	 * Register the Firman Profile widget category in Elementor.
	 *
	 * @since 1.0.0
	 *
	 * @param Elements_Manager $elements_manager Elementor elements manager.
	 * @return void
	 */
	public static function register_category( Elements_Manager $elements_manager ): void {
		$elements_manager->add_category(
			self::CATEGORY_SLUG,
			[
				'title' => esc_html__( 'Firman Profile', 'firman-dev' ),
				'icon'  => 'eicon-code',
			]
		);
	}

	/**
	 * Register all custom Elementor widgets for the developer profile.
	 *
	 * @since 1.0.0
	 *
	 * @param Widgets_Manager $widgets_manager Elementor widgets manager.
	 * @return void
	 */
	public static function register_widgets( Widgets_Manager $widgets_manager ): void {
		$widgets = [
			new Hero_Widget(),
			new About_Stats_Widget(),
			new Skills_Widget(),
			new Projects_Widget(),
			new Experience_Widget(),
			new Contact_Cta_Widget(),
		];

		foreach ( $widgets as $widget ) {
			$widgets_manager->register( $widget );
		}
	}
}
