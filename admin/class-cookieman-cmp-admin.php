<?php

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}
/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Cookieman
 * @subpackage Cookieman/admin
 * @author     ML informatica <help@cookieman.net>
 */
class Cookieman_CMP_Admin {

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
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct($plugin_name, $version) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;
	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Cookieman_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Cookieman_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/cookieman-cmp-admin.css', array(), $this->version, 'all');
	}

	public function get_query_param(string $key, $default) {
		if (!isset($_GET[$key])) {
			return $default;
		}
		return sanitize_text_field(wp_unslash($_GET[$key]));
	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Cookieman_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Cookieman_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		$current_page = $this->get_query_param('page', '');

		if ($current_page !== 'cookieman-settings' && $current_page !== 'cookieman-dashboard') {
			return;
		}

		wp_enqueue_script('cookieman-admin', plugin_dir_url(__FILE__) . 'js/cookieman-cmp-admin.js', array('jquery'), $this->version, false);

		if ($current_page === 'cookieman-settings') {
			wp_enqueue_script('cookieman-admin-script', plugin_dir_url(__FILE__) . 'js/cookieman-cmp-admin-settings.js', array('jquery'), $this->version, false);
		}

		if ($current_page === 'cookieman-dashboard') {
			wp_enqueue_script('cookieman-admin-script', plugin_dir_url(__FILE__) . 'js/cookieman-cmp-admin-dashboard.js', array('jquery'), $this->version, false);
		}

		wp_localize_script('cookieman-admin-script', 'cookiemanData', [
			'nonce' => wp_create_nonce('wp_rest'),
			'api_url' => rest_url('cookieman/v1/cm-content'),
			'LogToConsole' => get_option(COOKIEMAN_CMP_OPTION_PREFIX . "LogToConsole", "0")
		]);

		wp_localize_script('cookieman-admin-script', 'cookiemanData_Resources', [
			'token_not_found' => __('token_not_found', 'cookieman-consent-management-platform'),
			'token_invalid' =>  __('token_invalid', 'cookieman-consent-management-platform'),
			'token_required' =>  __('token_required', 'cookieman-consent-management-platform'),
			'token_saved' => __('token_saved', 'cookieman-consent-management-platform'),
			'token_deleted_success' =>  __('token_deleted_success', 'cookieman-consent-management-platform'),
			'token_detected' =>  __('token_detected', 'cookieman-consent-management-platform'),
		]);
	}

	public function append_admin_body_class(string $classes): string {
		$page_slug =  $this->get_query_param('page', '');

		// If the current page is a CookieMan admin page, add the class
		if (strpos($page_slug, 'cookieman') !== false) {
			$classes .= ' cookieman-plugin-inview';
		}

		return $classes;
	}

	public function define_admin_pages() {
		$svg_path = plugin_dir_path(dirname(__DIR__) . '/cookieman.php') . 'admin/css/LogoIcon.svg';
		$svg = file_get_contents($svg_path);
		$icon = 'data:image/svg+xml;base64,' . base64_encode($svg);
		
		$admin_pages = [
			[
				'type'        => 'primary',
				'page_title'  => __('Dashboard - Dashboard', 'cookieman-consent-management-platform'),
				'menu_title'  => __('CookieMan', 'cookieman-consent-management-platform'),
				'capability'  => 'manage_options',
				'menu_slug'   => 'cookieman-dashboard',
				'callback'    => 'render_dashboard_view',
				'icon'        =>  $icon,
				'position'    => 30
			],
			[
				'type'        => 'submenu',
				'parent_slug' => 'cookieman-dashboard',
				'page_title'  => __('Dashboard', 'cookieman-consent-management-platform'),
				'menu_title'  => __('Dashboard', 'cookieman-consent-management-platform'),
				'capability'  => 'manage_options',
				'menu_slug'   => 'cookieman-dashboard',
				'callback'    => 'render_dashboard_view',
			],
			[
				'type'        => 'submenu',
				'parent_slug' => 'cookieman-dashboard',
				'page_title'  => __('Settings - CookieMan', 'cookieman-consent-management-platform'),
				'menu_title'  => __('menu_settings', 'cookieman-consent-management-platform'),
				'capability'  => 'manage_options',
				'menu_slug'   => 'cookieman-settings',
				'callback'    => 'render_settings_view',
			]
		];

		if (!is_array($admin_pages) || empty($admin_pages)) {
			return;
		}

		// Separate primary menu and submenus
		$primary_menu = null;
		$submenus = [];

		foreach ($admin_pages as $page) {
			if ($page['type'] === 'primary') {
				$primary_menu = $page;
			} elseif ($page['type'] === 'submenu') {
				$submenus[] = $page;
			}
		}

		// Ensure we have a primary menu before adding submenus
		if (!$primary_menu) {
			return;
		}

		add_menu_page(
			$primary_menu['page_title'] ?? '',
			$primary_menu['menu_title'] ?? '',
			$primary_menu['capability'] ?? 'manage_options',
			$primary_menu['menu_slug'],
			[$this, $primary_menu['callback']],
			$primary_menu['icon'] ?? 'dashicons-shield',
			$primary_menu['position'] ?? 30
		);

		foreach ($submenus as $submenu) {
			add_submenu_page(
				$submenu['parent_slug'] ?? $primary_menu['menu_slug'],
				$submenu['page_title'] ?? '',
				$submenu['menu_title'] ?? '',
				$submenu['capability'] ?? 'manage_options',
				$submenu['menu_slug'],
				[$this, $submenu['callback']]
			);
		}
	}

	/**
	 * Callback function to render dashboard view.
	 */
	public function render_dashboard_view() {
		include plugin_dir_path(__FILE__) . 'pages/cookieman-cmp-daashboard-view.php';
	}

	/**
	 * Callback function to render settings view.
	 */
	public function render_settings_view() {
		include plugin_dir_path(__FILE__) . 'pages/cookieman-cmp-settings-view.php';
	}
}
