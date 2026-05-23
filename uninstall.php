<?php
/**
 * Uninstall handler — runs when the plugin is deleted.
 *
 * Removes all plugin data including database tables and options.
 *
 * @package SecureWP\Sentinel
 */

// Prevent direct access.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// Load autoloader.
require_once plugin_dir_path( __FILE__ ) . 'src/Core/Autoloader.php';
$autoloader = new SecureWP\Sentinel\Core\Autoloader();
$autoloader->register();

// Drop all tables.
SecureWP\Sentinel\Infrastructure\Database::drop_tables();

// Remove options.
delete_option( 'securewp_sentinel_settings' );
delete_option( 'securewp_sentinel_version' );

// Remove transients.
delete_transient( 'securewp_scan_results' );
delete_transient( 'securewp_risk_score' );

// Clear cron.
$timestamp = wp_next_scheduled( 'securewp_scheduled_scan' );
if ( $timestamp ) {
    wp_unschedule_event( $timestamp, 'securewp_scheduled_scan' );
}
