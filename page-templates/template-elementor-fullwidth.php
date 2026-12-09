<?php
/**
 * Template Name: Elementor Full Width
 * Template Post Type: page, post
 *
 * Full-width canvas keeping the theme header and footer for Elementor pages.
 *
 * @package FirmanDev
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="firman-elementor-canvas-wrap">
		<?php the_content(); ?>
	</div>
	<?php
endwhile;

get_footer();
