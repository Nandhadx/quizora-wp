<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ndxstudio_Widget_Base_Heading {

	private static $_instance = null;

	private $cc_repeater_contents;
	private $cc_content_position;
	private $cc_layout;
	private $cc_style;

	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}

		return self::$_instance;
	}

	function __construct() {

		// Initialize depandant class
			$this->cc_repeater_contents = new Ndxstudio_Common_Controls_Repeater_Contents(array (), array (), array (), array ());
			$this->cc_style = new Ndxstudio_Common_Controls_Style();

		// Actions & Filters
			add_filter( 'ndxstudio_elementor_localize_settings', array( $this, 'ndxstudio_register_elementor_localize_settings' )  );

	}

	public function name() {
		return 'ndxstudio-heading';
	}

	public function title() {
		return esc_html__( 'Heading', 'ndxstudio-elementor-addon' );
	}

	public function icon() {
		return 'ndxstudio-widget-icon';
	}

	public function init_styles() {
		return array (
				$this->name() =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/heading/assets/css/style.css'
			);
	}

	public function init_inline_styles() {
		return array ();
	}

	public function init_scripts() {
		return array (
			$this->name() =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/heading/assets/js/script.js'
		);
	}

	public function ndxstudio_register_elementor_localize_settings($settings) {
		$settings['ndxstudioHeaderItems'] = array(
			'icon' => esc_html__( 'Icon', 'ndxstudio-elementor-addon'),
			'title' => esc_html__( 'Title', 'ndxstudio-elementor-addon'),
			'separator' => esc_html__( 'Separator', 'ndxstudio-elementor-addon'),
			'subtitle' => esc_html__( 'Sub Title', 'ndxstudio-elementor-addon'),
            'background_text' => esc_html__( 'Background Text', 'ndxstudio-elementor-addon'),
			'content' => esc_html__( 'Content', 'ndxstudio-elementor-addon')
		);
		return $settings;
	}


	public function create_elementor_controls($elementor_object) {

		// Header

			$elementor_object->start_controls_section( 'ndxstudio_section_header', array(
				'label' => esc_html__( 'Header', 'ndxstudio-elementor-addon'),
			));

				// Title

					$elementor_object->add_control(
						'title_heading',
						array (
							'label' => esc_html__( 'Title', 'elementor' ),
							'type' => \Elementor\Controls_Manager::HEADING
						)
					);

					$elementor_object->add_control( 'title_tag', array(
						'label'   => esc_html__( 'Title Tag', 'ndxstudio-elementor-addon' ),
						'type'    => \Elementor\Controls_Manager::SELECT,
						'default' => 'h2',
						'options' => array(
							'div'  => esc_html__( 'Div', 'ndxstudio-elementor-addon' ),
							'h1'   => esc_html__( 'H1', 'ndxstudio-elementor-addon' ),
							'h2'   => esc_html__( 'H2', 'ndxstudio-elementor-addon' ),
							'h3'   => esc_html__( 'H3', 'ndxstudio-elementor-addon' ),
							'h4'   => esc_html__( 'H4', 'ndxstudio-elementor-addon' ),
							'h5'   => esc_html__( 'H5', 'ndxstudio-elementor-addon' ),
							'h6'   => esc_html__( 'H6', 'ndxstudio-elementor-addon' ),
							'span' => esc_html__( 'Span', 'ndxstudio-elementor-addon' ),
							'p'    => esc_html__( 'P', 'ndxstudio-elementor-addon' )
						)
					));

					$elementor_object->add_control( 'title', array(
						'label'       => esc_html__( 'Title', 'ndxstudio-elementor-addon' ),
						'type'        => \Elementor\Controls_Manager::TEXT,
						'label_block' => true,
						'placeholder' => esc_html__( 'Your title goes here', 'ndxstudio-elementor-addon' ),
						'default'     => esc_html__( 'Heading', 'ndxstudio-elementor-addon' )
					));


				// Sub Title

					$elementor_object->add_control(
						'subtitle_heading',
						array (
							'label' => esc_html__( 'Sub Title', 'elementor' ),
							'type' => \Elementor\Controls_Manager::HEADING,
							'separator' => 'before'
						)
					);

					$elementor_object->add_control(
						'subtitle',
						array (
							'label' => esc_html__( 'Sub Title', 'elementor' ),
							'type' => \Elementor\Controls_Manager::TEXT,
							'label_block' => true,
							'placeholder' => esc_html__( 'Your sub title goes here', 'ndxstudio-elementor-addon' ),
							'default' => esc_html__( 'Sub Heading', 'ndxstudio-elementor-addon' )
						)
					);


				// Content

					$elementor_object->add_control(
						'content_heading',
						array (
							'label' => esc_html__( 'Content', 'elementor' ),
							'type' => \Elementor\Controls_Manager::HEADING,
							'separator' => 'before'
						)
					);

					$elementor_object->add_control(
						'content',
						array (
							'label' => esc_html__( 'Content', 'elementor' ),
							'type' => \Elementor\Controls_Manager::TEXTAREA,
							'default' => esc_html__( 'Few lines to well describe your content supporting headline.', 'ndxstudio-elementor-addon' )
						)
					);

				// Background Text

                    $elementor_object->add_control(
                        'background_text_heading',
                        array (
                            'label' => esc_html__( 'Background Text', 'elementor' ),
                            'type' => \Elementor\Controls_Manager::HEADING,
                            'separator' => 'before'
                        )
                    );

                    $elementor_object->add_control(
                        'background_text',
                        array (
                            'label' => esc_html__( 'Background Text', 'elementor' ),
                            'type' => \Elementor\Controls_Manager::TEXT,
                            'label_block' => true,
                            'placeholder' => esc_html__( 'Your background text goes here', 'ndxstudio-elementor-addon' ),
                            'default' => ''
                        )
                    );

			$elementor_object->end_controls_section();


		// Header - Decorative Elements

			$elementor_object->start_controls_section( 'ndxstudio_section_header_decorative_elements', array(
				'label' => esc_html__( 'Header - Decorative Elements', 'ndxstudio-elementor-addon'),
			));

				$elementor_object->add_control( 'apply_decoration_to', array(
					'label'   => esc_html__( 'Apply Decoration To', 'ndxstudio-elementor-addon' ),
					'type'    => \Elementor\Controls_Manager::SELECT,
					'default' => 'subtitle',
					'options' => array(
						'title'  => esc_html__( 'Title', 'ndxstudio-elementor-addon' ),
						'subtitle'   => esc_html__( 'Sub Title', 'ndxstudio-elementor-addon' )
					),
					'separator' => 'after'
				));

				$elementor_object->add_control( 'header_media_type', array(
					'label'   => esc_html__( 'Media Type', 'ndxstudio-elementor-addon' ),
					'type'    => \Elementor\Controls_Manager::CHOOSE,
					'default' => 'none',
					'options' => array(
						'none' => array (
							'title' => esc_html__( 'None', 'ndxstudio-elementor-addon' ),
							'icon' => 'eicon-ban',
						),
						'image' => array (
							'title' => esc_html__( 'Image', 'ndxstudio-elementor-addon' ),
							'icon' => 'eicon-image',
						),
						'icon' => array (
							'title' => esc_html__( 'Icon', 'ndxstudio-elementor-addon' ),
							'icon' => 'eicon-star',
						)
					)
				));

				$elementor_object->add_control(
					'header_image',
					array (
						'label' => esc_html__( 'Choose Image', 'ndxstudio-elementor-addon' ),
						'type' => \Elementor\Controls_Manager::MEDIA,
						'default' => array (
							'url' => \Elementor\Utils::get_placeholder_image_src(),
						),
						'condition' => array (
							'header_media_type' => 'image'
						)
					)
				);

				$elementor_object->add_control(
					'header_icon',
					array (
						'label' => esc_html__( 'Icon', 'ndxstudio-elementor-addon' ),
						'type' => \Elementor\Controls_Manager::ICONS,
						'default' => array( 'value' => 'fas fa-star', 'library' => 'fa-solid' ),
						'condition' => array (
							'header_media_type' => 'icon'
						)
					)
				);

				$elementor_object->add_control(
					'header_show_line',
					array(
						'label'              => esc_html__( 'Show Line', 'ndxstudio-elementor-addon' ),
						'type'               => \Elementor\Controls_Manager::SWITCHER,
						'frontend_available' => true,
						'default'            => '',
						'separator'          => 'before',
						'return_value'       => 'true'
					)
				);

			$elementor_object->end_controls_section();


		// Decorative Elements

			$elementor_object->start_controls_section( 'ndxstudio_section_decorative_elements', array(
				'label' => esc_html__( 'Decorative Elements', 'ndxstudio-elementor-addon'),
			));

				// Icon

					$elementor_object->add_control(
						'icon_heading',
						array (
							'label' => esc_html__( 'Icon', 'elementor' ),
							'type' => \Elementor\Controls_Manager::HEADING,
							'separator' => 'before'
						)
					);

					$elementor_object->add_control(
						'icon',
						array (
							'label' => esc_html__( 'Icon', 'ndxstudio-elementor-addon' ),
							'type' => \Elementor\Controls_Manager::ICONS,
							'label_block' => false,
							'skin' => 'inline'
						)
					);

				// Separator

					$elementor_object->add_control(
						'separator_heading',
						array (
							'label' => esc_html__( 'Separator', 'elementor' ),
							'type' => \Elementor\Controls_Manager::HEADING,
							'separator' => 'before'
						)
					);

					$elementor_object->add_control( 'separator_type', array(
						'label'   => esc_html__( 'Separator Type', 'ndxstudio-elementor-addon' ),
						'type'    => \Elementor\Controls_Manager::SELECT,
						'default' => 'line',
						'options' => array(
							''  => esc_html__( 'None', 'ndxstudio-elementor-addon' ),
							'line'  => esc_html__( 'Line', 'ndxstudio-elementor-addon' ),
							'icon_n_line' => esc_html__( 'Icon & Line', 'ndxstudio-elementor-addon' )
						)
					));

					$elementor_object->add_control(
						'separator_icon',
						array (
							'label' => esc_html__( 'Icon', 'ndxstudio-elementor-addon' ),
							'type' => \Elementor\Controls_Manager::ICONS,
							'default' => array( 'value' => 'fas fa-star', 'library' => 'fa-solid' ),
							'condition' => array(
								'separator_type' => array('icon_n_line')
							)
						)
					);

			$elementor_object->end_controls_section();

		// Highlight Elements

			$elementor_object->start_controls_section( 'ndxstudio_section_highlight_elements', array(
				'label' => esc_html__( 'Highlight Elements', 'ndxstudio-elementor-addon'),
			));

				$elementor_object->add_control( 'colored_elements', array(
					'label'       => esc_html__( 'Colored Elements', 'ndxstudio-elementor-addon' ),
					'type'        => \Elementor\Controls_Manager::TEXT,
					'label_block' => true,
					'placeholder' => '1,2',
					'description'     => esc_html__( 'Enter comma separated positions of the Title, for colored elements.', 'ndxstudio-elementor-addon' )
				));

				$elementor_object->add_control( 'split_heading', array(
					'label'              => esc_html__( 'Split text', 'ndxstudio-elementor-addon' ),
					'type'               => \Elementor\Controls_Manager::SWITCHER,
					'frontend_available' => true,
					'default'            => '',
					'separator'          => 'before',
					'return_value'       => 'true'
				));

				$elementor_object->add_control( 'split_type', array(
					'label'   => esc_html__( 'Split Type', 'ndxstudio-elementor-addon' ),
					'type'    => \Elementor\Controls_Manager::SELECT,
					'default' => 'letter',
					'options' => array(
						'letter' => esc_html__( 'Letter', 'ndxstudio-elementor-addon' ),
						'word'   => esc_html__( 'Word', 'ndxstudio-elementor-addon' ),
						'line'   => esc_html__( 'Line', 'ndxstudio-elementor-addon' ),
					),
					'condition' => array(
						'split_heading' => 'true'
					)
				));

				// $elementor_object->add_control(
				// 	'highlighted_title',
				// 	array(
				// 		'label'       => esc_html__( 'Highlighted Word', 'ndxstudio-elementor-addon' ),
				// 		'type'        => \Elementor\Controls_Manager::TEXT,
				// 		'label_block' => true,
				// 		'frontend_available' => true,
				// 		'placeholder' => '3',
				// 		'description' => esc_html__( 'Enter positions of the Title for Alternative elements.', 'ndxstudio-elementor-addon' ),
				// 	)
				// );

				// $elementor_object->add_control(
				// 	'enable_highlighted_title',
				// 	array(
				// 		'label'              => esc_html__( 'Enable Alternative Text', 'ndxstudio-elementor-addon' ),
				// 		'type'               => \Elementor\Controls_Manager::SWITCHER,
				// 		'frontend_available' => true,
				// 		'default'            => '',
				// 		'separator'          => 'before',
				// 		'return_value'       => 'yes',
				// 	)
				// );

				// $elementor_object->add_control(
				// 	'alternative_text',
				// 	array(
				// 		'label'              => esc_html__( 'Alternative Text Value', 'ndxstudio-elementor-addon' ),
				// 		'type'               => \Elementor\Controls_Manager::TEXT,
				// 		'frontend_available' => true,
				// 		'default'            => 'Alternative Text',
				// 		'separator'          => 'before',
				// 		'condition'          => array(
				// 			'enable_highlighted_title' => 'yes',
				// 		),
				// 	)
				// );
				// $elementor_object->add_control(
				// 	'alternative_text_second_time',
				// 	array(
				// 		'label'              => esc_html__( 'Alternative Text Delay (ms)', 'ndxstudio-elementor-addon' ),
				// 		'type'               => \Elementor\Controls_Manager::TEXT,
				// 		'frontend_available' => true,
				// 		'default'            => '5000',
				// 		'separator'          => 'before',
				// 		'condition'          => array(
				// 			'enable_highlighted_title' => 'yes',
				// 		),
				// 	)
				// );


$elementor_object->add_control(
    'enable_highlighted_title',
    [
        'label' => esc_html__( 'Enable Alternative Text', 'ndxstudio-elementor-addon' ),
        'type' => \Elementor\Controls_Manager::SWITCHER,
        'default' => '',
        'return_value' => 'yes',
    ]
);

$highlight_repeater = new \Elementor\Repeater();

$highlight_repeater->add_control(
    'word_position',
    [
        'label' => esc_html__('Word Position', 'ndxstudio-elementor-addon'),
        'type' => \Elementor\Controls_Manager::NUMBER,
        'min' => 1,
        'default' => 1,
    ]
);

// 3 TEXT INPUTS (NO REPEATER)
$highlight_repeater->add_control(
    'alt_text_1',
    [
        'label' => esc_html__('Alternative Text 1', 'ndxstudio-elementor-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'label_block' => true,
    ]
);

$highlight_repeater->add_control(
    'alt_text_2',
    [
        'label' => esc_html__('Alternative Text 2', 'ndxstudio-elementor-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'label_block' => true,
    ]
);

$highlight_repeater->add_control(
    'alt_text_3',
    [
        'label' => esc_html__('Alternative Text 3', 'ndxstudio-elementor-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'label_block' => true,
    ]
);

$highlight_repeater->add_control(
    'alt_text_delay',
    [
        'label' => esc_html__('Delay (ms)', 'ndxstudio-elementor-addon'),
        'type' => \Elementor\Controls_Manager::NUMBER,
        'default' => 3000,
        'min' => 500,
        'step' => 500,
    ]
);

$elementor_object->add_control(
    'highlighted_words',
    [
        'label' => esc_html__('Highlighted Words', 'ndxstudio-elementor-addon'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $highlight_repeater->get_controls(),
        'title_field' => 'Word {{{ word_position }}}',
        'condition' => [
            'enable_highlighted_title' => 'yes',
        ],
    ]
);
				

				
			$elementor_object->end_controls_section();

		// Content Positions

			$elementor_object->start_controls_section( 'ndxstudio_section_content_positions', array(
				'label' => esc_html__( 'Content Positions', 'ndxstudio-elementor-addon'),
			));

				$header_positions = new \Elementor\Repeater();
				$header_positions->add_control( 'element_value', array(
					'type'    => \Elementor\Controls_Manager::SELECT,
					'label'   => esc_html__('Element', 'ndxstudio-elementor-addon'),
					'default' => 'title',
					'options' => array(
						'icon'            => esc_html__( 'Icon', 'ndxstudio-elementor-addon'),
						'title'           => esc_html__( 'Title', 'ndxstudio-elementor-addon'),
						'separator'       => esc_html__( 'Separator', 'ndxstudio-elementor-addon'),
						'subtitle'        => esc_html__( 'Sub Text', 'ndxstudio-elementor-addon'),
						'background_text' => esc_html__( 'Background Text', 'ndxstudio-elementor-addon'),
						'content'         => esc_html__( 'Content', 'ndxstudio-elementor-addon')
					)
				) );
				$elementor_object->add_control( 'header_positions', array(
					'type'          => \Elementor\Controls_Manager::REPEATER,
					'label'         => esc_html__('Positions', 'ndxstudio-elementor-addon'),
					'fields'        => $header_positions->get_controls(),
					'default'       =>  array(
						array(
							'element_value' => 'icon'
						),
						array(
							'element_value' => 'title'
						),
						array(
							'element_value' => 'separator'
						),
						array(
							'element_value' => 'subtitle'
						),
						array(
							'element_value' => 'background_text'
						),
						array(
							'element_value' => 'content'
						)
					),
					'prevent_empty' => true,
					'title_field'   => '{{ ndxstudioGetHeaderItems( obj ) }}'
				) );

			$elementor_object->end_controls_section();


		// Styles

			// Item
				$this->cc_style->get_style_controls($elementor_object, array (
					'slug' => 'item',
					'title' => esc_html__( 'Item', 'ndxstudio-elementor-addon' ),
					'styles' => array (
						'alignment' => array (
							'field_type' => 'alignment',
							'control_type' => 'responsive',
							'default' => 'center',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder, {{WRAPPER}} .ndxstudio-heading-holder > .ndxstudio-heading-separator-wrapper .ndxstudio-heading-separator, {{WRAPPER}} .ndxstudio-heading-holder > .ndxstudio-heading-title-wrapper .ndxstudio-heading-title, {{WRAPPER}} .ndxstudio-heading-holder > .ndxstudio-heading-subtitle-wrapper .ndxstudio-heading-subtitle' => 'text-align: {{VALUE}}; justify-content: {{VALUE}};'
							),
							'condition' => array ()
						),
						'margin' => array (
							'field_type' => 'margin',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
							'condition' => array ()
						),
						'padding' => array (
							'field_type' => 'padding',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
							'condition' => array ()
						),
						'background' => array (
							'field_type' => 'background',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder',
							'condition' => array ()
						),
						'border' => array (
							'field_type' => 'border',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder',
							'condition' => array ()
						),
						'border_radius' => array (
							'field_type' => 'border_radius',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
							'condition' => array ()
						),
						'box_shadow' => array (
							'field_type' => 'box_shadow',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder',
							'condition' => array ()
						)
					)
				));

			// Title
				$this->cc_style->get_style_controls($elementor_object, array (
					'slug' => 'title',
					'title' => esc_html__( 'Title', 'ndxstudio-elementor-addon' ),
					'styles' => array (
						'vertical_align' => array (
							'field_type' => 'vertical_align',
							'label' => esc_html__( 'Vertical Position', 'ndxstudio-elementor-addon' ),
							'options' => array (
								'start' => array (
									'title' => esc_html__( 'Start', 'ndxstudio-elementor-addon' ),
									'icon' => 'eicon-v-align-top',
								),
								'center' => array (
									'title' => esc_html__( 'Center', 'ndxstudio-elementor-addon' ),
									'icon' => 'eicon-v-align-middle',
								),
								'end' => array (
									'title' => esc_html__( 'End', 'ndxstudio-elementor-addon' ),
									'icon' => 'eicon-v-align-bottom',
								)
							),
							'frontend_available' => true,
							'default' => 'center',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-title-wrapper .ndxstudio-heading-title' => 'align-items: {{VALUE}};'
							),
							'condition' => array ()
						),
						'margin' => array (
							'field_type' => 'margin',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-title-wrapper .ndxstudio-heading-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
							'condition' => array ()
						),
						'padding' => array (
							'field_type' => 'padding',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-title-wrapper .ndxstudio-heading-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
							'condition' => array ()
						),
						'typography' => array (
							'field_type' => 'typography',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-title-wrapper .ndxstudio-heading-title',
							'condition' => array ()
						),
						'color' => array (
							'field_type' => 'color',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-title-wrapper .ndxstudio-heading-title' => 'color: {{VALUE}};'
							),
							'condition' => array ()
						),
						'gradient_color' => array (
							'field_type' => 'gradient_color',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-title-wrapper .ndxstudio-heading-title',
							'separator' => 'after',
							'condition' => array ()
						),
						'background' => array (
							'field_type' => 'background',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-title-wrapper .ndxstudio-heading-title',
							'separator' => 'before',
							'condition' => array ()
						),
						'border' => array (
							'field_type' => 'border',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-title-wrapper .ndxstudio-heading-title',
							'condition' => array ()
						),
						'border_radius' => array (
							'field_type' => 'border_radius',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-title-wrapper .ndxstudio-heading-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
							'condition' => array ()
						),
						'box_shadow' => array (
							'field_type' => 'box_shadow',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-title-wrapper .ndxstudio-heading-title',
							'condition' => array ()
						),
						'text_shadow' => array (
							'field_type' => 'text_shadow',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-title-wrapper .ndxstudio-heading-title',
							'condition' => array ()
						)
					)
				));

			// Sub Title
				$this->cc_style->get_style_controls($elementor_object, array (
					'slug' => 'subtitle',
					'title' => esc_html__( 'Sub Title', 'ndxstudio-elementor-addon' ),
					'styles' => array (
						'vertical_align' => array (
							'field_type' => 'vertical_align',
							'label' => esc_html__( 'Vertical Position', 'ndxstudio-elementor-addon' ),
							'options' => array (
								'start' => array (
									'title' => esc_html__( 'Start', 'ndxstudio-elementor-addon' ),
									'icon' => 'eicon-v-align-top',
								),
								'center' => array (
									'title' => esc_html__( 'Center', 'ndxstudio-elementor-addon' ),
									'icon' => 'eicon-v-align-middle',
								),
								'end' => array (
									'title' => esc_html__( 'End', 'ndxstudio-elementor-addon' ),
									'icon' => 'eicon-v-align-bottom',
								)
							),
							'frontend_available' => true,
							'default' => 'center',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-subtitle-wrapper .ndxstudio-heading-subtitle' => 'align-items: {{VALUE}};'
							),
							'condition' => array ()
						),
						'margin' => array (
							'field_type' => 'margin',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-subtitle-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
							'condition' => array ()
						),
						'padding' => array (
							'field_type' => 'padding',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-subtitle-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
							'condition' => array ()
						),
						'typography' => array (
							'field_type' => 'typography',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-subtitle-wrapper',
							'condition' => array ()
						),
						'color' => array (
							'field_type' => 'color',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-subtitle-wrapper' => 'color: {{VALUE}};'
							),
							'condition' => array ()
						),
						'background' => array (
							'field_type' => 'background',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-subtitle-wrapper',
							'condition' => array ()
						),
						'border' => array (
							'field_type' => 'border',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-subtitle-wrapper',
							'condition' => array ()
						),
						'border_radius' => array (
							'field_type' => 'border_radius',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-subtitle-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
							'condition' => array ()
						),
						'box_shadow' => array (
							'field_type' => 'box_shadow',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-subtitle-wrapper',
							'condition' => array ()
						),
					)
				));

			// Background Text
                $this->cc_style->get_style_controls($elementor_object, array (
                    'slug' => 'background_text',
                    'title' => esc_html__( 'Background Text', 'ndxstudio-elementor-addon' ),
                    'styles' => array (
                        'margin' => array (
                            'field_type' => 'margin',
                            'selector' => array (
                                '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-background-text-wrapper .ndxstudio-heading-background-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                            ),
                            'condition' => array ()
                        ),
                        'padding' => array (
                            'field_type' => 'padding',
                            'selector' => array (
                                '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-background-text-wrapper .ndxstudio-heading-background-text' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                            ),
                            'condition' => array ()
                        ),
                        'typography' => array (
                            'field_type' => 'typography',
                            'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-background-text-wrapper .ndxstudio-heading-background-text',
                            'condition' => array ()
                        ),
                        'color' => array (
                            'field_type' => 'color',
                            'selector' => array (
                                '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-background-text-wrapper .ndxstudio-heading-background-text' => 'color: {{VALUE}};'
                            ),
                            'condition' => array ()
                        )
                    )
                ));

			// Content
				$this->cc_style->get_style_controls($elementor_object, array (
					'slug' => 'content',
					'title' => esc_html__( 'Content', 'ndxstudio-elementor-addon' ),
					'styles' => array (
						'margin' => array (
							'field_type' => 'margin',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-content-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
							'condition' => array ()
						),
						'padding' => array (
							'field_type' => 'padding',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-content-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
							'condition' => array ()
						),
						'typography' => array (
							'field_type' => 'typography',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-content-wrapper',
							'condition' => array ()
						),
						'color' => array (
							'field_type' => 'color',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-content-wrapper' => 'color: {{VALUE}};'
							),
							'condition' => array ()
						),
						'background' => array (
							'field_type' => 'background',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-content-wrapper',
							'condition' => array ()
						),
						'border' => array (
							'field_type' => 'border',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-content-wrapper',
							'condition' => array ()
						),
						'border_radius' => array (
							'field_type' => 'border_radius',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-content-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
							'condition' => array ()
						),
						'box_shadow' => array (
							'field_type' => 'box_shadow',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-content-wrapper',
							'condition' => array ()
						),
					)
				));

			// Icon
				$this->cc_style->get_style_controls($elementor_object, array (
					'slug' => 'icon',
					'title' => esc_html__( 'Decorative Element - Icon', 'ndxstudio-elementor-addon' ),
					'condition' => array (
						'icon[value]!' => ''
					),
					'styles' => array (
						'margin' => array (
							'field_type' => 'margin',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-icon-wrapper .ndxstudio-content-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
							'condition' => array ()
						),
						'padding' => array (
							'field_type' => 'padding',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-icon-wrapper .ndxstudio-content-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
							'condition' => array ()
						),
						'font_size' => array (
							'field_type' => 'font_size',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-icon-wrapper .ndxstudio-content-icon' => 'font-size: {{SIZE}}{{UNIT}};'
							)
						),
						'width' => array (
							'field_type' => 'width',
							'default' => array (
								'unit' => 'px'
							),
							'size_units' => array ( 'px' ),
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-icon-wrapper .ndxstudio-content-icon' => 'width: {{SIZE}}{{UNIT}};'
							)
						),
						'height' => array (
							'field_type' => 'height',
							'default' => array (
								'unit' => 'px'
							),
							'size_units' => array ( 'px' ),
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-icon-wrapper .ndxstudio-content-icon' => 'height: {{SIZE}}{{UNIT}};'
							)
						),
						'color' => array (
							'field_type' => 'color',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-icon-wrapper .ndxstudio-content-icon' => 'color: {{VALUE}};'
							),
							'condition' => array ()
						),
						'background' => array (
							'field_type' => 'background',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-icon-wrapper .ndxstudio-content-icon',
							'condition' => array ()
						),
						'border' => array (
							'field_type' => 'border',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-icon-wrapper .ndxstudio-content-icon',
							'condition' => array ()
						),
						'border_radius' => array (
							'field_type' => 'border_radius',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-icon-wrapper .ndxstudio-content-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
							'condition' => array ()
						),
						'box_shadow' => array (
							'field_type' => 'box_shadow',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-icon-wrapper .ndxstudio-content-icon',
							'condition' => array ()
						)
					)
				));

			// Header - Decorative Elements
                $this->cc_style->get_style_controls($elementor_object, array (
                    'slug' => 'header_decorative_elements',
                    'title' => esc_html__( 'Header - Decorative Elements', 'ndxstudio-elementor-addon' ),
                    'styles' => array (
                        'heading_deco' => array (
                            'field_type' => 'heading',
                            'unique_key' => 'deco',
                            'title' => esc_html__( 'Common', 'ndxstudio-elementor-addon' ),
                            'condition' => array ()
                        ),
                        'space_deco' => array (
                            'field_type' => 'slider',
                            'unique_key' => 'deco_space',
                            'label' => esc_html__( 'Space', 'ndxstudio-elementor-addon' ),
                            'default' => array (
                                'unit' => 'px'
                            ),
                            'size_units' => array ( 'px' ),
                            'range' => array (
                                'px' => array (
                                    'min' => 1,
                                    'max' => 500,
                                )
                            ),
                            'selector' => array(
                                '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner.ndxstudio-left-part' => 'margin-right: {{SIZE}}{{UNIT}};',
                                '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner.ndxstudio-right-part' => 'margin-left: {{SIZE}}{{UNIT}};'
                            )
                        ),

                        'heading_line' => array (
                            'field_type' => 'heading',
                            'unique_key' => 'line',
                            'title' => esc_html__( 'Line', 'ndxstudio-elementor-addon' ),
                            'condition' => array (),
                            'separator' => 'before',
                            'condition' => array (
                                'header_show_line' => 'true'
                            )
                        ),
                        'alignment_line' => array (
                            'field_type' => 'alignment',
                            'unique_key' => 'line',
                            'label' => esc_html__( 'Position', 'ndxstudio-elementor-addon' ),
                            'default' => 'before-after-title',
                            'options' => array(
                                'before-title' => array (
                                    'title' => esc_html__( 'Before Title', 'ndxstudio-elementor-addon' ),
                                    'icon' => 'eicon-h-align-left',
                                ),
                                'before-after-title' => array (
                                    'title' => esc_html__( 'Before and After Title', 'ndxstudio-elementor-addon' ),
                                    'icon' => 'eicon-h-align-stretch',
                                ),
                                'after-title' => array (
                                    'title' => esc_html__( 'After Title', 'ndxstudio-elementor-addon' ),
                                    'icon' => 'eicon-h-align-right',
                                )
                            ),
                            'condition' => array (
                                'header_show_line' => 'true'
                            )
                        ),
                        'width_line' => array (
                            'field_type' => 'width',
                            'unique_key' => 'line_width',
                            'default' => array (
                                'unit' => 'px'
                            ),
                            'size_units' => array ( 'px' ),
                            'range' => array (
                                'px' => array (
                                    'min' => 1,
                                    'max' => 500,
                                )
                            ),
                            'selector' => array (
                                '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner .ndxstudio-heading-deco-line' => 'width: {{SIZE}}{{UNIT}};'
                            ),
                            'condition' => array (
                                'header_show_line' => 'true'
                            ),
                        ),
                        'height_line' => array (
                            'field_type' => 'height',
                            'unique_key' => 'line_height',
                            'default' => array (
                                'unit' => 'px'
                            ),
                            'size_units' => array ( 'px' ),
                            'range' => array (
                                'px' => array (
                                    'min' => 1,
                                    'max' => 500,
                                )
                            ),
                            'selector' => array (
                                '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner .ndxstudio-heading-deco-line' => 'height: {{SIZE}}{{UNIT}};',
                            ),
                            'condition' => array (
                                'header_show_line' => 'true'
                            )
                        ),
                        'background_line' => array (
                            'field_type' => 'background',
                            'unique_key' => 'line_background',
                            'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner .ndxstudio-heading-deco-line',
                            'condition' => array (
                                'header_show_line' => 'true'
                            )
                        ),
                        'border_line' => array (
                            'field_type' => 'border',
                            'unique_key' => 'line_border',
                            'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner .ndxstudio-heading-deco-line',
                            'condition' => array (
                                'header_show_line' => 'true'
                            )
                        ),
                        'border_radius_line' => array (
                            'field_type' => 'border_radius',
                            'unique_key' => 'line_border_radius',
                            'selector' => array (
                                '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner .ndxstudio-heading-deco-line' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                            ),
                            'condition' => array (
                                'header_show_line' => 'true'
                            )
                        ),

                        'heading_icon' => array (
                            'field_type' => 'heading',
                            'unique_key' => 'icon',
                            'title' => esc_html__( 'Icon', 'ndxstudio-elementor-addon' ),
                            'condition' => array (),
                            'separator' => 'before',
                            'condition' => array (
                                'header_media_type' => 'icon'
                            )
                        ),
                        'alignment_icon' => array (
                            'field_type' => 'alignment',
                            'unique_key' => 'icon',
                            'label' => esc_html__( 'Position', 'ndxstudio-elementor-addon' ),
                            'default' => 'before-after-title',
                            'options' => array(
                                'before-title' => array (
                                    'title' => esc_html__( 'Before Title', 'ndxstudio-elementor-addon' ),
                                    'icon' => 'eicon-h-align-left',
                                ),
                                'before-after-title' => array (
                                    'title' => esc_html__( 'Before and After Title', 'ndxstudio-elementor-addon' ),
                                    'icon' => 'eicon-h-align-stretch',
                                ),
                                'after-title' => array (
                                    'title' => esc_html__( 'After Title', 'ndxstudio-elementor-addon' ),
                                    'icon' => 'eicon-h-align-right',
                                )
                            ),
                            'condition' => array (
                                'header_media_type' => 'icon'
                            )
                        ),
                        'margin_icon' => array (
                            'field_type' => 'margin',
                            'unique_key' => 'icon',
                            'selector' => array (
                                '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner .ndxstudio-heading-deco-icon .ndxstudio-content-icon span' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                            ),
                            'condition' => array (
                                'header_media_type' => 'icon'
                            )
                        ),
                        'padding_icon' => array (
                            'field_type' => 'padding',
                            'unique_key' => 'icon',
                            'selector' => array (
                                '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner .ndxstudio-heading-deco-icon .ndxstudio-content-icon span' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                            ),
                            'condition' => array (
                                'header_media_type' => 'icon'
                            )
                        ),
                        'font_size_icon' => array (
                            'field_type' => 'font_size',
                            'unique_key' => 'icon',
                            'selector' => array (
                                '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner .ndxstudio-heading-deco-icon .ndxstudio-content-icon span' => 'font-size: {{SIZE}}{{UNIT}};'
                            ),
                            'condition' => array (
                                'header_media_type' => 'icon'
                            )
                        ),
                        'width_icon' => array (
                            'field_type' => 'width',
                            'unique_key' => 'icon',
                            'default' => array (
                                'unit' => 'px'
                            ),
                            'size_units' => array ( 'px' ),
                            'selector' => array (
                                '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner .ndxstudio-heading-deco-icon .ndxstudio-content-icon span' => 'width: {{SIZE}}{{UNIT}};'
                            ),
                            'condition' => array (
                                'header_media_type' => 'icon'
                            )
                        ),
                        'height_icon' => array (
                            'field_type' => 'height',
                            'unique_key' => 'icon',
                            'default' => array (
                                'unit' => 'px'
                            ),
                            'size_units' => array ( 'px' ),
                            'selector' => array (
                                '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner .ndxstudio-heading-deco-icon .ndxstudio-content-icon span' => 'height: {{SIZE}}{{UNIT}};'
                            ),
                            'condition' => array (
                                'header_media_type' => 'icon'
                            )
                        ),
                        'color_icon' => array (
                            'field_type' => 'color',
                            'unique_key' => 'icon',
                            'selector' => array (
                                '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner .ndxstudio-heading-deco-icon .ndxstudio-content-icon span' => 'color: {{VALUE}};'
                            ),
                            'condition' => array (
                                'header_media_type' => 'icon'
                            )
                        ),
                        'background_icon' => array (
                            'field_type' => 'background',
                            'unique_key' => 'icon',
                            'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner .ndxstudio-heading-deco-icon .ndxstudio-content-icon span:before',
                            'condition' => array (
                                'header_media_type' => 'icon'
                            )
                        ),
                        'border_icon' => array (
                            'field_type' => 'border',
                            'unique_key' => 'icon',
                            'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner .ndxstudio-heading-deco-icon .ndxstudio-content-icon span:before',
                            'condition' => array (
                                'header_media_type' => 'icon'
                            )
                        ),
                        'border_radius_icon' => array (
                            'field_type' => 'border_radius',
                            'unique_key' => 'icon',
                            'selector' => array (
                                '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner .ndxstudio-heading-deco-icon .ndxstudio-content-icon span:before' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                            ),
                            'condition' => array (
                                'header_media_type' => 'icon'
                            )
                        ),
                        'box_shadow_icon' => array (
                            'field_type' => 'box_shadow',
                            'unique_key' => 'icon',
                            'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner .ndxstudio-heading-deco-icon .ndxstudio-content-icon span:before',
                            'condition' => array (
                                'header_media_type' => 'icon'
                            )
                        ),

                        'heading_image' => array (
                            'field_type' => 'heading',
                            'unique_key' => 'image',
                            'title' => esc_html__( 'Image', 'ndxstudio-elementor-addon' ),
                            'condition' => array (),
                            'separator' => 'before',
                            'condition' => array (
                                'header_media_type' => 'image'
                            )
                        ),
                        'alignment_image' => array (
                            'field_type' => 'alignment',
                            'unique_key' => 'image',
                            'label' => esc_html__( 'Position', 'ndxstudio-elementor-addon' ),
                            'default' => 'before-after-title',
                            'options' => array(
                                'before-title' => array (
                                    'title' => esc_html__( 'Before Title', 'ndxstudio-elementor-addon' ),
                                    'icon' => 'eicon-h-align-left',
                                ),
                                'before-after-title' => array (
                                    'title' => esc_html__( 'Before and After Title', 'ndxstudio-elementor-addon' ),
                                    'icon' => 'eicon-h-align-stretch',
                                ),
                                'after-title' => array (
                                    'title' => esc_html__( 'After Title', 'ndxstudio-elementor-addon' ),
                                    'icon' => 'eicon-h-align-right',
                                )
                            ),
                            'condition' => array (
                                'header_media_type' => 'image'
                            )
                        ),
                        'margin_iamge' => array (
                            'field_type' => 'margin',
                            'unique_key' => 'iamge',
                            'selector' => array (
                                '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner .ndxstudio-heading-deco-image span' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                            ),
                            'condition' => array (
                                'header_media_type' => 'iamge'
                            )
                        ),
                        'padding_iamge' => array (
                            'field_type' => 'padding',
                            'unique_key' => 'iamge',
                            'selector' => array (
                                '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner .ndxstudio-heading-deco-image span' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                            ),
                            'condition' => array (
                                'header_media_type' => 'iamge'
                            )
                        ),
                        'width_image' => array (
                            'field_type' => 'width',
                            'unique_key' => 'image_width',
                            'default' => array (
                                'unit' => 'px'
                            ),
                            'size_units' => array ( 'px' ),
                            'range' => array (
                                'px' => array (
                                    'min' => 1,
                                    'max' => 500,
                                )
                            ),
                            'selector' => array (
                                '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner .ndxstudio-heading-deco-image span' => 'width: {{SIZE}}{{UNIT}};'
                            ),
                            'condition' => array (
                                'header_media_type' => 'image'
                            ),
                        ),
                        'height_image' => array (
                            'field_type' => 'height',
                            'unique_key' => 'image_height',
                            'default' => array (
                                'unit' => 'px'
                            ),
                            'size_units' => array ( 'px' ),
                            'range' => array (
                                'px' => array (
                                    'min' => 1,
                                    'max' => 500,
                                )
                            ),
                            'selector' => array (
                                '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner .ndxstudio-heading-deco-image span' => 'height: {{SIZE}}{{UNIT}};',
                            ),
                            'condition' => array (
                                'header_media_type' => 'image'
                            )
                        ),
                        'border_image' => array (
                            'field_type' => 'border',
                            'unique_key' => 'image',
                            'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner .ndxstudio-heading-deco-image span:before',
                            'condition' => array (
                                'header_media_type' => 'image'
                            )
                        ),
                        'border_radius_image' => array (
                            'field_type' => 'border_radius',
                            'unique_key' => 'image',
                            'selector' => array (
                                '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner .ndxstudio-heading-deco-image span:before' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                            ),
                            'condition' => array (
                                'header_media_type' => 'image'
                            )
                        ),
                        'box_shadow_image' => array (
                            'field_type' => 'box_shadow',
                            'unique_key' => 'image',
                            'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-deco-wrapper .ndxstudio-heading-deco-inner .ndxstudio-heading-deco-image span:before',
                            'condition' => array (
                                'header_media_type' => 'image'
                            )
                        )

                    )
                ));

			// Decorative Element - Separator
				$this->cc_style->get_style_controls($elementor_object, array (
					'slug' => 'separator',
					'title' => esc_html__( 'Decorative Element - Separator', 'ndxstudio-elementor-addon' ),
					'styles' => array (
						'heading_line' => array (
							'field_type' => 'heading',
							'unique_key' => 'line',
							'title' => esc_html__( 'Line', 'ndxstudio-elementor-addon' ),
							'condition' => array (
								'separator_type' => array ( 'line', 'icon_n_line' )
							),
							'separator' => 'before'
						),
						'width_line' => array (
							'field_type' => 'width',
							'unique_key' => 'line_width',
							'default' => array (
								'unit' => 'px'
							),
							'size_units' => array ( 'px' ),
							'range' => array (
								'px' => array (
									'min' => 1,
									'max' => 500,
								)
							),
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-separator-wrapper .ndxstudio-heading-separator.with-line .ndxstudio-separator-line' => 'width: {{SIZE}}{{UNIT}};'
							),
							'condition' => array (
								'separator_type' => array ( 'line', 'icon_n_line' )
							)
						),
						'height_line' => array (
							'field_type' => 'height',
							'unique_key' => 'line_height',
							'default' => array (
								'unit' => 'px'
							),
							'size_units' => array ( 'px' ),
							'range' => array (
								'px' => array (
									'min' => 1,
									'max' => 500,
								)
							),
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-separator-wrapper .ndxstudio-heading-separator.with-line .ndxstudio-separator-line' => 'height: {{SIZE}}{{UNIT}};',
							),
							'condition' => array (
								'separator_type' => array ( 'line', 'icon_n_line' )
							)
						),
						'space_line' => array (
							'field_type' => 'slider',
							'unique_key' => 'line_space',
							'label' => esc_html__( 'Space', 'ndxstudio-elementor-addon' ),
							'default' => array (
								'unit' => 'px'
							),
							'size_units' => array ( 'px' ),
							'range' => array (
								'px' => array (
									'min' => 1,
									'max' => 50,
								)
							),
							'selector' => array(
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-separator-wrapper .ndxstudio-heading-separator.with-line .ndxstudio-separator-line.ndxstudio-left-part' => 'margin-right: {{SIZE}}{{UNIT}};',
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-separator-wrapper .ndxstudio-heading-separator.with-line .ndxstudio-separator-line.ndxstudio-right-part' => 'margin-left: {{SIZE}}{{UNIT}};'
							),
							'condition' => array (
								'separator_type' => array ( 'icon_n_line' )
							)
						),

						'background' => array (
							'field_type' => 'background',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-separator-wrapper .ndxstudio-heading-separator.with-line .ndxstudio-separator-line',
							'condition' => array (
								'separator_type' => array ( 'line', 'icon_n_line' )
							)
						),
						'border' => array (
							'field_type' => 'border',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-separator-wrapper .ndxstudio-heading-separator.with-line .ndxstudio-separator-line',
							'condition' => array (
								'separator_type' => array ( 'line', 'icon_n_line' )
							)
						),
						'border_radius' => array (
							'field_type' => 'border_radius',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-separator-wrapper .ndxstudio-heading-separator.with-line .ndxstudio-separator-line' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
							'condition' => array (
								'separator_type' => array ( 'line', 'icon_n_line' )
							)
						),
						'heading_icon' => array (
							'field_type' => 'heading',
							'unique_key' => 'icon',
							'title' => esc_html__( 'Icon', 'ndxstudio-elementor-addon' ),
							'condition' => array (
								'separator_type' => array ( 'icon', 'icon_n_line' )
							),
							'separator' => 'before'
						),
						'margin_icon' => array (
							'field_type' => 'margin',
							'unique_key' => 'icon',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-separator-wrapper .ndxstudio-heading-separator.with-icon .ndxstudio-content-icon span' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
							'condition' => array (
								'separator_type' => array ( 'icon', 'icon_n_line' )
							)
						),
						'padding_icon' => array (
							'field_type' => 'padding',
							'unique_key' => 'icon',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-separator-wrapper .ndxstudio-heading-separator.with-icon .ndxstudio-content-icon span' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
							'condition' => array (
								'separator_type' => array ( 'icon', 'icon_n_line' )
							)
						),
						'font_size_icon' => array (
							'field_type' => 'font_size',
							'unique_key' => 'icon',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-separator-wrapper .ndxstudio-heading-separator.with-icon .ndxstudio-content-icon span' => 'font-size: {{SIZE}}{{UNIT}};'
							),
							'condition' => array (
								'separator_type' => array ( 'icon', 'icon_n_line' )
							)
						),
						'width_icon' => array (
							'field_type' => 'width',
							'unique_key' => 'icon',
							'default' => array (
								'unit' => 'px'
							),
							'size_units' => array ( 'px' ),
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-separator-wrapper .ndxstudio-heading-separator.with-icon .ndxstudio-content-icon span' => 'width: {{SIZE}}{{UNIT}};'
							),
							'condition' => array (
								'separator_type' => array ( 'icon', 'icon_n_line' )
							)
						),
						'height_icon' => array (
							'field_type' => 'height',
							'unique_key' => 'icon',
							'default' => array (
								'unit' => 'px'
							),
							'size_units' => array ( 'px' ),
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-separator-wrapper .ndxstudio-heading-separator.with-icon .ndxstudio-content-icon span' => 'height: {{SIZE}}{{UNIT}};'
							),
							'condition' => array (
								'separator_type' => array ( 'icon', 'icon_n_line' )
							)
						),
						'color_icon' => array (
							'field_type' => 'color',
							'unique_key' => 'icon',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-separator-wrapper .ndxstudio-heading-separator.with-icon .ndxstudio-content-icon span' => 'color: {{VALUE}};'
							),
							'condition' => array (
								'separator_type' => array ( 'icon', 'icon_n_line' )
							)
						),
						'background_icon' => array (
							'field_type' => 'background',
							'unique_key' => 'icon',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-separator-wrapper .ndxstudio-heading-separator.with-icon .ndxstudio-content-icon span:before',
							'condition' => array (
								'separator_type' => array ( 'icon', 'icon_n_line' )
							)
						),
						'border_icon' => array (
							'field_type' => 'border',
							'unique_key' => 'icon',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-separator-wrapper .ndxstudio-heading-separator.with-icon .ndxstudio-content-icon span:before',
							'condition' => array (
								'separator_type' => array ( 'icon', 'icon_n_line' )
							)
						),
						'border_radius_icon' => array (
							'field_type' => 'border_radius',
							'unique_key' => 'icon',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-separator-wrapper .ndxstudio-heading-separator.with-icon .ndxstudio-content-icon span:before' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
							'condition' => array (
								'separator_type' => array ( 'icon', 'icon_n_line' )
							)
						),
						'box_shadow_icon' => array (
							'field_type' => 'box_shadow',
							'unique_key' => 'icon',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-separator-wrapper .ndxstudio-heading-separator.with-icon .ndxstudio-content-icon span:before',
							'condition' => array (
								'separator_type' => array ( 'icon', 'icon_n_line' )
							)
						)
					)
				));

			// Highlight Elements
				$this->cc_style->get_style_controls($elementor_object, array (
					'slug' => 'highlight_elements',
					'title' => esc_html__( 'Highlight Elements', 'ndxstudio-elementor-addon' ),
					'condition' => array (
						'colored_elements!' => ''
					),
					'styles' => array (
						'color' => array (
							'field_type' => 'color',
							'selector' => array (
								'{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-title .ndxstudio-heading-colored-elements, 
								 {{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-split-heading-wrapper .ndxstudio-split-heading-letter,
								 {{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-split-heading-wrapper .ndxstudio-split-heading-word,
								 {{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-split-heading-wrapper' => 'color: {{VALUE}};'
							)
						),
						'gradient_color' => array (
							'field_type' => 'gradient_color',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-title .ndxstudio-heading-colored-elements
										   {{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-split-heading-wrapper .ndxstudio-split-heading-letter,
										   {{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-split-heading-wrapper .ndxstudio-split-heading-word,
										   {{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-split-heading-wrapper',
							'separator' => 'after',
							'condition' => array ()
						),
						'background' => array (
							'field_type' => 'background',
							'selector' => '{{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-heading-title .ndxstudio-heading-colored-elements, 
										   {{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-split-heading-wrapper .ndxstudio-split-heading-letter,
										   {{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-split-heading-wrapper .ndxstudio-split-heading-word,
										   {{WRAPPER}} .ndxstudio-heading-holder .ndxstudio-split-heading-wrapper .ndxstudio-split-heading-line',
							'separator' => 'before',
							'condition' => array ()
						),
					)
				));

		do_action('ndxstudio_heading_pro_controls', $elementor_object);


	}

	public function render_html($widget_object, $settings) {

		if($widget_object->widget_type != 'elementor') {
			return;
		}

		$output = '';

		$classes = array ();
		$module_id = $widget_object->get_id();
		$highlight_json = '';
		if (isset($settings['enable_highlighted_title']) &&$settings['enable_highlighted_title'] === 'yes' &&!empty($settings['highlighted_words'])) {
			$highlight_data = [];
			foreach ($settings['highlighted_words'] as $word_item) {
				$alt_texts = [];
				if (!empty($word_item['alt_text_1'])) {
					$alt_texts[] = $word_item['alt_text_1'];
				}
				if (!empty($word_item['alt_text_2'])) {
					$alt_texts[] = $word_item['alt_text_2'];
				}
				if (!empty($word_item['alt_text_3'])) {
					$alt_texts[] = $word_item['alt_text_3'];
				}
				if (!empty($alt_texts)) {
					$highlight_data[] = [
						'word_position' => intval($word_item['word_position']),
						'texts'         => $alt_texts,
						'delay'         => intval($word_item['alt_text_delay']),
					];
				}
			}
			if (!empty($highlight_data)) {
				$highlight_json = esc_attr(wp_json_encode($highlight_data));
			}
		}
		$content_positions = $this->cc_repeater_contents->content_position_items($settings['header_positions']);
		if(is_array($content_positions) && !empty($content_positions)) {
			$output .= '<div class="ndxstudio-heading-holder '.esc_attr(implode(' ', $classes)).'" id="ndxstudio-heading-'.esc_attr($module_id).'" '.( $highlight_json ? 'data-highlighted="'.$highlight_json.'"' : '' ).'>';
			foreach($content_positions as $content_position) {
				if($content_position == 'icon') {
					$output .= $this->render_icon_html($module_id, $widget_object, $settings);
				} else if($content_position == 'title') {
					$output .= $this->render_title_html($settings);
				} else if($content_position == 'separator') {
					$output .= $this->render_separator_html($settings);
				} else if($content_position == 'subtitle') {
					$output .= $this->render_subtitle_html($settings, $widget_object);
				} else if($content_position == 'background_text') {
					$output .= $this->render_background_text_html($settings, $widget_object);
				} else if($content_position == 'content') {
					$output .= $this->render_content_html($settings);
				}
			}
			$output .= '</div>';
		}
		return $output;
	}

	public function render_icon($icon) {
		$output = '';
		if(!empty($icon['value'])):

			$output .= '<span class="ndxstudio-content-icon-wrapper">';
				$output .= '<span class="ndxstudio-content-icon"><span>';
					$output .= ($icon['library'] === 'svg') ? '<i>' : '';
						ob_start();
						\Elementor\Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] );
						$output .= ob_get_clean();
					$output .= ($icon['library'] === 'svg') ? '</i>' : '';
				$output .= '</span></span>';
			$output .= '</span>';

		endif;
		return $output;
	}

	public function render_icon_html($module_id, $widget_object, $settings) {

		$output = '';

		if(isset($settings['icon']) && !empty($settings['icon']['value'])) {
			$output .= '<div class="ndxstudio-heading-icon-wrapper">';
				$output .= $this->render_icon($settings['icon']);
			$output .= '</div>';
		}

		return $output;

	}

	public function render_title_html($settings) {

    $output = '';

    $deco_class = '';
    if (isset($settings['apply_decoration_to']) && $settings['apply_decoration_to'] == 'title') {
        $deco_class = 'ndxstudio-heading-deco-wrapper';
    }

    if (isset($settings['title']) && !empty($settings['title'])) {

        $output .= '<' . esc_attr($settings['title_tag']) . ' class="ndxstudio-heading-title-wrapper ndxstudio-heading-align-' . $settings['title_vertical_align'] . ' ' . esc_attr($deco_class) . '">';
            $output .= '<span class="ndxstudio-heading-title">';

                if (isset($settings['apply_decoration_to']) && $settings['apply_decoration_to'] == 'title') {
                    $output .= $this->render_header_decorative_left_html($settings);
                }

                // ✅ Updated call with new parameters
                $output .= html_entity_decode(
                    $this->render_title_splitup_html(
                        $settings['title'],
                        $settings['colored_elements'] ?? '',
                        $settings['split_heading'] ?? 'false',
                        $settings['split_type'] ?? '',
                        $settings['enable_highlighted_title'] ?? '',   
                        $settings['highlighted_data'] ?? []             
                    )
                );

                if (isset($settings['apply_decoration_to']) && $settings['apply_decoration_to'] == 'title') {
                    $output .= $this->render_header_decorative_right_html($settings);
                }

            $output .= '</span>';
        $output .= '</' . esc_attr($settings['title_tag']) . '>';
    }

    return $output;
}

public function render_title_splitup_html($title, $colored_elements, $split_heading, $split_type, $enable_highlighted_title = '', $highlighted_data = array()) {
    $words   = explode(' ', $title);
    $indexes = !empty($colored_elements) ? explode(',', trim($colored_elements)) : array();
    $indexes = array_map('trim', $indexes);
    $indexes = array_filter($indexes, 'is_numeric');
    $indexes = array_map('intval', $indexes);

    $text = '';

    foreach ($words as $key => $word) {

        $pos  = $key + 1;
        $word = esc_html($word);

        if ($enable_highlighted_title === 'true' && in_array($pos, $indexes)) {

            $rotate_words = array($word, 'Design', 'Develop');

            $text .= '<span class="ndxstudio-stack-wrapper">';

            $text .= '<span class="ndxstudio-stack-inner">';

            foreach ($rotate_words as $r_word) {

				$text .= '<span class="ndxstudio-word">';

				$decoded_word = html_entity_decode($r_word, ENT_QUOTES, 'UTF-8');

				preg_match_all('/(&[^;\s]+;|.)/u', $decoded_word, $matches);
				$characters = $matches[0];

				foreach ($characters as $char) {

					if (preg_match('/^&[^;\s]+;$/', $char)) {
						$char_output = $char;
					} else {
						$char_output = esc_html($char);
					}

					$text .= '<span class="ndxstudio-split-heading-letter">' . $char_output . '</span>';
				}

				$text .= '</span>'; // word
			}

            $text .= '</span>'; // inner
            $text .= '</span> '; // wrapper
        }
		elseif ($split_type === 'letter' && $split_heading === 'true') {

			$text .= '<span class="ndxstudio-split-heading-wrapper">';
			
			$decoded_word = html_entity_decode($word, ENT_QUOTES, 'UTF-8');

			$characters = function_exists('mb_str_split')
				? mb_str_split($decoded_word)
				: str_split($decoded_word);
			$delay = 0.00;
			foreach ($characters as $char) {
				// ✅ Preserve & correctly
				$char_output = ($char === '&') ? '&amp;' : esc_html($char);
				$text .= '<span class="ndxstudio-split-heading-letter" style="animation-delay: ' . number_format((float) $delay, 2) . 's;">' . $char_output . '</span>';
				$delay += 0.03;
			}

			$text .= '</span> ';
		}

        // ✅ COLORED WORDS
        elseif (in_array($pos, $indexes)) {
            $text .= '<span class="ndxstudio-heading-colored-elements">' . $word . '</span> ';
        }

        // ✅ PLAIN TEXT
        else {
            $text .= $word . ' ';
        }
    }

    return trim($text);
}

	public function render_subtitle_html($settings) {

		$output = '';

		$deco_class = '';
		if(isset($settings['apply_decoration_to']) && $settings['apply_decoration_to'] == 'subtitle') {
			$deco_class = 'ndxstudio-heading-deco-wrapper';
		}

		if(isset($settings['subtitle']) && !empty($settings['subtitle'])) {
			$output .= '<div class="ndxstudio-heading-subtitle-wrapper ndxstudio-heading-align-'.$settings['subtitle_vertical_align'].' '.esc_attr($deco_class).'">';
				$output .= '<span class="ndxstudio-heading-subtitle">';
					if(isset($settings['apply_decoration_to']) && $settings['apply_decoration_to'] == 'subtitle') {
						$output .= $this->render_header_decorative_left_html($settings);
					}
					$output .= $settings['subtitle'];
					if(isset($settings['apply_decoration_to']) && $settings['apply_decoration_to'] == 'subtitle') {
						$output .= $this->render_header_decorative_right_html($settings);
					}
				$output .= '</span>';
			$output .= '</div>';
		}

		return $output;

	}

	public function render_background_text_html($settings) {

		$output = '';

		if(isset($settings['background_text']) && !empty($settings['background_text'])) {
			$output .= '<div class="ndxstudio-heading-background-text-wrapper">';
				$output .= '<div class="ndxstudio-heading-background-text">';
					$output .= $settings['background_text'];
				$output .= '</div>';
			$output .= '</div>';
		}

		return $output;

	}

	public function render_header_decorative_left_html($settings) {

		$output = '';

		if(($settings['header_media_type'] == 'icon' && isset($settings['header_icon']['value'])) || ($settings['header_media_type'] == 'image' && isset($settings['header_image']['url'])) || (isset($settings['header_show_line']) && $settings['header_show_line'] == 'true' && ($settings['header_decorative_elements_line_align'] == 'before-title' || $settings['header_decorative_elements_line_align'] == 'before-after-title'))) {

			$output .= '<span class="ndxstudio-heading-deco-inner ndxstudio-left-part">';

				if(isset($settings['header_show_line']) && $settings['header_show_line'] == 'true') {
					if(isset($settings['header_decorative_elements_line_align']) && ($settings['header_decorative_elements_line_align'] == 'before-title' || $settings['header_decorative_elements_line_align'] == 'before-after-title')) {
						$output .= '<span class="ndxstudio-heading-deco-line"></span>';
					}
				}
				if(isset($settings['header_decorative_elements_image_align']) && ($settings['header_decorative_elements_image_align'] == 'before-title' || $settings['header_decorative_elements_image_align'] == 'before-after-title')) {
					$output .= $this->render_header_media_image_html($settings);
				}
				if(isset($settings['header_decorative_elements_icon_align']) && ($settings['header_decorative_elements_icon_align'] == 'before-title' || $settings['header_decorative_elements_icon_align'] == 'before-after-title')) {
					$output .= $this->render_header_media_icon_html($settings);
				}

			$output .= '</span>';

		}

		return $output;

	}

	public function render_header_decorative_right_html($settings) {

		$output = '';

		if(($settings['header_media_type'] == 'icon' && isset($settings['header_icon']['value'])) || ($settings['header_media_type'] == 'image' && isset($settings['header_image']['url'])) || (isset($settings['header_show_line']) && $settings['header_show_line'] == 'true' && ($settings['header_decorative_elements_line_align'] == 'after-title' || $settings['header_decorative_elements_line_align'] == 'before-after-title'))) {

			$output .= '<span class="ndxstudio-heading-deco-inner ndxstudio-right-part">';

				if(isset($settings['header_decorative_elements_icon_align']) && ($settings['header_decorative_elements_icon_align'] == 'after-title' || $settings['header_decorative_elements_icon_align'] == 'before-after-title')) {
					$output .= $this->render_header_media_icon_html($settings);
				}
				if(isset($settings['header_decorative_elements_image_align']) && ($settings['header_decorative_elements_image_align'] == 'after-title' || $settings['header_decorative_elements_image_align'] == 'before-after-title')) {
					$output .= $this->render_header_media_image_html($settings);
				}
				if(isset($settings['header_show_line']) && $settings['header_show_line'] == 'true') {
					if(isset($settings['header_decorative_elements_line_align']) && ($settings['header_decorative_elements_line_align'] == 'after-title' || $settings['header_decorative_elements_line_align'] == 'before-after-title')) {
						$output .= '<span class="ndxstudio-heading-deco-line"></span>';
					}
				}

			$output .= '</span>';

		}

		return $output;

	}

	public function render_header_media_icon_html($settings) {

		$output = '';

		if($settings['header_media_type'] == 'icon' && isset($settings['header_icon']) && !empty($settings['header_icon']['value'])) {
			$output .= '<span class="ndxstudio-heading-deco-icon">';
				$output .= $this->render_icon($settings['header_icon']);
			$output .= '</span>';
		}

		return $output;

	}

	public function render_header_media_image_html($settings) {

		$output = '';

		if($settings['header_media_type'] == 'image' && isset($settings['header_image']) && !empty($settings['header_image']['url'])) {
			$output .= '<span class="ndxstudio-heading-deco-image">';
				$output .= '<span><img src="'.esc_url($settings['header_image']['url']).'" alt=""></span>';
			$output .= '</span>';
		}

		return $output;

	}

	public function render_content_html($settings) {

		$output = '';

		if(isset($settings['content']) && !empty($settings['content'])) {
			$output .= '<div class="ndxstudio-heading-content-wrapper">';
				$output .= $settings['content'];
			$output .= '</div>';
		}

		return $output;

	}

	public function render_separator_html($settings) {

		$output = '';

		if(isset($settings['separator_type']) && $settings['separator_type'] != '') {
			$output .= '<div class="ndxstudio-heading-separator-wrapper">';
				if($settings['separator_type'] == 'line') {
					$output .= '<div class="ndxstudio-heading-separator with-line">';
						$output .= '<div class="ndxstudio-separator-line"></div>';
					$output .= '</div>';
				}
				if($settings['separator_type'] == 'icon_n_line') {
					$output .= '<div class="ndxstudio-heading-separator with-icon with-line">';
						$output .= '<div class="ndxstudio-separator-line ndxstudio-left-part"></div>';
						$output .= $this->render_icon($settings['separator_icon']);
						$output .= '<div class="ndxstudio-separator-line ndxstudio-right-part"></div>';
					$output .= '</div>';
				}
			$output .= '</div>';
		}

		return $output;

	}

}

if( !function_exists( 'ndxstudio_widget_base_heading' ) ) {
    function ndxstudio_widget_base_heading() {
		/* if(class_exists('NdxstudioElementorProAddon') && class_exists('Ndxstudio_Pro_Widget_Base_Heading')) {
        	return Ndxstudio_Pro_Widget_Base_Heading::instance();
		} else { */
			return Ndxstudio_Widget_Base_Heading::instance();
		//}
    }
}