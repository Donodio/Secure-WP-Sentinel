<?php
/**
 * Screen: Locked Feature State
 *
 * Reusable locked-feature overlay. Can be included directly by a screen
 * template that wants to gate PRO/Agency content.
 *
 * Expected variables (set before including this template):
 *   $swp_locked_title    — Feature headline     (e.g. "Automated Patching Engine")
 *   $swp_locked_subtitle — Feature description   (1–2 sentences explaining the feature)
 *   $swp_locked_unlock   — Feature keyword        (inserted into the upgrade CTA copy)
 *
 * If the variables are NOT set, the template falls back to reading
 * $_GET['feature'] so it can still work as a standalone screen.
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ── Standalone fallback (when loaded as its own screen) ────────────── */
/* Ensure all expected variables have safe defaults. */
$swp_locked_title    = isset( $swp_locked_title )    ? $swp_locked_title    : '';
$swp_locked_subtitle = isset( $swp_locked_subtitle ) ? $swp_locked_subtitle : '';
$swp_locked_unlock   = isset( $swp_locked_unlock )   ? $swp_locked_unlock   : '';

if ( empty( $swp_locked_title ) ) {
	$swp_feature_name = isset( $_GET['feature'] ) ? sanitize_text_field( wp_unslash( $_GET['feature'] ) ) : 'auto-patch';

	$swp_locked_features = array(
		'auto-patch'     => array(
			'title'    => __( 'Automated Patching Engine', 'securewp-sentinel' ),
			'subtitle' => __( 'Configure Sentinel\'s deep-packet inspection and neural-auto-patching for mission-critical infrastructure.', 'securewp-sentinel' ),
			'unlock'   => __( 'deep-packet inspection', 'securewp-sentinel' ),
		),
		'alert-settings' => array(
			'title'    => __( 'Alert Settings — PRO', 'securewp-sentinel' ),
			'subtitle' => __( 'Hyper-granular alert routing with severity-based triggers across premium channels like SMS, Slack, and Voice.', 'securewp-sentinel' ),
			'unlock'   => __( 'custom alert routing', 'securewp-sentinel' ),
		),
		'advanced-scan'  => array(
			'title'    => __( 'Advanced Scan View — PRO', 'securewp-sentinel' ),
			'subtitle' => __( 'Deep scan configuration, scan type selection, and scheduling for real-time vulnerability intelligence.', 'securewp-sentinel' ),
			'unlock'   => __( 'advanced deep scanning', 'securewp-sentinel' ),
		),
		'risk-insights'  => array(
			'title'    => __( 'Risk Insights — PRO', 'securewp-sentinel' ),
			'subtitle' => __( 'Predictive threat modeling, risk score trends, and AI-driven remediation recommendations.', 'securewp-sentinel' ),
			'unlock'   => __( 'predictive risk analytics', 'securewp-sentinel' ),
		),
		'analytics'      => array(
			'title'    => __( 'Predictive Threat Analytics', 'securewp-sentinel' ),
			'subtitle' => __( 'Real-time heuristic modeling and advanced threat intelligence for your network topology.', 'securewp-sentinel' ),
			'unlock'   => __( 'predictive analytics', 'securewp-sentinel' ),
		),
		'sites'          => array(
			'title'    => __( 'Multi-Site Fleet Control', 'securewp-sentinel' ),
			'subtitle' => __( 'Centralized management and security monitoring across all your WordPress deployments.', 'securewp-sentinel' ),
			'unlock'   => __( 'fleet-wide management', 'securewp-sentinel' ),
		),
		'team'           => array(
			'title'    => __( 'Team Access & Roles', 'securewp-sentinel' ),
			'subtitle' => __( 'Role-based access control and audit trails for your security operations team.', 'securewp-sentinel' ),
			'unlock'   => __( 'team collaboration', 'securewp-sentinel' ),
		),
	);

	$swp_current        = isset( $swp_locked_features[ $swp_feature_name ] ) ? $swp_locked_features[ $swp_feature_name ] : $swp_locked_features['auto-patch'];
	$swp_locked_title    = $swp_current['title'];
	$swp_locked_subtitle = $swp_current['subtitle'];
	$swp_locked_unlock   = $swp_current['unlock'];
}
?>

