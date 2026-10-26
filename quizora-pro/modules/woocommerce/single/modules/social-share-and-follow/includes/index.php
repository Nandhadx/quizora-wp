<?php

/*
* Sociable Share or Follow Frontend
*/

if( ! function_exists( 'quizora_shop_single_product_sociable_share_follow' ) ) {
	function quizora_shop_single_product_sociable_share_follow($product_id, $share_follow_type, $social_icon_style, $social_icon_radius, $social_icon_inline_alignment) {

		$sstitle = get_the_title($product_id);
		$ssurl = get_permalink($product_id);

		$output = '';

		$social_icon_style_cls = '';
		if($social_icon_style != '') {
			$social_icon_style_cls = 'style-'.$social_icon_style;
		}

		$social_icon_radius_cls = '';
		if($social_icon_radius != '') {
			$social_icon_radius_cls = 'radius-'.$social_icon_radius;
		}

		$social_icon_inline_alignment_cls = '';
		if($social_icon_inline_alignment == 'true') {
			$social_icon_inline_alignment_cls = 'align-inline';
		}

	    if($share_follow_type == 'share') {

			$output .= '<div class="ndxstudio-single-product-share-container '.esc_attr($social_icon_style_cls).' '.esc_attr($social_icon_radius_cls).' '.esc_attr($social_icon_inline_alignment_cls).'">';

				$output .= '<a class="ndxstudio-single-product-share-item-icon">'.esc_html__('Share:', 'quizora-pro').'</a>';

                $output .= '<ul class="ndxstudio-single-product-share-list">';

				$settings = quizora_woo_single_core()->woo_default_settings();
				extract($settings);

					if($product_show_sharer_facebook) {
						$output .= '<li> <a href="//www.facebook.com/sharer.php?u='.esc_url($ssurl).'&amp;t='.urlencode($sstitle).'" title="facebook" target="_blank"> <span class="ndxstudioicon-facebook"></span>  </a> </li>';
					}
					if($product_show_sharer_instagram) {
						$instagram_profile_url = 'https://www.instagram.com/'; 
						$output .= '<li> <a href="'.esc_url($instagram_profile_url).'" title="Instagram" target="_blank"> <span class="ndxstudioicon-instagram"></span>  </a> </li>';
					}
					if($product_show_sharer_delicious) {
						$output .= '<li> <a href="//del.icio.us/post?url='.esc_url($ssurl).'&amp;title='.urlencode($sstitle).'" title="delicious" target="_blank"> <span class="ndxstudioicon-delicious"></span>  </a> </li>';
					}
					if($product_show_sharer_digg) {
						$output .= '<li> <a href="//digg.com/submit?phase=2&amp;url='.esc_url($ssurl).'&amp;title='.urlencode($sstitle).'" title="digg" target="_blank"> <span class="ndxstudioicon-digg"></span>  </a> </li>';
					}
					if($product_show_sharer_twitter) {
						$output .= '<li> <a href="//twitter.com/home/?status='.esc_url($ssurl).':'.urlencode($sstitle).'" title="twitter" target="_blank"> <span class="ndxstudio-icon-ext-x-icon"></span>  </a> </li>';
					}
					if($product_show_sharer_linkedin) {
						$output .= '<li> <a href="//www.linkedin.com/shareArticle?mini=true&amp;title='.urlencode($sstitle).'&amp;url='.esc_url($ssurl).'" title="linkedin" target="_blank"> <span class="ndxstudioicon-linkedin"></span>  </a> </li>';
					}
					if($product_show_sharer_pinterest) {

						$featured_image_id = get_post_thumbnail_id($product_id);
						$image_details = wp_get_attachment_image_src($featured_image_id, 'full');

						$media = $image_details[0];

						$output .= '<li> <a href="//pinterest.com/pin/create/button/?url='.esc_url($ssurl).'&amp;media='.esc_url($media).'" title="pinterest" target="_blank"> <span class="ndxstudioicon-pinterest"></span>  </a> </li>';

					}
					if($product_show_sharer_stumbleupon == 'true') {
						$output .= '<li> <a href="//www.stumbleupon.com/submit?url='.esc_url($ssurl).'&amp;title='.urlencode($sstitle).'" title="stumbleupon" target="_blank"> <span class="ndxstudioicon-stumbleupon"></span>  </a> </li>';
					}
					if($product_show_sharer_googleplus == 'true') {
						$output .= '<li> <a href="//plus.google.com/share?url='.esc_url($ssurl).'" title="googleplus" target="_blank" onclick="javascript:window.open(this.href,\"\",\"menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=600,width=600\");return false;"> <span class="ndxstudioicon-google-plus"></span>  </a> </li>';
					}

				$output .= '</ul>';

			$output .= '</div>';

		} else if($share_follow_type == 'follow') {

			$social_follow = quizora_shop_sociable_follow_list();

			$list = '';
			$socials_selected = array ();
			foreach($social_follow as $socialfollow_key => $socialfollow) {

				$show_follow_option = quizora_customizer_settings( 'ndxstudio-single-product-show-follow-'.$socialfollow_key );
				if($show_follow_option == 'true') {
					$follow_link = quizora_customizer_settings( 'ndxstudio-single-product-follow-'.$socialfollow_key.'-link' );
					$list .= '<li class="'.esc_attr( $socialfollow_key ).'"><a target="_blank" href="'.esc_url( $follow_link ).'"></a></li>';
				}

			}

			if(!empty( $list )) {

				$output .= '<div class="ndxstudio-single-product-follow-container '.esc_attr($social_icon_style_cls).' '.esc_attr($social_icon_radius_cls).' '.esc_attr($social_icon_inline_alignment_cls).'">';
					$output .= '<a class="ndxstudio-single-product-follow-item-icon">'.esc_html__('Follow', 'quizora-pro').'</a>';
					$output .= '<ul class="ndxstudio-single-product-follow-list">'.$list.'</ul>';
				$output .= '</div>';

			}

		}

		return $output;
	}
}

