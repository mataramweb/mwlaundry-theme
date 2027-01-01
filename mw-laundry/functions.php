<?php
/**
 * MW Laundry Theme Bootstrap.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

$mwl_theme   = wp_get_theme();
$mwl_version = $mwl_theme->get( 'Version' ) ? $mwl_theme->get( 'Version' ) : '1.0.0';

define( 'MWL_VERSION', $mwl_version );
define( 'MWL_DIR', get_template_directory() );
define( 'MWL_URI', get_template_directory_uri() );

/**
 * Setup theme supports, textdomain, and navigation menus.
 */
function mwl_theme_setup() {
	load_theme_textdomain( 'mw-laundry', MWL_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 48,
			'width'       => 180,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );

	register_nav_menus(
		array(
			'primary' => __( 'Menu Utama Header', 'mw-laundry' ),
			'footer'  => __( 'Menu Footer', 'mw-laundry' ),
		)
	);
}
add_action( 'after_setup_theme', 'mwl_theme_setup' );

/**
 * Enqueue frontend styles and scripts.
 */
function mwl_enqueue_assets() {
	wp_enqueue_style(
		'mw-laundry-style',
		MWL_URI . '/assets/css/theme.css',
		array(),
		MWL_VERSION
	);

	// Dynamic Customizer CSS variables.
	$primary   = sanitize_hex_color( get_theme_mod( 'mwl_primary_color', '#0284C7' ) );
	$secondary = sanitize_hex_color( get_theme_mod( 'mwl_secondary_color', '#14B8A6' ) );
	$accent    = sanitize_hex_color( get_theme_mod( 'mwl_accent_color', '#F97316' ) );
	$bg        = sanitize_hex_color( get_theme_mod( 'mwl_bg_color', '#F0F9FF' ) );
	$footer_bg = sanitize_hex_color( get_theme_mod( 'mwl_footer_bg_color', '#0B132B' ) );
	$container = absint( get_theme_mod( 'mwl_container_width', 1200 ) );
	if ( $container < 960 || $container > 1440 ) {
		$container = 1200;
	}

	$inline_css = sprintf(
		':root{--mwl-primary:%s;--mwl-secondary:%s;--mwl-accent:%s;--mwl-bg:%s;--mwl-footer-bg:%s;--mwl-container:%dpx;}',
		$primary ? $primary : '#0284C7',
		$secondary ? $secondary : '#14B8A6',
		$accent ? $accent : '#F97316',
		$bg ? $bg : '#F0F9FF',
		$footer_bg ? $footer_bg : '#0B132B',
		$container
	);
	wp_add_inline_style( 'mw-laundry-style', $inline_css );

	wp_enqueue_script(
		'mw-laundry-script',
		MWL_URI . '/assets/js/theme.js',
		array(),
		MWL_VERSION,
		true
	);
	wp_script_add_data( 'mw-laundry-script', 'defer', true );
}
add_action( 'wp_enqueue_scripts', 'mwl_enqueue_assets' );

/**
 * Auto-create the dedicated /dokumentasi/ page once so it is live immediately after theme update.
 */
function mwl_ensure_documentation_page() {
	if ( get_option( 'mwl_docs_page_created_v1' ) ) {
		return;
	}
	$existing = get_page_by_path( 'dokumentasi' );
	if ( ! $existing ) {
		$page_id = wp_insert_post(
			array(
				'post_title'   => __( 'Dokumentasi Aplikasi', 'mw-laundry' ),
				'post_name'    => 'dokumentasi',
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
			)
		);
		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', 'page-dokumentasi.php' );
		}
	}
	update_option( 'mwl_docs_page_created_v1', 1, true );
}
add_action( 'init', 'mwl_ensure_documentation_page', 20 );

/**
 * Auto-create the dedicated /fitur/ (Semua Fitur Lengkap) page once so the homepage CTA works immediately.
 */
