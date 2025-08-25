<?php
if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}
/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://www.mlinformaticasrl.it
 * @since      1.0.0
 *
 * @package    Cookieman
 * @subpackage Cookieman/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Cookieman
 * @subpackage Cookieman/public
 * @author     ML informatica <help@cookieman.net>
 */
class Cookieman_CMP_Public {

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
	public function __construct($plugin_name, $version) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;
	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {
	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {
		$token = get_option(COOKIEMAN_CMP_TOKEN);
	
		if (empty($token)) {
			return;
		}
	
		wp_register_script('cookieman-inline', '', [], $this->version, false);
		wp_enqueue_script('cookieman-inline');
	
		$inline_js = '
			window.CookieMan_DataLayer = {};
			CookieMan_DataLayer.clientConfig = {
				Caller_Identifier: "WORDPRESS_PLUGIN_V1",
				Client_ConsentDefaults: [],
				Client_LogToConsole: false,
			};
	
			CookieMan_DataLayer.clientConfig.Client_ConsentDefaults.push({
				ad_storage: "denied",
				ad_user_data: "denied",
				ad_personalization: "denied",
				analytics_storage: "denied",
				functionality_storage: "denied",
				personalization_storage: "denied",
				security_storage: "denied",
				wait_for_update: 2000
			});
	
			let jsScript = document.createElement("script");
			jsScript.type = "text/javascript";
			jsScript.src = "https://tokens.cookieman.net/' . esc_js($token) . '/cookieman_' . esc_js($token) . '.js?v=" + Math.round(new Date().getTime() / 1000);
			document.head.appendChild(jsScript);
		';
	
		wp_add_inline_script('cookieman-inline', $inline_js);
	}

}
