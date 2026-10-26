<?php

# Elementor template list
if(!function_exists('quizora_elementor_page_list')) {
    function quizora_elementor_page_list(){
        $pagelist = get_posts(array(
            'post_type' => 'elementor_library',
            'showposts' => 999,
        ));

        $options[''] = esc_html__('None', 'quizora-shop');
        if ( ! empty( $pagelist ) && ! is_wp_error( $pagelist ) ){
            foreach ( $pagelist as $post ) {
                $options[ $post->ID ] = esc_html( $post->post_title );
            }
            return $options;
        }
    }
}

/**
 * Force add Back to Shop button on Empty Cart (works even if template overridden)
 */
function ndxstudio_force_back_to_shop_button_on_empty_cart( $content ) {

    if ( ! is_cart() ) {
        return $content;
    }

    if ( ! WC()->cart || ! WC()->cart->is_empty() ) {
        return $content;
    }

    $shop_url = wc_get_page_permalink( 'shop' );

    $button  = '<div class="ndxstudio-back-to-shop-wrapper" >';
        $button .= '<a class="button wc-backward ndxstudio-back-to-shop" href="' . esc_url( $shop_url ) . '">';
            $button .= esc_html__( 'Back to Shop', 'quizora-shop' );
        $button .= '</a>';
    $button .= '</div>';

    return $content . $button;

}
add_filter( 'the_content', 'ndxstudio_force_back_to_shop_button_on_empty_cart', 20 );