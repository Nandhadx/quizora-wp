<?php

namespace QuizoraElementor\Widgets;
use QuizoraElementor\Widgets\Quizora_Shop_Widget_Product_Summary;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;


class Quizora_Shop_Widget_Product_Summary_Extend extends Quizora_Shop_Widget_Product_Summary {

	function dynamic_register_controls() {

		$this->start_controls_section( 'product_summary_extend_section', array(
			'label' => esc_html__( 'Social Options', 'quizora-pro' ),
		) );

			$this->add_control( 'share_follow_type', array(
				'label'   => esc_html__( 'Share / Follow Type', 'quizora-pro' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'share',
				'options' => array(
					''       => esc_html__('None', 'quizora-pro'),
					'share'  => esc_html__('Share', 'quizora-pro'),
					'follow' => esc_html__('Follow', 'quizora-pro'),
				),
				'description' => esc_html__( 'Choose between Share / Follow you would like to use.', 'quizora-pro' ),
			) );

			$this->add_control( 'social_icon_style', array(
				'label'   => esc_html__( 'Social Icon Style', 'quizora-pro' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => array(
					'simple'        => esc_html__( 'Simple', 'quizora-pro' ),
					'bgfill'        => esc_html__( 'BG Fill', 'quizora-pro' ),
					'brdrfill'      => esc_html__( 'Border Fill', 'quizora-pro' ),
					'skin-bgfill'   => esc_html__( 'Skin BG Fill', 'quizora-pro' ),
					'skin-brdrfill' => esc_html__( 'Skin Border Fill', 'quizora-pro' ),
				),
				'description' => esc_html__( 'This option is applicable for all buttons used in product summary.', 'quizora-pro' ),
				'condition'   => array( 'share_follow_type' => array ('share', 'follow') )
			) );

			$this->add_control( 'social_icon_radius', array(
				'label'   => esc_html__( 'Social Icon Radius', 'quizora-pro' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => array(
					'square'  => esc_html__( 'Square', 'quizora-pro' ),
					'rounded' => esc_html__( 'Rounded', 'quizora-pro' ),
					'circle'  => esc_html__( 'Circle', 'quizora-pro' ),
				),
				'condition'   => array(
					'social_icon_style' => array ('bgfill', 'brdrfill', 'skin-bgfill', 'skin-brdrfill'),
					'share_follow_type' => array ('share', 'follow')
				),
			) );

			$this->add_control( 'social_icon_inline_alignment', array(
				'label'        => esc_html__( 'Social Icon Inline Alignment', 'quizora-pro' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'yes', 'quizora-pro' ),
				'label_off'    => esc_html__( 'no', 'quizora-pro' ),
				'default'      => '',
				'return_value' => 'true',
				'description'  => esc_html__( 'This option is applicable for all buttons used in product summary.', 'quizora-pro' ),
				'condition'   => array( 'share_follow_type' => array ('share', 'follow') )
			) );

		$this->end_controls_section();

	}

}