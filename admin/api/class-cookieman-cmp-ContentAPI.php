<?php

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}
class Cookieman_CMP_ContentAPI {
	private static string $api_endpoint;

	public function __construct(string $api_url) {
		self::$api_endpoint = $api_url;
	}

	public function POST() {
    
    if (
        ! isset($_SERVER['HTTP_X_WP_NONCE']) ||
        ! wp_verify_nonce(sanitize_text_field( wp_unslash($_SERVER['HTTP_X_WP_NONCE'])), 'wp_rest')
    ) {
        return new WP_Error('invalid_nonce', 'Invalid or missing nonce', ['status' => 403]);
    }
    
    
    $stored_token = get_option(COOKIEMAN_CMP_TOKEN, "no_token");
    
    $action = sanitize_key(wp_unslash($_POST["action"]?? ''));

    if ($action == "save_token") {
        $cookieman_says["RetPragma"] = "Save_Token";
        $cookieman_says["RetValue"] = sanitize_text_field(wp_unslash($_POST["token"]?? ''));
		$stored_token = sanitize_text_field(wp_unslash($_POST["token"]?? ''));
    }

    if ($action == "delete_token") {
        $cookieman_says["RetPragma"] = "Delete_Token";
        $stored_token = "No_Token";
    }

    if ($action == "settings" || $action == "save_token" || $action == "dashboard") {
        $request = wp_remote_post(
            self::$api_endpoint . "/check_token",

            [
                'method' => 'POST',
                'headers' => [
                    'Content-Type' => 'application/json'
                ],
                'body' => json_encode([
                    'token' => $stored_token,
                    "localization_code" => get_locale(),
                    "wordpress_site_url" => get_site_url(),
                    "sp_action" => $action,
                ])
            ]

        );
        
        $request_body = wp_remote_retrieve_body($request);
        $cookieman_says = json_decode($request_body, true);
    }


    if (isset($cookieman_says) && ($cookieman_says["RetPragma"] == "Save_Token" || $action == "save_token")) {
        $result = update_option(COOKIEMAN_CMP_TOKEN, $cookieman_says["RetValue"]);
        $stored_token = $cookieman_says["RetValue"];
    }
    
    if (isset($cookieman_says) && $cookieman_says["RetPragma"] == "Delete_Token") {
        delete_option(COOKIEMAN_CMP_TOKEN);
        $stored_token = "No_Token";
    }

    $cookieman_says["StoredToken"] = $stored_token;

    return new WP_REST_Response($cookieman_says, 200);
}

	public static function get_route(): string {
		return 'cm-content';
	}

	public static function permission_callback(): bool {
		return current_user_can('manage_options');
	}
}