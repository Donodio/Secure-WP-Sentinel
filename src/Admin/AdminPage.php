<?php
/**
 * Admin Page handler — provides the Sentinel admin interface.
 *
 * Renders a full-screen dark UI that replaces the default WordPress admin
 * chrome when on the Sentinel page. Uses Tailwind CSS (CDN) with the
 * Material Design 3 color tokens from the Stitch design system.
 *
 * @package SecureWP\Sentinel
 */

namespace SecureWP\Sentinel\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AdminPage {

	/**
	 * Valid screen slugs mapped to template filenames.
	 *
	 * @var string[]
	 */
	private $screens = array(
		'dashboard'            => 'dashboard',
		'plugins'              => 'plugins',
		'vulnerabilities'      => 'vulnerabilities',
		'auto-patch'           => 'auto-patch',
		'alerts'               => 'alerts',
		'analytics'            => 'analytics',
		'reports'              => 'reports',
		'sites'                => 'sites',
		'team'                 => 'team-management',
		'integrations'         => 'integrations',
		'settings'             => 'settings',
		'billing'              => 'billing',
		'plan-comparison'      => 'plan-comparison',
		'checkout'             => 'checkout',
		'add-site'             => 'add-site',
		'advanced-scan'        => 'advanced-scan',
		'alert-settings'       => 'alert-settings',
		'bulk-actions'         => 'bulk-actions',
		'downgrade-warning'    => 'downgrade-warning',
		'error-states'         => 'error-states',
		'locked-feature'       => 'locked-feature',
		'multi-site-dashboard' => 'multi-site-dashboard',
		'onboarding'           => 'onboarding',
		'patch-confirmation'   => 'patch-confirmation',
		'risk-insights'        => 'risk-insights',
		'scan-progress'        => 'scan-progress',
		'site-detail'          => 'site-detail',
		'upgrade-modal'        => 'upgrade-modal',
		'upgrade-success'      => 'upgrade-success',
	);

	/**
	 * Hook into WordPress.
	 */
	public function register() {
		add_action( 'admin_menu', array( $this, 'add_menu_item' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'admin_body_class', array( $this, 'add_body_class' ) );
		add_action( 'admin_head', array( $this, 'menu_icon_css' ) );
	}

	/**
	 * Add the top-level menu item.
	 */
	public function add_menu_item() {
		add_menu_page(
			__( 'WP Sentinel', 'securewp-sentinel' ),
			__( 'Sentinel', 'securewp-sentinel' ),
			'manage_options',
			'securewp-sentinel',
			array( $this, 'render_page' ),
			'data:image/svg+xml;base64,' . base64_encode( '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#adc6ff"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 2.18l7 3.12v4.7c0 4.83-3.23 9.36-7 10.58-3.77-1.22-7-5.75-7-10.58V6.3l7-3.12zm-1 5.82v2h2v-2h-2zm0 4v4h2v-4h-2z"/></svg>' ),
			30
		);
	}

	/**
	 * Output custom CSS to colorize the admin menu icon.
	 */
	public function menu_icon_css() {
		echo '<style>
			#adminmenu .toplevel_page_securewp-sentinel .wp-menu-image img {
				width: 20px;
				height: 20px;
				opacity: 1;
			}
			#adminmenu .toplevel_page_securewp-sentinel:hover .wp-menu-image img,
			#adminmenu .toplevel_page_securewp-sentinel.current .wp-menu-image img {
				filter: brightness(1.3);
			}
			/* Placeholder Visibility Fix */
			.securewp-sentinel-fullscreen ::placeholder {
				color: rgba(218, 226, 253, 0.4) !important;
				opacity: 1 !important;
			}
			.securewp-sentinel-fullscreen input:focus::placeholder {
				color: rgba(218, 226, 253, 0.2) !important;
			}
		</style>';

