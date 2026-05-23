<?php
/**
 * Screen: Integrations Hub (Agency)
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ── Agency Gate: show locked-feature overlay for non-agency users ── */
if ( function_exists( 'securewp_sentinel_tier_has_access' ) && ! securewp_sentinel_tier_has_access( 'agency' ) ) {
	$swp_locked_title    = __( 'Integrations Hub — Agency', 'securewp-sentinel' );
	$swp_locked_subtitle = __( 'Connect Slack, Discord, JIRA, PagerDuty, and 20+ tools to automate alerts and orchestrate threat responses.', 'securewp-sentinel' );
	$swp_locked_unlock   = __( 'integration connectors', 'securewp-sentinel' );
	include __DIR__ . '/locked-feature.php';
	return;
}

$swp_traffic_stats = array(
	array(
		'label' => __( 'Slack Notifications', 'securewp-sentinel' ),
		'pct'   => 99,
		'cls'   => 'text-tertiary',
		'bar'   => 'bg-tertiary',
	),
	array(
		'label' => __( 'Data Exports', 'securewp-sentinel' ),
		'pct'   => 82,
		'cls'   => 'text-primary',
		'bar'   => 'bg-primary',
	),
);

$swp_filter_tabs = array(
	array( 'label' => __( 'All Connectors', 'securewp-sentinel' ), 'active' => true ),
	array( 'label' => __( 'Messaging', 'securewp-sentinel' ), 'active' => false ),
	array( 'label' => __( 'Storage', 'securewp-sentinel' ), 'active' => false ),
	array( 'label' => __( 'Security Tools', 'securewp-sentinel' ), 'active' => false ),
);

$swp_integrations = array(
	array(
		'name'      => 'Slack',
		'icon'      => 'chat_bubble',
		'icon_clr'  => 'text-[#E01E5A]',
		'icon_bg'   => 'bg-[#4a154b]/20',
		'desc'      => __( 'Real-time security alerts sent directly to your workspace channels.', 'securewp-sentinel' ),
		'status'    => 'connected',
		'btn_label' => __( 'Manage Settings', 'securewp-sentinel' ),
		'btn_cls'   => 'bg-surface-container-highest hover:bg-surface-bright text-on-surface',
	),
	array(
		'name'      => 'Discord',
		'icon'      => 'groups',
		'icon_clr'  => 'text-[#5865F2]',
		'icon_bg'   => 'bg-[#5865F2]/20',
		'desc'      => __( 'Rich-embed notifications for community management and IT teams.', 'securewp-sentinel' ),
		'status'    => 'available',
		'btn_label' => __( 'Connect', 'securewp-sentinel' ),
		'btn_cls'   => 'bg-primary text-on-primary hover:brightness-110',
	),
	array(
		'name'      => 'JIRA Software',
		'icon'      => 'task_alt',
		'icon_clr'  => 'text-[#0052CC]',
		'icon_bg'   => 'bg-[#0052CC]/20',
		'desc'      => __( 'Automatically create tickets when critical vulnerabilities are detected.', 'securewp-sentinel' ),
		'status'    => 'available',
		'btn_label' => __( 'Connect', 'securewp-sentinel' ),
		'btn_cls'   => 'bg-primary text-on-primary hover:brightness-110',
	),
	array(
		'name'      => 'Google Drive',
		'icon'      => 'cloud_queue',
		'icon_clr'  => 'text-[#4285F4]',
		'icon_bg'   => 'bg-[#34A853]/20',
		'desc'      => __( 'Sync daily website backups and security reports to your shared cloud.', 'securewp-sentinel' ),
		'status'    => 'error',
		'btn_label' => __( 'Reconnect', 'securewp-sentinel' ),
		'btn_cls'   => 'bg-error-container text-on-error-container hover:brightness-110',
	),
	array(
		'name'      => 'PagerDuty',
		'icon'      => 'notifications_active',
		'icon_clr'  => 'text-[#06AC38]',
		'icon_bg'   => 'bg-[#06AC38]/20',
		'desc'      => __( 'Escalate high-priority security incidents to on-call engineers.', 'securewp-sentinel' ),
		'status'    => 'available',
		'btn_label' => __( 'Connect', 'securewp-sentinel' ),
		'btn_cls'   => 'bg-primary text-on-primary hover:brightness-110',
	),
	array(
		'name'      => 'Datadog',
		'icon'      => 'monitoring',
		'icon_clr'  => 'text-[#632CA6]',
		'icon_bg'   => 'bg-[#632CA6]/20',
		'desc'      => __( 'Stream your Sentinel security logs for deep observability and dashboarding.', 'securewp-sentinel' ),
		'status'    => 'available',
		'btn_label' => __( 'Connect', 'securewp-sentinel' ),
		'btn_cls'   => 'bg-primary text-on-primary hover:brightness-110',
	),
	array(
		'name'      => 'Amazon S3',
		'icon'      => 'database',
		'icon_clr'  => 'text-[#FF9900]',
		'icon_bg'   => 'bg-[#FF9900]/20',
		'desc'      => __( 'Direct integration for high-volume log storage and backup archiving.', 'securewp-sentinel' ),
		'status'    => 'connected',
		'btn_label' => __( 'Manage', 'securewp-sentinel' ),
		'btn_cls'   => 'bg-surface-container-highest hover:bg-surface-bright text-on-surface',
	),
	array(
		'name'      => 'Zapier',
		'icon'      => 'auto_fix_high',
		'icon_clr'  => 'text-[#FF4F00]',
		'icon_bg'   => 'bg-[#FF4F00]/20',
		'desc'      => __( 'Automate workflows between Sentinel and over 5,000+ other apps.', 'securewp-sentinel' ),
		'status'    => 'available',
		'btn_label' => __( 'Connect', 'securewp-sentinel' ),
		'btn_cls'   => 'bg-primary text-on-primary hover:brightness-110',
	),
);
?>

