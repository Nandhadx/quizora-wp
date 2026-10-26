
var ndxstudioPortfolioFields = {

	dtInit : function() {

		// Chosen JS - Social Links

			ndxstudioPortfolioCommonUtils.ndxstudioPortfolioChosenSelect('.ndxstudio-social-chosen-select');


		// Features

			jQuery('body').delegate('.ndxstudio-add-features-box', 'click', function(e) {

				var clone = jQuery('.ndxstudio-features-box-item-toclone').clone();
				clone.attr('class', 'ndxstudio-features-box-item').removeClass('hidden');
				clone.find('#ndxstudio_tab_id').attr('class', 'ndxstudio_tab_id').removeAttr('id');
				clone.find('#ndxstudio_features_title').attr('name', 'ndxstudio_features_title[]').removeAttr('id');
				clone.find('#ndxstudio_features_image').attr('name', 'ndxstudio_features_image[]').removeAttr('id');

				clone.appendTo('.ndxstudio-features-box-item-holder');

				$i = 0;
				jQuery('.ndxstudio_tab_id').each(function() {
					jQuery(this).val($i);
					$i++;
				})

				e.preventDefault();

			});

			jQuery('body').delegate('.ndxstudio-remove-features','click', function(e){

				jQuery(this).parents('.ndxstudio-features-box-item').remove();
				$i = 0;
				jQuery('.ndxstudio_tab_id').each(function() {
					jQuery(this).val($i);
					$i++;
				})
				e.preventDefault();

			});

			if (jQuery().sortable) {
				jQuery('.ndxstudio-features-box-item-holder').sortable({
					placeholder: 'sortable-placeholder',
					update: function( event, ui ) {
						$i = 0;
						jQuery('.ndxstudio_tab_id').each(function() {
							jQuery(this).val($i);
							$i++;
						})
					}
				});
			}


		// Social Details

			jQuery('a.ndxstudio-add-social-details').on('click', function(e){

				var clone = jQuery('#ndxstudio-social-details-section-to-clone').clone();

				clone.attr('class', 'ndxstudio-social-item-section').removeClass('hidden').removeAttr('id');
				clone.find('select').attr('name', 'ndxstudio_social_items[]').addClass('ndxstudio-social-chosen-select');
				clone.find('input').attr('name', 'ndxstudio_social_items_value[]');
				clone.appendTo('.ndxstudio-social-item-details-container');

				ndxstudioPortfolioCommonUtils.ndxstudioPortfolioChosenSelect('.ndxstudio-social-chosen-select');

				e.preventDefault();

			});

			jQuery('body').delegate('span.ndxstudio-remove-social-item','click', function(e){

				jQuery(this).parents('.ndxstudio-social-item-section').remove();
				e.preventDefault();

			});

			if (jQuery().sortable) {
				jQuery('.ndxstudio-social-item-details-container').sortable({ placeholder: 'sortable-placeholder' });
			}

	}

};

jQuery(document).ready(function() {

	ndxstudioPortfolioFields.dtInit();

});