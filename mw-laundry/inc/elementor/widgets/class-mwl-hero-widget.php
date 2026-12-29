<?php
/**
 * Elementor Hero Widget (100% Editable Full-Bleed Ocean Gradient Hero + Device Mockups).
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

class MWL_Elementor_Hero_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'mwl_hero';
	}

	public function get_title() {
		return __( 'MWL 01 · Hero Utama & Mockup', 'mw-laundry' );
	}

	public function get_icon() {
		return 'eicon-banner';
	}

	public function get_categories() {
		return array( 'mw-laundry' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => __( 'Teks & Tombol Hero', 'mw-laundry' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => __( 'Judul Utama', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => mwl_text( 'hero_title' ),
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'   => __( 'Tag HTML Judul (SEO)', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h1',
				'options' => array(
					'h1'  => 'H1 (Rekomendasi Hero)',
					'h2'  => 'H2',
					'h3'  => 'H3',
					'div' => 'div',
				),
			)
		);

		$this->add_control(
			'subtitle',
			array(
				'label'   => __( 'Subjudul / Deskripsi', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => mwl_text( 'hero_subtitle' ),
			)
		);

		$this->add_control(
			'show_pills',
			array(
				'label'        => __( 'Tampilkan Pil Modul Fitur', 'mw-laundry' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __( 'Ya', 'mw-laundry' ),
				'label_off'    => __( 'Tidak', 'mw-laundry' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'module_pills',
			array(
				'label'       => __( 'Daftar Pil Modul (1 per baris)', 'mw-laundry' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 4,
				'default'     => "Kasir POS\nTracking WIP\nManajemen Rak\nNota WhatsApp\nCek Cucian QR\nKomisi Operator\nLaba Riil\nMulti-Cabang",
				'condition'   => array( 'show_pills' => 'yes' ),
			)
		);

		$this->add_control(
			'playstore_url',
			array(
				'label'   => __( 'Link Download Google Play Store', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array(
					'url'         => 'https://play.google.com/store/apps/details?id=id.mwlaundry.pos&hl=id&gl=ID',
					'is_external' => true,
				),
			)
		);

		$this->add_control(
			'cta_label',
			array(
				'label'   => __( 'Teks Tombol Utama (Putih)', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => mwl_text( 'hero_cta_primary' ),
			)
		);

		$this->add_control(
			'cta_link',
			array(
				'label'   => __( 'Link Tombol Utama', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array(
					'url'         => mwl_whatsapp_url( '', 'Halo, saya ingin konsultasi dan coba demo MW Laundry POS.' ),
					'is_external' => true,
				),
			)
		);

		$this->add_control(
			'show_secondary_cta',
			array(
				'label'        => __( 'Tampilkan Tombol Kedua (Demo)', 'mw-laundry' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'secondary_cta_label',
			array(
				'label'     => __( 'Teks Tombol Kedua', 'mw-laundry' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => __( 'Buka Demo Cloud', 'mw-laundry' ),
				'condition' => array( 'show_secondary_cta' => 'yes' ),
			)
		);

		$this->add_control(
			'secondary_cta_link',
			array(
				'label'     => __( 'Link Tombol Kedua', 'mw-laundry' ),
				'type'      => \Elementor\Controls_Manager::URL,
				'default'   => array(
					'url'         => get_theme_mod( 'mwl_demo_url', 'https://app.mwlaundry.id' ),
					'is_external' => true,
				),
				'condition' => array( 'show_secondary_cta' => 'yes' ),
			)
		);

		$this->add_control(
			'anchor_text',
			array(
				'label'   => __( 'Teks Tautan Scroll Bawah', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Kenapa harus MW Laundry?', 'mw-laundry' ),
			)
		);

		$this->add_control(
			'anchor_target',
			array(
				'label'   => __( 'Target Anchor Scroll', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '#perbandingan',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_mockups',
			array(
				'label' => __( 'Visual Kanan Hero (Printer / Mockup)', 'mw-laundry' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'hero_visual_mode',
			array(
				'label'   => __( 'Mode Visual Hero', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'printer',
				'options' => array(
					'printer' => __( 'Animasi Printer Kasir Thermal 58mm + Suara (Baru)', 'mw-laundry' ),
					'mockups' => __( 'Gambar Mockup Tablet & Handphone', 'mw-laundry' ),
				),
			)
		);

		$this->add_control(
			'printer_enable_sound',
			array(
				'label'        => __( 'Aktifkan Tombol & Efek Suara Printer Kasir', 'mw-laundry' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __( 'Ya', 'mw-laundry' ),
				'label_off'    => __( 'Tidak', 'mw-laundry' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'hero_visual_mode' => 'printer' ),
			)
		);

		$this->add_control(
			'tablet_image',
			array(
				'label'     => __( 'Layar Mockup Tablet (Utama)', 'mw-laundry' ),
				'type'      => \Elementor\Controls_Manager::MEDIA,
				'default'   => array(
					'url' => MWL_URI . '/assets/images/mockups/tab-kasir.webp',
				),
				'condition' => array( 'hero_visual_mode' => 'mockups' ),
			)
		);

		$this->add_control(
			'show_phone_mockup',
			array(
				'label'        => __( 'Tampilkan Mockup HP di Depan Tablet', 'mw-laundry' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'hero_visual_mode' => 'mockups' ),
			)
		);

		$this->add_control(
			'phone_image',
			array(
				'label'     => __( 'Layar Mockup Handphone', 'mw-laundry' ),
				'type'      => \Elementor\Controls_Manager::MEDIA,
				'default'   => array(
					'url' => MWL_URI . '/assets/images/mockups/hp-nota.webp',
				),
				'condition' => array(
					'hero_visual_mode'  => 'mockups',
					'show_phone_mockup' => 'yes',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => __( 'Gaya & Warna Hero', 'mw-laundry' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'hero_bg_start',
			array(
				'label'     => __( 'Warna Latar Atas', 'mw-laundry' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mwl-hero--majoo' => 'background: linear-gradient(135deg, {{VALUE}} 0%, var(--mwl-hero-end, #0369A1) 100%);',
				),
			)
		);

		$this->add_control(
			'hero_bg_end',
			array(
				'label'     => __( 'Warna Latar Bawah', 'mw-laundry' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mwl-hero--majoo' => '--mwl-hero-end: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => __( 'Warna Judul', 'mw-laundry' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mwl-hero-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'subtitle_color',
			array(
				'label'     => __( 'Warna Subjudul', 'mw-laundry' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mwl-hero-subtitle' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s       = $this->get_settings_for_display();
		$allowed = array( 'h1', 'h2', 'h3', 'div' );
		$tag     = in_array( $s['title_tag'] ?? 'h1', $allowed, true ) ? $s['title_tag'] : 'h1';

		$tab_fallback = MWL_URI . '/assets/images/mockups/tab-kasir.webp';
		$hp_fallback  = MWL_URI . '/assets/images/mockups/hp-nota.webp';
		$legacy_img   = ! empty( $s['hero_image']['url'] ) && false === strpos( $s['hero_image']['url'], 'hero-pos.jpg' ) ? $s['hero_image'] : null;

		$tab_url = mwl_elementor_media_url( ! empty( $s['tablet_image']['url'] ) || ! empty( $s['tablet_image']['id'] ) ? $s['tablet_image'] : $legacy_img, $tab_fallback );
		$hp_url  = mwl_elementor_media_url( $s['phone_image'] ?? null, $hp_fallback );

		$play_url = ! empty( $s['playstore_url']['url'] ) ? $s['playstore_url']['url'] : '#';
		$play_ext = ( '#' !== $play_url && 0 !== strpos( $play_url, '#' ) );
		$cta_url  = ! empty( $s['cta_link']['url'] ) ? $s['cta_link']['url'] : mwl_whatsapp_url( '', 'Halo, saya ingin coba demo MW Laundry POS.' );
		$cta_ext  = ! empty( $s['cta_link']['is_external'] );
		$sec_url  = ! empty( $s['secondary_cta_link']['url'] ) ? $s['secondary_cta_link']['url'] : get_theme_mod( 'mwl_demo_url', 'https://app.mwlaundry.id' );
		$sec_lbl  = ! empty( $s['secondary_cta_label'] ) ? $s['secondary_cta_label'] : __( 'Buka Demo Cloud', 'mw-laundry' );

		$pill_colors = array( 'amber', 'aqua', 'emerald', 'sky', 'coral', 'indigo', 'teal', 'rose' );
		$pills_raw   = isset( $s['module_pills'] ) ? (string) $s['module_pills'] : "Kasir POS\nTracking WIP\nManajemen Rak\nNota WhatsApp\nCek Cucian QR\nKomisi Operator\nLaba Riil\nMulti-Cabang";
		$pills       = array_values( array_filter( array_map( 'trim', explode( "\n", $pills_raw ) ) ) );

		$this->add_inline_editing_attributes( 'title', 'none' );
		$this->add_inline_editing_attributes( 'subtitle', 'none' );
		$this->add_inline_editing_attributes( 'cta_label', 'none' );
		$this->add_inline_editing_attributes( 'secondary_cta_label', 'none' );
		$this->add_inline_editing_attributes( 'anchor_text', 'none' );

		$this->add_render_attribute( 'title', 'class', 'mwl-hero-title mwl-hero-title--light' );
		$this->add_render_attribute( 'subtitle', 'class', 'mwl-hero-subtitle mwl-hero-subtitle--light' );

		$legacy_sub   = 'Aplikasi kasir khusus laundry dengan alur produksi 5 tahap, wajib pilih kode rak, notifikasi WhatsApp otomatis H+3 & H+7, serta portal cek cucian pelanggan tanpa login.';
		$subtitle_raw = isset( $s['subtitle'] ) ? trim( (string) $s['subtitle'] ) : '';
		if ( '' === $subtitle_raw || $legacy_sub === $subtitle_raw ) {
			$subtitle_raw = mwl_text( 'hero_subtitle' );
		}
		?>
		<section class="mwl-hero mwl-hero--majoo">
			<div class="mwl-container mwl-hero-grid">
				<div class="mwl-hero-content">
					<<?php echo esc_attr( $tag ); ?> <?php $this->print_render_attribute_string( 'title' ); ?>><?php echo esc_html( $s['title'] ); ?></<?php echo esc_attr( $tag ); ?>>
					<p <?php $this->print_render_attribute_string( 'subtitle' ); ?>><?php echo wp_kses( $subtitle_raw, array( 'b' => array(), 'strong' => array(), 'br' => array() ) ); ?></p>

					<?php if ( ( $s['show_pills'] ?? 'yes' ) === 'yes' && ! empty( $pills ) ) : ?>
						<div class="mwl-module-pills" aria-label="<?php esc_attr_e( 'Modul MW Laundry POS', 'mw-laundry' ); ?>">
							<div class="mwl-module-pills-track">
								<?php for ( $loop = 0; $loop < 2; $loop++ ) : ?>
									<div class="mwl-module-pills-group"<?php echo 1 === $loop ? ' aria-hidden="true"' : ''; ?>>
										<?php foreach ( $pills as $p_idx => $pill_txt ) : ?>
											<?php $tone = $pill_colors[ $p_idx % count( $pill_colors ) ]; ?>
											<span class="mwl-mpill mwl-mpill--<?php echo esc_attr( $tone ); ?>"><?php echo esc_html( $pill_txt ); ?></span>
										<?php endforeach; ?>
									</div>
								<?php endfor; ?>
							</div>
						</div>
					<?php endif; ?>

					<?php
					$api_base    = rtrim( get_theme_mod( 'mwl_demo_url', 'https://app.mwlaundry.id' ), '/' );
					$play_store_default = 'https://play.google.com/store/apps/details?id=id.mwlaundry.pos&hl=id&gl=ID';
					$android_dl  = ( ! empty( $play_url ) && '#' !== $play_url ) ? $play_url : $play_store_default;
					$windows_dl  = $api_base . '/downloads/MW-Laundry-POS-Setup.exe';
					?>
					<div class="mwl-hero-actions" data-mwl-downloads-api="<?php echo esc_url( $api_base . '/api/v1/public/app-downloads' ); ?>">
						<a href="<?php echo esc_url( $android_dl ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-btn-playstore" data-mwl-dl="android" data-mwl-store="playstore" aria-label="<?php esc_attr_e( 'Dapatkan MW Laundry POS di Google Play Store', 'mw-laundry' ); ?>">
							<svg class="mwl-playstore-ico" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
								<path d="M3.609 1.814L13.792 12 3.61 22.186a1.72 1.72 0 0 1-.61-1.31V3.124c0-.517.23-.98.609-1.31z" fill="#32BBFF"/>
								<path d="M17.243 8.549L13.792 12l3.451 3.451 3.893-2.212c.83-.472.83-1.667 0-2.138l-3.893-2.552z" fill="#FFCE00"/>
								<path d="M3.609 22.186L13.792 12l3.451 3.451-11.98 6.808a1.7 1.7 0 0 1-1.654-.073z" fill="#F04E42"/>
								<path d="M17.243 8.549L5.263 1.741a1.7 1.7 0 0 0-1.654.073L13.792 12l3.451-3.451z" fill="#00E676"/>
							</svg>
							<span class="mwl-playstore-copy">
								<span class="mwl-playstore-sub">
									<?php esc_html_e( 'Dapatkan di', 'mw-laundry' ); ?>
									<span class="mwl-dl-ver" data-mwl-dl-ver="android">v1.0.42</span>
								</span>
								<span class="mwl-playstore-title">Google Play</span>
							</span>
						</a>

						<a href="<?php echo esc_url( $windows_dl ); ?>" class="mwl-btn-playstore mwl-btn-windows" data-mwl-dl="windows" aria-label="<?php esc_attr_e( 'Available on Windows — Download MW Laundry POS Desktop', 'mw-laundry' ); ?>">
							<svg class="mwl-playstore-ico" width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
								<path d="M2 3.6L10.8 2.4V11.3H2V3.6Z" fill="#00ADEF"/>
								<path d="M12.1 2.2L22 0.8V11.3H12.1V2.2Z" fill="#00ADEF"/>
								<path d="M2 12.6H10.8V21.5L2 20.3V12.6Z" fill="#00ADEF"/>
								<path d="M12.1 12.6H22V23.1L12.1 21.7V12.6Z" fill="#00ADEF"/>
							</svg>
							<span class="mwl-playstore-copy">
								<span class="mwl-playstore-sub">
									<?php esc_html_e( 'Available on', 'mw-laundry' ); ?>
									<span class="mwl-dl-ver" data-mwl-dl-ver="windows">v1.0.1</span>
								</span>
								<span class="mwl-playstore-title">Windows</span>
							</span>
						</a>
					</div>
				</div>

				<div class="mwl-hero-visual mwl-hero-visual--majoo">
					<?php if ( ( $s['hero_visual_mode'] ?? 'printer' ) === 'mockups' ) : ?>
						<div class="mwl-device-stage mwl-device-stage--hero">
							<div class="mwl-tablet-frame">
								<span class="mwl-tablet-cam" aria-hidden="true"></span>
								<div class="mwl-device-screen">
									<img
										src="<?php echo esc_url( $tab_url ); ?>"
										alt="<?php esc_attr_e( 'Tampilan Kasir POS MW Laundry di Tablet Android', 'mw-laundry' ); ?>"
										width="1120"
										height="700"
										fetchpriority="high"
										loading="eager"
										decoding="sync"
									/>
								</div>
							</div>
							<?php if ( ( $s['show_phone_mockup'] ?? 'yes' ) === 'yes' ) : ?>
								<div class="mwl-phone-frame mwl-phone-frame--overlap">
									<span class="mwl-phone-notch" aria-hidden="true"></span>
									<div class="mwl-device-screen">
										<img
											src="<?php echo esc_url( $hp_url ); ?>"
											alt="<?php esc_attr_e( 'Tampilan Nota & Cetak Bluetooth MW Laundry di Handphone', 'mw-laundry' ); ?>"
											width="420"
											height="933"
											loading="eager"
											decoding="async"
										/>
									</div>
								</div>
							<?php endif; ?>
						</div>
					<?php else : ?>
						<?php
						mwl_render_thermal_printer_hero_html(
							array(
								'enable_sound' => $s['printer_enable_sound'] ?? 'yes',
							)
						);
						?>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
