<?php
/**
 * Screen 1: Security Dashboard
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ─── Load live data from last scan ──────────────────────────────────────────
$swp_last_scan = get_option( 'securewp_sentinel_last_scan', array() );
$swp_settings  = get_option( 'securewp_sentinel_settings', array() );

$swp_total   = isset( $swp_last_scan['total_plugins'] ) ? (int) $swp_last_scan['total_plugins'] : 0;
$swp_vulns   = isset( $swp_last_scan['vulnerable_plugins'] ) ? (int) $swp_last_scan['vulnerable_plugins'] : 0;
$swp_outdated = isset( $swp_last_scan['outdated_plugins'] ) ? (int) $swp_last_scan['outdated_plugins'] : 0;
$swp_risk    = isset( $swp_last_scan['risk_score'] ) ? (int) $swp_last_scan['risk_score'] : 0;
$swp_plugins = isset( $swp_last_scan['plugins'] ) ? $swp_last_scan['plugins'] : array();

// Security score (100 minus deductions).
$swp_score = 100;
if ( $swp_total > 0 ) {
	$swp_score = max( 0, 100 - min( 50, $swp_vulns * 15 ) - min( 30, $swp_outdated * 3 ) );
}

// Human-readable last-scan label.
$swp_scan_time  = isset( $swp_last_scan['scan_time'] ) ? $swp_last_scan['scan_time'] : null;
$swp_scan_label = __( 'Never', 'securewp-sentinel' );
if ( $swp_scan_time ) {
	$swp_scan_label = human_time_diff( strtotime( $swp_scan_time ), current_time( 'timestamp' ) )
		. ' ' . __( 'ago', 'securewp-sentinel' );
}

// Score label.
if ( $swp_score >= 90 ) {
	$swp_score_label = __( 'Excellent', 'securewp-sentinel' );
} elseif ( $swp_score >= 70 ) {
	$swp_score_label = __( 'Good', 'securewp-sentinel' );
} elseif ( $swp_score >= 50 ) {
	$swp_score_label = __( 'Needs Attention', 'securewp-sentinel' );
} else {
	$swp_score_label = __( 'Critical', 'securewp-sentinel' );
}

// SVG gauge offset: circumference = 2 * π * 80 ≈ 502; offset = 502 * (1 - score/100).
$swp_gauge_offset = (int) round( 502 * ( 1 - $swp_score / 100 ) );

// Score color class.
$swp_score_color = $swp_score >= 70 ? 'text-tertiary' : ( $swp_score >= 50 ? 'text-secondary' : 'text-error' );

// API key warning.
$swp_api_key_set = ! empty( $swp_settings['api_key'] );
?>

<?php if ( ! $swp_api_key_set ) : ?>
<!-- API Key Warning -->
<div class="relative overflow-hidden p-6 rounded-xl bg-gradient-to-r from-secondary-container/30 to-surface-container-low border-l-4 border-secondary flex items-center justify-between group shadow-2xl shadow-secondary/5 mb-2">
	<div class="flex items-center gap-5 z-10">
		<div class="w-12 h-12 rounded-full bg-secondary/20 flex items-center justify-center text-secondary">
			<span class="material-symbols-outlined text-3xl">key</span>
		</div>
		<div>
			<h2 class="text-xl font-headline font-extrabold text-secondary tracking-tight"><?php esc_html_e( 'WPScan API Key Required', 'securewp-sentinel' ); ?></h2>
			<p class="text-on-surface-variant text-sm font-medium"><?php esc_html_e( 'Enter your WPScan API key in Settings to enable vulnerability scanning.', 'securewp-sentinel' ); ?></p>
		</div>
	</div>
	<a href="<?php echo esc_url( admin_url( 'admin.php?page=securewp-sentinel&screen=settings' ) ); ?>" class="z-10 bg-secondary text-on-secondary px-8 py-3 rounded-lg font-bold text-sm tracking-wide shadow-xl hover:bg-secondary/90 transition-all active:scale-95 no-underline">
		<?php esc_html_e( 'Go to Settings', 'securewp-sentinel' ); ?>
	</a>
	<div class="absolute -right-12 -top-12 w-48 h-48 bg-secondary/10 blur-[60px] rounded-full"></div>
</div>
<?php endif; ?>

<?php if ( $swp_vulns > 0 ) : ?>
<!-- High Urgency Banner -->
<div class="relative overflow-hidden p-6 rounded-xl bg-gradient-to-r from-error-container to-surface-container-low border-l-4 border-error flex items-center justify-between group shadow-2xl shadow-error/5">
	<div class="flex items-center gap-5 z-10">
		<div class="w-12 h-12 rounded-full bg-error/20 flex items-center justify-center text-error animate-pulse">
			<span class="material-symbols-outlined text-3xl">warning</span>
		</div>
		<div>
			<h2 class="text-xl font-headline font-extrabold text-error tracking-tight">
				<?php printf(
					/* translators: %d: number of vulnerabilities */
					esc_html( _n( '%d Critical Vulnerability Found', '%d Critical Vulnerabilities Found', $swp_vulns, 'securewp-sentinel' ) ),
					$swp_vulns
				); ?>
			</h2>
			<p class="text-on-error-container/80 text-sm font-medium"><?php esc_html_e( 'Review and patch affected plugins immediately.', 'securewp-sentinel' ); ?></p>
		</div>
	</div>
	<a href="<?php echo esc_url( admin_url( 'admin.php?page=securewp-sentinel&screen=plugins' ) ); ?>" class="z-10 bg-error text-on-error px-8 py-3 rounded-lg font-bold text-sm tracking-wide shadow-xl hover:bg-error/90 transition-all active:scale-95 no-underline">
		<?php esc_html_e( 'Fix Now', 'securewp-sentinel' ); ?>
	</a>
	<div class="absolute -right-12 -top-12 w-48 h-48 bg-error/10 blur-[60px] rounded-full"></div>
