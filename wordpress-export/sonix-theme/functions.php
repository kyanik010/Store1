<?php
/**
 * SONIX IPTV Theme Functions & Definitions
 *
 * @package SONIX_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SONIX_THEME_VERSION', '1.0.0' );

require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/woocommerce-hooks.php';

function sonix_theme_setup() {
	load_theme_textdomain( 'sonix-theme', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// WooCommerce native support
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 450,
			'single_image_width'    => 700,
			'product_grid'          => array(
				'default_rows'    => 4,
				'min_rows'        => 1,
				'default_columns' => 3,
				'min_columns'     => 1,
				'max_columns'     => 4,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary'          => __( 'القائمة الرئيسية', 'sonix-theme' ),
			'footer_quick'     => __( 'روابط سريعة (الفوتر)', 'sonix-theme' ),
			'footer_important' => __( 'روابط تهمك (الفوتر)', 'sonix-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'sonix_theme_setup' );

function sonix_register_elementor_locations( $elementor_theme_manager ) {
	if ( method_exists( $elementor_theme_manager, 'register_all_core_location' ) ) {
		$elementor_theme_manager->register_all_core_location();
	}
}
add_action( 'elementor/theme/register_locations', 'sonix_register_elementor_locations' );

function sonix_enqueue_assets() {
	$ver = SONIX_THEME_VERSION;
	$uri = get_template_directory_uri();

	// Fonts & Icons (Local bundled assets)
	wp_enqueue_style( 'sonix-google-fonts-local', $uri . '/assets/css/css2.css', array(), $ver );
	wp_enqueue_style( 'sonix-fontawesome', $uri . '/assets/css/all.min.css', array(), $ver );
	wp_enqueue_style( 'sonix-aos', $uri . '/assets/css/aos.css', array(), $ver );

	// Core Design System CSS
	wp_enqueue_style( 'sonix-store-base', $uri . '/assets/css/store-base.css', array( 'sonix-google-fonts-local', 'sonix-fontawesome' ), $ver );
	wp_enqueue_style( 'sonix-cards-3d', $uri . '/assets/css/store-cards-3d.css', array( 'sonix-store-base' ), $ver );
	wp_enqueue_style( 'sonix-pages-extra', $uri . '/assets/css/sonix-pages-extra.css', array( 'sonix-store-base' ), $ver );
	wp_enqueue_style( 'sonix-woocommerce-style', $uri . '/assets/css/woocommerce-sonix.css', array( 'sonix-store-base' ), $ver );
	wp_enqueue_style( 'sonix-theme-style', get_stylesheet_uri(), array( 'sonix-store-base' ), $ver );

	// Register page-specific CSS modules so Elementor widgets and page templates load only what is needed
	wp_register_style( 'sonix-page-home', $uri . '/assets/css/pages/home.css', array( 'sonix-store-base' ), $ver );
	wp_register_style( 'sonix-page-product', $uri . '/assets/css/pages/product.css', array( 'sonix-store-base' ), $ver );
	wp_register_style( 'sonix-page-categories', $uri . '/assets/css/pages/categories.css', array( 'sonix-store-base' ), $ver );
	wp_register_style( 'sonix-page-offers', $uri . '/assets/css/pages/offers.css', array( 'sonix-store-base' ), $ver );
	wp_register_style( 'sonix-page-activation-guide', $uri . '/assets/css/pages/activation-guide.css', array( 'sonix-store-base' ), $ver );
	wp_register_style( 'sonix-page-about', $uri . '/assets/css/pages/about.css', array( 'sonix-store-base' ), $ver );
	wp_register_style( 'sonix-page-contact', $uri . '/assets/css/pages/contact.css', array( 'sonix-store-base' ), $ver );

	$is_elementor_preview = isset( $_GET['elementor-preview'] ) || ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->preview && \Elementor\Plugin::$instance->preview->is_preview_mode() );
	$is_shop_or_archive   = function_exists( 'is_shop' ) && ( is_shop() || is_product_category() || is_product_tag() || is_search() );

	if ( is_front_page() || is_home() || $is_shop_or_archive || $is_elementor_preview ) {
		wp_enqueue_style( 'sonix-page-home' );
	}
	if ( function_exists( 'is_product' ) && is_product() ) {
		wp_enqueue_style( 'sonix-page-product' );
	}
	if ( is_page( 'categories' ) || $is_elementor_preview ) {
		wp_enqueue_style( 'sonix-page-categories' );
	}
	if ( is_page( 'offers' ) || $is_elementor_preview ) {
		wp_enqueue_style( 'sonix-page-offers' );
		wp_enqueue_style( 'sonix-page-home' );
	}
	if ( is_page( 'activation-guide' ) || $is_elementor_preview ) {
		wp_enqueue_style( 'sonix-page-activation-guide' );
	}
	if ( is_page( 'about' ) || $is_elementor_preview ) {
		wp_enqueue_style( 'sonix-page-about' );
	}
	if ( is_page( 'contact' ) || $is_elementor_preview ) {
		wp_enqueue_style( 'sonix-page-contact' );
	}

	// Scripts
	wp_enqueue_script( 'sonix-aos-js', $uri . '/assets/js/aos.js', array(), $ver, true );
	wp_enqueue_script( 'sonix-store-ui', $uri . '/assets/js/store-ui.js', array( 'sonix-aos-js' ), $ver, true );
	wp_enqueue_script( 'sonix-wc-cart-drawer', $uri . '/assets/js/wc-cart-drawer.js', array( 'jquery', 'sonix-store-ui' ), $ver, true );

	wp_localize_script(
		'sonix-wc-cart-drawer',
		'SONIX_WP',
		array(
			'ajax_url'     => admin_url( 'admin-ajax.php' ),
			'nonce'        => wp_create_nonce( 'sonix_wc_nonce' ),
			'wc_active'    => class_exists( 'WooCommerce' ),
			'shop_url'     => sonix_get_products_page_url(),
			'checkout_url' => function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/checkout/' ),
			'wa_number'    => sonix_get_wa_number(),
		)
	);

	wp_register_script( 'sonix-home-js', $uri . '/assets/js/home.js', array( 'sonix-store-ui' ), $ver, true );
	wp_register_script( 'sonix-offers-js', $uri . '/assets/js/offers.js', array( 'sonix-store-ui' ), $ver, true );
	wp_register_script( 'sonix-activation-guide-js', $uri . '/assets/js/activation-guide.js', array( 'sonix-store-ui' ), $ver, true );

	if ( is_front_page() || is_home() || $is_elementor_preview ) {
		wp_enqueue_script( 'sonix-home-js' );
	}
	if ( is_page( 'offers' ) || $is_elementor_preview ) {
		wp_enqueue_script( 'sonix-offers-js' );
	}
	if ( is_page( 'activation-guide' ) || $is_elementor_preview ) {
		wp_enqueue_script( 'sonix-activation-guide-js' );
	}
}
add_action( 'wp_enqueue_scripts', 'sonix_enqueue_assets' );

/**
 * Fallback: ensure matching page CSS/JS load when SONIX Elementor widgets appear on any custom page slug,
 * without loading unrelated page bundles.
 */
