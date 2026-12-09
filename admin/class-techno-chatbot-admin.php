<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://technodreamwebdesign.com/techno-chatbot/
 * @since      1.0.0
 *
 * @package    Techno_Chatbot
 * @subpackage Techno_Chatbot/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Techno_Chatbot
 * @subpackage Techno_Chatbot/admin
 * @author     Technodream <al.esilverconnect@gmail.com>
 */
class Techno_Chatbot_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Required Classes
	 *
	 * @since 1.0.0
	 * @access protected
	 * @var Classes Related Classes
	 */
	protected $general_fields;
    protected $behaviors_fields;
    protected $texts_fields;
	protected $languages_fields;
    protected $styles_fields;
    protected $license_fields;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version = $version;
		$this->general_fields = new Techno_Chatbot_Admin_Fields_General( $plugin_name, $version );
		$this->behaviors_fields = new Techno_Chatbot_Admin_Fields_Behaviors( $plugin_name, $version );
		$this->texts_fields = new Techno_Chatbot_Admin_Fields_Texts( $plugin_name, $version );
		$this->languages_fields = new Techno_Chatbot_Admin_Fields_Languages( $plugin_name, $version );
    	$this->styles_fields  = new Techno_Chatbot_Admin_Fields_Styles( $plugin_name, $version );
		$this->license_fields  = new Techno_Chatbot_Admin_Fields_License( $plugin_name, $version );
	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {
		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/techno-chatbot-admin.css', array(), $this->version, 'all' );
	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {
		$screen = get_current_screen();

		wp_enqueue_media();
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'wp-color-picker-alpha', plugin_dir_url( __FILE__ ) . 'js/wp-color-picker-alpha.min.js', array( 'wp-color-picker' ), $this->version, true );
		wp_enqueue_script( 'techno-admin-jquery', plugin_dir_url( __FILE__ ) . 'js/techno-chatbot-jquery.js', array( 'wp-color-picker', 'wp-color-picker-alpha', 'jquery' ), $this->version, true );

		$is_history_page = current_user_can('techno_chat_support') && isset($_GET['page']) && $_GET['page'] === 'techno-chatbot-livechat' && isset($_GET['tab']) && $_GET['tab'] === 'history';
		if ($is_history_page) {
			wp_enqueue_script( 'techno-admin-history', plugin_dir_url(__FILE__) . 'js/techno-chatbot-history.js', [], $this->version, true );
			wp_localize_script(
				'techno-admin-history',
				'technoHistory',
				[
					'ajax_url' => admin_url('admin-ajax.php'),
					'nonce'    => wp_create_nonce('techno_chatbot_nonce'),
				]
			);
		}
		
		$livechat_allowed = techno_chatbot_feature('live_chat');
    	$livechat_allowed = $livechat_allowed['allowed'] === true;
		if( $livechat_allowed && !$is_history_page ){
			wp_enqueue_script( 'techno-admin-script', plugin_dir_url( __FILE__ ) . 'js/techno-chatbot-livechat.js', [], $this->version, true );
			wp_enqueue_script( $this->plugin_name.'-socket-io', plugin_dir_url( __FILE__ ) . 'js/socket.io.min.js', array(), $this->version, true );

			$ws = techno_chatbot_websocket();
			$site = get_site_url();
			wp_localize_script(
				'techno-admin-script',
				'technoLivechat',
				[
					'ajax_url' => admin_url('admin-ajax.php'),
					'nonce' => wp_create_nonce('techno_chatbot_nonce'),
					'ws_url'   => $ws->get_url(),
					'site_id'  => $site,
					'token'    => $ws->get_token($site),
					'site_name' => get_bloginfo('name'),
					'notification_sound' => TECHNO_CHATBOT_FOLDER_URL . '/notification.mp3',
					'endIdleChatMsg' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_idle_guests_message'),
					'endChatMsg' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_endchat'),
				]
			);
		}

		$ai_allowed = techno_chatbot_feature('ai_training');
    	$ai_allowed = $ai_allowed['allowed'] === true;
		if( $ai_allowed && $screen && $screen->post_type === 'techno_chatbot_aidb' ){
			wp_enqueue_script( 'techno-aidb-script', plugin_dir_url( __FILE__ ) . 'js/techno-chatbot-aidb.js', [], $this->version, true );
			wp_localize_script(
				'techno-aidb-script',
				'technoaidb',
				[
					'ajax_url' => admin_url('admin-ajax.php'),
					'nonce'    => wp_create_nonce('techno_aidb_nonce'),
					'post_id'  => get_the_ID(),
				]
			);
		}

	}

	/**
	 * Add Body Class
	 *
	 * @since    1.1.4
	 */
	public function admin_body_class($classes) {
		$user = wp_get_current_user();
		if ( in_array( 'chat_support', (array) $user->roles, true ) ) {
			$classes .= ' chat-support';
		}

		return $classes;
	}

	/**
	 * Hide All Menus from Chat Support
	 *
	 * @since    1.0.0
	 */
	public function hide_everything_from_support() {
		$user = wp_get_current_user();
		if ( ! in_array('chat_support', (array) $user->roles, true) ) return;

		global $menu;
		$allowed = [
			'techno-chatbot-livechat'
		];

		foreach ($menu as $item) {
			if (!isset($item[2])) continue;
			if (!in_array($item[2], $allowed, true)) {
				remove_menu_page($item[2]);
			}
		}
	}

	/**
	 * Block All Menu's page from Chat Support
	 *
	 * @since    1.0.0
	 */
	public function block_everything_from_support() {
		$user = wp_get_current_user();
		if ( ! in_array('chat_support', (array) $user->roles, true) ) return;

		if ( wp_doing_ajax() ) return;
		$allowed_page = 'techno-chatbot-livechat';
		if ( isset($_GET['page']) && $_GET['page'] === $allowed_page ) return;

		wp_redirect( admin_url('admin.php?page=techno-chatbot-livechat') );
		exit;
	}

	/**
	 * Allow support to bypass Woocommerce prevent redirect
	 *
	 * @since    1.1.8
	 */
	public function prevent_woocommerce_admin_redirect( $prevent_access ) {
		if ( current_user_can( 'chat_support' ) ) {
			return false;
		}
		return $prevent_access;
	}

	/**
	 * Register the administration menu.
	 *
	 * @since    1.0.0
	 */
	public function add_plugin_admin_menu() {

		add_menu_page(
			__( 'Techno Chatbot', 'techno-chatbot' ),
			__( 'Techno Chatbot', 'techno-chatbot' ),
			'manage_options',
			'techno-chatbot',
			array( $this, 'display_dashboard_page' ),
			'dashicons-format-chat',
			26
		);

		add_submenu_page(
			'techno-chatbot',
			__( 'Dashboard', 'techno-chatbot' ),
			__( 'Dashboard', 'techno-chatbot' ),
			'manage_options',
			'techno-chatbot',
			array( $this, 'display_dashboard_page' )
		);

		add_submenu_page(
			'techno-chatbot',
			__( 'Settings', 'techno-chatbot' ),
			__( 'Settings', 'techno-chatbot' ),
			'manage_options',
			'techno-chatbot-settings',
			array( $this, 'display_settings_page' )
		);

		add_submenu_page(
			'techno-chatbot',
			__( 'Chats', 'techno-chatbot' ),
			__( 'Chats', 'techno-chatbot' ),
			'techno_chat_support',
			'techno-chatbot-livechat',
			array( $this, 'display_chats_page' )
		);

		add_submenu_page(
			'techno-chatbot',
			__( 'FAQ - Training Data', 'techno-chatbot' ),
			__( 'FAQ - Training Data', 'techno-chatbot' ),
			'manage_options',
			'edit.php?post_type=techno_chatbot_faq'
		);

		add_submenu_page(
			'techno-chatbot',
			__( 'AI Knowledgebase', 'techno-chatbot' ),
			__( 'AI Knowledgebase', 'techno-chatbot' ),
			'manage_options',
			'edit.php?post_type=techno_chatbot_aidb'
		);
	}

	/**
	 * Add settings link in plugin list page.
	 *
	 * @since    1.0.0
	 */
	public function add_settings_link( $links ) {
		$settings_link = '<a href="' . admin_url( 'admin.php?page=techno-chatbot' ) . '">Settings</a>';
		array_push( $links, $settings_link );
		return $links;
	}

	/**
	 * Register the administration settings.
	 *
	 * @since    1.0.0
	 */
	public function register_settings() {
		$this->general_fields->register( 'techno-chatbot-general' );
		$this->behaviors_fields->register( 'techno-chatbot-behaviors' );
		$this->texts_fields->register( 'techno-chatbot-texts' );
		$this->languages_fields->register( 'techno-chatbot-languages' );
		$this->styles_fields->register( 'techno-chatbot-styles' );
		$this->license_fields->register( 'techno-chatbot-license' );
	}

	/**
	 * Render the dashboard page.
	 *
	 * @since    1.1.4
	 */
	public function display_dashboard_page() {
		if (!current_user_can('techno_chat_support')) {
			wp_die('Unauthorized');
		}

		$aiallowed  = Techno_Chatbot_Admin_Fields_General::get_value('techno_chatbot_aireplies');
		$aitraining_plan = techno_chatbot_feature('ai_training');
    	$aitraining_enabled = $aitraining_plan['allowed'] === true;
		$enabled    = get_option('techno_chatbot_enabled', 1);
		$basic_chat = techno_chatbot_feature('basic_chat');

		$default_license = [
			'plan'                => 'Free',
			'status'              => 'Invalid',
			'expiry_date'         => '',
			'ai_assistance_limit' => 0,
			'language_limit' 	  => 0,
			'last_check'          => '',
		];
		$license_data = wp_parse_args((array) get_option('techno_chatbot_license_data', []), $default_license);

		$ai_assistance_limit  = (int) ($license_data['ai_assistance_limit'] ?? 0);

		if( $aitraining_enabled ) {
			$remaining_limit      = (int) techno_chatbot_get_ailimit();
			$remaining_percentage = $ai_assistance_limit > 0 ? round(($remaining_limit / $ai_assistance_limit) * 100, 1) : 0;
			$used_percentage      = $ai_assistance_limit > 0 ? round((($ai_assistance_limit - $remaining_limit) / $ai_assistance_limit) * 100, 1) : 0;
			$aifrom				  = $license_data['ailimit_start_date'];
			$aito				  = $license_data['ailimit_end_date'];
		}else{
			$remaining_limit      = 0;
			$remaining_percentage = 0;
			$used_percentage      = 0;
			$aifrom				  = '';
			$aito				  = '';
		}

		$chatbot_status       = ($enabled && !empty($basic_chat['allowed'])) ? 'Active' : 'Disabled';
		$counts 			  = get_transient('techno_chatbot_dashboard_counts');
		$active_languages 	  = count( (array) get_option( 'techno_chatbot_active_languages', array() ) );
		$language_limit   	  = (int) ( $license_data['language_count'] ?? 0 );

		if ( $language_limit > 0 ) {
			$langused_percentage = min( 100, round( ( $active_languages / $language_limit ) * 100, 1 ) );
		} else {
			$langused_percentage = 100;
		}

		if (false === $counts) {
			global $wpdb;

			$faq_count = (int) $wpdb->get_var(
				$wpdb->prepare(
					"SELECT COUNT(ID) FROM {$wpdb->posts} WHERE post_type = %s AND post_status = 'publish'",
					'techno_chatbot_faq'
				)
			);

			$crawled_count = (int) $wpdb->get_var(
				$wpdb->prepare(
					"SELECT COUNT(p.ID) 
					FROM {$wpdb->posts} p
					INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
					WHERE p.post_type = %s 
					AND p.post_status = %s 
					AND pm.meta_key = %s 
					AND pm.meta_value = %s",
					'techno_chatbot_aidb',
					'publish',
					'_ai_status',
					'crawled'
				)
			);

			$counts = [
				'faq'     => $faq_count,
				'crawled' => $crawled_count,
			];

			set_transient('techno_chatbot_dashboard_counts', $counts, HOUR_IN_SECONDS);
		}

		$faq_count     = $counts['faq'];
		$crawled_count = $counts['crawled'];

		// --- NEW: Inquiries Date Filtering & Data Retrieval ---
		$start_date = isset($_GET['start_date']) ? sanitize_text_field($_GET['start_date']) : date('Y-m-01');
		$end_date   = isset($_GET['end_date']) ? sanitize_text_field($_GET['end_date']) : date('Y-m-t');

		global $wpdb;
		$table_conversations = $wpdb->prefix . 'techno_cb_conversations';
		$table_messages      = $wpdb->prefix . 'techno_cb_messages';
		$start_datetime = $start_date . ' 00:00:00';
		$end_datetime   = $end_date . ' 23:59:59';
		$total_inquiries = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(id) FROM {$table_conversations} WHERE created_at >= %s AND created_at <= %s",
				$start_datetime,
				$end_datetime
			)
		);
		$live_chat_inquiries = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(DISTINCT c.id) 
				FROM {$table_conversations} c 
				INNER JOIN {$table_messages} m ON c.id = m.conversation_id 
				WHERE m.message_type = %s 
				AND c.created_at >= %s 
				AND c.created_at <= %s",
				'name_input',
				$start_datetime,
				$end_datetime
			)
		);
		$normal_inquiries = max(0, $total_inquiries - $live_chat_inquiries);

		include_once plugin_dir_path(__FILE__) . 'partials/techno-chatbot-admin-dashboard.php';
	}

	/**
	 * Render the settings page.
	 *
	 * @since    1.0.0
	 */
	public function display_settings_page() {
		if (!current_user_can('techno_chat_support')) {
			wp_die('Unauthorized');
		}
		include_once plugin_dir_path( __FILE__ ) . 'partials/techno-chatbot-admin-settings.php';
	}

	/**
	 * Render the Live Chat page.
	 *
	 * @since    1.0.0
	 */
	public function display_chats_page() {
		if (!current_user_can('techno_chat_support')) {
			wp_die('Unauthorized');
		}
		$active_tab = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'livechat';
		switch ($active_tab) {
			case 'livechat':
				$online = (int) get_user_meta( get_current_user_id(), 'techno_chat_online', true );
				$server = techno_wss_check();
				$online = !$server? false : $online;
			break;
			case 'history':
				$today = current_time('Y-m-d');
				$from  = date('Y-m-d', strtotime('-29 days', strtotime($today)));
			break;
		}
		include_once plugin_dir_path( __FILE__ ) . 'partials/techno-chatbot-admin-chats.php';
	}

	/**
	 * Toggle Support Online
	 *
	 * @since    1.0.0
	 */
	public function toggle_support_online() {
		check_ajax_referer('techno_chatbot_nonce', 'nonce');

		if (!current_user_can('techno_chat_support')) {
			wp_send_json_error();
		}
		
		$userID = get_current_user_id();
		$status = get_transient('techno_wss_status');
		if ($status === false) {
			$status = techno_wss_check() ? 1 : 0;
			set_transient('techno_wss_status', $status, 5);
		}

		if( !$status ){
			update_user_meta( $userID, 'techno_chat_online', 0);
			wp_send_json_success(['online' => 0, 'server_offline' => 1]);
		}
		
		$force = isset($_POST['force_status']) && $_POST['force_status'] == 1 ? 1 : 0;
		if ( isset($_POST['force_status']) ) {
			update_user_meta( $userID, 'techno_chat_online', $force);
			wp_send_json_success(['online' => (bool)$force, 'forced' => 1]);
		}

		$current = (int) get_user_meta( $userID, 'techno_chat_online', true );
		$onlinestatus = $current ? 0 : 1;
		update_user_meta( $userID, 'techno_chat_online', $onlinestatus);

		wp_send_json_success(['online' => (bool)$onlinestatus, 'before' => $current]);
	}

	/**
	 * Save admin chat message
	 *
	 * @since    1.1.0
	 */
	public function save_admin_chat_message() {
		check_ajax_referer( 'techno_chatbot_nonce', 'nonce' );

		if ( ! current_user_can( 'techno_chat_support' ) ) {
			wp_send_json_error( 'Permission denied', 403 );
		}

		/* ---- Validate Inputs ---- */
		$socket_id = isset( $_POST['socket_id'] ) ? sanitize_text_field( wp_unslash( $_POST['socket_id'] ) ) : ( isset( $_POST['session_id'] ) ? sanitize_text_field( wp_unslash( $_POST['session_id'] ) ) : '' );
		$message = isset( $_POST['message'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) ) : '';
		$message_type = isset( $_POST['type'] ) ? sanitize_text_field( wp_unslash( $_POST['type'] ) ) : 'text';

		if ( empty( $socket_id ) || empty( $message ) ) {
			wp_send_json_error( 'Missing required fields', 400 );
		}

		/* Socket ID / Session ID format check */
		if ( ! preg_match( '/^[a-zA-Z0-9\-_]+$/', $socket_id ) ) {
			wp_send_json_error( 'Invalid socket_id format', 400 );
		}

		/* Message length guard */
		if ( mb_strlen( $message ) > 2000 ) {
			wp_send_json_error( 'Message too long', 400 );
		}

		/* Validate message_type whitelist */
		$allowed_types = [ 
			'text', 'phone_input', 'email_input', 'time_input', 'name_input', 
			'phone_input_answer', 'email_input_answer', 'time_input_answer', 
			'name_input_answer', 'system', 'system_end', 'end_idlelive'
		];
		if ( ! in_array( $message_type, $allowed_types, true ) ) {
			$message_type = 'text';
		}

		global $wpdb;
		$table_conversations = $wpdb->prefix . 'techno_cb_conversations';
		$table_messages = $wpdb->prefix . 'techno_cb_messages';

		// 1. Fetch conversation ID using socket_id or session_id
		$conversation = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT id, ended_at FROM {$table_conversations} WHERE socket_id = %s OR session_id = %s LIMIT 1",
				$socket_id,
				$socket_id
			)
		);

		if ( ! $conversation || $wpdb->last_error ) {
			wp_send_json_error( 'Conversation not found', 404 );
		}

		if ( ! is_null( $conversation->ended_at ) ) {
			wp_send_json_error( 'Cannot send message to a closed conversation', 400 );
		}
		
		$conversation_id = (int) $conversation->id;
		
		// 2. Insert admin message with resolved conversation_id
		$result = $wpdb->insert(
			$table_messages,
			[
				'conversation_id' => $conversation_id,
				'sender' => 'admin',
				'message' => $message,
				'message_type' => $message_type
			],
			[
				'%d', // conversation_id
				'%s', // sender
				'%s', // message
				'%s', // message_type
			]
		);

		if ( false === $result ) {
			wp_send_json_error( [ 'message' => 'Database error saving message' ], 500 );
		}

		wp_send_json_success( [ 
			'conversation_id' => $conversation_id 
		] );
	}

	/**
	 * Return Chat History
	 *
	 * @since    1.1.0
	 */
	public function get_chat_history() {
		check_ajax_referer( 'techno_chatbot_nonce', 'nonce' );

		if ( ! current_user_can( 'techno_chat_support' ) ) {
			wp_send_json_error( 'Permission denied', 403 );
		}

		$socket_id = isset( $_POST['session_id'] ) ? sanitize_text_field( wp_unslash( $_POST['session_id'] ) ) : '';
		if ( ! $socket_id ) {
			wp_send_json_error( 'Missing session_id', 400 );
		}

		if ( ! preg_match( '/^[a-zA-Z0-9\-_]+$/', $socket_id ) ) {
			wp_send_json_error( 'Invalid session format', 400 );
		}

		global $wpdb;
		$table_conversations = $wpdb->prefix . 'techno_cb_conversations';
		$table_messages      = $wpdb->prefix . 'techno_cb_messages';

		// 1. Fetch the conversation row first
		$conversation = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT id, socket_id, session_id, name, ended_at 
				FROM {$table_conversations} 
				WHERE socket_id = %s OR session_id = %s 
				LIMIT 1",
				$socket_id,
				$socket_id
			)
		);

		// If conversation doesn't exist, exit early
		if ( ! $conversation || $wpdb->last_error ) {
			wp_send_json_error( 'Converastion not found', 404 );
		}

		// 2. Fetch the messages using the conversation ID
		$messages = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT sender, message, message_type, created_at 
				FROM {$table_messages} 
				WHERE conversation_id = %d 
				ORDER BY id ASC",
				$conversation->id
			),
			ARRAY_A
		);

		// 3. Return both metadata and messages
		wp_send_json_success( [
			'visitor_name' => $conversation->name,
			'ended_at' => $conversation->ended_at,
			'messages' => $messages ?: []
		] );
	}

	/**
	 * Get Live Chat Visitors
	 *
	 * @since    1.1.0
	 */
	public function get_active_livechats() {
		check_ajax_referer( 'techno_chatbot_nonce', 'nonce' );
		if ( ! current_user_can( 'techno_chat_support' ) ) wp_send_json_error( [ 'message' => 'Permission denied' ], 403 );

		global $wpdb;
		$table = $wpdb->prefix . 'techno_cb_conversations';
		$rows = $wpdb->get_results("SELECT * FROM {$table} WHERE socket_id IS NOT NULL AND ended_at IS NULL ORDER BY created_at DESC", ARRAY_A);

		wp_send_json_success($rows);
	}

	/**
	 * End chat
	 *
	 * @since 1.1.0
	 */
	public function end_chat() {
		check_ajax_referer( 'techno_chatbot_nonce', 'nonce' );
		if ( ! current_user_can( 'techno_chat_support' ) ) wp_send_json_error( [ 'message' => 'Permission denied' ], 403 );

		/* ---- Check Conversation & Session ID ---- */
		$socket_id = isset( $_POST['session_id'] ) ? sanitize_text_field( wp_unslash( $_POST['session_id'] ) ) : '';
		$end_type = isset($_POST['end_type'])? sanitize_text_field(wp_unslash($_POST['end_type'])) : '';
		if ( empty( $socket_id ) || empty( $end_type ) || !in_array($end_type, ['endchat','endchat1']) ) {
			wp_send_json_error( [ 'message' => 'Missing Parameters' ], 400 );
		}
		if ( ! preg_match( '/^[a-zA-Z0-9\-_]+$/', $socket_id ) ) {
			wp_send_json_error( [ 'message' => 'Invalid session formats' ], 400 );
		}
		
		global $wpdb;
		$table = $wpdb->prefix . 'techno_cb_conversations';
		switch ($end_type) {
			case 'endchat1':
				$query = "UPDATE {$table} SET ended_at = NOW() WHERE socket_id = %s AND ended_at IS NULL";
			break;
			case 'endchat':
				$query = "UPDATE {$table} SET ended_at = '0000-00-00 00:00:00' WHERE socket_id = %s AND ended_at IS NULL";
			break;
		}

		$updated = $wpdb->query(
			$wpdb->prepare($query, $socket_id)
		);

		if ( false === $updated ) wp_send_json_error( [ 'message' => 'Database error while ending chat' ], 500 );
		if ( 0 === $updated ) wp_send_json_error( [ 'message' => 'Conversation not found or already ended' ], 404 );

		wp_send_json_success( [ 'message' => 'Conversation ended successfully' ] );
	}
	
	/**
	 * Get ended conversation
	 *
	 * @since 1.1.0
	 */
	public function get_ended_conversation(){
		check_ajax_referer('techno_chatbot_nonce','nonce');
		if ( ! current_user_can( 'techno_chat_support' ) ) wp_send_json_error( [ 'message' => 'Permission denied' ], 403 );
			
		$raw_from = isset( $_POST['from'] ) ? sanitize_text_field( wp_unslash( $_POST['from'] ) ) : '';
    	$raw_to = isset( $_POST['to'] ) ? sanitize_text_field( wp_unslash( $_POST['to'] ) ) : '';

		if ( empty( $raw_from ) || empty( $raw_to ) ) {
			wp_send_json_error( [ 'message' => 'Missing required date parameters' ], 400 );
		}

		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $raw_from ) || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $raw_to ) ) {
			wp_send_json_error( [ 'message' => 'Invalid date format. Expected YYYY-MM-DD' ], 400 );
		}
		$start_date = $raw_from . ' 00:00:00';
		$end_date = $raw_to . ' 23:59:59';

		global $wpdb;
		$table = $wpdb->prefix.'techno_cb_conversations';
		$rows = $wpdb->get_results(
        $wpdb->prepare(
				"SELECT * FROM {$table} 
				WHERE created_at >= %s 
				AND created_at <= %s 
				AND ( ended_at IS NOT NULL OR socket_id IS NULL ) 
				ORDER BY created_at DESC",
				$start_date,
				$end_date
			),
			ARRAY_A
		);

		if ( $wpdb->last_error ) {
			wp_send_json_error( [ 'message' => 'Database error retrieving archived chats' ], 500 );
		}

		wp_send_json_success( $rows ?: [] );
	}

	/**
	 * Get Archive Chat by session id
	 *
	 * @since 1.1.0
	 */
	public function get_conversation_messages() {
		check_ajax_referer( 'techno_chatbot_nonce', 'nonce' );
		if ( ! current_user_can( 'techno_chat_support' ) ) wp_send_json_error( [ 'message' => 'Permission denied' ], 403 );
		
		$conversation_id = isset( $_POST['session'] ) ? absint( $_POST['session'] ) : 0;
		if( !$conversation_id || $conversation_id <= 0 ) wp_send_json_error( [ 'message' => 'Permission denied' ], 403 );

		global $wpdb;
		$table_messages = $wpdb->prefix . 'techno_cb_messages';
		$messages = $wpdb->get_results(
			$wpdb->prepare( 
				"SELECT sender, message, message_type, created_at FROM {$table_messages} WHERE conversation_id = %d ORDER BY created_at ASC", 
				$conversation_id 
			), 
			ARRAY_A
		); 
				
		wp_send_json_success($messages);
	}
	
	/**
	 * Delete Chat History
	 *
	 * @since 1.1.0
	 */
	public function delete_conversation() {
		check_ajax_referer( 'techno_chatbot_nonce', 'nonce' );

		if ( ! current_user_can( 'techno_chat_support' ) ) {
			wp_send_json_error( [ 'message' => 'Permission denied' ], 403 );
		}

		$ids = isset( $_POST['sessions'] ) ? (array) $_POST['sessions'] : [];
		$ids = array_filter( array_map( 'absint', $ids ) );

		if ( empty( $ids ) ) {
			wp_send_json_error( 'No sessions selected.' );
		}

		global $wpdb;

		$conversations_table = $wpdb->prefix . 'techno_cb_conversations';
		$messages_table = $wpdb->prefix . 'techno_cb_messages';
		$placeholders = implode( ',', array_fill( 0, count( $ids ), '%d' ) );

		// Delete all messages belonging to the selected conversations.
		$wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$messages_table} WHERE conversation_id IN ($placeholders)",
				...$ids
			)
		);

		// Delete the conversations.
		$wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$conversations_table} WHERE id IN ($placeholders)",
				...$ids
			)
		);

		wp_send_json_success( [
			'deleted' => count( $ids ),
		] );
	}
	
	/**
	 * Export Chat History
	 *
	 * @since 1.1.0
	 */
	public function export_chat_history() {
		check_ajax_referer( 'techno_chatbot_nonce', 'nonce' );
		if ( ! current_user_can( 'techno_chat_support' ) ) {
			wp_send_json_error( [ 'message' => 'Permission denied' ], 403 );
		}

		$ids = isset( $_POST['sessions'] ) ? (array) $_POST['sessions'] : [];
		$ids = array_filter( array_map( 'absint', $ids ) );

		if ( empty( $ids ) ) {
			wp_send_json_error( [ 'message' => 'No sessions selected.' ], 400 );
		}

		global $wpdb;

		$conversations_table = $wpdb->prefix . 'techno_cb_conversations';
		$messages_table      = $wpdb->prefix . 'techno_cb_messages';
		$placeholders        = implode( ',', array_fill( 0, count( $ids ), '%d' ) );

		// 1. Fetch Conversations
		$conversations_query = $wpdb->prepare(
			"SELECT 
				id,
				socket_id,
				session_id,
				user_id,
				name,
				title,
				metas,
				created_at,
				ended_at
			FROM {$conversations_table}
			WHERE id IN ($placeholders)
			ORDER BY id ASC",
			...$ids
		);
		$conversations = $wpdb->get_results( $conversations_query, ARRAY_A );

		// 2. Fetch Messages
		$messages_query = $wpdb->prepare(
			"SELECT 
				id,
				conversation_id,
				sender,
				message,
				message_type,
				prompt_tokens,
				completion_tokens,
				created_at
			FROM {$messages_table}
			WHERE conversation_id IN ($placeholders)
			ORDER BY conversation_id ASC, id ASC",
			...$ids
		);
		$messages = $wpdb->get_results( $messages_query, ARRAY_A );

		if ( empty( $conversations ) ) {
			wp_die( 'No chat history found.' );
		}

		// --- Create CSV Content in Memory ---

		// A. Generate conversations.csv
		$conv_stream = fopen( 'php://temp', 'r+' );
		fprintf( $conv_stream, chr( 0xEF ) . chr( 0xBB ) . chr( 0xBF ) ); // UTF-8 BOM
		fputcsv( $conv_stream, [
			'ID',
			'Socket ID',
			'Session ID',
			'User ID',
			'Name',
			'Title',
			'Metas',
			'Created At',
			'Ended At'
		] );
		foreach ( $conversations as $row ) {
			fputcsv( $conv_stream, [
				$row['id'],
				$row['socket_id'],
				$row['session_id'],
				$row['user_id'],
				$row['name'],
				$row['title'],
				$row['metas'],
				$row['created_at'],
				$row['ended_at']
			] );
		}
		rewind( $conv_stream );
		$conv_csv_data = stream_get_contents( $conv_stream );
		fclose( $conv_stream );

		// B. Generate messages.csv
		$msg_stream = fopen( 'php://temp', 'r+' );
		fprintf( $msg_stream, chr( 0xEF ) . chr( 0xBB ) . chr( 0xBF ) ); // UTF-8 BOM
		fputcsv( $msg_stream, [
			'ID',
			'Conversation ID',
			'Sender',
			'Message',
			'Message Type',
			'Prompt Tokens',
			'Completion Tokens',
			'Created At'
		] );
		foreach ( $messages as $row ) {
			fputcsv( $msg_stream, [
				$row['id'],
				$row['conversation_id'],
				ucfirst( $row['sender'] ),
				$row['message'],
				$row['message_type'],
				$row['prompt_tokens'],
				$row['completion_tokens'],
				$row['created_at']
			] );
		}
		rewind( $msg_stream );
		$msg_csv_data = stream_get_contents( $msg_stream );
		fclose( $msg_stream );

		// --- Create Zip File ---
		if ( ! class_exists( 'ZipArchive' ) ) {
			wp_die( 'ZipArchive PHP extension is not enabled on this server.' );
		}

		$zip_filename = 'chat-export-' . date( 'Y-m-d-H-i-s' ) . '.zip';
		$temp_zip_file = wp_tempnam( $zip_filename );

		$zip = new ZipArchive();
		if ( true === $zip->open( $temp_zip_file, ZipArchive::OVERWRITE ) ) {
			$zip->addFromString( 'conversations.csv', $conv_csv_data );
			$zip->addFromString( 'messages.csv', $msg_csv_data );
			$zip->close();
		} else {
			wp_die( 'Could not create zip archive.' );
		}

		// --- Output Zip for Download ---
		header( 'Content-Type: application/zip' );
		header( 'Content-Disposition: attachment; filename="' . $zip_filename . '"' );
		header( 'Content-Length: ' . filesize( $temp_zip_file ) );
		header( 'Pragma: no-cache' );
		header( 'Expires: 0' );

		readfile( $temp_zip_file );

		// Cleanup temp zip file
		if ( file_exists( $temp_zip_file ) ) {
			@unlink( $temp_zip_file );
		}

		exit;
	}
	
	/**
	 * Crawl Page (Supports Pages, TXT, and PDF files)
	 *
	 * @since    1.0.0
	 */
	public function crawl_page() {
		if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'techno_aidb_nonce')) {
			wp_send_json_error('Invalid nonce');
		}

		if (!current_user_can('techno_chat_support')) {
			wp_send_json_error('Unauthorized');
		}

		$ai_allowed = techno_chatbot_feature('ai_training');
		$ai_allowed = $ai_allowed['allowed'] === true;

		if (!$ai_allowed) {
			wp_send_json_error('Invalid Plan');
		}

		$post_id = intval($_POST['post_id']);
		$result = $this->process_knowledgebase_crawl( $post_id );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( $result->get_error_message() );
		}

		$clean_text = get_post_meta( $post_id, '_ai_clean_text', true );
		$chunks = $this->chunk_text( $clean_text );

		wp_send_json_success([
			'message' => 'Crawled successfully',
			'chunks'  => count($chunks)
		]);
	}

	/**
     * AJAX Handler: Batch Re-Crawl Current DB AI Knowledgebase Posts.
     * 
     * @since 1.2.9
     */
    public function batch_recrawl_aidb_posts() {
        check_ajax_referer( 'techno_batch_recrawl_nonce', 'nonce' );

        if ( ! current_user_can( 'techno_chat_support' ) ) {
            wp_send_json_error( array( 'message' => __( 'Permission denied', 'techno-chatbot' ) ) );
        }

        $ai_allowed = techno_chatbot_feature('ai_training');
        if ( empty( $ai_allowed['allowed'] ) ) {
            wp_send_json_error( array( 'message' => __( 'Invalid Plan', 'techno-chatbot' ) ) );
        }

        $paged = isset( $_POST['paged'] ) ? intval( $_POST['paged'] ) : 1;
        $posts_per_page = 10;

        $query = new WP_Query( array(
            'post_type'      => 'techno_chatbot_aidb',
            'post_status'    => 'any',
            'posts_per_page' => $posts_per_page,
            'paged'          => $paged,
            'fields'         => 'ids',
        ) );

        $total_posts = $query->found_posts;
        $post_ids = $query->posts;

        if ( empty( $post_ids ) && $paged === 1 ) {
            wp_send_json_success( array(
                'percent'  => 100,
                'message'  => __( 'No AI knowledgebase posts found to re-crawl.', 'techno-chatbot' ),
                'has_more' => false,
            ) );
        }

        $processed_in_batch = 0;
		$skipped_items      = array();
		$skippable_codes    = array( 'empty_content', 'pdf_read_error', 'empty_pdf', 'invalid_url', 'post_not_found' );

		foreach ( $post_ids as $aidb_post_id ) {
			$target_post_id = (int) get_post_meta( $aidb_post_id, '_ai_db_postID', true );
			$stored_url     = (string) get_post_meta( $aidb_post_id, '_page_url', true );
			$source_url     = $stored_url ? home_url( $stored_url ) : '';
			$source_title   = $target_post_id > 0 ? get_the_title( $target_post_id ) : get_the_title( $aidb_post_id );

			if ( empty( $source_title ) ) {
				$source_title = sprintf( __( 'Knowledgebase Item #%d', 'techno-chatbot' ), $aidb_post_id );
			}

			// Re-crawl using core knowledgebase crawl helper
			$result = $this->process_knowledgebase_crawl( $aidb_post_id );

			if ( is_wp_error( $result ) ) {
				$error_code = $result->get_error_code();
				$raw_error  = $result->get_error_message();

				error_log(
					sprintf(
						'Techno Chatbot Batch Recrawl Error [AIDB ID: %d, Target ID: %d, URL: %s, Code: %s]: %s',
						$aidb_post_id,
						$target_post_id,
						$source_url ?: $stored_url,
						$error_code,
						$raw_error
					)
				);

				// Auto-skip sources with no extractable content / missing source instead of stopping the batch
				if ( in_array( $error_code, $skippable_codes, true ) ) {
					$skipped_items[] = array(
						'aidb_post_id' => $aidb_post_id,
						'title'        => $source_title,
						'url'          => $source_url,
						'reason'       => $raw_error,
					);
					continue;
				}

				// Still stop and surface actual API/license/transport failures
				$source_label = $source_url
					? sprintf( '"%s" (%s)', $source_title, $source_url )
					: sprintf( '"%s" (ID #%d)', $source_title, $aidb_post_id );

				wp_send_json_error( array(
					'message'      => sprintf(
						__( 'Error while processing %s: %s', 'techno-chatbot' ),
						$source_label,
						$raw_error
					),
					'code'         => $error_code,
					'aidb_post_id' => $aidb_post_id,
					'page_url'     => $source_url,
				) );
			}

			$processed_in_batch++;
		}

		$processed_count = min( $paged * $posts_per_page, $total_posts );
		$percent         = $total_posts > 0 ? min( round( ( $processed_count / $total_posts ) * 100 ), 100 ) : 100;
		$has_more        = $processed_count < $total_posts;

		$message = sprintf(
			__( 'Re-crawled %d of %d AI knowledgebase posts...', 'techno-chatbot' ),
			$processed_count,
			$total_posts
		);

		if ( ! empty( $skipped_items ) ) {
			$skipped_names = array_map(
				function ( $item ) {
					return ! empty( $item['url'] )
						? sprintf( '%s (%s)', $item['title'], $item['url'] )
						: $item['title'];
				},
				$skipped_items
			);

			$message .= ' ' . sprintf(
				__( 'Skipped %d with no extractable content: %s. Consider removing them from the AI Knowledgebase.', 'techno-chatbot' ),
				count( $skipped_items ),
				implode( ', ', $skipped_names )
			);
		}

		wp_send_json_success( array(
			'percent'  => $percent,
			'message'  => $message,
			'has_more' => $has_more,
			'skipped'  => $skipped_items,
		) );
    }

	/**
	 * Core Knowledgebase Crawler Helper
	 *
	 * @since    1.2.6
	 * @param    int $aidb_post_id Knowledgebase post ID.
	 * @return   true|WP_Error True on success or WP_Error on failure.
	 */
	private function process_knowledgebase_crawl( $aidb_post_id ) {
		$stored_url = get_post_meta( $aidb_post_id, '_page_url', true );

		if ( empty( $stored_url ) ) {
			return new WP_Error( 'invalid_url', 'Invalid URL' );
		}

		$url = home_url( $stored_url );

		if ( ! filter_var( $url, FILTER_VALIDATE_URL ) ) {
			return new WP_Error( 'invalid_url', 'Invalid URL' );
		}

		$clean_text = '';
		$ai_db_type   = 'file';
		$ai_db_postID = 0;

		$wp_post_id = url_to_postid( $url );
		if ( $wp_post_id ) {
			$ai_db_postID = $wp_post_id;
			$ai_db_type   = get_post_type( $wp_post_id );
		} else {
			$attachment_id = attachment_url_to_postid( $url );
			if ( $attachment_id ) {
				$ai_db_postID = $attachment_id;
			}
		}

		$path_info = pathinfo( parse_url( $url, PHP_URL_PATH ) );
		$extension = isset( $path_info['extension'] ) ? strtolower( $path_info['extension'] ) : '';

		if ( $extension === 'pdf' ) {
			$clean_text = $this->extract_pdf_content( $url );
			if ( is_wp_error( $clean_text ) ) {
				return $clean_text;
			}
		} elseif ( $extension === 'txt' ) {
			$response = wp_remote_get( $url, [
				'timeout'    => 20,
				'sslverify'  => false,
				'user-agent' => 'TechnoChatbotCrawler/1.0',
			] );

			if ( is_wp_error( $response ) ) {
				return $response;
			}

			$raw_text = wp_remote_retrieve_body( $response );
			$clean_text = trim( preg_replace( '/\s+/', ' ', $raw_text ) );
		} else {
			if ( $wp_post_id ) {
				$wp_post = get_post( $wp_post_id );
				if ( ! $wp_post ) {
					return new WP_Error( 'post_not_found', 'Post not found' );
				}
				
				$content = apply_filters( 'the_content', $wp_post->post_content );
				$clean_text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $content ) ) );
			} else {
				$response = wp_remote_get( $url, [
					'timeout'    => 20,
					'sslverify'  => false,
					'user-agent' => 'TechnoChatbotCrawler/1.0',
				] );
				if ( is_wp_error( $response ) ) {
					return $response;
				}
				$html = wp_remote_retrieve_body( $response );
				$clean_text = $this->extract_main_content( $html );
			}
		}

		if ( empty( $clean_text ) ) {
			return new WP_Error( 'empty_content', 'No content could be extracted from the source.' );
		}

		$post_title = '';
		if ( $ai_db_postID > 0 ) {
			$post_title = get_the_title( $ai_db_postID );
		} else {
			$post_title = get_the_title( $aidb_post_id );
		}

		$raw_chunks = $this->chunk_text( $clean_text );
		
		// Prepend page/post title to every chunk for precise semantic signals
		$chunks = [];
		foreach ( $raw_chunks as $chunk ) {
			$chunks[] = "Page: {$post_title} > Content: {$chunk}";
		}

		$results = $this->create_embeddings_batch( $chunks );
		
		if ( is_wp_error( $results ) ) {
			return $results;
		}

		$embedded_chunks = [];
		foreach ( $results as $item ) {
			if ( ! isset( $item['embedding'] ) ) {
				continue;
			}

			$index = $item['index'];
			$embedded_chunks[] = [
				'text'      => $chunks[$index] ?? '',
				'embedding' => $item['embedding']
			];
		}

		update_post_meta( $aidb_post_id, '_ai_clean_text', $clean_text );
		update_post_meta( $aidb_post_id, '_ai_embeddings', $embedded_chunks );
		update_post_meta( $aidb_post_id, '_ai_last_crawled', current_time( 'mysql' ) );
		update_post_meta( $aidb_post_id, '_ai_status', 'crawled' );
		update_post_meta( $aidb_post_id, '_ai_db_type', $ai_db_type );
		update_post_meta( $aidb_post_id, '_ai_db_postID', $ai_db_postID );

		return true;
	}

	/**
	 * Extract plain text from PDF URL
	 *
	 * @since    1.1.4
	 * @param    string $url PDF file URL.
	 * @return   string|WP_Error Extracted clean text or error object.
	 */
	private function extract_pdf_content($url, $local_path = false) {
		$pdf_data = '';

		if ($local_path) {
			$pdf_data = file_get_contents($local_path);
		} else {
			add_filter('https_ssl_verify', '__return_false');
			$response = wp_remote_get($url, [
				'timeout'   => 30,
				'sslverify' => false,
				'user-agent'=> 'TechnoChatbotCrawler/1.0',
			]);
			remove_filter('https_ssl_verify', '__return_false');

			if (is_wp_error($response)) {
				return $response;
			}

			$pdf_data = wp_remote_retrieve_body($response);
		}

		if (empty($pdf_data)) {
			return new WP_Error('empty_pdf', 'PDF file is empty.');
		}

		// Step 1: Extract all streams from PDF binary data
		preg_match_all('/stream[\r\n]+(.*?)[\r\n]+endstream/s', $pdf_data, $stream_matches);

		$raw_parts = [];

		if (!empty($stream_matches[1])) {
			foreach ($stream_matches[1] as $stream) {
				$decompressed = @gzuncompress($stream);
				if ($decompressed === false) {
					$decompressed = @gzinflate($stream);
				}

				$content = ($decompressed !== false) ? $decompressed : $stream;

				if (preg_match_all('/BT[\r\n\s]+(.*?)[\r\n\s]+ET/s', $content, $text_blocks)) {
					foreach ($text_blocks[1] as $block) {
						// Match Tj string
						if (preg_match_all('/\((.*?)\)\s*Tj/s', $block, $tj_matches)) {
							$raw_parts[] = implode('', $tj_matches[1]);
						}

						// Match TJ array - join internal array pieces WITHOUT extra spaces first
						if (preg_match_all('/\[(.*?)\]\s*TJ/s', $block, $array_matches)) {
							foreach ($array_matches[1] as $arr) {
								if (preg_match_all('/\((.*?)\)/s', $arr, $inner_text)) {
									// Join array segments directly to prevent letter-level splitting
									$raw_parts[] = implode('', $inner_text[1]);
								}
							}
						}
					}
				}
			}
		}

		$text = implode(' ', $raw_parts);

		// Step 2: Unescape basic PDF special characters
		$text = preg_replace('/\\\\([0-7]{1,3})/', '', $text);
		$text = str_replace(['\(', '\)', '\\\\'], ['(', ')', '\\'], $text);

		// Step 3: Remove non-printable characters
		$text = preg_replace('/[^\x20-\x7E\x0A\x0D]/', ' ', $text);

		// --- KERNING & SINGLE-LETTER HEURISTICS FIX ---
		
		// Fix isolated single-letter sequences like "E n joy" -> "Enjoy", "h o s tin g" -> "hosting"
		// Run multiple passes to collapse sequence chains of single characters
		for ($i = 0; $i < 3; $i++) {
			// Rejoin single lower/upper case letters separated by single spaces (e.g., "e a s y" -> "easy")
			$text = preg_replace('/(?<=\b[a-zA-Z])\s+(?=[a-zA-Z]\b)/', '', $text);
		}

		// Fix remaining edge cases like "W o rd Pres s" or "$22 0. 99"
		$text = preg_replace('/(?<=\b[a-zA-Z])\s+(?=[a-zA-Z]{1,2}\b)/', '', $text);
		$text = preg_replace('/(?<=\d)\s+(?=\d)/', '', $text); // Fix numbers like "$22 0. 99" -> "$220.99"

		// Step 4: Final whitespace normalization
		$text = preg_replace('/\s+/', ' ', $text);
		$text = trim($text);

		if (empty($text)) {
			return new WP_Error('pdf_read_error', 'Could not extract readable text from this PDF.');
		}

		return $text;
	}
	
	/**
	 * Get only main content
	 *
	 * @since    1.0.0
	 */
	private function extract_main_content($html) {

		libxml_use_internal_errors(true);

		$dom = new DOMDocument();
		$dom->loadHTML($html);
		$xpath = new DOMXPath($dom);

		// Remove unwanted elements
		$removeQueries = [
			'//script',
			'//style',
			'//noscript',
			'//header',
			'//footer',
			'//nav',
			'//form',
			'//*[contains(@class,"header")]',
			'//*[contains(@class,"footer")]',
			'//*[contains(@class,"menu")]',
			'//*[contains(@class,"sidebar")]',
			'//*[contains(@id,"header")]',
			'//*[contains(@id,"footer")]',
			'//*[contains(@id,"menu")]',
			'//*[contains(@id,"sidebar")]',
		];

		foreach ($removeQueries as $query) {
			$nodes = $xpath->query($query);

			foreach ($nodes as $node) {
				$node->parentNode->removeChild($node);
			}
		}

		// Prefer article/main content
		$nodes = $xpath->query('//article | //main');
		$textParts = [];

		if ($nodes->length > 0) {
			foreach ($nodes as $node) {
				$textParts[] = trim($node->textContent);
			}
		} else {
			// fallback to body
			$body = $dom->getElementsByTagName('body')->item(0);
			$textParts[] = $body ? $body->textContent : '';
		}

		libxml_clear_errors();
		$text = implode(' ', $textParts);
		$text = preg_replace('/\s+/', ' ', $text);
		return trim($text);
	}
	
	/**
	 * AI Chunking — Paragraph-first with sentence fallback
	 *
	 * @since    1.0.0
	 * @param    string $text
	 * @param    int    $maxParagraphLength Safeguard character limit per chunk (default: 1500)
	 * @return   array  Clean array of text chunks
	 */
	private function chunk_text( $text, $maxParagraphLength = 1500 ) {
		// 1. Split by paragraph breaks first
		$paragraphs = preg_split( '/[\r\n]+/', $text );
		$chunks     = [];

		foreach ( $paragraphs as $para ) {
			$para = trim( $para );
			if ( empty( $para ) ) {
				continue;
			}

			// If the paragraph is under the safety limit, keep it whole
			if ( mb_strlen( $para ) <= $maxParagraphLength ) {
				$chunks[] = $para;
				continue;
			}

			// Fallback: If paragraph is massive, split it cleanly into sentence-level chunks
			$sentences = preg_split( '/(?<=[.!?])\s+/', $para );
			$current   = '';

			foreach ( $sentences as $sentence ) {
				if ( mb_strlen( $current . ' ' . $sentence ) > $maxParagraphLength ) {
					if ( ! empty( $current ) ) {
						$chunks[] = trim( $current );
					}
					$current = $sentence;
				} else {
					$current = $current ? $current . ' ' . $sentence : $sentence;
				}
			}

			$current = trim( $current );
			if ( $current !== '' ) {
				$chunks[] = $current;
			}
		}

		return $chunks;
	}
	
	/**
	 * Open AI Embedding
	 *
	 * @since    1.0.0
	 */
	private function create_embeddings_batch($chunks) {

		$api_key = get_option('techno_chatbot_openai_secret');

		if (!$api_key || empty($chunks)) {
			$error_msg = 'OpenAI API key is missing or chunks array is empty.';
			error_log('Techno Chatbot Error: ' . $error_msg);
			return new WP_Error('embedding_config_error', $error_msg);
		}

		$response = wp_remote_post(
			'https://api.openai.com/v1/embeddings',
			[
				'headers' => [
					'Authorization' => 'Bearer ' . $api_key,
					'Content-Type'  => 'application/json',
				],
				'body' => json_encode([
					'model' => 'text-embedding-3-small',
					'input' => $chunks
				]),
				'timeout' => 60,
				'sslverify'  => false,
			]
		);

		if (is_wp_error($response)) {
			error_log('Techno Chatbot API Transport Error: ' . $response->get_error_message());
			return $response; // Passes the WP_Error directly
		}

		$response_body = wp_remote_retrieve_body($response);
		$body = json_decode($response_body, true);

		if (!isset($body['data'])) {
			$error_msg = isset($body['error']['message']) ? $body['error']['message'] : 'Unknown OpenAI API error response.';
			error_log('Techno Chatbot OpenAI API Error: ' . $error_msg);
			return new WP_Error('openai_api_error', $error_msg);
		}

		return $body['data'];
	}

	/**
     * AJAX Handler: Batch Crawl Posts.
     * 
     * @since 1.2.6
     */
    public function batch_crawl_posts() {
        check_ajax_referer( 'techno_batch_crawl_nonce', 'nonce' );

		if ( ! current_user_can( 'techno_chat_support' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied', 'techno-chatbot' ) ) );
		}

		$ai_allowed = techno_chatbot_feature('ai_training');
		if ( empty( $ai_allowed['allowed'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid Plan', 'techno-chatbot' ) ) );
		}

        $post_types = isset( $_POST['post_types'] ) ? array_map( 'sanitize_text_field', $_POST['post_types'] ) : array();
        $exclude_ids = isset( $_POST['exclude_ids'] ) ? array_map( 'intval', $_POST['exclude_ids'] ) : array();
        $paged = isset( $_POST['paged'] ) ? intval( $_POST['paged'] ) : 1;
		$incoming_duplicates= isset( $_POST['duplicates'] ) ? intval( $_POST['duplicates'] ) : 0;
        $posts_per_page = 10;

        if ( empty( $post_types ) ) {
            wp_send_json_error( array( 'message' => __( 'Please select at least one post type.', 'techno-chatbot' ) ) );
        }

        $args = array(
            'post_type'      => $post_types,
            'post_status'    => 'publish',
            'posts_per_page' => $posts_per_page,
            'paged'          => $paged,
            'post__not_in'   => $exclude_ids,
            'fields'         => 'ids',
        );

        $query = new WP_Query( $args );
        $total_posts = $query->found_posts;
        $post_ids = $query->posts;

        if ( empty( $post_ids ) && $paged === 1 ) {
            wp_send_json_error( array( 'message' => __( 'No posts found matching the criteria.', 'techno-chatbot' ) ) );
        }

		$batch_duplicates = 0;
		$batch_skipped    = array();
		$skippable_codes  = array( 'empty_content', 'pdf_read_error', 'empty_pdf', 'invalid_url', 'post_not_found' );

		foreach ( $post_ids as $pid ) {
			$existing = get_posts( array(
				'post_type'   => 'techno_chatbot_aidb',
				'post_status' => 'any',
				'meta_query'  => array(
					array(
						'key'   => '_ai_db_postID',
						'value' => $pid,
					),
				),
				'posts_per_page' => 1,
			) );

			// Skip if already indexed in the AI Knowledgebase
			if ( ! empty( $existing ) ) {
				$batch_duplicates++;
				continue;
			}

			$post_title   = get_the_title( $pid ) ?: sprintf( __( 'Post #%d', 'techno-chatbot' ), $pid );
			$permalink    = get_permalink( $pid );
			$aidb_post_id = wp_insert_post( array(
				'post_title'  => $post_title,
				'post_type'   => 'techno_chatbot_aidb',
				'post_status' => 'publish',
			) );

			if ( $aidb_post_id && ! is_wp_error( $aidb_post_id ) ) {
				$relative_path = $permalink ? wp_parse_url( $permalink, PHP_URL_PATH ) : '';
				update_post_meta( $aidb_post_id, '_page_url', $relative_path );
				update_post_meta( $aidb_post_id, '_ai_db_postID', $pid );
				update_post_meta( $aidb_post_id, '_ai_db_type', get_post_type( $pid ) );

				$result = $this->process_knowledgebase_crawl( $aidb_post_id );
				if ( is_wp_error( $result ) ) {
					$error_code = $result->get_error_code();
					$raw_error  = $result->get_error_message();

					// Always remove the unindexed AIDB entry when crawling fails
					wp_delete_post( $aidb_post_id, true );

					error_log(
						sprintf(
							'Techno Chatbot Batch Crawl Error [Source Post ID: %d, URL: %s, Code: %s]: %s',
							$pid,
							$permalink ?: $relative_path,
							$error_code,
							$raw_error
						)
					);

					if ( in_array( $error_code, $skippable_codes, true ) ) {
						$batch_skipped[] = array(
							'post_id' => $pid,
							'title'   => $post_title,
							'url'     => $permalink,
							'reason'  => $raw_error,
						);
						continue;
					}

					$source_label = $permalink
						? sprintf( '"%s" (%s)', $post_title, $permalink )
						: sprintf( '"%s" (ID #%d)', $post_title, $pid );

					wp_send_json_error( array(
						'message'  => sprintf(
							__( 'Error while crawling %s: %s', 'techno-chatbot' ),
							$source_label,
							$raw_error
						),
						'code'     => $error_code,
						'post_id'  => $pid,
						'page_url' => $permalink,
					) );
				}
			}
		}

		$total_duplicates = $incoming_duplicates + $batch_duplicates;
		$processed_count  = min( $paged * $posts_per_page, $total_posts );
		$percent          = $total_posts > 0 ? min( round( ( $processed_count / $total_posts ) * 100 ), 100 ) : 100;
		$has_more         = $processed_count < $total_posts;

		$message = sprintf(
			__( 'Processed %d of %d posts... (%d duplicates skipped)', 'techno-chatbot' ),
			$processed_count,
			$total_posts,
			$total_duplicates
		);

		if ( ! empty( $batch_skipped ) ) {
			$skipped_labels = array_map(
				function ( $item ) {
					return ! empty( $item['url'] )
						? sprintf( '%s (%s)', $item['title'], $item['url'] )
						: $item['title'];
				},
				$batch_skipped
			);

			$message .= ' ' . sprintf(
				__( 'Skipped %d with no extractable content: %s.', 'techno-chatbot' ),
				count( $batch_skipped ),
				implode( ', ', $skipped_labels )
			);
		}

		wp_send_json_success( array(
			'percent'    => $percent,
			'message'    => $message,
			'has_more'   => $has_more,
			'duplicates' => $total_duplicates,
			'skipped'    => $batch_skipped,
		) );
    }

	/**
     * AJAX Handler: Batch Delete All AI Knowledgebase Posts.
     * 
     * @since 1.2.6
     */
    public function batch_delete_aidb_posts() {
        check_ajax_referer( 'techno_batch_delete_nonce', 'nonce' );

        if ( ! current_user_can( 'techno_chat_support' ) ) {
            wp_send_json_error( array( 'message' => __( 'Permission denied', 'techno-chatbot' ) ) );
        }

        $posts_per_page = 20;
        
        $query = new WP_Query( array(
            'post_type'      => 'techno_chatbot_aidb',
            'post_status'    => 'any',
            'posts_per_page' => $posts_per_page,
            'fields'         => 'ids',
        ) );

        $total_posts = $query->found_posts;
        $post_ids = $query->posts;

        if ( empty( $post_ids ) ) {
            wp_send_json_success( array(
                'percent'  => 100,
                'message'  => __( 'All AI Knowledgebase posts have been permanently deleted.', 'techno-chatbot' ),
                'has_more' => false,
            ) );
        }

        foreach ( $post_ids as $pid ) {
            wp_delete_post( $pid, true ); // true forces permanent deletion (bypasses trash)
        }

        // Re-query to count remaining posts for accurate progress percentage calculation
        $remaining_query = new WP_Query( array(
            'post_type'      => 'techno_chatbot_aidb',
            'post_status'    => 'any',
            'posts_per_page' => 1,
            'fields'         => 'ids',
        ) );
        $remaining_posts = $remaining_query->found_posts;
        
        $deleted_count = max( 0, $total_posts - $remaining_posts );
        // If total_posts started at 0, avoid division by zero
        $initial_total = $total_posts > 0 ? $total_posts : 1; 
        $percent = min( round( ( $deleted_count / $initial_total ) * 100 ), 100 );
        
        // If query still returns posts, there's more to process
        $has_more = $remaining_posts > 0;
        if ( !$has_more ) {
            $percent = 100;
        }

        wp_send_json_success( array(
            'percent'  => $percent,
            'message'  => sprintf( __( 'Permanently deleted %d of %d AI knowledgebase posts...', 'techno-chatbot' ), $deleted_count, $initial_total ),
            'has_more' => $has_more,
        ) );
    }

	/**
     * Clear transient 'techno_ai_ans_' when saving option 'techno_chatbot_aianswercache'
     * 
     * @since 1.2.9
     */
    public function clear_chatbotanswer_cache($option_name) {
		if ( 'techno_chatbot_aianswercache' === $option_name ) {
			global $wpdb;
			$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_techno_ai_ans_%' OR option_name LIKE '_transient_timeout_techno_ai_ans_%'" );
		}
	}
	
}
