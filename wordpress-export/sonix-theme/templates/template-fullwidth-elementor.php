<?php
/**
 * Template Name: SONIX Full Width Elementor
 * Template Post Type: page
 *
 * @package SONIX_Theme
 */

get_header();

while ( have_posts() ) :
	the_post();
	the_content();
endwhile;

get_footer();
