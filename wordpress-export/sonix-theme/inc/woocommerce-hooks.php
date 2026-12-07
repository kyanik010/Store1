<?php
/**
 * SONIX WooCommerce Integration, Cart Drawer AJAX, Product Meta & Contact Handler
 *
 * @package SONIX_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render the HTML inside #cartDrawerContent directly from WooCommerce WC()->cart.
 *
 * @return array{html:string,count:int}
 */
function sonix_wc_build_drawer_payload() {
	if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'WC' ) || ! WC()->cart ) {
		return array(
			'html'  => '<div class="cart-drawer-empty"><div class="cart-drawer-empty-icon"><i class="fas fa-shopping-basket"></i></div><div class="cart-drawer-empty-title">سلة المشتريات فارغة</div><div class="cart-drawer-empty-desc">تصفح اشتراكات السيرفرات وأضف الباقة المناسبة لك</div></div>',
			'count' => 0,
		);
	}

	WC()->cart->calculate_totals();
	$cart_items  = WC()->cart->get_cart();
	$total_count = (int) WC()->cart->get_cart_contents_count();
	$shop_url    = sonix_get_products_page_url();

	if ( empty( $cart_items ) ) {
		return array(
			'html'  => '<div class="cart-drawer-empty"><div class="cart-drawer-empty-icon"><i class="fas fa-shopping-basket"></i></div><div class="cart-drawer-empty-title">سلة المشتريات فارغة</div><div class="cart-drawer-empty-desc">تصفح اشتراكات السيرفرات وأضف الباقة المناسبة لك</div></div>',
			'count' => 0,
		);
	}

	$wa_lines = array( 'السلام عليكم، أرغب بإتمام الطلب التالي من متجر SONIX:' );
	$idx      = 1;

	ob_start();
	?>
	<div class="cart-drawer-items-list">
		<?php
		foreach ( $cart_items as $cart_item_key => $cart_item ) :
			$product = isset( $cart_item['data'] ) ? $cart_item['data'] : null;
			if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
				continue;
			}
			$product_id  = $product->get_id();
			$qty         = (int) $cart_item['quantity'];
			$title       = $product->get_name();
			$permalink   = get_permalink( $product_id );
			$thumb_url   = get_the_post_thumbnail_url( $product_id, 'woocommerce_thumbnail' );
			if ( ! $thumb_url ) {
				$thumb_url = sonix_asset_url( 'images/brands/sonix-logo.png' );
			}
			$duration    = get_post_meta( $product_id, '_sonix_duration', true );
			$server_name = get_post_meta( $product_id, '_sonix_server_name', true );
			$meta_parts  = array_filter( array( $server_name, $duration ) );
			$unit_price  = (float) wc_get_price_to_display( $product );
			$line_total  = $unit_price * $qty;
			$regular     = (float) $product->get_regular_price();

			$meta_label  = ! empty( $meta_parts ) ? ' (' . implode( ' • ', $meta_parts ) . ')' : '';
			$wa_lines[]  = $idx . '. ' . $title . $meta_label . ' × ' . $qty . ' = ' . number_format( $line_total, 2, '.', '' ) . ' ر.س';
			++$idx;
			?>
			<div class="cart-drawer-item-row">
				<a href="<?php echo esc_url( $permalink ); ?>" class="cart-drawer-item-img">
					<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $title ); ?>">
				</a>
				<div class="cart-drawer-item-details">
					<div class="cart-drawer-item-title"><?php echo esc_html( $title ); ?></div>
					<?php if ( ! empty( $meta_parts ) ) : ?>
						<div class="cart-drawer-item-meta" style="font-size:11.5px; color:var(--text-muted); margin-bottom:4px;">
							<?php echo esc_html( implode( ' • ', $meta_parts ) ); ?>
						</div>
					<?php endif; ?>
					<div class="cart-drawer-item-price-row">
						<span class="cart-drawer-item-price"><?php echo esc_html( number_format( $line_total, 2 ) ); ?> ر.س</span>
						<?php if ( $product->is_on_sale() && $regular > $unit_price ) : ?>
							<span class="cart-drawer-item-orig-price"><?php echo esc_html( number_format( $regular * $qty, 2 ) ); ?> ر.س</span>
						<?php endif; ?>
					</div>
					<div class="cart-drawer-item-actions">
						<div class="cart-drawer-stepper">
							<button type="button" class="drawer-stepper-btn" data-cart-key="<?php echo esc_attr( $cart_item_key ); ?>" data-qty="<?php echo esc_attr( $qty - 1 ); ?>" onclick="updateCartDrawerQty(this.getAttribute('data-cart-key'), Number(this.getAttribute('data-qty')))" aria-label="إنقاص الكمية">−</button>
							<span class="drawer-stepper-qty"><?php echo esc_html( $qty ); ?></span>
							<button type="button" class="drawer-stepper-btn" data-cart-key="<?php echo esc_attr( $cart_item_key ); ?>" data-qty="<?php echo esc_attr( $qty + 1 ); ?>" onclick="updateCartDrawerQty(this.getAttribute('data-cart-key'), Number(this.getAttribute('data-qty')))" aria-label="زيادة الكمية">+</button>
						</div>
						<button type="button" class="cart-drawer-trash-btn" data-cart-key="<?php echo esc_attr( $cart_item_key ); ?>" onclick="removeCartDrawerItem(this.getAttribute('data-cart-key'))" title="حذف من السلة">
							<i class="fas fa-trash-alt"></i>
						</button>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<?php
	$applied_coupons = WC()->cart->get_applied_coupons();
	$subtotal        = (float) WC()->cart->get_subtotal();
	$discount_total  = (float) WC()->cart->get_discount_total();
	$grand_total     = (float) WC()->cart->get_total( 'edit' );

	$wa_lines[] = 'المجموع الفرعي: ' . number_format( $subtotal, 2, '.', '' ) . ' ر.س';
	if ( $discount_total > 0 && ! empty( $applied_coupons ) ) {
		$wa_lines[] = 'كود الخصم (' . strtoupper( implode( ', ', $applied_coupons ) ) . '): -' . number_format( $discount_total, 2, '.', '' ) . ' ر.س';
	}
	$wa_lines[] = 'الإجمالي النهائي: ' . number_format( $grand_total, 2, '.', '' ) . ' ر.س';
	$wa_url     = 'https://wa.me/' . sonix_get_wa_number() . '?text=' . rawurlencode( implode( "\n", $wa_lines ) );

	// Query active public WooCommerce coupons and exclude expired or usage-exhausted ones
	$raw_coupons = get_posts(
		array(
			'post_type'      => 'shop_coupon',
			'post_status'    => 'publish',
			'posts_per_page' => 20,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'no_found_rows'  => true,
		)
	);
	$available_coupons = array();
	foreach ( $raw_coupons as $cpost ) {
		$coupon_obj = new WC_Coupon( $cpost->ID );
		if ( '' === trim( (string) $coupon_obj->get_code() ) ) {
			continue;
		}
		$expires = $coupon_obj->get_date_expires();
		if ( $expires && $expires->getTimestamp() < time() ) {
			continue;
		}
		$usage_limit = (int) $coupon_obj->get_usage_limit();
		if ( $usage_limit > 0 && (int) $coupon_obj->get_usage_count() >= $usage_limit ) {
			continue;
		}
		$available_coupons[] = $coupon_obj;
		if ( count( $available_coupons ) >= 3 ) {
			break;
		}
	}
	?>

	<div class="cart-drawer-coupon-box">
		<?php if ( ! empty( $applied_coupons ) ) : ?>
			<?php foreach ( $applied_coupons as $code ) : ?>
				<div class="cart-drawer-coupon-applied">
					<span class="coupon-tag-applied"><i class="fas fa-check-circle"></i> تم تطبيق كود: <strong><?php echo esc_html( strtoupper( $code ) ); ?></strong></span>
					<button type="button" class="btn-remove-coupon" data-coupon-code="<?php echo esc_attr( $code ); ?>" onclick="removeCartDrawerCoupon(this.getAttribute('data-coupon-code'))">إزالة</button>
				</div>
			<?php endforeach; ?>
		<?php else : ?>
			<form class="cart-drawer-coupon-form" onsubmit="applyCartDrawerCoupon(event)">
				<input type="text" id="drawerCouponInput" class="drawer-coupon-input" placeholder="أدخل كود الخصم (مثال: IPTV10)" autocomplete="off">
				<button type="submit" id="drawerCouponSubmitBtn" class="drawer-coupon-btn">تطبيق</button>
			</form>
			<?php if ( ! empty( $available_coupons ) ) : ?>
				<div class="available-coupons-drawer-wrap">
					<div class="available-coupons-hdr"><i class="fas fa-tags"></i><span>كوبونات متاحة للاستخدام الفوري:</span></div>
					<div class="available-coupons-pills">
						<?php
						foreach ( $available_coupons as $coupon_obj ) :
							$code_upper = strtoupper( $coupon_obj->get_code() );
							$amount     = $coupon_obj->get_amount();
							$ctype      = $coupon_obj->get_discount_type();
							$desc_lbl   = ( 'percent' === $ctype ) ? 'خصم ' . $amount . '%' : 'خصم ' . $amount . ' ر.س';
							?>
							<button type="button" class="av-coupon-chip" data-coupon-code="<?php echo esc_attr( $code_upper ); ?>" onclick="quickApplyDrawerCoupon(this.getAttribute('data-coupon-code'))">
								<span class="av-coupon-info">
									<span class="av-coupon-code"><?php echo esc_html( $code_upper ); ?></span>
									<span class="av-coupon-discount"><?php echo esc_html( $desc_lbl ); ?></span>
								</span>
								<span class="av-coupon-btn-badge">تطبيق</span>
							</button>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		<?php endif; ?>
	</div>

	<div class="cart-drawer-summary-box">
		<div class="cart-drawer-summary-row"><span>المجموع الفرعي</span><span><?php echo esc_html( number_format( $subtotal, 2 ) ); ?> ر.س</span></div>
		<?php if ( $discount_total > 0 ) : ?>
			<div class="cart-drawer-summary-row discount"><span>خصم الكوبون</span><span>− <?php echo esc_html( number_format( $discount_total, 2 ) ); ?> ر.س</span></div>
		<?php endif; ?>
		<div class="cart-drawer-summary-row grand-total"><span>الإجمالي</span><span class="highlight"><?php echo esc_html( number_format( $grand_total, 2 ) ); ?> ر.س</span></div>
	</div>

	<div class="cart-drawer-footer">
		<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="cart-drawer-checkout-btn">
			<i class="fas fa-credit-card"></i> <span>إتمام الطلب والدفع</span>
		</a>
		<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener" class="cart-drawer-whatsapp-btn">
			<i class="fab fa-whatsapp" style="color:#25d366;"></i> <span>إرسال الطلب عبر الواتساب</span>
		</a>
		<a href="<?php echo esc_url( $shop_url ); ?>" onclick="closeCartDrawer()" class="cart-drawer-whatsapp-btn" style="margin-top:6px;">
			<i class="fas fa-plus-circle"></i> <span>إضافة باقات أخرى</span>
		</a>
	</div>
	<?php
	$html = ob_get_clean();

	return array(
		'html'  => $html,
		'count' => $total_count,
	);
}

