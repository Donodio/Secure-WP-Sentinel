<?php
/**
 * Sidebar navigation partial.
 *
 * @package SecureWP\Sentinel
 *
 * @var string $current_screen The current screen slug.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$nav_items = array(
	array(
		'slug'  => 'dashboard',
		'label' => __( 'Dashboard', 'securewp-sentinel' ),
		'icon'  => 'dashboard',
	),
	array(
		'slug'  => 'plugins',
		'label' => __( 'Plugins', 'securewp-sentinel' ),
		'icon'  => 'extension',
	),
	array(
		'slug'  => 'vulnerabilities',
		'label' => __( 'Vulnerabilities', 'securewp-sentinel' ),
		'icon'  => 'gpp_maybe',
	),
	array(
		'slug'  => 'auto-patch',
		'label' => __( 'Auto-Patch', 'securewp-sentinel' ),
		'icon'  => 'auto_fix_high',
	),
	array(
		'slug'  => 'advanced-scan',
		'label' => __( 'Advanced Scan', 'securewp-sentinel' ),
		'icon'  => 'biotech',
	),
	array(
		'slug'  => 'risk-insights',
		'label' => __( 'Risk Insights', 'securewp-sentinel' ),
		'icon'  => 'query_stats',
	),
	array(
		'slug'  => 'scan-progress',
		'label' => __( 'Scan Progress', 'securewp-sentinel' ),
		'icon'  => 'radar',
	),
	array(
		'slug'  => 'alerts',
		'label' => __( 'Alerts', 'securewp-sentinel' ),
		'icon'  => 'notifications_active',
	),
	array(
		'slug'  => 'analytics',
		'label' => __( 'Analytics', 'securewp-sentinel' ),
		'icon'  => 'analytics',
	),
	array(
		'slug'  => 'reports',
		'label' => __( 'Reports', 'securewp-sentinel' ),
		'icon'  => 'description',
	),
	array(
		'slug'  => 'sites',
		'label' => __( 'Sites', 'securewp-sentinel' ),
		'icon'  => 'language',
	),
);

$agency_items = array(
	array(
		'slug'  => 'multi-site-dashboard',
		'label' => __( 'Multi-Site', 'securewp-sentinel' ),
		'icon'  => 'hub',
	),
	array(
		'slug'  => 'bulk-actions',
		'label' => __( 'Bulk Actions', 'securewp-sentinel' ),
		'icon'  => 'bolt',
	),
	array(
		'slug'  => 'add-site',
		'label' => __( 'Add Site', 'securewp-sentinel' ),
		'icon'  => 'add_circle',
	),
	array(
		'slug'  => 'site-detail',
		'label' => __( 'Site Detail', 'securewp-sentinel' ),
		'icon'  => 'web',
	),
);

$management_items = array(
	array(
		'slug'  => 'team',
		'label' => __( 'Team', 'securewp-sentinel' ),
		'icon'  => 'group',
	),
	array(
		'slug'  => 'integrations',
		'label' => __( 'Integrations', 'securewp-sentinel' ),
		'icon'  => 'terminal',
	),
	array(
		'slug'  => 'billing',
		'label' => __( 'Billing', 'securewp-sentinel' ),
		'icon'  => 'payments',
	),
	array(
		'slug'  => 'alert-settings',
		'label' => __( 'Alert Settings', 'securewp-sentinel' ),
		'icon'  => 'tune',
	),
	array(
		'slug'  => 'settings',
		'label' => __( 'Settings', 'securewp-sentinel' ),
		'icon'  => 'settings',
	),
);

$current_screen = isset( $current_screen ) ? $current_screen : 'dashboard';
?>
<aside class="swp-sidebar h-full w-64 fixed left-0 top-0 overflow-y-auto z-40 bg-[#131b2e] flex flex-col py-6 px-4 shadow-[24px_0_48px_rgba(188,199,222,0.05)]">
	<div class="mb-10 px-2">
		<h1 class="text-xl font-headline font-bold text-[#bcc7de] tracking-tight"><?php esc_html_e( 'The Sentinel Protocol', 'securewp-sentinel' ); ?></h1>
		<p class="text-xs text-on-primary-container font-medium mt-1 uppercase tracking-widest"><?php esc_html_e( 'Mission Control', 'securewp-sentinel' ); ?></p>
	</div>

	<nav class="flex-1 space-y-1" aria-label="<?php esc_attr_e( 'Main', 'securewp-sentinel' ); ?>">
		<?php foreach ( $nav_items as $item ) :
			$is_active = ( $current_screen === $item['slug'] );
			$base_cls  = $is_active
				? 'flex items-center gap-3 px-3 py-2.5 bg-[#2d3449] text-[#bcc7de] font-semibold rounded-md group'
				: 'flex items-center gap-3 px-3 py-2.5 text-slate-400 hover:text-slate-200 hover:bg-[#2d3449]/50 transition-all duration-200 rounded-md group';
			$page_url = admin_url( 'admin.php?page=securewp-sentinel&screen=' . $item['slug'] );
		?>
			<a aria-current="<?php echo $is_active ? 'page' : 'false'; ?>" class="<?php echo esc_attr( $base_cls ); ?>" href="<?php echo esc_url( $page_url ); ?>">
				<span aria-hidden="true" class="material-symbols-outlined"><?php echo esc_html( $item['icon'] ); ?></span>
				<span class="font-label text-sm tracking-tight"><?php echo esc_html( $item['label'] ); ?></span>
			</a>
		<?php endforeach; ?>

		<div class="pt-4 pb-2">
			<p class="px-3 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]"><?php esc_html_e( 'Agency', 'securewp-sentinel' ); ?></p>
		</div>

		<?php foreach ( $agency_items as $item ) :
			$is_active = ( $current_screen === $item['slug'] );
			$base_cls  = $is_active
				? 'flex items-center gap-3 px-3 py-2.5 bg-[#2d3449] text-[#bcc7de] font-semibold rounded-md group'
				: 'flex items-center gap-3 px-3 py-2.5 text-slate-400 hover:text-slate-200 hover:bg-[#2d3449]/50 transition-all duration-200 rounded-md group';
			$page_url = admin_url( 'admin.php?page=securewp-sentinel&screen=' . $item['slug'] );
		?>
			<a aria-current="<?php echo $is_active ? 'page' : 'false'; ?>" class="<?php echo esc_attr( $base_cls ); ?>" href="<?php echo esc_url( $page_url ); ?>">
				<span aria-hidden="true" class="material-symbols-outlined"><?php echo esc_html( $item['icon'] ); ?></span>
				<span class="font-label text-sm tracking-tight"><?php echo esc_html( $item['label'] ); ?></span>
			</a>
		<?php endforeach; ?>

		<div class="pt-4 pb-2">
			<p class="px-3 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]"><?php esc_html_e( 'Management', 'securewp-sentinel' ); ?></p>
		</div>

		<?php foreach ( $management_items as $item ) :
			$is_active = ( $current_screen === $item['slug'] );
			$base_cls  = $is_active
				? 'flex items-center gap-3 px-3 py-2.5 bg-[#2d3449] text-[#bcc7de] font-semibold rounded-md group'
				: 'flex items-center gap-3 px-3 py-2.5 text-slate-400 hover:text-slate-200 hover:bg-[#2d3449]/50 transition-all duration-200 rounded-md group';
			$page_url = admin_url( 'admin.php?page=securewp-sentinel&screen=' . $item['slug'] );
		?>
			<a aria-current="<?php echo $is_active ? 'page' : 'false'; ?>" class="<?php echo esc_attr( $base_cls ); ?>" href="<?php echo esc_url( $page_url ); ?>">
				<span aria-hidden="true" class="material-symbols-outlined"><?php echo esc_html( $item['icon'] ); ?></span>
				<span class="font-label text-sm tracking-tight"><?php echo esc_html( $item['label'] ); ?></span>
			</a>
		<?php endforeach; ?>
	</nav>

	<div class="mt-auto p-3 bg-surface-container-highest/30 rounded-xl flex items-center gap-3">
		<div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center overflow-hidden border border-outline-variant/20">
			<?php
			$avatar_url = get_avatar_url( get_current_user_id(), array( 'size' => 80 ) );
			?>
			<img alt="<?php echo esc_attr( wp_get_current_user()->display_name ); ?>" class="w-full h-full object-cover" src="<?php echo esc_url( $avatar_url ); ?>" loading="lazy" />
		</div>
		<div class="overflow-hidden">
			<p class="text-xs font-bold text-primary truncate"><?php echo esc_html( wp_get_current_user()->display_name ); ?></p>
			<p class="text-[10px] text-slate-500 truncate"><?php esc_html_e( 'Sentinel Tier 3', 'securewp-sentinel' ); ?></p>
		</div>
	</div>
</aside>
