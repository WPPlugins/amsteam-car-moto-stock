(function ($) {
	"use strict";

	function formatLoanMoney(num, vars) {
		var sign = vars.currency_sign || "$";
		var pos = vars.currency_position || "before";
		var thousandSep = vars.thousand_separator || ",";
		var decimalSep = vars.decimal_separator || ".";
		var decimals = parseInt(vars.number_of_decimals, 10) || 0;

		var fixed = num.toFixed(decimals);
		var parts = fixed.split(".");
		parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, thousandSep);
		var formatted = parts.length > 1 ? parts.join(decimalSep) : parts[0];

		if (pos === "after") {
			return formatted + " " + sign;
		}
		if (pos === "before_space") {
			return sign + " " + formatted;
		}
		if (pos === "after_nospace") {
			return formatted + sign;
		}
		return sign + formatted;
	}

	function readFieldNumber($input) {
		var raw = $.trim($input.val() || "");
		if (raw !== "") {
			var parsed = parseFloat(raw.replace(",", "."));
			return isNaN(parsed) ? 0 : parsed;
		}

		var fallback = $input.attr("data-default");
		if (typeof fallback !== "undefined" && fallback !== "") {
			var parsedFallback = parseFloat(fallback);
			return isNaN(parsedFallback) ? 0 : parsedFallback;
		}

		return 0;
	}

	function initLoanCalculatorForm($form, vars) {
		$form.on("submit", function (e) {
			e.preventDefault();

			var price = readFieldNumber($form.find(".amsteam-loan-price"));
			var down = readFieldNumber($form.find(".amsteam-loan-down"));
			var rate = readFieldNumber($form.find(".amsteam-loan-rate"));
			var months = Math.max(
				1,
				Math.round(readFieldNumber($form.find(".amsteam-loan-term"))),
			);

			var principal = Math.max(0, price - down);
			var monthly = 0;

			if (principal > 0 && months > 0) {
				if (rate <= 0) {
					monthly = principal / months;
				} else {
					var monthlyRate = rate / 100 / 12;
					var factor = Math.pow(1 + monthlyRate, months);
					monthly = (principal * monthlyRate * factor) / (factor - 1);
				}
			}

			var totalPayment = monthly * months;
			var totalInterest = Math.max(0, totalPayment - principal);

			$form
				.find(".amsteam-loan-monthly")
				.text(formatLoanMoney(monthly, vars));
			$form
				.find(".amsteam-loan-total-interest")
				.text(formatLoanMoney(totalInterest, vars));
			$form
				.find(".amsteam-loan-total-payment")
				.text(formatLoanMoney(totalPayment, vars));
		});
	}

	$(document).ready(function () {
		var $forms = $(".amsteam-loan-calc-form");
		if (!$forms.length) {
			return;
		}

		var vars =
			typeof amsteam_public_vars !== "undefined" ? amsteam_public_vars : {};

		$forms.each(function () {
			initLoanCalculatorForm($(this), vars);
		});
	});
})(jQuery);
