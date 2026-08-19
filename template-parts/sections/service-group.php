<?php
/**
 * Services page — one service group.
 *
 * Two layouts, both from the Services comp:
 *
 * - 'grid' (Unlock Property Value, Effortless Property Management): the shared
 *   section header over a 3-up grid of icon cards, with a wide promo card taking the
 *   last two cells of the second row.
 * - 'split' (Smart Investments, Informed Decisions): the header and a stacked promo
 *   card in a 413px left column, and the four icon cards in a 2x2 framed panel on the
 *   right.
 *
 * Same card partial markup in both; only the wrapper differs.
 *
 * @package Estatein
 *
 * @param array $args {
 *     @type string $id       Section id / heading anchor.
 *     @type string $heading  Group heading.
 *     @type string $lead     Group lead paragraph.
 *     @type string $layout   'grid' (default) or 'split'.
 *     @type array  $items    List of ['icon','title','text'].
 *     @type array  $promo    ['title','text','cta_label','cta_url'].
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( empty( $args['heading'] ) || empty( $args['items'] ) ) {
	return;
}

$estatein_layout = ( isset( $args['layout'] ) && 'split' === $args['layout'] ) ? 'split' : 'grid';
$estatein_promo  = ! empty( $args['promo'] ) ? $args['promo'] : null;

/**
 * One icon card. A closure rather than a fourth partial because it is only ever
 * rendered from this file, in both layouts.
 *
 * @param array $item ['icon','title','text'].
 */
$estatein_render_card = static function ( $item ) {
	?>
	<div class="service-card">
		<div class="service-card__head">
			<span class="service-card__icon" aria-hidden="true">
				<?php estatein_icon( $item['icon'], array( 'size' => 20 ) ); ?>
			</span>
			<h3 class="service-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
		</div>
		<p class="service-card__text"><?php echo esc_html( $item['text'] ); ?></p>
	</div>
	<?php
};

/**
 * The promo card. `wide` is the two-cell version in the grid layout; the split layout
 * stacks it under the header and gives the button the full width.
 *
 * @param array  $promo    ['title','text','cta_label','cta_url'].
 * @param string $modifier 'wide' or 'stacked'.
 */
$estatein_render_promo = static function ( $promo, $modifier ) {
	?>
	<div class="service-promo service-promo--<?php echo esc_attr( $modifier ); ?>">
		<div class="service-promo__copy">
			<h3 class="service-promo__title"><?php echo esc_html( $promo['title'] ); ?></h3>
			<p class="service-promo__text"><?php echo esc_html( $promo['text'] ); ?></p>
		</div>

		<?php if ( ! empty( $promo['cta_label'] ) && ! empty( $promo['cta_url'] ) ) : ?>
			<?php
			estatein_button(
				array(
					'label'   => $promo['cta_label'],
					'url'     => $promo['cta_url'],
					'variant' => 'secondary',
					'class'   => 'service-promo__cta',
				)
			);
			?>
		<?php endif; ?>
	</div>
	<?php
};
?>
<section class="section section--tight service-group service-group--<?php echo esc_attr( $estatein_layout ); ?>" aria-labelledby="<?php echo esc_attr( $args['id'] ); ?>-heading" id="<?php echo esc_attr( $args['id'] ); ?>">
	<div class="container">
		<?php if ( 'split' === $estatein_layout ) : ?>

			<div class="service-group__split">
				<div class="service-group__aside">
					<?php
					get_template_part(
						'template-parts/global/section-header',
						null,
						array(
							'id'      => $args['id'] . '-heading',
							'heading' => $args['heading'],
							'lead'    => ! empty( $args['lead'] ) ? $args['lead'] : '',
						)
					);

					if ( $estatein_promo ) {
						$estatein_render_promo( $estatein_promo, 'stacked' );
					}
					?>
				</div>

				<div class="service-group__panel">
					<?php foreach ( $args['items'] as $estatein_item ) : ?>
						<?php $estatein_render_card( $estatein_item ); ?>
					<?php endforeach; ?>
				</div>
			</div>

		<?php else : ?>

			<?php
			get_template_part(
				'template-parts/global/section-header',
				null,
				array(
					'id'      => $args['id'] . '-heading',
					'heading' => $args['heading'],
					'lead'    => ! empty( $args['lead'] ) ? $args['lead'] : '',
				)
			);
			?>

			<div class="service-group__grid">
				<?php foreach ( $args['items'] as $estatein_item ) : ?>
					<?php $estatein_render_card( $estatein_item ); ?>
				<?php endforeach; ?>

				<?php if ( $estatein_promo ) : ?>
					<?php $estatein_render_promo( $estatein_promo, 'wide' ); ?>
				<?php endif; ?>
			</div>

		<?php endif; ?>
	</div>
</section>
