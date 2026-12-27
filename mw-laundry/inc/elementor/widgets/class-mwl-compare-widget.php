<?php
/**
 * Elementor Comparison Widget (100% Editable Table Rows, Screenshot & Headers).
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

class MWL_Elementor_Compare_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'mwl_compare';
	}

	public function get_title() {
		return __( 'MWL 02 · Perbandingan Kasir', 'mw-laundry' );
	}

	public function get_icon() {
		return 'eicon-columns';
	}

	public function get_categories() {
		return array( 'mw-laundry' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => __( 'Judul & Gambar Kiri', 'mw-laundry' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'section_id',
			array(
				'label'   => __( 'ID Anchor Seksi', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'perbandingan',
			)
		);

		$this->add_control(
			'eyebrow',
			array(
				'label'   => __( 'Label Atas', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => mwl_text( 'compare_eyebrow' ),
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => __( 'Judul Bagian', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => mwl_text( 'compare_title' ),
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
				'label'   => __( 'Subjudul / Penjelasan', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => __( 'Dibangun khusus mengikuti alur kerja outlet laundry Indonesia — bukan kasir toko kelontong yang dipaksakan.', 'mw-laundry' ),
			)
		);

		$this->add_control(
			'side_image',
			array(
				'label'   => __( 'Gambar Ilustrasi Kiri', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array(
					'url' => MWL_URI . '/assets/images/pin-switch-ui.jpg',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_table',
			array(
				'label' => __( 'Tabel Perbandingan (Baris Editable)', 'mw-laundry' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'col_need_label',
			array(
				'label'   => __( 'Judul Kolom 1', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Kebutuhan Outlet', 'mw-laundry' ),
			)
		);

		$this->add_control(
			'col_mw_label',
			array(
				'label'   => __( 'Judul Kolom 2 (Unggulan)', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'MW Laundry', 'mw-laundry' ),
			)
		);

		$this->add_control(
			'col_other_label',
			array(
				'label'   => __( 'Judul Kolom 3 (Pembanding)', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Kasir Biasa', 'mw-laundry' ),
			)
		);

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'row_label',
			array(
				'label'   => __( 'Kebutuhan / Fitur', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Fitur Laundry', 'mw-laundry' ),
			)
		);
		$repeater->add_control(
			'row_sub',
			array(
				'label'   => __( 'Keterangan Singkat', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Penjelasan singkat manfaat fitur.', 'mw-laundry' ),
			)
		);
		$repeater->add_control(
			'row_mw',
			array(
				'label'   => __( 'Nilai MW Laundry', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Lengkap', 'mw-laundry' ),
			)
		);
		$repeater->add_control(
			'row_other',
			array(
				'label'   => __( 'Nilai Kasir Biasa', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Manual', 'mw-laundry' ),
			)
		);

		$this->add_control(
			'rows',
			array(
				'label'       => __( 'Baris Perbandingan', 'mw-laundry' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ row_label }}}',
				'default'     => array(
					array(
						'row_label' => 'Tracking Produksi WIP 5 Tahap',
						'row_sub'   => 'Diterima → Cuci → Setrika → Rak → Diambil',
						'row_mw'    => 'Lengkap',
						'row_other' => 'Tidak ada',
					),
					array(
						'row_label' => 'Wajib Kode Rak Anti-Hilang',
						'row_sub'   => 'Cegah cucian tertukar saat pengambilan',
						'row_mw'    => 'Otomatis',
						'row_other' => 'Manual',
					),
					array(
						'row_label' => 'Pengingat WhatsApp H+3 & H+7',
						'row_sub'   => 'Antrean anti-blokir & jam kirim aman',
						'row_mw'    => 'Terjadwal',
						'row_other' => 'Manual WA',
					),
					array(
						'row_label' => 'Komisi Operator Cuci & Setrika',
						'row_sub'   => 'Hitung otomatis per Kg / Pcs saat scan QR',
						'row_mw'    => 'Otomatis',
						'row_other' => 'Buku / Excel',
					),
					array(
						'row_label' => 'Ganti Staf Cepat (PIN 6-Digit)',
						'row_sub'   => '1 tablet dipakai bergantian tanpa logout',
						'row_mw'    => '< 2 Detik',
						'row_other' => 'Logout ulang',
					),
				),
			)
		);

		$this->add_control(
			'foot_btn_label',
			array(
				'label'   => __( 'Teks Tombol Bawah Tabel', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Lihat Kalkulator Harga per Outlet ›', 'mw-laundry' ),
			)
		);

		$this->add_control(
			'foot_btn_url',
			array(
				'label'   => __( 'Link Tombol Bawah Tabel', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array( 'url' => '#harga' ),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s       = $this->get_settings_for_display();
		$allowed = array( 'h2', 'h3', 'div' );
		$tag     = in_array( $s['title_tag'] ?? 'h2', $allowed, true ) ? $s['title_tag'] : 'h2';
		$sec_id  = ! empty( $s['section_id'] ) ? sanitize_title( $s['section_id'] ) : 'perbandingan';
		$img_url = mwl_elementor_media_url( $s['side_image'] ?? null, MWL_URI . '/assets/images/pin-switch-ui.jpg' );
		$rows    = ! empty( $s['rows'] ) && is_array( $s['rows'] ) ? $s['rows'] : array();
		$btn_url = ! empty( $s['foot_btn_url']['url'] ) ? $s['foot_btn_url']['url'] : '#harga';

		$this->add_inline_editing_attributes( 'eyebrow', 'none' );
		$this->add_inline_editing_attributes( 'title', 'none' );
		$this->add_inline_editing_attributes( 'subtitle', 'none' );
		$this->add_inline_editing_attributes( 'foot_btn_label', 'none' );

		$this->add_render_attribute( 'eyebrow', 'class', 'mwl-eyebrow' );
		$this->add_render_attribute( 'title', 'class', 'mwl-section-title' );
		$this->add_render_attribute( 'subtitle', 'class', 'mwl-section-subtitle' );
		?>
		<section id="<?php echo esc_attr( $sec_id ); ?>" class="mwl-section">
			<div class="mwl-container">
				<div class="mwl-mj-compare-grid">
					<div class="mwl-mj-compare-left">
						<span <?php $this->print_render_attribute_string( 'eyebrow' ); ?>><?php echo esc_html( $s['eyebrow'] ); ?></span>
						<<?php echo esc_attr( $tag ); ?> <?php $this->print_render_attribute_string( 'title' ); ?>><?php echo esc_html( $s['title'] ); ?></<?php echo esc_attr( $tag ); ?>>
						<p <?php $this->print_render_attribute_string( 'subtitle' ); ?>><?php echo esc_html( $s['subtitle'] ?? '' ); ?></p>
						<?php if ( '' !== $img_url ) : ?>
							<div class="mwl-mj-compare-shot">
								<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $s['title'] ); ?>" width="530" height="312" loading="lazy" decoding="async" />
							</div>
						<?php endif; ?>
					</div>

					<div class="mwl-mj-compare-right">
						<div class="mwl-compare-table-wrap">
							<table class="mwl-compare-table">
								<thead>
									<tr>
										<th><?php echo esc_html( $s['col_need_label'] ?? __( 'Kebutuhan Outlet', 'mw-laundry' ) ); ?></th>
										<th class="is-mw"><?php echo esc_html( $s['col_mw_label'] ?? __( 'MW Laundry', 'mw-laundry' ) ); ?></th>
										<th><?php echo esc_html( $s['col_other_label'] ?? __( 'Kasir Biasa', 'mw-laundry' ) ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ( $rows as $row ) : ?>
										<tr>
											<td>
												<strong><?php echo esc_html( $row['row_label'] ?? '' ); ?></strong>
												<span><?php echo esc_html( $row['row_sub'] ?? '' ); ?></span>
											</td>
											<td class="is-mw">
												<span class="mwl-tbl-yes">
													<?php echo mwl_svg_icon( 'check', 'mwl-icon-xs' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
													<?php echo esc_html( $row['row_mw'] ?? '' ); ?>
												</span>
											</td>
											<td class="is-other"><?php echo esc_html( $row['row_other'] ?? '' ); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
						<?php if ( ! empty( $s['foot_btn_label'] ) ) : ?>
							<div class="mwl-mj-compare-foot">
								<a href="<?php echo esc_url( $btn_url ); ?>" class="mwl-pill-outline-btn">
									<span <?php $this->print_render_attribute_string( 'foot_btn_label' ); ?>><?php echo esc_html( $s['foot_btn_label'] ); ?></span>
								</a>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}
