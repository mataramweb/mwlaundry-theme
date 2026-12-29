<?php
/**
 * Elementor Features Grid + Device Showcase Widget (100% Editable Cards, Icons & 5 Device Screens).
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

class MWL_Elementor_Features_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'mwl_features_grid';
	}

	public function get_title() {
		return __( 'MWL 04 · Grid Fitur & Mockup Aplikasi', 'mw-laundry' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	public function get_categories() {
		return array( 'mw-laundry' );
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
				'label' => __( 'Judul & Kartu Fitur Utama', 'mw-laundry' ),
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
			'title_tag',
			array(
				'label'   => __( 'Tag HTML Judul', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => array( 'h2' => 'H2', 'h3' => 'H3', 'div' => 'div' ),
			)
		);

		$this->add_control(
			'mobile_cols',
			array(
				'label'   => __( 'Kolom di Layar HP (Mobile)', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '1',
				'options' => array(
					'1' => __( '1 Kolom', 'mw-laundry' ),
					'2' => __( '2 Kolom Sejajar', 'mw-laundry' ),
				),
			)
		);

		$this->add_control(
			'icon_position',
			array(
				'label'   => __( 'Posisi Ikon Kartu', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'top',
				'options' => array(
					'top'  => __( 'Ikon di Atas', 'mw-laundry' ),
					'left' => __( 'Ikon di Kiri — Judul & Deskripsi di Kanan', 'mw-laundry' ),
				),
			)
		);

		$repeater = new \Elementor\Repeater();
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
			'item_icon',
			array(
				'label'   => __( 'Ikon Bawaan Tema', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'smartphone',
				'options' => array(
					'smartphone' => 'Smartphone / POS',
					'archive'    => 'Rak Penyimpanan',
					'message'    => 'WhatsApp',
					'qr-code'    => 'QR Code',
					'trending'   => 'Laporan Laba',
					'shield'     => 'Keamanan / Migrasi',
					'printer'    => 'Printer Thermal',
					'clock'      => 'Waktu / Estimasi',
				),
			)
		);
		$repeater->add_control(
			'custom_icon',
			array(
				'label'       => __( 'Ikon Kustom / Upload SVG (Opsional)', 'mw-laundry' ),
				'description' => __( 'Jika diisi, ikon kustom ini akan menggantikan ikon bawaan di atas.', 'mw-laundry' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => __( 'Daftar Kartu Fitur', 'mw-laundry' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ item_title }}}',
				'default'     => array(
					array(
						'item_title' => 'Kasir Split-Screen & Numpad Kg',
						'item_desc'  => 'Katalog layanan di kiri, keranjang & pilih parfum di kanan. Mendukung input berat desimal dan pindah kasir cepat via PIN 6-digit.',
						'item_icon'  => 'smartphone',
					),
					array(
						'item_title' => 'Manajemen Rak Anti-Hilang',
						'item_desc'  => 'Pesanan tidak bisa berstatus Siap Ambil sebelum operator memilih rak fisik. Saat diambil, kasir langsung melihat kode rak.',
						'item_icon'  => 'archive',
					),
					array(
						'item_title' => 'Antrean WhatsApp Anti-Blokir',
						'item_desc'  => 'Kirim nota digital, info cucian siap diambil, hingga pengingat H+3 dan H+7 secara terjadwal di jam operasional.',
						'item_icon'  => 'message',
					),
					array(
						'item_title' => 'Portal Cek Cucian Pelanggan',
						'item_desc'  => 'Pelanggan cukup scan QR di struk untuk melihat progres cuci, foto kondisi awal, kode rak, dan QRIS pembayaran.',
						'item_icon'  => 'qr-code',
					),
					array(
						'item_title' => 'Laporan Laba Riil & Shift Kas',
						'item_desc'  => 'Pisahkan omzet nota masuk dan uang tunai riil harian, catat pengeluaran outlet, serta hitung komisi operator otomatis.',
						'item_icon'  => 'trending',
					),
					array(
						'item_title' => 'Grup Member, Harga Khusus & Stempel',
						'item_desc'  => 'Atur diskon member, harga khusus Tamu Hotel/Villa tanpa label markup, hingga kartu stempel 10× cuci gratis 1 Kg yang tampil di WA & portal QR.',
						'item_icon'  => 'shield',
					),
				),
			)
		);

		$this->end_controls_section();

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
		$s       = $this->get_settings_for_display();
		$allowed = array( 'h2', 'h3', 'div' );
		$tag     = in_array( $s['title_tag'] ?? 'h2', $allowed, true ) ? $s['title_tag'] : 'h2';
		$sec_id  = ! empty( $s['section_id'] ) ? sanitize_title( $s['section_id'] ) : 'fitur';
		$items   = ! empty( $s['items'] ) && is_array( $s['items'] ) ? $s['items'] : array();
		if ( 6 === count( $items ) && 'Siap Migrasi Data Pelanggan' === (string) ( $items[5]['item_title'] ?? '' ) ) {
			$items[5]['item_title'] = 'Grup Member, Harga Khusus & Stempel';
			$items[5]['item_desc']  = 'Atur diskon member, harga khusus Tamu Hotel/Villa tanpa label markup, hingga kartu stempel 10× cuci gratis 1 Kg yang tampil di WA & portal QR.';
		}
		$tones   = array( '', ' mwl-icon-box--aqua', ' mwl-icon-box--coral' );
		$mcols   = ( $s['mobile_cols'] ?? '1' ) === '2' ? ' mwl-feature-grid--m2' : '';
		$ipos    = ( $s['icon_position'] ?? 'top' ) === 'left' ? ' mwl-feature-grid--icon-left' : '';

		$this->add_inline_editing_attributes( 'eyebrow', 'none' );
		$this->add_inline_editing_attributes( 'title', 'none' );
		$this->add_render_attribute( 'eyebrow', 'class', 'mwl-eyebrow' );
		$this->add_render_attribute( 'title', 'class', 'mwl-section-title' );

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
				<div class="mwl-section-head">
					<span <?php $this->print_render_attribute_string( 'eyebrow' ); ?>><?php echo esc_html( $s['eyebrow'] ); ?></span>
					<<?php echo esc_attr( $tag ); ?> <?php $this->print_render_attribute_string( 'title' ); ?>><?php echo esc_html( $s['title'] ); ?></<?php echo esc_attr( $tag ); ?>>
				</div>

				<div class="mwl-feature-grid<?php echo esc_attr( $mcols . $ipos ); ?>">
					<?php foreach ( $items as $idx => $item ) : ?>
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
