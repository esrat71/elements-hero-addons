<?php
namespace ElementsHeroAddons\Elementor\Widget;
use Elementor\Controls_Manager;
use Elementor\Global_Typography;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class heading_Element extends Base {

	public function get_name() {
		return 'eah-adv-heading';
	}

    public function get_keywords() {
        return [ 'elements hero', 'headline', 'heading', 'section title', 'title' ];
    }
	/**
	 * Get custom help URL.
	 */
	public function get_custom_help_url(): string {
		return 'https://developers.elementor.com/docs/widgets/';
	}



    // public function get_style_depends() {
    //     return [
    //         'eah-adv-heading',
    //     ];
    // }

    // public function get_script_depends() {
    //     return [
    //         'cd-headline',
    //         'waypoints',
    //         'counterup',
    //         'move-main',
    //     ];
    // }

	public function get_title() {
		return __( 'Advanced Heading', 'elements-hero-elementor' );
	}

	public function get_icon() {
		return 'eicon-t-letter';
	}

	protected function _register_controls() {
		$this->start_controls_section(
			'section_title',
			[
				'label' => __( 'Title', 'elements-hero-elementor' ),
			]
		);
		
		$this->add_control(
			'title',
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


		$this->add_control(
			'enable_dual_heading',
			[
				'label'        => __( 'Enable Dual heading', 'elements-hero-elementor' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'elements-hero-elementor' ),
				'label_off'    => __( 'Hide', 'elements-hero-elementor' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$this->add_control(
			'before_title_text',
			[
				'label'       => __( 'Before Title', 'elements-hero-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __('Powerful','elements-hero-elementor' ),
				'label_block' => 'true',
				'condition'   => ['enable_dual_heading' => 'yes'],
			]
		);

		$this->add_control(
			'after_title_text',
			[
				'label'       => __( 'After Title', 'elements-hero-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __('For Elementor','elements-hero-elementor' ),
				'label_block' => 'true',
				'condition'   => ['enable_dual_heading' => 'yes'],
			]
		);

		$this->add_control(
			'header_size',
			[
				'label'   => __( 'HTML Tag', 'elements-hero-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'h1'   => __( 'H1', 'elements-hero-elementor' ),
					'h2'   => __( 'H2', 'elements-hero-elementor' ),
					'h3'   => __( 'H3', 'elements-hero-elementor' ),
					'h4'   => __( 'H4', 'elements-hero-elementor' ),
					'h5'   => __( 'H5', 'elements-hero-elementor' ),
					'h6'   => __( 'H6', 'elements-hero-elementor' ),
					'div'  => __( 'div', 'elements-hero-elementor' ),
					'span' => __( 'span', 'elements-hero-elementor' ),
					'p'    => __( 'p', 'elements-hero-elementor' ),
				],
				'default' => 'h2',
			]
		);

		$this->add_control(
			'title_link',
			[
				'label' => esc_html__( 'Link', 'elements-hero-elementor' ),
				'type' => \Elementor\Controls_Manager::URL,
				'options' => [ 'url', 'is_external', 'nofollow' ],
				'dynamic' => [
					'active' => true,
				],
				'default' => [
					'url' => '',
					'is_external' => true,
					'nofollow' => true,
				],
				'label_block' => true,
			]
		);


	


		$this->end_controls_section();

		$this->start_controls_section(
			'section_subtitle',
			[
				'label' => __( 'Subtitle', 'elements-hero-elementor' ),
			]
		);
		

		$this->add_control(
			'show_subtitle',
			[
				'label'        => __( 'Show Subtitle', 'elements-hero-elementor' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'elements-hero-elementor' ),
				'label_off'    => __( 'Hide', 'elements-hero-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'subtitle',
			[
				'label'       => __( 'Subtitle', 'elements-hero-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __('Subtitle','elements-hero-elementor' ),
				'label_block' => 'true',
				'condition'   => ['show_subtitle' => 'yes'],
				'dynamic' => [
                    'active' => true,
                ],
			]
		);

		$this->add_control(
			'subtitle_position',
			[
				'label'   => __( 'Sub Title Position', 'elements-hero-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'before',
				'options' => [
					'default' => __( 'Default', 'elements-hero-elementor' ),
					'before' => __( 'Before Title', 'elements-hero-elementor' ),
					'after'  => __( 'After Title', 'elements-hero-elementor' ),
					'condition'   => ['show_subtitle' => 'yes'],
				],
			]
		);

	

		$this->end_controls_section();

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
				'default'      => 'no',
			]
		);
		$this->add_control(
			'desc',
			[
				'label'     => __( 'Description', 'elements-hero-elementor' ),
				'type'      => \Elementor\Controls_Manager::WYSIWYG,
				'condition' => ['show_desc' => 'yes'],
				'dynamic' => [
                    'active' => true,
                ],
				'default'   => __('Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s','elements-hero-elementor' )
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
			'text_align',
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
				'default'   => 'center',
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .eah-heading' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'wrapper_width',
			[
				'label'      => __( 'Wrapper Width', 'elements-hero-elementor' ),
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
					'{{WRAPPER}} .eah-heading' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		
		
		$this->add_responsive_control(
			'wrapper_horigontal_align',
			[
				'label'   => __( 'Horigontal Alignment', 'elements-hero-elementor' ),
				'type'    => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'0' => [
						'title' => __( 'None', 'elements-hero-elementor' ),
						'icon'  => 'eicon-text-align-left',
					],
					'auto' => [
						'title' => __( 'Center', 'elements-hero-elementor' ),
						'icon'  => 'eicon-text-align-center',
					],
					
				],
				'default'   => '',
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .eah-heading' => 'margin:0px {{VALUE}};',
				],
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
					'{{WRAPPER}}  .eah-heading .title' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'title_hover_color',
			[
				'label' => __( 'Color', 'elements-hero-elementor' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}  .eah-heading .title:hover' => 'color: {{VALUE}}',
				],
			]
		);

	
		$this->add_group_control(
			\Elementor\Group_Control_Typography:: get_type(),
			[
				'name'     => 'title_size',
				'label'    => __( 'Typography', 'elements-hero-elementor' ),
				'selector' => '{{WRAPPER}} .eah-heading .title',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'title_text_stroke',
				'selector' => '{{WRAPPER}} .eah-heading .title',
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'title_text_shadow',
				'selector' => '{{WRAPPER}} .eah-heading .title',
			]
		);
		
		
		$this->add_control(
			'title_margin',
			[
				'label'      => __( 'Margin', 'elements-hero-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%'],
				'selectors'  => [
					'{{WRAPPER}} .eah-heading .title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'title_padding',
			[
				'label'      => __( 'Padding', 'elements-hero-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%'],
				'selectors'  => [
					'{{WRAPPER}} .eah-heading .title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'show_title_border',
			[
				'label'        => __( 'Show Title Divider', 'elements-hero-elementor' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'elements-hero-elementor' ),
				'label_off'    => __( 'Hide', 'elements-hero-elementor' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$this->add_control(
			'title_border_position',
			[
				'label' => esc_html__( 'Divider Position', 'elements-hero-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'top',
				'options' => [
					'top' => esc_html__( 'Top', 'elements-hero-elementor' ),
					'after_subtitle' => esc_html__( 'After Subtitle', 'elements-hero-elementor' ),
					'after_title' => esc_html__( 'After Title', 'elements-hero-elementor' ),
					'bottom' => esc_html__( 'Bottom', 'elements-hero-elementor' ),
				],
				'condition' => [
					'show_title_border' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'title_border_align',
			[
				'label'   => __( 'Divider Horigontal Alignment', 'elements-hero-elementor' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'options' => [
					'' => esc_html__( 'Default', 'elements-hero-elementor' ),
					'left' => esc_html__( 'Left', 'elements-hero-elementor' ),
					'right' => esc_html__( 'Right', 'elements-hero-elementor' ),
					'center' => esc_html__( 'Center', 'elements-hero-elementor' ),
				],
				'condition' => [
					'show_title_border' => 'yes'
				],
				'default'   => '',
			]
		);


		$this->add_control(
			'title_border_color',
			[
				'label' => __( 'Divider Color', 'elements-hero-elementor' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}  .eah-heading .title-divider' => 'background: {{VALUE}}',
				],
				'condition' => [
					'show_title_border' => 'yes'
				],
			]
		);

		$this->add_responsive_control(
			'title_border_width_size',
			[
				'label'      => __( 'Divider width', 'elements-hero-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px','%'],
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
				'default' => [
					'unit' => 'px',
					'size' => 50,
				],
				'condition' => [
					'show_title_border' => 'yes'
				],
				'selectors' => [
					'{{WRAPPER}} .eah-heading .title-divider' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'title_border_height_size',
			[
				'label'      => __( 'Divider Height', 'elements-hero-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1400,
						'step' => 1,
					],
					
				],
				'default' => [
					'unit' => 'px',
					'size' => 2,
				],
				'condition' => [
					'show_title_border' => 'yes'
				],
				'selectors' => [
					'{{WRAPPER}} .eah-heading .title-divider' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		



		$this->end_controls_section();


		$this->start_controls_section(
			'dual_title_style',
			[
				'label' => __( 'Dual Title', 'elements-hero-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'dual_prev_more_options',
			[
				'label' => esc_html__( 'Before Text Style', 'elements-hero-elementor' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
       
		$this->add_control(
			'prev_title_color',
			[
				'label' => __( 'Before Text Color', 'elements-hero-elementor' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				
				'selectors' => [
					'{{WRAPPER}}  .pi-dual-heading .prev-title' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'prev_title_background',
				'label' => esc_html__( 'Before Text Background', 'elements-hero-elementor' ),
				'types' => [ 'classic', 'gradient'],
				'selector' => '{{WRAPPER}} .pi-dual-heading .prev-title',
			]
		);
		
		$this->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'prev_title_text_shadow',
				'label' => esc_html__( 'Before Text Shadow', 'elements-hero-elementor' ),
				'selector' => '{{WRAPPER}} .pi-dual-heading .prev-title',
			]
		);

		$this->add_control(
			'dual_heading_more_options',
			[
				'label' => esc_html__( 'Mid Text Styles', 'elements-hero-elementor' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'dual_main_title_color',
			[
				'label' => __( 'Mid Text Color', 'elements-hero-elementor' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}  .pi-dual-heading .mid-title' => 'color: {{VALUE}}',
				],
			]
		);

        $this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'mid_title_background',
				'label' => esc_html__( 'Mid Text Background', 'elements-hero-elementor' ),
				'types' => [ 'classic', 'gradient'],
				'selector' => '{{WRAPPER}} .pi-dual-heading .mid-title',
			]
		);

		$this->add_control(
			'dual_next_more_options',
			[
				'label' => esc_html__( 'After Text Style', 'elements-hero-elementor' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
       

		$this->add_control(
			'next_title_color',
			[
				'label' => __( 'After Text Color', 'elements-hero-elementor' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				
				'selectors' => [
					'{{WRAPPER}}  .pi-dual-heading .next-title' => 'color: {{VALUE}}',
				],
			]
		);

        $this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'next_title_background',
				'label' => esc_html__( 'After Text Background', 'elements-hero-elementor' ),
				'types' => [ 'classic', 'gradient'],
				'selector' => '{{WRAPPER}} .pi-dual-heading .next-title',
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'next_title_text_shadow',
				'label' => esc_html__( 'After Text Shadow', 'elements-hero-elementor' ),
				'selector' => '{{WRAPPER}} .pi-dual-heading .next-title',
			]
		);

		$this->end_controls_section();


		// subtitle styles
		$this->start_controls_section(
			'section_subtitle_style',
			[
				'label' => __( 'Subtitle', 'elements-hero-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);


		$this->add_control(
			'subtitle_color',
			[
				'label' => __( 'Color', 'elements-hero-elementor' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				
				'selectors' => [
					'{{WRAPPER}}  .eah-heading .subtitle' => 'color: {{VALUE}}',
				],
			]
		);

		

		$this->add_group_control(
			\Elementor\Group_Control_Typography:: get_type(),
			[
				'name'     => 'subtitle_size',
				'label'    => __( 'Typography', 'elements-hero-elementor' ),
				'selector' => '{{WRAPPER}} .eah-heading .subtitle',
			]
		);

		$this->add_control(
			'subtitle_margin',
			[
				'label'      => __( 'Margin', 'elements-hero-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' , '%'],
				'selectors'  => [
					'{{WRAPPER}} .eah-heading .subtitle' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'subtitle_padding',
			[
				'label'      => __( 'Padding', 'elements-hero-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%'],
				'selectors'  => [
					'{{WRAPPER}} .eah-heading .subtitle' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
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
					'{{WRAPPER}} .eah-heading p' => 'color: {{VALUE}}',
				],
			]
		);


		$this->add_group_control(
			\Elementor\Group_Control_Typography:: get_type(),
			[
				'name'     => 'desc_size',
				'label'    => __( 'Typography', 'elements-hero-elementor' ),
				'selector' => '{{WRAPPER}} .eah-heading p ',
			]
		);

		$this->add_responsive_control(
			'desc_padding',
			[
				'label'      => __( 'Padding', 'elements-hero-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px'],
				'selectors'  => [
					'{{WRAPPER}} .eah-heading p  ' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'desc_margin',
			[
				'label'      => __( 'Margin', 'elements-hero-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' , '%'],
				'selectors'  => [
					'{{WRAPPER}} .eah-heading p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		if ( '' === $settings['title'] ) {
			return;
		}

		$show_subtitle     = $settings['show_subtitle'];
		$subtitle          = $settings['subtitle'] ;
		$subtitle_position = $settings['subtitle_position'] ;

		$title     = $settings['title'] ;
		

		$show_desc = $settings['show_desc'];
		$show_title_border = $settings['show_title_border'];
		$title_border_align = $settings['title_border_align'];
		$title_border_position = $settings['title_border_position'];

		$desc      = $settings['desc'] ;


		$before_title_text     = $settings['before_title_text'] ;
		$after_title_text     = $settings['after_title_text'] ;
		

		echo '<div class="eah-heading sec-heading">';
			
			// divider
			if (( 'yes' === $show_title_border) && ($title_border_position == "top")) {
				echo '<div class="title-divider '.esc_attr($title_border_align).'" ></div>';
			}

			// Subtitle
			if ( ('yes' === $show_subtitle)  && ($subtitle_position == "before")) {
				echo '<span class="subtitle">' . esc_html($subtitle)  . '</span>';
			}

			if ( empty( $title ) ) {
				return;
			}


			// Title wrapper (H1–H6)
			$this->add_render_attribute( 'title', 'class', 'main-title' );

			// Link support (Elementor way)
			if ( ! empty( $settings['title_link']['url'] ) ) {
				$this->add_link_attributes( 'title_link', $settings['title_link'] );
			}

			// Before text
			$before_text = ! empty( $settings['before_title_text'] )
				? sprintf(
					'<span class="prev-title">%s</span>',
					esc_html( $settings['before_title_text'] )
				)
				: '';

			// Main title text
			$main_title = sprintf(
				'<span class="mid-title">%s</span>',
				wp_kses_post( $title )
			);

			// After text
			$after_text = ! empty( $settings['after_title_text'] )
				? sprintf(
					'<span class="next-title">%s</span>',
					esc_html( $settings['after_title_text'] )
				)
				: '';

			// Combine all parts
			$title_content = $before_text . $main_title . $after_text;

			// Output
			if ( ! empty( $settings['title_link']['url'] ) ) {
				printf(
					'<%1$s %2$s><a %3$s>%4$s</a></%1$s>',
					esc_html( $settings['header_size'] ),
					$this->get_render_attribute_string( 'title' ),
					$this->get_render_attribute_string( 'title_link' ),
					$title_content
				);
			} else {
				printf(
					'<%1$s %2$s>%3$s</%1$s>',
					esc_html( $settings['header_size'] ),
					$this->get_render_attribute_string( 'title' ),
					$title_content
				);
			}



			// divider
			if (( 'yes' === $show_title_border) && ($title_border_position == "after_subtitle")) {
				echo '<div class="title-divider '.esc_attr($title_border_align).'"></div>';
			}

		
		
			// divider
			if (( 'yes' === $show_title_border )&& ($title_border_position == "after_title")) {
				echo '<div class="title-divider '.esc_attr($title_border_align).'"></div>';
			}

			// subtitle
			if ( ('yes' === $show_subtitle)  && ($subtitle_position == "after")) {
				echo '<span class="subheading">' . esc_html($subtitle)  . '</span>';
			}


			if ( 'yes' === $show_desc ) {
				echo '<p>' . wp_kses_post($desc) . '</p>';
			}
			// divider
			if (( 'yes' === $show_title_border) && ($title_border_position == "bottom")) {
				echo '<div class="title-divider '.esc_attr($title_border_align).'"></div>';
			}

		echo '</div>';


	
	}


	
}
