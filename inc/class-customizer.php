<?php
/**
 * WordPress Customizer settings for header CTA and footer profile links.
 *
 * @package FirmanDev
 * @since   1.0.0
 */

namespace FirmanDev;

use WP_Customize_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers sanitized Customizer options for theme chrome.
 *
 * @since 1.0.0
 */
final class Customizer {

	/**
	 * Register Customizer hooks.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init(): void {
		add_action( 'customize_register', [ self::class, 'register' ] );
	}

	/**
	 * Add theme sections, settings, and controls.
	 *
	 * @since 1.0.0
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer instance.
	 * @return void
	 */
	public static function register( WP_Customize_Manager $wp_customize ): void {
		$wp_customize->add_section(
			'firman_dev_profile',
			[
				'title'       => esc_html__( 'Firman Dev — Profile & Chrome', 'firman-dev' ),
				'description' => esc_html__( 'Configure the header call-to-action button and footer social links.', 'firman-dev' ),
				'priority'    => 30,
			]
		);

		$fields = [
			'firman_dev_cta_label'     => [
				'default'  => 'Let\'s Talk',
				'label'    => esc_html__( 'Header CTA Label', 'firman-dev' ),
				'type'     => 'text',
				'sanitize' => 'sanitize_text_field',
			],
			'firman_dev_cta_url'       => [
				'default'  => '#contact',
				'label'    => esc_html__( 'Header CTA URL', 'firman-dev' ),
				'type'     => 'text',
				'sanitize' => [ self::class, 'sanitize_link' ],
			],
			'firman_dev_footer_bio'    => [
				'default'  => 'Web Developer building fast, accessible WordPress experiences and modern full-stack web applications.',
				'label'    => esc_html__( 'Footer Tagline', 'firman-dev' ),
				'type'     => 'textarea',
				'sanitize' => 'sanitize_textarea_field',
			],
			'firman_dev_github_url'    => [
				'default'  => 'https://github.com/firman-dev',
				'label'    => esc_html__( 'GitHub Profile URL', 'firman-dev' ),
				'type'     => 'url',
				'sanitize' => 'esc_url_raw',
			],
			'firman_dev_linkedin_url'  => [
				'default'  => 'https://linkedin.com/in/firman-dev',
				'label'    => esc_html__( 'LinkedIn Profile URL', 'firman-dev' ),
				'type'     => 'url',
				'sanitize' => 'esc_url_raw',
			],
			'firman_dev_contact_email' => [
				'default'  => 'hello@firman.dev',
				'label'    => esc_html__( 'Contact Email', 'firman-dev' ),
				'type'     => 'email',
				'sanitize' => 'sanitize_email',
			],
		];

		foreach ( $fields as $setting_id => $config ) {
			$wp_customize->add_setting(
				$setting_id,
				[
					'default'           => $config['default'],
					'sanitize_callback' => $config['sanitize'],
					'transport'         => 'refresh',
				]
			);

			$wp_customize->add_control(
				$setting_id,
				[
					'section' => 'firman_dev_profile',
					'label'   => $config['label'],
					'type'    => $config['type'],
				]
			);
		}
	}

	/**
	 * Sanitize URLs while allowing same-page hash anchors like `#contact`.
	 *
	 * @since 1.0.0
	 *
	 * @param string $value Raw URL or anchor value.
	 * @return string
	 */
	public static function sanitize_link( string $value ): string {
		$trimmed = trim( $value );

		if ( 0 === strpos( $trimmed, '#' ) ) {
			return '#' . sanitize_title( substr( $trimmed, 1 ) );
		}

		return esc_url_raw( $trimmed );
	}
}
