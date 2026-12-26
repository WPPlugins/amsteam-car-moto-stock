(function ($) {
	"use strict";

	var AMSTEAM_PAYMENT = {
		init: function () {
			if (!$("#amsteam-checkout-form").length) {
				return;
			}
			this.bindGatewayToggle();
			this.bindCheckoutSubmit();
		},

		bindGatewayToggle: function () {
			$(document).on(
				"change",
				'#amsteam-checkout-form input[name="payment_method"]',
				function () {
					var $form = $("#amsteam-checkout-form");
					$form
						.find(".amsteam-gateway-option")
						.removeClass("is-selected");
					$form.find(".amsteam-gateway-desc").attr("hidden", "hidden");

					var $selected = $(this).closest(".amsteam-gateway-option");
					$selected.addClass("is-selected");
					$selected.find(".amsteam-gateway-desc").removeAttr("hidden");
				},
			);
		},

		bindCheckoutSubmit: function () {
			$(document).on("submit", "#amsteam-checkout-form", function (e) {
				e.preventDefault();
				var $form = $(this);
				if ($form.data("submitting")) {
					return;
				}

				var vars =
					typeof amsteam_payment_vars !== "undefined"
						? amsteam_payment_vars
						: {};
				var $feedback = $form.find(".amsteam-form-feedback");
				$feedback.removeClass("is-success is-error").text("");

				var method =
					$form.find('input[name="payment_method"]:checked').val() ||
					"";
				if (!method) {
					$feedback
						.addClass("is-error")
						.text(
							vars.err_method_req ||
								"Please select a payment method.",
						);
					return;
				}

				var $terms = $form.find("#amsteam-checkout-agree-terms");
				if ($terms.length && !$terms.is(":checked")) {
					$feedback
						.addClass("is-error")
						.text(
							vars.err_terms_required ||
								"You must agree to the Payment Terms & Conditions.",
						);
					$terms.trigger("focus");
					return;
				}

				var $btn = $form.find(".amsteam-checkout-submit");
				$form.data("submitting", true);
				$btn.prop("disabled", true).addClass("is-loading");

				$.ajax({
					type: "POST",
					url: vars.ajax_url || "",
					dataType: "json",
					data: {
						action: "amsteam_process_payment",
						nonce:
							$form.find('[name="amsteam_payment_nonce"]').val() ||
							"",
						package_id:
							$form.find('[name="package_id"]').val() || "0",
						car_id: $form.find('[name="car_id"]').val() || "0",
						upgrade: $form.find('[name="upgrade"]').val() || "0",
						payment_method: method,
						agree_terms:
							$terms.length && $terms.is(":checked") ? "1" : "0",
					},
					success: function (res) {
						if (
							res &&
							res.success &&
							res.data &&
							res.data.redirect_url
						) {
							window.location.href = res.data.redirect_url;
							return;
						}
						var errMsg =
							(res && res.data && res.data.message) ||
							"Unable to process payment.";
						$feedback.addClass("is-error").text(errMsg);
						$form.data("submitting", false);
						$btn.prop("disabled", false).removeClass("is-loading");
					},
					error: function () {
						$feedback
							.addClass("is-error")
							.text("Network error. Please try again.");
						$form.data("submitting", false);
						$btn.prop("disabled", false).removeClass("is-loading");
					},
				});
			});
		},
	};

	$(document).ready(function () {
		AMSTEAM_PAYMENT.init();
	});
})(jQuery);
