<?php
namespace SecureWP\Sentinel\Core;

use SecureWP\Sentinel\Infrastructure\Database;

/**
 * Fired during plugin activation.
 */
class Activator {
	public static function activate() {
		Database::create_tables();
		
		add_option( 'securewp_sentinel_version', SECUREWP_SENTINEL_VERSION );
		
		if ( ! wp_next_scheduled( 'securewp_scheduled_scan' ) ) {
			wp_schedule_event( time(), 'daily', 'securewp_scheduled_scan' );
		}

		if ( ! wp_next_scheduled( 'securewp_cleanup_history' ) ) {
			wp_schedule_event( time(), 'daily', 'securewp_cleanup_history' );
		}
	}
}
