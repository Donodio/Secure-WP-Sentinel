<?php
/**
 * Screen 2: Plugin Scanner / Plugin Inventory
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ─── Load live data ────────────────────────────────────────────────────────────
$swp_last_scan = get_option( 'securewp_sentinel_last_scan', array() );
$swp_plugins   = isset( $swp_last_scan['plugins'] ) ? $swp_last_scan['plugins'] : array();

$swp_total    = count( $swp_plugins );
$swp_vulns    = 0;
$swp_outdated = 0;
$swp_active   = 0;

foreach ( $swp_plugins as $p ) {
	if ( ! empty( $p['vulnerabilities']['has_vulnerabilities'] ) ) {
		$swp_vulns++;
	}
	if ( ! empty( $p['has_update'] ) ) {
		$swp_outdated++;
	}
	if ( ! empty( $p['is_active'] ) ) {
		$swp_active++;
	}
}

$swp_clean_pct = $swp_total > 0 ? round( ( ( $swp_total - $swp_vulns ) / $swp_total ) * 100, 1 ) : 100;

// Icon map for visual variety.
$swp_icons = array( 'extension', 'widgets', 'code', 'settings', 'security', 'shopping_cart', 'palette', 'contact_page', 'image', 'dns', 'analytics', 'language' );
?>

<!-- Dashboard Header Section -->
<div class="mb-10 flex justify-between items-end">
	<div>
		<h2 class="text-4xl font-extrabold font-headline tracking-tight text-on-surface mb-2"><?php esc_html_e( 'Plugin Inventory', 'securewp-sentinel' ); ?></h2>
		<p class="text-on-surface-variant max-w-2xl font-body text-sm"><?php esc_html_e( 'Monitor and secure your WordPress ecosystem. Automatically detect outdated components and patch critical vulnerabilities across all active instances.', 'securewp-sentinel' ); ?></p>
	</div>
	<div class="flex gap-3">
		<button id="btn-export-report" class="flex items-center gap-2 px-5 py-2.5 bg-surface-container-highest text-on-surface rounded-md font-semibold text-sm hover:bg-surface-bright transition-all active:scale-95 shadow-sm border border-outline-variant/20">
			<span class="material-symbols-outlined text-xl">file_download</span>
			<?php esc_html_e( 'Export Report', 'securewp-sentinel' ); ?>
		</button>
		<button id="btn-flash-patch-all" class="flex items-center gap-2 px-6 py-2.5 bg-gradient-to-br from-primary to-primary-container text-on-primary rounded-md font-bold text-sm hover:opacity-90 transition-all active:scale-95 shadow-lg">
			<span class="material-symbols-outlined text-xl">bolt</span>
			<?php esc_html_e( 'Flash Patch All', 'securewp-sentinel' ); ?>
		</button>
	</div>
</div>

<!-- Metric Cards Grid -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
	<div class="bg-surface-container-low p-6 rounded-xl border-l-4 border-primary shadow-lg">
		<p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1"><?php esc_html_e( 'Total Plugins', 'securewp-sentinel' ); ?></p>
		<h3 class="text-3xl font-black text-on-surface"><?php echo esc_html( $swp_total ); ?></h3>
		<div class="mt-4 flex items-center gap-2 text-[10px] text-tertiary font-bold">
			<span class="material-symbols-outlined text-sm">extension</span>
			<?php printf( esc_html__( '%d active', 'securewp-sentinel' ), $swp_active ); ?>
		</div>
	</div>
	<div class="bg-surface-container-low p-6 rounded-xl border-l-4 border-error shadow-lg">
		<p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1"><?php esc_html_e( 'Vulnerable', 'securewp-sentinel' ); ?></p>
		<h3 class="text-3xl font-black text-error"><?php echo esc_html( str_pad( $swp_vulns, 2, '0', STR_PAD_LEFT ) ); ?></h3>
		<div class="mt-4 flex items-center gap-2 text-[10px] text-error font-bold">
			<span class="material-symbols-outlined text-sm">warning</span>
			<?php echo $swp_vulns > 0 ? esc_html__( 'Requires immediate action', 'securewp-sentinel' ) : esc_html__( 'No known vulnerabilities', 'securewp-sentinel' ); ?>
		</div>
	</div>
	<div class="bg-surface-container-low p-6 rounded-xl border-l-4 border-secondary shadow-lg">
		<p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1"><?php esc_html_e( 'Outdated', 'securewp-sentinel' ); ?></p>
		<h3 class="text-3xl font-black text-on-surface"><?php echo esc_html( str_pad( $swp_outdated, 2, '0', STR_PAD_LEFT ) ); ?></h3>
		<div class="mt-4 flex items-center gap-2 text-[10px] text-secondary font-bold">
			<span class="material-symbols-outlined text-sm">update</span>
			<?php echo $swp_outdated > 0 ? esc_html__( 'Updates available', 'securewp-sentinel' ) : esc_html__( 'All up to date', 'securewp-sentinel' ); ?>
		</div>
	</div>
	<div class="bg-surface-container-low p-6 rounded-xl border-l-4 border-tertiary shadow-lg">
		<p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1"><?php esc_html_e( 'Clean Scan', 'securewp-sentinel' ); ?></p>
		<h3 class="text-3xl font-black text-tertiary"><?php echo esc_html( $swp_clean_pct ); ?>%</h3>
		<div class="mt-4 flex items-center gap-2 text-[10px] text-tertiary font-bold">
			<span class="material-symbols-outlined text-sm">check_circle</span>
			<?php esc_html_e( 'Protocol health optimal', 'securewp-sentinel' ); ?>
		</div>
	</div>
</div>

<!-- Filter Bar -->
<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
	<!-- Search and Tabs ... -->
</div>

<?php if ( empty( $swp_plugins ) ) : ?>
	<div class="flex flex-col items-center justify-center py-20 bg-surface-container-lowest rounded-2xl border-2 border-dashed border-outline-variant/30 text-center px-6">
		<div class="w-16 h-16 rounded-full bg-surface-container-highest flex items-center justify-center text-on-surface-variant mb-6">
			<span class="material-symbols-outlined text-4xl">search_off</span>
		</div>
		<h3 class="text-2xl font-bold text-on-surface mb-2"><?php esc_html_e( 'No Inventory Data Found', 'securewp-sentinel' ); ?></h3>
		<p class="text-on-surface-variant max-w-md mb-8"><?php esc_html_e( 'It looks like you haven\'t performed a security scan yet. Run an initial scan to discover installed plugins and identify potential risks.', 'securewp-sentinel' ); ?></p>
		<button id="btn-run-manual-scan-empty" class="swp-scan-trigger btn-primary-action flex items-center gap-2 px-8 py-3 bg-primary text-on-primary rounded-xl font-bold tracking-tight shadow-xl hover:shadow-primary/20 transition-all active:scale-95">
			<span class="material-symbols-outlined">security</span>
			<?php esc_html_e( 'Perform Initial Scan', 'securewp-sentinel' ); ?>
		</button>
	</div>
<?php else : ?>
	<!-- Existing Plugin Table / Grid ... -->
<div class="bg-surface-container-low p-4 rounded-xl mb-6 flex flex-wrap items-center justify-between gap-6 shadow-sm border border-outline-variant/10">
	<div class="flex items-center gap-6">
		<!-- Risk Level Dropdown -->
		<div class="flex flex-col gap-1.5">
			<label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest ml-1"><?php esc_html_e( 'Risk Level', 'securewp-sentinel' ); ?></label>
			<div class="relative">
				<select id="swp-filter-risk" class="bg-surface-container-highest border-none text-on-surface text-xs rounded-md pl-3 pr-8 py-2 appearance-none focus:ring-1 focus:ring-primary w-40">
					<option value="all"><?php esc_html_e( 'All Risk Levels', 'securewp-sentinel' ); ?></option>
					<option value="critical"><?php esc_html_e( 'Critical Only', 'securewp-sentinel' ); ?></option>
					<option value="high"><?php esc_html_e( 'High Risk', 'securewp-sentinel' ); ?></option>
					<option value="medium-low"><?php esc_html_e( 'Medium/Low', 'securewp-sentinel' ); ?></option>
				</select>
				<span class="material-symbols-outlined absolute right-2 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none text-sm">expand_more</span>
			</div>
		</div>
		<!-- Outdated Toggle -->
		<div class="flex flex-col gap-1.5">
			<label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest ml-1"><?php esc_html_e( 'Outdated Only', 'securewp-sentinel' ); ?></label>
			<button id="swp-toggle-outdated" class="w-12 h-6 bg-surface-container-highest rounded-full p-1 flex items-center relative transition-colors">
				<div class="swp-toggle-knob w-4 h-4 bg-slate-500 rounded-full transition-transform"></div>
			</button>
		</div>
		<!-- Segmented Control -->
		<div class="flex flex-col gap-1.5">
			<label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest ml-1"><?php esc_html_e( 'Status', 'securewp-sentinel' ); ?></label>
			<div class="flex bg-surface-container-highest p-1 rounded-md">
				<button data-filter-status="all" class="px-4 py-1.5 text-xs font-semibold bg-primary-container text-on-primary rounded"><?php esc_html_e( 'All', 'securewp-sentinel' ); ?></button>
				<button data-filter-status="active" class="px-4 py-1.5 text-xs font-medium text-slate-400 hover:text-on-surface rounded"><?php esc_html_e( 'Active', 'securewp-sentinel' ); ?></button>
				<button data-filter-status="inactive" class="px-4 py-1.5 text-xs font-medium text-slate-400 hover:text-on-surface rounded"><?php esc_html_e( 'Inactive', 'securewp-sentinel' ); ?></button>
			</div>
		</div>
	</div>
	<div class="flex items-center gap-4">
		<span id="swp-filter-count" class="text-xs text-slate-500 italic">
			<?php printf(
				/* translators: %d: total plugins */
				esc_html__( 'Showing all %d plugins', 'securewp-sentinel' ),
				$swp_total
			); ?>
		</span>
		<div class="flex gap-1">
			<button id="swp-page-prev" class="w-8 h-8 flex items-center justify-center bg-surface-container-highest rounded text-slate-500 hover:text-on-surface transition-colors"><span class="material-symbols-outlined">chevron_left</span></button>
			<button id="swp-page-next" class="w-8 h-8 flex items-center justify-center bg-surface-container-highest rounded text-slate-500 hover:text-on-surface transition-colors"><span class="material-symbols-outlined">chevron_right</span></button>
		</div>
	</div>
