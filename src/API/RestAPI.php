<?php
/**
 * REST API controller — registers all /wp-json/securewp/v1/ routes.
 *
 * @package SecureWP\Sentinel
 */

namespace SecureWP\Sentinel\API;

use WP_REST_Server;
use WP_Error;
use WP_REST_Request;
use WP_REST_Response;
use SecureWP\Sentinel\Modules\Scanner\Scanner;
use SecureWP\Sentinel\Modules\Patching\Patcher;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RestAPI {

	/**
	 * REST namespace.
	 *
	 * @var string
	 */
	const NAMESPACE = 'securewp/v1';

	/**
	 * @var \SecureWP\Sentinel\Modules\Scanner\Scanner|null
	 */
	private $scanner;

	/**
	 * @var \SecureWP\Sentinel\Modules\Patching\Patcher|null
	 */
	private $patcher;

	/**
	 * Lazy getter for the Scanner service.
	 *
	 * @return Scanner
	 */
	private function scanner() {
		if ( null === $this->scanner ) {
			$this->scanner = new Scanner();
		}
		return $this->scanner;
	}

	/**
	 * Lazy getter for the Patcher service.
	 *
	 * @return Patcher
	 */
	private function patcher() {
		if ( null === $this->patcher ) {
			$this->patcher = new Patcher();
		}
		return $this->patcher;
	}

	/**
	 * Hook into WordPress.
	 */
	public function register() {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	/**
	 * Register all REST routes.
	 */
	public function register_routes() {

		// GET /scan — trigger a full scan.
		register_rest_route( self::NAMESPACE, '/scan', array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => array( $this, 'handle_scan' ),
			'permission_callback' => array( $this, 'check_admin_permission' ),
		) );

		// GET /plugins — return plugin list with vulnerability data.
		register_rest_route( self::NAMESPACE, '/plugins', array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => array( $this, 'handle_get_plugins' ),
			'permission_callback' => array( $this, 'check_admin_permission' ),
		) );

		// GET /analytics/summary — aggregated dashboard stats.
		register_rest_route( self::NAMESPACE, '/analytics/summary', array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => array( $this, 'handle_analytics_summary' ),
			'permission_callback' => array( $this, 'check_admin_permission' ),
		) );

		// GET /analytics/history — time-series scan history for charts.
		register_rest_route( self::NAMESPACE, '/analytics/history', array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => array( $this, 'handle_analytics_history' ),
			'permission_callback' => array( $this, 'check_admin_permission' ),
			'args'                => array(
				'days' => array(
					'default'           => 30,
					'type'              => 'integer',
					'sanitize_callback' => 'absint',
				),
			),
		) );

		// GET + POST /settings — read and write plugin settings.
		register_rest_route( self::NAMESPACE, '/settings', array(
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( $this, 'handle_get_settings' ),
				'permission_callback' => array( $this, 'check_admin_permission' ),
			),
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( $this, 'handle_save_settings' ),
				'permission_callback' => array( $this, 'check_admin_permission' ),
			),
		) );

		// POST /patch — update a single plugin.
		register_rest_route( self::NAMESPACE, '/patch', array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => array( $this, 'handle_patch' ),
			'permission_callback' => array( $this, 'check_admin_permission' ),
			'args'                => array(
				'plugin_file' => array(
					'required'          => true,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				),
			),
		) );

		// POST /patch-bulk — bulk patch plugins by severity or all.
		register_rest_route( self::NAMESPACE, '/patch-bulk', array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => array( $this, 'handle_patch_bulk' ),
			'permission_callback' => array( $this, 'check_admin_permission' ),
		) );

		// POST /trial/start — start 3-day trial.
		register_rest_route( self::NAMESPACE, '/trial/start', array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => array( $this, 'handle_trial_start' ),
			'permission_callback' => array( $this, 'check_admin_permission' ),
		) );

		// GET + DELETE /events — security events log.
		register_rest_route( self::NAMESPACE, '/events', array(
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( $this, 'handle_get_events' ),
				'permission_callback' => array( $this, 'check_admin_permission' ),
			),
			array(
				'methods'             => WP_REST_Server::DELETABLE,
				'callback'            => array( $this, 'handle_clear_events' ),
				'permission_callback' => array( $this, 'check_admin_permission' ),
			),
		) );

		// GET /plugins/export — export plugin inventory as JSON.
		register_rest_route( self::NAMESPACE, '/plugins/export', array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => array( $this, 'handle_export_plugins' ),
			'permission_callback' => array( $this, 'check_admin_permission' ),
		) );

		// POST /plugins/deactivate — emergency deactivate a plugin.
		register_rest_route( self::NAMESPACE, '/plugins/deactivate', array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => array( $this, 'handle_deactivate_plugin' ),
			'permission_callback' => array( $this, 'check_admin_permission' ),
			'args'                => array(
				'plugin_file' => array(
					'required'          => true,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				),
			),
		) );

		// GET + DELETE /patch-history — return or clear patch history.
		register_rest_route( self::NAMESPACE, '/patch-history', array(
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( $this, 'handle_get_patch_history' ),
				'permission_callback' => array( $this, 'check_admin_permission' ),
			),
			array(
				'methods'             => WP_REST_Server::DELETABLE,
				'callback'            => array( $this, 'handle_clear_patch_history' ),
				'permission_callback' => array( $this, 'check_admin_permission' ),
			),
		) );

		// POST /patch/rollback — rollback a previously patched plugin.
		register_rest_route( self::NAMESPACE, '/patch/rollback', array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => array( $this, 'handle_rollback' ),
			'permission_callback' => array( $this, 'check_admin_permission' ),
			'args'                => array(
				'plugin_file' => array(
					'required'          => true,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				),
				'version' => array(
					'required'          => true,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				),
			),
		) );
	}

	/**
	 * Permission check — require manage_options.
	 *
	 * @return bool|WP_Error
	 */
	public function check_admin_permission() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return new WP_Error(
				'rest_forbidden',
				__( 'You do not have permission to access this resource.', 'securewp-sentinel' ),
				array( 'status' => 403 )
			);
		}
		return true;
	}

	// ─── Route Handlers ─────────────────────────────────────────────────────

	/**
	 * GET /scan — run a full scan and persist results.
	 *
	 * @param WP_REST_Request $request
	 * @return WP_REST_Response
	 */
	public function handle_scan( $request ) {
		$results = $this->scanner()->run_scan();

		$total = isset( $results['total_plugins'] ) ? $results['total_plugins'] : 0;
		$vulns = isset( $results['vulnerable_plugins'] ) ? $results['vulnerable_plugins'] : 0;
		$this->log_event(
			'scan_complete',
			sprintf( 'Full scan completed: %d plugins scanned, %d vulnerabilities found.', $total, $vulns ),
			$vulns > 0 ? 'warning' : 'success'
		);

		// Persist scan snapshot for analytics time-series.
		$this->record_scan_snapshot( $results );

		$this->invalidate_analytics_cache();

		return rest_ensure_response( $results );
	}

	/**
	 * GET /plugins — return plugin list from last scan (or live).
	 *
	 * @param WP_REST_Request $request
	 * @return WP_REST_Response
	 */
	public function handle_get_plugins( $request ) {
		$last_scan = get_option( 'securewp_sentinel_last_scan', array() );

		if ( ! empty( $last_scan['plugins'] ) ) {
			return rest_ensure_response( $last_scan['plugins'] );
		}

		// No cached scan — return a live plugin list without vulnerability data.
		$plugins = $this->scanner()->get_installed_plugins();
		return rest_ensure_response( $plugins );
	}

	/**
	 * GET /analytics/summary — aggregated dashboard stats.
	 *
	 * @param WP_REST_Request $request
	 * @return WP_REST_Response
	 */
	public function handle_analytics_summary( $request ) {
		$transient_key = 'swp_analytics_summary_cache';
		$cached = get_transient( $transient_key );
		if ( false !== $cached ) {
			return rest_ensure_response( $cached );
		}

		$last_scan = get_option( 'securewp_sentinel_last_scan', array() );
		$settings  = get_option( 'securewp_sentinel_settings', array() );

		$total_plugins      = isset( $last_scan['total_plugins'] ) ? $last_scan['total_plugins'] : 0;
		$vulnerable_plugins = isset( $last_scan['vulnerable_plugins'] ) ? $last_scan['vulnerable_plugins'] : 0;
		$outdated_plugins   = isset( $last_scan['outdated_plugins'] ) ? $last_scan['outdated_plugins'] : 0;
		$scan_time          = isset( $last_scan['scan_time'] ) ? $last_scan['scan_time'] : null;
		$risk_score         = isset( $last_scan['risk_score'] ) ? $last_scan['risk_score'] : 0;

		// Calculate security score (100 minus deductions).
		$security_score = 100;
		if ( $total_plugins > 0 ) {
			$vuln_penalty    = min( 50, $vulnerable_plugins * 15 );
			$outdated_penalty = min( 30, $outdated_plugins * 3 );
			$security_score  = max( 0, 100 - $vuln_penalty - $outdated_penalty );
		}

		// Human-readable "last scan" label.
		$last_scan_label = __( 'Never', 'securewp-sentinel' );
		if ( $scan_time ) {
			$last_scan_label = human_time_diff( strtotime( $scan_time ), current_time( 'timestamp' ) )
				. ' ' . __( 'ago', 'securewp-sentinel' );
		}

		$auto_patch_enabled = ! empty( $settings['auto_patch_enabled'] );

		$response_data = array(
			'total_plugins'      => $total_plugins,
			'vulnerable_plugins' => $vulnerable_plugins,
			'outdated_plugins'   => $outdated_plugins,
			'security_score'     => $security_score,
			'risk_score'         => $risk_score,
			'scan_time'          => $scan_time,
			'last_scan_label'    => $last_scan_label,
			'auto_patch_enabled' => $auto_patch_enabled,
			'plugins'            => isset( $last_scan['plugins'] ) ? $last_scan['plugins'] : array(),
		);

		set_transient( $transient_key, $response_data, 5 * MINUTE_IN_SECONDS );

		return rest_ensure_response( $response_data );
	}

	/**
	 * GET /settings — return saved settings.
	 *
	 * @param WP_REST_Request $request
	 * @return WP_REST_Response
	 */
	public function handle_get_settings( $request ) {
		$settings = get_option( 'securewp_sentinel_settings', array() );
		$defaults = $this->get_default_settings();
		$settings = wp_parse_args( $settings, $defaults );

		// Never expose the raw API key — return a masked version.
		if ( ! empty( $settings['api_key'] ) ) {
			$settings['api_key_masked'] = $this->mask_key( $settings['api_key'] );
			$settings['api_key_set']    = true;
		} else {
			$settings['api_key_masked'] = '';
			$settings['api_key_set']    = false;
		}
		unset( $settings['api_key'] );

		return rest_ensure_response( $settings );
	}

	/**
	 * POST /settings — validate and save settings.
	 *
	 * @param WP_REST_Request $request
	 * @return WP_REST_Response
	 */
	public function handle_save_settings( $request ) {
		$body     = $request->get_json_params();
		$current  = get_option( 'securewp_sentinel_settings', array() );
		$defaults = $this->get_default_settings();
		$current  = wp_parse_args( $current, $defaults );

		// Whitelist of allowed keys and their sanitizers.
		$sanitizers = array(
			'api_key'              => 'sanitize_text_field',
			'api_provider'         => 'sanitize_text_field',
			'auto_patch_enabled'   => 'rest_sanitize_boolean',
			'patch_severity_mode'  => 'sanitize_text_field',
			'backup_before_patch'  => 'rest_sanitize_boolean',
			'post_patch_scan'      => 'rest_sanitize_boolean',
			'email_enabled'        => 'rest_sanitize_boolean',
			'webhook_enabled'      => 'rest_sanitize_boolean',
			'webhook_url'          => 'esc_url_raw',
			'severity_matrix'      => null,
			'tier'                 => 'sanitize_text_field',
			'payment_env'          => 'sanitize_text_field',
			'payment_public_key'   => 'sanitize_text_field',
			'payment_secret_key'   => 'sanitize_text_field',
		);

		foreach ( $sanitizers as $key => $sanitizer ) {
			if ( ! isset( $body[ $key ] ) ) {
				continue;
			}

			if ( 'severity_matrix' === $key && is_array( $body[ $key ] ) ) {
				$current[ $key ] = $this->sanitize_severity_matrix( $body[ $key ] );
			} elseif ( is_callable( $sanitizer ) ) {
				$current[ $key ] = call_user_func( $sanitizer, $body[ $key ] );
			}
		}

		update_option( 'securewp_sentinel_settings', $current );

		return rest_ensure_response( array(
			'success' => true,
			'message' => __( 'Settings saved.', 'securewp-sentinel' ),
		) );
	}

	/**
	 * POST /patch — update a plugin.
	 *
	 * @param WP_REST_Request $request
	 * @return WP_REST_Response
	 */
	public function handle_patch( $request ) {
		$plugin_file = $request->get_param( 'plugin_file' );

		if ( empty( $plugin_file ) ) {
			return new WP_Error(
				'missing_plugin',
				__( 'Plugin file parameter is required.', 'securewp-sentinel' ),
				array( 'status' => 400 )
			);
		}

		// Capture pre-patch version info for history logging.
		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}
		$all_plugins  = get_plugins();
		$plugin_name  = isset( $all_plugins[ $plugin_file ] ) ? $all_plugins[ $plugin_file ]['Name'] : $plugin_file;
		$from_version = isset( $all_plugins[ $plugin_file ] ) ? $all_plugins[ $plugin_file ]['Version'] : '?';
		$update_data  = get_site_transient( 'update_plugins' );
		$to_version   = ( is_object( $update_data ) && isset( $update_data->response[ $plugin_file ] ) ) ? $update_data->response[ $plugin_file ]->new_version : '?';

		$result = $this->patcher()->apply_patch( $plugin_file );

		if ( is_wp_error( $result ) ) {
			$this->log_patch( $plugin_file, $plugin_name, $from_version, $to_version, 'failed' );
			return $result;
		}

		$this->log_patch( $plugin_file, $plugin_name, $from_version, $to_version, 'applied' );
		$this->invalidate_analytics_cache();

		return rest_ensure_response( array(
			'success' => true,
			'message' => sprintf(
				/* translators: %s: plugin file */
				__( 'Plugin %s has been updated.', 'securewp-sentinel' ),
				$plugin_file
			),
		) );
	}

	// ─── Bulk / Events / Export Handlers ─────────────────────────────────────

	/**
	 * POST /patch-bulk — patch all outdated plugins (optionally filtered by severity).
	 *
	 * @param WP_REST_Request $request
	 * @return WP_REST_Response
	 */
	public function handle_patch_bulk( $request ) {
		$severity = sanitize_text_field( $request->get_param( 'severity' ) );
		$last_scan = get_option( 'securewp_sentinel_last_scan', array() );
		$plugins   = isset( $last_scan['plugins'] ) ? $last_scan['plugins'] : array();

		if ( empty( $plugins ) ) {
			$plugins = $this->scanner()->get_installed_plugins();
		}

		$patched = 0;
		$failed  = 0;

		foreach ( $plugins as $p ) {
			if ( empty( $p['has_update'] ) ) {
				continue;
			}

			if ( 'critical' === $severity ) {
				$risk = isset( $p['vulnerabilities']['max_severity'] ) ? $p['vulnerabilities']['max_severity'] : 'none';
				if ( ! in_array( $risk, array( 'critical', 'high' ), true ) ) {
					continue;
				}
			}

			$p_from = isset( $p['version'] ) ? $p['version'] : '?';
			$p_to   = isset( $p['update_version'] ) ? $p['update_version'] : '?';
			$result = $this->patcher()->apply_patch( $p['file'] );
			if ( is_wp_error( $result ) ) {
				$this->log_patch( $p['file'], $p['name'], $p_from, $p_to, 'failed' );
				$failed++;
			} else {
				$this->log_patch( $p['file'], $p['name'], $p_from, $p_to, 'applied' );
				$patched++;
			}
		}

		$this->log_event(
			'bulk_patch',
			sprintf( '%d plugins patched, %d failed.', $patched, $failed ),
			$failed > 0 ? 'warning' : 'success'
		);

		$this->invalidate_analytics_cache();

		return rest_ensure_response( array(
			'success' => true,
			'patched' => $patched,
			'failed'  => $failed,
			'message' => sprintf(
				__( '%d plugins patched successfully, %d failed.', 'securewp-sentinel' ),
				$patched,
				$failed
			),
		) );
	}

	/**
	 * POST /trial/start — activate the 3-day free trial.
	 *
	 * @param WP_REST_Request $request
	 * @return WP_REST_Response
	 */
	public function handle_trial_start( $request ) {
		if ( \SecureWP\Sentinel\Core\Trial::is_active() ) {
			return rest_ensure_response( array(
				'success' => true,
				'message' => __( 'Trial is already active.', 'securewp-sentinel' ),
			) );
		}

		if ( \SecureWP\Sentinel\Core\Trial::is_expired() ) {
			return new WP_Error(
				'trial_expired',
				__( 'You have already used your 3-day free trial.', 'securewp-sentinel' ),
				array( 'status' => 403 )
			);
		}

		\SecureWP\Sentinel\Core\Trial::activate();

		$this->log_event(
			'trial_started',
			__( '3-day free trial activated.', 'securewp-sentinel' ),
			'success'
		);

		return rest_ensure_response( array(
			'success' => true,
			'message' => __( 'Your 3-day free trial is now active!', 'securewp-sentinel' ),
			'expiry'  => \SecureWP\Sentinel\Core\Trial::get_expiry_date( 'M j, Y' ),
		) );
	}

	/**
	 * GET /events — return security events.
	 *
	 * @param WP_REST_Request $request
	 * @return WP_REST_Response
	 */
	public function handle_get_events( $request ) {
		$events = get_option( 'securewp_sentinel_events', array() );
		return rest_ensure_response( $events );
	}

	/**
	 * DELETE /events — clear all security events.
	 *
	 * @param WP_REST_Request $request
	 * @return WP_REST_Response
	 */
	public function handle_clear_events( $request ) {
		update_option( 'securewp_sentinel_events', array() );
		return rest_ensure_response( array(
			'success' => true,
			'message' => __( 'All events cleared.', 'securewp-sentinel' ),
		) );
	}

	/**
	 * GET /plugins/export — export plugin inventory as JSON download.
	 *
	 * @param WP_REST_Request $request
	 * @return WP_REST_Response
	 */
	public function handle_export_plugins( $request ) {
		$last_scan = get_option( 'securewp_sentinel_last_scan', array() );
		$plugins   = isset( $last_scan['plugins'] ) ? $last_scan['plugins'] : array();

		if ( empty( $plugins ) ) {
			$plugins = $this->scanner()->get_installed_plugins();
		}

		$export = array();
		foreach ( $plugins as $p ) {
			$export[] = array(
				'name'           => $p['name'],
				'slug'           => $p['slug'],
				'version'        => $p['version'],
				'is_active'      => ! empty( $p['is_active'] ),
				'has_update'     => ! empty( $p['has_update'] ),
				'update_version' => isset( $p['update_version'] ) ? $p['update_version'] : null,
				'risk_level'     => isset( $p['vulnerabilities']['max_severity'] ) ? $p['vulnerabilities']['max_severity'] : 'none',
				'vuln_count'     => isset( $p['vulnerabilities']['count'] ) ? $p['vulnerabilities']['count'] : 0,
			);
		}

		return rest_ensure_response( array(
			'generated' => current_time( 'c' ),
			'total'     => count( $export ),
			'plugins'   => $export,
		) );
	}

	/**
	 * POST /plugins/deactivate — emergency deactivate a plugin.
	 *
	 * @param WP_REST_Request $request
	 * @return WP_REST_Response
	 */
	public function handle_deactivate_plugin( $request ) {
		$plugin_file = $request->get_param( 'plugin_file' );

		if ( ! function_exists( 'deactivate_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		if ( ! is_plugin_active( $plugin_file ) ) {
			return new WP_Error(
				'not_active',
				__( 'Plugin is already inactive.', 'securewp-sentinel' ),
				array( 'status' => 400 )
			);
		}

		deactivate_plugins( $plugin_file );

		$this->log_event(
			'plugin_deactivated',
			sprintf( 'Plugin %s deactivated via emergency kill.', $plugin_file ),
			'warning'
		);

		return rest_ensure_response( array(
			'success' => true,
			'message' => sprintf(
				__( 'Plugin %s has been deactivated.', 'securewp-sentinel' ),
				$plugin_file
			),
		) );
	}

	// ─── Patch History & Rollback Handlers ───────────────────────────────────

	/**
	 * GET /patch-history — return combined patch queue (pending + history).
	 *
	 * @param WP_REST_Request $request
	 * @return WP_REST_Response
	 */
	public function handle_get_patch_history( $request ) {
		$history = get_option( 'securewp_sentinel_patch_history', array() );
		return rest_ensure_response( $history );
	}

	/**
	 * DELETE /patch-history — remove all finished (non-pending) patch records.
	 *
	 * @param WP_REST_Request $request
	 * @return WP_REST_Response
	 */
	public function handle_clear_patch_history( $request ) {
		$history = get_option( 'securewp_sentinel_patch_history', array() );
		$kept    = array();
		$cleared = 0;

		foreach ( $history as $entry ) {
			// Keep only entries that are still "pending".
			if ( isset( $entry['status'] ) && 'pending' === $entry['status'] ) {
				$kept[] = $entry;
			} else {
				$cleared++;
			}
		}

		update_option( 'securewp_sentinel_patch_history', $kept, false );

		return rest_ensure_response( array(
			'success' => true,
			'cleared' => $cleared,
			'message' => sprintf(
				/* translators: %d: number of items cleared */
				__( '%d finished patch record(s) cleared.', 'securewp-sentinel' ),
				$cleared
			),
		) );
	}

	/**
	 * POST /patch/rollback — rollback a plugin to its previous version.
	 *
	 * @param WP_REST_Request $request
	 * @return WP_REST_Response|WP_Error
	 */
	public function handle_rollback( $request ) {
		$plugin_file = $request->get_param( 'plugin_file' );
		$version     = $request->get_param( 'version' );

		if ( empty( $plugin_file ) || empty( $version ) ) {
			return new WP_Error(
				'missing_params',
				__( 'Plugin file and version are required.', 'securewp-sentinel' ),
				array( 'status' => 400 )
			);
		}

		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$all_plugins = get_plugins();
		if ( ! isset( $all_plugins[ $plugin_file ] ) ) {
			return new WP_Error(
				'plugin_not_found',
				__( 'Plugin not found.', 'securewp-sentinel' ),
				array( 'status' => 404 )
			);
		}

		$slug = dirname( $plugin_file );
		if ( '.' === $slug ) {
			$slug = basename( $plugin_file, '.php' );
		}

		// Use the WordPress.org API to get the previous version download URL.
		$api_url  = 'https://api.wordpress.org/plugins/info/1.2/?action=plugin_information&request[slug]=' . rawurlencode( $slug ) . '&request[fields][versions]=1';
		$response = wp_remote_get( $api_url, array( 'timeout' => 15 ) );

		if ( is_wp_error( $response ) ) {
			$this->log_patch( $plugin_file, $all_plugins[ $plugin_file ]['Name'], $all_plugins[ $plugin_file ]['Version'], $version, 'failed', 'rollback' );
			return new WP_Error( 'api_error', __( 'Could not reach WordPress.org API.', 'securewp-sentinel' ), array( 'status' => 502 ) );
		}

		$body = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( empty( $body['versions'][ $version ] ) ) {
			$this->log_patch( $plugin_file, $all_plugins[ $plugin_file ]['Name'], $all_plugins[ $plugin_file ]['Version'], $version, 'failed', 'rollback' );
			return new WP_Error( 'version_not_found', sprintf( __( 'Version %s not available on WordPress.org.', 'securewp-sentinel' ), $version ), array( 'status' => 404 ) );
		}

		$download_url = $body['versions'][ $version ];

		require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
		require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader-skin.php';

		$skin     = new Automatic_Upgrader_Skin();
		$upgrader = new Plugin_Upgrader( $skin );

		// Override the download URL to point to the specific version.
		add_filter( 'upgrader_pre_download', function() use ( $download_url ) {
			return download_url( $download_url );
		}, 10, 0 );

		$result = $upgrader->upgrade( $plugin_file );

		remove_all_filters( 'upgrader_pre_download' );

		$current_version = $all_plugins[ $plugin_file ]['Version'];

		if ( is_wp_error( $result ) || false === $result ) {
			$this->log_patch( $plugin_file, $all_plugins[ $plugin_file ]['Name'], $current_version, $version, 'failed', 'rollback' );
			return new WP_Error( 'rollback_failed', __( 'Rollback failed.', 'securewp-sentinel' ), array( 'status' => 500 ) );
		}

		$this->log_patch( $plugin_file, $all_plugins[ $plugin_file ]['Name'], $current_version, $version, 'rolled_back', 'rollback' );
		$this->log_event( 'rollback', sprintf( 'Rolled back %s from %s to %s.', $all_plugins[ $plugin_file ]['Name'], $current_version, $version ), 'warning' );

		return rest_ensure_response( array(
			'success' => true,
			'message' => sprintf( __( '%s rolled back to version %s.', 'securewp-sentinel' ), $all_plugins[ $plugin_file ]['Name'], $version ),
		) );
	}

	/**
	 * Record a patch operation in patch history.
	 *
	 * @param string $plugin_file Plugin file path.
	 * @param string $name        Plugin display name.
	 * @param string $from_ver    Previous version.
	 * @param string $to_ver      Target version.
	 * @param string $status      applied|failed|rolled_back.
	 * @param string $action      patch|rollback.
	 */
	private function log_patch( $plugin_file, $name, $from_ver, $to_ver, $status, $action = 'patch' ) {
		$history = get_option( 'securewp_sentinel_patch_history', array() );

		$slug = dirname( $plugin_file );
		if ( '.' === $slug ) {
			$slug = basename( $plugin_file, '.php' );
		}

		array_unshift( $history, array(
			'plugin_file'  => $plugin_file,
			'slug'         => $slug,
			'name'         => $name,
			'from_version' => $from_ver,
			'to_version'   => $to_ver,
			'status'       => $status,
			'action'       => $action,
			'time'         => current_time( 'mysql' ),
			'timestamp'    => current_time( 'timestamp' ),
		) );

		// Keep last 500 records.
		$history = array_slice( $history, 0, 500 );
		update_option( 'securewp_sentinel_patch_history', $history, false );
	}

	/**
	 * Log a security event.
	 *
	 * @param string $type    Event type slug.
	 * @param string $message Human-readable message.
	 * @param string $level   Severity: success|warning|error|info.
	 */
	private function log_event( $type, $message, $level = 'info' ) {
		$events = get_option( 'securewp_sentinel_events', array() );
		array_unshift( $events, array(
			'type'    => $type,
			'message' => $message,
			'level'   => $level,
			'time'    => current_time( 'mysql' ),
		) );
		$events = array_slice( $events, 0, 100 );
		update_option( 'securewp_sentinel_events', $events );
	}

	// ─── Helpers ─────────────────────────────────────────────────────────────

	/**
	 * Default settings.
	 *
	 * @return array
	 */
	private function get_default_settings() {
		return array(
			'api_key'              => '',
			'api_provider'         => 'wpscan',
			'auto_patch_enabled'   => false,
			'patch_severity_mode'  => 'critical_only',
			'backup_before_patch'  => false,
			'post_patch_scan'      => false,
			'email_enabled'        => true,
			'webhook_enabled'      => false,
			'webhook_url'          => '',
			'severity_matrix'      => array(
				'emergency' => array( 'dashboard' => true, 'email' => true, 'webhook' => true ),
				'critical'  => array( 'dashboard' => true, 'email' => true, 'webhook' => true ),
				'warning'   => array( 'dashboard' => true, 'email' => true, 'webhook' => false ),
				'status'    => array( 'dashboard' => true, 'email' => false, 'webhook' => false ),
			),
			'payment_env'          => 'sandbox',
			'payment_public_key'   => '',
			'payment_secret_key'   => '',
		);
	}

	/**
	 * Mask an API key for safe display.
	 *
	 * @param string $key
	 * @return string
	 */
	private function mask_key( $key ) {
		if ( strlen( $key ) <= 8 ) {
			return str_repeat( '•', strlen( $key ) );
		}
		return substr( $key, 0, 4 ) . str_repeat( '•', strlen( $key ) - 8 ) . substr( $key, -4 );
	}

	/**
	 * Sanitize the severity matrix array.
	 *
	 * @param array $matrix
	 * @return array
	 */
	private function sanitize_severity_matrix( $matrix ) {
		$allowed_levels   = array( 'emergency', 'critical', 'warning', 'status' );
		$allowed_channels = array( 'dashboard', 'email', 'webhook' );
		$clean            = array();

		foreach ( $allowed_levels as $level ) {
			$clean[ $level ] = array();
			foreach ( $allowed_channels as $channel ) {
				$clean[ $level ][ $channel ] = ! empty( $matrix[ $level ][ $channel ] );
			}
		}

		return $clean;
	}

	// ─── Analytics History ──────────────────────────────────────────────────

	/**
	 * Record a scan snapshot for time-series analytics.
	 *
	 * Stores one data point per day (keyed by Y-m-d). Keeps up to 90 days
	 * of history in a single wp_option row.
	 *
	 * @param array $scan_results Output from \SecureWP\Sentinel\Modules\Scanner\Scanner::run_scan().
	 */
	private function record_scan_snapshot( $scan_results ) {
		$history = get_option( 'securewp_sentinel_scan_history', array() );
		$today   = current_time( 'Y-m-d' );

		// Count vulnerability severity breakdown from plugin data.
		$severity_counts = array( 'critical' => 0, 'high' => 0, 'medium' => 0, 'low' => 0 );
		$plugins = isset( $scan_results['plugins'] ) ? $scan_results['plugins'] : array();

		foreach ( $plugins as $p ) {
			if ( empty( $p['vulnerabilities']['items'] ) ) {
				continue;
			}
			foreach ( $p['vulnerabilities']['items'] as $vuln ) {
				$sev = isset( $vuln['severity'] ) ? $vuln['severity'] : 'medium';
				if ( isset( $severity_counts[ $sev ] ) ) {
					$severity_counts[ $sev ]++;
				}
			}
		}

		// Compute patch success rate from patch history.
		$patch_history = get_option( 'securewp_sentinel_patch_history', array() );
		$total_patches = 0;
		$success_patches = 0;
		foreach ( $patch_history as $ph ) {
			$total_patches++;
			if ( 'applied' === $ph['status'] || 'rolled_back' === $ph['status'] ) {
				$success_patches++;
			}
		}
		$patch_success_rate = $total_patches > 0 ? round( ( $success_patches / $total_patches ) * 100, 1 ) : 100;

		$history[ $today ] = array(
			'date'              => $today,
			'total_plugins'     => isset( $scan_results['total_plugins'] ) ? (int) $scan_results['total_plugins'] : 0,
			'vulnerable_count'  => isset( $scan_results['vulnerable_plugins'] ) ? (int) $scan_results['vulnerable_plugins'] : 0,
			'outdated_count'    => isset( $scan_results['outdated_plugins'] ) ? (int) $scan_results['outdated_plugins'] : 0,
			'risk_score'        => isset( $scan_results['risk_score'] ) ? (int) $scan_results['risk_score'] : 0,
			'security_score'    => $this->compute_security_score( $scan_results ),
			'severity_breakdown'=> $severity_counts,
			'patch_success_rate'=> $patch_success_rate,
			'total_patches'     => $total_patches,
			'scan_time'         => current_time( 'mysql' ),
		);

		// Keep only the last 90 days.
		ksort( $history );
		$history = array_slice( $history, -90, 90, true );

		update_option( 'securewp_sentinel_scan_history', $history, false );
	}

	/**
	 * GET /analytics/history — return time-series scan data for charts.
	 *
	 * @param WP_REST_Request $request
	 * @return WP_REST_Response
	 */
	public function handle_analytics_history( $request ) {
		$days    = $request->get_param( 'days' );
		$days    = max( 1, min( 90, (int) $days ) );

		$transient_key = 'swp_analytics_history_cache_' . $days;
		$cached = get_transient( $transient_key );
		if ( false !== $cached ) {
			return rest_ensure_response( $cached );
		}

		$history = get_option( 'securewp_sentinel_scan_history', array() );

		// Filter to requested date range.
		$cutoff  = gmdate( 'Y-m-d', strtotime( "-{$days} days", current_time( 'timestamp' ) ) );
		$filtered = array();
		foreach ( $history as $date => $snapshot ) {
			if ( $date >= $cutoff ) {
				$filtered[] = $snapshot;
			}
		}

		// Aggregate totals for the period.
		$total_vulns_found    = 0;
		$latest_severity      = array( 'critical' => 0, 'high' => 0, 'medium' => 0, 'low' => 0 );
		$latest_patch_rate    = 100;
		$latest_total_patches = 0;

		if ( ! empty( $filtered ) ) {
			$latest = end( $filtered );
			$latest_severity      = isset( $latest['severity_breakdown'] ) ? $latest['severity_breakdown'] : $latest_severity;
			$latest_patch_rate    = isset( $latest['patch_success_rate'] ) ? $latest['patch_success_rate'] : 100;
			$latest_total_patches = isset( $latest['total_patches'] ) ? $latest['total_patches'] : 0;

			foreach ( $filtered as $snap ) {
				$total_vulns_found += isset( $snap['vulnerable_count'] ) ? $snap['vulnerable_count'] : 0;
			}
		}

		$response_data = array(
			'days'               => $days,
			'data_points'        => array_values( $filtered ),
			'summary'            => array(
				'total_scans'        => count( $filtered ),
				'total_vulns_found'  => $total_vulns_found,
				'severity_breakdown' => $latest_severity,
				'patch_success_rate' => $latest_patch_rate,
				'total_patches'      => $latest_total_patches,
			),
		);

		set_transient( $transient_key, $response_data, 5 * MINUTE_IN_SECONDS );

		return rest_ensure_response( $response_data );
	}

	/**
	 * Invalidate analytics cache.
	 */
	private function invalidate_analytics_cache() {
		delete_transient( 'swp_analytics_summary_cache' );
		for ( $i = 1; $i <= 90; $i++ ) {
			delete_transient( 'swp_analytics_history_cache_' . $i );
		}
	}

	/**
	 * Compute security score from scan results.
	 *
	 * @param array $scan_results
	 * @return int Score 0-100.
	 */
	private function compute_security_score( $scan_results ) {
		$total   = isset( $scan_results['total_plugins'] ) ? (int) $scan_results['total_plugins'] : 0;
		$vulns   = isset( $scan_results['vulnerable_plugins'] ) ? (int) $scan_results['vulnerable_plugins'] : 0;
		$outdated = isset( $scan_results['outdated_plugins'] ) ? (int) $scan_results['outdated_plugins'] : 0;

		if ( $total === 0 ) {
			return 100;
		}

		$vuln_penalty    = min( 50, $vulns * 15 );
		$outdated_penalty = min( 30, $outdated * 3 );

		return max( 0, 100 - $vuln_penalty - $outdated_penalty );
	}
}