/**
 * WooCommerce AJAX Fragments integration.
 */
function sonix_wc_cart_fragments( $fragments ) {
	$payload                                 = sonix_wc_build_drawer_payload();
	$fragments['#cartDrawerContent']         = '<div class="cart-drawer-body" id="cartDrawerContent">' . $payload['html'] . '</div>';
	$fragments['#drawerCartBadge']           = '<span class="cart-drawer-count" id="drawerCartBadge">(' . (int) $payload['count'] . ')</span>';
	$display                                 = $payload['count'] > 0 ? 'flex' : 'none';
	$fragments['#navCartCount']              = '<span class="nav-cart-badge" id="navCartCount" style="display:' . esc_attr( $display ) . ';">' . (int) $payload['count'] . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'sonix_wc_cart_fragments' );

function sonix_verify_wc_ajax_nonce() {
	if ( ! check_ajax_referer( 'sonix_wc_nonce', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => 'انتهت صلاحية الجلسة، يرجى تحديث الصفحة.' ), 403 );
	}
}

function sonix_ajax_wc_get_drawer() {
	sonix_verify_wc_ajax_nonce();
	wp_send_json_success( sonix_wc_build_drawer_payload() );
}
add_action( 'wp_ajax_sonix_wc_get_drawer', 'sonix_ajax_wc_get_drawer' );
add_action( 'wp_ajax_nopriv_sonix_wc_get_drawer', 'sonix_ajax_wc_get_drawer' );

