<?php
/**
 * Screen: Sites Overview
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$swp_site_stats = array(
	array(
		'label' => __( 'Total Sites', 'securewp-sentinel' ),
		'value' => '12',
		'icon'  => 'language',
		'cls'   => 'text-primary',
		'bg'    => 'bg-primary/10',
	),
	array(
		'label' => __( 'Healthy', 'securewp-sentinel' ),
		'value' => '9',
		'icon'  => 'verified_user',
		'cls'   => 'text-tertiary',
		'bg'    => 'bg-tertiary/10',
	),
	array(
		'label' => __( 'At Risk', 'securewp-sentinel' ),
		'value' => '2',
		'icon'  => 'warning',
		'cls'   => 'text-amber-400',
		'bg'    => 'bg-amber-400/10',
	),
	array(
		'label' => __( 'Critical', 'securewp-sentinel' ),
		'value' => '1',
		'icon'  => 'gpp_bad',
		'cls'   => 'text-error',
		'bg'    => 'bg-error/10',
	),
);

$swp_sites = array(
	array(
		'name'    => 'agency-portal.com',
		'status'  => 'healthy',
		'badge'   => __( 'Healthy', 'securewp-sentinel' ),
		'score'   => 96,
		'plugins' => 24,
		'last'    => __( '2m ago', 'securewp-sentinel' ),
	),
	array(
		'name'    => 'client-shop.io',
		'status'  => 'healthy',
		'badge'   => __( 'Healthy', 'securewp-sentinel' ),
		'score'   => 91,
		'plugins' => 18,
		'last'    => __( '15m ago', 'securewp-sentinel' ),
	),
	array(
		'name'    => 'marketing-hub.dev',
		'status'  => 'warning',
		'badge'   => __( 'At Risk', 'securewp-sentinel' ),
		'score'   => 62,
		'plugins' => 31,
		'last'    => __( '1h ago', 'securewp-sentinel' ),
	),
	array(
		'name'    => 'legacy-blog.net',
		'status'  => 'critical',
		'badge'   => __( 'Critical', 'securewp-sentinel' ),
		'score'   => 28,
		'plugins' => 42,
		'last'    => __( '3h ago', 'securewp-sentinel' ),
	),
	array(
		'name'    => 'startup-landing.co',
		'status'  => 'healthy',
		'badge'   => __( 'Healthy', 'securewp-sentinel' ),
		'score'   => 88,
		'plugins' => 12,
		'last'    => __( '30m ago', 'securewp-sentinel' ),
	),
);

$swp_status_map = array(
	'healthy'  => array( 'cls' => 'bg-tertiary/10 text-tertiary', 'ring' => 'text-tertiary' ),
	'warning'  => array( 'cls' => 'bg-amber-400/10 text-amber-400', 'ring' => 'text-amber-400' ),
	'critical' => array( 'cls' => 'bg-error/10 text-error', 'ring' => 'text-error' ),
);
?>

<!-- Header -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8">
	<div>
		<h2 class="text-3xl font-headline font-extrabold text-on-surface tracking-tight"><?php esc_html_e( 'Sites Overview', 'securewp-sentinel' ); ?></h2>
		<p class="text-on-surface-variant mt-1"><?php esc_html_e( 'Monitor and manage all connected WordPress installations.', 'securewp-sentinel' ); ?></p>
	</div>
	<a href="<?php echo esc_url( admin_url( 'admin.php?page=securewp-sentinel&screen=add-site' ) ); ?>" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-primary to-primary-container text-on-primary font-bold rounded-lg shadow-lg hover:shadow-primary/20 transition-all active:scale-95 no-underline">
		<span class="material-symbols-outlined text-sm">add_circle</span>
		<?php esc_html_e( 'Add New Site', 'securewp-sentinel' ); ?>
	</a>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
	<?php foreach ( $swp_site_stats as $swp_ss ) : ?>
	<div class="bg-surface-container-low p-5 rounded-xl flex items-center gap-4 hover:bg-surface-container transition-colors">
		<div class="w-11 h-11 <?php echo esc_attr( $swp_ss['bg'] ); ?> rounded-lg flex items-center justify-center <?php echo esc_attr( $swp_ss['cls'] ); ?>">
			<span class="material-symbols-outlined"><?php echo esc_html( $swp_ss['icon'] ); ?></span>
		</div>
		<div>
			<p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest"><?php echo esc_html( $swp_ss['label'] ); ?></p>
			<p class="text-2xl font-headline font-black text-on-surface"><?php echo esc_html( $swp_ss['value'] ); ?></p>
		</div>
	</div>
	<?php endforeach; ?>
</div>

<!-- Sites Table -->
<div class="bg-surface-container-low rounded-xl overflow-hidden shadow-lg">
	<div class="p-6 flex items-center justify-between border-b border-outline-variant/10">
		<h3 class="font-headline font-bold text-on-surface"><?php esc_html_e( 'Connected Sites', 'securewp-sentinel' ); ?></h3>
		<div class="flex items-center gap-3">
			<div class="relative">
				<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-sm">search</span>
				<input class="bg-surface-container-highest border border-outline-variant/20 rounded-lg py-2 pl-9 pr-4 text-sm text-on-surface placeholder:text-outline/50 focus:ring-1 focus:ring-primary/50 w-56" placeholder="<?php esc_attr_e( 'Search sites...', 'securewp-sentinel' ); ?>" type="text" />
			</div>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=securewp-sentinel&screen=multi-site-dashboard' ) ); ?>" class="text-xs text-primary font-bold hover:underline no-underline"><?php esc_html_e( 'Fleet View', 'securewp-sentinel' ); ?></a>
		</div>
	</div>

	<table class="w-full text-left">
		<thead>
			<tr class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest border-b border-outline-variant/10">
				<th class="px-6 py-4"><?php esc_html_e( 'Site', 'securewp-sentinel' ); ?></th>
				<th class="px-6 py-4"><?php esc_html_e( 'Status', 'securewp-sentinel' ); ?></th>
				<th class="px-6 py-4 text-center"><?php esc_html_e( 'Score', 'securewp-sentinel' ); ?></th>
				<th class="px-6 py-4 text-center"><?php esc_html_e( 'Plugins', 'securewp-sentinel' ); ?></th>
				<th class="px-6 py-4"><?php esc_html_e( 'Last Scan', 'securewp-sentinel' ); ?></th>
				<th class="px-6 py-4 text-right"><?php esc_html_e( 'Actions', 'securewp-sentinel' ); ?></th>
			</tr>
		</thead>
		<tbody class="divide-y divide-outline-variant/10">
			<?php foreach ( $swp_sites as $swp_s ) :
				$swp_sm = isset( $swp_status_map[ $swp_s['status'] ] ) ? $swp_status_map[ $swp_s['status'] ] : $swp_status_map['healthy'];
			?>
			<tr class="hover:bg-surface-container-highest/30 transition-colors">
				<td class="px-6 py-4">
					<div class="flex items-center gap-3">
						<div class="w-9 h-9 bg-surface-container-highest rounded-lg flex items-center justify-center text-primary">
							<span class="material-symbols-outlined text-sm">language</span>
						</div>
						<span class="font-bold text-on-surface text-sm"><?php echo esc_html( $swp_s['name'] ); ?></span>
					</div>
				</td>
				<td class="px-6 py-4">
					<span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider <?php echo esc_attr( $swp_sm['cls'] ); ?>"><?php echo esc_html( $swp_s['badge'] ); ?></span>
				</td>
				<td class="px-6 py-4 text-center">
					<span class="font-headline font-bold <?php echo esc_attr( $swp_sm['ring'] ); ?>"><?php echo esc_html( $swp_s['score'] ); ?></span>
				</td>
				<td class="px-6 py-4 text-center text-on-surface-variant text-sm"><?php echo esc_html( $swp_s['plugins'] ); ?></td>
				<td class="px-6 py-4 text-on-surface-variant text-xs"><?php echo esc_html( $swp_s['last'] ); ?></td>
				<td class="px-6 py-4 text-right">
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=securewp-sentinel&screen=site-detail' ) ); ?>" class="text-primary text-xs font-bold hover:underline no-underline"><?php esc_html_e( 'Details', 'securewp-sentinel' ); ?></a>
				</td>
			</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>
