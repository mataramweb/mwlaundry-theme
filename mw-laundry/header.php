<?php
/**
 * Theme Header Template (Majoo-Inspired Two-Tier Sticky Navbar).
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

$wa_num          = get_theme_mod( 'mwl_whatsapp_number', '081936790008' );
$demo_url        = get_theme_mod( 'mwl_demo_url', 'https://app.mwlaundry.id' );
$demo_tab_url    = add_query_arg( 'tab', 'demo', '' !== $demo_url ? $demo_url : 'https://app.mwlaundry.id' );
$is_hero         = is_front_page();
$is_mwl_logged_in = isset( $_COOKIE['mwl_logged_in'] ) && '1' === (string) $_COOKIE['mwl_logged_in'];
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>
<body <?php body_class( $is_hero ? 'mwl-has-hero' : '' ); ?>>
<?php wp_body_open(); ?>

<a class="mwl-skip-link" href="#main-content"><?php esc_html_e( 'Langsung ke konten utama', 'mw-laundry' ); ?></a>

<header class="mwl-header<?php echo $is_hero ? ' mwl-header--transparent' : ' is-scrolled'; ?>" role="banner" data-mwl-header>
	<!-- Top Utility Bar -->
	<div class="mwl-topbar">
		<div class="mwl-container mwl-topbar-inner">
			<div class="mwl-topbar-left">
				<span class="mwl-topbar-label">MW LAUNDRY CARE</span>
				<a href="<?php echo esc_url( mwl_whatsapp_url( '', 'Halo MW Laundry Care, saya butuh informasi aplikasi.' ) ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-topbar-pill">
					<?php echo mwl_svg_icon( 'message', 'mwl-icon-xs' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="mwl-num"><?php echo esc_html( $wa_num ); ?></span>
				</a>
			</div>
			<a href="<?php echo esc_url( home_url( '/#harga' ) ); ?>" class="mwl-topbar-promo">
				<span class="mwl-topbar-promo-badge">HEMAT TAHUNAN</span>
				<span><?php esc_html_e( 'MULAI RP 99.000/OUTLET ›', 'mw-laundry' ); ?></span>
			</a>
		</div>
	</div>

	<!-- Main Navbar -->
	<div class="mwl-navbar">
		<div class="mwl-container mwl-header-inner">
			<div class="mwl-brand">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mwl-brand-link" rel="home">
						<span class="mwl-brand-mark" aria-hidden="true">MW</span>
						<span class="mwl-brand-text">
							<strong><?php bloginfo( 'name' ); ?></strong>
						</span>
						<span class="mwl-brand-pos-pill">POS</span>
					</a>
				<?php endif; ?>
			</div>

			<nav class="mwl-nav" aria-label="<?php esc_attr_e( 'Navigasi Utama', 'mw-laundry' ); ?>">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'mwl-nav-list',
							'depth'          => 2,
						)
					);
				} else {
					?>
					<ul class="mwl-nav-list">
						<li><a href="<?php echo esc_url( home_url( '/#fitur' ) ); ?>"><?php esc_html_e( 'Fitur', 'mw-laundry' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#alur-wip' ) ); ?>"><?php esc_html_e( 'Alur Produksi', 'mw-laundry' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#perbandingan' ) ); ?>"><?php esc_html_e( 'Keunggulan', 'mw-laundry' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#harga' ) ); ?>"><?php esc_html_e( 'Harga', 'mw-laundry' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/dokumentasi/' ) ); ?>"><?php esc_html_e( 'Dokumentasi', 'mw-laundry' ); ?></a></li>
						<li><a href="<?php echo esc_url( mwl_blog_get_home_url() ); ?>"><?php esc_html_e( 'Blog', 'mw-laundry' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#faq' ) ); ?>"><?php esc_html_e( 'FAQ', 'mw-laundry' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</nav>

			<div class="mwl-header-actions">
				<?php if ( '' !== $demo_url ) : ?>
					<a href="<?php echo esc_url( $demo_url ); ?>" class="mwl-nav-login" data-mwl-guest-only<?php echo $is_mwl_logged_in ? ' hidden' : ''; ?>>
						<?php esc_html_e( 'Masuk', 'mw-laundry' ); ?>
					</a>
					<a href="<?php echo esc_url( $demo_url ); ?>" class="mwl-btn mwl-btn-header-cta mwl-btn-sm" data-mwl-auth-only<?php echo $is_mwl_logged_in ? '' : ' hidden'; ?>>
						<?php echo mwl_svg_icon( 'layers', 'mwl-icon-sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php esc_html_e( 'Kunjungi Dashboard', 'mw-laundry' ); ?></span>
					</a>
				<?php endif; ?>
				<a href="<?php echo esc_url( $demo_tab_url ); ?>" class="mwl-btn mwl-btn-header-cta mwl-btn-sm" data-mwl-guest-only<?php echo $is_mwl_logged_in ? ' hidden' : ''; ?>>
					<?php echo esc_html( mwl_text( 'header_cta_label', __( 'Coba Gratis', 'mw-laundry' ) ) ); ?>
				</a>
				<button type="button" class="mwl-menu-toggle" aria-expanded="false" aria-controls="mwl-mobile-drawer" aria-label="<?php esc_attr_e( 'Buka Menu', 'mw-laundry' ); ?>">
					<?php echo mwl_svg_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			</div>
		</div>
	</div>

	<div id="mwl-mobile-drawer" class="mwl-mobile-drawer" hidden>
		<nav aria-label="<?php esc_attr_e( 'Navigasi Mobile', 'mw-laundry' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'mwl-mobile-nav-list',
						'depth'          => 1,
					)
				);
			} else {
				?>
				<ul class="mwl-mobile-nav-list">
					<li><a href="<?php echo esc_url( home_url( '/#fitur' ) ); ?>"><?php esc_html_e( 'Fitur', 'mw-laundry' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#alur-wip' ) ); ?>"><?php esc_html_e( 'Alur Produksi', 'mw-laundry' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#perbandingan' ) ); ?>"><?php esc_html_e( 'Keunggulan', 'mw-laundry' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#harga' ) ); ?>"><?php esc_html_e( 'Harga', 'mw-laundry' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/dokumentasi/' ) ); ?>"><?php esc_html_e( 'Dokumentasi', 'mw-laundry' ); ?></a></li>
					<li><a href="<?php echo esc_url( mwl_blog_get_home_url() ); ?>"><?php esc_html_e( 'Blog', 'mw-laundry' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#faq' ) ); ?>"><?php esc_html_e( 'FAQ', 'mw-laundry' ); ?></a></li>
				</ul>
				<?php
			}
			?>
			<div class="mwl-mobile-actions">
				<?php if ( '' !== $demo_url ) : ?>
					<a href="<?php echo esc_url( $demo_url ); ?>" class="mwl-btn mwl-btn-outline mwl-btn-block" data-mwl-guest-only<?php echo $is_mwl_logged_in ? ' hidden' : ''; ?>>
						<?php esc_html_e( 'Masuk Aplikasi', 'mw-laundry' ); ?>
					</a>
					<a href="<?php echo esc_url( $demo_url ); ?>" class="mwl-btn mwl-btn-primary mwl-btn-block" data-mwl-auth-only<?php echo $is_mwl_logged_in ? '' : ' hidden'; ?>>
						<?php echo mwl_svg_icon( 'layers', 'mwl-icon-sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php esc_html_e( 'Kunjungi Dashboard', 'mw-laundry' ); ?></span>
					</a>
				<?php endif; ?>
				<a href="<?php echo esc_url( $demo_tab_url ); ?>" class="mwl-btn mwl-btn-primary mwl-btn-block" data-mwl-guest-only<?php echo $is_mwl_logged_in ? ' hidden' : ''; ?>>
					<?php echo esc_html( mwl_text( 'header_cta_label', __( 'Coba Gratis', 'mw-laundry' ) ) ); ?>
				</a>
			</div>
		</nav>
	</div>
</header>
