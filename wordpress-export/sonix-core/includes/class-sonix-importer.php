<?php
/**
 * SONIX One-Click WooCommerce & Elementor Setup Importer
 *
 * @package SONIX_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SONIX_Setup_Importer {
	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_post_sonix_run_import', array( $this, 'handle_import_request' ) );
		add_action( 'admin_notices', array( $this, 'maybe_show_setup_notice' ) );
	}

	public function maybe_show_setup_notice() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( isset( $_GET['page'] ) && 'sonix-setup' === $_GET['page'] ) {
			return;
		}
		if ( get_option( 'sonix_import_completed' ) ) {
			return;
		}
		$setup_url = admin_url( 'admin.php?page=sonix-setup' );
		?>
		<div class="notice notice-info is-dismissible" dir="rtl" style="padding:14px 18px; border-right:4px solid #c0392b;">
			<p style="font-size:14px; margin:0 0 8px;">
				<strong>متجر SONIX جاهز للتشغيل!</strong>
				لتعبئة الصفحة الرئيسية بالأقسام والمنتجات الـ 16 تلقائياً:
			</p>
			<a href="<?php echo esc_url( $setup_url ); ?>" class="button button-primary">فتح صفحة استيراد متجر SONIX</a>
		</div>
		<?php
	}

	public function add_admin_menu() {
		add_menu_page(
			__( 'تجهيز متجر SONIX', 'sonix-core' ),
			__( 'متجر SONIX', 'sonix-core' ),
			'manage_options',
			'sonix-setup',
			array( $this, 'render_admin_page' ),
			'dashicons-store',
			58
		);
	}

	private function sideload_theme_asset_image( $relative_asset_path, $title = '' ) {
		$rel = ltrim( str_replace( 'assets/', '', $relative_asset_path ), '/' );
		$src_file = get_template_directory() . '/assets/' . $rel;
		if ( ! file_exists( $src_file ) ) {
			return 0;
		}

		// Reuse existing attachment if imported before
		$existing = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'meta_key'       => '_sonix_source_asset',
				'meta_value'     => $rel,
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		if ( ! empty( $existing ) ) {
			return (int) $existing[0];
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$upload_dir = wp_upload_dir();
		$filename   = wp_unique_filename( $upload_dir['path'], basename( $src_file ) );
		$dest_file  = trailingslashit( $upload_dir['path'] ) . $filename;

		if ( ! @copy( $src_file, $dest_file ) ) {
			return 0;
		}

		$filetype = wp_check_filetype( $filename, null );
		$attach_id = wp_insert_attachment(
			array(
				'guid'           => trailingslashit( $upload_dir['url'] ) . $filename,
				'post_mime_type' => $filetype['type'],
				'post_title'     => $title ? $title : sanitize_file_name( $filename ),
				'post_content'   => '',
				'post_status'    => 'inherit',
			),
			$dest_file
		);

		if ( ! is_wp_error( $attach_id ) && $attach_id > 0 ) {
			add_filter( 'intermediate_image_sizes_advanced', '__return_empty_array', 999 );
			$attach_data = wp_generate_attachment_metadata( $attach_id, $dest_file );
			remove_filter( 'intermediate_image_sizes_advanced', '__return_empty_array', 999 );
			wp_update_attachment_metadata( $attach_id, $attach_data );
			update_post_meta( $attach_id, '_sonix_source_asset', $rel );
			return (int) $attach_id;
		}
		return 0;
	}

	private function find_existing_store_page( $slug, $title ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			return $page;
		}
		if ( 'home' === $slug && 'page' === get_option( 'show_on_front' ) ) {
			$front_id = (int) get_option( 'page_on_front' );
			if ( $front_id > 0 ) {
				$front_post = get_post( $front_id );
				if ( $front_post && 'page' === $front_post->post_type && 'trash' !== $front_post->post_status ) {
					return $front_post;
				}
			}
		}
		$by_title = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => array( 'publish', 'draft', 'private' ),
				'title'          => $title,
				'posts_per_page' => 1,
			)
		);
		if ( ! empty( $by_title ) ) {
			return $by_title[0];
		}
		return null;
	}

	public function handle_import_request() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'غير مصرح لك بهذا الإجراء.', 'sonix-core' ) );
		}
		check_admin_referer( 'sonix_import_action', 'sonix_import_nonce' );

		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( 300 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		}
		if ( function_exists( 'wp_raise_memory_limit' ) ) {
			wp_raise_memory_limit( 'admin' );
		}

		$summary = array(
			'categories' => 0,
			'products'   => 0,
			'coupons'    => 0,
			'pages'      => 0,
		);

		// 1. Set currency to SAR & publish store
		if ( class_exists( 'WooCommerce' ) ) {
			update_option( 'woocommerce_currency', 'SAR' );
			update_option( 'woocommerce_currency_pos', 'right_space' );
			update_option( 'woocommerce_coming_soon', 'no' );
		}

		// 2. Create Elementor-powered Store Pages FIRST so layout is never lost to timeouts
		$pages_map = array(
			'home' => array(
				'title' => 'الرئيسية',
				'tpl'   => 'home.json',
			),
			'categories' => array(
				'title' => 'الأقسام والتصنيفات',
				'tpl'   => 'categories.json',
			),
			'offers' => array(
				'title' => 'العروض والخصومات',
				'tpl'   => 'offers.json',
			),
			'activation-guide' => array(
				'title' => 'دليل التفعيل',
				'tpl'   => 'activation-guide.json',
			),
			'about' => array(
				'title' => 'من نحن',
				'tpl'   => 'about.json',
			),
			'contact' => array(
				'title' => 'تواصل معنا',
				'tpl'   => 'contact.json',
			),
			'faq' => array(
				'title' => 'الأسئلة الشائعة',
				'tpl'   => 'faq.json',
			),
		);

		$created_page_ids = array();
		$el_version       = defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.24.0';

		foreach ( $pages_map as $slug => $pcfg ) {
			$existing_page = $this->find_existing_store_page( $slug, $pcfg['title'] );
			$page_args     = array(
				'post_title'   => $pcfg['title'],
				'post_name'    => $slug,
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_content' => '',
			);
			if ( $existing_page ) {
				$page_args['ID'] = $existing_page->ID;
				$page_id         = wp_update_post( $page_args );
			} else {
				$page_id = wp_insert_post( $page_args );
			}

			if ( $page_id && ! is_wp_error( $page_id ) ) {
				$created_page_ids[ $slug ] = (int) $page_id;
				$tpl_path = SONIX_CORE_PATH . 'data/elementor-templates/' . $pcfg['tpl'];
				if ( file_exists( $tpl_path ) ) {
					$tpl_json = json_decode( file_get_contents( $tpl_path ), true );
					if ( ! empty( $tpl_json['content'] ) ) {
						$el_json = wp_json_encode( $tpl_json['content'], JSON_UNESCAPED_UNICODE );
						update_post_meta( $page_id, '_wp_page_template', 'templates/template-fullwidth-elementor.php' );
						update_post_meta( $page_id, '_elementor_edit_mode', 'builder' );
						update_post_meta( $page_id, '_elementor_template_type', 'wp-page' );
						update_post_meta( $page_id, '_elementor_version', $el_version );
						update_post_meta( $page_id, '_elementor_data', wp_slash( $el_json ) );
						delete_post_meta( $page_id, '_elementor_css' );
					}
				}
				++$summary['pages'];
			}
		}

		if ( ! empty( $created_page_ids['home'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $created_page_ids['home'] );
		}

		// 3. Import WooCommerce Categories & Products
		$seed_file = SONIX_CORE_PATH . 'data/products-seed.json';
		if ( class_exists( 'WooCommerce' ) && file_exists( $seed_file ) ) {
			$seed_raw = file_get_contents( $seed_file );
			$seed     = json_decode( $seed_raw, true );

			$cat_definitions = array(
				'neo'      => array( 'name' => 'اشتراك نيو', 'img' => 'assets/images/brands/neo-logo.png' ),
				'vulture'  => array( 'name' => 'اشتراك فولتشر', 'img' => 'assets/images/brands/vulture-logo.png' ),
				'4klike'   => array( 'name' => 'اشتراك 4KLike', 'img' => 'assets/images/brands/4klike-logo.png' ),
				'falcon'   => array( 'name' => 'اشتراك فالكون', 'img' => 'assets/images/brands/falcon-logo.png' ),
				'xline'    => array( 'name' => 'اشتراك Xline', 'img' => 'assets/images/brands/xline-logo.png' ),
				'android'  => array( 'name' => 'أجهزة الأندرويد', 'img' => 'assets/images/categories/category-android.png' ),
				'apple'    => array( 'name' => 'أجهزة آبل (الآيفون)', 'img' => 'assets/images/categories/category-apple.png' ),
				'smart-tv' => array( 'name' => 'أجهزة الـ PC والشاشات', 'img' => 'assets/images/categories/category-smart-tv-pc.png' ),
			);

			$term_ids = array();
			foreach ( $cat_definitions as $slug => $info ) {
				$term = get_term_by( 'slug', $slug, 'product_cat' );
				if ( ! $term ) {
					$created = wp_insert_term( $info['name'], 'product_cat', array( 'slug' => $slug ) );
					if ( ! is_wp_error( $created ) ) {
						$tid    = (int) $created['term_id'];
						$img_id = $this->sideload_theme_asset_image( $info['img'], $info['name'] );
						if ( $img_id ) {
							update_term_meta( $tid, 'thumbnail_id', $img_id );
						}
						$term_ids[ $slug ] = $tid;
						++$summary['categories'];
					}
				} else {
					$term_ids[ $slug ] = (int) $term->term_id;
				}
			}

			if ( ! empty( $seed['products'] ) && is_array( $seed['products'] ) ) {
				foreach ( $seed['products'] as $idx => $pdata ) {
					$existing_id = wc_get_product_id_by_sku( $pdata['sku'] );
					$product     = $existing_id ? wc_get_product( $existing_id ) : new WC_Product_Simple();
					if ( ! $product ) {
						$product = new WC_Product_Simple();
					}

					$product->set_name( $pdata['title'] );
					$product->set_slug( $pdata['slug'] );
					$product->set_status( 'publish' );
					$product->set_catalog_visibility( 'visible' );
					$product->set_sku( $pdata['sku'] );
					$product->set_regular_price( (string) $pdata['regular_price'] );
					if ( ! empty( $pdata['sale_price'] ) ) {
						$product->set_sale_price( (string) $pdata['sale_price'] );
					}
					$product->set_short_description( $pdata['tagline'] );
					$product->set_description( $pdata['description_html'] );
					$product->set_virtual( true );
					$product->set_manage_stock( false );
					$product->set_stock_status( 'instock' );
					$product->set_menu_order( $idx );

					$cat_ids = array();
					if ( isset( $term_ids[ $pdata['server_key'] ] ) ) {
						$cat_ids[] = $term_ids[ $pdata['server_key'] ];
					}
					if ( ! empty( $pdata['categories'] ) ) {
						foreach ( $pdata['categories'] as $dslug ) {
							if ( isset( $term_ids[ $dslug ] ) ) {
								$cat_ids[] = $term_ids[ $dslug ];
							}
						}
					}
					$product->set_category_ids( $cat_ids );

					$thumb_id = $this->sideload_theme_asset_image( $pdata['image'], $pdata['title'] );
					if ( $thumb_id ) {
						$product->set_image_id( $thumb_id );
					}

					$saved_id = $product->save();
					if ( $saved_id ) {
						update_post_meta( $saved_id, '_sonix_server_key', $pdata['server_key'] );
						update_post_meta( $saved_id, '_sonix_server_name', $pdata['server_name'] );
						update_post_meta( $saved_id, '_sonix_duration', $pdata['duration'] );
						update_post_meta( $saved_id, '_sonix_tagline', $pdata['tagline'] );
						update_post_meta( $saved_id, '_sonix_sales_count', (int) $pdata['sales_count'] );
						update_post_meta( $saved_id, '_sonix_rating_score', $pdata['rating_score'] );
						update_post_meta( $saved_id, '_sonix_rating_count', (int) $pdata['rating_count'] );
						update_post_meta( $saved_id, '_sonix_stream_quality', 'تدعم 4K / FHD / HD / SD' );
						update_post_meta( $saved_id, '_sonix_supported_devices', 'الشاشات الذكية، أندرويد، آيفون، أبل تي في، الكمبيوتر، والشاشات العادية عبر القطع' );
						++$summary['products'];
					}
				}
			}

			// 4. Create IPTV10 Coupon if missing
			$coupon_id = wc_get_coupon_id_by_code( 'IPTV10' );
			if ( ! $coupon_id ) {
				$coupon = new WC_Coupon();
				$coupon->set_code( 'IPTV10' );
				$coupon->set_discount_type( 'percent' );
				$coupon->set_amount( 10 );
				$coupon->set_description( 'خصم 10% فوري على جميع اشتراكات SONIX' );
				$coupon->set_individual_use( false );
				$coupon->save();
				++$summary['coupons'];
			}
		}

		update_option( 'sonix_import_completed', 1 );

		if ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance && \Elementor\Plugin::$instance->files_manager ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}

		$redirect = add_query_arg(
			array(
				'page'           => 'sonix-setup',
				'sonix_imported' => '1',
				'cats'           => $summary['categories'],
				'prods'          => $summary['products'],
				'coupons'        => $summary['coupons'],
				'pages'          => $summary['pages'],
			),
			admin_url( 'admin.php' )
		);
		wp_safe_redirect( $redirect );
		exit;
	}

	public function render_admin_page() {
		$has_wc        = class_exists( 'WooCommerce' );
		$has_elementor = did_action( 'elementor/loaded' ) || class_exists( '\Elementor\Plugin' );
		$imported      = isset( $_GET['sonix_imported'] );
		$front_id      = ( 'page' === get_option( 'show_on_front' ) ) ? (int) get_option( 'page_on_front' ) : 0;
		$front_el_data = $front_id ? get_post_meta( $front_id, '_elementor_data', true ) : '';
		$front_ready   = $front_id > 0 && ! empty( $front_el_data ) && '[]' !== trim( (string) $front_el_data );
		$prod_counts   = wp_count_posts( 'product' );
		$prod_pub      = isset( $prod_counts->publish ) ? (int) $prod_counts->publish : 0;
		?>
		<div class="wrap" dir="rtl" style="max-width:860px; margin-top:24px;">
			<h1><span class="dashicons dashicons-store" style="margin-top:4px;"></span> تجهيز واستيراد متجر SONIX</h1>
			<p style="font-size:14px;">أداة الاستيراد التلقائي تنشئ جميع تصنيفات السيرفرات والأجهزة، والمنتجات الـ 16 بالوصف والأسعار والصور، وكوبون <code>IPTV10</code>، وصفحات المتجر الجاهزة للتحرير داخل Elementor.</p>

			<?php if ( $imported ) : ?>
				<div class="notice notice-success is-dismissible" style="padding:14px;">
					<strong>تم الاستيراد بنجاح!</strong>
					تم استيراد:
					<?php echo esc_html( (int) $_GET['cats'] ); ?> تصنيف جديد،
					<?php echo esc_html( (int) $_GET['prods'] ); ?> منتج في WooCommerce،
					<?php echo esc_html( (int) $_GET['coupons'] ); ?> كوبون،
					<?php echo esc_html( (int) $_GET['pages'] ); ?> صفحة Elementor وتعيين الصفحة الرئيسية تلقائياً.
				</div>
			<?php endif; ?>

			<div class="card" style="max-width:100%; padding:20px; margin-top:16px;">
				<h2 style="margin-top:0;">حالة المتطلبات الأساسية</h2>
				<ul style="font-size:14px; line-height:2;">
					<li>
						<strong>Elementor:</strong>
						<?php echo $has_elementor ? '<span style="color:#059669;font-weight:bold;">✓ مفعّل</span>' : '<span style="color:#dc2626;font-weight:bold;">✕ غير مفعّل (يرجى تثبيته وتفعيله أولاً)</span>'; ?>
					</li>
					<li>
						<strong>WooCommerce:</strong>
						<?php echo $has_wc ? '<span style="color:#059669;font-weight:bold;">✓ مفعّل</span>' : '<span style="color:#dc2626;font-weight:bold;">✕ غير مفعّل (يرجى تثبيته وتفعيله أولاً)</span>'; ?>
					</li>
					<li>
						<strong>المنتجات المنشورة:</strong>
						<span><?php echo esc_html( $prod_pub ); ?> منتج</span>
					</li>
					<li>
						<strong>الصفحة الرئيسية (Elementor):</strong>
						<?php echo $front_ready ? '<span style="color:#059669;font-weight:bold;">✓ جاهزة وممتلئة بالأقسام</span>' : '<span style="color:#d97706;font-weight:bold;">لم يتم استيرادها بعد — اضغط زر الاستيراد بالأسفل</span>'; ?>
					</li>
				</ul>

				<form method="POST" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:16px; display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
					<input type="hidden" name="action" value="sonix_run_import">
					<?php wp_nonce_field( 'sonix_import_action', 'sonix_import_nonce' ); ?>
					<button type="submit" class="button button-primary button-hero" <?php echo ( ! $has_wc || ! $has_elementor ) ? 'disabled' : ''; ?>>
						استيراد المنتجات والصفحات وقوالب Elementor الآن
					</button>
					<?php if ( $front_ready ) : ?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" class="button button-secondary button-hero">معاينة المتجر الآن</a>
						<a href="<?php echo esc_url( admin_url( 'post.php?post=' . $front_id . '&action=elementor' ) ); ?>" class="button button-secondary button-hero">تحرير الرئيسية بـ Elementor</a>
					<?php endif; ?>
				</form>
			</div>
		</div>
		<?php
	}
}
