<?php
/**
 * Screen: Risk Insights (PRO)
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ── PRO Gate: show locked-feature overlay for free-tier users ────── */
if ( function_exists( 'securewp_sentinel_tier_has_access' ) && ! securewp_sentinel_tier_has_access( 'pro' ) ) {
	$swp_locked_title    = __( 'Risk Insights — PRO', 'securewp-sentinel' );
	$swp_locked_subtitle = __( 'Predictive threat modeling, risk score trends, and AI-driven remediation recommendations.', 'securewp-sentinel' );
	$swp_locked_unlock   = __( 'predictive risk analytics', 'securewp-sentinel' );
	$swp_locked_template = __DIR__ . '/locked-feature.php';
	if ( file_exists( $swp_locked_template ) ) {
		include $swp_locked_template;
	}
	return;
}

$swp_quick_metrics = array(
	array(
		'label' => __( 'Hardened Sites', 'securewp-sentinel' ),
		'value' => '42/48',
		'icon'  => 'verified_user',
		'color' => 'tertiary',
	),
	array(
		'label' => __( 'Active Threats', 'securewp-sentinel' ),
		'value' => '14',
		'icon'  => 'gpp_maybe',
		'color' => 'error',
	),
	array(
		'label' => __( 'Last Protocol Run', 'securewp-sentinel' ),
		'value' => '12m ago',
		'icon'  => 'update',
		'color' => 'primary',
	),
);

$swp_risk_vectors = array(
	array(
		'name'    => __( 'SQL Injection', 'securewp-sentinel' ),
		'level'   => __( 'Low Risk', 'securewp-sentinel' ),
		'color'   => 'tertiary',
		'width'   => '15%',
		'glow'    => false,
	),
	array(
		'name'    => __( 'Cross-Site Scripting (XSS)', 'securewp-sentinel' ),
		'level'   => __( 'Medium Risk', 'securewp-sentinel' ),
		'color'   => 'secondary',
		'width'   => '45%',
		'glow'    => false,
	),
	array(
		'name'    => __( 'Code Execution', 'securewp-sentinel' ),
		'level'   => __( 'Critical', 'securewp-sentinel' ),
		'color'   => 'error',
		'width'   => '88%',
		'glow'    => true,
	),
	array(
		'name'    => __( 'Authentication Bypass', 'securewp-sentinel' ),
		'level'   => __( 'Elevated', 'securewp-sentinel' ),
		'color'   => 'secondary',
		'width'   => '62%',
		'glow'    => false,
	),
);

$swp_roadmap = array(
	array(
		'icon'      => 'lock',
		'icon_cls'  => 'text-primary',
		'bg_cls'    => 'bg-primary-container',
		'title'     => __( 'Enforce 2FA Protocol', 'securewp-sentinel' ),
		'desc'      => __( '8 sites currently allow admin login without multi-factor authentication. Enforce now to reduce risk by 22%.', 'securewp-sentinel' ),
	),
	array(
		'icon'      => 'file_open',
		'icon_cls'  => 'text-tertiary',
		'bg_cls'    => 'bg-tertiary-container',
		'title'     => __( 'Restrict File Editing', 'securewp-sentinel' ),
		'desc'      => __( 'Disable \'DISALLOW_FILE_EDIT\' via wp-config for all production environments to prevent code injection.', 'securewp-sentinel' ),
	),
	array(
		'icon'      => 'dns',
		'icon_cls'  => 'text-on-secondary-container',
		'bg_cls'    => 'bg-secondary-container',
		'title'     => __( 'Update PHP Versions', 'securewp-sentinel' ),
		'desc'      => __( '3 legacy nodes are running PHP 7.4. Migration to 8.2 is recommended to patch known core engine vulnerabilities.', 'securewp-sentinel' ),
	),
);

$swp_chart_bars = array( 20, 35, 25, 45, 60, 80, 55, 40, 30, 90, 70, 40 );
$swp_threat_pct = array( 10, 15, 12, 40, 20, 10, 30, 25, 15, 85, 40, 10 );
?>

