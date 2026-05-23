<?php
/**
 * Screen: Alert Settings (PRO)
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ── PRO Gate: show locked-feature overlay for free-tier users ────── */
if ( function_exists( 'securewp_sentinel_tier_has_access' ) && ! securewp_sentinel_tier_has_access( 'pro' ) ) {
	$swp_locked_title    = __( 'Alert Settings — PRO', 'securewp-sentinel' );
	$swp_locked_subtitle = __( 'Hyper-granular alert routing with severity-based triggers across premium channels like SMS, Slack, and Voice.', 'securewp-sentinel' );
	$swp_locked_unlock   = __( 'custom alert routing', 'securewp-sentinel' );
	include __DIR__ . '/locked-feature.php';
	return;
}
$swp_channels = array(
	'mail'             => array( 'icon' => 'mail', 'label' => __( 'Mail', 'securewp-sentinel' ) ),
	'slack'            => array( 'icon' => 'hub', 'label' => __( 'Slack', 'securewp-sentinel' ) ),
	'sms'              => array( 'icon' => 'phone_iphone', 'label' => __( 'SMS', 'securewp-sentinel' ) ),
	'voice'            => array( 'icon' => 'record_voice_over', 'label' => __( 'Voice', 'securewp-sentinel' ) ),
);

$swp_routing = array(
	array(
		'severity'  => __( 'Critical Threats', 'securewp-sentinel' ),
		'color'     => 'error',
		'badge'     => __( 'All Channels', 'securewp-sentinel' ),
		'badge_cls' => 'text-error bg-error/10',
		'active'    => array( 'mail', 'slack', 'sms', 'voice' ),
		'premium'   => array( 'sms', 'voice' ),
	),
	array(
		'severity'  => __( 'Warnings', 'securewp-sentinel' ),
		'color'     => 'amber-400',
		'badge'     => __( 'Multi-Channel', 'securewp-sentinel' ),
		'badge_cls' => 'text-on-surface-variant bg-surface-container-highest',
		'active'    => array( 'mail', 'slack' ),
		'premium'   => array(),
	),
	array(
		'severity'  => __( 'Informational', 'securewp-sentinel' ),
		'color'     => 'tertiary',
		'badge'     => __( 'Email Only', 'securewp-sentinel' ),
		'badge_cls' => 'text-on-surface-variant bg-surface-container-highest',
		'active'    => array( 'mail' ),
		'premium'   => array(),
	),
);

$swp_webhooks = array(
	array( 'name' => 'DataDog Collector', 'url' => 'https://intake.datadoghq...' ),
	array( 'name' => 'Security SIEM', 'url' => 'https://sentinel-node-04...' ),
);
?>

<!-- Header Section -->
<section class="mb-12">
	<div class="flex flex-col gap-2">
		<span class="text-tertiary font-bold tracking-[0.2em] text-[10px] uppercase"><?php esc_html_e( 'Notification Infrastructure', 'securewp-sentinel' ); ?></span>
		<h2 class="text-4xl font-headline font-extrabold text-on-surface tracking-tight"><?php esc_html_e( 'Alert Settings', 'securewp-sentinel' ); ?> <span class="text-primary/40 font-light"><?php esc_html_e( 'PRO', 'securewp-sentinel' ); ?></span></h2>
		<p class="text-on-surface-variant max-w-2xl mt-2 leading-relaxed"><?php esc_html_e( 'Configure hyper-granular routing for your security event notifications. Deploy severity-based triggers across premium channels like SMS and Discord to maintain zero-latency response times.', 'securewp-sentinel' ); ?></p>
	</div>
</section>

