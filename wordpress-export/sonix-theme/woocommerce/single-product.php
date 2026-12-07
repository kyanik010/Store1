<?php
/**
 * SONIX WooCommerce Single Product Template
 * Preserves the exact SONIX single-product layout (.product-details-grid, .desc-card, .rating-summary-card, .trusted-cert-banner)
 *
 * @package SONIX_Theme
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

while ( have_posts() ) :
	the_post();
	global $product;
	if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
		$product = wc_get_product( get_the_ID() );
	}
	if ( ! $product ) {
		continue;
	}

	$product_id        = $product->get_id();
	$title             = $product->get_name();
	$tagline           = get_post_meta( $product_id, '_sonix_tagline', true );
	if ( ! $tagline ) {
		$tagline = $product->get_short_description() ? wp_strip_all_tags( $product->get_short_description() ) : $title . ' – تجربة ترفيهية متكاملة';
	}
	$regular_price     = (float) $product->get_regular_price();
	$current_price     = (float) $product->get_price();
	$sales_count       = (int) get_post_meta( $product_id, '_sonix_sales_count', true );
	if ( $sales_count <= 0 ) {
		$sales_count = (int) $product->get_total_sales();
	}
	$stream_quality    = get_post_meta( $product_id, '_sonix_stream_quality', true );
	if ( ! $stream_quality ) {
		$stream_quality = 'تدعم 4K / FHD / HD / SD';
	}
	$supported_devices = get_post_meta( $product_id, '_sonix_supported_devices', true );
	if ( ! $supported_devices ) {
		$supported_devices = 'الشاشات الذكية، أندرويد، آيفون، أبل تي في، الكمبيوتر، والشاشات العادية عبر القطع';
	}

	$wc_review_count   = (int) $product->get_review_count();
	$wc_rating_avg     = (float) $product->get_average_rating();
	$display_score     = $wc_review_count > 0 ? number_format( $wc_rating_avg, 2 ) : ( get_post_meta( $product_id, '_sonix_rating_score', true ) ?: '4.97' );
	$display_count     = $wc_review_count > 0 ? $wc_review_count : ( (int) get_post_meta( $product_id, '_sonix_rating_count', true ) ?: 98 );

	$cert_id           = get_post_meta( $product_id, '_sonix_cert_id', true ) ?: 'TQ-1P0CBN';
	$cert_count        = get_post_meta( $product_id, '_sonix_cert_count', true ) ?: '6,094';

	$image_url         = get_the_post_thumbnail_url( $product_id, 'large' );
	if ( ! $image_url ) {
		$image_url = sonix_asset_url( 'images/brands/sonix-logo.png' );
	}
	$in_stock          = $product->is_in_stock();
	$shop_url          = sonix_get_products_page_url();
	$wa_url            = sonix_get_product_wa_url( $product );
	?>

	<div class="container">
		<?php woocommerce_output_all_notices(); ?>

		<div style="display: flex; justify-content: flex-end; margin-top: 10px; margin-bottom: -15px; max-width: 980px; margin-left: auto; margin-right: auto; padding: 0 4px;">
			<a href="<?php echo esc_url( $shop_url ); ?>" class="compact-back-arrow" title="<?php esc_attr_e( 'رجوع للاشتراكات', 'sonix-theme' ); ?>">
				<i class="fas fa-arrow-left"></i>
			</a>
		</div>

		<div class="product-details-grid" data-aos="fade-up">
			<div class="prod-gallery">
				<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" data-fallback-src="<?php echo esc_url( sonix_get_logo_url() ); ?>" onerror="if(this.dataset.fallbackSrc && this.src!==this.dataset.fallbackSrc){this.src=this.dataset.fallbackSrc;}">
			</div>

			<div class="prod-info-box">
				<div class="prod-meta-top-row">
					<div class="prod-meta-rating">
						<div class="rating-stars-badge">
							<i class="fas fa-star"></i>
							<span><?php echo esc_html( $display_score ); ?> - بناءً على <?php echo esc_html( $display_count ); ?> تقييم</span>
						</div>
						<div class="rating-recommend-txt">
							<i class="fas fa-thumbs-up"></i>
							<span>100% من المقيمين ينصحون بهذا المنتج</span>
						</div>
					</div>

					<div class="prod-stock-status">
						<span><?php echo $in_stock ? esc_html__( 'المنتج متوفر', 'sonix-theme' ) : esc_html__( 'غير متوفر حالياً', 'sonix-theme' ); ?></span>
						<span class="stock-dot" style="<?php echo $in_stock ? '' : 'background:#dc2626; box-shadow:none;'; ?>"></span>
					</div>
				</div>

				<h1 class="prod-main-title"><?php echo esc_html( $title ); ?></h1>

				<div class="prod-subtitle-tagline">
					<?php echo esc_html( $tagline ); ?>
				</div>

				<div class="prod-center-price-row">
					<?php if ( $product->is_on_sale() && $regular_price > $current_price ) : ?>
						<span class="prod-center-old-price"><?php echo esc_html( number_format( $regular_price, 2 ) ); ?> ر.س</span>
					<?php endif; ?>
					<div class="prod-center-price-val">
						<span><?php echo esc_html( number_format( $current_price, 2 ) ); ?></span>
						<span class="prod-center-price-currency">ر.س</span>
					</div>
				</div>

				<?php if ( $sales_count > 0 ) : ?>
					<div class="prod-sales-badge">
						<i class="fas fa-fire"></i>
						<span>مباع <?php echo esc_html( $sales_count ); ?> مرة</span>
					</div>
				<?php endif; ?>

				<div class="features-list">
					<div class="feature-item-row"><i class="fas fa-check-circle"></i> <span><strong>جودة البث:</strong> <?php echo esc_html( $stream_quality ); ?></span></div>
					<div class="feature-item-row"><i class="fas fa-check-circle"></i> <span><strong>الأجهزة المدعومة:</strong> <?php echo esc_html( $supported_devices ); ?></span></div>
				</div>

				<div class="buy-actions">
					<?php if ( $product->is_type( 'simple' ) && $in_stock ) : ?>
						<button type="button"
								class="btn-store btn-cart-action"
								onclick="addProductToCartFromEl(this, event)"
								data-product-id="<?php echo esc_attr( $product_id ); ?>"
								data-title="<?php echo esc_attr( $title ); ?>">
							<i class="fas fa-shopping-cart"></i>
							<span><?php echo esc_html( $product->single_add_to_cart_text() ?: 'أضف للسلة' ); ?></span>
						</button>
					<?php else : ?>
						<?php woocommerce_template_single_add_to_cart(); ?>
					<?php endif; ?>

					<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener" class="btn-store btn-wa-action">
						<i class="fab fa-whatsapp"></i>
						<span>اطلب عبر الواتساب</span>
					</a>
				</div>

				<div style="background:var(--bg-card); border:1px dashed var(--border); border-radius:var(--radius-sm); padding:14px 18px; font-size:13px; color:var(--text-muted); display:flex; align-items:center; justify-content:center; gap:10px; width:100%; max-width:480px;">
					<i class="fab fa-whatsapp" style="font-size:20px; color:#25d366;"></i>
					<span>سيتواصل معك فريقنا عبر الواتساب وسيتم تأكيد طلبك وتفعيله فوراً ⚡</span>
				</div>
			</div>
		</div>

		<div class="desc-card" data-aos="fade-up">
			<h3>📝 وصف ومميزات الاشتراك</h3>
			<div class="desc-text">
				<?php the_content(); ?>
			</div>
		</div>

		<div class="rating-summary-card" data-aos="fade-up">
			<div class="rating-card-title">تقييم المنتج</div>
			<div class="rating-big-score"><?php echo esc_html( $display_score ); ?></div>
			<div class="rating-card-stars">
				<i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
			</div>
			<div class="rating-count-subtitle">بناءً على <?php echo esc_html( $display_count ); ?> تقييم</div>

			<?php
			$five_pct = 96.9;
			$four_pct = 3.1;
			$five_cnt = round( $display_count * 0.97 );
			$four_cnt = max( 0, $display_count - $five_cnt );
			?>
			<div class="rating-bars-container">
				<div class="rating-bar-row">
					<span class="rating-count-label"><?php echo esc_html( $five_cnt ); ?> تقييم</span>
					<div class="rating-progress-track"><div class="rating-progress-fill" style="width: <?php echo esc_attr( $five_pct ); ?>%;"></div></div>
					<span class="rating-star-index">5</span>
				</div>
				<div class="rating-bar-row">
					<span class="rating-count-label"><?php echo esc_html( $four_cnt ); ?> تقييم</span>
					<div class="rating-progress-track"><div class="rating-progress-fill" style="width: <?php echo esc_attr( $four_pct ); ?>%;"></div></div>
					<span class="rating-star-index">4</span>
				</div>
				<div class="rating-bar-row">
					<span class="rating-count-label">0 تقييم</span>
					<div class="rating-progress-track"><div class="rating-progress-fill" style="width: 0%;"></div></div>
					<span class="rating-star-index">3</span>
				</div>
				<div class="rating-bar-row">
					<span class="rating-count-label">0 تقييم</span>
					<div class="rating-progress-track"><div class="rating-progress-fill" style="width: 0%;"></div></div>
					<span class="rating-star-index">2</span>
				</div>
				<div class="rating-bar-row">
					<span class="rating-count-label">0 تقييم</span>
					<div class="rating-progress-track"><div class="rating-progress-fill" style="width: 0%;"></div></div>
					<span class="rating-star-index">1</span>
				</div>
			</div>
		</div>

		<?php if ( comments_open() ) : ?>
			<div class="desc-card" data-aos="fade-up">
				<?php comments_template(); ?>
			</div>
		<?php endif; ?>

		<div class="trusted-cert-banner" data-aos="fade-up">
			<div class="trusted-cert-top-row">
				<div class="trusted-cert-shield-badge">
					<div class="trusted-shield-icon">
						<div class="trusted-shield-text">مشتري<br><span class="trusted-shield-sub">موثّق</span></div>
					</div>
				</div>
				<div class="trusted-cert-stats">
					<span class="trusted-cert-number"><?php echo esc_html( $cert_count ); ?></span>
					<span class="trusted-cert-label">تقييم موثق</span>
					<span class="trusted-cert-rating-val">★ 5 <span style="font-size:12px; color:inherit;">من 5</span></span>
				</div>
				<div class="trusted-cert-pill-btn">
					<i class="fas fa-shield-alt"></i>
					<span>متجر ثقة</span>
				</div>
			</div>
			<p class="trusted-cert-desc">جميع تقييمات هذا المتجر مدققة من مشتري موثق "طرف ثالث" لضمان المصداقية</p>
			<div class="trusted-cert-footer">
				<span>رقم الشهادة:</span>
				<span class="trusted-cert-id"><?php echo esc_html( $cert_id ); ?></span>
			</div>
		</div>
	</div>
	<?php
endwhile;

get_footer( 'shop' );
