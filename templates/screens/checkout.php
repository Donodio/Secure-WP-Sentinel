<?php
/**
 * Screen: Checkout
 *
 * @package SecureWP\Sentinel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$swp_plan = isset( $_GET['plan'] ) ? sanitize_text_field( wp_unslash( $_GET['plan'] ) ) : 'pro';

$swp_plans = array(
	'pro'    => array(
		'name'  => __( 'Pro Sentinel', 'securewp-sentinel' ),
		'price' => '$49',
		'cycle' => __( 'Monthly Billing Cycle', 'securewp-sentinel' ),
		'total' => '$49.00',
	),
	'agency' => array(
		'name'  => __( 'Agency Bastion', 'securewp-sentinel' ),
		'price' => '$199',
		'cycle' => __( 'Monthly Billing Cycle', 'securewp-sentinel' ),
		'total' => '$199.00',
	),
);

$swp_selected = isset( $swp_plans[ $swp_plan ] ) ? $swp_plans[ $swp_plan ] : $swp_plans['pro'];

$swp_features = array(
	__( 'Unlimited Auto-Patching', 'securewp-sentinel' ),
	__( 'Real-time Advanced Analytics', 'securewp-sentinel' ),
	__( '24/7 Priority Bastion Support', 'securewp-sentinel' ),
	__( 'Vulnerability Scanning (Hourly)', 'securewp-sentinel' ),
);

$swp_countries = [
    'US' => 'United States', 'GB' => 'United Kingdom', 'CA' => 'Canada', 'AU' => 'Australia',
    'AF' => 'Afghanistan', 'AL' => 'Albania', 'DZ' => 'Algeria', 'AS' => 'American Samoa',
    'AD' => 'Andorra', 'AO' => 'Angola', 'AI' => 'Anguilla', 'AQ' => 'Antarctica',
    'AG' => 'Antigua and Barbuda', 'AR' => 'Argentina', 'AM' => 'Armenia', 'AW' => 'Aruba',
    'AT' => 'Austria', 'AZ' => 'Azerbaijan', 'BS' => 'Bahamas', 'BH' => 'Bahrain',
    'BD' => 'Bangladesh', 'BB' => 'Barbados', 'BY' => 'Belarus', 'BE' => 'Belgium',
    'BZ' => 'Belize', 'BJ' => 'Benin', 'BM' => 'Bermuda', 'BT' => 'Bhutan',
    'BO' => 'Bolivia', 'BA' => 'Bosnia and Herzegovina', 'BW' => 'Botswana', 'BR' => 'Brazil',
    'BN' => 'Brunei Darussalam', 'BG' => 'Bulgaria', 'BF' => 'Burkina Faso', 'BI' => 'Burundi',
    'KH' => 'Cambodia', 'CM' => 'Cameroon', 'CV' => 'Cape Verde', 'KY' => 'Cayman Islands',
    'CF' => 'Central African Republic', 'TD' => 'Chad', 'CL' => 'Chile', 'CN' => 'China',
    'CO' => 'Colombia', 'KM' => 'Comoros', 'CG' => 'Congo', 'CD' => 'Congo, Democratic Republic',
    'CK' => 'Cook Islands', 'CR' => 'Costa Rica', 'CI' => 'Cote D\'Ivoire', 'HR' => 'Croatia',
    'CU' => 'Cuba', 'CY' => 'Cyprus', 'CZ' => 'Czech Republic', 'DK' => 'Denmark',
    'DJ' => 'Djibouti', 'DM' => 'Dominica', 'DO' => 'Dominican Republic', 'EC' => 'Ecuador',
    'EG' => 'Egypt', 'SV' => 'El Salvador', 'GQ' => 'Equatorial Guinea', 'ER' => 'Eritrea',
    'EE' => 'Estonia', 'ET' => 'Ethiopia', 'FJ' => 'Fiji', 'FI' => 'Finland',
    'FR' => 'France', 'GA' => 'Gabon', 'GM' => 'Gambia', 'GE' => 'Georgia',
    'DE' => 'Germany', 'GH' => 'Ghana', 'GI' => 'Gibraltar', 'GR' => 'Greece',
    'GL' => 'Greenland', 'GD' => 'Grenada', 'GU' => 'Guam', 'GT' => 'Guatemala',
    'GN' => 'Guinea', 'GW' => 'Guinea-Bissau', 'GY' => 'Guyana', 'HT' => 'Haiti',
    'HN' => 'Honduras', 'HK' => 'Hong Kong', 'HU' => 'Hungary', 'IS' => 'Iceland',
    'IN' => 'India', 'ID' => 'Indonesia', 'IR' => 'Iran', 'IQ' => 'Iraq',
    'IE' => 'Ireland', 'IL' => 'Israel', 'IT' => 'Italy', 'JM' => 'Jamaica',
    'JP' => 'Japan', 'JO' => 'Jordan', 'KZ' => 'Kazakhstan', 'KE' => 'Kenya',
    'KI' => 'Kiribati', 'KP' => 'Korea, North', 'KR' => 'Korea, South', 'KW' => 'Kuwait',
    'KG' => 'Kyrgyzstan', 'LA' => 'Lao People\'s Democratic Republic', 'LV' => 'Latvia', 'LB' => 'Lebanon',
    'LS' => 'Lesotho', 'LR' => 'Liberia', 'LY' => 'Libya', 'LI' => 'Liechtenstein',
    'LT' => 'Lithuania', 'LU' => 'Luxembourg', 'MO' => 'Macao', 'MK' => 'Macedonia',
    'MG' => 'Madagascar', 'MW' => 'Malawi', 'MY' => 'Malaysia', 'MV' => 'Maldives',
    'ML' => 'Mali', 'MT' => 'Malta', 'MH' => 'Marshall Islands', 'MR' => 'Mauritania',
    'MU' => 'Mauritius', 'MX' => 'Mexico', 'FM' => 'Micronesia', 'MD' => 'Moldova',
    'MC' => 'Monaco', 'MN' => 'Mongolia', 'ME' => 'Montenegro', 'MS' => 'Montserrat',
    'MA' => 'Morocco', 'MZ' => 'Mozambique', 'MM' => 'Myanmar', 'NA' => 'Namibia',
    'NR' => 'Nauru', 'NP' => 'Nepal', 'NL' => 'Netherlands', 'NZ' => 'New Zealand',
    'NI' => 'Nicaragua', 'NE' => 'Niger', 'NG' => 'Nigeria', 'NU' => 'Niue',
    'NF' => 'Norfolk Island', 'NO' => 'Norway', 'OM' => 'Oman', 'PK' => 'Pakistan',
    'PW' => 'Palau', 'PS' => 'Palestinian Territory', 'PA' => 'Panama', 'PG' => 'Papua New Guinea',
    'PY' => 'Paraguay', 'PE' => 'Peru', 'PH' => 'Philippines', 'PN' => 'Pitcairn',
    'PL' => 'Poland', 'PT' => 'Portugal', 'PR' => 'Puerto Rico', 'QA' => 'Qatar',
    'RE' => 'Reunion', 'RO' => 'Romania', 'RU' => 'Russian Federation', 'RW' => 'Rwanda',
    'KN' => 'Saint Kitts and Nevis', 'LC' => 'Saint Lucia', 'VC' => 'Saint Vincent and Grenadines', 'WS' => 'Samoa',
    'SM' => 'San Marino', 'ST' => 'Sao Tome and Principe', 'SA' => 'Saudi Arabia', 'SN' => 'Senegal',
    'RS' => 'Serbia', 'SC' => 'Seychelles', 'SL' => 'Sierra Leone', 'SG' => 'Singapore',
    'SK' => 'Slovakia', 'SI' => 'Slovenia', 'SB' => 'Solomon Islands', 'SO' => 'Somalia',
    'ZA' => 'South Africa', 'ES' => 'Spain', 'LK' => 'Sri Lanka', 'SD' => 'Sudan',
    'SR' => 'Suriname', 'SZ' => 'Swaziland', 'SE' => 'Sweden', 'CH' => 'Switzerland',
    'SY' => 'Syrian Arab Republic', 'TW' => 'Taiwan', 'TJ' => 'Tajikistan', 'TZ' => 'Tanzania',
    'TH' => 'Thailand', 'TL' => 'Timor-Leste', 'TG' => 'Togo', 'TK' => 'Tokelau',
    'TO' => 'Tonga', 'TT' => 'Trinidad and Tobago', 'TN' => 'Tunisia', 'TR' => 'Turkey',
    'TM' => 'Turkmenistan', 'TV' => 'Tuvalu', 'UG' => 'Uganda', 'UA' => 'Ukraine',
    'AE' => 'United Arab Emirates', 'UY' => 'Uruguay', 'UZ' => 'Uzbekistan', 'VU' => 'Vanuatu',
    'VE' => 'Venezuela', 'VN' => 'Vietnam', 'VG' => 'Virgin Islands, British', 'VI' => 'Virgin Islands, U.S.',
    'WF' => 'Wallis and Futuna', 'EH' => 'Western Sahara', 'YE' => 'Yemen', 'ZM' => 'Zambia',
    'ZW' => 'Zimbabwe'
];
?>

<div class="max-w-7xl mx-auto">

	<div class="grid grid-cols-1 lg:grid-cols-12 gap-16">

		<!-- Left Column: Checkout Form -->
		<div class="lg:col-span-7 space-y-12">

			<section>
				<h1 class="font-headline text-3xl font-bold text-on-surface mb-2"><?php esc_html_e( 'Finalize Subscription', 'securewp-sentinel' ); ?></h1>
				<p class="text-on-surface-variant mb-8"><?php esc_html_e( 'Secure your infrastructure with enterprise-grade sentinel protection.', 'securewp-sentinel' ); ?></p>
			</section>

			<!-- Payment Details -->
			<section class="space-y-6">
				<div class="flex items-center gap-3 mb-4">
					<span class="w-8 h-8 rounded-full bg-surface-container-highest flex items-center justify-center text-xs font-bold text-primary">01</span>
					<h2 class="font-headline text-lg font-semibold uppercase tracking-wider"><?php esc_html_e( 'Payment Method', 'securewp-sentinel' ); ?></h2>
				</div>

				<div class="space-y-4">
					<div class="group">
						<label class="block text-xs font-bold text-on-surface-variant uppercase tracking-tighter mb-2 ml-1"><?php esc_html_e( 'Card Information', 'securewp-sentinel' ); ?></label>
						<div class="bg-surface-container-low rounded-lg p-4 border border-outline-variant/20 focus-within:border-primary/50 transition-all flex items-center gap-4">
							<span class="material-symbols-outlined text-on-primary-container">credit_card</span>
							<input id="swp-card-number" class="swp-checkout-input bg-transparent border-none focus:ring-0 w-full text-on-surface placeholder:text-outline-variant/60" placeholder="4242 4242 4242 4242" type="text" inputmode="numeric" pattern="[0-9 ]*" maxlength="19" autocomplete="cc-number" />
							<div class="flex gap-2">
								<input id="swp-card-expiry" class="swp-checkout-input bg-transparent border-none focus:ring-0 w-24 text-on-surface placeholder:text-outline-variant/60 text-center" placeholder="MM / YY" type="text" inputmode="numeric" maxlength="7" autocomplete="cc-exp" />
								<input id="swp-card-cvc" class="swp-checkout-input bg-transparent border-none focus:ring-0 w-16 text-on-surface placeholder:text-outline-variant/60 text-center" placeholder="CVC" type="text" inputmode="numeric" maxlength="4" autocomplete="cc-csc" />
							</div>
						</div>
					</div>

					<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
						<div class="group">
							<label class="block text-xs font-bold text-on-surface-variant uppercase tracking-tighter mb-2 ml-1"><?php esc_html_e( 'Cardholder Name', 'securewp-sentinel' ); ?></label>
							<input id="swp-card-name" class="swp-checkout-input w-full bg-surface-container-low rounded-lg p-4 border border-outline-variant/20 focus:border-primary/50 focus:ring-0 text-on-surface placeholder:text-outline-variant/60 transition-all" placeholder="<?php esc_attr_e( 'e.g. Alexander Vance', 'securewp-sentinel' ); ?>" type="text" autocomplete="cc-name" />
						</div>
						<div class="group">
							<label class="block text-xs font-bold text-on-surface-variant uppercase tracking-tighter mb-2 ml-1"><?php esc_html_e( 'Country', 'securewp-sentinel' ); ?></label>
							<div class="relative">
								<select id="swp-card-country" class="w-full bg-surface-container-low rounded-lg p-4 border border-outline-variant/20 focus:border-primary/50 focus:ring-0 text-on-surface appearance-none transition-all pr-10 cursor-pointer">
									<option value="" disabled selected><?php esc_html_e( 'Select Country', 'securewp-sentinel' ); ?></option>
									<?php foreach ( $swp_countries as $swp_code => $swp_name ) : ?>
										<option value="<?php echo esc_attr( $swp_code ); ?>"><?php echo esc_html( $swp_name ); ?></option>
									<?php endforeach; ?>
								</select>
								<span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-outline-variant">expand_more</span>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!-- Billing Address -->
			<section class="space-y-6">
				<div class="flex items-center gap-3 mb-4">
					<span class="w-8 h-8 rounded-full bg-surface-container-highest flex items-center justify-center text-xs font-bold text-primary">02</span>
					<h2 class="font-headline text-lg font-semibold uppercase tracking-wider"><?php esc_html_e( 'Billing Address', 'securewp-sentinel' ); ?></h2>
				</div>

				<div class="space-y-4">
					<input class="w-full bg-surface-container-low rounded-lg p-4 border border-outline-variant/20 focus:border-primary/50 focus:ring-0 text-on-surface placeholder:text-outline-variant/60 transition-all" placeholder="<?php esc_attr_e( 'Street Address', 'securewp-sentinel' ); ?>" type="text" />
					<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
						<input class="w-full bg-surface-container-low rounded-lg p-4 border border-outline-variant/20 focus:border-primary/50 focus:ring-0 text-on-surface placeholder:text-outline-variant/60 transition-all" placeholder="<?php esc_attr_e( 'City', 'securewp-sentinel' ); ?>" type="text" />
						<input class="w-full bg-surface-container-low rounded-lg p-4 border border-outline-variant/20 focus:border-primary/50 focus:ring-0 text-on-surface placeholder:text-outline-variant/60 transition-all" placeholder="<?php esc_attr_e( 'State / Prov', 'securewp-sentinel' ); ?>" type="text" />
						<input class="w-full bg-surface-container-low rounded-lg p-4 border border-outline-variant/20 focus:border-primary/50 focus:ring-0 text-on-surface placeholder:text-outline-variant/60 transition-all" placeholder="<?php esc_attr_e( 'ZIP / Post', 'securewp-sentinel' ); ?>" type="text" />
					</div>
				</div>
			</section>

			<!-- CTA -->
			<div class="pt-8">
				<button id="btn-checkout-submit" class="w-full bg-gradient-to-r from-primary to-primary-container text-on-primary font-bold py-5 rounded-xl shadow-[0_0_30px_rgba(188,199,222,0.15)] hover:shadow-[0_0_40px_rgba(188,199,222,0.25)] active:scale-[0.98] transition-all flex items-center justify-center gap-3 group">
					<span class="uppercase tracking-widest"><?php esc_html_e( 'Activate 3-Day Free Trial', 'securewp-sentinel' ); ?></span>
					<span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span>
				</button>
				<p class="text-center text-on-surface-variant text-xs mt-6 px-12 leading-relaxed">
					<?php
					printf(
						/* translators: %s: plan total price */
						esc_html__( 'By clicking "Subscribe Now", you agree to Sentinel Protocol\'s Terms of Service and Privacy Policy. You will be charged %s today and monthly thereafter.', 'securewp-sentinel' ),
						esc_html( $swp_selected['total'] )
					);
					?>
				</p>
			</div>

		</div>

		<!-- Right Column: Order Summary -->
		<div class="lg:col-span-5">
			<div class="sticky top-24 space-y-8">

				<!-- Summary Card -->
				<div class="glass-panel rounded-2xl p-8 overflow-hidden relative">
					<!-- Background Accents -->
					<div class="absolute -top-12 -right-12 w-32 h-32 bg-primary/5 blur-[60px] rounded-full"></div>
					<div class="absolute -bottom-8 -left-8 w-24 h-24 bg-tertiary/5 blur-[50px] rounded-full"></div>

					<h3 class="font-headline text-sm font-bold text-primary uppercase tracking-widest mb-8"><?php esc_html_e( 'Plan Summary', 'securewp-sentinel' ); ?></h3>

					<div class="flex items-start justify-between mb-6">
						<div>
							<h4 class="text-xl font-bold text-on-surface"><?php echo esc_html( $swp_selected['name'] ); ?></h4>
							<p class="text-sm text-on-surface-variant"><?php echo esc_html( $swp_selected['cycle'] ); ?></p>
						</div>
						<div class="text-right">
							<span class="text-2xl font-bold text-on-surface"><?php echo esc_html( $swp_selected['price'] ); ?></span>
							<span class="text-on-surface-variant text-sm block"><?php esc_html_e( '/month', 'securewp-sentinel' ); ?></span>
						</div>
					</div>

					<div class="space-y-4 border-t border-outline-variant/20 pt-6 mb-8">
						<?php foreach ( $swp_features as $swp_feat ) : ?>
						<div class="flex items-center gap-3 text-sm">
							<span class="material-symbols-outlined text-tertiary text-lg">check_circle</span>
							<span class="text-on-surface-variant"><?php echo esc_html( $swp_feat ); ?></span>
						</div>
						<?php endforeach; ?>
					</div>

					<div class="bg-surface-container-highest/30 rounded-xl p-4 space-y-2">
						<div class="flex justify-between text-sm">
							<span class="text-on-surface-variant"><?php esc_html_e( 'Subtotal', 'securewp-sentinel' ); ?></span>
							<span class="text-on-surface"><?php echo esc_html( $swp_selected['total'] ); ?></span>
						</div>
						<div class="flex justify-between text-sm">
							<span class="text-on-surface-variant"><?php esc_html_e( 'Tax (0%)', 'securewp-sentinel' ); ?></span>
							<span class="text-on-surface">$0.00</span>
						</div>
						<div class="flex justify-between pt-2 mt-2 border-t border-outline-variant/20 font-bold">
							<span class="text-on-surface"><?php esc_html_e( 'Due Today', 'securewp-sentinel' ); ?></span>
							<span class="text-primary text-lg"><?php echo esc_html( $swp_selected['total'] ); ?></span>
						</div>
					</div>
				</div>

				<!-- Trust Signals -->
				<div class="grid grid-cols-2 gap-4">
					<div class="bg-surface-container-low p-4 rounded-xl flex items-center gap-3">
						<span class="material-symbols-outlined text-on-primary-container">lock</span>
						<div class="leading-none">
							<p class="text-[10px] font-bold text-on-surface-variant uppercase"><?php esc_html_e( 'Encryption', 'securewp-sentinel' ); ?></p>
							<p class="text-xs font-semibold"><?php esc_html_e( 'AES-256 SSL', 'securewp-sentinel' ); ?></p>
						</div>
					</div>
					<div class="bg-surface-container-low p-4 rounded-xl flex items-center gap-3">
						<span class="material-symbols-outlined text-on-primary-container">verified</span>
						<div class="leading-none">
							<p class="text-[10px] font-bold text-on-surface-variant uppercase"><?php esc_html_e( 'Guaranteed', 'securewp-sentinel' ); ?></p>
							<p class="text-xs font-semibold"><?php esc_html_e( '30-Day Policy', 'securewp-sentinel' ); ?></p>
						</div>
					</div>
				</div>

				<!-- Testimonial Mini -->
				<div class="p-6 border-l-2 border-primary-container bg-primary-container/5 rounded-r-xl italic text-sm text-on-surface-variant">
					<?php esc_html_e( '"The sentinel protocol deployment reduced our response time by 84% in the first quarter. Exceptional ROI."', 'securewp-sentinel' ); ?>
					<div class="mt-3 flex items-center gap-3 not-italic">
						<div class="w-6 h-6 rounded-full bg-surface-container-highest flex items-center justify-center">
							<span class="material-symbols-outlined text-primary text-sm">person</span>
						</div>
						<span class="text-[10px] font-bold text-on-surface uppercase tracking-tighter"><?php esc_html_e( '— Marcus Chen, CTO at Neuralinka', 'securewp-sentinel' ); ?></span>
					</div>
				</div>

			</div>
		</div>

	</div>
</div>
