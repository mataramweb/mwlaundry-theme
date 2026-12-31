<?php
/**
 * Main Index Fallback Template.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part(
	'template-parts/blog',
	'archive-shell',
	array(
		'eyebrow'       => __( 'MW Laundry Editorial', 'mw-laundry' ),
		'title'         => is_home() && ! is_front_page() ? single_post_title( '', false ) : get_bloginfo( 'name' ),
		'description'   => __( 'Artikel, SOP operasional, dan tips manajemen bisnis laundry modern dari tim MW Laundry.', 'mw-laundry' ),
		'show_featured' => is_home() && ! is_paged(),
	)
);

get_footer();
