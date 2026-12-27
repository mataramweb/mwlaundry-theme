<?php
/**
 * Elementor Pricing Widgets (100% Editable ALL-IN-ONE Calculator + Single Card).
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

class MWL_Elementor_Pricing_Calculator_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'mwl_pricing_calculator';
	}

	public function get_title() {
		return __( 'MWL 05 · Kalkulator Harga Outlet', 'mw-laundry' );
	}

	public function get_icon() {
		return 'eicon-price-list';
	}

	public function get_categories() {
		return array( 'mw-laundry' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => __( 'Judul & Daftar Fitur Paket', 'mw-laundry' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'eyebrow',
			array(
				'label'   => __( 'Label Atas', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => mwl_text( 'pricing_eyebrow' ),
			)
		);

		$this->add_control(
			'badge_text',
			array(
				'label'   => __( 'Badge Samping Judul', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'ALL-IN-ONE',
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => __( 'Judul Paket', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Paket Lengkap Tanpa Batas (Per Outlet)', 'mw-laundry' ),
			)
		);

		$this->add_control(
			'subtitle',
			array(
				'label'   => __( 'Deskripsi', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => __( 'Semua fitur terbuka penuh — harga mengikuti jumlah outlet aktif. Mulai dari Rp 99.000/outlet/bulan.', 'mw-laundry' ),
			)
		);

		$this->add_control(
			'features_heading',
			array(
				'label'   => __( 'Judul Daftar Fitur Kanan', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Seluruh Fitur Termasuk (Tanpa Batasan Paket):', 'mw-laundry' ),
			)
		);

		$this->add_control(
			'features_list',
			array(
				'label'   => __( 'Daftar Fitur (1 per baris)', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 6,
				'default' => "100% Semua Fitur Terbuka Tanpa Batas Nota & Pelanggan\nAplikasi Kasir POS Android, Windows & Web + Cetak Bluetooth 58mm/80mm & Logo\nNotifikasi & Pengingat Ambil Cucian WA Otomatis (H+3 & H+7) via MW WA Gateway\nManajemen Rak Anti-Hilang, QR Tracking Mandiri & Foto Kondisi\nHitung Komisi Karyawan Produksi, Shift Kasir & Laporan Laba Rugi\nDashboard Gabungan Multi-Outlet & Export / Import Excel",
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_rates',
			array(
				'label' => __( 'Nominal Tarif & Tombol WhatsApp', 'mw-laundry' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'monthly_rate',
			array(
				'label'   => __( 'Harga Bulanan per Outlet (Rp)', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 99000,
				'step'    => 5000,
			)
		);

		$this->add_control(
			'yearly_first',
			array(
				'label'   => __( 'Harga Tahunan Outlet ke-1 (Rp)', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 990000,
				'step'    => 10000,
			)
		);

		$this->add_control(
			'yearly_extra',
			array(
				'label'   => __( 'Harga Tahunan Cabang Tambahan (Rp)', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 690000,
				'step'    => 10000,
			)
		);

		$this->add_control(
			'cta_label',
			array(
				'label'   => __( 'Teks Tombol Daftar WA', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Daftar & Konsultasi via WhatsApp', 'mw-laundry' ),
			)
		);

		$this->add_control(
			'wa_number',
			array(
				'label'       => __( 'Nomor WhatsApp Tujuan (Opsional)', 'mw-laundry' ),
				'description' => __( 'Kosongkan untuk mengikuti Nomor WhatsApp utama di Customizer.', 'mw-laundry' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s        = $this->get_settings_for_display();
		$features = array_filter( array_map( 'trim', explode( "\n", (string) ( $s['features_list'] ?? '' ) ) ) );
		mwl_render_pricing_calculator_html(
			array(
				'eyebrow'          => $s['eyebrow'] ?? '',
				'badge_text'       => $s['badge_text'] ?? 'ALL-IN-ONE',
				'title'            => $s['title'] ?? '',
				'subtitle'         => $s['subtitle'] ?? '',
				'features_heading' => $s['features_heading'] ?? '',
				'features'         => $features,
				'monthly_rate'     => $s['monthly_rate'] ?? 99000,
				'yearly_first'     => $s['yearly_first'] ?? 990000,
				'yearly_extra'     => $s['yearly_extra'] ?? 690000,
				'cta_label'        => $s['cta_label'] ?? '',
				'wa_number'        => $s['wa_number'] ?? '',
			)
		);
	}
}

class MWL_Elementor_Pricing_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'mwl_pricing_card';
	}

	public function get_title() {
		return __( 'MWL Kartu Harga Satuan', 'mw-laundry' );
	}

	public function get_icon() {
		return 'eicon-price-table';
	}

	public function get_categories() {
		return array( 'mw-laundry' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => __( 'Detail Paket', 'mw-laundry' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'tier_name',
			array(
				'label'   => __( 'Nama Paket', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( '2 Outlet (Tahunan)', 'mw-laundry' ),
			)
		);

		$this->add_control(
			'price_text',
			array(
				'label'   => __( 'Harga', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Rp 1.680.000',
			)
		);

		$this->add_control(
			'period_text',
			array(
				'label'   => __( 'Periode', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( '/tahun', 'mw-laundry' ),
			)
		);

		$this->add_control(
			'description',
			array(
				'label'   => __( 'Deskripsi Singkat', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => __( 'Hemat Rp 696.000/thn (~Rp 70.000/outlet/bln). Semua fitur terbuka penuh.', 'mw-laundry' ),
			)
		);

		$this->add_control(
			'features_list',
			array(
				'label'   => __( 'Daftar Fitur (1 per baris)', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => "100% Semua Fitur Terbuka Tanpa Batas Nota & Pelanggan\nAplikasi Kasir POS Android + Cetak Bluetooth 58mm/80mm\nNotifikasi WA Otomatis & Reminder H+3/H+7",
			)
		);

		$this->add_control(
			'is_featured',
			array(
				'label'   => __( 'Sorot Paket Unggulan', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);

		$this->add_control(
			'cta_label',
			array(
				'label'   => __( 'Teks Tombol', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Pilih Paket Ini', 'mw-laundry' ),
			)
		);

		$this->add_control(
			'cta_link',
			array(
				'label'   => __( 'Link Tombol', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array(
					'url' => mwl_whatsapp_url( '', 'Halo, saya tertarik dengan paket MW Laundry POS.' ),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s        = $this->get_settings_for_display();
		$featured = ( 'yes' === ( $s['is_featured'] ?? '' ) ) ? ' mwl-pricing-featured' : '';
		$lines    = array_filter( array_map( 'trim', explode( "\n", (string) ( $s['features_list'] ?? '' ) ) ) );
		$cta_url  = ! empty( $s['cta_link']['url'] ) ? $s['cta_link']['url'] : '#';
		?>
		<div class="mwl-card mwl-pricing-card<?php echo esc_attr( $featured ); ?>">
			<div class="mwl-pricing-tier"><?php echo esc_html( $s['tier_name'] ); ?></div>
			<div class="mwl-pricing-price mwl-num">
				<?php echo esc_html( $s['price_text'] ); ?><span><?php echo esc_html( $s['period_text'] ); ?></span>
			</div>
			<p class="mwl-pricing-desc"><?php echo esc_html( $s['description'] ); ?></p>
			<ul class="mwl-list mwl-list-check">
				<?php foreach ( $lines as $line ) : ?>
					<li><?php echo mwl_svg_icon( 'check', 'mwl-icon-sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $line ); ?></span></li>
				<?php endforeach; ?>
			</ul>
			<a href="<?php echo esc_url( $cta_url ); ?>" class="mwl-btn <?php echo $featured ? 'mwl-btn-primary' : 'mwl-btn-outline'; ?> mwl-btn-block">
				<?php echo esc_html( $s['cta_label'] ); ?>
			</a>
		</div>
		<?php
	}
}
