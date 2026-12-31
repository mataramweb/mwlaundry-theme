<?php
/**
 * Search Results Template.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

get_header();

global $wp_query;
$query_text  = get_search_query();
$total_found = isset( $wp_query->found_posts ) ? (int) $wp_query->found_posts : 0;

$hero_title = '' !== $query_text
	/* translators: %s: search keyword */
	? sprintf( __( 'Hasil pencarian: "%s"', 'mw-laundry' ), esc_html( $query_text ) )
	: __( 'Pencarian Artikel', 'mw-laundry' );

$hero_desc = $total_found > 0
	/* translators: %d: number of matching posts */
	? sprintf( _n( 'Ditemukan %d artikel yang relevan dengan kata kunci Anda.', 'Ditemukan %d artikel yang relevan dengan kata kunci Anda.', $total_found, 'mw-laundry' ), $total_found )
	: __( 'Tidak ditemukan artikel yang cocok. Coba kata kunci lain atau pilih kategori di bawah.', 'mw-laundry' );

get_template_part(
	'template-parts/blog',
	'archive-shell',
	array(
		'eyebrow'       => __( 'Pencarian Blog', 'mw-laundry' ),
		'title'         => $hero_title,
		'description'   => $hero_desc,
		'show_featured' => false,
	)
);

get_footer();
