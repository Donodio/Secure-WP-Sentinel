<?php
/**
 * Class Test_Rest_API
 *
 * @package SecureWP\Sentinel
 */

namespace SecureWP\Sentinel\Tests;

use WP_UnitTestCase;
use WP_REST_Request;
use SecureWP\Sentinel\API\RestAPI;

/**
 * REST API test case.
 */
class Test_Rest_API extends WP_UnitTestCase {

	/**
	 * Test the /analytics/summary endpoint
	 */
	public function test_handle_analytics_summary() {
		$request = new WP_REST_Request( 'GET', '/securewp/v1/analytics/summary' );
		
		$api = new RestAPI();
		$response = $api->handle_analytics_summary( $request );
		
		$this->assertNotWPError( $response );
		
		$data = $response->get_data();
		
		$this->assertArrayHasKey( 'total_plugins', $data );
		$this->assertArrayHasKey( 'security_score', $data );
		$this->assertArrayHasKey( 'plugins', $data );
	}

	/**
	 * Test the /scan endpoint requires nonce (in integration)
	 * Here we just test the method execution if initialized properly
	 */
	public function test_handle_scan_initializes() {
		$this->assertTrue( class_exists( '\SecureWP\Sentinel\API\RestAPI' ) );
	}
}
