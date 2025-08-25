<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link https://www.mlinformaticasrl.it
 * @since 0.0.1
 * @package MLInformatica/CookieMan
 *
 * @wordpress-plugin
 * Plugin Name: CookieMan - Consent Management Platform
 * Plugin URI: https://cookieman.net
 * Description: Take advantage of all CookieMan features to maximize your website's performance and manage your websites's cookies.
 * Version: 1.0.1
 * Author: ML informatica srl
 * Author URI: https://www.mlinformaticasrl.it/
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: cookieman-consent-management-platform
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define('COOKIEMAN_CMP_VERSION', '1.0.1');
define('COOKIEMAN_CMP_OPTION_PREFIX', 'cookieman_');
define('COOKIEMAN_CMP_API_URL', 'cookieman_api_url');
define('COOKIEMAN_CMP_TOKEN', 'cookieman_token');

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-cookieman-activator.php
 */
function cookieman_cmp_activate_plugin() {
	require_once plugin_dir_path(__FILE__) . 'includes/class-cookieman-cmp-activator.php';
	Cookieman_CMP_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-cookieman-deactivator.php
 */
function cookieman_cmp_deactivate_plugin() {
	require_once plugin_dir_path(__FILE__) . 'includes/class-cookieman-cmp-deactivator.php';
	Cookieman_CMP_Deactivator::deactivate();
}

register_activation_hook(__FILE__, 'cookieman_cmp_activate_plugin');
register_deactivation_hook(__FILE__, 'cookieman_cmp_deactivate_plugin');

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path(__FILE__) . 'includes/class-cookieman-cmp.php';


/**
 * 
 *  Updates the API URL if the plugin version has changed
 *
 * @since 1.0.1
 */
add_action('plugins_loaded', function () {
	$stored_version   = get_option('cookieman_cmp_version');
	$current_version  = COOKIEMAN_CMP_VERSION;

	if ($stored_version !== $current_version) {
		$new_api_url = 'https://nodeadmin.cookieman.net/wordpress';
		
		update_option(COOKIEMAN_CMP_API_URL, $new_api_url);
		
		update_option('cookieman_cmp_version', $current_version);
	}
});

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function cookieman_cmp_run_plugin() {

	$plugin = new Cookieman();
	$plugin->run();
}
cookieman_cmp_run_plugin();
