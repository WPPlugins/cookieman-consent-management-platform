<?php
if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

require_once plugin_dir_path(__FILE__) . '../components/cookieman-cmp-loader.php';



$admin_path = plugins_url('', dirname(__FILE__)) . '/';

?>

<section id='CookieManAdminWrapper'>
	<div ML_Style_Selector='Light'>

		<?php cookieman_loader() ?>
		<div class="SettingsContainer">
			<div class="Logo">
				<img ml_pagecontrol_key="SmallLogo" src="<?php echo esc_url($admin_path . 'css/SmallLogo.svg'); ?>" style="max-height:34px;">
				<img ml_pagecontrol_key="Logo" src="<?php echo esc_url($admin_path . 'css/Logo.svg'); ?>" style="max-height:34px;">
			</div>

			<div class="Card " id="CardContainer" ml_pagecontrol_type="GENERIC_BOX">
				<div class="Card_Body">
					<div class="Card_Body_Message">
						<?php esc_html_e('fetching_data', 'cookieman-consent-management-platform'); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
	</div>
</section>