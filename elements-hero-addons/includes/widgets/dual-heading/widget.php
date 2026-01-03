<?php
namespace ElementsHeroAddons\Elementor\Widget;
use Elementor\Controls_Manager;
use Elementor\Global_Typography;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class dual_heading_Element extends Base {

	public function get_name() {
		return 'eha-dual-heading';
	}

    public function get_keywords() {
        return [ 'elements hero', 'headline', 'heading', 'section title', 'title' ,'dual heading'];
    }

    public function get_style_depends() {
        return [
            'eah-dual-heading',
        ];
    }

	public function get_title() {
		return __( 'Dual Color Heading', 'elements-hero-elementor' );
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
			'prev_title',
			[
				'label'       => __( 'Before Title', 'elements-hero-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __('Powerful','elements-hero-elementor' ),
				'label_block' => 'true',
			]
		);
		
		$this->add_control(
			'title',
			[
				'label'       => __( 'Title', 'elements-hero-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __('Addons','elements-hero-elementor' ),
				'label_block' => 'true',
			]
		);

		$this->add_control(
			'next_title',
			[
				'label'       => __( 'After Title', 'elements-hero-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __('For Elementor','elements-hero-elementor' ),
				'label_block' => 'true',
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
					'{{WRAPPER}} .pi-dual-heading' => 'text-align: {{VALUE}};',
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
					'{{WRAPPER}}  .pi-dual-heading .title' => 'color: {{VALUE}}',
					'{{WRAPPER}}  .pi-dual-heading .mid-title' => 'color: {{VALUE}}',
				],
			]
		);

        $this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'mid_title_background',
				'label' => esc_html__( 'Background', 'elements-hero-elementor' ),
				'types' => [ 'classic', 'gradient'],
				'selector' => '{{WRAPPER}} .pi-dual-heading .mid-title',
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography:: get_type(),
			[
				'name'     => 'title_size',
				'label'    => __( 'Typography', 'elements-hero-elementor' ),
				'selector' => '{{WRAPPER}} .pi-dual-heading .title',
			]
		);

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'mid_title_border',
                'label' => esc_html__( 'Border', 'elements-hero-elementor' ),
                'selector' => '{{WRAPPER}} .pi-dual-heading .mid-title',
            ]
        );
        $this->add_control(
            'mid_title_padding',
            [
                'label'      => __( 'Padding', 'elements-hero-elementor' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px'],
                'selectors'  => [
                    '{{WRAPPER}} .pi-dual-heading .mid-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
		

		$this->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'title_text_shadow',
				'label' => esc_html__( 'Text Shadow', 'elements-hero-elementor' ),
				'selector' => '{{WRAPPER}} .pi-dual-heading .title',
			]
		);

		$this->end_controls_section();

		// Before Title styles
		$this->start_controls_section(
			'section_prev_title_style',
			[
				'label' => __( 'Before Title', 'elements-hero-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);


		$this->add_control(
			'prev_title_color',
			[
				'label' => __( 'Color', 'elements-hero-elementor' ),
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
				'label' => esc_html__( 'Background', 'elements-hero-elementor' ),
				'types' => [ 'classic', 'gradient'],
				'selector' => '{{WRAPPER}} .pi-dual-heading .prev-title',
			]
		);
		

		$this->add_group_control(
			\Elementor\Group_Control_Typography:: get_type(),
			[
				'name'     => 'prev_title_size',
				'label'    => __( 'Typography', 'elements-hero-elementor' ),
				'selector' => '{{WRAPPER}} .pi-dual-heading .prev-title',
			]
		);
		

		$this->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'prev_title_text_shadow',
				'label' => esc_html__( 'Text Shadow', 'elements-hero-elementor' ),
				'selector' => '{{WRAPPER}} .pi-dual-heading .prev-title',
			]
		);


        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'prev_title_border',
                'label' => esc_html__( 'Border', 'elements-hero-elementor' ),
                'selector' => '{{WRAPPER}} .pi-dual-heading .prev-title',
            ]
        );
        $this->add_control(
            'prev_title_padding',
            [
                'label'      => __( 'Padding', 'elements-hero-elementor' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px'],
                'selectors'  => [
                    '{{WRAPPER}} .pi-dual-heading .prev-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

		$this->end_controls_section();

		// Before Title styles
		$this->start_controls_section(
			'section_next_title_style',
			[
				'label' => __( 'After Title', 'elements-hero-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);


		$this->add_control(
			'next_title_color',
			[
				'label' => __( 'Color', 'elements-hero-elementor' ),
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
				'label' => esc_html__( 'Background', 'elements-hero-elementor' ),
				'types' => [ 'classic', 'gradient'],
				'selector' => '{{WRAPPER}} .pi-dual-heading .next-title',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography:: get_type(),
			[
				'name'     => 'next_title_size',
				'label'    => __( 'Typography', 'elements-hero-elementor' ),
				'selector' => '{{WRAPPER}} .pi-dual-heading .next-title',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'next_title_text_shadow',
				'label' => esc_html__( 'Text Shadow', 'elements-hero-elementor' ),
				'selector' => '{{WRAPPER}} .pi-dual-heading .next-title',
			]
		);


        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'next_title_border',
                'label' => esc_html__( 'Border', 'elements-hero-elementor' ),
                'selector' => '{{WRAPPER}} .pi-dual-heading .next-title',
            ]
        );
        $this->add_control(
            'next_title_padding',
            [
                'label'      => __( 'Padding', 'elements-hero-elementor' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px'],
                'selectors'  => [
                    '{{WRAPPER}} .pi-dual-heading .next-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );


		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$title     = $settings['title'] ;
		$prev_title     = $settings['prev_title'] ;
		$next_title     = $settings['next_title'] ;

        ?>

        <div class="pi-dual-heading">
            <h2 class="title">
                <?php if (!empty($prev_title)) : ?>
                    <span class="prev-title"><?php echo esc_html($prev_title,'elements-hero-elementor' );?></span>
                <?php endif;?>

                <?php if (!empty($title)) : ?>
                    <span class="mid-title"><?php echo esc_html($title,'elements-hero-elementor' );?></span>
                <?php endif;?>

                <?php if (!empty($next_title)) : ?>
                    <span class="next-title"><?php echo esc_html($next_title,'elements-hero-elementor' );?></span>
                <?php endif;?>
            </h2>
        </div>

<?php 
	
	}


	
}
