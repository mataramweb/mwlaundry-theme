<?php
/**
 * Connected JSON-LD @graph Schema, Meta Tags & Open Graph (SEO & GEO).
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

/**
 * Resolve concise meta description (<= 155 chars) for the current view.
 *
 * @return string
 */
function mwl_get_meta_description() {
	if ( is_front_page() ) {
		return 'MW Laundry POS — aplikasi kasir laundry cloud, tracking produksi WIP 5 tahap, manajemen rak QR, printer thermal 58mm & nota WhatsApp otomatis.';
	}

	if ( is_page( 'fitur' ) ) {
		return 'Daftar lengkap semua fitur MW Laundry POS: kasir multi-platform & mode offline, WIP 5 tahap, rak wajib, WA anti-blokir, portal QRIS, shift kas & laba riil.';
	}

	if ( is_page( 'kalkulator-hpp-laundry' ) ) {
		return 'Kalkulator HPP & Margin Laundry gratis dari MW Laundry. Hitung modal deterjen, parfum, listrik, gas, dan rekomendasi harga jual per kg secara akurat.';
	}

	if ( is_page( 'generator-nota-laundry' ) ) {
		return 'Generator Nota Laundry Gratis online — buat struk thermal 58mm/80mm & A4 PDF dengan logo usaha, lalu kirim langsung ke WhatsApp pelanggan.';
	}

	if ( is_page( 'kalkulator-bep-laundry' ) ) {
		return 'Kalkulator Modal & BEP Buka Usaha Laundry gratis. Simulasikan investasi mesin cuci, dryer, sewa ruko, omzet bulanan, dan estimasi balik modal.';
	}

	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			$raw = has_excerpt( $post ) ? $post->post_excerpt : wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
			$raw = trim( preg_replace( '/\s+/', ' ', (string) $raw ) );
			if ( '' !== $raw ) {
				return mb_strlen( $raw ) > 152 ? mb_substr( $raw, 0, 149 ) . '...' : $raw;
			}
		}
	}

	$desc = trim( (string) get_bloginfo( 'description' ) );
	if ( '' === $desc ) {
		$desc = 'Aplikasi kasir laundry cloud, tracking WIP, manajemen rak QR, dan nota WhatsApp otomatis dari Mataram Web.';
	}
	return mb_strlen( $desc ) > 152 ? mb_substr( $desc, 0, 149 ) . '...' : $desc;
}

/**
 * Output meta description, Open Graph, Twitter Card & Agentic discovery links.
 */
function mwl_output_seo_meta() {
	$site_url = trailingslashit( home_url( '/' ) );

	// Always output Agentic discovery links (even if an SEO plugin is active).
	echo '<link rel="alternate" type="text/markdown" title="MW Laundry LLMs.txt" href="' . esc_url( $site_url . 'llms.txt' ) . '">' . "\n";
	echo '<link rel="ard" type="application/json" href="' . esc_url( $site_url . '.well-known/ard.json' ) . '">' . "\n";

	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) {
		return;
	}

	$desc      = mwl_get_meta_description();
	$title     = wp_get_document_title();
	$canonical = is_singular() ? get_permalink() : ( is_front_page() ? $site_url : home_url( add_query_arg( array(), $GLOBALS['wp']->request ) ) );
	$og_type   = is_singular( 'post' ) ? 'article' : 'website';
	$og_image  = MWL_URI . '/assets/images/hero-pos.jpg';

	if ( is_singular() && has_post_thumbnail() ) {
		$thumb = get_the_post_thumbnail_url( get_queried_object_id(), 'large' );
		if ( $thumb ) {
			$og_image = $thumb;
		}
	}

	echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<link rel="canonical" href="' . esc_url( $canonical ) . '">' . "\n";
	echo '<meta property="og:locale" content="id_ID">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $og_type ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $canonical ) . '">' . "\n";
	echo '<meta property="og:image" content="' . esc_url( $og_image ) . '">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta name="twitter:image" content="' . esc_url( $og_image ) . '">' . "\n";
}
add_action( 'wp_head', 'mwl_output_seo_meta', 5 );

/**
 * Output connected JSON-LD @graph when no major SEO plugin is handling it.
 */
