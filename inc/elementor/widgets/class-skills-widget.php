<?php
/**
 * Custom Elementor widget: Tech Stack & Capabilities Grid.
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
 * Displays grouped developer capabilities and technology badges.
 *
 * @since 1.0.0
 */
final class Skills_Widget extends Widget_Base {

	/**
	 * Get widget unique name.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public function get_name(): string {
		return 'firman_skills';
	}

	/**
	 * Get widget display title.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public function get_title(): string {
		return esc_html__( 'Firman — Tech Stack & Skills', 'firman-dev' );
	}

	/**
	 * Get widget icon class.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public function get_icon(): string {
		return 'eicon-code-bold';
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
			'section_skills_content',
			[
				'label' => esc_html__( 'Tech Stack Content', 'firman-dev' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'section_id',
			[
				'label'   => esc_html__( 'Section Anchor ID', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'skills',
			]
		);

		$this->add_control(
			'kicker',
			[
				'label'   => esc_html__( 'Section Kicker', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '02 // TECH STACK',
			]
		);

		$this->add_control(
			'heading',
			[
				'label'       => esc_html__( 'Section Heading', 'firman-dev' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Tools & technologies I work with every day.',
				'label_block' => true,
			]
		);

		$this->add_control(
			'subtitle',
			[
				'label'       => esc_html__( 'Section Subtitle', 'firman-dev' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'default'     => 'A battle-tested toolkit for building modular WordPress platforms, custom Elementor experiences, and modern web applications.',
				'label_block' => true,
			]
		);

		$group_repeater = new Repeater();
		$group_repeater->add_control(
			'badge_code',
			[
				'label'   => esc_html__( 'Short Code Icon', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'FE',
			]
		);
		$group_repeater->add_control(
			'title',
			[
				'label'   => esc_html__( 'Category Title', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Frontend Engineering',
			]
		);
		$group_repeater->add_control(
			'description',
			[
				'label'   => esc_html__( 'Category Description', 'firman-dev' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => 'Responsive interfaces, design systems, and smooth micro-interactions.',
			]
		);
		$group_repeater->add_control(
			'skills_csv',
			[
				'label'       => esc_html__( 'Skills (comma separated)', 'firman-dev' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'default'     => 'HTML5, Modern CSS, TypeScript, React, Next.js, Tailwind CSS',
				'label_block' => true,
			]
		);

		$this->add_control(
			'skill_groups',
			[
				'label'       => esc_html__( 'Skill Categories', 'firman-dev' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $group_repeater->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => [
					[
						'badge_code'  => 'UI',
						'title'       => 'Frontend Engineering',
						'description' => 'Accessible, mobile-first interfaces built with clean semantic markup and fluid modern CSS.',
						'skills_csv'  => 'HTML5, CSS Grid & Flexbox, TypeScript, React, Next.js, Tailwind CSS, WCAG AA',
					],
					[
						'badge_code'  => 'WP',
						'title'       => 'WordPress & Backend',
						'description' => 'Custom themes, Elementor widgets, modular OOP plugins, and secure REST API integrations.',
						'skills_csv'  => 'PHP 8.x, WordPress Core, Elementor API, Custom Post Types, WP REST API, Node.js, MySQL',
					],
					[
						'badge_code'  => 'DX',
						'title'       => 'Performance & DevOps',
						'description' => 'Automated workflows, local container setups, technical SEO, and Core Web Vitals tuning.',
						'skills_csv'  => 'Docker & DDEV, Git & GitHub Actions, WP-CLI, Technical SEO, Caching, Lighthouse CWV',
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
		$section_id = sanitize_html_class( (string) ( $settings['section_id'] ?? 'skills' ) );
		?>
		<section <?php echo '' !== $section_id ? 'id="' . esc_attr( $section_id ) . '"' : ''; ?> class="firman-section firman-skills">
			<div class="firman-container">
				<header class="firman-section-header">
					<?php if ( ! empty( $settings['kicker'] ) ) : ?>
						<span class="firman-kicker"><?php echo esc_html( $settings['kicker'] ); ?></span>
					<?php endif; ?>
					<?php if ( ! empty( $settings['heading'] ) ) : ?>
						<h2 class="firman-section-title"><?php echo esc_html( $settings['heading'] ); ?></h2>
					<?php endif; ?>
					<?php if ( ! empty( $settings['subtitle'] ) ) : ?>
						<p class="firman-section-subtitle"><?php echo esc_html( $settings['subtitle'] ); ?></p>
					<?php endif; ?>
				</header>

				<?php if ( ! empty( $settings['skill_groups'] ) && is_array( $settings['skill_groups'] ) ) : ?>
					<div class="firman-skills-grid">
						<?php foreach ( $settings['skill_groups'] as $group ) : ?>
							<?php
							$tags = array_filter( array_map( 'trim', explode( ',', (string) ( $group['skills_csv'] ?? '' ) ) ) );
							?>
							<article class="firman-skill-card">
								<div class="firman-skill-card-head">
									<?php if ( ! empty( $group['badge_code'] ) ) : ?>
										<span class="firman-skill-badge" aria-hidden="true"><?php echo esc_html( $group['badge_code'] ); ?></span>
									<?php endif; ?>
									<h3 class="firman-skill-title"><?php echo esc_html( (string) ( $group['title'] ?? '' ) ); ?></h3>
								</div>

								<?php if ( ! empty( $group['description'] ) ) : ?>
									<p class="firman-skill-desc"><?php echo esc_html( $group['description'] ); ?></p>
								<?php endif; ?>

								<?php if ( ! empty( $tags ) ) : ?>
									<ul class="firman-tag-list">
										<?php foreach ( $tags as $tag ) : ?>
											<li class="firman-tag"><?php echo esc_html( $tag ); ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</article>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
