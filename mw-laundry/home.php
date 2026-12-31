<?php
/**
 * Blog Home / Posts Page Template.
 *
 * Used automatically by WordPress for the designated Posts Page (or blog listing)
 * without affecting front-page.php.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

get_header();

$posts_page_id = (int) get_option( 'page_for_posts' );
$blog_title    = ( $posts_page_id > 0 && get_the_title( $posts_page_id ) )
	? get_the_title( $posts_page_id )
	: __( 'Blog & Panduan Bisnis Laundry', 'mw-laundry' );

get_template_part(
	'template-parts/blog',
	'archive-shell',
	array(
		'eyebrow'       => __( 'MW Laundry Editorial • Insight & SOP', 'mw-laundry' ),
		'title'         => $blog_title,
		'description'   => __( 'Kumpulan panduan praktis, perhitungan HPP & BEP, SOP produksi anti tertukar, dan strategi scale-up untuk pemilik usaha laundry di Indonesia.', 'mw-laundry' ),
		'show_featured' => true,
	)
);

get_footer();