</div>
<?php elseif ( $swp_total > 0 ) : ?>
<!-- All Clear Banner -->
<div class="relative overflow-hidden p-6 rounded-xl bg-gradient-to-r from-tertiary-container/20 to-surface-container-low border-l-4 border-tertiary flex items-center justify-between group shadow-2xl shadow-tertiary/5">
	<div class="flex items-center gap-5 z-10">
		<div class="w-12 h-12 rounded-full bg-tertiary/20 flex items-center justify-center text-tertiary">
			<span class="material-symbols-outlined text-3xl">verified_user</span>
		</div>
		<div>
			<h2 class="text-xl font-headline font-extrabold text-tertiary tracking-tight"><?php esc_html_e( 'All Clear — No Vulnerabilities Detected', 'securewp-sentinel' ); ?></h2>
			<p class="text-on-surface-variant text-sm font-medium"><?php esc_html_e( 'Your WordPress installation looks secure. Keep scanning regularly.', 'securewp-sentinel' ); ?></p>
		</div>
	</div>
</div>
<?php endif; ?>

<!-- Dashboard Bento Grid -->
<div class="grid grid-cols-12 gap-6">

	<!-- Risk Over Time (Main Graph) -->
	<div class="col-span-12 lg:col-span-8 bg-surface-container-low rounded-xl p-8 relative overflow-hidden group shadow-lg">
		<div class="flex justify-between items-start mb-10">
			<div>
				<h3 class="text-lg font-headline font-bold text-primary"><?php esc_html_e( 'Risk over Time', 'securewp-sentinel' ); ?></h3>
				<p class="text-xs text-slate-500 font-medium"><?php esc_html_e( 'Trend analysis of historical security posture', 'securewp-sentinel' ); ?></p>
			</div>
			<div class="flex gap-2">
				<button data-graph-range="7" class="px-3 py-1 bg-surface-container-highest rounded-full text-[10px] font-bold text-primary tracking-wider uppercase"><?php esc_html_e( '7 Days', 'securewp-sentinel' ); ?></button>
				<button data-graph-range="30" class="px-3 py-1 text-slate-500 text-[10px] font-bold hover:text-slate-300 cursor-pointer uppercase tracking-wider rounded-full"><?php esc_html_e( '30 Days', 'securewp-sentinel' ); ?></button>
			</div>
		</div>
		<!-- Simplified Visual Chart Representation -->
		<div class="h-64 flex items-end gap-1 relative">
			<div class="absolute inset-0 flex flex-col justify-between pointer-events-none opacity-20">
				<div class="border-t border-slate-600 w-full"></div>
				<div class="border-t border-slate-600 w-full"></div>
				<div class="border-t border-slate-600 w-full"></div>
				<div class="border-t border-slate-600 w-full"></div>
			</div>
			<div id="swp-graph-bars" class="flex items-end gap-1 w-full h-full">
				<div class="flex-1 bg-primary/20 hover:bg-primary transition-colors rounded-t-sm" style="height:40%"></div>
				<div class="flex-1 bg-primary/20 hover:bg-primary transition-colors rounded-t-sm" style="height:35%"></div>
				<div class="flex-1 bg-primary/20 hover:bg-primary transition-colors rounded-t-sm" style="height:50%"></div>
				<div class="flex-1 bg-primary/20 hover:bg-primary transition-colors rounded-t-sm" style="height:80%"></div>
				<div class="flex-1 bg-error/40 hover:bg-error transition-colors rounded-t-sm" style="height:95%"></div>
				<div class="flex-1 bg-error/40 hover:bg-error transition-colors rounded-t-sm" style="height:90%"></div>
				<div class="flex-1 bg-error/60 hover:bg-error transition-colors rounded-t-sm" style="height:100%"></div>
				<div class="flex-1 bg-primary/20 hover:bg-primary transition-colors rounded-t-sm" style="height:45%"></div>
				<div class="flex-1 bg-primary/20 hover:bg-primary transition-colors rounded-t-sm" style="height:30%"></div>
				<div class="flex-1 bg-primary/20 hover:bg-primary transition-colors rounded-t-sm" style="height:40%"></div>
			</div>
		</div>
		<div class="flex justify-between mt-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest px-2">
			<span><?php esc_html_e( 'Mon', 'securewp-sentinel' ); ?></span>
			<span><?php esc_html_e( 'Tue', 'securewp-sentinel' ); ?></span>
			<span><?php esc_html_e( 'Wed', 'securewp-sentinel' ); ?></span>
			<span><?php esc_html_e( 'Thu', 'securewp-sentinel' ); ?></span>
			<span class="text-error"><?php esc_html_e( 'Fri', 'securewp-sentinel' ); ?></span>
			<span class="text-error"><?php esc_html_e( 'Sat', 'securewp-sentinel' ); ?></span>
			<span class="text-error"><?php esc_html_e( 'Sun (Today)', 'securewp-sentinel' ); ?></span>
		</div>
	</div>

	<!-- Security Score Gauge -->
	<div class="col-span-12 lg:col-span-4 bg-surface-container-low rounded-xl p-8 flex flex-col items-center justify-center text-center shadow-lg border border-primary/5">
		<h3 class="text-lg font-headline font-bold text-primary mb-8"><?php esc_html_e( 'Security Score', 'securewp-sentinel' ); ?></h3>
		<div class="relative w-48 h-48 flex items-center justify-center">
			<svg class="w-full h-full -rotate-90">
				<circle class="text-surface-container-highest" cx="96" cy="96" fill="transparent" r="80" stroke="currentColor" stroke-width="12"></circle>
				<circle class="<?php echo esc_attr( $swp_score_color ); ?>" cx="96" cy="96" fill="transparent" r="80" stroke="currentColor" stroke-dasharray="502" stroke-dashoffset="<?php echo esc_attr( $swp_gauge_offset ); ?>" stroke-width="12"></circle>
			</svg>
			<div class="absolute inset-0 flex flex-col items-center justify-center">
				<span id="stat-score" class="text-5xl font-headline font-black text-on-surface"><?php echo esc_html( $swp_score ); ?></span>
				<span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest"><?php echo esc_html( $swp_score_label ); ?></span>
			</div>
		</div>
		<div class="mt-8 space-y-2">
			<p class="text-xs font-medium text-tertiary flex items-center gap-2">
				<span class="material-symbols-outlined text-sm">trending_up</span>
				<?php esc_html_e( '+12% vs last week', 'securewp-sentinel' ); ?>
			</p>
			<p class="text-xs text-slate-500 px-4"><?php esc_html_e( 'Automatic patches increased stability over the last 48h.', 'securewp-sentinel' ); ?></p>
		</div>
	</div>

	<!-- Overview Cards Row -->
	<div class="col-span-12 grid grid-cols-1 md:grid-cols-3 gap-6">
		<div class="bg-surface-container-low p-6 rounded-xl flex items-center gap-5 group hover:bg-surface-container transition-colors shadow-md">
			<div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center text-primary">
				<span class="material-symbols-outlined text-2xl">extension</span>
			</div>
			<div>
				<p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1"><?php esc_html_e( 'Plugins Scanned', 'securewp-sentinel' ); ?></p>
				<p id="stat-plugins" class="text-2xl font-headline font-black text-on-surface"><?php echo esc_html( str_pad( $swp_total, 2, '0', STR_PAD_LEFT ) ); ?></p>
			</div>
		</div>
		<div class="bg-surface-container-low p-6 rounded-xl flex items-center gap-5 group hover:bg-surface-container transition-colors shadow-md border-b-2 border-error/20">
			<div class="w-12 h-12 bg-error/10 rounded-lg flex items-center justify-center text-error">
				<span class="material-symbols-outlined text-2xl">gpp_maybe</span>
			</div>
			<div>
				<p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1"><?php esc_html_e( 'Vulnerabilities', 'securewp-sentinel' ); ?></p>
				<p id="stat-vulns" class="text-2xl font-headline font-black text-error"><?php echo esc_html( str_pad( $swp_vulns, 2, '0', STR_PAD_LEFT ) ); ?></p>
			</div>
		</div>
		<div class="bg-surface-container-low p-6 rounded-xl flex items-center gap-5 group hover:bg-surface-container transition-colors shadow-md">
			<div class="w-12 h-12 bg-tertiary/10 rounded-lg flex items-center justify-center text-tertiary">
				<span class="material-symbols-outlined text-2xl">history</span>
			</div>
			<div>
				<p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1"><?php esc_html_e( 'Last Scan', 'securewp-sentinel' ); ?></p>
				<p id="stat-last-scan" class="text-2xl font-headline font-black text-on-surface"><?php echo esc_html( $swp_scan_label ); ?></p>
			</div>
		</div>
	</div>

	<!-- Alerts Feed -->
	<div class="col-span-12 lg:col-span-7 bg-surface-container-low rounded-xl p-8 shadow-lg">
		<div class="flex justify-between items-center mb-8">
			<h3 class="text-lg font-headline font-bold text-primary"><?php esc_html_e( 'Security Events Feed', 'securewp-sentinel' ); ?></h3>
			<button id="btn-clear-events" class="text-[10px] font-bold text-slate-500 hover:text-white uppercase tracking-widest transition-colors"><?php esc_html_e( 'Clear All', 'securewp-sentinel' ); ?></button>
		</div>
		<div id="swp-events-feed" class="space-y-4 max-h-[400px] overflow-y-auto pr-2">
			<div class="text-center py-8 text-slate-500 text-sm"><?php esc_html_e( 'Loading events...', 'securewp-sentinel' ); ?></div>
		</div>
	</div>

	<!-- Quick Actions -->
	<div class="col-span-12 lg:col-span-5 flex flex-col gap-6">
		<div class="bg-surface-container-low rounded-xl p-8 flex-1 shadow-lg relative overflow-hidden flex flex-col justify-center">
			<div class="mb-6 relative z-10">
				<h3 class="text-lg font-headline font-bold text-primary mb-2"><?php esc_html_e( 'Immediate Controls', 'securewp-sentinel' ); ?></h3>
				<p class="text-xs text-slate-500"><?php esc_html_e( 'Run manual operations on the entire fleet.', 'securewp-sentinel' ); ?></p>
			</div>
			<div class="grid grid-cols-1 gap-4 z-10">
				<button id="btn-scan-main" class="flex items-center justify-between p-5 rounded-xl bg-surface-container-highest hover:bg-primary hover:text-on-primary transition-all group active:scale-[0.98]">
					<div class="flex items-center gap-4">
						<span class="material-symbols-outlined text-3xl opacity-60 group-hover:opacity-100">rocket_launch</span>
						<div class="text-left">
							<p class="font-bold text-sm"><?php esc_html_e( 'Full Fleet Scan', 'securewp-sentinel' ); ?></p>
							<p class="text-[10px] opacity-70">
								<?php printf(
									/* translators: %d: total plugin count */
									esc_html__( 'Deep scan of all %d installed plugins', 'securewp-sentinel' ),
									$swp_total
								); ?>
							</p>
						</div>
					</div>
					<span class="material-symbols-outlined">chevron_right</span>
				</button>
				<button id="btn-patch-criticals" class="flex items-center justify-between p-5 rounded-xl bg-surface-container-highest hover:bg-tertiary hover:text-on-tertiary transition-all group active:scale-[0.98]">
					<div class="flex items-center gap-4">
						<span class="material-symbols-outlined text-3xl opacity-60 group-hover:opacity-100">bolt</span>
						<div class="text-left">
							<p class="font-bold text-sm"><?php esc_html_e( 'Patch All Criticals', 'securewp-sentinel' ); ?></p>
							<p class="text-[10px] opacity-70"><?php esc_html_e( 'Deploy fixes to all known vulnerabilities', 'securewp-sentinel' ); ?></p>
						</div>
					</div>
					<span class="material-symbols-outlined">chevron_right</span>
				</button>
			</div>
			<div class="absolute bottom-0 right-0 w-32 h-32 bg-primary/5 rounded-tl-full -mr-12 -mb-12 pointer-events-none"></div>
		</div>
	</div>

</div>
