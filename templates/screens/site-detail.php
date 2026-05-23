<?php
/**
 * Screen: Site Detail View (Agency)
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ── Agency Gate: show locked-feature overlay for non-agency users ── */
if ( function_exists( 'securewp_sentinel_tier_has_access' ) && ! securewp_sentinel_tier_has_access( 'agency' ) ) {
	$swp_locked_title    = __( 'Site Detail View — Agency', 'securewp-sentinel' );
	$swp_locked_subtitle = __( 'Per-site deep dive with health score, vulnerability list, patch history, and real-time traffic intelligence.', 'securewp-sentinel' );
	$swp_locked_unlock   = __( 'site intelligence', 'securewp-sentinel' );
	include __DIR__ . '/locked-feature.php';
	return;
}

$swp_site_name  = 'quantum-nexus.io';
$swp_site_desc  = __( 'Primary eCommerce portal for Quantum Nexus. Operating on WP 6.4.3, hosted on AWS-US-East-1.', 'securewp-sentinel' );
$swp_site_score = 92;

$swp_threat_rows = array(
	array(
		'label' => __( 'Critical Vulnerabilities', 'securewp-sentinel' ),
		'dot'   => 'bg-error animate-pulse',
		'count' => '02',
		'badge' => 'bg-error-container text-on-error-container',
	),
	array(
		'label' => __( 'Medium Risks', 'securewp-sentinel' ),
		'dot'   => 'bg-amber-500',
		'count' => '05',
		'badge' => 'bg-surface-container-highest text-on-surface',
	),
	array(
		'label' => __( 'Patched Issues', 'securewp-sentinel' ),
		'dot'   => 'bg-tertiary',
		'count' => '24',
		'badge' => 'bg-surface-container-highest text-on-surface',
	),
);

$swp_chart_bars = array( 40, 55, 30, 45, 85, 60, 50, 35, 40, 55, 45, 50 );

$swp_plugins = array(
	array(
		'name'       => 'WooCommerce',
		'version'    => 'v8.2.1',
		'meta'       => __( 'Licensed', 'securewp-sentinel' ),
		'status'     => 'secure',
		'icon'       => 'extension',
		'icon_cls'   => 'text-primary',
		'bg_cls'     => 'bg-surface-container-highest',
		'hover_cls'  => 'hover:bg-surface-container-highest/80 hover:shadow-md hover:shadow-primary/5',
		'update'     => false,
	),
	array(
		'name'       => 'Yoast SEO Premium',
		'version'    => 'v21.0',
		'meta'       => '',
		'status'     => 'update',
		'icon'       => 'priority_high',
		'icon_cls'   => 'text-error',
		'bg_cls'     => 'bg-error/10',
		'hover_cls'  => 'hover:shadow-md hover:shadow-error/10',
		'update'     => true,
		'update_ver' => 'v22.4',
	),
	array(
		'name'       => 'MonsterInsights',
		'version'    => 'v7.12.0',
		'meta'       => __( 'Licensed', 'securewp-sentinel' ),
		'status'     => 'secure',
		'icon'       => 'analytics',
		'icon_cls'   => 'text-primary',
		'bg_cls'     => 'bg-surface-container-highest',
		'hover_cls'  => 'hover:bg-surface-container-highest/80 hover:shadow-md hover:shadow-primary/5',
		'update'     => false,
	),
);

$swp_events = array(
	array(
		'dot_cls'  => 'bg-error',
		'dot_icon' => 'close',
		'dot_txt'  => 'text-on-error',
		'label'    => __( 'Brute Force Blocked', 'securewp-sentinel' ),
		'lbl_cls'  => 'text-error',
		'time'     => __( '12 MIN AGO', 'securewp-sentinel' ),
		'desc'     => __( 'IP 192.168.1.45 blocked after 10 failed login attempts to /wp-admin', 'securewp-sentinel' ),
		'line'     => true,
	),
	array(
		'dot_cls'  => 'bg-tertiary',
		'dot_icon' => 'check',
		'dot_txt'  => 'text-on-tertiary',
		'label'    => __( 'Malware Scan Complete', 'securewp-sentinel' ),
		'lbl_cls'  => 'text-tertiary',
		'time'     => __( '2 HOURS AGO', 'securewp-sentinel' ),
		'desc'     => __( 'Scheduled full scan completed. 4,281 files scanned. No threats found.', 'securewp-sentinel' ),
		'line'     => true,
	),
	array(
		'dot_cls'  => 'bg-surface-container-highest',
		'dot_icon' => 'info',
		'dot_txt'  => 'text-on-surface-variant',
		'label'    => __( 'File Modified', 'securewp-sentinel' ),
		'lbl_cls'  => 'text-on-surface-variant',
		'time'     => __( '4 HOURS AGO', 'securewp-sentinel' ),
		'desc'     => __( '.htaccess file was modified by system user: \'root\'', 'securewp-sentinel' ),
		'line'     => false,
	),
);
?>

