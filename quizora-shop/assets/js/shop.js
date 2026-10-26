jQuery.noConflict();
jQuery(document).ready(function($){


  jQuery('.notify-me-block').on('click', function() {  
    jQuery('#notify-me-form').slideToggle();
});
jQuery(document).on('click', '#notify_me_button, #notify_me_button_variation', function() {
    var email = jQuery('#notify_email').val();
    var variation_id = jQuery(this).data('variation');
    var product_id = jQuery(this).data('product');

    if (email === '') {
        jQuery('#notify_message').html('Please enter your email.');
        return;
    }

    let ajaxData = {
        email: email,
        action: '',
    };

    if (variation_id) {
        ajaxData.action = 'notify_me_variation';
        ajaxData.variation_id = variation_id;
        
    } else if (product_id) {
        ajaxData.action = 'notify_me';
        ajaxData.product_id = product_id;
    } else {
        jQuery('#notify_message').html('Missing product or variation info.');
        return;
    }

    jQuery.ajax({
        url: ajax_object.ajaxurl,
        type: 'POST',
        data: ajaxData,
        success: function(response) {
            jQuery('#notify_message').html(response);
            jQuery('#notify_email').val('');
        }
    });
});



  // Ad popup close button
  var closeBtn = document.querySelector(".close-ad");
  if (closeBtn) {
    closeBtn.addEventListener("click", function() {
      document.getElementById("custom-ad-popup").style.display = "none";
    });
  }

  // Modern quantity 
  var newvar = jQuery('.quantity_modern input.input-text').attr('id'); 
  if (newvar) {
      newvar = '#' + newvar;

      jQuery(newvar).attr('style', 'display:none;');
      jQuery('#quanity_modern').removeAttr('style');

      jQuery('#quanity_modern').change(function() {
          var selectedValue = jQuery(this).val();

          if (selectedValue == 10) {
              jQuery(newvar).val(10);
              jQuery(this).attr('style', 'display:none;');
              jQuery(newvar).removeAttr('style');
          } else {
              var newvar_name = jQuery(newvar).attr('name');
              jQuery(newvar).removeAttr('name');  
              jQuery(newvar).attr('name', 'newvar_name'); 
          }
      });
  }

});

