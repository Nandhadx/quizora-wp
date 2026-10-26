<?php
if ( ! class_exists( 'QuizoraPlusBackendMenuWalker' ) ) {

	class QuizoraPlusBackendMenuWalker {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {
        	add_filter( 'wp_edit_nav_menu_walker', array( $this, 'quizora_edit_nav_menu' ) );
        	add_action( 'wp_update_nav_menu_item', array( $this, 'quizora_update_menu_item'), 10, 2 );
   			add_filter( 'wp_setup_nav_menu_item', array( $this, 'quizora_add_custom_nav_fields' ) );
		}

        function quizora_edit_nav_menu( $walker ) {
            return 'Quizora_Walker_Nav_Menu_Edit';
		}

        function quizora_update_menu_item( $menu_id, $menu_item_db_id ) {
            if ( is_array( $_REQUEST['menu-item-ndxstudio-menu-icon']) ) {
                $image_value = quizora_sanitization($_REQUEST['menu-item-ndxstudio-menu-icon'][$menu_item_db_id]);
                update_post_meta( $menu_item_db_id, '_ndxstudio-menu-icon', $image_value );
            }

            if ( is_array( $_REQUEST['menu-item-ndxstudio-menu-image']) ) {
                $image_value = quizora_sanitization($_REQUEST['menu-item-ndxstudio-menu-image'][$menu_item_db_id]);
                update_post_meta( $menu_item_db_id, '_ndxstudio-menu-image', $image_value );
            }

            if ( is_array( $_REQUEST['menu-item-ndxstudio-menu-image-position']) ) {
                $image_value = quizora_sanitization($_REQUEST['menu-item-ndxstudio-menu-image-position'][$menu_item_db_id]);
                update_post_meta( $menu_item_db_id, '_ndxstudio-menu-image-position', $image_value );
            }

            if ( is_array( $_REQUEST['ndxstudio-menu-item-child-animation']) ) {
                $animation = quizora_sanitization($_REQUEST['ndxstudio-menu-item-child-animation'][$menu_item_db_id]);
                update_post_meta( $menu_item_db_id, '_ndxstudio-child-menu-animation', $animation );
            }

            if ( is_array( $_REQUEST['menu-item-ndxstudio-menu-custom-label']) ) {
                $animation = quizora_sanitization($_REQUEST['menu-item-ndxstudio-menu-custom-label'][$menu_item_db_id]);
                update_post_meta( $menu_item_db_id, '_ndxstudio-menu-custom-label', $animation );
            }

            if ( is_array( $_REQUEST['menu-item-ndxstudio-menu-custom-label-type']) ) {
                $animation = quizora_sanitization($_REQUEST['menu-item-ndxstudio-menu-custom-label-type'][$menu_item_db_id]);
                update_post_meta( $menu_item_db_id, '_ndxstudio-menu-custom-label-type', $animation );
            }
        }

        function quizora_add_custom_nav_fields( $menu_item ) {
			$menu_item->icon                 = get_post_meta( $menu_item->ID, '_ndxstudio-menu-icon', true );
			$menu_item->image                = get_post_meta( $menu_item->ID, '_ndxstudio-menu-image', true );
			$menu_item->icon_position        = get_post_meta( $menu_item->ID, '_ndxstudio-menu-image-position', true );
			$menu_item->child_menu_animation = get_post_meta( $menu_item->ID, '_ndxstudio-child-menu-animation', true );

			$menu_item->custom_label         = get_post_meta( $menu_item->ID, '_ndxstudio-menu-custom-label', true );
			$menu_item->custom_label_type    = get_post_meta( $menu_item->ID, '_ndxstudio-menu-custom-label-type', true );

            return $menu_item;
        }
	}
}

QuizoraPlusBackendMenuWalker::instance();

