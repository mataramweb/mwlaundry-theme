<?php
/**
 * Lightweight GitHub Releases Auto-Updater (Zero License, Zero Token).
 *
 * Checks https://api.github.com/repos/mataramweb/mwlaundry-theme/releases/latest
 * and integrates natively with WP Admin -> Appearance -> Themes & Dashboard -> Updates.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'MWL_GitHub_Theme_Updater' ) ) {

	class MWL_GitHub_Theme_Updater {
		const REPO_SLUG     = 'mataramweb/mwlaundry-theme';
		const THEME_SLUG    = 'mw-laundry';
		const TRANSIENT_KEY = 'mwl_github_latest_release';
		const CACHE_TTL     = 6 * HOUR_IN_SECONDS;

		public static function init() {
			add_filter( 'pre_set_site_transient_update_themes', array( __CLASS__, 'check_for_update' ) );
			add_action( 'upgrader_process_complete', array( __CLASS__, 'purge_cache_after_upgrade' ), 10, 2 );
			add_action( 'load-update-core.php', array( __CLASS__, 'maybe_force_refresh' ) );
			add_action( 'load-themes.php', array( __CLASS__, 'maybe_force_refresh' ) );
		}

		/**
		 * Clear cached GitHub release info when admin clicks "Check Again" / force-check.
		 */
		public static function maybe_force_refresh() {
			if ( ! empty( $_GET['force-check'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				delete_site_transient( self::TRANSIENT_KEY );
			}
		}

		/**
		 * Clear cached GitHub release info after a theme update completes.
		 *
		 * @param \WP_Upgrader $upgrader Upgrader instance.
		 * @param array        $options  Upgrade options.
		 */
		public static function purge_cache_after_upgrade( $upgrader, $options ) {
			if ( isset( $options['action'], $options['type'] ) && 'update' === $options['action'] && 'theme' === $options['type'] ) {
				delete_site_transient( self::TRANSIENT_KEY );
			}
		}

		/**
		 * Fetch latest release metadata from GitHub Releases API (cached 6h).
		 *
		 * @return array|null
		 */
		private static function get_latest_release() {
			$cached = get_site_transient( self::TRANSIENT_KEY );
			if ( is_array( $cached ) ) {
				return ! empty( $cached['version'] ) ? $cached : null;
			}

			$api_url  = 'https://api.github.com/repos/' . self::REPO_SLUG . '/releases/latest';
			$response = wp_remote_get(
				$api_url,
				array(
					'timeout' => 10,
					'headers' => array(
						'Accept'     => 'application/vnd.github+json',
						'User-Agent' => 'MW-Laundry-Theme/' . MWL_VERSION . '; ' . home_url( '/' ),
					),
				)
			);

			if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
				// Short 15-min negative cache to avoid hammering GitHub API on transient network error.
				set_site_transient( self::TRANSIENT_KEY, array(), 15 * MINUTE_IN_SECONDS );
				return null;
			}

			$body = json_decode( wp_remote_retrieve_body( $response ), true );
			if ( ! is_array( $body ) || empty( $body['tag_name'] ) ) {
				set_site_transient( self::TRANSIENT_KEY, array(), 15 * MINUTE_IN_SECONDS );
				return null;
			}

			$version     = ltrim( trim( (string) $body['tag_name'] ), 'vV' );
			$package_url = '';

			if ( ! empty( $body['assets'] ) && is_array( $body['assets'] ) ) {
				foreach ( $body['assets'] as $asset ) {
					$name = isset( $asset['name'] ) ? (string) $asset['name'] : '';
					$dl   = isset( $asset['browser_download_url'] ) ? (string) $asset['browser_download_url'] : '';
					if ( $dl && preg_match( '/^mw-laundry(-[\d\.]+)?\.zip$/i', $name ) ) {
						$package_url = $dl;
						break;
					}
				}
			}

			if ( '' === $version || '' === $package_url ) {
				set_site_transient( self::TRANSIENT_KEY, array(), 15 * MINUTE_IN_SECONDS );
				return null;
			}

			$data = array(
				'version' => $version,
				'url'     => ! empty( $body['html_url'] ) ? (string) $body['html_url'] : 'https://github.com/' . self::REPO_SLUG . '/releases',
				'package' => $package_url,
			);

			set_site_transient( self::TRANSIENT_KEY, $data, self::CACHE_TTL );
			return $data;
		}

		/**
		 * Inject available update into WordPress theme update transient.
		 *
		 * @param object $transient Update themes transient.
		 * @return object
		 */
		public static function check_for_update( $transient ) {
			if ( ! is_object( $transient ) || empty( $transient->checked ) ) {
				return $transient;
			}

			$current_version = isset( $transient->checked[ self::THEME_SLUG ] )
				? (string) $transient->checked[ self::THEME_SLUG ]
				: MWL_VERSION;

			$release = self::get_latest_release();
			if ( ! $release || empty( $release['version'] ) || empty( $release['package'] ) ) {
				return $transient;
			}

			if ( version_compare( $release['version'], $current_version, '>' ) ) {
				$transient->response[ self::THEME_SLUG ] = array(
					'theme'        => self::THEME_SLUG,
					'new_version'  => $release['version'],
					'url'          => $release['url'],
					'package'      => $release['package'],
					'requires'     => '6.2',
					'requires_php' => '8.1',
				);
			} else {
				unset( $transient->response[ self::THEME_SLUG ] );
			}

			return $transient;
		}
	}

	MWL_GitHub_Theme_Updater::init();
}
