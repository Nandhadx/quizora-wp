<?php if ( ! defined( 'ABSPATH' ) ) { die; } // Cannot access pages directly.
/**
 *
 * Field: Image
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
class CSFramework_Option_Image extends CSFramework_Options {

  public function __construct( $field, $value = '', $unique = '' ) {
    parent::__construct( $field, $value, $unique );
  }

  public function output() {

    echo apply_filters( 'cs_element_before', $this->element_before() );

    $preview = '';
    $value   = $this->element_value();
    $add     = ( ! empty( $this->field['add_title'] ) ) ? $this->field['add_title'] : esc_html__( 'Add Image', 'quizora-pro' );
    $hidden  = ( empty( $value ) ) ? ' hidden' : '';

    if ( ! empty( $value ) ) {
      if ( is_numeric( $value ) ) {
        $attachment = wp_get_attachment_image_src( intval( $value ), 'thumbnail' );
        if ( is_array( $attachment ) ) {
          $preview = $attachment[0];
        }
      } elseif ( filter_var( $value, FILTER_VALIDATE_URL ) ) {
        $preview = $value;
      }
    }

    echo '<div class="cs-image-preview'. $hidden .'">';
    echo '<div class="cs-preview">';
    echo '<i class="fa fa-times cs-remove"></i>';
    if ( ! empty( $preview ) ) {
      echo '<img src="'. esc_url($preview) .'" alt="'. esc_attr__('preview', 'quizora-pro') .'" title="'. esc_attr__('preview', 'quizora-pro') .'" />';
    }
    echo '</div></div>';

    echo '<a href="#" class="button button-primary cs-add">'. esc_html( $add ) .'</a>';
    echo '<input type="text" name="'. esc_attr($this->element_name()) .'" value="'. esc_attr($this->element_value()) .'"'. quizora_html_output($this->element_class()) . $this->element_attributes() .'/>';
    
    echo apply_filters( 'cs_element_after', $this->element_after() );
  }
}