if( ! class_exists( 'Quizora_Walker_Nav_Menu_Edit' ) ) {

	class Quizora_Walker_Nav_Menu_Edit extends Walker_Nav_Menu {

		public function start_lvl( &$output, $depth = 0, $args = array() ) {}

		public function end_lvl( &$output, $depth = 0, $args = array() ) {}

		public function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
			global $_wp_nav_menu_max_depth;
			$_wp_nav_menu_max_depth = $depth > $_wp_nav_menu_max_depth ? $depth : $_wp_nav_menu_max_depth;

			ob_start();
			$item_id      = esc_attr( $item->ID );
			$removed_args = array(
				'action',
				'customlink-tab',
				'edit-menu-item',
				'menu-item',
				'page-tab',
				'_wpnonce',
			);

			$original_title = false;

			if ( 'taxonomy' == $item->type ) {
				$original_object = get_term( (int) $item->object_id, $item->object );
				if ( $original_object && ! is_wp_error( $original_title ) ) {
					$original_title = $original_object->name;
				}
			} elseif ( 'post_type' == $item->type ) {
				$original_object = get_post( $item->object_id );
				if ( $original_object ) {
					$original_title = get_the_title( $original_object->ID );
				}
			} elseif ( 'post_type_archive' == $item->type ) {
				$original_object = get_post_type_object( $item->object );
				if ( $original_object ) {
					$original_title = $original_object->labels->archives;
				}
			}

			$classes = array(
				'menu-item menu-item-depth-' . esc_attr($depth),
				'menu-item-' . esc_attr( $item->object ),
				'menu-item-edit-' . ( ( isset( $_GET['edit-menu-item'] ) && $item_id == quizora_sanitization($_GET['edit-menu-item']) ) ? 'active' : 'inactive' ),
			);

			$title = $item->title;

			if ( ! empty( $item->_invalid ) ) {
				$classes[] = 'menu-item-invalid';
				/* translators: %s: Title of an invalid menu item. */
				$title = sprintf( esc_html__( '%s (Invalid)','quizora-plus' ), $item->title );
			} elseif ( isset( $item->post_status ) && 'draft' == $item->post_status ) {
				$classes[] = 'pending';
				/* translators: %s: Title of a menu item in draft status. */
				$title = sprintf( esc_html__( '%s (Pending)','quizora-plus' ), $item->title );
			}

			$title = ( ! isset( $item->label ) || '' == $item->label ) ? $title : $item->label;

			$submenu_text = '';
			if ( 0 == $depth ) {
				$submenu_text = 'style="display: none;"';
			}

			?>
			<li id="menu-item-<?php echo esc_attr( $item_id ); ?>" class="<?php echo implode( ' ', $classes ); ?>">
				<div class="menu-item-bar">
					<div class="menu-item-handle">
						<span class="item-title"><span class="menu-item-title"><?php echo esc_html( $title ); ?></span> <span class="is-submenu" <?php echo quizora_html_output($submenu_text); ?>><?php _e( 'sub item','quizora-plus' ); ?></span></span>
						<span class="item-controls">
							<span class="item-type"><?php echo esc_html( $item->type_label ); ?></span>
							<span class="item-order hide-if-js">
								<?php
								printf(
									'<a href="%s" class="item-move-up" aria-label="%s">&#8593;</a>',
									wp_nonce_url(
										add_query_arg(
											array(
												'action'    => 'move-up-menu-item',
												'menu-item' => $item_id,
											),
											remove_query_arg( $removed_args, admin_url( 'nav-menus.php' ) )
										),
										'move-menu_item'
									),
									esc_attr__( 'Move up', 'quizora-plus' )
								);
								?>
								|
								<?php
								printf(
									'<a href="%s" class="item-move-down" aria-label="%s">&#8595;</a>',
									wp_nonce_url(
										add_query_arg(
											array(
												'action'    => 'move-down-menu-item',
												'menu-item' => $item_id,
											),
											remove_query_arg( $removed_args, admin_url( 'nav-menus.php' ) )
										),
										'move-menu_item'
									),
									esc_attr__( 'Move down', 'quizora-plus' )
								);
								?>
							</span>
							<?php
							if ( isset( $_GET['edit-menu-item'] ) && $item_id == quizora_sanitization($_GET['edit-menu-item']) ) {
								$edit_url = admin_url( 'nav-menus.php' );
							} else {
								$edit_url = add_query_arg(
									array(
										'edit-menu-item' => $item_id,
									),
									remove_query_arg( $removed_args, admin_url( 'nav-menus.php#menu-item-settings-' . esc_attr($item_id) ) )
								);
							}

							printf(
								'<a class="item-edit" id="edit-%s" href="%s" aria-label="%s"><span class="screen-reader-text">%s</span></a>',
								$item_id,
								$edit_url,
								esc_attr__( 'Edit menu item', 'quizora-plus' ),
								__( 'Edit', 'quizora-plus' )
							);
							?>
						</span>
					</div>
				</div>

				<div class="menu-item-settings wp-clearfix" id="menu-item-settings-<?php echo esc_attr( $item_id ); ?>">
					<?php if ( 'custom' == $item->type ) : ?>
						<p class="field-url description description-wide">
							<label for="edit-menu-item-url-<?php echo esc_attr( $item_id ); ?>">
								<?php esc_html_e( 'URL','quizora-plus' ); ?><br />
								<input type="text" id="edit-menu-item-url-<?php echo esc_attr( $item_id ); ?>" class="widefat code edit-menu-item-url" name="menu-item-url[<?php echo esc_attr( $item_id ); ?>]" value="<?php echo esc_attr( $item->url ); ?>" />
							</label>
						</p>
					<?php endif; ?>
					<p class="description description-wide">
						<label for="edit-menu-item-title-<?php echo esc_attr( $item_id ); ?>">
							<?php esc_html_e( 'Navigation Label', 'quizora-plus' ); ?><br />
							<input type="text" id="edit-menu-item-title-<?php echo esc_attr( $item_id ); ?>" class="widefat edit-menu-item-title" name="menu-item-title[<?php echo esc_attr( $item_id ); ?>]" value="<?php echo esc_attr( $item->title ); ?>" />
						</label>
					</p>
					<p class="field-title-attribute field-attr-title description description-wide">
						<label for="edit-menu-item-attr-title-<?php echo esc_attr( $item_id ); ?>">
							<?php esc_html_e( 'Title Attribute', 'quizora-plus' ); ?><br />
							<input type="text" id="edit-menu-item-attr-title-<?php echo esc_attr( $item_id ); ?>" class="widefat edit-menu-item-attr-title" name="menu-item-attr-title[<?php echo esc_attr( $item_id ); ?>]" value="<?php echo esc_attr( $item->post_excerpt ); ?>" />
						</label>
					</p>
					<p class="field-link-target description">
						<label for="edit-menu-item-target-<?php echo esc_attr( $item_id ); ?>">
							<input type="checkbox" id="edit-menu-item-target-<?php echo esc_attr( $item_id ); ?>" value="_blank" name="menu-item-target[<?php echo esc_attr( $item_id ); ?>]"<?php checked( $item->target, '_blank' ); ?> />
							<?php esc_html_e( 'Open link in a new tab','quizora-plus' ); ?>
						</label>
					</p>
					<p class="field-css-classes description description-thin">
						<label for="edit-menu-item-classes-<?php echo esc_attr( $item_id ); ?>">
							<?php esc_html_e( 'CSS Classes (optional)','quizora-plus' ); ?><br />
							<input type="text" id="edit-menu-item-classes-<?php echo esc_attr( $item_id ); ?>" class="widefat code edit-menu-item-classes" name="menu-item-classes[<?php echo esc_attr( $item_id ); ?>]" value="<?php echo esc_attr( implode( ' ', $item->classes ) ); ?>" />
						</label>
					</p>
					<p class="field-xfn description description-thin">
						<label for="edit-menu-item-xfn-<?php echo esc_attr( $item_id ); ?>">
							<?php esc_html_e( 'Link Relationship (XFN)','quizora-plus' ); ?><br />
							<input type="text" id="edit-menu-item-xfn-<?php echo esc_attr( $item_id ); ?>" class="widefat code edit-menu-item-xfn" name="menu-item-xfn[<?php echo esc_attr( $item_id ); ?>]" value="<?php echo esc_attr( $item->xfn ); ?>" />
						</label>
					</p>
					<p class="field-description description description-wide">
						<label for="edit-menu-item-description-<?php echo esc_attr( $item_id ); ?>">
							<?php esc_html_e( 'Description','quizora-plus' ); ?><br />
							<textarea id="edit-menu-item-description-<?php echo esc_attr( $item_id ); ?>" class="widefat edit-menu-item-description" rows="3" cols="20" name="menu-item-description[<?php echo esc_attr( $item_id ); ?>]"><?php echo esc_html( $item->description ); // textarea_escaped ?></textarea>
							<span class="description"><?php esc_html_e( 'The description will be displayed in the menu if the current theme supports it.','quizora-plus' ); ?></span>
						</label>
					</p>
					<!-- Custom Fields -->

						<?php $menu_custom_label = get_post_meta( $item->ID, "_ndxstudio-menu-custom-label",true);?>
						<p class="field-ndxstudio-menu-custom-label description description-wide">
							<label for="edit-menu-item-ndxstudio-menu-custom-label-<?php echo esc_attr( $item_id ); ?>">
								<?php esc_html_e( 'Custom Label','quizora-plus' ); ?><br />
								<input type="text" id="edit-menu-ndxstudio-menu-custom-label-<?php echo esc_attr( $item_id ); ?>" class="widefat code edit-menu-item-ndxstudio-menu-custom-label" name="menu-item-ndxstudio-menu-custom-label[<?php echo esc_attr( $item_id ); ?>]" value="<?php echo esc_attr( $menu_custom_label ); ?>" />
							</label>
						</p>

						<?php $menu_custom_label_type = get_post_meta( $item->ID, "_ndxstudio-menu-custom-label-type",true);?>
						<p class="field-ndxstudio-menu-custom-label-type description description-wide">
							<label for="edit-menu-item-ndxstudio-menu-custom-label-type-<?php echo esc_attr( $item_id ); ?>">
								<?php esc_html_e( 'Custom Label Type','quizora-plus' ); ?><br />
								<select id="edit-menu-item-ndxstudio-menu-custom-label-type-<?php echo esc_attr($item_id); ?>" class="widefat edit-menu-item-ndxstudio-menu-custom-label-type" name="menu-item-ndxstudio-menu-custom-label-type[<?php echo esc_attr($item_id);?>]">
			                        <option value="menu-custom-label-red" <?php selected( $menu_custom_label_type, 'menu-custom-label-red' ); ?>><?php esc_html_e('BG Red Text White ','quizora-plus');?></option>
			                        <option value="menu-custom-label-green" <?php selected( $menu_custom_label_type, 'menu-custom-label-green' ); ?>><?php esc_html_e('BG Green Text White','quizora-plus');?></option>
			                        <option value="menu-custom-label-blue" <?php selected( $menu_custom_label_type, 'menu-custom-label-blue' ); ?>><?php esc_html_e('BG Blue Text White','quizora-plus');?></option>
			                        <option value="menu-custom-label-white" <?php selected( $menu_custom_label_type, 'menu-custom-label-white' ); ?>><?php esc_html_e('BG White Text Black','quizora-plus');?></option>
			                        <option value="menu-custom-label-black" <?php selected( $menu_custom_label_type, 'menu-custom-label-black' ); ?>><?php esc_html_e('BG Black Text White','quizora-plus');?></option>
								</select>
							</label>
						</p>

						<?php $menu_icon = get_post_meta( $item->ID, "_ndxstudio-menu-icon",true);?>
						<p class="field-ndxstudio-menu-icon description description-wide">
							<label for="edit-menu-item-ndxstudio-menu-icon-<?php echo esc_attr( $item_id ); ?>">
								<?php esc_html_e( 'Menu Icon','quizora-plus' ); ?><br />
								<input type="text" id="edit-menu-ndxstudio-menu-icon-<?php echo esc_attr( $item_id ); ?>" class="widefat code edit-menu-item-ndxstudio-menu-icon" name="menu-item-ndxstudio-menu-icon[<?php echo esc_attr( $item_id ); ?>]" value="<?php echo esc_attr( $menu_icon ); ?>" />
							</label>
						</p>

						<?php $menu_image = get_post_meta( $item->ID, "_ndxstudio-menu-image",true);?>
						<p class="field-ndxstudio-menu-image description description-wide">
							<label for="edit-menu-item-ndxstudio-menu-image-<?php echo esc_attr( $item_id ); ?>">
								<?php esc_html_e( 'Menu Image','quizora-plus' ); ?><br />
								<input type="text" id="edit-menu-ndxstudio-menu-image-<?php echo esc_attr( $item_id ); ?>" class="widefat code edit-menu-item-ndxstudio-menu-image" name="menu-item-ndxstudio-menu-image[<?php echo esc_attr( $item_id ); ?>]" value="<?php echo esc_attr( $menu_image ); ?>" />
								<span class="description"><?php esc_html_e('Please use image url',  'quizora-plus'); ?></span>
							</label>
						</p>

						<?php $menu_image_pos = get_post_meta( $item->ID, "_ndxstudio-menu-image-position",true);?>
						<p class="field-ndxstudio-menu-image-position description description-wide">
							<label for="edit-menu-item-ndxstudio-menu-position-<?php echo esc_attr( $item_id ); ?>">
								<?php esc_html_e( 'Menu Icon / Image Position','quizora-plus' ); ?><br />
								<select id="edit-menu-item-ndxstudio-menu-image-position-<?php echo esc_attr($item_id); ?>" class="widefat edit-menu-item-ndxstudio-menu-image-position" name="menu-item-ndxstudio-menu-image-position[<?php echo esc_attr($item_id);?>]">
			                        <option value="left" <?php selected( $menu_image_pos, 'left' ); ?>><?php esc_html_e('Left','quizora-plus');?></option>
			                        <option value="top-left" <?php selected( $menu_image_pos, 'top-left' ); ?>><?php esc_html_e('Top - Left','quizora-plus');?></option>
			                        <option value="right" <?php selected( $menu_image_pos, 'right' ); ?>><?php esc_html_e('Right','quizora-plus');?></option>
			                        <option value="top-right" <?php selected( $menu_image_pos, 'top-right' ); ?>><?php esc_html_e('Top - Right','quizora-plus');?></option>
			                        <option value="top-center" <?php selected( $menu_image_pos, 'top-center' ); ?>><?php esc_html_e('Top - Center','quizora-plus');?></option>
								</select>
								<span class="description"><?php esc_html_e('Please select image position',  'quizora-plus'); ?></span>
							</label>
						</p>

						<?php $sub_menu_anim = get_post_meta( $item->ID, "_ndxstudio-child-menu-animation", true);?>
						<p class="field-ndxstudio-menu-child-animation description description-wide">
							<label for="edit-menu-item-ndxstudio-menu-child-animation-<?php echo esc_attr( $item_id ); ?>">
								<?php esc_html_e( 'Child Menu Animation','quizora-plus' ); ?><br />
								<select id="edit-menu-item-ndxstudio-menu-child-animation-<?php echo esc_attr($item_id); ?>" class="widefat edit-menu-item-ndxstudio-menu-item-child-animation" name="ndxstudio-menu-item-child-animation[<?php echo esc_attr($item_id);?>]"><?php
									$animations = apply_filters( 'quizora_child_menu_animations', array( '' => esc_html__('None','quizora-plus'),
										"animate ndxstudio_bigEntrance"        =>  esc_html__("bigEntrance",'quizora-plus'),
										"animate ndxstudio_bounce"             =>  esc_html__("bounce",'quizora-plus'),
										"animate ndxstudio_bounceIn"           =>  esc_html__("bounceIn",'quizora-plus'),
										"animate ndxstudio_bounceInDown"       =>  esc_html__("bounceInDown",'quizora-plus'),
										"animate ndxstudio_bounceInLeft"       =>  esc_html__("bounceInLeft",'quizora-plus'),
										"animate ndxstudio_bounceInRight"      =>  esc_html__("bounceInRight",'quizora-plus'),
										"animate ndxstudio_bounceInUp"         =>  esc_html__("bounceInUp",'quizora-plus'),
										"animate ndxstudio_bounceOut"          =>  esc_html__("bounceOut",'quizora-plus'),
										"animate ndxstudio_bounceOutDown"      =>  esc_html__("bounceOutDown",'quizora-plus'),
										"animate ndxstudio_bounceOutLeft"      =>  esc_html__("bounceOutLeft",'quizora-plus'),
										"animate ndxstudio_bounceOutRight"     =>  esc_html__("bounceOutRight",'quizora-plus'),
										"animate ndxstudio_bounceOutUp"        =>  esc_html__("bounceOutUp",'quizora-plus'),
										"animate ndxstudio_expandOpen"         =>  esc_html__("expandOpen",'quizora-plus'),
										"animate ndxstudio_expandUp"           =>  esc_html__("expandUp",'quizora-plus'),
										"animate ndxstudio_fadeIn"             =>  esc_html__("fadeIn",'quizora-plus'),
										"animate ndxstudio_fadeInDown"         =>  esc_html__("fadeInDown",'quizora-plus'),
										"animate ndxstudio_fadeInDownBig"      =>  esc_html__("fadeInDownBig",'quizora-plus'),
										"animate ndxstudio_fadeInLeft"         =>  esc_html__("fadeInLeft",'quizora-plus'),
										"animate ndxstudio_fadeInLeftBig"      =>  esc_html__("fadeInLeftBig",'quizora-plus'),
										"animate ndxstudio_fadeInRight"        =>  esc_html__("fadeInRight",'quizora-plus'),
										"animate ndxstudio_fadeInRightBig"     =>  esc_html__("fadeInRightBig",'quizora-plus'),
										"animate ndxstudio_fadeInUp"           =>  esc_html__("fadeInUp",'quizora-plus'),
										"animate ndxstudio_fadeInUpBig"        =>  esc_html__("fadeInUpBig",'quizora-plus'),
										"animate ndxstudio_fadeOut"            =>  esc_html__("fadeOut",'quizora-plus'),
										"animate ndxstudio_fadeOutDownBig"     =>  esc_html__("fadeOutDownBig",'quizora-plus'),
										"animate ndxstudio_fadeOutLeft"        =>  esc_html__("fadeOutLeft",'quizora-plus'),
										"animate ndxstudio_fadeOutLeftBig"     =>  esc_html__("fadeOutLeftBig",'quizora-plus'),
										"animate ndxstudio_fadeOutRight"       =>  esc_html__("fadeOutRight",'quizora-plus'),
										"animate ndxstudio_fadeOutUp"          =>  esc_html__("fadeOutUp",'quizora-plus'),
										"animate ndxstudio_fadeOutUpBig"       =>  esc_html__("fadeOutUpBig",'quizora-plus'),
										"animate ndxstudio_flash"              =>  esc_html__("flash",'quizora-plus'),
										"animate ndxstudio_flip"               =>  esc_html__("flip",'quizora-plus'),
										"animate ndxstudio_flipInX"            =>  esc_html__("flipInX",'quizora-plus'),
										"animate ndxstudio_flipInY"            =>  esc_html__("flipInY",'quizora-plus'),
										"animate ndxstudio_flipOutX"           =>  esc_html__("flipOutX",'quizora-plus'),
										"animate ndxstudio_flipOutY"           =>  esc_html__("flipOutY",'quizora-plus'),
										"animate ndxstudio_floating"           =>  esc_html__("floating",'quizora-plus'),
										"animate ndxstudio_hatch"              =>  esc_html__("hatch",'quizora-plus'),
										"animate ndxstudio_hinge"              =>  esc_html__("hinge",'quizora-plus'),
										"animate ndxstudio_lightSpeedIn"       =>  esc_html__("lightSpeedIn",'quizora-plus'),
										"animate ndxstudio_lightSpeedOut"      =>  esc_html__("lightSpeedOut",'quizora-plus'),
										"animate ndxstudio_pullDown"           =>  esc_html__("pullDown",'quizora-plus'),
										"animate ndxstudio_pullUp"             =>  esc_html__("pullUp",'quizora-plus'),
										"animate ndxstudio_pulse"              =>  esc_html__("pulse",'quizora-plus'),
										"animate ndxstudio_rollIn"             =>  esc_html__("rollIn",'quizora-plus'),
										"animate ndxstudio_rollOut"            =>  esc_html__("rollOut",'quizora-plus'),
										"animate ndxstudio_rotateIn"           =>  esc_html__("rotateIn",'quizora-plus'),
										"animate ndxstudio_rotateInDownLeft"   =>  esc_html__("rotateInDownLeft",'quizora-plus'),
										"animate ndxstudio_rotateInDownRight"  =>  esc_html__("rotateInDownRight",'quizora-plus'),
										"animate ndxstudio_rotateInUpLeft"     =>  esc_html__("rotateInUpLeft",'quizora-plus'),
										"animate ndxstudio_rotateInUpRight"    =>  esc_html__("rotateInUpRight",'quizora-plus'),
										"animate ndxstudio_rotateOut"          =>  esc_html__("rotateOut",'quizora-plus'),
										"animate ndxstudio_rotateOutDownRight" =>  esc_html__("rotateOutDownRight",'quizora-plus'),
										"animate ndxstudio_rotateOutUpLeft"    =>  esc_html__("rotateOutUpLeft",'quizora-plus'),
										"animate ndxstudio_rotateOutUpRight"   =>  esc_html__("rotateOutUpRight",'quizora-plus'),
										"animate ndxstudio_shake"              =>  esc_html__("shake",'quizora-plus'),
										"animate ndxstudio_slideDown"          =>  esc_html__("slideDown",'quizora-plus'),
										"animate ndxstudio_slideExpandUp"      =>  esc_html__("slideExpandUp",'quizora-plus'),
										"animate ndxstudio_slideLeft"          =>  esc_html__("slideLeft",'quizora-plus'),
										"animate ndxstudio_slideRight"         =>  esc_html__("slideRight",'quizora-plus'),
										"animate ndxstudio_slideUp"            =>  esc_html__("slideUp",'quizora-plus'),
										"animate ndxstudio_stretchLeft"        =>  esc_html__("stretchLeft",'quizora-plus'),
										"animate ndxstudio_stretchRight"       =>  esc_html__("stretchRight",'quizora-plus'),
										"animate ndxstudio_swing"              =>  esc_html__("swing",'quizora-plus'),
										"animate ndxstudio_tada"               =>  esc_html__("tada",'quizora-plus'),
										"animate ndxstudio_tossing"            =>  esc_html__("tossing",'quizora-plus'),
										"animate ndxstudio_wobble"             =>  esc_html__("wobble",'quizora-plus'),
										"animate ndxstudio_fadeOutDown"        =>  esc_html__("fadeOutDown",'quizora-plus'),
										"animate ndxstudio_fadeOutRightBig"    =>  esc_html__("fadeOutRightBig",'quizora-plus'),
										"animate ndxstudio_rotateOutDownLeft"  =>  esc_html__("rotateOutDownLeft",'quizora-plus')
									) );

									foreach( $animations as $key => $value ) { ?>
										<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $sub_menu_anim, $key, true ); ?>><?php echo esc_html ( $value ); ?></option><?php
									}?>
								</select>
								<span class="description"><?php esc_html_e('Please select child menu animation.',  'quizora-plus'); ?></span>
							</label>
						</p>

					<!-- Custom Fields -->

					<?php do_action( 'wp_nav_menu_item_custom_fields', $item_id, $item, $depth, $args ); ?>

					<fieldset class="field-move hide-if-no-js description description-wide">
						<span class="field-move-visual-label" aria-hidden="true"><?php esc_html_e( 'Move','quizora-plus' ); ?></span>
						<button type="button" class="button-link menus-move menus-move-up" data-dir="up"><?php esc_html_e( 'Up one','quizora-plus' ); ?></button>
						<button type="button" class="button-link menus-move menus-move-down" data-dir="down"><?php esc_html_e( 'Down one','quizora-plus' ); ?></button>
						<button type="button" class="button-link menus-move menus-move-left" data-dir="left"></button>
						<button type="button" class="button-link menus-move menus-move-right" data-dir="right"></button>
						<button type="button" class="button-link menus-move menus-move-top" data-dir="top"><?php esc_html_e( 'To the top','quizora-plus' ); ?></button>
					</fieldset>

					<div class="menu-item-actions description-wide submitbox">
						<?php if ( 'custom' !== $item->type && false !== $original_title ) : ?>
							<p class="link-to-original">
								<?php
								/* translators: %s: Link to menu item's original object. */
								printf( esc_html__( 'Original: %s','quizora-plus' ), '<a href="' . esc_attr( $item->url ) . '">' . esc_html( $original_title ) . '</a>' );
								?>
							</p>
						<?php endif; ?>

						<?php
						printf(
							'<a class="item-delete submitdelete deletion" id="delete-%s" href="%s">%s</a>',
							$item_id,
							wp_nonce_url(
								add_query_arg(
									array(
										'action'    => 'delete-menu-item',
										'menu-item' => $item_id,
									),
									admin_url( 'nav-menus.php' )
								),
								'delete-menu_item_' . esc_attr($item_id)
							),
							__( 'Remove', 'quizora-plus' )
						);
						?>
						<span class="meta-sep hide-if-no-js"> | </span>
						<?php
						printf(
							'<a class="item-cancel submitcancel hide-if-no-js" id="cancel-%s" href="%s#menu-item-settings-%s">%s</a>',
							$item_id,
							esc_url(
								add_query_arg(
									array(
										'edit-menu-item' => $item_id,
										'cancel'         => time(),
									),
									admin_url( 'nav-menus.php' )
								)
							),
							$item_id,
							__( 'Cancel','quizora-plus' )
						);
						?>
					</div>

					<input class="menu-item-data-db-id" type="hidden" name="menu-item-db-id[<?php echo esc_attr( $item_id ); ?>]" value="<?php echo esc_attr( $item_id ); ?>" />
					<input class="menu-item-data-object-id" type="hidden" name="menu-item-object-id[<?php echo esc_attr( $item_id ); ?>]" value="<?php echo esc_attr( $item->object_id ); ?>" />
					<input class="menu-item-data-object" type="hidden" name="menu-item-object[<?php echo esc_attr( $item_id ); ?>]" value="<?php echo esc_attr( $item->object ); ?>" />
					<input class="menu-item-data-parent-id" type="hidden" name="menu-item-parent-id[<?php echo esc_attr( $item_id ); ?>]" value="<?php echo esc_attr( $item->menu_item_parent ); ?>" />
					<input class="menu-item-data-position" type="hidden" name="menu-item-position[<?php echo esc_attr( $item_id ); ?>]" value="<?php echo esc_attr( $item->menu_order ); ?>" />
					<input class="menu-item-data-type" type="hidden" name="menu-item-type[<?php echo esc_attr( $item_id ); ?>]" value="<?php echo esc_attr( $item->type ); ?>" />
				</div><!-- .menu-item-settings-->
				<ul class="menu-item-transport"></ul>
			<?php
			$output .= ob_get_clean();
		}
	}
}