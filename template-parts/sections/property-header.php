<?php
/**
 * Single property — title, location pill and price.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_post_id = get_the_ID();
$estatein_address  = function_exists( 'get_field' ) ? get_field( 'address', $estatein_post_id ) : '';
$estatein_price    = function_exists( 'get_field' ) ? get_field( 'price', $estatein_post_id ) : '';
?>
<header class="section section--tight property-header">
	<div class="container property-header__inner">
		<div class="property-header__title-group">
			<h1 class="property-header__title"><?php the_title(); ?></h1>
			<?php if ( $estatein_address ) : ?>
				<span class="pill property-header__location">
					<?php estatein_icon( 'pin', array( 'size' => 16 ) ); ?>
					<?php echo esc_html( $estatein_address ); ?>
				</span>
			<?php endif; ?>
		</div>

		<?php if ( '' !== $estatein_price && null !== $estatein_price ) : ?>
			<div class="property-header__price">
				<span class="property-card__price-label"><?php esc_html_e( 'Price', 'estatein' ); ?></span>
				<span class="property-header__price-value"><?php echo esc_html( estatein_format_price( $estatein_price ) ); ?></span>
			</div>
		<?php endif; ?>
	</div>
</header>
