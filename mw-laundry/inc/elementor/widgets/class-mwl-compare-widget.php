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
			'show_left_text',
			array(
				'label'        => __( 'Tampilkan Teks Judul Manual di Atas Banner', 'mw-laundry' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'no',
			)
		);

		$this->add_control(
			'eyebrow',
			array(
				'label'     => __( 'Label Atas', 'mw-laundry' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => mwl_text( 'compare_eyebrow' ),
				'condition' => array( 'show_left_text' => 'yes' ),
			)
		);

		$this->add_control(
			'title',
			array(
				'label'     => __( 'Judul Bagian', 'mw-laundry' ),
				'type'      => \Elementor\Controls_Manager::TEXTAREA,
				'rows'      => 2,
				'default'   => mwl_text( 'compare_title' ),
				'condition' => array( 'show_left_text' => 'yes' ),
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'     => __( 'Tag HTML Judul', 'mw-laundry' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'h2',
				'options'   => array( 'h2' => 'H2', 'h3' => 'H3', 'div' => 'div' ),
				'condition' => array( 'show_left_text' => 'yes' ),
			)
		);

		$this->add_control(
			'subtitle',
			array(
				'label'     => __( 'Subjudul / Penjelasan', 'mw-laundry' ),
				'type'      => \Elementor\Controls_Manager::TEXTAREA,
				'rows'      => 3,
				'default'   => __( 'Dibangun khusus mengikuti alur kerja outlet laundry Indonesia — bukan kasir toko kelontong yang dipaksakan.', 'mw-laundry' ),
				'condition' => array( 'show_left_text' => 'yes' ),
			)
		);

		$this->add_control(
			'side_image',
			array(
				'label'   => __( 'Gambar Ilustrasi Kiri', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array(
					'url' => MWL_URI . '/assets/images/compare-stressed-azizah.webp',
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
				'default'     => self::default_rows(),
			)
		);

		$this->add_control(
			'initial_rows',
			array(
				'label'   => __( 'Jumlah Baris Awal (Sebelum Read More)', 'mw-laundry' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 5,
				'min'     => 3,
				'max'     => 20,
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

	public static function default_rows() {
		return array(
			array(
				'_id'       => 'cmpr1',
				'row_label' => 'Tracking Produksi WIP 5 Tahap',
				'row_sub'   => 'Pantau status Diterima → Cuci → Setrika → Rak → Diambil secara real-time.',
				'row_mw'    => 'Lengkap',
				'row_other' => 'Tidak ada',
			),
			array(
				'_id'       => 'cmpr2',
				'row_label' => 'Wajib Kode Rak Anti-Hilang',
				'row_sub'   => 'Pesanan tidak bisa berstatus Siap Ambil sebelum operator memilih kode rak fisik.',
				'row_mw'    => 'Otomatis',
				'row_other' => 'Manual',
			),
			array(
				'_id'       => 'cmpr3',
				'row_label' => 'Notifikasi WA Otomatis (MW WA Gateway)',
				'row_sub'   => 'Pakai nomor WhatsApp outlet sendiri yang terintegrasi langsung tanpa langganan pihak ke-3.',
				'row_mw'    => 'Terintegrasi',
				'row_other' => 'Bayar terpisah',
			),
			array(
				'_id'       => 'cmpr4',
				'row_label' => 'Pengingat Ambil Cucian H+3 & H+7',
				'row_sub'   => 'Antrean anti-blokir dengan jeda acak 8–20 detik & jam kirim aman 08:30–20:00.',
				'row_mw'    => 'Terjadwal',
				'row_other' => 'Manual WA',
			),
			array(
				'_id'       => 'cmpr5',
				'row_label' => 'Grup Pelanggan, Harga Khusus & Stempel Gratis',
				'row_sub'   => 'Diskon member, tarif khusus Hotel/Villa (tanpa label markup), hingga stempel 10× cuci gratis 1 Kg otomatis di POS & WA.',
				'row_mw'    => 'Fleksibel',
				'row_other' => 'Harga tunggal',
			),
			array(
				'_id'       => 'cmpr6',
				'row_label' => 'Komisi Operator Cuci & Setrika',
				'row_sub'   => 'Hitung komisi per Kg/Pcs otomatis setiap operator scan QR keranjang cucian.',
				'row_mw'    => 'Otomatis',
				'row_other' => 'Buku / Excel',
			),
			array(
				'_id'       => 'cmpr7',
				'row_label' => 'Ganti Staf Cepat (PIN 6-Digit & QR)',
				'row_sub'   => '1 tablet dipakai bergantian kasir, operator & kurir dalam < 2 detik tanpa logout.',
				'row_mw'    => '< 2 Detik',
				'row_other' => 'Logout ulang',
			),
			array(
				'_id'       => 'cmpr7',
				'row_label' => 'Portal Cek Cucian Tanpa Login',
				'row_sub'   => 'Pelanggan scan QR di struk untuk lihat progres, kode rak, QRIS & foto kondisi awal.',
				'row_mw'    => 'Link & QR',
				'row_other' => 'Harus chat',
			),
			array(
				'_id'       => 'cmpr8',
				'row_label' => 'Foto Kondisi Awal Anti-Komplain',
				'row_sub'   => 'Foto noda/robek langsung dari kamera (kompresi WebP <150KB) & tampil di nota digital.',
				'row_mw'    => 'Otomatis',
				'row_other' => 'Tidak ada',
			),
			array(
				'_id'       => 'cmpr9',
				'row_label' => 'Numpad Desimal Kg, Pcs & Hitung m²',
				'row_sub'   => 'Input berat presisi (mis. 3.45 Kg) serta kalkulator luas P × L untuk karpet & gorden.',
				'row_mw'    => 'Khusus Laundry',
				'row_other' => 'Qty bulat',
			),
			array(
				'_id'       => 'cmpr10',
				'row_label' => 'Cetak Struk Thermal 58/80mm + Logo',
				'row_sub'   => 'Struk Bluetooth/USB lengkap logo outlet, QR tracking, parfum & jumlah potong pakaian.',
				'row_mw'    => 'Tanpa Watermark',
				'row_other' => 'Polos / Logo app',
			),
			array(
				'_id'       => 'cmpr11',
				'row_label' => 'Multi-Platform (Android, Windows, Web)',
				'row_sub'   => 'Tersedia APK Android, aplikasi Desktop Windows (.exe), dan Web Backoffice Cloud.',
				'row_mw'    => '3 Platform',
				'row_other' => 'HP saja',
			),
			array(
				'_id'       => 'cmpr12',
				'row_label' => 'Ringan di Tablet RAM 2GB/3GB',
				'row_sub'   => 'Katalog & ribuan data pelanggan di-cache lokal (IndexedDB) untuk pencarian 0ms.',
				'row_mw'    => 'Cache Lokal',
				'row_other' => 'Sering lemot',
			),
			array(
				'_id'       => 'cmpr13',
				'row_label' => 'QRIS Pembayaran Otomatis & Statis',
				'row_sub'   => 'Dukung QRIS dinamis verifikasi otomatis maupun QRIS statis cabang di struk & portal.',
				'row_mw'    => 'Otomatis',
				'row_other' => 'Cek mutasi',
			),
			array(
				'_id'       => 'cmpr14',
				'row_label' => 'Shift Kasir Blind-Count & Laba Riil',
				'row_sub'   => 'Pisahkan omzet nota vs uang kas masuk, catat pengeluaran deterjen/gas & komisi riil.',
				'row_mw'    => 'Laba Riil',
				'row_other' => 'Hanya omzet',
			),
			array(
				'_id'       => 'cmpr15',
				'row_label' => 'Tata Tertib & Google Review Otomatis',
				'row_sub'   => 'Link syarat & ketentuan laundry serta ajakan ulasan Google & feedback langsung ke WA Owner.',
				'row_mw'    => 'Otomatis',
				'row_other' => 'Tidak ada',
			),
			array(
				'_id'       => 'cmpr16',
				'row_label' => 'Migrasi Data dari Aplikasi Kasir Lama',
				'row_sub'   => 'Impor ribuan pelanggan, saldo deposit & layanan dari aplikasi lama — dibantu penuh oleh tim support kami.',
				'row_mw'    => 'Dibantu Support',
				'row_other' => 'Input ulang',
			),
			array(
				'_id'       => 'cmpr17',
				'row_label' => 'Keamanan Login 5-Lapis (2FA & Passkey)',
				'row_sub'   => 'Dilengkapi enkripsi Argon2id, Rate Limit, 2FA Authenticator, Passkey/Sidik Jari & Login Google.',
				'row_mw'    => '5-Lapis',
				'row_other' => 'Password saja',
			),
			array(
				'_id'       => 'cmpr18',
				'row_label' => 'Manajemen Deposit & Kuota Paket (Kg)',
				'row_sub'   => 'Kelola saldo deposit rupiah & paket kuota kiloan prabayar pelanggan, otomatis terpotong saat transaksi.',
				'row_mw'    => 'Otomatis',
				'row_other' => 'Catat manual',
			),
			array(
				'_id'       => 'cmpr19',
				'row_label' => 'Mode Kurir Antar-Jemput & Maps',
				'row_sub'   => 'Antrean khusus kurir untuk order antar-jemput lengkap tombol rute Google Maps & chat WA pelanggan.',
				'row_mw'    => 'Terintegrasi',
				'row_other' => 'Tidak ada',
			),
			array(
				'_id'       => 'cmpr20',
				'row_label' => 'Tanpa Biaya Aktivasi & Potongan Nota',
				'row_sub'   => '100% semua fitur terbuka, Rp 0 biaya aktivasi & Rp 0 potongan koin per nota.',
				'row_mw'    => 'All-In-One',
				'row_other' => 'Aktivasi / Koin',
			),
		);
	}

	protected function render() {
		$s            = $this->get_settings_for_display();
		$allowed      = array( 'h2', 'h3', 'div' );
		$tag          = in_array( $s['title_tag'] ?? 'h2', $allowed, true ) ? $s['title_tag'] : 'h2';
		$sec_id       = ! empty( $s['section_id'] ) ? sanitize_title( $s['section_id'] ) : 'perbandingan';
		$default_cmp_img = MWL_URI . '/assets/images/compare-stressed-azizah.webp?ver=' . rawurlencode( MWL_VERSION );
		$img_url         = mwl_elementor_media_url( $s['side_image'] ?? null, $default_cmp_img );
		if ( '' === $img_url || str_contains( $img_url, 'pin-switch-ui.jpg' ) ) {
			$img_url = $default_cmp_img;
		}
		$rows         = ! empty( $s['rows'] ) && is_array( $s['rows'] ) ? $s['rows'] : self::default_rows();
		if ( 5 === count( $rows ) && 'Tracking Produksi WIP 5 Tahap' === (string) ( $rows[0]['row_label'] ?? '' ) && 'Ganti Staf Cepat (PIN 6-Digit)' === (string) ( $rows[4]['row_label'] ?? '' ) ) {
			$rows = self::default_rows();
		}
		$initial_rows = max( 3, (int) ( $s['initial_rows'] ?? 5 ) );
		$total_rows   = count( $rows );
		$has_more     = $total_rows > $initial_rows;
		$extra_count  = max( 0, $total_rows - $initial_rows );
		$btn_url      = ! empty( $s['foot_btn_url']['url'] ) ? $s['foot_btn_url']['url'] : '#harga';

		$this->add_inline_editing_attributes( 'eyebrow', 'none' );
		$this->add_inline_editing_attributes( 'title', 'none' );
		$this->add_inline_editing_attributes( 'subtitle', 'none' );
		$this->add_inline_editing_attributes( 'foot_btn_label', 'none' );

		$this->add_render_attribute( 'eyebrow', 'class', 'mwl-eyebrow' );
		$this->add_render_attribute( 'title', 'class', 'mwl-section-title' );
		$this->add_render_attribute( 'subtitle', 'class', 'mwl-section-subtitle' );
		$show_left_text = ( $s['show_left_text'] ?? 'no' ) === 'yes';
		?>
		<section id="<?php echo esc_attr( $sec_id ); ?>" class="mwl-section mwl-compare-section">
			<div class="mwl-container">
				<div class="mwl-mj-compare-grid">
					<div class="mwl-mj-compare-left">
						<?php if ( $show_left_text ) : ?>
							<span <?php $this->print_render_attribute_string( 'eyebrow' ); ?>><?php echo esc_html( $s['eyebrow'] ); ?></span>
							<<?php echo esc_attr( $tag ); ?> <?php $this->print_render_attribute_string( 'title' ); ?>><?php echo esc_html( $s['title'] ); ?></<?php echo esc_attr( $tag ); ?>>
							<p <?php $this->print_render_attribute_string( 'subtitle' ); ?>><?php echo esc_html( $s['subtitle'] ?? '' ); ?></p>
						<?php endif; ?>
						<?php if ( '' !== $img_url ) : ?>
							<div class="mwl-mj-compare-shot<?php echo ! $show_left_text ? ' mwl-mj-compare-shot--full' : ''; ?>">
								<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $s['title'] ?: 'Perbandingan Kasir MW Laundry POS' ); ?>" width="1080" height="1350" loading="lazy" decoding="async" />
							</div>
						<?php endif; ?>
					</div>

					<div class="mwl-mj-compare-right">
						<div class="mwl-compare-stage" data-mwl-compare-box data-initial-rows="<?php echo esc_attr( (string) $initial_rows ); ?>">
							<div class="mwl-compare-table-wrap" data-mwl-cmp-wrap>
								<div class="mwl-compare-scroll<?php echo $has_more ? ' is-collapsed' : ''; ?>" data-mwl-cmp-scroll>
									<table class="mwl-compare-table">
										<thead>
											<tr>
												<th><?php echo esc_html( $s['col_need_label'] ?? __( 'Kebutuhan Outlet', 'mw-laundry' ) ); ?></th>
												<th class="is-mw">
													<img
														src="<?php echo esc_url( MWL_URI . '/assets/svg/logo-horizontal-light.svg' ); ?>"
														alt="<?php echo esc_attr( $s['col_mw_label'] ?? __( 'MW Laundry', 'mw-laundry' ) ); ?>"
														class="mwl-cmp-head-logo"
														width="120"
														height="24"
														loading="lazy"
														decoding="async"
													/>
												</th>
												<th><?php echo esc_html( $s['col_other_label'] ?? __( 'Kasir Biasa', 'mw-laundry' ) ); ?></th>
											</tr>
										</thead>
										<tbody>
											<?php foreach ( $rows as $idx => $row ) : ?>
												<?php
												$row_label = (string) ( $row['row_label'] ?? '' );
												$row_sub   = (string) ( $row['row_sub'] ?? '' );
												?>
												<tr data-cmp-row="<?php echo esc_attr( (string) $idx ); ?>">
													<td>
														<div class="mwl-cmp-title-row">
															<strong><?php echo esc_html( $row_label ); ?></strong>
															<?php if ( '' !== trim( $row_sub ) ) : ?>
																<button
																	type="button"
																	class="mwl-cmp-tip-btn"
																	data-mwl-tip="<?php echo esc_attr( $row_sub ); ?>"
																	aria-label="<?php echo esc_attr( 'Info ' . $row_label ); ?>"
																	aria-expanded="false"
																>i</button>
															<?php endif; ?>
														</div>
														<?php if ( '' !== trim( $row_sub ) ) : ?>
															<span class="mwl-cmp-sub"><?php echo esc_html( $row_sub ); ?></span>
														<?php endif; ?>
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

								<?php if ( $has_more ) : ?>
									<div class="mwl-cmp-more-bar">
										<button
											type="button"
											class="mwl-cmp-more-btn"
											data-mwl-cmp-toggle
											aria-expanded="false"
											data-label-more="<?php echo esc_attr( sprintf( 'Lihat Semua %d Perbandingan (+%d lainnya)', $total_rows, $extra_count ) ); ?>"
											data-label-less="<?php esc_attr_e( 'Tampilkan Lebih Ringkas', 'mw-laundry' ); ?>"
										>
											<span data-mwl-cmp-toggle-text><?php echo esc_html( sprintf( 'Lihat Semua %d Perbandingan (+%d lainnya)', $total_rows, $extra_count ) ); ?></span>
											<svg class="mwl-cmp-more-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true">
												<path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round" />
											</svg>
										</button>
										<span class="mwl-cmp-mobile-hint"><?php esc_html_e( 'Ketuk ikon i untuk detail', 'mw-laundry' ); ?></span>
									</div>
								<?php endif; ?>
							</div>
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
