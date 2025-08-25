<?php

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}
/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      1.0.0
 * @package    Cookieman
 * @subpackage Cookieman/includes
 * @author     ML informatica <help@cookieman.net>
 */
class Cookieman_CMP_i18n {


	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since    1.0.0
	 */
	public function load_plugin_textdomain() {
		$textdomain = 'cookieman-consent-management-platform';
		$locale = determine_locale();
		$lang_dir = dirname(plugin_dir_path(__FILE__)) . '/languages/';
		$mo_file = $lang_dir . "$textdomain-$locale.mo";

		if (!file_exists($mo_file)) {
			$mo_file = $lang_dir . "$textdomain-en_US.mo";
		}
		load_textdomain($textdomain, $mo_file);
	}
}
