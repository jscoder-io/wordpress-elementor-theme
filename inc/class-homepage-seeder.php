<?php
/**
 * Idempotent Homepage & Elementor Kit seeder for Firman Dev.
 *
 * @package FirmanDev
 * @since   1.0.0
 */

namespace FirmanDev;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Seeds the Elementor-powered Homepage, Global Kit tokens, and Primary Menu.
 *
 * @since 1.0.0
 */
final class Homepage_Seeder {

	/**
	 * Run full seeding sequence (Kit, Homepage, Front Page option, Primary Menu).
	 *
	 * @since 1.0.0
	 *
	 * @param bool $force_update Whether to overwrite existing Elementor data on Home page.
	 * @return array<string, mixed> Summary of created/updated entities.
	 */
	public static function run( bool $force_update = false ): array {
		$kit_updated = self::configure_elementor_kit();
		$home_id     = self::ensure_homepage( $force_update );

		if ( $home_id > 0 ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $home_id );
		}

		$current_blogname = strtolower( trim( (string) get_option( 'blogname', '' ) ) );
		if ( '' === $current_blogname || 'wordpress' === $current_blogname ) {
			update_option( 'blogname', 'Firman — Web Developer' );
		}

		$current_desc = strtolower( trim( (string) get_option( 'blogdescription', '' ) ) );
		if ( '' === $current_desc || 'just another wordpress site' === $current_desc ) {
			update_option( 'blogdescription', 'Full-Stack & WordPress Developer' );
		}

		$menu_id = self::ensure_primary_menu();

		if ( did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}

