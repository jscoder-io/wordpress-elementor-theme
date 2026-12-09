<?php
/**
 * Site header template.
 *
 * @package FirmanDev
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cta_label = (string) get_theme_mod( 'firman_dev_cta_label', "Let's Talk" );
$cta_url   = (string) get_theme_mod( 'firman_dev_cta_url', '#contact' );

if ( '' !== $cta_url && 0 === strpos( $cta_url, '#' ) && ! is_front_page() ) {
	$cta_url = home_url( '/' ) . $cta_url;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="firman-skip-link screen-reader-text" href="#main-content">
	<?php esc_html_e( 'Skip to main content', 'firman-dev' ); ?>
</a>

<header class="firman-site-header" id="site-header">
	<div class="firman-container firman-header-inner">
		<div class="firman-brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="firman-brand-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="firman-brand-mark" aria-hidden="true">&gt;_</span>
					<span class="firman-brand-name">Firman<span class="firman-brand-accent">.dev</span></span>
				</a>
			<?php endif; ?>
		</div>

		<nav class="firman-primary-nav" id="primary-navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'firman-dev' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					[
						'theme_location' => 'primary',
						'menu_class'     => 'firman-nav-list',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => false,
					]
				);
			} else {
				$base_prefix = is_front_page() ? '' : trailingslashit( home_url( '/' ) );
				$fallback    = [
					'#about'      => __( 'About', 'firman-dev' ),
					'#skills'     => __( 'Skills', 'firman-dev' ),
					'#projects'   => __( 'Projects', 'firman-dev' ),
					'#experience' => __( 'Experience', 'firman-dev' ),
					'#contact'    => __( 'Contact', 'firman-dev' ),
				];
				?>
				<ul class="firman-nav-list">
					<?php foreach ( $fallback as $anchor => $label ) : ?>
						<li class="menu-item">
							<a href="<?php echo esc_url( $base_prefix . $anchor ); ?>"><?php echo esc_html( $label ); ?></a>
						</li>
					<?php endforeach; ?>
				</ul>
				<?php
			}
			?>

			<?php if ( '' !== $cta_label && '' !== $cta_url ) : ?>
				<a class="firman-nav-cta firman-nav-cta--mobile" href="<?php echo esc_url( $cta_url ); ?>">
					<?php echo esc_html( $cta_label ); ?>
				</a>
			<?php endif; ?>
		</nav>

		<div class="firman-header-actions">
			<?php if ( '' !== $cta_label && '' !== $cta_url ) : ?>
				<a class="firman-nav-cta firman-nav-cta--desktop" href="<?php echo esc_url( $cta_url ); ?>">
					<span><?php echo esc_html( $cta_label ); ?></span>
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<path d="M5 12h14"></path>
						<path d="m12 5 7 7-7 7"></path>
					</svg>
				</a>
			<?php endif; ?>

			<button
				type="button"
				class="firman-menu-toggle"
				id="firman-menu-toggle"
				aria-controls="primary-navigation"
				aria-expanded="false"
				aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'firman-dev' ); ?>"
			>
				<span class="firman-menu-bar" aria-hidden="true"></span>
				<span class="firman-menu-bar" aria-hidden="true"></span>
				<span class="firman-menu-bar" aria-hidden="true"></span>
			</button>
		</div>
	</div>
</header>

<main id="main-content" class="firman-site-main" tabindex="-1">
