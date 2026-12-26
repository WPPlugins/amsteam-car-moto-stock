(function ($) {
	"use strict";

	var AMSTEAM_SEARCH = {
		init: function () {
			var $wraps = $(".amsteam-search-wrap");
			if (!$wraps.length) {
				return;
			}

			this.select2Process($wraps);
			this.tabsAndToggleProcess($wraps);
			this.rangeSlidersProcess($wraps);
			this.geolocationProcess($wraps);
			this.locationCascadeProcess($wraps);
			this.ajaxSearchProcess($wraps);
		},

		select2Process: function ($wraps) {
			if (
				typeof amsteam_public_vars !== "undefined" &&
				amsteam_public_vars.enable_filter_location === "1" &&
				$.fn.select2
			) {
				$wraps.find(".amsteam-select2").select2({
					width: "100%",
					dropdownCssClass: "amsteam-select2-dropdown",
				});
			}
		},

		tabsAndToggleProcess: function ($wraps) {
			$wraps.each(function () {
				var $wrap = $(this);
				var $panel = $wrap.find(".amsteam-search-advanced-panel");
				var $toggleBtn = $wrap.find(".amsteam-search-toggle-advanced");

				if ($panel.length && $panel.attr("hidden")) {
					var hasActiveAdvanced = false;
					$panel.find("input, select").each(function () {
						var $el = $(this);
						if ($el.is(":checkbox") || $el.is(":radio")) {
							if ($el.is(":checked")) {
								hasActiveAdvanced = true;
							}
						} else if ($el.hasClass("amsteam-range-min")) {
							var minBound = $el
								.closest(".amsteam-range-slider-wrap")
								.attr("data-min");
							if ($el.val() !== minBound) {
								hasActiveAdvanced = true;
							}
						} else if ($el.hasClass("amsteam-range-max")) {
							var maxBound = $el
								.closest(".amsteam-range-slider-wrap")
								.attr("data-max");
							if ($el.val() !== maxBound) {
								hasActiveAdvanced = true;
							}
						} else if ($el.val() && $el.val() !== "") {
							hasActiveAdvanced = true;
						}
					});

					if (hasActiveAdvanced) {
						$panel.addClass("is-open").removeAttr("hidden");
						$toggleBtn
							.addClass("is-active")
							.attr("aria-expanded", "true");
					}
				}
			});

			$(document).on(
				"click",
				".amsteam-search-toggle-advanced",
				function () {
					var $btn = $(this);
					var $wrap = $btn.closest(".amsteam-search-wrap");
					var $panel = $wrap.find(".amsteam-search-advanced-panel");
					var isOpen = $panel.hasClass("is-open");

					if (isOpen) {
						$panel.removeClass("is-open").attr("hidden", "hidden");
						$btn.removeClass("is-active").attr(
							"aria-expanded",
							"false",
						);
					} else {
						$panel.addClass("is-open").removeAttr("hidden");
						$btn.addClass("is-active").attr(
							"aria-expanded",
							"true",
						);
					}
				},
			);

			$(document).on("click", ".amsteam-status-tab", function () {
				var $tab = $(this);
				var $wrap = $tab.closest(".amsteam-search-wrap");
				var status = $tab.attr("data-status") || "";

				$wrap.find(".amsteam-status-tab").removeClass("is-active");
				$tab.addClass("is-active");

				var $input = $wrap.find(".amsteam-search-status-input");
				if ($input.length) {
					$input.val(status).trigger("change");
				}
			});
		},

		rangeSlidersProcess: function ($wraps) {
			var thousandSep =
				typeof amsteam_public_vars !== "undefined" &&
				amsteam_public_vars.thousand_separator
					? amsteam_public_vars.thousand_separator
					: ",";

			var formatNum = function (val) {
				return String(Math.round(val)).replace(
					/\B(?=(\d{3})+(?!\d))/g,
					thousandSep,
				);
			};

			$wraps.find(".amsteam-range-slider-wrap").each(function () {
				var $box = $(this);
				var $minInput = $box.find(".amsteam-range-min");
				var $maxInput = $box.find(".amsteam-range-max");
				var $minDisp = $box.find(".amsteam-range-min-display");
				var $maxDisp = $box.find(".amsteam-range-max-display");

				var sync = function (source) {
					var minVal = parseFloat($minInput.val()) || 0;
					var maxVal = parseFloat($maxInput.val()) || 0;

					if (minVal > maxVal) {
						if (source === "min") {
							minVal = maxVal;
							$minInput.val(minVal);
						} else {
							maxVal = minVal;
							$maxInput.val(maxVal);
						}
					}

					$minDisp.text(formatNum(minVal));
					$maxDisp.text(formatNum(maxVal));
				};

				$minInput.on("input", function () {
					sync("min");
				});
				$maxInput.on("input", function () {
					sync("max");
				});
			});
		},

		geolocationProcess: function ($wraps) {
			$wraps.on("click", ".amsteam-geo-locate-btn", function () {
				var $btn = $(this);
				var $row = $btn.closest(".amsteam-radius-row");

				if (!navigator.geolocation) {
					return;
				}

				$btn.prop("disabled", true);
				navigator.geolocation.getCurrentPosition(
					function (pos) {
						$row.find(".amsteam-geo-lat").val(
							pos.coords.latitude.toFixed(6),
						);
						$row.find(".amsteam-geo-lng")
							.val(pos.coords.longitude.toFixed(6))
							.trigger("change");
						$btn.addClass("is-active").prop("disabled", false);
					},
					function () {
						$btn.prop("disabled", false);
					},
				);
			});
		},

		locationCascadeProcess: function ($wraps) {
			if (typeof amsteam_public_vars === "undefined") {
				return;
			}

			var ajaxUrl = amsteam_public_vars.ajax_url;
			var nonce = amsteam_public_vars.location_nonce;

			$wraps.each(function () {
				var $wrap = $(this);
				var $country = $wrap.find('[name="car_country"]');
				var $state = $wrap.find('[name="car_state"]');
				var $city = $wrap.find('[name="car_city"]');
				var $neighborhood = $wrap.find('[name="car_neighborhood"]');

				if ($country.length && $state.length) {
					$country.on("change", function () {
						var countryVal = $(this).val();
						if (!countryVal) {
							$state
								.html(
									'<option value="">All Province / State</option>',
								)
								.val("")
								.trigger("change");
							return;
						}
						$.post(
							ajaxUrl,
							{
								action: "amsteam_get_states_by_country_ajax",
								nonce: nonce,
								country: countryVal,
								type: 1,
								is_slug: "1",
							},
							function (res) {
								if (
									res &&
									res.success &&
									res.data &&
									res.data.html
								) {
									$state
										.html(res.data.html)
										.trigger("change");
								}
							},
						);
					});
				}

				if ($state.length && $city.length) {
					$state.on("change", function () {
						var stateVal = $(this).val();
						if (!stateVal) {
							$city
								.html(
									'<option value="">All City / Town</option>',
								)
								.val("")
								.trigger("change");
							return;
						}
						$.post(
							ajaxUrl,
							{
								action: "amsteam_get_cities_by_state_ajax",
								nonce: nonce,
								state: stateVal,
								type: 1,
								is_slug: "1",
							},
							function (res) {
								if (
									res &&
									res.success &&
									res.data &&
									res.data.html
								) {
									$city.html(res.data.html).trigger("change");
								}
							},
						);
					});
				}

				if ($city.length && $neighborhood.length) {
					$city.on("change", function () {
						var cityVal = $(this).val();
						if (!cityVal) {
							$neighborhood
								.html(
									'<option value="">All Neighborhood</option>',
								)
								.val("");
							return;
						}
						$.post(
							ajaxUrl,
							{
								action: "amsteam_get_neighborhoods_by_city_ajax",
								nonce: nonce,
								city: cityVal,
								type: 1,
								is_slug: "1",
							},
							function (res) {
								if (
									res &&
									res.success &&
									res.data &&
									res.data.html
								) {
									$neighborhood.html(res.data.html);
								}
							},
						);
					});
				}
			});
		},

		scrollToResults: function ($loop) {
			var $target = $(".amsteam-archive-toolbar").first();
			if (!$target.length) {
				$target = $loop;
			}
			if (!$target.length) {
				return;
			}

			var rect = $target[0].getBoundingClientRect();
			var scrollTop =
				window.pageYOffset || document.documentElement.scrollTop || 0;
			var offsetTop = Math.max(0, rect.top + scrollTop - 150);

			window.scrollTo({
				top: offsetTop,
				behavior: "smooth",
			});
		},

		ajaxSearchProcess: function ($wraps) {
			if (typeof amsteam_public_vars === "undefined") {
				return;
			}

			var self = this;
			var ajaxUrl = amsteam_public_vars.ajax_url;
			var nonce = amsteam_public_vars.public_nonce;
			var debounceTimer = null;
			var activeXhr = null;

			var runAjaxSearch = function ($wrap, paged, shouldScroll) {
				var $form = $wrap.find(".amsteam-search-form");
				var $loop = $(".amsteam-cars-loop").first();
				if (!$form.length || !$loop.length) {
					return;
				}

				var $submitBtn = $form.find('button[type="submit"]');
				var sortVal = $("#amsteam-archive-sortby").val() || "";
				var serialized = $form.serialize();
				if (sortVal) {
					serialized += "&sortby=" + encodeURIComponent(sortVal);
				}

				if (window.history && window.history.replaceState) {
					var baseUrl =
						$form.attr("action") || window.location.pathname;
					var newUrl = serialized
						? baseUrl + "?" + serialized
						: baseUrl;
					window.history.replaceState(null, "", newUrl);
				}

				var payload =
					serialized +
					"&action=amsteam_ajax_search" +
					"&nonce=" +
					encodeURIComponent(nonce) +
					"&paged=" +
					encodeURIComponent(paged || 1);

				if (activeXhr && activeXhr.readyState !== 4) {
					activeXhr.abort();
				}

				$loop.addClass("is-loading");
				$submitBtn.addClass("is-loading").prop("disabled", true);

				activeXhr = $.ajax({
					type: "POST",
					url: ajaxUrl,
					dataType: "json",
					data: payload,
					success: function (res) {
						if (res && res.success && res.data) {
							$loop.html(res.data.items_html);
							if (typeof res.data.count_html === "string") {
								$(".amsteam-archive-count").html(
									res.data.count_html,
								);
							}
							var $pagination = $(".amsteam-pagination");
							if ($pagination.length) {
								$pagination.replaceWith(
									res.data.pagination_html || "",
								);
							} else if (res.data.pagination_html) {
								$loop.after(res.data.pagination_html);
							}

							if (shouldScroll) {
								self.scrollToResults($loop);
							}
						}
					},
					complete: function () {
						$loop.removeClass("is-loading");
						$submitBtn
							.removeClass("is-loading")
							.prop("disabled", false);
					},
				});
			};

			$wraps.each(function () {
				var $wrap = $(this);
				if ($wrap.attr("data-ajax-search") !== "1") {
					return;
				}

				var $form = $wrap.find(".amsteam-search-form");

				$form.on("submit", function (e) {
					e.preventDefault();
					clearTimeout(debounceTimer);
					runAjaxSearch($wrap, 1, true);
				});

				$form.on(
					"change",
					'select, input[type="checkbox"], input[type="range"], .amsteam-search-status-input, .amsteam-geo-lng',
					function () {
						clearTimeout(debounceTimer);
						debounceTimer = setTimeout(function () {
							runAjaxSearch($wrap, 1, false);
						}, 250);
					},
				);

				$form.on(
					"input",
					'input[type="text"], input[type="number"]',
					function () {
						clearTimeout(debounceTimer);
						debounceTimer = setTimeout(function () {
							runAjaxSearch($wrap, 1, false);
						}, 450);
					},
				);
			});

			$(document).on(
				"change",
				".amsteam-archive-sort-form #amsteam-archive-sortby",
				function () {
					var $ajaxWrap = $(
						'.amsteam-search-wrap[data-ajax-search="1"]',
					).first();
					if ($ajaxWrap.length && $(".amsteam-cars-loop").length) {
						clearTimeout(debounceTimer);
						runAjaxSearch($ajaxWrap, 1, false);
					}
				},
			);

			$(document).on(
				"click",
				'.amsteam-search-wrap[data-ajax-search="1"] ~ .amsteam-pagination a.page-numbers',
				function (e) {
					var $wrap = $(
						'.amsteam-search-wrap[data-ajax-search="1"]',
					).first();
					if (!$wrap.length) {
						return;
					}
					e.preventDefault();
					var href = $(this).attr("href") || "";
					var match = href.match(/paged=(\d+)|\/page\/(\d+)/);
					var pageNum = match
						? parseInt(match[1] || match[2], 10)
						: 1;
					runAjaxSearch($wrap, pageNum || 1, true);
				},
			);
		},
	};

	$(document).ready(function () {
		AMSTEAM_SEARCH.init();
	});
})(jQuery);
