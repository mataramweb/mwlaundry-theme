<?php
/**
 * WordPress Customizer Settings.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register MW Laundry Customizer controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function mwl_customize_register( $wp_customize ) {
	// Panel Utama.
	$wp_customize->add_panel(
		'mwl_theme_panel',
		array(
			'title'    => __( 'Pengaturan MW Laundry', 'mw-laundry' ),
			'priority' => 25,
		)
	);

	// Section: Identitas & Kontak.
	$wp_customize->add_section(
		'mwl_brand_section',
		array(
			'title' => __( 'Kontak WhatsApp & CTA', 'mw-laundry' ),
			'panel' => 'mwl_theme_panel',
		)
	);

	$wp_customize->add_setting(
		'mwl_whatsapp_number',
		array(
			'default'           => '081936790008',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'mwl_whatsapp_number',
		array(
			'label'   => __( 'Nomor WhatsApp Admin (08xx / 628xx)', 'mw-laundry' ),
			'section' => 'mwl_brand_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'mwl_demo_url',
		array(
			'default'           => 'https://app.mwlaundry.id',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'mwl_demo_url',
		array(
			'label'   => __( 'URL Demo Aplikasi POS', 'mw-laundry' ),
			'section' => 'mwl_brand_section',
			'type'    => 'url',
		)
	);

	$wp_customize->add_setting(
		'mwl_hero_image',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'mwl_hero_image',
			array(
				'label'   => __( 'Gambar Hero Kustom (Opsional)', 'mw-laundry' ),
				'section' => 'mwl_brand_section',
			)
		)
	);

	// Section: Warna & Tata Letak.
	$wp_customize->add_section(
		'mwl_design_section',
		array(
			'title' => __( 'Warna & Lebar Kontainer', 'mw-laundry' ),
			'panel' => 'mwl_theme_panel',
		)
	);

	$colors = array(
		'mwl_primary_color'   => array( __( 'Warna Utama (Ocean Blue)', 'mw-laundry' ), '#0284C7' ),
		'mwl_secondary_color' => array( __( 'Warna Sekunder (Aqua Mint)', 'mw-laundry' ), '#14B8A6' ),
		'mwl_accent_color'    => array( __( 'Warna Aksen (Coral Orange)', 'mw-laundry' ), '#F97316' ),
		'mwl_bg_color'        => array( __( 'Latar Kanvas (Light Sky Tint)', 'mw-laundry' ), '#F0F9FF' ),
		'mwl_footer_bg_color' => array( __( 'Latar Footer', 'mw-laundry' ), '#0B132B' ),
	);

	foreach ( $colors as $id => $meta ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $meta[1],
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$id,
				array(
					'label'   => $meta[0],
					'section' => 'mwl_design_section',
				)
			)
		);
	}

	$wp_customize->add_setting(
		'mwl_container_width',
		array(
			'default'           => 1200,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'mwl_container_width',
		array(
			'label'       => __( 'Lebar Kontainer (px)', 'mw-laundry' ),
			'section'     => 'mwl_design_section',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 960,
				'max'  => 1440,
				'step' => 20,
			),
		)
	);
}
add_action( 'customize_register', 'mwl_customize_register' );
