<?php
/**
 * SecureWP Sentinel Stress Logger
 *
 * Simulates a massive influx of DB logs to test query performance and the automated pruner.
 * Usage: wp eval-file bin/stress-test.php
 */

// Ensure we're running from CLI.
if ( 'cli' !== php_sapi_name() ) {
	die( 'This script can only be run from the command line.' );
}

echo "🚀 Starting SecureWP Sentinel Log-Bomb Stress Test...\n";

global $wpdb;
$table_name = $wpdb->prefix . 'securewp_scan_log';

// Ensure the table exists.
if ( $wpdb->get_var( $wpdb->prepare( "SHOW TABLES LIKE %s", $table_name ) ) !== $table_name ) {
	die( "❌ Error: Log table {$table_name} does not exist.\n" );
}

$start_time = microtime( true );
$batch_size = 1000;
$total_logs = 50000;

echo "💣 Injecting {$total_logs} mock logs into {$table_name}...\n";

// We'll generate a range of dates spanning the last 120 days to test the 90-day pruner.
$now = time();

// Begin transaction
$wpdb->query( 'START TRANSACTION' );

for ( $i = 0; $i < ( $total_logs / $batch_size ); $i++ ) {
	$values = array();
	for ( $j = 0; $j < $batch_size; $j++ ) {
		$days_ago = wp_rand( 0, 120 );
		$stamp = $now - ( $days_ago * DAY_IN_SECONDS );
		$created_at = gmdate( 'Y-m-d H:i:s', $stamp );
		
		$plugin_slug = 'mock-plugin-' . wp_rand( 1, 50 );
		$severity    = wp_rand( 1, 10 ) > 8 ? 'high' : ( wp_rand( 1, 10 ) > 5 ? 'medium' : 'low' );
		$details     = wp_json_encode( array( 'vuln_id' => 'CVE-' . wp_rand( 2018, 2024 ) . '-' . wp_rand( 1000, 9999 ) ) );

		$values[] = $wpdb->prepare(
			"(%s, 'vulnerability', %s, %s)",
			$plugin_slug,
			$details,
			$created_at
		);
	}
	
	$query = "INSERT INTO {$table_name} (plugin_slug, action_type, details, created_at) VALUES " . implode( ', ', $values );
	$wpdb->query( $query );
	
	echo "   ... Injected " . ( ( $i + 1 ) * $batch_size ) . " rows.\n";
}

$wpdb->query( 'COMMIT' );

$end_time = microtime( true );
$duration = round( $end_time - $start_time, 2 );

echo "✅ Successfully injected {$total_logs} rows in {$duration} seconds.\n";

// Now, let's benchmark a retrieval query.
echo "\n⏱️ Benchmarking Retrieval (Last 7 Days)...\n";
$bench_start = microtime( true );
$wpdb->get_results(
	$wpdb->prepare(
		"SELECT * FROM {$table_name} WHERE created_at > %s ORDER BY created_at DESC LIMIT 100",
		gmdate( 'Y-m-d H:i:s', strtotime( '-7 days' ) )
	)
);
$bench_end = microtime( true );
echo "   Query execution time: " . round( ($bench_end - $bench_start) * 1000, 2 ) . " ms\n";
