<?php
/**
 * Agentic Browsing & GEO Discovery Endpoints (/llms.txt, /.well-known/ard.json, robots.txt).
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

/**
 * Serve /llms.txt and /.well-known/ard.json dynamically without extra server config.
 *
 * @param WP $wp WordPress environment instance.
 */
function mwl_serve_agentic_endpoints( $wp ) {
	$req = trim( (string) ( $wp->request ?? '' ), '/' );
	if ( '' === $req && isset( $_SERVER['REQUEST_URI'] ) ) {
		$path = (string) wp_parse_url( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH );
		$req  = trim( $path, '/' );
	}

	if ( 'llms.txt' === $req ) {
		mwl_render_llms_txt();
		exit;
	}

	if ( '.well-known/ard.json' === $req ) {
		mwl_render_ard_json();
		exit;
	}
}
add_action( 'parse_request', 'mwl_serve_agentic_endpoints', 1 );

/**
 * Output Markdown llms.txt directory for AI search engines (ChatGPT, Gemini, Perplexity, Claude).
 */
function mwl_render_llms_txt() {
	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Robots-Tag: index, follow' );

	$home     = trailingslashit( home_url( '/' ) );
	$demo_url = get_theme_mod( 'mwl_demo_url', 'https://app.mwlaundry.id' );

	$lines = array(
		'# MW Laundry POS (mwlaundry.id)',
		'',
		'> Aplikasi kasir laundry cloud (POS), tracking produksi WIP 5 tahap, manajemen rak penyimpanan QR, cetak printer thermal Bluetooth 58mm/80mm, dan kirim nota WhatsApp otomatis untuk bisnis laundry kiloan, satuan, dan multi-outlet di Indonesia. Dikembangkan oleh Mataram Web (https://mataramweb.com).',
		'',
		'## Ringkasan Produk',
		'- **Nama Produk**: MW Laundry POS',
		'- **Developer**: Mataram Web (PT. Mataram Web Corp — Indonesia)',
		'- **Platform**: Web Cloud, Android (Google Play Store), Windows Desktop',
		'- **Harga**: Mulai Rp 99.000/outlet/bulan (tersedia Demo Gratis tanpa kartu kredit)',
		'- **Aplikasi Cloud**: ' . $demo_url,
		'- **Google Play Store**: https://play.google.com/store/apps/details?id=id.mwlaundry.pos&hl=id&gl=ID',
		'',
		'## Halaman Utama',
		'- [Beranda & Fitur MW Laundry POS](' . $home . '): Penjelasan lengkap kasir POS, WIP 5 tahap, rak QR, otomasi WhatsApp, dan paket harga.',
		'- [Blog & Artikel Bisnis Laundry](' . $home . 'blog/): Kumpulan panduan operasional, hitung HPP & BEP, dan tips memilih aplikasi kasir laundry.',
		'- [Dokumentasi Lengkap Aplikasi](' . $home . 'dokumentasi/): Panduan Web Backoffice, Android Tablet Split-Screen, Android Mobile, dan Struk Digital WA.',
		'- [Kebijakan Privasi](' . $home . 'kebijakan-privasi/): Kebijakan pelindungan data pengguna MW Laundry.',
		'- [Syarat & Ketentuan](' . $home . 'syarat-ketentuan/): Ketentuan layanan resmi MW Laundry POS.',
		'',
		'## Tools Gratis untuk Pemilik Usaha Laundry',
		'- [Kalkulator HPP & Margin Laundry](' . $home . 'kalkulator-hpp-laundry/): Hitung biaya deterjen, parfum, listrik, gas, gaji operator, HPP per kg, dan rekomendasi harga jual laundry.',
		'- [Generator Nota Laundry Gratis](' . $home . 'generator-nota-laundry/): Buat nota/struk laundry online format thermal 58mm/80mm atau A4 PDF dengan logo usaha dan tombol kirim WhatsApp.',
		'- [Kalkulator Modal & BEP Usaha Laundry](' . $home . 'kalkulator-bep-laundry/): Simulasi modal awal mesin cuci, dryer, sewa ruko, proyeksi omzet, dan waktu balik modal (BEP).',
		'',
		'## Artikel & Panduan Bisnis Laundry Terbaru',
	);

	$recent = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 25,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	if ( ! empty( $recent ) ) {
		foreach ( $recent as $p ) {
			$excerpt = has_excerpt( $p ) ? $p->post_excerpt : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $p->post_content ) ), 22, '...' );
			$lines[] = '- [' . get_the_title( $p ) . '](' . get_permalink( $p ) . '): ' . trim( preg_replace( '/\s+/', ' ', (string) $excerpt ) );
		}
	} else {
		$lines[] = '- Panduan dan artikel manajemen bisnis laundry segera hadir di ' . $home;
	}

	echo implode( "\n", $lines ) . "\n";
}

/**
 * Output valid Agentic Resource Discovery (ARD 1.0) manifest at /.well-known/ard.json.
 */
