<?php
/**
 * Template Name: Syarat & Ketentuan MW Laundry POS
 * Template Post Type: page
 *
 * Official Terms & Conditions page for MW Laundry POS (Web, Dashboard Cloud, & Android App id.mwlaundry.pos)
 * operated by PT. Mataram Web Corp.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

get_header();

$wa_num        = get_theme_mod( 'mwl_whatsapp_number', '081936790008' );
$support_email = 'mataramweb@gmail.com';
$site_url      = home_url( '/' );
$privacy_url   = home_url( '/kebijakan-privasi/' );
$last_updated  = '29 Desember 2026';
?>

<main id="main-content" class="mwl-main mwl-docs-page mwl-legal-page">
	<!-- 1. HERO -->
	<section class="mwl-docs-hero">
		<div class="mwl-container">
			<span class="mwl-docs-eyebrow"><?php esc_html_e( 'Dokumen Resmi • Ketentuan Layanan', 'mw-laundry' ); ?></span>
			<h1 class="mwl-docs-title"><?php esc_html_e( 'Syarat & Ketentuan', 'mw-laundry' ); ?></h1>
			<p class="mwl-docs-subtitle">
				<?php esc_html_e( 'Ketentuan penggunaan platform kasir cloud MW Laundry POS (mwlaundry.id, app.mwlaundry.id, aplikasi Android id.mwlaundry.pos, dan aplikasi Desktop Windows) yang dikelola oleh PT. Mataram Web Corp.', 'mw-laundry' ); ?>
			</p>

			<div class="mwl-legal-meta-pills" aria-label="<?php esc_attr_e( 'Ringkasan Ketentuan Layanan', 'mw-laundry' ); ?>">
				<span class="mwl-legal-meta-pill"><?php echo esc_html( sprintf( __( 'Pembaruan Terakhir: %s', 'mw-laundry' ), $last_updated ) ); ?></span>
				<span class="mwl-legal-meta-pill"><?php esc_html_e( 'Aplikasi: MW Laundry POS (id.mwlaundry.pos)', 'mw-laundry' ); ?></span>
				<span class="mwl-legal-meta-pill"><?php esc_html_e( 'Pengelola: PT. Mataram Web Corp', 'mw-laundry' ); ?></span>
			</div>
		</div>
	</section>

	<!-- 2. CONTENT SHELL -->
	<section class="mwl-docs-body">
		<div class="mwl-container mwl-docs-grid">
			<!-- Sticky Sidebar TOC -->
			<aside class="mwl-docs-sidebar" aria-label="<?php esc_attr_e( 'Daftar Isi Syarat & Ketentuan', 'mw-laundry' ); ?>">
				<div class="mwl-docs-toc-card">
					<p class="mwl-docs-toc-label"><?php esc_html_e( 'DAFTAR ISI', 'mw-laundry' ); ?></p>

					<div class="mwl-docs-toc-group">
						<ul>
							<li><a href="#definisi"><?php esc_html_e( '1. Definisi & Ruang Lingkup', 'mw-laundry' ); ?></a></li>
							<li><a href="#akun-keamanan"><?php esc_html_e( '2. Pendaftaran Akun & Keamanan', 'mw-laundry' ); ?></a></li>
							<li><a href="#trial-langganan"><?php esc_html_e( '3. Trial Gratis & Langganan', 'mw-laundry' ); ?></a></li>
							<li><a href="#soft-lock-data"><?php esc_html_e( '4. Masa Berakhir & Mode Soft Lock', 'mw-laundry' ); ?></a></li>
							<li><a href="#penggunaan-wajar"><?php esc_html_e( '5. Penggunaan Wajar & WhatsApp', 'mw-laundry' ); ?></a></li>
							<li><a href="#hak-kekayaan"><?php esc_html_e( '6. Hak Kekayaan Intelektual', 'mw-laundry' ); ?></a></li>
							<li><a href="#batasan-tanggung-jawab"><?php esc_html_e( '7. Batasan Tanggung Jawab', 'mw-laundry' ); ?></a></li>
							<li><a href="#kontak-resmi"><?php esc_html_e( '8. Kontak Resmi Pengelola', 'mw-laundry' ); ?></a></li>
						</ul>
					</div>

					<div class="mwl-docs-toc-cta">
						<a href="<?php echo esc_url( $privacy_url ); ?>" class="mwl-btn mwl-btn-primary mwl-btn-sm" style="width:100%;justify-content:center;">
							<?php esc_html_e( 'Baca Kebijakan Privasi', 'mw-laundry' ); ?>
						</a>
					</div>
				</div>
			</aside>

			<!-- Main Terms Content -->
			<div class="mwl-docs-content mwl-legal-content">

				<article id="definisi" class="mwl-docs-card">
					<div class="mwl-docs-card-head">
						<span class="mwl-docs-step-num">01</span>
						<div>
							<h2><?php esc_html_e( 'Definisi & Ruang Lingkup Layanan', 'mw-laundry' ); ?></h2>
							<p><?php esc_html_e( 'Berlaku untuk seluruh pengguna platform MW Laundry POS di bawah PT. Mataram Web Corp.', 'mw-laundry' ); ?></p>
						</div>
					</div>
					<div class="mwl-legal-prose">
						<p>
							<?php
							echo wp_kses_post(
								__( 'Dengan mengakses atau menggunakan situs <strong>mwlaundry.id</strong>, dashboard cloud <strong>app.mwlaundry.id</strong>, aplikasi Android <strong>id.mwlaundry.pos</strong>, maupun aplikasi Desktop Windows yang dikembangkan dan dikelola oleh <strong>PT. Mataram Web Corp</strong>, Anda menyetujui untuk terikat pada Syarat &amp; Ketentuan ini serta <a href="' . esc_url( $privacy_url ) . '">Kebijakan Privasi</a> kami.', 'mw-laundry' )
							);
							?>
						</p>
					</div>
				</article>

				<article id="akun-keamanan" class="mwl-docs-card">
					<div class="mwl-docs-card-head">
						<span class="mwl-docs-step-num">02</span>
						<div>
							<h2><?php esc_html_e( 'Pendaftaran Akun, Cabang & Keamanan', 'mw-laundry' ); ?></h2>
							<p><?php esc_html_e( 'Tanggung jawab pemilik outlet atas akses staf, PIN, dan perangkat kasir.', 'mw-laundry' ); ?></p>
						</div>
					</div>
					<div class="mwl-legal-prose">
						<ul>
							<li><?php esc_html_e( 'Pemilik usaha (Owner) bertanggung jawab menjaga kerahasiaan kata sandi, PIN 6 digit staf, dan perangkat kasir yang terhubung ke outlet.', 'mw-laundry' ); ?></li>
							<li><?php esc_html_e( 'Data yang dimasukkan ke dalam sistem (termasuk data pelanggan, nota transaksi, dan nomor WhatsApp) wajib merupakan data operasional yang sah.', 'mw-laundry' ); ?></li>
						</ul>
					</div>
				</article>

				<article id="trial-langganan" class="mwl-docs-card">
					<div class="mwl-docs-card-head">
						<span class="mwl-docs-step-num">03</span>
						<div>
							<h2><?php esc_html_e( 'Trial Gratis 14 Hari & Paket Langganan', 'mw-laundry' ); ?></h2>
							<p><?php esc_html_e( 'Transparansi biaya per outlet tanpa biaya tersembunyi.', 'mw-laundry' ); ?></p>
						</div>
					</div>
					<div class="mwl-legal-prose">
						<ul>
							<li><?php esc_html_e( 'Setiap outlet baru mendapatkan Trial Gratis 14 Hari dengan akses penuh ke seluruh fitur POS, produksi WIP 5 tahap, manajemen rak, dan portal cek cucian.', 'mw-laundry' ); ?></li>
							<li><?php esc_html_e( 'Perpanjangan langganan dilakukan per outlet aktif sesuai tarif bulanan atau tahunan yang tertera di menu Akun & Langganan.', 'mw-laundry' ); ?></li>
							<li><?php esc_html_e( 'Pembayaran langganan yang telah terverifikasi tidak dapat dibatalkan secara sepihak, kecuali terdapat kesalahan sistem yang terbukti dari sisi PT. Mataram Web Corp.', 'mw-laundry' ); ?></li>
						</ul>
					</div>
				</article>

				<article id="soft-lock-data" class="mwl-docs-card">
					<div class="mwl-docs-card-head">
						<span class="mwl-docs-step-num">04</span>
						<div>
							<h2><?php esc_html_e( 'Masa Aktif Berakhir & Mode Soft Lock (Data Tetap Aman)', 'mw-laundry' ); ?></h2>
							<p><?php esc_html_e( 'Komitmen kami untuk tidak menghapus data pelanggan outlet secara otomatis.', 'mw-laundry' ); ?></p>
						</div>
					</div>
					<div class="mwl-legal-prose">
						<ul>
							<li><?php esc_html_e( 'Menjelang masa aktif berakhir, sistem akan mengirimkan pengingat otomatis melalui WhatsApp Owner dan notifikasi di dalam aplikasi.', 'mw-laundry' ); ?></li>
							<li><?php esc_html_e( 'Jika masa aktif berakhir tanpa perpanjangan, akun masuk ke Mode Soft Lock: tombol pemilihan layanan dan pembuatan nota baru di POS kasir dibekukan sementara sampai langganan diperpanjang.', 'mw-laundry' ); ?></li>
							<li><?php esc_html_e( 'Selama Mode Soft Lock, pengambilan cucian di rak, pelunasan nota lama, dan portal tracking pelanggan tetap dapat digunakan agar pelanggan outlet tidak dirugikan.', 'mw-laundry' ); ?></li>
							<li><?php esc_html_e( 'Data pelanggan, riwayat nota, dan saldo deposit/kuota TIDAK pernah dihapus otomatis saat masa aktif habis.', 'mw-laundry' ); ?></li>
						</ul>
					</div>
				</article>

				<article id="penggunaan-wajar" class="mwl-docs-card">
					<div class="mwl-docs-card-head">
						<span class="mwl-docs-step-num">05</span>
						<div>
							<h2><?php esc_html_e( 'Penggunaan Wajar & Otomasi WhatsApp', 'mw-laundry' ); ?></h2>
							<p><?php esc_html_e( 'Larangan penyalahgunaan untuk spam atau aktivitas melanggar hukum.', 'mw-laundry' ); ?></p>
						</div>
					</div>
					<div class="mwl-legal-prose">
						<p><?php esc_html_e( 'Fitur notifikasi WhatsApp ditujukan khusus untuk nota digital, pemberitahuan cucian siap ambil di rak, dan pengingat cucian yang belum diambil. Pengguna dilarang menggunakan sistem untuk spam massal, penipuan, atau aktivitas yang melanggar hukum Republik Indonesia.', 'mw-laundry' ); ?></p>
					</div>
				</article>

				<article id="hak-kekayaan" class="mwl-docs-card">
					<div class="mwl-docs-card-head">
						<span class="mwl-docs-step-num">06</span>
						<div>
							<h2><?php esc_html_e( 'Hak Kekayaan Intelektual', 'mw-laundry' ); ?></h2>
							<p><?php esc_html_e( 'Kepemilikan perangkat lunak dan merek MW Laundry POS.', 'mw-laundry' ); ?></p>
						</div>
					</div>
					<div class="mwl-legal-prose">
						<p><?php esc_html_e( 'Seluruh kode sumber, antarmuka, logo, desain, dan merek MW Laundry POS merupakan milik eksklusif PT. Mataram Web Corp. Data usaha dan data pelanggan milik outlet sepenuhnya tetap menjadi hak milik masing-masing merchant.', 'mw-laundry' ); ?></p>
					</div>
				</article>

				<article id="batasan-tanggung-jawab" class="mwl-docs-card">
					<div class="mwl-docs-card-head">
						<span class="mwl-docs-step-num">07</span>
						<div>
							<h2><?php esc_html_e( 'Batasan Tanggung Jawab & Hukum yang Berlaku', 'mw-laundry' ); ?></h2>
							<p><?php esc_html_e( 'Diatur berdasarkan hukum Negara Kesatuan Republik Indonesia.', 'mw-laundry' ); ?></p>
						</div>
					</div>
					<div class="mwl-legal-prose">
						<p><?php esc_html_e( 'PT. Mataram Web Corp berupaya menjaga ketersediaan layanan cloud dan pencadangan data harian secara optimal, namun tidak bertanggung jawab atas kerugian tidak langsung akibat gangguan jaringan internet lokal, kesalahan input pengguna, atau pemblokiran nomor WhatsApp oleh pihak ketiga akibat pola pengiriman di luar kendali sistem.', 'mw-laundry' ); ?></p>
					</div>
				</article>

				<article id="kontak-resmi" class="mwl-docs-card">
					<div class="mwl-docs-card-head">
						<span class="mwl-docs-step-num">08</span>
						<div>
							<h2><?php esc_html_e( 'Kontak Resmi Pengelola', 'mw-laundry' ); ?></h2>
							<p><?php esc_html_e( 'Hubungi kami untuk pertanyaan layanan, dukungan teknis, atau urusan legal.', 'mw-laundry' ); ?></p>
						</div>
					</div>
					<div class="mwl-legal-contact-grid">
						<div class="mwl-legal-contact-card">
							<span class="mwl-legal-contact-label"><?php esc_html_e( 'Perusahaan Pengelola', 'mw-laundry' ); ?></span>
							<strong>PT. Mataram Web Corp</strong>
							<a href="<?php echo esc_url( $site_url ); ?>"><?php echo esc_html( untrailingslashit( $site_url ) ); ?></a>
						</div>
						<div class="mwl-legal-contact-card">
							<span class="mwl-legal-contact-label"><?php esc_html_e( 'Email Resmi', 'mw-laundry' ); ?></span>
							<strong><a href="mailto:<?php echo esc_attr( $support_email ); ?>"><?php echo esc_html( $support_email ); ?></a></strong>
							<span><?php esc_html_e( 'Respon maksimal 1–2 hari kerja', 'mw-laundry' ); ?></span>
						</div>
						<div class="mwl-legal-contact-card">
							<span class="mwl-legal-contact-label"><?php esc_html_e( 'WhatsApp Support', 'mw-laundry' ); ?></span>
							<strong>
								<a href="<?php echo esc_url( mwl_whatsapp_url( '', 'Halo tim PT. Mataram Web Corp, saya ingin bertanya mengenai Syarat & Ketentuan MW Laundry POS.' ) ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-num">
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
