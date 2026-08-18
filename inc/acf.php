<?php
/**
 * Advanced Custom Fields integration.
 *
 * Field groups are NOT registered with acf_add_local_field_group() calls in this file.
 * They are hand-authored JSON files in /acf-json/, loaded through ACF's own local-json
 * feature (a free, built-in mechanism -- confirmed against the installed plugin's
 * source, see README). That gets everything the brief asks for and more:
 *
 * - version-controlled, travels with the theme, no database dependency to reproduce it;
 * - unlike PHP-registered local field groups, JSON-loaded groups are still fully
 *   editable through the ACF admin UI, and ACF re-exports them to the same file on
 *   save -- so the JSON never drifts from what an editor sees in wp-admin;
 * - one mechanism for both defining and previewing/adjusting fields, rather than a PHP
 *   array a developer must edit blind and a UI that cannot touch it.
 *
 * Every ACF call in the theme is still guarded with function_exists(), because the
 * theme must not fatal or render broken with ACF deactivated -- these filters simply
 * never fire if ACF isn't present, which is safe on its own, but the guard keeps the
 * pattern consistent everywhere ACF is touched.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Point ACF's local JSON load path at the theme's acf-json/ directory.
 *
 * @param array $paths Existing load paths.
 * @return array
 */
function estatein_acf_json_load_point( $paths ) {
	unset( $paths[0] ); // Drop ACF's default wp-content/uploads path.
	$paths[] = ESTATEIN_DIR . 'acf-json';

	return $paths;
}

/**
 * Point ACF's local JSON save path at the theme's acf-json/ directory.
 *
 * @return string
 */
function estatein_acf_json_save_point() {
	return ESTATEIN_DIR . 'acf-json';
}

if ( function_exists( 'acf_add_local_field_group' ) ) {
	add_filter( 'acf/settings/load_json', 'estatein_acf_json_load_point' );
	add_filter( 'acf/settings/save_json', 'estatein_acf_json_save_point' );
}

/**
 * Notify an administrator when ACF is inactive.
 *
 * The theme itself never breaks without ACF -- every field read is guarded -- but
 * property/agent/testimonial detail fields simply will not appear in the editor until
 * it is installed, which is worth surfacing rather than leaving silent.
 */
function estatein_acf_missing_notice() {
	if ( function_exists( 'get_field' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	?>
	<div class="notice notice-warning">
		<p>
			<?php
			printf(
				/* translators: %s: link to the plugin installer. */
				esc_html__( 'The Estatein theme works best with Advanced Custom Fields (free) active. %s to add property, agent and testimonial detail fields.', 'estatein' ),
				'<a href="' . esc_url( admin_url( 'plugin-install.php?s=advanced-custom-fields&tab=search&type=term' ) ) . '">' . esc_html__( 'Install it', 'estatein' ) . '</a>'
			);
			?>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'estatein_acf_missing_notice' );
