<?php
/**
 * Plugin Name:       Classic Dropdown for Flatsome
 * Plugin URI:        https://github.com/wolinka/classic-dropdown-for-flatsome
 * Description:       Replaces the Flatsome theme's mega menu with a classic, multi-level dropdown that follows your Flatsome dropdown style settings.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Wolinka
 * Author URI:        https://wolinka.com.tr
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       classic-dropdown-for-flatsome
 * Domain Path:       /languages
 */

defined( 'ABSPATH' ) || exit;

define( 'CLASSIC_DROPDOWN_FOR_FLATSOME_VERSION', '1.0.0' );
define( 'CLASSIC_DROPDOWN_FOR_FLATSOME_DIR', plugin_dir_path( __FILE__ ) );
define( 'CLASSIC_DROPDOWN_FOR_FLATSOME_URL', plugin_dir_url( __FILE__ ) );

/**
 * Main class.
 */
class Classic_Dropdown_For_Flatsome {

	/**
	 * Constructor
	 */
	public function __construct() {
		// Hook into plugins_loaded to safely check active theme and init.
		add_action( 'plugins_loaded', array( $this, 'init' ) );
	}

	/**
	 * Initialize plugin
	 */
	public function init() {
		// Check if Flatsome (or a child theme of it) is active: by the theme
		// folder, or by the theme name in case the folder was renamed.
		$theme       = wp_get_theme();
		$is_flatsome = 'flatsome' === get_template() || 'Flatsome' === $theme->name || 'Flatsome' === $theme->parent_theme;
		if ( ! $is_flatsome ) {
			add_action( 'admin_notices', array( $this, 'flatsome_missing_notice' ) );
			return;
		}

		$this->includes();
		$this->init_hooks();
	}

	/**
	 * Include necessary files
	 */
	private function includes() {
		require_once CLASSIC_DROPDOWN_FOR_FLATSOME_DIR . 'includes/class-classic-dropdown-for-flatsome-walker.php';
		require_once CLASSIC_DROPDOWN_FOR_FLATSOME_DIR . 'includes/customizer.php';
	}

