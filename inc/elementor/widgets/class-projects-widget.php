<?php
/**
 * Custom Elementor widget: Featured Projects Showcase.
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
 * Displays featured portfolio projects with stack tags and demo/repository links.
 *
 * @since 1.0.0
 */
final class Projects_Widget extends Widget_Base {

	/**
	 * Get widget unique name.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public function get_name(): string {
		return 'firman_projects';
	}

	/**
	 * Get widget display title.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public function get_title(): string {
		return esc_html__( 'Firman — Featured Projects', 'firman-dev' );
	}

	/**
	 * Get widget icon class.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public function get_icon(): string {
		return 'eicon-gallery-grid';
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
			'section_projects_content',
			[
				'label' => esc_html__( 'Projects Content', 'firman-dev' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'section_id',
			[
				'label'   => esc_html__( 'Section Anchor ID', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'projects',
			]
		);

		$this->add_control(
			'kicker',
			[
				'label'   => esc_html__( 'Section Kicker', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '03 // SELECTED WORK',
			]
		);

		$this->add_control(
			'heading',
			[
				'label'       => esc_html__( 'Section Heading', 'firman-dev' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Featured projects built for speed and scale.',
				'label_block' => true,
			]
		);

		$this->add_control(
			'subtitle',
			[
				'label'       => esc_html__( 'Section Subtitle', 'firman-dev' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'default'     => 'A snapshot of recent WordPress platforms, SaaS dashboards, and bespoke web applications engineered from concept to launch.',
				'label_block' => true,
			]
		);

		$project_repeater = new Repeater();
		$project_repeater->add_control(
			'category',
			[
				'label'   => esc_html__( 'Category', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'WordPress & Elementor',
			]
		);
		$project_repeater->add_control(
			'year',
			[
				'label'   => esc_html__( 'Year', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '2026',
			]
		);
		$project_repeater->add_control(
			'title',
			[
				'label'       => esc_html__( 'Project Title', 'firman-dev' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'NovaCloud SaaS Marketing Platform',
				'label_block' => true,
			]
		);
		$project_repeater->add_control(
			'summary',
			[
				'label'       => esc_html__( 'Project Summary', 'firman-dev' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'default'     => 'Custom modular WordPress theme and Elementor widget suite delivering a 98 Mobile Lighthouse score and 38% faster editorial publishing.',
				'label_block' => true,
			]
		);
		$project_repeater->add_control(
			'preview_image',
			[
				'label' => esc_html__( 'Preview Image (Optional)', 'firman-dev' ),
				'type'  => Controls_Manager::MEDIA,
			]
		);
		$project_repeater->add_control(
			'preview_code',
			[
				'label'   => esc_html__( 'Fallback Preview Snippet', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'novacloud.app // CWV 98',
			]
		);
		$project_repeater->add_control(
			'tags_csv',
			[
				'label'       => esc_html__( 'Tech Stack Tags (comma separated)', 'firman-dev' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'WordPress, Elementor, PHP 8, Vanilla JS',
				'label_block' => true,
			]
		);
		$project_repeater->add_control(
			'demo_url',
			[
				'label'   => esc_html__( 'Live Demo URL', 'firman-dev' ),
				'type'    => Controls_Manager::URL,
				'default' => [
					'url'         => '#contact',
					'is_external' => false,
				],
			]
		);
		$project_repeater->add_control(
			'repo_url',
			[
				'label'   => esc_html__( 'Source Code URL', 'firman-dev' ),
				'type'    => Controls_Manager::URL,
				'default' => [
					'url'         => 'https://github.com/firman-dev',
					'is_external' => true,
				],
			]
		);

		$this->add_control(
			'projects',
			[
				'label'       => esc_html__( 'Projects', 'firman-dev' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $project_repeater->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => [
					[
						'category'     => 'WordPress & Elementor',
						'year'         => '2026',
						'title'        => 'NovaCloud SaaS Marketing Platform',
						'summary'      => 'Engineered a bespoke WordPress theme and 12 custom Elementor widgets for a B2B cloud startup, achieving 98 Lighthouse performance and self-serve landing page launches.',
						'preview_code' => 'novacloud.io // LCP 0.9s',
						'tags_csv'     => 'WordPress, Elementor, PHP 8.3, Modern CSS',
						'demo_url'     => [ 'url' => '#contact' ],
						'repo_url'     => [
							'url'         => 'https://github.com/firman-dev',
							'is_external' => true,
						],
					],
					[
						'category'     => 'Full-Stack Web App',
						'year'         => '2025',
						'title'        => 'PulseMetrics Analytics Dashboard',
						'summary'      => 'Built a real-time client reporting workspace with TypeScript, React, and REST API caching, cutting report load latency by 64% across multi-tenant accounts.',
						'preview_code' => 'pulsemetrics.dev // API < 120ms',
						'tags_csv'     => 'TypeScript, React, Node.js, REST API',
						'demo_url'     => [ 'url' => '#contact' ],
						'repo_url'     => [
							'url'         => 'https://github.com/firman-dev',
							'is_external' => true,
						],
					],
					[
						'category'     => 'E-Commerce Architecture',
						'year'         => '2025',
						'title'        => 'Karya Studio Headless Storefront',
						'summary'      => 'Designed and developed a high-conversion WooCommerce + custom checkout flow with semantic Schema markup, accessible navigation, and zero layout shift.',
						'preview_code' => 'karyastudio.co // CLS 0.00',
						'tags_csv'     => 'WooCommerce, Custom Plugin, Technical SEO, Accessibility',
						'demo_url'     => [ 'url' => '#contact' ],
						'repo_url'     => [
							'url'         => 'https://github.com/firman-dev',
							'is_external' => true,
						],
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
		$section_id = sanitize_html_class( (string) ( $settings['section_id'] ?? 'projects' ) );
		?>
		<section <?php echo '' !== $section_id ? 'id="' . esc_attr( $section_id ) . '"' : ''; ?> class="firman-section firman-projects">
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

				<?php if ( ! empty( $settings['projects'] ) && is_array( $settings['projects'] ) ) : ?>
					<div class="firman-projects-grid">
						<?php foreach ( $settings['projects'] as $index => $project ) : ?>
							<?php
							$tags      = array_filter( array_map( 'trim', explode( ',', (string) ( $project['tags_csv'] ?? '' ) ) ) );
							$image_url = $project['preview_image']['url'] ?? '';
							$demo_url  = $project['demo_url']['url'] ?? '';
							$repo_url  = $project['repo_url']['url'] ?? '';
							$demo_ext  = ! empty( $project['demo_url']['is_external'] );
							$repo_ext  = ! empty( $project['repo_url']['is_external'] );
							?>
							<article class="firman-project-card">
								<div class="firman-project-media">
									<?php if ( '' !== $image_url ) : ?>
										<img
											src="<?php echo esc_url( $image_url ); ?>"
											alt="<?php echo esc_attr( (string) ( $project['title'] ?? '' ) ); ?>"
											loading="lazy"
											decoding="async"
										>
									<?php else : ?>
										<div class="firman-project-mock firman-project-mock--<?php echo esc_attr( (string) ( ( $index % 3 ) + 1 ) ); ?>" aria-hidden="true">
											<div class="firman-mock-bar">
												<span></span><span></span><span></span>
											</div>
											<div class="firman-mock-body">
												<span class="firman-mock-code">
													<?php echo esc_html( (string) ( $project['preview_code'] ?? 'project.build // ready' ) ); ?>
												</span>
											</div>
										</div>
									<?php endif; ?>
								</div>

								<div class="firman-project-body">
									<div class="firman-project-meta">
										<?php if ( ! empty( $project['category'] ) ) : ?>
											<span class="firman-project-category"><?php echo esc_html( $project['category'] ); ?></span>
										<?php endif; ?>
										<?php if ( ! empty( $project['year'] ) ) : ?>
											<span class="firman-project-year"><?php echo esc_html( $project['year'] ); ?></span>
										<?php endif; ?>
									</div>

									<h3 class="firman-project-title"><?php echo esc_html( (string) ( $project['title'] ?? '' ) ); ?></h3>

									<?php if ( ! empty( $project['summary'] ) ) : ?>
										<p class="firman-project-summary"><?php echo esc_html( $project['summary'] ); ?></p>
									<?php endif; ?>

									<?php if ( ! empty( $tags ) ) : ?>
										<ul class="firman-tag-list firman-tag-list--compact">
											<?php foreach ( $tags as $tag ) : ?>
												<li class="firman-tag"><?php echo esc_html( $tag ); ?></li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>

									<div class="firman-project-links">
										<?php if ( '' !== $demo_url ) : ?>
											<a
												class="firman-inline-link firman-inline-link--accent"
												href="<?php echo esc_url( $demo_url ); ?>"
												<?php echo $demo_ext ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
											>
												<?php esc_html_e( 'Case Study', 'firman-dev' ); ?>
												<span aria-hidden="true">↗</span>
											</a>
										<?php endif; ?>

										<?php if ( '' !== $repo_url ) : ?>
											<a
												class="firman-inline-link"
												href="<?php echo esc_url( $repo_url ); ?>"
												<?php echo $repo_ext ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
											>
												<?php esc_html_e( 'Source', 'firman-dev' ); ?>
											</a>
										<?php endif; ?>
									</div>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
