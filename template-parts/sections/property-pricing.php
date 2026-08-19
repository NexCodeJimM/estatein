<?php
/**
 * Single property — Comprehensive Pricing Details.
 *
 * Every total here (Additional Fees, Total Initial Costs, Mortgage Amount, the monthly
 * insurance figure) is computed from the handful of stored ACF fields at render time,
 * not stored redundantly -- see group_property_details.json. Property Taxes and the
 * HOA fee are read once and placed in both the Monthly Costs and Monthly Expenses
 * panels, matching the design's own repetition of those two figures under two panel
 * headings, without needing two copies of the underlying data.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_post_id = get_the_ID();

if ( ! function_exists( 'get_field' ) ) {
	return;
}

$estatein_price          = (float) get_field( 'price', $estatein_post_id );
$estatein_transfer_tax   = (float) get_field( 'transfer_tax_amount', $estatein_post_id );
$estatein_legal_fees     = (float) get_field( 'legal_fees_amount', $estatein_post_id );
$estatein_inspection     = (float) get_field( 'home_inspection_amount', $estatein_post_id );
$estatein_insurance_yr   = (float) get_field( 'property_insurance_annual', $estatein_post_id );
$estatein_monthly_tax    = (float) get_field( 'monthly_property_tax', $estatein_post_id );
$estatein_hoa_fee        = (float) get_field( 'hoa_fee_monthly', $estatein_post_id );
$estatein_down_pct       = (float) get_field( 'down_payment_percent', $estatein_post_id );
$estatein_mortgage_note  = (string) get_field( 'mortgage_note', $estatein_post_id );

if ( ! $estatein_price ) {
	return;
}

$estatein_insurance_mo   = $estatein_insurance_yr / 12;
$estatein_additional_fees = $estatein_transfer_tax + $estatein_legal_fees + $estatein_inspection + $estatein_insurance_yr;
$estatein_down_payment    = $estatein_price * ( $estatein_down_pct / 100 );
$estatein_mortgage_amount = $estatein_price - $estatein_down_payment;

/**
 * One label/value/descriptor row.
 *
 * @param string $label       Row label.
 * @param string $value       Formatted value.
 * @param string $descriptor  Descriptor pill text.
 */
$estatein_row = function ( $label, $value, $descriptor = '' ) {
	?>
	<div class="pricing-row">
		<span class="pricing-row__label"><?php echo esc_html( $label ); ?></span>
		<span class="pricing-row__figure">
			<span class="pricing-row__value"><?php echo esc_html( $value ); ?></span>
			<?php if ( $descriptor ) : ?>
				<span class="pill pricing-row__descriptor"><?php echo esc_html( $descriptor ); ?></span>
			<?php endif; ?>
		</span>
	</div>
	<?php
};

/**
 * Panel heading row: title on the left, a Learn More on the right, rule beneath. The
 * button goes to the enquiry form on this page -- the comp's "Learn More" has no
 * destination of its own, and asking is the action it implies.
 *
 * @param string $title Panel title.
 */
