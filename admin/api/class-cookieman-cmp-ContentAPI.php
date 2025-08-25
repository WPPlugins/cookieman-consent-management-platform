<?php

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}
class Cookieman_CMP_ContentAPI {
	private static string $api_endpoint;

	public function __construct(string $api_url) {
		self::$api_endpoint = $api_url;
	}

	public function POST(): \WP_REST_Response|\WP_Error {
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
			$cookieman_says["RetValue"] = sanitize_key(wp_unslash($_POST["token"]?? ''));
			$stored_token = sanitize_key(wp_unslash($_POST["token"]?? ''));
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

		//traccia della risposta da CookieMan
		if (get_option(COOKIEMAN_CMP_OPTION_PREFIX . "LogToError", "0") == "1")
			error_log(print_r($cookieman_says, true));

		//Gestisco i pragma lato server
		//Save_Token 	-> ho il token da salvare nelle option
		//Delete_Token	-> il token indicato è errato

		if ($cookieman_says["RetPragma"] == "Save_Token" || $action == "save_token") {
			add_option(option: COOKIEMAN_CMP_TOKEN, value: $cookieman_says["RetValue"], autoload: true);
			$stored_token = $cookieman_says["RetValue"];
		}
		if ($cookieman_says["RetPragma"] == "Delete_Token") {
			delete_option(option: COOKIEMAN_CMP_TOKEN);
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
