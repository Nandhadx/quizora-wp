<?php

/**
 * The template for displaying comments
 * Place this file in your theme root as comments.php
 */

if (post_password_required()) {
    return;
}
?>

<div id="comments" class="comments-area">

    <?php if (have_comments()) : ?>
        <h3 class="comments-title">
            <?php
            comments_number(
                esc_html__('No Comments', 'quizora'),
                esc_html__('Comments ( 1 )', 'quizora'),
                esc_html__('Comments ( % )', 'quizora')
            );
            ?>
        </h3>

        <?php the_comments_navigation(); ?>

        <ul class="commentlist">
            <?php
            // Custom callback for comment layout
            wp_list_comments(array(
                'avatar_size' => 150,
                'style'       => 'ul',
                'callback'    => 'quizora_comment_callback'
            ));
            ?>
        </ul>

        <?php the_comments_navigation(); ?>

    <?php endif; ?>

    <?php
    if (! comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')) :
    ?>
        <p class="nocomments"><?php esc_html_e('Comments are closed.', 'quizora'); ?></p>
    <?php endif; ?>

    <?php
    // Comment form
    comment_form(apply_filters('quizora_comment_form_args', array()));
    ?>
</div>

<?php
/**
 * Custom callback for wp_list_comments
 */
function quizora_comment_callback($comment, $args, $depth)
{
?>
    <li <?php comment_class(); ?> id="comment-<?php comment_ID(); ?>">
        <article id="div-comment-<?php comment_ID(); ?>" class="comment-body">

            <div class="comment-inner">

                <!-- Avatar -->
                <div class="comment-avatar">
                    <?php echo get_avatar($comment, 60); ?>
                </div>

                <!-- Content -->
                <div class="comment-content-wrap">

                    <!-- Top Row -->
                    <div class="comment-top">
                        <span class="comment-author">
                            <?php comment_author_link($comment); ?>
                        </span>

                        <span class="comment-date">
                            <?php echo get_comment_date('F d, Y'); ?>
                        </span>
                    </div>

                    <!-- Comment Text -->
                    <div class="comment-text">
                        <?php comment_text(); ?>
                    </div>

                    <!-- Reply -->
                    <div class="comment-reply">
                        <?php
                        comment_reply_link(array_merge($args, array(
                            'reply_text' => __('Reply', 'quizora'),
                            'depth'      => $depth,
                            'max_depth'  => $args['max_depth']
                        )));
                        ?>
                    </div>

                </div>

            </div>

        </article>
    </li>
<?php
}
