<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="<?php echo esc_attr( get_bloginfo( 'description' ) ); ?>">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <link rel="canonical" href="<?php echo esc_url( home_url( add_query_arg( null, null ) ) ); ?>">

    <?php if ( is_singular() && pings_open() ) { ?>
		<link rel="pingback" href="<?php echo esc_url( get_bloginfo( 'pingback_url' ) ); ?>">
	<?php } ?>

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php
        wp_body_open();

        // Hook to add additional content after body tag open.
        do_action( 'quizora_hook_top' ); ?>

    <a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'quizora' ); ?></a>

    <?php
        /**
         * Hook before smooth-wrapper
         */
        do_action( 'quizora_before_smooth_wrapper' );
    ?>

    <!-- **Wrapper** -->
    <div class="wrapper">

        <!-- ** Inner Wrapper ** -->
        <div class="inner-wrapper">

            <?php do_action( 'quizora_hook_content_before' ); ?>

            <!-- ** Header Wrapper ** -->
            <div id="header-wrapper" class="<?php echo esc_attr( quizora_get_header_wrapper_classes() ); ?>">

                <?php
                    // Get current page ID
                    $page_id = get_queried_object_id();

                    // Get slider settings
                    $slider_settings = get_post_meta( $page_id, '_quizora_slider_settings', true );
                    $slider_position = isset( $slider_settings['position'] ) ? $slider_settings['position'] : 'header-top-relative';

                    if ( $slider_position === 'bottom-header' ) {
                        echo '<!-- ** Slider ** -->';
                        do_action( 'quizora_slider' );
                        echo '<!-- ** Slider End ** -->';

                        echo '<!-- ** Header ** -->';
                        do_action( 'quizora_header' );
                        echo '<!-- ** Header - End ** -->';
                    } else {
                        echo '<!-- ** Header ** -->';
                        do_action( 'quizora_header' );
                        echo '<!-- ** Header - End ** -->';

                        echo '<!-- ** Slider ** -->';
                        do_action( 'quizora_slider' );
                        echo '<!-- ** Slider End ** -->';
                    }
                ?>

                <!-- ** Breadcrumb ** -->
                    <?php do_action( 'quizora_breadcrumb' ); ?>
                <!-- ** Breadcrumb End ** -->

            </div><!-- ** Header Wrapper - End ** -->

            <!-- **Main** -->
            <div id="main">

                <?php do_action( 'quizora_hook_container_before' ); ?>

                <?php
                if(is_page_template('elementor_header_footer')) {
                    $class = 'ndxstudio-elementor-container-fluid';
                } else {
                    $class = 'container';
                }
                ?>
                <!-- ** Container ** -->
                <div class="<?php echo esc_attr($class); ?>">
                    <?php do_action( 'quizora_hook_sections_before' ); ?>