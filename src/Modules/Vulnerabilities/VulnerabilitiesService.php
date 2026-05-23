<?php
/**
 * Vulnerabilities class — queries the WPScan API for known CVEs.
 *
 * Results are cached per-plugin in transients for 24 hours to stay
 * within the free-tier rate limit (25 requests / day).
 *
 * @package SecureWP\Sentinel\Modules\Vulnerabilities
 */

namespace SecureWP\Sentinel\Modules\Vulnerabilities;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class VulnerabilitiesService {

    /**
     * WPScan API base URL.
     *
     * @var string
     */
    const API_BASE = 'https://wpscan.com/api/v3/plugins/';

    /**
     * Transient TTL in seconds (24 hours).
     *
     * @var int
     */
    const CACHE_TTL = DAY_IN_SECONDS;

    /**
     * Get the stored WPScan API token from plugin settings.
     *
     * @return string
     */
    private function get_api_token() {
        $settings = get_option( 'securewp_sentinel_settings', array() );
        return isset( $settings['api_key'] ) ? $settings['api_key'] : '';
    }

    /**
     * Get vulnerabilities for a given plugin slug and version.
     *
     * @param string $slug    Plugin slug.
     * @param string $version Current installed version.
     * @return array {
     *     @type bool   $has_vulnerabilities Whether any CVEs affect this version.
     *     @type int    $count               Number of matching CVEs.
     *     @type string $max_severity        Highest severity found (critical|high|medium|low|none).
     *     @type int    $risk_score          Numeric risk 0-100.
     *     @type array  $items               Individual vulnerability records.
     * }
     */
    public function get_for_plugin( $slug, $version ) {
        $empty = array(
            'has_vulnerabilities' => false,
            'count'               => 0,
            'max_severity'        => 'none',
            'risk_score'          => 0,
            'items'               => array(),
        );

        $api_token = $this->get_api_token();
        if ( empty( $api_token ) ) {
            return $empty;
        }

        // Check transient cache first.
        $cache_key = 'swp_vuln_' . md5( $slug );
        $cached    = get_transient( $cache_key );

        if ( false !== $cached ) {
            return $this->filter_by_version( $cached, $version );
        }

        // Fast path for concurrent execution when available:
        // Prefetch should have caught this. If it didn't (e.g. curl_multi not supported), fall back.
        $this->prefetch_plugins( array( array( 'slug' => $slug ) ) );
        
        $cached = get_transient( $cache_key );
        if ( false !== $cached ) {
            return $this->filter_by_version( $cached, $version );
        }

        // Query the WPScan API synchronously if prefetch failed or didn't populate cache.
        // Use a shorter 5s timeout and cache failures to avoid site hangs.

        $api_token = $this->get_api_token();
        if ( empty( $api_token ) ) {
            return $empty;
        }

        // Check transient cache first.
        $cache_key = 'swp_vuln_' . md5( $slug );
        $cached    = get_transient( $cache_key );

        if ( false !== $cached ) {
            return $this->filter_by_version( $cached, $version );
        }

        // Query the WPScan API.
        // Use a shorter 5s timeout and cache failures to avoid site hangs.
        $response = wp_remote_get( self::API_BASE . rawurlencode( $slug ), array(
            'timeout' => 5,
            'headers' => array(
                'Authorization' => 'Token token=' . $api_token,
            ),
        ) );

        if ( is_wp_error( $response ) ) {
            return $empty;
        }

        $code = wp_remote_retrieve_response_code( $response );
        if ( 200 !== $code ) {
            // 404 = plugin not in DB (clean), 403 = bad token, 429 = rate limit.
            // If we hit a rate limit (429), cache for longer to avoid repeated failures.
            $ttl = ( 429 === $code ) ? DAY_IN_SECONDS : self::CACHE_TTL;
            set_transient( $cache_key, array(), $ttl );
            return $empty;
        }

        $body = json_decode( wp_remote_retrieve_body( $response ), true );
        if ( ! is_array( $body ) || ! isset( $body[ $slug ] ) ) {
            set_transient( $cache_key, array(), self::CACHE_TTL );
            return $empty;
        }

        $plugin_data    = $body[ $slug ];
        $vulnerabilities = isset( $plugin_data['vulnerabilities'] ) ? $plugin_data['vulnerabilities'] : array();

        // Normalise each vulnerability record.
        $normalised = array();
        foreach ( $vulnerabilities as $vuln ) {
            $normalised[] = array(
                'id'          => isset( $vuln['id'] ) ? (int) $vuln['id'] : 0,
                'title'       => isset( $vuln['title'] ) ? sanitize_text_field( $vuln['title'] ) : '',
                'severity'    => $this->map_cvss_severity( $vuln ),
                'cvss_score'  => isset( $vuln['cvss']['score'] ) ? (float) $vuln['cvss']['score'] : 0,
                'fixed_in'    => isset( $vuln['fixed_in'] ) ? sanitize_text_field( $vuln['fixed_in'] ) : null,
                'references'  => isset( $vuln['references'] ) ? $vuln['references'] : array(),
                'published'   => isset( $vuln['published_date'] ) ? sanitize_text_field( $vuln['published_date'] ) : '',
            );
        }

        // Cache all vulnerabilities for this slug.
        set_transient( $cache_key, $normalised, self::CACHE_TTL );

        return $this->filter_by_version( $normalised, $version );
    }

