<?php
namespace SecureWP\Sentinel\Core;

/**
 * Fired during plugin deactivation.
 */
class Deactivator {
	public static function deactivate() {
		$timestamp = wp_next_scheduled( 'securewp_scheduled_scan' );
		if ( $timestamp ) {
			wp_unschedule_event( $timestamp, 'securewp_scheduled_scan' );
		}
		
		$cleanup_timestamp = wp_next_scheduled( 'securewp_cleanup_history' );
		if ( $cleanup_timestamp ) {
			wp_unschedule_event( $cleanup_timestamp, 'securewp_cleanup_history' );
		}
	}
}
