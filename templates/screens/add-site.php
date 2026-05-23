<?php
/**
 * Screen: Add New Site (Agency)
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ── Agency Gate: show locked-feature overlay for non-agency users ── */
if ( function_exists( 'securewp_sentinel_tier_has_access' ) && ! securewp_sentinel_tier_has_access( 'agency' ) ) {
	$swp_locked_title    = __( 'Add New Site — Agency', 'securewp-sentinel' );
	$swp_locked_subtitle = __( 'Site onboarding with URL input, API key generation, connection verification, and initial scan trigger.', 'securewp-sentinel' );
	$swp_locked_unlock   = __( 'site onboarding', 'securewp-sentinel' );
	include __DIR__ . '/locked-feature.php';
	return;
}

$swp_steps = array(
	array( 'num' => 1, 'label' => __( 'Identify', 'securewp-sentinel' ), 'active' => true ),
	array( 'num' => 2, 'label' => __( 'Configure', 'securewp-sentinel' ), 'active' => false ),
	array( 'num' => 3, 'label' => __( 'Verify', 'securewp-sentinel' ), 'active' => false ),
);
?>

<div class="flex items-center justify-center px-4 py-12 relative overflow-hidden min-h-[80vh]">

	<!-- Atmospheric Background Elements -->
	<div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-secondary-container opacity-[0.03] blur-[120px] rounded-full"></div>
	<div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-tertiary-fixed-dim opacity-[0.03] blur-[120px] rounded-full"></div>

	<div class="w-full max-w-2xl z-10">

		<!-- Back Action -->
		<div class="mb-8">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=securewp-sentinel&screen=multi-site-dashboard' ) ); ?>" class="flex items-center text-on-surface-variant hover:text-primary transition-colors group no-underline">
				<span class="material-symbols-outlined mr-2 group-hover:-translate-x-1 transition-transform">arrow_back</span>
				<span class="font-body text-sm font-medium"><?php esc_html_e( 'Return to Sites Inventory', 'securewp-sentinel' ); ?></span>
			</a>
		</div>

		<div class="space-y-1">
			<h1 class="text-4xl font-headline font-extrabold tracking-tight text-on-surface"><?php esc_html_e( 'Initialize New Asset', 'securewp-sentinel' ); ?></h1>
			<p class="text-on-surface-variant font-body"><?php esc_html_e( 'Deploy Sentinel Protocol to a new WordPress environment.', 'securewp-sentinel' ); ?></p>
		</div>

		<!-- Wizard Progress Header -->
		<div class="mt-12 mb-10">
			<div class="flex items-center justify-between relative">
				<!-- Progress Line -->
				<div class="absolute top-1/2 left-0 w-full h-[2px] bg-surface-container-highest -translate-y-1/2 z-0"></div>
				<div class="absolute top-1/2 left-0 w-1/3 h-[2px] bg-primary -translate-y-1/2 z-0"></div>

				<?php foreach ( $swp_steps as $swp_step ) : ?>
				<div class="z-10 flex flex-col items-center">
					<?php if ( $swp_step['active'] ) : ?>
					<div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold shadow-[0_0_20px_rgba(188,199,222,0.3)]"><?php echo esc_html( $swp_step['num'] ); ?></div>
					<span class="mt-2 text-xs font-label font-bold text-primary uppercase tracking-widest"><?php echo esc_html( $swp_step['label'] ); ?></span>
					<?php else : ?>
					<div class="w-10 h-10 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-bold"><?php echo esc_html( $swp_step['num'] ); ?></div>
					<span class="mt-2 text-xs font-label font-medium text-on-surface-variant uppercase tracking-widest"><?php echo esc_html( $swp_step['label'] ); ?></span>
					<?php endif; ?>
				</div>
				<?php endforeach; ?>
			</div>
		</div>

		<!-- Step Content: Wizard Step 1 -->
		<div class="bg-surface-container-low rounded-xl p-8 lg:p-10 shadow-2xl space-y-8">
			<div class="space-y-2">
				<h2 class="text-xl font-headline font-bold text-primary"><?php esc_html_e( 'Step 1: Domain Discovery', 'securewp-sentinel' ); ?></h2>
				<p class="text-sm text-on-surface-variant"><?php esc_html_e( 'Provide the target WordPress URL or an existing Sentinel API key to begin the automated scan.', 'securewp-sentinel' ); ?></p>
			</div>

			<div class="space-y-6">
				<!-- URL Input Group -->
				<div class="space-y-3">
					<label class="block text-xs font-bold text-on-surface-variant uppercase tracking-widest" for="swp-site-url"><?php esc_html_e( 'Site URL / Endpoint', 'securewp-sentinel' ); ?></label>
					<div class="relative group">
						<div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-on-surface-variant">
							<span class="material-symbols-outlined text-lg">language</span>
						</div>
						<input class="w-full bg-surface-container-lowest border-none rounded-lg py-4 pl-12 pr-4 text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all placeholder:text-outline/50 font-body" id="swp-site-url" placeholder="<?php esc_attr_e( 'https://agency-client-site.com', 'securewp-sentinel' ); ?>" type="text" />
					</div>
					<div class="flex items-center text-xs text-tertiary gap-1 pl-1">
						<span class="material-symbols-outlined text-xs">check_circle</span>
						<span><?php esc_html_e( 'Secure SSL protocol detected', 'securewp-sentinel' ); ?></span>
					</div>
				</div>

				<div class="flex items-center py-2">
					<div class="flex-grow h-px bg-gradient-to-r from-transparent via-surface-container-highest to-transparent"></div>
					<span class="px-4 text-[10px] font-black text-outline uppercase tracking-[0.2em]"><?php esc_html_e( 'OR', 'securewp-sentinel' ); ?></span>
					<div class="flex-grow h-px bg-gradient-to-r from-transparent via-surface-container-highest to-transparent"></div>
				</div>

				<!-- API Key Input Group -->
				<div class="space-y-3">
					<label class="block text-xs font-bold text-on-surface-variant uppercase tracking-widest" for="swp-api-key"><?php esc_html_e( 'Agency API Key (Optional)', 'securewp-sentinel' ); ?></label>
					<div class="relative group">
						<div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-on-surface-variant">
							<span class="material-symbols-outlined text-lg">vpn_key</span>
						</div>
						<input class="w-full bg-surface-container-lowest border-none rounded-lg py-4 pl-12 pr-4 text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all placeholder:text-outline/50 font-body" id="swp-api-key" placeholder="•••• •••• •••• ••••" type="password" />
						<button class="absolute inset-y-0 right-0 pr-4 flex items-center text-outline hover:text-primary transition-colors" type="button">
							<span class="material-symbols-outlined">visibility</span>
						</button>
					</div>
					<p class="text-[11px] text-on-surface-variant/70 italic"><?php esc_html_e( 'Use an Agency API Key to bypass manual plugin installation on the target site.', 'securewp-sentinel' ); ?></p>
				</div>
			</div>

			<!-- Action Footer -->
			<div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
				<div class="flex items-center gap-4">
					<div class="flex -space-x-2">
						<div class="w-8 h-8 rounded-full border-2 border-surface bg-surface-container-high flex items-center justify-center">
							<span class="material-symbols-outlined text-primary text-sm">public</span>
						</div>
						<div class="w-8 h-8 rounded-full border-2 border-surface bg-surface-container-high flex items-center justify-center">
							<span class="material-symbols-outlined text-primary text-sm">shield</span>
						</div>
					</div>
					<span class="text-xs text-on-surface-variant font-medium"><?php esc_html_e( 'Ready for validation...', 'securewp-sentinel' ); ?></span>
				</div>
				<button class="w-full sm:w-auto px-8 py-4 rounded-lg bg-gradient-to-br from-primary to-primary-container text-on-primary font-headline font-bold text-sm shadow-xl shadow-primary/10 hover:shadow-primary/20 hover:-translate-y-0.5 active:translate-y-0 active:scale-95 transition-all flex items-center justify-center">
					<?php esc_html_e( 'Analyze Connection', 'securewp-sentinel' ); ?>
					<span class="material-symbols-outlined ml-2 text-lg">bolt</span>
				</button>
			</div>
		</div>

		<!-- Info Panel -->
		<div class="mt-8 flex items-start gap-4 p-4 rounded-lg bg-surface-container-low">
			<div class="w-1 self-stretch rounded-full bg-secondary flex-shrink-0"></div>
			<span class="material-symbols-outlined text-secondary mt-0.5">info</span>
			<div>
				<h4 class="text-sm font-bold text-on-surface"><?php esc_html_e( 'Pro-Tip for Agencies', 'securewp-sentinel' ); ?></h4>
				<p class="text-xs text-on-surface-variant mt-1 leading-relaxed">
					<?php
					printf(
						esc_html__( 'You can bulk-import up to 50 sites simultaneously using a CSV manifest. %s', 'securewp-sentinel' ),
						'<a class="text-secondary hover:underline" href="#">' . esc_html__( 'Download Template', 'securewp-sentinel' ) . '</a>'
					);
					?>
				</p>
			</div>
		</div>

	</div>
</div>
