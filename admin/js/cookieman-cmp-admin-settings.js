async function InitPage() {

	LOG_ToConsole("", "Init");

	// ---- INIT ----
	await PageRefresh("settings");

	LOG_ToConsole("", "Init ended");

	// ---- INPUT ----
	CM_cookieman_token.on("input", function () {
		const value = jQuery(this).val().trim();
		if (value.length > 0) {
			CM_saveButton.prop("disabled", false).css("opacity", 1).css("pointer-events", "auto");
		} else {
			CM_saveButton.prop("disabled", true).css("opacity", 0.6).css("pointer-events", "none");
		}
	});

	CM_cookieman_token.on("keypress", function (e) {
		if (e.key === "Enter") {
			e.preventDefault();
			CM_saveButton.click();
		}
	});

	// ---- SAVE TOKEN ----
	CM_saveButton.prop("disabled", true).css("opacity", 0.6).css("pointer-events", "none");
	CM_saveButton.on("click", async function () {
    	LOG_ToConsole("", "SaveToken - Begin");

		CM_loader.show();

		await AskToCookieman({
			action: "save_token",
			token: CM_cookieman_token.val().trim()
		});

		// Controlla la risposta del save prima di fare PageRefresh
		if (cookiemanData.ResponseToAsk.RetPragma == "Delete_Token") {
			CM_Card_Body_ProcessMessage.text(cookiemanData_Resources.token_invalid).css("color", "var(--error)").show();
			CM_loader.hide();
			LOG_ToConsole("", "SaveToken - Token non valido");
			return;
		}

		await PageRefresh("settings");

		if (cookiemanData.ResponseToAsk.StoredToken && cookiemanData.ResponseToAsk.StoredToken !== "no_token") {
			CM_Card_Body_Message.text(cookiemanData_Resources.token_saved).css("color", "var(--primary)").show();
		}

		LOG_ToConsole("", "SaveToken - End");
	});
	
	// ---- RESET TOKEN ----
	CM_resetButton.on("click", async function () {
		LOG_ToConsole("", "ResetToken - Begin");

		CM_loader.show();

		await AskToCookieman({
			action: "delete_token"
		});
		
		CM_Card_Body_ProcessMessage.text(cookiemanData_Resources.token_deleted_success).css("color", "var(--error)").show();
		CM_saveButton.show();
		CM_resetButton.hide();
		CM_cookieman_token.val("");
		CM_cookieman_token.prop("readonly", false);
		CM_loader.hide();
		LOG_ToConsole("", "ResetToken - End");
	});


}