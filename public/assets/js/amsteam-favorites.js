(function ($) {
	"use strict";

	var AMSTEAM_FAVORITES = {
		cookieName: "amsteam_favorites",
		pending: {},
		queueTimer: null,
		activeRequest: null,

		init: function () {
			this.syncUI();
			this.bindEvents();
		},

		getCookieIds: function () {
			var prefix = this.cookieName + "=";
			var parts = document.cookie.split(";");
			var rawVal = "";

			for (var i = 0; i < parts.length; i++) {
				var item = parts[i].trim();
				if (item.indexOf(prefix) === 0) {
					rawVal = item.substring(prefix.length);
					break;
				}
			}

			if (!rawVal) {
				return [];
			}

			try {
				var parsed = JSON.parse(decodeURIComponent(rawVal));
				if (!Array.isArray(parsed)) {
					return [];
				}
				return parsed
					.map(function (id) {
						return parseInt(id, 10);
					})
					.filter(function (id) {
						return !isNaN(id) && id > 0;
					});
			} catch (e) {
				return [];
			}
		},

		applyIdsToButtons: function (ids) {
			var $buttons = $(".amsteam-toggle-favorite");
			if (!$buttons.length) {
				return;
			}

			$buttons.each(function () {
				var $btn = $(this);
				var carId = parseInt($btn.attr("data-car-id"), 10);
				if (!carId) {
					return;
				}

				var isActive = ids.indexOf(carId) !== -1;
				$btn.toggleClass("is-active", isActive);
				$btn.attr("aria-pressed", isActive ? "true" : "false");

				var $icon = $btn
					.find('.amsteam-icon-heart, span[aria-hidden="true"]')
					.first();
				if ($icon.length) {
					$icon.html(isActive ? "&#9829;" : "&#9825;");
				}
			});
		},

		updateCounters: function (count) {
			var $counters = $(".amsteam-favorites-count");
			if ($counters.length) {
				$counters.text(count);
			}
		},

		syncUI: function () {
			if (
				typeof amsteam_public_vars !== "undefined" &&
				amsteam_public_vars.is_user_logged_in === "1"
			) {
				return;
			}

			var ids = this.getCookieIds();
			this.applyIdsToButtons(ids);
			this.updateCounters(ids.length);
		},

		flushQueue: function () {
			var self = this;
			var items = this.pending;
			var keys = Object.keys(items);

			if (!keys.length || typeof amsteam_public_vars === "undefined") {
				return;
			}

			this.pending = {};

			if (this.activeRequest) {
				this.activeRequest.abort();
			}

			this.activeRequest = $.ajax({
				type: "POST",
				url: amsteam_public_vars.ajax_url,
				dataType: "json",
				data: {
					action: "amsteam_toggle_favorite",
					nonce: amsteam_public_vars.public_nonce,
					items: items,
				},
				success: function (res) {
					if (res && res.success && res.data) {
						self.updateCounters(res.data.count || 0);
					} else if (
						res &&
						res.data &&
						res.data.require_login &&
						res.data.login_url
					) {
						window.location.href = res.data.login_url;
					}
				},
				complete: function () {
					self.activeRequest = null;
					if (Object.keys(self.pending).length) {
						self.flushQueue();
					}
				},
			});
		},

		bindEvents: function () {
			var self = this;

			$(document).on("click", ".amsteam-toggle-favorite", function (e) {
				e.preventDefault();

				var $btn = $(this);
				$btn.trigger("blur");

				if (typeof amsteam_public_vars === "undefined") {
					return;
				}

				var carId = parseInt($btn.attr("data-car-id"), 10);
				if (!carId) {
					return;
				}

				var nextActive = !$btn.hasClass("is-active");
				var $sameCarBtns = $(
					'.amsteam-toggle-favorite[data-car-id="' + carId + '"]',
				);

				$sameCarBtns
					.toggleClass("is-active", nextActive)
					.attr("aria-pressed", nextActive ? "true" : "false");
				$sameCarBtns
					.find('.amsteam-icon-heart, span[aria-hidden="true"]')
					.html(nextActive ? "&#9829;" : "&#9825;");

				var $favCard = $btn.closest(
					".amsteam-favorites-loop .amsteam-car-card",
				);
				if ($favCard.length && !nextActive) {
					var $loop = $favCard.closest(".amsteam-favorites-loop");
					$favCard.fadeOut(200, function () {
						$(this).remove();
						if (!$loop.find(".amsteam-car-card").length) {
							self.flushQueue();
							setTimeout(function () {
								window.location.reload();
							}, 300);
						}
					});
				}

				self.pending[carId] = nextActive ? "1" : "0";

				clearTimeout(self.queueTimer);
				self.queueTimer = setTimeout(function () {
					self.flushQueue();
				}, 350);
			});

			$(document).ajaxSuccess(function (event, xhr, settings) {
				if (
					settings &&
					typeof settings.data === "string" &&
					settings.data.indexOf("amsteam_ajax_search") !== -1
				) {
					self.syncUI();
				}
			});

			window.addEventListener("pagehide", function () {
				if (Object.keys(self.pending).length) {
					clearTimeout(self.queueTimer);
					self.flushQueue();
				}
			});
		},
	};

	window.AMSTEAM_FAVORITES = AMSTEAM_FAVORITES;

	$(document).ready(function () {
		AMSTEAM_FAVORITES.init();
	});
})(jQuery);
