<?php
/**
 * Patcher class — updates plugins via the WordPress Plugin_Upgrader.
 *
 * @package SecureWP\Sentinel\Modules\Patching
 */

namespace SecureWP\Sentinel\Modules\Patching;

use WP_Error;
use Automatic_Upgrader_Skin;
use Plugin_Upgrader;
use SecureWP\Sentinel\Modules\Vulnerabilities\VulnerabilitiesService;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Patcher {

    /**
     * Update a plugin to its latest available version.
     *
     * @param string $plugin_file Plugin file path (e.g. "akismet/akismet.php").
     * @return true|WP_Error True on success, WP_Error on failure.
     */
    public function apply_patch( $plugin_file ) {
        if ( ! current_user_can( 'update_plugins' ) ) {
            return new WP_Error(
                'insufficient_permissions',
                __( 'You do not have permission to update plugins.', 'securewp-sentinel' )
            );
        }

        // Verify the plugin file exists.
        if ( ! function_exists( 'get_plugins' ) ) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }

        $all_plugins = get_plugins();
        if ( ! isset( $all_plugins[ $plugin_file ] ) ) {
            return new WP_Error(
                'plugin_not_found',
                sprintf(
                    /* translators: %s: plugin file */
                    __( 'Plugin "%s" not found.', 'securewp-sentinel' ),
                    $plugin_file
                )
            );
        }

        // Check that an update is actually available.
        $update_data = get_site_transient( 'update_plugins' );
        if ( ! is_object( $update_data ) || ! isset( $update_data->response[ $plugin_file ] ) ) {
            return new WP_Error(
                'no_update_available',
                __( 'No update available for this plugin.', 'securewp-sentinel' )
            );
        }

        // Load the WordPress upgrader classes.
        require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
        require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader-skin.php';

        // Use a silent skin so output doesn't interfere with JSON responses.
        $skin     = new Automatic_Upgrader_Skin();
        $upgrader = new Plugin_Upgrader( $skin );

        $result = $upgrader->upgrade( $plugin_file );

        if ( is_wp_error( $result ) ) {
            return $result;
        }

        if ( false === $result ) {
            $messages = $skin->get_upgrade_messages();
            return new WP_Error(
                'upgrade_failed',
                ! empty( $messages ) ? implode( ' ', $messages ) : __( 'Plugin update failed.', 'securewp-sentinel' )
            );
        }

        // Clear the vulnerability cache for this plugin so the next scan picks up the new version.
        $slug = dirname( $plugin_file );
        if ( '.' === $slug ) {
            $slug = basename( $plugin_file, '.php' );
        }

        $vuln_service = new VulnerabilitiesService();
        $vuln_service->clear_cache( $slug );

        return true;
    }
}
