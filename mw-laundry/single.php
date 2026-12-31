<?php
/**
 * Single Post Editorial Template (Reading Progress, Auto-TOC, Share, Related & Smart CTA).
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

get_header();

$demo_url      = add_query_arg( 'tab', 'demo', get_theme_mod( 'mwl_demo_url', 'https://app.mwlaundry.id' ) );
$blog_home_url = mwl_blog_get_home_url();
?>
<!-- Top Reading Progress Bar -->
<div class="mwl-blog-progress" aria-hidden="true">
	<div class="mwl-blog-progress-bar" data-mwl-reading-progress></div>
</div>

<main id="main-content" class="mwl-main mwl-single-wrap">
	<div class="mwl-container">
		<?php
		while ( have_posts() ) :
			the_post();

			$post_id     = get_the_ID();
			$read_mins   = mwl_blog_reading_time( $post_id );
			$primary_cat = mwl_blog_primary_category( $post_id );
			$categories  = get_the_category( $post_id );
			$tags        = get_the_tags( $post_id );
			$author_name = get_the_author();
			$author_init = strtoupper( mb_substr( trim( $author_name ? $author_name : 'MW' ), 0, 2 ) );
			$share_url   = get_permalink( $post_id );
			$share_title = get_the_title( $post_id );
			$wa_share    = 'https://wa.me/?text=' . rawurlencode( $share_title . ' — ' . $share_url );
			$fb_share    = 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $share_url );
			$x_share     = 'https://twitter.com/intent/tweet?text=' . rawurlencode( $share_title ) . '&url=' . rawurlencode( $share_url );
			$prev_post   = get_previous_post();
			$next_post   = get_next_post();
			$related     = mwl_blog_get_related_posts( $post_id, 3 );
			?>
			<!-- Breadcrumb -->
			<nav class="mwl-blog-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'mw-laundry' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'mw-laundry' ); ?></a>
				<span class="mwl-blog-breadcrumb-sep" aria-hidden="true">&rsaquo;</span>
				<a href="<?php echo esc_url( $blog_home_url ); ?>"><?php esc_html_e( 'Artikel', 'mw-laundry' ); ?></a>
				<?php if ( $primary_cat ) : ?>
					<span class="mwl-blog-breadcrumb-sep" aria-hidden="true">&rsaquo;</span>
					<a href="<?php echo esc_url( get_category_link( $primary_cat->term_id ) ); ?>"><?php echo esc_html( $primary_cat->name ); ?></a>
				<?php endif; ?>
				<span class="mwl-blog-breadcrumb-sep" aria-hidden="true">&rsaquo;</span>
				<span class="mwl-blog-breadcrumb-current"><?php echo esc_html( wp_trim_words( $share_title, 10, '…' ) ); ?></span>
			</nav>

			<div class="mwl-single-layout">
				<!-- Main Editorial Article Column -->
				<div>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'mwl-single-card' ); ?> data-mwl-article>
						<header class="mwl-single-head">
							<?php if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
								<div class="mwl-single-cats">
									<?php foreach ( $categories as $cat ) : ?>
										<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="mwl-blog-card-cat">
											<?php echo esc_html( $cat->name ); ?>
										</a>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>

							<h1 class="mwl-single-title"><?php the_title(); ?></h1>

							<div class="mwl-single-meta-bar">
								<div class="mwl-single-author">
									<span class="mwl-single-avatar" aria-hidden="true"><?php echo esc_html( $author_init ); ?></span>
									<div>
										<span class="mwl-single-author-name"><?php echo esc_html( $author_name ? $author_name : 'Tim Editorial MW Laundry' ); ?></span>
										<div class="mwl-single-meta-items">
											<span class="mwl-single-meta-item">
												<?php echo mwl_blog_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
												<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time>
											</span>
											<span aria-hidden="true">&bull;</span>
											<span class="mwl-single-meta-item">
												<?php echo mwl_blog_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
												<span><?php echo esc_html( $read_mins . ' menit baca' ); ?></span>
											</span>
										</div>
									</div>
								</div>

								<div class="mwl-share-group">
									<a href="<?php echo esc_url( $wa_share ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-share-btn mwl-share-btn--wa" aria-label="<?php esc_attr_e( 'Bagikan ke WhatsApp', 'mw-laundry' ); ?>">
										<?php echo mwl_blog_icon( 'wa' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<span>WhatsApp</span>
									</a>
									<button type="button" class="mwl-share-btn" data-mwl-copy-url="<?php echo esc_url( $share_url ); ?>">
										<?php echo mwl_blog_icon( 'link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<span data-mwl-copy-label><?php esc_html_e( 'Salin Link', 'mw-laundry' ); ?></span>
									</button>
								</div>
							</div>
						</header>

						<?php if ( has_post_thumbnail() ) : ?>
							<figure class="mwl-single-hero-img">
								<?php
								the_post_thumbnail(
									'large',
									array(
										'fetchpriority' => 'high',
										'loading'       => 'eager',
									)
								);
								$caption = get_the_post_thumbnail_caption();
								if ( $caption ) :
									?>
									<figcaption class="mwl-single-hero-caption"><?php echo esc_html( $caption ); ?></figcaption>
								<?php endif; ?>
							</figure>
						<?php endif; ?>

						<!-- Mobile Collapsible Table of Contents -->
						<div class="mwl-toc-mobile" data-mwl-toc-mobile>
							<button type="button" class="mwl-toc-mobile-btn" data-mwl-toc-toggle aria-expanded="false">
								<span style="display:inline-flex;align-items:center;gap:8px;">
									<?php echo mwl_blog_icon( 'list' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span><?php esc_html_e( 'Daftar Isi Artikel', 'mw-laundry' ); ?></span>
								</span>
								<span aria-hidden="true">&#9662;</span>
							</button>
							<div class="mwl-toc-mobile-body" data-mwl-toc-body hidden>
								<ul class="mwl-toc-list" data-mwl-toc-list="mobile"></ul>
							</div>
						</div>

						<!-- Main Prose Content -->
						<div class="mwl-prose" data-mwl-prose>
							<?php
							the_content();

							wp_link_pages(
								array(
									'before' => '<nav class="mwl-blog-pagination" aria-label="' . esc_attr__( 'Halaman Artikel', 'mw-laundry' ) . '">',
									'after'  => '</nav>',
								)
							);
							?>
						</div>

						<!-- Tags & Bottom Share Bar -->
						<footer class="mwl-single-footer-meta">
							<div class="mwl-single-tags">
								<?php if ( ! empty( $tags ) && ! is_wp_error( $tags ) ) : ?>
									<?php foreach ( $tags as $tag ) : ?>
										<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="mwl-single-tag">
											<?php echo mwl_blog_icon( 'tag' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span><?php echo esc_html( $tag->name ); ?></span>
										</a>
									<?php endforeach; ?>
								<?php endif; ?>
							</div>

							<div class="mwl-share-group">
								<span class="mwl-share-label"><?php esc_html_e( 'Bagikan:', 'mw-laundry' ); ?></span>
								<a href="<?php echo esc_url( $wa_share ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-share-btn mwl-share-btn--wa">WhatsApp</a>
								<a href="<?php echo esc_url( $fb_share ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-share-btn">Facebook</a>
								<a href="<?php echo esc_url( $x_share ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-share-btn">X</a>
								<button type="button" class="mwl-share-btn" data-mwl-copy-url="<?php echo esc_url( $share_url ); ?>">
									<span data-mwl-copy-label><?php esc_html_e( 'Salin Link', 'mw-laundry' ); ?></span>
								</button>
							</div>
						</footer>

						<!-- Smart Conversion CTA -->
						<aside class="mwl-single-cta">
							<div class="mwl-single-cta-kicker">MW LAUNDRY POS • CLOUD &amp; ANDROID</div>
							<h2><?php esc_html_e( 'Kelola Outlet Laundry Lebih Rapi Tanpa Nota Hilang', 'mw-laundry' ); ?></h2>
							<p><?php esc_html_e( 'Coba demo gratis MW Laundry POS — lengkap dengan kasir thermal 58mm, tracking produksi WIP 5 tahap, manajemen rak QR, dan notifikasi WhatsApp otomatis.', 'mw-laundry' ); ?></p>
							<div class="mwl-single-cta-actions">
								<a href="<?php echo esc_url( $demo_url ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-btn mwl-btn-accent mwl-btn-sm">
									<?php esc_html_e( 'Coba Demo Gratis ↗', 'mw-laundry' ); ?>
								</a>
								<a href="<?php echo esc_url( home_url( '/kalkulator-hpp-laundry/' ) ); ?>" class="mwl-blog-btn-ghost">
									<?php esc_html_e( 'Kalkulator HPP Gratis', 'mw-laundry' ); ?>
								</a>
								<a href="<?php echo esc_url( home_url( '/generator-nota-laundry/' ) ); ?>" class="mwl-blog-btn-ghost">
									<?php esc_html_e( 'Generator Nota Gratis', 'mw-laundry' ); ?>
								</a>
							</div>
						</aside>
					</article>

					<!-- Previous / Next Article Navigation -->
					<?php if ( $prev_post || $next_post ) : ?>
						<nav class="mwl-single-nav" aria-label="<?php esc_attr_e( 'Navigasi Artikel', 'mw-laundry' ); ?>">
							<?php if ( $prev_post ) : ?>
								<a href="<?php echo esc_url( get_permalink( $prev_post ) ); ?>" class="mwl-single-nav-link">
									<span class="mwl-single-nav-kicker">
										<?php echo mwl_blog_icon( 'arrow-l' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<span><?php esc_html_e( 'Artikel Sebelumnya', 'mw-laundry' ); ?></span>
									</span>
									<span class="mwl-single-nav-title"><?php echo esc_html( get_the_title( $prev_post ) ); ?></span>
								</a>
							<?php else : ?>
								<div></div>
							<?php endif; ?>

							<?php if ( $next_post ) : ?>
								<a href="<?php echo esc_url( get_permalink( $next_post ) ); ?>" class="mwl-single-nav-link mwl-single-nav-link--next">
									<span class="mwl-single-nav-kicker">
										<span><?php esc_html_e( 'Artikel Selanjutnya', 'mw-laundry' ); ?></span>
										<?php echo mwl_blog_icon( 'arrow-r' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</span>
									<span class="mwl-single-nav-title"><?php echo esc_html( get_the_title( $next_post ) ); ?></span>
								</a>
							<?php endif; ?>
						</nav>
					<?php endif; ?>
				</div>

				<!-- Sticky Editorial Sidebar -->
				<aside class="mwl-single-sidebar" aria-label="<?php esc_attr_e( 'Sidebar Artikel', 'mw-laundry' ); ?>">
					<!-- Auto Table of Contents (shown automatically when >= 2 H2/H3 exist) -->
					<div class="mwl-side-card mwl-side-toc-card" data-mwl-toc-desktop hidden>
						<h2 class="mwl-side-heading">
							<?php echo mwl_blog_icon( 'list' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php esc_html_e( 'Daftar Isi', 'mw-laundry' ); ?></span>
						</h2>
						<ul class="mwl-toc-list" data-mwl-toc-list="desktop"></ul>
					</div>

					<!-- Compact Product CTA Card -->
					<div class="mwl-side-card mwl-side-promo">
						<span class="mwl-side-promo-badge">MW LAUNDRY POS</span>
						<h3><?php esc_html_e( 'Kasir Laundry Cloud + Tracking Rak QR', 'mw-laundry' ); ?></h3>
						<p><?php esc_html_e( 'Atur order kiloan & satuan, kirim nota WA otomatis, dan pantau omzet semua cabang dari HP.', 'mw-laundry' ); ?></p>
						<a href="<?php echo esc_url( $demo_url ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-btn mwl-btn-accent mwl-btn-sm">
							<?php esc_html_e( 'Coba Demo Gratis ↗', 'mw-laundry' ); ?>
						</a>
					</div>

					<!-- Free Laundry Tools Card -->
					<div class="mwl-side-card">
						<h2 class="mwl-side-heading">
							<?php echo mwl_blog_icon( 'book' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php esc_html_e( 'Tools Gratis Laundry', 'mw-laundry' ); ?></span>
						</h2>
						<ul class="mwl-side-tools">
							<li>
								<a href="<?php echo esc_url( home_url( '/kalkulator-hpp-laundry/' ) ); ?>">
									<span><?php esc_html_e( 'Kalkulator HPP & Margin', 'mw-laundry' ); ?></span>
									<?php echo mwl_blog_icon( 'arrow-r' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							</li>
							<li>
								<a href="<?php echo esc_url( home_url( '/generator-nota-laundry/' ) ); ?>">
									<span><?php esc_html_e( 'Generator Nota Thermal', 'mw-laundry' ); ?></span>
									<?php echo mwl_blog_icon( 'arrow-r' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							</li>
							<li>
								<a href="<?php echo esc_url( home_url( '/kalkulator-bep-laundry/' ) ); ?>">
									<span><?php esc_html_e( 'Kalkulator Modal & BEP', 'mw-laundry' ); ?></span>
									<?php echo mwl_blog_icon( 'arrow-r' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							</li>
						</ul>
					</div>
				</aside>
			</div>

			<!-- Related Articles -->
			<?php if ( $related->have_posts() ) : ?>
				<section class="mwl-related-section" aria-label="<?php esc_attr_e( 'Artikel Terkait', 'mw-laundry' ); ?>">
					<div class="mwl-related-head">
						<h2><?php esc_html_e( 'Artikel Terkait Lainnya', 'mw-laundry' ); ?></h2>
						<a href="<?php echo esc_url( $blog_home_url ); ?>" class="mwl-related-all">
							<span><?php esc_html_e( 'Lihat Semua Artikel', 'mw-laundry' ); ?></span>
							<?php echo mwl_blog_icon( 'arrow-r' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</div>
					<div class="mwl-blog-grid">
						<?php
						while ( $related->have_posts() ) :
							$related->the_post();
							get_template_part( 'template-parts/blog', 'card' );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				</section>
			<?php endif; ?>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
