<?php
/**
 * Copywriting / Website Text Manager.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default copywriting strings grouped by section.
 *
 * @return array
 */
function mwl_default_texts() {
	return array(
		'hero' => array(
			'hero_badge'        => __( 'Kasir Laundry Multi-Cabang & Tracking WIP', 'mw-laundry' ),
			'hero_title'        => __( 'Kendalikan Nota, Rak & Laba Laundry Tanpa Takut Cucian Tertukar', 'mw-laundry' ),
			'hero_subtitle'     => 'Aplikasi kasir khusus laundry dengan alur produksi 5 tahap, wajib pilih kode rak, dan <b>notifikasi WhatsApp otomatis</b> langsung dari nomor WA kasir Anda sendiri — tanpa perlu langganan WA gateway atau nomor lain, lengkap dengan portal cek cucian tanpa login.',
			'hero_cta_primary'  => __( 'Konsultasi & Coba Demo', 'mw-laundry' ),
			'hero_cta_secondary'=> __( 'Lihat Alur Produksi', 'mw-laundry' ),
			'hero_trust_note'   => __( 'Siap di Tablet Android (APK), Browser Desktop & Printer Thermal 58mm', 'mw-laundry' ),
		),
		'features' => array(
			'compare_eyebrow'   => __( 'Mengapa Bukan Kasir Retail Biasa?', 'mw-laundry' ),
			'compare_title'     => __( 'Kasir Retail Berhenti di Struk. Laundry Baru Mulai Bekerja Setelah Nota Dicetak.', 'mw-laundry' ),
			'wip_eyebrow'       => __( 'Alur Produksi 5 Tahap', 'mw-laundry' ),
			'wip_title'         => __( 'Pantau Setiap Keranjang dari Timbang Hingga Masuk Rak', 'mw-laundry' ),
			'wip_subtitle'      => __( 'Klik tiap tahap di bawah untuk melihat bagaimana operator mencatat progres dan memicu WhatsApp ke pelanggan.', 'mw-laundry' ),
			'features_eyebrow'  => __( 'Fitur Inti Operasional', 'mw-laundry' ),
			'features_title'    => __( 'Dirancang untuk Kecepatan Kasir & Ketertiban Outlet', 'mw-laundry' ),
		),
		'pricing' => array(
			'pricing_eyebrow'   => __( 'Paket Implementasi', 'mw-laundry' ),
			'pricing_title'     => __( 'Investasi Sekali Pakai atau Langganan Cloud', 'mw-laundry' ),
			'pricing_subtitle'  => __( 'Pilih paket sesuai jumlah cabang dan kebutuhan tim Anda. Termasuk panduan setup printer thermal & WhatsApp.', 'mw-laundry' ),
			'cta_banner_title'  => __( 'Siap Rapikan Operasional Laundry Anda Minggu Ini?', 'mw-laundry' ),
			'cta_banner_desc'   => __( 'Jadwalkan demo singkat 15 menit via WhatsApp dan lihat langsung simulasi kasir, tracking rak, dan laporan laba riil.', 'mw-laundry' ),
			'cta_banner_btn'    => __( 'Chat Sekarang', 'mw-laundry' ),
		),
		'footer' => array(
			'faq_eyebrow'       => __( 'Pertanyaan Umum', 'mw-laundry' ),
			'faq_title'         => __( 'Hal yang Sering Ditanyakan Pemilik Laundry', 'mw-laundry' ),
			'footer_tagline'    => __( 'Sistem kasir laundry multi-cabang, tracking produksi WIP, dan portal cek cucian pelanggan tanpa login.', 'mw-laundry' ),
			'header_cta_label'  => __( 'Demo Gratis', 'mw-laundry' ),
		),
	);
}

/**
 * Retrieve localized/customized text with dynamic token replacement.
 *
 * @param string $key     Text key.
 * @param string $default Optional fallback.
 * @param array  $tokens  Optional token map.
 * @return string
 */
