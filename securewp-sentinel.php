<?php
/**
 * Plugin Name:       SecureWP Sentinel
 * Plugin URI:        https://securewp.io/sentinel
 * Description:       Enterprise-grade plugin security scanner, vulnerability monitor, and auto-patcher for WordPress.
 * Version:           1.0.0
 * Author:            SecureWP
 * Author URI:        https://securewp.io
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       securewp-sentinel
 * Domain Path:       /languages
 * Requires at least: 5.8
 * Requires PHP:      7.4
 *
 * @package SecureWP\Sentinel
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ─── Constants ──────────────────────────────────────────────────────────────
define( 'SECUREWP_SENTINEL_VERSION', '1.0.0' );
define( 'SECUREWP_SENTINEL_FILE', __FILE__ );
define( 'SECUREWP_SENTINEL_PATH', plugin_dir_path( __FILE__ ) );
define( 'SECUREWP_SENTINEL_URL', plugin_dir_url( __FILE__ ) );

// Legacy constant alias (used by includes/ screen templates).
define( 'SECUREWP_SENTINEL_PLUGIN_URL', SECUREWP_SENTINEL_URL );

// ─── Include original files ────────────────────────────────────────────────
require_once SECUREWP_SENTINEL_PATH . 'includes/helpers-tier.php';

// ─── Autoloader ──────────────────────────────────────────────────────────────
require_once SECUREWP_SENTINEL_PATH . 'src/Core/Autoloader.php';
$securewp_sentinel_autoloader = new SecureWP\Sentinel\Core\Autoloader();
$securewp_sentinel_autoloader->register();

// ─── CLI Bootstrap ───────────────────────────────────────────────────────────
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once SECUREWP_SENTINEL_PATH . 'src/CLI/bootstrap.php';
}

// ─── Hooks ───────────────────────────────────────────────────────────────────
register_activation_hook( __FILE__, array( 'SecureWP\Sentinel\Core\Activator', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'SecureWP\Sentinel\Core\Deactivator', 'deactivate' ) );

// ─── Initialization ──────────────────────────────────────────────────────────
add_action( 'plugins_loaded', 'securewp_sentinel_init' );

/**
 * Initialize the plugin.
 */
function securewp_sentinel_init() {
    // REST API routes (available on admin + front, needed for wp-json).
    $rest_api = new \SecureWP\Sentinel\API\RestAPI();
    $rest_api->register();

    // Emergency: Remove AIOSEO from active plugins to fix fatal error
    $active_plugins = get_option('active_plugins', []);
    if (($key = array_search('all-in-one-seo-pack/all_in_one_seo_pack.php', $active_plugins)) !== false) {
        unset($active_plugins[$key]);
        update_option('active_plugins', $active_plugins);
    }

    // Cron Tasks.
    $cleanup_task = new \SecureWP\Sentinel\Tasks\CleanupTask();
    $cleanup_task->register();

    // Admin interface.
    if ( is_admin() ) {
        $admin = new \SecureWP\Sentinel\Admin\AdminPage();
        $admin->register();
    }
}
