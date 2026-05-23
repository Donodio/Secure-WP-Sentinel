<?php
/**
 * Screen: Downgrade Warning
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="min-h-[80vh] flex items-center justify-center p-6 md:p-12">
	<div class="max-w-4xl w-full grid grid-cols-1 md:grid-cols-12 gap-8 items-start">

		<!-- Left Column: High Stakes Message -->
		<div class="md:col-span-7 space-y-8">

			<div>
				<span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-error-container/20 border border-error/20 text-error text-xs font-bold uppercase tracking-widest mb-4">
					<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">warning</span>
					<?php esc_html_e( 'Downgrade Warning', 'securewp-sentinel' ); ?>
				</span>

				<h1 class="font-headline text-4xl md:text-5xl font-extrabold text-white tracking-tight leading-tight mb-4">
					<?php esc_html_e( 'Are you sure you want to leave the Digital Bastion?', 'securewp-sentinel' ); ?>
				</h1>

				<p class="text-on-surface-variant text-lg leading-relaxed max-w-lg">
					<?php
					printf(
						/* translators: %s: plan name */
						esc_html__( 'Downgrading to the %s will dismantle your advanced security infrastructure and expose your fleet to automated threats.', 'securewp-sentinel' ),
						'<span class="text-white font-semibold">' . esc_html__( 'Starter Plan', 'securewp-sentinel' ) . '</span>'
					);
					?>
				</p>
			</div>

			<!-- Features You Will Lose -->
			<?php
			$swp_lost_features = array(
				array(
					'icon'  => 'auto_fix_high',
					'title' => __( 'Auto-Patching', 'securewp-sentinel' ),
					'desc'  => __( 'Vulnerabilities will no longer be sealed automatically. Manual intervention required.', 'securewp-sentinel' ),
				),
				array(
					'icon'  => 'dashboard_customize',
					'title' => __( 'Agency Dashboard', 'securewp-sentinel' ),
					'desc'  => __( 'Centralized control for multiple client sites will be permanently disabled.', 'securewp-sentinel' ),
				),
				array(
					'icon'  => 'history_edu',
					'title' => __( '365-Day Logs', 'securewp-sentinel' ),
					'desc'  => __( 'Audit trails will be purged after 24 hours, hindering forensic investigations.', 'securewp-sentinel' ),
				),
				array(
					'icon'  => 'support_agent',
					'title' => __( 'Priority Support', 'securewp-sentinel' ),
					'desc'  => __( 'Access to our elite security engineering team will be restricted.', 'securewp-sentinel' ),
				),
			);
			?>
			<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
				<?php foreach ( $swp_lost_features as $swp_feat ) : ?>
				<div class="p-6 rounded-xl bg-surface-container-low border-l-2 border-error/40 flex flex-col gap-3">
					<span class="material-symbols-outlined text-error"><?php echo esc_html( $swp_feat['icon'] ); ?></span>
					<h3 class="font-headline text-white font-bold text-base"><?php echo esc_html( $swp_feat['title'] ); ?></h3>
					<p class="text-on-surface-variant text-sm"><?php echo esc_html( $swp_feat['desc'] ); ?></p>
				</div>
				<?php endforeach; ?>
			</div>

		</div>

		<!-- Right Column: Destructive Actions & Summary -->
		<div class="md:col-span-5 space-y-6">

			<div class="glass-panel p-8 rounded-xl border border-white/5 shadow-2xl relative overflow-hidden">
				<!-- Atmospheric Glow -->
				<div class="absolute -top-24 -right-24 w-48 h-48 bg-error/10 blur-[100px] rounded-full"></div>

				<h2 class="font-headline text-xl text-white font-bold mb-6 flex items-center gap-2">
					<span class="material-symbols-outlined text-on-surface-variant">analytics</span>
					<?php esc_html_e( 'Impact Summary', 'securewp-sentinel' ); ?>
				</h2>

				<div class="space-y-6 relative z-10">
					<div class="flex justify-between items-center py-4 border-b border-outline-variant/20">
						<div>
							<p class="text-xs text-on-surface-variant uppercase tracking-widest font-bold"><?php esc_html_e( 'Current Fleet', 'securewp-sentinel' ); ?></p>
							<p class="text-lg text-white font-semibold"><?php esc_html_e( '12 Active Sites', 'securewp-sentinel' ); ?></p>
						</div>
						<span class="material-symbols-outlined text-on-surface-variant">arrow_forward</span>
						<div class="text-right">
							<p class="text-xs text-error uppercase tracking-widest font-bold"><?php esc_html_e( 'Reduced To', 'securewp-sentinel' ); ?></p>
							<p class="text-lg text-error font-bold"><?php esc_html_e( '1 Site Only', 'securewp-sentinel' ); ?></p>
						</div>
					</div>

					<div class="bg-surface-container-highest/40 p-4 rounded-lg">
						<p class="text-sm text-on-surface leading-relaxed">
							<strong class="text-error"><?php esc_html_e( 'Warning:', 'securewp-sentinel' ); ?></strong>
							<?php esc_html_e( '11 sites will be disconnected from the Sentinel Protocol. Security scans, firewall rules, and malware protection will cease immediately on those domains.', 'securewp-sentinel' ); ?>
						</p>
					</div>

					<div class="space-y-4 pt-4">
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=securewp-sentinel&screen=billing' ) ); ?>" class="w-full py-4 px-6 rounded-lg bg-gradient-to-br from-primary to-primary-container text-on-primary font-bold text-sm tracking-wide shadow-lg hover:scale-[1.02] active:scale-95 transition-all flex justify-center items-center gap-2 no-underline">
							<span class="material-symbols-outlined">shield</span>
							<?php esc_html_e( 'Keep My Enterprise Plan', 'securewp-sentinel' ); ?>
						</a>
						<button class="w-full py-4 px-6 rounded-lg border border-error/30 text-error font-semibold text-sm hover:bg-error/5 transition-colors flex justify-center items-center gap-2">
							<span class="material-symbols-outlined">no_encryption</span>
							<?php esc_html_e( 'Confirm Downgrade', 'securewp-sentinel' ); ?>
						</button>
					</div>

					<p class="text-center text-xs text-on-surface-variant px-4">
						<?php esc_html_e( 'By confirming, you acknowledge the immediate loss of all premium protection features and data retention.', 'securewp-sentinel' ); ?>
					</p>
				</div>
			</div>

			<!-- Secondary Trust Element -->
			<div class="p-6 rounded-xl bg-surface-container-low/50 flex items-center gap-4">
				<div class="w-12 h-12 rounded-full bg-surface-container-highest flex items-center justify-center flex-shrink-0">
					<span class="material-symbols-outlined text-primary">support_agent</span>
				</div>
				<div>
					<p class="text-sm text-white font-medium"><?php esc_html_e( 'Have questions?', 'securewp-sentinel' ); ?></p>
					<p class="text-xs text-on-surface-variant"><?php esc_html_e( 'Talk to a security architect before you leave.', 'securewp-sentinel' ); ?></p>
					<a class="text-xs text-primary font-bold uppercase tracking-tighter mt-1 inline-block hover:underline" href="#"><?php esc_html_e( 'Start Consultation', 'securewp-sentinel' ); ?></a>
				</div>
			</div>

		</div>
	</div>
</div>