<div class="space-y-12">

	<!-- Hero Header -->
	<section>
		<div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
			<div class="space-y-2">
				<span class="text-primary font-bold tracking-[0.2em] text-xs uppercase"><?php esc_html_e( 'Security Posture Analysis', 'securewp-sentinel' ); ?></span>
				<h1 class="text-4xl md:text-5xl font-headline font-extrabold text-on-surface tracking-tight"><?php esc_html_e( 'Risk Insights', 'securewp-sentinel' ); ?> <span class="text-primary-container bg-primary px-3 py-1 text-sm align-middle rounded ml-2"><?php esc_html_e( 'PRO', 'securewp-sentinel' ); ?></span></h1>
				<p class="text-on-surface-variant max-w-2xl font-body"><?php esc_html_e( 'Real-time vector analysis across your active WordPress fleet. Insights are prioritized by exploitability and impact potential.', 'securewp-sentinel' ); ?></p>
			</div>
			<div class="flex gap-4">
				<div class="flex flex-col items-end">
					<span class="text-xs text-on-surface-variant uppercase tracking-widest font-bold"><?php esc_html_e( 'Global Risk Score', 'securewp-sentinel' ); ?></span>
					<span class="text-4xl font-headline font-black text-tertiary">34<span class="text-lg text-on-surface-variant">/100</span></span>
				</div>
			</div>
		</div>
	</section>

	<!-- Risk Matrix Bento Grid -->
	<section class="grid grid-cols-1 md:grid-cols-12 gap-6">

		<!-- TOP RISK PLUGIN: Featured Card -->
		<div class="md:col-span-8 bg-surface-container-low p-8 rounded-xl flex flex-col md:flex-row gap-8 relative overflow-hidden group">
			<div class="absolute top-0 right-0 w-64 h-64 opacity-10 blur-3xl -mr-20 -mt-20" style="background: linear-gradient(135deg, #bcc7de 0%, #0c1829 100%);"></div>
			<div class="flex-1 space-y-6 relative z-10">
				<div class="flex items-center gap-2">
					<span class="material-symbols-outlined text-error">warning</span>
					<span class="text-error font-bold text-xs uppercase tracking-tighter"><?php esc_html_e( 'Critical Exposure Detected', 'securewp-sentinel' ); ?></span>
				</div>
				<div class="space-y-1">
					<h3 class="text-2xl font-headline font-bold text-on-surface">Revolution Slider 6.5.2</h3>
					<p class="text-on-surface-variant text-sm">
						<?php
						printf(
							esc_html__( 'Detected on %s', 'securewp-sentinel' ),
							'<span class="text-on-surface font-semibold">' . esc_html__( '12 Enterprise Sites', 'securewp-sentinel' ) . '</span>'
						);
						?>
					</p>
				</div>
				<div class="grid grid-cols-2 gap-4">
					<div class="bg-surface-container-high p-4 rounded-lg">
						<span class="block text-[10px] text-on-surface-variant uppercase font-bold tracking-widest"><?php esc_html_e( 'Vulnerability', 'securewp-sentinel' ); ?></span>
						<span class="text-on-surface font-medium"><?php esc_html_e( 'Remote Code Execution', 'securewp-sentinel' ); ?></span>
					</div>
					<div class="bg-surface-container-high p-4 rounded-lg">
						<span class="block text-[10px] text-on-surface-variant uppercase font-bold tracking-widest"><?php esc_html_e( 'CVSS Score', 'securewp-sentinel' ); ?></span>
						<span class="text-error font-black text-lg">9.8</span>
					</div>
				</div>
				<button class="w-full md:w-auto px-6 py-3 bg-gradient-to-br from-primary to-primary-container text-on-primary font-bold rounded-lg shadow-2xl shadow-primary/10 hover:scale-[1.02] active:scale-95 transition-all"><?php esc_html_e( 'Patch All Instances', 'securewp-sentinel' ); ?></button>
			</div>
			<div class="md:w-1/3 flex flex-col items-center justify-center bg-surface-container-highest/50 rounded-xl p-6 shadow-inner shadow-black/40">
				<div class="relative w-32 h-32 flex items-center justify-center">
					<svg class="w-full h-full transform -rotate-90">
						<circle class="text-surface-container-highest" cx="64" cy="64" fill="transparent" r="58" stroke="currentColor" stroke-width="8"></circle>
						<circle class="text-error" cx="64" cy="64" fill="transparent" r="58" stroke="currentColor" stroke-dasharray="364.4" stroke-dashoffset="36.4" stroke-width="8"></circle>
					</svg>
					<span class="absolute text-3xl font-black text-on-surface">98%</span>
				</div>
				<span class="text-[10px] text-on-surface-variant uppercase font-bold mt-4 tracking-widest"><?php esc_html_e( 'Exploitability', 'securewp-sentinel' ); ?></span>
			</div>
		</div>

		<!-- QUICK METRICS -->
		<div class="md:col-span-4 space-y-6">
			<?php foreach ( $swp_quick_metrics as $swp_m ) : ?>
			<div class="bg-surface-container-low p-6 rounded-xl flex items-center justify-between transition-all hover:bg-surface-container shadow-lg shadow-black/20">
				<div>
					<span class="block text-[10px] text-on-surface-variant uppercase font-black tracking-widest"><?php echo esc_html( $swp_m['label'] ); ?></span>
					<span class="text-2xl font-headline font-bold text-on-surface"><?php echo esc_html( $swp_m['value'] ); ?></span>
				</div>
				<span class="material-symbols-outlined text-<?php echo esc_attr( $swp_m['color'] ); ?> text-4xl"><?php echo esc_html( $swp_m['icon'] ); ?></span>
			</div>
			<?php endforeach; ?>
		</div>

		<!-- RISK CATEGORY BREAKDOWN -->
		<div class="md:col-span-6 bg-surface-container-low p-8 rounded-xl space-y-8">
			<div class="flex justify-between items-center">
				<h3 class="font-headline font-bold text-xl text-on-surface"><?php esc_html_e( 'Risk by Vector', 'securewp-sentinel' ); ?></h3>
				<span class="material-symbols-outlined text-on-surface-variant">info</span>
			</div>
			<div class="space-y-6">
				<?php foreach ( $swp_risk_vectors as $swp_rv ) : ?>
				<div class="space-y-2">
					<div class="flex justify-between text-xs font-bold uppercase tracking-widest">
						<span class="text-on-surface"><?php echo esc_html( $swp_rv['name'] ); ?></span>
						<span class="text-<?php echo esc_attr( $swp_rv['color'] ); ?> <?php echo $swp_rv['glow'] ? 'font-black' : ''; ?>"><?php echo esc_html( $swp_rv['level'] ); ?></span>
					</div>
					<div class="h-2 w-full bg-surface-container-highest rounded-full overflow-hidden">
						<div class="h-full bg-<?php echo esc_attr( $swp_rv['color'] ); ?> rounded-full <?php echo $swp_rv['glow'] ? 'shadow-[0_0_12px_rgba(255,180,171,0.4)]' : ''; ?>" style="width: <?php echo esc_attr( $swp_rv['width'] ); ?>;"></div>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
		</div>

		<!-- STRATEGIC RECOMMENDATIONS -->
		<div class="md:col-span-6 bg-surface-container-low p-8 rounded-xl flex flex-col">
			<h3 class="font-headline font-bold text-xl text-on-surface mb-8"><?php esc_html_e( 'Hardening Roadmap', 'securewp-sentinel' ); ?></h3>
			<div class="flex-1 space-y-4">
				<?php foreach ( $swp_roadmap as $swp_r ) : ?>
				<div class="flex gap-4 p-4 bg-surface-container-high/50 rounded-lg group hover:bg-surface-container-high transition-colors">
					<div class="w-10 h-10 rounded <?php echo esc_attr( $swp_r['bg_cls'] ); ?> flex items-center justify-center shrink-0">
						<span class="material-symbols-outlined <?php echo esc_attr( $swp_r['icon_cls'] ); ?>"><?php echo esc_html( $swp_r['icon'] ); ?></span>
					</div>
					<div>
						<h4 class="font-bold text-on-surface text-sm"><?php echo esc_html( $swp_r['title'] ); ?></h4>
						<p class="text-xs text-on-surface-variant mt-1 leading-relaxed"><?php echo esc_html( $swp_r['desc'] ); ?></p>
					</div>
					<button class="ml-auto self-center text-primary"><span class="material-symbols-outlined">chevron_right</span></button>
				</div>
				<?php endforeach; ?>
			</div>
		</div>

		<!-- ACTIVITY VISUALIZATION -->
		<div class="md:col-span-12 bg-surface-container-low p-8 rounded-xl shadow-2xl">
			<div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
				<div>
					<h3 class="font-headline font-bold text-xl text-on-surface"><?php esc_html_e( 'Attack Surface Evolution', 'securewp-sentinel' ); ?></h3>
					<p class="text-xs text-on-surface-variant"><?php esc_html_e( 'Last 30 Days: Global Probing & Attempted Exploits', 'securewp-sentinel' ); ?></p>
				</div>
				<div class="flex gap-2">
					<span class="flex items-center gap-1 text-[10px] font-bold uppercase tracking-widest text-error"><span class="w-2 h-2 rounded-full bg-error"></span> <?php esc_html_e( 'Threats', 'securewp-sentinel' ); ?></span>
					<span class="flex items-center gap-1 text-[10px] font-bold uppercase tracking-widest text-primary"><span class="w-2 h-2 rounded-full bg-primary"></span> <?php esc_html_e( 'Blocked', 'securewp-sentinel' ); ?></span>
				</div>
			</div>
			<div class="h-48 w-full flex items-end gap-1">
				<?php foreach ( $swp_chart_bars as $swp_idx => $swp_bar_h ) : ?>
				<div class="flex-1 bg-<?php echo ( $swp_idx === 5 ) ? 'primary' : 'surface-container-highest'; ?> rounded-t relative" style="height: <?php echo esc_attr( $swp_bar_h ); ?>%;">
					<div class="absolute bottom-0 w-full bg-error opacity-50 rounded-t" style="height: <?php echo esc_attr( $swp_threat_pct[ $swp_idx ] ); ?>%;"></div>
				</div>
				<?php endforeach; ?>
				<!-- Current Day -->
				<div class="flex-1 bg-tertiary rounded-t relative shadow-[0_0_20px_rgba(78,222,163,0.3)]" style="height: 35%;">
					<div class="absolute -top-8 left-1/2 -translate-x-1/2 text-[10px] font-bold text-tertiary whitespace-nowrap"><?php esc_html_e( 'NOW', 'securewp-sentinel' ); ?></div>
				</div>
			</div>
		</div>

	</section>
</div>
