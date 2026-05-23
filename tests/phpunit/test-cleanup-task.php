<?php
/**
 * Class Test_Cleanup_Task
 *
 * @package SecureWP\Sentinel
 */

namespace SecureWP\Sentinel\Tests;

use WP_UnitTestCase;
use SecureWP\Sentinel\Tasks\CleanupTask;

/**
 * Cleanup Task test case.
 */
class Test_Cleanup_Task extends WP_UnitTestCase {

	/**
	 * Setup mock data
	 */
	public function setUp(): void {
		parent::setUp();
		
		// Seed scan history option with mixed data (old and new).
		$history = array(
			gmdate( 'Y-m-d', strtotime( '-100 days' ) ) => array( 'score' => 85 ),
			gmdate( 'Y-m-d', strtotime( '-95 days' ) )  => array( 'score' => 90 ),
			gmdate( 'Y-m-d', strtotime( '-80 days' ) )  => array( 'score' => 95 ),
			gmdate( 'Y-m-d', strtotime( '-10 days' ) )  => array( 'score' => 99 ),
		);
		update_option( 'securewp_sentinel_scan_history', $history );
	}

	/**
	 * Test the task correctly removes data older than 90 days.
	 */
	public function test_cleanup_removes_old_history() {
		$task = new CleanupTask();
		$task->run_cleanup();
		
		$history = get_option( 'securewp_sentinel_scan_history', array() );
		
		// 100 days and 95 days should be gone
		$this->assertArrayNotHasKey( gmdate( 'Y-m-d', strtotime( '-100 days' ) ), $history );
		$this->assertArrayNotHasKey( gmdate( 'Y-m-d', strtotime( '-95 days' ) ), $history );
		
		// 80 days and 10 days should remain
		$this->assertArrayHasKey( gmdate( 'Y-m-d', strtotime( '-80 days' ) ), $history );
		$this->assertArrayHasKey( gmdate( 'Y-m-d', strtotime( '-10 days' ) ), $history );
	}
}
