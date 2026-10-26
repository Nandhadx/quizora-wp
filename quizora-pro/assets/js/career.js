jQuery(document).ready(($) => {
    $("#carecrew-career-settings-form").on("submit", function (e) {
        e.preventDefault();

        const form = $(this);
        const submitButton = form.find('input[type="submit"]');

        submitButton.prop("disabled", true).val("Saving...");

        const formData = {
            action: "save_career_settings",
            _wpnonce: quizora_career_urls.nonce,
            _carecrew_career_settings: {
                count: form.find("#career_count").val(),
                layout: form.find("#career_layout").val(),
                currency: form.find("#currency_symbol").val(),
                custom_symbol: form.find("#custom_currency_symbol").val() || ''
            }
        };

        $.ajax({
            url: quizora_career_urls.ajaxurl,
            type: "POST",
            data: formData,
            dataType: "json",
            success: (response) => {
                $(".notice").remove();
                if (response.success) {
                    $('<div class="notice notice-success is-dismissible"><p>' + response.data + '</p></div>')
                        .insertAfter(".wrap h1");
                } else {
                    $('<div class="notice notice-error is-dismissible"><p>' + (response.data || 'Error occurred') + '</p></div>')
                        .insertAfter(".wrap h1");
                }
            },
            error: (xhr, status, error) => {
                $(".notice").remove();
                $('<div class="notice notice-error is-dismissible"><p>Network error occurred. Please try again.</p></div>')
                    .insertAfter(".wrap h1");
            },
            complete: () => {
                submitButton.prop("disabled", false).val("Save Settings");
                setTimeout(() => { $(".notice").fadeOut(); }, 5000);
            }
        });
    });

    $('#currency_symbol').on('change', function () {
        if ($(this).val() === 'custom') {
            $('#custom_currency_wrap').show();
        } else {
            $('#custom_currency_wrap').hide();
        }
    });

    // Trigger change on page load to set initial state
    $('#currency_symbol').trigger('change');
});
jQuery(document).ready(($) => {

    function createImagePreview($input) {
        $input.nextAll('.cs-image-preview').remove();

        const url = $input.val().trim();
        if (url !== '') {
            const $previewDiv = $('<div class="cs-image-preview" style="margin-top:10px;"></div>');
            const $img = $('<img>', {
                src: url,
                style: 'max-width:100px; max-height:100px; display:block; margin-top:5px; border:1px solid #ccc;'
            });
            $previewDiv.append($img);

            // Insert after input
            $input.after($previewDiv);
        }
    }

    $('input[name*="[feature_icon]"], input[name*="[feature_image]"], input[name*="[career_icon]"]').each(function () {
        createImagePreview($(this));
    });

    // Detect change in input values
    $(document).on('input change', 'input[name*="[feature_icon]"], input[name*="[feature_image]"], input[name*="[career_icon]"]', function () {
        createImagePreview($(this));
    });

    // Handle WP Media uploader
    $(document).on('click', '.cs-add', function (e) {
        e.preventDefault();

        const button = $(this);
        const $input = button.siblings('input[type="text"]');

        const frame = wp.media({
            title: button.data('frame-title') || 'Upload Image',
            button: { text: button.data('insert-title') || 'Use Image' },
            multiple: false
        });

        frame.on('select', function () {
            const attachment = frame.state().get('selection').first().toJSON();
            $input.val(attachment.url).trigger('change'); // triggers preview
        });

        frame.open();
    });

});