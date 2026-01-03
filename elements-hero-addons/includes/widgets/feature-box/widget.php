<?php
namespace PiAddons\Elementor\Widget;
use Elementor\Controls_Manager;
use Elementor\Global_Typography;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class feature_box_element extends Base {

	public function get_name() {
		return 'pi-feature-box';
	}

    public function get_keywords() {
        return [ 'pi', 'headline', 'heading', 'section title', 'title' ,'feature','info box'];
    }

    // public function get_style_depends() {
    //     return [
    //         'pi-heading',
    //     ];
    // }

	public function get_title() {
		return __( 'Feature Box', 'elements-hero-elementor' );
	}

	public function get_icon() {
		return 'eicon-t-letter';
	}


	protected function _register_controls() {
        // Icon
        $this->start_controls_section(
            'section_icon',
            [
                'label' => __( 'Icon', 'elements-hero-elementor' ),
            ]
        );
		$this->add_responsive_control(
			'feature_icon_type',
			[
				'label'   => __( 'Icon Type', 'elements-hero-elementor' ),
				'type'    => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'icon' => [
						'title' => __( 'Icon', 'elements-hero-elementor' ),
						'icon'  => 'eicon-text-align-left',
					],
					'media' => [
						'title' => __( 'Image', 'elements-hero-elementor' ),
						'icon'  => 'eicon-text-align-center',
					],
                    'number' => [
						'title' => __( 'Number', 'elements-hero-elementor' ),
						'icon'  => 'eicon-text-align-center',
					],
                    'none' => [
						'title' => __( 'None', 'elements-hero-elementor' ),
						'icon'  => 'eicon-text-align-center',
					],
					
				],
				'default'   => 'icon',
				'toggle'    => true,
			]
		);
        
        $this->add_control(
            'feature_icon',
            [
                'label' => esc_html__( 'Icon', 'elements-hero-elementor' ),
                'type' => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-circle',
                    'library' => 'fa-solid',
                ],
                'recommended' => [
                    'fa-solid' => [
                        'circle',
                        'dot-circle',
                        'square-full',
                    ],
                    'fa-regular' => [
                        'circle',
                        'dot-circle',
                        'square-full',
                    ],
                ],
                'condition' => ['feature_icon_type' => 'icon'],
            ]
        );

        $this->add_control(
			'feature_image',
			[
				'label' => esc_html__( 'Choose Image', 'elements-hero-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
                'condition' => ['feature_icon_type' => 'media'],
			]
		);

        $this->add_group_control(
			\Elementor\Group_Control_Image_Size::get_type(),
			[
				'name' => 'thumbnail', 
				'include' => [],
				'default' => 'large',
                'exclude' => [ 'custom' ],
                'condition' => ['feature_icon_type' => 'media'],
			]
		);

        $this->add_control(
			'feature_number',
			[
				'label' => esc_html__( 'Number', 'elements-hero-elementor' ),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'min' => 0,
				'max' => 100,
				'step' => 1,
				'default' => 1,
                'condition' => ['feature_icon_type' => 'number'],
			]
		);


        $this->end_controls_section();


    // Title
        
		$this->start_controls_section(
			'section_title',
			[
				'label' => __( 'Title', 'elements-hero-elementor' ),
			]
		);
		
		$this->add_control(
			'feature_title',
			[
				'label'       => __( 'Title', 'elements-hero-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __('Title','elements-hero-elementor' ),
				'label_block' => 'true',
				'dynamic' => [
                    'active' => true,
                ],
			]
		);


		$this->end_controls_section();

	
        // Description
		$this->start_controls_section(
			'section_desc',
			[
				'label' => __( 'Description', 'elements-hero-elementor' ),
			]
		);

		
		$this->add_control(
			'show_desc',
			[
				'label'        => __( 'Show Description', 'elements-hero-elementor' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'elements-hero-elementor' ),
				'label_off'    => __( 'Hide', 'elements-hero-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);
		$this->add_control(
			'feature_desc',
			[
				'label'     => __( 'Description', 'elements-hero-elementor' ),
				'type'      => \Elementor\Controls_Manager::TEXTAREA,
				'condition' => ['show_desc' => 'yes'],
                'dynamic' => [
                    'active' => true,
                ],
				'default'   => __('Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s','elements-hero-elementor' )
			]
		);
		
	

		$this->end_controls_section();

        // Advanced Settings
		$this->start_controls_section(
			'section_feature_settings',
			[
				'label' => __( 'Advanced Settings', 'elements-hero-elementor' ),
			]
		);

		
		$this->add_control(
			'add_feature_link',
			[
				'label'        => __( 'Add Feature Link', 'elements-hero-elementor' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'elements-hero-elementor' ),
				'label_off'    => __( 'Hide', 'elements-hero-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);
		$this->add_control(
			'feature_wrapper_link',
			[
				'label'     => __( 'Feature Wrapper Link', 'elements-hero-elementor' ),
				'type' => \Elementor\Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'elements-hero-elementor' ),
				'options' => [ 'url', 'is_external', 'nofollow' ],
				'default' => [
					'url' => '',
					'is_external' => true,
					'nofollow' => true,
				],
				'label_block' => true,
				'condition' => ['add_feature_link' => 'yes'],
			]
		);
		
	

		$this->end_controls_section();


		//  Style tab Section
		$this->start_controls_section(
			'section_content_style',
			[
				'label' => __( 'General', 'elements-hero-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'content_text_align',
			[
				'label'   => __( 'Content Alignment', 'elements-hero-elementor' ),
				'type'    => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => __( 'Left', 'elements-hero-elementor' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => __( 'Center', 'elements-hero-elementor' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right' => [
						'title' => __( 'Right', 'elements-hero-elementor' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'default'   => '',
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .pi-feature-box' => 'text-align: {{VALUE}};',
				],
			]
		);


		// $this->add_responsive_control(
		// 	'img_align',
		// 	[
		// 		'label'   => __( 'Image Alignment', 'elements-hero-elementor' ),
		// 		'type'    => \Elementor\Controls_Manager::CHOOSE,
		// 		'options' => [
		// 			'left' => [
		// 				'title' => __( 'Left', 'elements-hero-elementor' ),
		// 				'icon'  => 'eicon-text-align-left',
		// 			],
		// 			'center' => [
		// 				'title' => __( 'Center', 'elements-hero-elementor' ),
		// 				'icon'  => 'eicon-text-align-center',
		// 			],
		// 			'right' => [
		// 				'title' => __( 'Right', 'elements-hero-elementor' ),
		// 				'icon'  => 'eicon-text-align-right',
		// 			],
		// 		],
		// 		'default'   => '',
		// 		'toggle'    => true,
		// 		'selectors' => [
		// 			'{{WRAPPER}} .pi-feature-box-img' => 'text-align: {{VALUE}};',
		// 		],
		// 	]
		// );

        
        $this->add_control(
			'hr_1',
			[
				'type' => \Elementor\Controls_Manager::DIVIDER,
			]
		);

        $this->add_control(
			'content_padding',
			[
				'label'      => __( 'Only Content Padding', 'elements-hero-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px'],
				'selectors'  => [
					'{{WRAPPER}} .pi-feature-box-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

        //  Icon Section
		$this->start_controls_section(
			'section_icon_style',
			[
				'label' => __( 'Icon/Number', 'elements-hero-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'feature_icon_type' => 'icon',
                    'feature_icon_type' => 'number'
                ],
			]
		);

        $this->add_responsive_control(
			'icon_size',
			[
				'label'      => __( 'Font size (px)', 'elements-hero-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1400,
						'step' => 1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .pi-feature-box-icon' => 'font-size: {{SIZE}}{{UNIT}};',
				],
                'condition' => [
                    'feature_icon_type' => 'icon'
                ],
			]
		);

        $this->add_group_control(
			\Elementor\Group_Control_Typography:: get_type(),
			[
				'name'     => 'number_size',
				'label'    => __( 'Typography', 'elements-hero-elementor' ),
				'selector' => '{{WRAPPER}} .pi-feature-box-number',
                'condition' => ['feature_icon_type' => 'number'],
			]
		);
		

		$this->add_responsive_control(
			'icon_width',
			[
				'label'      => __( 'Width', 'elements-hero-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1400,
						'step' => 1,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .pi-feature-box-icon' => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .pi-feature-box-number' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);

        $this->add_responsive_control(
			'icon_height',
			[
				'label'      => __( 'Height', 'elements-hero-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1400,
						'step' => 1,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .pi-feature-box-icon' => 'height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .pi-feature-box-number' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'icon_text_align',
			[
				'label'   => __( 'Alignment', 'elements-hero-elementor' ),
				'type'    => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => __( 'Left', 'elements-hero-elementor' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => __( 'Center', 'elements-hero-elementor' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right' => [
						'title' => __( 'Right', 'elements-hero-elementor' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'default'   => '',
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .pi-feature-box-icon' => 'text-align: {{VALUE}};',
					'{{WRAPPER}} .pi-feature-box-number' => 'text-align: {{VALUE}};',
				],
			]
		);
        $this->add_responsive_control(
			'icon_line_height',
			[
				'label'      => __( 'Line Height', 'elements-hero-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1400,
						'step' => 1,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .pi-feature-box-icon' => 'line-height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .pi-feature-box-number' => 'line-height: {{SIZE}}{{UNIT}};',
				],
			]
		);
      
        $this->add_control(
			'hr',
			[
				'type' => \Elementor\Controls_Manager::DIVIDER,
			]
		);

        $this->start_controls_tabs(
			'icon_style_tabs'
		);

		$this->start_controls_tab(
			'icon_style_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'elements-hero-elementor' ),
			]
		);
            $this->add_control(
                'icon_color',
                [
                    'label' => __( 'Color', 'elements-hero-elementor' ),
                    'type'  => \Elementor\Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}}  .pi-feature-box-icon' => 'color: {{VALUE}}',
                        '{{WRAPPER}}  .pi-feature-box-number' => 'color: {{VALUE}}',
                    ],
                ]
            );

            $this->add_control(
                'icon_bg_color',
                [
                    'label' => __( 'Background Color', 'elements-hero-elementor' ),
                    'type'  => \Elementor\Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}}  .pi-feature-box-icon' => 'background: {{VALUE}}',
                        '{{WRAPPER}}  .pi-feature-box-number' => 'background: {{VALUE}}',
                    ],
                ]
            );

            $this->add_group_control(
                \Elementor\Group_Control_Border::get_type(),
                [
                    'name' => 'icon_border',
                    'label' => esc_html__( 'Border', 'elements-hero-elementor' ),
                    'selector' => '{{WRAPPER}} .pi-feature-box-icon',
                ]
            );

            $this->add_group_control(
                \Elementor\Group_Control_Border::get_type(),
                [
                    'name' => 'icon_number_border',
                    'label' => esc_html__( 'Border', 'elements-hero-elementor' ),
                    'selector' => '{{WRAPPER}} .pi-feature-box-number',
                    'condition' => ['feature_icon_type' => 'number'],
                ]
            );


            $this->add_control(
                'icon_border_radius',
                [
                    'label'      => __( 'Border Radius', 'elements-hero-elementor' ),
                    'type'       => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px'],
                    'selectors'  => [
                        '{{WRAPPER}} .pi-feature-box-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        '{{WRAPPER}} .pi-feature-box-number' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );
		

		$this->end_controls_tab();

        $this->start_controls_tab(
			'icon_style_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'elements-hero-elementor' ),
			]
		);
            $this->add_control(
                'icon_hover_color',
                [
                    'label' => __( 'Color', 'elements-hero-elementor' ),
                    'type'  => \Elementor\Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}}  .pi-feature-box:hover .pi-feature-box-icon' => 'color: {{VALUE}}',
                        '{{WRAPPER}}  .pi-feature-box:hover .pi-feature-box-number' => 'color: {{VALUE}}',
                    ],
                ]
            );

            $this->add_control(
                'icon_hover_bg_color',
                [
                    'label' => __( 'Background Color', 'elements-hero-elementor' ),
                    'type'  => \Elementor\Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}}  .pi-feature-box:hover .pi-feature-box-icon ' => 'background: {{VALUE}}',
                        '{{WRAPPER}}  .pi-feature-box:hover .pi-feature-box-number ' => 'background: {{VALUE}}',
                    ],
                ]
            );

            $this->add_group_control(
                \Elementor\Group_Control_Border::get_type(),
                [
                    'name' => 'icon_hover_border',
                    'label' => esc_html__( 'Border', 'elements-hero-elementor' ),
                    'selector' => '{{WRAPPER}} .pi-feature-box:hover .pi-feature-box-icon',
                ]
            );
              $this->add_group_control(
                \Elementor\Group_Control_Border::get_type(),
                [
                    'name' => 'icon_number_hover_border',
                    'label' => esc_html__( 'Border', 'elements-hero-elementor' ),
                    'selector' => '{{WRAPPER}} .pi-feature-box:hover .pi-feature-box-number ',
                    'condition' => ['feature_icon_type' => 'number'],
                ]
            );
            
            $this->add_control(
                'icon_hover_animation',
                [
                    'label' => esc_html__( 'Hover Animation', 'elements-hero-elementor' ),
                    'type' => \Elementor\Controls_Manager::HOVER_ANIMATION,
                ]
            );

		$this->end_controls_tab();

		$this->end_controls_tabs();

        // Spacing

        $this->add_control(
			'hr_1',
			[
				'type' => \Elementor\Controls_Manager::DIVIDER,
			]
		);

        $this->add_control(
			'icon_padding',
			[
				'label'      => __( 'Padding', 'elements-hero-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px'],
				'selectors'  => [
					'{{WRAPPER}} .pi-feature-box-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
        $this->add_control(
			'icon_margin',
			[
				'label'      => __( 'Margin', 'elements-hero-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px'],
				'selectors'  => [
					'{{WRAPPER}} .pi-feature-box-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);


		$this->end_controls_section();

        // Image section

        $this->start_controls_section(
			'section_img_style',
			[
				'label' => __( 'Image', 'elements-hero-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

    

        $this->add_responsive_control(
			'img_width',
			[
				'label'      => __( 'Width', 'elements-hero-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px', '%' ],
				'range' => [
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .pi-feature-box-img img' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);

        $this->add_responsive_control(
			'img_height',
			[
				'label'      => __( 'Height', 'elements-hero-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px', '%' ],
				'range' => [
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .pi-feature-box-img img' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);


        $this->add_responsive_control(
			'img_max_width',
			[
				'label'      => __( 'Max Width', 'elements-hero-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['%' ],
				'range' => [
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .pi-feature-box-img img' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);

        $this->add_control(
            'img_bg_color',
            [
                'label' => __( 'Background Color', 'elements-hero-elementor' ),
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}}  .pi-feature-box-img img' => 'background: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
			'hr_2',
			[
				'type' => \Elementor\Controls_Manager::DIVIDER,
			]
		);

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'img_border',
                'label' => esc_html__( 'Border', 'elements-hero-elementor' ),
                'selector' => '{{WRAPPER}} .pi-feature-box-img img',
            ]
        );

        $this->add_control(
            'img_border_radius',
            [
                'label'      => __( 'Border Radius', 'elements-hero-elementor' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px'],
                'selectors'  => [
                    '{{WRAPPER}} .pi-feature-box-img img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
			'hr_3',
			[
				'type' => \Elementor\Controls_Manager::DIVIDER,
			]
		);

        $this->add_control(
			'img_margin',
			[
				'label'      => __( 'Spacing', 'elements-hero-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px'],
				'selectors'  => [
					'{{WRAPPER}} .pi-feature-box-img' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

        $this->add_control(
			'img_padding',
			[
				'label'      => __( 'Padding', 'elements-hero-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px'],
				'selectors'  => [
					'{{WRAPPER}} .pi-feature-box-img img' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'img_box_shadow',
				'label' => esc_html__( 'Box Shadow', 'elements-hero-elementor' ),
				'selector' => '{{WRAPPER}} .pi-feature-box-img img',
			]
		);

		$this->end_controls_section();
		

		//  Title styles

		$this->start_controls_section(
			'section_title_style',
			[
				'label' => __( 'Title', 'elements-hero-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		
		$this->add_control(
			'title_color',
			[
				'label' => __( 'Color', 'elements-hero-elementor' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}  .pi-feature-box-title' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_control(
			'title_hover_color',
			[
				'label' => __( 'Hover Color', 'elements-hero-elementor' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}  .pi-feature-box:hover .pi-feature-box-title' => 'color: {{VALUE}}',
				],
			]
		);

	
		$this->add_group_control(
			\Elementor\Group_Control_Typography:: get_type(),
			[
				'name'     => 'title_size',
				'label'    => __( 'Typography', 'elements-hero-elementor' ),
				'selector' => '{{WRAPPER}} .pi-feature-box-title',
			]
		);
		
		
		$this->add_control(
			'title_margin',
			[
				'label'      => __( 'Spacing', 'elements-hero-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px'],
				'selectors'  => [
					'{{WRAPPER}} .pi-feature-box-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		
        $this->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'text_shadow',
				'label' => esc_html__( 'Text Shadow', 'elements-hero-elementor' ),
				'selector' => '{{WRAPPER}} .pi-feature-box-title',
			]
		);

		

		$this->end_controls_section();

		
		// Description styles


		$this->start_controls_section(
			'section_desc_style',
			[
				'label' => __( 'Description', 'elements-hero-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'desc_color',
			[
				'label'     => __( 'Color', 'elements-hero-elementor' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .pi-feature-box-description' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography:: get_type(),
			[
				'name'     => 'desc_size',
				'label'    => __( 'Typography', 'elements-hero-elementor' ),
				'selector' => '{{WRAPPER}} .pi-feature-box-description ',
			]
		);
		
        $this->add_control(
			'desc_margin',
			[
				'label'      => __( 'Spacing', 'elements-hero-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px'],
				'selectors'  => [
					'{{WRAPPER}} .pi-feature-box-description' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
        

		$this->end_controls_section();


		$this->start_controls_section(
			'section_advanced_style',
			[
				'label' => __( 'Advanced', 'elements-hero-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

        $this->add_control(
			'feature_box_hover_animation',
			[
				'label' => esc_html__( 'Hover Animation', 'elements-hero-elementor' ),
				'type' => \Elementor\Controls_Manager::HOVER_ANIMATION,
			]
		);

        $this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		if ( '' === $settings['feature_title'] ) {
			return;
		}


		$title     = $settings['feature_title'] ;
		$show_desc = $settings['show_desc'];
		$desc      = $settings['feature_desc'] ;
		$icon      = $settings['feature_icon']['value'] ;
		$feature_icon_type      = $settings['feature_icon_type'];
		$add_feature_link      = $settings['add_feature_link'];

        if ( ! empty( $settings['feature_wrapper_link']['url'] ) ) {
			$this->add_link_attributes( 'feature_wrapper_link', $settings['feature_wrapper_link'] );
		}

		?>
			
        <?php if ('yes' === $add_feature_link) {  ?>

            <a href="<?php echo $this->get_render_attribute_string( 'feature_wrapper_link' ); ?>">
            <?php   }?>
           
       
            <div class="pi-feature-box">
                <?php if ( 'icon' === $feature_icon_type ) { ?>
                        <div class="pi-feature-box-icon">
                            <i class="<?php echo esc_attr( $icon); ?>" aria-hidden="true"></i>
                        </div>
                  <?php   }
                 ?>

                <?php if ( 'media' === $feature_icon_type ) { ?>
                        <div class="pi-feature-box-img">
                            <img src="<?php echo $settings['feature_image']['url']; ?>" alt="<?php echo esc_attr($title);?>">
                        </div>
                  <?php   }
                 ?>


                <?php if ( 'number' === $feature_icon_type ) { ?>
                        <div class="pi-feature-box-number">
                            <span><?php echo esc_html( $settings['feature_number']); ?></span>
                        </div>
                  <?php   }
                 ?>
                
                <div class="pi-feature-box-content">
                    <h4 class="pi-feature-box-title"><?php echo esc_html($title);?></h4>
                    <?php 
                    if ( 'yes' === $show_desc ) {
                        echo '<p class="pi-feature-box-description">' . wp_kses_post($desc) . '</p>';
                    }

                    ?>
                </div>
            </div>
		
            <?php if ('yes' === $add_feature_link) { 
                echo '</a>';
             }?>


<?php
	
	}


	
}
