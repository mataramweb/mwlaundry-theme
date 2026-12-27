<?php
/**
 * Front Page Template.
 *
 * Renders Elementor content if the static front page is built with Elementor;
 * otherwise renders the native MW Laundry POS landing page.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

get_header();

$mwl_is_elementor = false;
if ( is_page() && defined( 'ELEMENTOR_VERSION' ) ) {
	$mwl_post_id      = get_queried_object_id();
	$mwl_edit_mode    = get_post_meta( $mwl_post_id, '_elementor_edit_mode', true );
	$mwl_is_elementor = ( 'builder' === $mwl_edit_mode );
}

if ( $mwl_is_elementor ) {
	?>
	<main id="main-content" class="mwl-main mwl-elementor-main">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</main>
	<?php
} else {
	get_template_part( 'template-parts/landing', 'home' );
}

get_footer();
