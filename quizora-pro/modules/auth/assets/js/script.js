(function ($) {

    var quizoraAuthValidation = {

        init: function() {
            jQuery('body').delegate('.quizora-pro-login-link', 'click', function(e){
                jQuery.ajax({
                    type: "POST",
                    url: quizora_urls.ajaxurl,
                    data: {
                        action: 'quizora_pro_show_login_form_popup',
                    },
                    success: function (response) {
                        jQuery('body').find('.quizora-pro-login-form-container').remove();
                        jQuery('body').find('.quizora-pro-login-form-overlay').remove();
                        jQuery('body').css('overflow', 'hidden');
                        jQuery('body').append(response);
                        jQuery('#user_login').focus();
                        quizoraAuthValidation.addPlaceholder();
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading login form:', error);
                    }
                });
                e.preventDefault();
            });

            jQuery('body').delegate('.quizora-pro-login-form-overlay', 'click', function(e){
                jQuery('body').find('.quizora-pro-login-form-container').fadeOut();
                jQuery('body').find('.quizora-pro-login-form-overlay').fadeOut();
                jQuery('body').css('overflow', 'auto');
                e.preventDefault();
            });
            jQuery('body').delegate('.close-login-form', 'click', function (e) {
                jQuery('body').removeClass('ndxstudio-overflow-hidden');
                jQuery('body').css('overflow', 'auto');
                jQuery('body').find('.quizora-pro-login-form-container').fadeOut();
                jQuery('body').find('.quizora-pro-login-form-overlay').fadeOut();

                e.preventDefault;
            });
            jQuery('body').delegate('#quizora-custom-auth-register-button', 'click', function(e) {
                e.preventDefault();
                quizoraAuthValidation.handleRegistration();
            });

            // Add enter key support for forms
            jQuery('body').delegate('#loginform input', 'keypress', function(e) {
                if (e.which === 13) {
                    if (jQuery('#quizora-custom-auth-register-button').is(':visible')) {
                        quizoraAuthValidation.handleRegistration();
                    } else {
                        // Trigger login on enter key in login form
                        var user_name = jQuery('#user_login').val();
                        var user_password = jQuery('#user_pass').val();
                        var rememberme = jQuery('#rememberme').is(':checked') ? 'forever' : '';
                        
                        var formData = {
                            user_name: user_name,
                            user_password: user_password,
                            rememberme: rememberme
                        };
                        quizoraAuthValidation.validateLogin(formData);
                    }
                }
            });
        },

        addPlaceholder: function() {
            // Login Form Scripts
            $('#loginform input[id="user_login"]').attr('placeholder', 'Username');
            $('#loginform input[id="user_pass"]').attr('placeholder', 'Password');
            
            $('#loginform label[for="user_login"]').contents().filter(function() {
                return this.nodeType === 3;
            }).remove();
            $('#loginform label[for="user_pass"]').contents().filter(function() {
                return this.nodeType === 3;
            }).remove();
        },

        validateRegistrationFields: function(first_name, last_name, user_name, password, confirm_password, user_email) {
            var errors = [];

            // Validate first name
            if (!first_name || first_name.trim() === '') {
                errors.push('First name is required');
            } else if (first_name.length < 2) {
                errors.push('First name must be at least 2 characters long');
            }

            if (last_name.length < 2) {
                errors.push('Last name must be at least 2 characters long');
            }

            // Validate username
            if (!user_name || user_name.trim() === '') {
                errors.push('Username is required');
            } else if (user_name.length < 3) {
                errors.push('Username must be at least 3 characters long');
            } else if (!/^[a-zA-Z0-9_]+$/.test(user_name)) {
                errors.push('Username can only contain letters, numbers, and underscores');
            }

            // Validate email
            if (!user_email || user_email.trim() === '') {
                errors.push('Email is required');
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(user_email)) {
                errors.push('Please enter a valid email address');
            }

            // Validate password
            if (!password) {
                errors.push('Password is required');
            } else if (password.length < 6) {
                errors.push('Password must be at least 6 characters long');
            }

            // Validate password confirmation
            if (password !== confirm_password) {
                errors.push('Passwords do not match');
            }

            return errors;
        },

        validateLoginFields: function(user_name, user_password) {
            var errors = [];

            // Validate username
            if (!user_name || user_name.trim() === '') {
                errors.push('Username is required');
            }

            // Validate password
            if (!user_password || user_password.trim() === '') {
                errors.push('Password is required');
            }

            return errors;
        },

        showMessage: function(message, type, selector = '.quizora-custom-auth-register-alert') {
            var messageElement = jQuery(selector);
            messageElement
                .removeClass('success invalid')
                .addClass(type)
                .html(message)
                .show();

            // Auto-hide success messages after 3 seconds
            if (type === 'success') {
                setTimeout(function() {
                    messageElement.fadeOut();
                }, 3000);
            }
        },

        handleRegistration: function() {
            var first_name = jQuery('#first_name').val();
            var last_name = jQuery('#last_name').val();
            var user_name = jQuery('#user_name').val();
            var password = jQuery('#password').val();
            var confirm_password = jQuery('#cpassword').val();
            var user_email = jQuery('#user_email').val();

            // Clear previous messages
            this.showMessage('', '');

            // Validate fields
            var validationErrors = this.validateRegistrationFields(
                first_name, last_name, user_name, password, confirm_password, user_email
            );

            if (validationErrors.length > 0) {
                this.showMessage(validationErrors.join('<br>'), 'invalid');
                return;
            }

            // Show loading state
            var registerButton = jQuery('#quizora-custom-auth-register-button');
            var originalText = registerButton.text();
            registerButton.prop('disabled', true).text('Registering...');

            var register_nonce = jQuery('#register_nonce').val();

            jQuery.ajax({
                type: "POST",
                url: quizora_urls.ajaxurl,
                data: {
                    action: 'quizora_pro_register_user_front_end',
                    first_name: first_name,
                    last_name: last_name,
                    user_name: user_name,
                    password: password,
                    cpassword: confirm_password,
                    user_email: user_email,
                    nonce: register_nonce
                },
                success: function(response) {
                    registerButton.prop('disabled', false).text(originalText);
                    
                    if (response.success) {
                        quizoraAuthValidation.showMessage(
                            response.data.message || 'Registration successful!', 
                            'success'
                        );
                        
                        // Redirect or clear form on success
                        if (response.data.redirect_url) {
                            setTimeout(function() {
                                window.location.href = response.data.redirect_url;
                            }, 2000);
                        } else {
                            // Clear form fields
                            jQuery('#first_name, #last_name, #user_name, #password, #cpassword, #user_email').val('');
                        }
                    } else {
                        var errorMessage = response.data && response.data.message 
                            ? response.data.message 
                            : 'Registration failed. Please try again.';
                        
                        quizoraAuthValidation.showMessage(errorMessage, 'invalid');
                    }
                },
                error: function(xhr, status, error) {
                    registerButton.prop('disabled', false).text(originalText);
                    
                    var errorMessage = 'Registration failed. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
                        errorMessage = xhr.responseJSON.data.message;
                    }
                    
                    quizoraAuthValidation.showMessage(errorMessage, 'invalid');
                }
            });
        },

        validateLogin: function(formData, isWpDashboard = false) {
            // Clear previous messages - use same class for login
            this.showMessage('', '', '.quizora-custom-auth-register-alert');

            // Basic validation
            var validationErrors = this.validateLoginFields(formData.user_name, formData.user_password);
            
            if (validationErrors.length > 0) {
                this.showMessage(validationErrors.join('<br>'), 'invalid', '.quizora-custom-auth-register-alert');
                return;
            }

            formData.is_wp_dashboard = isWpDashboard;
            
            // Show loading state
            var loginButton = jQuery('#wp-submit');
            if (loginButton.length) {
                var originalText = loginButton.val();
                loginButton.prop('disabled', true).val('Logging in...');
            }
            var login_nonce = jQuery('#login_nonce').val();
            
            jQuery.ajax({
                type: "POST",
                url: quizora_pro_ajax_object.ajax_url,
                data: {
                    action: 'quizora_pro_validate_login',
                    data: formData,
                    is_wp_dashboard: isWpDashboard.toString(),
                    nonce: login_nonce
                },
                success: function(response) {
                    if (loginButton.length) {
                        loginButton.prop('disabled', false).val(originalText);
                    }

                    if (response.success) {
                        quizoraAuthValidation.showMessage(
                            response.data.message || 'Login successful!', 
                            'success',
                            '.quizora-custom-auth-register-alert'
                        );
                        
                        if (response.data.redirect_url) {
                            setTimeout(function() {
                                window.location.href = response.data.redirect_url;
                            }, 1000);
                        } else {
                            quizoraAuthValidation.showMessage('Redirect URL not found.', 'invalid', '.quizora-custom-auth-register-alert');
                        }
                    } else {
                        var errorMessage = response.data && response.data.message 
                            ? response.data.message 
                            : 'Login failed. Please try again.';
                        quizoraAuthValidation.showMessage(errorMessage, 'invalid', '.quizora-custom-auth-register-alert');
                    }
                },
                error: function(xhr, status, error) {
                    if (loginButton.length) {
                        loginButton.prop('disabled', false).val(originalText);
                    }
                    
                    var errorMessage = 'Login failed. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
                        errorMessage = xhr.responseJSON.data.message;
                    }
                    
                    quizoraAuthValidation.showMessage(errorMessage, 'invalid', '.quizora-custom-auth-register-alert');
                    console.error('Login error:', error);
                }
            });
        }

    };

    "use strict";
    $(document).ready(function () {   
        quizoraAuthValidation.init();

        // Custom register page
        if (jQuery('#signup-content').length > 0) {
            jQuery('body').addClass('ndxstudio-custom-auth-form');
            jQuery('.wrapper').addClass('ndxstudio-custom-auth-form');
        }
    });

    window.customLogin = function(event) {
        event.preventDefault();
        
        var user_name = jQuery('#user_login').val();
        var user_password = jQuery('#user_pass').val();
        var rememberme = jQuery('#rememberme').is(':checked') ? 'forever' : '';
        
        var formData = {
            user_name: user_name,
            user_password: user_password,
            rememberme: rememberme
        };
    
        quizoraAuthValidation.validateLogin(formData);
    };

})(jQuery);