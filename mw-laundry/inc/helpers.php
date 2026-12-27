<?php
/**
 * Theme Helper Functions.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

/**
 * Normalize Indonesian phone number to 628xxx format.
 *
 * @param string $phone Raw phone number.
 * @return string
 */
function mwl_normalize_whatsapp( $phone ) {
	$digits = preg_replace( '/\D+/', '', (string) $phone );
	if ( '' === $digits ) {
		return '';
	}
	if ( str_starts_with( $digits, '0' ) ) {
		return '62' . substr( $digits, 1 );
	}
	if ( str_starts_with( $digits, '8' ) ) {
		return '62' . $digits;
	}
	return $digits;
}

/**
 * Build WhatsApp click-to-chat URL.
 *
 * @param string $phone   Phone number.
 * @param string $message Pre-filled message.
 * @return string
 */
function mwl_whatsapp_url( $phone = '', $message = '' ) {
	$raw_phone = '' !== $phone ? $phone : get_theme_mod( 'mwl_whatsapp_number', '081936790008' );
	$wa        = mwl_normalize_whatsapp( $raw_phone );
	if ( '' === $wa ) {
		return '#';
	}
	$url = 'https://wa.me/' . $wa;
	if ( '' !== $message ) {
		$url .= '?text=' . rawurlencode( $message );
	}
	return $url;
}

/**
 * Calculate relative luminance (0.0 - 1.0) of a hex color.
 *
 * @param string $hex Hex color.
 * @return float
 */
function mwl_relative_luminance( $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( 6 !== strlen( $hex ) ) {
		return 0.0;
	}
	$channels = array(
		hexdec( substr( $hex, 0, 2 ) ) / 255,
		hexdec( substr( $hex, 2, 2 ) ) / 255,
		hexdec( substr( $hex, 4, 2 ) ) / 255,
	);
	foreach ( $channels as &$c ) {
		$c = ( $c <= 0.03928 ) ? ( $c / 12.92 ) : pow( ( $c + 0.055 ) / 1.055, 2.4 );
	}
	return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
}

/**
 * Render inline Lucide-style SVG icon safely (zero icon fonts, zero emoji).
 *
 * @param string $name  Icon name.
 * @param string $class Extra CSS class.
 * @return string
 */
function mwl_svg_icon( $name, $class = 'mwl-icon' ) {
	$cls   = esc_attr( $class );
	$paths = array(
		'check'      => '<polyline points="20 6 9 17 4 12"/>',
		'arrow-right'=> '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
		'smartphone' => '<rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/>',
		'printer'    => '<polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>',
		'qr-code'    => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3z"/><path d="M18 18h3v3h-3z"/><path d="M14 20h2"/><path d="M20 14v2"/>',
		'layers'     => '<polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>',
		'message'    => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
		'shield'     => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
		'trending'   => '<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>',
		'clock'      => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
		'menu'       => '<line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/>',
		'close'      => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
		'chevron'    => '<polyline points="6 9 12 15 18 9"/>',
		'archive'    => '<polyline points="21 8 21 21 3 21 3 8"/><rect x="1" y="3" width="22" height="5"/><line x1="10" y1="12" x2="14" y2="12"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg class="%s" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%s</svg>',
		$cls,
		$paths[ $name ]
	);
}

/**
 * Render the interactive Gaya A 58mm Bluetooth Thermal POS Printer Hero Visual
 * (Unlimited downward rolling laundry receipts with official MW Laundry POS logo + Web Audio cash-register thermal sound).
 *
 * @param array $args Optional settings.
 */
