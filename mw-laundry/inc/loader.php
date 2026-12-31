<?php
/**
 * Theme Module Loader.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

$mwl_modules = array(
	'/inc/helpers.php',
	'/inc/copywriting/class-copywriting-manager.php',
	'/inc/customizer/class-customizer.php',
	'/inc/performance/class-performance.php',
	'/inc/seo/class-seo-schema.php',
	'/inc/seo/class-agentic.php',
	'/inc/blog/class-blog-support.php',
	'/inc/tools/class-free-tools.php',
	'/inc/tracking/class-tracking-options.php',
	'/inc/elementor/class-elementor-support.php',
	'/inc/elementor/class-elementor-page-installer.php',
	'/inc/updater/class-github-updater.php',
);

foreach ( $mwl_modules as $mwl_file ) {
	$mwl_path = MWL_DIR . $mwl_file;
	if ( file_exists( $mwl_path ) ) {
		require_once $mwl_path;
	}
}
