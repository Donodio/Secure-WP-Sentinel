<?php
/**
 * Tier helper — determines the current user's license tier.
 *
 * In production this would query a license server or check a stored option.
 * For now it reads from the `securewp_sentinel_tier` option (defaulting to
 * "free") so the UI can be toggled via WP-CLI or a settings screen.
 *
 * Valid tiers: "free", "pro", "agency".
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the current license tier.
 *
 * @return string One of 'free', 'pro', or 'agency'.
 */
function securewp_sentinel_get_tier() {
	$valid = array( 'free', 'pro', 'agency' );
	$tier  = get_option( 'securewp_sentinel_tier', 'free' );

	return in_array( $tier, $valid, true ) ? $tier : 'free';
}

/**
 * Check whether the current tier meets a minimum requirement.
 *
 * Hierarchy: free < pro < agency.
 *
 * @param string $required Minimum tier required ('pro' or 'agency').
 * @return bool
 */
function securewp_sentinel_tier_has_access( $required ) {
	$hierarchy = array(
		'free'   => 0,
		'pro'    => 1,
		'agency' => 2,
	);

	$current_tier   = securewp_sentinel_get_tier();
	$current_level  = isset( $hierarchy[ $current_tier ] ) ? $hierarchy[ $current_tier ] : 0;
	$required_level = isset( $hierarchy[ $required ] ) ? $hierarchy[ $required ] : 1;

	return $current_level >= $required_level;
}
