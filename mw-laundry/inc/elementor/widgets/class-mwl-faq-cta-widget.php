<?php
/**
 * Elementor FAQ & CTA Banner Widgets (100% Editable Repeaters, Buttons & Links).
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

class MWL_Elementor_FAQ_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'mwl_faq';
	}

	public function get_title() {
		return __( 'MWL 06 · FAQ Accordion', 'mw-laundry' );
	}

	public function get_icon() {
		return 'eicon-accordion';
	}

	public function get_categories() {
		return array( 'mw-laundry' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => __( 'Judul & Daftar FAQ', 'mw-laundry' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'section_id',
			array(
				'label'   => __( 'ID Anchor Seksi', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'faq',
			)
		);

		$this->add_control(
			'eyebrow',
			array(
				'label'   => __( 'Label Atas', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => mwl_text( 'faq_eyebrow' ),
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => __( 'Judul Bagian', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => mwl_text( 'faq_title' ),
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

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'question',
			array(
				'label'   => __( 'Pertanyaan', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Pertanyaan pelanggan?', 'mw-laundry' ),
			)
		);
		$repeater->add_control(
			'answer',
			array(
				'label'   => __( 'Jawaban', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => __( 'Jawaban lengkap dan jelas.', 'mw-laundry' ),
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => __( 'Pertanyaan & Jawaban', 'mw-laundry' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ question }}}',
				'default'     => array(
					array(
						'question' => 'Apakah bisa berjalan di tablet Android spesifikasi standar & printer Bluetooth 58mm?',
						'answer'   => 'Ya. Aplikasi dirancang ringan untuk tablet Android RAM 2GB/3GB dengan cache katalog lokal dan dukungan cetak struk thermal Bluetooth 58mm maupun 80mm.',
					),
					array(
						'question' => 'Bagaimana cara kerja pengingat WhatsApp agar nomor outlet tidak mudah terblokir?',
						'answer'   => 'Pengiriman pesan berjalan lewat antrean latar belakang dengan jeda acak 8–20 detik antar pesan, variasi sapaan, serta pembatasan jam kirim pengingat H+3/H+7 hanya pada pukul 08:30–20:00.',
					),
					array(
						'question' => 'Apakah pelanggan harus instal aplikasi atau membuat akun untuk cek cucian?',
						'answer'   => 'Tidak perlu. Pelanggan cukup klik tautan nota yang dikirim ke WhatsApp atau scan QR di struk kertas untuk langsung melihat progres, kode rak, dan QRIS pembayaran.',
					),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s       = $this->get_settings_for_display();
		$allowed = array( 'h2', 'h3', 'div' );
		$tag     = in_array( $s['title_tag'] ?? 'h2', $allowed, true ) ? $s['title_tag'] : 'h2';
		$sec_id  = ! empty( $s['section_id'] ) ? sanitize_title( $s['section_id'] ) : 'faq';
		$items   = ! empty( $s['items'] ) && is_array( $s['items'] ) ? $s['items'] : array();

		$this->add_inline_editing_attributes( 'eyebrow', 'none' );
		$this->add_inline_editing_attributes( 'title', 'none' );
		$this->add_render_attribute( 'eyebrow', 'class', 'mwl-eyebrow' );
		$this->add_render_attribute( 'title', 'class', 'mwl-section-title' );
		?>
		<section id="<?php echo esc_attr( $sec_id ); ?>" class="mwl-section mwl-section-surface">
			<div class="mwl-container mwl-container-narrow">
				<div class="mwl-section-head">
					<span <?php $this->print_render_attribute_string( 'eyebrow' ); ?>><?php echo esc_html( $s['eyebrow'] ); ?></span>
					<<?php echo esc_attr( $tag ); ?> <?php $this->print_render_attribute_string( 'title' ); ?>><?php echo esc_html( $s['title'] ); ?></<?php echo esc_attr( $tag ); ?>>
				</div>
				<div class="mwl-faq-list">
					<?php foreach ( $items as $idx => $item ) : ?>
						<details class="mwl-card mwl-faq-item"<?php echo 0 === $idx ? ' open' : ''; ?>>
							<summary><?php echo esc_html( $item['question'] ?? '' ); ?></summary>
							<p><?php echo esc_html( $item['answer'] ?? '' ); ?></p>
						</details>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	}
}

class MWL_Elementor_CTA_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'mwl_cta_banner';
	}

	public function get_title() {
		return __( 'MWL 07 · Banner CTA Bawah', 'mw-laundry' );
	}

	public function get_icon() {
		return 'eicon-call-to-action';
	}

	public function get_categories() {
		return array( 'mw-laundry' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => __( 'Konten & Tombol CTA', 'mw-laundry' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'badge_text',
			array(
				'label'   => __( 'Badge Atas', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Gratis Migrasi Data', 'mw-laundry' ),
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => __( 'Judul CTA', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => __( 'Mau Pindah dari Aplikasi Lama? Gratis Migrasi Data Outlet Anda!', 'mw-laundry' ),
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
			'desc',
			array(
				'label'   => __( 'Deskripsi', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => __( 'Tim kami bantu pindahkan ribuan data pelanggan, saldo deposit, & daftar layanan dari aplikasi lama (Majoo, Smartlink, Excel, dll.) sampai siap pakai — 100% gratis tanpa ribet.', 'mw-laundry' ),
			)
		);

		$this->add_control(
			'btn_label',
			array(
				'label'   => __( 'Teks Tombol Utama (WA)', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Konsultasi Gratis', 'mw-laundry' ),
			)
		);

		$this->add_control(
			'btn_url',
			array(
				'label'   => __( 'Link Tombol Utama', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array(
					'url'         => mwl_whatsapp_url( '', 'Halo tim MW Laundry, saya ingin konsultasi pindah aplikasi & gratis migrasi data outlet saya.' ),
					'is_external' => true,
				),
			)
		);

		$this->add_control(
			'show_mascot',
			array(
				'label'        => __( 'Tampilkan Karakter Azizah di Kanan', 'mw-laundry' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_demo_btn',
			array(
				'label'        => __( 'Tampilkan Tombol Kedua (Portal Demo)', 'mw-laundry' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'demo_btn_label',
			array(
				'label'     => __( 'Teks Tombol Kedua', 'mw-laundry' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => __( 'Buka Portal Demo', 'mw-laundry' ),
				'condition' => array( 'show_demo_btn' => 'yes' ),
			)
		);

		$this->add_control(
			'demo_btn_url',
			array(
				'label'     => __( 'Link Tombol Kedua', 'mw-laundry' ),
				'type'      => \Elementor\Controls_Manager::URL,
				'default'   => array(
					'url'         => get_theme_mod( 'mwl_demo_url', 'https://app.mwlaundry.id' ),
					'is_external' => true,
				),
				'condition' => array( 'show_demo_btn' => 'yes' ),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s        = $this->get_settings_for_display();
		$allowed  = array( 'h2', 'h3', 'div' );
		$tag      = in_array( $s['title_tag'] ?? 'h2', $allowed, true ) ? $s['title_tag'] : 'h2';

		$badge_txt = isset( $s['badge_text'] ) ? trim( (string) $s['badge_text'] ) : '';
		if ( '' === $badge_txt || 'Mulai Sekarang' === $badge_txt ) {
			$badge_txt = __( 'Gratis Migrasi Data', 'mw-laundry' );
		}

		$title_txt = isset( $s['title'] ) ? trim( (string) $s['title'] ) : '';
		if ( '' === $title_txt || 'Siap Rapikan Operasional Laundry Anda Minggu Ini?' === $title_txt ) {
			$title_txt = __( 'Mau Pindah dari Aplikasi Lama? Gratis Migrasi Data Outlet Anda!', 'mw-laundry' );
		}

		$desc_txt = isset( $s['desc'] ) ? trim( (string) $s['desc'] ) : '';
		if ( '' === $desc_txt || str_starts_with( $desc_txt, 'Jadwalkan demo singkat 15 menit' ) ) {
			$desc_txt = __( 'Tim kami bantu pindahkan ribuan data pelanggan, saldo deposit, & daftar layanan dari aplikasi lama (Majoo, Smartlink, Excel, dll.) sampai siap pakai — 100% gratis tanpa ribet.', 'mw-laundry' );
		}

		$btn_url = ! empty( $s['btn_url']['url'] ) ? $s['btn_url']['url'] : mwl_whatsapp_url( '', 'Halo tim MW Laundry, saya ingin konsultasi pindah aplikasi & gratis migrasi data outlet saya.' );
		$btn_lbl = ! empty( $s['btn_label'] ) ? trim( (string) $s['btn_label'] ) : __( 'Konsultasi Gratis', 'mw-laundry' );
		if ( in_array( $btn_lbl, array( 'Chat WhatsApp Sekarang', 'Chat Sekarang' ), true ) ) {
			$btn_lbl = __( 'Konsultasi Gratis', 'mw-laundry' );
			$btn_url = mwl_whatsapp_url( '', 'Halo tim MW Laundry, saya ingin konsultasi pindah aplikasi & gratis migrasi data outlet saya.' );
		}

		$demo_url    = ! empty( $s['demo_btn_url']['url'] ) ? $s['demo_btn_url']['url'] : get_theme_mod( 'mwl_demo_url', 'https://app.mwlaundry.id' );
		$demo_lbl    = ! empty( $s['demo_btn_label'] ) ? $s['demo_btn_label'] : __( 'Buka Portal Demo', 'mw-laundry' );
		$show_mascot = ( $s['show_mascot'] ?? 'yes' ) === 'yes';
		$mascot_url  = MWL_URI . '/assets/images/azizah-cta.webp?ver=' . rawurlencode( MWL_VERSION );

		$this->add_inline_editing_attributes( 'badge_text', 'none' );
		$this->add_inline_editing_attributes( 'title', 'none' );
		$this->add_inline_editing_attributes( 'desc', 'none' );
		$this->add_inline_editing_attributes( 'btn_label', 'none' );
		$this->add_inline_editing_attributes( 'demo_btn_label', 'none' );

		$this->add_render_attribute( 'badge_text', 'class', 'mwl-badge mwl-badge-aqua' );
		?>
		<section class="mwl-cta-bridge-section">
			<div class="mwl-container">
				<div class="mwl-cta-banner mwl-cta-banner--bridge<?php echo $show_mascot ? ' mwl-cta-banner--has-mascot' : ''; ?>">
					<div class="mwl-cta-main">
						<div class="mwl-cta-copy">
							<?php if ( '' !== $badge_txt ) : ?>
								<span <?php $this->print_render_attribute_string( 'badge_text' ); ?>><?php echo esc_html( $badge_txt ); ?></span>
							<?php endif; ?>
							<<?php echo esc_attr( $tag ); ?> <?php $this->print_render_attribute_string( 'title' ); ?>><?php echo esc_html( $title_txt ); ?></<?php echo esc_attr( $tag ); ?>>
							<p <?php $this->print_render_attribute_string( 'desc' ); ?>><?php echo esc_html( $desc_txt ); ?></p>
						</div>
						<div class="mwl-cta-action">
							<a href="<?php echo esc_url( $btn_url ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-btn mwl-btn-accent">
								<?php echo mwl_svg_icon( 'message', 'mwl-icon-sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span <?php $this->print_render_attribute_string( 'btn_label' ); ?>><?php echo esc_html( $btn_lbl ); ?></span>
							</a>
							<?php if ( ( $s['show_demo_btn'] ?? 'yes' ) === 'yes' && '' !== $demo_url ) : ?>
								<a href="<?php echo esc_url( $demo_url ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-btn mwl-btn-hero-glass">
									<span <?php $this->print_render_attribute_string( 'demo_btn_label' ); ?>><?php echo esc_html( $demo_lbl ); ?></span>
								</a>
							<?php endif; ?>
						</div>
					</div>
					<?php if ( $show_mascot ) : ?>
						<div class="mwl-cta-mascot" aria-hidden="true">
							<img
								src="<?php echo esc_url( $mascot_url ); ?>"
								alt="<?php esc_attr_e( 'Azizah — Brand Ambassador MW Laundry POS', 'mw-laundry' ); ?>"
								width="420"
								height="580"
								loading="lazy"
								decoding="async"
							/>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
