(function ($) {
	"use strict";

	var AMSTEAM_SAVE_SEARCH = {
		$activeSearchForm: null,
		cachedFilterTitle: "",

		init: function () {
			if (!$("#amsteam-save-search-modal").length) {
				return;
			}
			this.bindEvents();
		},

		collectActiveFilters: function ($searchForm) {
			var filters = {};
			var labelParts = [];

			if (!$searchForm || !$searchForm.length) {
				return { filters: filters, title: "" };
			}

			var kw = $.trim($searchForm.find('[name="keyword"]').val() || "");
			if (kw !== "") {
				filters.keyword = kw;
				labelParts.push(kw);
			}

			var singleSelects = [
				"car_status",
				"car_type",
				"car_make",
				"car_body",
				"car_label",
				"car_country",
				"car_state",
				"car_city",
				"car_neighborhood",
				"transmission",
				"fuel",
				"drive_type",
				"condition",
			];

			singleSelects.forEach(function (name) {
				var $field = $searchForm.find('[name="' + name + '"]');
				if (!$field.length) {
					return;
				}
				var val = $.trim($field.val() || "");
				if (val === "") {
					return;
				}
				filters[name] = val;

				if ($field.is("select")) {
					var optText = $field
						.find("option:selected")
						.text()
						.replace(/^[—\-\s]+/, "")
						.trim();
					if (optText) {
						labelParts.push(optText);
					}
				} else if (name === "car_status") {
					var tabText = $searchForm
						.closest(".amsteam-search-wrap")
						.find(".amsteam-status-tab.is-active")
						.text()
						.trim();
					if (tabText) {
						labelParts.push(tabText);
					}
				}
			});

			// Price range
			var $priceWrap = $searchForm.find(".amsteam-search-field-price");
			if ($priceWrap.length) {
				var $sliderBox = $priceWrap.find(".amsteam-range-slider-wrap");
				var minP = $priceWrap.find('[name="min_price"]').val();
				var maxP = $priceWrap.find('[name="max_price"]').val();
				if ($sliderBox.length) {
					var bMinP = parseFloat($sliderBox.attr("data-min")) || 0;
					var bMaxP = parseFloat($sliderBox.attr("data-max")) || 0;
					if (parseFloat(minP) > bMinP) {
						filters.min_price = minP;
					}
					if (parseFloat(maxP) < bMaxP) {
						filters.max_price = maxP;
					}
				} else {
					if (minP !== "") {
						filters.min_price = minP;
					}
					if (maxP !== "") {
						filters.max_price = maxP;
					}
				}
				if (filters.min_price || filters.max_price) {
					var unitP =
						typeof amsteam_public_vars !== "undefined" &&
						amsteam_public_vars.currency_sign
							? amsteam_public_vars.currency_sign
							: "$";
					labelParts.push(
						(filters.min_price || "0") +
							"–" +
							(filters.max_price || "∞") +
							" " +
							unitP,
					);
				}
			}

			// Year range
			var minY = $searchForm.find('[name="min_year"]').val() || "";
			var maxY = $searchForm.find('[name="max_year"]').val() || "";
			if (minY !== "") {
				filters.min_year = minY;
			}
			if (maxY !== "") {
				filters.max_year = maxY;
			}
			if (minY !== "" || maxY !== "") {
				labelParts.push((minY || "...") + "–" + (maxY || "..."));
			}

			// Mileage range
			var $mileWrap = $searchForm.find(".amsteam-search-field-mileage");
			if ($mileWrap.length) {
				var $mSlider = $mileWrap.find(".amsteam-range-slider-wrap");
				var minM = $mileWrap.find('[name="min_mileage"]').val();
				var maxM = $mileWrap.find('[name="max_mileage"]').val();
				if ($mSlider.length) {
					var bMinM = parseFloat($mSlider.attr("data-min")) || 0;
					var bMaxM = parseFloat($mSlider.attr("data-max")) || 0;
					if (parseFloat(minM) > bMinM) {
						filters.min_mileage = minM;
					}
					if (parseFloat(maxM) < bMaxM) {
						filters.max_mileage = maxM;
					}
				} else {
					if (minM !== "") {
						filters.min_mileage = minM;
					}
					if (maxM !== "") {
						filters.max_mileage = maxM;
					}
				}
				if (filters.min_mileage || filters.max_mileage) {
					labelParts.push(
						(filters.min_mileage || "0") +
							"–" +
							(filters.max_mileage || "∞"),
					);
				}
			}

			// Radius
			var rad = $searchForm.find('[name="radius"]').val() || "";
			var lat = $searchForm.find('[name="lat"]').val() || "";
			var lng = $searchForm.find('[name="lng"]').val() || "";
			if (rad !== "" && lat !== "" && lng !== "") {
				filters.radius = rad;
				filters.lat = lat;
				filters.lng = lng;
				labelParts.push(rad + " km/mi");
			}

			// Features checkboxes
			var featureIds = [];
			$searchForm
				.find('[name="car_features[]"]:checked')
				.each(function () {
					featureIds.push($(this).val());
				});
			if (featureIds.length) {
				filters.car_features = featureIds;
				labelParts.push("+" + featureIds.length + " features");
			}

			// Custom fields (cf_*)
			$searchForm.find('[name^="cf_"]').each(function () {
				var $cf = $(this);
				var cfName = $cf.attr("name");
				var cfVal = $.trim($cf.val() || "");
				if (cfVal !== "") {
					filters[cfName] = cfVal;
					labelParts.push(cfVal);
				}
			});

			return {
				filters: filters,
				title: labelParts.slice(0, 4).join(" • "),
			};
		},

		showInlineNotice: function ($searchForm, message) {
			$searchForm.find(".amsteam-save-search-inline-notice").remove();
			var $notice = $("<div>", {
				class: "amsteam-save-search-inline-notice",
				role: "alert",
			}).text(message);
			$searchForm.find(".amsteam-search-footer-actions").after($notice);
			setTimeout(function () {
				$notice.fadeOut(250, function () {
					$(this).remove();
				});
			}, 4500);
		},

		openModal: function ($searchForm) {
			var $modal = $("#amsteam-save-search-modal");
			var $form = $("#amsteam-save-search-form");
			var $feedback = $form.find(".amsteam-form-feedback");

			this.$activeSearchForm = $searchForm;
			$feedback.removeClass("is-success is-error").text("");

			var collected = this.collectActiveFilters($searchForm);
			var hasFilters = Object.keys(collected.filters).length > 0;
			var allNewTitle =
				typeof amsteam_save_search_vars !== "undefined" &&
				amsteam_save_search_vars.all_new_title
					? amsteam_save_search_vars.all_new_title
					: "All New Arrivals";

			this.cachedFilterTitle = collected.title;

			$form.find("#amsteam-ss-subscribe-all").prop("checked", !hasFilters);
			$form
				.find("#amsteam-ss-title")
				.val(hasFilters ? collected.title : allNewTitle);

			$modal.removeAttr("hidden");
			$form.find("#amsteam-ss-email").trigger("focus");
		},

		closeModal: function () {
			$("#amsteam-save-search-modal").attr("hidden", "hidden");
		},

		submitForm: function ($form, captchaToken) {
			var self = this;
			var $btn = $form.find('button[type="submit"]');
			var $feedback = $form.find(".amsteam-form-feedback");
			var subscribeAll = $form
				.find("#amsteam-ss-subscribe-all")
				.is(":checked");
			var collected = this.collectActiveFilters(this.$activeSearchForm);

			$form.data("submitting", true);
			$btn.prop("disabled", true).addClass("is-loading");

			var payload = {
				action: "amsteam_save_search",
				nonce:
					$form.find('[name="amsteam_save_search_nonce"]').val() || "",
				amsteam_website_hp:
					$form.find('[name="amsteam_website_hp"]').val() || "",
				title: $.trim($form.find('[name="title"]').val() || ""),
				email: $.trim($form.find('[name="email"]').val() || ""),
				subscribe_all: subscribeAll ? "1" : "0",
				filters: subscribeAll ? {} : collected.filters,
				search_url: window.location.href,
				captcha_token: captchaToken || "",
			};

			$.ajax({
				type: "POST",
				url: amsteam_save_search_vars.ajax_url,
				dataType: "json",
				data: payload,
				success: function (res) {
					if (res && res.success) {
						$feedback
							.removeClass("is-error")
							.addClass("is-success")
							.text(
								(res.data && res.data.message) ||
									"Search saved successfully.",
							);
						setTimeout(function () {
							self.closeModal();
						}, 3500);
					} else {
						var errMsg =
							(res && res.data && res.data.message) ||
							"Unable to save search.";
						$feedback
							.removeClass("is-success")
							.addClass("is-error")
							.text(errMsg);
						if (res && res.data && res.data.field) {
							$form
								.find('[name="' + res.data.field + '"]')
								.trigger("focus");
						}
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

		bindEvents: function () {
			var self = this;

			$(document).on("click", ".amsteam-open-save-search-btn", function (e) {
				e.preventDefault();
				var $searchForm = $(this).closest(".amsteam-search-form");
				var collected = self.collectActiveFilters($searchForm);

				if (Object.keys(collected.filters).length === 0) {
					var emptyMsg =
						typeof amsteam_save_search_vars !== "undefined" &&
						amsteam_save_search_vars.err_empty_filters
							? amsteam_save_search_vars.err_empty_filters
							: "Please select at least one filter before saving your search.";
					self.showInlineNotice($searchForm, emptyMsg);
					return;
				}

				$searchForm.find(".amsteam-save-search-inline-notice").remove();
				self.openModal($searchForm);
			});

			$(document).on("click", "[data-amsteam-modal-close]", function (e) {
				e.preventDefault();
				self.closeModal();
			});

			$(document).on("keydown", function (e) {
				if (
					e.key === "Escape" &&
					!$("#amsteam-save-search-modal").attr("hidden")
				) {
					self.closeModal();
				}
			});

			$(document).on("change", "#amsteam-ss-subscribe-all", function () {
				var isAll = $(this).is(":checked");
				var $titleInput = $("#amsteam-ss-title");
				var allNewTitle =
					typeof amsteam_save_search_vars !== "undefined" &&
					amsteam_save_search_vars.all_new_title
						? amsteam_save_search_vars.all_new_title
						: "All New Arrivals";

				if (isAll) {
					$titleInput.val(allNewTitle);
				} else if (self.cachedFilterTitle) {
					$titleInput.val(self.cachedFilterTitle);
				}
			});

			$(document).on("submit", "#amsteam-save-search-form", function (e) {
				e.preventDefault();
				var $form = $(this);
				if ($form.data("submitting")) {
					return;
				}

				var $feedback = $form.find(".amsteam-form-feedback");
				$feedback.removeClass("is-success is-error").text("");

				var emailVal = $.trim($form.find("#amsteam-ss-email").val() || "");
				var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

				if (!emailRegex.test(emailVal)) {
					var emailErr =
						typeof amsteam_save_search_vars !== "undefined" &&
						amsteam_save_search_vars.err_email_invalid
							? amsteam_save_search_vars.err_email_invalid
							: "Please enter a valid email address.";
					$feedback.addClass("is-error").text(emailErr);
					$form.find("#amsteam-ss-email").trigger("focus");
					return;
				}

				var vars =
					typeof amsteam_save_search_vars !== "undefined"
						? amsteam_save_search_vars
						: {};
				var provider = vars.captcha_provider || "none";
				var siteKey = vars.captcha_site_key || "";

				if (
					provider === "recaptcha_v3" &&
					siteKey &&
					typeof grecaptcha !== "undefined" &&
					typeof grecaptcha.ready === "function"
				) {
					grecaptcha.ready(function () {
						grecaptcha
							.execute(siteKey, { action: "save_search" })
							.then(function (token) {
								self.submitForm($form, token);
							})
							.catch(function () {
								self.submitForm($form, "");
							});
					});
					return;
				}

				if (
					provider === "turnstile" &&
					siteKey &&
					typeof turnstile !== "undefined"
				) {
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
							self.submitForm($form, token);
						},
						"error-callback": function () {
							self.submitForm($form, "");
						},
					});
					return;
				}

				self.submitForm($form, "");
			});
		},
	};

	$(document).ready(function () {
		AMSTEAM_SAVE_SEARCH.init();
	});
})(jQuery);
