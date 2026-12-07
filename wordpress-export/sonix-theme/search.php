<?php
/**
 * Search Results Template
 *
 * @package SONIX_Theme
 */

get_header();
?>
<div class="sonix-page">
	<section class="sonix-page-hero">
		<h1><?php printf( esc_html__( 'نتائج البحث عن: %s', 'sonix-theme' ), esc_html( get_search_query() ) ); ?></h1>
		<p><?php esc_html_e( 'تصفح اشتراكات السيرفرات والباقات المطابقة لبحثك', 'sonix-theme' ); ?></p>
	</section>

	<?php if ( have_posts() ) : ?>
		<div class="sonix-products-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				if ( 'product' === get_post_type() && function_exists( 'wc_get_product' ) ) :
					$wc_product = wc_get_product( get_the_ID() );
					sonix_render_creative_product_card( $wc_product );
				else :
					?>
					<article class="sonix-info-card">
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<p><?php echo wp_kses_post( get_the_excerpt() ); ?></p>
					</article>
					<?php
				endif;
			endwhile;
			?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<div class="sonix-info-card" style="text-align:center;">
			<h3><?php esc_html_e( 'لا توجد نتائج مطابقة لبحثك', 'sonix-theme' ); ?></h3>
			<p><?php esc_html_e( 'جرّب البحث باسم السيرفر (نيو، فولتشر، 4KLike، فالكون، Xline) أو استعرض جميع الاشتراكات.', 'sonix-theme' ); ?></p>
			<a href="<?php echo esc_url( sonix_get_products_page_url() ); ?>" class="sonix-button"><?php esc_html_e( 'عرض جميع الاشتراكات', 'sonix-theme' ); ?></a>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
