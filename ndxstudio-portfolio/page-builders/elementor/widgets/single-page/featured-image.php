<?php

namespace DTElementor\Widgets;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class NDXSTUDIOPortfolioSpFeaturedImage extends Widget_Base {

	public function get_categories() {
		return [ 'ndxstudio-default-widgets' ];
	}

	public function get_name() {
		return 'ndxstudio-widget-sp-featured-image';
	}

	public function get_title() {
		return esc_html__( 'Portfolio - Featured Image','ndxstudio-portfolio');
	}

	public function get_style_depends() {
		return array ( 'ndxstudio-modules-singlepage' );
	}

	public function get_script_depends() {
		return array ( 'ndxstudio-modules-singlepage' );
	}

	protected function register_controls() {

		$listing_singular_label = apply_filters( 'listing_label', 'singular' );

		$this->start_controls_section( 'featured_image_default_section', array(
			'label' => esc_html__( 'General','ndxstudio-portfolio'),
		) );

			$this->add_control( 'listing_id', array(
				'label'       => sprintf( esc_html__('%1$s Id','ndxstudio-portfolio'), $listing_singular_label ),
				'type'        => Controls_Manager::TEXT,
				'description' => sprintf( esc_html__('Provide %1$s id to display your item. No need to provide ID if it is used in %1$s single page.','ndxstudio-portfolio'), strtolower($listing_singular_label) ),
				'default'     => ''
			) );

			$this->add_control( 'image_size', array(
				'label'       => esc_html__( 'Thumbnail Sizes','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'thumbnail'    => esc_html__('Thumbnail','ndxstudio-portfolio'),
					'medium'       => esc_html__('Medium','ndxstudio-portfolio'),
					'medium_large' => esc_html__('Medium Large','ndxstudio-portfolio'),
					'large'        => esc_html__('Large','ndxstudio-portfolio'),
					'full'         => esc_html__('Full','ndxstudio-portfolio'),
				),
				'description' => esc_html__( 'Choose any of the above image sizes.','ndxstudio-portfolio'),
				'default'      => 'full',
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
		echo do_shortcode('[ndxstudio_sp_featured_image '.$attributes.' /]');
	}

}