<div class="relative min-h-[80vh]">

	<!-- Background "Blurred" Content — ghost wireframe showing what's behind the gate -->
	<div class="filter blur-md pointer-events-none select-none opacity-50 space-y-8">
		<header class="mb-10">
			<h2 class="font-headline text-4xl font-extrabold tracking-tight text-white mb-2"><?php echo esc_html( $swp_locked_title ); ?></h2>
			<p class="text-on-surface-variant max-w-2xl"><?php echo esc_html( $swp_locked_subtitle ); ?></p>
		</header>

		<div class="grid grid-cols-12 gap-6">
			<div class="col-span-8 bg-surface-container-low p-8 rounded-xl h-96 flex flex-col justify-between">
				<div class="space-y-4">
					<div class="h-4 w-48 bg-surface-container-highest rounded"></div>
					<div class="h-4 w-full bg-surface-container-highest/50 rounded"></div>
					<div class="h-4 w-5/6 bg-surface-container-highest/50 rounded"></div>
				</div>
				<div class="grid grid-cols-4 gap-4">
					<div class="h-20 bg-surface-container-highest rounded-lg"></div>
					<div class="h-20 bg-surface-container-highest rounded-lg"></div>
					<div class="h-20 bg-surface-container-highest rounded-lg"></div>
					<div class="h-20 bg-surface-container-highest rounded-lg"></div>
				</div>
			</div>
			<div class="col-span-4 space-y-6">
				<div class="bg-surface-container-low p-6 rounded-xl h-44">
					<div class="h-4 w-24 bg-surface-container-highest rounded mb-4"></div>
					<div class="flex items-center gap-4">
						<div class="w-16 h-16 rounded-full bg-surface-container-highest"></div>
						<div class="space-y-2 flex-1">
							<div class="h-3 w-full bg-surface-container-highest rounded"></div>
							<div class="h-3 w-2/3 bg-surface-container-highest rounded"></div>
						</div>
					</div>
				</div>
				<div class="bg-surface-container-low p-6 rounded-xl h-44">
					<div class="h-4 w-32 bg-surface-container-highest rounded mb-4"></div>
					<div class="space-y-3">
						<div class="h-2 w-full bg-surface-container-highest rounded"></div>
						<div class="h-2 w-full bg-surface-container-highest rounded"></div>
						<div class="h-2 w-3/4 bg-surface-container-highest rounded"></div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Locked Feature Overlay -->
	<div class="absolute inset-0 z-30 flex items-center justify-center p-8">
		<div class="max-w-xl w-full">

			<!-- Premium Card — NO borders per Sentinel Protocol "No-Line" rule -->
			<div class="relative bg-[#171f33]/60 backdrop-blur-2xl p-12 rounded-2xl shadow-[0_32px_64px_rgba(0,0,0,0.5)] overflow-hidden text-center group">
				<!-- Decorative Background Element -->
				<div class="absolute -top-24 -right-24 w-64 h-64 bg-primary/10 blur-[100px] rounded-full pointer-events-none"></div>
				<div class="absolute -bottom-24 -left-24 w-64 h-64 bg-tertiary/5 blur-[100px] rounded-full pointer-events-none"></div>

				<div class="relative z-10">
					<!-- Icon Circle -->
					<div class="w-20 h-20 mx-auto mb-8 relative">
						<div class="absolute inset-0 bg-primary/20 rounded-full animate-pulse"></div>
						<div class="absolute inset-0 flex items-center justify-center">
							<span class="material-symbols-outlined text-4xl text-primary" style="font-variation-settings: 'FILL' 1;">workspace_premium</span>
						</div>
					</div>

					<h3 class="font-headline text-2xl font-bold text-white mb-4 tracking-tight"><?php esc_html_e( 'Enterprise Infrastructure Required', 'securewp-sentinel' ); ?></h3>
					<p class="text-on-surface-variant text-lg mb-10 leading-relaxed font-body">
						<?php
						printf(
							/* translators: %s: feature name */
							esc_html__( 'Upgrade to unlock %s and neural-auto-patching for your active network nodes.', 'securewp-sentinel' ),
							'<span class="text-primary font-semibold">' . esc_html( $swp_locked_unlock ) . '</span>'
						);
						?>
					</p>

					<div class="flex flex-col gap-4">
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=securewp-sentinel&screen=plan-comparison' ) ); ?>" class="w-full py-4 bg-gradient-to-r from-primary to-primary-fixed-dim text-on-primary font-extrabold rounded-lg tracking-widest uppercase text-sm shadow-[0_0_20px_rgba(188,199,222,0.3)] hover:shadow-[0_0_30px_rgba(188,199,222,0.5)] transition-all active:scale-95 flex items-center justify-center no-underline">
							<?php esc_html_e( 'View Enterprise Plans', 'securewp-sentinel' ); ?>
						</a>
						<button class="w-full py-4 text-[#bcc7de] font-bold text-sm hover:bg-surface-variant/30 rounded-lg transition-all">
							<?php esc_html_e( 'Start 14-Day Pro Trial', 'securewp-sentinel' ); ?>
						</button>
					</div>

					<div class="mt-8 pt-8 bg-gradient-to-t from-surface-container-low/20 to-transparent -mx-4 px-4 flex justify-center items-center gap-6 text-[10px] uppercase tracking-[0.2em] font-bold text-outline-variant">
						<div class="flex items-center gap-2">
							<span class="material-symbols-outlined text-xs text-tertiary">check_circle</span>
							<?php esc_html_e( 'Zero Latency', 'securewp-sentinel' ); ?>
						</div>
						<div class="flex items-center gap-2">
							<span class="material-symbols-outlined text-xs text-tertiary">check_circle</span>
							<?php esc_html_e( 'AI Core', 'securewp-sentinel' ); ?>
						</div>
						<div class="flex items-center gap-2">
							<span class="material-symbols-outlined text-xs text-tertiary">check_circle</span>
							<?php esc_html_e( '24/7 SOC', 'securewp-sentinel' ); ?>
						</div>
					</div>
				</div>
			</div>

			<!-- Trust Badge -->
			<p class="text-center mt-6 text-xs text-on-surface-variant/60 font-medium">
				<?php esc_html_e( 'Trusted by 2,400+ security teams worldwide', 'securewp-sentinel' ); ?>
			</p>

		</div>
	</div>

</div>
