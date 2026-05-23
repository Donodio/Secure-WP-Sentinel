<?php
/**
 * Screen: Advanced Scan View (PRO)
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ── PRO Gate: show locked-feature overlay for free-tier users ────── */
if ( function_exists( 'securewp_sentinel_tier_has_access' ) && ! securewp_sentinel_tier_has_access( 'pro' ) ) {
	$swp_locked_title    = __( 'Advanced Scan View — PRO', 'securewp-sentinel' );
	$swp_locked_subtitle = __( 'Deep scan configuration, scan type selection, and scheduling for real-time vulnerability intelligence.', 'securewp-sentinel' );
	$swp_locked_unlock   = __( 'advanced deep scanning', 'securewp-sentinel' );
	include __DIR__ . '/locked-feature.php';
	return;
}

$swp_stats = array(
	array(
		'label'  => __( 'Critical Threats', 'securewp-sentinel' ),
		'value'  => '14',
		'change' => '+2 vs yesterday',
		'color'  => 'error',
		'chg_cls' => 'text-error',
	),
	array(
		'label'  => __( 'High Severity', 'securewp-sentinel' ),
		'value'  => '38',
		'change' => '-5 vs yesterday',
		'color'  => 'orange-500',
		'chg_cls' => 'text-on-surface-variant',
	),
	array(
		'label'  => __( 'Active Patches', 'securewp-sentinel' ),
		'value'  => '2,412',
		'change' => '89% success',
		'color'  => 'primary',
		'chg_cls' => 'text-tertiary',
	),
	array(
		'label'  => __( 'Global Health', 'securewp-sentinel' ),
		'value'  => '94.2%',
		'change' => 'Optimal',
		'color'  => 'tertiary',
		'chg_cls' => 'text-tertiary',
	),
);

$swp_vulns = array(
	array(
		'sev_label' => 'Critical 9.8',
		'sev_cls'   => 'bg-error-container text-error',
		'cve'       => 'CVE-2024-43210',
		'name'      => __( 'Remote Code Execution in OpenSSL v3.1.2', 'securewp-sentinel' ),
		'asset'     => 'prod-db-cluster-01.internal',
		'date'      => 'Oct 24, 2023 · 14:22',
		'status'    => 'vulnerable',
	),
	array(
		'sev_label' => 'High 7.5',
		'sev_cls'   => 'bg-orange-500/10 text-orange-500',
		'cve'       => 'CVE-2023-9982',
		'name'      => __( 'Cross-Site Scripting (XSS) in Login Module', 'securewp-sentinel' ),
		'asset'     => 'api.gateway-main.com',
		'date'      => 'Oct 23, 2023 · 09:12',
		'status'    => 'patched',
	),
	array(
		'sev_label' => 'Medium 5.1',
		'sev_cls'   => 'bg-surface-container-highest text-on-surface-variant',
		'cve'       => 'GHSA-x4p-9v',
		'name'      => __( 'Dependency Vulnerability in \'axios\' package', 'securewp-sentinel' ),
		'asset'     => 'web-frontend-v3.dev',
		'date'      => 'Oct 22, 2023 · 18:45',
		'status'    => 'ignored',
	),
	array(
		'sev_label' => 'Critical 9.1',
		'sev_cls'   => 'bg-error-container text-error',
		'cve'       => 'CVE-2024-8821',
		'name'      => __( 'SQL Injection in User Profile Controller', 'securewp-sentinel' ),
		'asset'     => 'auth.sentinel.io',
		'date'      => 'Oct 22, 2023 · 12:01',
		'status'    => 'vulnerable',
	),
);
?>

