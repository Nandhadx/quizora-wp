<?php
use QuizoraElementor\Widgets\QuizoraElementorWidgetBase;
use Elementor\Controls_Manager;
use Elementor\Icons_Manager;

class Elementor_Header_Icons extends QuizoraElementorWidgetBase {

	public function get_name() {
		return 'ndxstudio-header-icons';
	}

	public function get_title() {
		return esc_html__( 'Header Icons', 'quizora-plus' );
	}

	public function get_icon() {
		return 'eicon-menu-bar ndxstudio-icon';
	}

	public function get_style_depends() {
		return array( 'ndxstudio-header-icons', 'ndxstudio-header-carticons' );
	}

	public function get_script_depends() {
		return array( 'jquery-nicescroll', 'ndxstudio-header-icons' );
	}

	protected function register_controls() {

		$this->start_controls_section( 'header_icons_general_section', array(
			'label' => esc_html__( 'General', 'quizora-plus' ),
		) );

			$this->add_control( 'show_search_icon', array(
				'label'        => esc_html__( 'Show Search Icon', 'quizora-plus' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			) );

			$this->add_control( 'search_icon_src', array(
				'label'        => esc_html__( 'Search Icon', 'quizora-plus' ),
				'type'         => Controls_Manager::ICONS,
				'default' => array(
					'value' => 'fas fa-search',
					'library' => 'fa-solid',
				),
                'condition' => array( 'show_search_icon' => 'yes' )
			) );

			$this->add_control( 'search_type', array(
				'label'       => esc_html__( 'Search Type', 'quizora-plus' ),
				'type'        => Controls_Manager::SELECT,
				'description' => esc_html__( 'Choose type of search form to use.', 'quizora-plus'),
				'default'     => 'default',
				'options'     => array(
					'default'      => esc_html__( 'Default', 'quizora-plus'),
					'expand' => esc_html__( 'Expand', 'quizora-plus' ),
					'overlay' => esc_html__( 'Overlay', 'quizora-plus' )
				),
				'condition' => array( 'show_search_icon' => 'yes' )
			) );

			$this->add_control( 'enable_search_filter', array(
				'label' => esc_html__( 'Enable Search Filter', 'quizora-plus' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Yes', 'quizora-plus' ),
				'label_off' => esc_html__( 'No', 'quizora-plus' ),
				'return_value' => 'yes',
				'default' => '',
				'condition' => array( 'show_search_icon' => 'yes', 'search_type' => array( 'default' ) )
			));


			$this->add_control( 'show_userauthlink_icon', array(
				'label'        => esc_html__( 'Show Login / Logout Icon', 'quizora-plus' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			) );

			$this->add_control( 'userauthlink_icon_src', array(
				'label'        => esc_html__( 'User Logged Out Icon', 'quizora-plus' ),
				'type'         => Controls_Manager::ICONS,
				'default' => array(
					'value' => 'far fa-user',
					'library' => 'fa-regular',
				),
                'condition' => array( 'show_userauthlink_icon' => 'yes' )
			) );
			$this->add_control( 'acc_redirect_page', array(
				'label'        => esc_html__( 'Account icon redirect url', 'quizora-plus' ),
				'type'         => Controls_Manager::TEXT,
				'default' => '#',
                'condition' => array( 'show_userauthlink_icon' => 'yes' )
			) );	
            $this->add_control( 'userauthlink_loggedin_icon_src', array(
				'label'        => esc_html__( 'User Logged In Icon', 'quizora-plus' ),
				'type'         => Controls_Manager::ICONS,
				'default' => array(
					'value' => 'fas fa-user',
					'library' => 'fa-solid',
				),
                'condition' => array( 'show_userauthlink_icon' => 'yes' )
			) );

			$this->add_control( 'show_cart_icon', array(
				'label'        => esc_html__( 'Show Cart Icon', 'quizora-plus' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			) );

			$this->add_control( 'cart_icon_src', array(
				'label'        => esc_html__( 'Cart Icon', 'quizora-plus' ),
				'type'         => Controls_Manager::ICONS,
				'default' => array(
					'value' => 'fas fa-shopping-cart',
					'library' => 'fa-solid',
				),
                'condition' => array( 'show_cart_icon' => 'yes' )
			) );

			$this->add_control( 'cart_action', array(
				'label'       => esc_html__( 'Cart Action', 'quizora-plus' ),
				'type'        => Controls_Manager::SELECT,
				'description' => esc_html__( 'Choose how you want to display the cart content.', 'quizora-plus'),
				'default'     => '',
				'options'     => array(
					''                    => esc_html__( 'None', 'quizora-plus'),
					'notification_widget' => esc_html__( 'Notification Widget', 'quizora-plus' ),
					'sidebar_widget'      => esc_html__( 'Sidebar Widget', 'quizora-plus' ),
				),
				'condition' => array( 'show_cart_icon' => 'yes' )
	        ) );

			$this->add_control( 'show_wishlist_icon', array(
				'label'        => esc_html__( 'Show Wishlist Icon', 'quizora-plus' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			) );

			$this->add_control( 'wishlist_icon_src', array(
				'label'        => esc_html__( 'Wishlist Icon', 'quizora-plus' ),
				'type'         => Controls_Manager::ICONS,
				'default' => array(
					'value' => 'far fa-heart',
					'library' => 'fa-regular',
				),
                'condition' => array( 'show_wishlist_icon' => 'yes' )
			) );

            $this->add_responsive_control( 'align', array(
                'label'        => esc_html__( 'Alignment', 'quizora-plus' ),
                'type'         => Controls_Manager::CHOOSE,
                'prefix_class' => 'elementor%s-align-',
                'options'      => array(
                    'left'   => array( 'title' => esc_html__('Left','quizora-plus'), 'icon' => 'eicon-h-align-left' ),
                    'center' => array( 'title' => esc_html__('Center','quizora-plus'), 'icon' => 'eicon-h-align-center' ),
                    'right'  => array( 'title' => esc_html__('Right','quizora-plus'), 'icon' => 'eicon-h-align-right' ),
                ),
            ) );

		$this->end_controls_section();


        $this->start_controls_section( 'ndxstudio_section_color', array(
        	'label'      => esc_html__( 'Colors', 'quizora-plus' ),
			'tab'        => Controls_Manager::TAB_STYLE,
			'show_label' => false,
		) );

			$this->add_control( 'icons_color', array(
				'label'     => esc_html__( 'Icons Color', 'quizora-plus' ),
				'type'      => Controls_Manager::COLOR,
				'default' 	=> '',
				'selectors' => array( '{{WRAPPER}} .ndxstudio-header-icons-list > div.search-item a.ndxstudio-search-icon, {{WRAPPER}} .ndxstudio-header-icons-list > div.search-item a.ndxstudio-search-icon > *, {{WRAPPER}} .ndxstudio-header-icons-list-item div[class*="menu-icon"] i, {{WRAPPER}} .ndxstudio-header-icons-list > div.ndxstudio-header-icons-list-item .ndxstudio-shop-menu-cart-icon' => 'color: {{VALUE}}' )
			) );

			$this->add_control( 'icons_hover_color', array(
				'label'     => esc_html__( 'Icons Hover Color', 'quizora-plus' ),
				'type'      => Controls_Manager::COLOR,
				'default' 	=> '',
				'selectors' => array( '{{WRAPPER}} .ndxstudio-header-icons-list-item a:hover i, {{WRAPPER}} .ndxstudio-header-icons-list > div.search-item a.ndxstudio-search-icon:hover > *, {{WRAPPER}} .ndxstudio-header-icons-list > div.ndxstudio-header-icons-list-item .ndxstudio-shop-menu-icon:hover .ndxstudio-shop-menu-cart-icon' => 'color: {{VALUE}}' )
			) );

        $this->end_controls_section();

	}

	protected function render() {

		$settings = $this->get_settings();

		$output = '';

		if( ( function_exists( 'is_woocommerce' ) && $settings['show_cart_icon'] == 'yes' ) || $settings['show_userauthlink_icon'] == 'yes' || $settings['show_search_icon'] == 'yes' ) {

			if(is_page()) {
				$output .= '<div class="woocommerce">';
			}

				$output .= '<div class="ndxstudio-header-icons-list">';

				if( $settings['show_search_icon'] == 'yes' ) {

					if( $settings['search_type'] == 'expand' ) {
						$output .= '<div class="ndxstudio-header-icons-list-item search-item search-expand">';
					}elseif( $settings['search_type'] == 'overlay' ) {
						$output .= '<div class="ndxstudio-header-icons-list-item search-item search-overlay">';
					} else {
						$output .= '<div class="ndxstudio-header-icons-list-item search-item search-default">';
					}

						$output .= '<div class="ndxstudio-search-menu-icon">';

							$output .= '<a href="#" class="ndxstudio-search-icon" aria-label="' . esc_attr__('Open search', 'quizora-plus') . '"><span>';
								ob_start();
								Icons_Manager::render_icon( $settings['search_icon_src'], [ 'aria-hidden' => 'true' ] );
								$icon = ob_get_clean();
								if($settings['search_icon_src']['library'] == 'svg') {
									$output .= '<i>'.$icon.'</i>';
								} else {
									$output .= $icon;
								}
							$output .= '</span></a>';

							if( $settings['search_type'] == 'expand' || $settings['search_type'] == 'overlay' ) {

								$output .= '<div class="ndxstudio-search-form-container">';

									ob_start();
									get_search_form();
									$output .= ob_get_clean();

									$output .= '<div class="ndxstudio-search-form-close"></div>';
								
								$output .= '</div>';

							} else {

								$output .= '<div class="ndxstudio-search-form-container show">';
								if( $settings['enable_search_filter'] == 'yes' ) {
									ob_start();
									$output .= QuizoraPlusHeaderIconsWidget::instance()->render_search_form();
									$output .= ob_get_clean();
								} else {
									ob_start();
									get_search_form();
									$output .= ob_get_clean();
								}

								$output .= '</div>';

							}

						$output .= '</div>';

					$output .= '</div>';

				}

				if( $settings['show_userauthlink_icon'] == 'yes' ) {

					$output .= '<div class="ndxstudio-header-icons-list-item user-authlink-item">';

						if (is_user_logged_in()) {

							$current_user = wp_get_current_user();
							$user_info = get_userdata($current_user->ID);

                            $output .= '<div class="ndxstudio-user-authlink-menu-icon">';
								$output .= '<a href="'.wp_logout_url().'" aria-label="' . esc_attr__('Log Out', 'quizora-plus') . '"><span>';
                                ob_start();
                                Icons_Manager::render_icon( $settings['userauthlink_loggedin_icon_src'], [ 'aria-hidden' => 'true' ] );
                                $icon = ob_get_clean();
                                if($settings['userauthlink_loggedin_icon_src']['library'] == 'svg') {
                                    $output .= '<i>'.$icon.'</i>';
                                } else {
                                    $output .= $icon;
                                }
                                $output .= '<span class="icotype-label">'.esc_html__('Log Out', 'quizora-plus').'</span></span></a>';
                            $output .= '</div>';

						} else {
							$output .= '<div class="ndxstudio-user-authlink-menu-icon">';
								$output .= '<a href="'.$settings['acc_redirect_page'].'" aria-label="' . esc_attr__('Log In', 'quizora-plus') . '"><span>';
									ob_start();
									Icons_Manager::render_icon( $settings['userauthlink_icon_src'], [ 'aria-hidden' => 'true' ] );
									$icon = ob_get_clean();
									if($settings['userauthlink_icon_src']['library'] == 'svg') {
										$output .= '<i>'.$icon.'</i>';
									} else {
										$output .= $icon;
									}
									$output .= '<span class="icotype-label">'.esc_html__('Log In', 'quizora-plus').'</span></span></a>';
							$output .= '</div>';
						}

					$output .= '</div>';

				}

				if( function_exists( 'is_woocommerce' ) && $settings['show_cart_icon'] == 'yes' ) {

					$output .= '<div class="ndxstudio-header-icons-list-item cart-item">';

						$output .= '<div class="ndxstudio-shop-menu-icon">';

							$output .= '<a href="'.esc_url( wc_get_cart_url() ).'">';
								$output .= '<span class="ndxstudio-shop-menu-icon-wrapper">';
									$output .= '<span class="ndxstudio-shop-menu-cart-inner">';
										$output .= '<span class="ndxstudio-shop-menu-cart-icon">';
											ob_start();
											Icons_Manager::render_icon( $settings['cart_icon_src'], [ 'aria-hidden' => 'true' ] );
											$icon = ob_get_clean();
											if($settings['cart_icon_src']['library'] == 'svg') {
												$output .= '<i>'.$icon.'</i>';
											} else {
												$output .= $icon;
											}
											// Add accessible label for screen readers
											$output .= '<span class="screen-reader-text">' . esc_html__('View Cart', 'quizora-plus') . '</span>';
										$output .= '</span>';
										if (class_exists ( 'QuizoraPro' )) {
											$output .= '<span class="ndxstudio-shop-menu-cart-number">0</span>';
										}
									$output .= '</span>';
									$output .= '<span class="ndxstudio-shop-menu-cart-totals"></span>';
								$output .= '</span>';
							$output .= '</a>';

							if($settings['cart_action'] == 'notification_widget') {

								$output .= '<div class="ndxstudio-shop-menu-cart-content-wrapper">';
									$output .= '<div class="ndxstudio-shop-menu-cart-content">'.esc_html__('No products added!', 'quizora-plus').'</div>';
								$output .= '</div>';

								set_site_transient( 'cart_action', 'notification_widget', 12 * HOUR_IN_SECONDS );

							} else if($settings['cart_action'] == 'sidebar_widget') {

								set_site_transient( 'cart_action', 'sidebar_widget', 12 * HOUR_IN_SECONDS );

							} else {

								set_site_transient( 'cart_action', 'none', 12 * HOUR_IN_SECONDS );

							}

						$output .= '</div>';

					$output .= '</div>';

				}

				if( $settings['show_wishlist_icon'] == 'yes' ) {

					// TI product count 

					if ( shortcode_exists( 'ti_wishlist_products_counter' ) ) {
						$output .= '<div class="ndxstudio-wishlist-count">'.do_shortcode('[ti_wishlist_products_counter]').'</div>';
					}

				}

				$output .= '</div>';

			if(is_page()) {
				$output .= '</div>';
			}

			global $post;
			if( get_option( 'yith_wcwl_wishlist_page_id' ) != $post->ID ) {
				wp_enqueue_style( 'elementor-icons-fa-regular' );
				wp_enqueue_style( 'elementor-icons-fa-solid' );
				wp_enqueue_style( 'elementor-icons-fa-brands' );
			}

		}

		echo quizora_html_output($output);

	}

}
