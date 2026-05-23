<?php
namespace SecureWP\Sentinel\Infrastructure;

/**
 * Database setup and teardown handling.
 */
class Database {
	public static function create_tables() {
		global $wpdb;
		$charset_collate = $wpdb->get_charset_collate();

		$table_name = $wpdb->prefix . 'securewp_scan_log';
		$sql = "CREATE TABLE $table_name (
			id mediumint(9) NOT NULL AUTO_INCREMENT,
			time datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
			status varchar(30) NOT NULL,
			PRIMARY KEY  (id)
		) $charset_collate;";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );
	}

	public static function drop_tables() {
		global $wpdb;

		$table_name = $wpdb->prefix . 'securewp_scan_log';
		$wpdb->query( "DROP TABLE IF EXISTS $table_name" );
	}
}
