<?php
/**
 * Main Index / Blog Archive Template.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="mwl-main mwl-section">
	<div class="mwl-container">
		<header class="mwl-archive-header">
			<h1 class="mwl-page-title">
				<?php
				if ( is_home() && ! is_front_page() ) {
					single_post_title();
				} elseif ( is_archive() ) {
					the_archive_title();
				} elseif ( is_search() ) {
					/* translators: %s: search query */
					printf( esc_html__( 'Hasil pencarian: %s', 'mw-laundry' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
				} else {
					bloginfo( 'name' );
				}
				?>
			</h1>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="mwl-post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'mwl-card mwl-post-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>" class="mwl-post-thumb">
								<?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
							</a>
						<?php endif; ?>
						<div class="mwl-post-body">
							<div class="mwl-post-meta"><?php echo esc_html( get_the_date() ); ?></div>
							<h2 class="mwl-post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p class="mwl-post-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<div class="mwl-pagination">
				<?php the_posts_pagination(); ?>
			</div>
		<?php else : ?>
			<div class="mwl-card mwl-empty-state">
				<p><?php esc_html_e( 'Belum ada artikel atau konten yang ditemukan.', 'mw-laundry' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
