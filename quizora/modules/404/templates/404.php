<?php
if (isset($enable_404message) && ($enable_404message == 1 || $enable_404message === true)) {
    $class = $notfound_style;
    $class .= (isset($notfound_darkbg) && $notfound_darkbg == 1) ? ' ndxstudio-dark-bg' : '';
    $style = '';
    $notfound_background = ! empty($notfound_background) ? 'background-image: url(' . esc_url($notfound_background) . ');' : '';
    // if (! empty($notfound_background)) {
    //     $style = 'style="' . esc_attr($notfound_background) . '"';
    // }
    echo '<div class="wrapper ' . esc_attr($class) . '" ' . $style . '>';
        echo '<div class="inner-wrapper">';
            echo '<div class="container">';
                echo '<div class="center-content-wrapper">';
                    echo '<div class="error-box-inner">';
                    if (! empty($notfound_image)) {
                        echo '<img src="' . esc_url($notfound_image) . '" alt="' . esc_attr__('404 Image', 'quizora') . '" />';
                    }

                    if (! empty($notfound_title)) {
                        echo '<h2 class="ndxstudio-404-mainTitle">' . esc_html($notfound_title) . '</h2>';
                    } else {
                        echo '<h2 class="ndxstudio-404-mainTitle">' . esc_html__('Sorry! We Can\'t Find That Page', 'quizora') . '</h2>';
                    }

                    if (! empty($notfound_subtitle)) {
                        echo '<h3 class="ndxstudio-404-title">' . esc_html($notfound_subtitle) . '</h3>';
                    } else {
                        echo '<h3 class="ndxstudio-404-title">' . esc_html__('Oops, Page Not Found', 'quizora') . '</h3>';
                    }

                    if (! empty($notfound_content)) {
                        echo '<p class="ndxstudio-404-content">' . esc_html($notfound_content) . '</p>';
                    } else {
                        echo '<p class="ndxstudio-404-content">' . esc_html__("We apologize for the inconvenience. You can use our search bar to find what you're looking for, or contact us for further assistance.", 'quizora') . '</p>';
                    }

                    echo '<a class="ndxstudio-button filled small" target="_self" href="' . esc_url(home_url('/')) . '">';
                    echo esc_html__('back to home', 'quizora');
                    echo '</a>';
                echo '</div>';
            echo '</div>';
        echo '</div>';
        echo '</div>';
    echo '</div>';
}
