<?php
/**
 * Screen: Scan Progress
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$swp_scan_target  = 'enterprise-portal-v4.wp';
$swp_scan_pct     = 68;
$swp_scan_offset  = 84;
$swp_scan_phase   = __( 'Scanning 142 Plugins...', 'securewp-sentinel' );
$swp_scan_file    = 'elementor-pro/modules/forms/classes/ajax-handler.php';
$swp_scan_latency = '0.42ms';

$swp_scan_counters = array(
	array(
		'label'  => __( 'Files Scanned', 'securewp-sentinel' ),
		'value'  => '12,408',
		'cls'    => 'text-on-surface',
	),
	array(
		'label'  => __( 'Threats Found', 'securewp-sentinel' ),
		'value'  => '0',
		'cls'    => 'text-error',
	),
	array(
		'label'  => __( 'Time Elapsed', 'securewp-sentinel' ),
		'value'  => '04:12',
		'cls'    => 'text-on-surface',
	),
);

$swp_log_entries = array(
	array( 'tag' => 'SUCCESS', 'cls' => 'text-tertiary', 'msg' => __( 'Initializing Sentinel Engine V2.4.0...', 'securewp-sentinel' ), 'opacity' => '' ),
	array( 'tag' => 'INFO',    'cls' => 'text-primary',  'msg' => __( 'Established connection to threat database.', 'securewp-sentinel' ), 'opacity' => '' ),
	array( 'tag' => 'INFO',    'cls' => 'text-primary',  'msg' => __( 'Checking WordPress Core integrity...', 'securewp-sentinel' ), 'opacity' => '' ),
	array( 'tag' => 'SUCCESS', 'cls' => 'text-tertiary', 'msg' => __( 'WP Core (v6.4.2) hash matched official repository.', 'securewp-sentinel' ), 'opacity' => '' ),
	array( 'tag' => 'INFO',    'cls' => 'text-primary',  'msg' => __( 'Beginning deep scan of /wp-content/plugins/...', 'securewp-sentinel' ), 'opacity' => '' ),
	array( 'tag' => 'SCAN',    'cls' => 'text-primary',  'msg' => 'akismet/class.akismet.php ... <span class="text-tertiary">CLEAN</span>', 'opacity' => 'opacity-100 text-on-surface' ),
	array( 'tag' => 'SCAN',    'cls' => 'text-primary',  'msg' => 'elementor/includes/base/base-widget.php ... <span class="text-tertiary">CLEAN</span>', 'opacity' => 'opacity-100 text-on-surface' ),
	array( 'tag' => 'SCAN',    'cls' => 'text-primary',  'msg' => 'elementor/includes/managers/controls.php ... <span class="text-tertiary">CLEAN</span>', 'opacity' => 'opacity-100 text-on-surface' ),
	array( 'tag' => 'SCAN',    'cls' => 'text-primary',  'msg' => 'elementor/modules/forms/classes/ajax-handler.php ... <span class="animate-pulse">PENDING</span>', 'opacity' => 'opacity-90' ),
);

$swp_log_fading = array(
	array( 'msg' => __( '... awaiting next file batch ...', 'securewp-sentinel' ), 'opacity' => 'opacity-70' ),
	array( 'msg' => __( '... analyzing headers for malicious strings ...', 'securewp-sentinel' ), 'opacity' => 'opacity-60' ),
	array( 'msg' => __( '... verifying file permissions ...', 'securewp-sentinel' ), 'opacity' => 'opacity-50' ),
	array( 'msg' => __( '... checking for unauthorized file modifications ...', 'securewp-sentinel' ), 'opacity' => 'opacity-40' ),
	array( 'msg' => __( '... auditing user activity logs ...', 'securewp-sentinel' ), 'opacity' => 'opacity-30' ),
	array( 'msg' => __( '... scanning database tables ...', 'securewp-sentinel' ), 'opacity' => 'opacity-20' ),
);
?>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

	<!-- Left: Status & Progress -->
	<div class="lg:col-span-7 flex flex-col space-y-8">

		<div class="flex items-center justify-between">
			<div>
				<h2 class="text-3xl font-headline font-extrabold text-on-surface tracking-tight"><?php esc_html_e( 'Active Protocol Scan', 'securewp-sentinel' ); ?></h2>
				<p class="text-on-surface-variant mt-1"><?php printf( esc_html__( 'Target: %s', 'securewp-sentinel' ), esc_html( $swp_scan_target ) ); ?></p>
			</div>
			<div class="bg-surface-container-high px-4 py-2 rounded-lg flex items-center gap-2">
				<span class="relative flex h-3 w-3">
					<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-tertiary opacity-75"></span>
					<span class="relative inline-flex rounded-full h-3 w-3 bg-tertiary"></span>
				</span>
				<span class="text-xs font-bold tracking-widest uppercase text-tertiary"><?php esc_html_e( 'Live Engine', 'securewp-sentinel' ); ?></span>
			</div>
		</div>

		<!-- Progress Gauge -->
		<div class="bg-surface-container-low rounded-xl p-10 flex flex-col items-center justify-center relative overflow-hidden group">
			<div class="absolute inset-0 opacity-10 pointer-events-none">
				<div class="absolute top-0 left-0 w-full h-full bg-[radial-gradient(circle_at_50%_50%,#bcc7de20_0%,transparent_70%)]"></div>
			</div>

			<div class="relative w-64 h-64">
				<svg class="w-full h-full" style="transform: rotate(-90deg);" viewBox="0 0 100 100">
					<circle class="text-surface-container-highest" cx="50" cy="50" fill="transparent" r="42" stroke="currentColor" stroke-width="8"></circle>
					<circle class="text-primary transition-all duration-1000" cx="50" cy="50" fill="transparent" r="42" stroke="currentColor" stroke-dasharray="264" stroke-dashoffset="<?php echo esc_attr( $swp_scan_offset ); ?>" stroke-linecap="round" stroke-width="8"></circle>
				</svg>
				<div class="absolute inset-0 flex flex-col items-center justify-center text-center">
					<span class="text-5xl font-headline font-black text-on-surface"><?php echo esc_html( $swp_scan_pct . '%' ); ?></span>
					<span class="text-xs font-bold uppercase tracking-[0.2em] text-on-surface-variant/80 mt-1"><?php esc_html_e( 'Efficiency', 'securewp-sentinel' ); ?></span>
				</div>
			</div>

			<!-- Current Phase -->
			<div class="mt-10 w-full max-w-sm">
				<div class="flex justify-between items-end mb-4">
					<div>
						<h3 class="text-primary font-bold text-lg"><?php echo esc_html( $swp_scan_phase ); ?></h3>
						<p class="text-sm text-on-surface-variant"><?php printf( esc_html__( 'Checking: %s', 'securewp-sentinel' ), esc_html( $swp_scan_file ) ); ?></p>
					</div>
					<span class="text-xs font-mono text-outline"><?php echo esc_html( $swp_scan_latency ); ?></span>
				</div>
				<div class="h-1 w-full bg-surface-container-highest rounded-full overflow-hidden">
					<div class="h-full bg-primary rounded-full shadow-[0_0_12px_rgba(188,199,222,0.4)]" style="width: <?php echo esc_attr( $swp_scan_pct ); ?>%;"></div>
				</div>
			</div>
		</div>

		<!-- Counters -->
		<div class="grid grid-cols-3 gap-4">
			<?php foreach ( $swp_scan_counters as $swp_sc ) : ?>
			<div class="bg-surface-container-low p-6 rounded-xl text-center hover:bg-surface-container-high transition-all">
				<p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant mb-2"><?php echo esc_html( $swp_sc['label'] ); ?></p>
				<p class="text-2xl font-headline font-bold <?php echo esc_attr( $swp_sc['cls'] ); ?>"><?php echo esc_html( $swp_sc['value'] ); ?></p>
			</div>
			<?php endforeach; ?>
		</div>

	</div>

	<!-- Right: Live Log -->
	<div class="lg:col-span-5 flex flex-col h-full">
		<div class="bg-surface-container-low rounded-xl flex flex-col h-full overflow-hidden shadow-2xl">

			<div class="p-5 bg-surface-container-high flex justify-between items-center">
				<div class="flex items-center gap-3">
					<span class="material-symbols-outlined text-primary text-sm">terminal</span>
					<span class="text-xs font-bold uppercase tracking-widest"><?php esc_html_e( 'Real-time Security Stream', 'securewp-sentinel' ); ?></span>
				</div>
				<div class="flex gap-1">
					<div class="w-2 h-2 rounded-full bg-error/40"></div>
					<div class="w-2 h-2 rounded-full bg-amber-400/40"></div>
					<div class="w-2 h-2 rounded-full bg-tertiary/40"></div>
				</div>
			</div>

			<!-- Log Terminal Body -->
			<div class="flex-1 p-6 font-mono text-[11px] leading-relaxed text-on-surface-variant/80 overflow-y-auto custom-scrollbar bg-[#060e20] min-h-[360px]">
				<div class="space-y-2">
					<?php foreach ( $swp_log_entries as $swp_le ) : ?>
					<p class="<?php echo esc_attr( $swp_le['opacity'] ); ?>"><span class="<?php echo esc_attr( $swp_le['cls'] ); ?>">[<?php echo esc_html( $swp_le['tag'] ); ?>]</span> <?php echo wp_kses( $swp_le['msg'], array( 'span' => array( 'class' => array() ) ) ); ?></p>
					<?php endforeach; ?>
					<?php foreach ( $swp_log_fading as $swp_lf ) : ?>
					<p class="<?php echo esc_attr( $swp_lf['opacity'] ); ?>"><span class="text-outline"><?php echo esc_html( $swp_lf['msg'] ); ?></span></p>
					<?php endforeach; ?>
				</div>
			</div>

			<!-- Action Footer -->
			<div class="p-6 bg-surface-container-low mt-auto flex items-center justify-between gap-4">
				<button class="flex-1 bg-surface-container-highest text-on-surface px-6 py-3 rounded font-bold text-sm hover:bg-surface-variant transition-all active:scale-95">
					<?php esc_html_e( 'Pause Scan', 'securewp-sentinel' ); ?>
				</button>
				<button class="flex-1 bg-gradient-to-br from-primary to-primary-container text-on-primary px-6 py-3 rounded font-bold text-sm hover:brightness-110 transition-all active:scale-95 shadow-lg shadow-primary/10">
					<?php esc_html_e( 'Abort Protocol', 'securewp-sentinel' ); ?>
				</button>
			</div>
		</div>

		<!-- Resource Advisory Banner -->
		<div class="mt-6 p-4 rounded-xl bg-amber-500/10 shadow-[inset_4px_0_0_0] shadow-amber-500/50 flex items-start gap-4">
			<span class="material-symbols-outlined text-amber-500 mt-0.5">warning</span>
			<div>
				<p class="text-xs font-bold text-amber-200 uppercase tracking-tight"><?php esc_html_e( 'Resource Advisory', 'securewp-sentinel' ); ?></p>
				<p class="text-[11px] text-amber-200/70 mt-0.5"><?php esc_html_e( 'Deep file analysis is consuming 12% additional CPU. Server response times may fluctuate during the active phase.', 'securewp-sentinel' ); ?></p>
			</div>
		</div>
	</div>

</div>