function sonix_ajax_wc_add_to_cart() {
	sonix_verify_wc_ajax_nonce();
	if ( ! class_exists( 'WooCommerce' ) || ! WC()->cart ) {
		wp_send_json_error( array( 'message' => 'WooCommerce غير مفعّل' ) );
	}
	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$qty        = isset( $_POST['quantity'] ) ? max( 1, absint( $_POST['quantity'] ) ) : 1;
	$product    = wc_get_product( $product_id );
	if ( ! $product ) {
		wp_send_json_error( array( 'message' => 'المنتج غير موجود' ) );
	}
	$added = WC()->cart->add_to_cart( $product_id, $qty );
	if ( ! $added ) {
		wp_send_json_error( array( 'message' => 'تعذر إضافة الباقة إلى السلة' ) );
	}
	$payload                = sonix_wc_build_drawer_payload();
	$payload['added_title'] = $product->get_name();
	wp_send_json_success( $payload );
}
add_action( 'wp_ajax_sonix_wc_add_to_cart', 'sonix_ajax_wc_add_to_cart' );
add_action( 'wp_ajax_nopriv_sonix_wc_add_to_cart', 'sonix_ajax_wc_add_to_cart' );

function sonix_ajax_wc_update_qty() {
	sonix_verify_wc_ajax_nonce();
	if ( ! class_exists( 'WooCommerce' ) || ! WC()->cart ) {
		wp_send_json_error();
	}
	$key = isset( $_POST['cart_item_key'] ) ? sanitize_text_field( wp_unslash( $_POST['cart_item_key'] ) ) : '';
	$qty = isset( $_POST['quantity'] ) ? intval( $_POST['quantity'] ) : 1;
	if ( $qty <= 0 ) {
		WC()->cart->remove_cart_item( $key );
	} else {
		WC()->cart->set_quantity( $key, $qty, true );
	}
	wp_send_json_success( sonix_wc_build_drawer_payload() );
}
add_action( 'wp_ajax_sonix_wc_update_qty', 'sonix_ajax_wc_update_qty' );
add_action( 'wp_ajax_nopriv_sonix_wc_update_qty', 'sonix_ajax_wc_update_qty' );

