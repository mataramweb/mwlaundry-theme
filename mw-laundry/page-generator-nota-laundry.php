<?php
/**
 * Template Name: Generator Nota Laundry Gratis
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
			<span class="mwl-docs-eyebrow">Tool Gratis Pemilik Laundry • Thermal 58mm/80mm &amp; A4 PDF</span>
			<h1 class="mwl-docs-title">Generator Nota Laundry Gratis</h1>
			<p class="mwl-docs-subtitle">
				Buat nota cucian rapi lengkap dengan logo outlet, rincian kiloan/satuan, status pembayaran, cetak struk PDF/Thermal, atau kirim langsung ke WhatsApp pelanggan.
			</p>
			<?php mwl_render_tool_switcher( 'generator-nota-laundry' ); ?>
		</div>
	</section>

	<section class="mwl-tool-wrap">
		<div class="mwl-container" id="mwl-nota-app">
			<div class="mwl-tool-grid">
				<!-- Input Panel -->
				<div class="mwl-tool-card">
					<h2 class="mwl-tool-section-title">1. Identitas Outlet Laundry</h2>
					<div class="mwl-form-grid">
						<div class="mwl-field mwl-field--full">
							<label for="nota-logo-file">Logo Outlet (Opsional — PNG/JPG/WebP, maks 1 MB)</label>
							<label class="mwl-dropzone" for="nota-logo-file">
								<input type="file" id="nota-logo-file" accept=".png,.jpg,.jpeg,.webp,image/png,image/jpeg,image/webp">
								<span class="mwl-dropzone-icon" aria-hidden="true">UP</span>
								<span class="mwl-dropzone-text">
									<strong>Pilih atau seret logo outlet ke sini</strong>
									<span>Diproses lokal di browser dengan proteksi 6 lapis (anti-malware).</span>
								</span>
							</label>
							<div id="nota-logo-msg" class="mwl-upload-msg" aria-live="polite"></div>
						</div>
						<div class="mwl-field">
							<label for="nota-outlet">Nama Outlet Laundry</label>
							<input type="text" id="nota-outlet" class="mwl-input" value="FreshClean Laundry Express">
						</div>
						<div class="mwl-field">
							<label for="nota-hp-outlet">WhatsApp Outlet</label>
							<input type="text" id="nota-hp-outlet" class="mwl-input" value="0819-3679-0008">
						</div>
						<div class="mwl-field mwl-field--full">
							<label for="nota-alamat">Alamat Outlet</label>
							<input type="text" id="nota-alamat" class="mwl-input" value="Jl. Pejanggik No. 45, Mataram">
						</div>
					</div>

					<hr class="mwl-tool-divider">

					<h2 class="mwl-tool-section-title">2. Data Pelanggan &amp; Order</h2>
					<div class="mwl-form-grid">
						<div class="mwl-field">
							<label for="nota-nomor">Nomor Nota</label>
							<input type="text" id="nota-nomor" class="mwl-input" value="LDR-2026-0042">
						</div>
						<div class="mwl-field">
							<label for="nota-estimasi">Estimasi Selesai</label>
							<input type="text" id="nota-estimasi" class="mwl-input" value="Besok, 17:00 WITA">
						</div>
						<div class="mwl-field">
							<label for="nota-pelanggan">Nama Pelanggan</label>
							<input type="text" id="nota-pelanggan" class="mwl-input" value="Ibu Rina Kartika">
						</div>
						<div class="mwl-field">
							<label for="nota-wa-pelanggan">No. WhatsApp Pelanggan</label>
							<input type="text" id="nota-wa-pelanggan" class="mwl-input" placeholder="0812xxxxxxxx" value="081234567890">
						</div>
					</div>

					<hr class="mwl-tool-divider">

					<div class="mwl-tool-section-title">
						<span>3. Rincian Layanan Cucian</span>
						<button type="button" id="nota-add-item" class="mwl-btn mwl-btn-primary mwl-btn-sm">+ Tambah Layanan</button>
					</div>
					<div id="nota-items" class="mwl-nota-items"></div>

					<hr class="mwl-tool-divider">

					<div class="mwl-form-grid">
						<div class="mwl-field">
							<label for="nota-diskon">Diskon / Potongan</label>
							<div class="mwl-input-prefix">
								<span>Rp</span>
								<input type="text" id="nota-diskon" class="mwl-input" data-mwl-rupiah value="0" inputmode="numeric">
							</div>
						</div>
						<div class="mwl-field">
							<label for="nota-status">Status Pembayaran</label>
							<select id="nota-status" class="mwl-select">
								<option value="LUNAS">LUNAS</option>
								<option value="BELUM BAYAR">BELUM BAYAR</option>
								<option value="DP / SEBAGIAN">DP / SEBAGIAN</option>
							</select>
						</div>
						<div class="mwl-field mwl-field--full">
							<label for="nota-catatan">Catatan / Tata Tertib Singkat</label>
							<textarea id="nota-catatan" class="mwl-textarea" rows="2">Terima kasih! Komplain maksimal 1x24 jam setelah cucian diambil.</textarea>
						</div>
					</div>
				</div>

				<!-- Live Preview Panel -->
				<div class="mwl-tool-card mwl-tool-card--sticky">
					<div class="mwl-tool-section-title">
						<span>Preview Nota</span>
						<div class="mwl-preview-tabs" role="tablist" aria-label="Format Kertas">
							<button type="button" class="mwl-preview-tab is-active" data-nota-mode="thermal">Thermal 80mm</button>
							<button type="button" class="mwl-preview-tab" data-nota-mode="a4">A4 PDF</button>
						</div>
					</div>

					<div class="mwl-receipt-stage">
						<div id="nota-preview-paper" class="mwl-receipt-paper" aria-live="polite"></div>
					</div>

					<div class="mwl-tool-actions">
						<button type="button" id="nota-print-btn" class="mwl-btn mwl-btn-primary">Cetak / Simpan PDF</button>
						<button type="button" id="nota-wa-btn" class="mwl-btn mwl-btn-accent">Kirim Nota ke WhatsApp</button>
					</div>
				</div>
			</div>

			<?php
			mwl_render_tool_cta(
				'Capek Ketik Nota & Kirim WhatsApp Satu per Satu?',
				'Pakai MW Laundry POS: sekali input order, struk thermal 58mm otomatis tercetak, kode rak QR tercatat, dan 5 notifikasi WhatsApp terkirim otomatis saat cucian selesai.'
			);
			?>
		</div>
	</section>
</main>
<?php
get_footer();
