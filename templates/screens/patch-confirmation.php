<?php
/**
 * Screen: Patch Confirmation
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$swp_patch = array(
	'plugin'      => 'WooCommerce Core',
	'type'        => __( 'Plugin Component', 'securewp-sentinel' ),
	'current'     => 'v1.0.4',
	'target'      => 'v1.1.0',
	'badge'       => __( 'Verified Patch', 'securewp-sentinel' ),
);
?>

<div class="relative min-h-[80vh]">

	<!-- Background Content (Blurred) -->
	<div class="opacity-30 pointer-events-none select-none">
		<h1 class="text-4xl font-extrabold font-headline tracking-tighter mb-8"><?php esc_html_e( 'Site Vulnerabilities', 'securewp-sentinel' ); ?></h1>
		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
			<div class="bg-surface-container-low p-6 rounded-lg h-64"></div>
			<div class="bg-surface-container-low p-6 rounded-lg h-64"></div>
			<div class="bg-surface-container-low p-6 rounded-lg h-64"></div>
		</div>
	</div>

	<!-- PATCH CONFIRMATION MODAL -->
	<div class="absolute inset-0 z-[100] flex items-center justify-center px-4">
		<div class="fixed inset-0 bg-surface/80 backdrop-blur-sm"></div>

		<div class="glass-panel w-full max-w-lg rounded-xl shadow-[0_48px_96px_rgba(0,0,0,0.5)] overflow-hidden relative">

			<!-- High-Stakes Banner -->
			<div class="bg-error-container/20 px-8 py-4 flex items-center gap-3">
				<span class="material-symbols-outlined text-error" style="font-variation-settings: 'FILL' 1;">warning</span>
				<span class="text-error font-headline font-bold text-sm tracking-widest uppercase"><?php esc_html_e( 'Critical Protocol Confirmation', 'securewp-sentinel' ); ?></span>
			</div>

			<div class="p-8 space-y-8">
				<div>
					<h2 class="text-2xl font-bold font-headline text-on-surface mb-2"><?php esc_html_e( 'Apply Security Patch?', 'securewp-sentinel' ); ?></h2>
					<p class="text-on-surface-variant text-sm"><?php esc_html_e( 'You are about to modify core application files. This action cannot be automatically reverted without a backup.', 'securewp-sentinel' ); ?></p>
				</div>

				<!-- Affected Entity Card -->
				<div class="bg-surface-container-lowest p-6 rounded-lg shadow-md shadow-black/10">
					<div class="flex items-center justify-between mb-6">
						<div class="flex items-center gap-4">
							<div class="w-12 h-12 bg-surface-container-high rounded-lg flex items-center justify-center text-primary">
								<span class="material-symbols-outlined text-3xl" style="font-variation-settings: 'FILL' 1;">extension</span>
							</div>
							<div>
								<div class="text-on-surface font-bold"><?php echo esc_html( $swp_patch['plugin'] ); ?></div>
								<div class="text-xs text-on-surface-variant uppercase tracking-wider"><?php echo esc_html( $swp_patch['type'] ); ?></div>
							</div>
						</div>
						<div class="text-right">
							<div class="px-2 py-1 bg-tertiary/10 text-tertiary text-[10px] font-bold rounded uppercase tracking-tighter"><?php echo esc_html( $swp_patch['badge'] ); ?></div>
						</div>
					</div>

					<div class="flex items-center justify-center gap-8 py-4 bg-surface/40 rounded-lg">
						<div class="text-center">
							<div class="text-on-surface-variant text-[10px] uppercase font-bold mb-1"><?php esc_html_e( 'Current', 'securewp-sentinel' ); ?></div>
							<div class="text-xl font-mono text-outline"><?php echo esc_html( $swp_patch['current'] ); ?></div>
						</div>
						<div class="text-primary flex items-center">
							<span class="material-symbols-outlined">trending_flat</span>
						</div>
						<div class="text-center">
							<div class="text-on-surface-variant text-[10px] uppercase font-bold mb-1"><?php esc_html_e( 'Update to', 'securewp-sentinel' ); ?></div>
							<div class="text-xl font-mono text-tertiary font-bold"><?php echo esc_html( $swp_patch['target'] ); ?></div>
						</div>
					</div>
				</div>

				<!-- Safety Warning -->
				<div class="bg-amber-400/5 shadow-[inset_4px_0_0_0] shadow-amber-400/50 p-4 rounded-lg space-y-2">
					<div class="flex items-center gap-2 text-amber-400 font-bold text-xs uppercase tracking-wider">
						<span class="material-symbols-outlined text-sm">backup</span>
						<?php esc_html_e( 'Manual Backup Recommended', 'securewp-sentinel' ); ?>
					</div>
					<p class="text-on-surface-variant text-xs leading-relaxed"><?php esc_html_e( 'Our automated snapshots are active, but for mission-critical e-commerce databases, we recommend performing a manual export before patching high-level plugins.', 'securewp-sentinel' ); ?></p>
				</div>

				<!-- Actions -->
				<div class="flex items-center gap-4 pt-4">
					<button class="flex-1 px-6 py-3 bg-surface-container-highest text-on-surface font-bold rounded hover:bg-surface-variant transition-all active:scale-95 text-sm">
						<?php esc_html_e( 'Abort Mission', 'securewp-sentinel' ); ?>
					</button>
					<button class="flex-[1.5] px-6 py-3 bg-gradient-to-br from-primary to-primary-container text-on-primary font-bold rounded shadow-xl hover:brightness-110 transition-all active:scale-95 text-sm flex items-center justify-center gap-2">
						<span class="material-symbols-outlined text-sm">verified_user</span>
						<?php esc_html_e( 'Execute Patching', 'securewp-sentinel' ); ?>
					</button>
				</div>
			</div>

			<!-- Progress Indication (Inactive) -->
			<div class="h-1 w-full bg-surface-container-highest">
				<div class="h-full w-0 bg-primary shadow-[0_0_12px_#bcc7de]"></div>
			</div>
		</div>
	</div>

</div>
