<?php
use QuizoraElementor\Widgets\QuizoraElementorWidgetBase;
use Elementor\Controls_Manager;
use Elementor\Utils;

class Elementor_Post_Navigation extends QuizoraElementorWidgetBase {

    public function get_name() {
        return 'ndxstudio-post-navigation';
    }

    public function get_title() {
        return esc_html__('Post - Navigation', 'quizora-pro');
    }

    protected function register_controls() {

        $this->start_controls_section( 'ndxstudio_section_general', array(
            'label' => esc_html__( 'General', 'quizora-pro'),
        ) );

            $this->add_control( 'el_class', array(
                'type'        => Controls_Manager::TEXT,
                'label'       => esc_html__('Extra class name', 'quizora-pro'),
                'description' => esc_html__('Style particular element differently - add a class name and refer to it in custom CSS', 'quizora-pro')
            ) );
            $this->add_control( 'navi_class', array(
                'type'        => Controls_Manager::SELECT,
                'label'       => esc_html__('Select Navigation type', 'quizora-pro'),
                'default' => 'type1',
                'options' => array(
                    'type1'  => esc_html__('Type 1', 'quizora-pro'),
                    'type2'  => esc_html__('Type 2', 'quizora-pro'),
                    'type3'  => esc_html__('Type 3', 'quizora-pro'),
                )
            ) );
            $this->add_control('enable_loop', array(
                'label' => esc_html__('Enable Loop Navigation', 'quizora-pro'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'quizora-pro'),
                'label_off' => esc_html__('No', 'quizora-pro'),
                'return_value' => 'yes',
                'default' => 'no',
            ) );

        $this->end_controls_section();
    }

    protected function render() {

        $settings = $this->get_settings_for_display();

        extract($settings);

		$out = '';

        global $post;
        $post_id =  $post->ID;

        $template_args['post_ID'] = $post_id;
        $template_args['select_post_navigation'] =$navi_class;
        $template_args['enable_loop'] = $enable_loop;

		$out .= '<div class="entry-post-navigation-wrapper '.$el_class.'">';
            $out .= quizora_get_template_part( 'post', 'templates/post-extra/navigation', '', $template_args );
		$out .= '</div>';
		echo $out;
	}

}