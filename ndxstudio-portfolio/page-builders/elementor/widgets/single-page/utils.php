<?php

namespace DTElementor\Widgets;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class NDXSTUDIOPortfolioSpUtils extends Widget_Base {

	public function get_categories() {
		return [ 'ndxstudio-default-widgets' ];
	}

	public function get_name() {
		return 'ndxstudio-widget-sp-utils';
	}

	public function get_title() {
		return esc_html__( 'Portfolio - Utils','ndxstudio-portfolio');
	}

	public function get_style_depends() {
		return array ( 'ndxstudio-modules-singlepage' );
	}

	public function get_script_depends() {
		return array ( 'ndxstudio-modules-singlepage' );
	}

	protected function register_controls() {

		$listing_singular_label      = apply_filters( 'listing_label', 'singular' );
		$amenity_singular_label      = apply_filters( 'amenity_label', 'singular' );

		$this->start_controls_section( 'utils_default_section', array(
			'label' => esc_html__( 'General','ndxstudio-portfolio'),
		) );

			$this->add_control( 'listing_id', array(
				'label'       => sprintf( esc_html__('%1$s Id','ndxstudio-portfolio'), $listing_singular_label ),
				'type'        => Controls_Manager::TEXT,
				'description' => sprintf( esc_html__('Provide %1$s id to display your item. No need to provide ID if it is used in %1$s single page.','ndxstudio-portfolio'), strtolower($listing_singular_label) ),
				'default'     => ''
			) );

			$this->add_control( 'show_title', array(
				'label'       => esc_html__( 'Show Title','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'false' => esc_html__('False','ndxstudio-portfolio'),
					'true'  => esc_html__('True','ndxstudio-portfolio'),
				),
				'description' => esc_html__('Choose "True" if you like to show title.','ndxstudio-portfolio'),
				'default'      => 'false'
			) );

			$this->add_control( 'show_favourite', array(
				'label'       => esc_html__( 'Show Favourite','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'false' => esc_html__('False','ndxstudio-portfolio'),
					'true'  => esc_html__('True','ndxstudio-portfolio'),
				),
				'description' => esc_html__('Choose "True" if you like to show favourite option.','ndxstudio-portfolio'),
				'default'      => 'false'
			) );

			$this->add_control( 'show_excerpt', array(
				'label'       => esc_html__( 'Show Excerpt','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'false' => esc_html__('False','ndxstudio-portfolio'),
					'true'  => esc_html__('True','ndxstudio-portfolio'),
				),
				'description' => esc_html__('Choose "True" if you like to show excerpt.','ndxstudio-portfolio'),
				'default'      => 'false'
			) );

			$this->add_control( 'show_categories', array(
				'label'       => esc_html__( 'Show Categories','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'false' => esc_html__('False','ndxstudio-portfolio'),
					'true'  => esc_html__('True','ndxstudio-portfolio'),
				),
				'description' => esc_html__('Choose "True" if you like to show categories.','ndxstudio-portfolio'),
				'default'      => 'false'
			) );

			$this->add_control( 'show_amenity', array(
				'label'       => sprintf( esc_html__('Show %1$s','ndxstudio-portfolio'), $amenity_singular_label ),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'false' => esc_html__('False','ndxstudio-portfolio'),
					'true'  => esc_html__('True','ndxstudio-portfolio'),
				),
				'description' => sprintf( esc_html__('Choose "True" if you like to show %1$s','ndxstudio-portfolio'), strtolower($amenity_singular_label) ),
				'default'      => 'false'
			) );

			$this->add_control( 'show_socialshare', array(
				'label'       => esc_html__( 'Show Social links','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'false' => esc_html__('False','ndxstudio-portfolio'),
					'true'  => esc_html__('True','ndxstudio-portfolio'),
				),
				'description' =>  esc_html__('Choose "True" if you like to show social share option.','ndxstudio-portfolio'),
				'default'      => 'false'
			) );

			$this->add_control( 'class', array(
				'label'   => esc_html__( 'Class','ndxstudio-portfolio'),
				'type'    => Controls_Manager::TEXT,
				'description' => esc_html__( 'If you wish you can add additional class name here.','ndxstudio-portfolio'),
				'default' => ''
			) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings();
		$attributes = ndxstudioportfolio_elementor_instance()->ndxstudio_parse_shortcode_attrs( $settings );
		echo do_shortcode('[ndxstudio_sp_utils '.$attributes.' /]');
	}

}