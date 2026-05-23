<?php
/**
 * Screen: Billing Dashboard
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<!-- Dashboard Header -->
<div class="mb-10">
	<h2 class="font-headline text-3xl font-extrabold tracking-tight text-on-surface mb-2"><?php esc_html_e( 'Billing Dashboard', 'securewp-sentinel' ); ?></h2>
	<p class="text-on-surface-variant max-w-2xl"><?php esc_html_e( 'Manage your subscription architecture, monitor resource allocation, and analyze transactional history within the bastion.', 'securewp-sentinel' ); ?></p>
</div>

<!-- Bento Grid Layout -->
<div class="grid grid-cols-12 gap-6 mb-8">

	<!-- Current Plan Card (High Visibility) -->
	<div class="col-span-12 lg:col-span-5 bg-surface-container-low p-8 rounded-xl relative overflow-hidden group shadow-lg">
		<div class="absolute top-0 right-0 p-4 opacity-10">
			<span class="material-symbols-outlined text-8xl" style="font-variation-settings: 'FILL' 1;">workspace_premium</span>
		</div>
		<div class="relative z-10 h-full flex flex-col">
			<div class="flex items-center gap-2 mb-6">
				<span class="bg-primary-container text-primary text-[10px] font-bold px-2 py-0.5 rounded tracking-tighter uppercase"><?php esc_html_e( 'Active Plan', 'securewp-sentinel' ); ?></span>
			</div>
			<h3 class="font-headline text-4xl font-bold mb-2"><?php esc_html_e( 'Free Tier', 'securewp-sentinel' ); ?></h3>
			<p class="text-on-surface-variant text-sm mb-8 max-w-xs"><?php esc_html_e( 'Your current infrastructure is operating on the standard protection layer. Upgrade to unlock advanced heuristic analysis.', 'securewp-sentinel' ); ?></p>
			<div class="mt-auto">
				<p class="text-[10px] uppercase tracking-widest text-on-primary-container mb-4"><?php esc_html_e( 'Next Billing Date:', 'securewp-sentinel' ); ?> <span class="text-on-surface"><?php esc_html_e( 'N/A', 'securewp-sentinel' ); ?></span></p>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=securewp-sentinel&screen=plan-comparison' ) ); ?>" class="inline-block px-8 py-3 bg-gradient-to-r from-primary to-primary-container text-on-primary font-bold rounded-md shadow-xl shadow-primary-container/30 transition-all hover:-translate-y-0.5 active:scale-95 no-underline">
					<?php esc_html_e( 'UPGRADE TO PRO', 'securewp-sentinel' ); ?>
				</a>
			</div>
		</div>
	</div>

	<!-- Usage Stats Cluster -->
	<div class="col-span-12 lg:col-span-7 grid grid-cols-2 gap-6">

		<!-- Sites Widget -->
		<div class="bg-surface-container-low p-6 rounded-xl flex flex-col justify-between shadow-lg">
			<div>
				<div class="flex justify-between items-start mb-4">
					<span class="material-symbols-outlined text-tertiary">language</span>
					<span class="text-on-surface-variant text-[10px] font-bold uppercase tracking-wider"><?php esc_html_e( 'Site Allocation', 'securewp-sentinel' ); ?></span>
				</div>
				<div class="flex items-baseline gap-2">
					<span class="text-4xl font-headline font-bold">1</span>
					<span class="text-on-surface-variant"><?php esc_html_e( '/ 3 Sites', 'securewp-sentinel' ); ?></span>
				</div>
			</div>
			<div class="mt-6">
				<div class="h-1.5 w-full bg-surface-container-highest rounded-full overflow-hidden">
					<div class="h-full bg-tertiary w-1/3"></div>
				</div>
				<p class="text-[10px] text-on-surface-variant mt-2"><?php esc_html_e( '33% capacity utilized', 'securewp-sentinel' ); ?></p>
			</div>
		</div>

		<!-- Monthly Scans Widget -->
		<div class="bg-surface-container-low p-6 rounded-xl flex flex-col justify-between shadow-lg">
			<div>
				<div class="flex justify-between items-start mb-4">
					<span class="material-symbols-outlined text-secondary">security</span>
					<span class="text-on-surface-variant text-[10px] font-bold uppercase tracking-wider"><?php esc_html_e( 'Monthly Scans', 'securewp-sentinel' ); ?></span>
				</div>
				<div class="flex items-baseline gap-2">
					<span class="text-4xl font-headline font-bold">42</span>
					<span class="text-on-surface-variant"><?php esc_html_e( '/ 100 scans', 'securewp-sentinel' ); ?></span>
				</div>
			</div>
			<div class="mt-6">
				<div class="h-1.5 w-full bg-surface-container-highest rounded-full overflow-hidden">
					<div class="h-full bg-secondary w-[42%]"></div>
				</div>
				<p class="text-[10px] text-on-surface-variant mt-2"><?php esc_html_e( 'Next reset: Oct 14, 2023', 'securewp-sentinel' ); ?></p>
			</div>
		</div>

		<!-- Advanced Reporting CTA -->
		<div class="col-span-2 bg-surface-container-low p-6 rounded-xl flex items-center gap-8 shadow-lg">
			<div class="flex-1">
				<h4 class="text-sm font-semibold mb-1"><?php esc_html_e( 'Advanced Reporting', 'securewp-sentinel' ); ?></h4>
				<p class="text-xs text-on-surface-variant"><?php esc_html_e( 'Unlock detailed PDF vulnerability reports and automated site patching with a premium plan.', 'securewp-sentinel' ); ?></p>
			</div>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=securewp-sentinel&screen=plan-comparison' ) ); ?>" class="text-primary text-xs font-bold px-4 py-2 bg-surface-container-highest hover:bg-surface-variant transition-colors rounded-md no-underline">
				<?php esc_html_e( 'VIEW PLANS', 'securewp-sentinel' ); ?>
			</a>
		</div>

	</div>
</div>

<!-- Billing History Section -->
<section class="mt-12">
	<div class="flex items-center justify-between mb-6">
		<h3 class="font-headline text-xl font-bold"><?php esc_html_e( 'Billing History', 'securewp-sentinel' ); ?></h3>
		<button class="flex items-center gap-2 text-xs text-on-surface-variant hover:text-on-surface transition-colors">
			<span class="material-symbols-outlined text-sm">filter_list</span>
			<span><?php esc_html_e( 'Filter History', 'securewp-sentinel' ); ?></span>
		</button>
	</div>

	<!-- Table Container -->
	<div class="bg-surface-container-low rounded-xl overflow-hidden shadow-2xl border border-outline-variant/5">
		<table class="w-full text-left border-collapse">
			<thead>
				<tr class="bg-surface-container-high border-b border-outline-variant/10">
					<th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-on-surface-variant"><?php esc_html_e( 'Transaction Date', 'securewp-sentinel' ); ?></th>
					<th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-on-surface-variant"><?php esc_html_e( 'Plan Detail', 'securewp-sentinel' ); ?></th>
					<th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-on-surface-variant"><?php esc_html_e( 'Amount', 'securewp-sentinel' ); ?></th>
					<th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-on-surface-variant"><?php esc_html_e( 'Status', 'securewp-sentinel' ); ?></th>
					<th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-on-surface-variant text-right"><?php esc_html_e( 'Invoice', 'securewp-sentinel' ); ?></th>
				</tr>
			</thead>
			<tbody class="text-sm divide-y divide-outline-variant/5">
				<?php
				$swp_billing_history = array(
					array( 'date' => 'Sep 14, 2023', 'plan' => 'Sentinel Free Tier Renewal', 'amount' => '$0.00' ),
					array( 'date' => 'Aug 14, 2023', 'plan' => 'Sentinel Free Tier Renewal', 'amount' => '$0.00' ),
					array( 'date' => 'Jul 14, 2023', 'plan' => 'Sentinel Free Tier Renewal', 'amount' => '$0.00' ),
				);
				foreach ( $swp_billing_history as $swp_i => $swp_tx ) :
					$swp_row_bg = ( $swp_i % 2 === 0 ) ? 'bg-surface-container-low' : '';
				?>
				<tr class="<?php echo esc_attr( $swp_row_bg ); ?> hover:bg-surface-container transition-colors group">
					<td class="px-6 py-4 font-medium"><?php echo esc_html( $swp_tx['date'] ); ?></td>
					<td class="px-6 py-4 text-on-surface-variant"><?php echo esc_html( $swp_tx['plan'] ); ?></td>
					<td class="px-6 py-4"><?php echo esc_html( $swp_tx['amount'] ); ?></td>
					<td class="px-6 py-4">
						<span class="flex items-center gap-1.5 text-tertiary">
							<span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span>
							<?php esc_html_e( 'Processed', 'securewp-sentinel' ); ?>
						</span>
					</td>
					<td class="px-6 py-4 text-right">
						<button class="text-primary hover:underline flex items-center gap-1 justify-end ml-auto">
							<span class="material-symbols-outlined text-lg">download</span>
							<?php esc_html_e( 'PDF', 'securewp-sentinel' ); ?>
						</button>
					</td>
				</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</section>

<!-- Payment Methods & Billing Contact -->
<section class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-8">

	<!-- Payment Methods -->
	<div class="glass-panel p-8 rounded-xl border border-outline-variant/10">
		<div class="flex items-center justify-between mb-8">
			<h3 class="font-headline text-lg font-bold"><?php esc_html_e( 'Payment Methods', 'securewp-sentinel' ); ?></h3>
			<button class="text-primary text-xs font-bold"><?php esc_html_e( '+ ADD NEW', 'securewp-sentinel' ); ?></button>
		</div>
		<div class="flex items-center gap-4 p-4 bg-surface-container-highest rounded-lg border border-outline-variant/20">
			<div class="w-12 h-8 bg-surface-container-low rounded-md flex items-center justify-center">
				<span class="material-symbols-outlined text-on-surface-variant">credit_card</span>
			</div>
			<div class="flex-1">
				<p class="text-sm font-semibold"><?php esc_html_e( 'Visa ending in 4242', 'securewp-sentinel' ); ?></p>
				<p class="text-[10px] text-on-surface-variant uppercase tracking-wider"><?php esc_html_e( 'Expires 12/26', 'securewp-sentinel' ); ?></p>
			</div>
			<span class="text-[10px] bg-primary/10 text-primary px-2 py-0.5 rounded-md font-bold"><?php esc_html_e( 'DEFAULT', 'securewp-sentinel' ); ?></span>
		</div>
	</div>

	<!-- Billing Contact -->
	<div class="bg-surface-container-low p-8 rounded-xl border border-outline-variant/5 shadow-lg">
		<h3 class="font-headline text-lg font-bold mb-4"><?php esc_html_e( 'Billing Contact', 'securewp-sentinel' ); ?></h3>
		<div class="space-y-4">
			<div>
				<p class="text-[10px] text-on-surface-variant uppercase tracking-widest mb-1"><?php esc_html_e( 'Admin Email', 'securewp-sentinel' ); ?></p>
				<p class="text-sm font-medium"><?php echo esc_html( get_option( 'admin_email', 'admin@example.com' ) ); ?></p>
			</div>
			<div>
				<p class="text-[10px] text-on-surface-variant uppercase tracking-widest mb-1"><?php esc_html_e( 'Company Address', 'securewp-sentinel' ); ?></p>
				<p class="text-sm font-medium"><?php esc_html_e( '101 Security Plaza, Cyber District', 'securewp-sentinel' ); ?><br/><?php esc_html_e( 'SF, California 94105', 'securewp-sentinel' ); ?></p>
			</div>
		</div>
		<button class="mt-8 text-primary text-xs font-bold hover:underline"><?php esc_html_e( 'EDIT DETAILS', 'securewp-sentinel' ); ?></button>
	</div>

</section>

<!-- Promotional Banner -->
<div class="mt-12 p-8 rounded-xl bg-gradient-to-r from-surface-container-low via-[#1c2a4a] to-surface-container-low border border-outline-variant/10 relative group overflow-hidden shadow-lg">
	<div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-6">
		<div>
			<h4 class="text-xl font-headline font-bold text-tertiary mb-2"><?php esc_html_e( 'Secure the Perimeter with Enterprise Fleet', 'securewp-sentinel' ); ?></h4>
			<p class="text-on-surface-variant text-sm max-w-xl"><?php esc_html_e( 'Get unlimited site protection, 24/7 incident response, and custom heuristic modeling starting at $99/mo.', 'securewp-sentinel' ); ?></p>
		</div>
		<button class="whitespace-nowrap px-6 py-2.5 border-2 border-tertiary text-tertiary font-bold text-xs rounded-md hover:bg-tertiary hover:text-on-tertiary transition-all">
			<?php esc_html_e( 'TALK TO SALES', 'securewp-sentinel' ); ?>
		</button>
	</div>
	<div class="absolute -right-10 top-0 h-full w-1/3 bg-gradient-to-l from-tertiary/5 to-transparent skew-x-12"></div>
</div>
