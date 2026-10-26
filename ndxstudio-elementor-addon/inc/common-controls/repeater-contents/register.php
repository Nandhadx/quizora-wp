<?php

class Ndxstudio_Common_Controls_Repeater_Contents {

	private $options_group;
    //private $options;
    private $options_default;
    private $options_template;
	//private $option_keys;
	private $option_default_keys;
	private $option_template_keys;
	private $option_default_condition = array ();
	private $option_template_condition = array ();
	private $option_media_image_condition = array ();
	private $option_media_icon_condition = array ();
	private $option_defaults = array ();
	private $module_details = array ();

	private $cc_rating;

    function __construct($options_group, $options, $option_defaults, $module_details) {

		$this->options_group = $options_group;
        //$this->options = $options;
        $this->options_default = (isset($options['default']) && !empty($options['default'])) ? $options['default'] : array ();
        $this->options_template = (isset($options['template']) && !empty($options['template'])) ? $options['template'] : array ();
        //$this->option_keys = array_keys($options);
		$this->option_default_keys = (isset($options['default']) && !empty($options['default'])) ? array_keys($options['default']) : array ();
        $this->option_template_keys = (isset($options['template']) && !empty($options['template'])) ? array_keys($options['template']) : array ();
        $this->option_defaults = $option_defaults;
        $this->module_details = $module_details;

		if(in_array('default', $this->options_group) && in_array('template', $this->options_group)) {
			$this->option_default_condition = array( 'item_type' => 'default' );
			$this->option_template_condition = array( 'item_type' => 'template' );
		}

		$this->cc_rating = new Ndxstudio_Common_Controls_Rating();

    }

	public function init_styles() {
		$layout_styles = array ();
		$layout_styles['ndxstudio-repeater-content'] = NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/common-controls/repeater-contents/assets/css/style.css';
		return $layout_styles;
	}

	public function init_scripts() {
		return array ();
	}

