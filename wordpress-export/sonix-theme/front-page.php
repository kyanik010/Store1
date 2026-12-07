<?php
/**
 * SONIX Front Page Template
 * Uses Elementor content when built with Elementor; falls back to full dynamic WooCommerce storefront sections.
 *
 * @package SONIX_Theme
 */

get_header();

$post_id        = get_queried_object_id();
$el_mode        = $post_id ? get_post_meta( $post_id, '_elementor_edit_mode', true ) : '';
$el_data_raw    = $post_id ? get_post_meta( $post_id, '_elementor_data', true ) : '';
$el_decoded     = is_string( $el_data_raw ) ? json_decode( $el_data_raw, true ) : null;
$has_el_data    = is_array( $el_decoded ) && count( $el_decoded ) > 0;
$is_el_preview  = isset( $_GET['elementor-preview'] ) || ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->preview && \Elementor\Plugin::$instance->preview->is_preview_mode() );
$rendered_el    = false;

if ( is_singular() && 'builder' === $el_mode && ( $has_el_data || $is_el_preview ) ) :
	ob_start();
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	$el_html = ob_get_clean();
	if ( $is_el_preview || '' !== trim( wp_strip_all_tags( $el_html, true ) ) || false !== strpos( $el_html, '<img' ) || false !== strpos( $el_html, '<section' ) ) :
		echo $el_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		$rendered_el = true;
	endif;
endif;

