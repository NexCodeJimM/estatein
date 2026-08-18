<?php
/**
 * Section header: sparkle marker + heading + lead paragraph, with an optional
 * right-aligned "View All" button. Used by nearly every section on every page, so it
 * is the one place that layout is defined.
 *
 * @package Estatein
 *
 * @param array $args {
 *     @type string $heading   Required. Section heading text.
 *     @type string $lead      Optional lead paragraph.
 *     @type string $cta_label Optional trailing button label.
 *     @type string $cta_url   Optional trailing button URL.
 *     @type string $id        Optional id for the heading element (for aria-labelledby).
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( empty( $args['heading'] ) ) {
	return;
}

$estatein_heading_id = ! empty( $args['id'] ) ? $args['id'] : 'section-' . sanitize_title( $args['heading'] );
?>
<div class="section-header">
	<div class="section-header__intro">
		<span class="section-header__marker" aria-hidden="true">
			<?php estatein_icon( 'star', array( 'size' => 14, 'class' => 'section-header__spark section-header__spark--1' ) ); ?>
			<?php estatein_icon( 'star', array( 'size' => 8, 'class' => 'section-header__spark section-header__spark--2' ) ); ?>
			<span class="section-header__spark section-header__spark--3"></span>
		</span>

		<h2 class="section-header__heading" id="<?php echo esc_attr( $estatein_heading_id ); ?>">
			<?php echo esc_html( $args['heading'] ); ?>
		</h2>

		<?php if ( ! empty( $args['lead'] ) ) : ?>
			<p class="section-header__lead"><?php echo esc_html( $args['lead'] ); ?></p>
		<?php endif; ?>
	</div>

	<?php if ( ! empty( $args['cta_label'] ) && ! empty( $args['cta_url'] ) ) : ?>
		<div class="section-header__action">
			<?php
			estatein_button(
				array(
					'label'   => $args['cta_label'],
					'url'     => $args['cta_url'],
					'variant' => 'secondary',
				)
			);
			?>
		</div>
	<?php endif; ?>
</div>
