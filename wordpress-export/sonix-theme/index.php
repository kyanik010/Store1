<?php
/**
 * Main Index Fallback Template
 *
 * @package SONIX_Theme
 */

get_header();
?>
<div class="sonix-page">
	<?php if ( have_posts() ) : ?>
		<div class="sonix-page-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'sonix-info-card' ); ?>>
					<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<p><?php echo wp_kses_post( get_the_excerpt() ); ?></p>
					<a href="<?php the_permalink(); ?>" class="sonix-button sonix-button-outline"><?php esc_html_e( 'عرض المزيد', 'sonix-theme' ); ?></a>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<div class="sonix-info-card" style="text-align:center;">
			<h2><?php esc_html_e( 'لا توجد محتويات متاحة حالياً', 'sonix-theme' ); ?></h2>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="sonix-button"><?php esc_html_e( 'العودة للرئيسية', 'sonix-theme' ); ?></a>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