if ( ! $rendered_el ) :
	$shop_url = sonix_get_products_page_url();
	$servers  = array(
		array(
			'slug'    => 'neo',
			'title'   => 'اشتراكات نيو',
			'name'    => 'اشتراك نيو',
			'tagline' => 'بث مستقر وجودة 4K ⚡',
			'sub'     => 'الجودة عالية 4K حقيقي وثبات فائق',
			'desc'    => 'سيرفر نيو الشهير للأجهزة الضعيفة',
			'logo'    => sonix_asset_url( 'images/brands/neo-logo.png' ),
		),
		array(
			'slug'    => 'vulture',
			'title'   => 'اشتراكات فولتشر',
			'name'    => 'اشتراك فولتشر',
			'tagline' => 'بث مستقر وجودة 4K ⚡',
			'sub'     => 'ثبات فائق وجودة 4K على جميع الأجهزة',
			'desc'    => 'اشتراك فولتشر عالي الثبات والجودة، يضم آلاف القنوات المباشرة ومكتبة ضخمة من الأفلام والمسلسلات.',
			'logo'    => sonix_asset_url( 'images/brands/vulture-logo.png' ),
		),
		array(
			'slug'    => '4klike',
			'title'   => 'اشتراك 4KLike',
			'name'    => 'اشتراك 4KLike',
			'tagline' => 'الباقة الاقتصادية ثبات فائق وجودة عالية',
			'sub'     => 'الباقة الاقتصادية ثبات فائق وجودة عالية',
			'desc'    => 'الباقة الاقتصادية بثبات فائق وجودة عالية على جميع الأجهزة.',
			'logo'    => sonix_asset_url( 'images/brands/4klike-logo.png' ),
		),
		array(
			'slug'    => 'falcon',
			'title'   => 'اشتراكات فالكون',
			'name'    => 'اشتراك فالكون',
			'tagline' => 'بث مستقر وجودة 4K ⚡',
			'sub'     => 'ثبات فائق وجودة 4K على جميع الأجهزة',
			'desc'    => 'سيرفر عالي الثبات والجودة، يضم آلاف القنوات المباشرة ومكتبة ضخمة من الأفلام والمسلسلات 4K / FHD.',
			'logo'    => sonix_asset_url( 'images/brands/falcon-logo.png' ),
		),
		array(
			'slug'    => 'xline',
			'title'   => 'اشتراك Xline',
			'name'    => 'اشتراك Xline',
			'tagline' => 'الجودة عالية 4K حقيقي وثبات فائق',
			'sub'     => 'ثبات فائق وجودة 4K على جميع الأجهزة',
			'desc'    => 'سيرفر Xline للبث المباشر بجودة عالية وثبات فائق',
			'logo'    => sonix_asset_url( 'images/brands/xline-logo.png' ),
		),
	);
	?>
	<div class="hero-wide-container">
		<a href="<?php echo esc_url( $shop_url ); ?>" class="hero-graphic-banner" data-aos="fade-down" title="SONIX — تصفح الاشتراكات">
			<img src="<?php echo esc_url( sonix_asset_url( 'images/brands/sonix-hero.png' ) ); ?>" alt="SONIX — عالم الترفيه بين يديك" class="hero-graphic-img">
		</a>

		<div class="home-marquee-card" data-aos="fade-up" style="margin-top: 14px; margin-bottom: 8px;">
			<div class="top-bar-marquee">
				<div class="top-bar-track">
					<?php for ( $g = 0; $g < 2; $g++ ) : ?>
						<div class="top-bar-group"<?php echo 1 === $g ? ' aria-hidden="true"' : ''; ?>>
							<div class="top-bar-item highlight-item">
								<i class="fas fa-tag"></i>
								<span>كود الخصم: <span class="promo-code" data-coupon-code="IPTV10" onclick="if(typeof window.copyCouponCode==='function'){window.copyCouponCode(this.getAttribute('data-coupon-code'));}" title="انقر لنسخ الكود">IPTV10 <i class="fas fa-copy"></i></span> خصم 10% فوري</span>
							</div>
							<div class="top-bar-item"><i class="fas fa-bolt"></i><span>تفعيل فوري وآلي خلال ثوانٍ</span></div>
							<div class="top-bar-item"><i class="fas fa-shield-alt"></i><span>ضمان ذهبي شامل طوال فترة الاشتراك</span></div>
							<div class="top-bar-item"><i class="fas fa-headset"></i><span>دعم فني متواصل على مدار الساعة 24/7</span></div>
							<div class="top-bar-item"><i class="fas fa-users"></i><span>أكثر من +3,500 عميل يثقون بSONIX</span></div>
						</div>
					<?php endfor; ?>
				</div>
			</div>
		</div>
	</div>

	<section class="osma-server-section" data-aos="fade-up">
		<div class="container">
			<div class="osma-server-header">
				<h2 class="osma-server-title">اختر اشتراكك المفضل</h2>
				<p class="osma-server-sub">تصفح أقوى باقات البث الرقمي واستمتع بتفعيل فوري وثبات فائق 4K</p>
				<div class="osma-pointer-indicator" title="اختر اشتراكك من هنا">
					<i class="fas fa-hand-point-down"></i>
				</div>
			</div>

			<div class="osma-stage-container" id="osmaStageContainer">
				<div class="osma-floor-shadow"></div>
				<button type="button" class="osma-nav-btn prev" id="osmaPrevBtn" aria-label="السابق"><i class="fas fa-chevron-right"></i></button>
				<button type="button" class="osma-nav-btn next" id="osmaNextBtn" aria-label="التالي"><i class="fas fa-chevron-left"></i></button>
				<div class="osma-cards-cluster" id="osmaCardsCluster">
					<?php foreach ( $servers as $index => $srv ) : ?>
						<?php $srv_url = add_query_arg( 'server', $srv['slug'], $shop_url ); ?>
						<div class="osma-card-item"
							 data-index="<?php echo esc_attr( $index ); ?>"
							 data-pos="<?php echo 0 === $index ? '0' : 'back'; ?>"
							 data-name="<?php echo esc_attr( $srv['name'] ); ?>"
							 data-tagline="<?php echo esc_attr( $srv['tagline'] ); ?>"
							 data-desc="<?php echo esc_attr( $srv['desc'] ); ?>"
							 data-url="<?php echo esc_url( $srv_url ); ?>"
							 title="<?php echo esc_attr( $srv['name'] ); ?>">
							<div class="osma-logo-display">
								<img src="<?php echo esc_url( $srv['logo'] ); ?>" alt="<?php echo esc_attr( $srv['name'] ); ?>" class="osma-logo-img" data-fallback-src="<?php echo esc_url( sonix_get_logo_url() ); ?>" onerror="if(this.dataset.fallbackSrc && this.src!==this.dataset.fallbackSrc){this.src=this.dataset.fallbackSrc;}">
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="osma-info-box">
				<h3 class="osma-active-name" id="osmaActiveName"><?php echo esc_html( $servers[0]['name'] ); ?></h3>
				<div class="osma-active-tagline" id="osmaActiveTagline">
					<i class="fas fa-bolt"></i>
					<span id="osmaActiveTaglineText"><?php echo esc_html( $servers[0]['tagline'] ); ?></span>
				</div>
				<div class="osma-dots-wrap" id="osmaDotsWrap">
					<?php foreach ( $servers as $index => $srv ) : ?>
						<span class="osma-dot <?php echo 0 === $index ? 'active' : ''; ?>" data-target="<?php echo esc_attr( $index ); ?>"></span>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<?php foreach ( $servers as $srv ) : ?>
			<?php
			$term_obj      = taxonomy_exists( 'product_cat' ) ? get_term_by( 'slug', $srv['slug'], 'product_cat' ) : null;
			$display_title = ( $term_obj && ! is_wp_error( $term_obj ) && '' !== trim( $term_obj->name ) ) ? $term_obj->name : $srv['title'];
			$display_logo  = $srv['logo'];
			if ( $term_obj && ! is_wp_error( $term_obj ) ) {
				$term_thumb_id = get_term_meta( $term_obj->term_id, 'thumbnail_id', true );
				if ( $term_thumb_id ) {
					$term_img = wp_get_attachment_image_url( $term_thumb_id, 'medium' );
					if ( $term_img ) {
						$display_logo = $term_img;
					}
				}
			}

			$query_args = array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => 4,
				'orderby'        => 'menu_order date',
				'order'          => 'ASC',
				'no_found_rows'  => true,
				'tax_query'      => array(
					array(
						'taxonomy' => 'product_cat',
						'field'    => 'slug',
						'terms'    => $srv['slug'],
					),
				),
			);
			$srv_products = new WP_Query( $query_args );
			if ( ! $srv_products->have_posts() ) {
				wp_reset_postdata();
				continue;
			}
			?>
			<section class="server-showcase-section" data-aos="fade-up">
				<div class="container">
					<div class="server-showcase-header">
						<div class="server-showcase-logo-wrap">
							<img src="<?php echo esc_url( $display_logo ); ?>" alt="<?php echo esc_attr( $display_title ); ?>" class="server-showcase-logo-img">
						</div>
						<h2 class="server-showcase-title"><?php echo esc_html( $display_title ); ?></h2>
						<p class="server-showcase-sub"><?php echo esc_html( $srv['sub'] ); ?></p>
					</div>

					<div class="server-products-grid">
						<?php
						$rendered_cards = 0;
						while ( $srv_products->have_posts() ) :
							$srv_products->the_post();
							$wc_product = wc_get_product( get_the_ID() );
							if ( $wc_product && is_a( $wc_product, 'WC_Product' ) ) {
								sonix_render_creative_product_card( $wc_product );
								++$rendered_cards;
							}
						endwhile;
						wp_reset_postdata();
						$hidden_mobile = max( 0, $rendered_cards - 2 );
						?>
					</div>

					<?php if ( $hidden_mobile > 0 ) : ?>
						<div class="mobile-show-more-wrap">
							<button type="button" class="btn-mobile-show-more" aria-expanded="false" data-more-count="<?php echo esc_attr( $hidden_mobile ); ?>" onclick="if(typeof window.toggleServerProductsMobile==='function'){window.toggleServerProductsMobile(this);}">
								<span class="btn-more-text">عرض المزيد (<?php echo esc_html( $hidden_mobile ); ?>)</span>
								<i class="fas fa-chevron-down btn-more-icon"></i>
							</button>
						</div>
					<?php endif; ?>
				</div>
			</section>
		<?php endforeach; ?>
	<?php endif; ?>

	<section class="home-section">
		<div class="container">
			<div class="home-section-title" data-aos="fade-up">
				<div class="eyebrow"><i class="fas fa-route"></i> رحلة الشراء</div>
				<h2>كيف تشتري من SONIX؟</h2>
				<p>3 خطوات بسيطة وسريعة للحصول على اشتراكك</p>
			</div>
			<div class="how-section-wrap">
				<div class="how-grid" data-aos="fade-up" data-aos-delay="100">
					<div class="how-step">
						<div class="how-step-num">1</div>
						<div class="how-step-icon"><i class="fas fa-tv"></i></div>
						<div class="how-step-title">اختر اشتراكك</div>
						<div class="how-step-desc">تصفح باقاتنا الواسعة واختر ما يناسبك من IPTV والخدمات الرقمية</div>
					</div>
					<div class="how-step">
						<div class="how-step-num">2</div>
						<div class="how-step-icon"><i class="fas fa-credit-card"></i></div>
						<div class="how-step-title">ادفع بأمان</div>
						<div class="how-step-desc">ادفع بطريقتك المفضلة: مدى، فيزا، STC Pay، أو Apple Pay</div>
					</div>
					<div class="how-step how-step-active">
						<div class="how-step-num">3</div>
						<div class="how-step-icon"><i class="fas fa-bolt"></i></div>
						<div class="how-step-title">استمتع فوراً</div>
						<div class="how-step-desc">يُفعَّل اشتراكك فوراً بعد إتمام الطلب وتصلك بيانات التشغيل مباشرة</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="home-section" style="padding-top:0;">
		<div class="container">
			<div class="stats-section" data-aos="fade-up">
				<div class="stats-grid">
					<div class="stat-item"><div class="stat-icon-wrap"><i class="fas fa-users"></i></div><div class="stat-number"><span data-target="3500">3500</span><span class="stat-symbol">+</span></div><div class="stat-label">عميل راضٍ ومستمر</div></div>
					<div class="stat-item"><div class="stat-icon-wrap"><i class="fas fa-tv"></i></div><div class="stat-number"><span data-target="150">150</span><span class="stat-symbol">+</span></div><div class="stat-label">باقة واشتراك رقمي</div></div>
					<div class="stat-item"><div class="stat-icon-wrap"><i class="fas fa-star"></i></div><div class="stat-number"><span>4.9</span><span class="stat-symbol">★</span></div><div class="stat-label">متوسط تقييم الخدمة</div></div>
					<div class="stat-item"><div class="stat-icon-wrap"><i class="fas fa-headset"></i></div><div class="stat-number"><span>24</span><span class="stat-symbol">/7</span></div><div class="stat-label">ساعة دعم فني مباشر</div></div>
				</div>
			</div>
		</div>
	</section>

	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<?php
		$latest_query = new WP_Query(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => 10,
				'orderby'        => 'date',
				'order'          => 'DESC',
				'no_found_rows'  => true,
			)
		);
		if ( $latest_query->have_posts() ) :
			?>
			<section class="home-section" style="padding-top:0;">
				<div class="container">
					<div class="home-section-title" data-aos="fade-up" style="text-align:center; margin-bottom:32px;">
						<h2 style="font-size:clamp(24px, 3.8vw, 34px); font-weight:900; color:var(--text-main); margin-bottom:8px;">أحدث الاشتراكات المضافة</h2>
						<p style="font-size:15px; color:var(--text-muted); max-width:600px; margin:0 auto;">جديد السيرفرات والباقات الرقمية بأسعار تنافسية</p>
					</div>
					<div class="prod-showcase-wrapper" id="latestProductsShowcase" data-aos="fade-up" data-aos-delay="100">
						<button type="button" class="prod-nav-arrow prod-nav-prev" id="latestPrevBtn" aria-label="السابق"><i class="fas fa-chevron-right"></i></button>
						<button type="button" class="prod-nav-arrow prod-nav-next" id="latestNextBtn" aria-label="التالي"><i class="fas fa-chevron-left"></i></button>
						<div class="prod-coverflow-stage" id="latestCoverflowStage">
							<div class="prod-coverflow-track" id="latestCoverflowTrack">
								<?php
								$slide_idx = 0;
								while ( $latest_query->have_posts() ) :
									$latest_query->the_post();
									$wc_product = wc_get_product( get_the_ID() );
									?>
									<div class="prod-coverflow-slide" data-index="<?php echo esc_attr( $slide_idx ); ?>">
										<?php sonix_render_creative_product_card( $wc_product ); ?>
									</div>
									<?php
									++$slide_idx;
								endwhile;
								wp_reset_postdata();
								?>
							</div>
						</div>
						<div class="prod-coverflow-dots" id="latestCoverflowDots">
							<?php for ( $d = 0; $d < $slide_idx; $d++ ) : ?>
								<span class="prod-dot <?php echo 0 === $d ? 'active' : ''; ?>" data-index="<?php echo esc_attr( $d ); ?>"></span>
							<?php endfor; ?>
						</div>
					</div>
				</div>
			</section>
		<?php endif; ?>
	<?php endif; ?>
	<?php
endif;

get_footer();
