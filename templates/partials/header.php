<?php
/**
 * Top navigation bar partial.
 *
 * @package SecureWP\Sentinel
 *
 * @var string $current_screen The current screen slug.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$current_screen = isset( $current_screen ) ? $current_screen : 'dashboard';
$scan_url       = admin_url( 'admin.php?page=securewp-sentinel&action=scan' );
?>
<header class="swp-header fixed top-0 right-0 left-64 h-16 z-30 bg-[#0b1326]/80 backdrop-blur-xl flex justify-between items-center px-8 w-full">
	<div class="flex items-center gap-8">
		<span class="text-2xl font-headline font-black text-[#bcc7de] tracking-wider uppercase"><?php esc_html_e( 'SecureWP Sentinel', 'securewp-sentinel' ); ?></span>
		<div class="hidden md:flex gap-6 text-sm font-medium">
			<a class="<?php echo 'dashboard' === $current_screen ? 'text-[#bcc7de] border-b-2 border-[#bcc7de] pb-1' : 'text-slate-500 hover:text-white'; ?> transition-colors" href="<?php echo esc_url( admin_url( 'admin.php?page=securewp-sentinel&screen=dashboard' ) ); ?>"><?php esc_html_e( 'Dashboard', 'securewp-sentinel' ); ?></a>
			<a class="<?php echo 'sites' === $current_screen ? 'text-[#bcc7de] border-b-2 border-[#bcc7de] pb-1' : 'text-slate-500 hover:text-white'; ?> transition-colors" href="<?php echo esc_url( admin_url( 'admin.php?page=securewp-sentinel&screen=sites' ) ); ?>"><?php esc_html_e( 'Sites', 'securewp-sentinel' ); ?></a>
		</div>
	</div>
	<div class="flex items-center gap-6">
		<div class="relative group hidden lg:block">
			<span class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-slate-400" style="font-size:16px;">search</span>
			<input class="bg-surface-container-high/50 border-none rounded-full py-2 pl-9 pr-4 text-sm w-56 focus:ring-1 focus:ring-primary/50 text-on-surface placeholder:text-slate-500 placeholder:pl-1" placeholder="<?php esc_attr_e( 'Search...', 'securewp-sentinel' ); ?>" type="text" />
		</div>
		<div class="flex items-center gap-4">
			<button class="relative p-2 text-slate-400 hover:text-white transition-colors">
				<span class="material-symbols-outlined">notifications</span>
				<span class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full border-2 border-surface"></span>
			</button>
			<button type="button" class="swp-scan-trigger bg-gradient-to-br from-primary to-primary-container text-on-primary px-5 py-1.5 rounded-md text-sm font-bold shadow-lg shadow-primary/10 hover:opacity-90 transition-all active:scale-95">
				<?php esc_html_e( 'Scan Now', 'securewp-sentinel' ); ?>
			</button>
		</div>
	</div>
</header>
