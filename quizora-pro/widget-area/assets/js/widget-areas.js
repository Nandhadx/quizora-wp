(function($) {

	var ndxstudioProWidgetAreas = {

		addForm: function() {

			var $wrap = ( $('.sidebars-column-2').length > 0 ) ? $('.sidebars-column-2') : $('.sidebars-column-1');
			$wrap.append( $('#ndxstudio-add-widget-template').html() );
		},

		addDeleteBtn: function() {

			$('#widgets-right').find(".widgets-sortables").each(function(){

				var $id = $(this).attr('id');
				var $includes = $id.includes("ndxstudio-cw-");

				if($includes) {
					$(this).append( '<div class="ndxstudio-pro-widget-area-footer">' +
							'<div class="ndxstudio-pro-widget-area-id"> ID:' +
								'<span class="description">' + $id + '</span>' +
							'</div>' +
							'<div class="ndxstudio-pro-widget-area-buttons">' +
								'<a href="javascript:void(0);" class="ndxstudio-pro-widget-area-delete button-primary">' + ndxstudioProObject.delete + '</a>' +
								'<a href="javascript:void(0);" class="ndxstudio-pro-widget-area-delete-cancel button-primary">' + ndxstudioProObject.cancel + '</a>' +
								'<a href="javascript:void(0);" class="ndxstudio-pro-widget-area-delete-confirm button-primary" data-widgetarea-delete-nonce="' + ndxstudioProObject.deleteNonce + '">' + ndxstudioProObject.confirm + '</a>' +
							'</div>' +
						'</div>');
				}
			});

			$('.widget-liquid-right').on("click", "a.ndxstudio-pro-widget-area-delete", function(e){
				e.preventDefault();
				$(this).hide().siblings().show();
			});

			$('.widget-liquid-right').on("click", "a.ndxstudio-pro-widget-area-delete-cancel", function(e){
				e.preventDefault();
				$(this).hide().siblings().hide().siblings(".ndxstudio-pro-widget-area-delete").show();
			});

			$('.widget-liquid-right').on("click", "a.ndxstudio-pro-widget-area-delete-confirm", function(e){
				ndxstudioProWidgetAreas.deleteWidgetArea( $(this) );
			});
		},

		deleteWidgetArea: function( item ){
			var $wrap = item.parents('.widgets-holder-wrap:eq(0)'),
				$title = $wrap.find('.sidebar-name h2'),
				$spinner = $title.find('.spinner'),
				$widget_name = $.trim($title.text()),
				$widgetarea_delete_nonce = item.attr('data-widgetarea-delete-nonce');

			$wrap.addClass('closed');
			$spinner.css('visibility', 'visible');

			$.ajax({
				type: "POST",
				url: window.ajaxurl,
				data: {
					action: 'quizora_pro_delete_widget_area',
					widget: $widget_name,
					widgetarea_delete_nonce: $widgetarea_delete_nonce,
				},
				dataType: 'json',
				success: function( response ) {

					if( response.status = "widget_area-deleted" ) {

						$wrap.slideUp(200).remove();
					}
				}
			});
		}
	};

	ndxstudioProWidgetAreas.addForm();
	ndxstudioProWidgetAreas.addDeleteBtn();
})(jQuery);