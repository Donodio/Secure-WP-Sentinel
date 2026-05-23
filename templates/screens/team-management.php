<?php
/**
 * Screen: Team Management (Agency)
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ── Agency Gate: show locked-feature overlay for non-agency users ── */
if ( function_exists( 'securewp_sentinel_tier_has_access' ) && ! securewp_sentinel_tier_has_access( 'agency' ) ) {
	$swp_locked_title    = __( 'Team Management — Agency', 'securewp-sentinel' );
	$swp_locked_subtitle = __( 'Control access protocols, roles, and permissions for your security team across all managed installations.', 'securewp-sentinel' );
	$swp_locked_unlock   = __( 'team access control', 'securewp-sentinel' );
	include __DIR__ . '/locked-feature.php';
	return;
}

$swp_team_stats = array(
	array(
		'label'    => __( 'Total Seats', 'securewp-sentinel' ),
		'value'    => '12',
		'suffix'   => '/ 20',
		'accent'   => '',
	),
	array(
		'label'    => __( 'Active Admins', 'securewp-sentinel' ),
		'value'    => '4',
		'suffix'   => '',
		'accent'   => '',
	),
	array(
		'label'    => __( 'Pending Invitations', 'securewp-sentinel' ),
		'value'    => '3',
		'suffix'   => '',
		'accent'   => 'shadow-[inset_4px_0_0_0] shadow-tertiary',
	),
	array(
		'label'    => __( 'Last Audit', 'securewp-sentinel' ),
		'value'    => '',
		'suffix'   => __( '2 hours ago', 'securewp-sentinel' ),
		'accent'   => '',
	),
);

$swp_team_members = array(
	array(
		'name'       => 'Julian Draxler',
		'email'      => 'j.draxler@sentinel.agency',
		'avatar'     => 'person',
		'role'       => __( 'Admin', 'securewp-sentinel' ),
		'role_cls'   => 'bg-secondary/10 text-secondary',
		'status'     => 'active',
		'last'       => __( 'Just now', 'securewp-sentinel' ),
		'pending'    => false,
		'action'     => 'menu',
	),
	array(
		'name'       => 'Sarah Weaver',
		'email'      => 's.weaver@sentinel.agency',
		'avatar'     => 'person',
		'role'       => __( 'Viewer', 'securewp-sentinel' ),
		'role_cls'   => 'bg-surface-container-highest text-on-surface-variant',
		'status'     => 'active',
		'last'       => __( '45 mins ago', 'securewp-sentinel' ),
		'pending'    => false,
		'action'     => 'menu',
	),
	array(
		'name'       => 'Marcus Thorne',
		'email'      => 'm.thorne@partner.com',
		'avatar'     => 'pending',
		'role'       => __( 'Admin', 'securewp-sentinel' ),
		'role_cls'   => 'bg-surface-container-highest text-on-surface-variant',
		'status'     => 'invited',
		'last'       => __( 'Never', 'securewp-sentinel' ),
		'pending'    => true,
		'action'     => 'resend',
	),
	array(
		'name'       => 'Kaelen Low',
		'email'      => 'k.low@sentinel.agency',
		'avatar'     => 'person',
		'role'       => __( 'Viewer', 'securewp-sentinel' ),
		'role_cls'   => 'bg-surface-container-highest text-on-surface-variant',
		'status'     => 'offline',
		'last'       => __( '2 days ago', 'securewp-sentinel' ),
		'pending'    => false,
		'action'     => 'menu',
	),
);

$swp_permission_tiers = array(
	array(
		'title'    => __( 'Administrative (Admin)', 'securewp-sentinel' ),
		'cls'      => 'text-primary',
		'dot_bg'   => 'bg-primary',
		'desc'     => __( 'Full access to site security settings, team management, billing, and global configuration overrides. Recommended for security leads only.', 'securewp-sentinel' ),
	),
	array(
		'title'    => __( 'Observation (Viewer)', 'securewp-sentinel' ),
		'cls'      => 'text-on-surface',
		'dot_bg'   => 'bg-outline',
		'desc'     => __( 'Read-only access to threat logs, analytics, and backup history. Cannot initiate scans or modify firewall rules.', 'securewp-sentinel' ),
	),
);
?>

