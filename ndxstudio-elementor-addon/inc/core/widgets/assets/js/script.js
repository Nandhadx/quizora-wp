(function ($) {

    const ndxstudioWidgetsOptionsHandler = function($scope) {
		const animationEffectInstance = new ndxstudioWidgetsAnimationEffectHandlerInit($scope);
        animationEffectInstance.init();
        const inviewInstance = new ndxstudioWidgetsInViewHandlerInit($scope);
        inviewInstance.init();
		const darkModeInstance = new ndxstudioWidgetsDarkModeHandlerInit($scope);
		darkModeInstance.init();
    };

    const ndxstudioWidgetsAnimationEffectHandlerInit = function($scope) {

        const $self   = this,
            $window   = $(window),
            $widgetId = $scope.data('id'),
            $editMode = Boolean(elementorFrontend.isEditMode()),
			$activeBreakpoints = elementorFrontend.config.responsive.activeBreakpoints,
			$deviceMode = elementorFrontend.getCurrentDeviceMode();

		let $parallaxInstance;
		let $activeBreakpointkeys = [];
		let $animationEffectSettings = false;
		let $animationEffectBreakpointSettings = [];

		let $autoMoveElement;

		$self.init = function() {
			$self.animationEffectInit();
		};

		$self.animationEffectInit = function() {

			if($editMode) {
				$animationEffectSettings = $self.generateEditorSettings($widgetId);
			} else {
				$animationEffectSettings = $scope.data('settings') || false;
				$animationEffectSettings = (false !== $animationEffectSettings) ? $animationEffectSettings : false;
			}

			if(!$animationEffectSettings || $animationEffectSettings['ndxstudio_animation_effect'] === 'none') {
				return false;
			}

			// Updatebreakpoints
				$self.updateActiveBreakpoints();

			// Mouse Move Effect
				if($animationEffectSettings['ndxstudio_animation_effect'] === 'mouse-move') {
					$self.animationEffectMouseMove();
				}

			// Scroll Effect
				if($animationEffectSettings['ndxstudio_animation_effect'] === 'scroll') {
					$self.animationEffectScroll();
				}

			// Auto Moving Effect
				if($animationEffectSettings['ndxstudio_animation_effect'] === 'auto-movement') {
					$self.animationEffectAutoMovement();
				}

		};

		$self.generateEditorSettings = function($widgetId) {

            let $editorModels = null;
            let $editorSettings   = {};

            if(!window.elementor.hasOwnProperty('elements')) {
				return false;
			}

            $editorModels = window.elementor.elements.models;
            if(!$editorModels) {
				return false;
			}

			$.each( $editorModels, function( index, obj ) {
				$.each( obj.attributes.elements.models, function( index, obj ) {
					$.each( obj.attributes.elements.models, function( index, obj ) {
						if($widgetId === obj.id) {
							$editorSettings = obj.attributes.settings.attributes;
						}
					});
				});
            });

			let $ndxstudioEditorKeys = Object.keys($editorSettings).filter((key) => key.includes('ndxstudio'));
			let $ndxstudioEditorSettings = $ndxstudioEditorKeys.reduce((cur, key) => { return Object.assign(cur, { [key]: $editorSettings[key] })}, {});

			let $customDirections = [];
			if($ndxstudioEditorSettings['ndxstudio_ame_custom_directions']) {
				$.each( $ndxstudioEditorSettings['ndxstudio_ame_custom_directions'].models, function( index, obj ) {
					let $customDirection = obj.attributes;
					$customDirections.push($customDirection);
				});
			}
			$ndxstudioEditorSettings['ndxstudio_ame_custom_directions'] = $customDirections;

			return $ndxstudioEditorSettings;

        };

		$self.updateActiveBreakpoints = function() {

            $.each($activeBreakpoints, function (key, value) {
                if('widescreen' === key) {
                    $activeBreakpointkeys.push( 'desktop' );
                    $activeBreakpointkeys.push( key );
                } else {
                    $activeBreakpointkeys.push( key );
                }

            });

			if ( -1 === $activeBreakpointkeys.indexOf( 'widescreen' ) ) {
				$activeBreakpointkeys.push( 'desktop' );
			}

        };

		$self.getMouseMoveResponsiveSettings = function() {

            $activeBreakpointkeys.forEach( function( $breakpoint ) {

                if('desktop' === $breakpoint) {
                    $animationEffectBreakpointSettings[$breakpoint] = {
						'speed' : ($animationEffectSettings['ndxstudio_mme_speed']['size'] && '' != $animationEffectSettings['ndxstudio_mme_speed']['size']) ? $animationEffectSettings['ndxstudio_mme_speed']['size'] : 0.1,
						'depth' : ($animationEffectSettings['ndxstudio_mme_depth']['size'] && '' != $animationEffectSettings['ndxstudio_mme_depth']['size']) ? $animationEffectSettings['ndxstudio_mme_depth']['size'] : 1
					};
                } else {
                    $animationEffectBreakpointSettings[$breakpoint] = {
						'speed' : ($animationEffectSettings['ndxstudio_mme_speed_' + $breakpoint]['size'] && '' != $animationEffectSettings['ndxstudio_mme_speed_' + $breakpoint]['size']) ? $animationEffectSettings['ndxstudio_mme_speed_' + $breakpoint]['size'] : $animationEffectSettings['ndxstudio_mme_speed']['size'],
						'depth' : ($animationEffectSettings['ndxstudio_mme_depth_' + $breakpoint]['size'] && '' != $animationEffectSettings['ndxstudio_mme_depth_' + $breakpoint]['size']) ? $animationEffectSettings['ndxstudio_mme_depth_' + $breakpoint]['size'] : $animationEffectSettings['ndxstudio_mme_depth']['size']
					};
                }

            });

        };

		$self.animationEffectMouseMove = function() {

			// Responsivewise Options
				$self.getMouseMoveResponsiveSettings();

			// Get settings
				if(!$animationEffectBreakpointSettings[$deviceMode]) {
					return false;
				}

				const $speed = $animationEffectBreakpointSettings[$deviceMode].speed;
				const $depth = $animationEffectBreakpointSettings[$deviceMode].depth;
				const $moveAlong = $animationEffectSettings['ndxstudio_mme_move_along'] ? $animationEffectSettings['ndxstudio_mme_move_along'] : 'both';
				const $invertMovement = $animationEffectSettings['ndxstudio_mme_invert_movement'] ? Boolean($animationEffectSettings['ndxstudio_mme_invert_movement']) : false;

			// Wrap with div to apply mouse move effect

				let $options = {};

				$scope.wrapInner('<div class="ndxstudio-effect-mouse-move-wrapper layer" />')
				$scope.find('.ndxstudio-effect-mouse-move-wrapper').attr('data-depth', $depth);

				if($moveAlong === 'x-axis') {
					$options['scalarX'] = 10.0;
					$options['scalarY'] = 0.0;
				}
				if($moveAlong === 'y-axis') {
					$options['scalarX'] = 0.0;
					$options['scalarY'] = 10.0;
				}
				if($moveAlong === 'both') {
					$options['scalarX'] = 10.0;
					$options['scalarY'] = 10.0;
				}

				$options['frictionX'] = $speed;
				$options['frictionY'] = $speed;
				$options['invertX'] = $invertMovement;
				$options['invertY'] = $invertMovement;

				$parallaxInstance = $scope.parallax($options);

		};

		$self.getScrollResponsiveSettings = function() {

			let $ndxstudio_sle_parallax_x_depth = ($animationEffectSettings['ndxstudio_sle_parallax_x_depth'] && '' != $animationEffectSettings['ndxstudio_sle_parallax_x_depth']['size']) ? $animationEffectSettings['ndxstudio_sle_parallax_x_depth']['size'] : 50;
			let $ndxstudio_sle_parallax_y_depth = ($animationEffectSettings['ndxstudio_sle_parallax_y_depth'] && '' != $animationEffectSettings['ndxstudio_sle_parallax_y_depth']['size']) ? $animationEffectSettings['ndxstudio_sle_parallax_y_depth']['size'] : 50;
			let $ndxstudio_sle_rotate_x_angle = ($animationEffectSettings['ndxstudio_sle_rotate_x_angle'] && '' != $animationEffectSettings['ndxstudio_sle_rotate_x_angle']['size']) ? $animationEffectSettings['ndxstudio_sle_rotate_x_angle']['size'] : 45;
			let $ndxstudio_sle_rotate_y_angle = ($animationEffectSettings['ndxstudio_sle_rotate_y_angle'] && '' != $animationEffectSettings['ndxstudio_sle_rotate_y_angle']['size']) ? $animationEffectSettings['ndxstudio_sle_rotate_y_angle']['size'] : 45;
			let $ndxstudio_sle_rotate_z_angle = ($animationEffectSettings['ndxstudio_sle_rotate_z_angle'] && '' != $animationEffectSettings['ndxstudio_sle_rotate_z_angle']['size']) ? $animationEffectSettings['ndxstudio_sle_rotate_z_angle']['size'] : 45;
			let $ndxstudio_sle_scale_value = ($animationEffectSettings['ndxstudio_sle_scale_value'] && '' != $animationEffectSettings['ndxstudio_sle_scale_value']['size']) ? $animationEffectSettings['ndxstudio_sle_scale_value']['size'] : 1;
			let $ndxstudio_sle_blur_value = ($animationEffectSettings['ndxstudio_sle_blur_value'] && '' != $animationEffectSettings['ndxstudio_sle_blur_value']['size']) ? $animationEffectSettings['ndxstudio_sle_blur_value']['size'] : 0;
			let $ndxstudio_sle_opacity_value = ($animationEffectSettings['ndxstudio_sle_opacity_value'] && '' != $animationEffectSettings['ndxstudio_sle_opacity_value']['size']) ? $animationEffectSettings['ndxstudio_sle_opacity_value']['size'] : 1;

            $activeBreakpointkeys.forEach( function( $breakpoint ) {

                if('desktop' === $breakpoint) {
                    $animationEffectBreakpointSettings[$breakpoint] = {
						'parallaxDepthX': $ndxstudio_sle_parallax_x_depth,
						'parallaxDepthY': $ndxstudio_sle_parallax_y_depth,
						'rotateAngleX'  : $ndxstudio_sle_rotate_x_angle,
						'rotateAngleY'  : $ndxstudio_sle_rotate_y_angle,
						'rotateAngleZ'  : $ndxstudio_sle_rotate_z_angle,
						'scaleValue'    : $ndxstudio_sle_scale_value,
						'blurValue'     : $ndxstudio_sle_blur_value,
						'opacityValue'  : $ndxstudio_sle_opacity_value
					};
                } else {
                    $animationEffectBreakpointSettings[$breakpoint] = {
						'parallaxDepthX' : ($animationEffectSettings['ndxstudio_sle_parallax_x_depth_' + $breakpoint] && '' != $animationEffectSettings['ndxstudio_sle_parallax_x_depth_' + $breakpoint]['size']) ? $animationEffectSettings['ndxstudio_sle_parallax_x_depth_' + $breakpoint]['size'] : $ndxstudio_sle_parallax_x_depth,
						'parallaxDepthY' : ($animationEffectSettings['ndxstudio_sle_parallax_y_depth_' + $breakpoint] && '' != $animationEffectSettings['ndxstudio_sle_parallax_y_depth_' + $breakpoint]['size']) ? $animationEffectSettings['ndxstudio_sle_parallax_y_depth_' + $breakpoint]['size'] : $ndxstudio_sle_parallax_y_depth,
						'rotateAngleX' : ($animationEffectSettings['ndxstudio_sle_rotate_x_angle_' + $breakpoint] && '' != $animationEffectSettings['ndxstudio_sle_rotate_x_angle_' + $breakpoint]['size']) ? $animationEffectSettings['ndxstudio_sle_rotate_x_angle_' + $breakpoint]['size'] : $ndxstudio_sle_rotate_x_angle,
						'rotateAngleY' : ($animationEffectSettings['ndxstudio_sle_rotate_y_angle_' + $breakpoint] && '' != $animationEffectSettings['ndxstudio_sle_rotate_y_angle_' + $breakpoint]['size']) ? $animationEffectSettings['ndxstudio_sle_rotate_y_angle_' + $breakpoint]['size'] : $ndxstudio_sle_rotate_y_angle,
						'rotateAngleZ' : ($animationEffectSettings['ndxstudio_sle_rotate_z_angle_' + $breakpoint] && '' != $animationEffectSettings['ndxstudio_sle_rotate_z_angle_' + $breakpoint]['size']) ? $animationEffectSettings['ndxstudio_sle_rotate_z_angle_' + $breakpoint]['size'] : $ndxstudio_sle_rotate_z_angle,
						'scaleValue' : ($animationEffectSettings['ndxstudio_sle_scale_value_' + $breakpoint] && '' != $animationEffectSettings['ndxstudio_sle_scale_value_' + $breakpoint]['size']) ? $animationEffectSettings['ndxstudio_sle_scale_value_' + $breakpoint]['size'] : $ndxstudio_sle_scale_value,
						'blurValue' : ($animationEffectSettings['ndxstudio_sle_blur_value_' + $breakpoint] && '' != $animationEffectSettings['ndxstudio_sle_blur_value_' + $breakpoint]['size']) ? $animationEffectSettings['ndxstudio_sle_blur_value_' + $breakpoint]['size'] : $ndxstudio_sle_blur_value,
						'opacityValue' : ($animationEffectSettings['ndxstudio_sle_opacity_value' + $breakpoint] && '' != $animationEffectSettings['ndxstudio_sle_opacity_value' + $breakpoint]['size']) ? $animationEffectSettings['ndxstudio_sle_opacity_value' + $breakpoint]['size'] : $ndxstudio_sle_opacity_value,
					};
                }

            });

        };

		$self.animationEffectScroll = function() {

			// Responsivewise Options
				$self.getScrollResponsiveSettings();

			// Get settings
				if(!$animationEffectBreakpointSettings[$deviceMode]) {
					return false;
				}

				// Wrap with div with apply scroll effect div
				$scope.wrapInner('<div class="ndxstudio-effect-scroll-wrapper" />')

				const $parallaxDirectionX = $animationEffectSettings['ndxstudio_sle_parallax_x_direction'] ? Boolean($animationEffectSettings['ndxstudio_sle_parallax_x_direction']) : false;
				const $parallaxDepthX = $animationEffectBreakpointSettings[$deviceMode].parallaxDepthX;
				const $parallaxDirectionY = $animationEffectSettings['ndxstudio_sle_parallax_y_direction'] ? Boolean($animationEffectSettings['ndxstudio_sle_parallax_y_direction']) : false;
				const $parallaxDepthY = $animationEffectBreakpointSettings[$deviceMode].parallaxDepthY;

				const $rotateX = $animationEffectSettings['ndxstudio_sle_rotate_x'] ? Boolean($animationEffectSettings['ndxstudio_sle_rotate_x']) : false;
				const $rotateAngleX = $animationEffectBreakpointSettings[$deviceMode].rotateAngleX;
				const $rotateY = $animationEffectSettings['ndxstudio_sle_rotate_y'] ? Boolean($animationEffectSettings['ndxstudio_sle_rotate_y']) : false;
				const $rotateAngleY = $animationEffectBreakpointSettings[$deviceMode].rotateAngleY;
				const $rotateZ = $animationEffectSettings['ndxstudio_sle_rotate_z'] ? Boolean($animationEffectSettings['ndxstudio_sle_rotate_z']) : false;
				const $rotateAngleZ = $animationEffectBreakpointSettings[$deviceMode].rotateAngleZ;

				const $scale = $animationEffectSettings['ndxstudio_sle_scale'] ? Boolean($animationEffectSettings['ndxstudio_sle_scale']) : false;
				const $scaleValue = $animationEffectBreakpointSettings[$deviceMode].scaleValue;

				const $blur = $animationEffectSettings['ndxstudio_sle_blur'] ? Boolean($animationEffectSettings['ndxstudio_sle_blur']) : false;
				const $blurValue = $animationEffectBreakpointSettings[$deviceMode].blurValue;

				const $opacity = $animationEffectSettings['ndxstudio_sle_opacity'] ? Boolean($animationEffectSettings['ndxstudio_sle_opacity']) : false;
				const $opacityValue = $animationEffectBreakpointSettings[$deviceMode].opacityValue;

                const $itemTop = +$scope.find('.ndxstudio-effect-scroll-wrapper').offset().top;
                const $itemHeight = +$scope.find('.ndxstudio-effect-scroll-wrapper').height();
                const $toScroll = ($itemTop + $itemHeight);
                const $windowHeight = $window.height();
                const $fromScroll = ($itemTop - $windowHeight);

			// Build options json
				let $options = {'distance': 10, 'smoothness': 30, 'from-scroll': $fromScroll, 'to-scroll': $toScroll};
				if($parallaxDirectionX) {
					$options['x'] = $parallaxDepthX;
				}
				if($parallaxDirectionY) {
					$options['y'] = $parallaxDepthY;
				}
				if($rotateX) {
					$options['rotateX'] = $rotateAngleX;
				}
				if($rotateY) {
					$options['rotateY'] = $rotateAngleY;
				}
				if($rotateZ) {
					$options['rotateZ'] = $rotateAngleZ;
				}
				if($scale) {
					$options['scale'] = $scaleValue;
				}
				if($blur) {
					$options['blur'] = $blurValue;
				}
				if($opacity) {
					$options['opacity'] = $opacityValue;
				}

			// Init parallax
				$scope.find('.ndxstudio-effect-scroll-wrapper').attr('data-parallax', JSON.stringify($options));

		};

		$self.autoMovementOnIntersect= function(entries, $observer) {

			entries.forEach((entry) => {
				if(entry.isIntersecting) {
					$autoMoveElement.play();
				} else {
					$autoMoveElement.pause();
				}
			});

		}

		$self.generateResponsiveRandomPoints = function($direction) {

			let $reponsiveRandoms = {};

			let $ndxstudio_x_depth = ($direction['ndxstudio_x_depth'] && '' != $direction['ndxstudio_x_depth']['size']) ? $direction['ndxstudio_x_depth']['size'] : 0;
			let $ndxstudio_y_depth = ($direction['ndxstudio_y_depth'] && '' != $direction['ndxstudio_y_depth']['size']) ? $direction['ndxstudio_y_depth']['size'] : 0;
			let $ndxstudio_rotate_angle = ($direction['ndxstudio_rotate_angle'] && '' != $direction['ndxstudio_rotate_angle']['size']) ? $direction['ndxstudio_rotate_angle']['size'] : 0;
			let $ndxstudio_scale_value = ($direction['ndxstudio_scale_value'] && '' != $direction['ndxstudio_scale_value']['size']) ? $direction['ndxstudio_scale_value']['size'] : 1;
			let $ndxstudio_blur_value = ($direction['ndxstudio_blur_value'] && '' != $direction['ndxstudio_blur_value']['size']) ? $direction['ndxstudio_blur_value']['size'] : 0;
			let $ndxstudio_opacity_value = ($direction['ndxstudio_opacity_value'] && '' != $direction['ndxstudio_opacity_value']['size']) ? $direction['ndxstudio_opacity_value']['size'] : 1;

            $activeBreakpointkeys.forEach( function( $breakpoint ) {

                if('desktop' === $breakpoint) {
                    $reponsiveRandoms[$breakpoint] = {
						'depthX'      : $ndxstudio_x_depth,
						'depthY'      : $ndxstudio_y_depth,
						'rotateAngle' : $ndxstudio_rotate_angle,
						'scaleValue'  : $ndxstudio_scale_value,
						'blurValue'   : $ndxstudio_blur_value,
						'opacityValue': $ndxstudio_opacity_value
					};
                } else {
                    $reponsiveRandoms[$breakpoint] = {
						'depthX' : ($direction['ndxstudio_x_depth_' + $breakpoint] && '' != $direction['ndxstudio_x_depth_' + $breakpoint]['size']) ? $direction['ndxstudio_x_depth_' + $breakpoint]['size'] : $ndxstudio_x_depth,
						'depthY' : ($direction['ndxstudio_y_depth_' + $breakpoint] && '' != $direction['ndxstudio_y_depth_' + $breakpoint]['size']) ? $direction['ndxstudio_y_depth_' + $breakpoint]['size'] : $ndxstudio_y_depth,
						'rotateAngle' : ($direction['ndxstudio_rotate_angle_' + $breakpoint] && '' != $direction['ndxstudio_rotate_angle_' + $breakpoint]['size']) ? $direction['ndxstudio_rotate_angle_' + $breakpoint]['size'] : $ndxstudio_rotate_angle,
						'scaleValue' : ($direction['ndxstudio_scale_value_' + $breakpoint] && '' != $direction['ndxstudio_scale_value_' + $breakpoint]['size']) ? $direction['ndxstudio_scale_value_' + $breakpoint]['size'] : $ndxstudio_scale_value,
						'blurValue' : ($direction['ndxstudio_blur_value_' + $breakpoint] && '' != $direction['ndxstudio_blur_value_' + $breakpoint]['size']) ? $direction['ndxstudio_blur_value_' + $breakpoint]['size'] : $ndxstudio_blur_value,
						'opacityValue' : ($direction['ndxstudio_opacity_value' + $breakpoint] && '' != $direction['ndxstudio_opacity_value' + $breakpoint]['size']) ? $direction['ndxstudio_opacity_value' + $breakpoint]['size'] : $ndxstudio_opacity_value,
					};
                }

            });

			return $reponsiveRandoms;

        };

		$self.generateRandomPoints = function($ameCustomDirections) {

			let $points = [];

			$ameCustomDirections.forEach(($direction) => {

				let $unitPoint = {};

				const $responsiveDirections = $self.generateResponsiveRandomPoints($direction);

				// Transform
					$unitPoint = {
						transform: ''
					};

					const $xDirection = $direction['ndxstudio_x_direction'] ? Boolean($direction['ndxstudio_x_direction']) : false;
					const $depthX = $responsiveDirections[$deviceMode].depthX;
					const $yDirection = $direction['ndxstudio_y_direction'] ? Boolean($direction['ndxstudio_y_direction']) : false;
					const $depthY = $responsiveDirections[$deviceMode].depthY;
					const $rotate = $direction['ndxstudio_rotate'] ? Boolean($direction['ndxstudio_rotate']) : false;
					const $rotateAngle = $responsiveDirections[$deviceMode].rotateAngle;
					const $scale = $direction['ndxstudio_scale'] ? Boolean($direction['ndxstudio_scale']) : false;
					const $scaleValue = $responsiveDirections[$deviceMode].scaleValue;

					if($xDirection) {
						$unitPoint['transform'] += 'translateX('+$depthX+'px) ';
					}
					if($yDirection) {
						$unitPoint['transform'] += 'translateY('+$depthY+'px) ';
					}
					if($rotate) {
						$unitPoint['transform'] += 'rotate('+$rotateAngle+'deg) ';
					}
					if($scale) {
						$unitPoint['transform'] += 'scale('+$scaleValue+') ';
					}

					$unitPoint['transform'] = $.trim($unitPoint['transform'])
					$unitPoint['opacity'] = 0.2;

				// Blur
					const $blur = $direction['ndxstudio_blur'] ? Boolean($direction['ndxstudio_blur']) : false;
					const $blurValue = $responsiveDirections[$deviceMode].blurValue;

					if($blur) {
						$unitPoint['filter'] = 'blur('+$blurValue+'px)';
					}

				// Opacity
					const $opacity = $direction['ndxstudio_opacity'] ? Boolean($direction['ndxstudio_opacity']) : false;
					const $opacityValue = $responsiveDirections[$deviceMode].opacityValue;

					if($opacity) {
						$unitPoint['opacity'] = +$opacityValue;
					}


				if($unitPoint) {
					$points.push($unitPoint);
				}

			});

			return $points;

		}

		$self.animationEffectAutoMovement = function() {

			// Wrap with auto movement div
				$scope.wrapInner('<div class="ndxstudio-effect-auto-movement-wrapper" />')

			// Animation
				let $autoMoveElementItem = $scope.find('.ndxstudio-effect-auto-movement-wrapper')[0];
				let $ameDuration = $animationEffectSettings['ndxstudio_ame_duration']['size'] ? Math.ceil($animationEffectSettings['ndxstudio_ame_duration']['size']*1500) : 10000;
				let $ameIteration = ($animationEffectSettings['ndxstudio_ame_iteration'] === 'infinity') ? Infinity : 1;

				let $ameCustomDirections = $animationEffectSettings['ndxstudio_ame_custom_directions'];
				if($ameCustomDirections.length) {
					let $ameCustomDirectionPoints = $self.generateRandomPoints($ameCustomDirections);
					$autoMoveElement = $autoMoveElementItem.animate($ameCustomDirectionPoints, {
						duration: $ameDuration,
						iterations: $ameIteration
					});
					$autoMoveElement.pause();
				}


			// If the widget is in view port init animation
                if('IntersectionObserver' in window) {
                    let $observer;
                    let $observerOptions = {
                        root: null,
                        rootMargin: "0px",
                        threshold: 0.1
                    };

                    $observer = new IntersectionObserver($self.autoMovementOnIntersect, $observerOptions);
                    $observer.observe($scope[0]);
                } else {
                    $autoMoveElement.play();
                }

		};

	};

    const ndxstudioWidgetsInViewHandlerInit = function($scope) {

        const $self   = this,
            $window   = $(window),
            $widgetId = $scope.data('id'),
            $editMode = Boolean(elementorFrontend.isEditMode());

		let $inViewSettings = false;
		let $inViewLoop = false;
		let $inViewElement = $scope[0];

		$self.init = function() {
			$self.inViewStatusUpdateInit();
		};

		$self.inViewStatusUpdateInit = function() {

			if($editMode) {
				$inViewSettings = $self.generateEditorSettings($widgetId);
			} else {
				$inViewSettings = $scope.data('settings') || false;
				$inViewSettings = (false !== $inViewSettings) ? $inViewSettings : false;
			}

			if(!$inViewSettings || !$inViewSettings['ndxstudio_enable_inview_status']) {
				return false;
			}

			if($inViewSettings['ndxstudio_enable_inview_status']){
				$scope.addClass("ndxstudio-inview-section");
			}

			$inViewLoop = $inViewSettings['ndxstudio_enable_inview_loop'];

			if('IntersectionObserver' in window) {
				$self.createObserver();
			}

		};

		$self.generateEditorSettings = function($widgetId) {

            let $editorModels = null;
            let $editorSettings   = {};

            if(!window.elementor.hasOwnProperty('elements')) {
				return false;
			}

            $editorModels = window.elementor.elements.models;
            if(!$editorModels) {
				return false;
			}

			$.each( $editorModels, function( index, obj ) {
				$.each( obj.attributes.elements.models, function( index, obj ) {
					$.each( obj.attributes.elements.models, function( index, obj ) {
						if($widgetId === obj.id) {
							$editorSettings = obj.attributes.settings.attributes;
						}
					});

				});
            });

			let $ndxstudioEditorKeys = Object.keys($editorSettings).filter((key) => key.includes('ndxstudio'));
			let $ndxstudioEditorSettings = $ndxstudioEditorKeys.reduce((cur, key) => { return Object.assign(cur, { [key]: $editorSettings[key] })}, {});

			return $ndxstudioEditorSettings;

        };

		$self.createObserver = function() {
			let $observer;

			let $options = {
			  root: null,
			  rootMargin: "0px",
			  threshold: 1
			};

			$observer = new IntersectionObserver($self.handleIntersect, $options);
			$observer.observe($inViewElement);
		}

		$self.handleIntersect= function(entries, $observer) {
			entries.forEach((entry) => {
				if(entry.isIntersecting) {
					entry.target.classList.add('ndxstudio-item-is-inview');
				} else {
					if($inViewLoop) {
						entry.target.classList.remove('ndxstudio-item-is-inview');
					}
				}
			});
		}

	};

	const ndxstudioWidgetsDarkModeHandlerInit = function($scope) {
		const $self   = this,
			$window   = $(window),	
			$widgetId = $scope.data('id'),
			$editMode = Boolean(elementorFrontend.isEditMode());
		let $darkModeSettings = false;
		let $darkModeEnabled = false;
		let $darkModeClass = 'ndxstudio-dark-bg';

		$self.init = function() {
			$self.darkModeInit();
		}
		$self.darkModeInit = function() {

			// if($editMode) {
			// 	$darkModeSettings = $self.generateEditorSettings($widgetId);
			// } else {
				$darkModeSettings = $scope.data('settings') || false;
				$darkModeSettings = (false !== $darkModeSettings) ? $darkModeSettings : false;
			// }

			if(!$darkModeSettings || !$darkModeSettings['ndxstudio_dark_mode']) {
				return false;
			}

			$darkModeEnabled = Boolean($darkModeSettings['ndxstudio_dark_mode']);

			if($darkModeEnabled) {
				$scope.addClass($darkModeClass);
			} else {
				$scope.removeClass($darkModeClass);
			}

		};
	};

    $(window).on('elementor/frontend/init', function () {
		elementorFrontend.hooks.addAction( 'frontend/element_ready/widget', ndxstudioWidgetsOptionsHandler );
    });

})(jQuery);