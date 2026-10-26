<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ndxstudio_Widget_Base_External_Pagination {

	private static $_instance = null;
	private $cc_style;

	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}

		return self::$_instance;
	}

    function __construct() {
		// Initialize depandant class
		$this->cc_style = new Ndxstudio_Common_Controls_Style();
	}

    public function name() {
		return 'ndxstudio-external-pagination';
	}

	public function title() {
		return esc_html__( 'External Swiper Pagination', 'ndxstudio-elementor-addon' );
	}

	public function icon() {
		return 'ndxstudio-widget-icon';
	}

    public function init_styles() {
		return array (
				$this->name() =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/external-pagination/assets/css/style.css'
			);
	}

	public function init_inline_styles() {
		return array ();
	}

	public function init_scripts() {
		return array (
		);
	}

    public function create_elementor_controls($elementor_object) {

        $elementor_object->start_controls_section( 'ndxstudio_section_features', array(
            'label' => esc_html__( 'External Pagination Settings', 'ndxstudio-elementor-addon'),
        ) );

        $elementor_object->add_control( 'target_pagination_id', array(
            'label' => esc_html__( 'Target Pagination ID', 'ndxstudio-elementor-addon' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'placeholder' => esc_html__( 'e.g. home-carousel-pagination', 'ndxstudio-elementor-addon' ),
            'description' => esc_html__( 'Enter the same ID set in the carousel widget under “External Pagination ID”.', 'ndxstudio-elementor-addon' ),
        ) );

        $elementor_object->add_control( 'pagination_type', array(
            'label' => esc_html__( 'Pagination Type', 'ndxstudio-elementor-addon' ),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                '' => esc_html__( 'None', 'ndxstudio-elementor-addon' ),
                'bullets' => esc_html__( 'Dots', 'ndxstudio-elementor-addon' ),
                'fraction' => esc_html__( 'Fraction', 'ndxstudio-elementor-addon' ),
                'progressbar' => esc_html__( 'Progress Bar', 'ndxstudio-elementor-addon' ),
                'scrollbar' => esc_html__( 'Scrollbar', 'ndxstudio-elementor-addon' ),
            ),
            'default' => 'bullets',
        ) );
        // Arrows toggle
        $elementor_object->add_control( 'arrows', array(
            'label' => esc_html__( 'Show Arrows', 'ndxstudio-elementor-addon' ),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                'yes' => esc_html__( 'Yes', 'ndxstudio-elementor-addon' ),
                'no' => esc_html__( 'No', 'ndxstudio-elementor-addon' ),
            ),
            'default' => 'yes',
        ) );

        // Previous arrow icon
        $elementor_object->add_control( 'arrows_prev_icon', array(
            'label' => esc_html__( 'Previous Arrow Icon', 'ndxstudio-elementor-addon' ),
            'type' => \Elementor\Controls_Manager::ICONS,
            'default' => array(
                'value' => 'fas fa-arrow-left',
                'library' => 'fa-solid',
            ),
            'condition' => array(
                'arrows' => 'yes',
            ),
        ) );

        // Next arrow icon
        $elementor_object->add_control( 'arrows_next_icon', array(
            'label' => esc_html__( 'Next Arrow Icon', 'ndxstudio-elementor-addon' ),
            'type' => \Elementor\Controls_Manager::ICONS,
            'default' => array(
                'value' => 'fas fa-arrow-right',
                'library' => 'fa-solid',
            ),
            'condition' => array(
                'arrows' => 'yes',
            ),
        ) );

        $elementor_object->end_controls_section();


    }

    public function render_html($widget_object, $settings) {

		if($widget_object->widget_type != 'elementor') {
			return;
		}

		$output = '';
        $settings['module_id'] = $widget_object->get_id();

            $pagination_id = !empty($settings['target_pagination_id']) ? esc_attr($settings['target_pagination_id']) : 'default-pagination';
            $pagination_type = !empty($settings['pagination_type']) ? esc_attr($settings['pagination_type']) : '';
            $arrows = isset($settings['arrows']) ? $settings['arrows'] : 'yes';
            $output = '<div class="ndxstudio-external-pagination-wrapper" data-module-id="' . esc_attr($settings['module_id']) . '" data-pagination-id="' . $pagination_id . '" data-pagination-type="' . $pagination_type . '" data-arrows="' . esc_attr($arrows) . '">';


                if (!empty($pagination_type)) {
                    if($pagination_type == 'scrollbar') {
                        $output .= '<div class="ndxstudio-swiper-scrollbar ndxstudio-swiper-scrollbar-' . esc_attr($settings['module_id']) . '" data-pagination-id="' . $pagination_id . '"></div>';
                    } else {
                        $output .= '<div class="ndxstudio-swiper-pagination ndxstudio-swiper-pagination-' . esc_attr($settings['module_id']) . '" data-pagination-id="' . $pagination_id . '"></div>';
                    }
                }

                $arrows_prev_icon = isset($settings['arrows_prev_icon']) ? $settings['arrows_prev_icon'] : array('value' => 'fas fa-arrow-left', 'library' => 'fa-solid');
                $arrows_next_icon = isset($settings['arrows_next_icon']) ? $settings['arrows_next_icon'] : array('value' => 'fas fa-arrow-right', 'library' => 'fa-solid');
                $arrows_prev_next_title = isset($settings['arrows_prev_next_title']) ? $settings['arrows_prev_next_title'] : 'no';

                if($arrows == 'yes') {
                    $output .= '<div class="ndxstudio-carousel-arrow-pagination" data-pagination-id="' . $pagination_id . '">';

                        if(!empty($arrows_prev_icon['value'])) {
                            $output .= '<div class="ndxstudio-arrow-pagination-prev ndxstudio-arrow-pagination-prev-' . esc_attr($settings['module_id']) . '">';
                                $output .= ($arrows_prev_icon['library'] === 'svg') ? '<i>' : '';
                                ob_start();
                                \Elementor\Icons_Manager::render_icon($arrows_prev_icon, array('aria-hidden' => 'true'));
                                $output .= ob_get_clean();
                                $output .= ($arrows_prev_icon['library'] === 'svg') ? '</i>' : '';
                                if($arrows_prev_next_title == 'yes') {
                                    $output .= '<span class="ndxstudio-arrow-title ndxstudio-prev-title">' . esc_html__('Prev', 'ndxstudio-elementor-addon') . '</span>';
                                }
                            $output .= '</div>';
                        }

                        if(!empty($arrows_next_icon['value'])) {
                            $output .= '<div class="ndxstudio-arrow-pagination-next ndxstudio-arrow-pagination-next-' . esc_attr($settings['module_id']) . '">';
                                if($arrows_prev_next_title == 'yes') {
                                    $output .= '<span class="ndxstudio-arrow-title ndxstudio-next-title">' . esc_html__('Next', 'ndxstudio-elementor-addon') . '</span>';
                                }
                                $output .= ($arrows_next_icon['library'] === 'svg') ? '<i>' : '';
                                ob_start();
                                \Elementor\Icons_Manager::render_icon($arrows_next_icon, array('aria-hidden' => 'true'));
                                $output .= ob_get_clean();
                                $output .= ($arrows_next_icon['library'] === 'svg') ? '</i>' : '';
                            $output .= '</div>';
                        }

                    $output .= '</div>'; 
                }
            $output .= '</div>';


        return $output;

	}

}

if( !function_exists( 'ndxstudio_widget_base_external_pagination' ) ) {
    function ndxstudio_widget_base_external_pagination() {
        return Ndxstudio_Widget_Base_External_Pagination::instance();
    }
}