<div class="space-y-8">

	<!-- Page Header -->
	<div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
		<div class="space-y-2">
			<h2 class="text-4xl font-headline font-extrabold tracking-tight text-on-surface"><?php esc_html_e( 'Team Management', 'securewp-sentinel' ); ?></h2>
			<p class="text-on-surface-variant max-w-md"><?php esc_html_e( 'Control access protocols and administrative privileges for your agency\'s sentinel nodes.', 'securewp-sentinel' ); ?></p>
		</div>
		<button class="bg-gradient-to-br from-primary to-primary-container text-on-primary px-6 py-3 rounded-xl font-semibold flex items-center gap-2 hover:shadow-[0_0_20px_rgba(188,199,222,0.2)] transition-all active:scale-95">
			<span class="material-symbols-outlined">person_add</span>
			<?php esc_html_e( 'Invite New User', 'securewp-sentinel' ); ?>
		</button>
	</div>

	<!-- Stats Grid -->
	<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
		<?php foreach ( $swp_team_stats as $swp_ts ) : ?>
		<div class="bg-surface-container-low p-6 rounded-2xl flex flex-col justify-between h-32 <?php echo esc_attr( $swp_ts['accent'] ); ?>">
			<span class="text-label-sm uppercase tracking-widest text-on-surface-variant font-semibold"><?php echo esc_html( $swp_ts['label'] ); ?></span>
			<?php if ( ! empty( $swp_ts['value'] ) ) : ?>
			<div class="flex items-baseline gap-2">
				<span class="text-3xl font-headline font-bold"><?php echo esc_html( $swp_ts['value'] ); ?></span>
				<?php if ( ! empty( $swp_ts['suffix'] ) ) : ?>
				<span class="text-on-surface-variant text-sm"><?php echo esc_html( $swp_ts['suffix'] ); ?></span>
				<?php endif; ?>
			</div>
			<?php else : ?>
			<span class="text-sm font-medium"><?php echo esc_html( $swp_ts['suffix'] ); ?></span>
			<?php endif; ?>
		</div>
		<?php endforeach; ?>
	</div>

	<!-- Main Table -->
	<div class="bg-surface-container-low rounded-2xl overflow-hidden shadow-2xl">
		<div class="px-8 py-6 flex items-center justify-between bg-surface-container-high/30">
			<div class="relative w-full max-w-xs">
				<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
				<input class="w-full bg-surface-container-highest/50 border-none rounded-lg pl-10 pr-4 py-2 text-sm focus:ring-1 focus:ring-primary placeholder:text-outline" placeholder="<?php esc_attr_e( 'Search operators...', 'securewp-sentinel' ); ?>" type="text" />
			</div>
			<div class="flex items-center gap-3">
				<button class="p-2 hover:bg-surface-container-highest rounded-lg text-on-surface-variant transition-colors"><span class="material-symbols-outlined">filter_list</span></button>
				<button class="p-2 hover:bg-surface-container-highest rounded-lg text-on-surface-variant transition-colors"><span class="material-symbols-outlined">download</span></button>
			</div>
		</div>

		<div class="overflow-x-auto">
			<table class="w-full text-left border-collapse">
				<thead>
					<tr class="bg-surface-container-high/50">
						<th class="px-8 py-4 text-[10px] font-bold uppercase tracking-[0.15em] text-on-surface-variant"><?php esc_html_e( 'Name & Identity', 'securewp-sentinel' ); ?></th>
						<th class="px-8 py-4 text-[10px] font-bold uppercase tracking-[0.15em] text-on-surface-variant"><?php esc_html_e( 'Access Role', 'securewp-sentinel' ); ?></th>
						<th class="px-8 py-4 text-[10px] font-bold uppercase tracking-[0.15em] text-on-surface-variant"><?php esc_html_e( 'Status', 'securewp-sentinel' ); ?></th>
						<th class="px-8 py-4 text-[10px] font-bold uppercase tracking-[0.15em] text-on-surface-variant"><?php esc_html_e( 'Last Active', 'securewp-sentinel' ); ?></th>
						<th class="px-8 py-4 text-[10px] font-bold uppercase tracking-[0.15em] text-on-surface-variant text-right"><?php esc_html_e( 'Actions', 'securewp-sentinel' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $swp_team_members as $swp_m ) : ?>
					<tr class="hover:bg-surface-container-highest/20 transition-colors">
						<td class="px-8 py-5">
							<div class="flex items-center gap-4 <?php echo $swp_m['pending'] ? 'opacity-50' : ''; ?>">
								<div class="w-10 h-10 rounded-full bg-surface-container-highest flex items-center justify-center">
									<?php if ( 'pending' === $swp_m['avatar'] ) : ?>
									<span class="material-symbols-outlined text-outline">pending</span>
									<?php else : ?>
									<span class="material-symbols-outlined text-primary">person</span>
									<?php endif; ?>
								</div>
								<div>
									<div class="font-semibold text-on-surface"><?php echo esc_html( $swp_m['name'] ); ?></div>
									<div class="text-xs text-on-surface-variant"><?php echo esc_html( $swp_m['email'] ); ?></div>
								</div>
							</div>
						</td>
						<td class="px-8 py-5 <?php echo $swp_m['pending'] ? 'opacity-50' : ''; ?>">
							<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium <?php echo esc_attr( $swp_m['role_cls'] ); ?>">
								<?php echo esc_html( $swp_m['role'] ); ?>
							</span>
						</td>
						<td class="px-8 py-5">
							<?php if ( 'active' === $swp_m['status'] ) : ?>
							<div class="flex items-center gap-2">
								<span class="w-2 h-2 rounded-full bg-tertiary"></span>
								<span class="text-sm font-medium"><?php esc_html_e( 'Active', 'securewp-sentinel' ); ?></span>
							</div>
							<?php elseif ( 'invited' === $swp_m['status'] ) : ?>
							<div class="flex items-center gap-2 text-primary">
								<span class="material-symbols-outlined text-sm">schedule</span>
								<span class="text-sm font-medium"><?php esc_html_e( 'Invited', 'securewp-sentinel' ); ?></span>
							</div>
							<?php elseif ( 'offline' === $swp_m['status'] ) : ?>
							<div class="flex items-center gap-2 text-outline">
								<span class="w-2 h-2 rounded-full bg-outline"></span>
								<span class="text-sm font-medium"><?php esc_html_e( 'Offline', 'securewp-sentinel' ); ?></span>
							</div>
							<?php endif; ?>
						</td>
						<td class="px-8 py-5 text-sm text-on-surface-variant <?php echo ( 'invited' === $swp_m['status'] ) ? 'italic' : ''; ?>"><?php echo esc_html( $swp_m['last'] ); ?></td>
						<td class="px-8 py-5 text-right">
							<?php if ( 'resend' === $swp_m['action'] ) : ?>
							<button class="text-primary hover:underline text-xs font-bold uppercase tracking-widest"><?php esc_html_e( 'Resend', 'securewp-sentinel' ); ?></button>
							<?php else : ?>
							<button class="text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">more_vert</span></button>
							<?php endif; ?>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<!-- Pagination -->
		<div class="px-8 py-6 bg-surface-container-high/40 flex items-center justify-between">
			<p class="text-xs text-on-surface-variant">
				<?php
				printf(
					esc_html__( 'Showing %1$s of %2$s team members', 'securewp-sentinel' ),
					'<span class="text-on-surface font-bold">4</span>',
					'<span class="text-on-surface font-bold">12</span>'
				);
				?>
			</p>
			<div class="flex items-center gap-2">
				<button class="w-8 h-8 flex items-center justify-center rounded bg-surface-container-highest text-outline"><span class="material-symbols-outlined text-sm">chevron_left</span></button>
				<button class="w-8 h-8 flex items-center justify-center rounded bg-primary text-on-primary text-xs font-bold">1</button>
				<button class="w-8 h-8 flex items-center justify-center rounded hover:bg-surface-container-highest text-on-surface-variant text-xs font-bold transition-colors">2</button>
				<button class="w-8 h-8 flex items-center justify-center rounded hover:bg-surface-container-highest text-on-surface-variant text-xs font-bold transition-colors">3</button>
				<button class="w-8 h-8 flex items-center justify-center rounded bg-surface-container-highest text-on-surface transition-colors"><span class="material-symbols-outlined text-sm">chevron_right</span></button>
			</div>
		</div>
	</div>

	<!-- Permission Matrix & Security Tip -->
	<div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-8">
		<div class="space-y-4">
			<h3 class="text-xl font-headline font-bold text-on-surface flex items-center gap-2">
				<span class="material-symbols-outlined text-primary">verified_user</span>
				<?php esc_html_e( 'Permission Tier Protocol', 'securewp-sentinel' ); ?>
			</h3>
			<div class="space-y-4">
				<?php foreach ( $swp_permission_tiers as $swp_pt ) : ?>
				<div class="bg-surface-container-low p-4 rounded-xl flex gap-3">
					<div class="w-1 self-stretch rounded-full <?php echo esc_attr( $swp_pt['dot_bg'] ); ?> flex-shrink-0"></div>
					<div>
					<h4 class="font-bold text-sm <?php echo esc_attr( $swp_pt['cls'] ); ?> mb-1"><?php echo esc_html( $swp_pt['title'] ); ?></h4>
					<p class="text-xs text-on-surface-variant leading-relaxed"><?php echo esc_html( $swp_pt['desc'] ); ?></p>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="bg-gradient-to-br from-surface-container-low to-surface-container-highest p-8 rounded-2xl relative overflow-hidden group">
			<div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
				<span class="material-symbols-outlined text-[120px]">security_update_good</span>
			</div>
			<div class="relative z-10 space-y-4">
				<span class="inline-block bg-tertiary/10 text-tertiary px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest"><?php esc_html_e( 'Security Tip', 'securewp-sentinel' ); ?></span>
				<h3 class="text-2xl font-headline font-extrabold text-on-surface"><?php esc_html_e( 'Audit Frequency', 'securewp-sentinel' ); ?></h3>
				<p class="text-sm text-on-surface-variant leading-relaxed"><?php esc_html_e( 'We recommend a monthly audit of administrative seats to ensure the principle of least privilege is maintained across your agency\'s client portfolio.', 'securewp-sentinel' ); ?></p>
				<button class="text-sm font-bold text-primary flex items-center gap-2 hover:translate-x-1 transition-transform">
					<?php esc_html_e( 'Run Security Audit', 'securewp-sentinel' ); ?>
					<span class="material-symbols-outlined text-sm">arrow_forward</span>
				</button>
			</div>
		</div>
	</div>

</div>
