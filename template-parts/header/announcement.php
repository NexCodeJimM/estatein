<?php
/**
 * Announcement bar.
 *
 * Server-rendered visible. A dismissal is remembered in localStorage and applied by the
 * tiny pre-paint script in inc/enqueue.php, which sets a class on <html> before the
 * first frame -- so a returning visitor never sees the bar flash and the page never
 * reflows. With JavaScript unavailable the bar simply stays visible, which is the
 * correct fallback for an announcement.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! estatein_get_option( 'estatein_announcement_enabled' ) ) {
	return;
}

$estatein_text      = estatein_get_option( 'estatein_announcement_text' );
$estatein_link_text = estatein_get_option( 'estatein_announcement_link_text' );
$estatein_link_url  = estatein_get_option( 'estatein_announcement_link_url' );

if ( ! $estatein_text && ! $estatein_link_text ) {
	return;
}
?>
<aside
	class="announcement"
	id="announcement"
	data-announcement
	aria-label="<?php esc_attr_e( 'Site announcement', 'estatein' ); ?>"
>
	<div class="container announcement__inner">
		<p class="announcement__text">
			<span class="announcement__sparkle" aria-hidden="true">&#10024;</span>
			<?php echo esc_html( $estatein_text ); ?>

			<?php if ( $estatein_link_text && $estatein_link_url ) : ?>
				<a class="announcement__link" href="<?php echo esc_url( $estatein_link_url ); ?>">
					<?php echo esc_html( $estatein_link_text ); ?>
				</a>
			<?php endif; ?>
		</p>

		<?php
		estatein_button(
			array(
				'sr_label' => __( 'Dismiss announcement', 'estatein' ),
				'variant'  => 'ghost',
				'size'     => 'sm',
				'icon'     => 'close',
				'icon_size' => 18,
				'class'    => 'announcement__dismiss',
				'attrs'    => array( 'data-announcement-dismiss' => 'true' ),
			)
		);
		?>
	</div>
</aside>
