<?php
/**
 * Elementor Free Integration (100% Optional, Fail-Safe & Full Visual Editability).
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

/**
 * Check whether a post/page is built with Elementor.
 *
 * @param int $post_id Optional post ID.
 * @return bool
 */
function mwl_is_elementor( $post_id = 0 ) {
	if ( ! defined( 'ELEMENTOR_VERSION' ) ) {
		return false;
	}
	$pid = $post_id ? (int) $post_id : (int) get_queried_object_id();
	if ( $pid <= 0 ) {
		return false;
	}
	return 'builder' === get_post_meta( $pid, '_elementor_edit_mode', true );
}

/**
 * Safely resolve Elementor MEDIA control URL at 'full' resolution.
 *
 * @param mixed  $media    Elementor media control array (id, url).
 * @param string $fallback Fallback image URL.
 * @return string
 */
function mwl_elementor_media_url( $media, $fallback = '' ) {
	$url = '';
	if ( is_array( $media ) ) {
		if ( ! empty( $media['id'] ) ) {
			$full = wp_get_attachment_image_url( (int) $media['id'], 'full' );
			if ( $full ) {
				$url = (string) $full;
			}
		}
		if ( '' === $url && ! empty( $media['url'] ) ) {
			$url = (string) $media['url'];
		}
	}
	if ( '' === $url ) {
		$url = (string) $fallback;
	}
	// Seamlessly upgrade legacy theme mockup .jpg URLs saved in Elementor DB to .webp when available.
	if ( preg_match( '#/assets/images/mockups/([a-z0-9_-]+)\.jpg$#i', $url, $m ) ) {
		$webp_file = MWL_DIR . '/assets/images/mockups/' . $m[1] . '.webp';
		if ( file_exists( $webp_file ) ) {
			$url = preg_replace( '/\.jpg$/i', '.webp', $url );
		}
	}
	return $url;
}

/**
 * Declare Elementor theme support.
 */
function mwl_elementor_theme_support() {
	add_theme_support( 'elementor' );
}
add_action( 'after_setup_theme', 'mwl_elementor_theme_support' );

/**
 * Add helper body class when rendering an Elementor builder page.
 *
 * @param array $classes Body classes.
 * @return array
 */
function mwl_elementor_body_classes( $classes ) {
	if ( is_singular() && mwl_is_elementor() ) {
		$classes[] = 'mwl-is-elementor';
	}
	return $classes;
}
add_filter( 'body_class', 'mwl_elementor_body_classes' );

/**
 * Ensure theme styles & interactive scripts are loaded inside Elementor Live Preview iframe
 * (NEVER on elementor/editor/after_enqueue_styles so the left Elementor Admin panel stays clean).
 */
function mwl_elementor_preview_styles() {
	wp_enqueue_style( 'mw-laundry-style', MWL_URI . '/assets/css/theme.css', array(), MWL_VERSION );
}
add_action( 'elementor/preview/enqueue_styles', 'mwl_elementor_preview_styles' );

function mwl_elementor_preview_scripts() {
	wp_enqueue_script( 'mw-laundry-script', MWL_URI . '/assets/js/theme.js', array( 'jquery' ), MWL_VERSION, true );
}
add_action( 'elementor/preview/enqueue_scripts', 'mwl_elementor_preview_scripts' );

/**
 * Sync Elementor global CSS variables with MW Laundry theme tokens on frontend & preview.
 */
function mwl_elementor_sync_tokens_css() {
	$css = ':root{--e-global-color-primary:var(--mwl-primary,#0284C7);--e-global-color-secondary:var(--mwl-secondary,#14B8A6);--e-global-color-text:var(--mwl-text,#0B132B);--e-global-color-accent:var(--mwl-accent,#F97316);}';
	wp_add_inline_style( 'mw-laundry-style', $css );
}
add_action( 'elementor/frontend/after_enqueue_styles', 'mwl_elementor_sync_tokens_css', 20 );

/**
 * Register MW Laundry widget category placed prominently in Elementor panel.
 *
 * @param \Elementor\Elements_Manager $elements_manager Elements manager.
 */
function mwl_elementor_register_category( $elements_manager ) {
	$elements_manager->add_category(
		'mw-laundry',
		array(
			'title' => __( 'MW Laundry (Beranda & POS)', 'mw-laundry' ),
			'icon'  => 'eicon-apps',
		)
	);
}
add_action( 'elementor/elements/categories_registered', 'mwl_elementor_register_category' );

/**
 * Register custom Elementor Free widgets.
 *
 * @param \Elementor\Widgets_Manager $widgets_manager Widgets manager.
 */
function mwl_elementor_register_widgets( $widgets_manager ) {
	if ( ! class_exists( '\Elementor\Widget_Base' ) ) {
		return;
	}

	$widget_files = array(
		MWL_DIR . '/inc/elementor/widgets/class-mwl-hero-widget.php'     => 'MWL_Elementor_Hero_Widget',
		MWL_DIR . '/inc/elementor/widgets/class-mwl-compare-widget.php'  => 'MWL_Elementor_Compare_Widget',
		MWL_DIR . '/inc/elementor/widgets/class-mwl-wip-widget.php'      => 'MWL_Elementor_WIP_Widget',
		MWL_DIR . '/inc/elementor/widgets/class-mwl-features-widget.php' => 'MWL_Elementor_Features_Widget',
		MWL_DIR . '/inc/elementor/widgets/class-mwl-pricing-widget.php'  => array( 'MWL_Elementor_Pricing_Calculator_Widget', 'MWL_Elementor_Pricing_Widget' ),
		MWL_DIR . '/inc/elementor/widgets/class-mwl-faq-cta-widget.php'  => array( 'MWL_Elementor_FAQ_Widget', 'MWL_Elementor_CTA_Widget' ),
	);

	foreach ( $widget_files as $file => $classes ) {
		if ( ! file_exists( $file ) ) {
			continue;
		}
		require_once $file;
		foreach ( (array) $classes as $class_name ) {
			if ( class_exists( $class_name ) ) {
				$widgets_manager->register( new $class_name() );
			}
		}
	}
}
add_action( 'elementor/widgets/register', 'mwl_elementor_register_widgets' );
