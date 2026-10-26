<?php
namespace DTElementor\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class NDXSTUDIOPortfolioSpFeaturedList extends Widget_Base {

    public function get_categories() {
        return [ 'ndxstudio-default-widgets' ];
    }

    public function get_name() {
        return 'ndxstudio-widget-portfolio-featured-list';
    }

    public function get_title() {
        return esc_html__( 'Portfolio - Featured List','ndxstudio-portfolio');
    }

    public function get_style_depends() {
        return [ 'ndxstudio-modules-singlepage' ];
    }

    public function get_script_depends() {
        return [ 'ndxstudio-modules-singlepage' ];
    }

    protected function register_controls() {
        $listing_singular_label = apply_filters( 'listing_label', 'singular' );

        $this->start_controls_section( 'section_general', [
            'label' => esc_html__( 'General','ndxstudio-portfolio'),
        ] );

        $this->add_control( 'listing_id', [
            'label'   => sprintf( esc_html__('%1$s Id','ndxstudio-portfolio'), $listing_singular_label ),
            'type'    => Controls_Manager::TEXT,
            'default' => ''
        ] );

        $this->add_control( 'show_client', [
            'label' => esc_html__( 'Show Client','ndxstudio-portfolio'),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'true',
            'default' => 'true'
        ] );

        $this->add_control( 'show_services', [
            'label' => esc_html__( 'Show Services','ndxstudio-portfolio'),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'true',
            'default' => 'true'
        ] );

        $this->add_control( 'show_category', [
            'label' => esc_html__( 'Show Category','ndxstudio-portfolio'),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'true',
            'default' => 'true'
        ] );

        $this->add_control( 'show_team', [
            'label' => esc_html__( 'Show Team','ndxstudio-portfolio'),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'true',
            'default' => 'true'
        ] );

        $this->add_control( 'show_social', [
            'label' => esc_html__( 'Show Social Links','ndxstudio-portfolio'),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'true',
            'default' => 'true'
        ] );

        $this->add_control( 'class', [
            'label'   => esc_html__( 'Custom Class','ndxstudio-portfolio'),
            'type'    => Controls_Manager::TEXT,
            'default' => ''
        ] );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings();
		$attributes = ndxstudioportfolio_elementor_instance()->ndxstudio_parse_shortcode_attrs( $settings );
		echo do_shortcode('[ndxstudio_portfolio_details '.$attributes.' /]');
    }

}