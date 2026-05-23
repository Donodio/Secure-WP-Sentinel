<?php
namespace SecureWP\Sentinel\Tasks;

/**
 * Task for cleaning up old scan history and logs.
 */
class CleanupTask {

	/**
	 * Register hooks.
	 */
	public function register() {
		add_action( 'securewp_cleanup_history', array( $this, 'run_cleanup' ) );
	}

	/**
	 * Run the cleanup operation for data older than 90 days.
	 */
	public function run_cleanup() {
		// Cleanup scan history option.
		$history = get_option( 'securewp_sentinel_scan_history', array() );
		if ( ! empty( $history ) && is_array( $history ) ) {
			$cutoff   = gmdate( 'Y-m-d', strtotime( '-90 days', current_time( 'timestamp' ) ) );
			$modified = false;

			foreach ( $history as $date => $snapshot ) {
				if ( $date < $cutoff ) {
					unset( $history[ $date ] );
					$modified = true;
				}
			}

			if ( $modified ) {
				update_option( 'securewp_sentinel_scan_history', $history, false );
			}
		}

		// Cleanup the custom database log table.
		global $wpdb;
		$table_name = $wpdb->prefix . 'securewp_scan_log';
		
		// Ensure the table exists before attempting cleanup.
		if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name ) ) === $table_name ) {
			$wpdb->query(
				$wpdb->prepare(
					"DELETE FROM $table_name WHERE created_at < %s",
					gmdate( 'Y-m-d H:i:s', strtotime( '-90 days', current_time( 'timestamp' ) ) )
				)
			);
		}
	}
}