	public function get_controls($elementor_object) {

		$elementor_object->start_controls_section( 'ndxstudio_section_content', array(
            'label' => esc_html__( 'Content', 'ndxstudio-elementor-addon'),
        ) );

			$repeater = new \Elementor\Repeater();
			if(in_array('default', $this->options_group) && in_array('template', $this->options_group)) {
				$repeater->add_control( 'item_type', array(
					'label'   => esc_html__( 'Content Type', 'ndxstudio-elementor-addon' ),
					'type'    => \Elementor\Controls_Manager::SELECT2,
					'default' => 'default',
					'options' => array(
						'default'  => esc_html__( 'Default', 'ndxstudio-elementor-addon' ),
						'template' => esc_html__( 'Template', 'ndxstudio-elementor-addon' ),
					)
				) );
			} else if(in_array('default', $this->options_group)) {
				$repeater->add_control( 'item_type', array(
					'type'    => \Elementor\Controls_Manager::HIDDEN,
					'label'   => esc_html__('Content Type', 'ndxstudio-elementor-addon'),
					'default' => 'default'
				) );
			} else if(in_array('template', $this->options_group)) {
				$repeater->add_control( 'item_type', array(
					'type'    => \Elementor\Controls_Manager::HIDDEN,
					'label'   => esc_html__('Content Type', 'ndxstudio-elementor-addon'),
					'default' => 'template'
				) );
			}

            if((in_array('default', $this->options_group) && in_array('title', $this->option_default_keys)) || (in_array('template', $this->options_group) && in_array('title', $this->option_template_keys))) {

                $repeater->add_control( 'item_title', array(
                    'label'       => $this->options_default['title'],
                    'type'        => \Elementor\Controls_Manager::TEXT,
                    'label_block' => true,
                    'placeholder' => esc_html__( 'Item Title', 'ndxstudio-elementor-addon' ),
                    'default'     => esc_html__( 'Item Title', 'ndxstudio-elementor-addon' )
                ));

				$repeater->add_control(
					'item_title_tag',
					array(
						'label' => esc_html__('Title Tag', 'ndxstudio-elementor-addon'),
						'type' => \Elementor\Controls_Manager::SELECT,
						'default' => 'h5',
						'options' => array(
							'h1' => 'H1',
							'h2' => 'H2',
							'h3' => 'H3',
							'h4' => 'H4',
							'h5' => 'H5',
							'h6' => 'H6',
							'div' => 'DIV',
							'span' => 'SPAN',
						),
					)
				);

				$repeater->start_controls_tabs('item_background_tabs');

					$repeater->start_controls_tab(
						'item_background_normal',
						array(
							'label' => esc_html__('Normal', 'ndxstudio-elementor-addon'),
						)
					);

						$repeater->add_group_control(
							\Elementor\Group_Control_Background::get_type(),
							array(
								'name' => 'item_background',
								'types' => array('classic', 'gradient'),
								'exclude' => array('image'),
								'selector' => '{{WRAPPER}} {{CURRENT_ITEM}}',
							)
						);

					$repeater->end_controls_tab();

					$repeater->start_controls_tab(
						'item_background_hover',
						array(
							'label' => esc_html__('Hover', 'ndxstudio-elementor-addon'),
						)
					);

						$repeater->add_group_control(
							\Elementor\Group_Control_Background::get_type(),
							array(
								'name' => 'item_hover_background',
								'types' => array('classic', 'gradient'),
								'exclude' => array('image'),
								'selector' => '{{WRAPPER}} {{CURRENT_ITEM}}:hover',
							)
						);

					$repeater->end_controls_tab();

				$repeater->end_controls_tabs();


            }
			if((in_array('default', $this->options_group) && in_array('additional_title', $this->option_default_keys)) || (in_array('template', $this->options_group) && in_array('additional_title', $this->option_template_keys))) {
                $repeater->add_control( 'item_additional_title', array(
                    'label'       => $this->options_default['additional_title'],
                    'type'        => \Elementor\Controls_Manager::TEXT,
                    'label_block' => true,
                    'placeholder' => esc_html__( 'Additional Title', 'ndxstudio-elementor-addon' ),
                    'default'     => esc_html__( 'Additional Title', 'ndxstudio-elementor-addon' )
                ));
            }
			if((in_array('default', $this->options_group) && in_array('additional_sub_title', $this->option_default_keys)) || (in_array('template', $this->options_group) && in_array('additional_sub_title', $this->option_template_keys))) {
                $repeater->add_control( 'item_additional_sub_title', array(
                    'label'       => $this->options_default['additional_sub_title'],
                    'type'        => \Elementor\Controls_Manager::TEXT,
                    'label_block' => true,
                    'placeholder' => esc_html__( 'Additional Sub Title', 'ndxstudio-elementor-addon' ),
                    'default'     => esc_html__( 'Additional Sub Title', 'ndxstudio-elementor-addon' )
                ));
            }
			if((in_array('default', $this->options_group) && in_array('sub_title', $this->option_default_keys)) || (in_array('template', $this->options_group) && in_array('sub_title', $this->option_template_keys))) {
					$repeater->add_control( 'item_sub_title', array(
						'label'       => $this->options_default['sub_title'],
						'type'        => \Elementor\Controls_Manager::TEXT,
						'label_block' => true,
						'placeholder' => esc_html__( 'Item Sub Title', 'ndxstudio-elementor-addon' ),
						'default'     => esc_html__( 'Item Sub Title', 'ndxstudio-elementor-addon' ),
					) );
			}

			if(in_array('default', $this->options_group)) {
				if(in_array('image_or_icon', $this->option_default_keys)) {
					$repeater->add_control(
						'media_type',
						array (
							'label' => esc_html__( 'Graphic Element', 'ndxstudio-elementor-addon' ),
							'type' => \Elementor\Controls_Manager::CHOOSE,
							'label_block' => false,
							'options' => array (
								'none' => array (
									'title' => esc_html__( 'None', 'ndxstudio-elementor-addon' ),
									'icon' => 'fas fa-ban',
								),
								'image' => array (
									'title' => esc_html__( 'Image', 'ndxstudio-elementor-addon' ),
									'icon' => 'far fa-image',
								),
								'icon' => array (
									'title' => esc_html__( 'Icon', 'ndxstudio-elementor-addon' ),
									'icon' => 'fas fa-star',
								),
							),
							'default' => 'icon',
							'condition' => $this->option_default_condition
						)
					);
					$this->option_media_image_condition = array( 'media_type' => 'image' );
					$this->option_media_icon_condition = array( 'media_type' => 'icon' );
				}
				if(in_array('image', $this->option_default_keys)) {
					$repeater->add_control(
						'media_image',
						array (
							'label' => esc_html__( 'Choose Image', 'ndxstudio-elementor-addon' ),
							'type' => \Elementor\Controls_Manager::MEDIA,
							'default' => array (
								'url' => \Elementor\Utils::get_placeholder_image_src(),
							),
							'condition' => array_merge(
								$this->option_default_condition,
								$this->option_media_image_condition
							),
						)
					);
				}
				if(in_array('additional_image', $this->option_default_keys)) {
					$repeater->add_control(
						'media_additional_image',
						array(
							'label' => esc_html__('Choose Additional Image', 'ndxstudio-elementor-addon'),
							'type' => \Elementor\Controls_Manager::MEDIA,
							'default' => array(
								'url' => \Elementor\Utils::get_placeholder_image_src(),
							),
							'condition' => array_merge(
								$this->option_media_image_condition
							),
						)
					);
				}

				if(in_array('icon', $this->option_default_keys)) {
					$repeater->add_control(
						'media_icon',
						array (
							'label' => esc_html__( 'Icon', 'ndxstudio-elementor-addon' ),
							'type' => \Elementor\Controls_Manager::ICONS,
							'default' => (isset($this->module_details['icon_default_library']) && !empty($this->module_details['icon_default_library'])) ? $this->module_details['icon_default_library'] : array( 'value' => 'fas fa-star', 'library' => 'fa-solid' ),
							'condition' => array_merge(
								$this->option_default_condition,
								$this->option_media_icon_condition
							),
						)
					);
				}
				
				if(in_array('description', $this->option_default_keys)) {
					$repeater->add_control( 'item_description', array(
						'label'       => $this->options_default['description'],
						'type'        => \Elementor\Controls_Manager::WYSIWYG,
						'label_block' => true,
						'placeholder' => esc_html__( 'Item Description', 'ndxstudio-elementor-addon' ),
						'default'     => esc_html__( 'Sed ut perspiciatis unde omnis iste natus error sit, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae.', 'ndxstudio-elementor-addon' ),
						'condition'   => $this->option_default_condition
					) );
				}
				if(in_array('link', $this->option_default_keys)) {
					$repeater->add_control( 'item_link', array(
						'label'       => esc_html__( 'Link', 'ndxstudio-elementor-addon' ),
						'type'        => \Elementor\Controls_Manager::URL,
						'label_block' => true,
						'placeholder' => esc_attr__('Enter your URL', 'ndxstudio-elementor-addon'),
						'condition'   => $this->option_default_condition
					) );
				}
				if(in_array('button', $this->option_default_keys)) {
					$repeater->add_control( 'item_button_text', array(
						'label'     => esc_html__( 'Button Text', 'ndxstudio-elementor-addon' ),
						'type'      => \Elementor\Controls_Manager::TEXT,
						'default'   => '',
						'condition' => $this->option_default_condition
					) );
				}
				if(in_array('rating', $this->option_default_keys)) {
					$this->cc_rating->get_controls($repeater, $this->option_default_condition);
				}
				if(in_array('social_icons', $this->option_default_keys)) {
					$repeater->add_control( 'facebook_link', array(
						'label'       => esc_html__( 'Facebook Link', 'ndxstudio-elementor-addon' ),
						'type'        => \Elementor\Controls_Manager::URL,
						'label_block' => true,
						'placeholder' => esc_html__( '#', 'ndxstudio-elementor-addon' ),
						'condition'   => $this->option_default_condition
					) );
					$repeater->add_control( 'twitter_link', array(
						'label'       => esc_html__( 'Twitter Link', 'ndxstudio-elementor-addon' ),
						'type'        => \Elementor\Controls_Manager::URL,
						'label_block' => true,
						'placeholder' => esc_html__( '#', 'ndxstudio-elementor-addon' ),
						'condition'   => $this->option_default_condition
					) );
					$repeater->add_control( 'instagram_link', array(
						'label'       => esc_html__( 'Instagram Link', 'ndxstudio-elementor-addon' ),
						'type'        => \Elementor\Controls_Manager::URL,
						'label_block' => true,
						'placeholder' => esc_html__( '#', 'ndxstudio-elementor-addon' ),
						'condition'   => $this->option_default_condition
					) );
					$repeater->add_control( 'linkedin_link', array(
						'label'       => esc_html__( 'LinkedIn Link', 'ndxstudio-elementor-addon' ),
						'type'        => \Elementor\Controls_Manager::URL,
						'label_block' => true,
						'placeholder' => esc_html__( '#', 'ndxstudio-elementor-addon' ),
						'condition'   => $this->option_default_condition
					) );
					
				}

				if (in_array('video_popup', $this->option_default_keys)) {
					$repeater->add_control('item_video_url', [
						'label'       => esc_html__('Video URL', 'ndxstudio-elementor-addon'),
						'type'        => \Elementor\Controls_Manager::URL,
						'label_block' => true,
						'placeholder' => esc_html__('https://your-video-url.com', 'ndxstudio-elementor-addon'),
						'condition'   => $this->option_default_condition,
					]);

					$repeater->add_control('item_video_icon', [
						'label' => esc_html__('Video Icon', 'ndxstudio-elementor-addon'),
						'type'  => \Elementor\Controls_Manager::ICONS,
						'default' => [
							'value' => 'fas fa-play',
							'library' => 'fa-solid',
						],
						'condition' => $this->option_default_condition,
					]);
				}

				if(in_array('custom', $this->option_default_keys)) {
					do_action($this->options_default['custom']['control_action'], $repeater);
				}
			}

			if(in_array('template', $this->options_group)) {
				if(in_array('icon', $this->option_template_keys)) {
					$repeater->add_control(
						'media_icon_template',
						array (
							'label' => esc_html__( 'Icon', 'ndxstudio-elementor-addon' ),
							'type' => \Elementor\Controls_Manager::ICONS,
							'default' => (isset($this->module_details['icon_default_library']) && !empty($this->module_details['icon_default_library'])) ? $this->module_details['icon_default_library'] : array( 'value' => 'fas fa-star', 'library' => 'fa-solid' ),
							'condition' => $this->option_template_condition
						)
					);
				}

				if(in_array('image', $this->option_template_keys)) {
					$repeater->add_control(
						'media_image_template',
						array (
							'label' => esc_html__( 'Choose Image', 'ndxstudio-elementor-addon' ),
							'type' => \Elementor\Controls_Manager::MEDIA,
							'default' => array (
								'url' => \Elementor\Utils::get_placeholder_image_src(),
							),
							'condition' => $this->option_template_condition
						)
					);
				}
				if(in_array('additional_image', $this->option_template_keys)) {
					$repeater->add_control(
						'media_additional_image',
						array(
							'label' => esc_html__('Choose Additional Image', 'ndxstudio-elementor-addon'),
							'type' => \Elementor\Controls_Manager::MEDIA,
							'default' => array(
								'url' => \Elementor\Utils::get_placeholder_image_src(),
							),
							'condition' => array_merge(
								$this->option_media_image_condition
							),
						)
					);
				}
				if(in_array('description', $this->option_template_keys)) {
					$repeater->add_control( 'item_description_template', array(
						'label'       => $this->options_default['description'],
						'type'        => \Elementor\Controls_Manager::WYSIWYG,
						'label_block' => true,
						'placeholder' => esc_html__( 'Item Description', 'ndxstudio-elementor-addon' ),
						'default'     => esc_html__( 'Sed ut perspiciatis unde omnis iste natus error sit, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae.', 'ndxstudio-elementor-addon' ),
						'condition'   => $this->option_template_condition
					) );
				}
				if(in_array('link', $this->option_template_keys)) {
					$repeater->add_control( 'item_link_template', array(
						'label'       => esc_html__( 'Link', 'ndxstudio-elementor-addon' ),
						'type'        => \Elementor\Controls_Manager::URL,
						'label_block' => true,
						'placeholder' => esc_attr__('Enter your URL', 'ndxstudio-elementor-addon'),
						'condition'   => $this->option_template_condition
					) );
				}
				if(in_array('button', $this->option_template_keys)) {
					$repeater->add_control( 'item_button_text_template', array(
						'label'     => esc_html__( 'Button Text', 'ndxstudio-elementor-addon' ),
						'type'      => \Elementor\Controls_Manager::TEXT,
						'default'   => '',
						'condition' => $this->option_template_condition
					) );
				}
				
				$repeater->add_control('item_template', array(
					'label'     => esc_html__( 'Select Template', 'ndxstudio-elementor-addon' ),
					'type'      => \Elementor\Controls_Manager::SELECT,
					'options'   => $elementor_object->get_elementor_page_list(),
					'condition' => $this->option_template_condition
				) );
			}

			$elementor_object->add_control( 'item_contents', array(
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'label'       => $this->module_details['title'],
				'description' => $this->module_details['description'],
				'fields'      => $repeater->get_controls(),
				'default' => $this->option_defaults,
				'title_field' => '{{{item_title}}}'
			) );

		$elementor_object->end_controls_section();

	}

