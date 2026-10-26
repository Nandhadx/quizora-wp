<?php
/**
 * Header Side Navigation Template
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>

<div class="quizora-sidenav-content ndxstudio-dark-bg">
    
    <!-- Logo -->
    <div class="quizora-sidenav-logo">
         <a href="<?php echo esc_url( home_url('/') );?>" title="<?php esc_attr(bloginfo('title')); ?>"><?php echo quizora_get_header_logo();?></a>
    </div>

    <!-- Navigation Menu -->
    <nav class="quizora-sidenav-menu">
        <?php
        // Get saved meta
        $settings = get_post_meta( get_the_ID(), '_quizora_headernav_settings', true );
        $menu_id  = isset( $settings['sidenav_menu'] ) ? (int) $settings['sidenav_menu'] : 0;

        if ( $menu_id > 0 ) {
            $navigation = wp_nav_menu( array(
                'menu'            => $menu_id,
                'container_class' => 'hamburger-menu-container',
                'items_wrap'      => '<ul id="%1$s" data-menu="'.esc_attr($menu_id).'">  %3$s </ul>',
                'menu_class'      => 'ndxstudio-primary-nav ',
                'link_before'     => '<span data-text="%1$s">',
                'link_after'      => '</span>',
                'walker'          => new Quizora_Walker_Nav_Menu,
                'echo'            => false
            ) );

            echo '<div class="ndxstudio-hamburger-header-menu"  id="menuToggleNav" data-menu="'.esc_attr( $menu_id ).'">';
            echo '<input type="checkbox" />
                        <div class="ndxstudio-trigger-item">
                            <i>
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 100 100" style="enable-background:new 0 0 100 100;" xml:space="preserve">
                                <path class="line line1" d="M20,29h60c0,0,14.5-0.2,14.5,37.7c0,11.3-3.6,15-9.3,15C79.6,81.7,75,75,75,75L25,25"></path>
                                <path class="line line2" d="M20,50h60"></path>
                                <path class="line line3" d="M20,71h60c0,0,14.5,0.2,14.5-37.7c0-11.3-3.6-15-9.3-15C79.6,18.3,75,25,75,25L25,75"></path>
                                </svg>
                            </i>
                        </div>';
                echo $navigation;


            echo '</div>';

        } else {
            echo '<p>' . esc_html__( 'No menu assigned. Please choose one in the page settings.', 'quizora-pro' ) . '</p>';
        }
        ?>
    </nav>

    <!-- Social Icons -->
    <div class="quizora-sidenav-social">
        <?php
        
        echo '<ul class="social-icons">';
        echo '<li><a href="https://facebook.com" target="_blank"><i class="ndxstudioicon-facebook"></i></a></li>';
        echo '<li><a href="https://instagram.com" target="_blank"><i class="ndxstudioicon-instagram"></i></a></li>';
        echo '<li><a href="https://x.com" target="_blank"><i class="ndxstudio-icon-ext-x-icon"></i></a></li>';
        echo '<li><a href="https://linkedin.com" target="_blank"><i class="ndxstudioicon-linkedin"></i></a></li>';
        echo '</ul>';
       
        ?>
    </div>

</div>
