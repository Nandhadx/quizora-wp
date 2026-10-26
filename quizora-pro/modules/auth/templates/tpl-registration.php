<?php get_header(); ?>

<?php
    /*Template Name: Registration Page Template */
?>

<div class="container">
    <div class="quizora-custom-auth-column dt-sc-full-width  ndxstudio-registration-form">
        <div class="quizora-custom-auth-sc-border-title"> <h2><span><?php esc_html_e('Register Form', 'quizora-pro');?></span> </h2></div>
        <p> <strong><?php esc_html_e('Do not have an account?', 'quizora-pro');?></strong> </p>
        <div class="quizora-custom-auth-register-alert"></div>

        <?php if ( !is_user_logged_in() && !isset($_GET['profileupdate']) ) { ?>

        <form name="loginform" id="loginform" method="post">

            <p>
                <input type="text" name="first_name"  id="first_name" class="input" value="" size="20" required="required" placeholder="<?php esc_html_e('Firstname *', 'quizora-pro');?>" />
            </p>
            <p>
                <input type="text" name="last_name" id="last_name"  class="input" value="" size="20" placeholder="<?php esc_html_e('Lastname', 'quizora-pro');?>" />
            </p>
            <p>
                <input type="text" name="user_name" id="user_name"  class="input" value="" size="20" required="required" placeholder="<?php esc_html_e('Username *', 'quizora-pro');?>" />
            </p>
            <p>
                <input type="email" name="user_email" id="user_email"  class="input" value="" size="20" required="required" placeholder="<?php esc_html_e('Email Id *', 'quizora-pro');?>" />
            </p>
            <p>
                <input type="password" name="password" id="password"  class="input" value="" size="20" required="required" placeholder="<?php esc_html_e('Password *', 'quizora-pro');?>" />
            </p>
            <p>
                <input type="password" name="cpassword" id="cpassword"  class="input" value="" size="20" required="required" placeholder="<?php esc_html_e('Confirm Password *', 'quizora-pro');?>"/>
                <span class="password-alert"></span>
            </p>
            
            <input type="hidden" id="register_nonce" name="register_nonce" value="<?php echo esc_attr(wp_create_nonce('user_register_action')); ?>" />

            <?php do_action( 'anr_captcha_form_field' ); ?>
            <p> <?php  echo apply_filters('dt_sc_reg_form_elements', '', array () ); ?> </p>
            <p class="submit">
                <input type="submit" class="button-primary quizora-custom-auth-register-button" id="quizora-custom-auth-register-button" value="<?php esc_attr_e('Register', 'quizora-pro');?>" />
            </p>
            <p>
                <?php echo esc_html__('Already have an account.?', 'quizora-pro'); ?> 
                <a href="#" title=<?php echo esc_html__('Login', 'quizora-pro'); ?> class="quizora-pro-login-link" onclick="return false"><?php echo esc_html__('Login', 'quizora-pro'); ?></a>
            </p>
        </form>

        <?php } ?>

        <?php if ( is_user_logged_in() && isset($_GET['profileupdate']) && $_GET['profileupdate'] == '1' ) : 
            
        ?>

        <form id="quizora-fb-update-form">
            
            <div class="quizora-fb-update-alert"></div>
            <label for="quizora-fb-first-name"><?php echo esc_html__('First Name', 'quizora-pro'); ?></label>
            <input type="text" id="quizora-fb-first-name" name="first_name" required>

            <label for="quizora-fb-last-name"><?php echo esc_html__('Last Name', 'quizora-pro'); ?></label>
            <input type="text" id="quizora-fb-last-name" name="last_name" required>

            <label for="quizora-fb-email"><?php echo esc_html__('Email', 'quizora-pro'); ?></label>
            <input type="email" id="quizora-fb-email" name="email" required>

            <button type="submit"><?php echo esc_html__('Update Profile', 'quizora-pro'); ?></button>
        </form>

        <?php endif; ?>

    </div><!-- Registration Form End -->
</div>

<?php get_footer(); ?>