<?php
	$template_args['post_ID'] = $ID;
	$template_args['post_Style'] = $Post_Style;
	$template_args = array_merge( $template_args, quizora_single_post_params() ); ?>
    <?php
    if( $template_args['enable_title'] ) :
        quizora_template_part( 'post', 'templates/post-extra/title', '', $template_args );
    endif;
    quizora_template_part( 'post', 'templates/'.$Post_Style.'/parts/author_bio', '', $template_args );
    // quizora_template_part( 'post', 'templates/post-extra/content', '', $template_args );
    ?>

    <!-- Post Meta --><!-- Post Meta -->

    <!-- Post Dynamic -->
    <?php echo apply_filters( 'quizora_single_post_dynamic_template_part', quizora_get_template_part( 'post', 'templates/'.$Post_Style.'/parts/dynamic', '', $template_args ) ); ?><!-- Post Dynamic -->