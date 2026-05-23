<?php
/**
 * Screen: Alerts Feed — Security Timeline
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<!-- ── Page Header ────────────────────────────────────────────────────────── -->
<div class="flex justify-between items-end">
	<div class="space-y-1">
		<h2 class="font-headline font-extrabold text-on-surface tracking-tight" style="font-size:2.25rem;"><?php esc_html_e( 'Security Timeline', 'securewp-sentinel' ); ?></h2>
		<p class="text-sm text-on-surface-variant"><?php esc_html_e( 'Real-time surveillance of network integrity and threat vectors.', 'securewp-sentinel' ); ?></p>
	</div>
	<div class="flex items-center gap-3">
		<button class="flex items-center gap-2 px-4 py-2 rounded-lg bg-surface-container-low text-xs font-semibold hover:bg-surface-container-high transition-colors text-error" style="border:1px solid rgba(255,180,171,0.2);">
			<span class="material-symbols-outlined" style="font-size:18px;">delete_sweep</span>
			<?php esc_html_e( 'Clear All', 'securewp-sentinel' ); ?>
		</button>
	</div>
</div>

<!-- ── Filters & Controls ─────────────────────────────────────────────────── -->
<div class="flex flex-wrap gap-4 items-center justify-between bg-surface-container-low p-4 rounded-xl shadow-sm">
	<div class="flex items-center gap-2">
		<button class="px-4 py-1.5 rounded-full bg-error-container text-on-error-container text-xs font-bold flex items-center gap-2" style="border:1px solid rgba(255,180,171,0.2);">
			<span class="w-1.5 h-1.5 rounded-full bg-error animate-pulse"></span>
			<?php esc_html_e( 'Critical (12)', 'securewp-sentinel' ); ?>
		</button>
		<button class="px-4 py-1.5 rounded-full bg-surface-container-highest text-on-surface-variant text-xs font-bold flex items-center gap-2 transition-all" style="border:1px solid rgba(69,70,77,0.1);" onmouseover="this.style.borderColor='rgba(245,158,11,0.3)';this.style.color='#f59e0b';" onmouseout="this.style.borderColor='rgba(69,70,77,0.1)';this.style.color='';">
			<span class="w-1.5 h-1.5 rounded-full" style="background:#f59e0b;flex-shrink:0;"></span>
			<?php esc_html_e( 'Warning (28)', 'securewp-sentinel' ); ?>
		</button>
		<button class="px-4 py-1.5 rounded-full bg-surface-container-highest text-on-surface-variant text-xs font-bold flex items-center gap-2" style="border:1px solid rgba(69,70,77,0.1);">
			<span class="w-1.5 h-1.5 rounded-full bg-tertiary" style="flex-shrink:0;"></span>
			<?php esc_html_e( 'Resolved (142)', 'securewp-sentinel' ); ?>
		</button>
	</div>
	<div class="flex items-center gap-4">
		<div class="flex rounded-lg bg-surface-container overflow-hidden p-1">
			<button class="px-3 py-1 text-[10px] font-bold uppercase tracking-wider bg-surface-container-highest text-primary rounded-md"><?php esc_html_e( 'Live', 'securewp-sentinel' ); ?></button>
			<button class="px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-on-primary-container"><?php esc_html_e( 'History', 'securewp-sentinel' ); ?></button>
		</div>
		<button class="text-on-primary-container hover:text-primary transition-colors">
			<span class="material-symbols-outlined">filter_list</span>
		</button>
	</div>
</div>

<!-- ── Alerts Feed ────────────────────────────────────────────────────────── -->
<div class="space-y-3 pr-2" style="overflow-y:auto;max-height:480px;">

	<!-- Critical: SQL Injection -->
	<div class="group relative flex items-center gap-6 p-5 bg-surface-container-low hover:bg-surface-container-high transition-all rounded-xl" style="border-left:4px solid #ffb4ab;">
		<div class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-lg bg-error-container/30 text-error">
			<span class="material-symbols-outlined" style="font-size:26px;font-variation-settings:'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 24;">dangerous</span>
		</div>
		<div class="flex-1 grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
			<div class="md:col-span-4 space-y-0.5">
				<h4 class="font-bold text-on-surface text-base tracking-tight"><?php esc_html_e( 'SQL Injection Attempt', 'securewp-sentinel' ); ?></h4>
				<p class="text-xs text-on-surface-variant" style="overflow:hidden;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;"><?php esc_html_e( 'Malicious Payload Blocked at API entry point /v1/auth', 'securewp-sentinel' ); ?></p>
			</div>
			<div class="md:col-span-3">
				<span class="text-[10px] uppercase tracking-widest text-on-primary-container font-bold block"><?php esc_html_e( 'Source Node', 'securewp-sentinel' ); ?></span>
				<span class="text-sm text-on-surface" style="font-family:monospace;">192.168.1.254 <span class="text-tertiary" style="font-size:10px;opacity:0.5;">(<?php esc_html_e( 'Blocked', 'securewp-sentinel' ); ?>)</span></span>
			</div>
			<div class="md:col-span-3">
				<span class="text-[10px] uppercase tracking-widest text-on-primary-container font-bold block"><?php esc_html_e( 'Time Triggered', 'securewp-sentinel' ); ?></span>
				<span class="text-sm text-on-surface-variant" style="font-style:italic;"><?php esc_html_e( '2 minutes ago', 'securewp-sentinel' ); ?></span>
			</div>
			<div class="md:col-span-2 flex justify-end">
				<button class="p-2 rounded-lg hover:bg-surface-container-highest transition-all text-on-primary-container" style="opacity:0;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0'">
					<span class="material-symbols-outlined">more_vert</span>
				</button>
			</div>
		</div>
	</div>

	<!-- Warning: Brute Force -->
	<div class="group relative flex items-center gap-6 p-5 bg-surface-container-low hover:bg-surface-container-high transition-all rounded-xl" style="border-left:4px solid #f59e0b;">
		<div class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-lg text-yellow-500" style="background:rgba(245,158,11,0.1);">
			<span class="material-symbols-outlined" style="font-size:26px;font-variation-settings:'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 24;color:#f59e0b;">warning</span>
		</div>
		<div class="flex-1 grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
			<div class="md:col-span-4 space-y-0.5">
				<h4 class="font-bold text-on-surface text-base tracking-tight"><?php esc_html_e( 'Brute Force Detected', 'securewp-sentinel' ); ?></h4>
				<p class="text-xs text-on-surface-variant" style="overflow:hidden;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;"><?php esc_html_e( 'Multiple failed SSH login attempts detected on staging', 'securewp-sentinel' ); ?></p>
			</div>
			<div class="md:col-span-3">
				<span class="text-[10px] uppercase tracking-widest text-on-primary-container font-bold block"><?php esc_html_e( 'Source Node', 'securewp-sentinel' ); ?></span>
				<span class="text-sm text-on-surface" style="font-family:monospace;">45.23.112.89 <span style="font-size:10px;opacity:0.5;color:#f59e0b;">(<?php esc_html_e( 'Throttled', 'securewp-sentinel' ); ?>)</span></span>
			</div>
			<div class="md:col-span-3">
				<span class="text-[10px] uppercase tracking-widest text-on-primary-container font-bold block"><?php esc_html_e( 'Time Triggered', 'securewp-sentinel' ); ?></span>
				<span class="text-sm text-on-surface-variant" style="font-style:italic;"><?php esc_html_e( '14 minutes ago', 'securewp-sentinel' ); ?></span>
			</div>
			<div class="md:col-span-2 flex justify-end">
				<button class="p-2 rounded-lg hover:bg-surface-container-highest transition-all text-on-primary-container" style="opacity:0;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0'">
					<span class="material-symbols-outlined">more_vert</span>
				</button>
			</div>
		</div>
	</div>

	<!-- Critical: Unauthorized Data Export (zebra) -->
	<div class="group relative flex items-center gap-6 p-5 hover:bg-surface-container-high transition-all rounded-xl" style="background:rgba(6,14,32,0.5);border-left:4px solid #ffb4ab;">
		<div class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-lg bg-error-container/30 text-error">
			<span class="material-symbols-outlined" style="font-size:26px;font-variation-settings:'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 24;">gpp_bad</span>
		</div>
		<div class="flex-1 grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
			<div class="md:col-span-4 space-y-0.5">
				<h4 class="font-bold text-on-surface text-base tracking-tight"><?php esc_html_e( 'Unauthorized Data Export', 'securewp-sentinel' ); ?></h4>
				<p class="text-xs text-on-surface-variant" style="overflow:hidden;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;"><?php esc_html_e( 'Abnormal egress traffic volume detected from DB-Cluster-02', 'securewp-sentinel' ); ?></p>
			</div>
			<div class="md:col-span-3">
				<span class="text-[10px] uppercase tracking-widest text-on-primary-container font-bold block"><?php esc_html_e( 'Source Node', 'securewp-sentinel' ); ?></span>
				<span class="text-sm text-on-surface" style="font-family:monospace;">10.0.4.12 <span class="text-error" style="font-size:10px;opacity:0.5;">(<?php esc_html_e( 'Isolated', 'securewp-sentinel' ); ?>)</span></span>
			</div>
			<div class="md:col-span-3">
				<span class="text-[10px] uppercase tracking-widest text-on-primary-container font-bold block"><?php esc_html_e( 'Time Triggered', 'securewp-sentinel' ); ?></span>
				<span class="text-sm text-on-surface-variant" style="font-style:italic;"><?php esc_html_e( '38 minutes ago', 'securewp-sentinel' ); ?></span>
			</div>
			<div class="md:col-span-2 flex justify-end">
				<button class="p-2 rounded-lg hover:bg-surface-container-highest transition-all text-on-primary-container" style="opacity:0;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0'">
					<span class="material-symbols-outlined">more_vert</span>
				</button>
			</div>
		</div>
	</div>

	<!-- Warning: SSL Certificate Expiry -->
	<div class="group relative flex items-center gap-6 p-5 bg-surface-container-low hover:bg-surface-container-high transition-all rounded-xl" style="border-left:4px solid #f59e0b;">
		<div class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-lg" style="background:rgba(245,158,11,0.1);">
			<span class="material-symbols-outlined" style="font-size:26px;font-variation-settings:'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 24;color:#f59e0b;">report_problem</span>
		</div>
		<div class="flex-1 grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
			<div class="md:col-span-4 space-y-0.5">
				<h4 class="font-bold text-on-surface text-base tracking-tight"><?php esc_html_e( 'SSL Certificate Expiry', 'securewp-sentinel' ); ?></h4>
				<p class="text-xs text-on-surface-variant" style="overflow:hidden;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;"><?php esc_html_e( 'Production SSL for *.domain.com expires in 48 hours', 'securewp-sentinel' ); ?></p>
			</div>
			<div class="md:col-span-3">
				<span class="text-[10px] uppercase tracking-widest text-on-primary-container font-bold block"><?php esc_html_e( 'Source Node', 'securewp-sentinel' ); ?></span>
				<span class="text-sm text-on-surface" style="font-family:monospace;">N/A <span class="text-on-primary-container" style="font-size:10px;opacity:0.5;">(Cloudflare)</span></span>
			</div>
			<div class="md:col-span-3">
				<span class="text-[10px] uppercase tracking-widest text-on-primary-container font-bold block"><?php esc_html_e( 'Time Triggered', 'securewp-sentinel' ); ?></span>
				<span class="text-sm text-on-surface-variant" style="font-style:italic;"><?php esc_html_e( '1 hour ago', 'securewp-sentinel' ); ?></span>
			</div>
			<div class="md:col-span-2 flex justify-end">
				<button class="p-2 rounded-lg hover:bg-surface-container-highest transition-all text-on-primary-container" style="opacity:0;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0'">
					<span class="material-symbols-outlined">more_vert</span>
				</button>
			</div>
		</div>
	</div>

	<!-- Critical: Malware Signature (zebra) -->
	<div class="group relative flex items-center gap-6 p-5 hover:bg-surface-container-high transition-all rounded-xl" style="background:rgba(6,14,32,0.5);border-left:4px solid #ffb4ab;">
		<div class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-lg bg-error-container/30 text-error">
			<span class="material-symbols-outlined" style="font-size:26px;font-variation-settings:'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 24;">security_update_warning</span>
		</div>
		<div class="flex-1 grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
			<div class="md:col-span-4 space-y-0.5">
				<h4 class="font-bold text-on-surface text-base tracking-tight"><?php esc_html_e( 'Malware Signature Match', 'securewp-sentinel' ); ?></h4>
				<p class="text-xs text-on-surface-variant" style="overflow:hidden;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;"><?php esc_html_e( 'Known Cobalt Strike beacon signature detected in memory dump', 'securewp-sentinel' ); ?></p>
			</div>
			<div class="md:col-span-3">
				<span class="text-[10px] uppercase tracking-widest text-on-primary-container font-bold block"><?php esc_html_e( 'Source Node', 'securewp-sentinel' ); ?></span>
				<span class="text-sm text-on-surface" style="font-family:monospace;">172.16.0.44 <span class="text-error" style="font-size:10px;opacity:0.5;">(<?php esc_html_e( 'Critical', 'securewp-sentinel' ); ?>)</span></span>
			</div>
			<div class="md:col-span-3">
				<span class="text-[10px] uppercase tracking-widest text-on-primary-container font-bold block"><?php esc_html_e( 'Time Triggered', 'securewp-sentinel' ); ?></span>
				<span class="text-sm text-on-surface-variant" style="font-style:italic;"><?php esc_html_e( '3 hours ago', 'securewp-sentinel' ); ?></span>
			</div>
			<div class="md:col-span-2 flex justify-end">
				<button class="p-2 rounded-lg hover:bg-surface-container-highest transition-all text-on-primary-container" style="opacity:0;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0'">
					<span class="material-symbols-outlined">more_vert</span>
				</button>
			</div>
		</div>
	</div>

</div>

<!-- ── Stats Summary ──────────────────────────────────────────────────────── -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-8" style="border-top:1px solid rgba(69,70,77,0.1);">

	<div class="bg-surface-container-low p-6 rounded-xl flex items-center justify-between" style="border-bottom:2px solid rgba(255,180,171,0.5);">
		<div>
			<p class="text-[10px] uppercase tracking-widest font-bold text-on-primary-container mb-1"><?php esc_html_e( 'Mean Time to Detection', 'securewp-sentinel' ); ?></p>
			<h3 class="text-2xl font-headline font-bold text-on-surface">1.2s</h3>
		</div>
		<div class="p-3 rounded-lg bg-surface-container-highest">
			<span class="material-symbols-outlined text-error">speed</span>
		</div>
	</div>

	<div class="bg-surface-container-low p-6 rounded-xl flex items-center justify-between" style="border-bottom:2px solid rgba(78,222,163,0.5);">
		<div>
			<p class="text-[10px] uppercase tracking-widest font-bold text-on-primary-container mb-1"><?php esc_html_e( 'Auto-Remediated', 'securewp-sentinel' ); ?></p>
			<h3 class="text-2xl font-headline font-bold text-on-surface">94.2%</h3>
		</div>
		<div class="p-3 rounded-lg bg-surface-container-highest">
			<span class="material-symbols-outlined text-tertiary">auto_awesome</span>
		</div>
	</div>

	<div class="bg-surface-container-low p-6 rounded-xl flex items-center justify-between" style="border-bottom:2px solid rgba(188,199,222,0.5);">
		<div>
			<p class="text-[10px] uppercase tracking-widest font-bold text-on-primary-container mb-1"><?php esc_html_e( 'Total Scan Depth', 'securewp-sentinel' ); ?></p>
			<h3 class="text-2xl font-headline font-bold text-on-surface">4.2 PB</h3>
		</div>
		<div class="p-3 rounded-lg bg-surface-container-highest">
			<span class="material-symbols-outlined text-primary">database</span>
		</div>
	</div>

</div>

<!-- ── Deploy Lockdown FAB ─────────────────────────────────────────────────── -->
<button id="swp-lockdown-fab" class="fixed flex items-center justify-center text-on-primary shadow-xl active:scale-95 transition-all overflow-hidden px-4" style="bottom:2rem;right:2rem;width:3.5rem;height:3.5rem;border-radius:9999px;background:linear-gradient(135deg,#bcc7de 0%,#0c1829 100%);white-space:nowrap;" onmouseover="this.style.width='12rem'" onmouseout="this.style.width='3.5rem'">
	<span class="material-symbols-outlined" style="flex-shrink:0;">emergency_share</span>
	<span id="swp-fab-label" class="ml-2 font-bold text-xs uppercase tracking-widest" style="opacity:0;transition:opacity 0.2s;" onmouseover="document.getElementById('swp-fab-label').style.opacity='1'" onmouseout="document.getElementById('swp-fab-label').style.opacity='0'"><?php esc_html_e( 'Deploy Lockdown', 'securewp-sentinel' ); ?></span>
</button>
<script>
(function(){
	var fab = document.getElementById('swp-lockdown-fab');
	var lbl = document.getElementById('swp-fab-label');
	if(!fab||!lbl) return;
	fab.addEventListener('mouseenter', function(){ fab.style.width='12rem'; lbl.style.opacity='1'; });
	fab.addEventListener('mouseleave', function(){ fab.style.width='3.5rem'; lbl.style.opacity='0'; });
})();
</script>
