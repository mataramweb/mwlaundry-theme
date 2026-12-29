<?php
/**
 * Template Name: Kebijakan Privasi MW Laundry POS
 * Template Post Type: page
 *
 * Official Privacy Policy page for MW Laundry POS (Web, Dashboard Cloud, & Android App id.mwlaundry.pos).
 * Compliant with Google Play Store Data Safety requirements & UU PDP Indonesia.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

get_header();

$wa_num        = get_theme_mod( 'mwl_whatsapp_number', '081936790008' );
$support_email = 'mataramweb@gmail.com';
$site_url      = home_url( '/' );
$last_updated  = '29 Desember 2026';
?>

<main id="main-content" class="mwl-main mwl-docs-page mwl-legal-page">
	<!-- 1. HERO -->
	<section class="mwl-docs-hero">
		<div class="mwl-container">
			<span class="mwl-docs-eyebrow"><?php esc_html_e( 'Dokumen Resmi • Privasi & Keamanan Data', 'mw-laundry' ); ?></span>
			<h1 class="mwl-docs-title"><?php esc_html_e( 'Kebijakan Privasi', 'mw-laundry' ); ?></h1>
			<p class="mwl-docs-subtitle">
				<?php esc_html_e( 'Komitmen MW Laundry POS (Web, Dashboard Cloud app.mwlaundry.id, dan Aplikasi Android id.mwlaundry.pos) dalam melindungi privasi, keamanan, serta kerahasiaan data akun merchant, staf, dan pelanggan laundry Anda.', 'mw-laundry' ); ?>
			</p>

			<div class="mwl-legal-meta-pills" aria-label="<?php esc_attr_e( 'Ringkasan Dokumen Privasi', 'mw-laundry' ); ?>">
				<span class="mwl-legal-meta-pill"><?php echo esc_html( sprintf( __( 'Pembaruan Terakhir: %s', 'mw-laundry' ), $last_updated ) ); ?></span>
				<span class="mwl-legal-meta-pill"><?php esc_html_e( 'Aplikasi: MW Laundry POS (id.mwlaundry.pos)', 'mw-laundry' ); ?></span>
				<span class="mwl-legal-meta-pill"><?php esc_html_e( 'Pengembang: PT. Mataram Web Corp', 'mw-laundry' ); ?></span>
			</div>
		</div>
	</section>

	<!-- 2. CONTENT SHELL (STICKY TOC + LEGAL SECTIONS) -->
	<section class="mwl-docs-body">
		<div class="mwl-container mwl-docs-grid">
			<!-- Sticky Sidebar TOC -->
			<aside class="mwl-docs-sidebar" aria-label="<?php esc_attr_e( 'Daftar Isi Kebijakan Privasi', 'mw-laundry' ); ?>">
				<div class="mwl-docs-toc-card">
					<p class="mwl-docs-toc-label"><?php esc_html_e( 'DAFTAR ISI', 'mw-laundry' ); ?></p>

					<div class="mwl-docs-toc-group">
						<ul>
							<li><a href="#pendahuluan"><?php esc_html_e( '1. Pendahuluan & Ruang Lingkup', 'mw-laundry' ); ?></a></li>
							<li><a href="#data-dikumpulkan"><?php esc_html_e( '2. Data yang Kami Kumpulkan', 'mw-laundry' ); ?></a></li>
							<li><a href="#izin-perangkat"><?php esc_html_e( '3. Izin Perangkat Android', 'mw-laundry' ); ?></a></li>
							<li><a href="#penggunaan-data"><?php esc_html_e( '4. Penggunaan Data', 'mw-laundry' ); ?></a></li>
							<li><a href="#keamanan-enkripsi"><?php esc_html_e( '5. Keamanan & Enkripsi Data', 'mw-laundry' ); ?></a></li>
							<li><a href="#pihak-ketiga"><?php esc_html_e( '6. Berbagi Data & Pihak Ketiga', 'mw-laundry' ); ?></a></li>
							<li><a href="#retensi-penghapusan"><?php esc_html_e( '7. Retensi & Penghapusan Data', 'mw-laundry' ); ?></a></li>
							<li><a href="#privasi-anak"><?php esc_html_e( '8. Privasi Anak', 'mw-laundry' ); ?></a></li>
							<li><a href="#perubahan-kebijakan"><?php esc_html_e( '9. Perubahan Kebijakan', 'mw-laundry' ); ?></a></li>
							<li><a href="#hubungi-kami"><?php esc_html_e( '10. Hubungi Kami', 'mw-laundry' ); ?></a></li>
						</ul>
					</div>

					<div class="mwl-docs-toc-cta">
						<a href="mailto:<?php echo esc_attr( $support_email ); ?>?subject=Permintaan%20Privasi%20atau%20Penghapusan%20Data%20MW%20Laundry%20POS" class="mwl-btn mwl-btn-primary mwl-btn-sm" style="width:100%;justify-content:center;">
							<?php esc_html_e( 'Ajukan Permintaan Data', 'mw-laundry' ); ?>
						</a>
					</div>
				</div>
			</aside>

			<!-- Main Privacy Policy Content -->
			<div class="mwl-docs-content mwl-legal-content">

				<!-- Quick Trust Summary Banner -->
				<div class="mwl-legal-summary-grid" aria-label="<?php esc_attr_e( 'Ringkasan Keamanan Data', 'mw-laundry' ); ?>">
					<div class="mwl-legal-summary-item">
						<span class="mwl-legal-summary-badge"><?php esc_html_e( 'Enkripsi Transit', 'mw-laundry' ); ?></span>
						<strong><?php esc_html_e( 'HTTPS / TLS Penuh', 'mw-laundry' ); ?></strong>
						<p><?php esc_html_e( 'Seluruh komunikasi antara aplikasi Android, browser, dan server cloud dienkripsi.', 'mw-laundry' ); ?></p>
					</div>
					<div class="mwl-legal-summary-item">
						<span class="mwl-legal-summary-badge"><?php esc_html_e( 'Tanpa Jual Data', 'mw-laundry' ); ?></span>
						<strong><?php esc_html_e( 'Tidak Dibagikan untuk Iklan', 'mw-laundry' ); ?></strong>
						<p><?php esc_html_e( 'Kami tidak pernah menjual atau memperdagangkan data usaha maupun pelanggan Anda.', 'mw-laundry' ); ?></p>
					</div>
					<div class="mwl-legal-summary-item">
						<span class="mwl-legal-summary-badge"><?php esc_html_e( 'Kontrol Penuh', 'mw-laundry' ); ?></span>
						<strong><?php esc_html_e( 'Hak Hapus Akun & Data', 'mw-laundry' ); ?></strong>
						<p><?php esc_html_e( 'Anda dapat mengajukan penghapusan akun & data kapan saja melalui email dukungan resmi.', 'mw-laundry' ); ?></p>
					</div>
				</div>

				<!-- 1. Pendahuluan -->
				<article id="pendahuluan" class="mwl-docs-card">
					<div class="mwl-docs-card-head">
						<span class="mwl-docs-step-num">01</span>
						<div>
							<h2><?php esc_html_e( 'Pendahuluan & Ruang Lingkup', 'mw-laundry' ); ?></h2>
							<p><?php esc_html_e( 'Berlaku untuk seluruh layanan ekosistem MW Laundry POS yang dikembangkan oleh PT. Mataram Web Corp.', 'mw-laundry' ); ?></p>
						</div>
					</div>
					<div class="mwl-legal-prose">
						<p>
							<?php
							echo wp_kses_post(
								sprintf(
									/* translators: 1: site url */
									__( 'Kebijakan Privasi ini menjelaskan bagaimana <strong>MW Laundry POS</strong> (dikelola oleh <strong>PT. Mataram Web Corp</strong>) mengumpulkan, menggunakan, menyimpan, melindungi, dan menghapus informasi pribadi Anda saat Anda mengakses situs web <a href="%1$s">mwlaundry.id</a>, Web Dashboard Cloud (<code>app.mwlaundry.id</code>), portal pelacakan cucian pelanggan, serta aplikasi seluler Android <strong>MW Laundry POS</strong> (package ID: <code>id.mwlaundry.pos</code>).', 'mw-laundry' ),
									esc_url( $site_url )
								)
							);
							?>
						</p>
						<p>
							<?php esc_html_e( 'Dengan mendaftar, masuk, atau menggunakan layanan MW Laundry POS, Anda menyatakan telah membaca dan menyetujui praktik pengelolaan data yang dijelaskan dalam Kebijakan Privasi ini sesuai dengan peraturan perundang-undangan yang berlaku di Republik Indonesia, termasuk UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP).', 'mw-laundry' ); ?>
						</p>
					</div>
				</article>

				<!-- 2. Data yang Kami Kumpulkan -->
				<article id="data-dikumpulkan" class="mwl-docs-card">
					<div class="mwl-docs-card-head">
						<span class="mwl-docs-step-num">02</span>
						<div>
							<h2><?php esc_html_e( 'Data yang Kami Kumpulkan', 'mw-laundry' ); ?></h2>
							<p><?php esc_html_e( 'Kami hanya mengumpulkan data yang benar-benar diperlukan untuk menjalankan operasional kasir dan manajemen laundry Anda.', 'mw-laundry' ); ?></p>
						</div>
					</div>
					<div class="mwl-legal-prose">
						<ul class="mwl-docs-bullets">
							<li>
								<strong><?php esc_html_e( 'Informasi Akun Merchant & Staf:', 'mw-laundry' ); ?></strong>
								<?php esc_html_e( 'Nama lengkap, alamat email, nomor telepon/WhatsApp, nama usaha/outlet, alamat cabang, username, kata sandi (disimpan dalam bentuk hash terenkripsi), serta PIN 6-digit untuk pergantian cepat staf di perangkat kasir.', 'mw-laundry' ); ?>
							</li>
							<li>
								<strong><?php esc_html_e( 'Data Pelanggan & Transaksi Laundry:', 'mw-laundry' ); ?></strong>
								<?php esc_html_e( 'Data yang diinput oleh Merchant/Kasir saat mencatat transaksi, meliputi nama pelanggan, nomor WhatsApp/telepon, alamat penjemputan/pengantaran (opsional), rincian layanan/berat cucian, catatan khusus, lokasi rak penyimpanan, riwayat pembayaran, saldo deposit, serta kuota paket.', 'mw-laundry' ); ?>
							</li>
							<li>
								<strong><?php esc_html_e( 'Foto & Media (Opsional):', 'mw-laundry' ); ?></strong>
								<?php esc_html_e( 'Foto kondisi pakaian sebelum/sesudah proses pencucian (untuk mencegah perselisihan), gambar QRIS statis outlet, atau logo usaha yang secara sukarela diambil atau diunggah oleh pengguna.', 'mw-laundry' ); ?>
							</li>
							<li>
								<strong><?php esc_html_e( 'Data Teknis & Keamanan:', 'mw-laundry' ); ?></strong>
								<?php esc_html_e( 'Informasi log autentikasi, alamat IP (untuk perlindungan terhadap serangan brute-force/rate limiting), jenis perangkat, serta penyimpanan cache lokal (IndexedDB) pada perangkat untuk mempercepat pencarian katalog dan pelanggan.', 'mw-laundry' ); ?>
							</li>
						</ul>
					</div>
				</article>

				<!-- 3. Izin Perangkat Android -->
				<article id="izin-perangkat" class="mwl-docs-card">
					<div class="mwl-docs-card-head">
						<span class="mwl-docs-step-num">03</span>
						<div>
							<h2><?php esc_html_e( 'Izin Perangkat pada Aplikasi Android', 'mw-laundry' ); ?></h2>
							<p><?php esc_html_e( 'Aplikasi Android MW Laundry POS (id.mwlaundry.pos) hanya meminta izin perangkat keras yang relevan dengan fitur kasir.', 'mw-laundry' ); ?></p>
						</div>
					</div>
					<div class="mwl-legal-prose">
						<div class="mwl-legal-table-wrap">
							<table class="mwl-legal-table">
								<thead>
									<tr>
										<th><?php esc_html_e( 'Izin Perangkat', 'mw-laundry' ); ?></th>
										<th><?php esc_html_e( 'Tujuan Penggunaan', 'mw-laundry' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td><code>CAMERA</code></td>
										<td><?php esc_html_e( 'Memindai QR Code pada nota/label keranjang produksi (tracking 5 tahap) serta mengambil foto dokumentasi kondisi pakaian secara opsional atas perintah pengguna.', 'mw-laundry' ); ?></td>
									</tr>
									<tr>
										<td><code>BLUETOOTH_SCAN</code> &amp; <code>BLUETOOTH_CONNECT</code></td>
										<td><?php esc_html_e( 'Mencari, menghubungkan, dan mengirimkan data pencetakan struk pelanggan maupun label keranjang ke printer thermal Bluetooth 58mm/80mm di outlet.', 'mw-laundry' ); ?></td>
									</tr>
									<tr>
										<td><code>INTERNET</code></td>
										<td><?php esc_html_e( 'Menyinkronkan data transaksi, status produksi WIP, rak penyimpanan, dan laporan keuangan secara real-time dengan server cloud MW Laundry POS.', 'mw-laundry' ); ?></td>
									</tr>
								</tbody>
							</table>
						</div>
						<p class="mwl-legal-note">
							<?php esc_html_e( 'Aplikasi tidak pernah mengakses kamera atau Bluetooth di latar belakang tanpa tindakan eksplisit dari pengguna.', 'mw-laundry' ); ?>
						</p>
					</div>
				</article>

				<!-- 4. Penggunaan Data -->
				<article id="penggunaan-data" class="mwl-docs-card">
					<div class="mwl-docs-card-head">
						<span class="mwl-docs-step-num">04</span>
						<div>
							<h2><?php esc_html_e( 'Bagaimana Kami Menggunakan Data', 'mw-laundry' ); ?></h2>
							<p><?php esc_html_e( 'Seluruh data digunakan secara eksklusif untuk fungsionalitas aplikasi, operasional usaha Anda, dan dukungan teknis.', 'mw-laundry' ); ?></p>
						</div>
					</div>
					<div class="mwl-legal-prose">
						<ul class="mwl-docs-bullets">
							<li><?php esc_html_e( 'Menyediakan, mengoperasikan, dan menyinkronkan fitur Kasir POS, pelacakan produksi WIP 5 tahap, manajemen rak, shift kasir, komisi karyawan, serta laporan laba rugi antar cabang.', 'mw-laundry' ); ?></li>
							<li><?php esc_html_e( 'Menghasilkan struk cetak thermal maupun nota digital yang dapat dilacak mandiri oleh pelanggan melalui tautan unik (Magic Link / QR Code).', 'mw-laundry' ); ?></li>
							<li><?php esc_html_e( 'Mengirimkan notifikasi WhatsApp transaksional (nota masuk, cucian siap ambil di rak, dan pengingat pengambilan) apabila fitur otomasi WhatsApp diaktifkan oleh Merchant.', 'mw-laundry' ); ?></li>
							<li><?php esc_html_e( 'Mengelola autentikasi akun, otorisasi peran (Owner, Kasir, Operator, Kurir), keamanan sesi, serta pencegahan penyalahgunaan sistem.', 'mw-laundry' ); ?></li>
							<li><?php esc_html_e( 'Memberikan layanan bantuan teknis, pemecahan masalah, dan pembaruan fitur kepada pemilik usaha.', 'mw-laundry' ); ?></li>
						</ul>
					</div>
				</article>

				<!-- 5. Keamanan & Enkripsi -->
				<article id="keamanan-enkripsi" class="mwl-docs-card">
					<div class="mwl-docs-card-head">
						<span class="mwl-docs-step-num">05</span>
						<div>
							<h2><?php esc_html_e( 'Keamanan & Enkripsi Data', 'mw-laundry' ); ?></h2>
							<p><?php esc_html_e( 'Kami menerapkan standar keamanan berlapis untuk melindungi integritas dan kerahasiaan data Anda.', 'mw-laundry' ); ?></p>
						</div>
					</div>
					<div class="mwl-legal-prose">
						<ul class="mwl-docs-bullets">
							<li><strong><?php esc_html_e( 'Enkripsi Saat Transit:', 'mw-laundry' ); ?></strong> <?php esc_html_e( 'Seluruh pertukaran data antara aplikasi Android, peramban web, dan server API kami dilindungi menggunakan protokol enkripsi HTTPS / TLS.', 'mw-laundry' ); ?></li>
							<li><strong><?php esc_html_e( 'Proteksi Kredensial:', 'mw-laundry' ); ?></strong> <?php esc_html_e( 'Kata sandi akun dan PIN 6-digit staf disimpan menggunakan algoritma hashing kriptografi yang kuat sehingga tidak dapat dibaca dalam bentuk teks biasa.', 'mw-laundry' ); ?></li>
							<li><strong><?php esc_html_e( 'Isolasi Multi-Tenant & Anti-IDOR:', 'mw-laundry' ); ?></strong> <?php esc_html_e( 'Data setiap merchant terisolasi secara ketat. Tautan pelacakan publik pelanggan menggunakan token acak non-sekuensial serta menyamarkan sebagian informasi sensitif pelanggan.', 'mw-laundry' ); ?></li>
							<li><strong><?php esc_html_e( 'Pencadangan Berkala:', 'mw-laundry' ); ?></strong> <?php esc_html_e( 'Sistem melakukan pencadangan (backup) teratur untuk meminimalkan risiko kehilangan data akibat gangguan teknis.', 'mw-laundry' ); ?></li>
						</ul>
					</div>
				</article>

				<!-- 6. Berbagi Data & Pihak Ketiga -->
				<article id="pihak-ketiga" class="mwl-docs-card">
					<div class="mwl-docs-card-head">
						<span class="mwl-docs-step-num">06</span>
						<div>
							<h2><?php esc_html_e( 'Berbagi Data & Layanan Pihak Ketiga', 'mw-laundry' ); ?></h2>
							<p><?php esc_html_e( 'Kami tidak menjual data Anda. Integrasi pihak ketiga hanya digunakan sebatas kebutuhan teknis layanan.', 'mw-laundry' ); ?></p>
						</div>
					</div>
					<div class="mwl-legal-prose">
						<p>
							<?php esc_html_e( 'MW Laundry POS tidak menjual, menyewakan, atau menukarkan informasi pribadi Anda maupun data pelanggan outlet Anda kepada pihak ketiga mana pun untuk tujuan periklanan atau pemasaran.', 'mw-laundry' ); ?>
						</p>
						<p><?php esc_html_e( 'Data hanya dapat diproses melalui penyedia infrastruktur tepercaya sebatas kebutuhan operasional fitur yang Anda aktifkan, antara lain:', 'mw-laundry' ); ?></p>
						<ul class="mwl-docs-bullets">
							<li><?php esc_html_e( 'Penyedia server cloud & basis data untuk penyimpanan dan sinkronisasi transaksi.', 'mw-laundry' ); ?></li>
							<li><?php esc_html_e( 'Layanan WhatsApp Gateway (apabila Merchant mengaktifkan notifikasi nota & pengingat WhatsApp otomatis).', 'mw-laundry' ); ?></li>
							<li><?php esc_html_e( 'Layanan pembayaran digital / QRIS (apabila Merchant mengaktifkan pembayaran QRIS otomatis).', 'mw-laundry' ); ?></li>
							<li><?php esc_html_e( 'Layanan autentikasi Google Sign-In (opsional apabila pengguna memilih masuk menggunakan akun Google).', 'mw-laundry' ); ?></li>
							<li><?php esc_html_e( 'Kewajiban hukum yang sah apabila diminta oleh otoritas berwenang sesuai peraturan perundang-undangan Indonesia.', 'mw-laundry' ); ?></li>
						</ul>
					</div>
				</article>

				<!-- 7. Retensi & Penghapusan Data -->
				<article id="retensi-penghapusan" class="mwl-docs-card">
					<div class="mwl-docs-card-head">
						<span class="mwl-docs-step-num">07</span>
						<div>
							<h2><?php esc_html_e( 'Penyimpanan, Retensi & Hak Penghapusan Data', 'mw-laundry' ); ?></h2>
							<p><?php esc_html_e( 'Anda memiliki kendali penuh atas data akun Anda, termasuk hak untuk meminta penghapusan permanen.', 'mw-laundry' ); ?></p>
						</div>
					</div>
					<div class="mwl-legal-prose">
						<p>
							<?php esc_html_e( 'Kami menyimpan data akun dan transaksi selama akun Merchant aktif digunakan agar riwayat pembukuan, pelanggan, dan laporan usaha tetap tersedia. Anda berhak mengakses, memperbarui, mengekspor, atau meminta penghapusan akun serta seluruh data yang terkait dengan akun Anda.', 'mw-laundry' ); ?>
						</p>
						<div class="mwl-legal-callout">
							<h3><?php esc_html_e( 'Cara Mengajukan Penghapusan Akun & Data', 'mw-laundry' ); ?></h3>
							<ol class="mwl-docs-ol">
								<li>
									<?php
									echo wp_kses_post(
										sprintf(
											/* translators: 1: email */
											__( 'Kirimkan permohonan melalui email ke <a href="mailto:%1$s?subject=Permintaan%%20Penghapusan%%20Akun%%20MW%%20Laundry%%20POS"><strong>%1$s</strong></a> dengan subjek <code>Permintaan Penghapusan Akun MW Laundry POS</code>, atau hubungi WhatsApp Care di <strong>+62 819-3679-0008</strong>.', 'mw-laundry' ),
											esc_html( $support_email )
										)
									);
									?>
								</li>
								<li><?php esc_html_e( 'Sertakan alamat email terdaftar dan nama usaha/outlet untuk verifikasi kepemilikan akun.', 'mw-laundry' ); ?></li>
								<li><?php esc_html_e( 'Setelah verifikasi selesai, tim kami akan menghapus akun serta seluruh data operasional terkait secara permanen dalam waktu maksimal 7 (tujuh) hari kerja dan mengirimkan konfirmasi tertulis kepada Anda.', 'mw-laundry' ); ?></li>
							</ol>
						</div>
					</div>
				</article>

				<!-- 8. Privasi Anak -->
				<article id="privasi-anak" class="mwl-docs-card">
					<div class="mwl-docs-card-head">
						<span class="mwl-docs-step-num">08</span>
						<div>
							<h2><?php esc_html_e( 'Privasi Anak', 'mw-laundry' ); ?></h2>
						</div>
					</div>
					<div class="mwl-legal-prose">
						<p>
							<?php esc_html_e( 'Layanan MW Laundry POS dirancang khusus untuk pemilik usaha, pengelola bisnis, dan staf operasional laundry. Layanan ini tidak ditujukan untuk anak di bawah usia 13 tahun, dan kami tidak secara sengaja mengumpulkan informasi pribadi dari anak di bawah usia tersebut. Jika Anda mengetahui adanya data anak yang terkumpul tanpa persetujuan orang tua/wali, silakan hubungi kami agar segera kami hapus.', 'mw-laundry' ); ?>
						</p>
					</div>
				</article>

				<!-- 9. Perubahan Kebijakan -->
				<article id="perubahan-kebijakan" class="mwl-docs-card">
					<div class="mwl-docs-card-head">
						<span class="mwl-docs-step-num">09</span>
						<div>
							<h2><?php esc_html_e( 'Perubahan Kebijakan Privasi', 'mw-laundry' ); ?></h2>
						</div>
					</div>
					<div class="mwl-legal-prose">
						<p>
							<?php esc_html_e( 'Kami dapat memperbarui Kebijakan Privasi ini dari waktu ke waktu seiring pengembangan fitur aplikasi maupun penyesuaian ketentuan hukum. Setiap pembaruan akan dipublikasikan pada halaman ini disertai tanggal pembaruan terakhir di bagian atas dokumen.', 'mw-laundry' ); ?>
						</p>
					</div>
				</article>

				<!-- 10. Hubungi Kami -->
				<article id="hubungi-kami" class="mwl-docs-card">
					<div class="mwl-docs-card-head">
						<span class="mwl-docs-step-num">10</span>
						<div>
							<h2><?php esc_html_e( 'Hubungi Kami', 'mw-laundry' ); ?></h2>
							<p><?php esc_html_e( 'Jika Anda memiliki pertanyaan terkait Kebijakan Privasi, keamanan data, atau ingin mengajukan permintaan penghapusan data, silakan hubungi kami melalui saluran resmi berikut:', 'mw-laundry' ); ?></p>
						</div>
					</div>
					<div class="mwl-legal-contact-grid">
						<div class="mwl-legal-contact-card">
							<span class="mwl-legal-contact-label"><?php esc_html_e( 'Pengembang & Pengelola', 'mw-laundry' ); ?></span>
							<strong>PT. Mataram Web Corp — MW Laundry POS</strong>
							<a href="<?php echo esc_url( $site_url ); ?>"><?php echo esc_html( untrailingslashit( $site_url ) ); ?></a>
						</div>
						<div class="mwl-legal-contact-card">
							<span class="mwl-legal-contact-label"><?php esc_html_e( 'Email Dukungan & Privasi', 'mw-laundry' ); ?></span>
							<strong><a href="mailto:<?php echo esc_attr( $support_email ); ?>"><?php echo esc_html( $support_email ); ?></a></strong>
							<span><?php esc_html_e( 'Respon maksimal 1–2 hari kerja', 'mw-laundry' ); ?></span>
						</div>
						<div class="mwl-legal-contact-card">
							<span class="mwl-legal-contact-label"><?php esc_html_e( 'WhatsApp Support', 'mw-laundry' ); ?></span>
							<strong>
								<a href="<?php echo esc_url( mwl_whatsapp_url( '', 'Halo tim MW Laundry, saya ingin bertanya mengenai Kebijakan Privasi.' ) ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-num">
									<?php echo esc_html( $wa_num ); ?>
								</a>
							</strong>
							<span><?php esc_html_e( 'Senin – Sabtu, 08:00 – 20:00 WITA', 'mw-laundry' ); ?></span>
						</div>
					</div>
				</article>

			</div>
		</div>
	</section>
</main>

<?php
get_footer();