		// Preconnect hints for external CDNs (speed up DNS + TLS).
		$screen = get_current_screen();
		if ( $screen && 'toplevel_page_securewp-sentinel' === $screen->id ) {
			echo '<link rel="preconnect" href="https://cdn.tailwindcss.com" crossorigin />';
			echo '<link rel="preconnect" href="https://fonts.googleapis.com" crossorigin />';
			echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />';
			echo '<link rel="dns-prefetch" href="https://cdn.tailwindcss.com" />';
		}
	}

	/**
	 * Add body class when on the Sentinel admin page.
	 *
	 * @param string $classes Space-separated body classes.
	 * @return string
	 */
	public function add_body_class( $classes ) {
		$screen = get_current_screen();
		if ( $screen && 'toplevel_page_securewp-sentinel' === $screen->id ) {
			$classes .= ' securewp-sentinel-fullscreen';
		}
		return $classes;
	}

	/**
	 * Enqueue CSS and JS assets.
	 *
	 * @param string $hook The current admin page hook suffix.
	 */
	public function enqueue_assets( $hook ) {
		if ( 'toplevel_page_securewp-sentinel' !== $hook ) {
			return;
		}

		// Tailwind CSS via CDN (with forms + container-queries plugins).
		wp_enqueue_script(
			'securewp-tailwind-cdn',
			'https://cdn.tailwindcss.com?plugins=forms,container-queries',
			array(),
			null,
			false
		);

		// Inline Tailwind config with Material Design 3 color tokens.
		wp_add_inline_script( 'securewp-tailwind-cdn', $this->get_tailwind_config() );

		// Google Fonts: Manrope (headlines) + Inter (body) — non-blocking load.
		wp_enqueue_style(
			'securewp-google-fonts',
			'https://fonts.googleapis.com/css2?family=Manrope:wght@600;700;800&family=Inter:wght@400;500;600&display=swap',
			array(),
			null,
			'print' // Load as print → swap to all via onload.
		);
		add_filter( 'style_loader_tag', function( $tag, $handle ) {
			if ( 'securewp-google-fonts' === $handle || 'securewp-material-icons' === $handle ) {
				$tag = str_replace(
					"media='print'",
					"media='print' onload=\"this.media='all'\"",
					$tag
				);
			}
			return $tag;
		}, 10, 2 );

		// Material Symbols Outlined icons — non-blocking load.
		wp_enqueue_style(
			'securewp-material-icons',
			'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL@24,400,0&display=swap',
			array(),
			null,
			'print' // Swap to all via onload.
		);

		// Plugin-specific overrides (hides WP admin chrome, custom scrollbar, etc.).
		wp_enqueue_style(
			'securewp-sentinel-shell',
			SECUREWP_SENTINEL_URL . 'admin/css/shell.css',
			array(),
			SECUREWP_SENTINEL_VERSION
		);

		// Admin JS — REST client, scan handler, settings handler.
		wp_enqueue_script(
			'securewp-sentinel-admin',
			SECUREWP_SENTINEL_URL . 'admin/js/admin.js',
			array( 'jquery' ),
			SECUREWP_SENTINEL_VERSION,
			true
		);

		wp_localize_script( 'securewp-sentinel-admin', 'securewpSentinel', array(
			'rest_url'  => esc_url_raw( rest_url( 'securewp/v1/' ) ),
			'nonce'     => wp_create_nonce( 'wp_rest' ),
			'screen'    => $this->get_current_screen(),
			'ajaxurl'   => admin_url( 'admin-ajax.php' ),
			'admin_url' => admin_url( 'admin.php' ),
			'tier'      => function_exists( 'securewp_sentinel_get_tier' ) ? securewp_sentinel_get_tier() : 'free',
		) );

		// Add class to <html> to remove WP toolbar padding.
		wp_add_inline_script(
			'securewp-tailwind-cdn',
			'document.documentElement.classList.add("securewp-sentinel-html");',
			'after'
		);
	}

	/**
	 * Return the inline Tailwind configuration script.
	 *
	 * @return string
	 */
	private function get_tailwind_config() {
		return <<<'JS'
tailwind.config = {
  darkMode: "class",
  theme: {
    extend: {
      colors: {
        "on-error": "#690005",
        "surface-bright": "#31394d",
        "secondary-fixed-dim": "#adc6ff",
        "surface-container-high": "#222a3d",
        "on-secondary-fixed": "#001a42",
        "on-surface-variant": "#c6c6cd",
        "on-error-container": "#ffdad6",
        "secondary-container": "#0566d9",
        "tertiary-container": "#001c10",
        "on-secondary-fixed-variant": "#004395",
        "on-tertiary": "#003824",
        "outline-variant": "#45464d",
        "tertiary-fixed-dim": "#4edea3",
        "inverse-primary": "#545f73",
        "on-secondary": "#002e6a",
        "primary-fixed": "#d8e3fb",
        "surface-dim": "#0b1326",
        "background": "#0b1326",
        "tertiary": "#4edea3",
        "secondary": "#adc6ff",
        "secondary-fixed": "#d8e2ff",
        "on-tertiary-container": "#009365",
        "on-primary-fixed": "#111c2d",
        "surface-container-lowest": "#060e20",
        "inverse-on-surface": "#283044",
        "on-secondary-container": "#e6ecff",
        "error": "#ffb4ab",
        "on-primary": "#263143",
        "on-primary-fixed-variant": "#3c475a",
        "primary": "#bcc7de",
        "error-container": "#93000a",
        "surface": "#0b1326",
        "on-tertiary-fixed-variant": "#005236",
        "on-surface": "#dae2fd",
        "on-primary-container": "#768197",
        "surface-container-low": "#131b2e",
        "on-background": "#dae2fd",
        "primary-container": "#0c1829",
        "outline": "#909097",
        "surface-container": "#171f33",
        "primary-fixed-dim": "#bcc7de",
        "tertiary-fixed": "#6ffbbe",
        "surface-tint": "#bcc7de",
        "inverse-surface": "#dae2fd",
        "on-tertiary-fixed": "#002113",
        "surface-container-highest": "#2d3449",
        "surface-variant": "#2d3449"
      },
      fontFamily: {
        "headline": ["Manrope", "sans-serif"],
        "body": ["Inter", "sans-serif"],
        "label": ["Inter", "sans-serif"]
      },
      borderRadius: {
        "DEFAULT": "0.125rem",
        "lg": "0.25rem",
        "xl": "0.5rem",
        "full": "0.75rem"
      }
    }
  }
};
JS;
	}

	/**
	 * Determine the current screen slug from the query string.
	 *
	 * @return string
	 */
	private function get_current_screen() {
		$screen = isset( $_GET['screen'] ) ? sanitize_key( $_GET['screen'] ) : 'dashboard';
		return isset( $this->screens[ $screen ] ) ? $screen : 'dashboard';
	}

	/**
	 * Render the admin page.
	 */
	public function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'securewp-sentinel' ) );
		}

		$current_screen  = $this->get_current_screen();
		$template_file   = $this->screens[ $current_screen ] . '.php';
		$screen_template = SECUREWP_SENTINEL_PATH . 'templates/screens/' . $template_file;

		// Fall back to dashboard if the screen template doesn't exist yet.
		if ( ! file_exists( $screen_template ) ) {
			$screen_template = SECUREWP_SENTINEL_PATH . 'templates/screens/dashboard.php';
			$current_screen  = 'dashboard';
		}

		include SECUREWP_SENTINEL_PATH . 'templates/layout.php';
	}
}
