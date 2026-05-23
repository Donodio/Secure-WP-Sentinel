<?php
/**
 * Screen: Bulk Actions (Agency)
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ── Agency Gate: show locked-feature overlay for non-agency users ── */
if ( function_exists( 'securewp_sentinel_tier_has_access' ) && ! securewp_sentinel_tier_has_access( 'agency' ) ) {
	$swp_locked_title    = __( 'Bulk Operations — Agency', 'securewp-sentinel' );
	$swp_locked_subtitle = __( 'Fleet-wide security operations: mass plugin updates, global scans, and coordinated patching across all managed sites.', 'securewp-sentinel' );
	$swp_locked_unlock   = __( 'bulk fleet operations', 'securewp-sentinel' );
	include __DIR__ . '/locked-feature.php';
	return;
}

$swp_bulk_stats = array(
	array(
		'label' => __( 'Critical Sites', 'securewp-sentinel' ),
		'value' => '24',
		'cls'   => 'text-error',
	),
	array(
		'label' => __( 'Updates Pending', 'securewp-sentinel' ),
		'value' => '118',
		'cls'   => 'text-tertiary',
	),
);

$swp_bulk_sites = array(
	array(
		'name'       => 'Global-Media-Network.com',
		'meta'       => __( 'Client: GMN Corp • Tag: Enterprise', 'securewp-sentinel' ),
		'meta_cls'   => 'text-on-surface-variant',
		'score'      => 85,
		'score_clr'  => '#4edea3',
		'offset'     => 15,
		'threat'     => __( 'Secure', 'securewp-sentinel' ),
		'threat_cls' => 'bg-tertiary/10 text-tertiary',
		'autopatch'  => true,
		'scanned'    => __( '2h ago', 'securewp-sentinel' ),
		'row_bg'     => 'bg-surface-container-low',
	),
	array(
		'name'       => 'Fintech-App-Staging.io',
		'meta'       => __( 'CVE-2023-4412 Detected', 'securewp-sentinel' ),
		'meta_cls'   => 'text-error font-medium',
		'score'      => 32,
		'score_clr'  => '#ffb4ab',
		'offset'     => 68,
		'threat'     => __( 'Critical', 'securewp-sentinel' ),
		'threat_cls' => 'bg-error/10 text-error',
		'autopatch'  => false,
		'scanned'    => __( '14m ago', 'securewp-sentinel' ),
		'row_bg'     => 'bg-surface-container-lowest',
	),
	array(
		'name'       => 'Portfolio-V3-Builder.net',
		'meta'       => __( 'Client: Personal • Tag: Design', 'securewp-sentinel' ),
		'meta_cls'   => 'text-on-surface-variant',
		'score'      => 60,
		'score_clr'  => '#bcc7de',
		'offset'     => 40,
		'threat'     => __( 'Warning', 'securewp-sentinel' ),
		'threat_cls' => 'bg-primary/10 text-primary',
		'autopatch'  => true,
		'scanned'    => __( '1d ago', 'securewp-sentinel' ),
		'row_bg'     => 'bg-surface-container-low',
	),
);
?>

