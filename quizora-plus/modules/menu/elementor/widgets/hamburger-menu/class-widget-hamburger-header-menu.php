<?php
use QuizoraElementor\Widgets\QuizoraElementorWidgetBase;
use Elementor\Group_Control_Typography;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Utils;

class Elementor_Hamburger_Header_Menu extends QuizoraElementorWidgetBase {

    public function get_name() {
        return 'ndxstudio-hamburger-header-menu';
    }

    public function get_title() {
        return esc_html__('Hamburger Header Menu', 'quizora-plus');
    }

    public function get_icon() {
		return 'eicon-header ndxstudio-icon';
	}

    public function get_style_depends() {
		return array( 'ndxstudio-hamburger-menu');
	}

    public function get_script_depends() {
		return array( 'ndxstudio-hamburger-menu');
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
        $settings['module_id'] = $this->get_id();

        $nav_class = '';
        if($nav_type == 'secondary-nav') {
            $nav_class = 'ndxstudio-secondary-nav';
        }

        $navigation = wp_nav_menu( array(
        	'menu'            => $nav_id,
			'container_class' => 'hamburger-menu-container',
			'items_wrap'      => '<ul id="%1$s" data-menu="'.esc_attr($nav_id).'">  %3$s </ul>',
			'menu_class'      => 'ndxstudio-primary-nav '.$nav_class,
			'link_before'     => '<span data-text="%1$s">',
			'link_after'      => '</span>',
            'walker'          => new Quizora_Walker_Nav_Menu,
            'echo'            => false
        ) );

        $out = '<div class="ndxstudio-hamburger-header-menu"  id="menuToggle-'.$settings['module_id'].'" data-menu="'.esc_attr( $nav_id ).'" data-id="'.esc_attr( $settings['module_id'] ).'">';
            $out.='<input type="checkbox" />
                    <div class="ndxstudio-trigger-item">
                        <i>
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 100 100" style="enable-background:new 0 0 100 100;" xml:space="preserve">
                            <path class="line line1" d="M20,29h60c0,0,14.5-0.2,14.5,37.7c0,11.3-3.6,15-9.3,15C79.6,81.7,75,75,75,75L25,25"></path>
                            <path class="line line2" d="M20,50h60"></path>
                            <path class="line line3" d="M20,71h60c0,0,14.5,0.2,14.5-37.7c0-11.3-3.6-15-9.3-15C79.6,18.3,75,25,75,25L25,75"></path>
                            </svg>
                        </i>
                    </div>';
            $out .= $navigation;


        $out .= '</div>';

        echo quizora_html_output($out);
    }

}