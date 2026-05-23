<?php
/**
 * Screen: Onboarding Flow
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$swp_features = array(
	array(
		'icon'    => 'security',
		'cls'     => 'text-primary',
		'dot_bg'  => 'bg-primary',
		'title'   => __( 'Hardened Defense', 'securewp-sentinel' ),
		'desc'    => __( 'Real-time threat neutralisation using the Sentinel Protocol V2.4.', 'securewp-sentinel' ),
	),
	array(
		'icon'    => 'hub',
		'cls'     => 'text-tertiary',
		'dot_bg'  => 'bg-tertiary',
		'title'   => __( 'Agency-Scale Control', 'securewp-sentinel' ),
		'desc'    => __( 'Centralised management for unlimited sites from one mission control.', 'securewp-sentinel' ),
	),
);

$swp_footer_links = array(
	array( 'label' => __( 'Privacy Policy', 'securewp-sentinel' ), 'url' => '#' ),
	array( 'label' => __( 'Security Standards', 'securewp-sentinel' ), 'url' => '#' ),
	array( 'label' => __( 'Documentation', 'securewp-sentinel' ), 'url' => '#' ),
);
?>

<div class="flex items-center justify-center relative overflow-hidden px-6 py-12 min-h-[80vh]">

	<!-- Atmospheric Background Elements -->
	<div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-secondary-container/10 blur-[120px] rounded-full"></div>
	<div class="absolute bottom-[-10%] right-[-10%] w-[30%] h-[30%] bg-tertiary/5 blur-[100px] rounded-full"></div>

	<div class="max-w-6xl w-full grid grid-cols-1 lg:grid-cols-12 gap-12 items-center relative z-10">

		<!-- Left Column: Value Proposition -->
		<div class="lg:col-span-7 space-y-10">
			<div class="space-y-4">
				<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface-container-highest/50">
					<span class="w-2 h-2 rounded-full bg-tertiary animate-pulse"></span>
					<span class="text-xs font-label font-semibold tracking-wider uppercase text-on-tertiary-container"><?php esc_html_e( 'System Ready', 'securewp-sentinel' ); ?></span>
				</div>
				<h1 class="font-headline text-5xl md:text-7xl font-extrabold tracking-tighter text-on-surface leading-[0.95]">
					<?php esc_html_e( 'The Digital', 'securewp-sentinel' ); ?> <br /><span class="text-primary italic"><?php esc_html_e( 'Bastion', 'securewp-sentinel' ); ?></span> <?php esc_html_e( 'Awaits.', 'securewp-sentinel' ); ?>
				</h1>
				<p class="font-body text-lg md:text-xl text-on-surface-variant max-w-xl leading-relaxed"><?php esc_html_e( 'Welcome to SecureWP Sentinel. You\'re seconds away from deploying elite-grade security protocols across your entire WordPress fleet.', 'securewp-sentinel' ); ?></p>
			</div>

			<!-- Feature Bento Mini-Grid -->
			<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
				<?php foreach ( $swp_features as $swp_f ) : ?>
				<div class="p-6 rounded-xl bg-surface-container-low flex gap-3">
					<div class="w-1 self-stretch rounded-full <?php echo esc_attr( $swp_f['dot_bg'] ); ?> flex-shrink-0"></div>
					<div class="space-y-3">
					<span class="material-symbols-outlined <?php echo esc_attr( $swp_f['cls'] ); ?>"><?php echo esc_html( $swp_f['icon'] ); ?></span>
					<h3 class="font-headline font-bold text-on-surface"><?php echo esc_html( $swp_f['title'] ); ?></h3>
					<p class="text-sm text-on-surface-variant"><?php echo esc_html( $swp_f['desc'] ); ?></p>
					</div>
				</div>
				<?php endforeach; ?>
			</div>

			<div class="flex items-center gap-6 pt-4">
				<div class="flex -space-x-3">
					<div class="w-10 h-10 rounded-full border-2 border-surface bg-surface-variant flex items-center justify-center"><span class="material-symbols-outlined text-primary text-sm">person</span></div>
					<div class="w-10 h-10 rounded-full border-2 border-surface bg-surface-variant flex items-center justify-center"><span class="material-symbols-outlined text-primary text-sm">person</span></div>
					<div class="w-10 h-10 rounded-full border-2 border-surface bg-surface-variant flex items-center justify-center"><span class="material-symbols-outlined text-primary text-sm">person</span></div>
				</div>
				<p class="text-sm font-label text-on-surface-variant italic">
					<?php esc_html_e( '"The most sophisticated WP security I\'ve used."', 'securewp-sentinel' ); ?> <br />
					<span class="font-bold text-primary"><?php esc_html_e( '— Digital Ops Lead', 'securewp-sentinel' ); ?></span>
				</p>
			</div>
		</div>

		<!-- Right Column: Setup Step 1 -->
		<div class="lg:col-span-5">
			<div class="glass-panel p-8 md:p-10 rounded-2xl shadow-2xl relative">
				<!-- Progress Bar -->
				<div class="absolute top-0 left-0 w-full h-1 bg-surface-container-highest overflow-hidden rounded-t-2xl">
					<div class="w-1/3 h-full bg-gradient-to-r from-primary to-primary-container"></div>
				</div>

				<div class="flex justify-between items-center mb-10">
					<span class="font-headline font-black text-xl tracking-tighter text-primary"><?php esc_html_e( 'SENTINEL', 'securewp-sentinel' ); ?></span>
					<span class="text-xs font-label font-bold text-on-surface-variant tracking-widest uppercase"><?php esc_html_e( 'Step 01 / 03', 'securewp-sentinel' ); ?></span>
				</div>

				<div class="space-y-8">
					<header>
						<h2 class="font-headline text-3xl font-bold text-on-surface tracking-tight"><?php esc_html_e( 'Connect Your First Site', 'securewp-sentinel' ); ?></h2>
						<p class="text-on-surface-variant mt-2"><?php esc_html_e( 'Enter your primary WordPress URL to begin the hardening process.', 'securewp-sentinel' ); ?></p>
					</header>

					<form class="space-y-6">
						<div class="space-y-2">
							<label class="block text-xs font-label font-bold uppercase tracking-widest text-on-surface-variant ml-1" for="swp-onboard-url"><?php esc_html_e( 'Site URL', 'securewp-sentinel' ); ?></label>
							<div class="relative group">
								<div class="absolute inset-y-0 left-4 flex items-center pointer-events-none text-outline">
									<span class="material-symbols-outlined text-xl">language</span>
								</div>
								<input class="w-full bg-surface-container-lowest border-none rounded-lg py-4 pl-12 pr-4 text-on-surface focus:ring-2 focus:ring-primary/50 transition-all placeholder:text-outline/50" id="swp-onboard-url" placeholder="<?php esc_attr_e( 'https://your-agency-site.com', 'securewp-sentinel' ); ?>" type="text" />
							</div>
						</div>

						<div class="space-y-2">
							<label class="block text-xs font-label font-bold uppercase tracking-widest text-on-surface-variant ml-1" for="swp-onboard-tag"><?php esc_html_e( 'Site Label (Optional)', 'securewp-sentinel' ); ?></label>
							<input class="w-full bg-surface-container-lowest border-none rounded-lg py-4 px-4 text-on-surface focus:ring-2 focus:ring-primary/50 transition-all placeholder:text-outline/50" id="swp-onboard-tag" placeholder="<?php esc_attr_e( 'e.g. Production Cluster A', 'securewp-sentinel' ); ?>" type="text" />
						</div>

						<div class="pt-4 space-y-4">
							<button class="w-full bg-gradient-to-r from-primary to-primary-container py-5 px-6 rounded-lg text-on-primary font-headline font-bold text-lg flex items-center justify-center gap-3 hover:shadow-[0_0_30px_rgba(188,199,222,0.2)] active:scale-[0.98] transition-all" type="submit">
								<?php esc_html_e( 'Connect Your First Site', 'securewp-sentinel' ); ?>
								<span class="material-symbols-outlined">arrow_forward</span>
							</button>
							<button class="w-full py-3 px-6 rounded-lg text-primary font-label font-semibold text-sm hover:bg-surface-container-highest/30 transition-colors" type="button">
								<?php esc_html_e( 'I\'ll add multiple sites later', 'securewp-sentinel' ); ?>
							</button>
						</div>
					</form>

					<div class="pt-8">
						<div class="flex items-start gap-4">
							<div class="w-10 h-10 rounded-full bg-tertiary-container/30 flex items-center justify-center shrink-0">
								<span class="material-symbols-outlined text-tertiary text-xl">verified_user</span>
							</div>
							<div>
								<p class="text-xs font-label font-bold text-on-surface"><?php esc_html_e( 'SECURE DATA PROTOCOL', 'securewp-sentinel' ); ?></p>
								<p class="text-[11px] text-on-surface-variant mt-1 leading-relaxed"><?php esc_html_e( 'Your site credentials are encrypted using AES-256 at rest. Sentinel never stores plain-text passwords.', 'securewp-sentinel' ); ?></p>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Footer Sub-links -->
			<div class="mt-8 flex justify-center gap-8 opacity-60">
				<?php foreach ( $swp_footer_links as $swp_fl ) : ?>
				<a class="text-xs font-label hover:text-primary transition-colors no-underline text-on-surface-variant" href="<?php echo esc_url( $swp_fl['url'] ); ?>"><?php echo esc_html( $swp_fl['label'] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>

	</div>
</div>
