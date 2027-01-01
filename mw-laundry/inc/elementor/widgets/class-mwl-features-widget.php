<?php
/**
 * Elementor Core Operational Features (Alternating PNG Visuals + CTA to Full Features Page) & Device Showcase Widget.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

class MWL_Elementor_Features_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'mwl_features_grid';
	}

	public function get_title() {
		return __( 'MWL 04 · Fitur Inti (Selang-Seling PNG) & Mockup Aplikasi', 'mw-laundry' );
	}

	public function get_icon() {
		return 'eicon-featured-image';
	}

	public function get_categories() {
		return array( 'mw-laundry' );
	}

	protected function get_default_feature_items() {
		$defs = function_exists( 'mwl_get_default_core_features' ) ? mwl_get_default_core_features() : array();
		$out  = array();
		foreach ( $defs as $d ) {
			$out[] = array(
				'item_badge'   => $d['item_badge'],
				'item_accent'  => $d['item_accent'],
				'item_title'   => $d['item_title'],
				'item_desc'    => $d['item_desc'],
				'item_bullets' => $d['item_bullets'],
				'item_image'   => array( 'url' => $d['image_url'] ),
				'item_icon'    => $d['item_icon'],
			);
		}
		return $out;
	}

	protected function get_default_showcase_screens() {
		$base = MWL_URI . '/assets/images/mockups/';
		return array(
			array(
				'tab_label'    => 'Kasir POS',
				'screen_title' => 'Kasir POS Split-Screen di Tablet & Ringkas di Handphone',
				'screen_desc'  => 'Pilih layanan kiloan/satuan, atur parfum, dan cetak struk Bluetooth langsung dari tablet kasir maupun handphone staf.',
				'tablet_image' => array( 'url' => $base . 'tab-kasir.webp' ),
				'phone_image'  => array( 'url' => $base . 'hp-kasir.webp' ),
			),
			array(
				'tab_label'    => 'Rak & Ambil',
				'screen_title' => 'Ambil Cucian & Pilih Kode Rak Anti-Tertukar',
				'screen_desc'  => 'Operator wajib memilih rak fisik (A-01, Gantung, Karpet). Saat diambil, kasir langsung melihat kode rak besar dan sisa tagihan.',
				'tablet_image' => array( 'url' => $base . 'tab-rak.webp' ),
				'phone_image'  => array( 'url' => $base . 'hp-rak.webp' ),
			),
			array(
				'tab_label'    => 'Nota & Printer',
				'screen_title' => 'Cetak Struk Thermal 58mm/80mm + QR Tracking Mandiri',
				'screen_desc'  => 'Atur logo outlet, header/footer struk, dan cetak langsung via Bluetooth atau RawBT lengkap dengan QR cek status cucian.',
				'tablet_image' => array( 'url' => $base . 'tab-printer.webp' ),
				'phone_image'  => array( 'url' => $base . 'hp-nota.webp' ),
			),
			array(
				'tab_label'    => 'WhatsApp WA',
				'screen_title' => 'Antrean WhatsApp Otomatis & Pengingat H+3 / H+7',
				'screen_desc'  => 'Pantau status terkirim pesan WhatsApp nota, cucian siap diambil, hingga tombol kirim pengingat massal untuk cucian lama di rak.',
				'tablet_image' => array( 'url' => $base . 'tab-wa.webp' ),
				'phone_image'  => array( 'url' => $base . 'hp-wa.webp' ),
			),
			array(
				'tab_label'    => 'Produksi WIP',
				'screen_title' => 'Monitor Nota Transaksi & Scan QR Produksi WIP',
				'screen_desc'  => 'Pantau seluruh nota harian beserta status bayar di tablet, sementara operator scan QR keranjang dari HP untuk lanjut tahap cuci.',
				'tablet_image' => array( 'url' => $base . 'tab-nota.webp' ),
				'phone_image'  => array( 'url' => $base . 'hp-wip.webp' ),
			),
		);
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => __( 'Judul & Daftar Fitur Inti Operasional', 'mw-laundry' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'section_id',
			array(
				'label'   => __( 'ID Anchor Seksi', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'fitur',
			)
		);

		$this->add_control(
			'eyebrow',
			array(
				'label'   => __( 'Label Atas', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => mwl_text( 'features_eyebrow' ),
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => __( 'Judul Bagian', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => mwl_text( 'features_title' ),
			)
		);

		$this->add_control(
			'subtitle',
			array(
				'label'   => __( 'Subjudul Pengantar', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => __( 'Setiap modul dibangun spesifik menjawab masalah nyata operasional laundry harian — dari timbangan kasir, rak penyimpanan wajib, hingga laporan laba bersih riil.', 'mw-laundry' ),
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'   => __( 'Tag HTML Judul', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => array( 'h2' => 'H2', 'h3' => 'H3', 'div' => 'div' ),
			)
		);

		$this->add_control(
			'layout_style',
			array(
				'label'   => __( 'Model Tampilan Fitur', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'alternating',
				'options' => array(
					'alternating' => __( 'Selang-Seling: Gambar PNG Kiri/Kanan (Mobile: Gambar Atas)', 'mw-laundry' ),
					'cards'       => __( 'Grid Kartu Klasik (3 Kolom)', 'mw-laundry' ),
				),
			)
		);

		$this->add_control(
			'mobile_cols',
			array(
				'label'     => __( 'Kolom di Layar HP (Mobile)', 'mw-laundry' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '1',
				'options'   => array(
					'1' => __( '1 Kolom', 'mw-laundry' ),
					'2' => __( '2 Kolom Sejajar', 'mw-laundry' ),
				),
				'condition' => array( 'layout_style' => 'cards' ),
			)
		);

		$this->add_control(
			'icon_position',
			array(
				'label'     => __( 'Posisi Ikon Kartu', 'mw-laundry' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'top',
				'options'   => array(
					'top'  => __( 'Ikon di Atas', 'mw-laundry' ),
					'left' => __( 'Ikon di Kiri — Judul & Deskripsi di Kanan', 'mw-laundry' ),
				),
				'condition' => array( 'layout_style' => 'cards' ),
			)
		);

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'item_badge',
			array(
				'label'       => __( 'Label / Nomor Fitur', 'mw-laundry' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => __( '01 · Kasir Outlet Cepat', 'mw-laundry' ),
			)
		);
		$repeater->add_control(
			'item_accent',
			array(
				'label'   => __( 'Warna Aksen Baris', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '',
				'options' => array(
					''        => __( 'Otomatis Sesuai Urutan', 'mw-laundry' ),
					'ocean'   => 'Ocean Blue (#0284C7)',
					'amber'   => 'Amber Rak (#D97706)',
					'emerald' => 'Emerald WA (#059669)',
					'cyan'    => 'Cyan Portal (#0891B2)',
					'violet'  => 'Violet Laba (#7C3AED)',
					'rose'    => 'Rose Loyalitas (#E11D48)',
				),
			)
		);
		$repeater->add_control(
			'item_title',
			array(
				'label'   => __( 'Judul Fitur', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Fitur Laundry', 'mw-laundry' ),
			)
		);
		$repeater->add_control(
			'item_desc',
			array(
				'label'   => __( 'Deskripsi', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => __( 'Deskripsi singkat fitur.', 'mw-laundry' ),
			)
		);
		$repeater->add_control(
			'item_bullets',
			array(
				'label'       => __( 'Poin Keunggulan (1 baris = 1 poin)', 'mw-laundry' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'description' => __( 'Ditampilkan sebagai daftar centang pada tampilan Selang-Seling. Kosongkan untuk memakai poin bawaan fitur.', 'mw-laundry' ),
				'default'     => '',
			)
		);
		$repeater->add_control(
			'item_image',
			array(
				'label'   => __( 'Gambar Ilustrasi Fitur (PNG Transparan)', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array( 'url' => '' ),
			)
		);
		$repeater->add_control(
			'item_icon',
			array(
				'label'   => __( 'Ikon Bawaan (Untuk Mode Kartu Klasik)', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'smartphone',
				'options' => array(
					'smartphone' => 'Smartphone / POS',
					'archive'    => 'Rak Penyimpanan',
					'message'    => 'WhatsApp',
					'qr-code'    => 'QR Code',
					'trending'   => 'Laporan Laba',
					'shield'     => 'Keamanan / Migrasi',
					'award'      => 'Stempel / Member',
					'printer'    => 'Printer Thermal',
					'clock'      => 'Waktu / Estimasi',
				),
			)
		);
		$repeater->add_control(
			'custom_icon',
			array(
				'label' => __( 'Ikon Kustom (Opsional)', 'mw-laundry' ),
				'type'  => \Elementor\Controls_Manager::ICONS,
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => __( 'Daftar Fitur Inti', 'mw-laundry' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ item_title }}}',
				'default'     => $this->get_default_feature_items(),
			)
		);

		$this->end_controls_section();

		/* Section 2: CTA Button to Dedicated Full Features Page (/fitur/) */
		$this->start_controls_section(
			'section_more_features',
			array(
				'label' => __( 'Tombol Halaman Semua Fitur Lengkap', 'mw-laundry' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_more_btn',
			array(
				'label'        => __( 'Tampilkan Tombol Fitur Lainnya', 'mw-laundry' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'more_kicker',
			array(
				'label'     => __( 'Label Kecil', 'mw-laundry' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => __( 'Eksplorasi Kapabilitas Penuh', 'mw-laundry' ),
				'condition' => array( 'show_more_btn' => 'yes' ),
			)
		);

		$this->add_control(
			'more_desc',
			array(
				'label'     => __( 'Keterangan Pendamping Tombol', 'mw-laundry' ),
				'type'      => \Elementor\Controls_Manager::TEXTAREA,
				'rows'      => 2,
				'default'   => __( 'Masih ada puluhan fitur operasional lainnya — mulai dari Mode Kasir Offline Tanpa Internet, Antrean Kurir Antar-Jemput, Portal Tata Tertib Pelanggan, hingga Keamanan Akun 2FA & Passkey.', 'mw-laundry' ),
				'condition' => array( 'show_more_btn' => 'yes' ),
			)
		);

		$this->add_control(
			'more_btn_label',
			array(
				'label'     => __( 'Teks Tombol', 'mw-laundry' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => __( 'Lihat Semua Fitur Lengkap MW Laundry', 'mw-laundry' ),
				'condition' => array( 'show_more_btn' => 'yes' ),
			)
		);

		$this->add_control(
			'more_btn_url',
			array(
				'label'       => __( 'URL Halaman Semua Fitur (Kosongkan = Otomatis /fitur/)', 'mw-laundry' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => home_url( '/fitur/' ),
				'condition'   => array( 'show_more_btn' => 'yes' ),
			)
		);

		$this->end_controls_section();

		/* Section 3: Optional Interactive Tablet & Phone Showcase */
		$this->start_controls_section(
			'section_showcase',
			array(
				'label' => __( 'Showcase Mockup Tablet & Handphone', 'mw-laundry' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_showcase',
			array(
				'label'        => __( 'Tampilkan Showcase Mockup Interaktif', 'mw-laundry' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'showcase_badge',
			array(
				'label'     => __( 'Badge Showcase', 'mw-laundry' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => __( 'Mockup Asli Tablet & Handphone', 'mw-laundry' ),
				'condition' => array( 'show_showcase' => 'yes' ),
			)
		);

		$sc_rep = new \Elementor\Repeater();
		$sc_rep->add_control(
			'tab_label',
			array(
				'label'   => __( 'Nama Tab', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Kasir POS', 'mw-laundry' ),
			)
		);
		$sc_rep->add_control(
			'screen_title',
			array(
				'label'   => __( 'Judul Tampilan', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Kasir POS Split-Screen di Tablet & Ringkas di Handphone', 'mw-laundry' ),
			)
		);
		$sc_rep->add_control(
			'screen_desc',
			array(
				'label'   => __( 'Deskripsi Tampilan', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => __( 'Deskripsi layar aplikasi.', 'mw-laundry' ),
			)
		);
		$sc_rep->add_control(
			'tablet_image',
			array(
				'label'   => __( 'Gambar Layar Tablet', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array( 'url' => MWL_URI . '/assets/images/mockups/tab-kasir.webp' ),
			)
		);
		$sc_rep->add_control(
			'phone_image',
			array(
				'label'   => __( 'Gambar Layar Handphone', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array( 'url' => MWL_URI . '/assets/images/mockups/hp-kasir.webp' ),
			)
		);

		$this->add_control(
			'showcase_screens',
			array(
				'label'       => __( 'Daftar Tab Layar Aplikasi', 'mw-laundry' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $sc_rep->get_controls(),
				'title_field' => '{{{ tab_label }}}',
				'default'     => $this->get_default_showcase_screens(),
				'condition'   => array( 'show_showcase' => 'yes' ),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s            = $this->get_settings_for_display();
		$allowed      = array( 'h2', 'h3', 'div' );
		$tag          = in_array( $s['title_tag'] ?? 'h2', $allowed, true ) ? $s['title_tag'] : 'h2';
		$sec_id       = ! empty( $s['section_id'] ) ? sanitize_title( $s['section_id'] ) : 'fitur';
		$layout_style = ! empty( $s['layout_style'] ) ? $s['layout_style'] : 'alternating';
		$raw_items    = ! empty( $s['items'] ) && is_array( $s['items'] ) ? $s['items'] : array();
		$core_defs    = function_exists( 'mwl_get_default_core_features' ) ? mwl_get_default_core_features() : array();

		// Normalize & upgrade legacy saved 6-card Elementor items seamlessly with default Retina PNGs, badges & bullets.
		$legacy_titles = array(
			'Kasir Split-Screen & Numpad Kg',
			'Manajemen Rak Anti-Hilang',
			'Antrean WhatsApp Anti-Blokir',
			'Portal Cek Cucian Pelanggan',
			'Laporan Laba Riil & Shift Kas',
			'Siap Migrasi Data Pelanggan',
			'Grup Member, Harga Khusus & Stempel',
		);

		$norm_items = array();
		foreach ( $raw_items as $idx => $item ) {
			$fb          = isset( $core_defs[ $idx ] ) ? $core_defs[ $idx ] : ( $core_defs[0] ?? array() );
			$fb_img      = $fb['image_url'] ?? ( MWL_URI . '/assets/images/features/feat-01-kasir-pos.png' );
			$raw_title   = isset( $item['item_title'] ) ? trim( (string) $item['item_title'] ) : '';
			$raw_badge   = isset( $item['item_badge'] ) ? trim( (string) $item['item_badge'] ) : '';
			$raw_accent  = isset( $item['item_accent'] ) ? trim( (string) $item['item_accent'] ) : '';
			$raw_bullets = isset( $item['item_bullets'] ) ? trim( (string) $item['item_bullets'] ) : '';

			$has_placeholder_badge   = ( '' === $raw_badge || '01 · Fitur Operasional' === $raw_badge );
			$has_placeholder_bullets = ( '' === $raw_bullets || false !== strpos( $raw_bullets, 'Keunggulan operasional pertama' ) );
			$is_legacy_card          = in_array( $raw_title, $legacy_titles, true ) && $has_placeholder_bullets;

			$media_arr = isset( $item['item_image'] ) && is_array( $item['item_image'] ) ? $item['item_image'] : array();
			$has_id    = ! empty( $media_arr['id'] );
			$raw_url   = ! empty( $media_arr['url'] ) ? trim( (string) $media_arr['url'] ) : '';
			if ( ! $has_id && ( '' === $raw_url || ( $idx > 0 && false !== strpos( $raw_url, 'feat-01-kasir-pos.png' ) && $has_placeholder_badge ) ) ) {
				$resolved_img = $fb_img;
			} else {
				$resolved_img = mwl_elementor_media_url( $media_arr, $fb_img );
			}

			$resolved_accent = ( '' !== $raw_accent && ! ( $idx > 0 && 'ocean' === $raw_accent && $has_placeholder_badge ) )
				? $raw_accent
				: ( $fb['item_accent'] ?? 'ocean' );

			$norm_items[] = array(
				'item_badge'   => ! $has_placeholder_badge ? $raw_badge : ( $fb['item_badge'] ?? '' ),
				'item_accent'  => $resolved_accent,
				'item_title'   => $is_legacy_card && ! empty( $fb['item_title'] ) ? $fb['item_title'] : ( '' !== $raw_title ? $raw_title : ( $fb['item_title'] ?? '' ) ),
				'item_desc'    => $is_legacy_card && ! empty( $fb['item_desc'] ) ? $fb['item_desc'] : ( ! empty( $item['item_desc'] ) ? $item['item_desc'] : ( $fb['item_desc'] ?? '' ) ),
				'item_bullets' => ! $has_placeholder_bullets ? $raw_bullets : ( $fb['item_bullets'] ?? '' ),
				'image_url'    => $resolved_img,
				'item_icon'    => $item['item_icon'] ?? ( $fb['item_icon'] ?? 'smartphone' ),
				'custom_icon'  => $item['custom_icon'] ?? array(),
			);
		}

		$subtitle = isset( $s['subtitle'] ) ? trim( (string) $s['subtitle'] ) : __( 'Setiap modul dibangun spesifik menjawab masalah nyata operasional laundry harian — dari timbangan kasir, rak penyimpanan wajib, hingga laporan laba bersih riil.', 'mw-laundry' );

		$this->add_inline_editing_attributes( 'eyebrow', 'none' );
		$this->add_inline_editing_attributes( 'title', 'none' );
		$this->add_render_attribute( 'eyebrow', 'class', 'mwl-eyebrow' );
		$this->add_render_attribute( 'title', 'class', 'mwl-section-title' );

		$more_url = ! empty( $s['more_btn_url'] ) ? trim( (string) $s['more_btn_url'] ) : mwl_get_features_page_url();

		$sc_raw  = ! empty( $s['showcase_screens'] ) && is_array( $s['showcase_screens'] ) ? $s['showcase_screens'] : $this->get_default_showcase_screens();
		$sc_defs = $this->get_default_showcase_screens();
		$sc_json = array();
		foreach ( $sc_raw as $idx => $scr ) {
			$fb_tab    = $sc_defs[ $idx ]['tablet_image']['url'] ?? ( MWL_URI . '/assets/images/mockups/tab-kasir.webp' );
			$fb_hp     = $sc_defs[ $idx ]['phone_image']['url'] ?? ( MWL_URI . '/assets/images/mockups/hp-kasir.webp' );
			$sc_json[] = array(
				'tab_label' => $scr['tab_label'] ?? '',
				'title'     => $scr['screen_title'] ?? '',
				'desc'      => $scr['screen_desc'] ?? '',
				'tab_url'   => mwl_elementor_media_url( $scr['tablet_image'] ?? null, $fb_tab ),
				'hp_url'    => mwl_elementor_media_url( $scr['phone_image'] ?? null, $fb_hp ),
			);
		}
		?>
		<section id="<?php echo esc_attr( $sec_id ); ?>" class="mwl-section mwl-section-surface">
			<div class="mwl-container">
				<div class="mwl-section-head<?php echo 'alternating' === $layout_style ? ' mwl-section-head--center' : ''; ?>">
					<span <?php $this->print_render_attribute_string( 'eyebrow' ); ?>><?php echo esc_html( $s['eyebrow'] ); ?></span>
					<<?php echo esc_attr( $tag ); ?> <?php $this->print_render_attribute_string( 'title' ); ?>><?php echo esc_html( $s['title'] ); ?></<?php echo esc_attr( $tag ); ?>>
					<?php if ( '' !== $subtitle ) : ?>
						<p class="mwl-section-subtitle"><?php echo esc_html( $subtitle ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( 'cards' === $layout_style ) : ?>
					<?php
					$tones = array( '', ' mwl-icon-box--aqua', ' mwl-icon-box--coral' );
					$mcols = ( $s['mobile_cols'] ?? '1' ) === '2' ? ' mwl-feature-grid--m2' : '';
					$ipos  = ( $s['icon_position'] ?? 'top' ) === 'left' ? ' mwl-feature-grid--icon-left' : '';
					?>
					<div class="mwl-feature-grid<?php echo esc_attr( $mcols . $ipos ); ?>">
						<?php foreach ( $norm_items as $idx => $item ) : ?>
							<?php
							$tone     = $tones[ $idx % 3 ];
							$has_cust = ! empty( $item['custom_icon']['value'] );
							?>
							<article class="mwl-card mwl-feature-card">
								<div class="mwl-icon-box<?php echo esc_attr( $tone ); ?>">
									<?php
									if ( $has_cust && class_exists( '\Elementor\Icons_Manager' ) ) {
										\Elementor\Icons_Manager::render_icon( $item['custom_icon'], array( 'aria-hidden' => 'true' ) );
									} else {
										echo mwl_svg_icon( $item['item_icon'] ?? 'smartphone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									}
									?>
								</div>
								<div class="mwl-feature-card-body">
									<h3><?php echo esc_html( $item['item_title'] ?? '' ); ?></h3>
									<p><?php echo esc_html( $item['item_desc'] ?? '' ); ?></p>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<?php
					mwl_render_alternating_core_features_html(
						$norm_items,
						array(
							'show_more_btn'  => isset( $s['show_more_btn'] ) ? ( 'yes' === $s['show_more_btn'] ? 'yes' : 'no' ) : 'yes',
							'more_kicker'    => $s['more_kicker'] ?? '',
							'more_desc'      => $s['more_desc'] ?? '',
							'more_btn_label' => $s['more_btn_label'] ?? '',
							'more_btn_url'   => $more_url,
						)
					);
					?>
				<?php endif; ?>

				<?php if ( ( $s['show_showcase'] ?? 'yes' ) === 'yes' && ! empty( $sc_json ) ) : ?>
					<?php $first_sc = $sc_json[0]; ?>
					<div
						class="mwl-showcase-box"
						data-mwl-device-showcase
						data-showcase-screens="<?php echo esc_attr( wp_json_encode( $sc_json ) ); ?>"
					>
						<div class="mwl-showcase-head">
							<div>
								<?php if ( ! empty( $s['showcase_badge'] ) ) : ?>
									<span class="mwl-badge mwl-badge-primary"><?php echo esc_html( $s['showcase_badge'] ); ?></span>
								<?php endif; ?>
								<h3 data-sc-title><?php echo esc_html( $first_sc['title'] ); ?></h3>
								<p data-sc-desc><?php echo esc_html( $first_sc['desc'] ); ?></p>
							</div>
							<div class="mwl-showcase-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Pilih Tampilan Aplikasi', 'mw-laundry' ); ?>">
								<?php foreach ( $sc_json as $idx => $scr ) : ?>
									<button
										type="button"
										class="mwl-showcase-tab<?php echo 0 === $idx ? ' is-active' : ''; ?>"
										role="tab"
										aria-selected="<?php echo 0 === $idx ? 'true' : 'false'; ?>"
										data-sc-idx="<?php echo esc_attr( (string) $idx ); ?>"
									>
										<?php echo esc_html( $scr['tab_label'] ); ?>
									</button>
								<?php endforeach; ?>
							</div>
						</div>

						<div class="mwl-device-stage mwl-device-stage--showcase">
							<div class="mwl-tablet-frame">
								<span class="mwl-tablet-cam" aria-hidden="true"></span>
								<div class="mwl-device-screen">
									<img src="<?php echo esc_url( $first_sc['tab_url'] ); ?>" alt="<?php echo esc_attr( $first_sc['title'] ); ?>" width="1120" height="700" loading="lazy" decoding="async" data-sc-tablet />
								</div>
							</div>
							<div class="mwl-phone-frame">
								<span class="mwl-phone-notch" aria-hidden="true"></span>
								<div class="mwl-device-screen">
									<img src="<?php echo esc_url( $first_sc['hp_url'] ); ?>" alt="<?php echo esc_attr( $first_sc['title'] ); ?>" width="420" height="933" loading="lazy" decoding="async" data-sc-phone />
								</div>
							</div>
						</div>

						<!-- Mobile-Only Swipeable Phone Mockup Carousel (<= 768px) -->
						<div class="mwl-sc-mobile-wrap" data-mwl-sc-carousel>
							<?php if ( ! empty( $s['showcase_badge'] ) ) : ?>
								<div class="mwl-sc-mobile-top">
									<span class="mwl-badge mwl-badge-primary"><?php echo esc_html( $s['showcase_badge'] ); ?></span>
								</div>
							<?php endif; ?>
							<div class="mwl-sc-carousel-track" data-sc-track>
								<?php foreach ( $sc_json as $idx => $scr ) : ?>
									<article class="mwl-sc-slide" data-sc-slide="<?php echo esc_attr( (string) $idx ); ?>">
										<div class="mwl-sc-slide-head">
											<span class="mwl-sc-slide-pill"><?php echo esc_html( $scr['tab_label'] ); ?></span>
											<h3><?php echo esc_html( $scr['title'] ); ?></h3>
											<p><?php echo esc_html( $scr['desc'] ); ?></p>
										</div>
										<div class="mwl-sc-slide-phone">
											<div class="mwl-phone-frame mwl-phone-frame--slide">
												<span class="mwl-phone-notch" aria-hidden="true"></span>
												<div class="mwl-device-screen">
													<img
														src="<?php echo esc_url( $scr['hp_url'] ); ?>"
														alt="<?php echo esc_attr( $scr['title'] ); ?>"
														width="420"
														height="933"
														loading="lazy"
														decoding="async"
													/>
												</div>
											</div>
										</div>
									</article>
								<?php endforeach; ?>
							</div>
							<div class="mwl-wip-carousel-controls">
								<div class="mwl-wip-dots" role="tablist" aria-label="<?php esc_attr_e( 'Navigasi slide tampilan aplikasi', 'mw-laundry' ); ?>">
									<?php foreach ( $sc_json as $idx => $scr ) : ?>
										<button
											type="button"
											class="mwl-wip-dot<?php echo 0 === $idx ? ' is-active' : ''; ?>"
											data-sc-dot="<?php echo esc_attr( (string) $idx ); ?>"
											aria-label="<?php echo esc_attr( $scr['tab_label'] ); ?>"
										></button>
									<?php endforeach; ?>
								</div>
								<span class="mwl-wip-swipe-hint"><?php esc_html_e( 'Geser layar →', 'mw-laundry' ); ?></span>
							</div>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