<div class="grid grid-cols-12 gap-8 items-start">

	<!-- Channel Integration Bento Grid -->
	<div class="col-span-12 lg:col-span-8 grid grid-cols-1 md:grid-cols-2 gap-6">

		<!-- Slack Channel Card -->
		<div class="bg-surface-container-low p-6 rounded-xl flex flex-col gap-6 group hover:bg-surface-container-high transition-all duration-300">
			<div class="flex justify-between items-start">
				<div class="h-12 w-12 bg-secondary-fixed/10 rounded-lg flex items-center justify-center">
					<span class="material-symbols-outlined text-secondary">extension</span>
				</div>
				<div class="flex flex-col items-end">
					<span class="text-[10px] font-bold text-tertiary uppercase tracking-tighter"><?php esc_html_e( 'Status: Active', 'securewp-sentinel' ); ?></span>
					<div class="h-1 w-8 bg-tertiary rounded-full mt-1"></div>
				</div>
			</div>
			<div>
				<h3 class="font-headline font-bold text-xl text-on-surface mb-1"><?php esc_html_e( 'Slack Enterprise', 'securewp-sentinel' ); ?></h3>
				<p class="text-sm text-on-surface-variant"><?php esc_html_e( 'Instant push to #security-ops with full JSON payloads.', 'securewp-sentinel' ); ?></p>
			</div>
			<div class="space-y-4">
				<div class="flex items-center justify-between p-3 bg-surface-container-highest rounded-lg transition-colors group-hover:bg-surface-variant">
					<span class="text-xs font-medium text-on-surface"><?php esc_html_e( 'Enable Channel', 'securewp-sentinel' ); ?></span>
					<label class="relative inline-flex items-center cursor-pointer">
						<input checked type="checkbox" class="sr-only peer" />
						<div class="w-11 h-6 bg-surface-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
					</label>
				</div>
				<div class="flex items-center justify-between p-3 bg-surface-container-highest rounded-lg transition-colors group-hover:bg-surface-variant">
					<span class="text-xs font-medium text-on-surface"><?php esc_html_e( 'Interactive Actions', 'securewp-sentinel' ); ?></span>
					<label class="relative inline-flex items-center cursor-pointer">
						<input checked type="checkbox" class="sr-only peer" />
						<div class="w-11 h-6 bg-surface-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
					</label>
				</div>
			</div>
		</div>

		<!-- Discord Channel Card -->
		<div class="bg-surface-container-low p-6 rounded-xl flex flex-col gap-6 group hover:bg-surface-container-high transition-all duration-300">
			<div class="flex justify-between items-start">
				<div class="h-12 w-12 bg-secondary/10 rounded-lg flex items-center justify-center">
					<span class="material-symbols-outlined text-secondary">groups</span>
				</div>
				<div class="flex flex-col items-end">
					<span class="text-[10px] font-bold text-on-surface-variant uppercase tracking-tighter"><?php esc_html_e( 'Status: Standby', 'securewp-sentinel' ); ?></span>
					<div class="h-1 w-8 bg-surface-variant rounded-full mt-1"></div>
				</div>
			</div>
			<div>
				<h3 class="font-headline font-bold text-xl text-on-surface mb-1"><?php esc_html_e( 'Discord Webhook', 'securewp-sentinel' ); ?></h3>
				<p class="text-sm text-on-surface-variant"><?php esc_html_e( 'Community-grade alerting for development team syncs.', 'securewp-sentinel' ); ?></p>
			</div>
			<div class="space-y-4">
				<div class="flex items-center justify-between p-3 bg-surface-container-highest rounded-lg opacity-60">
					<span class="text-xs font-medium text-on-surface"><?php esc_html_e( 'Enable Channel', 'securewp-sentinel' ); ?></span>
					<label class="relative inline-flex items-center cursor-pointer">
						<input type="checkbox" class="sr-only peer" />
						<div class="w-11 h-6 bg-surface-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
					</label>
				</div>
			</div>
		</div>

		<!-- SMS & Voice (Premium) Card -->
		<div class="md:col-span-2 bg-gradient-to-r from-surface-container-low to-surface-container-high p-8 rounded-xl relative overflow-hidden group">
			<div class="absolute -right-12 -top-12 h-40 w-40 bg-primary/5 rounded-full blur-3xl group-hover:bg-primary/10 transition-all duration-700"></div>
			<div class="relative z-10 grid md:grid-cols-2 gap-8">
				<div>
					<div class="flex items-center gap-3 mb-4">
						<div class="h-10 w-10 bg-primary/20 rounded-full flex items-center justify-center">
							<span class="material-symbols-outlined text-primary">phone_iphone</span>
						</div>
						<h3 class="font-headline font-bold text-xl text-on-surface"><?php esc_html_e( 'SMS & Voice Routing', 'securewp-sentinel' ); ?></h3>
					</div>
					<p class="text-sm text-on-surface-variant mb-6 leading-relaxed"><?php esc_html_e( 'Direct carrier-grade SMS and automated voice calls for emergency triage. Bypasses DND protocols on registered devices.', 'securewp-sentinel' ); ?></p>
					<div class="flex gap-4">
						<button class="px-4 py-2 bg-surface-container-highest text-primary font-bold text-[10px] uppercase tracking-widest rounded hover:bg-primary hover:text-on-primary transition-all"><?php esc_html_e( 'Configure Numbers', 'securewp-sentinel' ); ?></button>
						<button class="px-4 py-2 text-on-surface-variant font-bold text-[10px] uppercase tracking-widest hover:text-white transition-all"><?php esc_html_e( 'Test Protocol', 'securewp-sentinel' ); ?></button>
					</div>
				</div>
				<div class="bg-surface-container-highest/80 backdrop-blur-md p-6 rounded-lg flex flex-col justify-between">
					<div class="flex items-center justify-between">
						<span class="text-xs font-bold text-on-surface uppercase tracking-wider"><?php esc_html_e( 'SMS Frequency', 'securewp-sentinel' ); ?></span>
						<span class="text-xs text-primary font-mono tracking-tighter"><?php esc_html_e( 'Unlimited (PRO)', 'securewp-sentinel' ); ?></span>
					</div>
					<div class="mt-4 flex items-center gap-4">
						<div class="flex-1 h-2 bg-surface-variant rounded-full overflow-hidden">
							<div class="h-full w-2/3 bg-tertiary rounded-full"></div>
						</div>
						<span class="text-[10px] font-mono text-tertiary">68%</span>
					</div>
					<p class="text-[10px] text-on-surface-variant mt-4 italic"><?php esc_html_e( 'High-volume alerts will be automatically batched to prevent carrier throttling.', 'securewp-sentinel' ); ?></p>
				</div>
			</div>
		</div>

	</div>

	<!-- Severity Triage / Routing Sidebar -->
	<div class="col-span-12 lg:col-span-4 space-y-8">

		<div class="bg-surface-container-low p-8 rounded-xl shadow-2xl">
			<div class="flex items-center justify-between mb-8">
				<h4 class="font-headline font-bold text-on-surface"><?php esc_html_e( 'Routing Logic', 'securewp-sentinel' ); ?></h4>
				<span class="material-symbols-outlined text-outline-variant">tune</span>
			</div>

			<div class="space-y-6">
				<?php foreach ( $swp_routing as $swp_route ) : ?>
				<div class="space-y-3">
					<div class="flex items-center justify-between">
						<div class="flex items-center gap-2">
							<div class="w-2 h-2 rounded-full bg-<?php echo esc_attr( $swp_route['color'] ); ?>"></div>
							<span class="text-sm font-bold text-on-surface"><?php echo esc_html( $swp_route['severity'] ); ?></span>
						</div>
						<span class="text-[10px] font-mono px-2 py-0.5 rounded <?php echo esc_attr( $swp_route['badge_cls'] ); ?>"><?php echo esc_html( $swp_route['badge'] ); ?></span>
					</div>
					<div class="grid grid-cols-4 gap-2">
						<?php foreach ( $swp_channels as $swp_ch_key => $swp_ch ) :
							$swp_is_active = in_array( $swp_ch_key, $swp_route['active'], true );
							$swp_is_premium = in_array( $swp_ch_key, $swp_route['premium'], true );
							$swp_ch_cls = $swp_is_active
								? 'bg-surface-container-highest' . ( $swp_is_premium ? ' ring-1 ring-primary/30' : '' )
								: 'bg-surface-container-lowest opacity-30';
						?>
						<div class="<?php echo esc_attr( $swp_ch_cls ); ?> p-2 rounded flex flex-col items-center gap-1">
							<span class="material-symbols-outlined text-[16px] <?php echo $swp_is_active ? 'text-primary' : ''; ?>"><?php echo esc_html( $swp_ch['icon'] ); ?></span>
							<span class="text-[8px] uppercase font-bold <?php echo $swp_is_active ? 'text-on-surface-variant' : ''; ?>"><?php echo esc_html( $swp_ch['label'] ); ?></span>
						</div>
						<?php endforeach; ?>
					</div>
				</div>
				<?php endforeach; ?>
			</div>

			<div class="mt-8 pt-8 opacity-40">
				<div class="flex items-start gap-4 p-4 bg-primary-container rounded-lg">
					<span class="material-symbols-outlined text-primary mt-0.5">verified</span>
					<div>
						<p class="text-xs font-bold text-primary mb-1"><?php esc_html_e( 'PRO Feature Enabled', 'securewp-sentinel' ); ?></p>
						<p class="text-[10px] text-on-primary-container leading-normal"><?php esc_html_e( 'Smart Routing is actively analyzing your historical alert volume to optimize channel selection.', 'securewp-sentinel' ); ?></p>
					</div>
				</div>
			</div>
		</div>

		<!-- Webhook Management Card -->
		<div class="bg-surface-container-low p-6 rounded-xl">
			<h4 class="text-xs font-bold text-outline-variant uppercase tracking-widest mb-6"><?php esc_html_e( 'Active Webhooks', 'securewp-sentinel' ); ?></h4>
			<div class="space-y-4">
				<?php foreach ( $swp_webhooks as $swp_wh ) : ?>
				<div class="flex items-center gap-4 group hover:bg-surface-container-high p-2 rounded transition-colors">
					<div class="h-2 w-2 rounded-full bg-tertiary"></div>
					<div class="flex-1">
						<p class="text-xs font-bold text-on-surface"><?php echo esc_html( $swp_wh['name'] ); ?></p>
						<p class="text-[10px] text-on-surface-variant font-mono"><?php echo esc_html( $swp_wh['url'] ); ?></p>
					</div>
					<button class="material-symbols-outlined text-sm text-outline-variant hover:text-error transition-colors">delete</button>
				</div>
				<?php endforeach; ?>
			</div>
			<button class="w-full mt-6 py-2 bg-surface-container-highest rounded text-[10px] font-bold uppercase tracking-widest text-on-surface-variant hover:bg-surface-variant hover:text-primary transition-all">
				<?php esc_html_e( '+ Add Custom Webhook', 'securewp-sentinel' ); ?>
			</button>
		</div>

	</div>
</div>

<!-- Footer Actions -->
<div class="mt-12 pt-8 flex items-center justify-between">
	<div class="flex items-center gap-2">
		<span class="material-symbols-outlined text-tertiary text-sm">lock</span>
		<span class="text-[10px] font-bold text-on-surface-variant uppercase tracking-tighter"><?php esc_html_e( 'AES-256 Encrypted Configuration', 'securewp-sentinel' ); ?></span>
	</div>
	<div class="flex gap-4">
		<button class="px-8 py-3 bg-surface-container-highest text-on-surface font-bold text-xs uppercase tracking-widest rounded-md transition-all hover:bg-surface-bright"><?php esc_html_e( 'Revert Changes', 'securewp-sentinel' ); ?></button>
		<button class="px-10 py-3 bg-gradient-to-br from-primary to-primary-container text-on-primary font-bold text-xs uppercase tracking-widest rounded-md shadow-2xl shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all"><?php esc_html_e( 'Propagate Configuration', 'securewp-sentinel' ); ?></button>
	</div>
</div>