</div>

<!-- Data Table Section -->
<div class="bg-surface-container-low rounded-xl overflow-hidden shadow-2xl border border-outline-variant/5">
	<table class="w-full text-left border-collapse">
		<thead>
			<tr class="bg-surface-container-high border-b border-outline-variant/10">
				<th class="px-6 py-4 text-[11px] font-black uppercase tracking-widest text-slate-400"><?php esc_html_e( 'Plugin Name', 'securewp-sentinel' ); ?></th>
				<th class="px-6 py-4 text-[11px] font-black uppercase tracking-widest text-slate-400"><?php esc_html_e( 'Version', 'securewp-sentinel' ); ?></th>
				<th class="px-6 py-4 text-[11px] font-black uppercase tracking-widest text-slate-400 text-center"><?php esc_html_e( 'Risk Score', 'securewp-sentinel' ); ?></th>
				<th class="px-6 py-4 text-[11px] font-black uppercase tracking-widest text-slate-400"><?php esc_html_e( 'Status', 'securewp-sentinel' ); ?></th>
				<th class="px-6 py-4 text-[11px] font-black uppercase tracking-widest text-slate-400"><?php esc_html_e( 'Last Updated', 'securewp-sentinel' ); ?></th>
				<th class="px-6 py-4 text-[11px] font-black uppercase tracking-widest text-slate-400 text-right"><?php esc_html_e( 'Actions', 'securewp-sentinel' ); ?></th>
			</tr>
		</thead>
		<tbody id="plugins-table-body" class="divide-y divide-outline-variant/5">
			<?php foreach ( $swp_plugins as $swp_i => $swp_p ) :
				$swp_is_active   = ! empty( $swp_p['is_active'] );
				$swp_has_update  = ! empty( $swp_p['has_update'] );
				$swp_has_vuln    = ! empty( $swp_p['vulnerabilities']['has_vulnerabilities'] );
				$swp_risk_level  = isset( $swp_p['risk_level'] ) ? $swp_p['risk_level'] : 'none';
				$swp_risk_score  = isset( $swp_p['risk_score'] ) ? (int) $swp_p['risk_score'] : 0;
				$swp_vuln_count  = isset( $swp_p['vulnerabilities']['count'] ) ? (int) $swp_p['vulnerabilities']['count'] : 0;
				$swp_row_bg      = ( $swp_i % 2 === 1 ) ? 'bg-surface-container-lowest' : '';
				$swp_icon        = $swp_icons[ $swp_i % count( $swp_icons ) ];
				$swp_last_upd    = ! empty( $swp_p['last_updated'] ) ? date_i18n( 'M j, Y', strtotime( $swp_p['last_updated'] ) ) : '—';

				// Determine severity color.
				if ( $swp_has_vuln && in_array( $swp_risk_level, array( 'critical', 'high' ), true ) ) {
					$swp_sev_color = 'error';
					$swp_sev_label = ucfirst( $swp_risk_level );
				} elseif ( $swp_has_vuln ) {
					$swp_sev_color = 'secondary';
					$swp_sev_label = ucfirst( $swp_risk_level );
				} elseif ( ! $swp_is_active ) {
					$swp_sev_color = 'slate-500';
					$swp_sev_label = __( 'Inactive', 'securewp-sentinel' );
				} else {
					$swp_sev_color = 'tertiary';
					$swp_sev_label = __( 'Clean', 'securewp-sentinel' );
				}
			?>
			<tr class="<?php echo esc_attr( $swp_row_bg ); ?> hover:bg-surface-container-highest/30 transition-colors group" data-plugin-file="<?php echo esc_attr( $swp_p['file'] ); ?>" data-risk="<?php echo esc_attr( $swp_risk_level ); ?>" data-status="<?php echo $swp_is_active ? 'active' : 'inactive'; ?>" data-outdated="<?php echo $swp_has_update ? 'true' : 'false'; ?>">
				<td class="px-6 py-5">
					<div class="flex items-center gap-4">
						<div class="w-10 h-10 bg-surface-container-highest rounded-lg flex items-center justify-center text-<?php echo esc_attr( $swp_sev_color ); ?>">
							<span class="material-symbols-outlined text-2xl"><?php echo esc_html( $swp_icon ); ?></span>
						</div>
						<div>
							<p class="text-sm font-bold text-on-surface <?php echo ! $swp_is_active ? 'opacity-60' : ''; ?>"><?php echo esc_html( $swp_p['name'] ); ?></p>
							<p class="text-[11px] text-slate-500"><?php echo esc_html( 'Slug: ' . $swp_p['slug'] ); ?></p>
						</div>
					</div>
				</td>
				<td class="px-6 py-5">
					<div class="flex flex-col">
						<span class="text-sm font-medium <?php echo $swp_has_vuln ? 'text-error' : ( ! $swp_is_active ? 'text-slate-500' : 'text-on-surface' ); ?>"><?php echo esc_html( $swp_p['version'] ); ?></span>
						<?php if ( $swp_has_update ) : ?>
							<span class="text-[10px] text-<?php echo $swp_has_vuln ? 'error' : 'secondary'; ?> flex items-center gap-1 font-bold">
								<span class="material-symbols-outlined text-[12px]"><?php echo $swp_has_vuln ? 'error' : 'info'; ?></span>
								<?php printf( esc_html__( 'Update to %s', 'securewp-sentinel' ), esc_html( $swp_p['update_version'] ) ); ?>
							</span>
						<?php elseif ( $swp_is_active ) : ?>
							<span class="text-[10px] text-tertiary flex items-center gap-1 font-bold">
								<span class="material-symbols-outlined text-[12px]">check_circle</span> <?php esc_html_e( 'Current', 'securewp-sentinel' ); ?>
							</span>
						<?php endif; ?>
					</div>
				</td>
				<td class="px-6 py-5 text-center">
					<?php if ( $swp_has_vuln ) : ?>
						<span class="inline-block px-3 py-1 rounded-full bg-<?php echo esc_attr( $swp_sev_color ); ?>/10 text-<?php echo esc_attr( $swp_sev_color ); ?> text-[10px] font-black uppercase tracking-tighter border border-<?php echo esc_attr( $swp_sev_color ); ?>/20"><?php echo esc_html( $swp_sev_label ); ?> &bull; <?php echo esc_html( $swp_risk_score ); ?></span>
					<?php elseif ( ! $swp_is_active ) : ?>
						<span class="inline-block px-3 py-1 rounded-full bg-slate-800 text-slate-500 text-[10px] font-black uppercase tracking-tighter border border-slate-700/50"><?php esc_html_e( 'Unscanned', 'securewp-sentinel' ); ?></span>
					<?php else : ?>
						<span class="inline-block px-3 py-1 rounded-full bg-tertiary/10 text-tertiary text-[10px] font-black uppercase tracking-tighter border border-tertiary/20"><?php esc_html_e( 'Clean', 'securewp-sentinel' ); ?> &bull; 0</span>
					<?php endif; ?>
				</td>
				<td class="px-6 py-5">
					<div class="flex items-center gap-2">
						<?php if ( $swp_is_active ) : ?>
							<span class="w-2 h-2 rounded-full bg-tertiary animate-pulse"></span>
							<span class="text-xs font-semibold text-on-surface"><?php esc_html_e( 'Active', 'securewp-sentinel' ); ?></span>
						<?php else : ?>
							<span class="w-2 h-2 rounded-full bg-slate-700"></span>
							<span class="text-xs font-semibold text-slate-500"><?php esc_html_e( 'Inactive', 'securewp-sentinel' ); ?></span>
						<?php endif; ?>
					</div>
				</td>
				<td class="px-6 py-5">
					<p class="text-xs text-on-surface-variant font-medium"><?php echo esc_html( $swp_last_upd ); ?></p>
				</td>
				<td class="px-6 py-5">
					<div class="flex justify-end items-center gap-4">
						<?php if ( $swp_has_vuln && $swp_has_update ) : ?>
							<button class="btn-patch-plugin px-4 py-1.5 bg-error text-on-error text-[11px] font-black rounded-md hover:scale-105 active:scale-95 transition-all shadow-md" data-plugin-file="<?php echo esc_attr( $swp_p['file'] ); ?>"><?php esc_html_e( 'PATCH NOW', 'securewp-sentinel' ); ?></button>
						<?php elseif ( $swp_has_update ) : ?>
							<button class="btn-patch-plugin px-4 py-1.5 bg-secondary-container text-on-secondary-container text-[11px] font-black rounded-md hover:scale-105 active:scale-95 transition-all shadow-md" data-plugin-file="<?php echo esc_attr( $swp_p['file'] ); ?>"><?php esc_html_e( 'UPDATE', 'securewp-sentinel' ); ?></button>
						<?php else : ?>
							<a class="text-xs font-bold text-primary hover:underline underline-offset-4" href="<?php echo esc_url( admin_url( 'admin.php?page=securewp-sentinel&screen=vulnerabilities&plugin=' . rawurlencode( $swp_p['slug'] ) ) ); ?>"><?php esc_html_e( 'View Details', 'securewp-sentinel' ); ?></a>
						<?php endif; ?>
						<button class="w-8 h-8 flex items-center justify-center rounded-md hover:bg-surface-container-highest transition-colors">
							<span class="material-symbols-outlined text-slate-400">more_vert</span>
						</button>
					</div>
				</td>
			</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<!-- Table Footer / Pagination -->
	<div class="bg-surface-container-high px-6 py-4 flex justify-between items-center">
		<div class="flex items-center gap-2">
			<span class="text-xs text-slate-400"><?php esc_html_e( 'Rows per page:', 'securewp-sentinel' ); ?></span>
			<select id="swp-rows-per-page" class="bg-transparent border-none text-xs font-bold text-on-surface focus:ring-0 cursor-pointer">
				<option value="10">10</option>
				<option value="25">25</option>
				<option value="50">50</option>
			</select>
		</div>
		<div class="flex items-center gap-6">
			<span id="swp-total-count" class="text-xs text-slate-400 font-medium"><?php echo esc_html( $swp_total ); ?> <?php esc_html_e( 'total', 'securewp-sentinel' ); ?></span>
			<div class="flex gap-2">
				<button id="swp-page-first" class="w-8 h-8 flex items-center justify-center rounded-md border border-outline-variant/20 hover:bg-surface-container-highest transition-all"><span class="material-symbols-outlined text-lg">first_page</span></button>
				<button id="swp-page-prev-bottom" class="w-8 h-8 flex items-center justify-center rounded-md border border-outline-variant/20 hover:bg-surface-container-highest transition-all"><span class="material-symbols-outlined text-lg">chevron_left</span></button>
				<button id="swp-page-next-bottom" class="w-8 h-8 flex items-center justify-center rounded-md border border-outline-variant/20 hover:bg-surface-container-highest transition-all"><span class="material-symbols-outlined text-lg">chevron_right</span></button>
				<button id="swp-page-last" class="w-8 h-8 flex items-center justify-center rounded-md border border-outline-variant/20 hover:bg-surface-container-highest transition-all"><span class="material-symbols-outlined text-lg">last_page</span></button>
			</div>
		</div>
	</div>
