<?php
/**
 * Custom Elementor widget: About & Key Metrics Section.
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
 * Renders the About Firman narrative alongside editable key performance metrics.
 *
 * @since 1.0.0
 */
final class About_Stats_Widget extends Widget_Base {

	/**
	 * Get widget unique name.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public function get_name(): string {
		return 'firman_about_stats';
	}

	/**
	 * Get widget display title.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public function get_title(): string {
		return esc_html__( 'Firman — About & Metrics', 'firman-dev' );
	}

	/**
	 * Get widget icon class.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public function get_icon(): string {
		return 'eicon-info-box';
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
			'section_about_content',
			[
				'label' => esc_html__( 'About Content', 'firman-dev' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'section_id',
			[
				'label'   => esc_html__( 'Section Anchor ID', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'about',
			]
		);

		$this->add_control(
			'kicker',
			[
				'label'   => esc_html__( 'Section Kicker', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '01 // ABOUT ME',
			]
		);

		$this->add_control(
			'heading',
			[
				'label'       => esc_html__( 'Section Heading', 'firman-dev' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Bridging thoughtful design with maintainable web engineering.',
				'label_block' => true,
			]
		);

		$this->add_control(
			'bio_primary',
			[
				'label'       => esc_html__( 'Primary Bio Paragraph', 'firman-dev' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 4,
				'default'     => 'I am Firman, a Web Developer passionate about turning complex business goals into fast, accessible, and easy-to-manage websites. From custom WordPress themes and Elementor widgets to modern React frontends, I focus on clarity in both user experience and underlying architecture.',
				'label_block' => true,
			]
		);

		$this->add_control(
			'bio_secondary',
			[
				'label'       => esc_html__( 'Secondary Bio Paragraph', 'firman-dev' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'default'     => 'Every project is built with security hardening, semantic HTML, WCAG AA accessibility, and Core Web Vitals optimization baked in from day one—so teams can ship faster without accumulating technical debt.',
				'label_block' => true,
			]
		);

		$stat_repeater = new Repeater();
		$stat_repeater->add_control(
			'value',
			[
				'label'   => esc_html__( 'Metric Value', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '5+',
			]
		);
		$stat_repeater->add_control(
			'label',
			[
				'label'   => esc_html__( 'Metric Label', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Years Building for the Web',
			]
		);
		$stat_repeater->add_control(
			'detail',
			[
				'label'   => esc_html__( 'Short Detail', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Production sites & web apps',
			]
		);

		$this->add_control(
			'stats',
			[
				'label'       => esc_html__( 'Key Metrics', 'firman-dev' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $stat_repeater->get_controls(),
				'title_field' => '{{{ value }}} — {{{ label }}}',
				'default'     => [
					[
						'value'  => '5+',
						'label'  => 'Years Experience',
						'detail' => 'Full-stack & WordPress engineering',
					],
					[
						'value'  => '40+',
						'label'  => 'Projects Shipped',
						'detail' => 'Company sites, SaaS & custom themes',
					],
					[
						'value'  => '95+',
						'label'  => 'Lighthouse Target',
						'detail' => 'Speed, SEO & accessibility focused',
					],
					[
						'value'  => '100%',
						'label'  => 'Editable Workflows',
						'detail' => 'Clean Elementor & Gutenberg handoff',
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
		$section_id = sanitize_html_class( (string) ( $settings['section_id'] ?? 'about' ) );
		?>
		<section <?php echo '' !== $section_id ? 'id="' . esc_attr( $section_id ) . '"' : ''; ?> class="firman-section firman-about">
			<div class="firman-container firman-about-grid">
				<div class="firman-about-narrative">
					<?php if ( ! empty( $settings['kicker'] ) ) : ?>
						<span class="firman-kicker"><?php echo esc_html( $settings['kicker'] ); ?></span>
					<?php endif; ?>

					<?php if ( ! empty( $settings['heading'] ) ) : ?>
						<h2 class="firman-section-title"><?php echo esc_html( $settings['heading'] ); ?></h2>
					<?php endif; ?>

					<?php if ( ! empty( $settings['bio_primary'] ) ) : ?>
						<p class="firman-body-text"><?php echo esc_html( $settings['bio_primary'] ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $settings['bio_secondary'] ) ) : ?>
						<p class="firman-body-text firman-body-text--muted"><?php echo esc_html( $settings['bio_secondary'] ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $settings['stats'] ) && is_array( $settings['stats'] ) ) : ?>
					<div class="firman-stats-grid">
						<?php foreach ( $settings['stats'] as $stat ) : ?>
							<div class="firman-stat-card">
								<span class="firman-stat-value"><?php echo esc_html( (string) ( $stat['value'] ?? '' ) ); ?></span>
								<h3 class="firman-stat-label"><?php echo esc_html( (string) ( $stat['label'] ?? '' ) ); ?></h3>
								<?php if ( ! empty( $stat['detail'] ) ) : ?>
									<p class="firman-stat-detail"><?php echo esc_html( $stat['detail'] ); ?></p>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