    public function render_html($widget_object, $settings) {

        $output = '';

        if(is_array($settings['item_contents']) && !empty($settings['item_contents'])) {
            foreach( $settings['item_contents'] as $key => $item ) {

				if(isset($settings['module_layout_class']) && $settings['module_layout_class'] != '') {
					$output.= '<div class="'.esc_attr($settings['module_layout_class']).'">';
				}

					$output .= '<div class="ndxstudio-content-item elementor-repeater-item-' . esc_attr($item['_id']) . '">';

						if( $item['item_type'] == 'default' ) {

							$link_start = $link_end = '';
							if( !empty( $item['item_link']['url'] ) ){
								$target = ( $item['item_link']['is_external'] == 'on' ) ? ' target="_blank" ' : '';
								$nofollow = ( $item['item_link']['nofollow'] == 'on' ) ? 'rel="nofollow" ' : '';
								$link_start = '<a href="'.esc_url( $item['item_link']['url'] ).'"'. $target . $nofollow.'>';
								$link_end = '</a>';
							}

							$group1_content_positions = $this->content_position_items($settings['group1_content_positions']);
							$group2_content_positions = $this->content_position_items($settings['group2_content_positions']);

							$output .= $this->render_contents($widget_object, $key, $item, $link_start, $link_end, $group1_content_positions, $settings, 'group1');
							$output .= $this->render_contents($widget_object, $key, $item, $link_start, $link_end, $group2_content_positions, $settings, 'group2');

						}

						if( $item['item_type'] == 'template' ) {
							$frontend = Elementor\Frontend::instance();
							$output .= $frontend->get_builder_content( $item['item_template'], true );
						}

					$output .= '</div>';

				if(isset($settings['module_layout_class']) && $settings['module_layout_class'] != '') {
					$output .= '</div>';
				}

            }
        }

        return $output;

    }

