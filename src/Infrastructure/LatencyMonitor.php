<?php
namespace SecureWP\Sentinel\Infrastructure;

/**
 * Latency Monitor for measuring execution times of critical paths.
 */
class LatencyMonitor {

	/**
	 * @var float[] Stores start times for labels.
	 */
	private static $timers = array();

	/**
	 * Start a timer.
	 *
	 * @param string $label Timer label.
	 */
	public static function start( $label ) {
		self::$timers[ $label ] = microtime( true );
	}

	/**
	 * Stop a timer and log the duration.
	 *
	 * @param string $label Timer label.
	 * @return float|null Duration in milliseconds, or null if timer wasn't started.
	 */
	public static function stop( $label ) {
		if ( ! isset( self::$timers[ $label ] ) ) {
			return null;
		}

		$duration_ms = ( microtime( true ) - self::$timers[ $label ] ) * 1000;
		unset( self::$timers[ $label ] );

		// Only log if duration is remarkably long (> 500ms) or we're profiling.
		if ( defined( 'SECUREWP_SENTINEL_PROFILE' ) && SECUREWP_SENTINEL_PROFILE === true ) {
			error_log( sprintf( 'SecureWP Sentinel Profile [%s]: %.2f ms', $label, $duration_ms ) );
		}

		return $duration_ms;
	}

	/**
	 * Convenience wrapper to measure a callable.
	 *
	 * @param string   $label    Timer label.
	 * @param callable $callback The callable to measure.
	 * @return mixed The result of the callable.
	 */
	public static function measure( $label, $callback ) {
		self::start( $label );
		$result = call_user_func( $callback );
		self::stop( $label );
		return $result;
	}
}