<!-- Page Header & Actions -->
<div class="space-y-8">
	<div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
		<div>
			<div class="flex items-center gap-2 mb-2">
				<span class="text-primary text-xs font-bold uppercase tracking-widest px-2 py-1 bg-primary/10 rounded"><?php esc_html_e( 'Pro Console', 'securewp-sentinel' ); ?></span>
			</div>
			<h2 class="text-4xl font-headline font-extrabold tracking-tight text-on-surface"><?php esc_html_e( 'Advanced Scan View', 'securewp-sentinel' ); ?></h2>
			<p class="text-on-surface-variant mt-2 max-w-2xl font-body"><?php esc_html_e( 'Real-time vulnerability intelligence across 148 federated nodes. Monitor, triage, and patch critical infrastructure vulnerabilities from a single pane of glass.', 'securewp-sentinel' ); ?></p>
		</div>
		<div class="flex gap-3">
			<button class="flex items-center gap-2 px-5 py-2.5 bg-surface-container-high hover:bg-surface-container-highest text-on-surface rounded-lg transition-colors font-medium">
				<span class="material-symbols-outlined text-sm">ios_share</span>
				<?php esc_html_e( 'Export CSV', 'securewp-sentinel' ); ?>
			</button>
			<button class="swp-scan-trigger flex items-center gap-2 px-5 py-2.5 bg-gradient-to-br from-primary to-primary-container text-on-primary rounded-lg font-bold shadow-lg shadow-primary/10">
				<span class="material-symbols-outlined text-sm">sync</span>
				<?php esc_html_e( 'Force Re-scan', 'securewp-sentinel' ); ?>
			</button>
		</div>
	</div>

	<!-- Bento Stats Grid -->
	<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
		<?php foreach ( $swp_stats as $swp_s ) : ?>
		<div class="bg-surface-container-low p-6 rounded-xl transition-all hover:bg-surface-container shadow-lg shadow-black/20">
			<p class="text-on-surface-variant text-xs font-bold uppercase tracking-wider mb-1"><?php echo esc_html( $swp_s['label'] ); ?></p>
			<div class="flex items-end gap-3">
				<span class="text-3xl font-headline font-black text-on-surface"><?php echo esc_html( $swp_s['value'] ); ?></span>
				<span class="<?php echo esc_attr( $swp_s['chg_cls'] ); ?> text-sm font-medium mb-1"><?php echo esc_html( $swp_s['change'] ); ?></span>
			</div>
		</div>
		<?php endforeach; ?>
	</div>

	<!-- Filter Bar -->
	<div class="bg-surface-container-low p-2 rounded-xl flex flex-wrap items-center gap-4">
		<div class="flex-1 min-w-[300px] relative">
			<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
			<input class="w-full bg-surface-container-highest border-none text-on-surface placeholder:text-on-surface-variant/50 pl-11 pr-4 py-2.5 rounded-lg focus:ring-1 focus:ring-primary transition-all" placeholder="<?php esc_attr_e( 'Search by vulnerability ID, name, or domain...', 'securewp-sentinel' ); ?>" type="text" />
		</div>
		<div class="h-8 w-px bg-outline-variant/30"></div>
		<div class="flex items-center gap-2">
			<span class="text-xs text-on-surface-variant font-bold uppercase"><?php esc_html_e( 'Severity:', 'securewp-sentinel' ); ?></span>
			<select class="bg-surface-container-highest border-none text-on-surface text-sm py-2 px-3 rounded-lg focus:ring-1 focus:ring-primary">
				<option><?php esc_html_e( 'All Severities', 'securewp-sentinel' ); ?></option>
				<option><?php esc_html_e( 'Critical (CVSS 9.0+)', 'securewp-sentinel' ); ?></option>
				<option><?php esc_html_e( 'High (7.0 - 8.9)', 'securewp-sentinel' ); ?></option>
				<option><?php esc_html_e( 'Medium (4.0 - 6.9)', 'securewp-sentinel' ); ?></option>
				<option><?php esc_html_e( 'Low (0.1 - 3.9)', 'securewp-sentinel' ); ?></option>
			</select>
		</div>
		<div class="flex items-center gap-2">
			<span class="text-xs text-on-surface-variant font-bold uppercase"><?php esc_html_e( 'Status:', 'securewp-sentinel' ); ?></span>
			<select class="bg-surface-container-highest border-none text-on-surface text-sm py-2 px-3 rounded-lg focus:ring-1 focus:ring-primary">
				<option><?php esc_html_e( 'Active Vulnerable', 'securewp-sentinel' ); ?></option>
				<option><?php esc_html_e( 'Patched/Fixed', 'securewp-sentinel' ); ?></option>
				<option><?php esc_html_e( 'Ignored/Whitelisted', 'securewp-sentinel' ); ?></option>
				<option><?php esc_html_e( 'Pending Verification', 'securewp-sentinel' ); ?></option>
			</select>
		</div>
		<div class="flex items-center gap-2">
			<span class="text-xs text-on-surface-variant font-bold uppercase"><?php esc_html_e( 'Range:', 'securewp-sentinel' ); ?></span>
			<button class="bg-surface-container-highest border-none text-on-surface text-sm py-2 px-3 rounded-lg flex items-center gap-2">
				<span class="material-symbols-outlined text-sm">calendar_today</span>
				<?php esc_html_e( 'Last 30 Days', 'securewp-sentinel' ); ?>
			</button>
		</div>
		<button class="p-2.5 text-on-surface-variant hover:bg-surface-container-highest rounded-lg transition-colors">
			<span class="material-symbols-outlined">filter_list</span>
		</button>
	</div>

	<!-- High Density Data Table -->
	<div class="bg-surface-container-low rounded-xl overflow-hidden shadow-2xl">
		<div class="overflow-x-auto">
			<table class="w-full text-left border-collapse">
				<thead>
					<tr class="bg-surface-container-high/50">
						<th class="px-6 py-4 text-[10px] font-black uppercase tracking-[0.1em] text-on-surface-variant">
							<div class="flex items-center gap-1"><?php esc_html_e( 'Severity', 'securewp-sentinel' ); ?> <span class="material-symbols-outlined text-[12px]">unfold_more</span></div>
						</th>
						<th class="px-6 py-4 text-[10px] font-black uppercase tracking-[0.1em] text-on-surface-variant">
							<div class="flex items-center gap-1"><?php esc_html_e( 'Vulnerability ID / Name', 'securewp-sentinel' ); ?> <span class="material-symbols-outlined text-[12px]">arrow_drop_down</span></div>
						</th>
						<th class="px-6 py-4 text-[10px] font-black uppercase tracking-[0.1em] text-on-surface-variant"><?php esc_html_e( 'Affected Asset', 'securewp-sentinel' ); ?></th>
						<th class="px-6 py-4 text-[10px] font-black uppercase tracking-[0.1em] text-on-surface-variant"><?php esc_html_e( 'Detection Date', 'securewp-sentinel' ); ?></th>
						<th class="px-6 py-4 text-[10px] font-black uppercase tracking-[0.1em] text-on-surface-variant"><?php esc_html_e( 'Status', 'securewp-sentinel' ); ?></th>
						<th class="px-6 py-4 text-[10px] font-black uppercase tracking-[0.1em] text-on-surface-variant text-right"><?php esc_html_e( 'Actions', 'securewp-sentinel' ); ?></th>
					</tr>
				</thead>
				<tbody class="">
					<?php foreach ( $swp_vulns as $swp_i => $swp_v ) :
						$swp_row_bg = ( $swp_i % 2 === 0 ) ? 'bg-surface' : 'bg-surface-container-lowest';
					?>
					<tr class="<?php echo esc_attr( $swp_row_bg ); ?> hover:bg-surface-container-high/50 transition-colors group">
						<td class="px-6 py-4 whitespace-nowrap">
							<span class="px-3 py-1 rounded <?php echo esc_attr( $swp_v['sev_cls'] ); ?> text-[10px] font-black uppercase"><?php echo esc_html( $swp_v['sev_label'] ); ?></span>
						</td>
						<td class="px-6 py-4">
							<div class="flex flex-col">
								<span class="text-on-surface font-semibold text-sm"><?php echo esc_html( $swp_v['cve'] ); ?></span>
								<span class="text-on-surface-variant text-xs truncate max-w-xs"><?php echo esc_html( $swp_v['name'] ); ?></span>
							</div>
						</td>
						<td class="px-6 py-4 text-sm text-on-surface-variant font-mono"><?php echo esc_html( $swp_v['asset'] ); ?></td>
						<td class="px-6 py-4 text-sm text-on-surface-variant"><?php echo esc_html( $swp_v['date'] ); ?></td>
						<td class="px-6 py-4">
							<?php if ( 'vulnerable' === $swp_v['status'] ) : ?>
							<div class="flex items-center gap-2">
								<span class="w-2 h-2 rounded-full bg-error animate-pulse"></span>
								<span class="text-xs font-medium text-error"><?php esc_html_e( 'Vulnerable', 'securewp-sentinel' ); ?></span>
							</div>
							<?php elseif ( 'patched' === $swp_v['status'] ) : ?>
							<div class="flex items-center gap-2 text-tertiary">
								<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">check_circle</span>
								<span class="text-xs font-medium"><?php esc_html_e( 'Patched', 'securewp-sentinel' ); ?></span>
							</div>
							<?php elseif ( 'ignored' === $swp_v['status'] ) : ?>
							<div class="flex items-center gap-2 text-outline">
								<span class="material-symbols-outlined text-sm">block</span>
								<span class="text-xs font-medium"><?php esc_html_e( 'Ignored', 'securewp-sentinel' ); ?></span>
							</div>
							<?php endif; ?>
						</td>
						<td class="px-6 py-4 text-right">
							<div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
								<button class="p-2 hover:bg-surface-container-highest rounded text-primary">
									<span class="material-symbols-outlined text-lg">visibility</span>
								</button>
								<?php if ( 'vulnerable' === $swp_v['status'] || 'ignored' === $swp_v['status'] ) : ?>
								<button class="p-2 hover:bg-surface-container-highest rounded text-tertiary">
									<span class="material-symbols-outlined text-lg">build</span>
								</button>
								<?php else : ?>
								<button class="p-2 hover:bg-surface-container-highest rounded text-on-surface-variant">
									<span class="material-symbols-outlined text-lg">history</span>
								</button>
								<?php endif; ?>
							</div>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<!-- Table Pagination -->
		<div class="px-6 py-4 bg-surface-container-high flex items-center justify-between">
			<span class="text-xs text-on-surface-variant"><?php esc_html_e( 'Showing 1 to 25 of 1,482 vulnerabilities', 'securewp-sentinel' ); ?></span>
			<div class="flex items-center gap-2">
				<button class="p-1.5 text-on-surface-variant hover:text-on-surface transition-colors"><span class="material-symbols-outlined text-sm">first_page</span></button>
				<button class="p-1.5 text-on-surface-variant hover:text-on-surface transition-colors"><span class="material-symbols-outlined text-sm">chevron_left</span></button>
				<div class="flex items-center gap-1">
					<button class="w-8 h-8 rounded bg-primary text-on-primary text-xs font-bold">1</button>
					<button class="w-8 h-8 rounded hover:bg-surface-container-highest text-on-surface-variant text-xs font-bold transition-colors">2</button>
					<button class="w-8 h-8 rounded hover:bg-surface-container-highest text-on-surface-variant text-xs font-bold transition-colors">3</button>
					<span class="text-on-surface-variant px-1">...</span>
					<button class="w-8 h-8 rounded hover:bg-surface-container-highest text-on-surface-variant text-xs font-bold transition-colors">60</button>
				</div>
				<button class="p-1.5 text-on-surface-variant hover:text-on-surface transition-colors"><span class="material-symbols-outlined text-sm">chevron_right</span></button>
				<button class="p-1.5 text-on-surface-variant hover:text-on-surface transition-colors"><span class="material-symbols-outlined text-sm">last_page</span></button>
			</div>
		</div>
	</div>
</div>
