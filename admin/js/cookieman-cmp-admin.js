let CM_loader;
let CM_Card_Body_Message;
let CM_Card_Body_ProcessMessage;
let CM_TokenManage_Container;
let CM_resetButton;
let CM_saveButton;
let CM_cookieman_token;

(function ($) {
	"use strict";

	$(document).ready(async function () {

		CM_loader = $(".COOKIEMAN_LOADER-Container");
		CM_Card_Body_Message = $(".Card_Body_Message");
		CM_Card_Body_ProcessMessage = $(".Card_Body_ProcessMessage");
		CM_TokenManage_Container = $(".TokenManage_Container");
		CM_resetButton = $("div[ml_pagecontrol_key='Btn_Reset']");
		CM_saveButton = $("div[ml_pagecontrol_key='Btn_Save']");
		CM_cookieman_token = $("#cookieman_token");

		await InitPage();

	});

})(jQuery);

function LOG_ToConsole(type, text_to_log, objToLog) {

	if (cookiemanData.LogToConsole !== "1")
		return;

	switch (type) {
		case "Error":
			if (!!objToLog)
				console.error(`[COOKIEMAN_PLUGIN] =>${text_to_log}`, objToLog)
			else
				console.error(`[COOKIEMAN_PLUGIN] =>${text_to_log}`)
			break;
		default:
			if (!!objToLog)
				console.log(`[COOKIEMAN_PLUGIN] =>${text_to_log}`, objToLog)
			else
				console.log(`[COOKIEMAN_PLUGIN] =>${text_to_log}`)
			break;
	}
}

async function AskToCookieman(data) {

	const response = await jQuery.ajax({
		url: cookiemanData.api_url,
		method: "POST",
		contenttype: "application/json",
		datatype: 'json',
		data: data,
		beforeSend: function (xhr) {
			xhr.setRequestHeader('X-WP-Nonce', cookiemanData.nonce);
		}
	});

	cookiemanData.ResponseToAsk = response;
}

async function PageRefresh(pageCode) {
	LOG_ToConsole("", "Start Loop");
	CM_saveButton.hide();
	CM_resetButton.hide();

	let stopLoop = false;
	let continue_process = true;

	while (!stopLoop) {
		await AskToCookieman({
			action: pageCode
		});
		LOG_ToConsole("", "", cookiemanData.ResponseToAsk);

		if (cookiemanData.ResponseToAsk.RetPragma == "Delete_Token") {
			CM_saveButton.show();
			CM_resetButton.hide();
			CM_Card_Body_ProcessMessage.text(cookiemanData_Resources.token_invalid).css("color", "var(--error)").show();
			CM_cookieman_token.val("");
			CM_cookieman_token.prop("readonly", false);
			continue_process = false;
			stopLoop = true;
			CM_Card_Body_Message.html(cookiemanData.ResponseToAsk.RetHtml);
		}

		if (continue_process && cookiemanData.ResponseToAsk.RetPragma == "ShowHtml") {
			stopLoop = true;
			CM_Card_Body_Message.html(cookiemanData.ResponseToAsk.RetHtml);
		}

		if (continue_process && cookiemanData.ResponseToAsk.RetPragma == "NotUniqueSite") {
			stopLoop = true;
			CM_Card_Body_Message.html(cookiemanData.ResponseToAsk.RetHtml);
		}

		if (continue_process) {
			if (cookiemanData.ResponseToAsk.StoredToken && cookiemanData.ResponseToAsk.StoredToken !== "no_token") {
				CM_cookieman_token.val(cookiemanData.ResponseToAsk.StoredToken);
				CM_cookieman_token.prop("readonly", true);
				CM_saveButton.hide();
				CM_resetButton.show();
				CM_Card_Body_ProcessMessage.text(cookiemanData_Resources.token_detected).css("color", "var(--primary)").show();

			} else {
				//se non ho il token, lo chiedo
				CM_saveButton.show();
				CM_resetButton.hide();
				CM_Card_Body_ProcessMessage.text(cookiemanData_Resources.token_required).css("color", "var(--warning)").show();
			}
		}
	}

	CM_loader.hide();
	CM_TokenManage_Container.show();

	LOG_ToConsole("", "Loop ended");
}