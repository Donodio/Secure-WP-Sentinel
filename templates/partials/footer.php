<?php
/**
 * Footer / technical status partial.
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="mt-12 py-8 border-t border-primary/5 bg-surface-container-lowest text-center">
	<div class="flex items-center justify-center gap-8 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">
		<div class="flex items-center gap-2">
			<span class="w-1.5 h-1.5 rounded-full bg-tertiary shadow-[0_0_8px_rgba(78,222,163,0.5)]"></span>
			<?php esc_html_e( 'Firewall Active', 'securewp-sentinel' ); ?>
		</div>
		<div class="flex items-center gap-2">
			<span class="w-1.5 h-1.5 rounded-full bg-tertiary shadow-[0_0_8px_rgba(78,222,163,0.5)]"></span>
			<?php esc_html_e( 'Nodes: 24/24 Online', 'securewp-sentinel' ); ?>
		</div>
		<div class="flex items-center gap-2">
			<span class="w-1.5 h-1.5 rounded-full bg-secondary shadow-[0_0_8px_rgba(173,198,255,0.5)]"></span>
			<?php
			/* translators: %s: API version string */
			printf( esc_html__( 'API: %s', 'securewp-sentinel' ), 'v' . SECUREWP_SENTINEL_VERSION );
			?>
		</div>
	</div>
	<p class="mt-4 text-[10px] text-slate-600"><?php esc_html_e( 'SECUREWP SENTINEL. ENTERPRISE SECURITY INTELLIGENCE.', 'securewp-sentinel' ); ?></p>
</footer>
