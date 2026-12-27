<?php
/**
 * 404 Not Found Template.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="mwl-main mwl-section">
	<div class="mwl-container mwl-container-narrow">
		<div class="mwl-card mwl-empty-state">
			<span class="mwl-badge">404</span>
			<h1 class="mwl-page-title"><?php esc_html_e( 'Halaman Tidak Ditemukan', 'mw-laundry' ); ?></h1>
			<p><?php esc_html_e( 'Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.', 'mw-laundry' ); ?></p>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mwl-btn mwl-btn-primary">
				<?php esc_html_e( 'Kembali ke Beranda', 'mw-laundry' ); ?>
			</a>
		</div>
	</div>
</main>
<?php
get_footer();
