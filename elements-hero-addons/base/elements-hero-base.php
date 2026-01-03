<?php
/**
 * Plugin base class
 * @package Elements Hero Addons
 */
namespace ElementsHeroAddons\Elementor;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
* Base Class
*/
final class Base{

    /**
     * [$_instance]
     * @var null
     */
    private static $_instance = null;

    /**
     * [instance] Initializes a singleton instance
     * @return [Base]
     */
    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
            self::$_instance->include_files();
        }
        return self::$_instance;
    }
    
    /**
     * [__construct] Class Constructor
     */
    private function __construct(){

        // register_activation_hook( ELEMENTS_HERO_FILE, [ $this, 'activate' ] );

        add_action( 'init', [ $this, 'i18n' ] );
        add_action( 'plugins_loaded', [ $this, 'init' ] );

    }

    /**
     * [i18n] Load text domain
     * @return [void]
     */
    public function i18n() {
        load_plugin_textdomain( 'move', false, dirname( plugin_basename( ELEMENTS_HERO_FILE) ) . '/languages/' );
    }

    /**
     * [init] Plugins loaded Initializes
     * @return [void]
     */
    public function init() {

        // Register custom category
        add_action( 'elementor/elements/categories_registered', [ $this, 'add_category' ] );

        // add_action( 'elementor/frontend/after_enqueue_styles', [ $this, 'get_styles' ] );
      

        Assets::instance()->init();

        Widgets_Control::instance()->init();

        // For Admin
        if ( is_admin() ) {
            $this->admin_notices();
         }

    }

    // public function get_styles(){
    //     // wp_enqueue_style( 'pcode-heading', ELEMENTS_HERO_DIR_URL . 'admin/css/pcode-heading.css');
    // }

  

    /**
     * Add custom category.
     * @param $elements_manager
     */
    public function add_category( $elements_manager ) {
        $elements_manager->add_category(
            'elements-hero-cat',
            [
                'title' => esc_html__( 'Elements Hero', 'elemenets-hero-addons' ),
                'icon' => 'fa fa-snowflake-o',
            ]
        );
    }

    /**
     * [include_files] Necessary File
     * @return [void]
     */
    public function include_files(){
        if ( ! function_exists('is_plugin_active') ){ include_once( ABSPATH . 'wp-admin/includes/plugin.php' ); }


        // include_once ( ELEMENTS_HERO_DIR_PATH . 'includes/helper-functions.php' );
        include_once ( ELEMENTS_HERO_DIR_PATH . 'classes/admin-notices.php' );
        include_once ( ELEMENTS_HERO_DIR_PATH . 'classes/widgets-control.php' );

        include_once ( ELEMENTS_HERO_DIR_PATH . 'classes/assets.php' );
       
    }

    /**
     * Plugin activation
     * @return void
     */
    
    // public function activate() {
    //     $installer = new Installer();
    //     $installer->run();
    // }

    /**
     * Admin Notices
     * @return void
     */
    public function admin_notices() {
        $notice = new Notices();
        $notice->notice();
    }

}

/**
 * Initializes the main plugin
 *
 * @return \Base
 */
function elements_hero() {
    return Base::instance();
}