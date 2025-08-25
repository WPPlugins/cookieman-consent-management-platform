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

					<div class="Card_Body_ProcessMessage" style="margin: 5px;"></div>

					<div class="TokenManage_Container" style="display: flex;justify-content: center;">
						<form method="post">
							<div id="InsertTokenContainer" class="Login_Body" style="width: 250px;">

								<div ml_pagecontainer_type="EntityFields_ContainerGroup" ml_pagecontainer_columns="1" ml_pagecontainer_status="EDITING" ml_pagecontainer_pragma="ColumnsFixed">
									<div class=" Show " ml_pagecontrol_key="EntityField_Container">
										<input type="text" id="cookieman_token" class="" name="cookieman_token" placeholder=" " />
										<span><?php esc_html_e('token_input_text', 'cookieman-consent-management-platform'); ?></span>
									</div>
								</div>
							</div>
							<div class="Login_Commands">
								<div class="Button  Show MainAction Btn" ml_pagecontrol_type="COMMAND" ml_pagecontrol_attributes="|" ml_pagecontrol_key="Btn_Reset">
									<span ml_pagecontrol_resource_key="resource_FromEntity_Btn_Login">
										<?php esc_html_e('settings_reset_btn', 'cookieman-consent-management-platform') ?>
									</span>
								</div>
								<div class="Button  Show MainAction Btn" ml_pagecontrol_type="COMMAND" ml_pagecontrol_attributes="|" ml_pagecontrol_key="Btn_Save">
									<span ml_pagecontrol_resource_key="resource_FromEntity_Btn_Login">
										<?php esc_html_e('settings_save_btn', 'cookieman-consent-management-platform') ?>
									</span>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
	</div>
</section>