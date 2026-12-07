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

	// Page-specific CSS modules (also loaded in Elementor preview/editor so widgets render 1:1)
	$is_elementor_preview = isset( $_GET['elementor-preview'] ) || ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->preview && \Elementor\Plugin::$instance->preview->is_preview_mode() );

	if ( is_front_page() || is_home() || $is_elementor_preview ) {
		wp_enqueue_style( 'sonix-page-home', $uri . '/assets/css/pages/home.css', array( 'sonix-store-base' ), $ver );
	}
	if ( function_exists( 'is_product' ) && is_product() ) {
		wp_enqueue_style( 'sonix-page-product', $uri . '/assets/css/pages/product.css', array( 'sonix-store-base' ), $ver );
	}
	if ( is_page( 'categories' ) || is_page_template( 'templates/template-fullwidth-elementor.php' ) || $is_elementor_preview ) {
		wp_enqueue_style( 'sonix-page-categories', $uri . '/assets/css/pages/categories.css', array( 'sonix-store-base' ), $ver );
	}
	if ( is_page( 'offers' ) || $is_elementor_preview ) {
		wp_enqueue_style( 'sonix-page-offers', $uri . '/assets/css/pages/offers.css', array( 'sonix-store-base' ), $ver );
	}
	if ( is_page( 'activation-guide' ) || $is_elementor_preview ) {
		wp_enqueue_style( 'sonix-page-activation-guide', $uri . '/assets/css/pages/activation-guide.css', array( 'sonix-store-base' ), $ver );
	}
	if ( is_page( 'about' ) || $is_elementor_preview ) {
		wp_enqueue_style( 'sonix-page-about', $uri . '/assets/css/pages/about.css', array( 'sonix-store-base' ), $ver );
	}
	if ( is_page( 'contact' ) || $is_elementor_preview ) {
		wp_enqueue_style( 'sonix-page-contact', $uri . '/assets/css/pages/contact.css', array( 'sonix-store-base' ), $ver );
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

	if ( is_front_page() || is_home() || $is_elementor_preview ) {
		wp_enqueue_script( 'sonix-home-js', $uri . '/assets/js/home.js', array( 'sonix-store-ui' ), $ver, true );
	}
	if ( is_page( 'offers' ) || $is_elementor_preview ) {
		wp_enqueue_script( 'sonix-offers-js', $uri . '/assets/js/offers.js', array(), $ver, true );
	}
	if ( is_page( 'activation-guide' ) || $is_elementor_preview ) {
		wp_enqueue_script( 'sonix-activation-guide-js', $uri . '/assets/js/activation-guide.js', array(), $ver, true );
	}
}
add_action( 'wp_enqueue_scripts', 'sonix_enqueue_assets' );

/**
 * Fallback: ensure page-specific CSS loads whenever SONIX Elementor widgets are on any custom page slug.
 */
function sonix_enqueue_all_page_styles_for_elementor_pages() {
	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		if ( $post_id && get_post_meta( $post_id, '_elementor_edit_mode', true ) === 'builder' ) {
			$ver = SONIX_THEME_VERSION;
			$uri = get_template_directory_uri();
			wp_enqueue_style( 'sonix-page-home', $uri . '/assets/css/pages/home.css', array( 'sonix-store-base' ), $ver );
			wp_enqueue_style( 'sonix-page-categories', $uri . '/assets/css/pages/categories.css', array( 'sonix-store-base' ), $ver );
			wp_enqueue_style( 'sonix-page-offers', $uri . '/assets/css/pages/offers.css', array( 'sonix-store-base' ), $ver );
			wp_enqueue_style( 'sonix-page-activation-guide', $uri . '/assets/css/pages/activation-guide.css', array( 'sonix-store-base' ), $ver );
			wp_enqueue_style( 'sonix-page-about', $uri . '/assets/css/pages/about.css', array( 'sonix-store-base' ), $ver );
			wp_enqueue_style( 'sonix-page-contact', $uri . '/assets/css/pages/contact.css', array( 'sonix-store-base' ), $ver );
			wp_enqueue_script( 'sonix-home-js', $uri . '/assets/js/home.js', array( 'sonix-store-ui' ), $ver, true );
			wp_enqueue_script( 'sonix-offers-js', $uri . '/assets/js/offers.js', array(), $ver, true );
			wp_enqueue_script( 'sonix-activation-guide-js', $uri . '/assets/js/activation-guide.js', array(), $ver, true );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'sonix_enqueue_all_page_styles_for_elementor_pages', 20 );
