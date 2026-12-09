<?php
/**
 * 404 Not Found template.
 *
 * @package FirmanDev
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="firman-not-found">
	<div class="firman-container firman-empty-state">
		<span class="firman-kicker">404 // NOT FOUND</span>
		<h1 class="firman-page-title"><?php esc_html_e( 'This route does not exist.', 'firman-dev' ); ?></h1>
		<p class="firman-empty-desc">
			<?php esc_html_e( 'The page you requested may have been moved or removed. Let’s get you back to the homepage.', 'firman-dev' ); ?>
		</p>
		<a class="firman-btn firman-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php esc_html_e( 'Return Home', 'firman-dev' ); ?>
		</a>
	</div>
</section>

<?php
get_footer();
