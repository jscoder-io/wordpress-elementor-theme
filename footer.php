<?php
/**
 * Site footer template.
 *
 * @package FirmanDev
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$footer_bio   = (string) get_theme_mod(
	'firman_dev_footer_bio',
	'Web Developer building fast, accessible WordPress experiences and modern full-stack web applications.'
);
$github_url   = (string) get_theme_mod( 'firman_dev_github_url', 'https://github.com/firman-dev' );
$linkedin_url = (string) get_theme_mod( 'firman_dev_linkedin_url', 'https://linkedin.com/in/firman-dev' );
$contact_mail = (string) get_theme_mod( 'firman_dev_contact_email', 'hello@firman.dev' );
$base_prefix  = is_front_page() ? '' : trailingslashit( home_url( '/' ) );
?>
</main>

<footer class="firman-site-footer" id="site-footer">
	<div class="firman-container">
		<div class="firman-footer-grid">
			<div class="firman-footer-brand">
				<a class="firman-brand-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="firman-brand-mark" aria-hidden="true">&gt;_</span>
					<span class="firman-brand-name">Firman<span class="firman-brand-accent">.dev</span></span>
				</a>
				<?php if ( '' !== $footer_bio ) : ?>
					<p class="firman-footer-bio"><?php echo esc_html( $footer_bio ); ?></p>
				<?php endif; ?>
			</div>

			<div class="firman-footer-nav">
				<h2 class="firman-footer-heading"><?php esc_html_e( 'Navigation', 'firman-dev' ); ?></h2>
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu(
						[
							'theme_location' => 'footer',
							'menu_class'     => 'firman-footer-links',
							'container'      => false,
							'depth'          => 1,
							'fallback_cb'    => false,
						]
					);
				} else {
					?>
					<ul class="firman-footer-links">
						<li><a href="<?php echo esc_url( $base_prefix . '#about' ); ?>"><?php esc_html_e( 'About', 'firman-dev' ); ?></a></li>
						<li><a href="<?php echo esc_url( $base_prefix . '#skills' ); ?>"><?php esc_html_e( 'Skills', 'firman-dev' ); ?></a></li>
						<li><a href="<?php echo esc_url( $base_prefix . '#projects' ); ?>"><?php esc_html_e( 'Projects', 'firman-dev' ); ?></a></li>
						<li><a href="<?php echo esc_url( $base_prefix . '#experience' ); ?>"><?php esc_html_e( 'Experience', 'firman-dev' ); ?></a></li>
						<li><a href="<?php echo esc_url( $base_prefix . '#contact' ); ?>"><?php esc_html_e( 'Contact', 'firman-dev' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</div>

			<div class="firman-footer-connect">
				<h2 class="firman-footer-heading"><?php esc_html_e( 'Connect', 'firman-dev' ); ?></h2>
				<ul class="firman-footer-socials">
					<?php if ( '' !== $github_url ) : ?>
						<li>
							<a href="<?php echo esc_url( $github_url ); ?>" target="_blank" rel="noopener noreferrer">
								<?php esc_html_e( 'GitHub', 'firman-dev' ); ?>
							</a>
						</li>
					<?php endif; ?>
					<?php if ( '' !== $linkedin_url ) : ?>
						<li>
							<a href="<?php echo esc_url( $linkedin_url ); ?>" target="_blank" rel="noopener noreferrer">
								<?php esc_html_e( 'LinkedIn', 'firman-dev' ); ?>
							</a>
						</li>
					<?php endif; ?>
					<?php if ( '' !== $contact_mail ) : ?>
						<li>
							<a href="<?php echo esc_url( 'mailto:' . sanitize_email( $contact_mail ) ); ?>">
								<?php echo esc_html( $contact_mail ); ?>
							</a>
						</li>
					<?php endif; ?>
				</ul>
			</div>
		</div>

		<div class="firman-footer-bottom">
			<p class="firman-copyright">
				<?php
				printf(
					/* translators: %1$s: current year, %2$s: site name. */
					esc_html__( '© %1$s %2$s. Crafted with WordPress & Elementor.', 'firman-dev' ),
					esc_html( wp_date( 'Y' ) ),
					esc_html( get_bloginfo( 'name' ) ?: 'Firman' )
				);
				?>
			</p>
			<a class="firman-back-top" href="#site-header">
				<?php esc_html_e( 'Back to top', 'firman-dev' ); ?>
				<span aria-hidden="true">↑</span>
			</a>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
