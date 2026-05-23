<?php
/**
 * Screen: Upgrade Modal
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$swp_benefits = array(
	array(
		'icon'  => 'auto_fix_high',
		'title' => __( 'Autonomous Neural Patching', 'securewp-sentinel' ),
		'desc'  => __( 'Self-healing vulnerability repair powered by real-time threat intelligence feeds.', 'securewp-sentinel' ),
	),
	array(
		'icon'  => 'radar',
		'title' => __( 'Zero-Day Deep Scanning', 'securewp-sentinel' ),
		'desc'  => __( 'Heuristic analysis detecting patterns of unknown exploits before they strike.', 'securewp-sentinel' ),
	),
	array(
		'icon'  => 'support_agent',
		'title' => __( 'Incident Response Priority', 'securewp-sentinel' ),
		'desc'  => __( 'Direct line to elite security engineers with 15-minute SLA guarantee.', 'securewp-sentinel' ),
	),
);
?>

<!-- Upgrade Modal Overlay -->
<div id="swp-upgrade-modal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6 lg:p-8 bg-surface/80 backdrop-blur-sm">
	<div class="relative w-full max-w-4xl glass-panel rounded-xl overflow-hidden flex flex-col md:flex-row" style="box-shadow: 0 0 40px rgba(188, 199, 222, 0.1);">

		<!-- Close Button -->
		<button class="swp-upgrade-modal-close absolute top-6 right-6 text-on-surface-variant hover:text-white transition-colors z-10">
			<span class="material-symbols-outlined">close</span>
		</button>

		<!-- Visual Left Column -->
		<div class="w-full md:w-5/12 relative min-h-[300px] md:min-h-full overflow-hidden bg-surface-container-lowest">
			<div class="absolute inset-0 flex items-center justify-center opacity-20">
				<span class="material-symbols-outlined text-[180px] text-primary" style="font-variation-settings: 'FILL' 1;">shield</span>
			</div>
			<div class="absolute inset-0 bg-gradient-to-t from-surface via-transparent to-transparent"></div>
			<div class="absolute bottom-8 left-8 right-8">
				<div class="inline-flex items-center px-3 py-1 bg-tertiary/10 text-tertiary rounded-full text-xs font-bold tracking-widest uppercase mb-4">
					<?php esc_html_e( 'Elite Security Tier', 'securewp-sentinel' ); ?>
				</div>
				<h2 class="font-headline text-3xl font-extrabold text-white leading-tight mb-4"><?php esc_html_e( 'Ascend to Absolute Protection', 'securewp-sentinel' ); ?></h2>
				<p class="font-body text-sm text-on-surface-variant leading-relaxed"><?php esc_html_e( 'Unlock the full defensive potential of Sentinel Protocol and safeguard your digital infrastructure.', 'securewp-sentinel' ); ?></p>
			</div>
		</div>

		<!-- Content Right Column -->
		<div class="w-full md:w-7/12 p-8 md:p-12 flex flex-col">
			<div class="flex items-center gap-2 mb-2">
				<span class="material-symbols-outlined text-tertiary" style="font-variation-settings: 'FILL' 1;">verified</span>
				<span class="font-label text-xs font-semibold text-tertiary tracking-widest uppercase"><?php esc_html_e( 'Join 50k+ secured sites', 'securewp-sentinel' ); ?></span>
			</div>

			<h3 class="font-headline text-xl text-on-surface mb-8"><?php esc_html_e( 'Premium Security Benefits', 'securewp-sentinel' ); ?></h3>

			<!-- Key Benefits -->
			<div class="space-y-6 mb-10">
				<?php foreach ( $swp_benefits as $swp_b ) : ?>
				<div class="flex items-start gap-5">
					<div class="w-10 h-10 shrink-0 flex items-center justify-center rounded-lg bg-surface-container-highest">
						<span class="material-symbols-outlined text-primary"><?php echo esc_html( $swp_b['icon'] ); ?></span>
					</div>
					<div>
						<h4 class="font-headline text-sm font-bold text-on-surface mb-1"><?php echo esc_html( $swp_b['title'] ); ?></h4>
						<p class="font-body text-xs text-on-surface-variant leading-relaxed"><?php echo esc_html( $swp_b['desc'] ); ?></p>
					</div>
				</div>
				<?php endforeach; ?>
			</div>

			<!-- CTA Section -->
			<div class="mt-auto pt-4 flex flex-col gap-4">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=securewp-sentinel&screen=checkout&plan=pro' ) ); ?>" class="w-full steel-gradient text-on-primary font-headline font-extrabold text-sm py-4 rounded-lg tracking-widest uppercase shadow-xl hover:brightness-110 active:scale-[0.98] transition-all flex items-center justify-center no-underline">
					<?php esc_html_e( 'Upgrade Now', 'securewp-sentinel' ); ?>
				</a>
				<p class="text-center text-[10px] text-[#45464d] uppercase tracking-[0.2em]">
					<?php esc_html_e( '7-Day Free Trial • Cancel Anytime • Secure Checkout', 'securewp-sentinel' ); ?>
				</p>
			</div>
		</div>

	</div>
</div>
