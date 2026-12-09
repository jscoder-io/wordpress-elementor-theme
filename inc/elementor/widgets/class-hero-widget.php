<?php
/**
 * Custom Elementor widget: Hero Profile Section with Interactive Code Card.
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
 * Renders the developer hero banner with status pill, CTAs, and IDE profile card.
 *
 * @since 1.0.0
 */
final class Hero_Widget extends Widget_Base {

	/**
	 * Get widget unique name.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public function get_name(): string {
		return 'firman_hero';
	}

	/**
	 * Get widget display title.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public function get_title(): string {
		return esc_html__( 'Firman — Hero Profile', 'firman-dev' );
	}

	/**
	 * Get widget icon class.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public function get_icon(): string {
		return 'eicon-banner';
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
	 * Register Elementor widget controls.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	protected function register_controls(): void {
		$this->start_controls_section(
			'section_hero_content',
			[
				'label' => esc_html__( 'Hero Content', 'firman-dev' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'section_id',
			[
				'label'   => esc_html__( 'Section Anchor ID', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'hero',
			]
		);

		$this->add_control(
			'status_badge',
			[
				'label'       => esc_html__( 'Availability Status', 'firman-dev' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Available for freelance & full-time roles',
				'label_block' => true,
			]
		);

		$this->add_control(
			'greeting',
			[
				'label'   => esc_html__( 'Greeting / Kicker', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => "Hi, I'm Firman",
			]
		);

		$this->add_control(
			'headline',
			[
				'label'       => esc_html__( 'Main Headline', 'firman-dev' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'default'     => 'Web Developer engineering fast, resilient digital products.',
				'label_block' => true,
			]
		);

		$this->add_control(
			'subheadline',
			[
				'label'       => esc_html__( 'Subheadline', 'firman-dev' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'default'     => 'I design and build high-performing WordPress architectures, custom Elementor systems, and modern JavaScript web applications with clean code and measurable Core Web Vitals.',
				'label_block' => true,
			]
		);

		$this->add_control(
			'primary_cta_text',
			[
				'label'   => esc_html__( 'Primary CTA Text', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'View Selected Work',
			]
		);

		$this->add_control(
			'primary_cta_url',
			[
				'label'   => esc_html__( 'Primary CTA Link', 'firman-dev' ),
				'type'    => Controls_Manager::URL,
				'default' => [
					'url' => '#projects',
				],
			]
		);

		$this->add_control(
			'secondary_cta_text',
			[
				'label'   => esc_html__( 'Secondary CTA Text', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Get in Touch',
			]
		);

		$this->add_control(
			'secondary_cta_url',
			[
				'label'   => esc_html__( 'Secondary CTA Link', 'firman-dev' ),
				'type'    => Controls_Manager::URL,
				'default' => [
					'url' => '#contact',
				],
			]
		);

		$social_repeater = new Repeater();
		$social_repeater->add_control(
			'label',
			[
				'label'   => esc_html__( 'Label', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'GitHub',
			]
		);
		$social_repeater->add_control(
			'url',
			[
				'label'   => esc_html__( 'URL', 'firman-dev' ),
				'type'    => Controls_Manager::URL,
				'default' => [
					'url'         => 'https://github.com/firman-dev',
					'is_external' => true,
				],
			]
		);

		$this->add_control(
			'social_links',
			[
				'label'       => esc_html__( 'Social Links', 'firman-dev' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $social_repeater->get_controls(),
				'title_field' => '{{{ label }}}',
				'default'     => [
					[
						'label' => 'GitHub',
						'url'   => [
							'url'         => 'https://github.com/firman-dev',
							'is_external' => true,
						],
					],
					[
						'label' => 'LinkedIn',
						'url'   => [
							'url'         => 'https://linkedin.com/in/firman-dev',
							'is_external' => true,
						],
					],
					[
						'label' => 'hello@firman.dev',
						'url'   => [
							'url' => 'mailto:hello@firman.dev',
						],
					],
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_code_card',
			[
				'label' => esc_html__( 'Developer Code Card', 'firman-dev' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'card_filename',
			[
				'label'   => esc_html__( 'Tab Filename', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'firman.profile.ts',
			]
		);

		$this->add_control(
			'card_role',
			[
				'label'   => esc_html__( 'Role Value', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Full-Stack Web Developer',
			]
		);

		$this->add_control(
			'card_location',
			[
				'label'   => esc_html__( 'Location Value', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Indonesia (Remote Worldwide)',
			]
		);

		$this->add_control(
			'card_stack',
			[
				'label'       => esc_html__( 'Core Stack (comma separated)', 'firman-dev' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'WordPress, Elementor, TypeScript, React, PHP 8',
				'label_block' => true,
			]
		);

		$this->add_control(
			'card_focus',
			[
				'label'       => esc_html__( 'Engineering Focus', 'firman-dev' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Clean Architecture & 95+ CWV',
				'label_block' => true,
			]
		);

		$this->add_control(
			'card_footer_note',
			[
				'label'   => esc_html__( 'Terminal Status Line', 'firman-dev' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'build: passing · cwv: green · open to new projects',
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Render widget output on the frontend and in Elementor preview.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	protected function render(): void {
		$settings   = $this->get_settings_for_display();
		$section_id = sanitize_html_class( (string) ( $settings['section_id'] ?? 'hero' ) );
		$stack_raw  = (string) ( $settings['card_stack'] ?? '' );
		$stack_list = array_filter( array_map( 'trim', explode( ',', $stack_raw ) ) );
		?>
		<section <?php echo '' !== $section_id ? 'id="' . esc_attr( $section_id ) . '"' : ''; ?> class="firman-section firman-hero">
			<div class="firman-hero-glow" aria-hidden="true"></div>
			<div class="firman-container firman-hero-grid">
				<div class="firman-hero-copy">
					<?php if ( ! empty( $settings['status_badge'] ) ) : ?>
						<div class="firman-status-pill">
							<span class="firman-status-dot" aria-hidden="true"></span>
							<span><?php echo esc_html( $settings['status_badge'] ); ?></span>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $settings['greeting'] ) ) : ?>
						<p class="firman-hero-greeting"><?php echo esc_html( $settings['greeting'] ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $settings['headline'] ) ) : ?>
						<h1 class="firman-hero-title"><?php echo esc_html( $settings['headline'] ); ?></h1>
					<?php endif; ?>

					<?php if ( ! empty( $settings['subheadline'] ) ) : ?>
						<p class="firman-hero-subtitle"><?php echo esc_html( $settings['subheadline'] ); ?></p>
					<?php endif; ?>

					<div class="firman-hero-actions">
						<?php if ( ! empty( $settings['primary_cta_text'] ) && ! empty( $settings['primary_cta_url']['url'] ) ) : ?>
							<?php
							$p_external = ! empty( $settings['primary_cta_url']['is_external'] );
							?>
							<a
								class="firman-btn firman-btn--primary"
								href="<?php echo esc_url( $settings['primary_cta_url']['url'] ); ?>"
								<?php echo $p_external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
							>
								<span><?php echo esc_html( $settings['primary_cta_text'] ); ?></span>
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<path d="M5 12h14"></path>
									<path d="m12 5 7 7-7 7"></path>
								</svg>
							</a>
						<?php endif; ?>

						<?php if ( ! empty( $settings['secondary_cta_text'] ) && ! empty( $settings['secondary_cta_url']['url'] ) ) : ?>
							<?php
							$s_external = ! empty( $settings['secondary_cta_url']['is_external'] );
							?>
							<a
								class="firman-btn firman-btn--ghost"
								href="<?php echo esc_url( $settings['secondary_cta_url']['url'] ); ?>"
								<?php echo $s_external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
							>
								<?php echo esc_html( $settings['secondary_cta_text'] ); ?>
							</a>
						<?php endif; ?>
					</div>

					<?php if ( ! empty( $settings['social_links'] ) && is_array( $settings['social_links'] ) ) : ?>
						<ul class="firman-hero-socials" aria-label="<?php esc_attr_e( 'Social profiles', 'firman-dev' ); ?>">
							<?php foreach ( $settings['social_links'] as $social ) : ?>
								<?php
								$url   = $social['url']['url'] ?? '';
								$label = $social['label'] ?? '';
								if ( '' === $url || '' === $label ) {
									continue;
								}
								$is_ext = ! empty( $social['url']['is_external'] );
								?>
								<li>
									<a
										href="<?php echo esc_url( $url ); ?>"
										<?php echo $is_ext ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
									>
										<?php echo esc_html( $label ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>

				<div class="firman-hero-visual">
					<div class="firman-code-card" role="region" aria-label="<?php esc_attr_e( 'Developer profile summary', 'firman-dev' ); ?>">
						<div class="firman-code-header">
							<div class="firman-code-dots" aria-hidden="true">
								<span class="dot dot--red"></span>
								<span class="dot dot--amber"></span>
								<span class="dot dot--green"></span>
							</div>
							<span class="firman-code-filename"><?php echo esc_html( (string) ( $settings['card_filename'] ?? 'firman.profile.ts' ) ); ?></span>
							<span class="firman-code-lang">TS</span>
						</div>

						<pre class="firman-code-body"><code><span class="tok-kw">export const</span> <span class="tok-var">developer</span> <span class="tok-op">=</span> <span class="tok-punc">{</span>
  <span class="tok-key">name</span><span class="tok-punc">:</span> <span class="tok-str">"Firman"</span><span class="tok-punc">,</span>
  <span class="tok-key">role</span><span class="tok-punc">:</span> <span class="tok-str">"<?php echo esc_html( (string) ( $settings['card_role'] ?? '' ) ); ?>"</span><span class="tok-punc">,</span>
  <span class="tok-key">location</span><span class="tok-punc">:</span> <span class="tok-str">"<?php echo esc_html( (string) ( $settings['card_location'] ?? '' ) ); ?>"</span><span class="tok-punc">,</span>
  <span class="tok-key">stack</span><span class="tok-punc">:</span> <span class="tok-punc">[</span>
<?php foreach ( $stack_list as $index => $item ) : ?>
    <span class="tok-str">"<?php echo esc_html( $item ); ?>"</span><?php echo $index < count( $stack_list ) - 1 ? '<span class="tok-punc">,</span>' : ''; ?>

<?php endforeach; ?>
  <span class="tok-punc">],</span>
  <span class="tok-key">focus</span><span class="tok-punc">:</span> <span class="tok-str">"<?php echo esc_html( (string) ( $settings['card_focus'] ?? '' ) ); ?>"</span><span class="tok-punc">,</span>
  <span class="tok-key">hireable</span><span class="tok-punc">:</span> <span class="tok-bool">true</span>
<span class="tok-punc">};</span></code></pre>

						<?php if ( ! empty( $settings['card_footer_note'] ) ) : ?>
							<div class="firman-code-footer">
								<span class="firman-terminal-prompt" aria-hidden="true">$</span>
								<span><?php echo esc_html( $settings['card_footer_note'] ); ?></span>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}
