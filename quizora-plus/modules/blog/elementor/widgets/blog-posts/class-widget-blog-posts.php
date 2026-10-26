<?php
use QuizoraElementor\Widgets\QuizoraElementorWidgetBase;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Utils;

class Elementor_Blog_Posts extends QuizoraElementorWidgetBase {

    public function get_name() {
        return 'ndxstudio-blog-posts';
    }

    public function get_title() {
        return esc_html__('Blog Posts', 'quizora-plus');
    }

    public function get_icon() {
		return 'eicon-posts-grid ndxstudio-icon';
	}

	public function get_style_depends() {
		return array( 'swiper', 'ndxstudio-blogcarousel' );
	}

	public function get_script_depends() {
		return array( 'blog-jquery-swiper', 'ndxstudio-blogcarousel' );
	}

    protected function register_controls() {

        $this->start_controls_section( 'ndxstudio_section_general', array(
            'label' => esc_html__( 'General', 'quizora-plus'),
        ) );

            $this->add_control( 'query_posts_by', array(
                'type'    => Controls_Manager::SELECT,
                'label'   => esc_html__('Query posts by', 'quizora-plus'),
                'default' => 'category',
                'options' => array(
                    'category'  => esc_html__('From Category (for Posts only)', 'quizora-plus'),
                    'ids'       => esc_html__('By Specific IDs', 'quizora-plus'),
                )
            ) );

            $this->add_control( '_post_categories', array(
                'label'       => esc_html__( 'Categories', 'quizora-plus' ),
                'type'        => Controls_Manager:: SELECT2,
                'label_block' => true,
                'multiple'    => true,
                'options'     => $this->quizora_post_categories(),
                'condition'   => array( 'query_posts_by' => 'category' )
            ) );

            $this->add_control( '_post_ids', array(
                'label'       => esc_html__( 'Select Specific Posts', 'quizora-plus' ),
                'type'        => Controls_Manager::SELECT2,
                'label_block' => true,
                'multiple'    => true,
                'options'     => $this->quizora_post_ids(),
                'condition' => array( 'query_posts_by' => 'ids' )
            ) );

            $this->add_control( 'count', array(
                'type'        => Controls_Manager::NUMBER,
                'label'       => esc_html__('Post Counts', 'quizora-plus'),
                'default'     => '5',
                'placeholder' => esc_html__( 'Enter post count', 'quizora-plus' ),
            ) );

            $this->add_control( 'blog_post_layout', array(
                'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__('Post Layout', 'quizora-plus'),
                'default' => 'entry-grid',
                'options' => array(
                    'entry-grid'  => esc_html__('Grid', 'quizora-plus'),
                    'entry-list'  => esc_html__('List', 'quizora-plus'),
                    'entry-cover' => esc_html__('Cover', 'quizora-plus')
                )
            ) );

            $this->add_control( 'blog_post_columns', array(
                'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__('Columns', 'quizora-plus'),
                'default' => 'one-third-column',
                'options' => array(
                    'one-column'        => esc_html__('I Column', 'quizora-plus'),
                    'one-half-column'   => esc_html__('II Columns', 'quizora-plus'),
                    'one-third-column'  => esc_html__('III Columns', 'quizora-plus'),
                    'one-fourth-column' => esc_html__('IV Columns', 'quizora-plus'),
                ),
                'condition' => array( 'blog_post_layout' => array( 'entry-grid', 'entry-cover', 'entry-list' ) )
            ) );

            $this->add_control( 'blog_list_thumb', array(
                'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__('List Type', 'quizora-plus'),
                'default' => 'entry-left-thumb',
                'options' => array(
                    'entry-left-thumb'  => esc_html__('Left Thumb', 'quizora-plus'),
                    'entry-right-thumb' => esc_html__('Right Thumb', 'quizora-plus'),
                ),
                'condition' => array( 'blog_post_layout' => 'entry-list' )
            ) );

            $this->add_control( 'blog_alignment', array(
                'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__('Elements Alignment', 'quizora-plus'),
                'default' => 'alignnone',
                'options' => array(
                    'alignnone'   => esc_html__('None', 'quizora-plus'),
                    'alignleft'   => esc_html__('Align Left', 'quizora-plus'),
                    'aligncenter' => esc_html__('Align Center', 'quizora-plus'),
                    'alignright'  => esc_html__('Align Right', 'quizora-plus'),
                ),
                'condition' => array( 'blog_post_layout' => array( 'entry-grid', 'entry-cover' ) )
            ) );

            $this->add_control( 'enable_equal_height', array(
                'type'         => Controls_Manager::SWITCHER,
                'label'        => esc_html__('Enable Equal Height?', 'quizora-plus'),
                'label_on'     => esc_html__( 'Yes', 'quizora-plus' ),
                'label_off'    => esc_html__( 'No', 'quizora-plus' ),
                'return_value' => 'yes',
                'default'      => '',
                'condition'    => array( 'blog_post_layout' => array( 'entry-grid', 'entry-cover' ) )
            ) );

            $this->add_control( 'enable_no_space', array(
                'type'         => Controls_Manager::SWITCHER,
                'label'        => esc_html__('Enable No Space?', 'quizora-plus'),
                'label_on'     => esc_html__( 'Yes', 'quizora-plus' ),
                'label_off'    => esc_html__( 'No', 'quizora-plus' ),
                'return_value' => 'yes',
                'default'      => '',
                'condition'    => array( 'blog_post_layout' => array( 'entry-grid', 'entry-cover' ) )
            ) );

            $this->add_control( 'enable_gallery_slider', array(
                'type'         => Controls_Manager::SWITCHER,
                'label'        => esc_html__('Display Gallery Slider?', 'quizora-plus'),
                'label_on'     => esc_html__( 'Yes', 'quizora-plus' ),
                'label_off'    => esc_html__( 'No', 'quizora-plus' ),
                'return_value' => 'yes',
                'default'      => '',
                'condition'    => array( 'blog_post_layout' => array( 'entry-grid', 'entry-list', 'entry-cover' ) ),
            ) );

            $content = new Repeater();
            $content->add_control( 'element_value', array(
                'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__('Element', 'quizora-plus'),
                'default' => 'feature_image',
                'options' => array(
                    'feature_image' => esc_html__('Feature Image', 'quizora-plus'),
                    'title'         => esc_html__('Title', 'quizora-plus'),
                    'content'       => esc_html__('Content', 'quizora-plus'),
                    'read_more'     => esc_html__('Read More', 'quizora-plus'),
                    'meta_group'    => esc_html__('Meta Group', 'quizora-plus'),
                    'author'        => esc_html__('Author', 'quizora-plus'),
                    'date'          => esc_html__('Date', 'quizora-plus'),
                    'comment'       => esc_html__('Comments', 'quizora-plus'),
                    'category'      => esc_html__('Categories', 'quizora-plus'),
                    'tag'           => esc_html__('Tags', 'quizora-plus'),
                    'social'        => esc_html__('Social Share', 'quizora-plus'),
                    'likes_views'   => esc_html__('Likes & Views', 'quizora-plus'),
                ),
            ) );
            $this->add_control('blog_media_position', array(
                'type'        => Controls_Manager::REPEATER,
                'label'       => esc_html__('Media Elements Positioning', 'quizora-plus'),
                'fields'      => array_values($content->get_controls()),
                'default'     => array(
                    array('element_value' => 'feature_image'),
                ),
                'title_field' => '{{{ element_value.replace( \'_\', \' \' ).replace( /\b\w/g, function( letter ){ return letter.toUpperCase() } ) }}}'
            ));

            $content = new Repeater();
            $content->add_control( 'element_value', array(
                'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__('Element', 'quizora-plus'),
                'default' => 'none',
                'options' => array(
                    'none'         => esc_html__('None', 'quizora-plus'),
                    'title'         => esc_html__('Title', 'quizora-plus'),
                    'content'       => esc_html__('Content', 'quizora-plus'),
                    'read_more'     => esc_html__('Read More', 'quizora-plus'),
                    'meta_group'    => esc_html__('Meta Group', 'quizora-plus'),
                    'author'        => esc_html__('Author', 'quizora-plus'),
                    'date'          => esc_html__('Date', 'quizora-plus'),
                    'comment'       => esc_html__('Comments', 'quizora-plus'),
                    'category'      => esc_html__('Categories', 'quizora-plus'),
                    'tag'           => esc_html__('Tags', 'quizora-plus'),
                    'social'        => esc_html__('Social Share', 'quizora-plus'),
                    'likes_views'   => esc_html__('Likes & Views', 'quizora-plus'),
                ),
            ) );   
            $this->add_control( 'blog_elements_position', array(
                'type'        => Controls_Manager::REPEATER,
                'label'       => esc_html__('Elements & Positioning', 'quizora-plus'),
                'fields'      => array_values( $content->get_controls() ),
                'default'     => array(
                    array( 'element_value' => 'none' ),
                ),
                'title_field' => '{{{ element_value.replace( \'_\', \' \' ).replace( /\b\w/g, function( letter ){ return letter.toUpperCase() } ) }}}'
            ) );

            $content = new Repeater();
            $content->add_control( 'element_value', array(
                'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__('Element', 'quizora-plus'),
                'default' => 'author',
                'options' => array(
                    'none'         => esc_html__('None', 'quizora-plus'),
                    'author'       => esc_html__('Author', 'quizora-plus'),
                    'date'         => esc_html__('Date', 'quizora-plus'),
                    'comment'      => esc_html__('Comments', 'quizora-plus'),
                    'category'     => esc_html__('Categories', 'quizora-plus'),
                    'tag'          => esc_html__('Tags', 'quizora-plus'),
                    'social'       => esc_html__('Social Share', 'quizora-plus'),
                    'likes_views'  => esc_html__('Likes & Views', 'quizora-plus'),
                ),
            ) );

            $this->add_control( 'blog_meta_position', array(
                'type'        => Controls_Manager::REPEATER,
                'label'       => esc_html__('Meta Group Positioning', 'quizora-plus'),
                'fields'      => array_values( $content->get_controls() ),
                'default'     => array(
                    array( 'element_value' => 'author' ),
                ),
                'title_field' => '{{{ element_value.replace( \'_\', \' \' ).replace( /\b\w/g, function( letter ){ return letter.toUpperCase() } ) }}}'
            ) );

            $this->add_control( 'enable_video_audio', array(
                'type'         => Controls_Manager::SWITCHER,
                'label'        => esc_html__('Display Video & Audio for Posts?', 'quizora-plus'),
                'label_on'     => esc_html__( 'Yes', 'quizora-plus' ),
                'label_off'    => esc_html__( 'No', 'quizora-plus' ),
                'return_value' => 'yes',
                'default'      => '',
                'condition'    => array( 'blog_post_layout' => array( 'entry-grid', 'entry-list','entry-cover' ) ),
                'description'  => esc_html__( 'YES! to display video & audio, instead of feature image for posts', 'quizora-plus' ),
            ) );

            $this->add_control( 'enable_excerpt_text', array(
                'type'         => Controls_Manager::SWITCHER,
                'label'        => esc_html__('Enable Excerpt Text?', 'quizora-plus'),
                'label_on'     => esc_html__( 'Yes', 'quizora-plus' ),
                'label_off'    => esc_html__( 'No', 'quizora-plus' ),
                'return_value' => 'yes',
                'default'      => '',
            ) );

            $this->add_control( 'blog_excerpt_length', array(
                'type'      => Controls_Manager::NUMBER,
                'label'     => esc_html__('Excerpt Length', 'quizora-plus'),
                'default'   => '25',
                'condition' => array( 'enable_excerpt_text' => 'yes' )
            ) );

            $this->add_control( 'blog_readmore_text', array(
                'type'        => Controls_Manager::TEXT,
                'label'       => esc_html__('Read More Text', 'quizora-plus'),
                'default'     => esc_html__('Explore the Article', 'quizora-plus'),
            ) );

            $this->add_control( 'blog_image_hover_style', array(
                'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__('Image Hover Style', 'quizora-plus'),
                'default' => 'ndxstudio-default',
                'options' => array(
                    'ndxstudio-default'     => esc_html__('Default', 'quizora-plus'),
                    'ndxstudio-fadeinleft'  => esc_html__('Fade InLeft', 'quizora-plus'),
                    'ndxstudio-fadeinright' => esc_html__('Fade InRight', 'quizora-plus'),
                    'ndxstudio-rotate'      => esc_html__('Rotate', 'quizora-plus'),
                    'ndxstudio-rotate-alt'  => esc_html__('Rotate Alt', 'quizora-plus'),
                    'ndxstudio-scalein'     => esc_html__('Scale In', 'quizora-plus'),
                    'ndxstudio-scaleout'    => esc_html__('Scale Out', 'quizora-plus')
                ),
                'description' => esc_html__('Note: Fade, Rotate & Scale Styles will not work for Gallery Sliders.', 'quizora-plus'),
            ) );

            $this->add_control( 'blog_image_overlay_style', array(
                'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__('Image Overlay Style', 'quizora-plus'),
                'default' => 'ndxstudio-default',
                'options' => array(
                    'ndxstudio-default'         => esc_html__('None', 'quizora-plus'),
                    'ndxstudio-fixed'           => esc_html__('Fixed', 'quizora-plus'),
                    'ndxstudio-middle'          => esc_html__('Middle', 'quizora-plus'),
                    'ndxstudio-bt-gradient'     => esc_html__('Gradient - Bottom to Top', 'quizora-plus'),
                    'ndxstudio-flash'           => esc_html__('Flash', 'quizora-plus')
                ),
                'condition' => array( 'blog_post_layout' => array( 'entry-grid', 'entry-list','entry-cover' ) )
            ) );

            $this->add_control( 'blog_pagination', array(
                'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__('Pagination Style', 'quizora-plus'),
                'default' => 'older_newer',
                'options' => array(
                    ''                => esc_html__('None', 'quizora-plus'),
                    'older_newer'     => esc_html__('Older & Newer', 'quizora-plus'),
                    'numbered'        => esc_html__('Numbered', 'quizora-plus'),
                    'load_more'       => esc_html__('Load More', 'quizora-plus'),
                    'infinite_scroll' => esc_html__('Infinite Scroll', 'quizora-plus'),
                    'carousel'        => esc_html__('Carousel', 'quizora-plus'),
                ),
            ) );

            $this->add_control( 'el_class', array(
                'type'        => Controls_Manager::TEXT,
                'label'       => esc_html__('Extra class name', 'quizora-plus'),
                'description' => esc_html__('Style particular element differently - add a class name and refer to it in custom CSS', 'quizora-plus')
            ) );

        $this->end_controls_section();

		$this->start_controls_section( 'blog_carousel_section', array(
			'label'     => esc_html__( 'Carousel Settings', 'quizora-plus' ),
			'condition' => array( 'blog_pagination' => 'carousel' ),
		) );
			$this->add_control( 'carousel_effect', array(
				'label'       => esc_html__( 'Effect', 'quizora-plus' ),
				'type'        => Controls_Manager::SELECT,
				'description' => esc_html__( 'Choose effect for your carousel. Slides Per View has to be 1 for Fade effect.', 'quizora-plus' ),
				'default'     => '',
				'options'     => array(
					''     => esc_html__( 'Default', 'quizora-plus' ),
					'fade' => esc_html__( 'Fade', 'quizora-plus' ),
	            ),
	        ) );

			$this->add_responsive_control( 'carousel_slidesperview', array(
				'label'       => esc_html__( 'Slides Per View', 'quizora-plus' ),
				'type'        => Controls_Manager::SELECT,
				'description' => esc_html__( 'Number slides of to show in view port.', 'quizora-plus' ),
				'options'     => array( 1 => 1, 2 => 2, 3 => 3, 4 => 4 ),
                'desktop_default'      => 4,
				'laptop_default'       => 4,
				'tablet_default'       => 2,
				'tablet_extra_default' => 2,
				'mobile_default'       => 1,
				'mobile_extra_default' => 1,
				'frontend_available'   => true,
				'default'     => 1,
	        ) );

			$this->add_control( 'carousel_loopmode', array(
				'label'        => esc_html__( 'Enable Loop Mode', 'quizora-plus' ),
				'type'         => Controls_Manager::SWITCHER,
				'description'  => esc_html__('If you wish, you can enable continuous loop mode for your carousel.', 'quizora-plus'),
				'label_on'     => esc_html__( 'yes', 'quizora-plus' ),
				'label_off'    => esc_html__( 'no', 'quizora-plus' ),
				'default'      => '',
				'return_value' => 'true',
			) );

			$this->add_control( 'carousel_mousewheelcontrol', array(
				'label'        => esc_html__( 'Enable Mousewheel Control', 'quizora-plus' ),
				'type'         => Controls_Manager::SWITCHER,
				'description'  => esc_html__('If you wish, you can enable mouse wheel control for your carousel.', 'quizora-plus'),
				'label_on'     => esc_html__( 'yes', 'quizora-plus' ),
				'label_off'    => esc_html__( 'no', 'quizora-plus' ),
				'default'      => '',
				'return_value' => 'true',
			) );

			$this->add_control( 'carousel_bulletpagination', array(
				'label'        => esc_html__( 'Enable Bullet Pagination', 'quizora-plus' ),
				'type'         => Controls_Manager::SWITCHER,
				'description'  => esc_html__('To enable bullet pagination.', 'quizora-plus'),
				'label_on'     => esc_html__( 'yes', 'quizora-plus' ),
				'label_off'    => esc_html__( 'no', 'quizora-plus' ),
				'default'      => '',
				'return_value' => 'true',
			) );

			$this->add_control( 'carousel_arrowpagination', array(
				'label'        => esc_html__( 'Enable Arrow Pagination', 'quizora-plus' ),
				'type'         => Controls_Manager::SWITCHER,
				'description'  => esc_html__('To enable arrow pagination.', 'quizora-plus'),
				'label_on'     => esc_html__( 'yes', 'quizora-plus' ),
				'label_off'    => esc_html__( 'no', 'quizora-plus' ),
				'default'      => '',
				'return_value' => 'true',
			) );

			$this->add_control( 'carousel_arrowpagination_type', array(
				'label'       => esc_html__( 'Arrow Type', 'quizora-plus' ),
				'type'        => Controls_Manager::SELECT,
				'description' => esc_html__( 'Choose arrow pagination type for your carousel.', 'quizora-plus' ),
				'options'     => array(
					''      => esc_html__('Default', 'quizora-plus'),
					'type2' => esc_html__('Type 2', 'quizora-plus'),
				),
				'condition'   => array( 'carousel_arrowpagination' => 'true' ),
				'default'     => '',
	        ) );

			$this->add_control( 'carousel_scrollbar', array(
				'label'        => esc_html__( 'Enable Scrollbar', 'quizora-plus' ),
				'type'         => Controls_Manager::SWITCHER,
				'description'  => esc_html__('To enable scrollbar for your carousel.', 'quizora-plus'),
				'label_on'     => esc_html__( 'yes', 'quizora-plus' ),
				'label_off'    => esc_html__( 'no', 'quizora-plus' ),
				'default'      => '',
				'return_value' => 'true',
			) );
            $this->add_responsive_control('carousel_spacebetween', array(
                'label'       => esc_html__('Space Between Slides', 'quizora-plus'),
                'type'        => Controls_Manager::NUMBER,
                'description' => esc_html__('Set the space (in pixels) between slides for each device.', 'quizora-plus'),
                'desktop_default'      => 30,
                'laptop_default'       => 30,
                'tablet_default'       => 20,
                'tablet_extra_default' => 20,
                'mobile_default'       => 10,
                'mobile_extra_default' => 10,
                'frontend_available'   => true,
                'default'     => 30,
            ));

		$this->end_controls_section();
    }

