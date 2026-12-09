<?php
/**
 * Single post template.
 *
 * @package FirmanDev
 * @since   1.0.0
 */

use FirmanDev\Theme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	if ( Theme::is_elementor_page( get_the_ID() ) ) :
		?>
		<div class="firman-elementor-canvas-wrap">
			<?php the_content(); ?>
		</div>
		<?php
	else :
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'firman-standard-page' ); ?>>
			<div class="firman-container firman-prose">
				<header class="firman-page-header">
					<p class="firman-post-meta">
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
							<?php echo esc_html( get_the_date() ); ?>
						</time>
					</p>
					<h1 class="firman-page-title"><?php the_title(); ?></h1>
				</header>
				<div class="firman-page-content">
					<?php the_content(); ?>
				</div>
			</div>
		</article>
		<?php
	endif;
endwhile;

get_footer();
