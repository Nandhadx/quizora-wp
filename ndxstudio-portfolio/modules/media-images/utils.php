<?php

// Dashboard Media Field
if(!function_exists('ndxstudio_listing_upload_media_field')) {
    function ndxstudio_listing_upload_media_field($item_id) {

        $output = '';

        $ndxstudio_media_images_ids = $ndxstudio_media_images_titles = array ();
        $ndxstudio_featured_image_id = -1;
        if($item_id > 0) {
            $ndxstudio_media_images_ids    = get_post_meta($item_id, 'ndxstudio_media_images_ids', true);
            $ndxstudio_media_images_titles = get_post_meta($item_id, 'ndxstudio_media_images_titles', true);
            $ndxstudio_featured_image_id   = get_post_thumbnail_id($item_id);
        }

        $output .= '<div class="ndxstudio-upload-media-items-container">';

            if(is_array($ndxstudio_media_images_ids) && !empty($ndxstudio_media_images_ids)) {

                $output .= '<div class="ndxstudio-upload-media-items-holder">';
                    $output .= '<ul class="ndxstudio-upload-media-items">';

                        $i = 0;
                        foreach($ndxstudio_media_images_ids as $ndxstudio_media_attachments_id) {
                            if($ndxstudio_media_attachments_id != '') {
                                $ndxstudio_media_title = '';
                                if(isset($ndxstudio_media_images_titles[$i])) {
                                    $ndxstudio_media_title = $ndxstudio_media_images_titles[$i];
                                }
                                $thumbnail_url = wp_get_attachment_image_src($ndxstudio_media_attachments_id, 'thumbnail');
                                $featured_item_class = 'far fa-user';
                                if($ndxstudio_featured_image_id == $ndxstudio_media_attachments_id) {
                                    $featured_item_class = 'fa fa-user';
                                }
                                $output .= '<li>
                                                <img src="'.esc_url($thumbnail_url[0]).'" title="'.esc_attr__('Media Title','ndxstudio-portfolio').'" all="'.esc_attr__('Media Title','ndxstudio-portfolio').'" />
                                                <input name="ndxstudio_media_attachment_ids[]" type="hidden" class="uploadfieldid hidden" readonly value="'.esc_attr( $ndxstudio_media_attachments_id ).'"/>
                                                <input name="ndxstudio_media_attachment_titles[]" type="text" class="media-attachment-titles" value="'.esc_attr( $ndxstudio_media_title ).'"/>
                                                <span class="ndxstudio-remove-media-item"><span class="fas fa-times"></span></span>
                                                <span class="ndxstudio-featured-media-item"><span class="'.esc_attr( $featured_item_class ).'"></span></span>
                                            </li>';
                                $i++;
                            }
                        }

                    $output .= '</ul>';
                $output .= '</div>';

            }

            $output .= '<input type="hidden" value="'.esc_attr($ndxstudio_featured_image_id).'" name="ndxstudio_featured_image_id" id="ndxstudio_featured_image_id" />';

            $output .= '<input type="button" value="'.esc_html__('Upload Media','ndxstudio-portfolio').'" class="ndxstudio-upload-media-item-button multiple" />';
            $output .= '<input type="button" value="'.esc_html__('Remove Media','ndxstudio-portfolio').'" class="ndxstudio-upload-media-item-reset" />';

        $output .= '</div>';

        return $output;

    }
}

?>