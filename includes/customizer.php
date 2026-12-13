<?php
/**
 * Customizer options, added to Flatsome's "Header > Dropdown Style" section.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the plugin's Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function classic_dropdown_for_flatsome_customize_register( $wp_customize ) {

	// On/off switch for the classic dropdown.
	$wp_customize->add_setting(
		'classic_dropdown_for_flatsome_enabled',
		array(
			'default'           => true,
			'sanitize_callback' => 'classic_dropdown_for_flatsome_sanitize_checkbox',
			'capability'        => 'edit_theme_options',
		)
	);

	$wp_customize->add_control(
		'classic_dropdown_for_flatsome_enabled',
		array(
			'label'       => __( 'Enable Classic Dropdown', 'classic-dropdown-for-flatsome' ),
			'description' => __( 'Replaces the default Flatsome mega menu with a classic multi-level dropdown.', 'classic-dropdown-for-flatsome' ),
			'section'     => 'header_dropdown',
			'type'        => 'checkbox',
			'priority'    => 1,
		)
	);

	// Minimum width of the dropdown boxes.
	$wp_customize->add_setting(
		'classic_dropdown_for_flatsome_width',
		array(
			'default'           => 220,
			'sanitize_callback' => 'absint',
			'capability'        => 'edit_theme_options',
		)
	);

	$wp_customize->add_control(
		'classic_dropdown_for_flatsome_width',
		array(
			'label'       => __( 'Dropdown Width (px)', 'classic-dropdown-for-flatsome' ),
			'description' => __( 'Set the minimum width of the dropdown boxes (e.g., 220 or 250).', 'classic-dropdown-for-flatsome' ),
			'section'     => 'header_dropdown',
			'type'        => 'number',
			'priority'    => 2,
		)
	);
}
add_action( 'customize_register', 'classic_dropdown_for_flatsome_customize_register', 100 );

/**
 * Sanitize a checkbox value.
 *
 * @param mixed $checked Submitted value.
 * @return bool
 */
function classic_dropdown_for_flatsome_sanitize_checkbox( $checked ) {
	return ( ( isset( $checked ) && true === $checked ) ? true : false );
}
