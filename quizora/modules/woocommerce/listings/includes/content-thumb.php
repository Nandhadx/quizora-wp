<?php

/**
 * content-product.php hooks
 *
 * woocommerce_before_shop_loop_item_title
 */


/** Hook: woocommerce_before_shop_loop_item_title. **/

remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );

if( ! function_exists( 'quizora_shop_woo_loop_product_thumbnail' ) ) {

	function quizora_shop_woo_loop_product_thumbnail() {

		global $product;

		$product_id = $product->get_id();

		// Loop defined variables

		$show_secondary_image_on_hover = wc_get_loop_prop( 'product-thumb-secondary-image-onhover' );
		$show_secondary_image_on_hover = (isset($show_secondary_image_on_hover) && !empty($show_secondary_image_on_hover)) ? true : false;
 

		$product_thumb_content = wc_get_loop_prop( 'product-thumb-content' );
		$product_thumb_content = (isset($product_thumb_content['enabled']) && !empty($product_thumb_content['enabled'])) ? array_keys ( $product_thumb_content['enabled'] ) : false;

		$product_overlay_bgcolor = wc_get_loop_prop( 'product-overlay-bgcolor' );
		$product_overlay_bgcolor = (isset($product_overlay_bgcolor) && !empty($product_overlay_bgcolor)) ? 'style="background-color:'.esc_attr($product_overlay_bgcolor).';"' : '';

		$product_hover_style = wc_get_loop_prop( 'product-hover-style' );

		$product_thumb_content_overlay_bgcolor = '';
		if($product_hover_style == 'product-hover-egrpovrcnt') {
			$product_thumb_content_overlay_bgcolor = $product_overlay_bgcolor;
		}

		$product_show_labels = wc_get_loop_prop( 'product-show-label' );
		$product_show_labels = (isset($product_show_labels) && $product_show_labels == 'true') ? true : false;

		$product_show_offer_percentage = wc_get_loop_prop( 'product-show-offer-percentage' );
		$product_show_offer_percentage = (isset($product_show_offer_percentage) && $product_show_offer_percentage == 'thumb') ? true : false;

		echo '<div class="product-thumb">';

			// Featrued Item
			if($product_show_labels) {

				if( $product->is_featured() ) {
					echo '<div class="featured-tag">
							<div>
								<i class="ndxstudioicon-thumb-tack"></i>
								<span>'.esc_html__('Featured', 'quizora').'</span>
							</div>
						</div>';
				}

			}

			$_featured_video = get_post_meta( get_the_ID(), '_featured_video', true); 
			$video_type = $_featured_video['video_input_type'] ?? '';
			$video_file = $_featured_video['product_featured_video_upload'] ?? '';
			$video_fallbackimage = $_featured_video['product_featured_video_fallbackimage'] ?? '';
			$video_url  = $_featured_video['product_featured_video_url'] ?? '';
			$raw_value = $_featured_video['default_playfeatured_video'] ?? false;
			$default_playfeatured_video = ($raw_value === true || $raw_value === 'true' || $raw_value === 1 || $raw_value === '1') ? 1 : 0; 
			if($default_playfeatured_video == 1){ $autooplay = 'autoplay'; } else {  $autooplay =''; }
		
			if (function_exists('quizora_customizer_settings')){
				$page_enablelistingswiper =  quizora_customizer_settings('ndxstudio-woo-shop-page-enable-listingswiper' ); 
				$page_listingswiperscrollbar =  quizora_customizer_settings('ndxstudio-woo-shop-page-enable-listingswiperscrollbar' ); 
			}
			
			if(isset($page_enablelistingswiper)  && !empty($page_enablelistingswiper) && ($page_enablelistingswiper == 1) ){ 
				echo '<div class="image">';	 
				
				if ($product_show_labels) {
					echo '<div class="product-labels">';
						if ($product->is_on_sale() && $product->is_in_stock()) echo '<span class="onsale"><span>'.esc_html__('Sale', 'quizora').'</span></span>';
						elseif (!$product->is_in_stock()) echo '<span class="out-of-stock"><span>'.esc_html__('Sold Out', 'quizora').'</span></span>';
						$settings = get_post_meta( $product_id, '_custom_settings', true );

							if(isset($settings['product-new-label']) && $settings['product-new-label'] == 'true') {
								$productnew_text = $settings['product-new-label-text'];
								echo '<span class="new"><span>'.esc_html( $productnew_text ).'</span></span>';
							}
					echo '</div>';
				}

				if ($product_show_offer_percentage) echo quizora_shop_woo_loop_product_offer_percentage($product);

				do_action('quizora_woo_before_product_thumb_image', $product_id);

				$thumbnail_url = wp_get_attachment_image_src(get_post_thumbnail_id($product_id), 'woocommerce_thumbnail', false)[0] ?? wc_placeholder_img_src('woocommerce_thumbnail');
				echo '<div class="swiper primary-image-wrapper ndxstudio-product-image-gallery" data-carouselslidesperview="1"><div class="swiper-wrapper" id="swiper-wrapper-'.get_the_ID().'">';
				
				if ($video_type === 'upload' && !empty($video_file)) {
						echo '<div class="ndxstudio-product-video swiper-slide" data-videotype="video">';
							echo '<video '.$autooplay.' loop  muted width="100%" style="max-width:100%; height:auto;">
									<source src="' . esc_url($video_file) . '" type="video/mp4">
									Your browser does not support the video tag.
								</video>';
								if($default_playfeatured_video == 1){ echo '<div class="ndxstudio_video_controls"><div class="ndxstudio-product-play" style="display:none;"><i class="ndxstudio_play_icon"></i></div><div class="ndxstudio-product-pause"><i class="ndxstudio_pause_icon"></i></div></div>'; }
								else { echo '<div class="ndxstudio_video_controls"><div class="ndxstudio-product-play"><i class="ndxstudio_play_icon"></i></div><div class="ndxstudio-product-pause" style="display:none;"><i class="ndxstudio_pause_icon"></i></div></div>'; }

							echo '</div>';
						} elseif ($video_type === 'url' && !empty($video_url)) {
					echo  '<div class="ndxstudio-product-video swiper-slide" data-videotype="video_link">'; 
					$custom_embed_url = ''; 
					$ndxstudio_class_common = '';
					if (strpos($video_url, 'youtube.com') !== false || strpos($video_url, 'youtu.be') !== false) { 
						preg_match("/(youtu\.be\/|v=)([a-zA-Z0-9_-]+)/", $video_url, $matches);
						$youtube_id = $matches[2] ?? '';
						if ($youtube_id) {
							$ndxstudio_class_common = 'ndxstudio-youtube-video';
							$custom_embed_url = 'https://www.youtube.com/embed/' . $youtube_id . '?autoplay='. $default_playfeatured_video . '&mute=1&loop=1&controls=0&playlist=' . $youtube_id;
						}
					} elseif (strpos($video_url, 'vimeo.com') !== false) { 
						preg_match("/vimeo\.com\/([0-9]+)/", $video_url, $matches);
						$vimeo_id = $matches[1] ?? '';
						if ($vimeo_id) {
							$ndxstudio_class_common = 'ndxstudio-vimeo-video';
							$custom_embed_url = 'https://player.vimeo.com/video/' . $vimeo_id . '?autoplay='. $default_playfeatured_video . '&loop=1&muted=1&background=1';
						}
					} 
					if($default_playfeatured_video == 1){ echo '<div class="ndxstudio_video_controls"><div class="ndxstudio-product-play" style="display:none;"><i class="ndxstudio_play_icon"></i></div><div class="ndxstudio-product-pause"><i class="ndxstudio_pause_icon"></i></div></div>'; }
								else { echo '<div class="ndxstudio_video_controls"><div class="ndxstudio-product-play"><i class="ndxstudio_play_icon"></i></div><div class="ndxstudio-product-pause" style="display:none;"><i class="ndxstudio_pause_icon"></i></div></div>'; }

					//echo  '<div class="ndxstudio-product-play">Play</div><div class="ndxstudio-product-pause">Pause</div>';
					echo  '</div>';
				}

				echo '<div class="swiper-slide one"><div class="primary-image"><a class="swiper_image" href="' . esc_url($product->get_permalink()) . '" title="' . esc_attr($product->get_name()) . '"><img src="'.esc_url($thumbnail_url).'" alt="'.esc_attr__('Shop Primary Image', 'quizora').'" /></div></a></div>';
					 
					foreach ($product->get_gallery_image_ids() as $img_id) {
						$img_src = wp_get_attachment_image_src($img_id, 'woocommerce_thumbnail', false)[0] ?? '';

						if ($img_src) echo '<div class="swiper-slide"><a class="swiper_image" href="' . esc_url($product->get_permalink()) . '" title="' . esc_attr($product->get_name()) . '"><div class="primary-image"><img src="'.esc_url($img_src).'" alt="'.esc_attr__('Gallery Image', 'quizora').'" /></div></a></div>';
					}

					echo '</div><div class="ndxstudio_swiper_pagination"><div class="swiper-button-prev"><i class="ndxstudioicon-angle-double-left"></i></div><div class="swiper-button-next"><i class="ndxstudioicon-angle-double-right"></i></div></div>'; 
						if(isset($page_listingswiperscrollbar)  && !empty($page_listingswiperscrollbar) && ($page_listingswiperscrollbar == 1) ){ 
							echo '<div class="swiper-scrollbar"></div>';
						}
						if ($product_hover_style !== 'product-hover-egrpovrcnt') echo '<div class="product-thumb-overlay" '.quizora_html_output($product_overlay_bgcolor).'></div>';
				echo '</div></div>';

				
			} else {
				echo '<a class="image" href="'.esc_url($product->get_permalink()).'" title="'.esc_attr($product->get_name()).'">';

				if ($product_hover_style !== 'product-hover-egrpovrcnt') echo '<div class="product-thumb-overlay" '.quizora_html_output($product_overlay_bgcolor).'></div>';

				if ($product_show_labels) {
					echo '<div class="product-labels">';
						if ($product->is_on_sale() && $product->is_in_stock()) echo '<span class="onsale"><span>'.esc_html__('Sale', 'quizora').'</span></span>';
						elseif (!$product->is_in_stock()) echo '<span class="out-of-stock"><span>'.esc_html__('Sold Out', 'quizora').'</span></span>';
						
						$settings = get_post_meta( $product_id, '_custom_settings', true );

						if(isset($settings['product-new-label']) && $settings['product-new-label'] == 'true') {
							$productnew_text = $settings['product-new-label-text'];
							echo '<span class="new"><span>'.esc_html( $productnew_text ).'</span></span>';
						}
					echo '</div>';
				}
				if ($product_show_offer_percentage) echo quizora_shop_woo_loop_product_offer_percentage($product);

				do_action('quizora_woo_before_product_thumb_image', $product_id);

				$primary_image_src = wp_get_attachment_image_src(get_post_thumbnail_id($product_id), 'woocommerce_thumbnail', false)[0] ?? wc_placeholder_img_src('woocommerce_thumbnail');
				$secondary_image_src = $show_secondary_image_on_hover ? (wp_get_attachment_image_src($product->get_gallery_image_ids()[0] ?? '', 'woocommerce_thumbnail', false)[0] ?? '') : '';
				 
			if ($video_type === 'upload' && !empty($video_file)) {
					echo '<div class="primary-image ndxstudio-product-video" data-videotype="video">';
						echo '<video '.$autooplay.' loop muted width="100%" style="max-width:100%; height:auto;">
								<source src="' . esc_url($video_file) . '" type="video/mp4">
								Your browser does not support the video tag.
							</video>';
						echo '</div>';
					} elseif ($video_type === 'url' && !empty($video_url)) {
				echo  '<div class="primary-image ndxstudio-product-video" data-videotype="video_link">'; 
				$custom_embed_url = ''; 
				if (strpos($video_url, 'youtube.com') !== false || strpos($video_url, 'youtu.be') !== false) { 
					preg_match("/(youtu\.be\/|v=)([a-zA-Z0-9_-]+)/", $video_url, $matches);
					$youtube_id = $matches[2] ?? '';
					if ($youtube_id) {
						$custom_embed_url = 'https://www.youtube.com/embed/' . $youtube_id . '?autoplay='. $default_playfeatured_video . '&mute=1&loop=1&controls=0&playlist=' . $youtube_id;
					}
				} elseif (strpos($video_url, 'vimeo.com') !== false) { 
					preg_match("/vimeo\.com\/([0-9]+)/", $video_url, $matches);
					$vimeo_id = $matches[1] ?? '';
					if ($vimeo_id) {
						$custom_embed_url = 'https://player.vimeo.com/video/' . $vimeo_id . '?autoplay='. $default_playfeatured_video . '&loop=1&muted=1&background=1';
					}
				} 
				echo  '<div class="ndxstudio-product-play">Play</div><div class="ndxstudio-product-pause">Pause</div>';
				echo  '</div>';
			} else {
					echo '<div class="primary-image"><img src="'.esc_url($primary_image_src).'" alt="'.esc_attr__('Shop Primary Image', 'quizora').'" /></div>'; }
					if ($secondary_image_src) echo '<div class="secondary-image"><img src="'.esc_url($secondary_image_src).'" alt="'.esc_attr__('Shop Secondary Image', 'quizora').'" /></div>';

				echo '</a>';
			}

			// Content

			if($product_thumb_content) {

				quizora_shop_woo_loop_product_thumb_content_setup($product_thumb_content);

				echo '<div class="product-thumb-content" '.quizora_html_output($product_thumb_content_overlay_bgcolor).'>';
					do_action('quizora_woo_loop_product_thumb_content', 'thumb');
					remove_all_actions('quizora_woo_loop_product_thumb_content');
				echo '</div>';

			}

		echo "</div>";

	}

	add_action( 'woocommerce_before_shop_loop_item_title', 'quizora_shop_woo_loop_product_thumbnail', 10 );

}

?>