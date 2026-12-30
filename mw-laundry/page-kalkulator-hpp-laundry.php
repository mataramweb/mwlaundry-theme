<?php
/**
 * Template Name: Kalkulator HPP & Margin Laundry
 * Template Post Type: page
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="mwl-main mwl-docs-page">
	<section class="mwl-docs-hero">
		<div class="mwl-container">
			<span class="mwl-docs-eyebrow">Tool Gratis Pemilik Laundry • Tanpa Login</span>
			<h1 class="mwl-docs-title">Kalkulator HPP &amp; Margin Laundry</h1>
			<p class="mwl-docs-subtitle">
				Hitung Harga Pokok Produksi (HPP) per kilogram secara akurat dari biaya deterjen, parfum, listrik, gas dryer, gaji operator, hingga sewa ruko agar harga jual tidak salah hitung.
			</p>
			<?php mwl_render_tool_switcher( 'kalkulator-hpp-laundry' ); ?>
		</div>
	</section>

	<section class="mwl-tool-wrap">
		<div class="mwl-container" id="mwl-hpp-app">
			<div class="mwl-tool-grid">
				<!-- Input Panel -->
				<div class="mwl-tool-card">
					<h2 class="mwl-tool-section-title">1. Biaya Variabel per Kg</h2>
					<div class="mwl-form-grid">
						<div class="mwl-field">
							<label for="hpp-deterjen">Deterjen &amp; Chemical / kg</label>
							<div class="mwl-input-prefix">
								<span>Rp</span>
								<input type="text" id="hpp-deterjen" class="mwl-input" data-mwl-rupiah value="800" inputmode="numeric">
							</div>
						</div>
						<div class="mwl-field">
							<label for="hpp-parfum">Parfum &amp; Softener / kg</label>
							<div class="mwl-input-prefix">
								<span>Rp</span>
								<input type="text" id="hpp-parfum" class="mwl-input" data-mwl-rupiah value="500" inputmode="numeric">
							</div>
						</div>
						<div class="mwl-field">
							<label for="hpp-plastik">Plastik Packing &amp; Lakban / kg</label>
							<div class="mwl-input-prefix">
								<span>Rp</span>
								<input type="text" id="hpp-plastik" class="mwl-input" data-mwl-rupiah value="300" inputmode="numeric">
							</div>
						</div>
						<div class="mwl-field">
							<label for="hpp-utilitas">Listrik, Air &amp; Gas Dryer / kg</label>
							<div class="mwl-input-prefix">
								<span>Rp</span>
								<input type="text" id="hpp-utilitas" class="mwl-input" data-mwl-rupiah value="900" inputmode="numeric">
							</div>
						</div>
					</div>

					<hr class="mwl-tool-divider">

					<h2 class="mwl-tool-section-title">2. Biaya Tetap Bulanan &amp; Target</h2>
					<div class="mwl-form-grid">
						<div class="mwl-field">
							<label for="hpp-gaji">Total Gaji Karyawan / bulan</label>
							<div class="mwl-input-prefix">
								<span>Rp</span>
								<input type="text" id="hpp-gaji" class="mwl-input" data-mwl-rupiah value="2500000" inputmode="numeric">
							</div>
						</div>
						<div class="mwl-field">
							<label for="hpp-sewa">Sewa Ruko &amp; Operasional Tetap / bln</label>
							<div class="mwl-input-prefix">
								<span>Rp</span>
								<input type="text" id="hpp-sewa" class="mwl-input" data-mwl-rupiah value="1500000" inputmode="numeric">
							</div>
						</div>
						<div class="mwl-field">
							<label for="hpp-kg-bulan">Estimasi Volume Cucian (kg / bulan)</label>
							<input type="number" id="hpp-kg-bulan" class="mwl-input" value="2000" min="1" step="50">
							<span class="mwl-help">Contoh: 70 kg/hari &times; 28 hari = 1.960 kg/bln</span>
						</div>
						<div class="mwl-field">
							<label for="hpp-harga-jual">Harga Jual Anda Saat Ini / kg</label>
							<div class="mwl-input-prefix">
								<span>Rp</span>
								<input type="text" id="hpp-harga-jual" class="mwl-input" data-mwl-rupiah value="7000" inputmode="numeric">
							</div>
						</div>
					</div>
				</div>

				<!-- Result Panel -->
				<div class="mwl-tool-card mwl-tool-card--sticky" aria-live="polite">
					<h2 class="mwl-tool-section-title">Hasil Analisa HPP &amp; Margin</h2>
					<div class="mwl-kpi-hero">
						<div class="mwl-kpi-hero-label">Total HPP Real per Kilogram</div>
						<div class="mwl-kpi-hero-value" id="out-hpp-kg">Rp 0</div>
						<div class="mwl-kpi-hero-sub" id="out-hpp-sub">-</div>
					</div>

					<div class="mwl-kpi-grid">
						<div class="mwl-kpi-box">
							<div class="mwl-kpi-box-label">Laba Bersih / kg</div>
							<div class="mwl-kpi-box-val" id="out-margin-kg">Rp 0</div>
						</div>
						<div class="mwl-kpi-box">
							<div class="mwl-kpi-box-label">Persentase Margin</div>
							<div class="mwl-kpi-box-val" id="out-margin-pct">0%</div>
						</div>
						<div class="mwl-kpi-box">
							<div class="mwl-kpi-box-label">Proyeksi Omzet / bln</div>
							<div class="mwl-kpi-box-val" id="out-omzet-bulan">Rp 0</div>
						</div>
						<div class="mwl-kpi-box">
							<div class="mwl-kpi-box-label">Proyeksi Laba Bersih / bln</div>
							<div class="mwl-kpi-box-val" id="out-laba-bulan">Rp 0</div>
						</div>
					</div>

					<ul class="mwl-breakdown-list">
						<li><span>Total Overhead Tetap / bulan</span><strong id="out-overhead-bulan">Rp 0</strong></li>
						<li><span>Rekomendasi Harga Jual (Margin 35%)</span><strong id="out-rek-35">Rp 0 / kg</strong></li>
						<li><span>Rekomendasi Harga Jual (Margin 50%)</span><strong id="out-rek-50">Rp 0 / kg</strong></li>
					</ul>
				</div>
			</div>

			<?php
			mwl_render_tool_cta(
				'Mau Pantau Omzet, HPP, & Komisi Operator Otomatis Tiap Hari?',
				'Dengan MW Laundry POS, setiap transaksi kasir, pengeluaran operasional, hingga laporan laba rugi per outlet tercatat rapi secara real-time di HP & Web.'
			);
			?>
		</div>
	</section>
</main>
<?php
get_footer();