function mwl_render_thermal_printer_hero_html( $args = array() ) {
	$default_sound = ! isset( $args['enable_sound'] ) || 'no' !== $args['enable_sound'];
	$audio_url     = MWL_URI . '/assets/audio/thermal-printer.mp3';
	?>
	<div
		class="mwl-tp-wrap"
		data-mwl-thermal-printer
		data-sound-ready="<?php echo $default_sound ? '1' : '0'; ?>"
		data-audio-src="<?php echo esc_url( $audio_url ); ?>"
	>
		<!-- Top Floating Audio & Counter Pill Bar -->
		<div class="mwl-tp-toolbar">
			<button
				type="button"
				class="mwl-tp-sound-btn"
				data-tp-sound-btn
				aria-pressed="false"
				aria-label="<?php esc_attr_e( 'Hidupkan atau matikan suara printer kasir', 'mw-laundry' ); ?>"
			>
				<svg class="mwl-tp-ico-muted" data-tp-ico-muted width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
					<line x1="23" y1="9" x2="17" y2="15"></line>
					<line x1="17" y1="9" x2="23" y2="15"></line>
				</svg>
				<span class="mwl-tp-eq" data-tp-ico-live hidden aria-hidden="true">
					<i></i><i></i><i></i>
				</span>
				<span data-tp-sound-label><?php esc_html_e( 'Hidupkan Suara Printer', 'mw-laundry' ); ?></span>
			</button>

			<div class="mwl-tp-counter" aria-live="polite">
				<span><?php esc_html_e( 'Nota Tercetak', 'mw-laundry' ); ?></span>
				<strong class="mwl-num" data-tp-counter>1</strong>
			</div>
		</div>

		<!-- 3D Matte Midnight Thermal POS Printer Chassis (Top Dispenser -> Gaya A Endless Downward Roll) -->
		<div class="mwl-tp-machine" data-tp-machine title="<?php esc_attr_e( 'Klik printer untuk mengaktifkan suara cetak kasir', 'mw-laundry' ); ?>">
			<div class="mwl-tp-lid">
				<div class="mwl-tp-brand-row">
					<!-- Official MW Laundry POS Color Vector Logo on Hardware -->
					<svg class="mwl-tp-hw-logo" viewBox="0 0 740 164" fill="none" role="img" aria-label="MW Laundry POS">
						<g transform="translate(14, 10)">
							<path d="M22 71 H98 V128 L85.33 118.5 L72.67 128 L60 118.5 L47.33 128 L34.67 118.5 L22 128 Z" fill="#0284C7"/>
							<path d="M22 71 V22 C22 15.37 27.37 10 34 10 H86 C92.63 10 98 15.37 98 22 V71 Z" fill="#FFFFFF"/>
							<path d="M22 128 V22 C22 15.37 27.37 10 34 10 H86 C92.63 10 98 15.37 98 22 V128 L85.33 118.5 L72.67 128 L60 118.5 L47.33 128 L34.67 118.5 L22 128 Z" fill="none" stroke="#FFFFFF" stroke-width="8" stroke-linejoin="miter"/>
							<circle cx="85" cy="24" r="5" fill="#F97316"/>
							<path d="M35 63 V33 H45 L60 47.5 L75 33 H85 V63 H75.5 V45.5 L60 60 L44.5 45.5 V63 Z" fill="#0B132B"/>
							<path d="M35 81 H44.5 V98.5 L60 84 L75.5 98.5 V81 H85 V111 H75 L60 96.5 L45 111 H35 Z" fill="#FFFFFF"/>
							<rect x="6" y="66.5" width="108" height="9" rx="4.5" fill="#14B8A6"/>
						</g>
						<g transform="translate(158, 52)">
							<g fill="#FFFFFF">
								<path d="M0 64 V2 H13.5 L28 36.5 L42.5 2 H56 V64 H44.5 V24.5 L32 53 H24 L11.5 24.5 V64 Z"/>
								<path d="M62 2 H74.5 L83.5 46 L94.5 11 H103.5 L114.5 46 L123.5 2 H136 L121 64 H109.5 L99 30.5 L88.5 64 H77 Z"/>
							</g>
							<g fill="#38BDF8" fill-rule="evenodd">
								<path d="M143 2 H155.5 V52.5 H181 V64 H143 Z"/>
								<path d="M217.5 19 H229 V64 H217.5 V58 C213.8 62.3 208.5 65 201.8 65 C189.8 65 181 55.2 181 41.5 C181 27.8 189.8 18 201.8 18 C208.5 18 213.8 20.7 217.5 25 V19 Z M205 54.5 C212.5 54.5 217.8 49.1 217.8 41.5 C217.8 33.9 212.5 28.5 205 28.5 C197.5 28.5 192.5 33.9 192.5 41.5 C192.5 49.1 197.5 54.5 205 54.5 Z"/>
								<path d="M238 19 H249.5 V44.5 C249.5 51.2 253.2 54.5 258.8 54.5 C264.6 54.5 268.8 50.6 268.8 43.2 V19 H280.3 V64 H268.8 V57.8 C265.6 62.4 260.4 65 254.2 65 C244.4 65 238 58.2 238 46.8 V19 Z"/>
								<path d="M290 19 H301.5 V25.2 C304.8 20.6 309.9 18 316.2 18 C326 18 332.5 24.8 332.5 36.2 V64 H321 V38.5 C321 31.8 317.2 28.5 311.5 28.5 C305.7 28.5 301.5 32.4 301.5 39.8 V64 H290 V19 Z"/>
								<path d="M376.5 0 H388 V64 H376.5 V58 C372.8 62.3 367.5 65 360.8 65 C348.8 65 340 55.2 340 41.5 C340 27.8 348.8 18 360.8 18 C367.5 18 372.8 20.7 376.5 25 V0 Z M364 54.5 C371.5 54.5 376.8 49.1 376.8 41.5 C376.8 33.9 371.5 28.5 364 28.5 C356.5 28.5 351.5 33.9 351.5 41.5 C351.5 49.1 356.5 54.5 364 54.5 Z"/>
								<path d="M398 19 H409.5 V26.8 C412.2 21.2 417.2 18.2 423.8 18.2 H426 V29.8 H422.5 C414.5 29.8 409.5 34 409.5 42.8 V64 H398 V19 Z"/>
								<path d="M427 19 H439.5 L451.2 50.5 L462.5 19 H474.8 L451.8 77.5 C449.2 83.8 444.8 86 438.2 86 H433 V76.2 H436.8 C439.8 76.2 441.5 74.8 442.8 71.5 L445.2 65 L427 19 Z"/>
							</g>
							<g transform="translate(482, -8)">
								<rect x="0" y="0" width="84" height="34" rx="17" fill="#F97316"/>
								<path fill-rule="evenodd" d="M16 8 H25.5 C30.5 8 33.5 10.6 33.5 14.8 C33.5 19 30.5 21.6 25.5 21.6 H20.8 V26.5 H16 V8 Z M20.8 12 V17.6 H25 C27.2 17.6 28.6 16.6 28.6 14.8 C28.6 13 27.2 12 25 12 H20.8 Z" fill="#FFFFFF"/>
								<path fill-rule="evenodd" d="M44.5 7.5 C50.5 7.5 54.6 11.4 54.6 17.2 C54.6 23 50.5 26.9 44.5 26.9 C38.5 26.9 34.4 23 34.4 17.2 C34.4 11.4 38.5 7.5 44.5 7.5 Z M44.5 11.9 C41.2 11.9 39.2 14.1 39.2 17.2 C39.2 20.3 41.2 22.5 44.5 22.5 C47.8 22.5 49.8 20.3 49.8 17.2 C49.8 14.1 47.8 11.9 44.5 11.9 Z" fill="#FFFFFF"/>
								<path d="M56.5 21.3 H61.2 C61.5 22.7 62.8 23.4 64.7 23.4 C66.6 23.4 67.8 22.6 67.8 21.5 C67.8 20.3 66.8 19.7 64.4 19.2 L62.2 18.7 C58.6 17.9 56.9 16.2 56.9 13.4 C56.9 9.8 59.9 7.5 64.4 7.5 C68.9 7.5 71.9 9.8 72.1 13.3 H67.4 C67.1 11.9 66 11.2 64.3 11.2 C62.7 11.2 61.6 11.9 61.6 13 C61.6 14 62.5 14.6 64.7 15.1 L66.9 15.6 C70.8 16.5 72.6 18.2 72.6 21.1 C72.6 24.8 69.5 27.1 64.6 27.1 C59.8 27.1 56.7 24.9 56.5 21.3 Z" fill="#FFFFFF"/>
							</g>
						</g>
					</svg>
					<span class="mwl-tp-model-badge">58MM BT</span>
				</div>

				<div class="mwl-tp-panel-row">
					<div class="mwl-tp-leds">
						<span class="mwl-tp-led-item">
							<i class="mwl-tp-led mwl-tp-led--pwr"></i>
							<span>PWR</span>
						</span>
						<span class="mwl-tp-led-item">
							<i class="mwl-tp-led mwl-tp-led--print" data-tp-led-print></i>
							<span>PRINT</span>
						</span>
					</div>

					<button type="button" class="mwl-tp-feed-btn" data-tp-feed-btn>
						FEED
					</button>
				</div>
			</div>

			<div class="mwl-tp-slot">
				<span class="mwl-tp-slot-glow" data-tp-heat-glow></span>
				<span class="mwl-tp-cutter-teeth"></span>
			</div>
		</div>

		<!-- Emerging Endless 58mm Thermal Paper Viewport -->
		<div class="mwl-tp-paper-viewport">
			<div class="mwl-tp-lip-shadow" aria-hidden="true"></div>
			<div class="mwl-tp-belt" data-tp-belt>
				<!-- SSR Fallback Receipt #1 for 0ms LCP Paint before JS takes over -->
				<div class="mwl-tp-receipt">
					<div class="mwl-tp-rc-head">
						<svg class="mwl-tp-rc-logo" viewBox="0 0 740 164" fill="none" aria-hidden="true">
							<g transform="translate(14, 10)">
								<path d="M22 64 V20 C22 13.37 27.37 8 34 8 H86 C92.63 8 98 13.37 98 20 V64" fill="none" stroke="#0B132B" stroke-width="8" stroke-linejoin="round"/>
								<circle cx="85" cy="23" r="4.8" fill="#0B132B"/>
								<path d="M35 62 V33 H44.5 L60 47.5 L75.5 33 H85 V62 H75.5 V45.5 L60 60 L44.5 45.5 V62 Z" fill="#0B132B"/>
								<rect x="6" y="66" width="108" height="9" rx="4.5" fill="#0B132B"/>
								<path fill-rule="evenodd" d="M18 78 H102 V134 L88 123 L74 134 L60 123 L46 134 L32 123 L18 134 Z M35 84 H44.5 V101.5 L60 86.5 L75.5 101.5 V84 H85 V114 H75.5 L60 98.5 L44.5 114 H35 Z" fill="#0B132B"/>
							</g>
							<g transform="translate(158, 52)">
								<g fill="#0B132B">
									<path d="M0 64 V2 H13.5 L28 36.5 L42.5 2 H56 V64 H44.5 V24.5 L32 53 H24 L11.5 24.5 V64 Z"/>
									<path d="M62 2 H74.5 L83.5 46 L94.5 11 H103.5 L114.5 46 L123.5 2 H136 L121 64 H109.5 L99 30.5 L88.5 64 H77 Z"/>
								</g>
								<g fill="#0B132B" fill-rule="evenodd">
									<path d="M143 2 H155.5 V52.5 H181 V64 H143 Z"/>
									<path d="M217.5 19 H229 V64 H217.5 V58 C213.8 62.3 208.5 65 201.8 65 C189.8 65 181 55.2 181 41.5 C181 27.8 189.8 18 201.8 18 C208.5 18 213.8 20.7 217.5 25 V19 Z M205 54.5 C212.5 54.5 217.8 49.1 217.8 41.5 C217.8 33.9 212.5 28.5 205 28.5 C197.5 28.5 192.5 33.9 192.5 41.5 C192.5 49.1 197.5 54.5 205 54.5 Z"/>
									<path d="M238 19 H249.5 V44.5 C249.5 51.2 253.2 54.5 258.8 54.5 C264.6 54.5 268.8 50.6 268.8 43.2 V19 H280.3 V64 H268.8 V57.8 C265.6 62.4 260.4 65 254.2 65 C244.4 65 238 58.2 238 46.8 V19 Z"/>
									<path d="M290 19 H301.5 V25.2 C304.8 20.6 309.9 18 316.2 18 C326 18 332.5 24.8 332.5 36.2 V64 H321 V38.5 C321 31.8 317.2 28.5 311.5 28.5 C305.7 28.5 301.5 32.4 301.5 39.8 V64 H290 V19 Z"/>
									<path d="M376.5 0 H388 V64 H376.5 V58 C372.8 62.3 367.5 65 360.8 65 C348.8 65 340 55.2 340 41.5 C340 27.8 348.8 18 360.8 18 C367.5 18 372.8 20.7 376.5 25 V0 Z M364 54.5 C371.5 54.5 376.8 49.1 376.8 41.5 C376.8 33.9 371.5 28.5 364 28.5 C356.5 28.5 351.5 33.9 351.5 41.5 C351.5 49.1 356.5 54.5 364 54.5 Z"/>
									<path d="M398 19 H409.5 V26.8 C412.2 21.2 417.2 18.2 423.8 18.2 H426 V29.8 H422.5 C414.5 29.8 409.5 34 409.5 42.8 V64 H398 V19 Z"/>
									<path d="M427 19 H439.5 L451.2 50.5 L462.5 19 H474.8 L451.8 77.5 C449.2 83.8 444.8 86 438.2 86 H433 V76.2 H436.8 C439.8 76.2 441.5 74.8 442.8 71.5 L445.2 65 L427 19 Z"/>
								</g>
								<g transform="translate(482, -8)">
									<rect x="0" y="0" width="84" height="34" rx="17" fill="#0B132B"/>
									<path fill-rule="evenodd" d="M16 8 H25.5 C30.5 8 33.5 10.6 33.5 14.8 C33.5 19 30.5 21.6 25.5 21.6 H20.8 V26.5 H16 V8 Z M20.8 12 V17.6 H25 C27.2 17.6 28.6 16.6 28.6 14.8 C28.6 13 27.2 12 25 12 H20.8 Z" fill="#FFFFFF"/>
									<path fill-rule="evenodd" d="M44.5 7.5 C50.5 7.5 54.6 11.4 54.6 17.2 C54.6 23 50.5 26.9 44.5 26.9 C38.5 26.9 34.4 23 34.4 17.2 C34.4 11.4 38.5 7.5 44.5 7.5 Z M44.5 11.9 C41.2 11.9 39.2 14.1 39.2 17.2 C39.2 20.3 41.2 22.5 44.5 22.5 C47.8 22.5 49.8 20.3 49.8 17.2 C49.8 14.1 47.8 11.9 44.5 11.9 Z" fill="#FFFFFF"/>
									<path d="M56.5 21.3 H61.2 C61.5 22.7 62.8 23.4 64.7 23.4 C66.6 23.4 67.8 22.6 67.8 21.5 C67.8 20.3 66.8 19.7 64.4 19.2 L62.2 18.7 C58.6 17.9 56.9 16.2 56.9 13.4 C56.9 9.8 59.9 7.5 64.4 7.5 C68.9 7.5 71.9 9.8 72.1 13.3 H67.4 C67.1 11.9 66 11.2 64.3 11.2 C62.7 11.2 61.6 11.9 61.6 13 C61.6 14 62.5 14.6 64.7 15.1 L66.9 15.6 C70.8 16.5 72.6 18.2 72.6 21.1 C72.6 24.8 69.5 27.1 64.6 27.1 C59.8 27.1 56.7 24.9 56.5 21.3 Z" fill="#FFFFFF"/>
								</g>
							</g>
						</svg>
						<div class="mwl-tp-rc-outlet">CABANG BTN MATARAM</div>
						<div class="mwl-tp-rc-sub">Nota Digital &amp; Tracking Cloud</div>
					</div>
					<div class="mwl-tp-rc-dline"></div>
					<div class="mwl-tp-rc-row"><span>No. Nota</span><strong>INV-MWL-2612-0084</strong></div>
					<div class="mwl-tp-rc-row"><span>Pelanggan</span><strong>Kak Nadira Putri</strong></div>
					<div class="mwl-tp-rc-line"></div>
					<div class="mwl-tp-rc-bold">Cuci Komplit Express 1H</div>
					<div class="mwl-tp-rc-row"><span>4.25 Kg x 10.000</span><strong>Rp 42.500</strong></div>
					<div class="mwl-tp-rc-note">Parfum Sakura &middot; 14 Ptg</div>
					<div class="mwl-tp-rc-line"></div>
					<div class="mwl-tp-rc-total"><span>TOTAL TAGIHAN</span><span>Rp 42.500</span></div>
					<div class="mwl-tp-rc-dline"></div>
					<div class="mwl-tp-rc-foot">
						<div class="mwl-tp-rc-bold">** LUNAS - QRIS **</div>
						<span class="mwl-tp-rc-rack">LOKASI: [RAK A-03]</span>
						<div class="mwl-tp-rc-sub">mwlaundry.id</div>
					</div>
					<div class="mwl-tp-perf"></div>
				</div>
				<!-- SSR Fallback Receipt #2 so Pure-CSS Mobile Pre-JS Roll Loops Seamlessly -->
				<div class="mwl-tp-receipt">
					<div class="mwl-tp-rc-head">
						<svg class="mwl-tp-rc-logo" viewBox="0 0 740 164" fill="none" aria-hidden="true">
							<g transform="translate(14, 10)">
								<path d="M22 64 V20 C22 13.37 27.37 8 34 8 H86 C92.63 8 98 13.37 98 20 V64" fill="none" stroke="#0B132B" stroke-width="8" stroke-linejoin="round"/>
								<circle cx="85" cy="23" r="4.8" fill="#0B132B"/>
								<path d="M35 62 V33 H44.5 L60 47.5 L75.5 33 H85 V62 H75.5 V45.5 L60 60 L44.5 45.5 V62 Z" fill="#0B132B"/>
								<rect x="6" y="66" width="108" height="9" rx="4.5" fill="#0B132B"/>
								<path fill-rule="evenodd" d="M18 78 H102 V134 L88 123 L74 134 L60 123 L46 134 L32 123 L18 134 Z M35 84 H44.5 V101.5 L60 86.5 L75.5 101.5 V84 H85 V114 H75.5 L60 98.5 L44.5 114 H35 Z" fill="#0B132B"/>
							</g>
							<g transform="translate(158, 52)">
								<g fill="#0B132B">
									<path d="M0 64 V2 H13.5 L28 36.5 L42.5 2 H56 V64 H44.5 V24.5 L32 53 H24 L11.5 24.5 V64 Z"/>
									<path d="M62 2 H74.5 L83.5 46 L94.5 11 H103.5 L114.5 46 L123.5 2 H136 L121 64 H109.5 L99 30.5 L88.5 64 H77 Z"/>
								</g>
								<g fill="#0B132B" fill-rule="evenodd">
									<path d="M143 2 H155.5 V52.5 H181 V64 H143 Z"/>
									<path d="M217.5 19 H229 V64 H217.5 V58 C213.8 62.3 208.5 65 201.8 65 C189.8 65 181 55.2 181 41.5 C181 27.8 189.8 18 201.8 18 C208.5 18 213.8 20.7 217.5 25 V19 Z M205 54.5 C212.5 54.5 217.8 49.1 217.8 41.5 C217.8 33.9 212.5 28.5 205 28.5 C197.5 28.5 192.5 33.9 192.5 41.5 C192.5 49.1 197.5 54.5 205 54.5 Z"/>
									<path d="M238 19 H249.5 V44.5 C249.5 51.2 253.2 54.5 258.8 54.5 C264.6 54.5 268.8 50.6 268.8 43.2 V19 H280.3 V64 H268.8 V57.8 C265.6 62.4 260.4 65 254.2 65 C244.4 65 238 58.2 238 46.8 V19 Z"/>
									<path d="M290 19 H301.5 V25.2 C304.8 20.6 309.9 18 316.2 18 C326 18 332.5 24.8 332.5 36.2 V64 H321 V38.5 C321 31.8 317.2 28.5 311.5 28.5 C305.7 28.5 301.5 32.4 301.5 39.8 V64 H290 V19 Z"/>
									<path d="M376.5 0 H388 V64 H376.5 V58 C372.8 62.3 367.5 65 360.8 65 C348.8 65 340 55.2 340 41.5 C340 27.8 348.8 18 360.8 18 C367.5 18 372.8 20.7 376.5 25 V0 Z M364 54.5 C371.5 54.5 376.8 49.1 376.8 41.5 C376.8 33.9 371.5 28.5 364 28.5 C356.5 28.5 351.5 33.9 351.5 41.5 C351.5 49.1 356.5 54.5 364 54.5 Z"/>
									<path d="M398 19 H409.5 V26.8 C412.2 21.2 417.2 18.2 423.8 18.2 H426 V29.8 H422.5 C414.5 29.8 409.5 34 409.5 42.8 V64 H398 V19 Z"/>
									<path d="M427 19 H439.5 L451.2 50.5 L462.5 19 H474.8 L451.8 77.5 C449.2 83.8 444.8 86 438.2 86 H433 V76.2 H436.8 C439.8 76.2 441.5 74.8 442.8 71.5 L445.2 65 L427 19 Z"/>
								</g>
								<g transform="translate(482, -8)">
									<rect x="0" y="0" width="84" height="34" rx="17" fill="#0B132B"/>
									<path fill-rule="evenodd" d="M16 8 H25.5 C30.5 8 33.5 10.6 33.5 14.8 C33.5 19 30.5 21.6 25.5 21.6 H20.8 V26.5 H16 V8 Z M20.8 12 V17.6 H25 C27.2 17.6 28.6 16.6 28.6 14.8 C28.6 13 27.2 12 25 12 H20.8 Z" fill="#FFFFFF"/>
									<path fill-rule="evenodd" d="M44.5 7.5 C50.5 7.5 54.6 11.4 54.6 17.2 C54.6 23 50.5 26.9 44.5 26.9 C38.5 26.9 34.4 23 34.4 17.2 C34.4 11.4 38.5 7.5 44.5 7.5 Z M44.5 11.9 C41.2 11.9 39.2 14.1 39.2 17.2 C39.2 20.3 41.2 22.5 44.5 22.5 C47.8 22.5 49.8 20.3 49.8 17.2 C49.8 14.1 47.8 11.9 44.5 11.9 Z" fill="#FFFFFF"/>
									<path d="M56.5 21.3 H61.2 C61.5 22.7 62.8 23.4 64.7 23.4 C66.6 23.4 67.8 22.6 67.8 21.5 C67.8 20.3 66.8 19.7 64.4 19.2 L62.2 18.7 C58.6 17.9 56.9 16.2 56.9 13.4 C56.9 9.8 59.9 7.5 64.4 7.5 C68.9 7.5 71.9 9.8 72.1 13.3 H67.4 C67.1 11.9 66 11.2 64.3 11.2 C62.7 11.2 61.6 11.9 61.6 13 C61.6 14 62.5 14.6 64.7 15.1 L66.9 15.6 C70.8 16.5 72.6 18.2 72.6 21.1 C72.6 24.8 69.5 27.1 64.6 27.1 C59.8 27.1 56.7 24.9 56.5 21.3 Z" fill="#FFFFFF"/>
								</g>
							</g>
						</svg>
						<div class="mwl-tp-rc-outlet">CABANG KARANG KELOK</div>
						<div class="mwl-tp-rc-sub">Nota Digital &amp; Tracking Cloud</div>
					</div>
					<div class="mwl-tp-rc-dline"></div>
					<div class="mwl-tp-rc-row"><span>No. Nota</span><strong>INV-MWL-2612-0083</strong></div>
					<div class="mwl-tp-rc-row"><span>Pelanggan</span><strong>Bpk. Hendra Wijaya</strong></div>
					<div class="mwl-tp-rc-line"></div>
					<div class="mwl-tp-rc-bold">Cuci Komplit Kilat 3 Jam</div>
					<div class="mwl-tp-rc-row"><span>3.40 Kg x 15.000</span><strong>Rp 51.000</strong></div>
					<div class="mwl-tp-rc-note">Bedcover King (1 Pcs)</div>
					<div class="mwl-tp-rc-line"></div>
					<div class="mwl-tp-rc-total"><span>TOTAL TAGIHAN</span><span>Rp 86.000</span></div>
					<div class="mwl-tp-rc-dline"></div>
					<div class="mwl-tp-rc-foot">
						<div class="mwl-tp-rc-bold">** LUNAS - TUNAI **</div>
						<span class="mwl-tp-rc-rack">LOKASI: [RAK B-04]</span>
						<div class="mwl-tp-rc-sub">mwlaundry.id</div>
					</div>
					<div class="mwl-tp-perf"></div>
				</div>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Render protected Mataram Web footer credit.
 */
function mwl_render_footer_credit() {
	$footer_bg = sanitize_hex_color( get_theme_mod( 'mwl_footer_bg_color', '#0B132B' ) );
	$is_light  = mwl_relative_luminance( $footer_bg ? $footer_bg : '#0B132B' ) > 0.58;
	$logo_file = $is_light ? 'mwlogo-color.svg' : 'mwlogo-white.svg';
	$logo_url  = MWL_URI . '/assets/svg/' . $logo_file;
	?>
	<div id="mwl-credit-wrap" class="mwl-credit-lock" data-mwl-credit="1">
		<span><?php esc_html_e( 'Design By', 'mw-laundry' ); ?></span>
		<a href="https://mataramweb.com" target="_blank" rel="noopener noreferrer" class="mwl-credit-link">
			<img src="<?php echo esc_url( $logo_url ); ?>" alt="Mataram Web" width="20" height="20" loading="lazy" decoding="async" />
			<span>mataramweb.com</span>
		</a>
	</div>
	<?php
}

/**
 * Fallback footer credit if theme footer is bypassed (e.g., Elementor Canvas).
 */
function mwl_footer_credit_fallback() {
	if ( did_action( 'mwl_footer_rendered' ) ) {
		return;
	}
	echo '<div class="mwl-credit-fallback">';
	mwl_render_footer_credit();
	echo '</div>';
}
add_action( 'wp_footer', 'mwl_footer_credit_fallback', 99 );

/**
 * Block editing footer.php or helpers.php from WP Theme File Editor.
 */
function mwl_protect_credit_in_editor() {
	$file = isset( $_GET['file'] ) ? sanitize_text_field( wp_unslash( $_GET['file'] ) ) : '';
	if ( in_array( $file, array( 'footer.php', 'inc/helpers.php' ), true ) ) {
		wp_die( esc_html__( 'File ini dilindungi untuk menjaga integritas kredit tema.', 'mw-laundry' ) );
	}
}
add_action( 'load-theme-editor.php', 'mwl_protect_credit_in_editor' );

/**
 * Reusable renderer for the interactive MW Laundry ALL-IN-ONE pricing calculator
 * synced with app.mwlaundry.id.
 *
 * @param array $args Optional overrides.
 */
function mwl_render_pricing_calculator_html( $args = array() ) {
	$eyebrow       = isset( $args['eyebrow'] ) ? $args['eyebrow'] : mwl_text( 'pricing_eyebrow' );
	$badge_text    = isset( $args['badge_text'] ) ? $args['badge_text'] : 'ALL-IN-ONE';
	$title         = isset( $args['title'] ) ? $args['title'] : __( 'Paket Lengkap Tanpa Batas (Per Outlet)', 'mw-laundry' );
	$subtitle      = isset( $args['subtitle'] ) ? $args['subtitle'] : __( 'Semua fitur terbuka penuh — harga mengikuti jumlah outlet aktif. Mulai dari Rp 50.000/outlet/bulan.', 'mw-laundry' );
	$wa_raw        = ! empty( $args['wa_number'] ) ? $args['wa_number'] : get_theme_mod( 'mwl_whatsapp_number', '081936790008' );
	$wa_base       = mwl_normalize_whatsapp( $wa_raw );
	$monthly_rate  = isset( $args['monthly_rate'] ) ? max( 1000, (int) $args['monthly_rate'] ) : 50000;
	$yearly_first  = isset( $args['yearly_first'] ) ? max( 1000, (int) $args['yearly_first'] ) : 500000;
	$yearly_extra  = isset( $args['yearly_extra'] ) ? max( 1000, (int) $args['yearly_extra'] ) : 300000;
	$cta_label     = ! empty( $args['cta_label'] ) ? $args['cta_label'] : __( 'Daftar & Konsultasi via WhatsApp', 'mw-laundry' );
	$feat_heading  = ! empty( $args['features_heading'] ) ? $args['features_heading'] : __( 'Seluruh Fitur Termasuk (Tanpa Batasan Paket):', 'mw-laundry' );

	$features = isset( $args['features'] ) && is_array( $args['features'] ) ? $args['features'] : array(
		'100% Semua Fitur Terbuka Tanpa Batas Nota & Pelanggan',
		'Aplikasi Kasir POS Android + Cetak Bluetooth 58mm/80mm & Logo',
		'Notifikasi & Pengingat Ambil Cucian WA Otomatis (H+3 & H+7)',
		'Manajemen Rak Anti-Hilang, QR Tracking Mandiri & Foto Kondisi',
		'Hitung Komisi Karyawan Produksi, Shift Kasir & Laporan Laba Rugi',
		'Dashboard Gabungan Multi-Outlet & Export / Import Excel',
	);

	$fmt_rp = function ( $n ) {
		return 'Rp ' . number_format( (int) $n, 0, ',', '.' );
	};
	?>
	<section id="harga" class="mwl-section">
		<div class="mwl-container">
			<div class="mwl-section-head">
				<span class="mwl-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
				<div class="mwl-calc-head-row">
					<h2 class="mwl-section-title"><?php echo esc_html( $title ); ?></h2>
					<?php if ( '' !== trim( (string) $badge_text ) ) : ?>
						<span class="mwl-badge mwl-badge-primary"><?php echo esc_html( $badge_text ); ?></span>
					<?php endif; ?>
				</div>
				<p class="mwl-section-subtitle"><?php echo esc_html( $subtitle ); ?></p>
			</div>

			<div
				class="mwl-calc-grid"
				data-mwl-pricing-calc
				data-wa="<?php echo esc_attr( $wa_base ); ?>"
				data-monthly-rate="<?php echo esc_attr( (string) $monthly_rate ); ?>"
				data-yearly-first="<?php echo esc_attr( (string) $yearly_first ); ?>"
				data-yearly-extra="<?php echo esc_attr( (string) $yearly_extra ); ?>"
			>
				<div class="mwl-card mwl-calc-card">
					<div class="mwl-calc-controls">
						<div class="mwl-calc-toggle" role="group" aria-label="<?php esc_attr_e( 'Pilih Durasi Langganan', 'mw-laundry' ); ?>">
							<button type="button" class="mwl-calc-period-btn" data-period="monthly">
								<?php esc_html_e( 'Bulanan', 'mw-laundry' ); ?>
							</button>
							<button type="button" class="mwl-calc-period-btn is-active" data-period="yearly">
								<span><?php esc_html_e( 'Tahunan', 'mw-laundry' ); ?></span>
								<span class="mwl-calc-hemat-pill">HEMAT</span>
							</button>
						</div>

						<div class="mwl-calc-outlet-row">
							<span class="mwl-calc-label"><?php esc_html_e( 'Jumlah Outlet:', 'mw-laundry' ); ?></span>
							<div class="mwl-calc-stepper">
								<button type="button" class="mwl-step-btn" data-step="-1" aria-label="<?php esc_attr_e( 'Kurangi jumlah outlet', 'mw-laundry' ); ?>">&minus;</button>
								<span class="mwl-step-val mwl-num" data-outlet-label>1 Outlet</span>
								<button type="button" class="mwl-step-btn" data-step="1" aria-label="<?php esc_attr_e( 'Tambah jumlah outlet', 'mw-laundry' ); ?>">+</button>
							</div>
						</div>

						<div class="mwl-calc-presets">
							<button type="button" class="mwl-preset-btn is-active" data-preset="1">
								<strong>1 Outlet</strong>
								<span class="mwl-num" data-preset-price="1">500 Rb</span>
							</button>
							<button type="button" class="mwl-preset-btn" data-preset="2">
								<strong>2 Outlet</strong>
								<span class="mwl-num" data-preset-price="2">800 Rb</span>
							</button>
							<button type="button" class="mwl-preset-btn" data-preset="3">
								<strong>3 Outlet</strong>
								<span class="mwl-num" data-preset-price="3">1,1 Jt</span>
							</button>
						</div>
					</div>

					<div class="mwl-calc-result">
						<div class="mwl-calc-result-label" data-price-label>HARGA 1 OUTLET (TAHUNAN)</div>
						<div class="mwl-calc-result-price mwl-num">
							<span data-price-amount><?php echo esc_html( $fmt_rp( $yearly_first ) ); ?></span>
							<small data-price-unit>/ tahun</small>
						</div>
						<div class="mwl-calc-formula" data-price-formula>Outlet ke-1 <?php echo esc_html( $fmt_rp( $yearly_first ) ); ?>/tahun</div>

						<div class="mwl-calc-savings" data-savings-box>
							<strong class="mwl-num" data-savings-text>Hemat <?php echo esc_html( $fmt_rp( max( 0, ( $monthly_rate * 12 ) - $yearly_first ) ) ); ?>/thn</strong>
							<span class="mwl-num" data-savings-monthly>~<?php echo esc_html( $fmt_rp( round( $yearly_first / 12 ) ) ); ?>/outlet/bln</span>
						</div>

						<button type="button" class="mwl-calc-switch-yearly" data-switch-yearly hidden>
							Pilih Tahunan Hemat &rarr;
						</button>
					</div>

					<div class="mwl-calc-cta">
						<a href="<?php echo esc_url( mwl_whatsapp_url( $wa_raw, 'Halo, saya ingin mendaftar MW Laundry POS paket 1 Outlet (Tahunan - ' . $fmt_rp( $yearly_first ) . '/tahun).' ) ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-btn mwl-btn-accent mwl-btn-block" data-wa-cta>
							<?php echo mwl_svg_icon( 'message', 'mwl-icon-sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php echo esc_html( $cta_label ); ?></span>
						</a>
					</div>
				</div>

				<div class="mwl-card mwl-calc-features">
					<h3><?php echo esc_html( $feat_heading ); ?></h3>
					<ul class="mwl-list mwl-list-check">
						<?php foreach ( $features as $feat ) : ?>
							<li>
								<?php echo mwl_svg_icon( 'check', 'mwl-icon-sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php echo esc_html( $feat ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>

					<div class="mwl-calc-note-box">
						<div class="mwl-calc-note-row">
							<span><?php esc_html_e( 'Paket Bulanan', 'mw-laundry' ); ?></span>
							<strong class="mwl-num"><?php echo esc_html( $fmt_rp( $monthly_rate ) ); ?> / outlet / bln</strong>
						</div>
						<div class="mwl-calc-note-row">
							<span><?php esc_html_e( 'Tahunan (Outlet ke-1)', 'mw-laundry' ); ?></span>
							<strong class="mwl-num"><?php echo esc_html( $fmt_rp( $yearly_first ) ); ?> / tahun</strong>
						</div>
						<div class="mwl-calc-note-row">
							<span><?php esc_html_e( 'Tahunan (Cabang Tambahan)', 'mw-laundry' ); ?></span>
							<strong class="mwl-num">+<?php echo esc_html( $fmt_rp( $yearly_extra ) ); ?> / cabang / thn</strong>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php
}
