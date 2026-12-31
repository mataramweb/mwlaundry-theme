<?php
/**
 * Archive Template (Category, Tag, Author, Date).
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

get_header();

$eyebrow = __( 'Arsip Artikel', 'mw-laundry' );
if ( is_category() ) {
	$eyebrow = __( 'Kategori Artikel', 'mw-laundry' );
} elseif ( is_tag() ) {
	$eyebrow = __( 'Topik / Tag', 'mw-laundry' );
} elseif ( is_author() ) {
	$eyebrow = __( 'Penulis Artikel', 'mw-laundry' );
} elseif ( is_date() ) {
	$eyebrow = __( 'Arsip Tanggal', 'mw-laundry' );
}

$archive_title = is_category() || is_tag() ? single_term_title( '', false ) : get_the_archive_title();
$archive_desc  = get_the_archive_description();
if ( '' === trim( (string) $archive_desc ) ) {
	$archive_desc = __( 'Jelajahi kumpulan artikel dan panduan praktis seputar operasional serta manajemen bisnis laundry modern.', 'mw-laundry' );
}

get_template_part(
	'template-parts/blog',
	'archive-shell',
	array(
		'eyebrow'       => $eyebrow,
		'title'         => $archive_title,
		'description'   => $archive_desc,
		'show_featured' => false,
	)
);

get_footer();
