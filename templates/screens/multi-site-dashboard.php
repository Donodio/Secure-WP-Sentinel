<?php
/**
 * Screen: Multi-Site Dashboard (Agency)
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ── Agency Gate: show locked-feature overlay for non-agency users ── */
if ( function_exists( 'securewp_sentinel_tier_has_access' ) && ! securewp_sentinel_tier_has_access( 'agency' ) ) {
	$swp_locked_title    = __( 'Multi-Site Fleet Control — Agency', 'securewp-sentinel' );
	$swp_locked_subtitle = __( 'Centralized management and security monitoring across all your WordPress deployments.', 'securewp-sentinel' );
	$swp_locked_unlock   = __( 'fleet-wide management', 'securewp-sentinel' );
	include __DIR__ . '/locked-feature.php';
	return;
}

$swp_fleet_stats = array(
	array(
		'label'   => __( 'Total Sites', 'securewp-sentinel' ),
		'value'   => '124',
		'change'  => '+12 this month',
		'chg_icon' => 'trending_up',
		'chg_cls' => 'text-tertiary',
		'bg_icon' => 'language',
	),
	array(
		'label'   => __( 'Active Threats', 'securewp-sentinel' ),
		'value'   => '18',
		'change'  => '3 Critical issues',
		'chg_icon' => 'warning',
		'chg_cls' => 'text-error',
		'bg_icon' => 'gpp_maybe',
	),
);

$swp_sites = array(
	array(
		'name'       => 'Stellar Labs Global',
		'url'        => 'https://stellar-labs.io',
		'icon'       => 'bolt',
		'icon_cls'   => 'text-primary',
		'risk'       => 12,
		'risk_color' => 'tertiary',
		'status'     => __( 'Secure', 'securewp-sentinel' ),
		'status_cls' => 'bg-tertiary/10 text-tertiary',
		'dot_cls'    => 'bg-tertiary',
		'pulse'      => false,
		'scanned'    => __( '14 minutes ago', 'securewp-sentinel' ),
	),
	array(
		'name'       => 'Apex Financial Portal',
		'url'        => 'https://apex-fin.com',
		'icon'       => 'account_balance',
		'icon_cls'   => 'text-error',
		'risk'       => 84,
		'risk_color' => 'error',
		'status'     => __( 'Critical', 'securewp-sentinel' ),
		'status_cls' => 'bg-error/10 text-error',
		'dot_cls'    => 'bg-error',
		'pulse'      => true,
		'scanned'    => __( '2 hours ago', 'securewp-sentinel' ),
	),
	array(
		'name'       => 'Velvet & Vine E-comm',
		'url'        => 'https://velvetvine.store',
		'icon'       => 'shopping_bag',
		'icon_cls'   => 'text-primary',
		'risk'       => 45,
		'risk_color' => '[#facc15]',
		'status'     => __( 'Warning', 'securewp-sentinel' ),
		'status_cls' => 'bg-[#facc15]/10 text-[#facc15]',
		'dot_cls'    => 'bg-[#facc15]',
		'pulse'      => false,
		'scanned'    => __( '8 hours ago', 'securewp-sentinel' ),
	),
	array(
		'name'       => 'Foundry Design Group',
		'url'        => 'https://foundry-dg.com',
		'icon'       => 'architecture',
		'icon_cls'   => 'text-primary',
		'risk'       => 5,
		'risk_color' => 'tertiary',
		'status'     => __( 'Secure', 'securewp-sentinel' ),
		'status_cls' => 'bg-tertiary/10 text-tertiary',
		'dot_cls'    => 'bg-tertiary',
		'pulse'      => false,
		'scanned'    => __( 'Just now', 'securewp-sentinel' ),
	),
);

$swp_actions = array(
	array(
		'icon'    => 'error',
		'color'   => 'error',
		'dot_bg'  => 'bg-error',
		'title'   => __( 'CVE-2024-8122 Detected', 'securewp-sentinel' ),
		'desc'    => __( '4 sites running vulnerable WordPress Core version. Patch required immediately.', 'securewp-sentinel' ),
	),
	array(
		'icon'    => 'update',
		'color'   => '[#facc15]',
		'dot_bg'  => 'bg-[#facc15]',
		'title'   => __( 'Pending Core Updates', 'securewp-sentinel' ),
		'desc'    => __( '12 sites are 1 minor version behind. Auto-update scheduled for 02:00 UTC.', 'securewp-sentinel' ),
	),
	array(
		'icon'    => 'check_circle',
		'color'   => 'tertiary',
		'dot_bg'  => 'bg-tertiary',
		'title'   => __( 'Snapshot Integrity Verified', 'securewp-sentinel' ),
		'desc'    => __( 'Weekly backup cycle completed for all 124 sites successfully.', 'securewp-sentinel' ),
	),
);
?>

