<?php

namespace ElementsHeroAddons\Elementor;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly


/**
* Assest Manager Class
*/
class Assets{

    /**
     * [$_instance]
     * @var null
     */
    private static $_instance = null;

    /**
     * [instance] Initializes a singleton instance
     * @return [Assests]
     */
    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }
    
    /**
     * [init] Assets Initializes
     * @return [void]
     */
    public function init() {
        
        add_action( 'wp_enqueue_scripts', [ $this, 'register_assets' ] );
        // add_action( 'admin_enqueue_scripts', [ $this, 'register_assets' ] );


        // Elementor Editor Style
        // add_action( 'elementor/frontend/after_enqueue_styles', [ $this, 'editor_scripts' ] );

    }

    /**
     * [get_styles] All Style
     * @return [array]
     */
    public function get_styles(){

        // $suffix = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';

        $style_list = [

            // 'move-admin' => [
            //     'src'     => ELEMENTS_HERO . 'css/move-admin.css',
            //     'version' => ELEMENTS_HERO_VERSION
            // ],

            // 'move-heading' => [
            //     'src'     => ELEMENTS_HERO . 'admin/css/pcode-heading.css',
            //     'version' => ELEMENTS_HERO_VERSION
            // ],

            'eah-heading' => [
                'src'     => ELEMENTS_HERO_ASSETS . '/css/eah-heading.css',
                'version' => ELEMENTS_HERO_VERSION
            ],

          
          
            // 'move-shop-product-grid' => [
            //     'src'     => ELEMENTS_HERO_DIR_PATH . 'css/widget/shop-product-grid.css',
            //     'version' => ELEMENTS_HERO_VERSION,
            //     'deps'    => [ 'move-common', 'slick' ]
            // ],

        ];
        return $style_list;

    }

    /**
     * [get_scripts] All Script
     * @return [array]
     */
    public function get_scripts(){

        $script_list = [

            'move-admin' => [
                'src'     => ELEMENTS_HERO_DIR_URL . 'admin/js/admin.js',
                'version' => ELEMENTS_HERO_VERSION,
                'deps'    => [ 'jquery' ]
            ],

            'move-main' => [
                'src'     => ELEMENTS_HERO_DIR_URL . 'js/move-main.js',
                'version' => ELEMENTS_HERO_VERSION,
                'deps'    => [ 'jquery' ]
            ],
        ];

        return $script_list;

    }

    /**
     * Register scripts and styles
     * @return void
     */
    public function register_assets() {

        $scripts = self::get_scripts();
        $styles  = self::get_styles();

        // Register Scripts
        foreach ( $scripts as $handle => $script ) {
            $deps = ( isset( $script['deps'] ) ? $script['deps'] : false );
            wp_enqueue_script( $handle, $script['src'], $deps, $script['version'], true );
            // wp_register_script( $handle, $script['src'], $deps, $script['version'], true );
        }

        // Register Styles
        foreach ( $styles as $handle => $style ) {
            $deps = ( isset( $style['deps'] ) ? $style['deps'] : false );
            wp_enqueue_style( $handle, $style['src'], $deps, $style['version'] );
        }

        // wp_localize_script( 'move-main', 'HTFMOVE',
        //     [
        //         'ajaxurl' => admin_url( 'admin-ajax.php' ),
        //     ]
        // );

        // if( is_admin() ){
        //     wp_localize_script( 'move-admin', 'HTMOVE',
        //         [
        //             'nonce' => wp_create_nonce( 'htmove_save_opt_nonce' ),
        //             'ajaxurl' => admin_url( 'admin-ajax.php' ),
        //             'message'=>[
        //                 'btntxt'  => esc_html__( 'Save Changes', 'move' ),
        //                 'loading' => esc_html__( 'Saving...', 'move' ),
        //                 'success' => esc_html__( 'Saved All Data', 'move' ),
        //             ]
        //         ]
        //     );
        // }
        
    }

    /**
     * [editor_scripts]
     * @return [void] Load Editor Scripts
     */
    // public function editor_scripts() {
    //     wp_enqueue_style( 'move-elementor-editor', ELEMENTS_HERO . 'admin/css/elementor-editor.css', ELEMENTS_HERO_VERSION );
    //     wp_enqueue_style( 'pcode-heading-part', ELEMENTS_HERO . 'assets/css/pcode-heading.css', ELEMENTS_HERO_VERSION );
    
    // }

}
