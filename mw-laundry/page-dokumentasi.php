<?php
/**
 * Template Name: Dokumentasi Lengkap MW Laundry POS
 * Template Post Type: page
 *
 * Dedicated visual documentation page covering Web Dashboard Backoffice,
 * Android Tablet Split-Screen POS, Android Mobile App, and Digital Receipt / WA Automation.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

get_header();

$docs_img = MWL_URI . '/assets/images/docs/';
$demo_url = get_theme_mod( 'mwl_demo_url', 'https://app.mwlaundry.id' );
?>

<main id="primary" class="mwl-main mwl-docs-page">
	<!-- 1. DOCUMENTATION HERO -->
	<section class="mwl-docs-hero">
		<div class="mwl-container">
			<span class="mwl-docs-eyebrow"><?php esc_html_e( 'Dokumentasi Resmi • Panduan Lengkap Aplikasi', 'mw-laundry' ); ?></span>
			<h1 class="mwl-docs-title"><?php esc_html_e( 'Panduan Lengkap MW Laundry POS', 'mw-laundry' ); ?></h1>
			<p class="mwl-docs-subtitle">
				<?php esc_html_e( 'Pelajari seluruh fitur pengelolaan Web Dashboard Backoffice, operasional Kasir Split-Screen di Tablet Android, penggunaan ringkas di Handphone Android, hingga Struk Digital & Otomasi WhatsApp.', 'mw-laundry' ); ?>
			</p>

			<div class="mwl-docs-jump-pills" role="navigation" aria-label="<?php esc_attr_e( 'Loncat ke Bagian Dokumentasi', 'mw-laundry' ); ?>">
				<a href="#web-dashboard" class="mwl-docs-pill"><?php esc_html_e( '1. Web Dashboard Backoffice', 'mw-laundry' ); ?></a>
				<a href="#android-tablet" class="mwl-docs-pill"><?php esc_html_e( '2. Aplikasi Android Tablet', 'mw-laundry' ); ?></a>
				<a href="#android-mobile" class="mwl-docs-pill"><?php esc_html_e( '3. Aplikasi Android Mobile', 'mw-laundry' ); ?></a>
				<a href="#portal-wa" class="mwl-docs-pill"><?php esc_html_e( '4. Struk Digital & Otomasi WA', 'mw-laundry' ); ?></a>
			</div>
		</div>
	</section>

	<!-- 2. DOCUMENTATION SHELL (STICKY TOC + CONTENT) -->
	<section class="mwl-docs-body">
		<div class="mwl-container mwl-docs-grid">
			<!-- Sticky Sidebar TOC -->
			<aside class="mwl-docs-sidebar" aria-label="<?php esc_attr_e( 'Daftar Isi Dokumentasi', 'mw-laundry' ); ?>">
				<div class="mwl-docs-toc-card">
					<p class="mwl-docs-toc-label"><?php esc_html_e( 'DAFTAR ISI', 'mw-laundry' ); ?></p>

					<div class="mwl-docs-toc-group">
						<a href="#web-dashboard" class="mwl-docs-toc-head"><?php esc_html_e( '1. Web Dashboard Backoffice', 'mw-laundry' ); ?></a>
						<ul>
							<li><a href="#web-sales"><?php esc_html_e( 'Dashboard Penjualan & KPI', 'mw-laundry' ); ?></a></li>
							<li><a href="#web-services"><?php esc_html_e( 'Produk, Layanan & Komisi', 'mw-laundry' ); ?></a></li>
							<li><a href="#web-customers"><?php esc_html_e( 'Pelanggan, Grup & Stempel Member', 'mw-laundry' ); ?></a></li>
							<li><a href="#web-racks"><?php esc_html_e( 'Manajemen Rak Penyimpanan', 'mw-laundry' ); ?></a></li>
							<li><a href="#web-staff"><?php esc_html_e( 'Karyawan, Role & PIN 6-Digit', 'mw-laundry' ); ?></a></li>
							<li><a href="#web-wa"><?php esc_html_e( 'Outlet, WA Otomatis & Tata Tertib', 'mw-laundry' ); ?></a></li>
						</ul>
					</div>

					<div class="mwl-docs-toc-group">
						<a href="#android-tablet" class="mwl-docs-toc-head"><?php esc_html_e( '2. Aplikasi Android Tablet', 'mw-laundry' ); ?></a>
						<ul>
							<li><a href="#tab-pin"><?php esc_html_e( 'Ganti Staf PIN 6-Digit', 'mw-laundry' ); ?></a></li>
							<li><a href="#tab-kasir"><?php esc_html_e( 'Kasir Split-Screen & Numpad Kg', 'mw-laundry' ); ?></a></li>
							<li><a href="#tab-printer"><?php esc_html_e( 'Cetak Struk, Label & Bluetooth', 'mw-laundry' ); ?></a></li>
							<li><a href="#tab-ambil"><?php esc_html_e( 'Ambil Cucian & Kode Rak', 'mw-laundry' ); ?></a></li>
						</ul>
					</div>

					<div class="mwl-docs-toc-group">
						<a href="#android-mobile" class="mwl-docs-toc-head"><?php esc_html_e( '3. Aplikasi Android Mobile', 'mw-laundry' ); ?></a>
						<ul>
							<li><a href="#hp-onboarding"><?php esc_html_e( 'Masuk, Pilih Outlet & PIN', 'mw-laundry' ); ?></a></li>
							<li><a href="#hp-kasir"><?php esc_html_e( 'Kasir Mobile, Keranjang & Struk', 'mw-laundry' ); ?></a></li>
							<li><a href="#hp-wip"><?php esc_html_e( 'Produksi WIP 5 Tahap & Ambil', 'mw-laundry' ); ?></a></li>
						</ul>
					</div>

					<div class="mwl-docs-toc-group">
						<a href="#portal-wa" class="mwl-docs-toc-head"><?php esc_html_e( '4. Portal Pelanggan & WA', 'mw-laundry' ); ?></a>
						<ul>
							<li><a href="#struk-digital"><?php esc_html_e( 'Struk Digital & Google Review', 'mw-laundry' ); ?></a></li>
							<li><a href="#wa-lifecycle"><?php esc_html_e( '5 Pesan WA Otomatis', 'mw-laundry' ); ?></a></li>
							<li><a href="#portal-aturan"><?php esc_html_e( 'Portal Tata Tertib Pelanggan', 'mw-laundry' ); ?></a></li>
						</ul>
					</div>

					<div class="mwl-docs-toc-cta">
						<a href="<?php echo esc_url( $demo_url ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-btn mwl-btn-primary mwl-btn-sm" style="width:100%;justify-content:center;">
							<?php esc_html_e( 'Coba Demo Cloud ↗', 'mw-laundry' ); ?>
						</a>
					</div>
				</div>
			</aside>

			<!-- Main Documentation Content -->
			<div class="mwl-docs-content">

				<!-- ============================================================ -->
				<!-- CHAPTER 1: WEB DASHBOARD BACKOFFICE -->
				<!-- ============================================================ -->
				<section id="web-dashboard" class="mwl-docs-chapter">
					<div class="mwl-docs-chapter-head">
						<span class="mwl-badge mwl-badge-primary"><?php esc_html_e( 'Bagian 1 • Web Backoffice (app.mwlaundry.id)', 'mw-laundry' ); ?></span>
						<h2><?php esc_html_e( 'Pengelolaan Web Dashboard Backoffice', 'mw-laundry' ); ?></h2>
						<p><?php esc_html_e( 'Dirancang khusus untuk Owner dan Manajer guna memantau performa seluruh cabang, mengatur katalog layanan, komisi staf, rak fisik, hingga otomasi WhatsApp dari browser laptop atau PC.', 'mw-laundry' ); ?></p>
					</div>

					<!-- 1.1 Dashboard Penjualan -->
					<article id="web-sales" class="mwl-docs-card">
						<div class="mwl-docs-card-head">
							<span class="mwl-docs-step-num">1.1</span>
							<div>
								<h3><?php esc_html_e( 'Dashboard Penjualan, Laba Riil & Analitik Multi-Outlet', 'mw-laundry' ); ?></h3>
								<p><?php esc_html_e( 'Pantau perbandingan omzet nota masuk (akrual), uang tunai/QRIS riil masuk, piutang belum lunas, pengeluaran operasional, serta komisi staf secara real-time untuk semua cabang atau per outlet.', 'mw-laundry' ); ?></p>
							</div>
						</div>
						<figure class="mwl-docs-shot">
							<img src="<?php echo esc_url( $docs_img . 'web-dashboard.webp' ); ?>" alt="<?php esc_attr_e( 'Dashboard Penjualan Web Backoffice MW Laundry POS', 'mw-laundry' ); ?>" width="1200" height="750" loading="lazy" decoding="async" />
							<figcaption><?php esc_html_e( 'Tampilan Dashboard Penjualan Web Backoffice lengkap dengan filter cabang, periode harian/bulanan, dan grafik tren.', 'mw-laundry' ); ?></figcaption>
						</figure>
						<ul class="mwl-docs-bullets">
							<li><strong><?php esc_html_e( 'Pemisahan Omzet vs Kas Riil:', 'mw-laundry' ); ?></strong> <?php esc_html_e( 'Bedakan otomatis nilai nota masuk hari ini dengan uang tunai/QRIS yang benar-benar diterima di laci kasir.', 'mw-laundry' ); ?></li>
							<li><strong><?php esc_html_e( 'Laporan Laba Bersih Akurat:', 'mw-laundry' ); ?></strong> <?php esc_html_e( 'Menghitung otomatis Pendapatan Bersih dikurangi pengeluaran deterjen/gas/listrik serta akumulasi komisi operator.', 'mw-laundry' ); ?></li>
							<li><strong><?php esc_html_e( 'Filter Multi-Cabang:', 'mw-laundry' ); ?></strong> <?php esc_html_e( 'Bandingkan performa cabang secara gabungan maupun satu per satu tanpa perlu pindah akun.', 'mw-laundry' ); ?></li>
						</ul>
					</article>

					<!-- 1.2 Layanan & Harga -->
					<article id="web-services" class="mwl-docs-card">
						<div class="mwl-docs-card-head">
							<span class="mwl-docs-step-num">1.2</span>
							<div>
								<h3><?php esc_html_e( 'Katalog Layanan, Satuan Fleksibel & Tarif Komisi', 'mw-laundry' ); ?></h3>
								<p><?php esc_html_e( 'Atur layanan kiloan (desimal 2 angka), satuan (pcs/pasang/lembar), hingga meteran (P × L) untuk karpet dan gorden beserta estimasi selesai otomatis.', 'mw-laundry' ); ?></p>
							</div>
						</div>
						<figure class="mwl-docs-shot">
							<img src="<?php echo esc_url( $docs_img . 'web-services.webp' ); ?>" alt="<?php esc_attr_e( 'Pengaturan Produk dan Layanan MW Laundry POS', 'mw-laundry' ); ?>" width="1200" height="750" loading="lazy" decoding="async" />
							<figcaption><?php esc_html_e( 'Daftar layanan dengan kategori, tipe satuan (Kg/Pcs/m²), kecepatan (Kilat/Express/Reguler), dan pin Favorit.', 'mw-laundry' ); ?></figcaption>
						</figure>
						<ul class="mwl-docs-bullets">
							<li><strong><?php esc_html_e( 'Estimasi Selesai Otomatis:', 'mw-laundry' ); ?></strong> <?php esc_html_e( 'Durasi jam (mis. Kilat 3 Jam, Express 24 Jam, Reguler 48 Jam) otomatis menghitung tanggal & jam selesai di struk.', 'mw-laundry' ); ?></li>
							<li><strong><?php esc_html_e( 'Komisi Borongan Per Layanan:', 'mw-laundry' ); ?></strong> <?php esc_html_e( 'Tetapkan tarif komisi Cuci, Setrika, dan Packing (Rp/Kg atau Rp/Pcs) agar gaji borongan staf terhitung otomatis.', 'mw-laundry' ); ?></li>
							<li><strong><?php esc_html_e( 'Pin Favorit Kasir:', 'mw-laundry' ); ?></strong> <?php esc_html_e( 'Layanan terlaris muncul paling depan di tab Favorit kasir agar transaksi lebih cepat.', 'mw-laundry' ); ?></li>
						</ul>
					</article>

					<!-- 1.3 Pelanggan & Grup Member -->
					<article id="web-customers" class="mwl-docs-card">
						<div class="mwl-docs-card-head">
							<span class="mwl-docs-step-num">1.3</span>
							<div>
								<h3><?php esc_html_e( 'Pelanggan, Kelola Grup Member, Harga Khusus & Stempel Gratis', 'mw-laundry' ); ?></h3>
								<p><?php esc_html_e( 'Kelola ribuan data pelanggan lengkap dengan pengaturan Grup Pelanggan (Reguler, Member Setia, Anak Kos, hingga Tamu Hotel/Villa), saldo deposit, kuota paket Kg, serta kartu filter cepat (WA Aktif, Belum Lengkap, Total Deposit).', 'mw-laundry' ); ?></p>
							</div>
						</div>
						<figure class="mwl-docs-shot">
							<img src="<?php echo esc_url( $docs_img . 'web-customers.webp' ); ?>" alt="<?php esc_attr_e( 'Manajemen Pelanggan dan Grup Member MW Laundry POS', 'mw-laundry' ); ?>" width="1200" height="750" loading="lazy" decoding="async" />
							<figcaption><?php esc_html_e( 'Manajemen pelanggan dengan tombol Kelola Grup, kartu filter klik cepat, saldo deposit, kuota Kg, dan penghapusan massal aman berkonfirmasi sandi.', 'mw-laundry' ); ?></figcaption>
						</figure>
						<ul class="mwl-docs-bullets">
							<li><strong><?php esc_html_e( 'Harga Khusus per Grup (Diskon & Markup Hotel/Villa):', 'mw-laundry' ); ?></strong> <?php esc_html_e( 'Atur diskon otomatis (% atau Rp/Kg) untuk Member/Anak Kos, atau tarif khusus/markup (% , Rp/Kg, maupun daftar harga pasti per layanan) untuk Tamu Hotel/Villa yang melebur bersih ke harga satuan tanpa label markup di struk & nota WA.', 'mw-laundry' ); ?></li>
							<li><strong><?php esc_html_e( 'Kartu Stempel Cuci Gratis (Opsional):', 'mw-laundry' ); ?></strong> <?php esc_html_e( 'Aktifkan program loyalitas khas laundry per grup — misal 10× cuci gratis 1 Kg Cuci Reguler atau berbasis akumulasi berat (Kg) dengan syarat minimal nota. Progres otomatis tampil di Nota WA, Portal Cek Cucian QR, dan tombol 1-Klik Klaim di Kasir POS.', 'mw-laundry' ); ?></li>
							<li><strong><?php esc_html_e( 'Grup Default Reguler & Filter Kartu Cepat:', 'mw-laundry' ); ?></strong> <?php esc_html_e( 'Pelanggan tanpa grup otomatis masuk ke grup Reguler. Klik kartu WA Aktif, Belum Lengkap, atau Total Deposit untuk langsung menyaring daftar pelanggan.', 'mw-laundry' ); ?></li>
							<li><strong><?php esc_html_e( 'Deposit, Paket Kiloan & Migrasi Data:', 'mw-laundry' ); ?></strong> <?php esc_html_e( 'Mendukung pembayaran potong saldo deposit (Rp) maupun kuota paket Kg, serta impor ribuan data pelanggan dari aplikasi kasir lama dengan bantuan tim support.', 'mw-laundry' ); ?></li>
						</ul>
					</article>

					<!-- 1.4 Manajemen Rak -->
					<article id="web-racks" class="mwl-docs-card">
						<div class="mwl-docs-card-head">
							<span class="mwl-docs-step-num">1.4</span>
							<div>
								<h3><?php esc_html_e( 'Manajemen Rak Fisik Anti-Tertukar', 'mw-laundry' ); ?></h3>
								<p><?php esc_html_e( 'Petakan seluruh rak fisik di outlet (Rak Lipat A-01, Gantung, hingga Rak Karpet/Bedcover) beserta pantauan jumlah cucian yang sedang menempati tiap rak.', 'mw-laundry' ); ?></p>
							</div>
						</div>
						<figure class="mwl-docs-shot">
							<img src="<?php echo esc_url( $docs_img . 'web-racks.webp' ); ?>" alt="<?php esc_attr_e( 'Manajemen Rak Penyimpanan MW Laundry POS', 'mw-laundry' ); ?>" width="1200" height="750" loading="lazy" decoding="async" />
							<figcaption><?php esc_html_e( 'Pengaturan kode rak per cabang dengan klasifikasi zona Lipat, Gantung, dan Besar/Karpet.', 'mw-laundry' ); ?></figcaption>
						</figure>
						<ul class="mwl-docs-bullets">
							<li><strong><?php esc_html_e( 'Wajib Pilih Rak (Mandatory Gate):', 'mw-laundry' ); ?></strong> <?php esc_html_e( 'Operator tidak bisa mengubah status ke Siap Ambil sebelum menentukan kode rak fisik.', 'mw-laundry' ); ?></li>
							<li><strong><?php esc_html_e( 'Otomatis Kosong Saat Diambil:', 'mw-laundry' ); ?></strong> <?php esc_html_e( 'Begitu kasir menyerahkan cucian, kapasitas terisi rak langsung berkurang otomatis.', 'mw-laundry' ); ?></li>
						</ul>
					</article>

					<!-- 1.5 Karyawan & Komisi -->
					<article id="web-staff" class="mwl-docs-card">
						<div class="mwl-docs-card-head">
							<span class="mwl-docs-step-num">1.5</span>
							<div>
								<h3><?php esc_html_e( 'Karyawan, Hak Akses Role, PIN 6-Digit & Kartu QR', 'mw-laundry' ); ?></h3>
								<p><?php esc_html_e( 'Atur akun staf sesuai tugas (Owner, Kasir, Operator Produksi, Kurir), lengkapi PIN 6-digit untuk ganti staf cepat di tablet, cetak kartu ID QR, dan pantau rekap komisi borongan.', 'mw-laundry' ); ?></p>
							</div>
						</div>
						<figure class="mwl-docs-shot">
							<img src="<?php echo esc_url( $docs_img . 'web-staff.webp' ); ?>" alt="<?php esc_attr_e( 'Manajemen Karyawan, PIN dan Komisi MW Laundry POS', 'mw-laundry' ); ?>" width="1200" height="750" loading="lazy" decoding="async" />
							<figcaption><?php esc_html_e( 'Daftar karyawan per outlet lengkap dengan manajemen role, PIN 6-digit, cetak kartu QR, dan laporan komisi.', 'mw-laundry' ); ?></figcaption>
						</figure>
					</article>

					<!-- 1.6 WhatsApp & Pengaturan Outlet -->
					<article id="web-wa" class="mwl-docs-card">
						<div class="mwl-docs-card-head">
							<span class="mwl-docs-step-num">1.6</span>
							<div>
								<h3><?php esc_html_e( 'Koneksi WhatsApp Kasir Sendiri, Template, Google Review & Tata Tertib', 'mw-laundry' ); ?></h3>
								<p><?php esc_html_e( 'Hubungkan nomor WhatsApp kasir outlet Anda langsung via scan QR tanpa perlu langganan gateway pihak ketiga. Atur template 5 pesan otomatis, link Google Business Review, hingga poin-per-poin Tata Tertib Pelanggan.', 'mw-laundry' ); ?></p>
							</div>
						</div>
						<figure class="mwl-docs-shot">
							<img src="<?php echo esc_url( $docs_img . 'web-whatsapp.webp' ); ?>" alt="<?php esc_attr_e( 'Pengaturan WhatsApp Otomatis dan Template MW Laundry POS', 'mw-laundry' ); ?>" width="1200" height="750" loading="lazy" decoding="async" />
							<figcaption><?php esc_html_e( 'Hub pengaturan WhatsApp per outlet, editor template pesan, link Google Review, dan Tata Tertib Pelanggan.', 'mw-laundry' ); ?></figcaption>
						</figure>
						<ul class="mwl-docs-bullets">
							<li><strong><?php esc_html_e( 'Nomor WhatsApp Outlet Sendiri:', 'mw-laundry' ); ?></strong> <?php esc_html_e( 'Kirim nota & pengingat langsung dari nomor WA kasir biasa cukup dengan scan QR sekali.', 'mw-laundry' ); ?></li>
							<li><strong><?php esc_html_e( 'Google Business Review Opsional:', 'mw-laundry' ); ?></strong> <?php esc_html_e( 'Tempel link review Google (g.page/r/.../review) + rating outlet untuk mengaktifkan kartu ulasan bintang 5 dan saluran masukan langsung ke Owner.', 'mw-laundry' ); ?></li>
							<li><strong><?php esc_html_e( 'Editor Tata Tertib Poin-per-Poin:', 'mw-laundry' ); ?></strong> <?php esc_html_e( 'Tambah, urutkan, dan ubah peraturan laundry (info luntur, cek saku, 1 mesin 1 pelanggan, CCTV) yang link-nya otomatis terkirim di WA Nota Baru.', 'mw-laundry' ); ?></li>
						</ul>
					</article>
				</section>

				<!-- ============================================================ -->
				<!-- CHAPTER 2: APLIKASI ANDROID TABLET -->
				<!-- ============================================================ -->
				<section id="android-tablet" class="mwl-docs-chapter">
					<div class="mwl-docs-chapter-head">
						<span class="mwl-badge mwl-badge-aqua"><?php esc_html_e( 'Bagian 2 • Aplikasi Android Tablet (Split-Screen POS)', 'mw-laundry' ); ?></span>
						<h2><?php esc_html_e( 'Penggunaan Aplikasi Android di Tablet Kasir', 'mw-laundry' ); ?></h2>
						<p><?php esc_html_e( 'Dioptimalkan untuk tablet Android di meja kasir dengan tampilan split-screen (katalog kiri, keranjang kanan), cache lokal 0ms, ganti staf 2 detik, dan cetak thermal Bluetooth 58mm/80mm.', 'mw-laundry' ); ?></p>
					</div>

					<!-- 2.1 PIN Switch -->
					<article id="tab-pin" class="mwl-docs-card">
						<div class="mwl-docs-card-head">
							<span class="mwl-docs-step-num">2.1</span>
							<div>
								<h3><?php esc_html_e( 'Layar Kunci Outlet & Ganti Staf 2 Detik via PIN 6-Digit', 'mw-laundry' ); ?></h3>
								<p><?php esc_html_e( 'Satu tablet outlet cukup diikat sekali dengan akun Owner. Selanjutnya kasir, operator, maupun kurir cukup memilih nama dan memasukkan PIN 6 angka (atau scan Kartu QR) tanpa logout sesi cabang.', 'mw-laundry' ); ?></p>
							</div>
						</div>
						<figure class="mwl-docs-shot">
							<img src="<?php echo esc_url( $docs_img . 'tab-pin.webp' ); ?>" alt="<?php esc_attr_e( 'Layar PIN 6-Digit Tablet Android MW Laundry POS', 'mw-laundry' ); ?>" width="1200" height="750" loading="lazy" decoding="async" />
							<figcaption><?php esc_html_e( 'Layar kunci PIN 6-digit di Tablet POS — setiap transaksi & komisi tercatat atas nama staf yang sedang aktif.', 'mw-laundry' ); ?></figcaption>
						</figure>
					</article>

					<!-- 2.2 Split-Screen Kasir & Numpad -->
					<article id="tab-kasir" class="mwl-docs-card">
						<div class="mwl-docs-card-head">
							<span class="mwl-docs-step-num">2.2</span>
							<div>
								<h3><?php esc_html_e( 'Kasir Split-Screen, Numpad Desimal Kg & Catatan Pakaian', 'mw-laundry' ); ?></h3>
								<p><?php esc_html_e( 'Pilih pelanggan secara instan, tap kartu layanan di sisi kiri untuk membuka numpad desimal (mis. 3.45 Kg) lengkap dengan keterangan isi pakaian, pilih parfum, lalu selesaikan pembayaran di sisi kanan.', 'mw-laundry' ); ?></p>
							</div>
						</div>
						<div class="mwl-docs-two-col">
							<figure class="mwl-docs-shot">
								<img src="<?php echo esc_url( $docs_img . 'tab-kasir.webp' ); ?>" alt="<?php esc_attr_e( 'Layar Kasir Split-Screen Tablet MW Laundry POS', 'mw-laundry' ); ?>" width="1200" height="750" loading="lazy" decoding="async" />
								<figcaption><?php esc_html_e( 'Layar utama Kasir Split-Screen: katalog layanan di kiri, keranjang, pilihan parfum & metode bayar di kanan.', 'mw-laundry' ); ?></figcaption>
							</figure>
							<figure class="mwl-docs-shot">
								<img src="<?php echo esc_url( $docs_img . 'tab-numpad.webp' ); ?>" alt="<?php esc_attr_e( 'Numpad Berat Desimal Kg di Tablet MW Laundry POS', 'mw-laundry' ); ?>" width="1200" height="750" loading="lazy" decoding="async" />
								<figcaption><?php esc_html_e( 'Numpad layar sentuh khusus berat desimal (Kg) + kolom keterangan rincian pakaian per layanan.', 'mw-laundry' ); ?></figcaption>
							</figure>
						</div>
					</article>

					<!-- 2.3 Cetak Struk, Label & Printer Bluetooth -->
					<article id="tab-printer" class="mwl-docs-card">
						<div class="mwl-docs-card-head">
							<span class="mwl-docs-step-num">2.3</span>
							<div>
								<h3><?php esc_html_e( 'Cetak Nota Pelanggan 58mm/80mm, Label Keranjang & Printer Bluetooth', 'mw-laundry' ); ?></h3>
								<p><?php esc_html_e( 'Setelah transaksi tersimpan, aplikasi langsung menampilkan pratinjau Nota Pelanggan (lengkap QR tracking & status WA terkirim) serta Label Keranjang Produksi untuk ditempel di keranjang workshop.', 'mw-laundry' ); ?></p>
							</div>
						</div>
						<div class="mwl-docs-three-col">
							<figure class="mwl-docs-shot">
								<img src="<?php echo esc_url( $docs_img . 'tab-nota.webp' ); ?>" alt="<?php esc_attr_e( 'Pratinjau Nota Pelanggan 58mm MW Laundry POS', 'mw-laundry' ); ?>" width="1200" height="750" loading="lazy" decoding="async" />
								<figcaption><?php esc_html_e( 'Nota Pelanggan 58mm dengan logo outlet, QR tracking, & status WA terkirim.', 'mw-laundry' ); ?></figcaption>
							</figure>
							<figure class="mwl-docs-shot">
								<img src="<?php echo esc_url( $docs_img . 'tab-label.webp' ); ?>" alt="<?php esc_attr_e( 'Label Keranjang Produksi MW Laundry POS', 'mw-laundry' ); ?>" width="1200" height="750" loading="lazy" decoding="async" />
								<figcaption><?php esc_html_e( 'Label Keranjang Produksi dengan nama pelanggan besar agar mudah dicari.', 'mw-laundry' ); ?></figcaption>
							</figure>
							<figure class="mwl-docs-shot">
								<img src="<?php echo esc_url( $docs_img . 'tab-printer.webp' ); ?>" alt="<?php esc_attr_e( 'Pengaturan Printer Bluetooth MW Laundry POS', 'mw-laundry' ); ?>" width="1200" height="750" loading="lazy" decoding="async" />
								<figcaption><?php esc_html_e( 'Koneksi Printer Thermal Bluetooth 58mm/80mm langsung dari aplikasi.', 'mw-laundry' ); ?></figcaption>
							</figure>
						</div>
					</article>

					<!-- 2.4 Meja Pengambilan & Rak -->
					<article id="tab-ambil" class="mwl-docs-card">
						<div class="mwl-docs-card-head">
							<span class="mwl-docs-step-num">2.4</span>
							<div>
								<h3><?php esc_html_e( 'Meja Pengambilan Cepat, Kode Rak Besar & Pelunasan 1-Klik', 'mw-laundry' ); ?></h3>
								<p><?php esc_html_e( 'Saat pelanggan datang mengambil cucian, kasir cukup scan QR nota atau cari nama. Kode rak tampil besar & kontras tinggi (RAK A-02) bersama sisa tagihan yang wajib dilunasi sebelum diserahkan.', 'mw-laundry' ); ?></p>
							</div>
						</div>
						<figure class="mwl-docs-shot">
							<img src="<?php echo esc_url( $docs_img . 'tab-ambil.webp' ); ?>" alt="<?php esc_attr_e( 'Meja Pengambilan dan Pelunasan Rak MW Laundry POS', 'mw-laundry' ); ?>" width="1200" height="750" loading="lazy" decoding="async" />
							<figcaption><?php esc_html_e( 'Layar Ambil Cucian di Tablet: menampilkan lokasi RAK A-02, rincian layanan, pilihan pelunasan (Tunai/QRIS/Transfer/Deposit), dan tombol Bayar & Serahkan.', 'mw-laundry' ); ?></figcaption>
						</figure>
					</article>
				</section>

				<!-- ============================================================ -->
				<!-- CHAPTER 3: APLIKASI ANDROID MOBILE (HANDPHONE) -->
				<!-- ============================================================ -->
				<section id="android-mobile" class="mwl-docs-chapter">
					<div class="mwl-docs-chapter-head">
						<span class="mwl-badge mwl-badge-coral"><?php esc_html_e( 'Bagian 3 • Aplikasi Android Mobile (Handphone Staf & Operator)', 'mw-laundry' ); ?></span>
						<h2><?php esc_html_e( 'Penggunaan Aplikasi Android di Handphone (Mobile)', 'mw-laundry' ); ?></h2>
						<p><?php esc_html_e( 'Cocok untuk outlet ringkas tanpa tablet maupun untuk HP operator produksi & kurir. Navigasi bawah 1 jempol (Kasir, Produksi, Ambil, Nota, Menu) membuat semua operasional cepat dilakukan sambil berdiri.', 'mw-laundry' ); ?></p>
					</div>

					<!-- 3.1 Onboarding, Outlet & PIN -->
					<article id="hp-onboarding" class="mwl-docs-card">
						<div class="mwl-docs-card-head">
							<span class="mwl-docs-step-num">3.1</span>
							<div>
								<h3><?php esc_html_e( 'Masuk Akun, Pilih Outlet Cabang & Kunci PIN Staf', 'mw-laundry' ); ?></h3>
								<p><?php esc_html_e( 'Tampilan awal mobile yang ringkas dan terpusat. Masuk akun Owner sekali (atau coba Demo tanpa daftar), pilih cabang outlet, lalu staf langsung bekerja menggunakan PIN 6 angka.', 'mw-laundry' ); ?></p>
							</div>
						</div>
						<div class="mwl-docs-phone-grid mwl-docs-phone-grid--3">
							<figure class="mwl-docs-phone-card">
								<div class="mwl-docs-phone-frame">
									<img src="<?php echo esc_url( $docs_img . 'hp-welcome.webp' ); ?>" alt="<?php esc_attr_e( 'Layar Welcome Mobile Android MW Laundry POS', 'mw-laundry' ); ?>" width="450" height="1000" loading="lazy" decoding="async" />
								</div>
								<figcaption><?php esc_html_e( '1. Layar Selamat Datang Mobile (Daftar, Masuk, atau Coba Demo)', 'mw-laundry' ); ?></figcaption>
							</figure>
							<figure class="mwl-docs-phone-card">
								<div class="mwl-docs-phone-frame">
									<img src="<?php echo esc_url( $docs_img . 'hp-outlet.webp' ); ?>" alt="<?php esc_attr_e( 'Pilih Outlet Cabang di Mobile MW Laundry POS', 'mw-laundry' ); ?>" width="450" height="1000" loading="lazy" decoding="async" />
								</div>
								<figcaption><?php esc_html_e( '2. Pilih Outlet Cabang untuk Mengikat Perangkat', 'mw-laundry' ); ?></figcaption>
							</figure>
							<figure class="mwl-docs-phone-card">
								<div class="mwl-docs-phone-frame">
									<img src="<?php echo esc_url( $docs_img . 'hp-pin.webp' ); ?>" alt="<?php esc_attr_e( 'Layar PIN 6-Digit Mobile MW Laundry POS', 'mw-laundry' ); ?>" width="450" height="1000" loading="lazy" decoding="async" />
								</div>
								<figcaption><?php esc_html_e( '3. Pilih Karyawan & Masukkan PIN 6-Digit', 'mw-laundry' ); ?></figcaption>
							</figure>
						</div>
					</article>

					<!-- 3.2 Kasir Mobile, Keranjang & Nota -->
					<article id="hp-kasir" class="mwl-docs-card">
						<div class="mwl-docs-card-head">
							<span class="mwl-docs-step-num">3.2</span>
							<div>
								<h3><?php esc_html_e( 'Kasir Mobile 1 Jempol, Keranjang Slide-Up & Cetak Bluetooth', 'mw-laundry' ); ?></h3>
								<p><?php esc_html_e( 'Pilih layanan dari grid 2 kolom, buka keranjang untuk memilih pelanggan, parfum, dan jenis pembayaran, lalu langsung cetak struk ke printer thermal Bluetooth 58mm.', 'mw-laundry' ); ?></p>
							</div>
						</div>
						<div class="mwl-docs-phone-grid mwl-docs-phone-grid--3">
							<figure class="mwl-docs-phone-card">
								<div class="mwl-docs-phone-frame">
									<img src="<?php echo esc_url( $docs_img . 'hp-kasir.webp' ); ?>" alt="<?php esc_attr_e( 'Katalog Kasir Mobile MW Laundry POS', 'mw-laundry' ); ?>" width="450" height="1000" loading="lazy" decoding="async" />
								</div>
								<figcaption><?php esc_html_e( '1. Katalog Layanan Kasir Mobile + Bar Keranjang Bawah', 'mw-laundry' ); ?></figcaption>
							</figure>
							<figure class="mwl-docs-phone-card">
								<div class="mwl-docs-phone-frame">
									<img src="<?php echo esc_url( $docs_img . 'hp-cart.webp' ); ?>" alt="<?php esc_attr_e( 'Keranjang Belanja Mobile MW Laundry POS', 'mw-laundry' ); ?>" width="450" height="1000" loading="lazy" decoding="async" />
								</div>
								<figcaption><?php esc_html_e( '2. Keranjang, Pilih Pelanggan, Parfum & Pembayaran', 'mw-laundry' ); ?></figcaption>
							</figure>
							<figure class="mwl-docs-phone-card">
								<div class="mwl-docs-phone-frame">
									<img src="<?php echo esc_url( $docs_img . 'hp-nota.webp' ); ?>" alt="<?php esc_attr_e( 'Cetak Nota Bluetooth Mobile MW Laundry POS', 'mw-laundry' ); ?>" width="450" height="1000" loading="lazy" decoding="async" />
								</div>
								<figcaption><?php esc_html_e( '3. Nota Pelanggan 58mm + Status WA & Cetak Bluetooth', 'mw-laundry' ); ?></figcaption>
							</figure>
						</div>
					</article>

					<!-- 3.3 Produksi WIP, Ambil, Transaksi & Menu -->
					<article id="hp-wip" class="mwl-docs-card">
						<div class="mwl-docs-card-head">
							<span class="mwl-docs-step-num">3.3</span>
							<div>
								<h3><?php esc_html_e( 'Produksi WIP 5 Tahap, Scan QR, Ambil Rak & Menu Operasional', 'mw-laundry' ); ?></h3>
								<p><?php esc_html_e( 'Operator produksi cukup buka tab Produksi untuk scan QR keranjang dan memindahkan tahap (Diterima → Cuci → Setrika → Wajib Pilih Rak). Kasir dapat memantau daftar nota harian, shift kas, dan antrean kurir dari Menu cepat.', 'mw-laundry' ); ?></p>
							</div>
						</div>
						<div class="mwl-docs-phone-grid mwl-docs-phone-grid--4">
							<figure class="mwl-docs-phone-card">
								<div class="mwl-docs-phone-frame">
									<img src="<?php echo esc_url( $docs_img . 'hp-wip.webp' ); ?>" alt="<?php esc_attr_e( 'Kanban Produksi WIP Mobile MW Laundry POS', 'mw-laundry' ); ?>" width="450" height="1000" loading="lazy" decoding="async" />
								</div>
								<figcaption><?php esc_html_e( 'Produksi WIP 5 Tahap + Scan QR & Pilih Rak', 'mw-laundry' ); ?></figcaption>
							</figure>
							<figure class="mwl-docs-phone-card">
								<div class="mwl-docs-phone-frame">
									<img src="<?php echo esc_url( $docs_img . 'hp-ambil.webp' ); ?>" alt="<?php esc_attr_e( 'Ambil Cucian Mobile MW Laundry POS', 'mw-laundry' ); ?>" width="450" height="1000" loading="lazy" decoding="async" />
								</div>
								<figcaption><?php esc_html_e( 'Ambil Cucian + Kode RAK A-02 & Pelunasan', 'mw-laundry' ); ?></figcaption>
							</figure>
							<figure class="mwl-docs-phone-card">
								<div class="mwl-docs-phone-frame">
									<img src="<?php echo esc_url( $docs_img . 'hp-transaksi.webp' ); ?>" alt="<?php esc_attr_e( 'Daftar Nota dan Transaksi Mobile MW Laundry POS', 'mw-laundry' ); ?>" width="450" height="1000" loading="lazy" decoding="async" />
								</div>
								<figcaption><?php esc_html_e( 'Daftar Nota Harian & Konfirmasi Bayar', 'mw-laundry' ); ?></figcaption>
							</figure>
							<figure class="mwl-docs-phone-card">
								<div class="mwl-docs-phone-frame">
									<img src="<?php echo esc_url( $docs_img . 'hp-menu.webp' ); ?>" alt="<?php esc_attr_e( 'Menu Operasional Mobile MW Laundry POS', 'mw-laundry' ); ?>" width="450" height="1000" loading="lazy" decoding="async" />
								</div>
								<figcaption><?php esc_html_e( 'Menu Cepat: Shift Kas, WhatsApp, Kurir & Printer', 'mw-laundry' ); ?></figcaption>
							</figure>
						</div>
					</article>
				</section>

				<!-- ============================================================ -->
				<!-- CHAPTER 4: STRUK DIGITAL, OTOMASI WA & TATA TERTIB -->
				<!-- ============================================================ -->
				<section id="portal-wa" class="mwl-docs-chapter">
					<div class="mwl-docs-chapter-head">
						<span class="mwl-badge mwl-badge-primary"><?php esc_html_e( 'Bagian 4 • Pengalaman Pelanggan Tanpa Login', 'mw-laundry' ); ?></span>
						<h2><?php esc_html_e( 'Struk Digital, 5 Otomasi WhatsApp & Portal Tata Tertib', 'mw-laundry' ); ?></h2>
						<p><?php esc_html_e( 'Tingkatkan kepercayaan pelanggan dan percepat perputaran rak outlet melalui komunikasi WhatsApp otomatis dan portal cek cucian mandiri.', 'mw-laundry' ); ?></p>
					</div>

					<!-- Spotlight Card: Struk Kasir Digital -->
					<article id="struk-digital" class="mwl-docs-card mwl-docs-receipt-spotlight">
						<div class="mwl-docs-receipt-copy">
							<span class="mwl-badge mwl-badge-primary"><?php esc_html_e( 'Zero-Login Portal • /t/{token}', 'mw-laundry' ); ?></span>
							<h3><?php esc_html_e( 'Struk Kasir Digital Ala Kertas Thermal (Tanpa Login)', 'mw-laundry' ); ?></h3>
							<p><?php esc_html_e( 'Setiap kali nota dicetak, pelanggan langsung menerima tautan Struk Kasir Digital via WhatsApp (atau cukup scan QR di struk kertas). Tampil persis seperti kertas struk thermal modern yang elegan, mudah dibaca di HP, dan selalu update real-time.', 'mw-laundry' ); ?></p>
							<ul class="mwl-docs-bullets">
								<li><strong><?php esc_html_e( 'Banner Lokasi Rak Besar:', 'mw-laundry' ); ?></strong> <?php esc_html_e( 'Begitu cucian siap diambil, kode rak (mis. RAK A-01) tampil mencolok di atas struk agar pengambilan cepat & anti-tertukar.', 'mw-laundry' ); ?></li>
								<li><strong><?php esc_html_e( 'Progres 5 Tahap + Timestamp:', 'mw-laundry' ); ?></strong> <?php esc_html_e( 'Pelanggan melihat langsung kapan cucian diterima, dicuci, disetrika, masuk rak, hingga selesai diambil.', 'mw-laundry' ); ?></li>
								<li><strong><?php esc_html_e( 'Rincian Layanan, Foto & Bayar QRIS:', 'mw-laundry' ); ?></strong> <?php esc_html_e( 'Transparan menampilkan berat/jumlah potong, parfum, catatan noda/foto awal, sisa tagihan, dan tombol Bayar QRIS.', 'mw-laundry' ); ?></li>
								<li><strong><?php esc_html_e( 'Google Review 5★ & Jalur Komplain ke Owner:', 'mw-laundry' ); ?></strong> <?php esc_html_e( 'Pelanggan yang puas diajak langsung memberi bintang 5 di Google Maps, sedangkan kendala diarahkan langsung ke WhatsApp Owner secara baik-baik.', 'mw-laundry' ); ?></li>
							</ul>
						</div>
						<figure class="mwl-docs-receipt-visual">
							<img src="<?php echo esc_url( $docs_img . 'portal-struk-digital.webp' ); ?>" alt="<?php esc_attr_e( 'Tampilan Asli Struk Kasir Digital MW Laundry POS', 'mw-laundry' ); ?>" width="520" height="1230" loading="lazy" decoding="async" />
							<figcaption><?php esc_html_e( 'Tampilan asli Struk Kasir Digital pelanggan (Zero-Login) lengkap dengan lokasi rak & QRIS.', 'mw-laundry' ); ?></figcaption>
						</figure>
					</article>

					<div class="mwl-docs-feature-cards mwl-docs-feature-cards--2">
						<article id="wa-lifecycle" class="mwl-docs-mini-card">
							<span class="mwl-badge mwl-badge-aqua"><?php esc_html_e( 'Anti-Blokir Queue', 'mw-laundry' ); ?></span>
							<h3><?php esc_html_e( '5 Pesan WhatsApp Otomatis', 'mw-laundry' ); ?></h3>
							<ol class="mwl-docs-ol">
								<li><strong>ORDER_CREATED:</strong> <?php esc_html_e( 'Nota digital + link tracking + progres Kartu Stempel Member (jika aktif) + link Tata Tertib otomatis saat checkout.', 'mw-laundry' ); ?></li>
								<li><strong>ORDER_READY:</strong> <?php esc_html_e( 'Info cucian siap diambil + kode rak fisik + sisa tagihan begitu masuk rak.', 'mw-laundry' ); ?></li>
								<li><strong>PICKUP_REMINDER_D3:</strong> <?php esc_html_e( 'Pengingat ramah H+3 cucian belum diambil (terjadwal 08:30–20:00 WITA).', 'mw-laundry' ); ?></li>
								<li><strong>PICKUP_REMINDER_D7:</strong> <?php esc_html_e( 'Pengingat prioritas H+7 agar rak cepat kosong & piutang cepat masuk.', 'mw-laundry' ); ?></li>
								<li><strong>ORDER_COMPLETED:</strong> <?php esc_html_e( 'Ucapan terima kasih setelah cucian diambil + ajakan bintang 5 Google Review & kontak Owner.', 'mw-laundry' ); ?></li>
							</ol>
						</article>

						<article id="portal-aturan" class="mwl-docs-mini-card">
							<span class="mwl-badge mwl-badge-coral"><?php esc_html_e( 'Edukasi Pelanggan', 'mw-laundry' ); ?></span>
							<h3><?php esc_html_e( 'Portal Tata Tertib (/tata-tertib/{outlet})', 'mw-laundry' ); ?></h3>
							<p><?php esc_html_e( 'Halaman khusus edukasi pelanggan yang otomatis terlampir pada WhatsApp nota baru. Menjelaskan aturan pakaian mudah luntur, imbauan periksa saku/korek api, jaminan 1 mesin 1 pelanggan, perhitungan ulang terekam CCTV, alur 5 tahap, hingga batas simpan 30 hari. Seluruh poin dapat diubah bebas oleh Owner di Backoffice.', 'mw-laundry' ); ?></p>
						</article>
					</div>
				</section>

				<!-- BOTTOM CTA -->
				<div class="mwl-cta-banner" style="margin-top:40px;">
					<div class="mwl-cta-copy">
						<h2><?php esc_html_e( 'Siap Mencoba Langsung Semua Fitur di Atas?', 'mw-laundry' ); ?></h2>
						<p><?php esc_html_e( 'Coba akun demo cloud gratis tanpa daftar, atau konsultasikan kebutuhan outlet laundry Anda bersama tim kami.', 'mw-laundry' ); ?></p>
					</div>
					<div class="mwl-cta-action">
						<a href="<?php echo esc_url( mwl_whatsapp_url( '', 'Halo tim MW Laundry, saya sudah baca dokumentasi dan ingin konsultasi demo.' ) ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-btn mwl-btn-accent">
							<?php echo mwl_svg_icon( 'message', 'mwl-icon-sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php esc_html_e( 'Chat Sekarang', 'mw-laundry' ); ?></span>
						</a>
						<a href="<?php echo esc_url( $demo_url ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-btn mwl-btn-hero-glass">
							<span><?php esc_html_e( 'Buka Portal Demo', 'mw-laundry' ); ?></span>
						</a>
					</div>
				</div>

			</div>
		</div>
	</section>
</main>

<?php
get_footer();