<div class="space-y-8">

	<!-- Page Header -->
	<div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
		<div>
			<h1 class="text-3xl font-extrabold font-headline tracking-tight text-on-surface"><?php esc_html_e( 'Agency Overview', 'securewp-sentinel' ); ?></h1>
				<p class="text-on-surface-variant font-body mt-1"><?php esc_html_e( 'Real-time status of 124 managed instances across 3 regions.', 'securewp-sentinel' ); ?></p>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=securewp-sentinel&screen=add-site' ) ); ?>" class="inline-flex items-center gap-2 mt-4 px-5 py-2.5 bg-gradient-to-br from-primary to-primary-container text-on-primary rounded-lg font-bold text-xs uppercase tracking-widest shadow-lg shadow-primary/10 hover:scale-[1.02] active:scale-95 transition-all no-underline">
				<span class="material-symbols-outlined text-sm">add_circle</span>
				<?php esc_html_e( 'Add New Site', 'securewp-sentinel' ); ?>
			</a>
		</div>
		<div class="flex items-center gap-1 bg-surface-container-low p-1 rounded-lg">
			<button class="px-4 py-2 text-xs font-bold bg-surface-container-highest text-primary rounded shadow-sm"><?php esc_html_e( '24H', 'securewp-sentinel' ); ?></button>
			<button class="px-4 py-2 text-xs font-bold text-outline hover:text-on-surface transition-colors"><?php esc_html_e( '7D', 'securewp-sentinel' ); ?></button>
			<button class="px-4 py-2 text-xs font-bold text-outline hover:text-on-surface transition-colors"><?php esc_html_e( '30D', 'securewp-sentinel' ); ?></button>
		</div>
	</div>

	<!-- Bento Grid Stats -->
	<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
		<?php foreach ( $swp_fleet_stats as $swp_fs ) : ?>
		<div class="md:col-span-1 bg-surface-container-low rounded-xl p-6 relative overflow-hidden group">
			<div class="relative z-10">
				<p class="text-xs font-bold uppercase tracking-widest text-on-surface-variant"><?php echo esc_html( $swp_fs['label'] ); ?></p>
				<h3 class="text-4xl font-extrabold font-headline mt-2 <?php echo esc_attr( $swp_fs['chg_cls'] ); ?>"><?php echo esc_html( $swp_fs['value'] ); ?></h3>
				<div class="flex items-center mt-4 <?php echo esc_attr( $swp_fs['chg_cls'] ); ?> gap-1">
					<span class="material-symbols-outlined text-sm"><?php echo esc_html( $swp_fs['chg_icon'] ); ?></span>
					<span class="text-xs font-bold"><?php echo esc_html( $swp_fs['change'] ); ?></span>
				</div>
			</div>
			<div class="absolute -right-4 -bottom-4 opacity-5 group-hover:opacity-10 transition-opacity">
				<span class="material-symbols-outlined text-8xl"><?php echo esc_html( $swp_fs['bg_icon'] ); ?></span>
			</div>
		</div>
		<?php endforeach; ?>

		<!-- Fleet Health -->
		<div class="md:col-span-2 bg-gradient-to-br from-surface-container-low to-surface-container-highest rounded-xl p-6 shadow-lg shadow-black/20">
			<div class="flex justify-between items-start">
				<div>
					<p class="text-xs font-bold uppercase tracking-widest text-on-surface-variant"><?php esc_html_e( 'Fleet Health', 'securewp-sentinel' ); ?></p>
					<h3 class="text-2xl font-bold font-headline mt-1"><?php esc_html_e( '99.98% Average Uptime', 'securewp-sentinel' ); ?></h3>
				</div>
				<div class="h-12 w-24 flex items-end gap-1">
					<div class="w-2 bg-tertiary/20 h-1/2 rounded-t-sm"></div>
					<div class="w-2 bg-tertiary/40 h-3/4 rounded-t-sm"></div>
					<div class="w-2 bg-tertiary/60 h-2/3 rounded-t-sm"></div>
					<div class="w-2 bg-tertiary h-full rounded-t-sm"></div>
					<div class="w-2 bg-tertiary h-4/5 rounded-t-sm"></div>
				</div>
			</div>
			<div class="mt-6 flex items-center gap-4">
				<div class="flex -space-x-2">
					<div class="h-8 w-8 rounded-full border-2 border-surface bg-surface-variant flex items-center justify-center"><span class="material-symbols-outlined text-primary text-sm">person</span></div>
					<div class="h-8 w-8 rounded-full border-2 border-surface bg-surface-variant flex items-center justify-center"><span class="material-symbols-outlined text-primary text-sm">person</span></div>
					<div class="h-8 w-8 rounded-full border-2 border-surface bg-surface-variant flex items-center justify-center text-[10px] font-bold">+4</div>
				</div>
				<p class="text-xs text-on-surface-variant"><?php esc_html_e( 'Assigned to', 'securewp-sentinel' ); ?> <span class="text-on-surface font-semibold"><?php esc_html_e( 'Security Response Team Alpha', 'securewp-sentinel' ); ?></span></p>
			</div>
		</div>
	</div>

	<!-- Fleet Management Table -->
	<div class="bg-surface-container-low rounded-xl overflow-hidden shadow-2xl">
		<div class="px-8 py-6 flex flex-col md:flex-row justify-between items-center gap-4">
			<h2 class="text-xl font-bold font-headline"><?php esc_html_e( 'Managed Site Inventory', 'securewp-sentinel' ); ?></h2>
			<div class="flex items-center gap-4 w-full md:w-auto">
				<div class="relative flex-1 md:w-64">
					<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-lg">search</span>
					<input class="w-full bg-surface-container-highest border-none rounded-lg pl-10 pr-4 py-2 text-sm focus:ring-1 focus:ring-primary/50 placeholder:text-outline-variant" placeholder="<?php esc_attr_e( 'Filter sites...', 'securewp-sentinel' ); ?>" type="text" />
				</div>
				<button class="flex items-center gap-2 px-4 py-2 bg-surface-container-high hover:bg-surface-variant rounded-lg transition-colors">
					<span class="material-symbols-outlined text-lg">filter_list</span>
					<span class="text-sm font-semibold"><?php esc_html_e( 'Filter', 'securewp-sentinel' ); ?></span>
				</button>
			</div>
		</div>

		<div class="overflow-x-auto">
			<table class="w-full text-left border-collapse">
				<thead>
					<tr class="bg-surface-container-high">
						<th class="px-8 py-4 text-[10px] font-black uppercase tracking-[0.1em] text-outline"><?php esc_html_e( 'Site Name', 'securewp-sentinel' ); ?></th>
						<th class="px-8 py-4 text-[10px] font-black uppercase tracking-[0.1em] text-outline"><?php esc_html_e( 'Risk Score', 'securewp-sentinel' ); ?></th>
						<th class="px-8 py-4 text-[10px] font-black uppercase tracking-[0.1em] text-outline"><?php esc_html_e( 'Current Status', 'securewp-sentinel' ); ?></th>
						<th class="px-8 py-4 text-[10px] font-black uppercase tracking-[0.1em] text-outline"><?php esc_html_e( 'Last Scan', 'securewp-sentinel' ); ?></th>
						<th class="px-8 py-4 text-[10px] font-black uppercase tracking-[0.1em] text-outline text-right"><?php esc_html_e( 'Actions', 'securewp-sentinel' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $swp_sites as $swp_i => $swp_site ) :
						$swp_row_bg = ( $swp_i % 2 !== 0 ) ? 'bg-surface-container-lowest/20' : '';
					?>
					<tr class="<?php echo esc_attr( $swp_row_bg ); ?> hover:bg-surface-container-highest/30 transition-colors">
						<td class="px-8 py-5">
							<div class="flex items-center gap-4">
								<div class="w-10 h-10 rounded-lg bg-surface-variant flex items-center justify-center">
									<span class="material-symbols-outlined <?php echo esc_attr( $swp_site['icon_cls'] ); ?>"><?php echo esc_html( $swp_site['icon'] ); ?></span>
								</div>
								<div>
									<p class="font-bold text-on-surface"><?php echo esc_html( $swp_site['name'] ); ?></p>
									<p class="text-xs text-outline"><?php echo esc_html( $swp_site['url'] ); ?></p>
								</div>
							</div>
						</td>
						<td class="px-8 py-5">
							<div class="flex items-center gap-3">
								<div class="w-12 h-1.5 bg-surface-variant rounded-full overflow-hidden">
									<div class="h-full bg-<?php echo esc_attr( $swp_site['risk_color'] ); ?>" style="width: <?php echo esc_attr( $swp_site['risk'] ); ?>%;"></div>
								</div>
								<span class="text-xs font-bold text-<?php echo esc_attr( $swp_site['risk_color'] ); ?>"><?php echo esc_html( str_pad( $swp_site['risk'], 2, '0', STR_PAD_LEFT ) ); ?>/100</span>
							</div>
						</td>
						<td class="px-8 py-5">
							<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase <?php echo esc_attr( $swp_site['status_cls'] ); ?>">
								<span class="w-1 h-1 rounded-full <?php echo esc_attr( $swp_site['dot_cls'] ); ?> mr-1.5 <?php echo $swp_site['pulse'] ? 'animate-pulse' : ''; ?>"></span>
								<?php echo esc_html( $swp_site['status'] ); ?>
							</span>
						</td>
						<td class="px-8 py-5 text-sm text-outline"><?php echo esc_html( $swp_site['scanned'] ); ?></td>
						<td class="px-8 py-5 text-right">
							<button class="p-2 hover:bg-surface-variant rounded-full transition-all text-outline hover:text-primary">
								<span class="material-symbols-outlined">more_vert</span>
							</button>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<!-- Pagination -->
		<div class="px-8 py-4 bg-surface-container-high flex justify-between items-center">
			<p class="text-xs text-outline">
				<?php
				printf(
					esc_html__( 'Showing %1$s of %2$s sites', 'securewp-sentinel' ),
					'<span class="text-on-surface font-semibold">1-10</span>',
					'<span class="text-on-surface font-semibold">124</span>'
				);
				?>
			</p>
			<div class="flex items-center gap-2">
				<button class="p-1 hover:bg-surface-variant rounded transition-colors text-outline"><span class="material-symbols-outlined">chevron_left</span></button>
				<button class="w-8 h-8 rounded bg-primary text-on-primary text-xs font-bold">1</button>
				<button class="w-8 h-8 rounded hover:bg-surface-variant text-xs font-bold transition-colors">2</button>
				<button class="w-8 h-8 rounded hover:bg-surface-variant text-xs font-bold transition-colors">3</button>
				<button class="p-1 hover:bg-surface-variant rounded transition-colors text-outline"><span class="material-symbols-outlined">chevron_right</span></button>
			</div>
		</div>
	</div>

	<!-- Regional Threat Intelligence -->
	<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

		<!-- Global Threat Distribution -->
		<div class="lg:col-span-2 bg-surface-container-low rounded-xl p-8">
			<div class="flex items-center justify-between mb-8">
				<div>
					<h3 class="text-xl font-bold font-headline"><?php esc_html_e( 'Global Threat Distribution', 'securewp-sentinel' ); ?></h3>
					<p class="text-sm text-on-surface-variant mt-1"><?php esc_html_e( 'Real-time attack vectors and mitigation hotspots.', 'securewp-sentinel' ); ?></p>
				</div>
				<button class="text-primary text-xs font-bold flex items-center gap-1 uppercase tracking-widest hover:underline">
					<span><?php esc_html_e( 'Open Map', 'securewp-sentinel' ); ?></span>
					<span class="material-symbols-outlined text-sm">open_in_new</span>
				</button>
			</div>
			<div class="h-64 rounded-xl overflow-hidden relative bg-surface-container-highest shadow-inner shadow-black/30">
				<div class="absolute inset-0 flex items-center justify-center">
					<div class="p-4 bg-surface/80 backdrop-blur-md rounded-xl shadow-lg shadow-primary/10 flex items-center gap-4">
						<span class="material-symbols-outlined text-primary text-3xl animate-pulse">security_update_good</span>
						<div>
							<p class="text-sm font-bold"><?php esc_html_e( 'Global Firewall Active', 'securewp-sentinel' ); ?></p>
							<p class="text-[10px] text-outline"><?php esc_html_e( 'Active mitigations in US-East, EU-West, and Asia-Pacific', 'securewp-sentinel' ); ?></p>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Action Items -->
		<div class="bg-surface-container-low rounded-xl p-8 flex flex-col">
			<h3 class="text-xl font-bold font-headline mb-6"><?php esc_html_e( 'Action Items', 'securewp-sentinel' ); ?></h3>
			<div class="space-y-4 flex-1">
				<?php foreach ( $swp_actions as $swp_act ) : ?>
				<div class="p-4 bg-surface-container-highest/50 rounded-lg flex items-start gap-3">
					<div class="w-1 self-stretch rounded-full <?php echo esc_attr( $swp_act['dot_bg'] ); ?> flex-shrink-0"></div>
					<span class="material-symbols-outlined text-<?php echo esc_attr( $swp_act['color'] ); ?>"><?php echo esc_html( $swp_act['icon'] ); ?></span>
					<div>
						<p class="text-xs font-bold"><?php echo esc_html( $swp_act['title'] ); ?></p>
						<p class="text-[10px] text-on-surface-variant mt-1"><?php echo esc_html( $swp_act['desc'] ); ?></p>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=securewp-sentinel&screen=alerts' ) ); ?>" class="mt-6 w-full py-2 text-xs font-bold bg-surface-container-highest hover:bg-surface-variant hover:text-primary rounded transition-all flex items-center justify-center no-underline text-on-surface">
				<?php esc_html_e( 'View All Alerts', 'securewp-sentinel' ); ?>
			</a>
		</div>

	</div>
</div>
