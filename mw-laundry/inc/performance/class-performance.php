<?php
/**
 * Performance & Core Web Vitals Optimizations.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

/**
 * Remove emoji scripts and unnecessary head bloat.
 */
function mwl_cleanup_head_bloat() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
}
add_action( 'init', 'mwl_cleanup_head_bloat' );

/**
 * Preload primary local font for fast FCP/LCP.
 */
function mwl_preload_local_fonts() {
	$font_url = MWL_URI . '/assets/fonts/plus-jakarta-sans/plus-jakarta-sans-latin.woff2';
	echo '<link rel="preload" href="' . esc_url( $font_url ) . '" as="font" type="font/woff2" crossorigin="anonymous" />' . "\n";
}
add_action( 'wp_head', 'mwl_preload_local_fonts', 2 );

/**
 * Ensure header logo never steals fetchpriority="high" from hero LCP image.
 *
 * @param array $attr Logo image attributes.
 * @return array
 */
function mwl_deprioritize_header_logo( $attr ) {
	if ( isset( $attr['fetchpriority'] ) ) {
		unset( $attr['fetchpriority'] );
	}
	$attr['decoding'] = 'async';
	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'mwl_deprioritize_header_logo', 20 );
