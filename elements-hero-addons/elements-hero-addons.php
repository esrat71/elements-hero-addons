<?php

/**
 * The plugin bootstrap file
 *
 * @link              #
 * @since             1.0.0
 * @package           Elements_Hero_Addons
 *
 * @wordpress-plugin
 * Plugin Name:       Elements Hero Addons
 * Plugin URI:        #
 * Description:       This is a short description of what the plugin does. It's displayed in the WordPress admin area.
 * Version:           1.0.0
 * Author:            pxelcode
 * Author URI:        #
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       elements-hero-addons
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

/**
 * Currently plugin version.
 */

define( 'ELEMENTS_HERO_VERSION', '1.0.0' );
define( 'ELEMENTS_HERO_ELEMENTOR_VERSION', '1.0.0' );

define('ELEMENTS_HERO_FILE', __FILE__);

define('ELEMENTS_HERO_DIR_PATH', plugin_dir_path(ELEMENTS_HERO_FILE));
define('ELEMENTS_HERO_DIR_URL', plugin_dir_url(ELEMENTS_HERO_FILE));

define( 'ELEMENTS_HERO_ASSETS', trailingslashit( ELEMENTS_HERO_DIR_URL . 'assets' ) );


/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-elements-hero-elementor-activator.php
 */
// function elements_hero_activate_elementor() {
// 	require_once plugin_dir_path( __FILE__ ) . 'includes/class-elements-hero-elementor-activator.php';
// 	Elements_Hero_Elementor_Activator::activate();
// }

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-elements-hero-elementor-deactivator.php
 */
// function elements_hero_deactivate_elementor() {
// 	require_once plugin_dir_path( __FILE__ ) . 'includes/class-elements-hero-elementor-deactivator.php';
// 	Elements_Hero_Elementor_Deactivator::deactivate();
// }

// register_activation_hook( __FILE__, 'elements_hero_activate_elementor' );
// register_deactivation_hook( __FILE__, 'elements_hero_deactivate_elementor' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
// require plugin_dir_path( __FILE__ ) . 'includes/class-elements-hero-elementor.php';

/**
 * Begins execution of the plugin.
 */
// function run_elements_hero_elementor() {

// 	$plugin = new Elements_Hero_Elementor();
// 	$plugin->run();

// }
// run_elements_hero_elementor();

/**
 * Begins elementor requirements init
 */

// function elements_hero_elementor_init() {

// 	// Load plugin file
// 	require_once ELEMENTS_HERO_DIR_PATH . 'plugin.php';

// 	// Run the plugin
// 	\PiAddons\Elementor\elements_hero();

// }
// add_action( 'plugins_loaded', 'elements_hero_elementor_init' );


require_once ELEMENTS_HERO_DIR_PATH . 'base/elements-hero-base.php';


\ElementsHeroAddons\Elementor\elements_hero();


function elements_hero_get_elementor() {
    return \Elementor\Plugin::instance();
}




