<?php
if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}
/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    Cookieman
 * @subpackage Cookieman/includes
 * @author     ML informatica <help@cookieman.net>
 */
class Cookieman_CMP_Activator {
	
	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {
		self::set_default_options();
	}

	/**
	 *Sets the default options for the plugin.
	 */
	private static function set_default_options(): void {
		$default_options = [
			COOKIEMAN_CMP_API_URL => 'https://nodeadmin.cookieman.net/wordpress',
			COOKIEMAN_CMP_OPTION_PREFIX . "LogToConsole" => "0",
			COOKIEMAN_CMP_OPTION_PREFIX . "LogToError" => "0"
		];

		foreach ($default_options as $key => $value) {
			if (get_option($key) === false) {
				add_option(option: $key, value: $value, autoload: true);
			} else {
				update_option(option: $key, value: $value, autoload: true);
			}
		}
	}
}
