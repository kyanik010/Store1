<?php
/**
 * WooCommerce Fallback Wrapper Template
 *
 * @package SONIX_Theme
 */

get_header();
?>
<div class="container" style="padding-top:24px; padding-bottom:48px;">
	<?php
	if ( function_exists( 'woocommerce_content' ) ) {
		woocommerce_content();
	}
	?>
</div>
<?php
get_footer();
