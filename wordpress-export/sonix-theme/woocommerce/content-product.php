<?php
/**
 * SONIX WooCommerce Product Card Loop Template
 *
 * @package SONIX_Theme
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

sonix_render_creative_product_card( $product );
