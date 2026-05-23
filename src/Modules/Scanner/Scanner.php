<?php
/**
 * Scanner class — core scanning business logic.
 *
 * Fetches installed plugins via the WordPress API, checks each against
 * the WPScan vulnerability service, flags outdated plugins via WP core
 * update data, and persists results in wp_options.
 *
 * @package SecureWP\Sentinel\Modules\Scanner
 */

namespace SecureWP\Sentinel\Modules\Scanner;

use SecureWP\Sentinel\Modules\Vulnerabilities\VulnerabilitiesService;
use SecureWP\Sentinel\Core\Trial;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Scanner {

    /**
     * @var VulnerabilitiesService
     */
    private $vuln_service;

    /**
     * Constructor.
     *
     * @param VulnerabilitiesService|null $vuln_service
     */
    public function __construct( $vuln_service = null ) {
        $this->vuln_service = $vuln_service ?: new VulnerabilitiesService();
    }

    /**
     * Get the normalized list of installed plugins with update metadata.
     *
     * @return array
     */
    public function get_installed_plugins() {
        if ( ! function_exists( 'get_plugins' ) ) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }

        $plugins = get_plugins();
        $updates = $this->get_available_updates();

        $plugin_list = array();

        foreach ( $plugins as $plugin_file => $plugin_data ) {
            $slug = dirname( $plugin_file );
            if ( '.' === $slug ) {
                $slug = basename( $plugin_file, '.php' );
            }

            $has_update    = isset( $updates[ $plugin_file ] );
            $update_version = $has_update ? $updates[ $plugin_file ]->new_version : null;

            $plugin_list[] = array(
                'slug'           => $slug,
                'file'           => $plugin_file,
                'name'           => $plugin_data['Name'],
                'version'        => $plugin_data['Version'],
                'author'         => wp_strip_all_tags( $plugin_data['Author'] ?? '' ),
                'is_active'      => is_plugin_active( $plugin_file ),
                'has_update'     => $has_update,
                'update_version' => $update_version,
                'plugin_uri'     => $plugin_data['PluginURI'] ?? '',
                'last_updated'   => $this->get_plugin_file_mtime( $plugin_file ),
            );
        }

        return $plugin_list;
    }

    /**
     * Run a full scan — enrich plugins with vulnerability data and persist results.
     *
     * @return array Scan results.
     */
    public function run_scan() {
        $plugins            = $this->get_installed_plugins();
        $vulnerable_count   = 0;
        $outdated_count     = 0;
        $max_risk           = 0;
        $enriched           = array();

        // Concurrently prefetch ALL vulnerability data to remove synchronous loop latency
        $this->vuln_service->prefetch_plugins( $plugins );

        foreach ( $plugins as $plugin ) {
            // Query vulnerability service.
            $vuln_data = $this->vuln_service->get_for_plugin( $plugin['slug'], $plugin['version'] );

            $plugin['vulnerabilities'] = $vuln_data;
            $plugin['risk_level']      = $vuln_data['max_severity'];
            $plugin['risk_score']      = $vuln_data['risk_score'];

            if ( $vuln_data['has_vulnerabilities'] ) {
                $vulnerable_count++;
            }
            if ( $plugin['has_update'] ) {
                $outdated_count++;
            }

            $max_risk = max( $max_risk, $vuln_data['risk_score'] );

            $enriched[] = $plugin;
        }

        $results = array(
            'success'            => true,
            'total_plugins'      => count( $enriched ),
            'vulnerable_plugins' => $vulnerable_count,
            'outdated_plugins'   => $outdated_count,
            'risk_score'         => $max_risk,
            'plugins'            => $enriched,
            'scan_time'          => current_time( 'mysql' ),
        );

        // Persist scan results.
        update_option( 'securewp_sentinel_last_scan', $results, false );

        return $results;
    }

    /**
     * Get the list of plugins with pending updates from WordPress core.
     *
     * Retrieves data from the 'update_plugins' site transient. Does NOT
     * trigger a synchronous remote update check as it is resource-intensive.
     *
     * @return array Keyed by plugin file path.
     */
    private function get_available_updates() {
        if ( ! function_exists( 'get_site_transient' ) ) {
            return array();
        }

        $update_data = get_site_transient( 'update_plugins' );

        if ( ! is_object( $update_data ) || ! isset( $update_data->response ) ) {
            return array();
        }

        return $update_data->response;
    }

    /**
     * Get plugin last-modified time from the local filesystem.
     *
     * @param string $plugin_file Plugin file path relative to plugins dir.
     * @return string|null ISO date string or null.
     */
    private function get_plugin_file_mtime( $plugin_file ) {
        $full_path = WP_PLUGIN_DIR . '/' . $plugin_file;
        if ( ! file_exists( $full_path ) ) {
            return null;
        }
        $mtime = filemtime( $full_path );
        return $mtime ? gmdate( 'Y-m-d', $mtime ) : null;
    }
}