    /**
     * Concurrently fetch missing vulnerability data for a batch of plugins.
     * Uses curl_multi for high-performance, non-blocking requests.
     *
     * @param array $plugins Array of plugin data arrays (with 'slug').
     */
    public function prefetch_plugins( $plugins ) {
        $api_token = $this->get_api_token();
        if ( empty( $api_token ) ) {
            return;
        }

        // Check what's missing from the transient cache.
        $missing_slugs = array();
        foreach ( $plugins as $plugin ) {
            $slug      = $plugin['slug'];
            $cache_key = 'swp_vuln_' . md5( $slug );
            if ( false === get_transient( $cache_key ) ) {
                $missing_slugs[] = $slug;
            }
        }

        if ( empty( $missing_slugs ) ) {
            return;
        }

        // Fallback to doing nothing if curl_multi is unavailable (get_for_plugin will fallback to sequential).
        if ( ! function_exists( 'curl_multi_init' ) ) {
            return;
        }

        $multi_handle = curl_multi_init();
        $curl_handles = array();

        foreach ( $missing_slugs as $slug ) {
            $url = self::API_BASE . rawurlencode( $slug );
            $ch  = curl_init( $url );
            curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
            curl_setopt( $ch, CURLOPT_TIMEOUT, 5 );
            curl_setopt( $ch, CURLOPT_HTTPHEADER, array(
                'Authorization: Token token=' . $api_token
            ) );
            curl_setopt( $ch, CURLOPT_SSL_VERIFYPEER, false ); // Prevent local cert issues
            
            curl_multi_add_handle( $multi_handle, $ch );
            $curl_handles[ $slug ] = $ch;
        }

        $running = null;
        do {
            curl_multi_exec( $multi_handle, $running );
            curl_multi_select( $multi_handle );
        } while ( $running > 0 );

        foreach ( $curl_handles as $slug => $ch ) {
            $code      = curl_getinfo( $ch, CURLINFO_HTTP_CODE );
            $response  = curl_multi_getcontent( $ch );
            $cache_key = 'swp_vuln_' . md5( $slug );

            curl_multi_remove_handle( $multi_handle, $ch );
            curl_close( $ch );

            if ( 200 !== $code ) {
                $ttl = ( 429 === $code ) ? DAY_IN_SECONDS : self::CACHE_TTL;
                set_transient( $cache_key, array(), $ttl );
                continue;
            }

            $body = json_decode( $response, true );
            if ( ! is_array( $body ) || ! isset( $body[ $slug ] ) ) {
                set_transient( $cache_key, array(), self::CACHE_TTL );
                continue;
            }

            $vulnerabilities = isset( $body[ $slug ]['vulnerabilities'] ) ? $body[ $slug ]['vulnerabilities'] : array();
            $normalised      = array();

            foreach ( $vulnerabilities as $vuln ) {
                $normalised[] = array(
                    'id'          => isset( $vuln['id'] ) ? (int) $vuln['id'] : 0,
                    'title'       => isset( $vuln['title'] ) ? sanitize_text_field( $vuln['title'] ) : '',
                    'severity'    => $this->map_cvss_severity( $vuln ),
                    'cvss_score'  => isset( $vuln['cvss']['score'] ) ? (float) $vuln['cvss']['score'] : 0,
                    'fixed_in'    => isset( $vuln['fixed_in'] ) ? sanitize_text_field( $vuln['fixed_in'] ) : null,
                    'references'  => isset( $vuln['references'] ) ? $vuln['references'] : array(),
                    'published'   => isset( $vuln['published_date'] ) ? sanitize_text_field( $vuln['published_date'] ) : '',
                );
            }

            set_transient( $cache_key, $normalised, self::CACHE_TTL );
        }

        curl_multi_close( $multi_handle );
    }

