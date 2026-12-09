<?php
/**
 * Custom Elementor widget: Experience Timeline & Core Services.
 *
 * @package FirmanDev
 * @since   1.0.0
 */

namespace FirmanDev\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;
use FirmanDev\Elementor\Integration;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Displays career timeline entries alongside key engineering services.
 *
 * @since 1.0.0
 */
final class Experience_Widget extends Widget_Base {

	/**
	 * Get widget unique name.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public function get_name(): string {
		return 'firman_experience';
	}

	/**
	 * Get widget display title.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public function get_title(): string {
		return esc_html__( 'Firman — Experience & Services', 'firman-dev' );
	}

	/**
	 * Get widget icon class.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public function get_icon(): string {
		return 'eicon-time-line';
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
			'section_experience_content',
			[
				'label' => esc_html__( 'Experience Content', 'firman-dev' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'section_id',
			[
				'label'   => esc_html__( 'Section Anchor ID', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'experience',
			]
		);

		$this->add_control(
			'kicker',
			[
				'label'   => esc_html__( 'Section Kicker', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '04 // EXPERIENCE & SERVICES',
			]
		);

		$this->add_control(
			'heading',
			[
				'label'       => esc_html__( 'Section Heading', 'firman-dev' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Track record & how I can help your team.',
				'label_block' => true,
			]
		);

		$exp_repeater = new Repeater();
		$exp_repeater->add_control(
			'period',
			[
				'label'   => esc_html__( 'Period', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '2023 — Present',
			]
		);
		$exp_repeater->add_control(
			'role',
			[
				'label'   => esc_html__( 'Role Title', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Senior WordPress & Full-Stack Developer',
			]
		);
		$exp_repeater->add_control(
			'company',
			[
				'label'   => esc_html__( 'Company / Context', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Independent Consultant & Technical Partner',
			]
		);
		$exp_repeater->add_control(
			'summary',
			[
				'label'       => esc_html__( 'Key Highlights', 'firman-dev' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'default'     => 'Architecting custom WordPress themes, Elementor component libraries, and modern web applications for startups and digital agencies.',
				'label_block' => true,
			]
		);

		$this->add_control(
			'timeline_items',
			[
				'label'       => esc_html__( 'Experience Timeline', 'firman-dev' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $exp_repeater->get_controls(),
				'title_field' => '{{{ period }}} — {{{ role }}}',
				'default'     => [
					[
						'period'  => '2024 — Present',
						'role'    => 'Lead WordPress & Full-Stack Developer',
						'company' => 'Independent Consultant · Remote',
						'summary' => 'Partnering with founders and agencies to deliver custom Elementor themes, modular plugins, and high-converting SaaS web properties.',
					],
					[
						'period'  => '2022 — 2024',
						'role'    => 'Web Developer (WordPress & React)',
						'company' => 'Digital Product Studio',
						'summary' => 'Led frontend architecture and WordPress modernization, reducing average page load times by 45% and standardizing CI/CD deployments.',
					],
					[
						'period'  => '2020 — 2022',
						'role'    => 'Frontend & PHP Web Developer',
						'company' => 'Creative Tech Agency',
						'summary' => 'Converted Figma design systems into responsive, WCAG-compliant websites, custom CPT dashboards, and API-driven landing pages.',
					],
				],
			]
		);

		$service_repeater = new Repeater();
		$service_repeater->add_control(
			'title',
			[
				'label'   => esc_html__( 'Service Title', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Custom WordPress & Elementor Themes',
			]
		);
		$service_repeater->add_control(
			'description',
			[
				'label'   => esc_html__( 'Service Description', 'firman-dev' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => 'Lightweight custom themes paired with tailored Elementor widgets so your team can edit pages visually without sacrificing speed.',
			]
		);

		$this->add_control(
			'services',
			[
				'label'       => esc_html__( 'Core Services', 'firman-dev' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $service_repeater->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => [
					[
						'title'       => 'Custom WordPress & Elementor Development',
						'description' => 'Pixel-faithful custom themes and Elementor widgets engineered for easy editing, clean code, and long-term stability.',
					],
					[
						'title'       => 'Modern Web Applications',
						'description' => 'Interactive dashboards, marketing sites, and API-integrated frontends crafted with TypeScript, React, and PHP 8.',
					],
					[
						'title'       => 'Performance, Security & Technical SEO',
						'description' => 'Core Web Vitals audits, database/query optimization, WordPress hardening, and structured JSON-LD implementation.',
					],
				],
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
		$section_id = sanitize_html_class( (string) ( $settings['section_id'] ?? 'experience' ) );
		?>
		<section <?php echo '' !== $section_id ? 'id="' . esc_attr( $section_id ) . '"' : ''; ?> class="firman-section firman-experience">
			<div class="firman-container">
				<header class="firman-section-header">
					<?php if ( ! empty( $settings['kicker'] ) ) : ?>
						<span class="firman-kicker"><?php echo esc_html( $settings['kicker'] ); ?></span>
					<?php endif; ?>
					<?php if ( ! empty( $settings['heading'] ) ) : ?>
						<h2 class="firman-section-title"><?php echo esc_html( $settings['heading'] ); ?></h2>
					<?php endif; ?>
				</header>

				<div class="firman-experience-layout">
					<?php if ( ! empty( $settings['timeline_items'] ) && is_array( $settings['timeline_items'] ) ) : ?>
						<div class="firman-timeline">
							<?php foreach ( $settings['timeline_items'] as $item ) : ?>
								<article class="firman-timeline-item">
									<div class="firman-timeline-marker" aria-hidden="true"></div>
									<div class="firman-timeline-card">
										<?php if ( ! empty( $item['period'] ) ) : ?>
											<span class="firman-timeline-period"><?php echo esc_html( $item['period'] ); ?></span>
										<?php endif; ?>
										<h3 class="firman-timeline-role"><?php echo esc_html( (string) ( $item['role'] ?? '' ) ); ?></h3>
										<?php if ( ! empty( $item['company'] ) ) : ?>
											<p class="firman-timeline-company"><?php echo esc_html( $item['company'] ); ?></p>
										<?php endif; ?>
										<?php if ( ! empty( $item['summary'] ) ) : ?>
											<p class="firman-timeline-summary"><?php echo esc_html( $item['summary'] ); ?></p>
										<?php endif; ?>
									</div>
								</article>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $settings['services'] ) && is_array( $settings['services'] ) ) : ?>
						<aside class="firman-services-panel" aria-label="<?php esc_attr_e( 'Core Services', 'firman-dev' ); ?>">
							<h3 class="firman-services-heading"><?php esc_html_e( 'Core Capabilities', 'firman-dev' ); ?></h3>
							<div class="firman-services-list">
								<?php foreach ( $settings['services'] as $index => $service ) : ?>
									<div class="firman-service-item">
										<span class="firman-service-num" aria-hidden="true">0<?php echo esc_html( (string) ( $index + 1 ) ); ?></span>
										<div>
											<h4 class="firman-service-title"><?php echo esc_html( (string) ( $service['title'] ?? '' ) ); ?></h4>
											<?php if ( ! empty( $service['description'] ) ) : ?>
												<p class="firman-service-desc"><?php echo esc_html( $service['description'] ); ?></p>
											<?php endif; ?>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						</aside>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