/*
* Sociable Follow List
*/

if( !function_exists( 'quizora_shop_sociable_follow_list' ) ) {

	function quizora_shop_sociable_follow_list() {

		  $social_follow = array (
			'delicious'   => esc_html__('Delicious', 'quizora-pro'),
			'deviantart'  => esc_html__('Deviantart', 'quizora-pro'),
			'digg'        => esc_html__('Digg', 'quizora-pro'),
			'dribbble'    => esc_html__('Dribbble', 'quizora-pro'),
			'envelope'    => esc_html__('Envelope', 'quizora-pro'),
			'facebook'    => esc_html__('Facebook', 'quizora-pro'),
			'flickr'      => esc_html__('Flickr', 'quizora-pro'),
			'google-plus' => esc_html__('Google Plus', 'quizora-pro'),
			'instagram'   => esc_html__('Instagram', 'quizora-pro'),
			'lastfm'      => esc_html__('Lastfm', 'quizora-pro'),
			'linkedin'    => esc_html__('Linkedin', 'quizora-pro'),
			'myspace'     => esc_html__('Myspace', 'quizora-pro'),
			'pinterest'   => esc_html__('Pinterest', 'quizora-pro'),
			'reddit'      => esc_html__('Reddit', 'quizora-pro'),
			'rss'         => esc_html__('RSS', 'quizora-pro'),
			'skype'       => esc_html__('Skype', 'quizora-pro'),
			'stumbleupon' => esc_html__('Stumbleupon', 'quizora-pro'),
			'tumblr'      => esc_html__('Tumblr', 'quizora-pro'),
			'twitter'     => esc_html__('Twitter', 'quizora-pro'),
			'viadeo'      => esc_html__('Viadeo', 'quizora-pro'),
			'vimeo'       => esc_html__('Vimeo', 'quizora-pro'),
			'yahoo'       => esc_html__('Yahoo', 'quizora-pro'),
			'youtube'     => esc_html__('Youtube', 'quizora-pro')
		);

		  return $social_follow;

	}

}