function sonix_ajax_wc_remove_item() {
	sonix_verify_wc_ajax_nonce();
	if ( ! class_exists( 'WooCommerce' ) || ! WC()->cart ) {
		wp_send_json_error();
	}
	$key = isset( $_POST['cart_item_key'] ) ? sanitize_text_field( wp_unslash( $_POST['cart_item_key'] ) ) : '';
	WC()->cart->remove_cart_item( $key );
	wp_send_json_success( sonix_wc_build_drawer_payload() );
}
add_action( 'wp_ajax_sonix_wc_remove_item', 'sonix_ajax_wc_remove_item' );
add_action( 'wp_ajax_nopriv_sonix_wc_remove_item', 'sonix_ajax_wc_remove_item' );

function sonix_ajax_wc_apply_coupon() {
	sonix_verify_wc_ajax_nonce();
	if ( ! class_exists( 'WooCommerce' ) || ! WC()->cart ) {
		wp_send_json_error();
	}
	$code = isset( $_POST['coupon_code'] ) ? wc_format_coupon_code( sanitize_text_field( wp_unslash( $_POST['coupon_code'] ) ) ) : '';
	if ( empty( $code ) ) {
		wp_send_json_error( array( 'message' => 'يرجى إدخال كود الخصم' ) );
	}
	$applied = WC()->cart->apply_coupon( $code );
	if ( ! $applied ) {
		$notices = wc_get_notices( 'error' );
		wc_clear_notices();
		$msg = ! empty( $notices ) ? wp_strip_all_tags( $notices[0]['notice'] ) : 'كود الخصم غير صالح';
		wp_send_json_error( array( 'message' => $msg ) );
	}
	wc_clear_notices();
	wp_send_json_success( sonix_wc_build_drawer_payload() );
}
add_action( 'wp_ajax_sonix_wc_apply_coupon', 'sonix_ajax_wc_apply_coupon' );
add_action( 'wp_ajax_nopriv_sonix_wc_apply_coupon', 'sonix_ajax_wc_apply_coupon' );

