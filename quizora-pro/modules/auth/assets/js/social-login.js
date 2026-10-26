(function ($) {
    "use strict";

    var quizoraFacebookProfile = {
        init: function () {
            $('body').on('submit', '#quizora-fb-update-form', function (e) {
                e.preventDefault();

                var firstName = $('#quizora-fb-first-name').val().trim();
                var lastName  = $('#quizora-fb-last-name').val().trim();
                var email     = $('#quizora-fb-email').val().trim();
                var $alert = $('.quizora-fb-update-alert');

                $alert.removeClass('invalid success').hide();

                if (!firstName || !lastName || !email) {
                    $alert.text('Please fill out all required fields.').addClass('invalid').show();
                    return;
                }
                $.ajax({
                    type: 'POST',
                    url: quizora_social_api.ajax_url,
                    data: {
                        action: 'quizora_get_fresh_nonce'
                    },
                    dataType: 'json',
                    success: function (nonceResponse) {
                        if (nonceResponse.success && nonceResponse.data.nonce) {
                            var freshNonce = nonceResponse.data.nonce;
                            $.ajax({
                                type: 'POST',
                                url: quizora_social_api.ajax_url,
                                data: {
                                    action: 'quizora_update_fb_profile',
                                    first_name: firstName,
                                    last_name: lastName,
                                    email: email,
                                    nonce: freshNonce
                                },
                                dataType: 'json',
                                success: function (response) {
                                    if (response.success) {
                                        $('#quizora-fb-update-form')[0].reset();
                                        $alert.text('Profile updated successfully.').addClass('success').show();
                                        setTimeout(function () {
                                            window.location.href = response.data?.redirect_url || quizora_social_api.redirect_url || window.location.href;
                                        }, 1000);
                                    } else {
                                        var msg = typeof response.data === 'string' ? response.data : 'Profile update failed.';
                                        $alert.text(msg).addClass('invalid').show();
                                    }
                                },
                                error: function (xhr, status, error) {
                                    $alert.text('Something went wrong. Please try again.').addClass('invalid').show();
                                    console.error('AJAX Error:', error, xhr.responseText);
                                }
                            });

                        } else {
                            $alert.text('Security token failed to generate. Please refresh the page.').addClass('invalid').show();
                        }
                    },
                    error: function () {
                        $alert.text('Unable to get secure token. Try reloading the page.').addClass('invalid').show();
                    }
                });
            });
        }
    };

    $(document).ready(function () {
        quizoraFacebookProfile.init();
    });

})(jQuery);
