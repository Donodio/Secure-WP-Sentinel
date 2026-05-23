<?php
/**
 * Screen: Auto-Patch Center
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ─── Load live data ──────────────────────────────────────────────────────────
$swp_settings  = get_option( 'securewp_sentinel_settings', array() );
$swp_last_scan = get_option( 'securewp_sentinel_last_scan', array() );
$swp_auto_on          = ! empty( $swp_settings['auto_patch_enabled'] );
$swp_backup_on        = ! empty( $swp_settings['backup_before_patch'] );
$swp_scan_on          = ! empty( $swp_settings['post_patch_scan'] );
$swp_plugins          = isset( $swp_last_scan['plugins'] ) ? $swp_last_scan['plugins'] : array();

// Build the patch queue: plugins with pending updates.
$swp_patch_queue = array();
foreach ( $swp_plugins as $p ) {
	if ( ! empty( $p['has_update'] ) ) {
		$swp_patch_queue[] = $p;
	}
}
$swp_queue_count = count( $swp_patch_queue );
?>

<!-- ── Header Editorial Hero ─────────────────────────────────────────────── -->
<section class="flex flex-col md:flex-row justify-between items-end gap-6 pb-8" style="border-bottom:1px solid rgba(69,70,77,0.1);">
	<div style="max-width:42rem;">
		<h2 class="font-headline font-extrabold text-on-surface tracking-tight mb-4" style="font-size:3rem;line-height:1.1;"><?php esc_html_e( 'Auto-Patch Center', 'securewp-sentinel' ); ?></h2>
		<p class="text-lg text-on-surface-variant font-light leading-relaxed">
			<?php esc_html_e( 'Autonomous vulnerability remediation. The Sentinel Protocol monitors plugin and core weaknesses in real-time, deploying verified patches before exploitation can occur.', 'securewp-sentinel' ); ?>
		</p>
	</div>

	<!-- Global Toggle -->
	<div class="bg-surface-container-low p-6 rounded-xl shadow-xl flex items-center gap-6" style="border:1px solid rgba(69,70,77,0.2);min-width:320px;flex-shrink:0;">
		<div class="flex flex-col">
			<span class="text-xs font-bold uppercase tracking-widest text-primary mb-1"><?php esc_html_e( 'System Status', 'securewp-sentinel' ); ?></span>
			<span class="text-xl font-headline font-bold text-on-surface"><?php esc_html_e( 'Auto-Patch Enable', 'securewp-sentinel' ); ?></span>
		</div>
		<label class="relative inline-flex items-center cursor-pointer" style="flex-shrink:0;">
			<input id="swp-auto-patch-toggle" type="checkbox" class="sr-only peer" <?php checked( $swp_auto_on ); ?> />
			<div class="w-14 h-7 rounded-full relative transition-all duration-300 peer-checked:bg-tertiary peer-checked:shadow-[0_0_12px_rgba(78,222,163,0.4)] bg-surface-container-highest" style="border:1px solid rgba(69,70,77,0.3);">
				<div class="absolute top-0.5 left-[2px] bg-slate-400 rounded-full h-6 w-6 transition-all duration-300 peer-checked:bg-white peer-checked:translate-x-7" style="box-shadow:0 2px 4px rgba(0,0,0,0.2);"></div>
			</div>
		</label>
	</div>
</section>

<!-- ── Bento Grid ─────────────────────────────────────────────────────────── -->
<div class="grid grid-cols-12 gap-6">

	<!-- ── Deployment Rules Panel ───────────────────────────────────────── -->
	<div class="col-span-12 lg:col-span-4 flex flex-col gap-6">
		<div class="bg-surface-container-low p-8 rounded-xl flex flex-col h-full">

			<div class="flex items-center gap-3 mb-8">
				<span class="material-symbols-outlined text-tertiary">rule_settings</span>
				<h3 class="text-lg font-headline font-bold text-on-surface"><?php esc_html_e( 'Deployment Rules', 'securewp-sentinel' ); ?></h3>
			</div>

			<div class="space-y-6">

				<label class="flex items-start gap-4 group cursor-pointer">
					<div style="margin-top:2px;">
						<input id="swp-critical-only" type="checkbox" class="w-5 h-5 rounded bg-surface-container-highest text-primary focus:ring-primary/20" style="border-color:#45464d;" />
					</div>
					<div class="flex flex-col">
						<span class="text-on-surface font-semibold group-hover:text-primary transition-colors"><?php esc_html_e( 'Critical Only', 'securewp-sentinel' ); ?></span>
						<span class="text-sm text-on-surface-variant"><?php esc_html_e( 'Only patch CVEs with a score of 9.0 or higher instantly.', 'securewp-sentinel' ); ?></span>
					</div>
				</label>

				<label class="flex items-start gap-4 group cursor-pointer">
					<div style="margin-top:2px;">
						<input id="swp-all-vulns" type="checkbox" class="w-5 h-5 rounded bg-surface-container-highest text-primary focus:ring-primary/20" style="border-color:#45464d;" />
					</div>
					<div class="flex flex-col">
						<span class="text-on-surface font-semibold group-hover:text-primary transition-colors"><?php esc_html_e( 'All Vulnerabilities', 'securewp-sentinel' ); ?></span>
						<span class="text-sm text-on-surface-variant"><?php esc_html_e( 'Automate patches for all known security flaws regardless of severity.', 'securewp-sentinel' ); ?></span>
					</div>
				</label>

				<div class="pt-6" style="border-top:1px solid rgba(69,70,77,0.1);">
					<h4 class="text-xs font-bold uppercase tracking-widest mb-4" style="color:#64748b;"><?php esc_html_e( 'Integrity Checks', 'securewp-sentinel' ); ?></h4>

				<div class="flex items-center justify-between p-4 bg-surface-container-highest rounded-lg mb-3 cursor-pointer" id="swp-toggle-backup">
						<div class="flex items-center gap-3">
							<span class="material-symbols-outlined text-on-surface-variant" style="font-size:18px;">history</span>
							<span class="text-sm font-medium text-on-surface"><?php esc_html_e( 'Backup Before Patch', 'securewp-sentinel' ); ?></span>
						</div>
						<label class="relative inline-flex items-center cursor-pointer" style="flex-shrink:0;">
							<input id="swp-backup-enabled" type="checkbox" class="sr-only peer" <?php checked( $swp_backup_on ); ?> />
							<div class="w-10 h-5 bg-slate-600 rounded-full peer peer-checked:bg-tertiary relative after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-5"></div>
						</label>
					</div>

					<div class="flex items-center justify-between p-4 bg-surface-container-highest rounded-lg cursor-pointer" id="swp-toggle-scan">
						<div class="flex items-center gap-3">
							<span class="material-symbols-outlined text-on-surface-variant" style="font-size:18px;">verified_user</span>
							<span class="text-sm font-medium text-on-surface"><?php esc_html_e( 'Post-Patch Scan', 'securewp-sentinel' ); ?></span>
						</div>
						<label class="relative inline-flex items-center cursor-pointer" style="flex-shrink:0;">
							<input id="swp-scan-enabled" type="checkbox" class="sr-only peer" <?php checked( $swp_scan_on ); ?> />
							<div class="w-10 h-5 bg-slate-600 rounded-full peer peer-checked:bg-tertiary relative after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-5"></div>
						</label>
					</div>
				</div>

			</div>

			<!-- Decorative Protocol Active Block -->
			<div class="mt-auto pt-8">
				<div class="relative rounded-xl overflow-hidden" style="height:12rem;">
					<div class="absolute inset-0 flex flex-col" style="background:linear-gradient(135deg,#0c1829 0%,#131b2e 50%,#0b1326 100%);">
						<!-- Decorative grid lines -->
						<div class="absolute inset-0" style="background-image:linear-gradient(rgba(188,199,222,0.04) 1px,transparent 1px),linear-gradient(90deg,rgba(188,199,222,0.04) 1px,transparent 1px);background-size:24px 24px;"></div>
						<!-- Animated status indicators -->
						<div class="absolute top-4 right-4 flex flex-col gap-2 items-end">
							<div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-tertiary/10 border border-tertiary/20">
								<div class="w-2 h-2 rounded-full bg-tertiary animate-pulse"></div>
								<span class="text-[10px] font-bold text-tertiary uppercase tracking-wider">Shield Active</span>
							</div>
							<div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-primary/10 border border-primary/20">
								<span class="material-symbols-outlined text-primary" style="font-size:14px;">sync</span>
								<span class="text-[10px] font-bold text-primary uppercase tracking-wider">Real-time</span>
							</div>
						</div>
						<!-- Status icons row -->
						<div class="absolute bottom-16 left-4 right-4 flex justify-between">
							<div class="flex flex-col items-center gap-1">
								<div class="w-10 h-10 rounded-lg bg-surface-container-highest/50 flex items-center justify-center border border-outline-variant/10">
									<span class="material-symbols-outlined text-tertiary" style="font-size:20px;">shield</span>
								</div>
								<span class="text-[9px] text-on-surface-variant uppercase">Protected</span>
							</div>
							<div class="flex flex-col items-center gap-1">
								<div class="w-10 h-10 rounded-lg bg-surface-container-highest/50 flex items-center justify-center border border-outline-variant/10">
									<span class="material-symbols-outlined text-secondary" style="font-size:20px;">update</span>
								</div>
								<span class="text-[9px] text-on-surface-variant uppercase">Auto-Update</span>
							</div>
							<div class="flex flex-col items-center gap-1">
								<div class="w-10 h-10 rounded-lg bg-surface-container-highest/50 flex items-center justify-center border border-outline-variant/10">
									<span class="material-symbols-outlined text-primary" style="font-size:20px;">monitoring</span>
								</div>
								<span class="text-[9px] text-on-surface-variant uppercase">Monitoring</span>
							</div>
						</div>
					</div>
					<div class="absolute inset-0" style="background:linear-gradient(to top,#131b2e 0%,transparent 60%);"></div>
					<div class="absolute bottom-4 left-4">
						<p class="text-[10px] font-bold uppercase tracking-[0.2em] text-primary"><?php esc_html_e( 'Protocol Active', 'securewp-sentinel' ); ?></p>
						<p class="text-xs text-on-surface-variant"><?php esc_html_e( 'Last Rule Sync: 2m ago', 'securewp-sentinel' ); ?></p>
					</div>
				</div>
			</div>

		</div>
	</div>

	<!-- ── Patch Queue ───────────────────────────────────────────────────── -->
	<div class="col-span-12 lg:col-span-8">
		<div class="bg-surface-container-low rounded-xl overflow-hidden flex flex-col shadow-2xl">

			<div class="p-8 flex justify-between items-center" style="border-bottom:1px solid rgba(69,70,77,0.1);">
				<div>
					<h3 class="text-lg font-headline font-bold text-on-surface"><?php esc_html_e( 'Patch Queue', 'securewp-sentinel' ); ?></h3>
					<p class="text-sm text-on-surface-variant mt-1"><?php esc_html_e( 'Real-time status of current and past operations', 'securewp-sentinel' ); ?></p>
				</div>
				<div class="flex gap-2">
				<button id="btn-export-log" class="px-4 py-2 bg-surface-container-highest text-on-surface text-xs font-bold rounded-md hover:bg-surface-bright transition-all"><?php esc_html_e( 'Export Log', 'securewp-sentinel' ); ?></button>
					<button id="btn-clear-finished" class="px-4 py-2 bg-primary text-on-primary text-xs font-bold rounded-md hover:opacity-90 transition-all"><?php esc_html_e( 'Clear Finished', 'securewp-sentinel' ); ?></button>
				</div>
			</div>

			<div class="overflow-x-auto">
				<table class="w-full" style="border-collapse:collapse;">
					<thead>
						<tr class="bg-surface-container-high">
							<th class="px-8 py-4 text-left text-[10px] font-bold uppercase tracking-widest text-on-surface-variant"><?php esc_html_e( 'Asset / Plugin', 'securewp-sentinel' ); ?></th>
							<th class="px-6 py-4 text-left text-[10px] font-bold uppercase tracking-widest text-on-surface-variant"><?php esc_html_e( 'CVE ID', 'securewp-sentinel' ); ?></th>
							<th class="px-6 py-4 text-left text-[10px] font-bold uppercase tracking-widest text-on-surface-variant"><?php esc_html_e( 'Status', 'securewp-sentinel' ); ?></th>
							<th class="px-6 py-4 text-left text-[10px] font-bold uppercase tracking-widest text-on-surface-variant"><?php esc_html_e( 'Deployment Date', 'securewp-sentinel' ); ?></th>
							<th class="px-8 py-4 text-right text-[10px] font-bold uppercase tracking-widest text-on-surface-variant"><?php esc_html_e( 'Action', 'securewp-sentinel' ); ?></th>
						</tr>
					</thead>
					<tbody id="patch-queue-body">
						<?php if ( empty( $swp_patch_queue ) ) : ?>
							<tr style="background:#0b1326;">
								<td colspan="5" class="px-8 py-12 text-center">
									<span class="material-symbols-outlined text-4xl text-tertiary mb-2">verified_user</span>
									<p class="text-sm text-on-surface font-semibold"><?php esc_html_e( 'No pending patches', 'securewp-sentinel' ); ?></p>
									<p class="text-xs text-on-surface-variant mt-1"><?php esc_html_e( 'All plugins are up to date. Run a scan to check for new updates.', 'securewp-sentinel' ); ?></p>
								</td>
							</tr>
						<?php else : ?>
							<?php foreach ( $swp_patch_queue as $swp_qi => $swp_qp ) :
								$swp_has_vuln   = ! empty( $swp_qp['vulnerabilities']['has_vulnerabilities'] );
								$swp_vuln_count = isset( $swp_qp['vulnerabilities']['count'] ) ? (int) $swp_qp['vulnerabilities']['count'] : 0;
								$swp_row_bg     = ( $swp_qi % 2 === 0 ) ? '#0b1326' : '#060e20';
							?>
							<tr class="hover:bg-surface-container-highest/30 transition-colors" style="background:<?php echo esc_attr( $swp_row_bg ); ?>;border-bottom:1px solid rgba(69,70,77,0.05);">
								<td class="px-8 py-5">
									<div class="flex items-center gap-3">
										<div class="w-8 h-8 rounded bg-surface-container-highest flex items-center justify-center">
											<span class="material-symbols-outlined <?php echo $swp_has_vuln ? 'text-error' : 'text-on-surface-variant'; ?>" style="font-size:18px;"><?php echo $swp_has_vuln ? 'warning' : 'inventory_2'; ?></span>
										</div>
										<div class="flex flex-col">
											<span class="text-sm font-semibold text-on-surface"><?php echo esc_html( $swp_qp['name'] ); ?></span>
											<span class="text-[10px] text-on-surface-variant uppercase tracking-tight">
												<?php echo $swp_has_vuln
													? esc_html( sprintf( _n( '%d vulnerability', '%d vulnerabilities', $swp_vuln_count, 'securewp-sentinel' ), $swp_vuln_count ) )
													: esc_html__( 'Version update', 'securewp-sentinel' ); ?>
											</span>
										</div>
									</div>
								</td>
								<td class="px-6 py-5">
									<span class="text-xs bg-surface-container-highest px-2 py-1 rounded text-primary" style="font-family:monospace;"><?php echo esc_html( $swp_qp['version'] . ' → ' . $swp_qp['update_version'] ); ?></span>
								</td>
								<td class="px-6 py-5">
									<div class="flex items-center gap-2">
										<div class="w-2 h-2 rounded-full bg-secondary animate-pulse"></div>
										<span class="text-xs font-medium text-secondary"><?php esc_html_e( 'Pending', 'securewp-sentinel' ); ?></span>
									</div>
								</td>
								<td class="px-6 py-5 text-xs text-on-surface-variant"><?php esc_html_e( 'Awaiting approval', 'securewp-sentinel' ); ?></td>
								<td class="px-8 py-5 text-right">
									<button class="btn-patch-plugin text-xs font-bold text-primary hover:underline uppercase tracking-widest" data-plugin-file="<?php echo esc_attr( $swp_qp['file'] ); ?>">
										<?php esc_html_e( 'Apply Now', 'securewp-sentinel' ); ?>
									</button>
								</td>
							</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>

			<!-- Pagination -->
			<div class="p-6 flex justify-between items-center bg-surface-container-high" style="border-top:1px solid rgba(69,70,77,0.1);">
				<span class="text-xs text-on-surface-variant">
					<?php printf(
						esc_html__( '%d pending patches in queue.', 'securewp-sentinel' ),
						$swp_queue_count
					); ?>
				</span>
				<div class="flex gap-1">
					<button class="w-8 h-8 flex items-center justify-center rounded bg-surface-container-highest text-on-surface-variant hover:text-white">
						<span class="material-symbols-outlined" style="font-size:18px;">chevron_left</span>
					</button>
					<button class="w-8 h-8 flex items-center justify-center rounded bg-primary text-on-primary font-bold text-xs">1</button>
					<button class="w-8 h-8 flex items-center justify-center rounded bg-surface-container-highest text-on-surface-variant hover:text-white text-xs">2</button>
					<button class="w-8 h-8 flex items-center justify-center rounded bg-surface-container-highest text-on-surface-variant hover:text-white text-xs">3</button>
					<button class="w-8 h-8 flex items-center justify-center rounded bg-surface-container-highest text-on-surface-variant hover:text-white">
						<span class="material-symbols-outlined" style="font-size:18px;">chevron_right</span>
					</button>
				</div>
			</div>

		</div>
	</div>

</div>

<!-- ── Health Summary & Analytics ─────────────────────────────────────────── -->
<section class="grid grid-cols-1 md:grid-cols-3 gap-6">

	<!-- Patch Success Rate -->
	<div class="bg-surface-container-low p-6 rounded-xl relative overflow-hidden" style="border:1px solid rgba(69,70,77,0.1);">
		<div class="flex justify-between items-start mb-4">
			<div class="w-10 h-10 rounded-full bg-tertiary/10 flex items-center justify-center">
				<span class="material-symbols-outlined text-tertiary">shield_moon</span>
			</div>
			<span class="text-[10px] font-bold text-tertiary uppercase tracking-tighter"><?php esc_html_e( 'Safe Mode Enabled', 'securewp-sentinel' ); ?></span>
		</div>
		<div class="font-headline font-extrabold text-on-surface mb-1" style="font-size:1.875rem;">98.2%</div>
		<p class="text-xs text-on-surface-variant"><?php esc_html_e( 'Avg. Patch Success Rate', 'securewp-sentinel' ); ?></p>
		<div class="mt-4 w-full bg-surface-container-highest rounded-full overflow-hidden" style="height:6px;">
			<div class="h-full bg-tertiary" style="width:98.2%;"></div>
		</div>
	</div>

	<!-- Deployment Reaction Time -->
	<div class="bg-surface-container-low p-6 rounded-xl relative overflow-hidden" style="border:1px solid rgba(69,70,77,0.1);">
		<div class="flex justify-between items-start mb-4">
			<div class="w-10 h-10 rounded-full bg-secondary/10 flex items-center justify-center">
				<span class="material-symbols-outlined text-secondary">speed</span>
			</div>
			<span class="text-[10px] font-bold text-secondary uppercase tracking-tighter"><?php esc_html_e( 'High Velocity', 'securewp-sentinel' ); ?></span>
		</div>
		<div class="font-headline font-extrabold text-on-surface mb-1" style="font-size:1.875rem;">14ms</div>
		<p class="text-xs text-on-surface-variant"><?php esc_html_e( 'Deployment Reaction Time', 'securewp-sentinel' ); ?></p>
		<div class="mt-4 flex gap-1 items-end" style="height:1.5rem;">
			<div class="bg-secondary rounded-t-sm" style="width:6px;height:8px;"></div>
			<div class="bg-secondary rounded-t-sm" style="width:6px;height:16px;"></div>
			<div class="bg-secondary rounded-t-sm" style="width:6px;height:12px;"></div>
			<div class="bg-secondary rounded-t-sm" style="width:6px;height:20px;"></div>
			<div class="bg-secondary rounded-t-sm" style="width:6px;height:24px;"></div>
			<div class="bg-secondary/30 rounded-t-sm" style="width:6px;height:16px;"></div>
		</div>
	</div>

	<!-- Sentinel AI -->
	<div class="p-6 rounded-xl relative overflow-hidden group" style="background:linear-gradient(135deg,#0c1829 0%,#131b2e 100%);border:1px solid rgba(188,199,222,0.2);">
		<div class="absolute rounded-full blur-2xl transition-colors group-hover:bg-primary/10" style="right:-2rem;top:-2rem;width:8rem;height:8rem;background:rgba(188,199,222,0.05);"></div>
		<div class="flex justify-between items-start mb-4">
			<div class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center">
				<span class="material-symbols-outlined text-primary">auto_awesome</span>
			</div>
			<span class="text-[10px] font-bold text-primary uppercase tracking-tighter"><?php esc_html_e( 'Sentinel AI', 'securewp-sentinel' ); ?></span>
		</div>
		<div class="font-headline font-extrabold text-on-surface mb-1" style="font-size:1.875rem;">1,204</div>
		<p class="text-xs text-on-surface-variant"><?php esc_html_e( 'Exploit Attempts Neutralized', 'securewp-sentinel' ); ?></p>
		<button id="btn-view-threat-log" class="mt-4 text-[10px] font-bold uppercase tracking-widest text-primary hover:text-white transition-colors">
			<?php esc_html_e( 'View Threat Log', 'securewp-sentinel' ); ?> &rarr;
		</button>
	</div>

</section>
