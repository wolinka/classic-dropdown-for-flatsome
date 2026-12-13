<?php
// Block direct access and any run outside WordPress' uninstall routine.
defined( 'ABSPATH' ) || exit;
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

// The plugin only persists two Customizer settings, stored as theme mods. Remove
// them from every installed theme's settings (Flatsome and any child theme of it).
// No options, transients or custom tables are created.
foreach ( array_keys( wp_get_themes() ) as $classic_dropdown_for_flatsome_stylesheet ) {
	$classic_dropdown_for_flatsome_mods = get_option( 'theme_mods_' . $classic_dropdown_for_flatsome_stylesheet );
	if ( ! is_array( $classic_dropdown_for_flatsome_mods ) || ( ! isset( $classic_dropdown_for_flatsome_mods['classic_dropdown_for_flatsome_enabled'] ) && ! isset( $classic_dropdown_for_flatsome_mods['classic_dropdown_for_flatsome_width'] ) ) ) {
		continue;
	}
	unset( $classic_dropdown_for_flatsome_mods['classic_dropdown_for_flatsome_enabled'], $classic_dropdown_for_flatsome_mods['classic_dropdown_for_flatsome_width'] );
	update_option( 'theme_mods_' . $classic_dropdown_for_flatsome_stylesheet, $classic_dropdown_for_flatsome_mods );
}
