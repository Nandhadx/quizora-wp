<?php
use QuizoraElementor\Widgets\QuizoraElementorWidgetBase;
use Elementor\Controls_Manager;
use Elementor\Utils;

class Elementor_Post_Author_Bio extends QuizoraElementorWidgetBase {

    public function get_name() {
        return 'ndxstudio-post-author-bio';
    }

    public function get_title() {
        return esc_html__('Post - Author Bio', 'quizora-pro');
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

        $this->end_controls_section();

    }

    protected function render() {

        $settings = $this->get_settings_for_display();

        extract($settings);

		$out = '';

        global $post;
        $post_id =  $post->ID;

        $Post_Style = quizora_get_single_post_style( $post_id );

		$template_args['post_ID'] = $post_id;
		$template_args['post_Style'] = $Post_Style;

		$out .= '<div class="entry-author-bio-wrapper '.$el_class.'">';
            $out .= quizora_get_template_part( 'post', 'templates/'.$Post_Style.'/parts/author_bio', '', $template_args );
		$out .= '</div>';

		echo $out;
	}

}