    protected function render()
    {

        $settings = $this->get_settings_for_display();

        extract($settings);

        $out = '';
        $settings['module_id'] = $this->get_id();

        $media_carousel_attributes_string = $container_class = $wrapper_class = $item_class = '';

        if ($blog_pagination == 'carousel') {

            $media_carousel_attributes = array();


            $settings['columns'] = $settings['carousel_slidesperview'];

            $slides_to_show = $settings['carousel_slidesperview'];
            $slides_to_scroll = 1;
            $space_between = $settings['carousel_spacebetween'];

            extract($settings);
            // Responsive control carousel
            $carousel_settings = array(
                'carousel_slidesperview' => $slides_to_show,
                'carousel_spacebetween'  => $space_between
            );

            $active_breakpoints = \Elementor\Plugin::$instance->breakpoints->get_active_breakpoints();
            $breakpoint_keys = array_keys($active_breakpoints);

            $swiper_breakpoints = array();
            $swiper_breakpoints[] = array(
                'breakpoint' => 319
            );
            $swiper_breakpoints_slides = array();

            foreach ($breakpoint_keys as $breakpoint) {
                $breakpoint_show_str = 'carousel_slidesperview_' . $breakpoint;
                $breakpoint_space_str = 'carousel_spacebetween_' . $breakpoint;
                $breakpoint_toshow = $$breakpoint_show_str;
                $breakpoint_space = $$breakpoint_space_str;

                if ($breakpoint_toshow == '') {
                    if ($breakpoint == 'mobile') {
                        $breakpoint_toshow = 1;
                    } else if ($breakpoint == 'mobile_extra') {
                        $breakpoint_toshow = 1;
                    } else if ($breakpoint == 'tablet') {
                        $breakpoint_toshow = 2;
                    } else if ($breakpoint == 'tablet_extra') {
                        $breakpoint_toshow = 2;
                    } else if ($breakpoint == 'laptop') {
                        $breakpoint_toshow = 4;
                    } else if ($breakpoint == 'widescreen') {
                        $breakpoint_toshow = 4;
                    } else {
                        $breakpoint_toshow = 4;
                    }
                }

                if ($breakpoint_space == '') {
                    if ($breakpoint == 'mobile') {
                        $breakpoint_space = $settings['carousel_spacebetween_mobile'];
                    } else if ($breakpoint == 'mobile_extra') {
                        $breakpoint_space = $settings['carousel_spacebetween_mobile_extra'];
                    } else if ($breakpoint == 'tablet') {
                        $breakpoint_space = $settings['carousel_spacebetween_tablet'];
                    } else if ($breakpoint == 'tablet_extra') {
                        $breakpoint_space = $settings['carousel_spacebetween_tablet_extra'];
                    } else if ($breakpoint == 'laptop') {
                        $breakpoint_space = $settings['carousel_spacebetween_laptop'];
                    } else if ($breakpoint == 'widescreen') {
                        $breakpoint_space = $settings['carousel_spacebetween_widescreen'];
                    } else {
                        $breakpoint_space = $settings['carousel_spacebetween'];
                    }
                }

                $breakpoint_toscroll = 1;

                array_push(
                    $swiper_breakpoints,
                    array(
                        'breakpoint' => $active_breakpoints[$breakpoint]->get_value() + 1
                    )
                );
                array_push(
                    $swiper_breakpoints_slides,
                    array(
                        'toshow' => (int)$breakpoint_toshow,
                        'toscroll' => (int)$breakpoint_toscroll,
                        'spacebetween' => (int)$breakpoint_space
                    )
                );
            }

            array_push(
                $swiper_breakpoints_slides,
                array(
                    'toshow' => (int)$slides_to_show,
                    'toscroll' => (int)$slides_to_scroll,
                    'spacebetween' => (int)$space_between
                )
            );

            $responsive_breakpoints = array();

            if (is_array($swiper_breakpoints) && !empty($swiper_breakpoints)) {
                foreach ($swiper_breakpoints as $key => $swiper_breakpoint) {
                    $responsive_breakpoints[] = array_merge($swiper_breakpoint, $swiper_breakpoints_slides[$key]);
                }
            }

            $carousel_settings['responsive'] = $responsive_breakpoints;

            $carousel_settings_value = wp_json_encode($carousel_settings);

            array_push($media_carousel_attributes, 'data-carouseleffect="' . esc_attr($settings['carousel_effect']) . '"');
            array_push($media_carousel_attributes, 'data-carouselslidesperview="' . esc_attr($settings['carousel_slidesperview']) . '"');
            array_push($media_carousel_attributes, 'data-carouselloopmode="' . esc_attr($settings['carousel_loopmode']) . '"');
            array_push($media_carousel_attributes, 'data-carouselmousewheelcontrol="' . esc_attr($settings['carousel_mousewheelcontrol']) . '"');
            array_push($media_carousel_attributes, 'data-carouselbulletpagination="' . esc_attr($settings['carousel_bulletpagination']) . '"');
            array_push($media_carousel_attributes, 'data-carouselarrowpagination="' . esc_attr($settings['carousel_arrowpagination']) . '"');
            array_push($media_carousel_attributes, 'data-carouselscrollbar="' . esc_attr($settings['carousel_scrollbar']) . '"');
            array_push($media_carousel_attributes, 'data-id="' . esc_attr($settings['module_id']) . '"');
            array_push($media_carousel_attributes, 'data-carouselresponsive="' . esc_js($carousel_settings_value) . '"');

            if (!empty($media_carousel_attributes)) {
                $media_carousel_attributes_string = implode(' ', $media_carousel_attributes);
            }

            $container_class = 'swiper';
            $wrapper_class = 'swiper-wrapper';
            $item_class = 'swiper-slide';

            $out .= '<div class="ndxstudio-post-list-carousel-container">';
        }

        $out .= '<div class="ndxstudio-posts-list-wrapper ' . esc_attr($container_class) . ' ' . esc_attr($el_class) . 'ndxstudio-post-list-carousel-' . esc_attr($settings['module_id']) . '" ' . quizora_html_output($media_carousel_attributes_string) . '>';

        if (get_query_var('paged')) {
            $paged = get_query_var('paged');
        } elseif (get_query_var('page')) {
            $paged = get_query_var('page');
        } else {
            $paged = 1;
        }

        $args = array('paged' => $paged, 'posts_per_page' => $count, 'orderby' => 'date', 'ignore_sticky_posts' => true, 'post_status' => 'publish');
        $warning = esc_html__('No Posts Found', 'quizora-plus');

        if (!empty($_post_categories) && $query_posts_by == 'category') {
            $_post_categories = implode(',', $_post_categories);
            $args = array('paged' => $paged, 'posts_per_page' => $count, 'orderby' => 'date', 'cat' => $_post_categories, 'ignore_sticky_posts' => true, 'post_status' => 'publish');
            $warning = esc_html__('No Posts Found in Category ', 'quizora-plus') . $_post_categories;
        } elseif ($query_posts_by == 'ids' && !empty($_post_ids)) {
            $args = array('paged' => $paged, 'posts_per_page' => $count, 'orderby' => 'date', 'post__in' => $_post_ids, 'ignore_sticky_posts' => true, 'post_status' => 'publish');
            $warning = esc_html__('No Posts Found in Criteria ', 'quizora-plus') . $_post_categories;
        }

        if (!empty($_post_not_in)) {
            $args['post__not_in'] = array($_post_not_in);
            $settings['blog_excerpt_length'] = $settings['blog_excerpt_length2'];
        }

        $rposts = new WP_Query($args);
        if ($rposts->have_posts()) :

            do_action('call_blog_elementor_sc_filters', $settings);

            $holder_class = '';
            if ($wrapper_class == '') {
                $holder_class = quizora_get_archive_post_holder_class();
            }
            $combine_class = quizora_get_archive_post_combine_class();

            $post_style    = quizora_get_archive_post_style();
            $template_args['Post_Style'] = $post_style;
            $template_args = array_merge($template_args, quizora_archive_blog_post_params());
            $template_args = apply_filters('quizora_blog_archive_elem_order_params', $template_args);

            // css enqueue
            // wp_enqueue_style('quizora-plus-blog', QUIZORA_PLUS_DIR_URL . 'modules/blog/assets/css/blog.css', false, QUIZORA_PLUS_VERSION, 'all');

            $pro_active = false;
            $editor_css = '';
            if (defined('QUIZORA_PRO_DIR_PATH')) {
                $pro_active = true;
                $file_path = QUIZORA_PRO_DIR_PATH . 'modules/blog/templates/' . esc_attr($post_style) . '/assets/css/blog-archive-' . esc_attr($post_style) . '.css';
            }

            if (file_exists(get_theme_file_path('/modules/blog/templates/' . $post_style . '/assets/css/blog-archive-' . $post_style . '.css'))) {
                wp_enqueue_style('ndxstudio-blog-archive-' . $post_style, get_theme_file_uri('/modules/blog/templates/' . $post_style . '/assets/css/blog-archive-' . $post_style . '.css'), false, QUIZORA_THEME_VERSION, 'all');
            } else if ($pro_active && file_exists($file_path)) {
                wp_enqueue_style('ndxstudio-blog-archive-' . esc_attr($post_style), QUIZORA_PRO_DIR_URL . 'modules/blog/templates/' . esc_attr($post_style) . '/assets/css/blog-archive-' . esc_attr($post_style) . '.css', false, QUIZORA_PRO_VERSION, 'all');
                ob_start();
                include($file_path);
                $editor_css .= "\n\n" . ob_get_clean();
            } else {
                $file_path = QUIZORA_PLUS_DIR_PATH . 'modules/blog/templates/' . esc_attr($post_style) . '/assets/css/blog-archive-' . esc_attr($post_style) . '.css';
                if (file_exists($file_path)) {
                    wp_enqueue_style('ndxstudio-blog-archive-' . esc_attr($post_style), QUIZORA_PLUS_DIR_URL . 'modules/blog/templates/' . esc_attr($post_style) . '/assets/css/blog-archive-' . esc_attr($post_style) . '.css', false, QUIZORA_PLUS_VERSION, 'all');
                    ob_start();
                    include($file_path);
                    $editor_css .= "\n\n" . ob_get_clean();
                }
            }

            $out .= "<div class='tpl-blog-holder " . $holder_class . " " . $wrapper_class . "'>";

            if ($wrapper_class == '') {
                $out .= "<div class='grid-sizer " . $combine_class . "'></div>";
            }

            while ($rposts->have_posts()) :
                $rposts->the_post();
                $post_ID = get_the_ID();

                $out .= '<div class="' . esc_attr($combine_class . ' ' . $item_class) . '">';
                $out .= '<article id="post-' . esc_attr($post_ID) . '" class="' . implode(' ', get_post_class('', $post_ID)) . '">';

                $template_args['ID'] = $post_ID;
                $out .= quizora_get_template_part('blog', 'templates/' . esc_attr($post_style) . '/post', '', $template_args);
                $out .= '</article>';
                $out .= '</div>';
            endwhile;

            wp_reset_postdata($rposts);

            $out .= '</div>';

            if ($blog_pagination == 'numbered'):

                $out .= '<div class="pagination blog-pagination">' . quizora_pagination($rposts) . '</div>';

            elseif ($blog_pagination == 'older_newer'):

                $out .= '<div class="pagination blog-pagination"><div class="newer-posts">' . get_previous_posts_link('<i class="ndxstudioicon-angle-left"></i>' . esc_html__(' Newer Posts', 'quizora-plus')) . '</div>';
                $out .= '<div class="older-posts">' . get_next_posts_link(esc_html__('Older Posts ', 'quizora-plus') . '<i class="ndxstudioicon-angle-right"></i>', $rposts->max_num_pages) . '</div></div>';

            elseif ($blog_pagination == 'load_more'):

                //$pos = $count % $columns;
                //$pos += 1;
                $pos = 1;
                $_post_categories = !empty($_post_categories) ? $_post_categories : '';

                $out .= "<div class='pagination blog-pagination'><a class='loadmore-elementor-btn more-items' data-count='" . $count . "' data-cats='" . $_post_categories . "' data-maxpage='" . esc_attr($rposts->max_num_pages) . "' data-pos='" . esc_attr($pos) . "' data-eheight='" . esc_attr($enable_equal_height) . "' data-style='" . esc_attr($post_style) . "' data-layout='" . esc_attr($blog_post_layout) . "' data-column='" . esc_attr($blog_post_columns) . "' data-listtype='" . esc_attr($blog_list_thumb) . "' data-hover='" . esc_attr($blog_image_hover_style) . "' data-overlay='" . esc_attr($blog_image_overlay_style) . "' data-align='" . esc_attr($blog_alignment) . "' href='javascript:void(0);' data-meta='' data-blogpostloadmore-nonce='" . wp_create_nonce('blogpostloadmore_nonce') . "' data-settings='" . http_build_query($settings) . "'>" . esc_html__('Load More', 'quizora-plus') . "</a></div>";

            elseif ($blog_pagination == 'infinite_scroll'):

                //$pos = $count % $columns;
                //$pos += 1;
                $pos = 1;
                $_post_categories = !empty($_post_categories) ? $_post_categories : '';

                $out .= "<div class='pagination blog-pagination'><div class='infinite-elementor-btn more-items' data-count='" . $count . "' data-cats='" . $_post_categories . "' data-maxpage='" . esc_attr($rposts->max_num_pages) . "' data-pos='" . esc_attr($pos) . "' data-eheight='" . esc_attr($enable_equal_height) . "' data-style='" . esc_attr($post_style) . "' data-layout='" . esc_attr($blog_post_layout) . "' data-column='" . esc_attr($blog_post_columns) . "' data-listtype='" . esc_attr($blog_list_thumb) . "' data-hover='" . esc_attr($blog_image_hover_style) . "' data-overlay='" . esc_attr($blog_image_overlay_style) . "' data-align='" . esc_attr($blog_alignment) . "' data-meta='' data-blogpostloadmore-nonce='" . wp_create_nonce('blogpostloadmore_nonce') . "' data-settings='" . http_build_query($settings) . "'></div></div>";

            elseif ($blog_pagination == 'carousel'):

                $out .= '<div class="ndxstudio-blog-pagination-holder">';

                if ($settings['carousel_bulletpagination'] == 'true') {
                    $out .= '<div class="ndxstudio-blog-bullet-pagination"></div>';
                }

                if ($settings['carousel_scrollbar'] == 'true') {
                    $out .= '<div class="ndxstudio-blog-scrollbar"></div>';
                }

                if ($settings['carousel_arrowpagination'] == 'true') {
                    $out .= '<div class="ndxstudio-blog-arrow-pagination ' . esc_attr($settings['carousel_arrowpagination_type']) . '">';
                    $out .= '<a href="#" class="ndxstudio-blog-arrow-prev ndxstudio-blog-arrow-prev-' . esc_attr($settings['module_id']) . '">' . esc_html__('Prev', 'quizora-plus') . '</a>';
                    $out .= '<a href="#" class="ndxstudio-blog-arrow-next ndxstudio-blog-arrow-next-' . esc_attr($settings['module_id']) . '">' . esc_html__('Next', 'quizora-plus') . '</a>';
                    $out .= '</div>';
                }

                $out .= '</div>';

            endif;

            if (\Elementor\Plugin::$instance->editor->is_edit_mode()):
                $out .= '<style type="text/css">' . "\n" . $editor_css . "\n" . '</style>';
            endif;

        else:
            $out .= "<div class='ndxstudio-warning-box'>{$warning}</div>";
        endif;

        $out .= '</div>';

        if ($blog_pagination == 'carousel') {
            $out .= '</div>';
        }

        echo quizora_html_output($out);
    }

}