<div class="ndxstudio-custom-box">

    <label><?php echo esc_html__('Add Images','ndxstudio-portfolio'); ?></label>
    <?php echo ndxstudio_listing_upload_media_field($list_id); ?>

    <div class="ndxstudio-note">
        <?php echo sprintf( esc_html__('Add images for your %1$s here.','ndxstudio-portfolio'), strtolower($listing_singular_label) ); ?>
    </div>

</div>