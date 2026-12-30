<?php
/**
 * Tracking & Header/Footer Script Manager (Google Ads, Meta Pixel & Custom Scripts).
 *
 * Adds Appearance -> Tracking & Script in WP Admin and outputs clean,
 * non-blocking tracking snippets on the public front-end only.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'MWL_Tracking_Options' ) ) {

	class MWL_Tracking_Options {
		const OPTION_KEY  = 'mwl_tracking_options_v1';
		const OPTION_GRP  = 'mwl_tracking_group';
		const PAGE_SLUG   = 'mwl-tracking-options';

		public static function init() {
			add_action( 'admin_menu', array( __CLASS__, 'register_admin_page' ) );
			add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
			add_action( 'wp_head', array( __CLASS__, 'render_head_scripts' ), 99 );
			add_action( 'wp_footer', array( __CLASS__, 'render_footer_scripts' ), 99 );
		}

		public static function defaults() {
			return array(
				'google_ads_id'          => '',
				'google_ads_conv_label'  => '',
				'ga4_measurement_id'     => '',
				'meta_pixel_id'          => '',
				'track_cta_conversions'  => 1,
				'header_scripts'         => '',
				'footer_scripts'         => '',
			);
		}

		public static function get_options() {
			$saved = get_option( self::OPTION_KEY, array() );
			if ( ! is_array( $saved ) ) {
				$saved = array();
			}
			return wp_parse_args( $saved, self::defaults() );
		}

		public static function register_admin_page() {
			add_theme_page(
				__( 'Tracking Iklan & Header/Footer', 'mw-laundry' ),
				__( 'Tracking & Script', 'mw-laundry' ),
				'manage_options',
				self::PAGE_SLUG,
				array( __CLASS__, 'render_admin_page' )
			);
		}

		public static function register_settings() {
			register_setting(
				self::OPTION_GRP,
				self::OPTION_KEY,
				array(
					'type'              => 'array',
					'sanitize_callback' => array( __CLASS__, 'sanitize_options' ),
					'default'           => self::defaults(),
				)
			);
		}

		public static function sanitize_options( $raw ) {
			$raw = is_array( $raw ) ? $raw : array();
			$clean = self::defaults();

			$ads_id = strtoupper( trim( sanitize_text_field( $raw['google_ads_id'] ?? '' ) ) );
			$clean['google_ads_id'] = preg_replace( '/[^A-Z0-9\-]/', '', $ads_id );

			$conv_lbl = trim( sanitize_text_field( $raw['google_ads_conv_label'] ?? '' ) );
			$clean['google_ads_conv_label'] = preg_replace( '/[^A-Za-z0-9_\-]/', '', $conv_lbl );

			$ga4_id = strtoupper( trim( sanitize_text_field( $raw['ga4_measurement_id'] ?? '' ) ) );
			$clean['ga4_measurement_id'] = preg_replace( '/[^A-Z0-9\-]/', '', $ga4_id );

			$pixel_id = trim( sanitize_text_field( $raw['meta_pixel_id'] ?? '' ) );
			$clean['meta_pixel_id'] = preg_replace( '/[^0-9]/', '', $pixel_id );

			$clean['track_cta_conversions'] = ! empty( $raw['track_cta_conversions'] ) ? 1 : 0;

			$head_raw = isset( $raw['header_scripts'] ) ? (string) $raw['header_scripts'] : '';
			$foot_raw = isset( $raw['footer_scripts'] ) ? (string) $raw['footer_scripts'] : '';

			if ( current_user_can( 'unfiltered_html' ) ) {
				$clean['header_scripts'] = trim( $head_raw );
				$clean['footer_scripts'] = trim( $foot_raw );
			} else {
				$clean['header_scripts'] = trim( wp_kses_post( $head_raw ) );
				$clean['footer_scripts'] = trim( wp_kses_post( $foot_raw ) );
			}

			return $clean;
		}

		private static function should_output_tracking() {
			if ( is_admin() ) {
				return false;
			}
			// Do not pollute ad analytics while editing/previewing in Elementor or Customizer.
			if ( is_customize_preview() || isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				return false;
			}
			return true;
		}

		public static function render_head_scripts() {
			if ( ! self::should_output_tracking() ) {
				return;
			}

			$opts      = self::get_options();
			$ads_id    = $opts['google_ads_id'];
			$ga4_id    = $opts['ga4_measurement_id'];
			$pixel_id  = $opts['meta_pixel_id'];
			$primary_g = '' !== $ads_id ? $ads_id : $ga4_id;

			if ( '' !== $primary_g ) :
				?>
<!-- MW Laundry Google Tag (Google Ads / GA4) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $primary_g ); ?>"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
				<?php if ( '' !== $ads_id ) : ?>
gtag('config', '<?php echo esc_js( $ads_id ); ?>');
				<?php endif; ?>
				<?php if ( '' !== $ga4_id && $ga4_id !== $ads_id ) : ?>
gtag('config', '<?php echo esc_js( $ga4_id ); ?>');
				<?php endif; ?>
</script>
				<?php
			endif;

			if ( '' !== $pixel_id ) :
				?>
<!-- MW Laundry Meta (Facebook) Pixel -->
<script>
!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
document,'script','https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '<?php echo esc_js( $pixel_id ); ?>');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=<?php echo esc_attr( $pixel_id ); ?>&amp;ev=PageView&amp;noscript=1" alt="" /></noscript>
				<?php
			endif;

			if ( '' !== $opts['header_scripts'] ) {
				echo "\n<!-- MW Laundry Custom Header Scripts -->\n" . $opts['header_scripts'] . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
		}

		public static function render_footer_scripts() {
			if ( ! self::should_output_tracking() ) {
				return;
			}

			$opts       = self::get_options();
			$ads_id     = $opts['google_ads_id'];
			$conv_label = $opts['google_ads_conv_label'];
			$pixel_id   = $opts['meta_pixel_id'];
			$track_cta  = ! empty( $opts['track_cta_conversions'] );

			if ( $track_cta && ( '' !== $pixel_id || ( '' !== $ads_id && '' !== $conv_label ) ) ) :
				?>
<!-- MW Laundry CTA Conversion Tracking (WhatsApp / Demo / Play Store) -->
<script>
(function(){
  document.addEventListener('click', function(e){
    var a = e.target && e.target.closest ? e.target.closest('a') : null;
    if (!a) return;
    var href = (a.getAttribute('href') || '').toLowerCase();
    var isWa = href.indexOf('wa.me/') !== -1 || href.indexOf('api.whatsapp.com') !== -1;
    var isDemo = href.indexOf('app.mwlaundry.id') !== -1;
    var isStore = href.indexOf('play.google.com') !== -1 || a.getAttribute('data-mwl-store');
    if (!isWa && !isDemo && !isStore) return;
    var eventLabel = isWa ? 'whatsapp' : (isDemo ? 'demo_app' : 'app_store');
    if (typeof window.fbq === 'function') {
      window.fbq('track', 'Lead', { content_name: eventLabel });
    }
    if (typeof window.gtag === 'function') {
      <?php if ( '' !== $ads_id && '' !== $conv_label ) : ?>
      window.gtag('event', 'conversion', { send_to: '<?php echo esc_js( $ads_id . '/' . $conv_label ); ?>' });
      <?php else : ?>
      window.gtag('event', 'generate_lead', { event_category: 'cta', event_label: eventLabel });
      <?php endif; ?>
    }
  }, { passive: true });
})();
</script>
				<?php
			endif;

			if ( '' !== $opts['footer_scripts'] ) {
				echo "\n<!-- MW Laundry Custom Footer Scripts -->\n" . $opts['footer_scripts'] . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
		}

		public static function render_admin_page() {
			if ( ! current_user_can( 'manage_options' ) ) {
				return;
			}
			$opts = self::get_options();
			$key  = self::OPTION_KEY;
			?>
			<div class="wrap">
				<h1><?php esc_html_e( 'Tracking Iklan & Insert Header / Footer', 'mw-laundry' ); ?></h1>
				<p><?php esc_html_e( 'Kelola kode pelacakan Google Ads, Meta (Facebook) Pixel, serta script Header & Footer langsung dari tema tanpa plugin tambahan. Script tidak dijalankan di WP Admin maupun Editor Elementor.', 'mw-laundry' ); ?></p>

				<?php settings_errors(); ?>

				<form method="post" action="options.php" style="max-width:860px;">
					<?php settings_fields( self::OPTION_GRP ); ?>

					<div style="background:#fff;border:1px solid #dcdcde;border-radius:10px;padding:20px 24px;margin-top:16px;">
						<h2 style="margin-top:0;"><?php esc_html_e( '1. Google Ads & Google Analytics 4', 'mw-laundry' ); ?></h2>
						<table class="form-table" role="presentation">
							<tr>
								<th scope="row"><label for="mwl_google_ads_id"><?php esc_html_e( 'Google Ads ID', 'mw-laundry' ); ?></label></th>
								<td>
									<input id="mwl_google_ads_id" type="text" name="<?php echo esc_attr( $key ); ?>[google_ads_id]" value="<?php echo esc_attr( $opts['google_ads_id'] ); ?>" class="regular-text" placeholder="AW-123456789" />
									<p class="description"><?php esc_html_e( 'Contoh: AW-123456789 (kosongkan jika belum memakai Google Ads).', 'mw-laundry' ); ?></p>
								</td>
							</tr>
							<tr>
								<th scope="row"><label for="mwl_google_ads_conv_label"><?php esc_html_e( 'Conversion Label (Opsional)', 'mw-laundry' ); ?></label></th>
								<td>
									<input id="mwl_google_ads_conv_label" type="text" name="<?php echo esc_attr( $key ); ?>[google_ads_conv_label]" value="<?php echo esc_attr( $opts['google_ads_conv_label'] ); ?>" class="regular-text" placeholder="AbC-dEfGhIjK12345" />
									<p class="description"><?php esc_html_e( 'Jika diisi, klik tombol WhatsApp / Demo Gratis / Play Store otomatis mengirim event konversi ke Google Ads.', 'mw-laundry' ); ?></p>
								</td>
							</tr>
							<tr>
								<th scope="row"><label for="mwl_ga4_id"><?php esc_html_e( 'Google Analytics 4 ID (Opsional)', 'mw-laundry' ); ?></label></th>
								<td>
									<input id="mwl_ga4_id" type="text" name="<?php echo esc_attr( $key ); ?>[ga4_measurement_id]" value="<?php echo esc_attr( $opts['ga4_measurement_id'] ); ?>" class="regular-text" placeholder="G-XXXXXXXXXX" />
								</td>
							</tr>
						</table>
					</div>

					<div style="background:#fff;border:1px solid #dcdcde;border-radius:10px;padding:20px 24px;margin-top:16px;">
						<h2 style="margin-top:0;"><?php esc_html_e( '2. Meta (Facebook) Pixel', 'mw-laundry' ); ?></h2>
						<table class="form-table" role="presentation">
							<tr>
								<th scope="row"><label for="mwl_meta_pixel_id"><?php esc_html_e( 'Meta Pixel ID', 'mw-laundry' ); ?></label></th>
								<td>
									<input id="mwl_meta_pixel_id" type="text" name="<?php echo esc_attr( $key ); ?>[meta_pixel_id]" value="<?php echo esc_attr( $opts['meta_pixel_id'] ); ?>" class="regular-text" placeholder="123456789012345" />
									<p class="description"><?php esc_html_e( 'Masukkan angka Pixel ID dari Meta Events Manager (otomatis melacak PageView).', 'mw-laundry' ); ?></p>
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Lacak Konversi Klik CTA', 'mw-laundry' ); ?></th>
								<td>
									<label>
										<input type="checkbox" name="<?php echo esc_attr( $key ); ?>[track_cta_conversions]" value="1" <?php checked( 1, (int) $opts['track_cta_conversions'] ); ?> />
										<?php esc_html_e( 'Otomatis kirim event Lead (Meta Pixel) & konversi (Google Ads) saat pengunjung klik tombol WhatsApp, Demo Gratis, atau Google Play.', 'mw-laundry' ); ?>
									</label>
								</td>
							</tr>
						</table>
					</div>

					<div style="background:#fff;border:1px solid #dcdcde;border-radius:10px;padding:20px 24px;margin-top:16px;">
						<h2 style="margin-top:0;"><?php esc_html_e( '3. Insert Header & Footer Scripts', 'mw-laundry' ); ?></h2>
						<table class="form-table" role="presentation">
							<tr>
								<th scope="row"><label for="mwl_header_scripts"><?php esc_html_e( 'Scripts in Header (<head>)', 'mw-laundry' ); ?></label></th>
								<td>
									<textarea id="mwl_header_scripts" name="<?php echo esc_attr( $key ); ?>[header_scripts]" rows="6" class="large-text code" placeholder="<!-- Contoh: meta verifikasi domain Facebook/Google, TikTok Pixel, GTM -->"><?php echo esc_textarea( $opts['header_scripts'] ); ?></textarea>
									<p class="description"><?php esc_html_e( 'Disisipkan tepat sebelum tag </head> melalui wp_head.', 'mw-laundry' ); ?></p>
								</td>
							</tr>
							<tr>
								<th scope="row"><label for="mwl_footer_scripts"><?php esc_html_e( 'Scripts in Footer (</body>)', 'mw-laundry' ); ?></label></th>
								<td>
									<textarea id="mwl_footer_scripts" name="<?php echo esc_attr( $key ); ?>[footer_scripts]" rows="6" class="large-text code" placeholder="<!-- Contoh: script chat widget atau pelacakan tambahan -->"><?php echo esc_textarea( $opts['footer_scripts'] ); ?></textarea>
									<p class="description"><?php esc_html_e( 'Disisipkan tepat sebelum tag </body> melalui wp_footer.', 'mw-laundry' ); ?></p>
								</td>
							</tr>
						</table>
					</div>

					<?php submit_button( __( 'Simpan Pengaturan Tracking & Script', 'mw-laundry' ) ); ?>
				</form>
			</div>
			<?php
		}
	}

	MWL_Tracking_Options::init();
}
