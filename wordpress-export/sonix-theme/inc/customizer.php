<?php
/**
 * SONIX Theme Customizer Options
 *
 * @package SONIX_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sonix_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'sonix_store_settings',
		array(
			'title'    => __( 'إعدادات متجر SONIX', 'sonix-theme' ),
			'priority' => 30,
		)
	);

	$settings = array(
		'sonix_default_theme' => array(
			'default' => 'official-white',
			'label'   => __( 'المظهر الافتراضي للمتجر', 'sonix-theme' ),
			'type'    => 'select',
			'choices' => array(
				'official-white' => __( 'الثيم الأبيض الرسمي', 'sonix-theme' ),
				'dark-luxury'    => __( 'الثيم الليلي الفاخر', 'sonix-theme' ),
			),
		),
		'sonix_whatsapp_number' => array(
			'default' => '966548295936',
			'label'   => __( 'رقم الواتساب (بالصيغة الدولية بدون +)', 'sonix-theme' ),
			'type'    => 'text',
		),
		'sonix_whatsapp_channel' => array(
			'default' => '',
			'label'   => __( 'رابط قناة الواتساب الرسمية', 'sonix-theme' ),
			'type'    => 'url',
		),
		'sonix_support_email' => array(
			'default' => get_option( 'admin_email' ),
			'label'   => __( 'البريد الإلكتروني للدعم الفني', 'sonix-theme' ),
			'type'    => 'email',
		),
		'sonix_footer_about' => array(
			'default' => 'الوجهة الأولى للحصول على أفضل اشتراكات IPTV والخدمات الرقمية. تفعيل فوري وضمان شامل طوال مدة الاشتراك ⚡',
			'label'   => __( 'نبذة الفوتر التعريفية', 'sonix-theme' ),
			'type'    => 'textarea',
		),
		'sonix_freelance_title' => array(
			'default' => 'وثيقة العمل الحر',
			'label'   => __( 'عنوان شارة العمل الحر', 'sonix-theme' ),
			'type'    => 'text',
		),
		'sonix_freelance_number' => array(
			'default' => 'FL-306169469',
			'label'   => __( 'رقم وثيقة العمل الحر', 'sonix-theme' ),
			'type'    => 'text',
		),
		'sonix_copyright_text' => array(
			'default' => 'SONIX — SONIX',
			'label'   => __( 'اسم العلامة في حقوق النشر', 'sonix-theme' ),
			'type'    => 'text',
		),
		'sonix_show_payment_badges' => array(
			'default' => true,
			'label'   => __( 'إظهار شارات وسائل الدفع في الفوتر', 'sonix-theme' ),
			'type'    => 'checkbox',
		),
		'sonix_show_live_review_popup' => array(
			'default' => false,
			'label'   => __( 'إظهار نافذة التقييمات العائمة', 'sonix-theme' ),
			'type'    => 'checkbox',
		),
	);

	foreach ( $settings as $key => $cfg ) {
		$sanitize = 'sanitize_text_field';
		if ( 'url' === $cfg['type'] ) {
			$sanitize = 'esc_url_raw';
		} elseif ( 'email' === $cfg['type'] ) {
			$sanitize = 'sanitize_email';
		} elseif ( 'textarea' === $cfg['type'] ) {
			$sanitize = 'sanitize_textarea_field';
		} elseif ( 'checkbox' === $cfg['type'] ) {
			$sanitize = 'rest_sanitize_boolean';
		}

		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $cfg['default'],
				'sanitize_callback' => $sanitize,
			)
		);

		$control_args = array(
			'label'   => $cfg['label'],
			'section' => 'sonix_store_settings',
			'type'    => $cfg['type'],
		);
		if ( isset( $cfg['choices'] ) ) {
			$control_args['choices'] = $cfg['choices'];
		}

		$wp_customize->add_control( $key, $control_args );
	}
}
add_action( 'customize_register', 'sonix_customize_register' );
