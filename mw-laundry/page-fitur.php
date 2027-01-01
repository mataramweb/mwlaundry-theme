<?php
/**
 * Template Name: Semua Fitur Lengkap MW Laundry POS
 * Template Post Type: page
 *
 * Comprehensive visual tour of 100% features across MW Laundry POS:
 * Multi-Platform Cashier POS & Offline Sync, 5-Stage WIP & Mandatory Rack Gate,
 * Anti-Ban WhatsApp Automation, Public QR Tracking & Dynamic QRIS + Loyalty Stamps,
 * Real Profit Accounting & Shifts + Courier, Multi-Branch B2B & 5-Layer Security.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

get_header();

$feat_img      = MWL_URI . '/assets/images/features/';
$demo_url      = get_theme_mod( 'mwl_demo_url', 'https://app.mwlaundry.id' );
$demo_tab_url  = add_query_arg( 'tab', 'demo', '' !== $demo_url ? $demo_url : 'https://app.mwlaundry.id' );
$playstore_url = 'https://play.google.com/store/apps/details?id=id.mwlaundry.pos&hl=id&gl=ID';

$chapters = array(
	array(
		'id'       => 'kasir-pos',
		'num'      => '01',
		'accent'   => 'ocean',
		'reverse'  => false,
		'badge'    => 'Bab 1 • Meja Kasir & Perangkat Outlet',
		'title'    => 'Kasir POS Multi-Platform, Mode Offline & Cetak Thermal',
		'desc'     => 'Dirancang agar kasir baru langsung mahir dalam 5 menit. Tampilan split-screen di tablet Android & PC, antarmuka ringkas satu jempol di HP, tetap berjalan lancar walau internet ruko sedang putus.',
		'image'    => $feat_img . 'feat-01-kasir-pos.png',
		'bullets'  => array(
			'Katalog layanan Favorit dengan pencarian instan 0 milidetik',
			'Input timbangan desimal presisi (3.45 Kg), Pcs, dan P × L Meteran (m²)',
			'Tersedia untuk Android (.apk), Windows Desktop (.exe), dan Browser Web',
		),
		'subitems' => array(
			array(
				'icon'  => 'smartphone',
				'title' => 'Split-Screen Tablet & Ringkas di HP',
				'desc'  => '65% katalog layanan di kiri dan 35% keranjang checkout di kanan pada layar tablet/desktop, serta laci keranjang slide-up hemat ruang di layar HP.',
			),
			array(
				'icon'  => 'grid',
				'title' => 'Numpad Desimal Kg, Pcs & Kalkulator m²',
				'desc'  => 'Mendukung berat pecahan desimal (mis. 3.45 Kg), aturan berat minimum (0.50 Kg), stepper satuan (Pcs/Pasang/Set), serta kalkulator Panjang × Lebar untuk karpet & gorden.',
			),
			array(
				'icon'  => 'lock',
				'title' => 'Pindah Staf 2 Detik via PIN 6-Digit',
				'desc'  => 'Satu tablet outlet dapat dipakai bergantian oleh kasir, operator cuci/setrika, dan kurir cukup dengan menekan PIN 6-digit atau scan Badge QR Staf tanpa logout cabang.',
			),
			array(
				'icon'  => 'wifi-off',
				'title' => 'Mode Kasir Offline Tanpa Internet',
				'desc'  => 'Katalog layanan, rak, dan ribuan direktori pelanggan tersimpan di cache lokal IndexedDB. Kasir tetap bisa membuat nota saat WiFi mati dan sinkron otomatis begitu online.',
			),
			array(
				'icon'  => 'printer',
				'title' => 'Cetak Struk & Label Keranjang 58mm/80mm',
				'desc'  => 'Kompatibel dengan printer thermal Bluetooth ESC/POS 58mm & 80mm maupun RawBT lengkap dengan logo usaha, QR cek cucian, dan label penanda keranjang produksi.',
			),
			array(
				'icon'  => 'camera',
				'title' => 'Foto Bukti Kondisi Awal & Hitung Potong',
				'desc'  => 'Ambil foto noda luntur atau kancing lepas langsung dari kamera kasir (terkompresi otomatis ke WebP ringan) beserta catatan rincian jumlah potong pakaian.',
			),
			array(
				'icon'  => 'star',
				'title' => 'Parfum 1-Tap, Diskon & Catatan Item',
				'desc'  => 'Pilih aroma parfum sekali sentuh (Sakura, Snappy, Ocean, Downy, Tanpa Parfum), tambahkan catatan khusus per layanan, dan atur potongan diskon dengan mudah.',
			),
			array(
				'icon'  => 'clock',
				'title' => 'Hitung Estimasi Selesai (ETA) Otomatis',
				'desc'  => 'Tanggal dan jam estimasi selesai dihitung otomatis berdasarkan durasi layanan: Kilat 3 Jam (+3j), Express 1 Hari (+24j), hingga Reguler (+48j/72j).',
			),
			array(
				'icon'  => 'wallet',
				'title' => 'Mode Bayar Lunas, DP & Bayar Saat Ambil',
				'desc'  => 'Fleksibel menerima pembayaran Lunas di awal, Uang Muka (DP), atau Belum Lunas (Bayar Saat Ambil) lewat Tunai, QRIS, Transfer Bank, Deposit Rp, maupun Kuota Kg.',
			),
		),
	),
	array(
		'id'       => 'produksi-rak',
		'num'      => '02',
		'accent'   => 'amber',
		'reverse'  => true,
		'badge'    => 'Bab 2 • Ruang Produksi & Penyimpanan',
		'title'    => 'Tracking WIP 5 Tahap, Scan QR Komisi & Rak Wajib Anti-Hilang',
		'desc'     => 'Kasir retail biasa berhenti bekerja setelah struk tercetak — padahal di laundry, pekerjaan inti baru dimulai. MW Laundry mengawal setiap keranjang hingga bungkusan diserahkan dari rak yang tepat.',
		'image'    => $feat_img . 'feat-02-rak-ambil.png',
		'bullets'  => array(
			'Pantau posisi setiap nota: sedang antre, dicuci, disetrika, atau sudah di rak',
			'Sistem menolak status Siap Ambil jika operator belum memilih kode rak fisik',
			'Komisi borongan operator tercatat otomatis tanpa rekap kertas manual',
		),
		'subitems' => array(
			array(
				'icon'  => 'layers',
				'title' => 'Kanban Produksi 5 Tahap Real-Time',
				'desc'  => 'Alur terstandarisasi mulai dari 1. Diterima → 2. Cuci & Kering → 3. Setrika → 4. Siap Ambil di Rak → 5. Selesai Diambil, terlihat jelas oleh kasir dan owner.',
			),
			array(
				'icon'  => 'qr-code',
				'title' => 'Scan QR Keranjang dari HP Operator',
				'desc'  => 'Operator produksi cukup memindai QR pada struk/label keranjang menggunakan kamera HP untuk memindahkan tahapan cucian dalam hitungan detik.',
			),
			array(
				'icon'  => 'archive',
				'title' => 'Gerbang Wajib Kode Rak Fisik',
				'desc'  => 'Saat pakaian selesai dikemas, operator wajib memilih lokasi rak (Zona Lipat, Zona Gantung Jas/Kebaya, atau Zona Karpet Besar) sehingga tidak ada lagi bungkusan terselip.',
			),
			array(
				'icon'  => 'award',
				'title' => 'Komisi Operator Otomatis (Rp/Kg & Rp/Pcs)',
				'desc'  => 'Setiap layanan memiliki tarif komisi Cuci, Setrika, dan Packing tersendiri yang otomatis masuk ke buku komisi staf yang memindai tahap tersebut.',
			),
			array(
				'icon'  => 'check',
				'title' => 'Meja Pengambilan Cepat (Fast Pickup)',
				'desc'  => 'Ketika pelanggan datang mengambil cucian, kasir cukup scan nota atau ketik nama — langsung tampil kode rak ukuran besar, sisa tagihan, dan tombol pelunasan 1-klik.',
			),
			array(
				'icon'  => 'truck',
				'title' => 'Bypass Otomatis Item Tambahan & Ongkir',
				'desc'  => 'Item non-cuci seperti Hanger, Tas Laundry, maupun Ongkir Dekat/Jauh otomatis masuk ke total tagihan tanpa memperumit antrean cuci dan setrika.',
			),
		),
	),
	array(
		'id'       => 'whatsapp-otomatis',
		'num'      => '03',
		'accent'   => 'emerald',
		'reverse'  => false,
		'badge'    => 'Bab 3 • Komunikasi Pelanggan & Penagihan Rak',
		'title'    => 'Mesin WhatsApp Otomatis Anti-Blokir dengan Nomor Outlet Sendiri',
		'desc'     => 'Kirim nota digital dan kosongkan rak yang menumpuk secara otomatis. Berjalan di latar belakang dengan algoritma pengaman nomor agar komunikasi outlet tetap natural dan aman.',
		'image'    => $feat_img . 'feat-03-wa-otomatis.png',
		'bullets'  => array(
			'Gunakan nomor WhatsApp kasir/outlet Anda sendiri tanpa biaya potong per pesan',
			'Pengingat otomatis H+3 dan H+7 mempercepat perputaran rak & pencairan piutang',
			'Dilengkapi jeda kirim acak, variasi sapaan spintax, dan batas jam tenang',
		),
		'subitems' => array(
			array(
				'icon'  => 'smartphone',
				'title' => 'Pakai Nomor WA Kasir Sendiri / Gateway',
				'desc'  => 'Hubungkan langsung nomor WhatsApp masing-masing cabang lewat MW WA Connect maupun token perangkat per outlet sehingga pelanggan mengenali nomor resmi toko Anda.',
			),
			array(
				'icon'  => 'message',
				'title' => '5 Siklus Pesan Otomatis Terjadwal',
				'desc'  => 'Mencakup: (1) Nota Masuk, (2) Cucian Siap Ambil + Kode Rak, (3) Pengingat Ramah H+3, (4) Pengingat Prioritas H+7 (batas simpan 30 hari), dan (5) Terima Kasih + Link Review.',
			),
			array(
				'icon'  => 'shield',
				'title' => 'Jeda Acak 8–20 Detik & Variasi Spintax',
				'desc'  => 'Worker antrean mengirim pesan bertahap dengan jeda waktu acak serta merotasi kata sapaan (Halo / Selamat Pagi / Siang / Sore, Kak / Bapak / Ibu) secara alami.',
			),
			array(
				'icon'  => 'clock',
				'title' => 'Penjaga Jam Tenang (08:30–20:00)',
				'desc'  => 'Pesan pengingat cucian mengendap H+3 dan H+7 dijadwalkan ketat hanya terkirim di jam operasional sopan sesuai zona waktu cabang (WIB / WITA / WIT).',
			),
			array(
				'icon'  => 'layers',
				'title' => 'Antrean Non-Blocking (< 50ms di Kasir)',
				'desc'  => 'Tombol Simpan & Cetak di kasir tidak pernah melambat menunggu server WhatsApp; seluruh pesan masuk ke antrean database instan dan diproses di latar belakang.',
			),
			array(
				'icon'  => 'arrow-right',
				'title' => 'Pantau Status, Retry 1-Klik & Tombol wa.me',
				'desc'  => 'Lihat indikator pesan (Antrean, Terkirim, Gagal) langsung di detail nota, klik Kirim Ulang otomatis, atau gunakan tombol fallback wa.me dengan isi pesan siap kirim.',
			),
		),
	),
	array(
		'id'       => 'portal-loyalitas',
		'num'      => '04',
		'accent'   => 'cyan',
		'reverse'  => true,
		'badge'    => 'Bab 4 • Pengalaman Pelanggan Modern',
		'title'    => 'Portal Cek Cucian QR Tanpa Login, QRIS Dinamis & Ulasan Google',
		'desc'     => 'Berikan pengalaman sekelas jaringan laundry modern tanpa memaksa pelanggan menginstal aplikasi atau menghafal password. Cukup scan QR di struk kertas atau ketuk link dari WhatsApp.',
		'image'    => $feat_img . 'feat-04-portal-qr-qris.png',
		'bullets'  => array(
			'Token tautan acak anti-intip (/t/k9Xm27pQ) menjaga privasi pelanggan',
			'Dukungan pembayaran QRIS Dinamis Otomatis (BorderPay) maupun QRIS Statis',
			'Tingkatkan rating Google Maps outlet lewat ajakan ulasan otomatis',
		),
		'subitems' => array(
			array(
				'icon'  => 'qr-code',
				'title' => 'Struk Digital Interaktif (/t/{token})',
				'desc'  => 'Menampilkan rincian layanan, berat/jumlah potong, aroma parfum, foto kondisi awal, timeline 5 tahap pencucian beserta jamnya, dan banner kode rak simpan.',
			),
			array(
				'icon'  => 'globe',
				'title' => 'Halaman Publik Cek Cucian (/cek-laundry)',
				'desc'  => 'Pelanggan juga bisa mengecek status secara mandiri menggunakan Nomor Nota + verifikasi 4 digit terakhir nomor WhatsApp dengan perlindungan anti-spam & sensor data pribadi.',
			),
			array(
				'icon'  => 'wallet',
				'title' => 'QRIS Dinamis Otomatis (BorderPay) & Statis',
				'desc'  => 'Tagihan belum lunas dapat dibayar pelanggan dari rumah lewat QRIS Dinamis yang otomatis terverifikasi lunas, atau menggunakan gambar QRIS Statis resmi cabang.',
			),
			array(
				'icon'  => 'star',
				'title' => 'Booster Rating & Ulasan Google Maps',
				'desc'  => 'Hubungkan link Google Business cabang Anda; tombol ajakan memberi bintang 5 otomatis tampil di struk digital dan pesan WA saat pesanan selesai diambil.',
			),
			array(
				'icon'  => 'shield',
				'title' => 'Portal Tata Tertib & Ketentuan Laundry',
				'desc'  => 'Halaman resmi aturan klaim, pakaian luntur, barang tertinggal di saku, dan batas pengambilan cucian per outlet yang selalu tertaut di bawah struk digital pelanggan.',
			),
			array(
				'icon'  => 'award',
				'title' => 'Transparansi Saldo Deposit & Stempel Member',
				'desc'  => 'Pelanggan dapat melihat sisa Saldo Deposit (Rp), sisa Kuota Paket Cuci (Kg), poin loyalitas, serta progres Kartu Stempel Gratis Cuci langsung di halaman struknya.',
			),
		),
	),
	array(
		'id'       => 'keuangan-analitik',
		'num'      => '05',
		'accent'   => 'violet',
		'reverse'  => false,
		'badge'    => 'Bab 5 • Akuntansi Laundry, Shift & Kurir',
		'title'    => 'Laporan Laba Bersih Riil, Kontrol Laci Kasir & Kurir Antar-Jemput',
		'desc'     => 'Tutup celah kebocoran uang tunai di meja kasir dan ketahui keuntungan bersih sesungguhnya dari setiap cabang — lengkap dengan pengurangan biaya deterjen, gas, listrik, serta komisi operator.',
		'image'    => $feat_img . 'feat-05-laba-shift.png',
		'bullets'  => array(
			'Pisahkan Omzet Nota Masuk (piutang/akrual) dengan Uang Riil Masuk hari ini',
			'Tutup shift kasir dengan metode hitung fisik buta (blind cash count)',
			'Dilengkapi modul khusus antrean Kurir Antar-Jemput terintegrasi Google Maps',
		),
		'subitems' => array(
			array(
				'icon'  => 'trending',
				'title' => 'Omzet Akrual vs Uang Kas/QRIS Riil',
				'desc'  => 'Karena banyak pelanggan bayar saat ambil, sistem memisahkan nilai nota baru hari ini dengan uang tunai/QRIS yang benar-benar masuk ke kasir agar arus kas selalu jelas.',
			),
			array(
				'icon'  => 'wallet',
				'title' => 'Perhitungan Laba Bersih Riil Otomatis',
				'desc'  => 'Rumus laba akurat khusus laundry: Penjualan Bersih dikurangi Pengeluaran Operasional Harian Outlet dan dikurangi Akumulasi Komisi Produksi Staf.',
			),
			array(
				'icon'  => 'lock',
				'title' => 'Buka & Tutup Shift Kasir (Blind Count)',
				'desc'  => 'Catat modal uang kembalian saat buka shift, dan wajibkan kasir menginput jumlah fisik uang tunai di laci saat tutup shift untuk mendeteksi selisih kas seketika.',
			),
			array(
				'icon'  => 'archive',
				'title' => 'Pencatatan Cepat Pengeluaran Harian Outlet',
				'desc'  => 'Kasir atau manajer dapat mencatat pembelian deterjen, parfum, gas LPG, plastik kemasan, hingga token listrik PLN lengkap dengan kategori biaya.',
			),
			array(
				'icon'  => 'grid',
				'title' => 'Dashboard Eksekutif & Grafik Jam Ramai',
				'desc'  => 'Pantau perbandingan performa periode, grafik tren dua garis, analisis hari & jam tersibuk outlet, metode pembayaran, serta peringkat layanan paling menguntungkan.',
			),
			array(
				'icon'  => 'truck',
				'title' => 'Antrean Kurir Antar-Jemput Laundry',
				'desc'  => 'Pesanan dengan layanan Ongkir Dekat/Jauh otomatis masuk ke layar Kurir beserta alamat pelanggan, tombol hubungi WhatsApp, dan pintasan arah Google Maps.',
			),
		),
	),
	array(
		'id'       => 'multicabang-keamanan',
		'num'      => '06',
		'accent'   => 'rose',
		'reverse'  => true,
		'badge'    => 'Bab 6 • Skala Bisnis, B2B, Migrasi & Keamanan',
		'title'    => 'Multi-Cabang, Tarif Khusus Hotel/B2B, Migrasi Excel & Keamanan 5-Lapis',
		'desc'     => 'Siap mendampingi pertumbuhan usaha Anda dari 1 ruko hingga puluhan cabang, melayani kontrak laundry hotel & villa secara elegan, serta menjaga keamanan akun bisnis dengan standar enterprise.',
		'image'    => $feat_img . 'feat-06-member-migrasi.png',
		'bullets'  => array(
			'Kelola seluruh cabang dalam satu akun Owner tanpa bercampur nomor nota & rak',
			'Tarif khusus grup Hotel/Villa/B2B otomatis aktif tanpa label markup di struk',
			'Keamanan login Google, 2FA Authenticator, hingga Passkey Biometrik',
		),
		'subitems' => array(
			array(
				'icon'  => 'layers',
				'title' => 'Multi-Cabang Terisolasi & Dashboard Gabungan',
				'desc'  => 'Setiap cabang memiliki kode nota (mis. INV-BTN & INV-KARKEL), peta rak, shift kas, jam operasional, QRIS, dan perangkat WA sendiri — namun Owner dapat memantau semuanya sekaligus.',
			),
			array(
				'icon'  => 'award',
				'title' => 'Grup Pelanggan, Tarif Hotel/B2B & Stempel',
				'desc'  => 'Atur harga khusus per layanan untuk grup Tamu Hotel, Villa, Kos, atau Member VIP tanpa menampilkan kata markup di nota, serta aktifkan program Kartu Stempel 10× cuci gratis 1 Kg.',
			),
			array(
				'icon'  => 'users',
				'title' => '4 Role Hak Akses Staf Terkendali',
				'desc'  => 'Pembagian wewenang ketat antara Owner (akses penuh), Kasir (POS, ambil, shift, pengeluaran), Operator (hanya Kanban produksi & komisi pribadi), dan Kurir (antar-jemput).',
			),
			array(
				'icon'  => 'download',
				'title' => 'Export/Import Excel & Migrasi Kasir Lama',
				'desc'  => 'Impor ribuan pelanggan, saldo deposit, dan katalog produk dari Excel/Majoo tanpa error. Dilengkapi pengingat otomatis di kasir untuk melengkapi nomor WA pelanggan lama yang belum valid.',
			),
			array(
				'icon'  => 'shield',
				'title' => 'Keamanan 5-Lapis: 2FA TOTP & Passkey',
				'desc'  => 'Lindungi akun Owner dengan Google Sign-In, verifikasi 2 langkah aplikasi Authenticator (TOTP) + kode pemulihan terenkripsi, serta login sidik jari/wajah WebAuthn Passkey anti-phishing.',
			),
			array(
				'icon'  => 'check',
				'title' => 'Jaminan Zero-Data-Loss Soft Lock',
				'desc'  => 'Apabila masa aktif langganan terlewat, data tidak pernah dihapus dan fitur pengambilan cucian di rak serta pelunasan piutang tetap terbuka agar operasional outlet tidak lumpuh.',
			),
		),
	),
);
?>

<main id="main-content" class="mwl-main mwl-fullfeat-page">

	<!-- 1. HERO -->
	<section class="mwl-docs-hero mwl-fullfeat-hero">
		<div class="mwl-container">
			<span class="mwl-docs-eyebrow"><?php esc_html_e( 'Ekosistem Lengkap • Web Cloud, Android APK & Windows Desktop', 'mw-laundry' ); ?></span>
			<h1 class="mwl-docs-title"><?php esc_html_e( 'Semua Fitur Lengkap MW Laundry POS', 'mw-laundry' ); ?></h1>
			<p class="mwl-docs-subtitle">
				<?php esc_html_e( 'Gambaran menyeluruh seluruh modul operasional MW Laundry — mulai dari kasir cepat & mode offline, pelacakan produksi WIP 5 tahap, rak fisik wajib, WhatsApp anti-blokir, portal QR pelanggan, hingga laporan laba bersih multi-cabang. 100% terbuka tanpa batasan paket.', 'mw-laundry' ); ?>
			</p>

			<div class="mwl-docs-jump-pills" role="navigation" aria-label="<?php esc_attr_e( 'Loncat ke Kategori Fitur', 'mw-laundry' ); ?>">
				<a href="#kasir-pos" class="mwl-docs-pill"><?php esc_html_e( '1. Kasir POS & Offline', 'mw-laundry' ); ?></a>
				<a href="#produksi-rak" class="mwl-docs-pill"><?php esc_html_e( '2. Produksi WIP & Rak', 'mw-laundry' ); ?></a>
				<a href="#whatsapp-otomatis" class="mwl-docs-pill"><?php esc_html_e( '3. WhatsApp Anti-Blokir', 'mw-laundry' ); ?></a>
				<a href="#portal-loyalitas" class="mwl-docs-pill"><?php esc_html_e( '4. Portal QR & QRIS', 'mw-laundry' ); ?></a>
				<a href="#keuangan-analitik" class="mwl-docs-pill"><?php esc_html_e( '5. Shift, Kurir & Laba', 'mw-laundry' ); ?></a>
				<a href="#multicabang-keamanan" class="mwl-docs-pill"><?php esc_html_e( '6. Multi-Cabang, B2B & Keamanan', 'mw-laundry' ); ?></a>
			</div>
		</div>
	</section>

	<!-- 2. QUICK CAPABILITY METRICS STRIP -->
	<section class="mwl-fullfeat-stats-sec">
		<div class="mwl-container">
			<div class="mwl-fullfeat-stats">
				<div class="mwl-fullfeat-stat">
					<strong class="mwl-num">3 Platform</strong>
					<span><?php esc_html_e( 'Android APK (Tablet & HP), Windows Desktop (.exe) & Web Cloud', 'mw-laundry' ); ?></span>
				</div>
				<div class="mwl-fullfeat-stat">
					<strong class="mwl-num">Mode Offline</strong>
					<span><?php esc_html_e( 'Tetap melayani transaksi & cari ribuan pelanggan saat WiFi putus', 'mw-laundry' ); ?></span>
				</div>
				<div class="mwl-fullfeat-stat">
					<strong class="mwl-num">5 Tahap + Rak</strong>
					<span><?php esc_html_e( 'Tracking produksi penuh, komisi operator otomatis & rak wajib', 'mw-laundry' ); ?></span>
				</div>
				<div class="mwl-fullfeat-stat">
					<strong class="mwl-num">100% Terbuka</strong>
					<span><?php esc_html_e( 'Semua fitur aktif tanpa batas kuota transaksi, staf & pelanggan', 'mw-laundry' ); ?></span>
				</div>
			</div>
		</div>
	</section>

	<!-- 3. SIX COMPREHENSIVE FEATURE CHAPTERS -->
	<?php foreach ( $chapters as $c_idx => $ch ) : ?>
		<?php
		$is_surface = ( 1 === ( $c_idx % 2 ) );
		$sec_cls    = 'mwl-section mwl-fullfeat-chapter' . ( $is_surface ? ' mwl-section-surface' : '' );
		$row_cls    = 'mwl-alt-row mwl-alt-row--' . $ch['accent'] . ( $ch['reverse'] ? ' mwl-alt-row--reverse' : '' );
		?>
		<section id="<?php echo esc_attr( $ch['id'] ); ?>" class="<?php echo esc_attr( $sec_cls ); ?>">
			<div class="mwl-container">
				<!-- Top Alternating Split Hero Row (Mobile: Image Always on Top, Copy Below) -->
				<div class="<?php echo esc_attr( $row_cls ); ?>">
					<div class="mwl-alt-media">
						<figure class="mwl-alt-figure">
							<img
								src="<?php echo esc_url( $ch['image'] ); ?>"
								alt="<?php echo esc_attr( $ch['title'] ); ?>"
								width="720"
								height="620"
								loading="<?php echo 0 === $c_idx ? 'eager' : 'lazy'; ?>"
								decoding="async"
							/>
						</figure>
					</div>

					<div class="mwl-alt-copy">
						<span class="mwl-alt-badge"><?php echo esc_html( $ch['badge'] ); ?></span>
						<h2 class="mwl-alt-title"><?php echo esc_html( $ch['title'] ); ?></h2>
						<p class="mwl-alt-desc"><?php echo esc_html( $ch['desc'] ); ?></p>

						<?php if ( ! empty( $ch['bullets'] ) ) : ?>
							<ul class="mwl-alt-bullets">
								<?php foreach ( $ch['bullets'] as $bul ) : ?>
									<li>
										<span class="mwl-alt-check" aria-hidden="true">
											<?php echo mwl_svg_icon( 'check', 'mwl-icon-xs' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										</span>
										<span><?php echo esc_html( $bul ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>
				</div>

				<!-- Complete Sub-Feature Breakdown Grid for This Chapter -->
				<div class="mwl-fullfeat-subgrid mwl-fullfeat-subgrid--<?php echo esc_attr( $ch['accent'] ); ?>">
					<?php foreach ( $ch['subitems'] as $sub ) : ?>
						<article class="mwl-card mwl-fullfeat-item">
							<div class="mwl-fullfeat-ico">
								<?php echo mwl_svg_icon( $sub['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</div>
							<div class="mwl-fullfeat-body">
								<h3><?php echo esc_html( $sub['title'] ); ?></h3>
								<p><?php echo esc_html( $sub['desc'] ); ?></p>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endforeach; ?>

	<!-- 4. BOTTOM ACTION BANNER -->
	<section class="mwl-section">
		<div class="mwl-container">
			<div class="mwl-cta-banner">
				<div class="mwl-cta-copy">
					<h2><?php esc_html_e( 'Seluruh Fitur di Atas Terbuka Penuh Mulai Rp 99.000 / Outlet', 'mw-laundry' ); ?></h2>
					<p><?php esc_html_e( 'Tidak ada fitur yang dikunci di paket mahal. Coba langsung Sandbox Demo gratis selama 14 hari atau konsultasikan migrasi outlet Anda bersama tim kami.', 'mw-laundry' ); ?></p>
				</div>
				<div class="mwl-cta-action">
					<a href="<?php echo esc_url( $demo_tab_url ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-btn mwl-btn-accent">
						<span><?php esc_html_e( 'Coba Demo Gratis Sekarang', 'mw-laundry' ); ?></span>
						<?php echo mwl_svg_icon( 'arrow-right', 'mwl-icon-sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
					<a href="<?php echo esc_url( home_url( '/#harga' ) ); ?>" class="mwl-btn mwl-btn-white-outline">
						<?php esc_html_e( 'Hitung Harga Paket Outlet', 'mw-laundry' ); ?>
					</a>
					<a href="<?php echo esc_url( $playstore_url ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-btn-playstore" data-mwl-store="playstore" aria-label="<?php esc_attr_e( 'Dapatkan MW Laundry POS di Google Play Store', 'mw-laundry' ); ?>">
						<svg class="mwl-playstore-ico" width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
							<path d="M3.609 1.814L13.792 12 3.61 22.186a1.72 1.72 0 0 1-.61-1.31V3.124c0-.517.23-.98.609-1.31z" fill="#32BBFF"/>
							<path d="M17.243 8.549L13.792 12l3.451 3.451 3.893-2.212c.83-.472.83-1.667 0-2.138l-3.893-2.552z" fill="#FFCE00"/>
							<path d="M3.609 22.186L13.792 12l3.451 3.451-11.98 6.808a1.7 1.7 0 0 1-1.654-.073z" fill="#F04E42"/>
							<path d="M17.243 8.549L5.263 1.741a1.7 1.7 0 0 0-1.654.073L13.792 12l3.451-3.451z" fill="#00E676"/>
						</svg>
						<span class="mwl-playstore-copy">
							<span class="mwl-playstore-sub"><?php esc_html_e( 'Dapatkan di', 'mw-laundry' ); ?></span>
							<span class="mwl-playstore-title">Google Play</span>
						</span>
					</a>
				</div>
			</div>
		</div>
	</section>

</main>

<?php
get_footer();