function mwl_output_json_ld() {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) {
		return;
	}

	$site_url  = trailingslashit( home_url( '/' ) );
	$site_name = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'MW Laundry POS';
	$logo_url  = MWL_URI . '/assets/images/apple-touch-icon.png';

	$graph = array(
		array(
			'@type'      => 'Organization',
			'@id'        => 'https://mataramweb.com/#organization',
			'name'       => 'Mataram Web',
			'url'        => 'https://mataramweb.com',
			'areaServed' => array(
				'@type' => 'Country',
				'name'  => 'Indonesia',
			),
			'sameAs'     => array(
				'https://github.com/mataramweb',
			),
		),
		array(
			'@type'              => 'Organization',
			'@id'                => $site_url . '#organization',
			'name'               => 'MW Laundry',
			'alternateName'      => array( 'MW Laundry POS', 'MW Laundry Indonesia' ),
			'url'                => $site_url,
			'inLanguage'         => 'id-ID',
			'logo'               => array(
				'@type' => 'ImageObject',
				'url'   => $logo_url,
			),
			'areaServed'         => array(
				'@type' => 'Country',
				'name'  => 'Indonesia',
			),
			'parentOrganization' => array(
				'@id' => 'https://mataramweb.com/#organization',
			),
			'sameAs'             => array(
				'https://play.google.com/store/apps/details?id=id.mwlaundry.pos&hl=id&gl=ID',
				'https://github.com/mataramweb',
			),
		),
		array(
			'@type'           => 'WebSite',
			'@id'             => $site_url . '#website',
			'url'             => $site_url,
			'name'            => $site_name,
			'inLanguage'      => 'id-ID',
			'publisher'       => array( '@id' => $site_url . '#organization' ),
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => $site_url . '?s={search_term_string}',
				'query-input' => 'required name=search_term_string',
			),
		),
		array(
			'@type'               => 'SoftwareApplication',
			'@id'                 => $site_url . '#software',
			'name'                => 'MW Laundry POS',
			'alternateName'       => 'MW Laundry',
			'applicationCategory' => 'BusinessApplication',
			'operatingSystem'     => 'Android, Windows, Web',
			'inLanguage'          => 'id-ID',
			'url'                 => $site_url,
			'downloadUrl'         => 'https://play.google.com/store/apps/details?id=id.mwlaundry.pos&hl=id&gl=ID',
			'description'         => 'Aplikasi kasir laundry cloud (POS), tracking produksi WIP 5 tahap, manajemen rak QR, cetak printer thermal Bluetooth 58mm, dan kirim nota WhatsApp otomatis untuk bisnis laundry di Indonesia.',
			'creator'             => array( '@id' => 'https://mataramweb.com/#organization' ),
			'publisher'           => array( '@id' => $site_url . '#organization' ),
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '99000',
				'priceCurrency' => 'IDR',
				'availability'  => 'https://schema.org/InStock',
				'url'           => $site_url . '#harga',
			),
			'featureList'         => array(
				'Kasir POS Laundry Kiloan & Satuan (Web, Android, Windows)',
				'Tracking Produksi WIP 5 Tahap Anti Tertukar',
				'Manajemen Rak Penyimpanan & Scan QR Code',
				'Kirim Nota & Notifikasi Cucian Selesai via WhatsApp Otomatis',
				'Cetak Struk & Label Thermal Bluetooth 58mm/80mm',
				'Multi-Outlet, Role 5 Level & Ganti Staf PIN 6-Digit',
			),
		),
	);

	// Free Tool WebApplication schema.
	if ( is_page( array( 'kalkulator-hpp-laundry', 'generator-nota-laundry', 'kalkulator-bep-laundry' ) ) ) {
		$page_url = get_permalink();
		$graph[]  = array(
			'@type'               => 'WebApplication',
			'@id'                 => $page_url . '#webapp',
			'name'                => get_the_title(),
			'url'                 => $page_url,
			'applicationCategory' => 'BusinessApplication',
			'operatingSystem'     => 'Web',
			'inLanguage'          => 'id-ID',
			'isAccessibleForFree' => true,
			'description'         => mwl_get_meta_description(),
			'provider'            => array( '@id' => $site_url . '#organization' ),
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'IDR',
			),
		);
	}

	// Article & Breadcrumb schema on blog posts.
	if ( is_singular( 'post' ) ) {
		$post_url = get_permalink();
		$thumb    = has_post_thumbnail() ? get_the_post_thumbnail_url( get_queried_object_id(), 'large' ) : MWL_URI . '/assets/images/hero-pos.jpg';

		$graph[] = array(
			'@type'            => 'Article',
			'@id'              => $post_url . '#article',
			'headline'         => get_the_title(),
			'description'      => mwl_get_meta_description(),
			'inLanguage'       => 'id-ID',
			'datePublished'    => get_the_date( DATE_W3C ),
			'dateModified'     => get_the_modified_date( DATE_W3C ),
			'mainEntityOfPage' => $post_url,
			'image'            => $thumb,
			'author'           => array(
				'@type' => 'Organization',
				'name'  => 'Tim Editorial MW Laundry',
				'url'   => $site_url,
			),
			'publisher'        => array( '@id' => $site_url . '#organization' ),
		);

		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $post_url . '#breadcrumb',
			'itemListElement' => array(
				array(
					'@type'    => 'ListItem',
					'position' => 1,
					'name'     => 'Beranda',
					'item'     => $site_url,
				),
				array(
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => 'Artikel',
					'item'     => get_post_type_archive_link( 'post' ) ? get_post_type_archive_link( 'post' ) : $site_url,
				),
				array(
					'@type'    => 'ListItem',
					'position' => 3,
					'name'     => get_the_title(),
					'item'     => $post_url,
				),
			),
		);
	}

	$payload = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'mwl_output_json_ld', 25 );