    public function content_position_items($content_position_items) {
		$content_positions = array();
		if(is_array($content_position_items) && !empty($content_position_items)){
			foreach($content_position_items as $content_position_item) {
				array_push($content_positions, $content_position_item['element_value']);
			}
		}
		return $content_positions;
	}

    protected function render_contents($widget_object, $key, $item, $link_start, $link_end, $content_positions, $settings, $group) {

		$output = '';
		if(is_array($content_positions) && !empty($content_positions)) {
			if($group == 'group1'){
				$output .= '<div class="ndxstudio-content-media-group">';
			}
			if($group == 'group2'){
				$output .= '<div class="ndxstudio-content-detail-group">';
			}
			foreach($content_positions as $content_position) {
				if($content_position == 'image_or_icon') {
					$output .= $this->render_image($item, $link_start, $link_end);
					$output .= $this->render_icon($key, $item, $widget_object);
				} else if($content_position == 'additional_image') {
					$output .= $this->render_additional_image($item, $link_start, $link_end);
				} else if($content_position == 'image') {
					$output .= $this->render_image($item, $link_start, $link_end);
				} else if($content_position == 'icon') {
					$output .= $this->render_icon($key, $item, $widget_object);
				} else if($content_position == 'title') {
					$output .= $this->render_title($item['item_title'], $link_start, $link_end, $item);
				}else if($content_position == 'additional_title') {
						$output .= $this->render_additional_title($item['item_additional_title'], $link_start, $link_end);
				}else if($content_position == 'additional_sub_title') {
						$output .= $this->render_additional_subtitle($item['item_additional_sub_title'], $link_start, $link_end);
				}else if($content_position == 'sub_title') {
					$output .= $this->render_sub_title($item['item_sub_title']);
				} else if($content_position=='title_and_sub_title_description') {
					$output.='<div class="ndxstudio-content-group-wrapper">';
						$output .= $this->render_sub_title($item['item_sub_title']);
						$output .= $this->render_title($item['item_title'], $link_start, $link_end, $item);
						$output .= $this->render_description($item['item_description']);
					$output.='</div>';
					
				}
				else if($content_position == 'title_sub_title') {
					$output .= '<div class="ndxstudio-content-title-group '.esc_attr($settings['title_subtitle_position']).'">';
						$output .= $this->render_title($item['item_title'], $link_start, $link_end, $item);
						$output.= '<span></span>';
						$output .= $this->render_sub_title($item['item_sub_title']);
					$output .= '</div>';
				} else if($content_position == 'separator_1') {
					$output .= $this->render_separator('separator-1');
				} else if($content_position == 'separator_2') {
					$output .= $this->render_separator('separator-2');
				} else if($content_position == 'description') {
					$output .= $this->render_description($item['item_description']);
				} else if($content_position == 'button') {
					$output .= $this->render_button($item['item_button_text'], $link_start, $link_end);
				} else if($content_position == 'social_icons') {
					$output .= $this->render_social_icons($item);
				} else if($content_position == 'video_popup') {
						$output .= $this->render_video_popup_button( $item['item_video_url'] , $item['item_video_icon'] );
				} else if($content_position == 'rating') {
					$output .= $this->cc_rating->render_html($item['rating']);
				} else if($content_position == 'elements_group') {
					$output .= $this->render_elements_group($widget_object, $key, $item, $link_start, $link_end, $settings, $group);
				} else if($content_position == 'custom') {
					$output .= apply_filters($this->options_default['custom']['render_filter'], '', $widget_object, $key, $item, $link_start, $link_end, $settings);
				}
			}
			if($group == 'group1' || $group == 'group2'){
				$output .= '</div>';
			}
		}

		return $output;

	}

