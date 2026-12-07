<?php
/**
 * Plugin Name: SONIX Core (Elementor & WooCommerce)
 * Plugin URI: https://github.com/kyanik010/Store1
 * Description: الإضافة التكميلية الرسمية لمتجر SONIX — تضيف 14 عنصر Elementor قابلة للتحرير البصري الكامل وربطها الديناميكي بمنتجات وكوبونات WooCommerce، مع أداة الاستيراد الفوري بنقرة واحدة.
 * Version: 1.0.0
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * WC requires at least: 8.0
 * Author: SONIX
 * Text Domain: sonix-core
 * Requires Plugins: elementor, woocommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SONIX_CORE_VERSION', '1.0.0' );
define( 'SONIX_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'SONIX_CORE_URL', plugin_dir_url( __FILE__ ) );

function sonix_core_asset_url( $relative_path ) {
	$clean = ltrim( (string) $relative_path, '/' );

	$child_file = trailingslashit( get_stylesheet_directory() ) . 'assets/' . $clean;
	if ( file_exists( $child_file ) ) {
		return trailingslashit( get_stylesheet_directory_uri() ) . 'assets/' . $clean;
	}

	$parent_file = trailingslashit( get_template_directory() ) . 'assets/' . $clean;
	if ( file_exists( $parent_file ) ) {
		return trailingslashit( get_template_directory_uri() ) . 'assets/' . $clean;
	}

	$plugin_file = SONIX_CORE_PATH . 'assets/' . $clean;
	if ( file_exists( $plugin_file ) ) {
		return SONIX_CORE_URL . 'assets/' . $clean;
	}

	return trailingslashit( get_template_directory_uri() ) . 'assets/' . $clean;
}

/**
 * Fallback creative product card renderer if theme helper is absent.
 */
function sonix_core_render_product_card( $product ) {
	if ( function_exists( 'sonix_render_creative_product_card' ) ) {
		sonix_render_creative_product_card( $product );
		return;
	}
	if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
		return;
	}
	$id    = $product->get_id();
	$title = $product->get_name();
	$link  = get_permalink( $id );
	$img   = get_the_post_thumbnail_url( $id, 'woocommerce_thumbnail' ) ?: sonix_core_asset_url( 'images/brands/sonix-logo.png' );
	$price = (float) $product->get_price();
	?>
	<div class="creative-prod-card">
		<a href="<?php echo esc_url( $link ); ?>" class="creative-prod-thumb"><img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $title ); ?>"></a>
		<div class="creative-prod-body">
			<a href="<?php echo esc_url( $link ); ?>" class="creative-prod-title"><?php echo esc_html( $title ); ?></a>
			<div class="creative-prod-price-row"><span class="prod-current-price"><?php echo esc_html( number_format( $price, 2 ) ); ?> <span class="prod-currency">ر.س</span></span></div>
		</div>
		<div class="leon-prod-bottom-bar">
			<a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" class="leon-buy-btn"><i class="fas fa-shopping-cart"></i> <span>أضف للسلة</span></a>
			<a href="<?php echo esc_url( $link ); ?>" class="leon-view-btn"><i class="far fa-eye"></i></a>
		</div>
	</div>
	<?php
}

require_once SONIX_CORE_PATH . 'includes/class-sonix-elementor.php';
require_once SONIX_CORE_PATH . 'includes/class-sonix-importer.php';

function sonix_core_init() {
	SONIX_Elementor_Loader::instance();
	SONIX_Setup_Importer::instance();
}
add_action( 'plugins_loaded', 'sonix_core_init' );
