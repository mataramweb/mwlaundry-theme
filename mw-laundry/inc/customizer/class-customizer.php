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

	// Section: Pop-Up Banner Promo.
	$wp_customize->add_section(
		'mwl_popup_section',
		array(
			'title'       => __( 'Pop-Up Banner Promo', 'mw-laundry' ),
			'description' => __( 'Unggah banner promo yang tampil otomatis saat pengunjung membuka website. Mengganti gambar banner otomatis menampilkan promo baru kepada pengunjung lama.', 'mw-laundry' ),
			'panel'       => 'mwl_theme_panel',
			'priority'    => 30,
		)
	);

	$wp_customize->add_setting(
		'mwl_popup_enabled',
		array(
			'default'           => false,
			'sanitize_callback' => 'mwl_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'mwl_popup_enabled',
		array(
			'label'   => __( 'Aktifkan Pop-Up Banner Promo', 'mw-laundry' ),
			'section' => 'mwl_popup_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'mwl_popup_image',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'mwl_popup_image',
			array(
				'label'       => __( 'Gambar Banner Pop-Up', 'mw-laundry' ),
				'description' => __( 'Rekomendasi rasio 1:1 (1080×1080 px) atau 4:5 (1080×1350 px), format WebP / JPG / PNG.', 'mw-laundry' ),
				'section'     => 'mwl_popup_section',
			)
		)
	);

	$wp_customize->add_setting(
		'mwl_popup_link_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'mwl_popup_link_url',
		array(
			'label'       => __( 'Link Tujuan Saat Banner Diklik (Opsional)', 'mw-laundry' ),
			'description' => __( 'Kosongkan jika banner hanya informasi. Bisa diisi link WhatsApp, halaman promo, atau #harga.', 'mw-laundry' ),
			'section'     => 'mwl_popup_section',
			'type'        => 'url',
		)
	);

	$wp_customize->add_setting(
		'mwl_popup_link_new_tab',
		array(
			'default'           => true,
			'sanitize_callback' => 'mwl_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'mwl_popup_link_new_tab',
		array(
			'label'   => __( 'Buka Link di Tab Baru', 'mw-laundry' ),
			'section' => 'mwl_popup_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'mwl_popup_alt_text',
		array(
			'default'           => 'Promo MW Laundry POS',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'mwl_popup_alt_text',
		array(
			'label'   => __( 'Judul / Teks Alt Banner', 'mw-laundry' ),
			'section' => 'mwl_popup_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'mwl_popup_delay_seconds',
		array(
			'default'           => 2,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'mwl_popup_delay_seconds',
		array(
			'label'       => __( 'Jeda Tampil (Detik)', 'mw-laundry' ),
			'section'     => 'mwl_popup_section',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 30,
				'step' => 1,
			),
		)
	);

	$wp_customize->add_setting(
		'mwl_popup_cooldown_hours',
		array(
			'default'           => '24',
			'sanitize_callback' => 'mwl_sanitize_popup_cooldown',
		)
	);
	$wp_customize->add_control(
		'mwl_popup_cooldown_hours',
		array(
			'label'   => __( 'Frekuensi Tampil per Pengunjung', 'mw-laundry' ),
			'section' => 'mwl_popup_section',
			'type'    => 'select',
			'choices' => array(
				'0'   => __( 'Setiap Kunjungan (Selalu Tampil)', 'mw-laundry' ),
				'1'   => __( '1 Jam Sekali', 'mw-laundry' ),
				'6'   => __( '6 Jam Sekali', 'mw-laundry' ),
				'24'  => __( '1 Hari Sekali (Rekomendasi)', 'mw-laundry' ),
				'168' => __( '1 Minggu Sekali', 'mw-laundry' ),
			),
		)
	);

	$wp_customize->add_setting(
		'mwl_popup_scope',
		array(
			'default'           => 'front_page',
			'sanitize_callback' => 'mwl_sanitize_popup_scope',
		)
	);
	$wp_customize->add_control(
		'mwl_popup_scope',
		array(
			'label'   => __( 'Tampilkan di Halaman', 'mw-laundry' ),
			'section' => 'mwl_popup_section',
			'type'    => 'select',
			'choices' => array(
				'front_page' => __( 'Hanya Halaman Utama', 'mw-laundry' ),
				'all_pages'  => __( 'Semua Halaman', 'mw-laundry' ),
			),
		)
	);
}
add_action( 'customize_register', 'mwl_customize_register' );

/**
 * Sanitize checkbox value.
 *
 * @param mixed $checked Raw value.
 * @return bool
 */
function mwl_sanitize_checkbox( $checked ) {
	return ( isset( $checked ) && true === (bool) $checked );
}

/**
 * Sanitize popup cooldown hours select.
 *
 * @param string $value Raw value.
 * @return string
 */
function mwl_sanitize_popup_cooldown( $value ) {
	$allowed = array( '0', '1', '6', '24', '168' );
	$value   = (string) $value;
	return in_array( $value, $allowed, true ) ? $value : '24';
}

/**
 * Sanitize popup display scope select.
 *
 * @param string $value Raw value.
 * @return string
 */
function mwl_sanitize_popup_scope( $value ) {
	$allowed = array( 'front_page', 'all_pages' );
	return in_array( $value, $allowed, true ) ? $value : 'front_page';
}

/**
 * Render Promo Pop-Up Banner modal in footer when enabled & configured.
 */
function mwl_render_promo_popup() {
	$enabled   = (bool) get_theme_mod( 'mwl_popup_enabled', false );
	$image_url = trim( (string) get_theme_mod( 'mwl_popup_image', '' ) );

	if ( ! $enabled || '' === $image_url ) {
		return;
	}

	$is_preview = is_customize_preview();
	$scope      = mwl_sanitize_popup_scope( get_theme_mod( 'mwl_popup_scope', 'front_page' ) );

	if ( ! $is_preview && 'front_page' === $scope && ! is_front_page() && ! is_home() ) {
		return;
	}

	$link_url    = trim( (string) get_theme_mod( 'mwl_popup_link_url', '' ) );
	$new_tab     = (bool) get_theme_mod( 'mwl_popup_link_new_tab', true );
	$alt_text    = trim( (string) get_theme_mod( 'mwl_popup_alt_text', 'Promo MW Laundry POS' ) );
	$delay_sec   = min( 30, max( 0, absint( get_theme_mod( 'mwl_popup_delay_seconds', 2 ) ) ) );
	$cooldown_hr = mwl_sanitize_popup_cooldown( get_theme_mod( 'mwl_popup_cooldown_hours', '24' ) );
	$banner_sig  = substr( md5( $image_url ), 0, 12 );

	if ( '' === $alt_text ) {
		$alt_text = 'Promo MW Laundry POS';
	}
	?>
	<div
		class="mwl-popup-backdrop"
		id="mwl-promo-popup"
		role="dialog"
		aria-modal="true"
		aria-label="<?php echo esc_attr( $alt_text ); ?>"
		hidden
		data-mwl-popup
		data-delay="<?php echo esc_attr( (string) $delay_sec ); ?>"
		data-cooldown="<?php echo esc_attr( $cooldown_hr ); ?>"
		data-sig="<?php echo esc_attr( $banner_sig ); ?>"
		data-preview="<?php echo $is_preview ? '1' : '0'; ?>"
	>
		<div class="mwl-popup-dialog">
			<button type="button" class="mwl-popup-close" data-mwl-popup-close aria-label="<?php esc_attr_e( 'Tutup banner promo', 'mw-laundry' ); ?>">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<line x1="18" y1="6" x2="6" y2="18"></line>
					<line x1="6" y1="6" x2="18" y2="18"></line>
				</svg>
			</button>
			<div class="mwl-popup-frame">
				<?php if ( '' !== $link_url ) : ?>
					<a
						class="mwl-popup-link"
						href="<?php echo esc_url( $link_url ); ?>"
						<?php echo $new_tab ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
						data-mwl-popup-cta
					>
						<img class="mwl-popup-img" src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $alt_text ); ?>" loading="eager" decoding="async" />
					</a>
				<?php else : ?>
					<img class="mwl-popup-img" src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $alt_text ); ?>" loading="eager" decoding="async" />
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php
}
add_action( 'mwl_footer_rendered', 'mwl_render_promo_popup' );
