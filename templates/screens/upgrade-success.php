<?php
/**
 * Screen: Upgrade Success
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="min-h-[80vh] flex flex-col items-center justify-center relative overflow-hidden px-6">

	<!-- Atmospheric Background Elements -->
	<div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-primary/5 blur-[120px] rounded-full"></div>
	<div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-tertiary/5 blur-[120px] rounded-full"></div>

	<!-- Success Container -->
	<div class="max-w-4xl w-full flex flex-col items-center text-center space-y-12 z-10">

		<!-- Central Confirmation Hub -->
		<div class="relative">
			<div class="absolute inset-[-100px] pointer-events-none" style="background: radial-gradient(circle at center, rgba(78, 222, 163, 0.15) 0%, transparent 70%);"></div>
			<div class="w-24 h-24 bg-surface-container-highest rounded-xl flex items-center justify-center border border-tertiary/20 shadow-2xl relative">
				<span class="material-symbols-outlined text-6xl text-tertiary" style="font-variation-settings: 'FILL' 1;">verified</span>
			</div>
		</div>

		<div class="space-y-4">
			<h1 class="font-headline font-extrabold text-5xl md:text-6xl tracking-tight text-white uppercase">
				<?php esc_html_e( 'Upgrade Success', 'securewp-sentinel' ); ?>
			</h1>
			<p class="text-on-surface-variant text-lg max-w-2xl mx-auto font-medium">
				<?php esc_html_e( 'Your infrastructure is now fortified with Sentinel Protocol\'s elite security tier. You have taken a decisive step in securing the digital frontier.', 'securewp-sentinel' ); ?>
			</p>
		</div>

		<!-- Bento Grid: Newly Unlocked Features -->
		<div class="grid grid-cols-1 md:grid-cols-3 gap-4 w-full text-left">

			<!-- Feature 1: Auto-Patch -->
			<div class="bg-surface-container-low p-6 rounded-xl border border-outline-variant/10 group hover:border-tertiary/30 transition-all">
				<div class="flex items-center gap-3 mb-4">
					<span class="material-symbols-outlined text-tertiary">auto_fix_high</span>
					<span class="font-headline font-bold text-white tracking-wide uppercase text-xs"><?php esc_html_e( 'Active', 'securewp-sentinel' ); ?></span>
				</div>
				<h3 class="font-headline font-bold text-lg text-white mb-2"><?php esc_html_e( 'Auto-Patch Active', 'securewp-sentinel' ); ?></h3>
				<p class="text-on-surface-variant text-sm leading-relaxed">
					<?php esc_html_e( 'Zero-day vulnerabilities are now automatically remediated across your entire fleet without manual intervention.', 'securewp-sentinel' ); ?>
				</p>
			</div>

			<!-- Feature 2: High-Density Analytics -->
			<div class="bg-surface-container-low p-6 rounded-xl border border-outline-variant/10 group hover:border-primary/30 transition-all">
				<div class="flex items-center gap-3 mb-4">
					<span class="material-symbols-outlined text-primary">insights</span>
					<span class="font-headline font-bold text-white tracking-wide uppercase text-xs"><?php esc_html_e( 'Unlocked', 'securewp-sentinel' ); ?></span>
				</div>
				<h3 class="font-headline font-bold text-lg text-white mb-2"><?php esc_html_e( 'Advanced Insights', 'securewp-sentinel' ); ?></h3>
				<p class="text-on-surface-variant text-sm leading-relaxed">
					<?php esc_html_e( 'Deep-packet inspection metrics and predictive threat modeling are now feeding your dashboard in real-time.', 'securewp-sentinel' ); ?>
				</p>
			</div>

			<!-- Feature 3: Multi-Site Shield -->
			<div class="bg-surface-container-low p-6 rounded-xl border border-outline-variant/10 group hover:border-secondary/30 transition-all">
				<div class="flex items-center gap-3 mb-4">
					<span class="material-symbols-outlined text-secondary">language</span>
					<span class="font-headline font-bold text-white tracking-wide uppercase text-xs"><?php esc_html_e( 'Live', 'securewp-sentinel' ); ?></span>
				</div>
				<h3 class="font-headline font-bold text-lg text-white mb-2"><?php esc_html_e( 'Multi-Site Shield', 'securewp-sentinel' ); ?></h3>
				<p class="text-on-surface-variant text-sm leading-relaxed">
					<?php esc_html_e( 'Layer 7 DDoS protection is now deployed at every edge node in your global network architecture.', 'securewp-sentinel' ); ?>
				</p>
			</div>

		</div>

		<!-- Action Cluster -->
		<div class="flex flex-col sm:flex-row items-center gap-6 pt-4 w-full justify-center">
			<button class="swp-scan-trigger w-full sm:w-auto px-10 py-4 bg-gradient-to-br from-primary to-primary-container text-on-primary font-headline font-extrabold text-sm uppercase tracking-widest rounded-lg shadow-xl hover:scale-[1.02] active:scale-95 transition-all">
				<?php esc_html_e( 'Run Fleet-Wide Scan', 'securewp-sentinel' ); ?>
			</button>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=securewp-sentinel&screen=dashboard' ) ); ?>" class="w-full sm:w-auto px-10 py-4 bg-surface-container-highest text-primary font-headline font-extrabold text-sm uppercase tracking-widest rounded-lg hover:bg-surface-bright transition-all text-center no-underline">
				<?php esc_html_e( 'Go to Dashboard', 'securewp-sentinel' ); ?>
			</a>
		</div>

		<!-- Status Acknowledgement -->
		<div class="pt-8 border-t border-outline-variant/10 w-full flex flex-col md:flex-row items-center justify-between gap-4">
			<div class="flex items-center gap-4">
				<div class="w-10 h-10 rounded-full bg-surface-variant flex items-center justify-center overflow-hidden">
					<span class="material-symbols-outlined text-primary">person</span>
				</div>
				<div class="text-left">
					<p class="text-xs font-headline font-bold text-white tracking-wider uppercase"><?php esc_html_e( 'Lead Architect', 'securewp-sentinel' ); ?></p>
					<p class="text-sm text-on-surface-variant"><?php esc_html_e( 'System integrity verified by Sentinel Core.', 'securewp-sentinel' ); ?></p>
				</div>
			</div>
			<div class="flex items-center gap-6">
				<div class="text-right hidden md:block">
					<p class="text-[10px] font-headline font-bold text-on-primary-container tracking-[0.2em] uppercase"><?php esc_html_e( 'Security Clearance', 'securewp-sentinel' ); ?></p>
					<p class="text-sm font-mono text-tertiary">LVL_09_PROTOCOL_ACTIVE</p>
				</div>
				<span class="material-symbols-outlined text-outline-variant text-4xl">fingerprint</span>
			</div>
		</div>

	</div>

	<!-- Decorative Tech Texture -->
	<div class="absolute inset-0 opacity-[0.03] pointer-events-none select-none overflow-hidden">
		<div class="grid grid-cols-12 gap-4 w-full h-full p-4">
			<?php for ( $i = 0; $i < 12; $i++ ) : ?>
			<div class="border-l border-white h-full"></div>
			<?php endfor; ?>
		</div>
	</div>

</div>
