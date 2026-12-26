(function ($) {
	"use strict";

	var AMSTEAM_ACCOUNT = {
		init: function () {
			if (!$(".amsteam-auth-box").length) {
				return;
			}
			this.bindTabsAndToggles();
			this.bindLoginForm();
			this.bindLostPasswordForm();
			this.bindRegisterForm();
		},

		bindTabsAndToggles: function () {
			$(document).on("click", ".amsteam-auth-tab", function () {
				var $tab = $(this);
				var target = $tab.attr("data-auth-target");
				var $box = $tab.closest(".amsteam-auth-box");

				if (!target || !$box.length) {
					return;
				}

				$box.find(".amsteam-auth-tab")
					.removeClass("is-active")
					.attr("aria-selected", "false");
				$tab.addClass("is-active").attr("aria-selected", "true");

				$box.find(".amsteam-auth-panel")
					.removeClass("is-active")
					.attr("hidden", "hidden");
				$box.find('.amsteam-auth-panel[data-auth-panel="' + target + '"]')
					.addClass("is-active")
					.removeAttr("hidden");
			});

			$(document).on("click", ".amsteam-toggle-lost-password", function () {
				var $loginForm = $("#amsteam-login-form");
				var $lostForm = $("#amsteam-lost-password-form");

				if ($lostForm.attr("hidden")) {
					$loginForm.attr("hidden", "hidden");
					$lostForm.removeAttr("hidden");
					$lostForm.find('[name="user_login"]').trigger("focus");
				} else {
					$lostForm.attr("hidden", "hidden");
					$loginForm.removeAttr("hidden");
					$loginForm.find('[name="user_login"]').trigger("focus");
				}
			});
		},

		runWithCaptcha: function ($form, context, callback) {
			var vars =
				typeof amsteam_account_vars !== "undefined"
					? amsteam_account_vars
					: {};
			var provider = vars.captcha_provider || "none";
			var siteKey = vars.captcha_site_key || "";
			var enabledList = Array.isArray(vars.captcha_contexts)
				? vars.captcha_contexts
				: [];

			if (enabledList.indexOf(context) === -1 || !siteKey) {
				callback("");
				return;
			}

			if (
				provider === "recaptcha_v3" &&
				typeof grecaptcha !== "undefined" &&
				typeof grecaptcha.ready === "function"
			) {
				grecaptcha.ready(function () {
					grecaptcha
						.execute(siteKey, { action: context })
						.then(function (token) {
							callback(token);
						})
						.catch(function () {
							callback("");
						});
				});
				return;
			}

			if (provider === "turnstile" && typeof turnstile !== "undefined") {
				var $tsBox = $form.find(".amsteam-turnstile-holder");
				if (!$tsBox.length) {
					$tsBox = $(
						'<div class="amsteam-turnstile-holder"></div>',
					).appendTo($form);
				}
				$tsBox.empty();
				turnstile.render($tsBox[0], {
					sitekey: siteKey,
					size: "invisible",
					callback: function (token) {
						callback(token);
					},
					"error-callback": function () {
						callback("");
					},
				});
				return;
			}

			callback("");
		},

		sendAuthRequest: function ($form, payload, resetOnSuccess) {
			var vars =
				typeof amsteam_account_vars !== "undefined"
					? amsteam_account_vars
					: {};
			var $btn = $form.find('button[type="submit"]');
			var $feedback = $form.find(".amsteam-form-feedback");

			$form.data("submitting", true);
			$btn.prop("disabled", true).addClass("is-loading");

			$.ajax({
				type: "POST",
				url: vars.ajax_url || "",
				dataType: "json",
				data: payload,
				success: function (res) {
					if (res && res.success) {
						$feedback
							.removeClass("is-error")
							.addClass("is-success")
							.text((res.data && res.data.message) || "Success.");
						if (resetOnSuccess && $form[0]) {
							$form[0].reset();
						}
						if (res.data && res.data.redirect_url) {
							window.location.href = res.data.redirect_url;
						}
					} else {
						var errMsg =
							(res && res.data && res.data.message) ||
							"An error occurred.";
						$feedback
							.removeClass("is-success")
							.addClass("is-error")
							.text(errMsg);
					}
				},
				error: function () {
					$feedback
						.removeClass("is-success")
						.addClass("is-error")
						.text("Network error. Please try again.");
				},
				complete: function () {
					$form.data("submitting", false);
					$btn.prop("disabled", false).removeClass("is-loading");
				},
			});
		},

		bindLoginForm: function () {
			var self = this;

			$(document).on("submit", "#amsteam-login-form", function (e) {
				e.preventDefault();
				var $form = $(this);
				if ($form.data("submitting")) {
					return;
				}

				var vars =
					typeof amsteam_account_vars !== "undefined"
						? amsteam_account_vars
						: {};
				var $feedback = $form.find(".amsteam-form-feedback");
				$feedback.removeClass("is-success is-error").text("");

				var loginVal = $.trim(
					$form.find('[name="user_login"]').val() || "",
				);
				var passVal = $form.find('[name="user_password"]').val() || "";

				if (!loginVal || !passVal) {
					$feedback
						.addClass("is-error")
						.text(
							vars.err_login_required ||
								"Please enter your username or email and password.",
						);
					return;
				}

				self.runWithCaptcha($form, "login", function (token) {
					self.sendAuthRequest(
						$form,
						{
							action: "amsteam_ajax_login",
							nonce:
								$form.find('[name="amsteam_login_nonce"]').val() ||
								"",
							amsteam_website_hp:
								$form.find('[name="amsteam_website_hp"]').val() ||
								"",
							user_login: loginVal,
							user_password: passVal,
							rememberme: $form
								.find('[name="rememberme"]')
								.is(":checked")
								? "1"
								: "0",
							current_url:
								$form.find('[name="current_url"]').val() || "",
							captcha_token: token,
						},
						false,
					);
				});
			});
		},

		bindLostPasswordForm: function () {
			var self = this;

			$(document).on("submit", "#amsteam-lost-password-form", function (e) {
				e.preventDefault();
				var $form = $(this);
				if ($form.data("submitting")) {
					return;
				}

				var $feedback = $form.find(".amsteam-form-feedback");
				$feedback.removeClass("is-success is-error").text("");

				var loginVal = $.trim(
					$form.find('[name="user_login"]').val() || "",
				);
				if (!loginVal) {
					$feedback
						.addClass("is-error")
						.text("Please enter your username or email address.");
					return;
				}

				self.runWithCaptcha($form, "reset_password", function (token) {
					self.sendAuthRequest(
						$form,
						{
							action: "amsteam_ajax_lost_password",
							nonce:
								$form
									.find('[name="amsteam_lost_password_nonce"]')
									.val() || "",
							amsteam_website_hp:
								$form.find('[name="amsteam_website_hp"]').val() ||
								"",
							user_login: loginVal,
							captcha_token: token,
						},
						true,
					);
				});
			});
		},

		bindRegisterForm: function () {
			var self = this;

			$(document).on("submit", ".amsteam-register-form", function (e) {
				e.preventDefault();
				var $form = $(this);
				if ($form.data("submitting")) {
					return;
				}

				var vars =
					typeof amsteam_account_vars !== "undefined"
						? amsteam_account_vars
						: {};
				var $feedback = $form.find(".amsteam-form-feedback");
				$feedback.removeClass("is-success is-error").text("");

				var userVal = $.trim(
					$form.find('[name="user_login"]').val() || "",
				);
				var emailVal = $.trim(
					$form.find('[name="user_email"]').val() || "",
				);
				var $passInput = $form.find('[name="user_password"]');
				var $termsInput = $form.find('[name="agree_terms"]');
				var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

				if (!userVal) {
					$feedback
						.addClass("is-error")
						.text("Please enter a username.");
					return;
				}

				if (!emailRegex.test(emailVal)) {
					$feedback
						.addClass("is-error")
						.text(
							vars.err_email_invalid ||
								"Please enter a valid email address.",
						);
					return;
				}

				if ($passInput.length && ($passInput.val() || "").length < 6) {
					$feedback
						.addClass("is-error")
						.text(
							vars.err_pass_required ||
								"Password must be at least 6 characters long.",
						);
					return;
				}

				if ($termsInput.length && !$termsInput.is(":checked")) {
					$feedback
						.addClass("is-error")
						.text(
							vars.err_terms_required ||
								"You must agree to the Terms & Conditions.",
						);
					return;
				}

				var accountType =
					$form.find('[name="account_type"]:checked').val() ||
					$form.find('input[name="account_type"]').val() ||
					"customer";

				self.runWithCaptcha($form, "register", function (token) {
					self.sendAuthRequest(
						$form,
						{
							action: "amsteam_ajax_register",
							nonce:
								$form
									.find('[name="amsteam_register_nonce"]')
									.val() || "",
							amsteam_website_hp:
								$form.find('[name="amsteam_website_hp"]').val() ||
								"",
							account_type: accountType,
							user_login: userVal,
							user_email: emailVal,
							user_password: $passInput.length
								? $passInput.val()
								: "",
							agree_terms:
								$termsInput.length && $termsInput.is(":checked")
									? "1"
									: "0",
							current_url:
								$form.find('[name="current_url"]').val() || "",
							captcha_token: token,
						},
						true,
					);
				});
			});
		},
	};

	$(document).ready(function () {
		AMSTEAM_ACCOUNT.init();
	});
})(jQuery);
