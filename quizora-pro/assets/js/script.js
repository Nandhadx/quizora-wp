jQuery(document).ready(($) => {
    $("#quizora-settings-form").on("submit", function (e) {
        e.preventDefault();

        const form = $(this);
        const submitButton = form.find('input[type="submit"]');

        submitButton.prop("disabled", true).val("Saving...");

        const formData = {
            action: "save_service_settings",
            security: quizora_urls.wpnonce,
            _quizora_service_settings: {
                count: form.find("#service_count").val(),
                layout: form.find("#service_layout").val(),
                service_default_one: form.find("#service_default_one").val(),
                currency: form.find("#currency_symbol").val()
            }
        };

        console.log("Form data being sent:", formData);

        $.ajax({
            url: quizora_urls.ajaxurl,
            type: "POST",
            data: formData,
            dataType: "json",
            success: (response) => {
                console.log("Response received:", response);

                $(".notice").remove();

                if (response.success) {
                    $('<div class="notice notice-success is-dismissible"><p>Settings saved successfully!</p></div>')
                        .insertAfter(".wrap h1");
                } else {
                    const errorMsg = response.data || "Unknown error occurred.";
                    $('<div class="notice notice-error is-dismissible"><p>Error: ' + errorMsg + '</p></div>')
                        .insertAfter(".wrap h1");
                }
            },
            error: (xhr, status, error) => {
                console.error("AJAX Error:", {
                    status: status,
                    error: error,
                    response: xhr.responseText,
                });

                $(".notice").remove();

                $('<div class="notice notice-error is-dismissible"><p>Network error occurred. Please try again.</p></div>')
                    .insertAfter(".wrap h1");
            },
            complete: () => {
                submitButton.prop("disabled", false).val("Save Settings");

                setTimeout(() => {
                    $(".notice").fadeOut();
                }, 5000);
            },
        });
    });

    $('#currency_symbol').on('change', function () {
        if ($(this).val() === 'custom') {
            $('#custom_currency_wrap').show();
        } else {
            $('#custom_currency_wrap').hide();
        }
    });
});
jQuery(document).ready(($) => {

    function createImagePreview($input) {
        $input.nextAll('.cs-image-preview').remove();

        const url = $input.val().trim();
        if (!url) return;

        const ext = url.split('.').pop().toLowerCase();
        const $previewDiv = $('<div class="cs-image-preview" style="margin-top:10px;"></div>');

        if (ext === 'svg') {
            $.get(url, function (data) {
                const svgHTML = new XMLSerializer().serializeToString(data.documentElement);
                $previewDiv.html('<div style="width:80px;height:80px;overflow:hidden;">' + svgHTML + '</div>');
                $input.after($previewDiv);
            }).fail(() => {
                $previewDiv.html('<span style="color:red;">Failed to load SVG</span>');
                $input.after($previewDiv);
            });
        } else {
            const $img = $('<img>', {
                src: url,
                style: 'width:80px;height:80px;object-fit:contain;display:block;margin-top:5px;border:1px solid #ccc;'
            });
            $previewDiv.append($img);
            $input.after($previewDiv);
        }
    }

    const selector = 'input[name*="[feature_icon]"], input[name*="[feature_image]"], input[name*="[service_icon]"]';

    $(document).on('input change', selector, function () {
        createImagePreview($(this));
    });

    $(selector).each(function () {
        createImagePreview($(this));
    });

    $(document).on('click', '.cs-add', function (e) {
        e.preventDefault();
        const button = $(this);
        const $input = button.siblings('input[type="text"]');
        let frame = null;
        if (!frame) {
            frame = wp.media({
                title: button.data('frame-title') || 'Upload Image',
                button: { text: button.data('insert-title') || 'Use Image' },
                multiple: false
            });
        }
        frame.on('select', function () {
            const attachment = frame.state().get('selection').first().toJSON();
            $input.val(attachment.url).trigger('change'); // triggers preview
            frame.close();
        });
        frame.on('close', function () {
            $('.supports-drag-drop').css('display', 'none');
        });
        frame.open();
    });
    $(document).on('click', '.cs-remove', function (e) {
        e.preventDefault();
        const button = $(this);
        const $input = button.siblings('input[type="text"]');
        $input.val('').trigger('change'); // triggers preview removal
    });
});



(function ($) {
    $(document).ready(function () {
         const isArchivePage = $('body').hasClass('archive') || 
            $('body').hasClass('post-type-archive-ndxstudio_services') || 
            $('.ndxstudio-service-archive-wrapper').length > 0;
        if (!isArchivePage) return;
        const $archiveWrapper = $('.ndxstudio-service-archive-wrapper');
        if (!$archiveWrapper.length) return;

        const activeClass = 'ndxstudio-service-active-hover';
        $archiveWrapper.on('mouseenter', '.ndxstudio-service-item', function () {
            const $hovered = $(this);
            $archiveWrapper.find('.ndxstudio-service-item').not($hovered).removeClass(activeClass);
            $hovered.removeClass(activeClass);
            $hovered.addClass(activeClass);
        });
        $archiveWrapper.on('click', '.ndxstudio-service-item', function () {
            const $clicked = $(this);
            $archiveWrapper.find('.ndxstudio-service-item.' + activeClass).removeClass(activeClass);
            $clicked.addClass(activeClass);
            $clicked.removeClass(activeClass);
        });
    });
})(jQuery);