	/**
	 * Initialize WordPress Hooks
	 */
	private function init_hooks() {
		// Enqueue scripts and styles.
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ), 100 );

		// Customizer-driven CSS. Printed late in the head, after the theme's own
		// stylesheets, so the dropdown settings are not overridden by them.
		add_action( 'wp_head', array( $this, 'print_dynamic_css' ), 100 );

		// Filter wp_nav_menu args to inject our custom walker.
		add_filter( 'wp_nav_menu_args', array( $this, 'filter_nav_menu_args' ), 999 );
	}

	/**
	 * Admin notice if Flatsome is not active. Shown only on the Plugins and
	 * Themes screens, and only to users who can do something about it.
	 */
	public function flatsome_missing_notice() {
		if ( ! current_user_can( 'switch_themes' ) ) {
			return;
		}

		$screen = get_current_screen();
		if ( ! $screen || ! in_array( $screen->id, array( 'plugins', 'themes' ), true ) ) {
			return;
		}
		?>
		<div class="notice notice-error is-dismissible">
			<p>
				<strong><?php esc_html_e( 'Classic Dropdown for Flatsome:', 'classic-dropdown-for-flatsome' ); ?></strong>
				<?php esc_html_e( 'The Flatsome theme is not active. Please install and activate Flatsome to use this plugin.', 'classic-dropdown-for-flatsome' ); ?>
			</p>
		</div>
		<?php
	}

	/**
	 * Enqueue Assets
	 */
	public function enqueue_assets() {
		// Nothing to style or script while the classic dropdown is switched off.
		if ( ! get_theme_mod( 'classic_dropdown_for_flatsome_enabled', true ) ) {
			return;
		}

		wp_enqueue_style(
			'classic-dropdown-for-flatsome',
			CLASSIC_DROPDOWN_FOR_FLATSOME_URL . 'assets/css/classic-dropdown.css',
			array(), // Load independently.
			CLASSIC_DROPDOWN_FOR_FLATSOME_VERSION
		);

		wp_enqueue_script(
			'classic-dropdown-for-flatsome',
			CLASSIC_DROPDOWN_FOR_FLATSOME_URL . 'assets/js/classic-dropdown.js',
			array( 'jquery' ),
			CLASSIC_DROPDOWN_FOR_FLATSOME_VERSION,
			true // Load in footer.
		);
	}

	/**
	 * Print the Customizer-driven CSS through the style API, on its own handle
	 * (no file), so it lands after the theme's stylesheets.
	 */
	public function print_dynamic_css() {
		$dynamic_css = $this->get_dynamic_css();
		if ( '' === $dynamic_css ) {
			return;
		}

		wp_register_style( 'classic-dropdown-for-flatsome-settings', false, array(), CLASSIC_DROPDOWN_FOR_FLATSOME_VERSION );
		wp_add_inline_style( 'classic-dropdown-for-flatsome-settings', $dynamic_css );
		wp_print_styles( 'classic-dropdown-for-flatsome-settings' );
	}

	/**
	 * Inject the custom walker into Flatsome's desktop menu locations.
	 *
	 * @param array $args wp_nav_menu() arguments.
	 * @return array
	 */
	public function filter_nav_menu_args( $args ) {
		if ( ! get_theme_mod( 'classic_dropdown_for_flatsome_enabled', true ) ) {
			return $args;
		}

		// Only replace Flatsome's own header dropdown walker. Menus printed by
		// widgets, other plugins or Flatsome's mobile/accordion walker
		// (FlatsomeNavSidebar) are left untouched.
		if ( ! isset( $args['walker'] ) || ! $args['walker'] instanceof FlatsomeNavDropdown ) {
			return $args;
		}

		// The vertical menu uses the same walker; skip it (and any mobile location).
		if ( isset( $args['theme_location'] ) && ( strpos( $args['theme_location'], 'mobile' ) !== false || strpos( $args['theme_location'], 'vertical' ) !== false ) ) {
			return $args;
		}

		$args['walker'] = new Classic_Dropdown_For_Flatsome_Walker();

		return $args;
	}

	/**
	 * Sanitize a color for use in CSS (HEX and RGB/RGBA allowed).
	 *
	 * @param string $color Raw color value.
	 * @return string
	 */
	public function sanitize_color( $color ) {
		if ( empty( $color ) ) {
			return '';
		}

		$color = trim( $color );

		// Return HEX if valid.
		$hex = sanitize_hex_color( $color );
		if ( $hex ) {
			return $hex;
		}

		// Check if it's RGBA or RGB.
		if ( preg_match( '/^rgba?\(\s*\d+\s*,\s*\d+\s*,\s*\d+\s*(?:,\s*[\d\.]+\s*)?\)$/i', $color ) ) {
			return $color;
		}

		return 'transparent'; // Fallback.
	}

	/**
	 * Sanitize a CSS length such as "5px", "0.5em" or "10%". A bare number is
	 * treated as pixels; anything else falls back to 0.
	 *
	 * @param string $length Raw length value.
	 * @return string
	 */
	public function sanitize_length( $length ) {
		$length = trim( (string) $length );

		if ( preg_match( '/^\d+(?:\.\d+)?(?:px|em|rem|%)$/', $length ) ) {
			return $length;
		}

		if ( preg_match( '/^\d+(?:\.\d+)?$/', $length ) ) {
			return $length . 'px';
		}

		return '0';
	}

	/**
	 * Build the CSS that mirrors Flatsome's own "Dropdown Style" Customizer
	 * settings, plus this plugin's width setting. Every value is sanitized
	 * before it is placed in the stylesheet.
	 *
	 * @return string
	 */
	private function get_dynamic_css() {
		if ( ! get_theme_mod( 'classic_dropdown_for_flatsome_enabled', true ) ) {
			return '';
		}

		// Flatsome's native Customizer values.
		$bg_color      = $this->sanitize_color( get_theme_mod( 'dropdown_bg', '#fff' ) );
		$border_color  = $this->sanitize_color( get_theme_mod( 'dropdown_border', '#ddd' ) );
		$border_radius = $this->sanitize_length( get_theme_mod( 'dropdown_radius', '0px' ) );
		$font_size     = absint( get_theme_mod( 'dropdown_nav_size', '100' ) );
		$has_border    = get_theme_mod( 'dropdown_border_enabled', 1 );
		$has_shadow    = get_theme_mod( 'dropdown_shadow', 1 );
		$is_dark       = ( 'dark' === get_theme_mod( 'dropdown_text', 'light' ) );
		$is_uppercase  = ( 'uppercase' === get_theme_mod( 'dropdown_text_style', 'simple' ) );

		// This plugin's own setting.
		$width = absint( get_theme_mod( 'classic_dropdown_for_flatsome_width', 220 ) );

		$li_border  = ( $has_border && '' !== $border_color ) ? '1px solid ' . $border_color : 'none';
		$box_shadow = $has_shadow ? '0 4px 10px rgba(0,0,0,0.1)' : 'none';
		$link_color = $is_dark ? '#fff' : '#333';
		$hover_bg   = $is_dark ? 'rgba(255,255,255,0.1)' : 'rgba(0,0,0,0.03)';
		$transform  = $is_uppercase ? 'uppercase' : 'none';

		$css  = '.flatsome-classic-dropdown ul.sub-menu{';
		$css .= '' !== $bg_color ? 'background-color:' . $bg_color . ';' : '';
		$css .= 'border-radius:' . $border_radius . ';';
		$css .= 'font-size:' . $font_size . '%;';
		$css .= 'box-shadow:' . $box_shadow . ';';
		$css .= 'min-width:' . $width . 'px;';
		$css .= '}';
		$css .= '.flatsome-classic-dropdown ul.sub-menu li{border-bottom:' . $li_border . ';}';
		$css .= '.flatsome-classic-dropdown ul.sub-menu li a{color:' . $link_color . ' !important;text-transform:' . $transform . ' !important;}';
		$css .= '.flatsome-classic-dropdown ul.sub-menu li a:hover{background-color:' . $hover_bg . ' !important;}';

		return $css;
	}
}

// Init Plugin.
new Classic_Dropdown_For_Flatsome();
