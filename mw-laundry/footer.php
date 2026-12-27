<?php
/**
 * Theme Footer Template (Majoo-Inspired Multi-Column Footer + Floating WA Pill).
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

$footer_bg = sanitize_hex_color( get_theme_mod( 'mwl_footer_bg_color', '#0B132B' ) );
$is_light  = mwl_relative_luminance( $footer_bg ? $footer_bg : '#0B132B' ) > 0.58;
$tone_cls  = $is_light ? 'mwl-footer--light' : 'mwl-footer--dark';
$wa_num    = get_theme_mod( 'mwl_whatsapp_number', '081936790008' );
$demo_url  = get_theme_mod( 'mwl_demo_url', 'https://app.mwlaundry.id' );
?>
<footer class="mwl-footer <?php echo esc_attr( $tone_cls ); ?>" role="contentinfo">
	<div class="mwl-container">
		<div class="mwl-footer-grid mwl-footer-grid--majoo">
			<div class="mwl-footer-brand">
				<div class="mwl-brand-link mwl-brand-link--footer">
					<span class="mwl-brand-mark" aria-hidden="true">MW</span>
					<strong><?php bloginfo( 'name' ); ?></strong>
					<span class="mwl-brand-pos-pill">POS</span>
				</div>
				<p class="mwl-footer-desc"><?php echo esc_html( mwl_text( 'footer_tagline' ) ); ?></p>
				<div class="mwl-footer-hotline">
					<span class="mwl-footer-kicker">MW LAUNDRY CARE</span>
					<a href="<?php echo esc_url( mwl_whatsapp_url( '', 'Halo tim MW Laundry, saya ingin konsultasi.' ) ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-num">
						<?php echo esc_html( $wa_num ); ?>
					</a>
				</div>
			</div>

			<div class="mwl-footer-col">
				<h2 class="mwl-footer-heading"><?php esc_html_e( 'PRODUK', 'mw-laundry' ); ?></h2>
				<ul class="mwl-footer-links">
					<li><a href="<?php echo esc_url( home_url( '/#fitur' ) ); ?>"><?php esc_html_e( 'Kasir POS Android', 'mw-laundry' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#alur-wip' ) ); ?>"><?php esc_html_e( 'Tracking WIP 5 Tahap', 'mw-laundry' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#fitur' ) ); ?>"><?php esc_html_e( 'Manajemen Rak & QR', 'mw-laundry' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#fitur' ) ); ?>"><?php esc_html_e( 'Otomasi WhatsApp', 'mw-laundry' ); ?></a></li>
				</ul>
			</div>

			<div class="mwl-footer-col">
				<h2 class="mwl-footer-heading"><?php esc_html_e( 'SOLUSI & HARGA', 'mw-laundry' ); ?></h2>
				<ul class="mwl-footer-links">
					<li><a href="<?php echo esc_url( home_url( '/#perbandingan' ) ); ?>"><?php esc_html_e( 'Kenapa MW Laundry', 'mw-laundry' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#harga' ) ); ?>"><?php esc_html_e( 'Kalkulator Harga Outlet', 'mw-laundry' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/dokumentasi/' ) ); ?>"><?php esc_html_e( 'Dokumentasi Aplikasi', 'mw-laundry' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#faq' ) ); ?>"><?php esc_html_e( 'Pertanyaan Umum (FAQ)', 'mw-laundry' ); ?></a></li>
					<?php if ( '' !== $demo_url ) : ?>
						<li><a href="<?php echo esc_url( $demo_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Login Dashboard Cloud', 'mw-laundry' ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>

			<div class="mwl-footer-col">
				<h2 class="mwl-footer-heading"><?php esc_html_e( 'KONSULTASI DEMO', 'mw-laundry' ); ?></h2>
				<p class="mwl-footer-contact">
					<?php esc_html_e( 'Siap bantu migrasi ribuan data pelanggan & setup printer thermal Bluetooth 58mm.', 'mw-laundry' ); ?>
				</p>
				<a href="<?php echo esc_url( mwl_whatsapp_url( '', 'Halo tim MW Laundry, saya ingin tanya paket dan demo aplikasi.' ) ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-btn mwl-btn-accent mwl-btn-sm">
					<?php echo mwl_svg_icon( 'message', 'mwl-icon-sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php esc_html_e( 'Hubungi via WhatsApp', 'mw-laundry' ); ?></span>
				</a>
			</div>
		</div>

		<div class="mwl-footer-bottom">
			<p class="mwl-copyright">
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'Seluruh hak cipta dilindungi.', 'mw-laundry' ); ?>
			</p>
			<?php mwl_render_footer_credit(); ?>
		</div>
	</div>
</footer>

<!-- Floating Support Bubble (Majoo-Inspired) -->
<a href="<?php echo esc_url( mwl_whatsapp_url( '', 'Halo MW Laundry, saya ingin konsultasi paket kasir laundry.' ) ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-float-wa" aria-label="<?php esc_attr_e( 'Hubungi Kami via WhatsApp', 'mw-laundry' ); ?>">
	<?php echo mwl_svg_icon( 'message', 'mwl-icon-sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<span><?php esc_html_e( 'Hubungi Kami', 'mw-laundry' ); ?></span>
</a>

<?php do_action( 'mwl_footer_rendered' ); ?>
<?php wp_footer(); ?>
</body>
</html>
