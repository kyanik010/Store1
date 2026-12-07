<?php
/**
 * SONIX WooCommerce Product Archive (Shop / Server / Category)
 *
 * @package SONIX_Theme
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

$shop_url       = sonix_get_products_page_url();
$active_server  = isset( $_GET['server'] ) ? sanitize_title( wp_unslash( $_GET['server'] ) ) : '';
$active_dev     = isset( $_GET['category'] ) ? sanitize_title( wp_unslash( $_GET['category'] ) ) : '';
$search_q       = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : get_search_query();

$server_pills = array(
	''        => 'جميع السيرفرات',
	'neo'     => 'نيو (Neo)',
	'vulture' => 'فولتشر (Vulture)',
	'4klike'  => '4KLike',
	'falcon'  => 'فالكون (Falcon)',
	'xline'   => 'Xline',
);

$device_pills = array(
	''         => 'كل الأجهزة',
	'android'  => 'الأندرويد',
	'apple'    => 'آبل والآيفون',
	'smart-tv' => 'Smart TV & PC',
);

// Build custom query when URL filter params (?server=, ?category=, ?q=) are provided
$use_custom_query = ( '' !== $active_server || '' !== $active_dev || '' !== $search_q );
$paged            = max( 1, get_query_var( 'paged' ) );

if ( $use_custom_query ) {
	$tax_query = array( 'relation' => 'AND' );
	if ( $active_server ) {
		$tax_query[] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'slug',
			'terms'    => $active_server,
		);
	}
	if ( $active_dev ) {
		$tax_query[] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'slug',
			'terms'    => $active_dev,
		);
	}
	$args = array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => 24,
		'paged'          => $paged,
		'tax_query'      => $tax_query,
	);
	if ( $search_q ) {
		$args['s'] = $search_q;
	}
	$products_query = new WP_Query( $args );
} else {
	global $wp_query;
	$products_query = $wp_query;
}
?>

<div class="sonix-page">
	<section class="sonix-page-hero" data-aos="fade-down">
		<h1><?php is_product_category() ? single_cat_title() : esc_html_e( 'جميع المنتجات', 'sonix-theme' ); ?></h1>
		<p><?php esc_html_e( 'تصفح اشتراكات البث الرقمي واختر الباقة المناسبة لك مع تفعيل فوري وضمان شامل', 'sonix-theme' ); ?></p>
	</section>

	<div class="sonix-shop-filter-bar" data-aos="fade-up">
		<div class="sonix-filter-pills">
			<?php foreach ( $server_pills as $slug => $label ) : ?>
				<?php
				$url       = $slug ? add_query_arg( 'server', $slug, remove_query_arg( 'paged', $shop_url ) ) : remove_query_arg( array( 'server', 'paged' ), $shop_url );
				$is_active = ( $active_server === $slug ) || ( is_product_category( $slug ) && '' !== $slug );
				?>
				<a href="<?php echo esc_url( $url ); ?>" class="sonix-filter-pill <?php echo $is_active ? 'is-active' : ''; ?>">
					<?php echo esc_html( $label ); ?>
				</a>
			<?php endforeach; ?>
		</div>

		<div class="sonix-filter-pills">
			<?php foreach ( $device_pills as $dslug => $dlabel ) : ?>
				<?php
				$durl = $dslug ? add_query_arg( 'category', $dslug, $shop_url ) : remove_query_arg( 'category', $shop_url );
				if ( $active_server && $dslug ) {
					$durl = add_query_arg( 'server', $active_server, $durl );
				}
				?>
				<a href="<?php echo esc_url( $durl ); ?>" class="sonix-filter-pill <?php echo $active_dev === $dslug && '' !== $dslug ? 'is-active' : ''; ?>">
					<?php echo esc_html( $dlabel ); ?>
				</a>
			<?php endforeach; ?>
		</div>
	</div>

	<div class="sonix-section-title">
		<h2><?php esc_html_e( 'جميع الاشتراكات', 'sonix-theme' ); ?></h2>
		<p><?php esc_html_e( 'اختر من السيرفرات والباقات المتاحة', 'sonix-theme' ); ?></p>
	</div>

	<?php if ( $products_query->have_posts() ) : ?>
		<div class="server-products-grid" style="grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));">
			<?php
			while ( $products_query->have_posts() ) :
				$products_query->the_post();
				$wc_product = wc_get_product( get_the_ID() );
				sonix_render_creative_product_card( $wc_product );
			endwhile;
			?>
		</div>

		<div class="sonix-wc-pagination">
			<?php
			echo paginate_links(
				array(
					'total'   => $products_query->max_num_pages,
					'current' => $paged,
					'type'    => 'list',
				)
			);
			?>
		</div>
		<?php
		if ( $use_custom_query ) {
			wp_reset_postdata();
		}
		?>
	<?php else : ?>
		<div class="sonix-info-card" style="text-align:center;">
			<h3><?php esc_html_e( 'لا توجد اشتراكات مطابقة للبحث حالياً', 'sonix-theme' ); ?></h3>
			<p><?php esc_html_e( 'جرّب البحث باسم السيرفر (نيو، فولتشر، 4KLike، فالكون، Xline) أو استعرض جميع الباقات.', 'sonix-theme' ); ?></p>
			<a href="<?php echo esc_url( $shop_url ); ?>" class="sonix-button" style="margin-top:8px;"><?php esc_html_e( 'عرض كل الاشتراكات', 'sonix-theme' ); ?></a>
		</div>
	<?php endif; ?>
</div>

<?php
get_footer( 'shop' );
