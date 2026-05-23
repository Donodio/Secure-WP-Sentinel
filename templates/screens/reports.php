<?php
/**
 * Screen: Reports & Exports — Compliance & Performance Reports
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$date_from = date( 'Y-m-01' );
$date_to   = date( 'Y-m-t' );
?>

<!-- ── Page Header ────────────────────────────────────────────────────────── -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
	<div class="space-y-2">
		<h2 class="font-headline font-extrabold tracking-tight text-on-surface" style="font-size:2.25rem;"><?php esc_html_e( 'Compliance & Performance Reports', 'securewp-sentinel' ); ?></h2>
		<p class="text-on-primary-container max-w-2xl text-sm"><?php esc_html_e( 'Generate deep-dive analytics and compliance documentation for your digital infrastructure. Data is audited and cryptographic signatures are applied to all exports.', 'securewp-sentinel' ); ?></p>
	</div>
	<div class="flex items-center gap-3 bg-surface-container-low p-1 rounded-xl" style="flex-shrink:0;">
		<button class="px-4 py-2 text-xs font-bold bg-surface-container-highest text-primary rounded-lg"><?php esc_html_e( 'View Archives', 'securewp-sentinel' ); ?></button>
		<button class="px-4 py-2 text-xs font-bold text-on-primary-container hover:text-primary transition-colors"><?php esc_html_e( 'Scheduled Tasks', 'securewp-sentinel' ); ?></button>
	</div>
</div>

<!-- ── Two-Column Layout ──────────────────────────────────────────────────── -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

	<!-- ── Left Column: Generate Form ── col-span-5 ── -->
	<section class="lg:col-span-5 space-y-8">
		<div class="bg-surface-container-low rounded-xl p-8 shadow-2xl relative overflow-hidden">
			<!-- Decorative glow -->
			<div class="absolute top-0 right-0 pointer-events-none" style="width:8rem;height:8rem;background:rgba(188,199,222,0.05);border-radius:50%;margin-right:-4rem;margin-top:-4rem;filter:blur(24px);"></div>

			<div class="flex items-center gap-3 mb-8">
				<span class="material-symbols-outlined text-tertiary">settings_suggest</span>
				<h3 class="font-headline text-xl font-bold text-on-surface"><?php esc_html_e( 'Generate New Report', 'securewp-sentinel' ); ?></h3>
			</div>

			<form class="space-y-6" method="post" action="">
				<?php wp_nonce_field( 'securewp_generate_report', '_swp_report_nonce' ); ?>

				<!-- Target Infrastructure -->
				<div class="space-y-2">
					<label class="block text-xs font-bold uppercase tracking-wider text-on-primary-container"><?php esc_html_e( 'Target Infrastructure', 'securewp-sentinel' ); ?></label>
					<select name="swp_target" class="w-full rounded-lg text-sm py-3 px-3">
						<option><?php esc_html_e( 'Global Network Cluster (All Sites)', 'securewp-sentinel' ); ?></option>
						<option><?php esc_html_e( 'Staging & Development Nodes', 'securewp-sentinel' ); ?></option>
						<option><?php esc_html_e( 'Production API Gateway', 'securewp-sentinel' ); ?></option>
						<option><?php esc_html_e( 'Internal Legacy Database', 'securewp-sentinel' ); ?></option>
					</select>
				</div>

				<!-- Temporal Window -->
				<div class="space-y-2">
					<label class="block text-xs font-bold uppercase tracking-wider text-on-primary-container"><?php esc_html_e( 'Temporal Window', 'securewp-sentinel' ); ?></label>
					<div class="grid grid-cols-2 gap-4 w-full">
						<div class="relative">
							<span class="material-symbols-outlined absolute top-1/2 -translate-y-1/2 text-on-primary-container" style="left:0.75rem;font-size:20px;pointer-events:none;">calendar_today</span>
							<input type="date" name="swp_date_from" value="<?php echo esc_attr( $date_from ); ?>" class="w-full rounded-lg text-sm py-3 px-3" style="padding-left:2.5rem;" />
						</div>
						<div class="relative">
							<span class="material-symbols-outlined absolute top-1/2 -translate-y-1/2 text-on-primary-container" style="left:0.75rem;font-size:20px;pointer-events:none;">event_repeat</span>
							<input type="date" name="swp_date_to" value="<?php echo esc_attr( $date_to ); ?>" class="w-full rounded-lg text-sm py-3 px-3" style="padding-left:2.5rem;" />
						</div>
					</div>
				</div>

				<!-- Metric Aggregation -->
				<div class="space-y-4">
					<label class="block text-xs font-bold uppercase tracking-wider text-on-primary-container"><?php esc_html_e( 'Metric Aggregation', 'securewp-sentinel' ); ?></label>
					<div class="space-y-3">

						<label class="flex items-center justify-between p-3 rounded-lg cursor-pointer hover:bg-surface-container-highest transition-colors" style="background:rgba(45,52,73,0.5);">
							<div class="flex items-center gap-3">
								<span class="material-symbols-outlined text-error" style="font-size:20px;">gpp_maybe</span>
								<span class="text-sm font-medium text-on-surface"><?php esc_html_e( 'Vulnerabilities Found', 'securewp-sentinel' ); ?></span>
							</div>
							<input type="checkbox" name="swp_metrics[]" value="vulnerabilities" checked class="rounded" style="background:#171f33;border-color:rgba(69,70,77,0.3);color:#bcc7de;" />
						</label>

						<label class="flex items-center justify-between p-3 rounded-lg cursor-pointer hover:bg-surface-container-highest transition-colors" style="background:rgba(45,52,73,0.5);">
							<div class="flex items-center gap-3">
								<span class="material-symbols-outlined text-tertiary" style="font-size:20px;">auto_fix_high</span>
								<span class="text-sm font-medium text-on-surface"><?php esc_html_e( 'Patches Applied', 'securewp-sentinel' ); ?></span>
							</div>
							<input type="checkbox" name="swp_metrics[]" value="patches" checked class="rounded" style="background:#171f33;border-color:rgba(69,70,77,0.3);color:#bcc7de;" />
						</label>

						<label class="flex items-center justify-between p-3 rounded-lg cursor-pointer hover:bg-surface-container-highest transition-colors" style="background:rgba(45,52,73,0.5);">
							<div class="flex items-center gap-3">
								<span class="material-symbols-outlined text-secondary" style="font-size:20px;">speed</span>
								<span class="text-sm font-medium text-on-surface"><?php esc_html_e( 'System Uptime %', 'securewp-sentinel' ); ?></span>
							</div>
							<input type="checkbox" name="swp_metrics[]" value="uptime" checked class="rounded" style="background:#171f33;border-color:rgba(69,70,77,0.3);color:#bcc7de;" />
						</label>

						<label class="flex items-center justify-between p-3 rounded-lg cursor-pointer hover:bg-surface-container-highest transition-colors" style="background:rgba(45,52,73,0.5);">
							<div class="flex items-center gap-3">
								<span class="material-symbols-outlined text-on-primary-container" style="font-size:20px;">hub</span>
								<span class="text-sm font-medium text-on-surface"><?php esc_html_e( 'Network Latency Logs', 'securewp-sentinel' ); ?></span>
							</div>
							<input type="checkbox" name="swp_metrics[]" value="latency" class="rounded" style="background:#171f33;border-color:rgba(69,70,77,0.3);color:#bcc7de;" />
						</label>

					</div>
				</div>

				<!-- Submit -->
				<div class="pt-4">
					<button type="button" class="w-full font-extrabold py-4 rounded-lg tracking-widest uppercase text-xs flex items-center justify-center gap-2 shadow-2xl transition-all hover:opacity-90 active:scale-[0.98] text-on-primary" style="background:linear-gradient(to right,#bcc7de,#0c1829);">
						<span class="material-symbols-outlined" style="font-size:20px;">analytics</span>
						<?php esc_html_e( 'Compile Digital Report', 'securewp-sentinel' ); ?>
					</button>
					<p class="text-[10px] text-center mt-4 font-bold uppercase tracking-widest" style="color:rgba(118,129,151,0.6);"><?php esc_html_e( 'Estimated build time: 14 seconds', 'securewp-sentinel' ); ?></p>
				</div>

			</form>
		</div>
	</section>

	<!-- ── Right Column: History + Insights ── col-span-7 ── -->
	<section class="lg:col-span-7 space-y-8">

		<!-- Recent Output History -->
		<div class="space-y-6">
			<div class="flex items-center justify-between">
				<div class="flex items-center gap-3">
					<span class="material-symbols-outlined text-primary">history</span>
					<h3 class="font-headline text-xl font-bold text-on-surface"><?php esc_html_e( 'Recent Output History', 'securewp-sentinel' ); ?></h3>
				</div>
				<button class="text-xs font-bold text-primary hover:underline" style="text-underline-offset:4px;"><?php esc_html_e( 'Delete Selected', 'securewp-sentinel' ); ?></button>
			</div>

			<div class="bg-surface-container-low rounded-xl overflow-hidden shadow-xl">
				<table class="w-full text-left border-collapse">
					<thead>
						<tr class="bg-surface-container-high text-[10px] font-extrabold uppercase tracking-widest text-on-primary-container">
							<th class="py-4 px-6"><?php esc_html_e( 'Report Identity', 'securewp-sentinel' ); ?></th>
							<th class="py-4 px-6"><?php esc_html_e( 'Generated', 'securewp-sentinel' ); ?></th>
							<th class="py-4 px-6 text-right"><?php esc_html_e( 'Actions', 'securewp-sentinel' ); ?></th>
						</tr>
					</thead>
					<tbody>

						<!-- Row 1 -->
						<tr class="hover:bg-surface-container-highest/30 transition-colors" style="border-bottom:1px solid rgba(69,70,77,0.1);">
							<td class="py-5 px-6">
								<div class="flex items-center gap-4">
									<div class="w-10 h-10 rounded flex items-center justify-center" style="background:rgba(255,180,171,0.1);flex-shrink:0;">
										<span class="material-symbols-outlined text-error">description</span>
									</div>
									<div>
										<p class="text-sm font-bold text-on-surface">Monthly_Security_Audit_Nov23</p>
										<p class="text-xs text-on-primary-container"><?php esc_html_e( 'Infrastructure: All Sites', 'securewp-sentinel' ); ?> &bull; 12.4 MB</p>
									</div>
								</div>
							</td>
							<td class="py-5 px-6">
								<p class="text-xs font-medium text-on-surface"><?php esc_html_e( 'Dec 01, 2023', 'securewp-sentinel' ); ?></p>
								<p class="text-[10px] text-on-primary-container">09:42 AM GMT</p>
							</td>
							<td class="py-5 px-6 text-right">
								<div class="flex items-center justify-end gap-2">
									<button class="flex items-center gap-2 px-3 py-1.5 rounded bg-surface-container-highest text-primary hover:bg-primary hover:text-on-primary transition-all">
										<span class="material-symbols-outlined" style="font-size:16px;">picture_as_pdf</span>
										<span class="text-[10px] font-bold">PDF</span>
									</button>
									<button class="flex items-center gap-2 px-3 py-1.5 rounded bg-surface-container-highest text-secondary hover:bg-secondary hover:text-on-secondary transition-all">
										<span class="material-symbols-outlined" style="font-size:16px;">table_view</span>
										<span class="text-[10px] font-bold">CSV</span>
									</button>
								</div>
							</td>
						</tr>

						<!-- Row 2 (zebra) -->
						<tr class="hover:bg-surface-container-highest/30 transition-colors" style="border-bottom:1px solid rgba(69,70,77,0.1);background:rgba(6,14,32,0.3);">
							<td class="py-5 px-6">
								<div class="flex items-center gap-4">
									<div class="w-10 h-10 rounded flex items-center justify-center" style="background:rgba(78,222,163,0.1);flex-shrink:0;">
										<span class="material-symbols-outlined text-tertiary">verified</span>
									</div>
									<div>
										<p class="text-sm font-bold text-on-surface">Compliance_SOC2_Readiness</p>
										<p class="text-xs text-on-primary-container"><?php esc_html_e( 'Internal Nodes Only', 'securewp-sentinel' ); ?> &bull; 4.8 MB</p>
									</div>
								</div>
							</td>
							<td class="py-5 px-6">
								<p class="text-xs font-medium text-on-surface"><?php esc_html_e( 'Nov 28, 2023', 'securewp-sentinel' ); ?></p>
								<p class="text-[10px] text-on-primary-container">14:15 PM GMT</p>
							</td>
							<td class="py-5 px-6 text-right">
								<div class="flex items-center justify-end gap-2">
									<button class="flex items-center gap-2 px-3 py-1.5 rounded bg-surface-container-highest text-primary hover:bg-primary hover:text-on-primary transition-all">
										<span class="material-symbols-outlined" style="font-size:16px;">picture_as_pdf</span>
										<span class="text-[10px] font-bold">PDF</span>
									</button>
									<button class="flex items-center gap-2 px-3 py-1.5 rounded bg-surface-container-highest text-secondary hover:bg-secondary hover:text-on-secondary transition-all">
										<span class="material-symbols-outlined" style="font-size:16px;">table_view</span>
										<span class="text-[10px] font-bold">CSV</span>
									</button>
								</div>
							</td>
						</tr>

						<!-- Row 3 -->
						<tr class="hover:bg-surface-container-highest/30 transition-colors" style="border-bottom:1px solid rgba(69,70,77,0.1);">
							<td class="py-5 px-6">
								<div class="flex items-center gap-4">
									<div class="w-10 h-10 rounded flex items-center justify-center" style="background:rgba(173,198,255,0.1);flex-shrink:0;">
										<span class="material-symbols-outlined text-secondary">analytics</span>
									</div>
									<div>
										<p class="text-sm font-bold text-on-surface">Uptime_Metric_Q4_Summary</p>
										<p class="text-xs text-on-primary-container"><?php esc_html_e( 'Infrastructure: Production', 'securewp-sentinel' ); ?> &bull; 2.1 MB</p>
									</div>
								</div>
							</td>
							<td class="py-5 px-6">
								<p class="text-xs font-medium text-on-surface"><?php esc_html_e( 'Nov 15, 2023', 'securewp-sentinel' ); ?></p>
								<p class="text-[10px] text-on-primary-container">11:02 AM GMT</p>
							</td>
							<td class="py-5 px-6 text-right">
								<div class="flex items-center justify-end gap-2">
									<button class="flex items-center gap-2 px-3 py-1.5 rounded bg-surface-container-highest text-primary hover:bg-primary hover:text-on-primary transition-all">
										<span class="material-symbols-outlined" style="font-size:16px;">picture_as_pdf</span>
										<span class="text-[10px] font-bold">PDF</span>
									</button>
									<button class="flex items-center gap-2 px-3 py-1.5 rounded bg-surface-container-highest text-secondary hover:bg-secondary hover:text-on-secondary transition-all">
										<span class="material-symbols-outlined" style="font-size:16px;">table_view</span>
										<span class="text-[10px] font-bold">CSV</span>
									</button>
								</div>
							</td>
						</tr>

						<!-- Row 4 (zebra) -->
						<tr class="hover:bg-surface-container-highest/30 transition-colors" style="background:rgba(6,14,32,0.3);">
							<td class="py-5 px-6">
								<div class="flex items-center gap-4">
									<div class="w-10 h-10 rounded flex items-center justify-center" style="background:rgba(118,129,151,0.1);flex-shrink:0;">
										<span class="material-symbols-outlined text-on-primary-container">lock_reset</span>
									</div>
									<div>
										<p class="text-sm font-bold text-on-surface">Patch_Log_v2.4_Critical</p>
										<p class="text-xs text-on-primary-container"><?php esc_html_e( 'Infrastructure: Staging', 'securewp-sentinel' ); ?> &bull; 1.4 MB</p>
									</div>
								</div>
							</td>
							<td class="py-5 px-6">
								<p class="text-xs font-medium text-on-surface"><?php esc_html_e( 'Nov 10, 2023', 'securewp-sentinel' ); ?></p>
								<p class="text-[10px] text-on-primary-container">16:55 PM GMT</p>
							</td>
							<td class="py-5 px-6 text-right">
								<div class="flex items-center justify-end gap-2">
									<button class="flex items-center gap-2 px-3 py-1.5 rounded bg-surface-container-highest text-primary hover:bg-primary hover:text-on-primary transition-all">
										<span class="material-symbols-outlined" style="font-size:16px;">picture_as_pdf</span>
										<span class="text-[10px] font-bold">PDF</span>
									</button>
									<button class="flex items-center gap-2 px-3 py-1.5 rounded bg-surface-container-highest text-secondary hover:bg-secondary hover:text-on-secondary transition-all">
										<span class="material-symbols-outlined" style="font-size:16px;">table_view</span>
										<span class="text-[10px] font-bold">CSV</span>
									</button>
								</div>
							</td>
						</tr>

					</tbody>
				</table>

				<!-- Pagination -->
				<div class="p-6 flex items-center justify-between" style="background:rgba(34,42,61,0.5);border-top:1px solid rgba(69,70,77,0.1);">
					<p class="text-xs text-on-primary-container"><?php esc_html_e( 'Showing 4 of 128 archived reports', 'securewp-sentinel' ); ?></p>
					<div class="flex gap-2">
						<button class="w-8 h-8 flex items-center justify-center rounded bg-surface-container text-on-primary-container hover:text-primary transition-colors">
							<span class="material-symbols-outlined" style="font-size:16px;">chevron_left</span>
						</button>
						<button class="w-8 h-8 flex items-center justify-center rounded bg-primary text-on-primary font-bold text-xs">1</button>
						<button class="w-8 h-8 flex items-center justify-center rounded bg-surface-container text-on-primary-container hover:text-primary transition-colors">
							<span class="material-symbols-outlined" style="font-size:16px;">chevron_right</span>
						</button>
					</div>
				</div>
			</div>
		</div>

		<!-- Quick Insights Bento -->
		<div class="grid grid-cols-2 gap-4">

			<!-- Storage Use -->
			<div class="bg-surface-container-low p-6 rounded-xl space-y-4" style="border:1px solid rgba(69,70,77,0.05);">
				<p class="text-[10px] font-extrabold uppercase tracking-widest text-on-primary-container"><?php esc_html_e( 'Report Storage Use', 'securewp-sentinel' ); ?></p>
				<div class="flex items-end justify-between">
					<span class="font-headline font-bold text-on-surface" style="font-size:1.875rem;">2.4 <span class="text-sm font-normal text-on-primary-container">GB</span></span>
					<span class="text-xs font-bold text-tertiary">+12% <?php esc_html_e( 'vs last mo', 'securewp-sentinel' ); ?></span>
				</div>
				<div class="w-full rounded-full overflow-hidden" style="height:6px;background:#2d3449;">
					<div class="h-full bg-tertiary" style="width:75%;"></div>
				</div>
			</div>

			<!-- Auto-Reports Active -->
			<div class="bg-surface-container-low p-6 rounded-xl space-y-4" style="border:1px solid rgba(69,70,77,0.05);">
				<p class="text-[10px] font-extrabold uppercase tracking-widest text-on-primary-container"><?php esc_html_e( 'Auto-Reports Active', 'securewp-sentinel' ); ?></p>
				<div class="flex items-end justify-between">
					<span class="font-headline font-bold text-on-surface" style="font-size:1.875rem;">14</span>
					<span class="px-2 py-0.5 rounded-full text-tertiary text-[10px] font-bold uppercase tracking-tighter" style="background:rgba(78,222,163,0.1);"><?php esc_html_e( 'Healthy', 'securewp-sentinel' ); ?></span>
				</div>
				<div class="flex" style="gap:-0.5rem;">
					<div class="w-6 h-6 rounded-full bg-primary-container flex items-center justify-center text-[10px] font-bold text-on-surface" style="border:2px solid #131b2e;">W</div>
					<div class="w-6 h-6 rounded-full bg-secondary-container flex items-center justify-center text-[10px] font-bold text-on-surface" style="border:2px solid #131b2e;margin-left:-0.5rem;">M</div>
					<div class="w-6 h-6 rounded-full bg-tertiary-container flex items-center justify-center text-[10px] font-bold text-on-surface" style="border:2px solid #131b2e;margin-left:-0.5rem;">Q</div>
				</div>
			</div>

		</div>

	</section>

</div>
