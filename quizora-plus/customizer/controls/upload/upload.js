wp.customize.controlConstructor['ndxstudio-upload'] = wp.customize.Control.extend({
	ready: function(){
		var control = this;
		control.initUploadControl();
	},

	initUploadControl: function(){
		var control = this;

		control.container.on('click', '.upload-file-button', function(e) {
			e.preventDefault();

			var image = wp.media({ multiple: false }).open().on('select', function() {
				var uploadedFile = image.state().get('selection').first(),
					fileUrl = uploadedFile.toJSON().url;

				control.setting.set(fileUrl);
				control.container.find('input[type="text"]').val(fileUrl);
				control.container.find('.upload-file-preview').attr('src', fileUrl).removeClass('hidden').show();
				control.container.find('.upload-file-remove-button').show();
			});
		});

		control.container.on('click', '.upload-file-remove-button', function(e) {
			e.preventDefault();

			control.setting.set('');
			control.container.find('input[type="text"]').val('');
			control.container.find('.upload-file-preview').attr('src', '').addClass('hidden').hide();
			control.container.find('.upload-file-remove-button').hide();
		});
	}
});