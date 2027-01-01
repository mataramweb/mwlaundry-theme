<?php
/**
 * Native Landing Page Content for MW Laundry POS.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

$hero_custom   = get_theme_mod( 'mwl_hero_image', '' );
$hero_img      = '' !== $hero_custom ? $hero_custom : MWL_URI . '/assets/images/hero-pos.jpg';
$demo_url      = get_theme_mod( 'mwl_demo_url', 'https://app.mwlaundry.id' );
$playstore_url = 'https://play.google.com/store/apps/details?id=id.mwlaundry.pos&hl=id&gl=ID';
?>
<main id="main-content" class="mwl-main">

	<!-- 1. HERO SPLIT-SCREEN (No reveal animation above the fold for fast LCP) -->
	<section class="mwl-hero">
		<div class="mwl-container mwl-hero-grid">
			<div class="mwl-hero-content">
				<span class="mwl-badge mwl-badge-aqua">
					<?php echo mwl_svg_icon( 'layers', 'mwl-icon-sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo esc_html( mwl_text( 'hero_badge' ) ); ?></span>
				</span>

				<h1 class="mwl-hero-title"><?php echo esc_html( mwl_text( 'hero_title' ) ); ?></h1>

				<p class="mwl-hero-subtitle"><?php echo esc_html( mwl_text( 'hero_subtitle' ) ); ?></p>

				<div class="mwl-hero-actions">
					<a href="<?php echo esc_url( $playstore_url ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-btn-playstore" data-mwl-store="playstore" aria-label="<?php esc_attr_e( 'Dapatkan MW Laundry POS di Google Play Store', 'mw-laundry' ); ?>">
						<svg class="mwl-playstore-ico" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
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
					<a href="<?php echo esc_url( mwl_whatsapp_url( '', 'Halo, saya ingin konsultasi dan coba demo MW Laundry POS.' ) ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-btn mwl-btn-primary">
						<span><?php echo esc_html( mwl_text( 'hero_cta_primary' ) ); ?></span>
						<?php echo mwl_svg_icon( 'arrow-right', 'mwl-icon-sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
					<a href="#alur-wip" class="mwl-btn mwl-btn-outline">
						<span><?php echo esc_html( mwl_text( 'hero_cta_secondary' ) ); ?></span>
					</a>
				</div>

				<p class="mwl-hero-trust">
					<?php echo mwl_svg_icon( 'check', 'mwl-icon-sm mwl-text-success' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo esc_html( mwl_text( 'hero_trust_note' ) ); ?></span>
				</p>
			</div>

			<div class="mwl-hero-visual">
				<?php mwl_render_thermal_printer_hero_html(); ?>
			</div>
		</div>

		<!-- Trust Strip -->
		<div class="mwl-container">
			<div class="mwl-trust-bar">
				<div class="mwl-trust-item">
					<?php echo mwl_svg_icon( 'smartphone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php esc_html_e( 'Aplikasi Android APK & Web', 'mw-laundry' ); ?></span>
				</div>
				<div class="mwl-trust-item">
					<?php echo mwl_svg_icon( 'printer' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php esc_html_e( 'Cetak Struk Thermal 58mm', 'mw-laundry' ); ?></span>
				</div>
				<div class="mwl-trust-item">
					<?php echo mwl_svg_icon( 'qr-code' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php esc_html_e( 'Cek Cucian QR Tanpa Login', 'mw-laundry' ); ?></span>
				</div>
				<div class="mwl-trust-item">
					<?php echo mwl_svg_icon( 'message' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php esc_html_e( 'WhatsApp Nota & Pengingat H+3/H+7', 'mw-laundry' ); ?></span>
				</div>
			</div>
		</div>
	</section>

	<!-- 2. PROBLEM VS SOLUTION -->
	<section class="mwl-section mwl-section-surface">
		<div class="mwl-container">
			<div class="mwl-section-head mwl-reveal">
				<span class="mwl-eyebrow"><?php echo esc_html( mwl_text( 'compare_eyebrow' ) ); ?></span>
				<h2 class="mwl-section-title"><?php echo esc_html( mwl_text( 'compare_title' ) ); ?></h2>
			</div>

			<div class="mwl-compare-grid">
				<div class="mwl-card mwl-compare-card mwl-compare-old mwl-reveal">
					<h3><?php esc_html_e( 'Kasir Retail Biasa', 'mw-laundry' ); ?></h3>
					<ul class="mwl-list">
						<li><?php esc_html_e( 'Transaksi selesai saat bayar, tanpa tahu baju sedang dicuci atau disetrika.', 'mw-laundry' ); ?></li>
						<li><?php esc_html_e( 'Tidak ada kode rak wajib; kasir bingung mencari bungkusan saat pelanggan datang.', 'mw-laundry' ); ?></li>
						<li><?php esc_html_e( 'Komisi cuci/setrika operator dihitung manual di buku atau Excel.', 'mw-laundry' ); ?></li>
						<li><?php esc_html_e( 'Cucian menumpuk berhari-hari di rak tanpa pengingat otomatis ke pelanggan.', 'mw-laundry' ); ?></li>
					</ul>
				</div>

				<div class="mwl-card mwl-compare-card mwl-compare-new mwl-reveal">
					<div class="mwl-compare-head">
						<h3><?php esc_html_e( 'MW Laundry POS', 'mw-laundry' ); ?></h3>
						<span class="mwl-badge mwl-badge-primary"><?php esc_html_e( 'Khusus Laundry', 'mw-laundry' ); ?></span>
					</div>
					<ul class="mwl-list mwl-list-check">
						<li><?php echo mwl_svg_icon( 'check', 'mwl-icon-sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Tracking WIP 5 tahap lengkap dari Diterima, Cuci, Setrika, hingga Siap Ambil.', 'mw-laundry' ); ?></span></li>
						<li><?php echo mwl_svg_icon( 'check', 'mwl-icon-sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Wajib pilih kode rak (mis. RAK B-04) sebelum status berubah menjadi Siap Ambil.', 'mw-laundry' ); ?></span></li>
						<li><?php echo mwl_svg_icon( 'check', 'mwl-icon-sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Komisi operator per Kg/Pcs tercatat otomatis saat scan QR keranjang.', 'mw-laundry' ); ?></span></li>
						<li><?php echo mwl_svg_icon( 'check', 'mwl-icon-sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Pengingat WhatsApp otomatis saat selesai serta H+3 dan H+7 jika belum diambil.', 'mw-laundry' ); ?></span></li>
					</ul>
				</div>
			</div>
		</div>
	</section>

	<!-- 3. INTERACTIVE 5-STAGE WIP SIMULATOR -->
	<section id="alur-wip" class="mwl-section">
		<div class="mwl-container">
			<div class="mwl-section-head mwl-reveal">
				<span class="mwl-eyebrow"><?php echo esc_html( mwl_text( 'wip_eyebrow' ) ); ?></span>
				<h2 class="mwl-section-title"><?php echo esc_html( mwl_text( 'wip_title' ) ); ?></h2>
				<p class="mwl-section-subtitle"><?php echo esc_html( mwl_text( 'wip_subtitle' ) ); ?></p>
			</div>

			<?php
			$mwl_wip_imgs = array(
				MWL_URI . '/assets/images/wip/wip-01-diterima.webp',
				MWL_URI . '/assets/images/wip/wip-02-cuci.webp',
				MWL_URI . '/assets/images/wip/wip-03-setrika.webp',
				MWL_URI . '/assets/images/wip/wip-04-rak.webp',
				MWL_URI . '/assets/images/wip/wip-05-diambil.webp',
			);
			?>
			<div class="mwl-card mwl-wip-box mwl-reveal" data-mwl-wip data-wip-images="<?php echo esc_attr( wp_json_encode( $mwl_wip_imgs ) ); ?>">
				<div class="mwl-wip-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Tahapan Produksi Laundry', 'mw-laundry' ); ?>">
					<button type="button" class="mwl-wip-tab is-active" role="tab" aria-selected="true" data-stage="0">
						<span class="mwl-num">01</span> <?php esc_html_e( 'Diterima', 'mw-laundry' ); ?>
					</button>
					<button type="button" class="mwl-wip-tab" role="tab" aria-selected="false" data-stage="1">
						<span class="mwl-num">02</span> <?php esc_html_e( 'Cuci & Kering', 'mw-laundry' ); ?>
					</button>
					<button type="button" class="mwl-wip-tab" role="tab" aria-selected="false" data-stage="2">
						<span class="mwl-num">03</span> <?php esc_html_e( 'Setrika', 'mw-laundry' ); ?>
					</button>
					<button type="button" class="mwl-wip-tab" role="tab" aria-selected="false" data-stage="3">
						<span class="mwl-num">04</span> <?php esc_html_e( 'Masuk Rak', 'mw-laundry' ); ?>
					</button>
					<button type="button" class="mwl-wip-tab" role="tab" aria-selected="false" data-stage="4">
						<span class="mwl-num">05</span> <?php esc_html_e( 'Diambil', 'mw-laundry' ); ?>
					</button>
				</div>

				<div class="mwl-wip-panel">
					<div class="mwl-wip-info">
						<span class="mwl-badge mwl-badge-aqua" data-wip-badge><?php esc_html_e( 'Tahap 1 • Kasir Outlet', 'mw-laundry' ); ?></span>
						<h3 data-wip-heading><?php esc_html_e( 'Timbang, Foto Kondisi Awal & Cetak Nota QR', 'mw-laundry' ); ?></h3>
						<p data-wip-desc><?php esc_html_e( 'Kasir memilih layanan kiloan/satuan dengan numpad desimal, memilih parfum, mencatat jumlah potong, dan mencetak struk thermal 58mm beserta link tracking WhatsApp.', 'mw-laundry' ); ?></p>

						<div class="mwl-wip-ticket">
							<div class="mwl-wip-ticket-row">
								<span><?php esc_html_e( 'No. Nota', 'mw-laundry' ); ?></span>
								<strong class="mwl-num">INV-BTN-2612-0148</strong>
							</div>
							<div class="mwl-wip-ticket-row">
								<span><?php esc_html_e( 'Status', 'mw-laundry' ); ?></span>
								<strong data-wip-status><?php esc_html_e( 'Diterima (Antrian)', 'mw-laundry' ); ?></strong>
							</div>
							<div class="mwl-wip-ticket-row">
								<span><?php esc_html_e( 'Lokasi / Aksi', 'mw-laundry' ); ?></span>
								<strong class="mwl-num" data-wip-rack><?php esc_html_e( 'Keranjang #14', 'mw-laundry' ); ?></strong>
							</div>
						</div>
					</div>
					<div class="mwl-wip-preview">
						<figure class="mwl-wip-media">
							<img
								data-wip-img
								src="<?php echo esc_url( $mwl_wip_imgs[0] ); ?>"
								alt="<?php esc_attr_e( 'Tahap 1 — Kasir Menerima Laundry Pelanggan', 'mw-laundry' ); ?>"
								width="800"
								height="600"
								loading="lazy"
								decoding="async"
							/>
						</figure>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 4. CORE FEATURES (ALTERNATING PNG VISUALS + LINK TO FULL FEATURES PAGE) -->
	<section id="fitur" class="mwl-section mwl-section-surface">
		<div class="mwl-container">
			<div class="mwl-section-head mwl-section-head--center mwl-reveal">
				<span class="mwl-eyebrow"><?php echo esc_html( mwl_text( 'features_eyebrow' ) ); ?></span>
				<h2 class="mwl-section-title"><?php echo esc_html( mwl_text( 'features_title' ) ); ?></h2>
				<p class="mwl-section-subtitle"><?php esc_html_e( 'Setiap modul dibangun spesifik menjawab masalah nyata operasional laundry harian — dari timbangan kasir, rak penyimpanan wajib, hingga laporan laba bersih riil.', 'mw-laundry' ); ?></p>
			</div>

			<?php
			mwl_render_alternating_core_features_html(
				mwl_get_default_core_features(),
				array(
					'show_more_btn' => 'yes',
					'reveal_class'  => 'mwl-reveal',
				)
			);
			?>
		</div>
	</section>

	<!-- 5. PRICING CALCULATOR (Synced with app.mwlaundry.id) -->
	<?php
	if ( function_exists( 'mwl_render_pricing_calculator_html' ) ) {
		mwl_render_pricing_calculator_html();
	}
	?>

	<!-- 6. FAQ -->
	<section id="faq" class="mwl-section mwl-section-surface">
		<div class="mwl-container mwl-container-narrow">
			<div class="mwl-section-head mwl-reveal">
				<span class="mwl-eyebrow"><?php echo esc_html( mwl_text( 'faq_eyebrow' ) ); ?></span>
				<h2 class="mwl-section-title"><?php echo esc_html( mwl_text( 'faq_title' ) ); ?></h2>
			</div>

			<div class="mwl-faq-list">
				<details class="mwl-card mwl-faq-item mwl-reveal" open>
					<summary><?php esc_html_e( 'Apakah bisa berjalan di tablet Android spesifikasi standar & printer Bluetooth 58mm?', 'mw-laundry' ); ?></summary>
					<p><?php esc_html_e( 'Ya. Aplikasi dirancang ringan untuk tablet Android RAM 2GB/3GB dengan cache katalog lokal dan dukungan cetak struk thermal Bluetooth 58mm maupun 80mm.', 'mw-laundry' ); ?></p>
				</details>
				<details class="mwl-card mwl-faq-item mwl-reveal">
					<summary><?php esc_html_e( 'Bagaimana cara kerja pengingat WhatsApp agar nomor outlet tidak mudah terblokir?', 'mw-laundry' ); ?></summary>
					<p><?php esc_html_e( 'Pengiriman pesan berjalan lewat antrean latar belakang dengan jeda acak 8–20 detik antar pesan, variasi sapaan, serta pembatasan jam kirim pengingat H+3/H+7 hanya pada pukul 08:30–20:00.', 'mw-laundry' ); ?></p>
				</details>
				<details class="mwl-card mwl-faq-item mwl-reveal">
					<summary><?php esc_html_e( 'Apakah pelanggan harus instal aplikasi atau membuat akun untuk cek cucian?', 'mw-laundry' ); ?></summary>
					<p><?php esc_html_e( 'Tidak perlu. Pelanggan cukup klik tautan nota yang dikirim ke WhatsApp atau scan QR di struk kertas untuk langsung melihat progres, kode rak, dan QRIS pembayaran.', 'mw-laundry' ); ?></p>
				</details>
				<details class="mwl-card mwl-faq-item mwl-reveal">
					<summary><?php esc_html_e( 'Apakah halaman website ini bisa diedit lagi dengan Elementor Free?', 'mw-laundry' ); ?></summary>
					<p><?php esc_html_e( 'Bisa. Tema MW Laundry kompatibel penuh dengan Elementor Free (termasuk template Fullwidth dan Canvas) sekaligus tetap berjalan cepat 100% native tanpa plugin tambahan.', 'mw-laundry' ); ?></p>
				</details>
			</div>
		</div>
	</section>

	<!-- 7. FINAL CTA BANNER -->
	<section class="mwl-section">
		<div class="mwl-container">
			<div class="mwl-cta-banner mwl-reveal">
				<div class="mwl-cta-copy">
					<h2><?php echo esc_html( mwl_text( 'cta_banner_title' ) ); ?></h2>
					<p><?php echo esc_html( mwl_text( 'cta_banner_desc' ) ); ?></p>
				</div>
				<div class="mwl-cta-action">
					<a href="<?php echo esc_url( mwl_whatsapp_url( '', 'Halo, saya siap jadwalkan demo MW Laundry POS.' ) ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-btn mwl-btn-accent">
						<?php echo mwl_svg_icon( 'message', 'mwl-icon-sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( mwl_text( 'cta_banner_btn' ) ); ?></span>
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
					<?php if ( '' !== $demo_url ) : ?>
						<a href="<?php echo esc_url( $demo_url ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-btn mwl-btn-white-outline">
							<?php esc_html_e( 'Buka Portal Demo', 'mw-laundry' ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

</main>
