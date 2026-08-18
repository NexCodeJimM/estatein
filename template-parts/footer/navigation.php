<?php
/**
 * Footer link columns.
 *
 * Each top-level item in the Footer Navigation menu becomes a column heading, and its
 * children become the links beneath it. Built from estatein_get_menu_tree() rather than
 * a Walker subclass -- see that function for why.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_tree = estatein_get_menu_tree( 'footer' );

if ( empty( $estatein_tree ) ) {
	if ( current_user_can( 'edit_theme_options' ) ) {
		printf(
			'<p class="nav-setup-notice"><a href="%1$s">%2$s</a></p>',
			esc_url( admin_url( 'nav-menus.php' ) ),
			esc_html__( 'Assign a menu to the Footer Navigation location', 'estatein' )
		);
	}

	return;
}
?>
<nav class="footer-nav" aria-label="<?php esc_attr_e( 'Footer', 'estatein' ); ?>">
	<?php foreach ( $estatein_tree as $estatein_index => $estatein_column ) : ?>
		<?php
		$estatein_item     = $estatein_column['item'];
		$estatein_heading  = 'footer-nav-heading-' . $estatein_index;
		$estatein_children = $estatein_column['children'];
		?>
		<div class="footer-nav__column">
			<h2 class="footer-nav__heading" id="<?php echo esc_attr( $estatein_heading ); ?>">
				<?php if ( $estatein_item->url && '#' !== $estatein_item->url ) : ?>
					<a href="<?php echo esc_url( $estatein_item->url ); ?>">
						<?php echo esc_html( $estatein_item->title ); ?>
					</a>
				<?php else : ?>
					<?php echo esc_html( $estatein_item->title ); ?>
				<?php endif; ?>
			</h2>

			<?php if ( $estatein_children ) : ?>
				<ul class="footer-nav__list" role="list" aria-labelledby="<?php echo esc_attr( $estatein_heading ); ?>">
					<?php foreach ( $estatein_children as $estatein_child ) : ?>
						<li class="footer-nav__item">
							<a class="footer-nav__link" href="<?php echo esc_url( $estatein_child->url ); ?>">
								<?php echo esc_html( $estatein_child->title ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	<?php endforeach; ?>
</nav>
