<?php
/**
 * Screen: System Settings — Protocol Settings
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ─── Load saved settings ─────────────────────────────────────────────────────
$swp_settings = get_option( 'securewp_sentinel_settings', array() );
$swp_defaults = array(
	'api_key'            => '',
	'api_provider'       => 'wpscan',
	'auto_patch_enabled' => false,
	'email_enabled'      => true,
	'webhook_enabled'    => false,
	'webhook_url'        => '',
	'severity_matrix'    => array(
		'emergency' => array( 'dashboard' => true, 'email' => true, 'webhook' => true ),
		'critical'  => array( 'dashboard' => true, 'email' => true, 'webhook' => true ),
		'warning'   => array( 'dashboard' => true, 'email' => true, 'webhook' => false ),
		'status'    => array( 'dashboard' => true, 'email' => false, 'webhook' => false ),
	),
);
$swp_settings = wp_parse_args( $swp_settings, $swp_defaults );
$swp_matrix   = $swp_settings['severity_matrix'];

// Mask API key for display.
$swp_api_key_display = '';
if ( ! empty( $swp_settings['api_key'] ) ) {
	$k = $swp_settings['api_key'];
	$swp_api_key_display = strlen( $k ) > 8
		? substr( $k, 0, 4 ) . str_repeat( '•', strlen( $k ) - 8 ) . substr( $k, -4 )
		: str_repeat( '•', strlen( $k ) );
}
?>

<!-- ── Page Header ────────────────────────────────────────────────────────── -->
<header class="mb-12">
	<h2 class="font-headline font-extrabold text-on-surface tracking-tight mb-2" style="font-size:2.25rem;"><?php esc_html_e( 'Protocol Settings', 'securewp-sentinel' ); ?></h2>
	<p class="text-on-surface-variant text-sm"><?php esc_html_e( "Configure your digital bastion's operational parameters and defensive alerts.", 'securewp-sentinel' ); ?></p>
</header>

<!-- ── Two-Column Layout ──────────────────────────────────────────────────── -->
<div class="flex flex-col lg:flex-row gap-12">

	<!-- ── Sub-Navigation (Vertical Tabs) ─────────────────────────────────── -->
	<nav class="space-y-2" style="width:16rem;flex-shrink:0;">
		<a href="#" class="flex items-center justify-between group px-4 py-3 rounded-lg text-on-surface-variant hover:bg-surface-container-high transition-all">
			<span class="text-sm font-medium"><?php esc_html_e( 'General', 'securewp-sentinel' ); ?></span>
			<span class="material-symbols-outlined text-sm" style="opacity:0;transition:opacity 0.15s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0'">chevron_right</span>
		</a>
		<a href="#" class="flex items-center justify-between px-4 py-3 rounded-lg bg-surface-container-highest text-primary shadow-xl" style="border-left:2px solid #bcc7de;">
			<span class="text-sm font-bold"><?php esc_html_e( 'Notifications', 'securewp-sentinel' ); ?></span>
			<span class="material-symbols-outlined text-sm">notifications</span>
		</a>
		<a href="#" class="flex items-center justify-between group px-4 py-3 rounded-lg text-on-surface-variant hover:bg-surface-container-high transition-all">
			<span class="text-sm font-medium"><?php esc_html_e( 'API Keys', 'securewp-sentinel' ); ?></span>
			<span class="material-symbols-outlined text-sm" style="opacity:0;transition:opacity 0.15s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0'">key</span>
		</a>
		<a href="#" class="flex items-center justify-between group px-4 py-3 rounded-lg text-on-surface-variant hover:bg-surface-container-high transition-all">
			<span class="text-sm font-medium"><?php esc_html_e( 'Scan Frequency', 'securewp-sentinel' ); ?></span>
			<span class="material-symbols-outlined text-sm" style="opacity:0;transition:opacity 0.15s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0'">update</span>
		</a>
	</nav>

	<!-- ── Configuration Content ──────────────────────────────────────────── -->
	<div class="flex-1 space-y-12">
		<form method="post" action="">
			<?php wp_nonce_field( 'securewp_save_settings', '_swp_settings_nonce' ); ?>

			<!-- ── Alert Delivery Channels ────────────────────────────────── -->
			<section>
				<h3 class="text-xs uppercase font-bold text-outline-variant mb-6" style="letter-spacing:0.2em;"><?php esc_html_e( 'Alert Delivery Channels', 'securewp-sentinel' ); ?></h3>
				<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

					<!-- Email Gateway -->
					<div class="bg-surface-container-low p-6 rounded-xl shadow-2xl" style="border-top:1px solid rgba(255,255,255,0.05);">
						<div class="flex items-center justify-between mb-8">
							<div class="flex items-center gap-4">
								<div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background:rgba(188,199,222,0.1);">
									<span class="material-symbols-outlined text-primary">mail</span>
								</div>
								<div>
									<h4 class="font-bold text-on-surface"><?php esc_html_e( 'Email Gateway', 'securewp-sentinel' ); ?></h4>
									<p class="text-xs text-on-surface-variant"><?php esc_html_e( 'Primary reporting channel', 'securewp-sentinel' ); ?></p>
								</div>
							</div>
							<!-- CSS Toggle Switch -->
							<label class="relative inline-flex items-center cursor-pointer" style="flex-shrink:0;">
								<input type="checkbox" name="swp_email_enabled" id="swp_email_enabled" class="sr-only peer" <?php checked( $swp_settings['email_enabled'] ); ?> />
								<div class="w-11 h-6 rounded-full peer bg-surface-container-highest peer-checked:bg-primary after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border after:border-gray-300 after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full peer-checked:after:border-white"></div>
							</label>
						</div>
						<div class="space-y-4">
							<div class="flex justify-between items-center py-2">
								<span class="text-sm text-on-surface"><?php esc_html_e( 'Critical Breaches', 'securewp-sentinel' ); ?></span>
								<span class="px-2 py-0.5 rounded text-error text-[10px] font-bold uppercase tracking-widest" style="background:rgba(255,180,171,0.1);"><?php esc_html_e( 'Active', 'securewp-sentinel' ); ?></span>
							</div>
							<div class="flex justify-between items-center py-2" style="border-top:1px solid rgba(69,70,77,0.1);">
								<span class="text-sm text-on-surface"><?php esc_html_e( 'Weekly Diagnostics', 'securewp-sentinel' ); ?></span>
								<span class="px-2 py-0.5 rounded text-tertiary text-[10px] font-bold uppercase tracking-widest" style="background:rgba(78,222,163,0.1);"><?php esc_html_e( 'Active', 'securewp-sentinel' ); ?></span>
							</div>
						</div>
					</div>

					<!-- Webhook Endpoint -->
					<div class="bg-surface-container-low p-6 rounded-xl shadow-2xl" style="border-top:1px solid rgba(255,255,255,0.05);">
						<div class="flex items-center justify-between mb-8">
							<div class="flex items-center gap-4">
								<div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background:rgba(78,222,163,0.1);">
									<span class="material-symbols-outlined text-tertiary">webhook</span>
								</div>
								<div>
									<h4 class="font-bold text-on-surface"><?php esc_html_e( 'Webhook Endpoint', 'securewp-sentinel' ); ?></h4>
									<p class="text-xs text-on-surface-variant"><?php esc_html_e( 'Real-time JSON streams', 'securewp-sentinel' ); ?></p>
								</div>
							</div>
							<!-- CSS Toggle Switch -->
							<label class="relative inline-flex items-center cursor-pointer" style="flex-shrink:0;">
								<input type="checkbox" name="swp_webhook_enabled" id="swp_webhook_enabled" class="sr-only peer" <?php checked( $swp_settings['webhook_enabled'] ); ?> />
								<div class="w-11 h-6 rounded-full peer bg-surface-container-highest peer-checked:bg-tertiary after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border after:border-gray-300 after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full peer-checked:after:border-white"></div>
							</label>
						</div>
						<div class="space-y-2">
							<label class="text-[10px] text-outline uppercase font-bold tracking-widest"><?php esc_html_e( 'Target URL', 'securewp-sentinel' ); ?></label>
							<div class="flex gap-2">
								<input type="text" name="swp_webhook_url" id="swp_webhook_url" value="<?php echo esc_attr( $swp_settings['webhook_url'] ); ?>" placeholder="https://hooks.slack.com/services/..." class="flex-1 rounded-lg py-2 px-3 text-xs text-on-surface-variant" style="font-family:monospace;" />
								<button type="button" class="p-2 bg-surface-container-high rounded-lg text-on-surface-variant hover:text-on-surface transition-colors">
									<span class="material-symbols-outlined text-sm">content_copy</span>
								</button>
							</div>
						</div>
					</div>

				</div>
			</section>

			<!-- ── Severity Matrix Mapping ────────────────────────────────── -->
			<section>
				<h3 class="text-xs uppercase font-bold text-outline-variant mb-6" style="letter-spacing:0.2em;"><?php esc_html_e( 'Severity Matrix Mapping', 'securewp-sentinel' ); ?></h3>
				<div class="bg-surface-container-low rounded-xl overflow-hidden shadow-2xl" style="border:1px solid rgba(69,70,77,0.05);">
					<table class="w-full text-left border-collapse">
						<thead class="bg-surface-container-high">
							<tr>
								<th class="px-6 py-4 text-[10px] font-bold text-outline-variant uppercase" style="letter-spacing:0.1em;"><?php esc_html_e( 'Event Severity', 'securewp-sentinel' ); ?></th>
								<th class="px-6 py-4 text-[10px] font-bold text-outline-variant uppercase text-center" style="letter-spacing:0.1em;"><?php esc_html_e( 'Dashboard', 'securewp-sentinel' ); ?></th>
								<th class="px-6 py-4 text-[10px] font-bold text-outline-variant uppercase text-center" style="letter-spacing:0.1em;"><?php esc_html_e( 'Email', 'securewp-sentinel' ); ?></th>
								<th class="px-6 py-4 text-[10px] font-bold text-outline-variant uppercase text-center" style="letter-spacing:0.1em;"><?php esc_html_e( 'Webhook', 'securewp-sentinel' ); ?></th>
							</tr>
						</thead>
						<tbody>

							<tr class="transition-colors" style="border-bottom:1px solid rgba(69,70,77,0.1);" onmouseover="this.style.background='rgba(255,255,255,0.02)'" onmouseout="this.style.background=''">
								<td class="px-6 py-5">
									<div class="flex items-center gap-3">
										<span class="w-2 h-2 rounded-full bg-error animate-pulse" style="box-shadow:0 0 10px rgba(255,180,171,0.5);flex-shrink:0;"></span>
										<span class="text-sm font-medium text-on-surface"><?php esc_html_e( 'Emergency (Lvl 0)', 'securewp-sentinel' ); ?></span>
									</div>
								</td>
								<td class="px-6 py-5 text-center"><input type="checkbox" name="swp_matrix[emergency][dashboard]" <?php checked( ! empty( $swp_matrix['emergency']['dashboard'] ) ); ?> class="rounded" style="border-color:#45464d;background:transparent;" /></td>
								<td class="px-6 py-5 text-center"><input type="checkbox" name="swp_matrix[emergency][email]" <?php checked( ! empty( $swp_matrix['emergency']['email'] ) ); ?> class="rounded" style="border-color:#45464d;background:transparent;" /></td>
								<td class="px-6 py-5 text-center"><input type="checkbox" name="swp_matrix[emergency][webhook]" <?php checked( ! empty( $swp_matrix['emergency']['webhook'] ) ); ?> class="rounded" style="border-color:#45464d;background:transparent;" /></td>
							</tr>

							<tr class="transition-colors" style="border-bottom:1px solid rgba(69,70,77,0.1);" onmouseover="this.style.background='rgba(255,255,255,0.02)'" onmouseout="this.style.background=''">
								<td class="px-6 py-5">
									<div class="flex items-center gap-3">
										<span class="w-2 h-2 rounded-full" style="background:#fb923c;flex-shrink:0;"></span>
										<span class="text-sm font-medium text-on-surface"><?php esc_html_e( 'Critical Threat (Lvl 1)', 'securewp-sentinel' ); ?></span>
									</div>
								</td>
								<td class="px-6 py-5 text-center"><input type="checkbox" name="swp_matrix[critical][dashboard]" <?php checked( ! empty( $swp_matrix['critical']['dashboard'] ) ); ?> class="rounded" style="border-color:#45464d;background:transparent;" /></td>
								<td class="px-6 py-5 text-center"><input type="checkbox" name="swp_matrix[critical][email]" <?php checked( ! empty( $swp_matrix['critical']['email'] ) ); ?> class="rounded" style="border-color:#45464d;background:transparent;" /></td>
								<td class="px-6 py-5 text-center"><input type="checkbox" name="swp_matrix[critical][webhook]" <?php checked( ! empty( $swp_matrix['critical']['webhook'] ) ); ?> class="rounded" style="border-color:#45464d;background:transparent;" /></td>
							</tr>

							<tr class="transition-colors" style="border-bottom:1px solid rgba(69,70,77,0.1);" onmouseover="this.style.background='rgba(255,255,255,0.02)'" onmouseout="this.style.background=''">
								<td class="px-6 py-5">
									<div class="flex items-center gap-3">
										<span class="w-2 h-2 rounded-full" style="background:#facc15;flex-shrink:0;"></span>
										<span class="text-sm font-medium text-on-surface"><?php esc_html_e( 'Warning (Lvl 2)', 'securewp-sentinel' ); ?></span>
									</div>
								</td>
								<td class="px-6 py-5 text-center"><input type="checkbox" name="swp_matrix[warning][dashboard]" <?php checked( ! empty( $swp_matrix['warning']['dashboard'] ) ); ?> class="rounded" style="border-color:#45464d;background:transparent;" /></td>
								<td class="px-6 py-5 text-center"><input type="checkbox" name="swp_matrix[warning][email]" <?php checked( ! empty( $swp_matrix['warning']['email'] ) ); ?> class="rounded" style="border-color:#45464d;background:transparent;" /></td>
								<td class="px-6 py-5 text-center"><input type="checkbox" name="swp_matrix[warning][webhook]" <?php checked( ! empty( $swp_matrix['warning']['webhook'] ) ); ?> class="rounded" style="border-color:#45464d;background:transparent;" /></td>
							</tr>

							<tr class="transition-colors" onmouseover="this.style.background='rgba(255,255,255,0.02)'" onmouseout="this.style.background=''">
								<td class="px-6 py-5">
									<div class="flex items-center gap-3">
										<span class="w-2 h-2 rounded-full bg-tertiary" style="flex-shrink:0;"></span>
										<span class="text-sm font-medium text-on-surface"><?php esc_html_e( 'Status Update (Lvl 3)', 'securewp-sentinel' ); ?></span>
									</div>
								</td>
								<td class="px-6 py-5 text-center"><input type="checkbox" name="swp_matrix[status][dashboard]" <?php checked( ! empty( $swp_matrix['status']['dashboard'] ) ); ?> class="rounded" style="border-color:#45464d;background:transparent;" /></td>
								<td class="px-6 py-5 text-center"><input type="checkbox" name="swp_matrix[status][email]" <?php checked( ! empty( $swp_matrix['status']['email'] ) ); ?> class="rounded" style="border-color:#45464d;background:transparent;" /></td>
								<td class="px-6 py-5 text-center"><input type="checkbox" name="swp_matrix[status][webhook]" <?php checked( ! empty( $swp_matrix['status']['webhook'] ) ); ?> class="rounded" style="border-color:#45464d;background:transparent;" /></td>
							</tr>

						</tbody>
					</table>
				</div>
			</section>

			<!-- ── WPScan API Key ───────────────────────────────────────── -->
			<section>
				<div class="p-8 rounded-xl mb-8" style="background:linear-gradient(135deg,rgba(34,42,61,0.5) 0%,#131b2e 100%);border:1px solid rgba(69,70,77,0.2);">
					<div class="flex flex-col md:flex-row md:items-center justify-between gap-8 mb-8">
						<div class="space-y-2">
							<h3 class="font-bold text-on-surface text-lg"><?php esc_html_e( 'WPScan API Key', 'securewp-sentinel' ); ?></h3>
							<p class="text-sm text-on-surface-variant max-w-md"><?php esc_html_e( 'Required for vulnerability scanning. Get a free key at wpscan.com.', 'securewp-sentinel' ); ?></p>
						</div>
						<?php if ( ! empty( $swp_settings['api_key'] ) ) : ?>
							<span class="px-3 py-1 rounded-full bg-tertiary/10 text-tertiary text-xs font-bold"><?php esc_html_e( 'Connected', 'securewp-sentinel' ); ?></span>
						<?php else : ?>
							<span class="px-3 py-1 rounded-full bg-error/10 text-error text-xs font-bold"><?php esc_html_e( 'Not configured', 'securewp-sentinel' ); ?></span>
						<?php endif; ?>
					</div>

					<div class="space-y-2">
						<label class="text-[10px] text-outline uppercase font-bold tracking-widest"><?php esc_html_e( 'API Token', 'securewp-sentinel' ); ?></label>
						<div class="flex gap-2">
							<input type="password" name="swp_api_key" id="swp_api_key" value="<?php echo esc_attr( $swp_settings['api_key'] ); ?>" placeholder="<?php esc_attr_e( 'Paste your WPScan API token here...', 'securewp-sentinel' ); ?>" class="flex-1 rounded-lg py-2 px-3 text-xs text-on-surface-variant" style="font-family:monospace;" />
							<button type="button" id="btn-toggle-api-key" class="p-2 bg-surface-container-high rounded-lg text-on-surface-variant hover:text-on-surface transition-colors" title="<?php esc_attr_e( 'Toggle visibility', 'securewp-sentinel' ); ?>">
								<span class="material-symbols-outlined text-sm">visibility</span>
							</button>
						</div>
						<p class="text-[10px] text-on-surface-variant mt-1"><?php esc_html_e( 'Free tier: 25 API calls / day. Results are cached for 24 hours.', 'securewp-sentinel' ); ?></p>
					</div>
				</div>
			</section>

			<!-- ── Payment Configuration ────────────────────────────────── -->
			<section>
				<div class="p-8 rounded-xl" style="background:linear-gradient(135deg,rgba(34,42,61,0.5) 0%,#131b2e 100%);border:1px solid rgba(69,70,77,0.2);">
					<div class="flex flex-col md:flex-row md:items-center justify-between gap-8 mb-8">
						<div class="space-y-2">
							<h3 class="font-bold text-on-surface text-lg"><?php esc_html_e( 'Payment Gateway', 'securewp-sentinel' ); ?></h3>
							<p class="text-sm text-on-surface-variant max-w-md"><?php esc_html_e( 'Configure your payment environment. All transactions are securely processed via Sentinel Pay.', 'securewp-sentinel' ); ?></p>
						</div>
						<div class="flex items-center gap-4 bg-surface-container-high p-1 rounded-lg">
							<button type="button" id="swp-env-sandbox" class="swp-env-toggle px-4 py-1.5 rounded-md text-xs font-bold transition-all <?php echo ( empty( $swp_settings['payment_env'] ) || 'sandbox' === $swp_settings['payment_env'] ) ? 'bg-primary text-on-primary shadow-lg' : 'text-on-surface-variant hover:text-on-surface'; ?>" data-env="sandbox">
								<?php esc_html_e( 'SANDBOX', 'securewp-sentinel' ); ?>
							</button>
							<button type="button" id="swp-env-live" class="swp-env-toggle px-4 py-1.5 rounded-md text-xs font-bold transition-all <?php echo ( ! empty( $swp_settings['payment_env'] ) && 'live' === $swp_settings['payment_env'] ) ? 'bg-error text-on-primary shadow-lg' : 'text-on-surface-variant hover:text-on-surface'; ?>" data-env="live">
								<?php esc_html_e( 'LIVE', 'securewp-sentinel' ); ?>
							</button>
							<input type="hidden" name="swp_payment_env" id="swp_payment_env" value="<?php echo esc_attr( ! empty( $swp_settings['payment_env'] ) ? $swp_settings['payment_env'] : 'sandbox' ); ?>" />
						</div>
					</div>

					<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
						<div class="space-y-2">
							<label class="text-[10px] text-outline uppercase font-bold tracking-widest"><?php esc_html_e( 'Public Key', 'securewp-sentinel' ); ?></label>
							<input type="text" name="swp_payment_public_key" id="swp_payment_public_key" value="<?php echo esc_attr( ! empty( $swp_settings['payment_public_key'] ) ? $swp_settings['payment_public_key'] : '' ); ?>" placeholder="pk_test_..." class="rounded-lg py-2 px-3 text-xs text-on-surface-variant w-full" style="font-family:monospace;" />
						</div>
						<div class="space-y-2">
							<label class="text-[10px] text-outline uppercase font-bold tracking-widest"><?php esc_html_e( 'Secret Key', 'securewp-sentinel' ); ?></label>
							<input type="password" name="swp_payment_secret_key" id="swp_payment_secret_key" value="<?php echo esc_attr( ! empty( $swp_settings['payment_secret_key'] ) ? $swp_settings['payment_secret_key'] : '' ); ?>" placeholder="sk_test_..." class="rounded-lg py-2 px-3 text-xs text-on-surface-variant w-full" style="font-family:monospace;" />
						</div>
					</div>
				</div>
			</section>

			<!-- ── Form Actions ───────────────────────────────────────────── -->
			<footer class="flex items-center justify-end gap-4 pt-8" style="border-top:1px solid rgba(69,70,77,0.1);">
				<button type="button" class="px-6 py-2 text-sm font-semibold text-on-surface-variant hover:text-on-surface transition-colors" onclick="window.location.reload();">
					<?php esc_html_e( 'Discard Changes', 'securewp-sentinel' ); ?>
				</button>
				<button type="button" id="btn-save-settings" class="px-8 py-3 text-on-primary font-bold text-sm rounded-lg shadow-xl active:scale-95 transition-all" style="background:linear-gradient(to right,#bcc7de,#0c1829);box-shadow:0 8px 24px rgba(188,199,222,0.1);">
					<?php esc_html_e( 'Save Configuration', 'securewp-sentinel' ); ?>
				</button>
			</footer>

		</form>
	</div>

</div>
