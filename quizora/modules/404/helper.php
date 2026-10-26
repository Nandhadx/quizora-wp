<?php
add_action('quizora_after_main_css', 'notfound_style');
function notfound_style()
{
    if (is_404()) {
        wp_enqueue_style('quizora-404', get_theme_file_uri('/modules/404/assets/css/404.css'), false, QUIZORA_THEME_VERSION, 'all');
    }
}

add_filter('quizora_add_inline_style', 'notfound_inline_style');
function notfound_inline_style($style)
{
    if (is_404()) {
        $params = quizora_404_page_params();

        if (isset($params['notfound_bg_style']) && !empty($params['notfound_bg_style'])) {
            $style .= 'body.error404 div.wrapper {' . $params['notfound_bg_style'] . '}' . "\n";
        }

        if (isset($params['notfound_bg'])) {
            $bgoptions = $params['notfound_bg'];
            $css = !empty($bgoptions['background-image']) ? 'background-image: url("' . $bgoptions['background-image'] . '");' : '';
            $css .= !empty($bgoptions['background-attachment']) ? 'background-attachment:' . $bgoptions['background-attachment'] . ';' : '';
            $css .= !empty($bgoptions['background-position']) ? 'background-position:' . $bgoptions['background-position'] . ';' : '';
            $css .= !empty($bgoptions['background-size']) ? 'background-size:' . $bgoptions['background-size'] . ';' : '';
            $css .= !empty($bgoptions['background-repeat']) ? 'background-repeat:' . $bgoptions['background-repeat'] . ';' : '';
            $css .= !empty($bgoptions['background-color']) ? 'background-color:' . $bgoptions['background-color'] . ';' : '';

            if (!empty($css)) {
                $style .= 'body.error404 div.wrapper {' . $css . '}' . "\n";
            }
        }
    }
    return $style;
}

function quizora_404_page_params()
{
    $params = array(
        'enable_404message' => 1,
        'notfound_style'    => 'type1',
        'notfound_darkbg'   => 0,
        'notfound_bg' => array(
            'background-image'      => '',
            'background-attachment' => 'inherit',
            'background-position'   => 'center center',
            'background-size'       => 'cover',
            'background-repeat'     => 'repeat',
            'background-color'      => ''
        ),
        'notfound_image'    => QUIZORA_ROOT_URI . '/assets/images/404-img.png',
        'notfound_title'    => esc_html__("Sorry! We Can't Find That Page", 'quizora'),
        'notfound_content'     => esc_html__('This page may have been moved, renamed, or is no longer available.', 'quizora'),
        'notfound_bg_style' => 'background-color:var(--ndxstudioBodyBGColor);'
    );

    return apply_filters('quizora_404_page_params', $params);
}
