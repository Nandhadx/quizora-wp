<div class="ndxstudio-custom-box">

    <label><?php echo esc_html__('Page Template','ndxstudio-portfolio'); ?></label>
    <?php echo ndxstudio_listing_page_template_field($list_id, true); ?>

</div>

<?php
if((int)$author_id == (int)$user_id) {
    ?>
    <div class="ndxstudio-custom-box">
        <label><?php echo esc_html__('Featured Item','ndxstudio-portfolio'); ?></label>
        <?php
        $ndxstudio_featured_item = get_post_meta($list_id, 'ndxstudio_featured_item', true);
        $switchclass = ($ndxstudio_featured_item == 'true') ? 'checkbox-switch-on' : 'checkbox-switch-off';
        $checked = ($ndxstudio_featured_item == 'true') ? ' checked="checked"' : '';
        ?>
        <div data-for="ndxstudio_featured_item" class="ndxstudio-checkbox-switch <?php echo esc_attr( $switchclass );?>"></div>
        <input id="ndxstudio_featured_item" class="hidden" type="checkbox" name="ndxstudio_featured_item" value="true" <?php echo esc_attr( $checked );?> />
        <div class="ndxstudio-note"> <?php echo esc_html__('If you like to set this item as featured, choose "Yes"','ndxstudio-portfolio'); ?> </div>
    </div>
    <?php
}
?>

<div class="ndxstudio-custom-box">

    <label><?php echo esc_html__('Excerpt Title','ndxstudio-portfolio'); ?></label>
    <?php $ndxstudio_excerpt_title = get_post_meta($list_id, 'ndxstudio_excerpt_title', true); ?>
    <input name="ndxstudio_excerpt_title" type="text" value="<?php echo esc_attr( $ndxstudio_excerpt_title );?>" class="ndxstudio-except-title" />
    <div class="ndxstudio-note"><?php echo sprintf( esc_html__('Add Excerpt title for your %1$s here.','ndxstudio-portfolio'), strtolower($listing_singular_label) ); ?> </div>

</div>

<div class="ndxstudio-custom-box">
    <label><?php echo esc_html__('Select Icon','ndxstudio-portfolio'); ?></label>
    <?php 
    $ndxstudio_icon_id  = get_post_meta($list_id, 'ndxstudio_icon_id', true);
    $ndxstudio_icon_url = $ndxstudio_icon_id ? wp_get_attachment_url($ndxstudio_icon_id) : '';
    ?>
    <div class="ndxstudio-icon-media-wrapper">
        <div class="ndxstudio-icon-preview">
            <?php if($ndxstudio_icon_url): ?>
                <img src="<?php echo esc_url($ndxstudio_icon_url); ?>" style="max-width:60px;" />
            <?php endif; ?>
        </div>
        <input type="hidden" name="ndxstudio_icon_id" class="ndxstudio-icon-id" value="<?php echo esc_attr($ndxstudio_icon_id); ?>" />
        <button type="button" class="button ndxstudio-upload-icon">
            <?php echo esc_html__('Select Icon','ndxstudio-portfolio'); ?>
        </button>
        <button type="button" class="button ndxstudio-remove-icon">
            <?php echo esc_html__('Remove','ndxstudio-portfolio'); ?>
        </button>
    </div>
    <div class="ndxstudio-note">
        <?php echo esc_html__('Upload or choose an icon from media library','ndxstudio-portfolio'); ?>
    </div>
</div>