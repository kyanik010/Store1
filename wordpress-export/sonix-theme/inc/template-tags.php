<?php
/**
 * SONIX Template Helper Functions
 *
 * @package SONIX_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sonix_get_option( $key, $default = '' ) {
	return get_theme_mod( $key, $default );
}

function sonix_asset_url( $relative_path ) {
	return trailingslashit( get_template_directory_uri() ) . 'assets/' . ltrim( $relative_path, '/' );
}

function sonix_get_logo_url() {
	$custom_logo_id = get_theme_mod( 'custom_logo' );
	if ( $custom_logo_id ) {
		$src = wp_get_attachment_image_url( $custom_logo_id, 'full' );
		if ( $src ) {
			return $src;
		}
	}
	return sonix_asset_url( 'images/brands/sonix-logo.png' );
}

function sonix_get_wa_number() {
	$raw = (string) sonix_get_option( 'sonix_whatsapp_number', '966548295936' );
	$clean = preg_replace( '/[^0-9]/', '', $raw );
	return $clean ? $clean : '966548295936';
}

function sonix_get_products_page_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$shop_url = wc_get_page_permalink( 'shop' );
		if ( $shop_url && '#' !== $shop_url ) {
			return $shop_url;
		}
	}
	$page = get_page_by_path( 'products' );
	return $page ? get_permalink( $page ) : home_url( '/shop/' );
}

function sonix_get_page_url_by_slug( $slug, $fallback = '' ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page );
	}
	return $fallback ? home_url( $fallback ) : home_url( '/' );
}

function sonix_get_product_discount_pct( $product ) {
	if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
		return 0;
	}
	if ( ! $product->is_on_sale() ) {
		return 0;
	}
	$regular = (float) $product->get_regular_price();
	$sale    = (float) $product->get_sale_price();
	if ( $regular <= 0 || $sale <= 0 || $sale >= $regular ) {
		return 0;
	}
	return (int) round( ( ( $regular - $sale ) / $regular ) * 100 );
}

function sonix_get_product_wa_url( $product ) {
	if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
		return 'https://wa.me/' . sonix_get_wa_number();
	}
	$id       = $product->get_id();
	$title    = $product->get_name();
	$duration = get_post_meta( $id, '_sonix_duration', true );
	$server   = get_post_meta( $id, '_sonix_server_name', true );
	if ( ! $server ) {
		$terms = get_the_terms( $id, 'product_cat' );
		if ( is_array( $terms ) && ! empty( $terms ) ) {
			$server = $terms[0]->name;
		}
	}
	$price = number_format( (float) $product->get_price(), 2, '.', '' );

	$lines = array(
		'طلب جديد 👋',
		'اسم المنتج: ' . $title,
	);
	if ( $duration ) {
		$lines[] = 'مدة الاشتراك: ' . $duration;
	}
	if ( $server ) {
		$lines[] = 'السيرفر: ' . $server;
	}
	$lines[] = 'السعر: ' . $price . ' ر.س';
	$lines[] = '';
	$lines[] = 'أود تأكيد الاشتراك والطلب 🙏';

	return 'https://wa.me/' . sonix_get_wa_number() . '?text=' . rawurlencode( implode( "\n", $lines ) );
}

/**
 * Render a 3D Creative Product Card (.creative-prod-card) matching SONIX design 1:1.
 *
 * @param WC_Product $product
 */
function sonix_render_creative_product_card( $product ) {
	if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
		return;
	}

	$product_id    = $product->get_id();
	$permalink     = get_permalink( $product_id );
	$title         = $product->get_name();
	$image_url     = get_the_post_thumbnail_url( $product_id, 'woocommerce_thumbnail' );
	if ( ! $image_url ) {
		$image_url = sonix_asset_url( 'images/brands/sonix-logo.png' );
	}
	$fallback_logo = sonix_asset_url( 'images/brands/sonix-logo.png' );
	$discount_pct  = sonix_get_product_discount_pct( $product );
	$regular_price = (float) $product->get_regular_price();
	$current_price = (float) $product->get_price();
	$duration      = get_post_meta( $product_id, '_sonix_duration', true );
	$server_name   = get_post_meta( $product_id, '_sonix_server_name', true );
	?>
	<div class="creative-prod-card" data-permalink="<?php echo esc_url( $permalink ); ?>" onclick="if(!event.target.closest('button, form, a, .downloader-code-pill')) { window.location.href=this.getAttribute('data-permalink'); }" style="cursor: pointer;">
		<div class="card-3d-glare" aria-hidden="true"></div>

		<a href="<?php echo esc_url( $permalink ); ?>" class="creative-prod-thumb" title="<?php echo esc_attr( $title ); ?>">
			<?php if ( $discount_pct > 0 ) : ?>
				<div class="creative-badge-tag">وفر <?php echo esc_html( $discount_pct ); ?>%</div>
			<?php endif; ?>
			<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $title ); ?> - SONIX" data-fallback-src="<?php echo esc_url( $fallback_logo ); ?>" onerror="if(this.dataset.fallbackSrc && this.src!==this.dataset.fallbackSrc){this.src=this.dataset.fallbackSrc;}">
		</a>

		<div class="creative-prod-body">
			<a href="<?php echo esc_url( $permalink ); ?>" class="creative-prod-title" title="<?php echo esc_attr( $title ); ?>">
				<?php echo esc_html( $title ); ?>
			</a>

			<div class="creative-prod-price-row">
				<?php if ( $product->is_on_sale() && $regular_price > $current_price ) : ?>
					<span class="prod-old-price"><?php echo esc_html( number_format( $regular_price, 2 ) ); ?> <span class="prod-currency">ر.س</span></span>
				<?php endif; ?>
				<span class="prod-current-price"><?php echo esc_html( number_format( $current_price, 2 ) ); ?> <span class="prod-currency">ر.س</span></span>
			</div>
		</div>

		<div class="leon-prod-bottom-bar" onclick="event.stopPropagation();">
			<form action="<?php echo esc_url( wc_get_cart_url() ); ?>"
				  data-product-id="<?php echo esc_attr( $product_id ); ?>"
				  data-duration="<?php echo esc_attr( $duration ); ?>"
				  data-server="<?php echo esc_attr( $server_name ); ?>"
				  method="POST"
				  style="flex: 1; margin: 0; display: flex; height: 100%;"
				  onsubmit="event.preventDefault(); ajaxAddToCart(this, this.querySelector('.leon-buy-btn'));">
				<input type="hidden" name="add-to-cart" value="<?php echo esc_attr( $product_id ); ?>">
				<button type="submit" class="leon-buy-btn" title="<?php esc_attr_e( 'أضف للسلة', 'sonix-theme' ); ?>">
					<i class="fas fa-shopping-cart"></i> <span><?php esc_html_e( 'أضف للسلة', 'sonix-theme' ); ?></span>
				</button>
			</form>
			<a href="<?php echo esc_url( $permalink ); ?>" class="leon-view-btn" title="<?php esc_attr_e( 'عرض التفاصيل', 'sonix-theme' ); ?>">
				<i class="far fa-eye"></i>
			</a>
		</div>
	</div>
	<?php
}