    protected function render_elements_group($widget_object, $key, $item, $link_start, $link_end, $settings, $group) {

		$output = $class = '';

		if($group == 'group1') {
			$content_positions = $this->content_position_items($settings['group1_element_group_content_positions']);
			$group_class = 'ndxstudio-media-group';
			if(isset($settings['media_image_type']) && !empty($settings['media_image_type'])) {
				$class = 'ndxstudio-media-image-'.$settings['media_image_type'];
			}
		}
		if($group == 'group2') {
			$content_positions = $this->content_position_items($settings['group2_element_group_content_positions']);
			$group_class = 'ndxstudio-content-group';
		}

		if(is_array($content_positions) && !empty($content_positions)) {
			$output .= '<div class="ndxstudio-content-elements-group '.esc_attr($group_class).' '.esc_attr($class).'">';
				if($group == 'group1' && (isset($settings['media_image_type']) && ($settings['media_image_type'] == 'overlay' || $settings['media_image_type'] == 'cover'))) {
					if(in_array('image_or_icon', $content_positions)) {
						$output .= $this->render_image($item, $link_start, $link_end);
						$output .= $this->render_icon($key, $item, $widget_object);
					} else if(in_array('image', $content_positions)) {
						$output .= $this->render_image($item, $link_start, $link_end);
					}
					$output .= '<div class="ndxstudio-media-image-'.esc_attr($settings['media_image_type']).'-container">';
				}
				foreach($content_positions as $content_position) {
					if(!isset($settings['media_image_type']) && $content_position == 'image_or_icon') {
						$output .= $this->render_image($item, $link_start, $link_end);
						$output .= $this->render_icon($key, $item, $widget_object);
					} else if(!isset($settings['media_image_type']) && $content_position == 'image') {
						$output .= $this->render_image($item, $link_start, $link_end);
					} else if($content_position == 'additional_image') {
						$output .= $this->render_additional_image($item, $link_start, $link_end);
					} else if($content_position == 'icon') {
						$output .= $this->render_icon($key, $item, $widget_object);
					} else if($content_position == 'title') {
						$output .= $this->render_title($item['item_title'], $link_start, $link_end, $item);
					}else if($content_position == 'additional_title') {
						$output .= $this->render_additional_title($item['item_additional_title'], $link_start, $link_end);
					}else if($content_position == 'additional_sub_title') {
						$output .= $this->render_additional_subtitle($item['item_additional_sub_title'], $link_start, $link_end);
					} else if($content_position == 'sub_title') {
						$output .= $this->render_sub_title($item['item_sub_title']);
					}else if($content_position == 'title_sub_title') {
						$output .= '<div class="ndxstudio-content-title-group '.esc_attr($settings['title_subtitle_position']).'">';
							$output .= $this->render_title($item['item_title'], $link_start, $link_end, $item);
							$output .= '<span></span>';
							$output .= $this->render_sub_title($item['item_sub_title']);
						$output .= '</div>';
					} else if($content_position=='title_and_sub_title_description') {
						$output.='<div class="ndxstudio-content-group-wrapper">';
							$output .= $this->render_sub_title($item['item_sub_title']);
							$output .= $this->render_title($item['item_title'], $link_start, $link_end, $item);
							$output .= $this->render_description($item['item_description']);
						$output.='</div>';
					}
					else if($content_position == 'separator_1') {
						$output .= $this->render_separator('separator-1');
					} else if($content_position == 'separator_2') {
						$output .= $this->render_separator('separator-2');
					} else if($content_position == 'description') {
						$output .= $this->render_description($item['item_description']);
					} else if($content_position == 'button') {
						$output .= $this->render_button($item['item_button_text'], $link_start, $link_end);
					} else if($content_position == 'social_icons') {
						$output .= $this->render_social_icons($item);
					} else if($content_position == 'video_popup') {
						$output .= $this->render_video_popup_button( $item['item_video_url'] , $item['item_video_icon'] );
					} else if($content_position == 'rating') {
						$output .= $this->cc_rating->render_html($item['rating']);
					} else if($content_position == 'custom') {
						$output .= apply_filters($this->options_default['custom']['render_filter'], '', $widget_object, $key, $item, $link_start, $link_end, $settings);
					}
				}
				if($group == 'group1' && (isset($settings['media_image_type']) && ($settings['media_image_type'] == 'overlay' || $settings['media_image_type'] == 'cover'))) {
					$output .= '</div>';
				}
			$output .= '</div>';
		}

		return $output;

	}

	public function render_title($item_title, $link_start, $link_end, $item) {
		$output = '';
		if( !empty( $item_title ) ) {
			$output .= '<div class="ndxstudio-content-title">';
				$tag = !empty($item['item_title_tag']) ? $item['item_title_tag'] : 'h5';
				$output .= '<' . esc_attr($tag) . ' class="ndxstudio-content-text">';
					$output .= $link_start;
					$output .= esc_html( $item_title );
					$output .= $link_end;
				$output .= '</' . esc_attr($tag) . '>';
			$output .= '</div>';
		}
		return $output;
	}

	public function render_additional_title($item_additional_title, $link_start, $link_end) {
		$output = '';
		if( !empty( $item_additional_title ) ) {
			$output .= '<div class="ndxstudio-content-additional-title">';
				$output .= '<h6>';
					$output .= $link_start;
					$output .= esc_html( $item_additional_title );
					$output .= $link_end;
				$output .= '</h6>';
			$output .= '</div>';
		}
		return $output;
	}

