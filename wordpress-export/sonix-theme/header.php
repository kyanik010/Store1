<?php
/**
 * SONIX Theme Header
 *
 * @package SONIX_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonix_default_theme = sonix_get_option( 'sonix_default_theme', 'official-white' );
$sonix_shop_url      = sonix_get_products_page_url();
$sonix_cart_count    = ( class_exists( 'WooCommerce' ) && function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
$sonix_drawer        = function_exists( 'sonix_wc_build_drawer_payload' ) ? sonix_wc_build_drawer_payload() : array( 'html' => '', 'count' => 0 );
?><!DOCTYPE html>
<html <?php language_attributes(); ?> dir="<?php echo is_rtl() ? 'rtl' : 'ltr'; ?>" data-theme="<?php echo esc_attr( $sonix_default_theme ); ?>">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="theme-color" content="#0f1b2d">
	<script>
		(function() {
			var defaultTheme = <?php echo wp_json_encode( $sonix_default_theme ); ?> || 'official-white';
			var t = localStorage.getItem('sonix_store_theme') || defaultTheme;
			if (t !== 'dark-luxury' && t !== 'official-white' && t !== 'dark-premium') t = defaultTheme;
			document.documentElement.setAttribute('data-theme', t);

			var l = localStorage.getItem('site_lang') || 'ar';
			if (l === 'en') {
				document.documentElement.setAttribute('dir', 'ltr');
				document.documentElement.setAttribute('lang', 'en');
				document.documentElement.classList.add('lang-en');
			} else {
				document.documentElement.setAttribute('dir', 'rtl');
				document.documentElement.setAttribute('lang', 'ar');
				document.documentElement.classList.remove('lang-en');
			}
		})();
	</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) :
	?>
	<header class="store-navbar" id="mainNavbar">
		<div class="container">
			<div class="nav-wrapper">
				<div class="nav-side-right">
					<button type="button" class="nav-search-toggle-btn" id="navSearchToggleBtn" onclick="toggleNavSearch()" title="<?php esc_attr_e( 'البحث', 'sonix-theme' ); ?>">
						<i class="fas fa-search"></i>
					</button>
					<button type="button" class="nav-search-toggle-btn" onclick="toggleQuickTheme()" title="<?php esc_attr_e( 'تبديل المظهر', 'sonix-theme' ); ?>" aria-label="<?php esc_attr_e( 'تبديل المظهر', 'sonix-theme' ); ?>">
						<i class="fas fa-adjust"></i>
					</button>
				</div>

				<div class="nav-center-side">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="store-brand" title="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
						<img src="<?php echo esc_url( sonix_get_logo_url() ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="brand-main-logo">
					</a>
				</div>

				<div class="nav-side-left">
					<button type="button" class="nav-cart-btn" id="navCartBtn" onclick="openCartDrawer(); hideCartHint();" title="<?php esc_attr_e( 'محتويات السلة', 'sonix-theme' ); ?>">
						<i class="fas fa-shopping-bag"></i>
						<span class="nav-cart-badge" id="navCartCount" style="<?php echo $sonix_cart_count > 0 ? 'display:flex;' : 'display:none;'; ?>"><?php echo esc_html( $sonix_cart_count ); ?></span>
					</button>
				</div>

				<div id="cartHintTooltip">
					<div class="cart-hint-arrow" id="cartHintArrow">
						<svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
							<circle cx="18" cy="18" r="17" fill="#c0392b" stroke="rgba(255,255,255,0.25)" stroke-width="1"/>
							<path d="M22 18H13M13 18L17 14M13 18L17 22" stroke="white" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>
					<div class="cart-hint-bubble"><?php esc_html_e( 'اضغط على السلة لإتمام طلبك', 'sonix-theme' ); ?></div>
				</div>
			</div>

			<div class="nav-search-dropdown-bar" id="navSearchDropdown">
				<div class="container">
					<form action="<?php echo esc_url( home_url( '/' ) ); ?>" method="GET" class="dropdown-search-form">
						<input type="hidden" name="post_type" value="product">
						<div class="dropdown-search-input-wrap">
							<button type="submit" class="dropdown-search-submit" title="<?php esc_attr_e( 'بحث', 'sonix-theme' ); ?>">
								<i class="fas fa-search"></i>
							</button>
							<input type="text" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" class="dropdown-search-input"
								placeholder="<?php esc_attr_e( 'ابحث عن اشتراك أو سيرفر...', 'sonix-theme' ); ?>" autocomplete="off" id="dropdownNavSearchInput">
						</div>
						<button type="button" class="dropdown-search-close" onclick="toggleNavSearch(false)" title="<?php esc_attr_e( 'إغلاق', 'sonix-theme' ); ?>">
							<i class="fas fa-times"></i>
						</button>
					</form>
				</div>
			</div>
		</div>
	</header>
<?php endif; ?>

<div class="cart-drawer-overlay" id="cartDrawerOverlay" onclick="closeCartDrawer()"></div>
<div class="cart-drawer" id="cartDrawer">
	<div class="cart-drawer-header">
		<div class="cart-drawer-title-wrap">
			<i class="fas fa-shopping-bag" style="color:var(--accent);"></i>
			<span><?php esc_html_e( 'محتويات السلة', 'sonix-theme' ); ?></span>
			<span class="cart-drawer-count" id="drawerCartBadge">(<?php echo esc_html( $sonix_cart_count ); ?>)</span>
		</div>
		<button type="button" class="cart-drawer-close" onclick="closeCartDrawer()" title="<?php esc_attr_e( 'إغلاق', 'sonix-theme' ); ?>">
			<i class="fas fa-times"></i>
		</button>
	</div>

	<div class="cart-drawer-body" id="cartDrawerContent">
		<?php echo $sonix_drawer['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</div>

<main>
	<div class="container">
		<div class="flash-alerts" id="flashAlerts"></div>
	</div>