<div class="space-y-16">

	<!-- Hero / Editorial Header -->
	<div class="flex flex-col md:flex-row justify-between items-end gap-8">
		<div class="max-w-2xl">
			<h2 class="text-5xl font-extrabold font-headline tracking-tighter text-on-surface mb-4">
				<?php esc_html_e( 'Integrations', 'securewp-sentinel' ); ?> <span class="text-primary/50"><?php esc_html_e( 'Hub', 'securewp-sentinel' ); ?></span>
			</h2>
			<p class="text-lg text-on-surface-variant leading-relaxed font-body"><?php esc_html_e( 'Expand your security posture by connecting your existing workflow tools. Automate alerts, sync logs, and orchestrate threat responses from a single command center.', 'securewp-sentinel' ); ?></p>
		</div>
		<div class="flex gap-4">
			<div class="glass-panel px-6 py-4 rounded-xl flex items-center gap-4">
				<div class="w-3 h-3 rounded-full bg-tertiary shadow-[0_0_12px_rgba(78,222,163,0.4)]"></div>
				<div>
					<div class="text-xs font-bold text-outline uppercase tracking-widest"><?php esc_html_e( 'Active Links', 'securewp-sentinel' ); ?></div>
					<div class="text-2xl font-black font-headline">12 / 24</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Featured / Top Row (Bento Style) -->
	<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

		<!-- Major Integration: Custom Webhooks -->
		<div class="lg:col-span-2 relative group overflow-hidden rounded-2xl bg-surface-container-low p-8 shadow-lg shadow-black/10">
			<div class="absolute top-0 right-0 w-64 h-64 bg-primary/5 rounded-full blur-3xl -mr-20 -mt-20 group-hover:bg-primary/10 transition-all duration-700"></div>
			<div class="relative z-10 flex flex-col h-full justify-between">
				<div class="flex justify-between items-start">
					<div class="w-16 h-16 rounded-xl bg-surface-container-highest flex items-center justify-center">
						<span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">terminal</span>
					</div>
					<span class="px-3 py-1 bg-tertiary-container text-on-tertiary-container text-[10px] font-bold uppercase tracking-widest rounded"><?php esc_html_e( 'Enterprise Ready', 'securewp-sentinel' ); ?></span>
				</div>
				<div class="mt-12">
					<h3 class="text-3xl font-bold font-headline mb-2"><?php esc_html_e( 'Custom Webhooks', 'securewp-sentinel' ); ?></h3>
					<p class="text-on-surface-variant max-w-md"><?php esc_html_e( 'Connect any 3rd party endpoint with full payload customization and retry logic for mission-critical events.', 'securewp-sentinel' ); ?></p>
				</div>
				<div class="mt-8 flex items-center gap-6">
					<button class="px-8 py-3 bg-gradient-to-br from-primary to-primary-container text-on-primary font-bold rounded shadow-lg hover:shadow-primary/20 transition-all"><?php esc_html_e( 'Configure Endpoint', 'securewp-sentinel' ); ?></button>
					<a class="text-primary font-semibold flex items-center gap-2 hover:underline no-underline" href="#">
						<?php esc_html_e( 'View Schema', 'securewp-sentinel' ); ?> <span class="material-symbols-outlined text-sm">open_in_new</span>
					</a>
				</div>
			</div>
		</div>

		<!-- Side Widget: Quick Stats -->
		<div class="bg-surface-container-low rounded-2xl p-8 shadow-lg shadow-black/10 flex flex-col justify-between">
			<div>
				<h4 class="text-xs font-bold text-outline uppercase tracking-widest mb-6"><?php esc_html_e( 'Real-time Traffic', 'securewp-sentinel' ); ?></h4>
				<div class="space-y-4">
					<?php foreach ( $swp_traffic_stats as $swp_tr ) : ?>
					<div class="flex justify-between items-center text-sm">
						<span class="text-on-surface-variant"><?php echo esc_html( $swp_tr['label'] ); ?></span>
						<span class="font-mono <?php echo esc_attr( $swp_tr['cls'] ); ?>"><?php echo esc_html( $swp_tr['pct'] . '%' ); ?></span>
					</div>
					<div class="w-full h-1 bg-surface-container-highest rounded-full overflow-hidden">
						<div class="h-full <?php echo esc_attr( $swp_tr['bar'] ); ?>" style="width: <?php echo esc_attr( $swp_tr['pct'] ); ?>%;"></div>
					</div>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="mt-8 pt-8">
				<p class="text-xs text-outline leading-relaxed italic"><?php esc_html_e( '"Integrating Discord reduced our response time by 42 minutes per incident."', 'securewp-sentinel' ); ?></p>
				<p class="text-xs font-bold mt-2"><?php esc_html_e( '— TechOps Lead, Nova Agency', 'securewp-sentinel' ); ?></p>
			</div>
		</div>
	</div>

	<!-- Grid Header / Tabs -->
	<div class="flex items-center justify-between pb-4">
		<div class="flex items-center gap-8">
			<?php foreach ( $swp_filter_tabs as $swp_tab ) : ?>
			<button class="<?php echo $swp_tab['active'] ? 'text-primary font-bold shadow-[inset_0_-2px_0_0] shadow-primary' : 'text-outline hover:text-on-surface font-medium'; ?> text-sm tracking-tight pb-4 transition-colors"><?php echo esc_html( $swp_tab['label'] ); ?></button>
			<?php endforeach; ?>
		</div>
		<div class="text-xs text-outline-variant font-medium"><?php esc_html_e( 'Displaying 24 integrations', 'securewp-sentinel' ); ?></div>
	</div>

	<!-- Integration Cards Grid -->
	<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
		<?php foreach ( $swp_integrations as $swp_int ) : ?>
		<div class="bg-surface-container-low hover:bg-surface-container-high transition-all duration-300 p-6 rounded-xl shadow-md shadow-black/5 hover:shadow-lg hover:shadow-black/10 group">
			<div class="flex justify-between items-start mb-6">
				<div class="w-12 h-12 rounded-lg <?php echo esc_attr( $swp_int['icon_bg'] ); ?> flex items-center justify-center">
					<span class="material-symbols-outlined text-2xl <?php echo esc_attr( $swp_int['icon_clr'] ); ?>"><?php echo esc_html( $swp_int['icon'] ); ?></span>
				</div>
				<?php if ( 'connected' === $swp_int['status'] ) : ?>
				<div class="flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-tertiary/10 text-tertiary text-[10px] font-bold uppercase tracking-tighter">
					<span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span>
					<?php esc_html_e( 'Connected', 'securewp-sentinel' ); ?>
				</div>
				<?php elseif ( 'error' === $swp_int['status'] ) : ?>
				<div class="flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-error/10 text-error text-[10px] font-bold uppercase tracking-tighter">
					<span class="material-symbols-outlined text-[12px]">warning</span>
					<?php esc_html_e( 'Auth Required', 'securewp-sentinel' ); ?>
				</div>
				<?php else : ?>
				<div class="flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-outline-variant/20 text-outline text-[10px] font-bold uppercase tracking-tighter">
					<?php esc_html_e( 'Available', 'securewp-sentinel' ); ?>
				</div>
				<?php endif; ?>
			</div>
			<h5 class="text-lg font-bold mb-1"><?php echo esc_html( $swp_int['name'] ); ?></h5>
			<p class="text-sm text-on-surface-variant mb-6 line-clamp-2"><?php echo esc_html( $swp_int['desc'] ); ?></p>
			<button class="w-full py-2 <?php echo esc_attr( $swp_int['btn_cls'] ); ?> text-xs font-bold rounded transition-all group-hover:shadow-lg"><?php echo esc_html( $swp_int['btn_label'] ); ?></button>
		</div>
		<?php endforeach; ?>
	</div>

	<!-- Load More -->
	<div class="flex flex-col items-center">
		<button class="px-12 py-4 bg-surface-container-low hover:bg-surface-container-high text-on-surface font-bold rounded-xl transition-all active:scale-95 shadow-md hover:shadow-lg"><?php esc_html_e( 'Load More Connectors', 'securewp-sentinel' ); ?></button>
		<p class="mt-4 text-xs text-outline tracking-widest uppercase">
			<?php
			printf(
				esc_html__( 'Can\'t find what you need? %s', 'securewp-sentinel' ),
				'<a class="text-primary hover:underline" href="#">' . esc_html__( 'Request an Integration', 'securewp-sentinel' ) . '</a>'
			);
			?>
		</p>
	</div>

</div>