	public function render_additional_subtitle($item_sub_title) {
		$output = '';
		if( !empty( $item_sub_title ) ) {
			$output .= '<div class="ndxstudio-content-additional-subtitle">';
				$output .= esc_html( $item_sub_title );
			$output .= '</div>';
		}
		return $output;
	}
	
	public function render_sub_title($item_sub_title) {
		$output = '';
		if( !empty( $item_sub_title ) ) {
			$output .= '<div class="ndxstudio-content-subtitle">';
				$output .= esc_html( $item_sub_title );
			$output .= '</div>';
		}
		return $output;
	}

	public function render_description($item_description) {
		$output = '';
		if( !empty( $item_description ) ) {
			
			$item_description = wp_kses_post($item_description);

			$output .= '<div class="ndxstudio-content-description">';
				$output .= $item_description;
			$output .= '</div>';
		}
		return $output;
	}

	public function render_separator($separator) {
		$output = '<div class="ndxstudio-content-separator '.esc_attr($separator).'"><span></span></div>';
		return $output;
	}

    public function render_button($item_button_text, $link_start, $link_end) {
		$output = '';
		if( !empty($item_button_text) && !empty($link_start) ) {
			$output .= '<div class="ndxstudio-content-button ndxstudio-button-clone">';
				$output .= $link_start;
				$output .= esc_html( $item_button_text );
				$output .= $link_end;
			$output .= '</div>';
		}
		return $output;
	}

	public function render_social_icons($item) {
		$output = '';
		if($item['facebook_link']['url'] != '' || $item['twitter_link']['url'] != '' || $item['instagram_link']['url'] != '' || $item['linkedin_link']['url'] != '') {
			$output .= '<div class="ndxstudio-social-icons-container">';
				$output .= '<ul class="ndxstudio-social-icons-list">';
					if($item['facebook_link']['url'] != '') {

						$target = ( $item['facebook_link']['is_external'] == 'on' ) ? ' target="_blank" ' : '';
						$nofollow = ( $item['facebook_link']['nofollow'] == 'on' ) ? 'rel="nofollow" ' : '';
						$link_start = '<a href="'.esc_url( $item['facebook_link']['url'] ).'"'. $target . $nofollow.'>';
						$link_end = '</a>';

						$output .= '<li>';
							$output .= $link_start;
								$output .= '<i class="ndxstudioicon-facebook"></i>';
							$output .= $link_end;
						$output .= '</li>';

					}
					if($item['twitter_link']['url'] != '') {

						$target = ( $item['twitter_link']['is_external'] == 'on' ) ? ' target="_blank" ' : '';
						$nofollow = ( $item['twitter_link']['nofollow'] == 'on' ) ? 'rel="nofollow" ' : '';
						$link_start = '<a href="'.esc_url( $item['twitter_link']['url'] ).'"'. $target . $nofollow.'>';
						$link_end = '</a>';

						$output .= '<li>';
							$output .= $link_start;
								$output .= '<i class="ndxstudio-icon-ext-x-icon"></i>';
							$output .= $link_end;
						$output .= '</li>';

					}
					if($item['instagram_link']['url'] != '') {

						$target = ( $item['instagram_link']['is_external'] == 'on' ) ? ' target="_blank" ' : '';
						$nofollow = ( $item['instagram_link']['nofollow'] == 'on' ) ? 'rel="nofollow" ' : '';
						$link_start = '<a href="'.esc_url( $item['instagram_link']['url'] ).'"'. $target . $nofollow.'>';
						$link_end = '</a>';

						$output .= '<li>';
							$output .= $link_start;
								$output .= '<i class="ndxstudioicon-instagram"></i>';
							$output .= $link_end;
						$output .= '</li>';

					}
					if($item['linkedin_link']['url'] != '') {

						$target = ( $item['linkedin_link']['is_external'] == 'on' ) ? ' target="_blank" ' : '';
						$nofollow = ( $item['linkedin_link']['nofollow'] == 'on' ) ? 'rel="nofollow" ' : '';
						$link_start = '<a href="'.esc_url( $item['linkedin_link']['url'] ).'"'. $target . $nofollow.'>';
						$link_end = '</a>';

						$output .= '<li>';
							$output .= $link_start;
								$output .= '<i class="ndxstudioicon-linkedin"></i>';
							$output .= $link_end;
						$output .= '</li>';
						
					}
				$output .= '</ul>';
			$output .= '</div>';
		}
		return $output;
	}

