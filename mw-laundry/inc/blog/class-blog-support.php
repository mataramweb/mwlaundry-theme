<?php
/**
 * Dedicated Blog & Article Module (Isolated Assets, Reading Time, TOC, Helpers).
 *
 * Loads CSS/JS strictly on blog, archive, search, and single post views so the
 * front page / landing page remains completely untouched.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

/**
 * Determine whether the current request is a blog/article view.
 *
 * @return bool
 */
function mwl_is_blog_view() {
	if ( is_front_page() && ! is_home() ) {
		return false;
	}

	return (
		is_home()
		|| is_singular( 'post' )
		|| is_category()
		|| is_tag()
		|| is_author()
		|| is_date()
		|| is_search()
	);
}

/**
 * Enqueue dedicated blog stylesheet and script ONLY on blog/article views.
 */
function mwl_enqueue_blog_assets() {
	if ( ! mwl_is_blog_view() ) {
		return;
	}

	wp_enqueue_style(
		'mw-laundry-blog',
		MWL_URI . '/assets/css/blog.css',
		array( 'mw-laundry-style' ),
		MWL_VERSION
	);

	wp_enqueue_script(
		'mw-laundry-blog',
		MWL_URI . '/assets/js/blog.js',
		array(),
		MWL_VERSION,
		true
	);
	wp_script_add_data( 'mw-laundry-blog', 'defer', true );
}
add_action( 'wp_enqueue_scripts', 'mwl_enqueue_blog_assets', 20 );

/**
 * Add body class on blog views for clean scoping.
 *
 * @param array $classes Existing body classes.
 * @return array
 */
function mwl_blog_body_class( $classes ) {
	if ( mwl_is_blog_view() ) {
		$classes[] = 'mwl-blog-view';
	}
	return $classes;
}
add_filter( 'body_class', 'mwl_blog_body_class' );

/**
 * Resolve the main Blog / Posts listing URL cleanly.
 *
 * @return string
 */
function mwl_blog_get_home_url() {
	$posts_page_id = (int) get_option( 'page_for_posts' );
	if ( $posts_page_id > 0 ) {
		$url = get_permalink( $posts_page_id );
		if ( $url ) {
			return $url;
		}
	}

	$archive_link = get_post_type_archive_link( 'post' );
	return $archive_link ? $archive_link : home_url( '/' );
}

/**
 * Estimate reading time in minutes for a post.
 *
 * @param int|WP_Post|null $post Optional post ID or object.
 * @return int
 */
function mwl_blog_reading_time( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return 1;
	}

	$content    = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
	$word_count = str_word_count( $content );

	return max( 1, (int) ceil( $word_count / 200 ) );
}

/**
 * Return the primary category term for a post, or null if none.
 *
 * @param int|WP_Post|null $post Optional post ID or object.
 * @return WP_Term|null
 */
function mwl_blog_primary_category( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return null;
	}

	$cats = get_the_category( $post->ID );
	if ( empty( $cats ) || is_wp_error( $cats ) ) {
		return null;
	}

	// Prefer a non-Uncategorized term when multiple categories exist.
	foreach ( $cats as $cat ) {
		if ( 'uncategorized' !== $cat->slug && 'tak-berkategori' !== $cat->slug ) {
			return $cat;
		}
	}

	return $cats[0];
}

/**
 * Inject stable anchor IDs into H2/H3 headings on single posts for Table of Contents.
 *
 * @param string $content Rendered post content.
 * @return string
 */
function mwl_blog_add_heading_ids( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	$used_ids = array();

	return preg_replace_callback(
		'/<h([23])([^>]*)>(.*?)<\/h\1>/is',
		static function ( $matches ) use ( &$used_ids ) {
			$level = $matches[1];
			$attrs = $matches[2];
			$inner = $matches[3];

			if ( preg_match( '/\bid\s*=\s*["\']([^"\']+)["\']/i', $attrs ) ) {
				return $matches[0];
			}

			$slug = sanitize_title( wp_strip_all_tags( $inner ) );
			if ( '' === $slug ) {
				$slug = 'bagian';
			}

			$base_slug = $slug;
			$counter   = 2;
			while ( isset( $used_ids[ $slug ] ) ) {
				$slug = $base_slug . '-' . $counter;
				++$counter;
			}
			$used_ids[ $slug ] = true;

			return sprintf( '<h%s id="%s"%s>%s</h%s>', $level, esc_attr( $slug ), $attrs, $inner, $level );
		},
		$content
	);
}
add_filter( 'the_content', 'mwl_blog_add_heading_ids', 15 );

/**
 * Inline SVG icons scoped to the blog UI (zero icon fonts, zero emoji).
 *
 * @param string $name  Icon identifier.
 * @param string $class Extra CSS class.
 * @return string
 */
function mwl_blog_icon( $name, $class = 'mwl-blog-ico' ) {
	$cls   = esc_attr( $class );
	$paths = array(
		'search'   => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
		'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
		'clock'    => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
		'arrow-r'  => '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
		'arrow-l'  => '<line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>',
		'list'     => '<line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/>',
		'share'    => '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>',
		'link'     => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
		'check'    => '<polyline points="20 6 9 17 4 12"/>',
		'tag'      => '<path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/>',
		'book'     => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>',
		'wa'       => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg class="%s" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%s</svg>',
		$cls,
		$paths[ $name ]
	);
}

/**
 * Render branded placeholder thumbnail when an article has no featured image.
 *
 * @param string $category_label Optional category label to display subtly.
 * @return string
 */
function mwl_blog_placeholder_thumb( $category_label = '' ) {
	$label = '' !== $category_label ? $category_label : __( 'Artikel MW Laundry', 'mw-laundry' );
	ob_start();
	?>
	<div class="mwl-blog-placeholder" aria-hidden="true">
		<div class="mwl-blog-placeholder-grid"></div>
		<div class="mwl-blog-placeholder-badge">MW</div>
		<span class="mwl-blog-placeholder-label"><?php echo esc_html( $label ); ?></span>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Query related posts for a single article (same category first, fallback to latest).
 *
 * @param int $post_id Current post ID.
 * @param int $limit   Number of posts to return.
 * @return WP_Query
 */
function mwl_blog_get_related_posts( $post_id, $limit = 3 ) {
	$cat_ids = wp_get_post_categories( $post_id, array( 'fields' => 'ids' ) );
	$args    = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $limit,
		'post__not_in'        => array( (int) $post_id ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);

	if ( ! empty( $cat_ids ) ) {
		$args['category__in'] = $cat_ids;
	}

	$query = new WP_Query( $args );

	// Fallback to latest posts if category has no other posts.
	if ( ! $query->have_posts() && ! empty( $cat_ids ) ) {
		unset( $args['category__in'] );
		$query = new WP_Query( $args );
	}

	return $query;
}