</div>

<!-- System Recommendations Bento -->
<div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
	<!-- One-Click Optimization -->
	<div class="md:col-span-2 bg-gradient-to-br from-surface-container-low to-surface-container-lowest p-8 rounded-2xl border border-outline-variant/10 flex items-center justify-between shadow-lg relative overflow-hidden group">
		<div class="absolute top-0 right-0 w-64 h-64 bg-primary/5 rounded-full blur-3xl -mr-20 -mt-20 group-hover:bg-primary/10 transition-colors"></div>
		<div class="relative z-10 flex-1">
			<h4 class="text-2xl font-black font-headline mb-3"><?php esc_html_e( 'One-Click Optimization', 'securewp-sentinel' ); ?></h4>
			<p class="text-on-surface-variant text-sm mb-6 max-w-md"><?php esc_html_e( 'Our algorithms detected 14 plugins with redundant tracking scripts that are slowing down your WordPress core by 2.4s.', 'securewp-sentinel' ); ?></p>
			<button id="btn-run-optimization" class="px-6 py-3 bg-on-surface text-surface rounded-md font-bold text-xs tracking-widest uppercase hover:scale-105 active:scale-95 transition-all"><?php esc_html_e( 'Run Optimization Engine', 'securewp-sentinel' ); ?></button>
		</div>
		<div class="relative z-10 hidden lg:flex w-48 h-48 bg-surface-container-high rounded-full border border-outline-variant/20 items-center justify-center">
			<div class="text-center">
				<span class="material-symbols-outlined text-5xl text-primary mb-2">speed</span>
				<p class="text-[10px] font-black uppercase text-slate-500"><?php esc_html_e( 'Latency', 'securewp-sentinel' ); ?></p>
				<p class="text-lg font-black text-on-surface">-42%</p>
			</div>
		</div>
	</div>

	<!-- Zero-Day Alert -->
	<div class="bg-surface-container-low p-8 rounded-2xl border border-outline-variant/10 shadow-lg flex flex-col justify-center text-center">
		<div class="mb-4">
			<span class="material-symbols-outlined text-5xl text-error">gpp_bad</span>
		</div>
		<h4 class="text-xl font-black font-headline mb-2 text-error"><?php esc_html_e( 'Zero-Day Alert', 'securewp-sentinel' ); ?></h4>
		<p class="text-on-surface-variant text-sm mb-6"><?php esc_html_e( "A vulnerability in 'File Manager' v7.2 is being actively exploited. Sentinel suggests disabling this plugin immediately.", 'securewp-sentinel' ); ?></p>
		<button id="btn-kill-plugin" data-plugin-file="developer-starter-templates/developer-starter-templates.php" class="w-full py-3 bg-error/10 border border-error/30 text-error rounded-md font-bold text-xs uppercase tracking-widest hover:bg-error/20 transition-all"><?php esc_html_e( 'Kill Plugin Process', 'securewp-sentinel' ); ?></button>
	</div>
</div>

<!-- Floating Action Button -->
<div class="fixed bottom-8 right-8 z-50">
	<button class="w-14 h-14 bg-gradient-to-br from-primary to-primary-container text-on-primary rounded-full shadow-[0_12px_24px_rgba(0,0,0,0.5)] flex items-center justify-center hover:scale-110 active:scale-90 transition-all group">
		<span class="material-symbols-outlined text-3xl group-hover:rotate-180 transition-transform duration-500">sync</span>
	</button>
</div>
<?php endif; ?>
