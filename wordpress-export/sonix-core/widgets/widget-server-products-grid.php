<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SONIX_Widget_Server_Products_Grid extends \Elementor\Widget_Base {
	public function get_name() {
		return 'sonix-server-products-grid';
	}
	public function get_title() {
		return __( 'شبكة منتجات السيرفر (WooCommerce)', 'sonix-core' );
	}
	public function get_icon() {
		return 'eicon-products';
	}
	public function get_categories() {
		return array( 'sonix-elements' );
	}

	private function get_wc_categories_options() {
		$opts = array( '' => __( 'جميع التصنيفات', 'sonix-core' ) );
		if ( taxonomy_exists( 'product_cat' ) ) {
			$terms = get_terms(
				array(
					'taxonomy'   => 'product_cat',
					'hide_empty' => false,
				)
			);
			if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
				foreach ( $terms as $term ) {
					$opts[ $term->slug ] = $term->name . ' (' . $term->slug . ')';
				}
			}
		}
		return $opts;
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_header',
			array(
				'label' => __( 'رأس قسم السيرفر', 'sonix-core' ),
			)
		);

		$this->add_control(
			'show_header',
			array(
				'label'   => __( 'إظهار شعار وعنوان السيرفر', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);

		$this->add_control(
			'server_logo',
			array(
				'label'     => __( 'شعار السيرفر', 'sonix-core' ),
				'type'      => \Elementor\Controls_Manager::MEDIA,
				'default'   => array(
					'url' => sonix_core_asset_url( 'images/brands/neo-logo.png' ),
				),
				'condition' => array( 'show_header' => 'yes' ),
			)
		);

		$this->add_control(
			'title',
			array(
				'label'     => __( 'عنوان القسم', 'sonix-core' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => 'اشتراكات نيو',
				'condition' => array( 'show_header' => 'yes' ),
			)
		);

		$this->add_control(
			'subtitle',
			array(
				'label'     => __( 'الوصف الفرعي', 'sonix-core' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => 'الجودة عالية 4K حقيقي وثبات فائق',
				'condition' => array( 'show_header' => 'yes' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_query',
			array(
				'label' => __( 'استعلام منتجات WooCommerce', 'sonix-core' ),
			)
		);

		$this->add_control(
			'category_slug',
			array(
				'label'   => __( 'التصنيف (اختر السيرفر)', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'options' => $this->get_wc_categories_options(),
				'default' => '',
			)
		);

		$this->add_control(
			'custom_category_slug',
			array(
				'label'       => __( 'أو اكتب Slug التصنيف يدويًا', 'sonix-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'placeholder' => 'neo / vulture / 4klike / falcon / xline',
			)
		);

		$this->add_control(
			'limit',
			array(
				'label'   => __( 'عدد الباقات المعروضة', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 4,
				'min'     => 1,
				'max'     => 24,
			)
		);

		$this->add_control(
			'orderby',
			array(
				'label'   => __( 'ترتيب المنتجات حسب', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'menu_order',
				'options' => array(
					'menu_order' => __( 'الترتيب الافتراضي', 'sonix-core' ),
					'date'       => __( 'الأحدث', 'sonix-core' ),
					'price'      => __( 'السعر', 'sonix-core' ),
					'title'      => __( 'الاسم', 'sonix-core' ),
				),
			)
		);

		$this->add_control(
			'order',
			array(
				'label'   => __( 'اتجاه الترتيب', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'ASC',
				'options' => array(
					'ASC'  => __( 'تصاعدي', 'sonix-core' ),
					'DESC' => __( 'تنازلي', 'sonix-core' ),
				),
			)
		);

		$this->add_control(
			'show_mobile_more',
			array(
				'label'   => __( 'إظهار زر عرض المزيد في الجوال', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => __( 'التنسيق والألوان', 'sonix-core' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => __( 'لون عنوان القسم', 'sonix-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .server-showcase-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'accent_color',
			array(
				'label'     => __( 'لون السعر', 'sonix-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .prod-current-price' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$cat_slug = ! empty( $settings['custom_category_slug'] ) ? sanitize_title( $settings['custom_category_slug'] ) : sanitize_title( $settings['category_slug'] );

		$args = array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => max( 1, (int) $settings['limit'] ),
			'orderby'        => sanitize_key( $settings['orderby'] ),
			'order'          => 'DESC' === strtoupper( $settings['order'] ) ? 'DESC' : 'ASC',
		);

		if ( 'price' === $settings['orderby'] ) {
			$args['orderby']  = 'meta_value_num';
			$args['meta_key'] = '_price';
		}

		if ( '' !== $cat_slug ) {
			$args['tax_query'] = array(
				array(
					'taxonomy' => 'product_cat',
					'field'    => 'slug',
					'terms'    => $cat_slug,
				),
			);
		}

		$query = new WP_Query( $args );
		?>
		<section class="server-showcase-section" data-aos="fade-up">
			<div class="container">
				<?php if ( 'yes' === $settings['show_header'] ) : ?>
					<?php
					$header_logo = ! empty( $settings['server_logo']['url'] ) ? $settings['server_logo']['url'] : '';
					$default_neo = sonix_core_asset_url( 'images/brands/neo-logo.png' );
					if ( '' !== $cat_slug && ( '' === $header_logo || $header_logo === $default_neo ) ) {
						$term_obj = get_term_by( 'slug', $cat_slug, 'product_cat' );
						if ( $term_obj && ! is_wp_error( $term_obj ) ) {
							$term_thumb_id = get_term_meta( $term_obj->term_id, 'thumbnail_id', true );
							if ( $term_thumb_id ) {
								$header_logo = wp_get_attachment_image_url( $term_thumb_id, 'medium' );
							}
						}
						if ( empty( $header_logo ) || $header_logo === $default_neo ) {
							$known_logos = array(
								'neo'     => 'images/brands/neo-logo.png',
								'vulture' => 'images/brands/vulture-logo.png',
								'4klike'  => 'images/brands/4klike-logo.png',
								'falcon'  => 'images/brands/falcon-logo.png',
								'xline'   => 'images/brands/xline-logo.png',
							);
							if ( isset( $known_logos[ $cat_slug ] ) ) {
								$header_logo = sonix_core_asset_url( $known_logos[ $cat_slug ] );
							}
						}
					}
					?>
					<div class="server-showcase-header">
						<?php if ( ! empty( $header_logo ) ) : ?>
							<div class="server-showcase-logo-wrap">
								<img src="<?php echo esc_url( $header_logo ); ?>" alt="<?php echo esc_attr( $settings['title'] ); ?>" class="server-showcase-logo-img">
							</div>
						<?php endif; ?>
						<h2 class="server-showcase-title"><?php echo esc_html( $settings['title'] ); ?></h2>
						<?php if ( ! empty( $settings['subtitle'] ) ) : ?>
							<p class="server-showcase-sub"><?php echo esc_html( $settings['subtitle'] ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( class_exists( 'WooCommerce' ) && $query->have_posts() ) : ?>
					<div class="server-products-grid">
						<?php
						while ( $query->have_posts() ) :
							$query->the_post();
							$wc_product = wc_get_product( get_the_ID() );
							sonix_core_render_product_card( $wc_product );
						endwhile;
						$count = (int) $query->post_count;
						wp_reset_postdata();
						?>
					</div>
					<?php if ( 'yes' === $settings['show_mobile_more'] && $count > 1 ) : ?>
						<div class="mobile-show-more-wrap">
							<button type="button" class="btn-mobile-show-more" data-more-count="<?php echo esc_attr( $count - 1 ); ?>" onclick="toggleServerProductsMobile(this)">
								<span class="btn-more-text">عرض المزيد (<?php echo esc_html( $count - 1 ); ?>)</span>
								<i class="fas fa-chevron-down btn-more-icon"></i>
							</button>
						</div>
					<?php endif; ?>
				<?php else : ?>
					<div class="sonix-notice" style="text-align:center;">
						<?php esc_html_e( 'لا توجد منتجات في هذا التصنيف بعد. قم باستيراد المنتجات من لوحة تحكم SONIX أو أضف منتجات في WooCommerce.', 'sonix-core' ); ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
