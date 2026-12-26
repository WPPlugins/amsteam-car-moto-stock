(function ($) {
	"use strict";

	var AMSTEAM_PROFILE = {
		init: function () {
			if (!$(".amsteam-account-wrap").length) {
				return;
			}
			this.bindAvatarUpload();
			this.bindProfileForm();
			this.bindPasswordForm();
			this.bindSavedSearchDelete();
			this.bindMyCarAction();
			this.bindBecomeManager();
		},

		bindAvatarUpload: function () {
			$(document).on("change", "#amsteam-avatar-file-input", function () {
				var fileInput = this;
				if (!fileInput.files || !fileInput.files.length) {
					return;
				}

				var vars =
					typeof amsteam_profile_vars !== "undefined"
						? amsteam_profile_vars
						: {};
				var $form = $("#amsteam-avatar-form");
				var $feedback = $form.find(".amsteam-form-feedback");
				var file = fileInput.files[0];

				$feedback.removeClass("is-success is-error").text("");

				if (file.size > 5 * 1024 * 1024) {
					$feedback
						.addClass("is-error")
						.text(
							vars.err_file_too_large ||
								"Selected image file is too large (max 5 MB).",
						);
					fileInput.value = "";
					return;
				}

				var formData = new FormData();
				formData.append("action", "amsteam_upload_avatar");
				formData.append(
					"nonce",
					$form.find('[name="amsteam_avatar_nonce"]').val() || "",
				);
				formData.append("avatar_file", file);

				$.ajax({
					type: "POST",
					url: vars.ajax_url || "",
					data: formData,
					processData: false,
					contentType: false,
					dataType: "json",
					success: function (res) {
						if (res && res.success && res.data) {
							if (res.data.avatar_url) {
								$("#amsteam-profile-avatar-img").attr(
									"src",
									res.data.avatar_url,
								);
								$(".amsteam-account-user-avatar").attr(
									"src",
									res.data.avatar_url,
								);
							}
							$feedback
								.removeClass("is-error")
								.addClass("is-success")
								.text(
									res.data.message ||
										"Profile photo updated.",
								);
						} else {
							var errMsg =
								(res && res.data && res.data.message) ||
								"Unable to upload photo.";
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
						fileInput.value = "";
					},
				});
			});
		},

		bindProfileForm: function () {
			$(document).on("submit", "#amsteam-profile-form", function (e) {
				e.preventDefault();
				var $form = $(this);
				if ($form.data("submitting")) {
					return;
				}

				var vars =
					typeof amsteam_profile_vars !== "undefined"
						? amsteam_profile_vars
						: {};
				var $btn = $form.find('button[type="submit"]');
				var $feedback = $form.find(".amsteam-form-feedback");
				$feedback.removeClass("is-success is-error").text("");

				var emailVal = $.trim(
					$form.find('[name="user_email"]').val() || "",
				);
				var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
				if (!emailRegex.test(emailVal)) {
					$feedback
						.addClass("is-error")
						.text(
							vars.err_email_invalid ||
								"Please enter a valid email address.",
						);
					return;
				}

				$form.data("submitting", true);
				$btn.prop("disabled", true).addClass("is-loading");

				var payload =
					$form.serialize() +
					"&action=amsteam_update_profile&nonce=" +
					encodeURIComponent(
						$form.find('[name="amsteam_profile_nonce"]').val() || "",
					);

				$.ajax({
					type: "POST",
					url: vars.ajax_url || "",
					dataType: "json",
					data: payload,
					success: function (res) {
						if (res && res.success) {
							var newName = $.trim(
								$form.find('[name="display_name"]').val() || "",
							);
							if (newName) {
								$(".amsteam-account-user-name").text(newName);
							}
							$feedback
								.removeClass("is-error")
								.addClass("is-success")
								.text(
									(res.data && res.data.message) ||
										"Profile updated successfully.",
								);
						} else {
							var errMsg =
								(res && res.data && res.data.message) ||
								"Error updating profile.";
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
			});
		},

		bindPasswordForm: function () {
			$(document).on("submit", "#amsteam-password-form", function (e) {
				e.preventDefault();
				var $form = $(this);
				if ($form.data("submitting")) {
					return;
				}

				var vars =
					typeof amsteam_profile_vars !== "undefined"
						? amsteam_profile_vars
						: {};
				var $btn = $form.find('button[type="submit"]');
				var $feedback = $form.find(".amsteam-form-feedback");
				$feedback.removeClass("is-success is-error").text("");

				var curPass =
					$form.find('[name="current_password"]').val() || "";
				var newPass = $form.find('[name="new_password"]').val() || "";
				var confPass =
					$form.find('[name="confirm_password"]').val() || "";

				if (!curPass || !newPass || !confPass) {
					$feedback
						.addClass("is-error")
						.text("Please fill in all password fields.");
					return;
				}

				if (newPass.length < 6) {
					$feedback
						.addClass("is-error")
						.text(
							vars.err_pass_short ||
								"New password must be at least 6 characters long.",
						);
					return;
				}

				if (newPass !== confPass) {
					$feedback
						.addClass("is-error")
						.text(
							vars.err_pass_mismatch ||
								"New password and confirmation do not match.",
						);
					return;
				}

				$form.data("submitting", true);
				$btn.prop("disabled", true).addClass("is-loading");

				$.ajax({
					type: "POST",
					url: vars.ajax_url || "",
					dataType: "json",
					data: {
						action: "amsteam_change_password",
						nonce:
							$form.find('[name="amsteam_password_nonce"]').val() ||
							"",
						current_password: curPass,
						new_password: newPass,
						confirm_password: confPass,
					},
					success: function (res) {
						if (res && res.success) {
							$form[0].reset();
							$feedback
								.removeClass("is-error")
								.addClass("is-success")
								.text(
									(res.data && res.data.message) ||
										"Password updated successfully.",
								);
						} else {
							var errMsg =
								(res && res.data && res.data.message) ||
								"Unable to update password.";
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
			});
		},

		bindSavedSearchDelete: function () {
			$(document).on("click", ".amsteam-delete-saved-search", function () {
				var $btn = $(this);
				var searchId = parseInt($btn.data("search-id"), 10);
				var nonce = $("#amsteam-delete-saved-search-nonce").val() || "";

				if (!searchId || !nonce || $btn.prop("disabled")) {
					return;
				}

				var vars =
					typeof amsteam_profile_vars !== "undefined"
						? amsteam_profile_vars
						: {};
				var confirmMsg =
					vars.confirm_delete_search || "Delete this saved search?";

				if (!window.confirm(confirmMsg)) {
					return;
				}

				var $row = $btn.closest("tr");
				var $tbody = $row.closest("tbody");
				var $feedback = $(
					".amsteam-account-content > .amsteam-form-feedback",
				);

				$feedback.removeClass("is-success is-error").text("");
				$btn.prop("disabled", true);

				$.ajax({
					type: "POST",
					url: vars.ajax_url || "",
					dataType: "json",
					data: {
						action: "amsteam_delete_saved_search",
						nonce: nonce,
						search_id: searchId,
					},
					success: function (res) {
						if (res && res.success) {
							$feedback
								.removeClass("is-error")
								.addClass("is-success")
								.text(
									(res.data && res.data.message) ||
										"Saved search deleted.",
								);
							$row.fadeOut(200, function () {
								$(this).remove();
								var $count = $(".amsteam-saved-searches-count");
								if ($count.length) {
									var current =
										parseInt(
											$count.text().replace(/\D+/g, ""),
											10,
										) || 0;
									if (current > 0) {
										$count.text(current - 1);
									}
								}
								if (!$tbody.find("tr").length) {
									window.location.reload();
								}
							});
						} else {
							$btn.prop("disabled", false);
							$feedback
								.removeClass("is-success")
								.addClass("is-error")
								.text(
									(res && res.data && res.data.message) ||
										"Unable to delete saved search.",
								);
						}
					},
					error: function () {
						$btn.prop("disabled", false);
						$feedback
							.removeClass("is-success")
							.addClass("is-error")
							.text("Network error. Please try again.");
					},
				});
			});
		},

		bindMyCarAction: function () {
			$(document).on("click", ".amsteam-my-car-action", function () {
				var $btn = $(this);
				var carId = parseInt($btn.data("car-id"), 10);
				var carAction = String($btn.data("car-action") || "");
				var nonce = $("#amsteam-my-car-action-nonce").val() || "";

				if (!carId || !carAction || !nonce || $btn.prop("disabled")) {
					return;
				}

				if (
					"delete" === carAction &&
					!window.confirm("Move this vehicle to trash?")
				) {
					return;
				}

				var vars =
					typeof amsteam_profile_vars !== "undefined"
						? amsteam_profile_vars
						: {};
				var $feedback = $(
					".amsteam-account-content > .amsteam-form-feedback",
				);

				$feedback.removeClass("is-success is-error").text("");
				$btn.prop("disabled", true);

				$.ajax({
					type: "POST",
					url: vars.ajax_url || "",
					dataType: "json",
					data: {
						action: "amsteam_my_car_action",
						nonce: nonce,
						car_id: carId,
						car_action: carAction,
					},
					success: function (res) {
						if (res && res.success) {
							$feedback
								.removeClass("is-error")
								.addClass("is-success")
								.text(
									(res.data && res.data.message) ||
										"Updated successfully.",
								);
							setTimeout(function () {
								window.location.reload();
							}, 400);
						} else {
							$btn.prop("disabled", false);
							$feedback
								.removeClass("is-success")
								.addClass("is-error")
								.text(
									(res && res.data && res.data.message) ||
										"Unable to complete action.",
								);
						}
					},
					error: function () {
						$btn.prop("disabled", false);
						$feedback
							.removeClass("is-success")
							.addClass("is-error")
							.text("Network error. Please try again.");
					},
				});
			});
		},

		bindBecomeManager: function () {
			$(document).on("click", "#amsteam-become-manager-btn", function () {
				var $btn = $(this);
				var nonce = $("#amsteam-become-manager-nonce").val() || "";

				if (!nonce || $btn.prop("disabled")) {
					return;
				}

				if (
					!window.confirm("Upgrade your account to Seller / Manager?")
				) {
					return;
				}

				var vars =
					typeof amsteam_profile_vars !== "undefined"
						? amsteam_profile_vars
						: {};
				var $card = $btn.closest(".amsteam-become-manager-card");
				var $feedback = $card.find(".amsteam-form-feedback");

				$feedback.removeClass("is-success is-error").text("");
				$btn.prop("disabled", true).addClass("is-loading");

				$.ajax({
					type: "POST",
					url: vars.ajax_url || "",
					dataType: "json",
					data: {
						action: "amsteam_become_manager",
						nonce: nonce,
					},
					success: function (res) {
						if (res && res.success) {
							$feedback
								.removeClass("is-error")
								.addClass("is-success")
								.text(
									(res.data && res.data.message) ||
										"Your Seller / Manager profile is now active!",
								);
							setTimeout(function () {
								window.location.reload();
							}, 600);
						} else {
							$btn.prop("disabled", false).removeClass(
								"is-loading",
							);
							$feedback
								.removeClass("is-success")
								.addClass("is-error")
								.text(
									(res && res.data && res.data.message) ||
										"Unable to upgrade account.",
								);
						}
					},
					error: function () {
						$btn.prop("disabled", false).removeClass("is-loading");
						$feedback
							.removeClass("is-success")
							.addClass("is-error")
							.text("Network error. Please try again.");
					},
				});
			});
		},
	};

	$(document).ready(function () {
		AMSTEAM_PROFILE.init();
	});
})(jQuery);
