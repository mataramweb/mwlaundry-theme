<?php
/**
 * Elementor 5-Stage WIP Simulator Widget (100% Editable Stages, Texts & Azizah Photos).
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

class MWL_Elementor_WIP_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'mwl_wip_simulator';
	}

	public function get_title() {
		return __( 'MWL 03 · Alur Produksi 5 Tahap (Foto)', 'mw-laundry' );
	}

	public function get_icon() {
		return 'eicon-tabs';
	}

	public function get_categories() {
		return array( 'mw-laundry' );
	}

	protected function get_default_stages() {
		return array(
			array(
				'tab_num'       => '01',
				'tab_label'     => 'Diterima',
				'stage_badge'   => 'Tahap 1 • Kasir Outlet',
				'stage_heading' => 'Timbang, Foto Kondisi Awal & Cetak Nota QR',
				'stage_desc'    => 'Kasir memilih layanan kiloan/satuan dengan numpad desimal, memilih parfum, mencatat jumlah potong, dan mencetak struk thermal 58mm beserta link tracking WhatsApp.',
				'stage_status'  => 'Diterima (Antrian)',
				'stage_rack'    => 'Keranjang #14',
				'stage_image'   => array( 'url' => MWL_URI . '/assets/images/wip/wip-01-diterima.webp' ),
			),
			array(
				'tab_num'       => '02',
				'tab_label'     => 'Cuci & Kering',
				'stage_badge'   => 'Tahap 2 • Operator Cuci',
				'stage_heading' => 'Scan QR Keranjang & Catat Komisi Cuci',
				'stage_desc'    => 'Operator memindai QR keranjang untuk memindahkan status ke Cuci & Kering. Komisi per Kg/Pcs langsung tercatat ke akun operator secara otomatis.',
				'stage_status'  => 'Sedang Dicuci & Dikeringkan',
				'stage_rack'    => 'Mesin Dryer #02',
				'stage_image'   => array( 'url' => MWL_URI . '/assets/images/wip/wip-02-cuci.webp' ),
			),
			array(
				'tab_num'       => '03',
				'tab_label'     => 'Setrika',
				'stage_badge'   => 'Tahap 3 • Operator Setrika',
				'stage_heading' => 'Proses Setrika Uap & Cek Kelengkapan Potong',
				'stage_desc'    => 'Tim setrika memastikan jumlah pakaian sesuai catatan awal kasir sehingga tidak ada item tertinggal atau tertukar antar pelanggan.',
				'stage_status'  => 'Proses Setrika',
				'stage_rack'    => 'Meja Setrika #01',
				'stage_image'   => array( 'url' => MWL_URI . '/assets/images/wip/wip-03-setrika.webp' ),
			),
			array(
				'tab_num'       => '04',
				'tab_label'     => 'Masuk Rak',
				'stage_badge'   => 'Tahap 4 • Packing & Rak Wajib',
				'stage_heading' => 'Pilih Kode Rak Fisik & Picu WhatsApp Siap Ambil',
				'stage_desc'    => 'Sistem mewajibkan pemilihan kode rak sebelum status berubah menjadi Siap Ambil. Begitu rak dikonfirmasi, WhatsApp otomatis terkirim ke pelanggan.',
				'stage_status'  => 'Siap Ambil',
				'stage_rack'    => 'RAK B-04',
				'stage_image'   => array( 'url' => MWL_URI . '/assets/images/wip/wip-04-rak.webp' ),
			),
			array(
				'tab_num'       => '05',
				'tab_label'     => 'Diambil',
				'stage_badge'   => 'Tahap 5 • Meja Pengambilan',
				'stage_heading' => 'Pelunasan 1-Klik & Serah Terima Cepat',
				'stage_desc'    => 'Kasir cukup scan QR nota untuk melihat kode rak (RAK B-04) dan sisa tagihan. Setelah lunas ke shift aktif, status selesai dan rak kembali kosong.',
				'stage_status'  => 'Selesai Diambil',
				'stage_rack'    => 'Lunas • Shift Pagi',
				'stage_image'   => array( 'url' => MWL_URI . '/assets/images/wip/wip-05-diambil.webp' ),
			),
		);
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => __( 'Judul Seksi Alur Produksi', 'mw-laundry' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'section_id',
			array(
				'label'   => __( 'ID Anchor Seksi', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'alur-wip',
			)
		);

		$this->add_control(
			'eyebrow',
			array(
				'label'   => __( 'Label Atas', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => mwl_text( 'wip_eyebrow' ),
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => __( 'Judul Bagian', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => mwl_text( 'wip_title' ),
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
			'subtitle',
			array(
				'label'   => __( 'Subjudul', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => mwl_text( 'wip_subtitle' ),
			)
		);

		$this->add_control(
			'invoice_no',
			array(
				'label'   => __( 'Contoh Nomor Nota di Kartu', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'INV-BTN-2612-0148',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_stages',
			array(
				'label' => __( 'Daftar Tahapan & Foto Aktivitas', 'mw-laundry' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$rep = new \Elementor\Repeater();
		$rep->add_control(
			'tab_num',
			array(
				'label'   => __( 'Nomor Tab', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '01',
			)
		);
		$rep->add_control(
			'tab_label',
			array(
				'label'   => __( 'Nama Tab', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Diterima', 'mw-laundry' ),
			)
		);
		$rep->add_control(
			'stage_image',
			array(
				'label'   => __( 'Foto Aktivitas Tahap Ini (4:3)', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array(
					'url' => MWL_URI . '/assets/images/wip/wip-01-diterima.webp',
				),
			)
		);
		$rep->add_control(
			'stage_badge',
			array(
				'label'   => __( 'Badge Peran', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Tahap 1 • Kasir Outlet', 'mw-laundry' ),
			)
		);
		$rep->add_control(
			'stage_heading',
			array(
				'label'   => __( 'Judul Tahap', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Timbang, Foto Kondisi Awal & Cetak Nota QR', 'mw-laundry' ),
			)
		);
		$rep->add_control(
			'stage_desc',
			array(
				'label'   => __( 'Deskripsi Tahap', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => __( 'Penjelasan proses tahap ini.', 'mw-laundry' ),
			)
		);
		$rep->add_control(
			'stage_status',
			array(
				'label'   => __( 'Status di Nota', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Diterima (Antrian)', 'mw-laundry' ),
			)
		);
		$rep->add_control(
			'stage_rack',
			array(
				'label'   => __( 'Lokasi / Aksi di Nota', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Keranjang #14', 'mw-laundry' ),
			)
		);

		$this->add_control(
			'stages',
			array(
				'label'       => __( 'Tahapan Produksi (Klik untuk Edit Foto & Teks)', 'mw-laundry' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ tab_num }}} · {{{ tab_label }}}',
				'default'     => $this->get_default_stages(),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s        = $this->get_settings_for_display();
		$allowed  = array( 'h2', 'h3', 'div' );
		$tag      = in_array( $s['title_tag'] ?? 'h2', $allowed, true ) ? $s['title_tag'] : 'h2';
		$sec_id   = ! empty( $s['section_id'] ) ? sanitize_title( $s['section_id'] ) : 'alur-wip';
		$inv_no   = ! empty( $s['invoice_no'] ) ? $s['invoice_no'] : 'INV-BTN-2612-0148';
		$raw_list = ! empty( $s['stages'] ) && is_array( $s['stages'] ) ? $s['stages'] : $this->get_default_stages();
		$defaults = $this->get_default_stages();

		$js_stages = array();
		foreach ( $raw_list as $idx => $st ) {
			$fb_img      = isset( $defaults[ $idx ]['stage_image']['url'] ) ? $defaults[ $idx ]['stage_image']['url'] : MWL_URI . '/assets/images/wip/wip-01-diterima.webp';
			$resolved_im = mwl_elementor_media_url( $st['stage_image'] ?? null, $fb_img );
			if ( str_contains( $resolved_im, '/assets/images/wip/' ) && ! str_contains( $resolved_im, 'ver=' ) ) {
				$resolved_im .= '?ver=' . rawurlencode( MWL_VERSION );
			}
			$js_stages[] = array(
				'num'     => $st['tab_num'] ?? sprintf( '%02d', $idx + 1 ),
				'tab'     => $st['tab_label'] ?? '',
				'badge'   => $st['stage_badge'] ?? '',
				'heading' => $st['stage_heading'] ?? '',
				'desc'    => $st['stage_desc'] ?? '',
				'status'  => $st['stage_status'] ?? '',
				'rack'    => $st['stage_rack'] ?? '',
				'img'     => $resolved_im,
			);
		}

		if ( empty( $js_stages ) ) {
			return;
		}
		$first = $js_stages[0];

		$this->add_inline_editing_attributes( 'eyebrow', 'none' );
		$this->add_inline_editing_attributes( 'title', 'none' );
		$this->add_inline_editing_attributes( 'subtitle', 'none' );

		$this->add_render_attribute( 'eyebrow', 'class', 'mwl-eyebrow' );
		$this->add_render_attribute( 'title', 'class', 'mwl-section-title' );
		$this->add_render_attribute( 'subtitle', 'class', 'mwl-section-subtitle' );
		?>
		<section id="<?php echo esc_attr( $sec_id ); ?>" class="mwl-section">
			<div class="mwl-container">
				<div class="mwl-section-head">
					<span <?php $this->print_render_attribute_string( 'eyebrow' ); ?>><?php echo esc_html( $s['eyebrow'] ); ?></span>
					<<?php echo esc_attr( $tag ); ?> <?php $this->print_render_attribute_string( 'title' ); ?>><?php echo esc_html( $s['title'] ); ?></<?php echo esc_attr( $tag ); ?>>
					<p <?php $this->print_render_attribute_string( 'subtitle' ); ?>><?php echo esc_html( $s['subtitle'] ); ?></p>
				</div>

				<div class="mwl-card mwl-wip-box" data-mwl-wip data-wip-stages="<?php echo esc_attr( wp_json_encode( $js_stages ) ); ?>">
					<div class="mwl-wip-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Tahapan Produksi Laundry', 'mw-laundry' ); ?>">
						<?php foreach ( $js_stages as $idx => $st ) : ?>
							<button
								type="button"
								class="mwl-wip-tab<?php echo 0 === $idx ? ' is-active' : ''; ?>"
								role="tab"
								aria-selected="<?php echo 0 === $idx ? 'true' : 'false'; ?>"
								data-stage="<?php echo esc_attr( (string) $idx ); ?>"
							>
								<span class="mwl-num"><?php echo esc_html( $st['num'] ); ?></span>
								<?php echo esc_html( $st['tab'] ); ?>
							</button>
						<?php endforeach; ?>
					</div>

					<div class="mwl-wip-panel">
						<div class="mwl-wip-info">
							<span class="mwl-badge mwl-badge-aqua" data-wip-badge><?php echo esc_html( $first['badge'] ); ?></span>
							<h3 data-wip-heading><?php echo esc_html( $first['heading'] ); ?></h3>
							<p data-wip-desc><?php echo esc_html( $first['desc'] ); ?></p>
							<div class="mwl-wip-ticket">
								<div class="mwl-wip-ticket-row">
									<span><?php esc_html_e( 'No. Nota', 'mw-laundry' ); ?></span>
									<strong class="mwl-num"><?php echo esc_html( $inv_no ); ?></strong>
								</div>
								<div class="mwl-wip-ticket-row">
									<span><?php esc_html_e( 'Status', 'mw-laundry' ); ?></span>
									<strong data-wip-status><?php echo esc_html( $first['status'] ); ?></strong>
								</div>
								<div class="mwl-wip-ticket-row">
									<span><?php esc_html_e( 'Lokasi / Aksi', 'mw-laundry' ); ?></span>
									<strong class="mwl-num" data-wip-rack><?php echo esc_html( $first['rack'] ); ?></strong>
								</div>
							</div>
						</div>
						<div class="mwl-wip-preview">
							<figure class="mwl-wip-media">
								<img
									data-wip-img
									src="<?php echo esc_url( $first['img'] ); ?>"
									alt="<?php echo esc_attr( $first['badge'] . ' — ' . $first['heading'] ); ?>"
									width="800"
									height="600"
									loading="lazy"
									decoding="async"
								/>
							</figure>
						</div>
					</div>

					<!-- Mobile Native Swipeable Slide Carousel (<= 768px) -->
					<div class="mwl-wip-mobile-wrap" data-mwl-wip-carousel>
						<div class="mwl-wip-carousel-track" data-wip-track>
							<?php foreach ( $js_stages as $idx => $st ) : ?>
								<article class="mwl-wip-slide" data-wip-slide="<?php echo esc_attr( (string) $idx ); ?>">
									<figure class="mwl-wip-slide-media">
										<img
											src="<?php echo esc_url( $st['img'] ); ?>"
											alt="<?php echo esc_attr( $st['badge'] . ' — ' . $st['heading'] ); ?>"
											width="800"
											height="600"
											loading="lazy"
											decoding="async"
										/>
										<span class="mwl-wip-slide-step mwl-num"><?php echo esc_html( $st['num'] . ' / ' . sprintf( '%02d', count( $js_stages ) ) ); ?></span>
									</figure>
									<div class="mwl-wip-slide-body">
										<span class="mwl-badge mwl-badge-aqua"><?php echo esc_html( $st['badge'] ); ?></span>
										<h3><?php echo esc_html( $st['heading'] ); ?></h3>
										<p><?php echo esc_html( $st['desc'] ); ?></p>
										<div class="mwl-wip-ticket mwl-wip-ticket--compact">
											<div class="mwl-wip-ticket-row">
												<span><?php esc_html_e( 'Status', 'mw-laundry' ); ?></span>
												<strong><?php echo esc_html( $st['status'] ); ?></strong>
											</div>
											<div class="mwl-wip-ticket-row">
												<span><?php esc_html_e( 'Lokasi / Aksi', 'mw-laundry' ); ?></span>
												<strong class="mwl-num"><?php echo esc_html( $st['rack'] ); ?></strong>
											</div>
										</div>
									</div>
								</article>
							<?php endforeach; ?>
						</div>
						<div class="mwl-wip-carousel-controls">
							<div class="mwl-wip-dots" role="tablist" aria-label="<?php esc_attr_e( 'Navigasi slide tahapan produksi', 'mw-laundry' ); ?>">
								<?php foreach ( $js_stages as $idx => $st ) : ?>
									<button
										type="button"
										class="mwl-wip-dot<?php echo 0 === $idx ? ' is-active' : ''; ?>"
										data-wip-dot="<?php echo esc_attr( (string) $idx ); ?>"
										aria-label="<?php echo esc_attr( 'Tahap ' . ( $idx + 1 ) . ': ' . $st['tab'] ); ?>"
									></button>
								<?php endforeach; ?>
							</div>
							<span class="mwl-wip-swipe-hint"><?php esc_html_e( 'Geser kartu →', 'mw-laundry' ); ?></span>
						</div>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}
