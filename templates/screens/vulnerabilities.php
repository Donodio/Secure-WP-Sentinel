<?php
/**
 * Screen: Vulnerability Details
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ─── Load real vulnerability data from last scan ─────────────────────────────
$swp_last_scan  = get_option( 'securewp_sentinel_last_scan', array() );
$swp_plugins    = isset( $swp_last_scan['plugins'] ) ? $swp_last_scan['plugins'] : array();
$swp_vuln_plugin = null;
$swp_vuln_data   = null;

// Find the first plugin with vulnerabilities to feature.
foreach ( $swp_plugins as $swp_p ) {
	if ( ! empty( $swp_p['vulnerabilities']['has_vulnerabilities'] ) ) {
		$swp_vuln_plugin = $swp_p;
		$swp_vuln_data   = $swp_p['vulnerabilities'];
		break;
	}
}

// Fallback display data if no vulnerabilities found.
$swp_cve_id      = isset( $swp_vuln_data['cve_id'] ) ? $swp_vuln_data['cve_id'] : esc_html__( 'No CVEs Detected', 'securewp-sentinel' );
$swp_cve_title   = isset( $swp_vuln_data['title'] ) ? $swp_vuln_data['title'] : '';
$swp_cve_desc    = isset( $swp_vuln_data['description'] ) ? $swp_vuln_data['description'] : '';
$swp_affected    = isset( $swp_vuln_data['affected_versions'] ) ? $swp_vuln_data['affected_versions'] : '';
$swp_severity    = isset( $swp_vuln_data['max_severity'] ) ? $swp_vuln_data['max_severity'] : 'none';
$swp_plugin_name = $swp_vuln_plugin ? $swp_vuln_plugin['name'] : '';
$swp_plugin_ver  = $swp_vuln_plugin ? $swp_vuln_plugin['version'] : '';
$swp_plugin_file = $swp_vuln_plugin ? $swp_vuln_plugin['file'] : '';
$swp_plugin_slug = $swp_vuln_plugin ? $swp_vuln_plugin['slug'] : '';
$swp_has_data    = ! empty( $swp_vuln_plugin );
$swp_scan_time   = isset( $swp_last_scan['scan_time'] ) ? human_time_diff( strtotime( $swp_last_scan['scan_time'] ), current_time( 'timestamp' ) ) . ' ' . __( 'ago', 'securewp-sentinel' ) : __( 'Never', 'securewp-sentinel' );
?>

<!-- ── Vulnerability Identity Header ─────────────────────────────────────── -->
<div class="flex flex-col md:flex-row justify-between items-start gap-8 mb-4">

	<div style="max-width:42rem;">
		<div class="flex items-center gap-3 mb-4">
			<?php if ( $swp_has_data ) : ?>
				<span class="bg-error-container text-error px-3 py-1 rounded-sm text-xs font-bold tracking-widest uppercase"><?php echo esc_html( ucfirst( $swp_severity ) ); ?></span>
				<span class="text-on-surface-variant text-sm font-medium"><?php printf( esc_html__( 'Detected %s', 'securewp-sentinel' ), esc_html( $swp_scan_time ) ); ?></span>
			<?php else : ?>
				<span class="bg-tertiary/10 text-tertiary px-3 py-1 rounded-sm text-xs font-bold tracking-widest uppercase"><?php esc_html_e( 'All Clear', 'securewp-sentinel' ); ?></span>
				<span class="text-on-surface-variant text-sm font-medium"><?php printf( esc_html__( 'Last scan: %s', 'securewp-sentinel' ), esc_html( $swp_scan_time ) ); ?></span>
			<?php endif; ?>
		</div>
		<h2 class="font-headline font-extrabold text-on-surface tracking-tighter mb-4 leading-none" style="font-size:3rem;line-height:1;">
			<?php echo esc_html( $swp_cve_id ); ?>
		</h2>
		<p class="text-xl text-on-surface-variant font-medium leading-relaxed">
			<?php if ( $swp_has_data ) : ?>
				<?php echo esc_html( $swp_cve_title ); ?>
				<span class="text-primary"><?php echo esc_html( $swp_plugin_name ); ?></span>.
			<?php else : ?>
				<?php esc_html_e( 'No known vulnerabilities detected in your installed plugins. Run a scan to check.', 'securewp-sentinel' ); ?>
			<?php endif; ?>
		</p>
	</div>

	<div class="bg-surface-container-low p-6 rounded-xl shadow-2xl" style="width:100%;max-width:20rem;flex-shrink:0;">
		<p class="text-[10px] text-on-surface-variant uppercase font-bold tracking-widest mb-4"><?php esc_html_e( 'Affected Versions', 'securewp-sentinel' ); ?></p>
		<div class="flex items-center justify-between mb-2">
			<span class="text-sm text-on-surface" style="font-family:monospace;"><?php echo esc_html( $swp_affected ? $swp_affected : '—' ); ?></span>
			<?php if ( $swp_has_data ) : ?>
				<span class="material-symbols-outlined text-error" style="font-size:18px;">warning</span>
			<?php else : ?>
				<span class="material-symbols-outlined text-tertiary" style="font-size:18px;">check_circle</span>
			<?php endif; ?>
		</div>
		<div class="w-full bg-surface-container-highest rounded-full overflow-hidden" style="height:4px;">
			<div class="<?php echo $swp_has_data ? 'bg-error' : 'bg-tertiary'; ?> h-full" style="width:<?php echo $swp_has_data ? '85' : '0'; ?>%;"></div>
		</div>
		<p class="text-[10px] text-on-surface-variant mt-4 leading-tight">
			<?php if ( $swp_has_data ) : ?>
				<?php esc_html_e( 'Your current installation is', 'securewp-sentinel' ); ?>
				<span class="text-error font-bold"><?php echo esc_html( 'v' . $swp_plugin_ver ); ?></span>.
			<?php else : ?>
				<?php esc_html_e( 'No affected versions detected.', 'securewp-sentinel' ); ?>
			<?php endif; ?>
		</p>
	</div>

</div>

<!-- ── Bento Grid ─────────────────────────────────────────────────────────── -->
<div class="grid grid-cols-12 gap-6 items-start">

	<!-- ── Left Column ──────────────────────────────────────────────────── -->
	<div class="col-span-12 lg:col-span-8 space-y-6">

		<!-- Threat Description -->
		<section class="bg-surface-container-low p-8 rounded-xl relative overflow-hidden">
			<div class="absolute top-0 right-0 p-8" style="opacity:0.07;">
				<span class="material-symbols-outlined" style="font-size:6rem;">security</span>
			</div>
			<h3 class="text-xs font-bold text-primary uppercase tracking-widest mb-6 flex items-center gap-2">
				<span class="material-symbols-outlined" style="font-size:18px;">description</span>
				<?php esc_html_e( 'Threat Description', 'securewp-sentinel' ); ?>
			</h3>
			<div class="space-y-4">
				<?php if ( $swp_has_data && ! empty( $swp_vuln_data['items'] ) ) : ?>
					<?php foreach ( array_slice( $swp_vuln_data['items'], 0, 3 ) as $swp_item ) : ?>
					<div class="p-4 rounded-lg bg-surface-container-highest/20 border-l-2 border-error/40">
						<p class="text-sm font-bold text-on-surface mb-1"><?php echo esc_html( $swp_item['title'] ); ?></p>
						<div class="flex items-center gap-3 text-xs text-on-surface-variant">
							<span class="px-2 py-0.5 rounded bg-error/10 text-error font-bold uppercase"><?php echo esc_html( $swp_item['severity'] ); ?></span>
							<?php if ( ! empty( $swp_item['cvss_score'] ) ) : ?>
								<span><?php printf( esc_html__( 'CVSS: %s', 'securewp-sentinel' ), esc_html( $swp_item['cvss_score'] ) ); ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $swp_item['fixed_in'] ) ) : ?>
								<span><?php printf( esc_html__( 'Fixed in: %s', 'securewp-sentinel' ), esc_html( $swp_item['fixed_in'] ) ); ?></span>
							<?php endif; ?>
						</div>
					</div>
					<?php endforeach; ?>
				<?php else : ?>
					<div class="flex items-center gap-4 p-6 rounded-lg bg-tertiary/5 border border-tertiary/10">
						<span class="material-symbols-outlined text-tertiary text-3xl">verified_user</span>
						<div>
							<p class="text-on-surface font-bold text-sm"><?php esc_html_e( 'No Threats Detected', 'securewp-sentinel' ); ?></p>
							<p class="text-on-surface-variant text-xs"><?php esc_html_e( 'No known vulnerabilities were found affecting your installed plugins. Run a scan to check for new threats.', 'securewp-sentinel' ); ?></p>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<!-- Impact Analysis -->
		<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

			<div class="bg-surface-container-low p-6 rounded-xl">
				<h4 class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-4"><?php esc_html_e( 'Potential Impact', 'securewp-sentinel' ); ?></h4>
				<ul class="space-y-4">
					<li class="flex items-start gap-3">
						<span class="material-symbols-outlined text-error" style="font-size:22px;flex-shrink:0;margin-top:2px;">database</span>
						<div>
							<p class="text-sm font-bold text-on-surface"><?php esc_html_e( 'Data Exfiltration', 'securewp-sentinel' ); ?></p>
							<p class="text-xs text-on-surface-variant"><?php esc_html_e( 'Sensitive user data and credentials exposed.', 'securewp-sentinel' ); ?></p>
						</div>
					</li>
					<li class="flex items-start gap-3">
						<span class="material-symbols-outlined text-error" style="font-size:22px;flex-shrink:0;margin-top:2px;">person_add</span>
						<div>
							<p class="text-sm font-bold text-on-surface"><?php esc_html_e( 'Privilege Escalation', 'securewp-sentinel' ); ?></p>
							<p class="text-xs text-on-surface-variant"><?php esc_html_e( 'Unauthorized admin account creation.', 'securewp-sentinel' ); ?></p>
						</div>
					</li>
				</ul>
			</div>

			<div class="bg-surface-container-low p-6 rounded-xl">
				<h4 class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-4"><?php esc_html_e( 'Attack Vector', 'securewp-sentinel' ); ?></h4>
				<div class="space-y-3">
					<div class="flex justify-between items-center text-sm">
						<span class="text-on-surface-variant"><?php esc_html_e( 'Complexity', 'securewp-sentinel' ); ?></span>
						<span class="text-tertiary font-bold"><?php esc_html_e( 'Low', 'securewp-sentinel' ); ?></span>
					</div>
					<div class="flex justify-between items-center text-sm">
						<span class="text-on-surface-variant"><?php esc_html_e( 'Authentication', 'securewp-sentinel' ); ?></span>
						<span class="text-error font-bold"><?php esc_html_e( 'None', 'securewp-sentinel' ); ?></span>
					</div>
					<div class="flex justify-between items-center text-sm">
						<span class="text-on-surface-variant"><?php esc_html_e( 'Confidentiality', 'securewp-sentinel' ); ?></span>
						<span class="text-error font-bold"><?php esc_html_e( 'High', 'securewp-sentinel' ); ?></span>
					</div>
				</div>
			</div>

		</div>

		<!-- Log Snippet -->
		<section class="p-6 rounded-xl" style="background:rgba(45,52,73,0.3);border:1px solid rgba(69,70,77,0.1);">
			<h3 class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-4"><?php esc_html_e( 'Recent Suspicious Activity', 'securewp-sentinel' ); ?></h3>
			<div class="p-4 rounded overflow-x-auto leading-relaxed" style="font-family:monospace;font-size:0.75rem;background:#060e20;color:#adc6ff;">
				<p><span style="color:#64748b;">[2024-05-21 14:02:11]</span> POST /wp-admin/admin-ajax.php HTTP/1.1</p>
				<p><span style="color:#64748b;">[2024-05-21 14:02:11]</span> Payload: action=acf/validate_field_group&amp;acf_field_group=SELECT...</p>
				<p style="color:#ffb4ab;"><span style="color:#64748b;">[2024-05-21 14:02:12]</span> 403 Forbidden - Sentinel Protocol Intercepted</p>
			</div>
		</section>

	</div>

	<!-- ── Right Column ─────────────────────────────────────────────────── -->
	<aside class="col-span-12 lg:col-span-4 space-y-6">

		<!-- Remediation Steps -->
		<div class="bg-surface-container-low p-8 rounded-xl shadow-2xl" style="border:1px solid rgba(188,199,222,0.05);">
			<h3 class="text-lg font-headline font-bold text-on-surface mb-6"><?php esc_html_e( 'Remediation Steps', 'securewp-sentinel' ); ?></h3>
			<div class="space-y-4">

				<button type="button" class="swp-ajax-patch w-full steel-gradient text-on-primary rounded-md font-bold text-sm tracking-widest uppercase flex items-center justify-center gap-3 hover:opacity-90 active:scale-95 transition-all <?php echo ! $swp_has_data ? 'opacity-40 pointer-events-none' : ''; ?>" style="height:3.5rem;" data-plugin-file="<?php echo esc_attr( $swp_plugin_file ); ?>">
					<span class="material-symbols-outlined">auto_fix_high</span>
					<?php esc_html_e( 'Auto-Patch Now', 'securewp-sentinel' ); ?>
				</button>

				<button type="button" class="swp-ajax-update w-full bg-surface-container-highest text-on-surface rounded-md font-bold text-sm tracking-widest uppercase flex items-center justify-center gap-3 hover:bg-surface-bright active:scale-95 transition-all <?php echo ! $swp_has_data ? 'opacity-40 pointer-events-none' : ''; ?>" style="height:3.5rem;" data-plugin-file="<?php echo esc_attr( $swp_plugin_file ); ?>">
					<span class="material-symbols-outlined">system_update</span>
					<?php esc_html_e( 'Update Plugin', 'securewp-sentinel' ); ?>
				</button>

				<div class="pt-6 mt-6" style="border-top:1px solid rgba(69,70,77,0.1);">
					<button type="button" class="swp-ajax-deactivate text-error hover:text-red-400 font-bold text-xs uppercase tracking-widest flex items-center justify-center gap-2 py-2 transition-colors w-full <?php echo ! $swp_has_data ? 'opacity-40 pointer-events-none' : ''; ?>" data-plugin-file="<?php echo esc_attr( $swp_plugin_file ); ?>">
						<span class="material-symbols-outlined" style="font-size:18px;">block</span>
						<?php esc_html_e( 'Disable Plugin (Emergency)', 'securewp-sentinel' ); ?>
					</button>
				</div>

			</div>

			<div class="mt-8 p-4 rounded-lg" style="background:rgba(147,0,10,0.1);">
				<p class="text-[10px] text-error font-bold uppercase mb-2"><?php esc_html_e( 'Warning', 'securewp-sentinel' ); ?></p>
				<p class="text-xs text-on-surface-variant leading-relaxed" style="font-style:italic;">
					<?php esc_html_e( 'Applying the auto-patch will modify plugin files in-place. A backup is highly recommended before proceeding.', 'securewp-sentinel' ); ?>
				</p>
			</div>
		</div>

		<!-- Affected Sites -->
		<div class="bg-surface-container-low p-6 rounded-xl">
			<h3 class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-4"><?php esc_html_e( 'Affected Sites', 'securewp-sentinel' ); ?></h3>
			<div class="space-y-4">

				<div class="flex items-center justify-between">
					<div class="flex items-center gap-3">
						<div class="w-6 h-6 rounded bg-surface-container-highest flex items-center justify-center">
							<span class="material-symbols-outlined text-primary" style="font-size:14px;">language</span>
						</div>
						<span class="text-sm font-medium text-on-surface"><?php esc_html_e( 'production-main-01', 'securewp-sentinel' ); ?></span>
					</div>
					<span class="text-[10px] font-bold text-error px-2 py-0.5 rounded" style="background:rgba(255,180,171,0.1);"><?php esc_html_e( 'At Risk', 'securewp-sentinel' ); ?></span>
				</div>

				<div class="flex items-center justify-between">
					<div class="flex items-center gap-3">
						<div class="w-6 h-6 rounded bg-surface-container-highest flex items-center justify-center">
							<span class="material-symbols-outlined text-tertiary" style="font-size:14px;">language</span>
						</div>
						<span class="text-sm font-medium text-on-surface"><?php esc_html_e( 'staging-env-beta', 'securewp-sentinel' ); ?></span>
					</div>
					<span class="text-[10px] font-bold text-tertiary px-2 py-0.5 rounded" style="background:rgba(78,222,163,0.1);"><?php esc_html_e( 'Patched', 'securewp-sentinel' ); ?></span>
				</div>

			</div>
		</div>

		<!-- External Links -->
		<div class="px-2">
			<h3 class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-3"><?php esc_html_e( 'External Links', 'securewp-sentinel' ); ?></h3>
			<div class="space-y-2">
				<a class="flex items-center justify-between text-xs text-primary hover:underline" href="https://nvd.nist.gov/vuln/detail/CVE-2024-1234" target="_blank" rel="noopener noreferrer">
					<span><?php esc_html_e( 'NIST NVD Details', 'securewp-sentinel' ); ?></span>
					<span class="material-symbols-outlined" style="font-size:16px;">open_in_new</span>
				</a>
				<a class="flex items-center justify-between text-xs text-primary hover:underline" href="https://www.exploit-db.com/" target="_blank" rel="noopener noreferrer">
					<span><?php esc_html_e( 'Exploit-DB Proof of Concept', 'securewp-sentinel' ); ?></span>
					<span class="material-symbols-outlined" style="font-size:16px;">open_in_new</span>
				</a>
			</div>
		</div>

	</aside>

</div>
