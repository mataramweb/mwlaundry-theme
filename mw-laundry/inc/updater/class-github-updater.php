<?php
/**
 * Lightweight GitHub Releases Auto-Updater (Zero License, Zero Token, Zero API Rate-Limit).
 *
 * Resolves latest release via https://github.com/mataramweb/mwlaundry-theme/releases/latest
 * HTTP 302 Location redirect (immune to shared-hosting GitHub API 60 req/hr rate limits!),
 * with automatic fallback to GitHub Releases REST API.
 * Integrates natively with WP Admin -> Appearance -> Themes & Dashboard -> Updates.
 *
 * @package MW_Laundry
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'MWL_GitHub_Theme_Updater' ) ) {

	class MWL_GitHub_Theme_Updater {
		const REPO_SLUG     = 'mataramweb/mwlaundry-theme';
		const ASSET_PREFIX  = 'mw-laundry';
		const TRANSIENT_KEY = 'mwl_github_latest_release_v2';
		const CACHE_TTL     = 2 * HOUR_IN_SECONDS;

		public static function init() {
			if ( ! is_admin() && ! wp_doing_cron() ) {
				return;
			}
			add_action( 'admin_init', array( __CLASS__, 'maybe_force_refresh' ), 1 );
			add_filter( 'pre_set_site_transient_update_themes', array( __CLASS__, 'check_for_update' ) );
			add_filter( 'site_transient_update_themes', array( __CLASS__, 'check_for_update' ) );
			add_action( 'upgrader_process_complete', array( __CLASS__, 'purge_cache_after_upgrade' ), 10, 2 );
		}

		/**
		 * Clear cached GitHub release info on admin_init (BEFORE menu.php / wp_get_update_data)
		 * when admin clicks "Check Again" / ?force-check=1.
		 */
		public static function maybe_force_refresh() {
			if ( ! empty( $_GET['force-check'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				delete_site_transient( self::TRANSIENT_KEY );
				delete_site_transient( 'mwl_github_latest_release' );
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
				delete_site_transient( 'mwl_github_latest_release' );
			}
		}

		/**
		 * Primary strategy (Zero API Rate-Limit): Follow HEAD/GET redirect on github.com/.../releases/latest
		 * to read the exact latest tag from the Location header.
		 *
		 * @return array|null
		 */
		private static function fetch_via_redirect() {
			$latest_url = 'https://github.com/' . self::REPO_SLUG . '/releases/latest';
			$response   = wp_remote_head(
				$latest_url,
				array(
					'timeout'     => 4,
					'redirection' => 0,
					'headers'     => array(
						'User-Agent' => 'MW-Laundry-Theme/' . MWL_VERSION . '; ' . home_url( '/' ),
					),
				)
			);

			if ( is_wp_error( $response ) ) {
				return null;
			}

			$code     = (int) wp_remote_retrieve_response_code( $response );
			$location = (string) wp_remote_retrieve_header( $response, 'location' );

			if ( $code >= 300 && $code < 400 && '' !== $location && preg_match( '#/releases/tag/([^/?\#]+)#i', $location, $m ) ) {
				$tag     = trim( (string) $m[1] );
				$version = ltrim( $tag, 'vV' );
				if ( '' !== $version && preg_match( '/^\d+\.\d+/', $version ) ) {
					return array(
						'version' => $version,
						'url'     => 'https://github.com/' . self::REPO_SLUG . '/releases/tag/' . rawurlencode( $tag ),
						'package' => 'https://github.com/' . self::REPO_SLUG . '/releases/download/' . rawurlencode( $tag ) . '/' . self::ASSET_PREFIX . '-' . $version . '.zip',
					);
				}
			}

			return null;
		}

		/**
		 * Secondary fallback: GitHub Releases REST API.
		 *
		 * @return array|null
		 */
		private static function fetch_via_api() {
			$api_url  = 'https://api.github.com/repos/' . self::REPO_SLUG . '/releases/latest';
			$response = wp_remote_get(
				$api_url,
				array(
					'timeout' => 4,
					'headers' => array(
						'Accept'     => 'application/vnd.github+json',
						'User-Agent' => 'MW-Laundry-Theme/' . MWL_VERSION . '; ' . home_url( '/' ),
					),
				)
			);

			if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
				return null;
			}

			$body = json_decode( wp_remote_retrieve_body( $response ), true );
			if ( ! is_array( $body ) || empty( $body['tag_name'] ) ) {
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
				return null;
			}

			return array(
				'version' => $version,
				'url'     => ! empty( $body['html_url'] ) ? (string) $body['html_url'] : 'https://github.com/' . self::REPO_SLUG . '/releases',
				'package' => $package_url,
			);
		}

		/**
		 * Fetch latest release metadata (cached 2h, zero shared-hosting rate-limit failures).
		 *
		 * @return array|null
		 */
		private static function get_latest_release() {
			static $request_cache = null;
			if ( is_array( $request_cache ) ) {
				return ! empty( $request_cache['version'] ) ? $request_cache : null;
			}

			$force = ! empty( $_GET['force-check'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if ( ! $force ) {
				$cached = get_site_transient( self::TRANSIENT_KEY );
				if ( is_array( $cached ) ) {
					$request_cache = $cached;
					return ! empty( $cached['version'] ) ? $cached : null;
				}
			}

			$data = self::fetch_via_redirect();
			if ( ! $data ) {
				$data = self::fetch_via_api();
			}

			if ( ! $data ) {
				$request_cache = array();
				set_site_transient( self::TRANSIENT_KEY, array(), 10 * MINUTE_IN_SECONDS );
				return null;
			}

			$request_cache = $data;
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
			if ( ! is_object( $transient ) ) {
				return $transient;
			}

			$theme_slug      = get_template();
			$current_version = ( ! empty( $transient->checked ) && isset( $transient->checked[ $theme_slug ] ) )
				? (string) $transient->checked[ $theme_slug ]
				: (string) MWL_VERSION;

			$release = self::get_latest_release();
			if ( ! $release || empty( $release['version'] ) || empty( $release['package'] ) ) {
				return $transient;
			}

			if ( version_compare( $release['version'], $current_version, '>' ) ) {
				if ( ! isset( $transient->response ) || ! is_array( $transient->response ) ) {
					$transient->response = array();
				}
				$transient->response[ $theme_slug ] = array(
					'theme'        => $theme_slug,
					'new_version'  => $release['version'],
					'url'          => $release['url'],
					'package'      => $release['package'],
					'requires'     => '6.2',
					'requires_php' => '8.1',
				);
			} elseif ( isset( $transient->response[ $theme_slug ] ) ) {
				unset( $transient->response[ $theme_slug ] );
			}

			return $transient;
		}
	}

	MWL_GitHub_Theme_Updater::init();
}
