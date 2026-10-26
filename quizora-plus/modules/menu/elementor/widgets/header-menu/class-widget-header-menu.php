<?php
use QuizoraElementor\Widgets\QuizoraElementorWidgetBase;
use Elementor\Group_Control_Typography;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Utils;

class Elementor_Header_Menu extends QuizoraElementorWidgetBase {

    public function get_name() {
        return 'ndxstudio-header-menu';
    }

    public function get_title() {
        return esc_html__('Header Menu', 'quizora-plus');
    }

    public function get_icon() {
		return 'eicon-header ndxstudio-icon';
	}

    protected function register_controls() {

		$nav_menus = array( 0 => esc_html__('Select Menu', 'quizora-plus')  );
		$menus     = wp_get_nav_menus();

		foreach ($menus as $menu ) {
			$nav_menus[$menu->term_id] = $menu->name;
		}

        $this->start_controls_section( 'ndxstudio_section_general', array(
            'label' => esc_html__( 'General', 'quizora-plus'),
        ) );
            $this->add_control( 'nav_type', array(
				'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__('Navigation Type', 'quizora-plus'),
				'default' => 'primary-nav',
				'options' => array(
                    'primary-nav' => esc_html__('Primary Nav','quizora-plus'),
                    'secondary-nav' => esc_html__('Secondary Nav','quizora-plus')
                )
            ) );

            $this->add_control( 'nav_id', array(
				'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__('Choose Menu', 'quizora-plus'),
				'default' => '0',
				'options' => $nav_menus
            ) );

            $this->add_control( 'onepage_menu', array(
                'label'        => esc_html__( 'Enable One Page Menu', 'zentro-plus' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Yes', 'zentro-plus' ),
                'label_off'    => esc_html__( 'No', 'zentro-plus' ),
                'return_value' => 'yes',
                'default'      => '',
            ) );


            $this->add_responsive_control( 'align', array(
                'label'        => esc_html__( 'Alignment', 'quizora-plus' ),
                'type'         => Controls_Manager::CHOOSE,
                'prefix_class' => 'elementor%s-align-',
                'options'      => array(
                    'left'   => array( 'title' => esc_html__('Left','quizora-plus'), 'icon' => 'eicon-h-align-left' ),
                    'center' => array( 'title' => esc_html__('Center','quizora-plus'), 'icon' => 'eicon-h-align-center' ),
                    'right'  => array( 'title' => esc_html__('Right','quizora-plus'), 'icon' => 'eicon-h-align-right' ),
                )
            ) );

            $this->add_control( 'menu_layout', array(
                'label'   => esc_html__('Menu Layout', 'quizora-plus'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'horizontal',
                'options' => array(
                    'horizontal' => esc_html__('Horizontal','quizora-plus'),
                    'vertical'   => esc_html__('Vertical','quizora-plus'),
                )
            ) );

            $this->add_control( 'enable_mobile_menu', array(
                'label'        => esc_html__('Enable Mobile Hamburger Menu', 'quizora-plus'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'quizora-plus'),
                'label_off'    => esc_html__('No', 'quizora-plus'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ) );
        $this->end_controls_section();

        $this->start_controls_section( 'ndxstudio_section_typography', array(
        	'label'      => esc_html__( 'Menu', 'quizora-plus' ),
			'tab'        => Controls_Manager::TAB_STYLE,
			'show_label' => false,
		) );

			$this->add_group_control( Group_Control_Typography::get_type(), array(
                'label'      => esc_html__( 'Menu Typography', 'quizora-plus' ),
				'name'     => 'menu_typography',
				'selector' => '{{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li > a',
				'separator' => 'before',
			) );

			$this->add_group_control( Group_Control_Typography::get_type(), array(
                'label'      => esc_html__( 'Sub Menu Typography', 'quizora-plus' ),
				'name'     => 'sub_menu_typography',
				'selector' => '{{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav li ul.sub-menu li > a',
				'separator' => 'before',
			) );

        $this->end_controls_section();

        $this->start_controls_section( 'ndxstudio_section_color', array(
        	'label'      => esc_html__( 'Colors', 'quizora-plus' ),
			'tab'        => Controls_Manager::TAB_STYLE,
			'show_label' => false,
		) );

			$this->add_control( 'menu_color', array(
				'label'     => esc_html__( 'Menu Color', 'quizora-plus' ),
				'type'      => Controls_Manager::COLOR,
				'default' 	=> '',
				'selectors' => array( '{{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li > a' => 'color: {{VALUE}}' )
			) );

			$this->add_control( 'menu_hover_color', array(
				'label'     => esc_html__( 'Menu Hover Color', 'quizora-plus' ),
				'type'      => Controls_Manager::COLOR,
				'default' 	=> '',
				'selectors' => array( '
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li.focus > a,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li:focus > a,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li:hover > a,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li > a.focus,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li > a:focus,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li > a:hover,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li.current-menu-item > a,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li.current-page-item > a,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li.current-menu-ancestor > a,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li.current-page-ancestor > a,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li.current_menu_item > a,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li.current_page_item > a,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li.current_menu_ancestor > a,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li.current_page_ancestor > a' => 'color: {{VALUE}}' )
			) );

			$this->add_control( 'sub_menu_color', array(
				'label'     => esc_html__( 'Sub Menu Color', 'quizora-plus' ),
				'type'      => Controls_Manager::COLOR,
				'default' 	=> '',
				'selectors' => array( '{{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav li ul.sub-menu li > a' => 'color: {{VALUE}}' )
			) );

			$this->add_control( 'sub_menu_hover_color', array(
				'label'     => esc_html__( 'Sub Menu Hover Color', 'quizora-plus' ),
				'type'      => Controls_Manager::COLOR,
				'default' 	=> '',
				'selectors' => array( '
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li ul.sub-menu > li.focus > a,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li ul.sub-menu > li:focus > a,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li ul.sub-menu > li:hover > a,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li ul.sub-menu > li > a.focus,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li ul.sub-menu > li > a:focus,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li ul.sub-menu > li > a:hover,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li ul.sub-menu > li.current-menu-item > a,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li ul.sub-menu > li.current-page-item > a,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li ul.sub-menu > li.current-menu-ancestor > a,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li ul.sub-menu > li.current-page-ancestor > a,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li ul.sub-menu > li.current_menu_item > a,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li ul.sub-menu > li.current_page_item > a,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li ul.sub-menu > li.current_menu_ancestor > a,
                {{WRAPPER}} .ndxstudio-header-menu .menu-container .ndxstudio-primary-nav > li ul.sub-menu > li.current_page_ancestor > a' => 'color: {{VALUE}}' )
			) );

        $this->end_controls_section();

    }

    protected function render() {

        $settings = $this->get_settings_for_display();

        extract($settings);

        $nav_class = '';
        if($nav_type == 'secondary-nav') {
            $nav_class = 'ndxstudio-secondary-nav';
        }
        $layout_class = ($menu_layout == 'vertical') ? 'ndxstudio-vertical-menu' : 'ndxstudio-horizontal-menu';

        $navigation = wp_nav_menu( array(
        	'menu'            => $nav_id,
			'container_class' => 'menu-container',
			'items_wrap'      => '<ul id="%1$s" class="%2$s" data-menu="'.esc_attr($nav_id).'"> <li class="close-nav">
			<a href="#"></a></li> %3$s </ul> <div class="sub-menu-overlay"></div>',
			'menu_class'      => 'ndxstudio-primary-nav '.$nav_class,
			'link_before'     => '<span data-text="%1$s">',
			'link_after'      => '</span>',
            'walker'          => new Quizora_Walker_Nav_Menu,
            'echo'            => false
        ) );

        $onepage_class = ($onepage_menu == 'yes') ? 'ndxstudio-onepage-menu' : '';

        $out = '<div class="ndxstudio-header-menu ' . $layout_class . ' ' . $onepage_class . '" data-menu="' . esc_attr($nav_id) . '">';

        	$out .= $navigation;

            if($nav_type == 'primary-nav' && $enable_mobile_menu === 'yes') {
                $out .= '<div class="mobile-nav-container mobile-nav-offcanvas-right" data-menu="'.esc_attr( $nav_id ).'">';
                    $out .= '<a href="#" class="menu-trigger menu-trigger-icon" data-menu="'.esc_attr( $nav_id ).'">';
                        $out .= '<i></i>';
                        $out .= '<span>'.esc_html__('Menu', 'quizora-plus').'</span>';
                    $out .= '</a>';
                    $out .= '<div class="mobile-menu" data-menu="'.esc_attr( $nav_id ).'"></div>';
                    $out .= '<div class="overlay"></div>';
                $out .= '</div>';
            }

        $out .= '</div>';

        echo quizora_html_output($out);
    }

}