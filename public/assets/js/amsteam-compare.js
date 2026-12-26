(function ($) {
	"use strict";

	var AMSTEAM_COMPARE = {
		cookieName: "amsteam_compare",
		ids: [],
		maxItems: 4,
		pending: {},
		queueTimer: null,
		activeRequest: null,
		toastTimer: null,

		init: function () {
			if (typeof amsteam_public_vars !== "undefined") {
				this.maxItems = parseInt(amsteam_public_vars.max_compare, 10) || 4;
			}

			var cookieIds = this.getCookieIds();
			if (cookieIds.length) {
				this.ids = cookieIds;
			} else if (
				typeof amsteam_public_vars !== "undefined" &&
				Array.isArray(amsteam_public_vars.compare_ids)
			) {
				this.ids = amsteam_public_vars.compare_ids
					.map(function (id) {
						return parseInt(id, 10);
					})
					.filter(function (id) {
						return !isNaN(id) && id > 0;
					});
			}

			this.syncButtons();
			this.renderBar(null);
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

		syncButtons: function () {
			var self = this;
			var $buttons = $(".amsteam-toggle-compare");
			if (!$buttons.length) {
				return;
			}

			$buttons.each(function () {
				var $btn = $(this);
				var carId = parseInt($btn.attr("data-car-id"), 10);
				if (!carId) {
					return;
				}

				var isActive = self.ids.indexOf(carId) !== -1;
				$btn.toggleClass("is-active", isActive).attr(
					"aria-pressed",
					isActive ? "true" : "false",
				);
			});
		},

		showToast: function (message) {
			var $toast = $("#amsteam-compare-toast");
			if (!$toast.length || !message) {
				return;
			}
			clearTimeout(this.toastTimer);
			$toast.text(message).removeAttr("hidden");
			this.toastTimer = setTimeout(function () {
				$toast.attr("hidden", "hidden");
			}, 3000);
		},

		extractCardPreview: function (carId, $trigger) {
			if (!$trigger || !$trigger.length) {
				return null;
			}

			var $card = $trigger.closest(".amsteam-car-card");
			if ($card.length) {
				return {
					id: carId,
					title: $card.find(".amsteam-car-card-title a").text().trim(),
					url:
						$card.find(".amsteam-car-card-title a").attr("href") ||
						"#",
					thumb:
						$card.find(".amsteam-car-card-thumb img").attr("src") ||
						"",
					price: $card.find(".amsteam-car-card-price").text().trim(),
				};
			}

			var $single = $trigger.closest(".amsteam-single-car-wrap");
			if ($single.length) {
				return {
					id: carId,
					title: $single.find(".amsteam-single-title").text().trim(),
					url: window.location.href,
					thumb:
						$single
							.find(
								".amsteam-car-gallery-main img, .amsteam-car-gallery-placeholder img",
							)
							.first()
							.attr("src") || "",
					price: $single
						.find(".amsteam-single-header-price")
						.text()
						.trim(),
				};
			}

			return null;
		},

		buildBarItemHtml: function (item) {
			var $el = $("<div>", {
				class: "amsteam-compare-bar-item",
				"data-car-id": item.id,
			});

			var $thumbLink = $("<a>", {
				href: item.url,
				class: "amsteam-compare-bar-thumb",
			}).append($("<img>", { src: item.thumb, alt: item.title }));

			var $meta = $("<div>", { class: "amsteam-compare-bar-meta" }).append(
				$("<a>", {
					href: item.url,
					class: "amsteam-compare-bar-title",
				}).text(item.title),
			);

			if (item.price) {
				$meta.append(
					$("<span>", { class: "amsteam-compare-bar-price" }).text(
						item.price,
					),
				);
			}

			var $removeBtn = $("<button>", {
				type: "button",
				class: "amsteam-compare-bar-remove",
				"data-car-id": item.id,
				html: "&times;",
			});

			$el.append($thumbLink, $meta, $removeBtn);
			return $el;
		},

		renderBar: function (items) {
			var $bar = $("#amsteam-compare-bar");
			if (!$bar.length) {
				return;
			}

			var $list = $bar.find(".amsteam-compare-bar-items");
			if (Array.isArray(items)) {
				$list.empty();
				var self = this;
				items.forEach(function (item) {
					$list.append(self.buildBarItemHtml(item));
				});
			}

			var count = this.ids.length;
			$bar.find(".amsteam-compare-current-count").text(count);
			$bar.toggleClass("is-empty", count === 0).attr(
				"aria-hidden",
				count === 0 ? "true" : "false",
			);
		},

		saveCookieIds: function () {
			var expires = new Date();
			if (this.ids.length) {
				expires.setTime(expires.getTime() + 30 * 24 * 60 * 60 * 1000);
				document.cookie =
					this.cookieName +
					"=" +
					encodeURIComponent(JSON.stringify(this.ids)) +
					"; expires=" +
					expires.toUTCString() +
					"; path=/; SameSite=Lax";
			} else {
				expires.setTime(expires.getTime() - 3600 * 1000);
				document.cookie =
					this.cookieName +
					"=; expires=" +
					expires.toUTCString() +
					"; path=/; SameSite=Lax";
			}
		},

		flushQueue: function () {
			var self = this;
			if (typeof amsteam_public_vars === "undefined") {
				return;
			}

			if (this.activeRequest) {
				this.activeRequest.abort();
			}

			this.activeRequest = $.ajax({
				type: "POST",
				url: amsteam_public_vars.ajax_url,
				dataType: "json",
				data: {
					action: "amsteam_toggle_compare",
					nonce: amsteam_public_vars.public_nonce,
					ids: self.ids,
				},
				complete: function () {
					self.activeRequest = null;
				},
			});
		},

		toggleVehicle: function (carId, $trigger) {
			var self = this;
			var idx = self.ids.indexOf(carId);
			var $bar = $("#amsteam-compare-bar");
			var nextActive = idx === -1;

			if (!nextActive) {
				self.ids.splice(idx, 1);
				$bar.find(
					'.amsteam-compare-bar-item[data-car-id="' + carId + '"]',
				).remove();
			} else {
				if (self.ids.length >= self.maxItems) {
					var limitMsg =
						typeof amsteam_public_vars !== "undefined" &&
						amsteam_public_vars.compare_limit_msg
							? amsteam_public_vars.compare_limit_msg
							: "Maximum number of vehicles for comparison reached.";
					self.showToast(limitMsg);
					return;
				}
				self.ids.push(carId);
				if ($bar.length) {
					var preview = self.extractCardPreview(carId, $trigger);
					if (preview) {
						$bar.find(".amsteam-compare-bar-items").append(
							self.buildBarItemHtml(preview),
						);
					}
				}
			}

			self.saveCookieIds();
			self.syncButtons();
			self.renderBar(null);

			clearTimeout(self.queueTimer);
			self.queueTimer = setTimeout(function () {
				self.flushQueue();
			}, 300);
		},

		clearAll: function () {
			var self = this;
			clearTimeout(self.queueTimer);
			if (self.activeRequest) {
				self.activeRequest.abort();
				self.activeRequest = null;
			}

			self.ids = [];
			self.saveCookieIds();
			self.syncButtons();
			self.renderBar([]);

			if (typeof amsteam_public_vars !== "undefined") {
				$.post(amsteam_public_vars.ajax_url, {
					action: "amsteam_clear_compare",
					nonce: amsteam_public_vars.public_nonce,
				});
			}
		},

		bindEvents: function () {
			var self = this;

			$(document).on("click", ".amsteam-toggle-compare", function (e) {
				e.preventDefault();
				var $btn = $(this);
				$btn.trigger("blur");

				var carId = parseInt($btn.attr("data-car-id"), 10);
				if (carId > 0) {
					self.toggleVehicle(carId, $btn);
				}
			});

			$(document).on("click", ".amsteam-compare-bar-remove", function (e) {
				e.preventDefault();
				var carId = parseInt($(this).attr("data-car-id"), 10);
				if (carId > 0) {
					self.toggleVehicle(carId, null);
				}
			});

			$(document).on("click", ".amsteam-compare-clear-btn", function (e) {
				e.preventDefault();
				self.clearAll();
			});

			// Remove column directly on the comparison table page.
			$(document).on("click", ".amsteam-compare-remove-col", function (e) {
				e.preventDefault();
				var carId = parseInt($(this).attr("data-car-id"), 10);
				if (!carId) {
					return;
				}
				self.toggleVehicle(carId, null);
				$('[data-compare-col="' + carId + '"]').remove();

				if ($(".amsteam-compare-vehicle-col").length === 0) {
					window.location.reload();
				}
			});

			// Toggle "Differences Only" mode on comparison table.
			$(document).on("change", ".amsteam-diff-only-checkbox", function () {
				var isChecked = $(this).is(":checked");
				$(".amsteam-compare-table").toggleClass("is-diff-only", isChecked);
			});

			// Re-sync button states after AJAX search updates the catalog grid.
			$(document).ajaxSuccess(function (event, xhr, settings) {
				if (
					settings &&
					typeof settings.data === "string" &&
					settings.data.indexOf("amsteam_ajax_search") !== -1
				) {
					self.syncButtons();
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

	window.AMSTEAM_COMPARE = AMSTEAM_COMPARE;

	$(document).ready(function () {
		AMSTEAM_COMPARE.init();
	});
})(jQuery);
