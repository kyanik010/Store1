<?php
/**
 * SONIX Theme Footer
 *
 * @package SONIX_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonix_wa_number        = sonix_get_wa_number();
$sonix_footer_about     = sonix_get_option( 'sonix_footer_about', 'الوجهة الأولى للحصول على أفضل اشتراكات IPTV والخدمات الرقمية. تفعيل فوري وضمان شامل طوال مدة الاشتراك ⚡' );
$sonix_freelance_title  = sonix_get_option( 'sonix_freelance_title', 'وثيقة العمل الحر' );
$sonix_freelance_num    = sonix_get_option( 'sonix_freelance_number', 'FL-306169469' );
$sonix_copyright        = sonix_get_option( 'sonix_copyright_text', 'SONIX — SONIX' );
$sonix_show_payments    = sonix_get_option( 'sonix_show_payment_badges', true );
$sonix_show_live_review = sonix_get_option( 'sonix_show_live_review_popup', false );
$sonix_guide_url        = sonix_get_page_url_by_slug( 'activation-guide', '/activation-guide/' );
?>
</main>

<?php
if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) :
	?>
	<footer class="store-footer">
		<div class="footer-inner">
			<div class="container">
				<div class="footer-grid">
					<div class="footer-col">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-brand-badge" title="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
							<img src="<?php echo esc_url( sonix_get_logo_url() ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="brand-main-logo" style="height:54px; width:auto; max-width:200px;">
						</a>

						<p class="footer-about-text"><?php echo esc_html( $sonix_footer_about ); ?></p>

						<?php if ( $sonix_show_payments ) : ?>
							<div class="payment-section">
								<div class="payment-label"><?php esc_html_e( 'وسائل الدفع المعتمدة', 'sonix-theme' ); ?></div>
								<div class="payment-icons">
									<div class="payment-badge-pill" title="Apple Pay">
										<img src="<?php echo esc_url( sonix_asset_url( 'images/payments/apple-pay.svg' ) ); ?>" alt="Apple Pay">
									</div>
									<div class="payment-badge-pill" title="stc pay">
										<img src="<?php echo esc_url( sonix_asset_url( 'images/payments/stc-pay.svg' ) ); ?>" alt="stc pay">
									</div>
									<div class="payment-badge-pill" title="Bank Transfer - تحويل بنكي">
										<img src="<?php echo esc_url( sonix_asset_url( 'images/payments/bank-transfer.svg' ) ); ?>" alt="Bank Transfer">
									</div>
									<div class="payment-badge-pill" title="Visa">
										<img src="<?php echo esc_url( sonix_asset_url( 'images/payments/visa.svg' ) ); ?>" alt="Visa">
									</div>
									<div class="payment-badge-pill" title="Mastercard">
										<img src="<?php echo esc_url( sonix_asset_url( 'images/payments/mastercard.svg' ) ); ?>" alt="Mastercard">
									</div>
									<div class="payment-badge-pill" title="mada - مدى">
										<img src="<?php echo esc_url( sonix_asset_url( 'images/payments/mada.svg' ) ); ?>" alt="mada">
									</div>
								</div>
							</div>
						<?php endif; ?>
					</div>

					<div class="footer-col">
						<h3><i class="fas fa-compass"></i> <?php esc_html_e( 'روابط سريعة', 'sonix-theme' ); ?></h3>
						<?php if ( has_nav_menu( 'footer_quick' ) ) : ?>
							<?php
							wp_nav_menu(
								array(
									'theme_location' => 'footer_quick',
									'container'      => false,
									'menu_class'     => 'footer-links',
									'depth'          => 1,
									'link_before'    => '<i class="fas fa-chevron-right"></i> ',
								)
							);
							?>
						<?php else : ?>
							<div class="footer-links">
								<a href="<?php echo esc_url( sonix_get_page_url_by_slug( 'categories', '/categories/' ) ); ?>"><i class="fas fa-chevron-right"></i> الأقسام والتصنيفات</a>
								<a href="<?php echo esc_url( sonix_get_page_url_by_slug( 'offers', '/offers/' ) ); ?>"><i class="fas fa-chevron-right"></i> العروض والخصومات</a>
								<a href="<?php echo esc_url( sonix_get_page_url_by_slug( 'about', '/about/' ) ); ?>"><i class="fas fa-chevron-right"></i> من نحن</a>
								<a href="<?php echo esc_url( sonix_get_page_url_by_slug( 'contact', '/contact/' ) ); ?>"><i class="fas fa-chevron-right"></i> تواصل معنا</a>
								<a href="<?php echo esc_url( sonix_get_page_url_by_slug( 'faq', '/faq/' ) ); ?>"><i class="fas fa-chevron-right"></i> الأسئلة الشائعة</a>
							</div>
						<?php endif; ?>
					</div>

					<div class="footer-col">
						<h3><i class="fas fa-layer-group"></i> <?php esc_html_e( 'روابط تهمك', 'sonix-theme' ); ?></h3>
						<?php if ( has_nav_menu( 'footer_important' ) ) : ?>
							<?php
							wp_nav_menu(
								array(
									'theme_location' => 'footer_important',
									'container'      => false,
									'menu_class'     => 'footer-links',
									'depth'          => 1,
									'link_before'    => '<i class="fas fa-chevron-right"></i> ',
								)
							);
							?>
						<?php else : ?>
							<div class="footer-links">
								<a href="<?php echo esc_url( $sonix_guide_url . '#receiver' ); ?>"><i class="fas fa-chevron-right"></i> طريقة التفعيل للشاشات الاندرويد واجهزة الشاومي</a>
								<a href="<?php echo esc_url( $sonix_guide_url . '#lg-samsung' ); ?>"><i class="fas fa-chevron-right"></i> طريقة التفعيل لشاشات LG وسامسونج</a>
								<a href="<?php echo esc_url( $sonix_guide_url . '#iphone-ipad' ); ?>"><i class="fas fa-chevron-right"></i> طريقة التفعيل للايفون والايباد</a>
								<a href="<?php echo esc_url( $sonix_guide_url . '#apple-tv' ); ?>"><i class="fas fa-chevron-right"></i> برامج التشغيل لاجهزة APPLE TV وماك بوك</a>
								<a href="<?php echo esc_url( $sonix_guide_url . '#android-phone' ); ?>"><i class="fas fa-chevron-right"></i> طريقة التفعيل لجوالات الاندرويد</a>
								<a href="<?php echo esc_url( $sonix_guide_url . '#playstation' ); ?>"><i class="fas fa-chevron-right"></i> طريقة تشغيل الاشتراك على اجهزة البلايستيشن والاكس بوكس</a>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>

			<div class="footer-divider"></div>

			<div class="container">
				<div class="footer-freelance-row">
					<div class="freelance-badge" title="<?php echo esc_attr( $sonix_freelance_title . ' - ' . $sonix_freelance_num ); ?>">
						<div class="freelance-text">
							<span class="freelance-title"><?php echo esc_html( $sonix_freelance_title ); ?></span>
							<span class="freelance-number"><?php echo esc_html( $sonix_freelance_num ); ?></span>
						</div>
						<div class="freelance-logo">
							<img src="<?php echo esc_url( sonix_asset_url( 'images/brands/freelance-badge.png' ) ); ?>" alt="<?php echo esc_attr( $sonix_freelance_title ); ?>" loading="lazy">
						</div>
					</div>
				</div>

				<div class="footer-divider" style="margin: 0 0 0;"></div>

				<div class="footer-bottom" style="justify-content: center; text-align: center;">
					<div class="footer-bottom-copy" style="justify-content: center;">
						<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?></span>
						<strong><?php echo esc_html( $sonix_copyright ); ?></strong>
						<span style="color:#334155;">•</span>
						<span><?php esc_html_e( 'جميع الحقوق محفوظة', 'sonix-theme' ); ?></span>
					</div>
				</div>
			</div>
		</div>
	</footer>
<?php endif; ?>

<a href="<?php echo esc_url( 'https://wa.me/' . $sonix_wa_number ); ?>" target="_blank" rel="noopener" class="whatsapp-float" title="<?php esc_attr_e( 'واتساب', 'sonix-theme' ); ?>">
	<i class="fab fa-whatsapp"></i>
</a>

<button class="back-to-top" id="backToTop" onclick="window.scrollTo({top:0,behavior:'smooth'})" title="<?php esc_attr_e( 'للأعلى', 'sonix-theme' ); ?>">
	<i class="fas fa-chevron-up"></i>
</button>

<?php if ( $sonix_show_live_review ) : ?>
	<div class="live-review-popup" id="liveReviewPopup" aria-live="polite">
		<button class="live-review-close" onclick="this.parentElement.style.display='none'" title="إغلاق">&times;</button>
		<div class="live-review-header">
			<div class="live-review-avatar" id="lrAvatar">ع</div>
			<div class="live-review-name" id="lrName">عبدالله آل الحارث</div>
		</div>
		<div class="live-review-body">
			<div class="live-review-content">
				<div class="live-review-rating">
					<span class="live-review-stars">
						<i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
					</span>
					<span class="live-review-heart">❤️</span>
				</div>
				<p class="live-review-text" id="lrText">انصح فيه بقوه خدمة مميزه على مدار الساعه وتعامل راقي وسريع</p>
			</div>
			<div class="live-review-badge-icon"><i class="fas fa-shield-alt"></i></div>
		</div>
		<div class="live-review-footer">
			<span class="live-review-time" id="lrTime">منذ دقيقتين</span>
			<span class="live-review-verified"><i class="fas fa-check-circle"></i> عملية شراء موثقة</span>
		</div>
	</div>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
