<?php
namespace SecureWP\Sentinel\Core;

/**
 * Class Trial
 * 
 * Handles logic for the 3-day limited free trial.
 */
class Trial {

	const TRIAL_KEY = 'securewp_sentinel_trial_start';

	/**
	 * Activate the 3-day trial for the current site.
	 * 
	 * @return bool True if activated, false if already active or expired.
	 */
	public static function activate() {
		if ( self::is_trial_active() || self::is_trial_expired() ) {
			return false;
		}

		return update_option( self::TRIAL_KEY, time() );
	}

	/**
	 * Check if the trial is currently active.
	 * 
	 * @return bool
	 */
	public static function is_trial_active() {
		$start = get_option( self::TRIAL_KEY );
		if ( ! $start ) {
			return false;
		}

		$three_days = 3 * 24 * 60 * 60;
		return ( time() - $start ) < $three_days;
	}

	/**
	 * Check if the trial has expired.
	 * 
	 * @return bool
	 */
	public static function is_trial_expired() {
		$start = get_option( self::TRIAL_KEY );
		if ( ! $start ) {
			return false;
		}

		$three_days = 3 * 24 * 60 * 60;
		return ( time() - $start ) >= $three_days;
	}

	/**
	 * Get remaining trial time in seconds.
	 * 
	 * @return int
	 */
	public static function get_remaining_time() {
		$start = get_option( self::TRIAL_KEY );
		if ( ! $start ) {
			return 0;
		}

		$three_days = 3 * 24 * 60 * 60;
		$remaining = $three_days - ( time() - $start );
		return max( 0, $remaining );
	}
}
