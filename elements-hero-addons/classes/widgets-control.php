<?php

namespace ElementsHeroAddons\Elementor;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
* Assest Manager Class
*/
class Widgets_Control{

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
        }
        return self::$_instance;
    }

    /**
     * [init] Widgets_Control Initializes
     * @return [void]
     */
    public function init() {
        add_action( 'elementor/widgets/widgets_registered', [ $this, 'register_widgets' ] );
    }

    /**
     * [widgets] widget List
     * @return [array]
     */
    public function widgets(){

        $widgets = [
            // 'accordion' => [
            //     'title' => esc_html__( 'Accordion', 'elements-hero-elementor' ),
            //     'description' => '',
            //     // 'is_pro' => false,
            //     // 'enable' => true,
            // ],
            // 'advanced-tab' => [
            //     'title' => esc_html__( 'Advacned tab', 'elements-hero-elementor' ),
            //     'description' => '',
            //     'is_pro' => false,
            //     'enable' => true,
            // ],
            // 'animated-heading' => [
            //     'title' => esc_html__( 'Animated Heading', 'elements-hero-elementor' ),
            //     'description' => '',
            // ],

            // 'blog-list' => [
            //     'title' => esc_html__( 'Blog List', 'elements-hero-elementor' ),
            //     'description' => '',
            //     // 'is_pro' => false,
            //     // 'enable' => true,
            // ],
            // 'simple-button' => [
            //     'title' => esc_html__( 'Simple Button', 'elements-hero-elementor' ),
            //     'description' => '',
            // ],
            'heading' => [
                'title' => esc_html__( 'Heading', 'elements-hero-elementor' ),
                'description' => '',
            ],
            'dual-heading' => [
                'title' => esc_html__( 'Dual Heading', 'elements-hero-elementor' ),
                'description' => '',
            ],
            'info-box' => [
                'title' => esc_html__( 'Feature Box', 'elements-hero-elementor' ),
                'description' => '',
            ],
            'post-title' => [
                'title' => esc_html__( 'Post Title', 'elements-hero-elementor' ),
                'description' => '',
            ],
            'post-content' => [
                'title' => esc_html__( 'Post Content', 'elements-hero-elementor' ),
                'description' => '',
            ],
            'post-author' => [
                'title' => esc_html__( 'Post Author', 'elements-hero-elementor' ),
                'description' => '',
            ],
            'post-date' => [
                'title' => esc_html__( 'Post Date', 'elements-hero-elementor' ),
                'description' => '',
            ],
            'banner' => [
                'title' => esc_html__( 'Banner', 'elements-hero-elementor' ),
                'description' => '',
            ],

            'pricing-box' => [
                'title' => esc_html__( 'Pricing Box', 'elements-hero-elementor' ),
                'description' => '',
            ],
              'blog-grid' => [
                'title' => esc_html__( 'Blog Grid', 'elements-hero-elementor' ),
                'description' => '',
            ],

            // 'faq-list' => [
            //     'title' => esc_html__( 'FAQ', 'elements-hero-elementor' ),
            //     'description' => '',
            // ],

            // 'cta' => [
            //     'title' => esc_html__( 'CTA', 'elements-hero-elementor' ),
            //     'description' => '',
            // ],
            

            // 'team-grid' => [
            //     'title' => esc_html__( 'Team Grid', 'elements-hero-elementor' ),
            //     'description' => '',
            // ],

            // 'blog-grid' => [
            //     'title' => esc_html__( 'Blog Grid', 'elements-hero-elementor' ),
            //     'description' => '',
            // ],
            // 'elements-form' => [
            //     'title' => esc_html__( 'Elements Form', 'elements-hero-elementor' ),
            //     'description' => '',
            // ],

            // 'fluents-form' => [
            //     'title' => esc_html__( 'Fluents Form', 'elements-hero-elementor' ),
            //     'description' => '',
            // ],


            // 'dual-button' => [
            //     'title' => esc_html__( 'Dual Button', 'elements-hero-elementor' ),
            //     'description' => '',
            //     // 'is_pro' => false,
            //     // 'enable' => true,
            // ],

            // 'creative-button' => [
            //     'title' => esc_html__( 'Creative Button', 'elements-hero-elementor' ),
            //     'description' => '',
            //     // 'is_pro' => false,
            //     // 'enable' => true,
            // ],

            // 'feature-list' => [
            //     'title' => esc_html__( 'Feature List', 'elements-hero-elementor' ),
            //     'description' => '',
            // ],

            // 'flip-box' => [
            //     'title' => esc_html__( 'Flip Box', 'elements-hero-elementor' ),
            //     'description' => '',
            // ],

        //     'banner' => [
        //         'title' => esc_html__( 'Banner', 'elements-hero-elementor' ),
        //         'description' => '',
        //         // 'is_pro' => false,
        //         // 'enable' => true,
        //     ],

        //     'banner-slider' => [
        //         'title' => esc_html__( 'Banner Slider', 'elements-hero-elementor' ),
        //         'description' => '',
        //         // 'is_pro' => false,
        //         // 'enable' => true,
        //     ],
        //      'pricing-box' => [
        //         'title' => esc_html__( 'Pricing Box', 'elements-hero-elementor' ),
        //         'description' => '',
        //         // 'is_pro' => false,
        //         // 'enable' => true,
        //     ],
        //     'counter-box' => [
        //         'title' => esc_html__( 'Counter Box', 'elements-hero-elementor' ),
        //         'description' => '',
        //         // 'is_pro' => false,
        //         // 'enable' => true,
        //     ],
        //      'clients-logo-carousel' => [
        //         'title' => esc_html__( 'Clients Logo Carousel', 'elements-hero-elementor' ),
        //         'description' => '',
        //         // 'is_pro' => false,
        //         // 'enable' => true,
        //     ],
        //    'team-grid' => [
        //         'title' => esc_html__( 'Team Grid', 'elements-hero-elementor' ),
        //         'description' => '',
        //         // 'is_pro' => false,
        //         // 'enable' => true,
        //     ],

        //     'countodown-timer' => [
        //         'title' => esc_html__( 'Countdown', 'elements-hero-elementor' ),
        //         'description' => '',
        //         // 'is_pro' => false,
        //         // 'enable' => true,
        //     ],

        //     'video-box' => [
        //         'title' => esc_html__( 'Video Box', 'elements-hero-elementor' ),
        //         'description' => '',
        //         // 'is_pro' => false,
        //         // 'enable' => true,
        //     ],

        //     'filterable-image-gallery' => [
        //         'title' => esc_html__( 'Filterable Image Gallery', 'elements-hero-elementor' ),
        //         'description' => '',
        //         // 'is_pro' => false,
        //         // 'enable' => true,
        //     ],

        //     'flip-box' => [
        //         'title' => esc_html__( 'Flip Box', 'elements-hero-elementor' ),
        //         'description' => '',
        //         // 'is_pro' => false,
        //         // 'enable' => true,
        //     ],

            // 'simple-tab' => [
        //         'title' => esc_html__( 'Simple Tab', 'elements-hero-elementor' ),
        //         'description' => '',
        //         // 'is_pro' => false,
        //         // 'enable' => true,
        //     ],

        //     'simple-progress-bar' => [
        //         'title' => esc_html__( 'Progress Bar', 'elements-hero-elementor' ),
        //         'description' => '',
        //         // 'is_pro' => false,
        //         // 'enable' => true,
        //     ],

        // 'basic-menu' => [
        //     'title' => esc_html__( 'Simple Menu', 'elements-hero-elementor' ),
        //     'description' => '',
        //     // 'is_pro' => false,
        //     // 'enable' => true,
        // ],
            // 'promo-card' => [
            //     'title' => esc_html__( 'Interactive Card', 'elements-hero-elementor' ),
            //     'description' => '',
            //     // 'is_pro' => false,
            //     // 'enable' => true,
            // ],
           
            // 'cf7-form' => [
            //     'title' => esc_html__( 'Contact Form 7', 'elements-hero-elementor' ),
            //     'description' => '',
            //     // 'is_pro' => false,
            //     // 'enable' => true,
            // ],
            // 'fluents-form' => [
            //     'title' => esc_html__( 'Fluents Form', 'elements-hero-elementor' ),
            //     'description' => '',
            //     // 'is_pro' => false,
            //     // 'enable' => true,
            // ],

        ];

      

        // if( class_exists( '\WooCommerce' ) ){
        //     $widgets['shop-product-grid'] = [
        //         'title' => esc_html__( 'Shop Product Grid', 'moveaddons' ),
        //         'description' => '',
        //         'is_pro' => false,
        //         'enable' => true,
        //     ];
        // }

            // if( class_exists( '\tutor' ) ){
        //     $widgets['tutor-course-grid'] = [
        //         'title' => esc_html__( 'Tutor Course Grid', 'elements-hero-elementor' ),
        //         'description' => '',
        //         'is_pro' => false,
        //         'enable' => true,
        //     ];
        // }

           // if( class_exists( '\learnpress' ) ){
        //     $widgets['learnpress-course-grid'] = [
        //         'title' => esc_html__( 'Learnpress Course Grid', 'elements-hero-elementor' ),
        //         'description' => '',
        //         'is_pro' => false,
        //         'enable' => true,
        //     ];
        // }

        return apply_filters( 'move_widgets', $widgets );

    }

    /**
     * [init_widgets] Register Widgets
     * @return [void]
     */
    public function register_widgets(){
        include_once( ELEMENTS_HERO_DIR_PATH. 'base/widget-base.php' );

        $widget_list = $this->widgets();
        $widget = get_option( 'pi_widget_list', $widget_list );
        $widget_list = array_merge( $widget_list, $widget );
        
        // Include Widget files
        foreach ( $widget_list as $widget_key => $widget ){
            // if( $widget['enable'] === true ){
                $file_path = ELEMENTS_HERO_DIR_PATH .'includes/widgets/'.$widget_key.'/widget.php';

                $generate_name = str_replace('-','_', $widget_key );
                
                if ( file_exists( $file_path ) ){
                    include_once( $file_path );
                    $class_name = 'ElementsHeroAddons\Elementor\Widget\\'.$generate_name.'_Element';
                    elements_hero_get_elementor()->widgets_manager->register_widget_type( new $class_name() );
                }
            // }
        }


    }



}