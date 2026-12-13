<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://technodreamwebdesign.com/techno-chatbot/
 * @since      1.0.0
 *
 * @package    Techno_Chatbot
 * @subpackage Techno_Chatbot/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Techno_Chatbot
 * @subpackage Techno_Chatbot/public
 * @author     Technodream <al.esilverconnect@gmail.com>
 */
class Techno_Chatbot_Public {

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
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {
		$enabled = get_option( 'techno_chatbot_enabled', 1 );
		$basic_chat = techno_chatbot_feature('basic_chat');
		if ( ! $enabled || $basic_chat['allowed'] != true || ! $this->is_chatbot_allowed_on_page() ) return;

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/techno-chatbot-public.css', array(), $this->version, 'all' );
		$custom_css = $this->generate_dynamic_css();
		wp_add_inline_style( $this->plugin_name, $custom_css );

	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {
		$enabled = get_option( 'techno_chatbot_enabled', 1 );
		$basic_chat = techno_chatbot_feature('basic_chat');
		if ( ! $enabled || $basic_chat['allowed'] != true || ! $this->is_chatbot_allowed_on_page() ) return;

		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/techno-chatbot-public.js', array(), $this->version, true );

		$current_language = $this->get_current_language();
		$aitraining_plan = techno_chatbot_feature('ai_training');
    	$aitraining_enabled = $aitraining_plan['allowed'] === true;
		$livechat_plan = techno_chatbot_feature('live_chat');
    	$livechat_enabled = $livechat_plan['allowed'] === true;

		$parse_keywords = static function ( $raw ) {
			if ( empty( $raw ) || ! is_string( $raw ) ) {
				return array();
			}
			return array_values( array_filter( array_map( 'trim', explode( ',', $raw ) ), static function ( $item ) {
				return $item !== '';
			} ) );
		};

		$script_array = array(
			'ajax_url' => admin_url('admin-ajax.php'),
			'nonce' => wp_create_nonce('techno_chatbot_nonce'),
			'disclaimerEnabled' => Techno_Chatbot_Admin_Fields_General::get_value('techno_chatbot_disclaimer'),
			'welcomeMessage' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_welcomemsg', $current_language),
			'timeToCallTxt' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_timetocall_txt', $current_language),
			'noAnswer' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_no_answer_message', $current_language),
			'nextStepMsg' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_next_step', $current_language),
			'offlineSupport' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_offline_agents_message', $current_language),
			'idleSupport' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_idle_agents_message', $current_language),
			'transferredToSupport' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_transferred_live_message', $current_language),
			'getName' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_getname', $current_language),
			'liveChatGetName' => Techno_Chatbot_Admin_Fields_Behaviors::get_value('techno_chatbot_livechatgetname'),
			'noAnswerFinalDefault' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_no_answer_message_final_default', $current_language),
			'getContactThxMsg' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_getcontact_finish', $current_language),
			'askEmail' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_askemail', $current_language),
			'spamLimitMsg' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_submissionspam_limit', $current_language),
			'errorMsg' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_error', $current_language),
			'cerrorMsg' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_criticalerror', $current_language),
			'phoneError' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_invalid_phone', $current_language),
			'emailError' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_invalid_email', $current_language),
			'cPhoneLabel' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_cphoneLabel', $current_language),
			'cEmailLabel' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_cemailLabel', $current_language),
			'menuLivechat' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_menulivechat', $current_language),
			'menuCall' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_menucall', $current_language),
			'menuEmail' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_menuemail', $current_language),
			'menuReset' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_menureset', $current_language),
			'menuHistorySend' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_menuhistorysend', $current_language),
			'menuLeave' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_menuleave', $current_language),
			'historySent' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_historysent', $current_language),
			'endChatMsg' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_endchatmsg', $current_language),
			'inputtxt' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_inputtext', $current_language),
			'inputwait' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_inputwait', $current_language),
			'inputchoose' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_inputchoose', $current_language),
			'end_msg' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_endchat', $current_language),
			'end_msgidleguest' => Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_idle_guests_message', $current_language),
			'noAnswerTrigger' => Techno_Chatbot_Admin_Fields_Behaviors::get_value('techno_chatbot_no_answer_trigger'),
			'idleTimer' => Techno_Chatbot_Admin_Fields_Behaviors::get_value('techno_chatbot_idle_support'),
			'timeToCall' => Techno_Chatbot_Admin_Fields_Behaviors::get_value('techno_chatbot_timetocall'),
			'transferKeywords' => explode(',', get_option( 'techno_chatbot_transfer_trigger_keyword' )),
			'greetingsIntent' => $parse_keywords( Techno_Chatbot_Admin_Fields_General::get_value( 'techno_chatbot_greetings_intent' ) ),
			'greetingsIntentAnswer' => Techno_Chatbot_Admin_Fields_Texts::get_value( 'techno_chatbot_greetings_intent_answer', $current_language ),
			'genericHelpIntent' => $parse_keywords( Techno_Chatbot_Admin_Fields_General::get_value( 'techno_chatbot_generichelp_intent' ) ),
			'genericHelpIntentAnswer' => Techno_Chatbot_Admin_Fields_Texts::get_value( 'techno_chatbot_generichelp_intent_answer', $current_language ),
			'genericHelpIntent' =>  explode(',', Techno_Chatbot_Admin_Fields_General::get_value( 'techno_chatbot_generichelp_intent' )),
			'genericHelpIntentAnswer' => Techno_Chatbot_Admin_Fields_Texts::get_value( 'techno_chatbot_generichelp_intent_answer', $current_language ),
			'faq' => $this->get_faq_data()
		);

		if( $aitraining_enabled == true ){
			$script_array['aiEnabled'] = Techno_Chatbot_Admin_Fields_General::get_value('techno_chatbot_aireplies');
		}

		if( $livechat_enabled == true ){
			wp_enqueue_script( $this->plugin_name.'-socket-io', plugin_dir_url( __FILE__ ) . 'js/socket.io.min.js', array(), $this->version, true
			);

			$ws = techno_chatbot_websocket();
			$site = get_site_url();
			$script_array['ws_url'] = $ws->get_url();
			$script_array['site_id'] = $site;
			$script_array['token'] = $ws->get_token($site);
			$script_array['liveChatEnabled'] = $livechat_enabled;
			$script_array['supportOnline'] = techno_wss_check() ? (int) get_user_meta( get_current_user_id(), 'techno_chat_online', true ) : false;
			$script_array['transferLiveChatKeywords'] = explode(',', get_option( 'techno_chatbot_live_chat_trigger' ));
		}
		
		wp_localize_script(
			$this->plugin_name, 'technoChatbot',
			$script_array
		);

	}

	/**
	 * Helper to determine the active frontend language.
	 *
	 * @since    1.1.6
	 * @return   string Active language code (defaults to 'en').
	 */
	private function get_current_language( $type = 'code' ) {
        $languages = get_option( 'techno_chatbot_active_languages', array() );
        if ( ! is_array( $languages ) ) {
            $languages = array();
        }
        
        if ( ! isset( $languages['en'] ) ) {
            $languages = array( 'en' => 'English' ) + $languages;
        }

        $cookie_lang = isset( $_COOKIE['techno_chatbot_lang'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['techno_chatbot_lang'] ) ) : '';
        $lang_code   = ( ! empty( $cookie_lang ) && array_key_exists( $cookie_lang, $languages ) ) ? $cookie_lang : 'en';
        $lang_name   = isset( $languages[ $lang_code ] ) ? $languages[ $lang_code ] : 'English';

        if ( 'full' === $type ) {
            return array(
                'code' => $lang_code,
                'name' => $lang_name,
            );
        }

        if ( 'name' === $type ) {
            return $lang_name;
        }

        return $lang_code;
    }

	/**
	 * Get Client IP
	 *
	 * @since    1.1.0
	 */
	private function get_client_ip() {
		if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) return trim($_SERVER['HTTP_CF_CONNECTING_IP']);

		if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
			$ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
			$first_ip = trim($ips[0]);
			if (!empty($first_ip)) {
				return $first_ip;
			}
		}