<div class="space-y-10">

	<!-- Site Context Header -->
	<section class="space-y-4">
		<nav class="flex items-center gap-2 text-xs font-medium text-on-surface-variant uppercase tracking-widest">
			<a class="hover:text-primary transition-colors no-underline text-on-surface-variant" href="<?php echo esc_url( admin_url( 'admin.php?page=securewp-sentinel&screen=multi-site-dashboard' ) ); ?>"><?php esc_html_e( 'Fleet', 'securewp-sentinel' ); ?></a>
			<span class="material-symbols-outlined text-[14px]">chevron_right</span>
			<span class="text-on-surface"><?php echo esc_html( $swp_site_name ); ?></span>
		</nav>
		<div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
			<div class="space-y-2">
				<div class="flex items-center gap-4">
					<h1 class="text-4xl font-extrabold font-headline tracking-tight text-on-surface"><?php echo esc_html( $swp_site_name ); ?></h1>
					<span class="px-2 py-0.5 rounded text-[10px] font-bold bg-tertiary-container text-on-tertiary-container"><?php esc_html_e( 'PROTECTED', 'securewp-sentinel' ); ?></span>
				</div>
				<p class="text-on-surface-variant max-w-xl"><?php echo esc_html( $swp_site_desc ); ?></p>
			</div>
			<div class="flex gap-3">
				<button class="px-5 py-2.5 bg-surface-container-highest text-on-surface font-semibold text-sm rounded-md hover:bg-surface-variant transition-all flex items-center gap-2 active:scale-95">
					<span class="material-symbols-outlined text-[18px]">public</span>
					<?php esc_html_e( 'Visit Site', 'securewp-sentinel' ); ?>
				</button>
				<button class="swp-scan-trigger px-5 py-2.5 bg-gradient-to-br from-primary to-primary-container text-on-primary font-bold text-sm rounded-md shadow-xl hover:opacity-90 transition-all flex items-center gap-2 active:scale-95">
					<span class="material-symbols-outlined text-[18px]">security</span>
					<?php esc_html_e( 'Force Security Scan', 'securewp-sentinel' ); ?>
				</button>
			</div>
		</div>
	</section>

	<!-- Bento Grid for Site Stats -->
	<div class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-12 gap-6">

		<!-- Security Gauge -->
		<div class="md:col-span-2 lg:col-span-3 bg-surface-container-low p-6 rounded-xl relative overflow-hidden flex flex-col items-center justify-center text-center space-y-4">
			<div class="relative w-32 h-32 flex items-center justify-center">
				<svg class="w-full h-full transform -rotate-90">
					<circle class="text-surface-container-highest" cx="64" cy="64" fill="transparent" r="58" stroke="currentColor" stroke-width="8"></circle>
					<circle class="text-tertiary" cx="64" cy="64" fill="transparent" r="58" stroke="currentColor" stroke-dasharray="364.4" stroke-dashoffset="36.4" stroke-width="8"></circle>
				</svg>
				<div class="absolute inset-0 flex flex-col items-center justify-center">
					<span class="text-3xl font-black font-headline"><?php echo esc_html( $swp_site_score ); ?></span>
					<span class="text-[10px] font-bold text-on-surface-variant"><?php esc_html_e( 'HEALTH', 'securewp-sentinel' ); ?></span>
				</div>
			</div>
			<div class="space-y-1">
				<h3 class="text-sm font-bold uppercase tracking-wider"><?php esc_html_e( 'Optimal Status', 'securewp-sentinel' ); ?></h3>
				<p class="text-xs text-on-surface-variant"><?php esc_html_e( 'Site is performing within safe parameters', 'securewp-sentinel' ); ?></p>
			</div>
		</div>

		<!-- Vulnerability Snapshot -->
		<div class="md:col-span-2 lg:col-span-4 bg-surface-container-low p-6 rounded-xl flex flex-col justify-between">
			<div class="flex justify-between items-start">
				<h3 class="font-headline font-bold text-lg"><?php esc_html_e( 'Active Threats', 'securewp-sentinel' ); ?></h3>
				<span class="material-symbols-outlined text-error">warning</span>
			</div>
			<div class="space-y-4 mt-4">
				<?php foreach ( $swp_threat_rows as $swp_t ) : ?>
				<div class="flex justify-between items-center group cursor-pointer">
					<div class="flex items-center gap-3">
						<div class="w-2 h-2 rounded-full <?php echo esc_attr( $swp_t['dot'] ); ?>"></div>
						<span class="text-sm font-medium"><?php echo esc_html( $swp_t['label'] ); ?></span>
					</div>
					<span class="<?php echo esc_attr( $swp_t['badge'] ); ?> px-2 py-0.5 rounded text-[11px] font-bold"><?php echo esc_html( $swp_t['count'] ); ?></span>
				</div>
				<?php endforeach; ?>
			</div>
			<button class="mt-6 text-xs font-bold text-primary flex items-center gap-1 group">
				<span><?php esc_html_e( 'View Full Report', 'securewp-sentinel' ); ?></span>
				<span class="material-symbols-outlined text-[14px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
			</button>
		</div>

		<!-- Traffic Pulse -->
		<div class="md:col-span-4 lg:col-span-5 bg-surface-container-low p-6 rounded-xl overflow-hidden relative">
			<h3 class="font-headline font-bold text-lg mb-6"><?php esc_html_e( 'Security Traffic (24h)', 'securewp-sentinel' ); ?></h3>
			<div class="h-32 w-full flex items-end gap-1">
				<?php foreach ( $swp_chart_bars as $swp_ci => $swp_bh ) :
					$swp_bar_cls = ( 4 === $swp_ci ) ? 'bg-primary' : 'bg-surface-container-highest';
				?>
				<div class="flex-1 <?php echo esc_attr( $swp_bar_cls ); ?> rounded-t-sm" style="height: <?php echo esc_attr( $swp_bh ); ?>%;"></div>
				<?php endforeach; ?>
			</div>
			<div class="mt-4 flex justify-between items-center">
				<div class="text-[11px] text-on-surface-variant font-bold uppercase tracking-tighter"><?php esc_html_e( 'Total Requests: 1.2M', 'securewp-sentinel' ); ?></div>
				<div class="text-[11px] text-error font-bold uppercase tracking-tighter"><?php esc_html_e( 'Blocked: 42.1K', 'securewp-sentinel' ); ?></div>
			</div>
		</div>
	</div>

	<!-- Main Content Split -->
	<div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

		<!-- Plugin Management -->
		<div class="lg:col-span-7 space-y-6">
			<div class="flex justify-between items-end">
				<div>
					<h2 class="text-2xl font-bold font-headline"><?php esc_html_e( 'Plugin Inventory', 'securewp-sentinel' ); ?></h2>
					<p class="text-sm text-on-surface-variant"><?php esc_html_e( '32 Plugins Active • 4 Update(s) Pending', 'securewp-sentinel' ); ?></p>
				</div>
				<button class="text-primary text-xs font-bold uppercase tracking-widest hover:underline"><?php esc_html_e( 'Update All', 'securewp-sentinel' ); ?></button>
			</div>
			<div class="space-y-4">
				<?php foreach ( $swp_plugins as $swp_p ) : ?>
				<div class="bg-surface-container-low p-4 rounded-xl <?php echo esc_attr( $swp_p['hover_cls'] ); ?> flex items-center justify-between transition-all">
					<div class="flex items-center gap-4">
						<div class="w-10 h-10 <?php echo esc_attr( $swp_p['bg_cls'] ); ?> rounded-lg flex items-center justify-center">
							<span class="material-symbols-outlined <?php echo esc_attr( $swp_p['icon_cls'] ); ?>" <?php echo ( 'update' === $swp_p['status'] ) ? 'style="font-variation-settings: \'FILL\' 1;"' : ''; ?>><?php echo esc_html( $swp_p['icon'] ); ?></span>
						</div>
						<div>
							<h4 class="font-bold text-on-surface"><?php echo esc_html( $swp_p['name'] ); ?></h4>
							<?php if ( $swp_p['update'] ) : ?>
							<p class="text-xs text-on-surface-variant"><?php echo esc_html( $swp_p['version'] ); ?> • <span class="text-error font-semibold"><?php printf( esc_html__( 'Update Required (%s Available)', 'securewp-sentinel' ), esc_html( $swp_p['update_ver'] ) ); ?></span></p>
							<?php else : ?>
							<p class="text-xs text-on-surface-variant"><?php echo esc_html( $swp_p['version'] ); ?> • <?php echo esc_html( $swp_p['meta'] ); ?> • <span class="text-tertiary"><?php esc_html_e( 'Secure', 'securewp-sentinel' ); ?></span></p>
							<?php endif; ?>
						</div>
					</div>
					<div class="flex items-center gap-4">
						<?php if ( $swp_p['update'] ) : ?>
						<button class="px-4 py-1.5 bg-error text-on-error font-bold text-[10px] rounded hover:opacity-90 transition-all uppercase tracking-widest"><?php esc_html_e( 'Update Now', 'securewp-sentinel' ); ?></button>
						<?php else : ?>
						<span class="text-[10px] font-bold px-2 py-0.5 bg-surface-container-highest rounded-full"><?php esc_html_e( 'UP TO DATE', 'securewp-sentinel' ); ?></span>
						<?php endif; ?>
						<button class="material-symbols-outlined text-on-surface-variant hover:text-on-surface">more_vert</button>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
		</div>

		<!-- Recent Events -->
		<div class="lg:col-span-5 space-y-6">
			<div class="flex justify-between items-end">
				<h2 class="text-2xl font-bold font-headline"><?php esc_html_e( 'Recent Events', 'securewp-sentinel' ); ?></h2>
				<button class="text-primary text-xs font-bold uppercase tracking-widest hover:underline"><?php esc_html_e( 'View All Logs', 'securewp-sentinel' ); ?></button>
			</div>
			<div class="bg-surface-container-low rounded-xl overflow-hidden">
				<div class="p-6 space-y-6">
					<?php foreach ( $swp_events as $swp_ev ) : ?>
					<div class="flex items-start gap-4 relative">
						<?php if ( $swp_ev['line'] ) : ?>
						<div class="absolute top-8 bottom-[-24px] left-2.5 w-px bg-gradient-to-b from-surface-container-highest to-transparent"></div>
						<?php endif; ?>
						<div class="w-5 h-5 rounded-full <?php echo esc_attr( $swp_ev['dot_cls'] ); ?> flex-shrink-0 flex items-center justify-center relative z-10">
							<span class="material-symbols-outlined text-[12px] <?php echo esc_attr( $swp_ev['dot_txt'] ); ?>" style="font-variation-settings: 'FILL' 1;"><?php echo esc_html( $swp_ev['dot_icon'] ); ?></span>
						</div>
						<div class="flex-1 space-y-1">
							<div class="flex justify-between items-center">
								<span class="text-xs font-bold <?php echo esc_attr( $swp_ev['lbl_cls'] ); ?> uppercase tracking-tighter"><?php echo esc_html( $swp_ev['label'] ); ?></span>
								<span class="text-[10px] text-on-surface-variant"><?php echo esc_html( $swp_ev['time'] ); ?></span>
							</div>
							<p class="text-sm text-on-surface leading-snug"><?php echo esc_html( $swp_ev['desc'] ); ?></p>
						</div>
					</div>
					<?php endforeach; ?>
				</div>
				<div class="bg-surface-container-high p-4 flex justify-center">
					<button class="text-[11px] font-black uppercase tracking-widest text-on-surface-variant hover:text-primary transition-colors"><?php esc_html_e( 'Generate Compliance Audit', 'securewp-sentinel' ); ?></button>
				</div>
			</div>
		</div>

	</div>
</div>