$estatein_head = function ( $title ) {
	?>
	<div class="pricing-panel__head">
		<h3><?php echo esc_html( $title ); ?></h3>
		<?php
		estatein_button(
			array(
				'label'   => __( 'Learn More', 'estatein' ),
				'url'     => '#enquiry-form',
				'variant' => 'secondary',
			)
		);
		?>
	</div>
	<?php
};
?>
<section class="section section--tight" aria-labelledby="property-pricing-heading">
	<div class="container">
		<?php
		get_template_part(
			'template-parts/global/section-header',
			null,
			array(
				'id'      => 'property-pricing-heading',
				'heading' => __( 'Comprehensive Pricing Details', 'estatein' ),
				'lead'    => sprintf(
					/* translators: %s: property title. */
					__( 'At Estatein, transparency is key. We want you to have a clear understanding of all costs associated with your property investment. Below, we break down the pricing for %s to help you make an informed decision', 'estatein' ),
					get_the_title( $estatein_post_id )
				),
			)
		);
		?>

		<div class="pricing-note">
			<span class="pricing-note__label"><?php esc_html_e( 'Note', 'estatein' ); ?></span>
			<p><?php esc_html_e( 'The figures provided above are estimates and may vary depending on the property, location, and individual circumstances.', 'estatein' ); ?></p>
		</div>

		<div class="pricing-layout">
			<div class="pricing-layout__price">
				<span class="property-card__price-label"><?php esc_html_e( 'Listing Price', 'estatein' ); ?></span>
				<span class="pricing-layout__price-value"><?php echo esc_html( estatein_format_price( $estatein_price ) ); ?></span>
			</div>

			<div class="pricing-panels">
				<div class="pricing-panel">
					<?php $estatein_head( __( 'Additional Fees', 'estatein' ) ); ?>
					<div class="pricing-panel__body">
						<?php
						$estatein_row( __( 'Property Transfer Tax', 'estatein' ), estatein_format_price( $estatein_transfer_tax ), __( 'Based on the sale price and local regulations', 'estatein' ) );
						$estatein_row( __( 'Legal Fees', 'estatein' ), estatein_format_price( $estatein_legal_fees ), __( 'Approximate cost for legal services, including title transfer', 'estatein' ) );
						$estatein_row( __( 'Home Inspection', 'estatein' ), estatein_format_price( $estatein_inspection ), __( 'Recommended for due diligence', 'estatein' ) );
						$estatein_row( __( 'Property Insurance', 'estatein' ), estatein_format_price( $estatein_insurance_yr ), __( 'Annual cost for comprehensive property insurance', 'estatein' ) );
						$estatein_row( __( 'Mortgage Fees', 'estatein' ), __( 'Varies', 'estatein' ), __( 'If applicable, consult with your lender for specific details', 'estatein' ) );
						?>
					</div>
				</div>

				<div class="pricing-panel">
					<?php $estatein_head( __( 'Monthly Costs', 'estatein' ) ); ?>
					<div class="pricing-panel__body pricing-panel__body--single">
						<?php
						$estatein_row( __( 'Property Taxes', 'estatein' ), estatein_format_price( $estatein_monthly_tax ), __( 'Approximate monthly property tax based on the sale price and local rates', 'estatein' ) );
						$estatein_row( __( "Homeowners' Association Fee", 'estatein' ), estatein_format_price( $estatein_hoa_fee ), __( 'Monthly fee for common area maintenance and security', 'estatein' ) );
						?>
					</div>
				</div>

				<div class="pricing-panel">
					<?php $estatein_head( __( 'Total Initial Costs', 'estatein' ) ); ?>
					<div class="pricing-panel__body">
						<?php
						$estatein_row( __( 'Listing Price', 'estatein' ), estatein_format_price( $estatein_price ) );
						$estatein_row( __( 'Additional Fees', 'estatein' ), estatein_format_price( $estatein_additional_fees ), __( 'Property transfer tax, legal fees, inspection, insurance', 'estatein' ) );
						$estatein_row( __( 'Down Payment', 'estatein' ), estatein_format_price( $estatein_down_payment ), $estatein_down_pct . '%' );
						$estatein_row( __( 'Mortgage Amount', 'estatein' ), estatein_format_price( $estatein_mortgage_amount ), __( 'If applicable', 'estatein' ) );
						?>
					</div>
				</div>

				<div class="pricing-panel">
					<?php $estatein_head( __( 'Monthly Expenses', 'estatein' ) ); ?>
					<div class="pricing-panel__body">
						<?php
						$estatein_row( __( 'Property Taxes', 'estatein' ), estatein_format_price( $estatein_monthly_tax ) );
						$estatein_row( __( "Homeowners' Association Fee", 'estatein' ), estatein_format_price( $estatein_hoa_fee ) );
						$estatein_row( __( 'Mortgage Payment', 'estatein' ), $estatein_mortgage_note ? $estatein_mortgage_note : __( 'Varies based on terms and interest rate', 'estatein' ), __( 'If applicable', 'estatein' ) );
						$estatein_row( __( 'Property Insurance', 'estatein' ), estatein_format_price( $estatein_insurance_mo ), __( 'Approximate monthly cost', 'estatein' ) );
						?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