function mwl_ensure_features_page() {
	if ( get_option( 'mwl_features_page_created_v1' ) ) {
		return;
	}
	$existing = get_page_by_path( 'fitur' );
	if ( ! $existing ) {
		$page_id = wp_insert_post(
			array(
				'post_title'   => __( 'Semua Fitur Lengkap MW Laundry POS', 'mw-laundry' ),
				'post_name'    => 'fitur',
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
			)
		);
		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', 'page-fitur.php' );
		}
	} else {
		update_post_meta( $existing->ID, '_wp_page_template', 'page-fitur.php' );
		if ( 'publish' !== $existing->post_status ) {
			wp_update_post(
				array(
					'ID'          => $existing->ID,
					'post_status' => 'publish',
				)
			);
		}
	}
	update_option( 'mwl_features_page_created_v1', 1, true );
}
add_action( 'init', 'mwl_ensure_features_page', 20 );

/**
 * One-time safe migration for existing Elementor Front Page (`_elementor_data`)
 * so saved `mwl_features_grid` repeater items hold the 6 distinct Retina PNGs,
 * badges, accents, titles, descriptions, and operational bullet points in Elementor Editor too.
 */
function mwl_migrate_front_page_features_widget_data() {
	if ( get_option( 'mwl_features_widget_migrated_v168' ) ) {
		return;
	}

	$front_id = (int) get_option( 'page_on_front', 0 );
	if ( $front_id <= 0 || ! function_exists( 'mwl_get_default_core_features' ) ) {
		update_option( 'mwl_features_widget_migrated_v168', 1, true );
		return;
	}

	$raw_json = get_post_meta( $front_id, '_elementor_data', true );
	if ( ! is_string( $raw_json ) || '' === trim( $raw_json ) ) {
		update_option( 'mwl_features_widget_migrated_v168', 1, true );
		return;
	}

	$tree = json_decode( $raw_json, true );
	if ( ! is_array( $tree ) ) {
		update_option( 'mwl_features_widget_migrated_v168', 1, true );
		return;
	}

	$defs    = mwl_get_default_core_features();
	$changed = false;
	$legacy_titles = array(
		'Kasir Split-Screen & Numpad Kg',
		'Manajemen Rak Anti-Hilang',
		'Antrean WhatsApp Anti-Blokir',
		'Portal Cek Cucian Pelanggan',
		'Laporan Laba Riil & Shift Kas',
		'Siap Migrasi Data Pelanggan',
		'Grup Member, Harga Khusus & Stempel',
	);

	$walk = function ( &$nodes ) use ( &$walk, $defs, $legacy_titles, &$changed ) {
		foreach ( $nodes as &$node ) {
			if ( ! is_array( $node ) ) {
				continue;
			}
			if ( isset( $node['elType'], $node['widgetType'] ) && 'widget' === $node['elType'] && 'mwl_features_grid' === $node['widgetType'] ) {
				if ( ! empty( $node['settings']['items'] ) && is_array( $node['settings']['items'] ) ) {
					foreach ( $node['settings']['items'] as $idx => &$it ) {
						if ( ! isset( $defs[ $idx ] ) || ! is_array( $it ) ) {
							continue;
						}
						$fb  = $defs[ $idx ];
						$bul = isset( $it['item_bullets'] ) ? trim( (string) $it['item_bullets'] ) : '';
						$bdg = isset( $it['item_badge'] ) ? trim( (string) $it['item_badge'] ) : '';
						$ttl = isset( $it['item_title'] ) ? trim( (string) $it['item_title'] ) : '';
						if ( '' === $bul || false !== strpos( $bul, 'Keunggulan operasional pertama' ) ) {
							$it['item_bullets'] = $fb['item_bullets'];
							$changed            = true;
						}
						if ( '' === $bdg || '01 · Fitur Operasional' === $bdg ) {
							$it['item_badge']  = $fb['item_badge'];
							$it['item_accent'] = $fb['item_accent'];
							$changed           = true;
						}
						if ( empty( $it['item_image']['id'] ) && ( empty( $it['item_image']['url'] ) || ( $idx > 0 && false !== strpos( (string) $it['item_image']['url'], 'feat-01-kasir-pos.png' ) ) ) ) {
							$it['item_image'] = array( 'url' => $fb['image_url'] );
							$changed          = true;
						}
						if ( in_array( $ttl, $legacy_titles, true ) ) {
							$it['item_title'] = $fb['item_title'];
							$it['item_desc']  = $fb['item_desc'];
							$changed          = true;
						}
					}
					unset( $it );
				}
			}
			if ( ! empty( $node['elements'] ) && is_array( $node['elements'] ) ) {
				$walk( $node['elements'] );
			}
		}
		unset( $node );
	};

	$walk( $tree );

	if ( $changed ) {
		$encoded = wp_json_encode( $tree, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
		if ( is_string( $encoded ) && '' !== $encoded ) {
			update_post_meta( $front_id, '_elementor_data', wp_slash( $encoded ) );
		}
	}

	update_option( 'mwl_features_widget_migrated_v168', 1, true );
}
add_action( 'init', 'mwl_migrate_front_page_features_widget_data', 25 );

/**
 * Automatically purge Elementor widget HTML cache, CSS cache, LiteSpeed/WP object cache,
 * and rewrite rules whenever MWL_VERSION changes after a theme update — so Beranda on
 * mwlaundry.id immediately renders the updated widget markup without stale cache.
 */
function mwl_purge_caches_on_version_change() {
	$stored_ver = (string) get_option( 'mwl_active_theme_ver', '' );
	if ( MWL_VERSION === $stored_ver ) {
		return;
	}

	update_option( 'mwl_active_theme_ver', MWL_VERSION, true );

	if ( function_exists( 'delete_post_meta_by_key' ) ) {
		delete_post_meta_by_key( '_elementor_element_cache' );
	}
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	if ( function_exists( 'wp_cache_flush' ) ) {
		wp_cache_flush();
	}
	do_action( 'litespeed_purge_all' );
	flush_rewrite_rules( false );
}
add_action( 'init', 'mwl_purge_caches_on_version_change', 30 );

/**
 * Auto-create the dedicated /kebijakan-privasi/ page once so it is live immediately after theme update.
 */
function mwl_ensure_privacy_policy_page() {
	if ( get_option( 'mwl_privacy_page_created_v1' ) ) {
		return;
	}
	$existing = get_page_by_path( 'kebijakan-privasi' );
	if ( ! $existing ) {
		$page_id = wp_insert_post(
			array(
				'post_title'   => __( 'Kebijakan Privasi', 'mw-laundry' ),
				'post_name'    => 'kebijakan-privasi',
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
			)
		);
		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', 'page-kebijakan-privasi.php' );
			update_option( 'wp_page_for_privacy_policy', (int) $page_id );
		}
	} else {
		update_post_meta( $existing->ID, '_wp_page_template', 'page-kebijakan-privasi.php' );
		if ( 'publish' !== $existing->post_status ) {
			wp_update_post(
				array(
					'ID'          => $existing->ID,
					'post_status' => 'publish',
				)
			);
		}
		update_option( 'wp_page_for_privacy_policy', (int) $existing->ID );
	}
	update_option( 'mwl_privacy_page_created_v1', 1, true );
}
add_action( 'init', 'mwl_ensure_privacy_policy_page', 20 );

/**
 * Auto-create the dedicated /syarat-ketentuan/ page once so Terms & Conditions is live immediately.
 */
function mwl_ensure_terms_page() {
	if ( get_option( 'mwl_terms_page_created_v1' ) ) {
		return;
	}
	$existing = get_page_by_path( 'syarat-ketentuan' );
	if ( ! $existing ) {
		$page_id = wp_insert_post(
			array(
				'post_title'   => __( 'Syarat & Ketentuan', 'mw-laundry' ),
				'post_name'    => 'syarat-ketentuan',
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
			)
		);
		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', 'page-syarat-ketentuan.php' );
		}
	} else {
		update_post_meta( $existing->ID, '_wp_page_template', 'page-syarat-ketentuan.php' );
		if ( 'publish' !== $existing->post_status ) {
			wp_update_post(
				array(
					'ID'          => $existing->ID,
					'post_status' => 'publish',
				)
			);
		}
	}
	update_option( 'mwl_terms_page_created_v1', 1, true );
}
add_action( 'init', 'mwl_ensure_terms_page', 20 );

/**
 * Load modular theme components.
 */
require_once MWL_DIR . '/inc/loader.php';
