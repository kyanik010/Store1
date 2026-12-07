<?php
/**
 * Archive Template
 *
 * @package SONIX_Theme
 */

get_header();
?>
<div class="sonix-page">
	<section class="sonix-page-hero">
		<h1><?php the_archive_title(); ?></h1>
		<?php if ( get_the_archive_description() ) : ?>
			<p><?php echo wp_kses_post( get_the_archive_description() ); ?></p>
		<?php endif; ?>
	</section>

	<?php if ( have_posts() ) : ?>
		<div class="sonix-page-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'sonix-info-card' ); ?>>
					<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<p><?php echo wp_kses_post( get_the_excerpt() ); ?></p>
					<a href="<?php the_permalink(); ?>" class="sonix-button sonix-button-outline"><?php esc_html_e( 'عرض التفاصيل', 'sonix-theme' ); ?></a>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
