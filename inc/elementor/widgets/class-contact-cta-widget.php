<?php
/**
 * Custom Elementor widget: Contact Call-to-Action Panel.
 *
 * @package FirmanDev
 * @since   1.0.0
 */

namespace FirmanDev\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use FirmanDev\Elementor\Integration;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the closing collaboration CTA block with direct email and social links.
 *
 * @since 1.0.0
 */
final class Contact_Cta_Widget extends Widget_Base {

	/**
	 * Get widget unique name.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public function get_name(): string {
		return 'firman_contact_cta';
	}

	/**
	 * Get widget display title.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public function get_title(): string {
		return esc_html__( 'Firman — Contact CTA', 'firman-dev' );
	}

	/**
	 * Get widget icon class.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public function get_icon(): string {
		return 'eicon-mail';
	}

	/**
	 * Get widget categories.
	 *
	 * @since 1.0.0
	 *
	 * @return array<int, string>
	 */
	public function get_categories(): array {
		return [ Integration::CATEGORY_SLUG ];
	}

	/**
	 * Get style dependencies.
	 *
	 * @since 1.0.0
	 *
	 * @return array<int, string>
	 */
	public function get_style_depends(): array {
		return [ 'firman-dev-tokens', 'firman-dev-widgets' ];
	}

	/**
	 * Register widget controls.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	protected function register_controls(): void {
		$this->start_controls_section(
			'section_contact_content',
			[
				'label' => esc_html__( 'Contact CTA Content', 'firman-dev' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'section_id',
			[
				'label'   => esc_html__( 'Section Anchor ID', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'contact',
			]
		);

		$this->add_control(
			'kicker',
			[
				'label'   => esc_html__( 'Kicker', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '05 // LET\'S WORK TOGETHER',
			]
		);

		$this->add_control(
			'heading',
			[
				'label'       => esc_html__( 'Headline', 'firman-dev' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Have a project in mind? Let’s build something remarkable.',
				'label_block' => true,
			]
		);

		$this->add_control(
			'description',
			[
				'label'       => esc_html__( 'Description', 'firman-dev' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'default'     => 'Whether you need a custom WordPress & Elementor website, a performance rescue, or a dedicated frontend/full-stack engineer, I usually reply within 24 hours.',
				'label_block' => true,
			]
		);

		$this->add_control(
			'email',
			[
				'label'   => esc_html__( 'Direct Email Address', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'hello@firman.dev',
			]
		);

		$this->add_control(
			'primary_button_label',
			[
				'label'   => esc_html__( 'Primary Button Label', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Send an Email',
			]
		);

		$this->add_control(
			'linkedin_url',
			[
				'label'   => esc_html__( 'LinkedIn URL', 'firman-dev' ),
				'type'    => Controls_Manager::URL,
				'default' => [
					'url'         => 'https://linkedin.com/in/firman-dev',
					'is_external' => true,
				],
			]
		);

		$this->add_control(
			'github_url',
			[
				'label'   => esc_html__( 'GitHub URL', 'firman-dev' ),
				'type'    => Controls_Manager::URL,
				'default' => [
					'url'         => 'https://github.com/firman-dev',
					'is_external' => true,
				],
			]
		);

		$this->add_control(
			'availability_note',
			[
				'label'   => esc_html__( 'Availability Note', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Based in Indonesia (UTC+7) · Collaborating worldwide',
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Render widget output.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	protected function render(): void {
		$settings   = $this->get_settings_for_display();
		$section_id = sanitize_html_class( (string) ( $settings['section_id'] ?? 'contact' ) );
		$email      = sanitize_email( (string) ( $settings['email'] ?? 'hello@firman.dev' ) );
		$linkedin   = $settings['linkedin_url']['url'] ?? '';
		$github     = $settings['github_url']['url'] ?? '';
		?>
		<section <?php echo '' !== $section_id ? 'id="' . esc_attr( $section_id ) . '"' : ''; ?> class="firman-section firman-contact">
			<div class="firman-container">
				<div class="firman-contact-panel">
					<div class="firman-contact-glow" aria-hidden="true"></div>
					<div class="firman-contact-inner">
						<?php if ( ! empty( $settings['kicker'] ) ) : ?>
							<span class="firman-kicker"><?php echo esc_html( $settings['kicker'] ); ?></span>
						<?php endif; ?>

						<?php if ( ! empty( $settings['heading'] ) ) : ?>
							<h2 class="firman-contact-title"><?php echo esc_html( $settings['heading'] ); ?></h2>
						<?php endif; ?>

						<?php if ( ! empty( $settings['description'] ) ) : ?>
							<p class="firman-contact-desc"><?php echo esc_html( $settings['description'] ); ?></p>
						<?php endif; ?>

						<div class="firman-contact-actions">
							<?php if ( '' !== $email ) : ?>
								<a class="firman-btn firman-btn--primary" href="<?php echo esc_url( 'mailto:' . $email ); ?>">
									<span><?php echo esc_html( (string) ( $settings['primary_button_label'] ?? 'Send an Email' ) ); ?></span>
									<span class="firman-btn-sub" aria-hidden="true">· <?php echo esc_html( $email ); ?></span>
								</a>
							<?php endif; ?>

							<?php if ( '' !== $linkedin ) : ?>
								<a class="firman-btn firman-btn--ghost" href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer">
									<?php esc_html_e( 'Connect on LinkedIn', 'firman-dev' ); ?>
								</a>
							<?php endif; ?>

							<?php if ( '' !== $github ) : ?>
								<a class="firman-btn firman-btn--ghost" href="<?php echo esc_url( $github ); ?>" target="_blank" rel="noopener noreferrer">
									<?php esc_html_e( 'Explore GitHub', 'firman-dev' ); ?>
								</a>
							<?php endif; ?>
						</div>

						<?php if ( ! empty( $settings['availability_note'] ) ) : ?>
							<p class="firman-contact-note">
								<span class="firman-status-dot" aria-hidden="true"></span>
								<span><?php echo esc_html( $settings['availability_note'] ); ?></span>
							</p>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}
