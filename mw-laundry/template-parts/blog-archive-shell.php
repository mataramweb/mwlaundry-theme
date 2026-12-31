<?php
/**
 * Shared Editorial Archive Shell for Blog Home, Category/Tag/Author Archives, and Search.
 *
 * Accepts optional $args:
 * - eyebrow       (string)
 * - title         (string)
 * - description   (string)
 * - show_featured (bool)
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

$args = isset( $args ) && is_array( $args ) ? $args : array();

$eyebrow       = ! empty( $args['eyebrow'] ) ? $args['eyebrow'] : __( 'Blog & Panduan Bisnis Laundry', 'mw-laundry' );
$hero_title    = ! empty( $args['title'] ) ? $args['title'] : __( 'Artikel & Tips Kelola Usaha Laundry', 'mw-laundry' );
$hero_desc     = isset( $args['description'] ) ? $args['description'] : __( 'Strategi operasional, hitung HPP & margin, manajemen karyawan, hingga panduan digitalisasi outlet laundry modern.', 'mw-laundry' );
$show_featured = ! empty( $args['show_featured'] ) && ! is_paged();

$blog_home_url = mwl_blog_get_home_url();
$current_cat   = is_category() ? get_queried_object_id() : 0;
$categories    = get_categories(
	array(
		'orderby'    => 'count',
		'order'      => 'DESC',
		'hide_empty' => true,
		'number'     => 8,
	)
);
$demo_url      = add_query_arg( 'tab', 'demo', get_theme_mod( 'mwl_demo_url', 'https://app.mwlaundry.id' ) );
?>
<main id="main-content" class="mwl-main mwl-blog-main">
	<!-- Editorial Hero -->
	<section class="mwl-blog-hero mwl-zigzag-bottom">
		<div class="mwl-container">
			<div class="mwl-blog-hero-inner">
				<div>
					<span class="mwl-blog-eyebrow">
						<?php echo mwl_blog_icon( 'book' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( $eyebrow ); ?></span>
					</span>
					<h1 class="mwl-blog-hero-title"><?php echo wp_kses_post( $hero_title ); ?></h1>
					<?php if ( '' !== trim( (string) $hero_desc ) ) : ?>
						<p class="mwl-blog-hero-desc"><?php echo esc_html( wp_strip_all_tags( $hero_desc ) ); ?></p>
					<?php endif; ?>
				</div>

				<form role="search" method="get" class="mwl-blog-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<input type="hidden" name="post_type" value="post" />
					<span class="mwl-blog-search-icon" aria-hidden="true">
						<?php echo mwl_blog_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
					<label class="mwl-skip-link" for="mwl-blog-search-field"><?php esc_html_e( 'Cari artikel laundry', 'mw-laundry' ); ?></label>
					<input
						id="mwl-blog-search-field"
						type="search"
						class="mwl-blog-search-input"
						name="s"
						value="<?php echo esc_attr( get_search_query() ); ?>"
						placeholder="<?php esc_attr_e( 'Cari tips HPP, promo, mesin, SOP...', 'mw-laundry' ); ?>"
					/>
					<button type="submit" class="mwl-blog-search-btn"><?php esc_html_e( 'Cari', 'mw-laundry' ); ?></button>
				</form>
			</div>

			<?php if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
				<nav class="mwl-blog-filter-bar" aria-label="<?php esc_attr_e( 'Filter Kategori Artikel', 'mw-laundry' ); ?>">
					<a href="<?php echo esc_url( $blog_home_url ); ?>" class="mwl-blog-pill<?php echo ( is_home() && 0 === $current_cat ) ? ' is-active' : ''; ?>">
						<?php esc_html_e( 'Semua Artikel', 'mw-laundry' ); ?>
					</a>
					<?php foreach ( $categories as $cat ) : ?>
						<a
							href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"
							class="mwl-blog-pill<?php echo ( $current_cat === (int) $cat->term_id ) ? ' is-active' : ''; ?>"
						>
							<span><?php echo esc_html( $cat->name ); ?></span>
							<span class="mwl-blog-pill-count"><?php echo esc_html( (string) $cat->count ); ?></span>
						</a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
		</div>
	</section>

	<!-- Articles Listing -->
	<section class="mwl-blog-section">
		<div class="mwl-container">
			<?php if ( have_posts() ) : ?>
				<?php
				$post_index = 0;
				$grid_open  = false;

				while ( have_posts() ) :
					the_post();
					++$post_index;

					if ( $show_featured && 1 === $post_index ) :
						$feat_cat  = mwl_blog_primary_category();
						$feat_read = mwl_blog_reading_time();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'mwl-blog-featured' ); ?>>
							<a href="<?php the_permalink(); ?>" class="mwl-blog-featured-media" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
								<?php
								if ( has_post_thumbnail() ) {
									the_post_thumbnail(
										'large',
										array(
											'fetchpriority' => 'high',
											'loading'       => 'eager',
										)
									);
								} else {
									echo mwl_blog_placeholder_thumb( $feat_cat ? $feat_cat->name : '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								}
								?>
							</a>
							<div class="mwl-blog-featured-body">
								<span class="mwl-blog-featured-badge">
									<?php esc_html_e( 'ARTIKEL TERBARU', 'mw-laundry' ); ?>
								</span>
								<div class="mwl-blog-card-top">
									<?php if ( $feat_cat ) : ?>
										<a href="<?php echo esc_url( get_category_link( $feat_cat->term_id ) ); ?>" class="mwl-blog-card-cat">
											<?php echo esc_html( $feat_cat->name ); ?>
										</a>
									<?php endif; ?>
									<span class="mwl-blog-card-read">
										<?php echo mwl_blog_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<span><?php echo esc_html( $feat_read . ' menit baca' ); ?></span>
									</span>
								</div>
								<h2 class="mwl-blog-featured-title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h2>
								<p class="mwl-blog-featured-excerpt">
									<?php echo esc_html( wp_trim_words( get_the_excerpt(), 30, '…' ) ); ?>
								</p>
								<div class="mwl-blog-card-footer">
									<time class="mwl-blog-card-date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
										<?php echo mwl_blog_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<span><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></span>
									</time>
									<a href="<?php the_permalink(); ?>" class="mwl-blog-card-more">
										<span><?php esc_html_e( 'Baca Selengkapnya', 'mw-laundry' ); ?></span>
										<?php echo mwl_blog_icon( 'arrow-r' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</a>
								</div>
							</div>
						</article>
						<?php
						continue;
					endif;

					if ( ! $grid_open ) :
						echo '<div class="mwl-blog-grid">';
						$grid_open = true;
					endif;

					get_template_part( 'template-parts/blog', 'card' );
				endwhile;

				if ( $grid_open ) :
					echo '</div>';
				endif;
				?>

				<div class="mwl-blog-pagination">
					<?php
					the_posts_pagination(
						array(
							'mid_size'  => 2,
							'prev_text' => '&larr; ' . __( 'Sebelumnya', 'mw-laundry' ),
							'next_text' => __( 'Berikutnya', 'mw-laundry' ) . ' &rarr;',
						)
					);
					?>
				</div>
			<?php else : ?>
				<div class="mwl-blog-empty">
					<div class="mwl-blog-empty-ico" aria-hidden="true">
						<?php echo mwl_blog_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
					<h2><?php esc_html_e( 'Artikel belum ditemukan', 'mw-laundry' ); ?></h2>
					<p>
						<?php
						if ( is_search() ) {
							esc_html_e( 'Coba gunakan kata kunci lain yang lebih umum, atau jelajahi semua artikel dan tools gratis kami di bawah ini.', 'mw-laundry' );
						} else {
							esc_html_e( 'Belum ada artikel yang dipublikasikan pada kategori ini. Silakan kembali lagi nanti atau coba tools gratis kami.', 'mw-laundry' );
						}
						?>
					</p>
					<div class="mwl-blog-empty-actions">
						<a href="<?php echo esc_url( $blog_home_url ); ?>" class="mwl-btn mwl-btn-primary mwl-btn-sm">
							<?php esc_html_e( 'Lihat Semua Artikel', 'mw-laundry' ); ?>
						</a>
						<a href="<?php echo esc_url( home_url( '/kalkulator-hpp-laundry/' ) ); ?>" class="mwl-btn mwl-btn-outline mwl-btn-sm">
							<?php esc_html_e( 'Kalkulator HPP Gratis', 'mw-laundry' ); ?>
						</a>
					</div>
				</div>
			<?php endif; ?>

			<!-- Bottom MW Laundry POS CTA Banner -->
			<aside class="mwl-blog-banner">
				<div class="mwl-blog-banner-copy">
					<span class="mwl-blog-banner-kicker">MW LAUNDRY POS • CLOUD &amp; ANDROID</span>
					<h2><?php esc_html_e( 'Siap Naik Kelas dengan Sistem Kasir Laundry Modern?', 'mw-laundry' ); ?></h2>
					<p><?php esc_html_e( 'Kelola kasir kiloan & satuan, tracking WIP 5 tahap, manajemen rak QR, cetak printer thermal 58mm, dan kirim nota WhatsApp otomatis.', 'mw-laundry' ); ?></p>
				</div>
				<div class="mwl-blog-banner-actions">
					<a href="<?php echo esc_url( $demo_url ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-btn mwl-btn-accent">
						<?php esc_html_e( 'Coba Demo Gratis ↗', 'mw-laundry' ); ?>
					</a>
					<a href="<?php echo esc_url( home_url( '/kalkulator-hpp-laundry/' ) ); ?>" class="mwl-blog-btn-ghost">
						<?php esc_html_e( 'Kalkulator HPP Gratis', 'mw-laundry' ); ?>
					</a>
				</div>
			</aside>
		</div>
	</section>
</main>
