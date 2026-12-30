<?php
/**
 * Free Laundry Tools Bootstrap (Auto-Create Pages + Conditional Assets + Navigation Bar).
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return definitions for the 3 free laundry tools.
 *
 * @return array<string, array<string, string>>
 */
function mwl_get_free_tools_config() {
	return array(
		'kalkulator-hpp-laundry' => array(
			'title'    => 'Kalkulator HPP & Margin Laundry',
			'short'    => 'Kalkulator HPP',
			'template' => 'page-kalkulator-hpp-laundry.php',
		),
		'generator-nota-laundry' => array(
			'title'    => 'Generator Nota Laundry Gratis',
			'short'    => 'Generator Nota',
			'template' => 'page-generator-nota-laundry.php',
		),
		'kalkulator-bep-laundry' => array(
			'title'    => 'Kalkulator Modal & BEP Laundry',
			'short'    => 'Kalkulator BEP',
			'template' => 'page-kalkulator-bep-laundry.php',
		),
	);
}

/**
 * Auto-create the 3 free laundry tool pages once after theme update.
 */
function mwl_ensure_free_tool_pages() {
	if ( get_option( 'mwl_free_tools_pages_created_v1' ) ) {
		return;
	}

	foreach ( mwl_get_free_tools_config() as $slug => $cfg ) {
		$existing = get_page_by_path( $slug );
		if ( ! $existing ) {
			$page_id = wp_insert_post(
				array(
					'post_title'   => $cfg['title'],
					'post_name'    => $slug,
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_content' => '',
				)
			);
			if ( $page_id && ! is_wp_error( $page_id ) ) {
				update_post_meta( $page_id, '_wp_page_template', $cfg['template'] );
			}
		} else {
			update_post_meta( $existing->ID, '_wp_page_template', $cfg['template'] );
			if ( 'publish' !== $existing->post_status ) {
				wp_update_post(
					array(
						'ID'          => $existing->ID,
						'post_status' => 'publish',
					)
				);
			}
		}
	}

	update_option( 'mwl_free_tools_pages_created_v1', 1, true );
}
add_action( 'init', 'mwl_ensure_free_tool_pages', 22 );

/**
 * Enqueue free tools CSS & JS only on the 3 tool templates.
 */
function mwl_enqueue_free_tools_assets() {
	$tool_templates = array(
		'page-kalkulator-hpp-laundry.php',
		'page-generator-nota-laundry.php',
		'page-kalkulator-bep-laundry.php',
	);

	if ( ! is_page_template( $tool_templates ) && ! is_page( array_keys( mwl_get_free_tools_config() ) ) ) {
		return;
	}

	wp_enqueue_style(
		'mw-laundry-free-tools',
		MWL_URI . '/assets/css/free-tools.css',
		array( 'mw-laundry-style' ),
		MWL_VERSION
	);

	wp_enqueue_script(
		'mw-laundry-free-tools',
		MWL_URI . '/assets/js/free-tools.js',
		array(),
		MWL_VERSION,
		true
	);
	wp_script_add_data( 'mw-laundry-free-tools', 'defer', true );
}
add_action( 'wp_enqueue_scripts', 'mwl_enqueue_free_tools_assets', 20 );

/**
 * Render cross-navigation pills for the 3 free laundry tools.
 *
 * @param string $active_slug Active page slug.
 */
function mwl_render_tool_switcher( $active_slug ) {
	$tools = mwl_get_free_tools_config();
	echo '<div class="mwl-docs-jump-pills" role="navigation" aria-label="Tools Gratis Laundry">';
	foreach ( $tools as $slug => $cfg ) {
		$cls = ( $slug === $active_slug ) ? 'mwl-docs-pill is-active' : 'mwl-docs-pill';
		echo '<a href="' . esc_url( home_url( '/' . $slug . '/' ) ) . '" class="' . esc_attr( $cls ) . '">' . esc_html( $cfg['title'] ) . '</a>';
	}
	echo '</div>';
}

/**
 * Render smart conversion CTA box at the bottom of each free tool.
 *
 * @param string $headline Custom headline.
 * @param string $copy     Custom description.
 */
function mwl_render_tool_cta( $headline, $copy ) {
	$demo_url = add_query_arg( 'tab', 'demo', get_theme_mod( 'mwl_demo_url', 'https://app.mwlaundry.id' ) );
	?>
	<section class="mwl-tool-cta">
		<div class="mwl-tool-cta-body">
			<span class="mwl-tool-cta-badge">MW LAUNDRY POS • CLOUD &amp; ANDROID</span>
			<h2><?php echo esc_html( $headline ); ?></h2>
			<p><?php echo esc_html( $copy ); ?></p>
		</div>
		<div class="mwl-tool-cta-actions">
			<a href="<?php echo esc_url( $demo_url ); ?>" target="_blank" rel="noopener noreferrer" class="mwl-btn mwl-btn-accent">
				Coba Demo Gratis ↗
			</a>
			<a href="<?php echo esc_url( home_url( '/#harga' ) ); ?>" class="mwl-btn mwl-btn-outline-light">
				Lihat Paket Harga
			</a>
		</div>
	</section>
	<?php
}
