<?php
/**
 * Screen: Plan Comparison
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="max-w-6xl mx-auto">

	<!-- Header Section -->
	<div class="mb-16 text-center">
		<span class="inline-block px-3 py-1 bg-surface-container-high text-tertiary text-[10px] font-bold uppercase tracking-[0.3em] rounded-md mb-4"><?php esc_html_e( 'Subscription Infrastructure', 'securewp-sentinel' ); ?></span>
		<h1 class="font-headline text-5xl font-extrabold text-white mb-6 tracking-tight"><?php esc_html_e( 'Scale Your Security Posture', 'securewp-sentinel' ); ?></h1>
		<p class="text-on-surface-variant max-w-2xl mx-auto font-body text-lg leading-relaxed">
			<?php esc_html_e( 'Choose the defensive tier that matches your infrastructure scale. From single-site protection to global agency governance.', 'securewp-sentinel' ); ?>
		</p>
	</div>

	<!-- Plan Cards (Horizontal Layout) -->
	<div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">

		<!-- Free Plan -->
		<div class="bg-surface-container-low rounded-xl p-8 flex flex-col relative overflow-hidden group border border-transparent hover:border-outline-variant/30 transition-all duration-500 shadow-lg">
			<div class="mb-8">
				<div class="text-on-primary-container font-headline font-bold text-sm tracking-widest uppercase mb-2"><?php esc_html_e( 'Free Core', 'securewp-sentinel' ); ?></div>
				<div class="flex items-baseline gap-1">
					<span class="text-4xl font-headline font-extrabold text-white">$0</span>
					<span class="text-on-surface-variant text-sm font-medium"><?php esc_html_e( '/ month', 'securewp-sentinel' ); ?></span>
				</div>
			</div>
			<p class="text-on-surface-variant text-sm mb-8 leading-relaxed"><?php esc_html_e( 'Essential protection for hobbyists and individual researchers.', 'securewp-sentinel' ); ?></p>
			<div class="mt-auto">
				<button class="w-full py-3 px-6 rounded-lg bg-surface-container-highest text-on-surface-variant font-bold text-sm cursor-not-allowed flex items-center justify-center gap-2" disabled>
					<?php esc_html_e( 'Current Infrastructure', 'securewp-sentinel' ); ?>
				</button>
			</div>
		</div>

		<!-- Pro Plan (Featured) -->
		<div class="bg-surface-container-high rounded-xl p-8 flex flex-col relative overflow-hidden shadow-[0_32px_64px_-16px_rgba(11,19,38,0.5)] border border-primary/20 scale-105 z-10">
			<div class="absolute top-0 right-0 bg-gradient-to-l from-primary to-transparent px-4 py-1 text-[10px] font-bold text-on-primary uppercase tracking-widest rounded-bl-lg"><?php esc_html_e( 'Most Deployed', 'securewp-sentinel' ); ?></div>
			<div class="mb-8">
				<div class="text-primary font-headline font-bold text-sm tracking-widest uppercase mb-2"><?php esc_html_e( 'Pro Sentinel', 'securewp-sentinel' ); ?></div>
				<div class="flex items-baseline gap-1">
					<span class="text-4xl font-headline font-extrabold text-white">$49</span>
					<span class="text-on-surface-variant text-sm font-medium"><?php esc_html_e( '/ month', 'securewp-sentinel' ); ?></span>
				</div>
			</div>
			<p class="text-on-surface-variant text-sm mb-8 leading-relaxed"><?php esc_html_e( 'Advanced automated remediation and expanded site capacity.', 'securewp-sentinel' ); ?></p>
			<div class="mt-auto">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=securewp-sentinel&screen=checkout&plan=pro' ) ); ?>" class="w-full py-3 px-6 rounded-lg bg-gradient-to-r from-primary to-primary-container text-on-primary font-bold text-sm hover:shadow-[0_0_20px_rgba(188,199,222,0.3)] transition-all active:scale-[0.98] flex items-center justify-center no-underline">
					<?php esc_html_e( 'Upgrade to Pro', 'securewp-sentinel' ); ?>
				</a>
			</div>
		</div>

		<!-- Agency Plan -->
		<div class="bg-surface-container-low rounded-xl p-8 flex flex-col relative overflow-hidden group border border-transparent hover:border-outline-variant/30 transition-all duration-500 shadow-lg">
			<div class="mb-8">
				<div class="text-on-primary-container font-headline font-bold text-sm tracking-widest uppercase mb-2"><?php esc_html_e( 'Agency Bastion', 'securewp-sentinel' ); ?></div>
				<div class="flex items-baseline gap-1">
					<span class="text-4xl font-headline font-extrabold text-white">$199</span>
					<span class="text-on-surface-variant text-sm font-medium"><?php esc_html_e( '/ month', 'securewp-sentinel' ); ?></span>
				</div>
			</div>
			<p class="text-on-surface-variant text-sm mb-8 leading-relaxed"><?php esc_html_e( 'Complete governance for agencies managing multiple client stacks.', 'securewp-sentinel' ); ?></p>
			<div class="mt-auto">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=securewp-sentinel&screen=checkout&plan=agency' ) ); ?>" class="w-full py-3 px-6 rounded-lg bg-surface-container-highest text-white font-bold text-sm hover:bg-surface-variant transition-all active:scale-[0.98] border border-outline-variant/30 flex items-center justify-center no-underline">
					<?php esc_html_e( 'Upgrade to Agency', 'securewp-sentinel' ); ?>
				</a>
			</div>
		</div>

	</div>

	<!-- Feature Matrix -->
	<div class="mt-24">
		<h3 class="font-headline text-2xl font-bold text-white mb-10 text-center tracking-tight"><?php esc_html_e( 'Granular Capability Matrix', 'securewp-sentinel' ); ?></h3>

		<div class="overflow-hidden rounded-xl bg-surface-container-low shadow-2xl border border-outline-variant/5">
			<table class="w-full text-left border-collapse">
				<thead>
					<tr class="bg-surface-container-high/50 border-b border-outline-variant/10">
						<th class="p-6 font-headline font-bold text-xs uppercase tracking-widest text-on-primary-container w-1/4"><?php esc_html_e( 'Feature Set', 'securewp-sentinel' ); ?></th>
						<th class="p-6 font-headline font-bold text-xs uppercase tracking-widest text-on-surface-variant text-center"><?php esc_html_e( 'Free', 'securewp-sentinel' ); ?></th>
						<th class="p-6 font-headline font-bold text-xs uppercase tracking-widest text-primary text-center"><?php esc_html_e( 'Pro', 'securewp-sentinel' ); ?></th>
						<th class="p-6 font-headline font-bold text-xs uppercase tracking-widest text-white text-center"><?php esc_html_e( 'Agency', 'securewp-sentinel' ); ?></th>
					</tr>
				</thead>
				<tbody class="text-sm">
					<?php
					$swp_features = array(
						array(
							'name'   => __( 'Vulnerability Scanning', 'securewp-sentinel' ),
							'free'   => 'check',
							'pro'    => 'check',
							'agency' => 'check',
							'alt'    => false,
						),
						array(
							'name'   => __( 'Auto-patching (Vulnerability remediation)', 'securewp-sentinel' ),
							'free'   => 'locked',
							'pro'    => 'check',
							'agency' => 'check',
							'alt'    => false,
						),
						array(
							'name'   => __( 'Multi-site Capacity', 'securewp-sentinel' ),
							'free'   => '1 Site',
							'pro'    => '10 Sites',
							'agency' => 'Unlimited',
							'alt'    => true,
						),
						array(
							'name'   => __( 'Team Access & Roles', 'securewp-sentinel' ),
							'free'   => 'locked',
							'pro'    => '3 Users',
							'agency' => 'check',
							'alt'    => false,
						),
						array(
							'name'   => __( 'Predictive Threat Intelligence', 'securewp-sentinel' ),
							'free'   => 'locked',
							'pro'    => 'locked',
							'agency' => 'check',
							'alt'    => true,
						),
						array(
							'name'   => __( 'Support Response Time', 'securewp-sentinel' ),
							'free'   => '48 Hours',
							'pro'    => '12 Hours',
							'agency' => 'Priority (1 Hour)',
							'alt'    => false,
						),
					);

					foreach ( $swp_features as $swp_feat ) :
						$swp_alt_class = $swp_feat['alt'] ? 'bg-surface-container-lowest/30' : '';
					?>
					<tr class="border-b border-outline-variant/5 <?php echo esc_attr( $swp_alt_class ); ?> hover:bg-surface-container-high/20 transition-colors">
						<td class="p-6 font-medium text-white"><?php echo esc_html( $swp_feat['name'] ); ?></td>
						<?php foreach ( array( 'free', 'pro', 'agency' ) as $swp_tier ) : ?>
						<td class="p-6 text-center">
							<?php if ( 'check' === $swp_feat[ $swp_tier ] ) : ?>
								<span class="material-symbols-outlined text-tertiary" style="font-variation-settings: 'FILL' 1;">check_circle</span>
							<?php elseif ( 'locked' === $swp_feat[ $swp_tier ] ) : ?>
								<div class="flex flex-col items-center gap-1">
									<span class="material-symbols-outlined text-outline-variant/40">lock</span>
									<span class="text-[10px] text-on-surface-variant/40 uppercase font-bold tracking-tighter"><?php esc_html_e( 'Locked', 'securewp-sentinel' ); ?></span>
								</div>
							<?php else :
								$swp_text_class = 'text-on-surface-variant font-medium';
								if ( 'agency' === $swp_tier && strpos( $swp_feat[ $swp_tier ], 'Unlimited' ) !== false ) {
									$swp_text_class = 'text-white font-bold';
								} elseif ( 'agency' === $swp_tier && strpos( $swp_feat[ $swp_tier ], 'Priority' ) !== false ) {
									$swp_text_class = 'text-tertiary font-bold';
								}
							?>
								<span class="<?php echo esc_attr( $swp_text_class ); ?>"><?php echo esc_html( $swp_feat[ $swp_tier ] ); ?></span>
							<?php endif; ?>
						</td>
						<?php endforeach; ?>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<!-- Enterprise CTA -->
	<div class="mt-24 grid grid-cols-1 md:grid-cols-2 gap-0 items-center bg-surface-container-low rounded-2xl overflow-hidden shadow-2xl border border-outline-variant/5">
		<div class="p-12">
			<h3 class="font-headline text-3xl font-bold text-white mb-4"><?php esc_html_e( 'Enterprise Grade Security for Everyone', 'securewp-sentinel' ); ?></h3>
			<p class="text-on-surface-variant mb-8 leading-relaxed">
				<?php esc_html_e( 'Need a custom deployment for large-scale infrastructure? Our engineering team builds bespoke instances for organizations with over 1,000 active nodes.', 'securewp-sentinel' ); ?>
			</p>
			<button class="flex items-center gap-3 text-primary font-bold hover:gap-5 transition-all">
				<?php esc_html_e( 'Contact Enterprise Sales', 'securewp-sentinel' ); ?>
				<span class="material-symbols-outlined">arrow_forward</span>
			</button>
		</div>
		<div class="h-80 relative bg-surface-container-highest">
			<div class="absolute inset-0 bg-gradient-to-r from-surface-container-low via-transparent to-transparent z-10"></div>
			<div class="absolute inset-0 flex items-center justify-center opacity-20">
				<span class="material-symbols-outlined text-[180px] text-primary" style="font-variation-settings: 'FILL' 1;">security</span>
			</div>
		</div>
	</div>

</div>
