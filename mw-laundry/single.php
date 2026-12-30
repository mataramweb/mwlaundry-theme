<?php
/**
 * Single Post Template (SEO Breadcrumb, Reading Time & Smart CTA).
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

get_header();
$demo_url = add_query_arg( 'tab', 'demo', get_theme_mod( 'mwl_demo_url', 'https://app.mwlaundry.id' ) );
?>
<main id="main-content" class="mwl-main mwl-section" style="padding-top:128px;">
	<div class="mwl-container mwl-container-narrow">
		<?php
		while ( have_posts() ) :
			the_post();
			$word_count = str_word_count( wp_strip_all_tags( get_the_content() ) );
			$read_mins  = max( 1, (int) ceil( $word_count / 200 ) );
			?>
			<nav aria-label="Breadcrumb" style="font-size:0.85rem;color:#64748B;margin-bottom:14px;">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a>
				<span aria-hidden="true"> &rsaquo; </span>
				<span><?php the_title(); ?></span>
			</nav>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'mwl-card mwl-single-article' ); ?>>
				<header class="mwl-single-header">
					<div class="mwl-post-meta">
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
						&bull; <?php echo esc_html( $read_mins . ' menit baca' ); ?>
					</div>
					<h1 class="mwl-page-title"><?php the_title(); ?></h1>
				</header>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="mwl-single-thumb">
						<?php the_post_thumbnail( 'large', array( 'fetchpriority' => 'high', 'loading' => 'eager' ) ); ?>
					</div>
				<?php endif; ?>
				<div class="mwl-entry-content">
					<?php the_content(); ?>
				</div>

				<aside style="margin-top:32px;padding:24px;border-radius:16px;background:linear-gradient(135deg,#0B132B,#0F2942);color:#fff;">
					<div style="font-size:0.75rem;font-weight:700;letter-spacing:0.06em;color:#38BDF8;margin-bottom:6px;">MW LAUNDRY POS • CLOUD &amp; ANDROID</div>
					<h2 style="margin:0 0 8px;font-size:1.25rem;color:#fff;">Kelola Outlet Laundry Lebih Rapi Tanpa Nota Hilang</h2>
					<p style="margin:0 0 16px;color:#CBD5E1;font-size:0.92rem;">Coba demo gratis MW Laundry POS — lengkap dengan kasir thermal 58mm, tracking WIP 5 tahap, rak QR, dan notifikasi WhatsApp otomatis.</p>
					<div style="display:flex;flex-wrap:wrap;gap:10px;">
						<a href="<?php echo esc_url( $demo_url ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-btn mwl-btn-accent mwl-btn-sm">Coba Demo Gratis ↗</a>
						<a href="<?php echo esc_url( home_url( '/kalkulator-hpp-laundry/' ) ); ?>" class="mwl-btn mwl-btn-sm" style="border:1px solid rgba(255,255,255,0.35);color:#fff;">Kalkulator HPP Gratis</a>
						<a href="<?php echo esc_url( home_url( '/generator-nota-laundry/' ) ); ?>" class="mwl-btn mwl-btn-sm" style="border:1px solid rgba(255,255,255,0.35);color:#fff;">Generator Nota Gratis</a>
					</div>
				</aside>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
