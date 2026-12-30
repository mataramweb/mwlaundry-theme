<?php
/**
 * Template Name: Kalkulator Modal & BEP Laundry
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
			<span class="mwl-docs-eyebrow">Tool Gratis Calon Pengusaha Laundry • Simulasi Investasi</span>
			<h1 class="mwl-docs-title">Kalkulator Modal &amp; BEP Usaha Laundry</h1>
			<p class="mwl-docs-subtitle">
				Simulasikan total modal awal (mesin cuci, dryer, setrika uap, sewa ruko), proyeksi laba bulanan, dan berapa bulan bisnis laundry Anda mencapai balik modal (Break-Even Point).
			</p>
			<?php mwl_render_tool_switcher( 'kalkulator-bep-laundry' ); ?>
		</div>
	</section>

	<section class="mwl-tool-wrap">
		<div class="mwl-container" id="mwl-bep-app">
			<div class="mwl-tool-grid">
				<!-- Input Panel -->
				<div class="mwl-tool-card">
					<h2 class="mwl-tool-section-title">1. Rincian Modal Awal (Investasi)</h2>
					<div class="mwl-form-grid">
						<div class="mwl-field">
							<label for="bep-mesin">Mesin Cuci (Front Loading)</label>
							<div class="mwl-input-prefix">
								<span>Rp</span>
								<input type="text" id="bep-mesin" class="mwl-input" data-mwl-rupiah value="14000000" inputmode="numeric">
							</div>
						</div>
						<div class="mwl-field">
							<label for="bep-dryer">Mesin Pengering (Dryer Gas)</label>
							<div class="mwl-input-prefix">
								<span>Rp</span>
								<input type="text" id="bep-dryer" class="mwl-input" data-mwl-rupiah value="12000000" inputmode="numeric">
							</div>
						</div>
						<div class="mwl-field">
							<label for="bep-setrika">Setrika Uap Boiler &amp; Meja</label>
							<div class="mwl-input-prefix">
								<span>Rp</span>
								<input type="text" id="bep-setrika" class="mwl-input" data-mwl-rupiah value="4500000" inputmode="numeric">
							</div>
						</div>
						<div class="mwl-field">
							<label for="bep-sewa-awal">Sewa Ruko Tahun 1 &amp; Renovasi</label>
							<div class="mwl-input-prefix">
								<span>Rp</span>
								<input type="text" id="bep-sewa-awal" class="mwl-input" data-mwl-rupiah value="18000000" inputmode="numeric">
							</div>
						</div>
						<div class="mwl-field mwl-field--full">
							<label for="bep-lain">Timbangan, Rak, Printer Thermal &amp; Perlengkapan Awal</label>
							<div class="mwl-input-prefix">
								<span>Rp</span>
								<input type="text" id="bep-lain" class="mwl-input" data-mwl-rupiah value="4500000" inputmode="numeric">
							</div>
						</div>
					</div>

					<hr class="mwl-tool-divider">

					<h2 class="mwl-tool-section-title">2. Asumsi Operasional Bulanan</h2>
					<div class="mwl-form-grid">
						<div class="mwl-field">
							<label for="bep-kg-hari">Target Cucian per Hari (kg)</label>
							<input type="number" id="bep-kg-hari" class="mwl-input" value="65" min="1" step="5">
						</div>
						<div class="mwl-field">
							<label for="bep-hari-bulan">Hari Kerja per Bulan</label>
							<input type="number" id="bep-hari-bulan" class="mwl-input" value="28" min="1" max="31">
						</div>
						<div class="mwl-field">
							<label for="bep-harga-kg">Rata-Rata Harga Jual / kg</label>
							<div class="mwl-input-prefix">
								<span>Rp</span>
								<input type="text" id="bep-harga-kg" class="mwl-input" data-mwl-rupiah value="7000" inputmode="numeric">
							</div>
						</div>
						<div class="mwl-field">
							<label for="bep-hpp-var">Biaya Variabel / kg (Chemical + Utilitas)</label>
							<div class="mwl-input-prefix">
								<span>Rp</span>
								<input type="text" id="bep-hpp-var" class="mwl-input" data-mwl-rupiah value="2500" inputmode="numeric">
							</div>
						</div>
						<div class="mwl-field mwl-field--full">
							<label for="bep-ops-tetap">Biaya Tetap Bulanan (Gaji Operator + Internet + Kasir)</label>
							<div class="mwl-input-prefix">
								<span>Rp</span>
								<input type="text" id="bep-ops-tetap" class="mwl-input" data-mwl-rupiah value="3000000" inputmode="numeric">
							</div>
						</div>
					</div>
				</div>

				<!-- Result Panel -->
				<div class="mwl-tool-card mwl-tool-card--sticky" aria-live="polite">
					<h2 class="mwl-tool-section-title">Proyeksi Balik Modal (BEP)</h2>
					<div class="mwl-kpi-hero">
						<div class="mwl-kpi-hero-label">Estimasi Balik Modal</div>
						<div class="mwl-kpi-hero-value" id="out-bep-bulan">0 Bulan</div>
						<div class="mwl-kpi-hero-sub" id="out-bep-sub">-</div>
					</div>

					<div class="mwl-kpi-grid">
						<div class="mwl-kpi-box">
							<div class="mwl-kpi-box-label">Total Modal Awal</div>
							<div class="mwl-kpi-box-val" id="out-bep-modal">Rp 0</div>
						</div>
						<div class="mwl-kpi-box">
							<div class="mwl-kpi-box-label">Proyeksi Omzet / bln</div>
							<div class="mwl-kpi-box-val" id="out-bep-omzet">Rp 0</div>
						</div>
						<div class="mwl-kpi-box">
							<div class="mwl-kpi-box-label">Laba Bersih / bln</div>
							<div class="mwl-kpi-box-val" id="out-bep-laba">Rp 0</div>
						</div>
						<div class="mwl-kpi-box">
							<div class="mwl-kpi-box-label">Impas Minimal (BEP)</div>
							<div class="mwl-kpi-box-val" id="out-bep-impas">0 kg/bln</div>
						</div>
					</div>

					<ul class="mwl-breakdown-list">
						<li><span>Total Volume Cucian / bulan</span><strong id="out-bep-kg-bln">0 kg/bln</strong></li>
						<li><span>Estimasi ROI Tahunan</span><strong id="out-bep-roi">0%</strong></li>
					</ul>
				</div>
			</div>

			<?php
			mwl_render_tool_cta(
				'Siap Buka Outlet Laundry dengan Sistem Kasir yang Anti Bocor?',
				'Mulai dari 1 outlet hanya Rp 99.000/bulan. Kelola kasir, produksi WIP 5 tahap, rak QR, dan nota WhatsApp otomatis langsung dari HP atau Tablet Android.'
			);
			?>
		</div>
	</section>
</main>
<?php
get_footer();
