jQuery.noConflict();

jQuery(document).ready(function($){
    "use strict";

    // Color Picker
    if($('.ndxstudio-shop-color-picker-alpha').length) {
        $('.ndxstudio-shop-color-picker-alpha').wpColorPicker();
    }

     var mediaUploader;
        $('.upload_category_image_button').click(function(e) { 
            e.preventDefault();
            if (mediaUploader) {
                mediaUploader.open();
                return;
            }
            mediaUploader = wp.media.frames.file_frame = wp.media({
                title: 'Choose Image',
                button: { text: 'Choose Image' },
                multiple: false
            });
            mediaUploader.on('select', function() {
                var attachment = mediaUploader.state().get('selection').first().toJSON();
                $('#category_second_image_id').val(attachment.id);
                $('#category_second_image_preview').html('<img src="' + attachment.url + '" style="max-width:150px;" />');
            });
            mediaUploader.open();
        });

        $('.remove_category_image_button').click(function(e) {
            e.preventDefault();
            $('#category_second_image_id').val('');
            $('#category_second_image_preview').html('');
        });



         $('.upload_category_icon_button').click(function(e) { 
            e.preventDefault();
            if (mediaUploader) { mediaUploader.open(); return; }
            mediaUploader = wp.media.frames.file_frame = wp.media({
                title: 'Choose Icon',
                button: { text: 'Choose Icon' },
                multiple: false
            });
            mediaUploader.on('select', function() {
                var attachment = mediaUploader.state().get('selection').first().toJSON();
                $('#category_icon_id').val(attachment.id);
                $('#category_icon_preview').html('<img src="' + attachment.url + '" style="max-width:100px;" />');
            });
            mediaUploader.open();
        });

        $('.remove_category_icon_button').click(function(e) {
            e.preventDefault();
            $('#category_icon_id').val('');
            $('#category_icon_preview').html('');
        });



});