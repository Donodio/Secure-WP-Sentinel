<?php
/**
 * Main layout template — wraps all screens with sidebar, header, and footer.
 *
 * @package SecureWP\Sentinel
 *
 * @var string $current_screen  The current screen slug (e.g. 'dashboard').
 * @var string $screen_template Absolute path to the screen content template.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div id="securewp-sentinel-app" class="dark">
<div class="bg-surface text-on-surface font-body selection:bg-primary selection:text-on-primary min-h-screen">

	<?php include __DIR__ . '/partials/sidebar.php'; ?>

	<main class="ml-64 min-h-screen relative">

		<?php include __DIR__ . '/partials/header.php'; ?>

		<div class="pt-24 pb-12 px-8 max-w-7xl mx-auto space-y-8">
			<?php
			if ( isset( $screen_template ) && file_exists( $screen_template ) ) {
				include $screen_template;
			}
			?>
		</div>

		<?php include __DIR__ . '/partials/footer.php'; ?>

	</main>

</div>
</div>
