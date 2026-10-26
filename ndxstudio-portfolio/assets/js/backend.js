var ndxstudioPortfolioBackendUtils = {

	ndxstudioPortfolioCheckboxSwitch : function() {

		jQuery('.ndxstudio-checkbox-switch:not(.disabled)').each( function() {
			jQuery(this).on('click', function(e) {

				var $ele = '#' + jQuery(this).attr('data-for');
				jQuery(this).toggleClass('checkbox-switch-off checkbox-switch-on');

				if (jQuery(this).hasClass('checkbox-switch-on')) {
					jQuery($ele).prop('checked', true);
				} else {
					jQuery($ele).removeAttr('checked');
				}

				e.preventDefault();

			});
		});

	},

	ndxstudioPortfolioAjaxBeforeSend : function(this_item) {

		if(this_item != undefined) {
			if(!this_item.find('.ndxstudio-ajax-load-image').hasClass('first')) {
				this_item.find('.ndxstudio-ajax-load-image').show();
			} else {
				this_item.find('.ndxstudio-ajax-load-image').removeClass('first');
			}
		} else {
			if(!jQuery('.ndxstudio-ajax-load-image').hasClass('first')) {
				jQuery('.ndxstudio-ajax-load-image').show();
			} else {
				jQuery('.ndxstudio-ajax-load-image').removeClass('first');
			}
		}

	},

	ndxstudioPortfolioAjaxAfterSend : function(this_item) {

		if(this_item != undefined) {
			this_item.find('.ndxstudio-ajax-load-image').hide();
		} else {
			jQuery('.ndxstudio-ajax-load-image').hide();
		}

	},

	ndxstudioPortfolioVerticalTab : function(this_item) {

		if(('ul.ndxstudio-tabs-vertical').length > 0) {
			jQuery('ul.ndxstudio-tabs-vertical').each(function(){
				var $effect = jQuery(this).parent('.ndxstudio-tabs-vertical-container').attr('data-effect');
				jQuery(this).ndxstudioPortfolioTabs('> .ndxstudio-tabs-vertical-content', {
					effect: $effect
				});
			});

			jQuery('.ndxstudio-tabs-vertical').each(function(){
				jQuery(this).find('li:first').addClass('first').addClass('current');
				jQuery(this).find('li:last').addClass('last');
			});

			jQuery('.ndxstudio-tabs-vertical li').on('click', function(){
				jQuery(this).parent().children().removeClass('current');
				jQuery(this).addClass('current');
			});
		}

	}

};


var ndxstudioPortfolioBackend = {

	dtInit : function() {
		ndxstudioPortfolioBackend.ndxstudioPortfolio();
		ndxstudioPortfolioBackend.dtSettings();
	},

	ndxstudioPortfolio : function() {

		// Checkbox switch
		ndxstudioPortfolioBackendUtils.ndxstudioPortfolioCheckboxSwitch();

		// Vertical Tabs
		ndxstudioPortfolioBackendUtils.ndxstudioPortfolioVerticalTab();


		// Initaialize color picker
		if(jQuery('.ndxstudio-color-field').length) {
			jQuery('.ndxstudio-color-field').wpColorPicker();
		}

	},

	dtSettings : function() {

		// Save Backend Options

		jQuery( 'body' ).delegate( '.ndxstudio-save-options-settings', 'click', function(e) {

			var this_item = jQuery(this),
				settings = this_item.attr('data-settings');

	        var form = jQuery('.formOptionSettings')[0];
	        var data = new FormData(form);
	        data.append('action', 'ndxstudio_save_options_settings');
	        data.append('settings', settings);

			jQuery.ajax({
				type: "POST",
				url: ndxstudiobackendobject.ajaxurl,
				data: data,
	            processData: false,
	            contentType: false,
	            cache: false,
				beforeSend: function(){
					this_item.prepend( '<span><i class="fa fa-spinner fa-spin"></i></span>' );
				},
				success: function (response) {
					this_item.parents('.formOptionSettings').find('.ndxstudio-option-settings-response-holder').html(response);
					this_item.parents('.formOptionSettings').find('.ndxstudio-option-settings-response-holder').show();
					window.setTimeout(function(){
						this_item.parents('.formOptionSettings').find('.ndxstudio-option-settings-response-holder').fadeOut('slow');
					}, 2000);
				},
				complete: function(){
					this_item.find('span').remove();
				}
			});

			e.preventDefault();

		});

	}

};

jQuery(document).ready(function() {

	ndxstudioPortfolioBackend.dtInit();

});
jQuery(document).ready(function ($) {
    let mediaUploader;
    $(document).on('click', '.ndxstudio-upload-icon', function (e) {
        e.preventDefault();
        const $wrapper = $(this).closest('.ndxstudio-icon-media-wrapper');
        if (mediaUploader) {
            mediaUploader.open();
            return;
        }
        mediaUploader = wp.media({
            title: 'Select Icon',
            button: {
                text: 'Use this icon'
            },
            multiple: false
        });
        mediaUploader.on('select', function () {
            const attachment = mediaUploader.state().get('selection').first().toJSON();
            $wrapper.find('.ndxstudio-icon-id').val(attachment.id);
            $wrapper.find('.ndxstudio-icon-preview').html(
                '<img src="' + attachment.url + '" style="max-width:60px;" />'
            );
        });
        mediaUploader.open();
    });
    $(document).on('click', '.ndxstudio-remove-icon', function () {
        const $wrapper = $(this).closest('.ndxstudio-icon-media-wrapper');
        $wrapper.find('.ndxstudio-icon-id').val('');
        $wrapper.find('.ndxstudio-icon-preview').html('');
    });

});