<?php
/**
 * Reusable Editorial Blog Card Partial.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

$post_id      = get_the_ID();
$primary_cat  = mwl_blog_primary_category( $post_id );
$read_mins    = mwl_blog_reading_time( $post_id );
$excerpt_text = wp_trim_words( get_the_excerpt(), 20, '…' );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'mwl-blog-card' ); ?>>
	<a href="<?php the_permalink(); ?>" class="mwl-blog-card-media" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail(
				'medium_large',
				array(
					'loading'  => 'lazy',
					'decoding' => 'async',
				)
			);
		} else {
			echo mwl_blog_placeholder_thumb( $primary_cat ? $primary_cat->name : '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>
	</a>

	<div class="mwl-blog-card-body">
		<div class="mwl-blog-card-top">
			<?php if ( $primary_cat ) : ?>
				<a href="<?php echo esc_url( get_category_link( $primary_cat->term_id ) ); ?>" class="mwl-blog-card-cat">
					<?php echo esc_html( $primary_cat->name ); ?>
				</a>
			<?php else : ?>
				<span class="mwl-blog-card-cat"><?php esc_html_e( 'Artikel', 'mw-laundry' ); ?></span>
			<?php endif; ?>

			<span class="mwl-blog-card-read">
				<?php echo mwl_blog_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span><?php echo esc_html( $read_mins . ' mnt' ); ?></span>
			</span>
		</div>

		<h2 class="mwl-blog-card-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<p class="mwl-blog-card-excerpt"><?php echo esc_html( $excerpt_text ); ?></p>

		<div class="mwl-blog-card-footer">
			<time class="mwl-blog-card-date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
				<?php echo mwl_blog_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span><?php echo esc_html( get_the_date( 'j M Y' ) ); ?></span>
			</time>
			<a href="<?php the_permalink(); ?>" class="mwl-blog-card-more">
				<span><?php esc_html_e( 'Baca', 'mw-laundry' ); ?></span>
				<?php echo mwl_blog_icon( 'arrow-r' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>
	</div>
</article>
