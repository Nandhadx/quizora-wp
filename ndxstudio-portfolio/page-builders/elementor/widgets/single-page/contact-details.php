<?php

namespace DTElementor\Widgets;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class NDXSTUDIOPortfolioSpContactDetails extends Widget_Base {

	public function get_categories() {
		return [ 'ndxstudio-default-widgets' ];
	}

	public function get_name() {
		return 'ndxstudio-widget-sp-contact-details';
	}

	public function get_title() {
		return esc_html__( 'Portfolio - Contact Details','ndxstudio-portfolio');
	}

	public function get_style_depends() {
		return array ( 'ndxstudio-modules-singlepage' );
	}

	public function get_script_depends() {
		return array ( 'ndxstudio-modules-singlepage' );
	}

	protected function register_controls() {

		$listing_singular_label = apply_filters( 'listing_label', 'singular' );

		$this->start_controls_section( 'features_default_section', array(
			'label' => esc_html__( 'General','ndxstudio-portfolio'),
		) );

			$this->add_control( 'listing_id', array(
				'label'       => sprintf( esc_html__('%1$s Id','ndxstudio-portfolio'), $listing_singular_label ),
				'type'        => Controls_Manager::TEXT,
				'description' => sprintf( esc_html__('Provide %1$s id to display your item. No need to provide ID if it is used in %1$s single page.','ndxstudio-portfolio'), strtolower($listing_singular_label) ),
				'default'     => ''
			) );

			$this->add_control( 'include_email', array(
				'label'       => esc_html__( 'Include Email','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'false' => esc_html__('False','ndxstudio-portfolio'),
					'true'  => esc_html__('True','ndxstudio-portfolio'),
				),
				'description' => esc_html__('Choose "True" if you like to show email id in this shortcode.','ndxstudio-portfolio'),
				'default'      => 'false'
			) );

			$this->add_control( 'include_phone', array(
				'label'       => esc_html__( 'Include Phone','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'false' => esc_html__('False','ndxstudio-portfolio'),
					'true'  => esc_html__('True','ndxstudio-portfolio'),
				),
				'description' => esc_html__('Choose "True" if you like to show phone in this shortcode.','ndxstudio-portfolio'),
				'default'      => 'false'
			) );

			$this->add_control( 'include_mobile', array(
				'label'       => esc_html__( 'Include Mobile','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'false' => esc_html__('False','ndxstudio-portfolio'),
					'true'  => esc_html__('True','ndxstudio-portfolio'),
				),
				'description' => esc_html__('Choose "True" if you like to show mobile in this shortcode.','ndxstudio-portfolio'),
				'default'      => 'false'
			) );

			$this->add_control( 'include_website', array(
				'label'       => esc_html__( 'Include Website','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'false' => esc_html__('False','ndxstudio-portfolio'),
					'true'  => esc_html__('True','ndxstudio-portfolio'),
				),
				'description' => esc_html__('Choose "True" if you like to show website in this shortcode.','ndxstudio-portfolio'),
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
		echo do_shortcode('[ndxstudio_sp_contact_details '.$attributes.' /]');

	}

}