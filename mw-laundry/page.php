<?php
/**
 * Standard Page Template (Auto Fullwidth when Edited with Elementor).
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( function_exists( 'mwl_is_elementor' ) && mwl_is_elementor() ) :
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
else :
	?>
	<main id="main-content" class="mwl-main mwl-section">
		<div class="mwl-container mwl-container-narrow">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'mwl-card mwl-single-article' ); ?>>
					<header class="mwl-single-header">
						<h1 class="mwl-page-title"><?php the_title(); ?></h1>
					</header>
					<div class="mwl-entry-content">
						<?php the_content(); ?>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
	</main>
	<?php
endif;

get_footer();
