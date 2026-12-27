<?php
/**
 * Connected JSON-LD @graph Schema (SEO & GEO).
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

/**
 * Output connected JSON-LD @graph when no major SEO plugin is handling it.
 */
function mwl_output_json_ld() {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) {
		return;
	}

	$site_url  = trailingslashit( home_url( '/' ) );
	$site_name = get_bloginfo( 'name' );

	$graph = array(
		array(
			'@type' => 'WebSite',
			'@id'   => $site_url . '#website',
			'url'   => $site_url,
			'name'  => $site_name,
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => $site_url . '?s={search_term_string}',
				'query-input' => 'required name=search_term_string',
			),
		),
		array(
			'@type'       => 'SoftwareApplication',
			'@id'         => $site_url . '#software',
			'name'        => $site_name,
			'applicationCategory' => 'BusinessApplication',
			'operatingSystem'     => 'Android, Web',
			'url'         => $site_url,
			'description' => get_bloginfo( 'description' ),
		),
	);

	$payload = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'mwl_output_json_ld', 25 );
