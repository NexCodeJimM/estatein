<?php
/**
 * Social icon links.
 *
 * Each link carries a visually-hidden name because the icon alone conveys nothing to a
 * screen reader, and rel="noopener" because they open off-site.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_links = estatein_get_social_links();

if ( empty( $estatein_links ) ) {
	return;
}
?>
<ul class="social" role="list" aria-label="<?php esc_attr_e( 'Social media', 'estatein' ); ?>">
	<?php foreach ( $estatein_links as $estatein_link ) : ?>
		<li class="social__item">
			<a
				class="social__link"
				href="<?php echo esc_url( $estatein_link['url'] ); ?>"
				rel="noopener noreferrer"
				target="_blank"
			>
				<?php estatein_icon( $estatein_link['network'], array( 'size' => 20 ) ); ?>
				<span class="visually-hidden">
					<?php
					printf(
						/* translators: %s: social network name. */
						esc_html__( '%s (opens in a new tab)', 'estatein' ),
						esc_html( $estatein_link['label'] )
					);
					?>
				</span>
			</a>
		</li>
	<?php endforeach; ?>
</ul>
