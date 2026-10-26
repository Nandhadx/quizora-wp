<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'QuizoraPlusCustomizer' ) ) {
    class QuizoraPlusCustomizer {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {
            /**
             * Before Hook
             */
            do_action( 'quizora_plus_before_fw_customizer_load' );

                add_action( 'customize_controls_enqueue_scripts', array( $this, 'enqueue_scripts') );
                add_filter( 'customize_previewable_devices', array( $this, 'previewable_devices' ) );

                add_action( 'customize_register', array( $this, 'extend_panels' ), 5 );
                add_action( 'customize_register', array( $this, 'extend_sections' ), 5 );
                add_action( 'customize_register', array( $this, 'extend_controls' ), 10 );

            /**
             * Adter Hook
             */
            do_action( 'quizora_plus_after_fw_customizer_load' );
        }

        function enqueue_scripts() {
            wp_enqueue_style( 'quizora-plus-customizer', QUIZORA_PLUS_DIR_URL.'customizer/assets/css/customizer.css', array(), QUIZORA_PLUS_VERSION, 'all' );

            wp_enqueue_script( 'quizora-plus-customizer', QUIZORA_PLUS_DIR_URL.'customizer/assets/js/customizer.js', array(), QUIZORA_PLUS_VERSION, true );
            wp_enqueue_script( 'quizora-plus-customizer-color-picker', QUIZORA_PLUS_DIR_URL.'customizer/assets/js/wp-color-picker-alpha.js', array( 'jquery', 'wp-color-picker' ), QUIZORA_PLUS_VERSION, true );
            wp_enqueue_script( 'quizora-plus-customizer-interdependencies', QUIZORA_PLUS_DIR_URL.'customizer/assets/js/jquery.interdependencies.js', array( 'jquery' ), QUIZORA_PLUS_VERSION, true );
            wp_enqueue_script( 'quizora-plus-customizer-dependencies', QUIZORA_PLUS_DIR_URL.'customizer/assets/js/jquery.dependencies.js', array( 'quizora-plus-customizer-interdependencies' ), QUIZORA_PLUS_VERSION, true );
        }

        function previewable_devices( $devices ) {

			$devices = array(
				'desktop' => array(
					'label' => esc_html__( 'Enter desktop preview mode', 'quizora-plus'),
					'default' => true,
				),
				'tablet-landscape' => array(
					'label' => esc_html__( 'Enter tablet landscape preview mode', 'quizora-plus'),
				),
				'tablet' => array(
					'label' => esc_html__( 'Enter tablet preview mode', 'quizora-plus'),
				),
				'mobile' => array(
					'label' => esc_html__( 'Enter mobile preview mode', 'quizora-plus'),
				),
			);

            return $devices;
        }

        function extend_panels( $wp_customize ) {
            require_once QUIZORA_PLUS_DIR_PATH . 'customizer/lib/class-wp-customize-panel.php';
            $wp_customize->register_panel_type( 'Quizora_Customize_Panel' );
        }

        function extend_sections( $wp_customize ) {
            require_once QUIZORA_PLUS_DIR_PATH . 'customizer/lib/class-wp-customize-section.php';
            $wp_customize->register_panel_type( 'Quizora_Customize_Section' );
        }

        function extend_controls( $wp_customize ) {

			require QUIZORA_PLUS_DIR_PATH . 'customizer/controls/class-base-control.php';
            $wp_customize->register_control_type('Quizora_Customize_Control');

			require QUIZORA_PLUS_DIR_PATH . 'customizer/controls/separator/class-control-separator.php';
			$wp_customize->register_control_type('Quizora_Customize_Control_Separator');

			require QUIZORA_PLUS_DIR_PATH . 'customizer/controls/description/class-control-description.php';
			$wp_customize->register_control_type('Quizora_Customize_Control_Description');

			require QUIZORA_PLUS_DIR_PATH . 'customizer/controls/radio-image/class-control-radio-image.php';
			$wp_customize->register_control_type('Quizora_Customize_Control_Radio_Image');

			require QUIZORA_PLUS_DIR_PATH . 'customizer/controls/sortable/class-control-sortable.php';
			$wp_customize->register_control_type('Quizora_Customize_Control_Sortable');

			require QUIZORA_PLUS_DIR_PATH . 'customizer/controls/slider/class-control-slider.php';
			$wp_customize->register_control_type('Quizora_Customize_Control_Slider');

			require QUIZORA_PLUS_DIR_PATH . 'customizer/controls/responsive-slider/class-control-responsive-slider.php';
			$wp_customize->register_control_type('Quizora_Customize_Control_Responsive_Slider');

			require QUIZORA_PLUS_DIR_PATH . 'customizer/controls/responsive-number/class-control-responsive-number.php';
			$wp_customize->register_control_type('Quizora_Customize_Control_Responsive_Number');

			require QUIZORA_PLUS_DIR_PATH . 'customizer/controls/responsive-spacing/class-control-responsive-spacing.php';
			$wp_customize->register_control_type('Quizora_Customize_Control_Responsive_Spacing');

			require QUIZORA_PLUS_DIR_PATH . 'customizer/controls/spacing/class-control-spacing.php';
			$wp_customize->register_control_type('Quizora_Customize_Control_Spacing');

			require QUIZORA_PLUS_DIR_PATH . 'customizer/controls/color/class-control-color.php';
			$wp_customize->register_control_type('Quizora_Customize_Control_Color');

			require QUIZORA_PLUS_DIR_PATH . 'customizer/controls/background/class-control-background.php';
			$wp_customize->register_control_type('Quizora_Customize_Control_Background');

			require QUIZORA_PLUS_DIR_PATH . 'customizer/controls/typography/class-control-typography.php';
			$wp_customize->register_control_type('Quizora_Customize_Control_Typography');

			require QUIZORA_PLUS_DIR_PATH . 'customizer/controls/fontawesome/class-control-fontawesome.php';
			$wp_customize->register_control_type('Quizora_Customize_Control_Fontawesome');

			require QUIZORA_PLUS_DIR_PATH . 'customizer/controls/switch/class-control-switch.php';
			$wp_customize->register_control_type('Quizora_Customize_Control_Switch');

			require QUIZORA_PLUS_DIR_PATH . 'customizer/controls/upload/class-control-upload.php';
			$wp_customize->register_control_type('Quizora_Customize_Control_Upload');
        }
    }
}

QuizoraPlusCustomizer::instance();