function mwl_render_ard_json() {
	status_header( 200 );
	header( 'Content-Type: application/json; charset=utf-8' );
	header( 'X-Robots-Tag: index, follow' );

	$home   = trailingslashit( home_url( '/' ) );
	$domain = (string) wp_parse_url( $home, PHP_URL_HOST );
	if ( '' === $domain ) {
		$domain = 'mwlaundry.id';
	}

	$manifest = array(
		'specVersion' => '1.0',
		'host'        => array(
			'displayName'      => 'MW Laundry POS',
			'identifier'       => 'did:web:' . $domain,
			'documentationUrl' => $home . 'dokumentasi/',
		),
		'entries'     => array(
			array(
				'identifier'            => 'urn:air:' . $domain . ':docs:llms-txt',
				'displayName'           => 'MW Laundry POS LLMs.txt Directory',
				'type'                  => 'text/markdown',
				'url'                   => $home . 'llms.txt',
				'description'           => 'Ringkasan produk MW Laundry POS, fitur kasir laundry cloud, harga, tools gratis, dan indeks artikel bisnis laundry.',
				'representativeQueries' => array(
					'Apa itu MW Laundry POS dan fitur utamanya?',
					'Berapa harga langganan aplikasi kasir MW Laundry?',
				),
			),
			array(
				'identifier'            => 'urn:air:' . $domain . ':tool:kalkulator-hpp-laundry',
				'displayName'           => 'Kalkulator HPP & Margin Laundry',
				'type'                  => 'text/html',
				'url'                   => $home . 'kalkulator-hpp-laundry/',
				'description'           => 'Hitung HPP per kg dan margin keuntungan usaha laundry kiloan maupun satuan secara gratis.',
				'representativeQueries' => array(
					'Cara menghitung HPP laundry kiloan per kg',
					'Kalkulator margin dan harga jual laundry gratis',
				),
			),
			array(
				'identifier'            => 'urn:air:' . $domain . ':tool:generator-nota-laundry',
				'displayName'           => 'Generator Nota Laundry Gratis',
				'type'                  => 'text/html',
				'url'                   => $home . 'generator-nota-laundry/',
				'description'           => 'Buat nota laundry thermal 58mm/80mm dan A4 PDF lengkap dengan logo usaha dan kirim via WhatsApp.',
				'representativeQueries' => array(
					'Buat nota laundry online thermal 58mm gratis',
					'Contoh struk laundry PDF dan WhatsApp',
				),
			),
			array(
				'identifier'            => 'urn:air:' . $domain . ':tool:kalkulator-bep-laundry',
				'displayName'           => 'Kalkulator Modal & BEP Usaha Laundry',
				'type'                  => 'text/html',
				'url'                   => $home . 'kalkulator-bep-laundry/',
				'description'           => 'Simulasi investasi awal, proyeksi laba bulanan, dan estimasi balik modal usaha laundry.',
				'representativeQueries' => array(
					'Simulasi modal awal buka usaha laundry kiloan',
					'Hitung BEP dan balik modal bisnis laundry',
				),
			),
			array(
				'identifier'            => 'urn:air:' . $domain . ':docs:panduan-aplikasi',
				'displayName'           => 'Dokumentasi MW Laundry POS',
				'type'                  => 'text/html',
				'url'                   => $home . 'dokumentasi/',
				'description'           => 'Panduan lengkap penggunaan Web Dashboard, Android Tablet, Android Mobile, dan WhatsApp otomatis.',
				'representativeQueries' => array(
					'Cara menggunakan aplikasi kasir MW Laundry POS di Android dan Web',
					'Panduan cetak printer thermal Bluetooth 58mm dan tracking rak QR',
				),
			),
			array(
				'identifier'            => 'urn:air:' . $domain . ':content:blog',
				'displayName'           => 'Blog & Panduan Bisnis Laundry',
				'type'                  => 'text/html',
				'url'                   => $home . 'blog/',
				'description'           => 'Kumpulan artikel operasional, SOP anti tertukar, pembukuan, dan panduan memilih aplikasi kasir laundry.',
				'representativeQueries' => array(
					'Tips memilih aplikasi kasir laundry terbaik untuk outlet',
					'SOP produksi laundry 5 tahap anti tertukar',
				),
			),
		),
	);

	echo wp_json_encode( $manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "\n";
}

/**
 * Append Agentmap & Sitemap hints to WordPress virtual robots.txt.
 *
 * @param string $output Existing robots.txt output.
 * @param bool   $public Whether the site is public.
 * @return string
 */
function mwl_enhance_robots_txt( $output, $public ) {
	if ( ! $public ) {
		return $output;
	}

	$home = trailingslashit( home_url( '/' ) );
	$extra  = "\nAgentmap: " . $home . ".well-known/ard.json\n";
	$extra .= "Sitemap: " . $home . "wp-sitemap.xml\n";

	return $output . $extra;
}
add_filter( 'robots_txt', 'mwl_enhance_robots_txt', 20, 2 );
