var ndxstudioPortfolioSinglePageUtils = {

    ndxstudioPortfolioCheckReadyState :  function(printWindow) {

        //if (printWindow.document.readyState == "complete") {
            printWindow.focus(); // necessary for IE >= 10
            printWindow.print();
            printWindow.close();
        //}

    },

};

var ndxstudioPortfolioSinglePage = {

	dtInit : function() {


		// Add to favourite list

			jQuery( 'body' ).delegate( '.ndxstudio-listings-utils-favourite-item', 'click', function(e) {

                var this_item = jQuery(this);

				if(jQuery(this).hasClass('ndxstudio-login-link')) {

                    this_item.parents('.ndxstudio-listings-utils-favourite').prepend( '<span class="ndxstudio-fav-please-login">'+ ndxstudiofrontendobject.pleaseLogin +'</span>' );
                    window.setTimeout(function(){
						this_item.parents('.ndxstudio-listings-utils-favourite').find('span.ndxstudio-fav-please-login').remove();
					}, 2000);

                } else {

					var listing_id = this_item.attr('data-listingid');
					var user_id = this_item.attr('data-userid');

					if(jQuery(this).hasClass('addtofavourite')) {
						var favourite_label = 'addtofavourite';
					} else {
						var favourite_label = 'removefavourite';
					}

					jQuery.ajax({
						type: "POST",
						url: ndxstudiofrontendobject.ajaxurl,
						data:
						{
							action: 'ndxstudio_listing_favourite_marker',
							listing_id: listing_id,
							user_id: user_id,
						},
						beforeSend: function(){
							this_item.parents('.ndxstudio-listings-utils-favourite').prepend( '<span><i class="fa fa-spinner fa-spin"></i></span>' );
						},
						success: function (response) {
							if(favourite_label == 'addtofavourite') {
								this_item.html('<span class="fa fa-heart"></span>');
								this_item.removeClass('addtofavourite');
								this_item.addClass('removefavourite');
							} else {
								this_item.html('<span class="far fa-heart"></span>');
								this_item.removeClass('removefavourite');
								this_item.addClass('addtofavourite');
							}
						},
						complete: function(){
							this_item.parents('.ndxstudio-listings-utils-favourite').find("span:first").remove();
						}
					});

				}

				e.preventDefault();

			});

		// Send request to view contact details

			jQuery( 'body' ).delegate( '.ndxstudio-listings-contactdetails-request', 'click', function(e) {

				var this_item = jQuery(this);
				var listing_id = this_item.attr('data-listingid');

				jQuery.ajax({
					type: "POST",
					url: ndxstudiofrontendobject.ajaxurl,
					data:
					{
						action: 'ndxstudio_listing_contactdetails_request',
						listing_id: listing_id,
					},
					dataType: "JSON",
					beforeSend: function() {
						this_item.prepend( '<span><i class="fa fa-spinner fa-spin"></i></span>' );
					},
					success: function (response) {
						if(response.success) {
							location.reload();
						} else {
							this_item.parents('.ndxstudio-listings-contactdetails-request-container').append('<div class="ndxstudio-contactdetails-request-notification-box">'+response.message+'</div>');
							window.setTimeout(function(){
								this_item.parents('.ndxstudio-listings-contactdetails-request-container').find('.ndxstudio-contactdetails-request-notification-box').remove();
							}, 2000);
						}
					},
					complete: function() {
						this_item.find('span').remove();
					}
				});

				e.preventDefault();

			});


		// Activity Tracker - Website Visit, Phone & Mobile Click

			jQuery( 'body' ).delegate( '.ndxstudio-listings-contactdetails-list a.web, .ndxstudio-listings-contactdetails-list a.phone, .ndxstudio-listings-contactdetails-list a.mobile', 'click', function(e) {

				var this_item  = jQuery(this);
				var listing_id = this_item.attr('data-listingid');
				var user_id    = this_item.attr('data-userid');

				var activity_type = '';
				if(this_item.hasClass('web')) {
					activity_type = 'website';
				} else if(this_item.hasClass('phone')) {
					activity_type = 'phone';
				} else if(this_item.hasClass('mobile')) {
					activity_type = 'mobile';
				}

				jQuery.getJSON('https://geoip-db.com/json/geoip.php?jsonp=?').done(function(location) {

					var country = location.country_name;
					var city    = location.city;
					var zip     = location.postal;

					jQuery.ajax({
						type: "POST",
						url: ndxstudiofrontendobject.ajaxurl,
						data:
						{
							action       : 'ndxstudio_listing_activity_tracker_contactdetails',
							activity_type: activity_type,
							listing_id   : listing_id,
							user_id      : user_id,
							country      : country,
							city         : city,
							zip          : zip
						},
						dataType: "JSON",
						success: function (response) {
						}
					});

				});

			});


            if(jQuery('.ndxstudio-portfolio-sticky-section').length) {
                let $stickyInstanceOptions = {
                    topSpacing: 0,
                    bottomSpacing: 0,
                    containerSelector: '.ndxstudio-portfolio-sticky-section-container',
                    innerWrapperSelector: '.ndxstudio-portfolio-sticky-section-inner',
                };
                $stickyInstance = new StickySidebar(jQuery('.ndxstudio-portfolio-sticky-section')[0], $stickyInstanceOptions);
            }

	}

};

jQuery(document).ready(function() {

	if(!ndxstudiofrontendobject.elementorPreviewMode) {
		ndxstudioPortfolioSinglePage.dtInit();
	}

});


( function( $ ) {

	var ndxstudioPortfolioSinglePageJs = function($scope, $){
		ndxstudioPortfolioSinglePage.dtInit();
	};

    $(window).on('elementor/frontend/init', function(){
		if(ndxstudiofrontendobject.elementorPreviewMode) {
			elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-widget-sp-map.default', ndxstudioPortfolioSinglePageJs);
		}
	});

} )( jQuery );