function mwl_text( $key, $default = '', $tokens = array() ) {
	$saved   = get_option( 'mwl_custom_texts', array() );
	$value   = '';

	if ( is_array( $saved ) && isset( $saved[ $key ] ) && '' !== trim( (string) $saved[ $key ] ) ) {
		$value = (string) $saved[ $key ];
	} else {
		foreach ( mwl_default_texts() as $group ) {
			if ( isset( $group[ $key ] ) ) {
				$value = $group[ $key ];
				break;
			}
		}
		if ( '' === $value ) {
			$value = $default;
		}
	}

	$base_tokens = array(
		'{site_name}' => get_bloginfo( 'name' ),
		'{year}'      => gmdate( 'Y' ),
		'{whatsapp}'  => get_theme_mod( 'mwl_whatsapp_number', '081936790008' ),
	);
	$all_tokens  = array_merge( $base_tokens, $tokens );

	return strtr( $value, $all_tokens );
}

/**
 * Register Copywriting Manager admin submenu.
 */
function mwl_register_copywriting_page() {
	add_theme_page(
		__( 'Kelola Teks Website', 'mw-laundry' ),
		__( 'Kelola Teks Website', 'mw-laundry' ),
		'manage_options',
		'mwl-copywriting',
		'mwl_render_copywriting_page'
	);
}
add_action( 'admin_menu', 'mwl_register_copywriting_page' );

/**
 * Render Copywriting Manager admin screen.
 */
function mwl_render_copywriting_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$groups = mwl_default_texts();
	$saved  = get_option( 'mwl_custom_texts', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	if ( isset( $_POST['mwl_save_texts_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mwl_save_texts_nonce'] ) ), 'mwl_save_texts' ) ) {
		if ( isset( $_POST['mwl_reset_texts'] ) ) {
			delete_option( 'mwl_custom_texts' );
			$saved = array();
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Semua teks dikembalikan ke default.', 'mw-laundry' ) . '</p></div>';
		} elseif ( isset( $_POST['mwl_texts'] ) && is_array( $_POST['mwl_texts'] ) ) {
			$clean = array();
			foreach ( $groups as $items ) {
				foreach ( array_keys( $items ) as $k ) {
					if ( isset( $_POST['mwl_texts'][ $k ] ) ) {
						$clean[ $k ] = sanitize_textarea_field( wp_unslash( $_POST['mwl_texts'][ $k ] ) );
					}
				}
			}
			update_option( 'mwl_custom_texts', $clean );
			$saved = $clean;
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Teks website berhasil disimpan.', 'mw-laundry' ) . '</p></div>';
		}
	}

	$tab_labels = array(
		'hero'     => __( 'Hero', 'mw-laundry' ),
		'features' => __( 'Fitur & WIP', 'mw-laundry' ),
		'pricing'  => __( 'Harga & CTA', 'mw-laundry' ),
		'footer'   => __( 'FAQ & Footer', 'mw-laundry' ),
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Kelola Teks Website — MW Laundry', 'mw-laundry' ); ?></h1>
		<p><?php esc_html_e( 'Ubah seluruh teks utama landing page tanpa menyentuh kode. Token dinamis yang didukung: {site_name}, {whatsapp}, {year}.', 'mw-laundry' ); ?></p>

		<form method="post">
			<?php wp_nonce_field( 'mwl_save_texts', 'mwl_save_texts_nonce' ); ?>
			<?php foreach ( $groups as $group_key => $items ) : ?>
				<h2 style="margin-top:24px;"><?php echo esc_html( $tab_labels[ $group_key ] ?? $group_key ); ?></h2>
				<table class="form-table" role="presentation">
					<?php foreach ( $items as $key => $default_val ) : ?>
						<?php $current_val = isset( $saved[ $key ] ) && '' !== $saved[ $key ] ? $saved[ $key ] : $default_val; ?>
						<tr>
							<th scope="row"><label for="mwl_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $key ); ?></label></th>
							<td>
								<textarea name="mwl_texts[<?php echo esc_attr( $key ); ?>]" id="mwl_<?php echo esc_attr( $key ); ?>" rows="2" class="large-text"><?php echo esc_textarea( $current_val ); ?></textarea>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
			<?php endforeach; ?>
			<p class="submit">
				<button type="submit" class="button button-primary"><?php esc_html_e( 'Simpan Perubahan', 'mw-laundry' ); ?></button>
				<button type="submit" name="mwl_reset_texts" value="1" class="button button-secondary" onclick="return confirm('<?php echo esc_js( __( 'Kembalikan semua teks ke default?', 'mw-laundry' ) ); ?>');"><?php esc_html_e( 'Reset Default', 'mw-laundry' ); ?></button>
			</p>
		</form>
	</div>
	<?php
}