<div class="space-y-8 pb-32 relative">

	<!-- Page Header & Stats -->
	<div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
		<div>
			<h1 class="font-headline text-4xl font-extrabold tracking-tight text-on-surface mb-2"><?php esc_html_e( 'Bulk Agency Operations', 'securewp-sentinel' ); ?></h1>
			<p class="text-on-surface-variant font-body"><?php esc_html_e( 'Manage security protocols across 142 active WordPress installations.', 'securewp-sentinel' ); ?></p>
		</div>
		<div class="flex gap-4">
			<?php foreach ( $swp_bulk_stats as $swp_bs ) : ?>
			<div class="bg-surface-container-low p-4 rounded-xl shadow-inner min-w-[140px]">
				<p class="text-[10px] text-on-surface-variant uppercase font-bold tracking-widest mb-1"><?php echo esc_html( $swp_bs['label'] ); ?></p>
				<p class="text-2xl font-headline font-black <?php echo esc_attr( $swp_bs['cls'] ); ?>"><?php echo esc_html( $swp_bs['value'] ); ?></p>
			</div>
			<?php endforeach; ?>
		</div>
	</div>

	<!-- Filters & Controls -->
	<div class="bg-surface-container-low p-4 rounded-xl flex flex-wrap items-center justify-between gap-4">
		<div class="flex items-center gap-4">
			<div class="relative">
				<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-sm">search</span>
				<input class="bg-surface-container-highest border-none rounded text-sm pl-10 pr-4 py-2 w-64 focus:ring-1 focus:ring-primary outline-none" placeholder="<?php esc_attr_e( 'Filter sites by URL or Tag...', 'securewp-sentinel' ); ?>" type="text" />
			</div>
			<button class="flex items-center gap-2 px-3 py-2 bg-surface-variant hover:bg-surface-container-high transition-colors text-xs font-bold rounded">
				<span class="material-symbols-outlined text-sm">filter_list</span>
				<span><?php esc_html_e( 'ALL TAGS', 'securewp-sentinel' ); ?></span>
			</button>
			<button class="flex items-center gap-2 px-3 py-2 bg-surface-variant hover:bg-surface-container-high transition-colors text-xs font-bold rounded">
				<span class="material-symbols-outlined text-sm text-error">warning</span>
				<span><?php esc_html_e( 'CRITICAL ONLY', 'securewp-sentinel' ); ?></span>
			</button>
		</div>
		<div class="text-xs font-medium text-on-surface-variant">
			<?php
			printf(
				esc_html__( 'Showing %1$s of %2$s Sites', 'securewp-sentinel' ),
				'<span class="text-primary">142</span>',
				'<span class="text-on-surface">142</span>'
			);
			?>
		</div>
	</div>

	<!-- Data Grid -->
	<div class="space-y-2">
		<!-- Table Header -->
		<div class="grid grid-cols-[48px_2fr_1fr_1fr_1fr_1fr] px-6 py-3 bg-surface-container-high rounded-t-lg items-center">
			<input class="rounded bg-surface-container-highest text-secondary focus:ring-secondary-container h-4 w-4 accent-secondary" type="checkbox" />
			<div class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest"><?php esc_html_e( 'Site Name / URL', 'securewp-sentinel' ); ?></div>
			<div class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest text-center"><?php esc_html_e( 'Security Score', 'securewp-sentinel' ); ?></div>
			<div class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest text-center"><?php esc_html_e( 'Threat Level', 'securewp-sentinel' ); ?></div>
			<div class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest text-center"><?php esc_html_e( 'Auto-Patch', 'securewp-sentinel' ); ?></div>
			<div class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest text-right"><?php esc_html_e( 'Last Scan', 'securewp-sentinel' ); ?></div>
		</div>

		<!-- Site Rows -->
		<?php foreach ( $swp_bulk_sites as $swp_site ) : ?>
		<div class="grid grid-cols-[48px_2fr_1fr_1fr_1fr_1fr] px-6 py-4 <?php echo esc_attr( $swp_site['row_bg'] ); ?> hover:bg-surface-container transition-colors items-center group">
			<input checked class="rounded bg-surface-container-highest text-secondary focus:ring-secondary-container h-4 w-4 accent-secondary" type="checkbox" />
			<div class="flex flex-col">
				<span class="font-bold text-on-surface text-sm"><?php echo esc_html( $swp_site['name'] ); ?></span>
				<span class="text-[10px] <?php echo esc_attr( $swp_site['meta_cls'] ); ?>"><?php echo esc_html( $swp_site['meta'] ); ?></span>
			</div>
			<div class="flex justify-center">
				<div class="w-10 h-10 rounded-full border-4 border-surface-container-highest flex items-center justify-center relative">
					<svg class="absolute inset-0 w-full h-full -rotate-90">
						<circle cx="20" cy="20" fill="none" r="16" stroke="<?php echo esc_attr( $swp_site['score_clr'] ); ?>" stroke-dasharray="100" stroke-dashoffset="<?php echo esc_attr( $swp_site['offset'] ); ?>" stroke-width="4"></circle>
					</svg>
					<span class="text-[10px] font-bold <?php echo ( $swp_site['score'] < 50 ) ? 'text-error' : ''; ?>"><?php echo esc_html( $swp_site['score'] ); ?></span>
				</div>
			</div>
			<div class="flex justify-center">
				<span class="px-2 py-1 <?php echo esc_attr( $swp_site['threat_cls'] ); ?> text-[10px] font-bold rounded uppercase"><?php echo esc_html( $swp_site['threat'] ); ?></span>
			</div>
			<div class="flex justify-center">
				<?php if ( $swp_site['autopatch'] ) : ?>
				<div class="w-8 h-4 bg-secondary-container/20 rounded-full relative cursor-pointer">
					<div class="absolute right-0.5 top-0.5 w-3 h-3 bg-secondary rounded-full"></div>
				</div>
				<?php else : ?>
				<div class="w-8 h-4 bg-surface-container-highest rounded-full relative cursor-pointer">
					<div class="absolute left-0.5 top-0.5 w-3 h-3 bg-outline rounded-full"></div>
				</div>
				<?php endif; ?>
			</div>
			<div class="text-right text-xs text-on-surface-variant"><?php echo esc_html( $swp_site['scanned'] ); ?></div>
		</div>
		<?php endforeach; ?>
	</div>

	<!-- Load More -->
	<div class="mt-8 text-center">
		<button class="text-xs text-on-surface-variant hover:text-primary transition-colors flex items-center mx-auto gap-2">
			<span class="material-symbols-outlined text-sm">expand_more</span>
			<span><?php esc_html_e( 'LOAD 50 MORE SITES', 'securewp-sentinel' ); ?></span>
		</button>
	</div>

	<!-- Selection Bar (Bottom Floating) -->
	<div class="sticky bottom-6 left-0 right-0 z-50 mt-8">
		<div class="bg-surface-container-highest/80 backdrop-blur-xl rounded-2xl shadow-2xl shadow-black/30 p-4 flex items-center justify-between max-w-5xl mx-auto">
			<div class="flex items-center gap-6 px-4">
				<div class="flex flex-col">
					<span class="text-xs font-black text-on-surface uppercase tracking-tighter"><?php esc_html_e( 'Selection Active', 'securewp-sentinel' ); ?></span>
					<span class="text-lg font-headline font-extrabold text-primary"><?php esc_html_e( '42 Sites Selected', 'securewp-sentinel' ); ?></span>
				</div>
				<div class="h-8 w-px bg-gradient-to-b from-transparent via-surface-variant to-transparent"></div>
				<div class="hidden md:flex items-center gap-2 text-[10px] text-on-surface-variant font-bold uppercase tracking-widest">
					<span><?php esc_html_e( 'Status: Ready to deploy global patches', 'securewp-sentinel' ); ?></span>
				</div>
			</div>
			<div class="flex items-center gap-3">
				<button class="flex items-center gap-2 px-5 py-3 bg-surface-variant hover:bg-surface-container-high text-on-surface text-xs font-bold rounded-lg transition-all active:scale-95">
					<span class="material-symbols-outlined text-sm">sync</span>
					<span><?php esc_html_e( 'Update All Plugins', 'securewp-sentinel' ); ?></span>
				</button>
				<button class="flex items-center gap-2 px-5 py-3 bg-surface-variant hover:bg-surface-container-high text-error text-xs font-bold rounded-lg transition-all active:scale-95">
					<span class="material-symbols-outlined text-sm">emergency</span>
					<span><?php esc_html_e( 'Patch All Critical', 'securewp-sentinel' ); ?></span>
				</button>
				<button class="swp-scan-trigger flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-primary to-primary-container text-on-primary text-sm font-black rounded-lg transition-all active:scale-95 shadow-lg shadow-primary-container/20">
					<span class="material-symbols-outlined text-lg" style="font-variation-settings: 'FILL' 1;">bolt</span>
					<span><?php esc_html_e( 'RUN GLOBAL SCAN', 'securewp-sentinel' ); ?></span>
				</button>
				<button class="p-3 text-on-surface-variant hover:text-on-surface transition-colors">
					<span class="material-symbols-outlined">close</span>
				</button>
			</div>
		</div>
	</div>

</div>
