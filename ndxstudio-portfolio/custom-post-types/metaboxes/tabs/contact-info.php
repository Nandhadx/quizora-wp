<div class="ndxstudio-custom-box">
    <label><?php echo esc_html__('Client','ndxstudio-portfolio'); ?></label>
    <?php $ndxstudio_client = get_post_meta($list_id, 'ndxstudio_client', true); ?>
    <input name="ndxstudio_client" type="text" value="<?php echo esc_attr($ndxstudio_client); ?>" />
</div>

<div class="ndxstudio-custom-box">
    <label><?php echo esc_html__('Services','ndxstudio-portfolio'); ?></label>
    <?php $ndxstudio_services = get_post_meta($list_id, 'ndxstudio_services', true); ?>
    <input name="ndxstudio_services" type="text" value="<?php echo esc_attr($ndxstudio_services); ?>" placeholder="e.g. Marketing, Consulting" />
</div>

<div class="ndxstudio-custom-box">
    <label><?php echo esc_html__('Team','ndxstudio-portfolio'); ?></label>
    <?php $ndxstudio_team = get_post_meta($list_id, 'ndxstudio_team', true); ?>
    <input name="ndxstudio_team" type="text" value="<?php echo esc_attr($ndxstudio_team); ?>" placeholder="e.g. David Johnson" />
</div>

<div class="ndxstudio-custom-box">

    <label><?php echo esc_html__('Social Details','ndxstudio-portfolio'); ?></label>
    <?php echo ndxstudio_social_details_field($list_id, 'list'); ?>

</div>