		return [
			'kit_updated' => $kit_updated,
			'home_id'     => $home_id,
			'menu_id'     => $menu_id,
		];
	}

	/**
	 * Align Elementor Active Kit global colors and typography with Dark Tech Modern.
	 *
	 * @since 1.0.0
	 *
	 * @return bool
	 */
	public static function configure_elementor_kit(): bool {
		$kit_id = (int) get_option( 'elementor_active_kit', 0 );

		if ( $kit_id <= 0 ) {
			return false;
		}

		$settings = get_post_meta( $kit_id, '_elementor_page_settings', true );
		if ( ! is_array( $settings ) ) {
			$settings = [];
		}

		$settings['system_colors'] = [
			[
				'_id'   => 'primary',
				'title' => 'Primary',
				'color' => '#22D3EE',
			],
			[
				'_id'   => 'secondary',
				'title' => 'Secondary',
				'color' => '#10B981',
			],
			[
				'_id'   => 'text',
				'title' => 'Text',
				'color' => '#F1F5F9',
			],
			[
				'_id'   => 'accent',
				'title' => 'Accent',
				'color' => '#38BDF8',
			],
		];

		$settings['system_typography'] = [
			[
				'_id'                    => 'primary',
				'title'                  => 'Primary',
				'typography_typography'  => 'custom',
				'typography_font_family' => 'Plus Jakarta Sans',
				'typography_font_weight' => '700',
			],
			[
				'_id'                    => 'secondary',
				'title'                  => 'Secondary',
				'typography_typography'  => 'custom',
				'typography_font_family' => 'Plus Jakarta Sans',
				'typography_font_weight' => '600',
			],
			[
				'_id'                    => 'text',
				'title'                  => 'Text',
				'typography_typography'  => 'custom',
				'typography_font_family' => 'Plus Jakarta Sans',
				'typography_font_weight' => '400',
			],
			[
				'_id'                    => 'accent',
				'title'                  => 'Accent',
				'typography_typography'  => 'custom',
				'typography_font_family' => 'JetBrains Mono',
				'typography_font_weight' => '500',
			],
		];

		$settings['body_background_background'] = 'classic';
		$settings['body_background_color']      = '#080C14';
		$settings['body_color']                 = '#F1F5F9';
		$settings['container_width']            = [
			'unit' => 'px',
			'size' => 1180,
		];

		update_post_meta( $kit_id, '_elementor_page_settings', $settings );

		return true;
	}

	/**
	 * Create or update the Elementor-based Home page.
	 *
	 * @since 1.0.0
	 *
	 * @param bool $force_update Whether to refresh Elementor layout data if Home already exists.
	 * @return int Home page post ID.
	 */
	public static function ensure_homepage( bool $force_update = false ): int {
		$existing = get_page_by_path( 'home', OBJECT, 'page' );
		$page_id  = $existing instanceof \WP_Post ? (int) $existing->ID : 0;

		if ( $page_id <= 0 ) {
			$inserted = wp_insert_post(
				[
					'post_title'   => 'Home',
					'post_name'    => 'home',
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_content' => '',
				],
				true
			);

			if ( is_wp_error( $inserted ) ) {
				return 0;
			}

			$page_id = (int) $inserted;
		} else {
			wp_update_post(
				[
					'ID'          => $page_id,
					'post_status' => 'publish',
				]
			);
		}

		$has_data = ! empty( get_post_meta( $page_id, '_elementor_data', true ) );

		if ( ! $has_data || $force_update ) {
			$elementor_data = self::build_homepage_elements();
			$encoded_json   = wp_json_encode( $elementor_data );

			if ( is_string( $encoded_json ) ) {
				update_post_meta( $page_id, '_elementor_edit_mode', 'builder' );
				update_post_meta( $page_id, '_elementor_template_type', 'wp-page' );
				update_post_meta(
					$page_id,
					'_elementor_version',
					defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '4.4.2'
				);
				update_post_meta( $page_id, '_elementor_data', wp_slash( $encoded_json ) );
				update_post_meta( $page_id, '_wp_page_template', 'page-templates/template-elementor-fullwidth.php' );
			}
		}

		return $page_id;
	}

	/**
	 * Create and assign the Primary Navigation menu with Homepage section anchors.
	 *
	 * @since 1.0.0
	 *
	 * @return int Navigation menu term ID.
	 */
	public static function ensure_primary_menu(): int {
		$menu_name = 'Primary Navigation';
		$menu      = wp_get_nav_menu_object( $menu_name );

		if ( ! $menu ) {
			$menu_id = wp_create_nav_menu( $menu_name );
			if ( is_wp_error( $menu_id ) ) {
				return 0;
			}

			$items = [
				'About'      => '#about',
				'Skills'     => '#skills',
				'Projects'   => '#projects',
				'Experience' => '#experience',
				'Contact'    => '#contact',
			];

			$position = 1;
			foreach ( $items as $title => $url ) {
				wp_update_nav_menu_item(
					(int) $menu_id,
					0,
					[
						'menu-item-title'    => $title,
						'menu-item-url'      => $url,
						'menu-item-status'   => 'publish',
						'menu-item-type'     => 'custom',
						'menu-item-position' => $position,
					]
				);
				++$position;
			}
		} else {
			$menu_id = (int) $menu->term_id;
		}

		$locations            = get_theme_mod( 'nav_menu_locations', [] );
		$locations            = is_array( $locations ) ? $locations : [];
		$locations['primary'] = (int) $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );

		return (int) $menu_id;
	}

	/**
	 * Construct valid Elementor Flexbox Container JSON wrapping all 6 Homepage widgets.
	 *
	 * @since 1.0.0
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private static function build_homepage_elements(): array {
		$sections = [
			[
				'container_id' => 'fd10001',
				'widget_id'    => 'fd20001',
				'widget_type'  => 'firman_hero',
				'settings'     => [
					'section_id'         => 'hero',
					'status_badge'       => 'Available for freelance & full-time roles',
					'greeting'           => "Hi, I'm Firman",
					'headline'           => 'Web Developer engineering fast, resilient digital products.',
					'subheadline'        => 'I design and build high-performing WordPress architectures, custom Elementor systems, and modern JavaScript web applications with clean code and measurable Core Web Vitals.',
					'primary_cta_text'   => 'View Selected Work',
					'primary_cta_url'    => [ 'url' => '#projects' ],
					'secondary_cta_text' => 'Get in Touch',
					'secondary_cta_url'  => [ 'url' => '#contact' ],
					'card_filename'      => 'firman.profile.ts',
					'card_role'          => 'Full-Stack Web Developer',
					'card_location'      => 'Indonesia (Remote Worldwide)',
					'card_stack'         => 'WordPress, Elementor, TypeScript, React, PHP 8',
					'card_focus'         => 'Clean Architecture & 95+ CWV',
					'card_footer_note'   => 'build: passing · cwv: green · open to new projects',
				],
			],
			[
				'container_id' => 'fd10002',
				'widget_id'    => 'fd20002',
				'widget_type'  => 'firman_about_stats',
				'settings'     => [
					'section_id' => 'about',
					'kicker'     => '01 // ABOUT ME',
					'heading'    => 'Bridging thoughtful design with maintainable web engineering.',
				],
			],
			[
				'container_id' => 'fd10003',
				'widget_id'    => 'fd20003',
				'widget_type'  => 'firman_skills',
				'settings'     => [
					'section_id' => 'skills',
					'kicker'     => '02 // TECH STACK',
					'heading'    => 'Tools & technologies I work with every day.',
				],
			],
			[
				'container_id' => 'fd10004',
				'widget_id'    => 'fd20004',
				'widget_type'  => 'firman_projects',
				'settings'     => [
					'section_id' => 'projects',
					'kicker'     => '03 // SELECTED WORK',
					'heading'    => 'Featured projects built for speed and scale.',
				],
			],
			[
				'container_id' => 'fd10005',
				'widget_id'    => 'fd20005',
				'widget_type'  => 'firman_experience',
				'settings'     => [
					'section_id' => 'experience',
					'kicker'     => '04 // EXPERIENCE & SERVICES',
					'heading'    => 'Track record & how I can help your team.',
				],
			],
			[
				'container_id' => 'fd10006',
				'widget_id'    => 'fd20006',
				'widget_type'  => 'firman_contact_cta',
				'settings'     => [
					'section_id' => 'contact',
					'kicker'     => "05 // LET'S WORK TOGETHER",
					'heading'    => 'Have a project in mind? Let’s build something remarkable.',
				],
			],
		];

		$elements = [];

		foreach ( $sections as $section ) {
			$elements[] = [
				'id'       => $section['container_id'],
				'elType'   => 'container',
				'isInner'  => false,
				'settings' => [
					'content_width' => 'full',
					'padding'       => [
						'unit'     => 'px',
						'top'      => '0',
						'right'    => '0',
						'bottom'   => '0',
						'left'     => '0',
						'isLinked' => true,
					],
					'flex_gap'      => [
						'column'   => '0',
						'row'      => '0',
						'isLinked' => true,
						'unit'     => 'px',
					],
				],
				'elements' => [
					[
						'id'         => $section['widget_id'],
						'elType'     => 'widget',
						'widgetType' => $section['widget_type'],
						'settings'   => $section['settings'],
						'elements'   => [],
					],
				],
			];
		}

		return $elements;
	}
}