	public function render_video_popup_button($item_video_url, $item_video_icon) {
		$output = '';

		if (!empty($item_video_url['url'])) {
			$video_url = esc_url($item_video_url['url']);
			$video_type = 'iframe';
			$popup_class = 'ndxstudio-video-popup-link';

			// Detect video type
			if (strpos($video_url, 'youtube.com') !== false || strpos($video_url, 'youtu.be') !== false) {
				$video_type = 'youtube';
				// Extract YouTube ID
				preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/', $video_url, $matches);
				if (!empty($matches[1])) {
					// Add mute parameter for Chrome autoplay
					$video_url = 'https://www.youtube.com/watch?v=' . $matches[1];
				}
			} elseif (strpos($video_url, 'vimeo.com') !== false) {
				$video_type = 'vimeo';
				// Extract Vimeo ID
				preg_match('/vimeo\.com\/(\d+)/', $video_url, $matches);
				if (!empty($matches[1])) {
					$video_url = 'https://vimeo.com/' . $matches[1];
				}
			} else {
				$ext = pathinfo(parse_url($video_url, PHP_URL_PATH), PATHINFO_EXTENSION);
				$video_exts = ['mp4', 'webm', 'ogg'];
				if (in_array(strtolower($ext), $video_exts)) {
					$video_type = 'html5';
					$popup_class = 'ndxstudio-html5-video-popup';
				}
			}

			$output .= '<div class="ndxstudio-content-video-popup">';
			$output .= '<a href="' . esc_url($item_video_url['url']) . '" 
						class="' . $popup_class . '" 
						data-video-type="' . esc_attr($video_type) . '"
						data-video-url="' . esc_url($video_url) . '"
						onclick="ndxstudioHandleVideoClick(event, \'' . esc_attr($video_type) . '\')">';

			if (!empty($item_video_icon['value'])) {
				ob_start();
				\Elementor\Icons_Manager::render_icon($item_video_icon, ['aria-hidden' => 'true']);
				$output .= ob_get_clean();
			} else {
				$output .= '<i class="fas fa-play"></i>';
			}

			$output .= '</a>';
			$output .= '</div>';
		}

		return $output;
	}
	public function render_image($item, $link_start, $link_end) {
		$output = '';
		if ( ! empty( $item['media_image']['url'] ) ) :
			$class = '';
			$output .= '<div class="ndxstudio-content-image-wrapper '.esc_attr($class).'">';
				$output .= '<div class="ndxstudio-content-image">';

					$media_image_setting = array ();
					$media_image_setting['image'] = $item['media_image'];
					$media_image_setting['image_size'] = 'full';
					$media_image_setting['image_custom_dimension'] = isset($item['media_image_custom_dimension']) ? $item['media_image_custom_dimension'] : array ();

					$output .=  ($link_start != '') ? $link_start : '<span>';
						$output .= \Elementor\Group_Control_Image_Size::get_attachment_image_html( $media_image_setting );
					$output .=  ($link_end != '') ? $link_end : '</span>';

				$output .= '</div>';
			$output .= '</div>';

		endif;
		return $output;
	}
	public function render_additional_image($item, $link_start, $link_end){
		$output = '';
		if (! empty($item['media_additional_image']['url'])) :
			$class = '';
			$output .= '<div class="ndxstudio-content-image-wrapper ' . esc_attr($class) . '">';
			$output .= '<div class="ndxstudio-content-image">';

			$media_image_setting = array();
			$media_image_setting['image'] = $item['media_additional_image'];
			$media_image_setting['image_size'] = 'full';
			$media_image_setting['image_custom_dimension'] = isset($item['media_additional_image_custom_dimension']) ? $item['media_additional_image_custom_dimension'] : array();

			$output .=  ($link_start != '') ? $link_start : '<span>';
			$output .= \Elementor\Group_Control_Image_Size::get_attachment_image_html($media_image_setting);
			$output .=  ($link_end != '') ? $link_end : '</span>';

			$output .= '</div>';
			$output .= '</div>';

		endif;
		return $output;
	}
	public function render_icon($key, $item, $widget_object) {
		$output = '';
		if ( ! empty( $item['media_icon']['value'] ) ) :

			$output .= '<div class="ndxstudio-content-icon-wrapper">';
				$output .= '<div class="ndxstudio-content-icon"><span>';
					ob_start();
					\Elementor\Icons_Manager::render_icon( $item['media_icon'], [ 'aria-hidden' => 'true' ] );
					$output .= ob_get_clean();
				$output .= '</span></div>';
			$output .= '</div>';

		endif;
		return $output;
	}

	public function render_template_icon($key, $item, $widget_object) {
		$output = '';
		if ( ! empty( $item['media_icon_template']['value'] ) ) :

			$output .= '<div class="ndxstudio-content-icon-wrapper">';
				$output .= '<div class="ndxstudio-content-icon"><span>';
					$output .= ($item['media_icon_template']['library'] === 'svg') ? '<i>' : '';
						ob_start();
						\Elementor\Icons_Manager::render_icon( $item['media_icon_template'], [ 'aria-hidden' => 'true' ] );
						$output .= ob_get_clean();
						$output .= ($item['media_icon_template']['library'] === 'svg') ? '</i>' : '';
				$output .= '</span></div>';
			$output .= '</div>';

		endif;
		return $output;
	}

} 