    /**
     * Filter cached vulnerabilities to only those affecting the installed version.
     *
     * A vulnerability affects a version if:
     * - fixed_in is null (no fix available → all versions affected), or
     * - installed version < fixed_in.
     *
     * @param array  $all_vulns All cached vulnerabilities for this plugin.
     * @param string $version   Installed version string.
     * @return array Filtered result set (same shape as get_for_plugin return).
     */
    private function filter_by_version( $all_vulns, $version ) {
        $matching = array();

        foreach ( $all_vulns as $vuln ) {
            if ( empty( $vuln['fixed_in'] ) || version_compare( $version, $vuln['fixed_in'], '<' ) ) {
                $matching[] = $vuln;
            }
        }

        $max_severity = 'none';
        $risk_score   = 0;
        $severity_map = array( 'critical' => 4, 'high' => 3, 'medium' => 2, 'low' => 1, 'none' => 0 );

        foreach ( $matching as $vuln ) {
            $sev = isset( $vuln['severity'] ) ? $vuln['severity'] : 'none';
            if ( ( $severity_map[ $sev ] ?? 0 ) > ( $severity_map[ $max_severity ] ?? 0 ) ) {
                $max_severity = $sev;
            }
            $risk_score = max( $risk_score, isset( $vuln['cvss_score'] ) ? (int) round( $vuln['cvss_score'] * 10 ) : 0 );
        }

        return array(
            'has_vulnerabilities' => count( $matching ) > 0,
            'count'               => count( $matching ),
            'max_severity'        => $max_severity,
            'risk_score'          => min( 100, $risk_score ),
            'items'               => $matching,
        );
    }

    /**
     * Map CVSS score to a severity label.
     *
     * @param array $vuln Raw WPScan vulnerability record.
     * @return string critical|high|medium|low
     */
    private function map_cvss_severity( $vuln ) {
        $score = isset( $vuln['cvss']['score'] ) ? (float) $vuln['cvss']['score'] : 0;

        if ( $score >= 9.0 ) {
            return 'critical';
        } elseif ( $score >= 7.0 ) {
            return 'high';
        } elseif ( $score >= 4.0 ) {
            return 'medium';
        } elseif ( $score > 0 ) {
            return 'low';
        }
        return 'medium'; // Default if no CVSS data.
    }

    /**
     * Clear the transient cache for a specific plugin or all plugins.
     *
     * @param string|null $slug Plugin slug, or null to clear all.
     */
    public function clear_cache( $slug = null ) {
        if ( $slug ) {
            delete_transient( 'swp_vuln_' . md5( $slug ) );
        } else {
            global $wpdb;
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery
            $wpdb->query(
                "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_swp_vuln_%' OR option_name LIKE '_transient_timeout_swp_vuln_%'"
            );
        }
    }
}
