<?php
$template_args['post_ID'] = $ID;
$template_args['post_Style'] = $Post_Style;
$template_args = array_merge($template_args, quizora_single_post_params());
?>

<!-- Post Header -->
<div class="post-header">
    <?php quizora_template_part('post', 'templates/' . $Post_Style . '/parts/author', '', $template_args); ?>
    <?php quizora_template_part('post', 'templates/' . $Post_Style . '/parts/date', '', $template_args); ?>
    <?php quizora_template_part('post', 'templates/' . $Post_Style . '/parts/comment', '', $template_args); ?>
</div><!-- Post Header -->
<?php quizora_template_part('post', 'templates/' . $Post_Style . '/parts/image', '', $template_args); ?>
<!-- Post Dynamic -->
<?php echo apply_filters('quizora_single_post_dynamic_template_part', quizora_get_template_part('post', 'templates/' . $Post_Style . '/parts/dynamic', '', $template_args)); ?><!-- Post Dynamic -->