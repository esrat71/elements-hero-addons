<?php
namespace ElementsHeroAddons\Elementor\Widget;
use Elementor\Core\Schemes\Typography;
use Elementor\Utils;
use Elementor\Control_Media;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class blog_grid_Element extends Base {

	public function get_name() {
		return 'eah-blog-grid';
	}

	public function get_title() {
		return __( 'Blog Grid', 'elements-hero-elementor' );
	}

	public function get_icon() {
		return 'eicon-t-letter';
	}

	public function get_custom_help_url() {
		return 'https://happyaddons.com/docs/happy-addons-for-elementor/widgets/card/';
	}

	public function get_keywords() {
		return [ 'card', 'blurb', 'infobox', 'content', 'block', 'box' ];
	}

	/**
    * Register widget content controls
    */

	protected function register_content_controls() {
		$this->__image_badge_content_controls();
		// $this->__title_desc_content_controls();
		// $this->__button_content_controls();
	}

	protected function __image_badge_content_controls() {

		$this->start_controls_section(
			'_section_image',
			[
				'label' => __( 'Image & Badge', 'elements-hero-elementor' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'box_image',
			[
				'label' => __( 'Image', 'elements-hero-elementor' ),
				'type' => Controls_Manager::MEDIA,
				'default' => [
					'url' => Utils::get_placeholder_image_src(),
				],
				'dynamic' => [
					'active' => true,
				]
			]
		);


		$this->end_controls_section();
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
				'label'       => __( 'Heading Title', 'elements-hero-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __('Team Member 1','elements-hero-elementor' ),
				'label_block' => 'true',
				'dynamic' => [
					'active' => true,
				]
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
				'label'       => __( 'Heading Subtitle', 'elements-hero-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __('Expert Members','elements-hero-elementor' ),
				'label_block' => 'true',
				'condition'   => ['show_subtitle' => 'yes'],
			]
		);

		$this->add_control(
			'subtitle_position',
			[
				'label'   => __( 'Sub Title Position', 'elements-hero-elementor' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'before',
				'options' => [
					'before' => __( 'Before Title', 'elements-hero-elementor' ),
					'after'  => __( 'After Title', 'elements-hero-elementor' ),
				],
			]
		);


		$this->end_controls_section();

		$this->start_controls_section(
			'section_desc',
			[
				'label' => __( 'Title Description', 'elements-hero-elementor' ),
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
				'label'     => __( 'Heading Description', 'elements-hero-elementor' ),
				'type'      => \Elementor\Controls_Manager::WYSIWYG,
				'condition' => ['show_desc' => 'yes'],
				'default'   => __('The ultimate planning solution for busy people who want to reach their personal goals','elements-hero-elementor' )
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
				'label'   => __( 'Content Alignment', 'eduhash-toolkit' ),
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
					'{{WRAPPER}} .heading' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'heading_margin',
			[
				'label'      => __( 'Heading Margin', 'elements-hero-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px'],
				'selectors'  => [
					'{{WRAPPER}} .heading' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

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
					'{{WRAPPER}}  .heading .subheading' => 'color: {{VALUE}}',
				],
			]
		);

		

		$this->add_group_control(
			\Elementor\Group_Control_Typography:: get_type(),
			[
				'name'     => 'subtitle_size',
				'label'    => __( 'Typography', 'elements-hero-elementor' ),
				'selector' => '{{WRAPPER}} .heading .subheading',
			]
		);

		$this->add_control(
			'subtitle_margin',
			[
				'label'      => __( 'Margin', 'elements-hero-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px'],
				'selectors'  => [
					'{{WRAPPER}} .heading .subheading' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);


		$this->end_controls_section();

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
					'{{WRAPPER}}  .heading-title' => 'color: {{VALUE}}',
				],
			]
		);

	
		$this->add_group_control(
			\Elementor\Group_Control_Typography:: get_type(),
			[
				'name'     => 'title_size',
				'label'    => __( 'Typography', 'elements-hero-elementor' ),
				'selector' => '{{WRAPPER}} .heading-title',
			]
		);
		
		
		$this->add_control(
			'title_margin',
			[
				'label'      => __( 'Margin', 'elements-hero-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px'],
				'selectors'  => [
					'{{WRAPPER}} .heading-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();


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
					'{{WRAPPER}} .heading p' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'desc_padding',
			[
				'label'      => __( 'Padding', 'elements-hero-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px'],
				'selectors'  => [
					'{{WRAPPER}} .heading p  ' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography:: get_type(),
			[
				'name'     => 'desc_size',
				'label'    => __( 'Typography', 'elements-hero-elementor' ),
				'selector' => '{{WRAPPER}} .heading p ',
			]
		);
		

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$show_subtitle     = $settings['show_subtitle'];
		$subtitle          = $settings['subtitle'] ;
		$subtitle_position = $settings['subtitle_position'] ;

		$title     = $settings['title'] ;
		$show_desc = $settings['show_desc'];
		$desc      = $settings['desc'] ;


		echo '<div class="heading">';
					

			if ( ('yes' === $show_subtitle)  && ($subtitle_position == "before")) {
				echo '<span class="subheading">' . $subtitle  . '</span>';
			}

			if ( empty( $title ) ) {
				return;
			}
	
			$this->add_render_attribute( 'title', 'class', 'heading-title' );
	
			$title_html = sprintf( '<%1$s %2$s>%3$s</%1$s>', $settings['header_size'], $this->get_render_attribute_string( 'title' ), $title );

			echo $title_html;

			
			if ( ('yes' === $show_subtitle)  && ($subtitle_position == "after")) {
				echo '<span class="subheading">' . $subtitle  . '</span>';
			}


			if ( 'yes' === $show_desc ) {
				echo '<p>' . $desc  . '</p>';
			}

		echo '</div>';


	
	}


	
}