function sonix_enqueue_all_page_styles_for_elementor_pages() {
	if ( ! is_singular() ) {
		return;
	}
	$post_id = get_queried_object_id();
	if ( ! $post_id || 'builder' !== get_post_meta( $post_id, '_elementor_edit_mode', true ) ) {
		return;
	}

	$raw_data = (string) get_post_meta( $post_id, '_elementor_data', true );
	if ( '' === $raw_data ) {
		return;
	}

	$home_widgets = array(
		'sonix-hero-banner',
		'sonix-marquee-bar',
		'sonix-server-carousel-3d',
		'sonix-server-products-grid',
		'sonix-how-to-buy',
		'sonix-stats-strip',
		'sonix-coverflow-showcase',
		'sonix-testimonials',
		'sonix-faq-accordion',
	);

	foreach ( $home_widgets as $w ) {
		if ( false !== strpos( $raw_data, $w ) ) {
			wp_enqueue_style( 'sonix-page-home' );
			break;
		}
	}

	if ( false !== strpos( $raw_data, 'sonix-server-carousel-3d' )
		|| false !== strpos( $raw_data, 'sonix-server-products-grid' )
		|| false !== strpos( $raw_data, 'sonix-coverflow-showcase' )
		|| false !== strpos( $raw_data, 'sonix-stats-strip' ) ) {
		wp_enqueue_script( 'sonix-home-js' );
	}
	if ( false !== strpos( $raw_data, 'sonix-categories-grid' ) ) {
		wp_enqueue_style( 'sonix-page-categories' );
	}
	if ( false !== strpos( $raw_data, 'sonix-offers-tabs' ) ) {
		wp_enqueue_style( 'sonix-page-offers' );
		wp_enqueue_style( 'sonix-page-home' );
		wp_enqueue_script( 'sonix-offers-js' );
	}
	if ( false !== strpos( $raw_data, 'sonix-activation-guide' ) ) {
		wp_enqueue_style( 'sonix-page-activation-guide' );
		wp_enqueue_script( 'sonix-activation-guide-js' );
	}
	if ( false !== strpos( $raw_data, 'sonix-about-sections' ) ) {
		wp_enqueue_style( 'sonix-page-about' );
	}
	if ( false !== strpos( $raw_data, 'sonix-contact-center' ) ) {
		wp_enqueue_style( 'sonix-page-contact' );
	}
}
add_action( 'wp_enqueue_scripts', 'sonix_enqueue_all_page_styles_for_elementor_pages', 20 );
