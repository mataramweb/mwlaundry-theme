<?php
/**
 * Single Post Template.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="mwl-main mwl-section">
	<div class="mwl-container mwl-container-narrow">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'mwl-card mwl-single-article' ); ?>>
				<header class="mwl-single-header">
					<div class="mwl-post-meta"><?php echo esc_html( get_the_date() ); ?></div>
					<h1 class="mwl-page-title"><?php the_title(); ?></h1>
				</header>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="mwl-single-thumb">
						<?php the_post_thumbnail( 'large', array( 'fetchpriority' => 'high', 'loading' => 'eager' ) ); ?>
					</div>
				<?php endif; ?>
				<div class="mwl-entry-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
