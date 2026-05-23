<?php
/**
 * Screen: Analytics Dashboard — Analytics Engine
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<!-- ── Page Header ────────────────────────────────────────────────────────── -->
<div class="flex justify-between items-end mb-10">
	<div>
		<h2 class="font-headline font-extrabold tracking-tight text-on-surface mb-2" style="font-size:1.875rem;"><?php esc_html_e( 'Analytics Engine', 'securewp-sentinel' ); ?></h2>
		<p class="text-on-surface-variant max-w-lg text-sm"><?php esc_html_e( 'Advanced heuristic analysis and vulnerability trend mapping across the global node infrastructure.', 'securewp-sentinel' ); ?></p>
	</div>
	<div class="flex items-center gap-3">
		<button class="bg-surface-container-low px-4 py-2.5 rounded-lg flex items-center gap-3 text-sm font-medium hover:bg-surface-container-high transition-all" style="border:1px solid rgba(69,70,77,0.1);">
			<span class="material-symbols-outlined text-primary" style="font-size:18px;">calendar_today</span>
			<?php esc_html_e( 'Last 30 Days', 'securewp-sentinel' ); ?>
			<span class="material-symbols-outlined" style="font-size:14px;">expand_more</span>
		</button>
		<button class="p-2.5 bg-surface-container-low rounded-lg text-on-primary-container hover:text-primary transition-colors" style="border:1px solid rgba(69,70,77,0.1);">
			<span class="material-symbols-outlined">filter_list</span>
		</button>
		<button class="p-2.5 bg-surface-container-low rounded-lg text-on-primary-container hover:text-primary transition-colors" style="border:1px solid rgba(69,70,77,0.1);">
			<span class="material-symbols-outlined">download</span>
		</button>
	</div>
</div>

<!-- ── Bento Grid ─────────────────────────────────────────────────────────── -->
<div class="grid grid-cols-12 gap-6">

	<!-- Risk Score Over Time (Area Chart) ── col-span-8 -->
	<div class="col-span-12 lg:col-span-8 bg-surface-container-low rounded-xl p-6 shadow-sm" style="border:1px solid rgba(69,70,77,0.05);">
		<div class="flex justify-between items-center mb-8">
			<div>
				<h3 class="text-xs font-bold uppercase tracking-widest text-on-primary-container mb-1"><?php esc_html_e( 'Threat Trajectory', 'securewp-sentinel' ); ?></h3>
				<p class="text-lg font-headline font-bold text-on-surface"><?php esc_html_e( 'Risk Score Over Time', 'securewp-sentinel' ); ?></p>
			</div>
			<div class="flex items-center gap-4">
				<div class="flex items-center gap-2">
					<span class="w-3 h-3 rounded-full" style="background:rgba(188,199,222,0.4);"></span>
					<span class="text-[10px] font-bold text-on-primary-container uppercase"><?php esc_html_e( 'Baseline', 'securewp-sentinel' ); ?></span>
				</div>
				<div class="flex items-center gap-2">
					<span class="w-3 h-3 rounded-full bg-primary"></span>
					<span class="text-[10px] font-bold text-on-primary-container uppercase"><?php esc_html_e( 'Active Threats', 'securewp-sentinel' ); ?></span>
				</div>
			</div>
		</div>
		<!-- Area Chart -->
		<div class="relative h-64 flex items-end gap-1">
			<div class="absolute inset-0 flex flex-col justify-between py-2" style="border-left:1px solid rgba(69,70,77,0.2);">
				<div class="text-[10px] text-on-primary-container pl-2" style="font-style:italic;border-top:1px solid rgba(69,70,77,0.1);"><?php esc_html_e( '100 (Critical)', 'securewp-sentinel' ); ?></div>
				<div class="text-[10px] text-on-primary-container pl-2" style="font-style:italic;border-top:1px solid rgba(69,70,77,0.1);">75</div>
				<div class="text-[10px] text-on-primary-container pl-2" style="font-style:italic;border-top:1px solid rgba(69,70,77,0.1);">50</div>
				<div class="text-[10px] text-on-primary-container pl-2" style="font-style:italic;border-top:1px solid rgba(69,70,77,0.1);">25</div>
				<div class="text-[10px] text-on-primary-container pl-2" style="font-style:italic;border-top:1px solid rgba(69,70,77,0.1);">0</div>
			</div>
			<svg class="absolute bottom-0 left-0 w-full h-48 overflow-visible" preserveAspectRatio="none">
				<defs>
					<linearGradient id="swp-area-gradient" x1="0" x2="0" y1="0" y2="1">
						<stop offset="0%" stop-color="#bcc7de" stop-opacity="0.3"></stop>
						<stop offset="100%" stop-color="#bcc7de" stop-opacity="0"></stop>
					</linearGradient>
				</defs>
				<path d="M0,80 Q50,40 100,90 T200,30 T300,100 T400,20 T500,80 T600,40 T700,60 L700,200 L0,200 Z" fill="url(#swp-area-gradient)"></path>
				<path d="M0,80 Q50,40 100,90 T200,30 T300,100 T400,20 T500,80 T600,40 T700,60" fill="none" stroke="#bcc7de" stroke-width="3" stroke-linecap="round"></path>
				<circle cx="200" cy="30" r="4" fill="#0b1326" stroke="#bcc7de" stroke-width="2"></circle>
				<circle cx="400" cy="20" r="4" fill="#0b1326" stroke="#bcc7de" stroke-width="2"></circle>
			</svg>
			<div class="absolute flex justify-between px-2 w-full text-[10px] text-on-primary-container" style="bottom:-24px;font-family:monospace;">
				<span>OCT 01</span>
				<span>OCT 08</span>
				<span>OCT 15</span>
				<span>OCT 22</span>
				<span>OCT 29</span>
			</div>
		</div>
	</div>

	<!-- Threat Composition (Donut) ── col-span-4 -->
	<div class="col-span-12 lg:col-span-4 bg-surface-container-low rounded-xl p-6" style="border:1px solid rgba(69,70,77,0.05);">
		<h3 class="text-xs font-bold uppercase tracking-widest text-on-primary-container mb-6"><?php esc_html_e( 'Threat Composition', 'securewp-sentinel' ); ?></h3>
		<div class="relative flex justify-center mb-8">
			<svg class="w-48 h-48" style="transform:rotate(-90deg);">
				<circle cx="96" cy="96" r="70" fill="none" stroke="#2d3449" stroke-width="12"></circle>
				<circle cx="96" cy="96" r="70" fill="none" stroke="#ffb4ab" stroke-width="16" stroke-dasharray="110 440" stroke-dashoffset="0"></circle>
				<circle cx="96" cy="96" r="70" fill="none" stroke="#bcc7de" stroke-width="16" stroke-dasharray="150 440" stroke-dashoffset="-115"></circle>
				<circle cx="96" cy="96" r="70" fill="none" stroke="#4edea3" stroke-width="16" stroke-dasharray="140 440" stroke-dashoffset="-270"></circle>
			</svg>
			<div class="absolute inset-0 flex flex-col items-center justify-center">
				<span class="font-headline font-extrabold text-on-surface" style="font-size:1.875rem;">1.2k</span>
				<span class="text-[10px] uppercase font-bold text-on-primary-container tracking-tighter"><?php esc_html_e( 'Total Vectors', 'securewp-sentinel' ); ?></span>
			</div>
		</div>
		<div class="space-y-3">
			<div class="flex items-center justify-between p-2 rounded" style="background:rgba(11,19,38,0.4);">
				<div class="flex items-center gap-3">
					<div class="w-2 h-2 rounded-full bg-error" style="flex-shrink:0;"></div>
					<span class="text-xs font-medium text-on-surface"><?php esc_html_e( 'Critical Injection', 'securewp-sentinel' ); ?></span>
				</div>
				<span class="text-xs font-bold text-error" style="font-family:monospace;">25%</span>
			</div>
			<div class="flex items-center justify-between p-2 rounded" style="background:rgba(11,19,38,0.4);">
				<div class="flex items-center gap-3">
					<div class="w-2 h-2 rounded-full bg-primary" style="flex-shrink:0;"></div>
					<span class="text-xs font-medium text-on-surface"><?php esc_html_e( 'Cross-Site Scripting', 'securewp-sentinel' ); ?></span>
				</div>
				<span class="text-xs font-bold text-primary" style="font-family:monospace;">34%</span>
			</div>
			<div class="flex items-center justify-between p-2 rounded" style="background:rgba(11,19,38,0.4);">
				<div class="flex items-center gap-3">
					<div class="w-2 h-2 rounded-full bg-tertiary" style="flex-shrink:0;"></div>
					<span class="text-xs font-medium text-on-surface"><?php esc_html_e( 'Auth Bypass', 'securewp-sentinel' ); ?></span>
				</div>
				<span class="text-xs font-bold text-tertiary" style="font-family:monospace;">32%</span>
			</div>
		</div>
	</div>

	<!-- Remediation Efficiency (Gauge) ── col-span-4 -->
	<div class="col-span-12 lg:col-span-4 bg-surface-container-low rounded-xl p-8 flex flex-col items-center justify-center" style="border:1px solid rgba(69,70,77,0.05);">
		<h3 class="text-xs font-bold uppercase tracking-widest text-on-primary-container mb-8 self-start"><?php esc_html_e( 'Remediation Efficiency', 'securewp-sentinel' ); ?></h3>
		<div class="relative w-full max-w-[200px]" style="aspect-ratio:1;">
			<svg class="w-full h-full" style="transform:rotate(-90deg);">
				<defs>
					<linearGradient id="swp-gauge-gradient" x1="0" x2="1" y1="0" y2="0">
						<stop offset="0%" stop-color="#4edea3"></stop>
						<stop offset="100%" stop-color="#bcc7de"></stop>
					</linearGradient>
				</defs>
				<circle cx="100" cy="100" r="80" fill="none" stroke="#2d3449" stroke-width="12" stroke-linecap="round"></circle>
				<circle cx="100" cy="100" r="80" fill="none" stroke="url(#swp-gauge-gradient)" stroke-width="12" stroke-linecap="round" stroke-dasharray="450 502"></circle>
			</svg>
			<div class="absolute inset-0 flex flex-col items-center justify-center">
				<span class="font-headline font-extrabold text-on-surface" style="font-size:3rem;line-height:1;">92<span class="text-on-primary-container" style="font-size:1.25rem;font-weight:400;">%</span></span>
				<span class="text-xs uppercase font-bold text-tertiary mt-1 flex items-center gap-1">
					<span class="material-symbols-outlined" style="font-size:16px;">trending_up</span>
					<?php esc_html_e( 'Optimal', 'securewp-sentinel' ); ?>
				</span>
			</div>
		</div>
		<div class="mt-8 text-center">
			<p class="text-on-surface font-medium text-sm mb-1"><?php esc_html_e( 'Patch Success Rate', 'securewp-sentinel' ); ?></p>
			<p class="text-on-primary-container text-xs" style="font-style:italic;"><?php esc_html_e( '842 of 915 assets secured in last sweep', 'securewp-sentinel' ); ?></p>
		</div>
	</div>

	<!-- Heuristic Event Log ── col-span-8 -->
	<div class="col-span-12 lg:col-span-8 bg-surface-container-low rounded-xl overflow-hidden" style="border:1px solid rgba(69,70,77,0.05);">
		<div class="p-6 flex justify-between items-center" style="border-bottom:1px solid rgba(69,70,77,0.05);">
			<h3 class="text-xs font-bold uppercase tracking-widest text-on-primary-container"><?php esc_html_e( 'Heuristic Event Log', 'securewp-sentinel' ); ?></h3>
			<button class="text-primary text-xs font-bold flex items-center gap-1 hover:underline">
				<?php esc_html_e( 'View Full Stream', 'securewp-sentinel' ); ?>
				<span class="material-symbols-outlined" style="font-size:16px;">arrow_forward</span>
			</button>
		</div>
		<div class="overflow-x-auto">
			<table class="w-full text-left border-collapse">
				<thead>
					<tr class="text-[10px] uppercase tracking-widest text-on-primary-container font-bold" style="background:rgba(34,42,61,0.5);">
						<th class="px-6 py-4"><?php esc_html_e( 'Timestamp', 'securewp-sentinel' ); ?></th>
						<th class="px-6 py-4"><?php esc_html_e( 'Incident Type', 'securewp-sentinel' ); ?></th>
						<th class="px-6 py-4"><?php esc_html_e( 'Source Node', 'securewp-sentinel' ); ?></th>
						<th class="px-6 py-4"><?php esc_html_e( 'Severity', 'securewp-sentinel' ); ?></th>
						<th class="px-6 py-4 text-right"><?php esc_html_e( 'Action', 'securewp-sentinel' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<tr class="hover:bg-surface-container-high/30 transition-colors" style="border-bottom:1px solid rgba(69,70,77,0.05);">
						<td class="px-6 py-4 text-xs text-on-primary-container" style="font-family:monospace;">02:14:55:091</td>
						<td class="px-6 py-4 text-sm font-medium text-on-surface"><?php esc_html_e( 'SQL Mapping Attempt', 'securewp-sentinel' ); ?></td>
						<td class="px-6 py-4 text-xs text-on-primary-container" style="font-family:monospace;">192.168.1.104</td>
						<td class="px-6 py-4">
							<span class="px-2 py-1 rounded text-[10px] font-bold uppercase text-error" style="background:rgba(255,180,171,0.1);"><?php esc_html_e( 'Critical', 'securewp-sentinel' ); ?></span>
						</td>
						<td class="px-6 py-4 text-right">
							<button class="text-on-primary-container hover:text-white transition-colors">
								<span class="material-symbols-outlined" style="font-size:20px;">more_vert</span>
							</button>
						</td>
					</tr>
					<tr class="hover:bg-surface-container-high/30 transition-colors" style="border-bottom:1px solid rgba(69,70,77,0.05);background:#0b1326;">
						<td class="px-6 py-4 text-xs text-on-primary-container" style="font-family:monospace;">01:58:22:115</td>
						<td class="px-6 py-4 text-sm font-medium text-on-surface"><?php esc_html_e( 'SSH Brute Force', 'securewp-sentinel' ); ?></td>
						<td class="px-6 py-4 text-xs text-on-primary-container" style="font-family:monospace;">10.0.4.52</td>
						<td class="px-6 py-4">
							<span class="px-2 py-1 rounded text-[10px] font-bold uppercase text-primary" style="background:rgba(188,199,222,0.1);"><?php esc_html_e( 'High', 'securewp-sentinel' ); ?></span>
						</td>
						<td class="px-6 py-4 text-right">
							<button class="text-on-primary-container hover:text-white transition-colors">
								<span class="material-symbols-outlined" style="font-size:20px;">more_vert</span>
							</button>
						</td>
					</tr>
					<tr class="hover:bg-surface-container-high/30 transition-colors">
						<td class="px-6 py-4 text-xs text-on-primary-container" style="font-family:monospace;">01:45:01:882</td>
						<td class="px-6 py-4 text-sm font-medium text-on-surface"><?php esc_html_e( 'Directory Traversal', 'securewp-sentinel' ); ?></td>
						<td class="px-6 py-4 text-xs text-on-primary-container" style="font-family:monospace;">172.16.0.12</td>
						<td class="px-6 py-4">
							<span class="px-2 py-1 rounded text-[10px] font-bold uppercase text-tertiary" style="background:rgba(78,222,163,0.1);"><?php esc_html_e( 'Medium', 'securewp-sentinel' ); ?></span>
						</td>
						<td class="px-6 py-4 text-right">
							<button class="text-on-primary-container hover:text-white transition-colors">
								<span class="material-symbols-outlined" style="font-size:20px;">more_vert</span>
							</button>
						</td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>

</div>

<!-- ── Global Infrastructure Monitor ─────────────────────────────────────── -->
<div class="mt-8 relative rounded-2xl overflow-hidden group shadow-2xl" style="height:16rem;">

	<!-- CSS network background (replaces external image) -->
	<div class="absolute inset-0" style="background:linear-gradient(135deg,#060e20 0%,#0b1326 55%,#131b2e 100%);">
		<svg class="absolute inset-0 w-full h-full opacity-25" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
			<!-- Grid lines -->
			<line x1="0" y1="64" x2="100%" y2="64" stroke="#bcc7de" stroke-width="0.5" stroke-dasharray="4 8"/>
			<line x1="0" y1="128" x2="100%" y2="128" stroke="#bcc7de" stroke-width="0.5" stroke-dasharray="4 8"/>
			<line x1="0" y1="192" x2="100%" y2="192" stroke="#bcc7de" stroke-width="0.5" stroke-dasharray="4 8"/>
			<line x1="160" y1="0" x2="160" y2="100%" stroke="#bcc7de" stroke-width="0.5" stroke-dasharray="4 8"/>
			<line x1="320" y1="0" x2="320" y2="100%" stroke="#bcc7de" stroke-width="0.5" stroke-dasharray="4 8"/>
			<line x1="480" y1="0" x2="480" y2="100%" stroke="#bcc7de" stroke-width="0.5" stroke-dasharray="4 8"/>
			<line x1="640" y1="0" x2="640" y2="100%" stroke="#bcc7de" stroke-width="0.5" stroke-dasharray="4 8"/>
			<line x1="800" y1="0" x2="800" y2="100%" stroke="#bcc7de" stroke-width="0.5" stroke-dasharray="4 8"/>
			<!-- Network connections -->
			<line x1="160" y1="64" x2="320" y2="128" stroke="#4edea3" stroke-width="1" stroke-dasharray="6 4" opacity="0.6"/>
			<line x1="320" y1="128" x2="480" y2="64" stroke="#4edea3" stroke-width="1" stroke-dasharray="6 4" opacity="0.6"/>
			<line x1="480" y1="64" x2="640" y2="128" stroke="#bcc7de" stroke-width="1" stroke-dasharray="6 4" opacity="0.5"/>
			<line x1="640" y1="128" x2="800" y2="64" stroke="#bcc7de" stroke-width="1" stroke-dasharray="6 4" opacity="0.5"/>
			<line x1="160" y1="192" x2="320" y2="128" stroke="#4edea3" stroke-width="1" opacity="0.4"/>
			<line x1="640" y1="192" x2="800" y2="128" stroke="#bcc7de" stroke-width="1" opacity="0.4"/>
			<!-- Network nodes -->
			<circle cx="160" cy="64"  r="5" fill="#0b1326" stroke="#4edea3" stroke-width="2"/>
			<circle cx="160" cy="64"  r="10" fill="none" stroke="#4edea3" stroke-width="1" opacity="0.3"/>
			<circle cx="320" cy="128" r="5" fill="#0b1326" stroke="#bcc7de" stroke-width="2"/>
			<circle cx="480" cy="64"  r="5" fill="#0b1326" stroke="#4edea3" stroke-width="2"/>
			<circle cx="480" cy="64"  r="10" fill="none" stroke="#4edea3" stroke-width="1" opacity="0.3"/>
			<circle cx="640" cy="128" r="5" fill="#0b1326" stroke="#bcc7de" stroke-width="2"/>
			<circle cx="800" cy="64"  r="5" fill="#0b1326" stroke="#4edea3" stroke-width="2"/>
			<circle cx="160" cy="192" r="4" fill="#0b1326" stroke="#768197" stroke-width="1.5"/>
			<circle cx="640" cy="192" r="4" fill="#0b1326" stroke="#768197" stroke-width="1.5"/>
		</svg>
		<!-- Glow accents -->
		<div class="absolute" style="top:-40px;left:10%;width:300px;height:300px;border-radius:50%;background:radial-gradient(circle,rgba(78,222,163,0.07) 0%,transparent 70%);pointer-events:none;"></div>
		<div class="absolute" style="top:-60px;right:15%;width:400px;height:400px;border-radius:50%;background:radial-gradient(circle,rgba(188,199,222,0.06) 0%,transparent 70%);pointer-events:none;"></div>
	</div>

	<!-- Fade overlay -->
	<div class="absolute inset-0" style="background:linear-gradient(to top,#0b1326 0%,transparent 60%);"></div>

	<!-- Bottom-left content -->
	<div class="absolute" style="bottom:2rem;left:2rem;">
		<div class="flex items-center gap-4 mb-2">
			<span class="flex h-3 w-3 relative">
				<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-tertiary" style="opacity:0.75;"></span>
				<span class="relative inline-flex rounded-full h-3 w-3 bg-tertiary"></span>
			</span>
			<h4 class="font-headline font-bold text-white" style="font-size:1.25rem;"><?php esc_html_e( 'Global Infrastructure Monitor', 'securewp-sentinel' ); ?></h4>
		</div>
		<p class="text-on-primary-container text-sm max-w-md"><?php esc_html_e( 'Real-time health telemetry across 14 global data centers. All systems operating within normal parameters.', 'securewp-sentinel' ); ?></p>
	</div>

	<!-- Top-right button -->
	<div class="absolute" style="top:2rem;right:2rem;">
		<button class="glass-panel px-6 py-3 rounded-xl flex items-center gap-2 font-bold text-white hover:bg-white/10 transition-colors" style="border:1px solid rgba(255,255,255,0.1);">
			<span class="material-symbols-outlined">map</span>
			<?php esc_html_e( 'Launch Visualizer', 'securewp-sentinel' ); ?>
		</button>
	</div>

</div>