function sonix_ajax_wc_remove_coupon() {
	sonix_verify_wc_ajax_nonce();
	if ( ! class_exists( 'WooCommerce' ) || ! WC()->cart ) {
		wp_send_json_error();
	}
	$code = isset( $_POST['coupon_code'] ) ? sanitize_text_field( wp_unslash( $_POST['coupon_code'] ) ) : '';
	if ( $code ) {
		WC()->cart->remove_coupon( $code );
	} else {
		WC()->cart->remove_coupons();
	}
	wp_send_json_success( sonix_wc_build_drawer_payload() );
}
add_action( 'wp_ajax_sonix_wc_remove_coupon', 'sonix_ajax_wc_remove_coupon' );
add_action( 'wp_ajax_nopriv_sonix_wc_remove_coupon', 'sonix_ajax_wc_remove_coupon' );

/**
 * Real Contact Form AJAX Submission via wp_mail.
 */
function sonix_ajax_contact_submit() {
	sonix_verify_wc_ajax_nonce();

	$name     = isset( $_POST['contact_name'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_name'] ) ) : '';
	$email    = isset( $_POST['contact_email'] ) ? sanitize_email( wp_unslash( $_POST['contact_email'] ) ) : '';
	$whatsapp = isset( $_POST['contact_whatsapp'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_whatsapp'] ) ) : '';
	$type     = isset( $_POST['contact_type'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_type'] ) ) : 'استفسار عام';
	$message  = isset( $_POST['contact_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['contact_message'] ) ) : '';

	if ( empty( $name ) || empty( $email ) || ! is_email( $email ) || empty( $message ) ) {
		wp_send_json_error( array( 'message' => 'يرجى تعبئة الاسم والبريد الإلكتروني الصحيح ونص الرسالة.' ) );
	}

	$to = sanitize_email( sonix_get_option( 'sonix_support_email', get_option( 'admin_email' ) ) );
	if ( empty( $to ) || ! is_email( $to ) ) {
		$to = sanitize_email( get_option( 'admin_email' ) );
	}
	if ( empty( $to ) || ! is_email( $to ) ) {
		wp_send_json_error( array( 'message' => 'تعذر العثور على بريد الدعم الفني المستلم، يرجى التواصل معنا عبر واتساب.' ) );
	}

	$subject = sprintf( '[SONIX] رسالة تواصل جديدة: %s (%s)', $name, $type );
	$body    = "الاسم: {$name}\nالبريد: {$email}\nالواتساب: {$whatsapp}\nنوع الاستفسار: {$type}\n\nالرسالة:\n{$message}\n";
	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );

	$sent = wp_mail( $to, $subject, $body, $headers );
	if ( ! $sent ) {
		wp_send_json_error( array( 'message' => 'تعذر إرسال الرسالة عبر البريد الإلكتروني حالياً، يرجى التواصل معنا مباشرة عبر واتساب.' ) );
	}

	wp_send_json_success( array( 'message' => 'تم استلام رسالتك بنجاح! سيتواصل معك فريق SONIX قريبًا.' ) );
}
add_action( 'wp_ajax_sonix_contact_submit', 'sonix_ajax_contact_submit' );
add_action( 'wp_ajax_nopriv_sonix_contact_submit', 'sonix_ajax_contact_submit' );

/**
 * Register SONIX Custom Product Data Fields in WooCommerce Product Admin.
 */
function sonix_wc_product_custom_fields() {
	echo '<div class="options_group">';
	woocommerce_wp_text_input(
		array(
			'id'          => '_sonix_server_key',
			'label'       => __( 'معرّف السيرفر (Slug)', 'sonix-theme' ),
			'placeholder' => 'neo, vulture, 4klike, falcon, xline',
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_sonix_server_name',
			'label'       => __( 'اسم السيرفر المعروض', 'sonix-theme' ),
			'placeholder' => 'اشتراك نيو',
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_sonix_duration',
			'label'       => __( 'مدة الاشتراك', 'sonix-theme' ),
			'placeholder' => '3 أشهر / 6 أشهر / سنة كاملة',
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_sonix_tagline',
			'label'       => __( 'العنوان الفرعي تحت اسم المنتج', 'sonix-theme' ),
			'placeholder' => 'اشتراك فولتشر 6 اشهر – تجربة ترفيهية متكاملة',
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'    => '_sonix_sales_count',
			'label' => __( 'عدد المبيعات المعروض في الشارة', 'sonix-theme' ),
			'type'  => 'number',
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_sonix_stream_quality',
			'label'       => __( 'جودة البث', 'sonix-theme' ),
			'placeholder' => 'تدعم 4K / FHD / HD / SD',
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_sonix_supported_devices',
			'label'       => __( 'الأجهزة المدعومة', 'sonix-theme' ),
			'placeholder' => 'الشاشات الذكية، أندرويد، آيفون، أبل تي في، الكمبيوتر...',
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_sonix_cert_id',
			'label'       => __( 'رقم شهادة الثقة (اختياري)', 'sonix-theme' ),
			'placeholder' => 'TQ-1P0CBN',
		)
	);
	echo '</div>';
}
add_action( 'woocommerce_product_options_general_product_data', 'sonix_wc_product_custom_fields' );

function sonix_wc_save_product_custom_fields( $post_id ) {
	$fields = array(
		'_sonix_server_key',
		'_sonix_server_name',
		'_sonix_duration',
		'_sonix_tagline',
		'_sonix_sales_count',
		'_sonix_stream_quality',
		'_sonix_supported_devices',
		'_sonix_cert_id',
	);
	foreach ( $fields as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
		}
	}
}
add_action( 'woocommerce_process_product_meta', 'sonix_wc_save_product_custom_fields' );

/**
 * Set SAR display currency symbol to "ر.س" cleanly when WooCommerce currency is SAR.
 */
function sonix_sar_currency_symbol( $currency_symbol, $currency ) {
	if ( 'SAR' === $currency ) {
		return 'ر.س';
	}
	return $currency_symbol;
}
add_filter( 'woocommerce_currency_symbol', 'sonix_sar_currency_symbol', 10, 2 );
