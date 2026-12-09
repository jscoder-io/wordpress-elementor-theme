<?php
/**
 * Main fallback template.
 *
 * @package FirmanDev
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="firman-archive-section">
	<div class="firman-container">
		<?php if ( have_posts() ) : ?>
			<div class="firman-post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'firman-post-card' ); ?>>
						<p class="firman-post-meta">
							<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
								<?php echo esc_html( get_the_date() ); ?>
							</time>
						</p>
						<h2 class="firman-post-card-title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>
						<div class="firman-post-excerpt">
							<?php the_excerpt(); ?>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<div class="firman-pagination">
				<?php the_posts_pagination(); ?>
			</div>
		<?php else : ?>
			<div class="firman-empty-state">
				<h1><?php esc_html_e( 'Nothing found yet', 'firman-dev' ); ?></h1>
				<p><?php esc_html_e( 'There are no published entries to display right now.', 'firman-dev' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
