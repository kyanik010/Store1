<?php
/**
 * Standard WordPress Page & Elementor / WooCommerce Page Template
 *
 * @package SONIX_Theme
 */

get_header();

while ( have_posts() ) :
	the_post();
	$is_elementor = get_post_meta( get_the_ID(), '_elementor_edit_mode', true ) === 'builder';
	if ( $is_elementor ) :
		the_content();
	else :
		?>
		<div class="container" style="padding-top: 24px; padding-bottom: 48px;">
			<?php the_content(); ?>
		</div>
		<?php
	endif;
endwhile;

get_footer();
