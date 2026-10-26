<?php
if (! defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

if (!class_exists('QuizoraProAuth')) {

	class QuizoraProAuth
	{

		private static $_instance = null;

		public static function instance()
		{
			if (is_null(self::$_instance)) {
				self::$_instance = new self();
			}

			return self::$_instance;
		}

		function __construct()
		{
			add_filter('theme_page_templates', array($this, 'quizora_auth_template_attribute'));
			add_filter('template_include', array($this, 'quizora_registration_template'));

			$this->load_modules();
			$this->frontend();

			add_action('wp_ajax_quizora_pro_register_user_front_end', array($this, 'quizora_pro_register_user_front_end'));
			add_action('wp_ajax_nopriv_quizora_pro_register_user_front_end', array($this, 'quizora_pro_register_user_front_end'));

			// Google login template support
			add_filter('theme_page_templates', array($this, 'quizora_register_google_callback_template'));
			add_filter('template_include', array($this, 'quizora_load_google_callback_template'));

			// Auto-create Google login callback page
			add_action('admin_init', array($this, 'quizora_create_google_callback_page'));
		}

		public function quizora_register_google_callback_template($templates)
		{
			$templates['page-google-login-callback.php'] = __('Google Login Callback', 'quizora-pro');
			return $templates;
		}

		// Load the template from plugin folder
		public function quizora_load_google_callback_template($template)
		{
			if (is_page()) {
				$page_template = get_page_template_slug(get_queried_object_id());
				if ($page_template === 'page-google-login-callback.php') {
					$plugin_template = plugin_dir_path(__FILE__) . 'templates/page-google-login-callback.php';
					if (file_exists($plugin_template)) {
						return $plugin_template;
					}
				}
			}
			return $template;
		}

		public function quizora_get_registration_template_url()
		{
			$args = array(
				'post_type'      => 'page',
				'posts_per_page' => 1,
				'meta_key'       => '_wp_page_template',
				'meta_value'     => 'tpl-registration.php',
				'post_status'    => 'publish',
			);
			$pages = get_posts($args);
			if (!empty($pages)) {
				return get_permalink($pages[0]->ID);
			}
			return false;
		}

		// Auto-create the callback page
		public function quizora_create_google_callback_page()
		{
			$page_slug  = 'google-login-callback';
			$page_title = 'Google Login Callback';

			$existing = get_page_by_path($page_slug);
			if ($existing) {
				return;
			}

			$page_id = wp_insert_post(array(
				'post_title'   => $page_title,
				'post_name'    => $page_slug,
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '[quizora_google_callback_handler]', // Use shortcode
			));

			if ($page_id && ! is_wp_error($page_id)) {
				update_post_meta($page_id, '_wp_page_template', 'page-google-login-callback.php');
			}
		}

		/**
		 * Add Custom Templates to page template array
		 */
		function quizora_auth_template_attribute($templates)
		{
			$templates = array_merge($templates, array(
				'tpl-registration.php' => esc_html__('Registration Page Template', 'quizora-pro'),
			));
			return $templates;
		}

		/**
		 * Include Custom Templates page from plugin
		 */
		function quizora_registration_template($template)
		{
			global $post;

			if (! $post) {
				return $template;
			}

			$id = get_the_ID();
			$file = get_post_meta($id, '_wp_page_template', true);
			if ('tpl-registration.php' == $file) {
				$template_path = QUIZORA_PRO_DIR_PATH . 'modules/auth/templates/tpl-registration.php';
				if (file_exists($template_path)) {
					return $template_path;
				}
			}
			return $template;
		}

		function load_modules()
		{
			include_once QUIZORA_PRO_DIR_PATH . 'modules/auth/customizer/index.php';
		}

		function frontend()
		{
			add_action('quizora_after_main_css', array($this, 'enqueue_css_assets'), 30);
			add_action('quizora_before_enqueue_js', array($this, 'enqueue_js_assets'));
		}

		function enqueue_css_assets()
		{
			wp_enqueue_style('quizora-pro-auth', QUIZORA_PRO_DIR_URL . 'modules/auth/assets/css/style.css', false, QUIZORA_PRO_VERSION, 'all');
		}

		function enqueue_js_assets()
		{
			wp_enqueue_script('quizora-pro-auth', QUIZORA_PRO_DIR_URL . 'modules/auth/assets/js/script.js', array('jquery'), QUIZORA_PRO_VERSION, true);

			wp_localize_script('quizora-pro-auth', 'quizora_pro_ajax_object', array(
				'ajax_url' => admin_url('admin-ajax.php'),
			));

			wp_localize_script('quizora-pro-auth', 'quizora_urls', array(
				'ajaxurl' => admin_url('admin-ajax.php'),
			));

			$facebook_app_id  = quizora_customizer_settings('facebook_app_id');
			$google_client_id = quizora_customizer_settings('google_client_id');
			$ajax_url         = admin_url('admin-ajax.php');
			$new_user_redirect = add_query_arg('profileupdate', '1', $this->quizora_get_registration_template_url());
			if (!$new_user_redirect) {
				$new_user_redirect = home_url('login/?profileupdate=1');
			}
			$redirect_url     = home_url();

			if (! empty($google_client_id)) {
				wp_enqueue_script('google-identity-sdk', 'https://accounts.google.com/gsi/client', array(), null, true);
			}

			if (! empty($facebook_app_id) || ! empty($google_client_id)) {
				wp_enqueue_script('quizora-social-api', QUIZORA_PRO_DIR_URL . 'modules/auth/assets/js/social-login-apis.js', array('jquery', 'google-identity-sdk'), QUIZORA_PRO_VERSION, true);
				wp_localize_script('quizora-social-api', 'quizora_social_api', array(
					'facebook_app_id'     => $facebook_app_id,
					'google_client_id'    => $google_client_id,
					'ajax_url'            => $ajax_url,
					'redirect_url'        => $redirect_url,
					'new_user_redirect'   => $new_user_redirect,
					'nonce'               => wp_create_nonce('quizora_social_login_nonce')
				));
				wp_enqueue_script('quizora-social-login', QUIZORA_PRO_DIR_URL . 'modules/auth/assets/js/social-login.js', array('quizora-social-api'), QUIZORA_PRO_VERSION, true);
			}
		}

		/**
		 * User Registration Save Data with proper validation
		 */
		function quizora_pro_register_user_front_end()
		{
			// Verify nonce
			if (! isset($_POST['nonce']) || ! wp_verify_nonce($_POST['nonce'], 'user_register_action')) {
				wp_send_json_error(array('message' => 'Security verification failed.'));
			}

			// Sanitize and validate input
			$first_name = isset($_POST['first_name']) ? quizora_sanitization($_POST['first_name']) : '';
			$last_name  = isset($_POST['last_name'])  ? quizora_sanitization($_POST['last_name'])  : '';
			$password   = isset($_POST['password'])   ? quizora_sanitization($_POST['password'])   : '';
			$cpassword  = isset($_POST['cpassword'])  ? quizora_sanitization($_POST['cpassword'])  : '';
			$user_name  = isset($_POST['user_name'])  ? quizora_sanitization($_POST['user_name'])  : '';
			$user_email = isset($_POST['user_email']) ? quizora_sanitization($_POST['user_email']) : '';

			// Validate required fields
			if (empty($first_name) || empty($last_name) || empty($user_name) || empty($password) || empty($user_email)) {
				wp_send_json_error(array('message' => 'All fields are required.'));
			}

			// Validate email
			if (! is_email($user_email)) {
				wp_send_json_error(array('message' => 'Please enter a valid email address.'));
			}

			// Check if email already exists
			if (email_exists($user_email)) {
				wp_send_json_error(array('message' => 'This email address is already registered.'));
			}

			// Check if username already exists
			if (username_exists($user_name)) {
				wp_send_json_error(array('message' => 'This username is already taken.'));
			}

			// Validate password
			if (empty($password) || empty($cpassword) || $password !== $cpassword) {
				wp_send_json_error(array('message' => 'Password and Confirm Password do not match!'));
			}

			if (strlen($password) < 6) {
				wp_send_json_error(array('message' => 'Password must be at least 6 characters long.'));
			}

			// Create user
			$user_data = array(
				'user_login' => $user_name,
				'user_email' => $user_email,
				'user_pass'  => $password,
				'first_name' => $first_name,
				'last_name'  => $last_name,
				'role'       => 'subscriber'
			);

			$user_id = wp_insert_user($user_data);

			if (is_wp_error($user_id)) {
				wp_send_json_error(array('message' => 'Error creating user: ' . $user_id->get_error_message()));
			}

			// Send success email
			$this->send_registration_email($user_email, $user_name, $password);

			wp_send_json_success(array('message' => 'Your registration is completed successfully! Please check your email for login credentials.'));
		}

		/**
		 * Send registration email
		 */
		private function send_registration_email($email, $username, $password)
		{
			$subject = 'Welcome to Our Website';
			$body = "Hello $username, <br><br>";
			$body .= "Welcome to our website! Here are your account details: <br>";
			$body .= "Username: $username <br>";
			$body .= "Password: $password <br>";
			$body .= "Please log in using this information and consider changing your password for security reasons. <br><br>";
			$body .= "Thank you for joining us! <br>";
			$body .= "Best regards, <br>";
			$body .= get_bloginfo('name');

			$headers = array('Content-Type: text/html; charset=UTF-8');

			wp_mail($email, $subject, $body, $headers);
		}
	}

	// Login form popup AJAX handler
	add_action('wp_ajax_quizora_pro_show_login_form_popup', 'quizora_pro_show_login_form_popup');
	add_action('wp_ajax_nopriv_quizora_pro_show_login_form_popup', 'quizora_pro_show_login_form_popup');

	function quizora_pro_show_login_form_popup()
	{
		echo quizora_pro_login_form();
		wp_die();
	}

	if (!function_exists('quizora_pro_login_form')) {
		function quizora_pro_login_form()
		{
			$out = '';

			$out .= '<div class="quizora-pro-login-form-container">';
				$out .= '<div class="close-login-form"><i class="ndxstudioicon-close"></i></div>';
				$out .= '<div class="quizora-pro-login-form">';
					$out .= '<div class="quizora-pro-login-form-wrapper">';

						// Title
						$out .= '<div class="quizora-pro-title quizora-pro-login-title">';
							$out .= '<h2><span class="quizora-pro-login-title"><strong>' . esc_html__('Create Your Account', 'quizora-pro') . '</strong></span></h2>';
							$out .= '<span class="quizora-pro-login-description">' . esc_html__('Please enter your login credentials to access your account.', 'quizora-pro') . '</span>';
						$out .= '</div>';
						$out .= '<div class="quizora-pro-login-form-holder">';
							$out .= '<div class="quizora-custom-auth-register-alert" style="display: none;"></div>';

							$out .= '<form id="loginform" method="post" onsubmit="return customLogin(event)">';
							$out .= '<label for="user_login">' . esc_html__('Username', 'quizora-pro') . '</label>';
							$out .= '<input type="text" name="log" id="user_login" required>';
							$out .= '<label for="user_pass">' . esc_html__('Password', 'quizora-pro') . '</label>';
							$out .= '<input type="password" name="pwd" id="user_pass" required>';
							$out .= '<input type="hidden" id="login_nonce" name="login_nonce" value="' . esc_attr(wp_create_nonce('user_login_action')) . '" />';
							$out .= '<label for="rememberme"><input name="rememberme" type="checkbox" id="rememberme" value="forever">' . esc_html__('Remember Me', 'quizora-pro') . '</label>';
							$out .= '<button type="submit" id="wp-submit">' . esc_html__('Sign In', 'quizora-pro') . '</button>';
							$out .= '</form>';

							$out .= '<p class="tpl-forget-pwd"><a href="' . esc_url(wp_lostpassword_url(get_permalink())) . '">' . esc_html__('Forgot password ?', 'quizora-pro') . '</a></p>';
						$out .= '</div>'; // close form holder
						$out .= '<div class="quizora-pro-social-logins-container">';
										$out .= '<div class="quizora-pro-social-logins-divider">' . esc_html__('Or', 'quizora-pro') . '</div>';
									$out .= '</div>';

									$social_logins = quizora_customizer_settings('enable_social_logins') ?: 0;
									$enable_facebook_login = quizora_customizer_settings('enable_facebook_login') ?: 0;
									$enable_google_login = quizora_customizer_settings('enable_google_login') ?: 0;

									
									if ($social_logins && $enable_google_login) {
										$out .= '<div class="quizora-pro-social-logins-container">';
											$out .= '<a href="javascript:void(0);" onclick="googleLogin()" class="quizora-pro-social-google-connect" role="button" aria-label="Login with Google">';
											$out .= '<svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 100 100" xml:space="preserve">
														<path class="google-color-1" d="M95,51.1c0-3.1-0.3-6.3-0.8-9.3H50.9v17.7h24.8c-1,5.7-4.3,10.7-9.2,13.9l14.8,11.5C90,76.8,95,65,95,51.1 L95,51.1z"></path>
														<path class="google-color-2" d="M50.9,95.9c12.4,0,22.8-4.1,30.4-11.1L66.5,73.4c-4.1,2.8-9.4,4.4-15.6,4.4c-12,0-22.1-8.1-25.8-18.9L9.9,70.6 C17.7,86.1,33.5,95.9,50.9,95.9z"></path>
														<path class="google-color-3" d="M25.1,58.8c-1.9-5.7-1.9-11.9,0-17.6L9.9,29.4c-6.5,13-6.5,28.3,0,41.2L25.1,58.8z"></path>
														<path class="google-color-4" d="M50.9,22.3c6.5-0.1,12.9,2.4,17.6,6.9L81.6,16C73.3,8.2,62.3,4,50.9,4.1c-17.4,0-33.2,9.8-41,25.3l15.2,11.8 C28.8,30.3,38.9,22.3,50.9,22.3z"></path>
													</svg>' . esc_html__('Login with Google', 'quizora-pro');
											$out .= '</a>';
										$out .= '</div>';
									}
									if ($social_logins && $enable_facebook_login) {
										$out .= '<div class="quizora-pro-social-logins-container">';
										if ($enable_facebook_login) {
											$out .= '<div id="fb-root"></div>';
											$out .= '<a href="javascript:void(0);" onclick="fbLogin();" class="quizora-pro-social-facebook-connect">';
											$out .= '<i class="fab fa-facebook-f"></i>' . esc_html__('Facebook', 'quizora-pro');
											$out .= '</a>';
										}
										$out .= '</div>';
									}

									

									$out .= '</div>'; // close wrapper
							$out .= '</div>'; // close login form
						$out .= '</div>'; // close container

			$out .= '<div class="quizora-pro-login-form-overlay"></div>';

			return $out;
		}
	}


	// Login validation AJAX handler
	add_action('wp_ajax_nopriv_quizora_pro_validate_login', 'quizora_pro_validate_login');
	add_action('wp_ajax_quizora_pro_validate_login', 'quizora_pro_validate_login');

	function quizora_pro_validate_login()
	{
		// Verify nonce
		if (! isset($_POST['nonce']) || ! wp_verify_nonce($_POST['nonce'], 'user_login_action')) {
			wp_send_json_error(array('message' => 'Security verification failed.'));
		}

		$data = $_POST['data'];
		$username = isset($data['user_name']) ? sanitize_user($data['user_name']) : '';
		$password = isset($data['user_password']) ? $data['user_password'] : '';
		$rememberme = isset($data['rememberme']) ? $data['rememberme'] : '';

		// Validate input
		if (empty($username) || empty($password)) {
			wp_send_json_error(array('message' => 'Please enter both username and password.'));
		}

		// Check if user exists
		$user = get_user_by('login', $username);
		if (! $user) {
			// Also try email
			$user = get_user_by('email', $username);
		}

		if (! $user) {
			wp_send_json_error(array('message' => 'Invalid username or email.'));
		}

		// Verify password
		if (! wp_check_password($password, $user->user_pass, $user->ID)) {
			wp_send_json_error(array('message' => 'Incorrect password.'));
		}

		// Log the user in
		wp_set_current_user($user->ID, $user->user_login);
		wp_set_auth_cookie($user->ID, ($rememberme === 'forever'));
		do_action('wp_login', $user->user_login, $user);

		// Determine redirect URL
		if (isset($_POST['is_wp_dashboard']) && $_POST['is_wp_dashboard'] === 'true') {
			$redirect_url = admin_url();
		} else {
			$redirect_url = home_url('/my-account');
		}

		wp_send_json_success(array(
			'message' => __('Login successful, redirecting...', 'quizora-pro'),
			'redirect_url' => $redirect_url
		));
	}

	/* ---------------------------------------------------------------------------
	* FaceBook login utils JsSdk
	* --------------------------------------------------------------------------- */
	add_action('wp_ajax_facebook_login_callback', 'quizora_facebook_login_callback');
	add_action('wp_ajax_nopriv_facebook_login_callback', 'quizora_facebook_login_callback');

	function quizora_facebook_login_callback()
	{
		// Verify nonce
		if (! isset($_POST['nonce']) || ! wp_verify_nonce($_POST['nonce'], 'quizora_social_login_nonce')) {
			wp_send_json_error(array('message' => 'Security verification failed.'));
		}

		if (empty($_POST['name']) || empty($_POST['id']) || empty($_POST['token'])) {
			wp_send_json_error(array('message' => 'Missing Facebook data.'));
		}

		$name     = sanitize_text_field($_POST['name']);
		$fb_id    = sanitize_text_field($_POST['id']);
		$token    = sanitize_text_field($_POST['token']);
		$email    = (isset($_POST['email']) && is_email($_POST['email'])) ? sanitize_email($_POST['email']) : '';
		$generated_email = 'user_' . $fb_id . '@facebook.local';
		$login_email     = ! empty($email) ? $email : $generated_email;

		// Find existing user by Facebook ID
		$users = get_users(array(
			'meta_key'   => 'facebook_id',
			'meta_value' => $fb_id,
			'number'     => 1,
		));

		$user = ! empty($users) ? $users[0] : null;

		// If no user found by Facebook ID, try by email
		if (! $user) {
			$user = get_user_by('email', $login_email);
			if ($user && ! get_user_meta($user->ID, 'facebook_id', true)) {
				update_user_meta($user->ID, 'facebook_id', $fb_id);
			}
		}

		$is_new_user = false;

		// Create new user if doesn't exist
		if (! $user) {
			$is_new_user = true;
			$base_username = sanitize_user(str_replace(' ', '_', strtolower($name)));
			$username = $base_username;
			$i = 1;

			while (username_exists($username)) {
				$username = $base_username . '_' . $i;
				$i++;
			}

			$password = wp_generate_password();
			$user_id = wp_create_user($username, $password, $login_email);

			if (is_wp_error($user_id)) {
				wp_send_json_error(array('message' => 'User creation failed: ' . $user_id->get_error_message()));
			}

			update_user_meta($user_id, 'facebook_id', $fb_id);
			update_user_meta($user_id, 'facebook_access_token', $token);
			update_user_meta($user_id, 'facebook_real_email', $email);

			wp_update_user(array(
				'ID'           => $user_id,
				'display_name' => $name,
				'first_name'   => $name,
				'last_name'    => '',
			));

			$user = get_user_by('ID', $user_id);
		} else {
			update_user_meta($user->ID, 'facebook_access_token', $token);
			if (! get_user_meta($user->ID, 'facebook_real_email', true) && $email) {
				update_user_meta($user->ID, 'facebook_real_email', $email);
			}
		}

		// Log the user in
		wp_set_current_user($user->ID);
		wp_set_auth_cookie($user->ID, true);
		do_action('wp_login', $user->user_login, $user);

		// Determine redirect URL
		$redirect = home_url('/my-account');
		if (isset($_COOKIE['quizora_fb_redirect'])) {
			$redirect = esc_url_raw($_COOKIE['quizora_fb_redirect']);
			setcookie('quizora_fb_redirect', '', time() - 3600, '/');
		}

		$is_fallback_email = ($user->user_email === $generated_email);

		wp_send_json_success(array(
			'status'           => true,
			'message'          => 'Login successful.',
			'newuser'          => $is_new_user,
			'profileupdate'    => $is_new_user,
			'redirect_url'     => $is_new_user ? (quizora_get_registration_template_url() ? add_query_arg('profileupdate', '1', quizora_get_registration_template_url()) : home_url('login/?profileupdate=1')) : home_url(),
			'user_id'          => $user->ID,
			'user_email'       => $user->user_email,
			'user_displayname' => $user->display_name,
		));
	}

	// Facebook profile update
	add_action('wp_ajax_quizora_update_fb_profile', 'quizora_update_fb_profile_callback');

	function quizora_update_fb_profile_callback()
	{
		// Verify nonce
		if (! isset($_POST['nonce']) || ! wp_verify_nonce($_POST['nonce'], 'quizora_social_login_nonce')) {
			wp_send_json_error('Security check failed.');
		}

		if (empty($_POST['email']) || empty($_POST['first_name'])) {
			wp_send_json_error('Missing required fields.');
		}

		$current_user_id = get_current_user_id();
		if (! $current_user_id) {
			wp_send_json_error('User not logged in.');
		}

		$email      = sanitize_email($_POST['email']);
		$first_name = sanitize_text_field($_POST['first_name']);
		$last_name  = isset($_POST['last_name']) ? sanitize_text_field($_POST['last_name']) : '';

		if (! is_email($email)) {
			wp_send_json_error('Invalid email address.');
		}

		$user = get_user_by('ID', $current_user_id);
		if (! $user) {
			wp_send_json_error('User not found.');
		}

		// Check if email is already used by another user
		$existing_user = get_user_by('email', $email);
		if ($existing_user && $existing_user->ID !== $current_user_id) {
			wp_send_json_error('This email address is already used by another account.');
		}

		wp_update_user(array(
			'ID'         => $current_user_id,
			'user_email' => $email,
			'first_name' => $first_name,
			'last_name'  => $last_name,
		));

		// Update Facebook real email if it was a fallback email
		if (strpos($user->user_email, '@facebook.local') !== false) {
			update_user_meta($current_user_id, 'facebook_real_email', $email);
		}

		wp_send_json_success(array(
			'message'      => 'Profile updated successfully.',
			'redirect_url' => home_url('/'),
		));
	}

	/* ---------------------------------------------------------------------------
	* Google login utils JsSdk
	* --------------------------------------------------------------------------- */
	add_action('wp_ajax_google_login_handler', 'quizora_handle_google_login_handler');
	add_action('wp_ajax_nopriv_google_login_handler', 'quizora_handle_google_login_handler');

	function quizora_handle_google_login_handler()
	{
		// Verify nonce
		if (! isset($_POST['nonce']) || ! wp_verify_nonce($_POST['nonce'], 'quizora_social_login_nonce')) {
			wp_send_json_error('Security verification failed.');
		}

		if (empty($_POST['id_token'])) {
			wp_send_json_error('Missing Google ID token');
		}

		$id_token = sanitize_text_field($_POST['id_token']);

		// Verify Google token
		$response = wp_remote_get("https://oauth2.googleapis.com/tokeninfo?id_token={$id_token}");
		if (is_wp_error($response)) {
			wp_send_json_error('Failed to connect to Google.');
		}

		$body = json_decode(wp_remote_retrieve_body($response), true);
		if (empty($body['email']) || empty($body['sub']) || empty($body['aud']) || empty($body['iss'])) {
			wp_send_json_error('Invalid Google token response.');
		}

		$expected_client_id = quizora_customizer_settings('google_client_id');
		if ($body['aud'] !== $expected_client_id || ! in_array($body['iss'], array('https://accounts.google.com', 'accounts.google.com'))) {
			wp_send_json_error('Invalid token audience or issuer.');
		}

		$email      = sanitize_email($body['email']);
		$google_id  = sanitize_text_field($body['sub']);
		$name       = sanitize_text_field($body['name'] ?? '');
		$avatar_url = esc_url_raw($body['picture'] ?? '');
		$new_user   = false;

		// Find existing user by email
		$user = get_user_by('email', $email);

		if (! $user) {
			$new_user = true;
			$username = sanitize_user(current(explode('@', $email)), true);
			$base_username = $username;
			$counter = 1;

			while (username_exists($username)) {
				$username = $base_username . $counter;
				$counter++;
			}

			$password = wp_generate_password();
			$user_id = wp_create_user($username, $password, $email);

			if (is_wp_error($user_id)) {
				wp_send_json_error('Failed to create user: ' . $user_id->get_error_message());
			}

			wp_update_user(array(
				'ID'           => $user_id,
				'display_name' => $name,
				'first_name'   => $name,
				'last_name'    => '',
			));

			update_user_meta($user_id, 'quizora_google_id', $google_id);
			update_user_meta($user_id, 'quizora_google_avatar', $avatar_url);
			$user = get_user_by('ID', $user_id);
		} else {
			update_user_meta($user->ID, 'quizora_google_id', $google_id);
			update_user_meta($user->ID, 'quizora_google_avatar', $avatar_url);
		}

		// Log the user in
		wp_set_current_user($user->ID);
		wp_set_auth_cookie($user->ID, true);

		wp_send_json_success(array(
			'status'           => true,
			'message'          => 'Login successful.',
			'newuser'          => $new_user,
			'profileupdate'    => $new_user,
			'redirect_url'     => $new_user ? (quizora_get_registration_template_url() ? add_query_arg('profileupdate', '1', quizora_get_registration_template_url()) : home_url('login/?profileupdate=1')) : home_url(),
			'user_id'          => $user->ID,
			'user_email'       => $email,
			'user_displayname' => $user->display_name,
			'avatar'           => $avatar_url,
		));
	}

	// Google callback shortcode
	add_shortcode('quizora_google_callback_handler', function () {
		ob_start();
		?>
		<script>
			(function() {
				function sendIdTokenToParent() {
					const params = new URLSearchParams(window.location.hash.slice(1));
					const idToken = params.get("id_token");
					if (idToken && window.opener) {
						window.opener.postMessage({
							type: "google_id_token",
							token: idToken
						}, window.location.origin);
						window.close();
					} else {
						document.body.innerHTML = "Google login failed or token missing.";
					}
				}
				window.onload = sendIdTokenToParent;
			})();
		</script>
		<p>Processing Google login...</p>
<?php
		return ob_get_clean();
	});

	/* ---------------------------------------------------------------------------
	* Common login utils JsSdk
	* --------------------------------------------------------------------------- */
	add_action('wp_ajax_quizora_get_fresh_nonce', 'quizora_get_fresh_nonce_callback');
	add_action('wp_ajax_nopriv_quizora_get_fresh_nonce', 'quizora_get_fresh_nonce_callback');

	function quizora_get_fresh_nonce_callback()
	{
		wp_send_json_success(array(
			'nonce' => wp_create_nonce('quizora_social_login_nonce')
		));
	}
}

QuizoraProAuth::instance();