if ( class_exists( 'Ndxstudio_Common_Controls_Repeater_Contents' ) && ! class_exists( 'Ndxstudio_Common_Controls_Repeater_Contents_Tabs' ) ) {

    class Ndxstudio_Common_Controls_Repeater_Contents_Tabs extends Ndxstudio_Common_Controls_Repeater_Contents {

        protected $options_group = [];
        protected $options = [];
        protected $option_defaults = [];
        protected $module_details = [];
        protected $option_default_keys = [];
        protected $option_template_keys = [];
        protected $option_default_condition = [];
        protected $option_template_condition = [];

        public function __construct( $options_group, $options, $option_defaults, $module_details ) {
            $this->options_group  = $options_group;
            $this->options        = $options;
            $this->module_details = $module_details;
            $this->option_default_keys  = ! empty( $options['default'] ) ? array_keys( $options['default'] ) : [];
            $this->option_template_keys = ! empty( $options['template'] ) ? array_keys( $options['template'] ) : [];
            $this->option_default_condition  = [ 'item_type' => [ 'default', 'posttype' ] ];
            $this->option_template_condition = [ 'item_type' => 'template' ];
            $this->option_defaults = ! empty( $option_defaults ) ? $option_defaults : [
                [
                    'item_type' => 'default',
                    'item_title' => 'Tab 1',
                ]
            ];

            parent::__construct(
                $this->options_group,
                $this->options,
                $this->option_defaults,
                $this->module_details
            );
        }

        // -------------------------------
        // ELEMENTOR CONTROLS
        // -------------------------------
        public function get_controls( $elementor_object ) {
            parent::get_controls( $elementor_object );

            $control = $elementor_object->get_controls( 'item_contents' );
            if ( empty( $control ) || empty( $control['fields'] ) || ! is_array($control['fields']) ) return;

            $fields = $control['fields'];

            // Add Post Type field
            $fields[] = [
                'name'    => 'post_type',
                'label'   => esc_html__('Post Type','ndxstudio-elementor-addon'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'ndxstudio_services' => 'Services',
                    'ndxstudio_careers'  => 'Careers',
                    'ndxstudio_listings' => 'Listings',
                ],
                'default'     => 'ndxstudio_services',
                'render_type' => 'template', // refresh category when post type changes
                'condition'   => [ 'item_type' => 'posttype' ],
            ];

            // Add Category field (dynamic based on post type)
            $fields[] = [
                'name'      => 'category_id',
                'label'     => esc_html__('Select Category','ndxstudio-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::SELECT2,
                'options'   => $this->get_categories_by_post_type(),
                'condition' => [ 'item_type' => 'posttype' ],
            ];

            // Excerpt length
            $fields[] = [
                'name'      => 'excerpt_length',
                'label'     => esc_html__('Excerpt Length','ndxstudio-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::NUMBER,
                'default'   => 15,
                'condition' => [ 'item_type' => 'posttype' ],
            ];

            // Left/Right side elements
            $fields[] = [
                'name'     => 'right_elements',
                'label'    => esc_html__('Right Side Elements','ndxstudio-elementor-addon'),
                'type'     => \Elementor\Controls_Manager::SELECT2,
                'multiple' => true,
                'options'  => [
                    'image'    => 'Image',
                    'title'    => 'Title',
                    'content'  => 'Content',
                    'features' => 'Features',
                    'button'   => 'Button',
                ],
                'default' => ['title', 'content', 'features', 'button'],
                'condition' => [ 'item_type' => 'posttype' ],
            ];

            $fields[] = [
                'name'     => 'left_elements',
                'label'    => esc_html__('Left Side Elements','ndxstudio-elementor-addon'),
                'type'     => \Elementor\Controls_Manager::SELECT2,
                'multiple' => true,
                'options'  => [
                    'image'    => 'Image',
                    'title'    => 'Title',
                    'content'  => 'Content',
                    'features' => 'Features',
                    'button'   => 'Button',
                ],
                'default' => ['image'],
                'condition' => [ 'item_type' => 'posttype' ],
            ];

            // Button text
            $fields[] = [
                'name'      => 'button_text',
                'label'     => esc_html__('Button Text','ndxstudio-elementor-addon'),
                'type'      => \Elementor\Controls_Manager::TEXT,
                'default'   => 'Read More',
                'condition' => [ 'item_type' => 'posttype' ],
            ];

            $elementor_object->update_control('item_contents', [
                'fields' => $fields,
            ]);
        }

        // -------------------------------
        // DYNAMIC CATEGORY OPTIONS
        // -------------------------------
        public function get_categories_by_post_type() {
            $options = [];
            $post_type = isset($_POST['data']['post_type']) ? sanitize_text_field($_POST['data']['post_type']) : 'ndxstudio_services';
            switch ( $post_type ) {
                case 'ndxstudio_services':
                    $taxonomy = 'ndxstudio_service_category';
                    break;
                case 'ndxstudio_careers':
                    $taxonomy = 'ndxstudio_career_category';
                    break;
                case 'ndxstudio_listings':
                    $taxonomy = 'ndxstudio_listings_category';
                    break;
                default:
                    $taxonomy = 'category';
            }
            $terms = get_terms([
                'taxonomy'   => $taxonomy,
                'hide_empty' => false,
            ]);
            if ( ! empty($terms) && ! is_wp_error($terms) ) {
                foreach ( $terms as $term ) {
                    $options[$term->term_id] = $term->name;
                }
            }
            return $options;
        }
        public function get_posts_by_category( $post_type, $category_id, $excerpt_length = 15 ) {

            if ( empty($category_id) ) return [];

            switch ( $post_type ) {
                case 'ndxstudio_services':
                    $taxonomy = 'ndxstudio_service_category';
                    break;
                case 'ndxstudio_careers':
                    $taxonomy = 'ndxstudio_career_category';
                    break;
                case 'ndxstudio_listings':
                    $taxonomy = 'ndxstudio_listings_category';
                    break;
                default:
                    $taxonomy = 'category';
            }

            $query = new \WP_Query([
                'post_type'      => $post_type,
                'posts_per_page' => -1,
                'tax_query'      => [
                    [
                        'taxonomy' => $taxonomy,
                        'field'    => 'term_id',
                        'terms'    => $category_id,
                    ]
                ],
            ]);

            $data = [];
            if ( $query->have_posts() ) {
                while ( $query->have_posts() ) {
                    $query->the_post();
                    $data[] = [
                        'title'   => get_the_title(),
                        'excerpt' => wp_trim_words( get_the_content(), $excerpt_length ),
                        'link'    => get_permalink(),
                        'image'   => get_the_post_thumbnail_url( get_the_ID(), 'full' ),
                    ];
                }
                wp_reset_postdata();
            }

            return $data;
        }

        public function get_post_data( $post_id, $excerpt_length = 15 ) {
            if ( empty($post_id) ) return false;
            $post = get_post( $post_id );
            if ( ! $post ) return false;
            return [
                'title'   => get_the_title( $post_id ),
                'excerpt' => wp_trim_words( $post->post_content, $excerpt_length ),
                'link'    => get_permalink( $post_id ),
                'image'   => get_the_post_thumbnail_url( $post_id, 'full' ),
            ];
        }
    }
}