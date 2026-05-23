<?php
/**
 * Screen: Error States Sheet
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$swp_inline_alerts = array(
	array(
		'icon'      => 'database_off',
		'icon_cls'  => 'text-amber-500',
		'bg'        => 'bg-amber-500/10',
		'shadow'    => 'shadow-[inset_4px_0_0_0] shadow-amber-500/50',
		'title'     => __( 'Backup Buffer Full', 'securewp-sentinel' ),
		'desc'      => __( 'The archival log partition is reaching capacity. Oldest entries will be purged.', 'securewp-sentinel' ),
		'action'    => 'chevron',
	),
	array(
		'icon'      => 'lock_reset',
		'icon_cls'  => 'text-error',
		'bg'        => 'bg-error/10',
		'shadow'    => 'shadow-[inset_4px_0_0_0] shadow-error/50',
		'title'     => __( 'Expired Credentials', 'securewp-sentinel' ),
		'desc'      => __( "Auth token for 'Amazon S3 Bucket: Assets' has expired. Refresh required.", 'securewp-sentinel' ),
		'action'    => 'fix',
	),
);
?>

<div class="space-y-16">

	<!-- Section Header -->
	<div class="space-y-4">
		<h2 class="font-headline text-4xl md:text-5xl font-extrabold tracking-tight text-on-surface"><?php esc_html_e( 'System Interruptions', 'securewp-sentinel' ); ?></h2>
		<p class="text-on-surface-variant max-w-2xl text-lg font-body"><?php esc_html_e( 'The Sentinel has encountered unexpected resistance. Monitor the status of global operations and resolve critical system faults.', 'securewp-sentinel' ); ?></p>
	</div>

	<!-- Bento Grid of Errors -->
	<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

		<!-- Error 1: Scan Failed (Large Feature Card) -->
		<div class="lg:col-span-8 bg-surface-container-low rounded-xl overflow-hidden shadow-2xl flex flex-col md:flex-row relative group">
			<div class="flex-1 p-8 md:p-10 flex flex-col justify-between z-10">
				<div class="space-y-6">
					<div class="inline-flex items-center px-3 py-1 rounded-full bg-error-container text-on-error-container text-xs font-bold tracking-widest uppercase">
						<span class="w-2 h-2 rounded-full bg-error mr-2 animate-pulse"></span>
						<?php esc_html_e( 'Critical Fault', 'securewp-sentinel' ); ?>
					</div>
					<h3 class="font-headline text-3xl font-bold text-on-surface"><?php esc_html_e( 'Core Integrity Scan Failed', 'securewp-sentinel' ); ?></h3>
					<p class="text-on-surface-variant font-body leading-relaxed">
						<?php
						printf(
							esc_html__( 'The automated heuristic scan was terminated prematurely by a kernel-level exception. Security protocols for %s are currently unverified.', 'securewp-sentinel' ),
							'<span class="text-primary">production-cluster-04</span>'
						);
						?>
					</p>
					<div class="p-4 bg-surface/40 rounded-lg font-mono text-sm text-error/80">
						<?php esc_html_e( 'Error ID: 0x882_SENTINEL_SCAN_TIMED_OUT', 'securewp-sentinel' ); ?>
					</div>
				</div>
				<div class="mt-10 flex flex-wrap gap-4">
					<button class="px-8 py-3 bg-gradient-to-r from-primary to-primary-container text-on-primary font-bold rounded-lg shadow-[0_12px_24px_rgba(188,199,222,0.1)] hover:shadow-primary/20 transition-all active:scale-95">
						<?php esc_html_e( 'Retry Scan', 'securewp-sentinel' ); ?>
					</button>
					<button class="px-8 py-3 text-primary hover:bg-surface-container-high transition-all rounded-lg font-semibold">
						<?php esc_html_e( 'View Log Details', 'securewp-sentinel' ); ?>
					</button>
				</div>
			</div>
			<div class="md:w-1/3 min-h-[300px] bg-surface-variant relative overflow-hidden">
				<div class="absolute inset-0 bg-gradient-to-r from-surface-container-low via-transparent to-transparent"></div>
				<div class="absolute inset-0 flex items-center justify-center">
					<div class="w-24 h-24 rounded-full bg-error/10 flex items-center justify-center backdrop-blur-md">
						<span class="material-symbols-outlined text-error text-5xl">warning</span>
					</div>
				</div>
			</div>
		</div>

		<!-- Error 2: API Timeout (Vertical Card) -->
		<div class="lg:col-span-4 bg-surface-container-low rounded-xl p-8 flex flex-col justify-between shadow-xl hover:shadow-2xl transition-shadow">
			<div class="space-y-6">
				<div class="w-16 h-16 rounded-2xl bg-surface-container-highest flex items-center justify-center">
					<span class="material-symbols-outlined text-primary text-3xl">cloud_off</span>
				</div>
				<h3 class="font-headline text-2xl font-bold text-on-surface"><?php esc_html_e( 'API Gateway Timeout', 'securewp-sentinel' ); ?></h3>
				<p class="text-on-surface-variant font-body"><?php esc_html_e( 'Global intelligence feed is unresponsive. Remote synchronization of threat signatures is temporarily suspended.', 'securewp-sentinel' ); ?></p>
			</div>
			<div class="mt-8 pt-8 space-y-4">
				<button class="w-full py-3 bg-surface-container-highest text-primary font-bold rounded-lg hover:bg-primary hover:text-on-primary transition-all active:translate-y-1">
					<?php esc_html_e( 'Reconnect Service', 'securewp-sentinel' ); ?>
				</button>
				<p class="text-center text-xs text-on-surface-variant font-medium"><?php esc_html_e( 'Last heartbeat detected 14m ago', 'securewp-sentinel' ); ?></p>
			</div>
		</div>

		<!-- Error 3: Connection Failure (Wide Card) -->
		<div class="lg:col-span-6 bg-surface-container-low rounded-xl p-8 shadow-xl hover:shadow-2xl transition-shadow flex flex-col md:flex-row gap-8 items-center">
			<div class="relative w-48 h-48 flex-shrink-0">
				<div class="absolute inset-0 bg-gradient-to-tr from-error/20 to-transparent rounded-full blur-2xl"></div>
				<div class="relative w-full h-full rounded-full border-4 border-dashed border-surface-container-highest flex items-center justify-center">
					<div class="w-32 h-32 rounded-full bg-surface-container-high flex items-center justify-center text-error animate-pulse">
						<span class="material-symbols-outlined text-6xl">signal_disconnected</span>
					</div>
				</div>
			</div>
			<div class="flex-1 space-y-4">
				<h3 class="font-headline text-2xl font-bold text-on-surface"><?php esc_html_e( 'Satellite Uplink Offline', 'securewp-sentinel' ); ?></h3>
				<p class="text-on-surface-variant font-body"><?php esc_html_e( 'Unable to establish a secure handshake with the primary DNS firewall. All outbound traffic filtered through emergency sandbox.', 'securewp-sentinel' ); ?></p>
				<div class="flex gap-4 pt-2">
					<button class="flex-1 py-3 bg-surface-container-highest text-on-surface font-bold rounded-lg hover:bg-surface-variant transition-all active:scale-95">
						<?php esc_html_e( 'Check Network', 'securewp-sentinel' ); ?>
					</button>
					<button class="px-4 py-3 text-on-surface-variant hover:text-primary transition-colors">
						<span class="material-symbols-outlined">help</span>
					</button>
				</div>
			</div>
		</div>

		<!-- Error 4: Inline Notification Rows -->
		<div class="lg:col-span-6 grid grid-rows-2 gap-6">
			<?php foreach ( $swp_inline_alerts as $swp_ia ) : ?>
			<div class="bg-surface-container-low rounded-xl p-6 flex items-center gap-6 <?php echo esc_attr( $swp_ia['shadow'] ); ?>">
				<div class="w-12 h-12 rounded-full <?php echo esc_attr( $swp_ia['bg'] ); ?> flex items-center justify-center <?php echo esc_attr( $swp_ia['icon_cls'] ); ?>">
					<span class="material-symbols-outlined"><?php echo esc_html( $swp_ia['icon'] ); ?></span>
				</div>
				<div class="flex-1">
					<h4 class="font-bold text-on-surface"><?php echo esc_html( $swp_ia['title'] ); ?></h4>
					<p class="text-sm text-on-surface-variant"><?php echo esc_html( $swp_ia['desc'] ); ?></p>
				</div>
				<?php if ( 'fix' === $swp_ia['action'] ) : ?>
				<button class="px-4 py-2 bg-error text-on-error font-bold text-xs rounded uppercase tracking-wider hover:opacity-90 active:scale-95">
					<?php esc_html_e( 'Fix Now', 'securewp-sentinel' ); ?>
				</button>
				<?php else : ?>
				<button class="p-2 text-on-surface-variant hover:text-on-surface">
					<span class="material-symbols-outlined">chevron_right</span>
				</button>
				<?php endif; ?>
			</div>
			<?php endforeach; ?>
		</div>

	</div>

	<!-- System Lockdown Modal -->
	<div class="relative pt-10">
		<div class="absolute inset-0 bg-primary/5 blur-3xl -z-10 rounded-full scale-150 transform translate-y-20"></div>
		<div class="max-w-xl mx-auto backdrop-blur-xl bg-surface-variant/40 rounded-2xl p-10 text-center shadow-[0_48px_100px_rgba(0,0,0,0.5)]">
			<div class="w-20 h-20 bg-error/20 text-error rounded-full flex items-center justify-center mx-auto mb-8 relative">
				<span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">security_update_warning</span>
				<div class="absolute inset-0 rounded-full bg-error/10 animate-ping"></div>
			</div>
			<h3 class="font-headline text-3xl font-extrabold text-on-surface mb-4"><?php esc_html_e( 'System Lockdown Engaged', 'securewp-sentinel' ); ?></h3>
			<p class="text-on-surface-variant mb-10 text-lg leading-relaxed"><?php esc_html_e( 'Due to multiple failed authentication attempts from suspicious nodes, all non-essential administrative functions have been suspended for your protection.', 'securewp-sentinel' ); ?></p>
			<div class="space-y-4">
				<button class="w-full py-4 bg-gradient-to-r from-primary to-primary-container text-on-primary font-bold rounded-xl shadow-lg active:scale-95 transition-all">
					<?php esc_html_e( 'Initiate Recovery Protocol', 'securewp-sentinel' ); ?>
				</button>
				<button class="w-full py-4 text-on-surface-variant font-semibold hover:text-on-surface transition-colors">
					<?php esc_html_e( 'I am not under attack', 'securewp-sentinel' ); ?>
				</button>
			</div>
		</div>
	</div>

</div>
