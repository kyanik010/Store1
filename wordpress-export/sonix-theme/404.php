<?php
/**
 * 404 Not Found Template
 *
 * @package SONIX_Theme
 */

get_header();
?>
<div class="sonix-page">
	<section class="sonix-page-hero">
		<h1>404 — <?php esc_html_e( 'الصفحة غير موجودة', 'sonix-theme' ); ?></h1>
		<p><?php esc_html_e( 'عذرًا، الصفحة التي تبحث عنها غير متوفرة أو تم نقلها.', 'sonix-theme' ); ?></p>
	</section>
	<div class="sonix-info-card" style="text-align:center; max-width:560px; margin:0 auto;">
		<p><?php esc_html_e( 'يمكنك العودة للصفحة الرئيسية أو تصفح جميع اشتراكات SONIX.', 'sonix-theme' ); ?></p>
		<div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap; margin-top:16px;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="sonix-button"><?php esc_html_e( 'الصفحة الرئيسية', 'sonix-theme' ); ?></a>
			<a href="<?php echo esc_url( sonix_get_products_page_url() ); ?>" class="sonix-button sonix-button-outline"><?php esc_html_e( 'جميع الاشتراكات', 'sonix-theme' ); ?></a>
		</div>
	</div>
</div>
<?php
get_footer();
