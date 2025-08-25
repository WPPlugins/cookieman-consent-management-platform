<?php

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}
class Cookieman_CMP_APIController {
	/**
	 * The base API URL used for external requests.
	 *
	 */
	private string $api_url;

	public function __construct() {
		$this->api_url = get_option(COOKIEMAN_CMP_API_URL, "");
	}

	/**
	 * Registers all REST API routes for the plugin.
	 *
	 * This function initializes and registers API endpoints dynamically.
	 *
	 */
	public function register_routes() {
		$this->register_api(Cookieman_CMP_ContentAPI::class);
	}

	/**
	 * Registers a given API class as a REST route.
	 *
	 * This function dynamically registers an API class based on its defined route.
	 * Each API class must implement the `get_route()` method.
	 *
	 */
	private function register_api(string $api_class) {
		// Ensure the class exists and contains the required method
		if (!class_exists($api_class) || !method_exists($api_class, 'get_route')) {
			return;
		}

		$route = call_user_func([$api_class, 'get_route']); // Get the API route defined in the class
		$api_instance = new $api_class($this->api_url); // Instantiate the API class with the base API URL

		// Register the API route in WordPress REST API
		$ret_value = register_rest_route('cookieman/v1', "/$route", [
			'methods'  => [
				'POST'
			],
			'callback' => function (WP_REST_Request $request) use ($api_instance) {
				$method = strtoupper($request->get_method()); // Determine HTTP method

				if (method_exists($api_instance, $method)) {
					return call_user_func([$api_instance, $method], $request);
				}
				return new WP_Error('method_not_allowed', 'Invalid method', ['status' => 400]);
			},
			'permission_callback' => [$api_class, 'permission_callback'],
		]);
	}
}