		return $_SERVER['REMOTE_ADDR'] ?? '';
	}

	/**
	 * Detect Browser, OS, and Device Type without external libraries.
	 *
	 * @since    1.1.0
	 */
	private function parse_user_agent( $ua_string = '' ) {
		$browser = 'Unknown';
		$os      = 'Unknown';
		$device  = 'Desktop';

		if ( empty( $ua_string ) ) {
			return compact('browser', 'os', 'device');
		}

		// Browser
		if ( preg_match( '/Edg/i', $ua_string ) )           { $browser = 'Microsoft Edge'; }
		elseif ( preg_match( '/OPR|Opera/i', $ua_string ) )  { $browser = 'Opera'; }
		elseif ( preg_match( '/Vivaldi/i', $ua_string ) )    { $browser = 'Vivaldi'; }
		elseif ( preg_match( '/Brave/i', $ua_string ) )      { $browser = 'Brave'; }
		elseif ( preg_match( '/Chrome/i', $ua_string ) )     { $browser = 'Google Chrome'; }
		elseif ( preg_match( '/Safari/i', $ua_string ) )     { $browser = 'Safari'; }
		elseif ( preg_match( '/Firefox/i', $ua_string ) )    { $browser = 'Mozilla Firefox'; }
		elseif ( preg_match( '/MSIE|Trident/i', $ua_string ) ) { $browser = 'Internet Explorer'; }

		// OS
		if ( preg_match( '/iphone/i', $ua_string ) )         { $os = 'iOS (iPhone)'; }
		elseif ( preg_match( '/ipad/i', $ua_string ) )       { $os = 'iOS (iPad)'; }
		elseif ( preg_match( '/android/i', $ua_string ) )    { $os = 'Android'; }
		elseif ( preg_match( '/win/i', $ua_string ) )        { $os = 'Windows'; }
		elseif ( preg_match( '/mac/i', $ua_string ) )        { $os = 'macOS'; }
		elseif ( preg_match( '/linux/i', $ua_string ) )      { $os = 'Linux'; }
		elseif ( preg_match( '/cros/i', $ua_string ) )       { $os = 'ChromeOS'; }

		// Device Type
		if ( preg_match( '/(tablet|ipad|playbook|silk)|(android(?!.*mobi))/i', $ua_string ) ) {
			$device = 'Tablet';
		} elseif ( preg_match( '/Mobile|iP(hone|od)|Android|BlackBerry|IEMobile|Kindle|NetFront|Silk-Accelerated|(hpw|web)OS|Fennec|Minimo|Opera M(obi|ini)|Blazer|Dolfin|Dolphin|Skyfire|Zune/i', $ua_string ) ) {
			$device = 'Mobile';
		}

		return compact('browser', 'os', 'device');
	}

	/**
	 * Check if chatbot is allowed on current page/post.
	 *
	 * @since    1.2.5
	 * @return   bool
	 */
	private function is_chatbot_allowed_on_page() {
		$spages = get_option( 'techno_chatbot_spages', '' );

		if ( empty( trim( $spages ) ) ) {
			return true;
		}

		$allowed_pages = array_filter( array_map( 'absint', array_map( 'trim', explode( ',', $spages ) ) ) );
		$current_page_id = get_queried_object_id();

		return in_array( $current_page_id, $allowed_pages, true );
	}

	/**
	 * Render the floating chatbot icon on the frontend.
	 *
	 * Hooked into wp_footer
	 *
	 * @since    1.0.0
	 */
	public function render_chatbot_icon() {
		$enabled = get_option( 'techno_chatbot_enabled', 1 );
		$basic_chat = techno_chatbot_feature('basic_chat');
		if ( ! $enabled || $basic_chat['allowed'] != true || ! $this->is_chatbot_allowed_on_page() ) return;

		$current_language = $this->get_current_language();
		$headertxt = Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_header', $current_language);
		$icontxt = Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_icontext', $current_language);
		$chaticontxt = Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_chaticontext', $current_language);
		$chaticontype = Techno_Chatbot_Admin_Fields_Styles::get_value('techno_chatbot_icontype');
		$inputtxt = Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_inputtext', $current_language);
		$sendbtn = Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_sendbtn', $current_language);
		$menudisclaimertxt = Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_menudisclaimer', $current_language);
		$menutranscripttxt = Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_menuhistorysend', $current_language);
		$menuresettxt = Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_menureset', $current_language);
		$disclaimerEnabled = Techno_Chatbot_Admin_Fields_General::get_value('techno_chatbot_disclaimer');
		$disclaimer = Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_disclaimermsg', $current_language);
		$disclaimerFullMsg = Techno_Chatbot_Admin_Fields_Texts::get_value('techno_chatbot_disclaimerfullmsg', $current_language);
		$multilang = Techno_Chatbot_Admin_Fields_General::get_value('techno_chatbot_multilang', $current_language);
		$openonload = Techno_Chatbot_Admin_Fields_Behaviors::get_value('techno_chatbot_openonload');
		$chaticonval = get_option( 'techno_chatbot_icon' );
		$chaticon = !empty($chaticonval)? "<img src='$chaticonval' alt='".__( 'Techno chatbot Icon', 'techno-chatbot' )."'/>" : '💬';
		$livechat_plan = techno_chatbot_feature('live_chat');
    	$livechat_enabled = $livechat_plan['allowed'] === true;

		$languages = get_option( 'techno_chatbot_active_languages', array() );
		$license_data = (array) get_option( 'techno_chatbot_license_data', array() );
		$language_limit = (int) ( $license_data['language_count'] ?? 0 );

		if ( $language_limit > 0 ) {
			if ( ! is_array( $languages ) ) {
				$languages = array();
			}
			unset( $languages['en'] );
			if ( count( $languages ) > $language_limit ) {
				$languages = array_slice( $languages, 0, $language_limit, true );
			}
			$languages = array( 'en' => 'English' ) + $languages;
		} else {
			$languages = array( 'en' => 'English' );
		}

		include plugin_dir_path( __FILE__ ) . 'partials/techno-chatbot-public-chatbot.php';
	}

	/**
	 * Generate dynamic CSS variables from admin settings
	 *
	 * @since 1.0.0
	 */
	private function generate_dynamic_css() {

		$loader_bg = Techno_Chatbot_Admin_Fields_Styles::get_value('techno_loader_bg_color');
		$loader_icon = Techno_Chatbot_Admin_Fields_Styles::get_value('techno_loader_icon_color');
		$chaticon_bg = Techno_Chatbot_Admin_Fields_Styles::get_value('techno_chaticon_bg_color');
		$chaticon_text = Techno_Chatbot_Admin_Fields_Styles::get_value('techno_chaticon_text_color');
		$floatingtxt_bg = Techno_Chatbot_Admin_Fields_Styles::get_value('techno_floatingtxt_bg_color');
		$floatingtxt_text = Techno_Chatbot_Admin_Fields_Styles::get_value('techno_floatingtxt_text_color');
		$header_bg = Techno_Chatbot_Admin_Fields_Styles::get_value('techno_header_bg_color');
		$header_text = Techno_Chatbot_Admin_Fields_Styles::get_value('techno_header_text_color');
		$chatbox_bg = Techno_Chatbot_Admin_Fields_Styles::get_value('techno_chatbox_bg_color');
		$admin_bg = Techno_Chatbot_Admin_Fields_Styles::get_value('techno_admin_bubble_bg_color');
		$admin_text = Techno_Chatbot_Admin_Fields_Styles::get_value('techno_admin_bubble_text_color');
		$visitor_bg = Techno_Chatbot_Admin_Fields_Styles::get_value('techno_visitor_bubble_bg_color');
		$visitor_text = Techno_Chatbot_Admin_Fields_Styles::get_value('techno_visitor_bubble_text_color');
		$input_bg = Techno_Chatbot_Admin_Fields_Styles::get_value('techno_input_bg');
		$input_txt = Techno_Chatbot_Admin_Fields_Styles::get_value('techno_input_txt');
		$chatoptionbtn_bg = Techno_Chatbot_Admin_Fields_Styles::get_value('techno_optionbtn_bg');
		$chatoptionbtn_txt = Techno_Chatbot_Admin_Fields_Styles::get_value('techno_optionbtn_txt');
		$sendbtn_bg = Techno_Chatbot_Admin_Fields_Styles::get_value('techno_sendbtn_bg');
		$sendbtn_txt = Techno_Chatbot_Admin_Fields_Styles::get_value('techno_sendbtn_txt');
		$dsclaimer_overlay = Techno_Chatbot_Admin_Fields_Styles::get_value('techno_disclaimeroverlay');
		$dsclaimer_bg = Techno_Chatbot_Admin_Fields_Styles::get_value('techno_disclaimerbg');
		$dsclaimer_txt = Techno_Chatbot_Admin_Fields_Styles::get_value('techno_disclaimertxt');

		$height = absint( Techno_Chatbot_Admin_Fields_Styles::get_value( 'techno_chatbot_height' ) );
		$width = absint( Techno_Chatbot_Admin_Fields_Styles::get_value( 'techno_chatbot_width' ) );
		$offset_x = floatval( Techno_Chatbot_Admin_Fields_Styles::get_value( 'techno_chatbot_offset_x' ) );
		$offset_y = floatval( Techno_Chatbot_Admin_Fields_Styles::get_value( 'techno_chatbot_offset_y' ) );
		$icon_distance = floatval( Techno_Chatbot_Admin_Fields_Styles::get_value( 'techno_chatbot_distance' ) );
		$icon_height = absint( Techno_Chatbot_Admin_Fields_Styles::get_value( 'techno_chatbot_icon_height' ) );
		$icon_width = absint( Techno_Chatbot_Admin_Fields_Styles::get_value( 'techno_chatbot_icon_width' ) );
		$icon_offset_y = $offset_y + $icon_distance;
		$icon_offset_x = $offset_x + $icon_distance;
		$floating_offset_y = $offset_y + 5 + $icon_height;
		$floating_offset_x = $offset_x + 5 + $icon_width;
		$position = Techno_Chatbot_Admin_Fields_Styles::get_value( 'techno_chatbot_position' );
		$zindex = Techno_Chatbot_Admin_Fields_Styles::get_value( 'techno_chatbot_zindex' );
		$iconsize = Techno_Chatbot_Admin_Fields_Styles::get_value( 'techno_chatbot_iconsize' );
		$icontextsize = Techno_Chatbot_Admin_Fields_Styles::get_value( 'techno_chatbot_icontextsize' );

		$headingsize = Techno_Chatbot_Admin_Fields_Styles::get_value( 'techno_chatbot_heading_size' );
		$chatmenusize = Techno_Chatbot_Admin_Fields_Styles::get_value( 'techno_chatbot_heading_menu_size' );
		$chatmsgsize = Techno_Chatbot_Admin_Fields_Styles::get_value( 'techno_chatbot_chatmsg_size' );
		$inputtxtsize = Techno_Chatbot_Admin_Fields_Styles::get_value( 'techno_chatbot_inputtxt_size' );
		$sendbtnsize = Techno_Chatbot_Admin_Fields_Styles::get_value( 'techno_chatbot_sendbtn_size' );
		$floatingtxtsize = Techno_Chatbot_Admin_Fields_Styles::get_value( 'techno_chatbot_floatingtxt_size' );

		$position_css = "#techno-chatbot-floating-icon{ bottom: {$offset_y}px; right: {$offset_x}px; } #techno-chatbot-window{ bottom: {$icon_offset_y}px; right: {$offset_x}px; max-height: calc(100% - {$offset_y}px); max-width: calc(100% - {$offset_x}px ); } #techno-chatbot-floating-text{ bottom: {$offset_y}px; right: {$floating_offset_x}px; border-radius: 10px 0 10px 10px; }";
		if( $position == 'upper left' ){
			$position_css = "#techno-chatbot-floating-icon{ top: {$offset_y}px; left: {$offset_x}px; } #techno-chatbot-window{ top: {$icon_offset_y}px; left: {$offset_x}px; max-height: calc(100% - {$offset_y}px); max-width: calc(100% - {$offset_x}px ); } #techno-chatbot-floating-text{ top: {$offset_y}px; left: {$floating_offset_x}px; border-radius: 10px 10px 10px 0; }";
		}elseif ( $position == 'top center' ){
			$position_css = "#techno-chatbot-floating-icon{ top: {$offset_y}px; left: 50%; transform: translateX(-50%); } #techno-chatbot-window{ top: {$icon_offset_y}px; left: 50%; transform: translateX(-50%); max-height: calc(100% - {$offset_y}px); max-width: calc(100% - {$offset_x}px ); } #techno-chatbot-floating-text{ top: {$floating_offset_y}px; left: 50%; transform: translateX(-50%); border-radius: 10px; }";
		}elseif ( $position == 'upper right' ){
			$position_css = "#techno-chatbot-floating-icon{ top: {$offset_y}px; right: {$offset_x}px; } #techno-chatbot-window{ top: {$icon_offset_y}px; right: {$offset_x}px; max-height: calc(100% - {$offset_y}px); max-width: calc(100% - {$offset_x}px ); } #techno-chatbot-floating-text{ top: {$offset_y}px; right: {$floating_offset_x}px; border-radius: 10px 10px 0 10px; }";
		}elseif ( $position == 'left' ){
			$position_css = "#techno-chatbot-floating-icon{ top: 50%; transform: translateY(-50%); left: {$offset_x}px; } #techno-chatbot-window{ top: 50%; transform: translateY(-50%); left: {$icon_offset_x}px; max-height: calc(100% - {$offset_y}px); max-width: calc(100% - {$offset_x}px ); } #techno-chatbot-floating-text{ top: 50%; transform: translateY(-50%); left: {$floating_offset_x}px; border-radius: 10px 10px 10px 0; }";
		}elseif ( $position == 'right' ){
			$position_css = "#techno-chatbot-floating-icon{ top: 50%; transform: translateY(-50%); right: {$offset_x}px; } #techno-chatbot-window{ top: 50%; transform: translateY(-50%); right: {$icon_offset_x}px; max-height: calc(100% - {$offset_y}px); max-width: calc(100% - {$offset_x}px ); } #techno-chatbot-floating-text{ top: 50%; transform: translateY(-50%); right: {$floating_offset_x}px; border-radius: 10px 10px 0 10px; }";
		}elseif ( $position == 'bottom left' ){
			$position_css = "#techno-chatbot-floating-icon{ bottom: {$offset_y}px; left: {$offset_x}px; } #techno-chatbot-window{ bottom: {$icon_offset_y}px; left: {$offset_x}px; max-height: calc(100% - {$offset_y}px); max-width: calc(100% - {$offset_x}px ); } #techno-chatbot-floating-text{ bottom: {$offset_y}px; left: {$floating_offset_x}px; border-radius: 10px 10px 10px 0; }";
		}elseif ( $position == 'bottom center' ){
			$position_css = "#techno-chatbot-floating-icon{ bottom: {$offset_y}px; left: 50%; transform: translateX(-50%); } #techno-chatbot-window{ bottom: {$icon_offset_y}px; left: 50%; transform: translateX(-50%); max-height: calc(100% - {$offset_y}px); max-width: calc(100% - {$offset_x}px ); } #techno-chatbot-floating-text{ bottom: {$floating_offset_y}px; left: 50%; transform: translateX(-50%); border-radius: 10px; ";
		}

		$css = "
		:root{
			--techno-loader-bg: {$loader_bg};
			--techno-loader-icon: {$loader_icon};
			--techno-chaticon-bg: {$chaticon_bg};
			--techno-chaticon-text: {$chaticon_text};
			--techno-floatingtxt-bg: {$floatingtxt_bg};
			--techno-floatingtxt-text: {$floatingtxt_text};
			--techno-header-bg: {$header_bg};
			--techno-header-text: {$header_text};
			--techno-chatbox-bg: {$chatbox_bg};
			--techno-admin-bubble-bg: {$admin_bg};
			--techno-admin-bubble-text: {$admin_text};
			--techno-visitor-bubble-bg: {$visitor_bg};
			--techno-visitor-bubble-text: {$visitor_text};
			--techno-input-bg: {$input_bg};
			--techno-input-txt: {$input_txt};
			--techno-chatoptionbtn-bg: {$chatoptionbtn_bg};
			--techno-chatoptionbtn-txt: {$chatoptionbtn_txt};
			--techno-sendbtn-bg: {$sendbtn_bg};
			--techno-sendbtn-txt: {$sendbtn_txt};
			--techno-dsclaimer_overlay: {$dsclaimer_overlay};
			--techno-dsclaimer_bg: {$dsclaimer_bg};
			--techno-dsclaimer_txt: {$dsclaimer_txt};

			--techno-chatbot-height: {$height}px;
			--techno-chatbot-width: {$width}px;
			--techno-chatbot-offset-x: {$offset_x}px;
			--techno-chatbot-offset-y: {$offset_y}px;
			--techno-chatbot-z-index: {$zindex};
			--techno-chatbot-iconsize: {$iconsize};
			--techno-chatbot-icontextsize: {$icontextsize}px;
			--techno-chatbot-iconheight: {$icon_height}px;
			--techno-chatbot-iconwidth: {$icon_width}px;
			
			--techno-chatbot-headingsize: {$headingsize}px;
			--techno-chatbot-chatmenusize: {$chatmenusize}px;
			--techno-chatbot-chatmsgsize: {$chatmsgsize}px;
			--techno-chatbot-inputtxtsize: {$inputtxtsize}px;
			--techno-chatbot-sendbtnsize: {$sendbtnsize}px;
			--techno-chatbot-floatingtxtsize: {$floatingtxtsize}px;
		}
		$position_css
		";

		return $css;
	}

	/**
	 * Get FAQ
	 *
	 * @since 1.0.0
	 */
	private function get_faq_data() {
        $current_lang = $this->get_current_language( 'code' );

        $args = array(
            'post_type'      => 'techno_chatbot_faq',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'meta_key'       => '_faq_priority',
            'orderby'        => 'meta_value_num',
            'order'          => 'DESC',
        );
        
        $query = new WP_Query( $args );
        $faqs  = array();

        if ( $query->have_posts() ) {
            global $wpdb;
            $table_name = $wpdb->prefix . 'techno_cb_translations';

            while ( $query->have_posts() ) {
                $query->the_post();
                $post_id = get_the_ID();

                // 1. Fetch Primary / Fallback Values
                $primary_questions = get_post_meta( $post_id, '_possible_questions', true );
                $primary_answer    = get_post_meta( $post_id, '_faq_answer', true );
                $priority          = get_post_meta( $post_id, '_faq_priority', true );

                $questions_list = array_map( 'trim', explode( ',', strtolower( $primary_questions ) ) );
                $answer_output  = wp_kses_post( $primary_answer );

                // 2. Fetch Translation Override (if not primary language 'en')
                if ( 'en' !== $current_lang ) {
                    $q_key = "faq_{$post_id}_questions";
                    $a_key = "faq_{$post_id}_answer";

                    $translations = $wpdb->get_results(
                        $wpdb->prepare(
                            "SELECT option_key, option_value FROM {$table_name} WHERE lang_code = %s AND option_key IN (%s, %s)",
                            $current_lang,
                            $q_key,
                            $a_key
                        ),
                        OBJECT_K
                    );

                    // Override Questions if translation exists
                    if ( isset( $translations[ $q_key ] ) && ! empty( $translations[ $q_key ]->option_value ) ) {
						$questions_list = array_map( 'trim', explode( ',', strtolower( $translations[ $q_key ]->option_value ) ) );
                    }

                    // Override Answer if translation exists
                    if ( isset( $translations[ $a_key ] ) && ! empty( $translations[ $a_key ]->option_value ) ) {
                        $answer_output = wp_kses_post( $translations[ $a_key ]->option_value );
                    }
                }

				

                $faqs[] = array(
                    'questions' => $questions_list,
                    'answer'    => $answer_output,
                    'priority'  => intval( $priority ),
                );
            }
            wp_reset_postdata();
        }

        return $faqs;
    }

	/**
	 * Scheduled Validate License
	 *
	 * @since    1.0.0
	 */
	public function validate_license() {
		techno_chatbot_license()->validate_license( techno_chatbot_license()->get_license() );
	}

	/**
	 * Check Support if Online
	 *
	 * @since    1.0.0
	 */
	public function check_support_online() {
		$plan = techno_chatbot_feature('live_chat');
		if ( $plan['allowed'] !== true ) {
			wp_send_json_success(['online' => false]);
			return;
		}
		$toggle = (int) get_user_meta( get_current_user_id(), 'techno_chat_online', true );
		wp_send_json_success(['online' => $toggle]);
	}

	/**
	 * Create new conversation
	 *
	 * @since    1.1.0
	 */
	public function create_conversation() {
		check_ajax_referer( 'techno_chatbot_nonce', 'nonce' );

		/* ---- rate limit: max 60 saves per minute per IP ---- */
        $ip = $this->get_client_ip();
        $rate_key = 'techno_create_convo_' . md5( $ip );
        $rate_count = (int) get_transient( $rate_key );
        if ( $rate_count >= 60 ) {
            wp_send_json_error( [ 'message' => 'Rate limit exceeded' ], 429 );
        }
        set_transient( $rate_key, $rate_count + 1, 60 );
 
        /* ---- validate inputs ---- */
        $session_id = isset($_POST['session_id'])? sanitize_text_field($_POST['session_id']) : '';
		$message = isset($_POST['message'])? trim( sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) ) : null;

		/* Check Session ID */
        if ( ! $session_id ) {
            wp_send_json_error( [ 'message' => 'Missing Session' ], 400 );
        }
        /* session_id must be alphanumeric + dash/underscore only */
        if ( ! preg_match( '/^[a-zA-Z0-9\-_]+$/', $session_id ) ) {
            wp_send_json_error( [ 'message' => 'Invalid session_id format' ], 400 );
        }
	
		$user_id = get_current_user_id();
		$user_id = $user_id ?: null;

		$raw_user_agent = isset( $_SERVER['HTTP_USER_AGENT'] ) ? substr( sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ), 0, 255 ) : '';
		$device_info = $this->parse_user_agent( $raw_user_agent );
		$metas_data = [
			'ip'         => $this->get_client_ip(),
			'user_agent' => $raw_user_agent,
			'browser'    => $device_info['browser'],
			'os'         => $device_info['os'],
			'device'     => $device_info['device'],
		];

        global $wpdb;
        $result = $wpdb->insert( $wpdb->prefix . 'techno_cb_conversations', [
			'session_id' => $session_id,
			'user_id' => $user_id,
			'metas' => wp_json_encode( $metas_data ),
		], [
			'%s', // session_id
			'%d', // user_id
			'%s', // metas
		] );
        if ( $result === false ) {
            wp_send_json_error( [ 'message' => 'Failed to create conversation. Please contact administrator.' ], 500 );
        }
		$conversation_id = $wpdb->insert_id;

		/* If has message */
		if( $message ){
			$welcome_msg = $wpdb->insert( $wpdb->prefix . 'techno_cb_messages', [
				'conversation_id' => $conversation_id,
				'sender' => 'bot',
				'message' => $message,
			], [
				'%d', // conversation_id
				'%s', // sender
				'%s', // message
			] );
			if ( $welcome_msg === false ) {
				error_log( 'Failed to add Welcome Message: ' . $wpdb->last_error );
			}
		}

        wp_send_json_success( [ 'id' => $conversation_id ] );
	}

	/**
	 * Send tracker email
	 *
	 * @since    1.2.6
	 */
	public function send_tracker_email() {
		check_ajax_referer( 'techno_chatbot_nonce', 'nonce' );

		$inquiry_tracker = get_option( 'techno_chatbot_inquirytracker', '0' );
		if ( empty( $inquiry_tracker ) || '0' === (string) $inquiry_tracker ) {
			wp_send_json_success();
		}

		$recipients = techno_chatbot_get_admin_emails();
		if ( ! empty( $recipients ) ) {
			$subject = 'TD Chatbot: Assisting Visitor';
			$body = '<p>Hi!,</p>' .
				'<p><strong>Techno Chatbot is actively assisting a visitor on your website.</strong></p>' .
				'<p>Should the visitor need assistance beyond what Techno Chatbot can provide, you may be invited to take over the conversation and assist the visitor directly, as long as you are logged in to your Chatbot Dashboard. However, if you\'re unavailable to assist at the moment, Techno Chatbot will collect the visitor\'s contact information and preferred callback time so you can get back to them by phone or email.</p>';
			$headers = [ 'Content-Type: text/html; charset=UTF-8' ];

			wp_mail( $recipients, $subject, $body, $headers );
		}

		wp_send_json_success();
	}

	/**
	 * Update conversation
	 *
	 * @since    1.1.0
	 */
	public function update_conversation() {
		check_ajax_referer( 'techno_chatbot_nonce', 'nonce' );

		/* ---- Rate Limit: Max 60 saves per minute per IP ---- */
		$ip         = $this->get_client_ip();
		$rate_key   = 'techno_update_convo_' . md5( $ip );
		$rate_count = (int) get_transient( $rate_key );
		if ( $rate_count >= 60 ) {
			wp_send_json_error( [ 'message' => 'Rate limit exceeded' ], 429 );
		}
		set_transient( $rate_key, $rate_count + 1, 60 );

		/* ---- Check Conversation & Session ID ---- */
		$conversation_id = isset( $_POST['conversation_id'] ) ? absint( $_POST['conversation_id'] ) : 0;
		$session_id = isset( $_POST['session_id'] ) ? sanitize_text_field( wp_unslash( $_POST['session_id'] ) ) : '';
		$socket_id = isset( $_POST['socket_id'] ) ? sanitize_text_field( wp_unslash( $_POST['socket_id'] ) ) : '';
		$name = isset( $_POST['name'] ) ? sanitize_text_field( $_POST['name'] ) : null;
		if ( ! $conversation_id || empty( $session_id ) || empty( $socket_id ) ) {
			wp_send_json_error( [ 'message' => 'Missing Parameters' ], 400 );
		}
		if ( ! preg_match( '/^[a-zA-Z0-9\-_]+$/', $session_id ) || ! preg_match( '/^[a-zA-Z0-9\-_]+$/', $socket_id ) ) {
			wp_send_json_error( [ 'message' => 'Invalid session formats' ], 400 );
		}

		global $wpdb;
		$table = $wpdb->prefix . 'techno_cb_conversations';
		$updated = $wpdb->query(
			$wpdb->prepare(
				"UPDATE {$table} SET socket_id = %s, name = %s WHERE id = %d AND session_id = %s AND ended_at IS NULL",
				$socket_id,
				$name,
				$conversation_id,
				$session_id
			)
		);

		if ( false === $updated ) wp_send_json_error( [ 'message' => 'Database error while updating conversation' ], 500 );
		if ( 0 === $updated ) wp_send_json_error( [ 'message' => 'Conversation not found or already updated' ], 404 );

		wp_send_json_success( [ 'message' => 'Conversation updated successfully' ] );
	}
	
	/**
	 * End conversation
	 *
	 * @since    1.1.0
	 */
	public function end_conversation() {
		check_ajax_referer( 'techno_chatbot_nonce', 'nonce' );

		/* ---- rate limit: max 60 saves per minute per IP ---- */
        $ip = $this->get_client_ip();
        $rate_key = 'techno_end_convo_' . md5( $ip );
        $rate_count = (int) get_transient( $rate_key );
        if ( $rate_count >= 60 ) {
            wp_send_json_error( [ 'message' => 'Rate limit exceeded' ], 429 );
        }
        set_transient( $rate_key, $rate_count + 1, 60 );

		/* Check Conversation & Session ID */
		$conversation_id = isset($_POST['conversation_id'])? sanitize_text_field($_POST['conversation_id']) : null;
		$session_id = isset( $_POST['session_id'] )? sanitize_text_field( wp_unslash( $_POST['session_id'] ) ) : '';
		$state = isset( $_POST['state'] )? sanitize_text_field( $_POST['state'] ) : '';
		
        if ( ! $conversation_id || ! $session_id ) {
			wp_send_json_error( [ 'message' => 'Missing session or conversation parameters' ], 400 );
		}
        /* session_id must be alphanumeric + dash/underscore only */
        if ( ! preg_match( '/^[a-zA-Z0-9\-_]+$/', $session_id ) ) {
            wp_send_json_error( [ 'message' => 'Invalid session_id format' ], 400 );
        }

		global $wpdb;
		$table = $wpdb->prefix . 'techno_cb_conversations';

		// Query for customer name prior to updating the row
		$customer_name = $wpdb->get_var(
			$wpdb->prepare( "SELECT name FROM {$table} WHERE id = %d AND session_id = %s", $conversation_id, $session_id )
		);
		
		$updated = $wpdb->query(
			$wpdb->prepare( "UPDATE {$table} SET ended_at = %s WHERE id = %d AND session_id = %s", current_time( 'mysql' ), $conversation_id, $session_id )
		);

		if ( false === $updated ) wp_send_json_error( [ 'message' => 'Database error while ending conversation' ], 500 );
		if ( 0 === $updated ) wp_send_json_error( [ 'message' => 'Conversation not found or already ended' ], 404 );

		$admin_emails = techno_chatbot_get_admin_emails();

		// --- Retrieve messages to send transcript ---
		$chat_data = $this->get_chat_messages( $session_id );
		if ( ! empty( $chat_data['success'] ) && ! empty( $chat_data['messages'] ) ) {
			$messages = $chat_data['messages'];
			$message_types = array_column( $messages, 'message_type' );

			// 1. Send lead notification to Admin if contact info exists
			$required_types = [ 'email_input_answer', 'phone_input_answer' ];
			$has_contact_info = ! empty( array_intersect( $required_types, $message_types ) );

			if ( $has_contact_info && !empty( $admin_emails ) ) {				
				$subject = __( 'TD Chatbot - Chat Transcript', 'techno-chatbot' );
				$this->send_email_transcript( $admin_emails, $messages, $subject );
			}

			// 2. Send transcript to user if they provided an end-of-chat email
			foreach ( $messages as $msg ) {
				if ( isset( $msg['message_type'] ) && 'email_end_input_answer' === $msg['message_type'] ) {
					// Adjust 'message' key to match wherever the email string is stored in your array
					$user_email = sanitize_email( $msg['message'] ?? $msg['content'] ?? '' );

					if ( is_email( $user_email ) ) {
						// Omitting the 3rd parameter lets send_email_transcript use its default subject
						$this->send_email_transcript( [ $user_email ], $messages );
					}
					break; // Stop after finding the first matching message
				}
			}
		}

		// ---- Send Follow up message ----
		if ( 'followup_request' === $state && !empty( $admin_emails ) ) {
			$client_name = ! empty( $customer_name ) ? sanitize_text_field( $customer_name ) : 'Not provided';
			$client_email = 'Not provided';
			$client_phone = 'Not provided';
			$preferred_time   = 'Not specified';

			if ( ! empty( $chat_data['messages'] ) ) {
				foreach ( $chat_data['messages'] as $msg ) {
					$type    = $msg['message_type'] ?? '';
					$content = sanitize_text_field( $msg['message'] ?? $msg['content'] ?? '' );

					// Check for Email
					if ( 'Not provided' === $client_email && in_array( $type, [ 'email_input_answer', 'email_end_input_answer' ], true ) ) {
						$sanitized_email = sanitize_email( $content );
						if ( is_email( $sanitized_email ) ) {
							$client_email = $sanitized_email;
						}
					}

					// Check for Phone
					if ( 'Not provided' === $client_phone && 'phone_input_answer' === $type ) {
						if ( ! empty( $content ) ) {
							$client_phone = $content;
						}
					}

					// Check for Best Time to Call
					if ( 'Not specified' === $preferred_time && 'time_input_answer' === $type ) {
						if ( ! empty( $content ) ) {
							$preferred_time = $content;
						}
					}
				}
			}

			// Prepare email details
			$history_url = admin_url( 'admin.php?page=techno-chatbot-livechat&tab=history' );
			$subject = __( 'TD Chatbot - Follow-up Request', 'techno-chatbot' );
			$body  = '<p>' . __( 'Hello,', 'techno-chatbot' ) . '</p>';
			$body .= '<p>' . __( 'A customer has requested a follow-up at the end of their chat session.', 'techno-chatbot' ) . '</p>';
			$body .= '<ul>';
			$body .= '<li><strong>' . __( 'Conversation ID:', 'techno-chatbot' ) . '</strong> ' . esc_html( $conversation_id ) . '</li>';
			$body .= '<li><strong>' . __( 'Customer Name:', 'techno-chatbot' ) . '</strong> ' . esc_html( $client_name ) . '</li>';
			$body .= '<li><strong>' . __( 'Customer Email:', 'techno-chatbot' ) . '</strong> ' . esc_html( $client_email ) . '</li>';
			$body .= '<li><strong>' . __( 'Customer Phone:', 'techno-chatbot' ) . '</strong> ' . esc_html( $client_phone ) . '</li>';
			$body .= '<li><strong>' . __( 'Best Time to Call:', 'techno-chatbot' ) . '</strong> ' . esc_html( $preferred_time ) . '</li>';
			$body .= '</ul>';
			$body .= '<p>' . sprintf(
				__( 'Please <a href="%s">review the chat transcript in the dashboard</a> to assist them.', 'techno-chatbot' ),
				esc_url( $history_url )
			) . '</p>';

			// Set HTML headers
			$headers = [ 'Content-Type: text/html; charset=UTF-8' ];

			wp_mail( $admin_emails, $subject, $body, $headers );
		}

		wp_send_json_success( [ 'message' => 'Conversation ended successfully' ] );
	}

	/**
	 * Get conversation
	 *
	 * @since    1.1.0
	 */
	public function get_conversation() {
		check_ajax_referer( 'techno_chatbot_nonce', 'nonce' );

		/* ---- rate limit: max 60 saves per minute per IP ---- */
        $ip = $this->get_client_ip();
        $rate_key = 'techno_get_convo_' . md5( $ip );
        $rate_count = (int) get_transient( $rate_key );
        if ( $rate_count >= 60 ) {
            wp_send_json_error( [ 'message' => 'Rate limit exceeded' ], 429 );
        }
        set_transient( $rate_key, $rate_count + 1, 60 );

		/* Check Session ID */
		$session_id = isset( $_POST['session_id'] )? sanitize_text_field( wp_unslash( $_POST['session_id'] ) ) : '';
        if ( ! $session_id || $session_id == '' ) {
            wp_send_json_error( [ 'message' => 'Missing Session' ], 400 );
        }
        /* session_id must be alphanumeric + dash/underscore only */
        if ( ! preg_match( '/^[a-zA-Z0-9\-_]+$/', $session_id ) ) {
            wp_send_json_error( [ 'message' => 'Invalid session_id format' ], 400 );
        }

    	$data = $this->get_chat_messages( $session_id );
		if ( empty( $data['success'] ) || ( !is_null( $data['ended_at'] ) && $data['ended_at'] !== '0000-00-00 00:00:00' ) ) {
			wp_send_json_error( [ 'message' => 'Conversation not found or has ended. Please start a new session.' ], 400 );
		}

		wp_send_json_success( [
			'conversation' => $data['conversation_id'],
			'socket'       => $data['socket_id'],
			'visitor_name' => $data['visitor_name'],
			'messages'     => $data['messages']
		] );
	}

	/**
	 * Save chat message
	 *
	 * @since    1.1.0
	 */
	public function save_chat_message() {
        check_ajax_referer( 'techno_chatbot_nonce', 'nonce' );

        /* ---- rate limit: max 60 saves per minute per IP ---- */
        $ip = $this->get_client_ip();
        $rate_key = 'techno_chat_save_' . md5( $ip );
        $rate_count = (int) get_transient( $rate_key );
        if ( $rate_count >= 60 ) {
            wp_send_json_error( [ 'message' => 'Rate limit exceeded' ], 429 );
        }
        set_transient( $rate_key, $rate_count + 1, 60 );
 
        /* ---- validate inputs ---- */
		$session_id = isset( $_POST['session_id'] )? sanitize_text_field( wp_unslash( $_POST['session_id'] ) ) : null;
		$conversation_id = ! empty( $_POST['conversation_id'] ) ? absint( wp_unslash( $_POST['conversation_id'] ) ) : null;
		$sender = isset($_POST['sender'])? sanitize_text_field($_POST['sender']) : '';
		$type = isset($_POST['message_type'])? sanitize_text_field($_POST['message_type']) : 'text';
		$raw_message = isset( $_POST['message'] ) ? trim( wp_unslash( $_POST['message'] ) ) : '';
        if ( ! $conversation_id || ! $sender || ! $raw_message || ! $session_id ) {
            wp_send_json_error( [ 'message' => 'Missing required fields' ], 400 );
        }
        /* session_id must be alphanumeric + dash/underscore only */
        if ( ! preg_match( '/^[a-zA-Z0-9\-_]+$/', $session_id ) ) {
            wp_send_json_error( [ 'message' => 'Invalid session_id format' ], 400 );
        }
 
        /* sender must be one of the allowed enum values */
        if ( ! in_array( $sender, [ 'visitor', 'bot' ], true ) ) {
            wp_send_json_error( [ 'message' => 'Invalid sender' ], 400 );
        }

		/* type must be one of the allowed enum values */
        if ( !in_array( $type, [ 'text', 'phone_input', 'email_input', 'time_input', 'name_input', 'email_end_input', 'email_end_input_answer', 'phone_input_answer', 'email_input_answer', 'time_input_answer', 'name_input_answer', 'system' ], true ) ) {
            wp_send_json_error( [ 'message' => 'Invalid message type' ], 400 );
        }

		/* Check sender and allow html for bot messages */
		if ( $sender === 'bot' ) {
			$allowed_html = [
				'p'      => [],
				'strong' => [],
				'b'      => [],
				'em'     => [],
				'i'      => [],
				'ul'     => [],
				'ol'     => [],
				'li'     => [],
				'br'     => [],
				'a'      => [
					'href'   => [],
					'target' => [],
					'rel'    => [],
				],
			];
			$message = wp_kses( $raw_message, $allowed_html );
		} else {
			$message = sanitize_textarea_field( $raw_message );
		}
 
        /* message length guard */
		if (strlen($message) <= 1) {
			wp_send_json_error(['message' => 'Empty message'], 400);
		}
        if ( mb_strlen( $message ) > 2000 ) {
            wp_send_json_error( [ 'message' => 'Message too long' ], 400 );
        }

		$tokens = null;
		if ( ! empty( $_POST['token'] ) ) $tokens = json_decode( wp_unslash( $_POST['token'] ), true );
 
        global $wpdb;

        /* ---- Ownership & Active Status Check ---- */
        $conversations_table = $wpdb->prefix . 'techno_cb_conversations';
		$conversation = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT ended_at FROM {$conversations_table} WHERE id = %d AND session_id = %s",
				$conversation_id,
				$session_id
			)
		);
        if ( null === $conversation ) {
            wp_send_json_error( [ 'message' => 'Invalid conversation or session mismatch' ], 403 );
        }
        if ( isset($conversation->ended_at) && $conversation->ended_at !== '0000-00-00 00:00:00' ) {
            wp_send_json_error( [ 'message' => 'Conversation has already ended. Please start a new session.' ], 400 );
        }

        $result = $wpdb->insert( $wpdb->prefix . 'techno_cb_messages', [
			'conversation_id' => $conversation_id,
			'sender' => $sender,
			'message' => $message,
			'message_type' => $type,
			'prompt_tokens' => $tokens !== null ? (int) ( $tokens['prompt_tokens'] ?? 0 ) : null,
			'completion_tokens' => $tokens !== null ? (int) ( $tokens['completion_tokens'] ?? 0 ) : null,
		], [
			'%d', // conversation_id
			'%s', // sender
			'%s', // message
			'%s', // message_type
			'%d', // prompt_tokens
			'%d', // completion_tokens
		] );
 
        if ( $result === false ) {
            wp_send_json_error( [ 'message' => $wpdb->last_error ], 500 );
        }
        wp_send_json_success( [ 'id' => $wpdb->insert_id ] );
    }

	/**
	 * Get chat history
	 *
	 * @since 1.1.0
	 */
	private function get_chat_messages( $session_id ) {
		global $wpdb;

		$table_conversations = $wpdb->prefix . 'techno_cb_conversations';
		$table_messages = $wpdb->prefix . 'techno_cb_messages';

		// Query full conversation details in a single query
		$conversation = $wpdb->get_row( 
			$wpdb->prepare( 
				"SELECT id, socket_id, name, ended_at FROM {$table_conversations} WHERE session_id = %s LIMIT 1", 
				$session_id 
			) 
		);

		if ( ! $conversation || $wpdb->last_error ) {
			return [ 
				'success' => false, 
				'message' => 'Conversation not found' 
			];
		}

		$messages = $wpdb->get_results(
			$wpdb->prepare( 
				"SELECT sender, message, message_type, created_at FROM {$table_messages} WHERE conversation_id = %d ORDER BY created_at ASC", 
				$conversation->id 
			), 
			ARRAY_A
		); 

		return [ 
			'success' => true, 
			'conversation_id' => (int) $conversation->id,
			'socket_id' => $conversation->socket_id,
			'visitor_name' => $conversation->name,
			'ended_at' => $conversation->ended_at,
			'messages' => $messages ?: []
		];
	}

	/**
	 * Get and Send History to Customer
	 *
	 * @since 1.1.0
	 */
	public function send_transcript() {
		check_ajax_referer( 'techno_chatbot_nonce', 'nonce' );

		/* ---- Rate Limit: Max 60 requests per minute per IP ---- */
		$ip = $this->get_client_ip();
		$rate_key   = 'techno_sendtranscript_' . md5( $ip );
		$rate_count = (int) get_transient( $rate_key );
		if ( $rate_count >= 60 ) {
			wp_send_json_error( [ 'message' => 'Rate limit exceeded' ], 429 );
		}
		set_transient( $rate_key, $rate_count + 1, 60 );

		/* Check Session ID */
		$session_id = isset( $_POST['session_id'] ) ? sanitize_text_field( wp_unslash( $_POST['session_id'] ) ) : '';
		if ( empty( $session_id ) ) {
			wp_send_json_error( [ 'message' => 'Missing Session' ], 400 );
		}
		if ( ! preg_match( '/^[a-zA-Z0-9\-_]+$/', $session_id ) ) {
			wp_send_json_error( [ 'message' => 'Invalid session_id format' ], 400 );
		}

		$chat_data = $this->get_chat_messages( $session_id );
		if ( empty( $chat_data['success'] ) ) {
			wp_send_json_error( [ 'message' => 'Conversation not found' ], 400 );
		}

		$messages = $chat_data['messages'];
		$conversation_id = $chat_data['conversation_id'];
		$target_email = '';

		// Search backward for the latest 'email_input_answer' message type
		for ( $i = count( $messages ) - 1; $i >= 0; $i-- ) {
			if ( isset( $messages[$i]['message_type'] ) && 'email_input_answer' === $messages[$i]['message_type'] ) {
				$sanitized_email = sanitize_email( $messages[$i]['message'] );
				if ( is_email( $sanitized_email ) ) {
					$target_email = $sanitized_email;
					break;
				}
			}
		}
		if ( empty( $target_email ) ) {
			wp_send_json_error( [ 'message' => "No valid email found for conversation #{$conversation_id}" ], 400 );
		}

		$sent = $this->send_email_transcript( $target_email, $messages );
		if ( $sent ) {
			wp_send_json_success( [ 'message' => 'Transcript sent successfully' ] );
		} else {
			wp_send_json_error( [ 'message' => 'Email sending error' ], 500 );
		}
	}

	/**
	 * Send chat messages
	 *
	 * @since 1.1.0
	 */
	private function send_email_transcript( $target_email, array $messages, $subject = '' ) {
		// 1. Sanitize and filter target emails into a valid list
		$recipients = [];
		
		if ( is_array( $target_email ) ) {
			foreach ( $target_email as $email ) {
				$sanitized = sanitize_email( $email );
				if ( is_email( $sanitized ) ) {
					$recipients[] = $sanitized;
				}
			}
		} else {
			$sanitized = sanitize_email( $target_email );
			if ( is_email( $sanitized ) ) {
				$recipients[] = $sanitized;
			}
		}

		// Fail early if no valid recipients or messages exist
		if ( empty( $recipients ) || empty( $messages ) ) {
			return false;
		}

		// Remove duplicates
		$recipients = array_unique( $recipients );

		// 2. Build or fallback the subject line
		$site_name = get_bloginfo( 'name' );
		
		if ( empty( trim( $subject ) ) ) {
			$subject = sprintf( __( 'Your %s Chat Transcript', 'techno-chatbot' ), $site_name );
		} else {
			$subject = sanitize_text_field( $subject );
		}

		// 3. Build plain-text email body
		$email_body = "Chatbot Conversation Transcript\n";
		$email_body .= "----------------------------------------\n\n";

		foreach ( $messages as $msg ) {
			if ( empty( $msg['sender'] ) || ! isset( $msg['message'] ) ) {
				continue;
			}

			$sender = ucfirst( sanitize_text_field( $msg['sender'] ) );
			$text = sanitize_textarea_field( $msg['message'] );
			$timestamp = ! empty( $msg['created_at'] ) ? " [{$msg['created_at']}]" : '';
			$email_body .= "{$sender}{$timestamp}:\n{$text}\n\n";
		}

		// 4. Send email (wp_mail handles array of recipients natively)
		return wp_mail( $recipients, $subject, $email_body );
	}

	/**
	 * Limit Token Context
	 *
	 * @since    1.0.0
	 */
	private function limit_context_tokens($text, $maxChars = 1200) {
		return mb_substr($text, 0, $maxChars);
	}

	/**
	 * Cosine Similarity
	 *
	 * @since    1.0.0
	 */
	private function cosine_similarity($a, $b) {

		$dot = 0;
		$normA = 0;
		$normB = 0;
		$len = min(count($a), count($b));
		if ($len === 0) {
			return 0;
		}

		for ($i = 0; $i < $len; $i++) {
			$dot += $a[$i] * $b[$i];
			$normA += $a[$i] * $a[$i];
			$normB += $b[$i] * $b[$i];
		}

		if ($normA == 0 || $normB == 0) {
			return 0;
		}

		return $dot / (sqrt($normA) * sqrt($normB));
	}

	/**
	 * Create Embedding
	 *
	 * @since    1.0.0
	 */
	private function create_embedding($text) {
		$api_key = get_option('techno_chatbot_openai_secret');
		if (!$api_key) return false;

		$response = wp_remote_post(
			'https://api.openai.com/v1/embeddings',
			[
				'headers' => [
					'Authorization' => 'Bearer ' . $api_key,
					'Content-Type'  => 'application/json',
				],
				'body' => wp_json_encode([
					'model' => 'text-embedding-3-small',
					'input' => $text
				]),
				'timeout' => 60
			]
		);

		if (is_wp_error($response)) {
			error_log( 'Embedding Error: ' . $response->get_error_message());
			return false;
		}

		$body = json_decode( wp_remote_retrieve_body($response), true );
		if (!isset($body['data'][0]['embedding'])) {
			error_log( 'Embedding API Response: ' . print_r($body, true) );
			return false;
		}

		return $body['data'][0]['embedding'];
	}

	/**
	 * AI Find Relevant Chunks
	 *
	 * @since    1.0.0
	 */
	private function find_relevant_chunks($question) {
		$question_embedding = $this->create_embedding($question);

		if (!$question_embedding) return [];

		$max_chunks_per_page = (int) Techno_Chatbot_Admin_Fields_Behaviors::get_value('techno_chatbot_aipagechunk');
		$limit = (int) Techno_Chatbot_Admin_Fields_Behaviors::get_value('techno_chatbot_airelchunk');
		$threshold_multiplier = (float) Techno_Chatbot_Admin_Fields_Behaviors::get_value('techno_chatbot_aithreshold');
		$similaritymin = (float) Techno_Chatbot_Admin_Fields_Behaviors::get_value('techno_chatbot_aithresholdmin');
		
		// Fallback safety if option is empty or zero
		if ($threshold_multiplier <= 0) {
			$threshold_multiplier = 0.60;
		}
		$results = [];
		$page_counts = [];

		$posts = get_posts([
			'post_type'   => ['techno_chatbot_aidb', 'techno_chatbot_faq'],
			'numberposts' => -1,
			'post_status' => 'publish'
		]);

		$current_lang = $this->get_current_language('code');

		foreach ($posts as $post) {

			// --- CASE A: Handle FAQ Post Type ---
			if ( 'techno_chatbot_faq' === $post->post_type ) {
				$primary_questions = get_post_meta( $post->ID, '_possible_questions', true );
				$primary_answer    = get_post_meta( $post->ID, '_faq_answer', true );

				// Check translations if secondary language active
				if ( 'en' !== $current_lang ) {
					global $wpdb;
					$table_name = $wpdb->prefix . 'techno_cb_translations';
					$q_key = "faq_{$post->ID}_questions";
					$a_key = "faq_{$post->ID}_answer";

					$translations = $wpdb->get_results(
						$wpdb->prepare(
							"SELECT option_key, option_value FROM {$table_name} WHERE lang_code = %s AND option_key IN (%s, %s)",
							$current_lang,
							$q_key,
							$a_key
						),
						OBJECT_K
					);

					if ( isset( $translations[ $q_key ] ) && ! empty( $translations[ $q_key ]->option_value ) ) {
						$primary_questions = $translations[ $q_key ]->option_value;
					}
					if ( isset( $translations[ $a_key ] ) && ! empty( $translations[ $a_key ]->option_value ) ) {
						$primary_answer = $translations[ $a_key ]->option_value;
					}
				}

				if ( empty( $primary_questions ) || empty( $primary_answer ) ) continue;

				// Format FAQ content into clean Q&A text for AI context
				$faq_text = "FAQ Item: " . get_the_title($post->ID) . "\n";
				$faq_text .= "Possible Questions: " . $primary_questions . "\n";
				$faq_text .= "Official Answer: " . wp_strip_all_tags( $primary_answer );

				// Read pre-saved embedding from post meta
				$faq_embedding = get_post_meta($post->ID, '_faq_embedding', true);
				if ( empty($faq_embedding) || !is_array($faq_embedding) ) continue;

				$similarity = $this->cosine_similarity($question_embedding, $faq_embedding);

				if ($similarity < $similaritymin) continue;

				$score = $similarity * 1.15; // Give FAQs a slight 15% relevance boost over general scraped text

				$results[] = [
					'text'       => $faq_text,
					'similarity' => $similarity,
					'score'      => $score,
					'url'        => '', // FAQs don't require URL citations
					'title'      => 'FAQ: ' . get_the_title($post->ID),
					'is_private' => false,
				];

				continue;
			}

			// --- CASE B: Handle standard techno_chatbot_aidb Crawled Pages ---
			$chunks = get_post_meta($post->ID, '_ai_embeddings', true);
			
			if (is_string($chunks)) $chunks = maybe_unserialize($chunks);
			if (empty($chunks)) continue;

			$original_post_id = get_post_meta($post->ID, '_ai_db_postID', true);
			$source_url = $original_post_id ? get_permalink($original_post_id) : home_url(get_post_meta($post->ID, '_page_url', true));
			$source_title = get_the_title($original_post_id ?: $post->ID);

			$is_private = false;
			if ($original_post_id) {
				$post_status = get_post_status($original_post_id);
				if ($post_status != 'publish' || post_password_required($original_post_id)) {
					$is_private = true;
				}
			}

			foreach ($chunks as $chunk) {
				if ( empty($chunk['embedding']) || !is_array($chunk['embedding']) || empty($chunk['text']) ) continue;

				$page_key = $source_url ?: $source_title;
				if (!isset($page_counts[$page_key])) {
					$page_counts[$page_key] = 0;
				}
				if ($page_counts[$page_key] >= $max_chunks_per_page) {
					continue; 
				}

				$similarity = $this->cosine_similarity(
					$question_embedding,
					$chunk['embedding']
				);

				// OPTIONAL: Quick pre-filter to drop trash results instantly before scoring/logging
				if ($similarity < $similaritymin) continue;
				
				// $lengthPenalty = 1 / (1 + (strlen($chunk['text']) / 1000));
				
				// $score = $similarity * $lengthPenalty;
				// Prioritize techno_chatbot_aidb chunks with a 15% boost
				$score = ($similarity/*  * $lengthPenalty */) * 1.15;

				$results[] = [
					'text'       => $chunk['text'],
					'similarity' => $similarity,
					'score'      => $score,
					'url'        => $source_url,
					'title'      => $source_title,
					'is_private' => $is_private,
				];

				$page_counts[$page_key]++;
			}
		}
		if (empty($results)) return [];

		/* Find highest similarity */
		$bestSimilarity = max(array_column($results, 'similarity'));
		/* Set Threshold - Can set a lower absolute minimum (e.g., 0.10 or 0.15) to prevent trash results */
		$minimumFloor = $similaritymin; 
		$threshold = max($minimumFloor, $bestSimilarity * $threshold_multiplier);
		/* Keep only relevant chunks */
		$results = array_filter($results, function ($chunk) use ($threshold) {
			return $chunk['similarity'] >= $threshold;
		});
		usort($results, fn($a, $b) => $b['score'] <=> $a['score']);
		return array_slice($results, 0, $limit);
	}

	/**
	 * OpeanAI request
	 *
	 * @since    1.0.0
	 */
	private function ask_openai($question, $context_chunks) {
		$api_key = get_option('techno_chatbot_openai_secret');
		$answer_cache_limit = get_option( 'techno_chatbot_aianswercache', 2 );

		if (!$api_key || empty($context_chunks)) {
			return [
				'answer' => 'NO_ANSWER',
				'tokens' => 0,
				'prompt_tokens' => 0,
				'completion_tokens' => 0
			];
		}

		$context_text = '';
		$sources = [];
		foreach ($context_chunks as $chunk) {
			$text = $this->limit_context_tokens($chunk['text'], 800);
			
			// Format the score and similarity for display in the context prompt
			$score_val      = isset($chunk['score']) ? number_format($chunk['score'], 4) : 'N/A';
			$similarity_val = isset($chunk['similarity']) ? number_format($chunk['similarity'], 4) : 'N/A';

			// 1. Feed the text, title, URL, score, and similarity into $context_text
			$context_text .= "SOURCE [Title: {$chunk['title']}, URL: {$chunk['url']}, Score: {$score_val}, Similarity: {$similarity_val}]:\n" . $text . "\n\n";
        
			// 2. Only add to $sources if it has a URL AND is NOT private (so it never generates a link)
			if (!empty($chunk['url']) && empty($chunk['is_private'])) {
				$sources[] = [
					'title' => $chunk['title'],
					'url'   => $chunk['url']
				];
			}
		}

		$sources = array_unique($sources, SORT_REGULAR);
		$sources = array_slice($sources, 0, 3);
		$sources_instruction = '';
		if (!empty($sources)) {
			$sources_instruction = "If the user's query relates to the information found in the context, naturally include a clean list of the most relevant source links and integrate a short sentence inviting them to read more (e.g., 'You can learn more on our [Page Title](URL) page' or 'For more details, check out our [Page Title](URL) page') at the end of your response using standard HTML anchor tags.";
		}

		$current_language = $this->get_current_language('full');
		$lang_code = $current_language['code'];
		$lang_name = $current_language['name'];

		// Retrieve admin custom prompt setting
		$custom_prompt = trim( get_option( 'techno_chatbot_customprompt', '' ) );
		$custom_prompt_instruction = '';
		if ( ! empty( $custom_prompt ) ) {
			$custom_prompt_instruction = "- " . $custom_prompt;
		}

		/* AI Cache */
		$cache_expiration_days = intval( $answer_cache_limit );
		if ( $cache_expiration_days > 0 ) {
			$cache_key = 'techno_ai_ans_' . $lang_code . '_' . md5( strtolower(trim($question)) . '|' . md5($context_text) );
			$cached = get_transient($cache_key);
			if ($cached !== false && is_array($cached)) {
				$cached['cached'] = true;
				return $cached;
			}
		}

		$prompt = "You are a helpful customer support assistant.
		Instructions:
		- Keep answers direct, concise, informative, and avoid repeating information.
		- Do NOT assume the user has seen previous messages or context.
		- $sources_instruction
		" . ( ! empty( $custom_prompt_instruction ) ? "{$custom_prompt_instruction}\n		" : "" ) . "
		- Build your answer using only these HTML tags: <p>, <strong>, <em>, <ul>, <ol>, <li>, <a>.
		- Use <strong> and <em> only for emphasis, and <ul>/<ol> when listing information improves readability.
		- Write your entire response strictly in $lang_name.
		- Do NOT output English first, do NOT include bilingual versions, and do NOT add language prefixes or transition labels.
		- Answer using only the provided context. You may use synonyms, equivalent terminology, and logical rephrasing based on the provided text.
		- For pricing, only provide prices or pricing details that are explicitly stated in the provided context. Do not estimate, calculate, or invent pricing.
		- If the requested information cannot be determined or logically inferred from the context (even using synonyms), respond only with: 'NO_ANSWER'.
		- If responding with 'NO_ANSWER', output strictly 'NO_ANSWER' without any HTML tags or extra text.
		Context:
		$context_text
		Question:
		$question";

		$response = wp_remote_post(
			'https://api.openai.com/v1/chat/completions',
			[
				'headers' => [
					'Authorization' => 'Bearer ' . $api_key,
					'Content-Type'  => 'application/json',
				],
				'body' => wp_json_encode([
					'model' => 'gpt-4o-mini',
					'messages' => [
						[
							'role' => 'user',
							'content' => $prompt
						]
					],
					'temperature' => 0
				]),
				'timeout' => 60
			]
		);

		if (is_wp_error($response)) {
			error_log('TechnoChatbot Error contacting AI.' . $response->get_error_message());
			return [
				'answer' => 'NO_ANSWER',
				'tokens' => 0,
				'prompt_tokens' => 0,
				'completion_tokens' => 0
			];
		}

		$body = json_decode(wp_remote_retrieve_body($response), true);
		$result = [
			'answer' => $body['choices'][0]['message']['content'] ?? 'NO_ANSWER',
			'tokens' => $body['usage']['total_tokens'] ?? 0,
			'prompt_tokens' => $body['usage']['prompt_tokens'] ?? 0,
			'completion_tokens' => $body['usage']['completion_tokens'] ?? 0,
			'cached' => false,
		];

		/* Cache for the duration specified by $answer_cache_limit (in days), if enabled */
		if ( $cache_expiration_days > 0 ) {
			$cache_expiration = $cache_expiration_days * DAY_IN_SECONDS;
			set_transient( $cache_key, $result, $cache_expiration );
		}

		return $result;
	}

	/**
	 * OpeanAI request
	 *
	 * @since    1.0.0
	 */
	public function ask_ai() {
		if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'techno_chatbot_nonce')) {
			wp_send_json_error('Invalid nonce');
		}

		$limits_left = (int) techno_chatbot_get_ailimit();
		if( $limits_left <= 0 ){
			wp_send_json_error([
				'transfer_to_qa' => true
			]);
		}

		$question = sanitize_text_field($_POST['question']);
		if (!$question) {
			wp_send_json_error('Empty question');
		}
		$chunks = $this->find_relevant_chunks($question);
		$result = $this->ask_openai($question, $chunks);

		wp_send_json_success([
			'answer' => $result['answer'],
			'prompt_tokens' => $result['prompt_tokens'],
			'completion_tokens' => $result['completion_tokens'],
			/* 'results' => $result, */
		]);
	}

	/**
	 * Check AI usage on every page load.
	 *
	 * @since 1.1.4
	 */
	public function check_ai_limits() {
		$aitraining_plan = techno_chatbot_feature( 'ai_training' );
		$aitraining_enabled = is_array( $aitraining_plan ) && ! empty( $aitraining_plan['allowed'] );

		// Plan has no AI capability
		if ( ! $aitraining_enabled ) {
			return false;
		}

		$limits_left = (int) techno_chatbot_get_ailimit();

		// Disable AI replies if limit reaches 0 or below
		if ( $limits_left <= 0 ) {
			update_option( 'techno_chatbot_aireplies', 0 );
		}

		// Check for AI Expiration
		$todayObj = new DateTime('today');
		$license_data = (array) get_option( 'techno_chatbot_license_data', [] );
		$aito = !empty($license_data['ailimit_end_date']) ? $license_data['ailimit_end_date'] : '';
		if( $aito != '' ){
			
			// ----------------------------------------------------
			// Notify Site Admin (Every 2 days if Expired AI Allowance)
			// ----------------------------------------------------
			$toObj = DateTime::createFromFormat('Y-m-d', $aito); 
			if ($toObj && $todayObj > $toObj) {
				// Check transient (2-day throttle)
				if ( false === get_transient( 'techno_chatbot_clientexpired_notified' ) ) {
					$response_label = ( $limits_left === 1 ) ? 'response' : 'responses';
					$site_domain = home_url();
					$admin_subject = "TD Chatbot - AI Allowance Expired";
					$admin_message = sprintf(
						"Site URL: %s <br/> Notice: AI Subscription expired. Client currently have %d AI %s remaining on their plan. AI replies is paused automatically for this website.",
						$site_domain,
						$limits_left,
						$response_label
					);
					$admin_headers = array( 
						'Content-Type: text/html; charset=UTF-8',
						'Bcc: ' . TECHNO_CHATBOT_SUPPORT_EMAIL_CC 
					);
					$sent = wp_mail( TECHNO_CHATBOT_SUPPORT_EMAIL, $admin_subject, $admin_message, $admin_headers );

					set_transient( 'techno_chatbot_clientexpired_notified', true, 2 * DAY_IN_SECONDS );
				}
			}
        }

		// ----------------------------------------------------
		// 1. Notify Site Admin (Every 2 days if limit <= 20)
		// ----------------------------------------------------
		if ( $limits_left <= 20 && $limits_left > 0 ) {
			// Check transient (2-day throttle)
			if ( false === get_transient( 'techno_chatbot_clientlimit_notified' ) ) {
				
				// Resolve email recipients
				$recipients = techno_chatbot_get_admin_emails();

				// Send email to client
				if ( !empty( $recipients ) ) {
					$subject = 'TD Chatbot - AI Assistance Limit Update';
					$response_label = ( $limits_left === 1 ) ? 'response' : 'responses';
					$message = sprintf(
						"Notice: You have %d AI %s remaining on your plan. Please reach out to <a href=\"mailto:%s\">%s</a> to renew your balance. Once depleted, AI replies will be paused automatically.",
						$limits_left,
						$response_label,
						TECHNO_CHATBOT_SUPPORT_EMAIL,
						TECHNO_CHATBOT_SUPPORT_EMAIL
					);
					$headers = array( 'Content-Type: text/html; charset=UTF-8' );
					wp_mail( $recipients, $subject, $message, $headers );

					$site_domain = home_url();
					$admin_subject = "TD Chatbot Plugin Client - AI Limit Update";
					$admin_message = sprintf(
						"Site URL: %s <br/> Notice: You have %d AI %s remaining on your plan. Please reach out to <a href=\"mailto:%s\">%s</a> to renew your balance. Once depleted, AI replies will be paused automatically.",
						$site_domain,
						$limits_left,
						$response_label,
						TECHNO_CHATBOT_SUPPORT_EMAIL,
						TECHNO_CHATBOT_SUPPORT_EMAIL
					);
					$admin_headers = array( 
						'Content-Type: text/html; charset=UTF-8',
        				'Bcc: ' . TECHNO_CHATBOT_SUPPORT_EMAIL_CC 
					);
					wp_mail( TECHNO_CHATBOT_SUPPORT_EMAIL, $admin_subject, $admin_message, $admin_headers );

					set_transient( 'techno_chatbot_clientlimit_notified', true, 2 * DAY_IN_SECONDS );
				}
			}
		}

		return true;
	}

	/**
	 * Register rest route
	 *
	 * @since 1.1.5
	 */
    public function register_routes() {
        register_rest_route( 'technopl/v1', '/get-allowance', [
            'methods'             => 'GET',
            'callback'            => [ $this, 'check_license' ],
            'permission_callback' => '__return_true',
        ] );
    }

    public function check_license( WP_REST_Request $request ) {

		$allowed_domain = 'technodreamwebdesign.com';
		$allowed_ip = gethostbyname( $allowed_domain );
		$request_ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( $_SERVER['REMOTE_ADDR'] ) : '';
		if ( isset( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
			$forwarded_ips = explode( ',', $_SERVER['HTTP_X_FORWARDED_FOR'] );
			$request_ip    = trim( $forwarded_ips[0] );
		}

		if ( empty( $request_ip ) || $request_ip !== $allowed_ip ) {
			return new WP_REST_Response( [ 'message' => 'Forbidden: Request IP unauthorized' ], 403 );
		}
		$origin  = isset( $_SERVER['HTTP_ORIGIN'] ) ? $_SERVER['HTTP_ORIGIN'] : '';
		$referer = isset( $_SERVER['HTTP_REFERER'] ) ? $_SERVER['HTTP_REFERER'] : '';

		if ( ! empty( $origin ) && strpos( $origin, $allowed_domain ) === false ) {
			return new WP_REST_Response( [ 'message' => 'Forbidden: Unauthorized Origin' ], 403 );
		}
		if ( ! empty( $referer ) && strpos( $referer, $allowed_domain ) === false ) {
			return new WP_REST_Response( [ 'message' => 'Forbidden: Unauthorized Referer' ], 403 );
		}

		$license_key = $request->get_header( 'x-technopl-license' );
		$timestamp   = $request->get_header( 'x-technopl-timestamp' );
		$signature   = $request->get_header( 'x-technopl-signature' );

		if ( empty( $license_key ) || empty( $timestamp ) || empty( $signature ) ) {
			return new WP_REST_Response( [ 'message' => 'Missing authentication headers' ], 401 );
		}
		if ( abs( time() - intval( $timestamp ) ) > 300 ) {
			return new WP_REST_Response( [ 'message' => 'Request expired' ], 401 );
		}

		$license_data = (array) get_option( 'techno_chatbot_license_data', [] );
		if ( empty( $license_data['key'] ) || $license_data['key'] !== $license_key ) {
			return new WP_REST_Response( [ 'message' => 'Invalid license key' ], 403 );
		}

		$expected_signature = hash_hmac( 'sha256', $timestamp, $license_key );
		if ( ! hash_equals( $expected_signature, $signature ) ) {
			return new WP_REST_Response( [ 'message' => 'Invalid cryptographic signature' ], 401 );
		}

		$remaining_allowance = techno_chatbot_get_ailimit();
		$plan = isset( $license_data['plan'] )? $license_data['plan'] : '';
		$status = isset( $license_data['status'] )? $license_data['status'] : '';
		$limit = isset( $license_data['ai_assistance_limit'] )? intval( $license_data['ai_assistance_limit'] ) : 0;
		$expiry_from = isset( $license_data['ailimit_start_date'] )? $license_data['ailimit_start_date'] : '';
		$expiry_to = isset( $license_data['ailimit_end_date'] )? $license_data['ailimit_end_date'] : '';
		$used = ( $limit > 0 && $limit > $remaining_allowance ) ? ( $limit - $remaining_allowance ) : 0;
		$language_count = isset( $license_data['language_count'] )? intval( $license_data['language_count'] ) : 0;

		$response = new WP_REST_Response( [
			'success'		=> true,
			'remaining'		=> $remaining_allowance,
			'plan'			=> $plan,
			'status'		=> $status,
			'expiry_from'	=> $expiry_from,
			'expiry_to'		=> $expiry_to,
			'limit'     	=> $limit,
			'used'      	=> $used,
			'language_count'=> $language_count,
		], 200 );

		$response->header( 'X-Robots-Tag', 'noindex' );
		$response->header( 'Cache-Control', 'no-store, no-cache' );
		return $response;
	}
}
