(function ($) {
	"use strict";

	var AMSTEAM_OPTIONS = {
		init: function () {
			this.optionsPanelProcess();
		},

		optionsPanelProcess: function () {
			var $wrap = $(".amsteam-options-wrap");
			if (!$wrap.length) {
				return;
			}

			var vars =
				typeof amsteam_options_vars !== "undefined"
					? amsteam_options_vars
					: {};
			var ajaxUrl = vars.ajax_url || "";
			var nonce = vars.nonce || "";
			var optionName = vars.option_name || "amsteam_options";
			var unsavedText =
				vars.unsaved_msg ||
				"Settings have been modified. Save your changes.";
			var errorText =
				vars.error_msg ||
				"An unexpected error occurred. Please try again.";

			var $form = $("#amsteam-options-form");
			var $navItems = $wrap.find(".amsteam-opt-nav-item");
			var $panels = $wrap.find(".amsteam-opt-panel");
			var $searchInput = $("#amsteam-opt-search-input");
			var $noResults = $("#amsteam-opt-no-results");
			var $stickyBar = $("#amsteam-opt-sticky-bar");
			var $saveBtn = $("#amsteam-opt-save-btn");
			var $activeTabInput = $("#amsteam-active-tab-input");
			var $exportTextarea = $("#amsteam-export-json");
			var $importTextarea = $("#amsteam-import-json");
			var isDirty = false;
			var idleTimer = null;

			window.addEventListener("beforeunload", function (e) {
				if (isDirty) {
					e.preventDefault();
					e.returnValue = "";
				}
			});

			var setBarState = function (state, message) {
				clearTimeout(idleTimer);
				var iconMap = {
					unsaved: "dashicons-warning",
					success: "dashicons-yes-alt",
					error: "dashicons-dismiss",
				};

				$stickyBar
					.removeClass("is-idle is-unsaved is-success is-error")
					.addClass("is-" + state);

				var $icon = $stickyBar.find(".dashicons");
				var $text = $stickyBar.find(".amsteam-opt-status-text");

				if (state === "idle") {
					$icon.addClass("hidden");
					$text.text("");
				} else {
					$icon
						.removeClass(
							"hidden dashicons-info-outline dashicons-warning dashicons-yes-alt dashicons-dismiss",
						)
						.addClass(iconMap[state] || "dashicons-warning");
					$text.text(message);
				}

				if (state === "unsaved") {
					isDirty = true;
				} else if (state === "success" || state === "idle") {
					isDirty = false;
				}

				if (state === "success") {
					idleTimer = setTimeout(function () {
						if (!isDirty) {
							setBarState("idle", "");
						}
					}, 3500);
				}
			};

			var syncFormFields = function (options, jsonString) {
				if (typeof jsonString === "string" && $exportTextarea.length) {
					$exportTextarea.val(jsonString);
				}

				if (!options || typeof options !== "object") {
					return;
				}

				$.each(options, function (key, val) {
					var fieldName = optionName + "[" + key + "]";
					var $inputs = $form.find('[name="' + fieldName + '"]');

					if (!$inputs.length) {
						return;
					}

					var strVal =
						val === null || typeof val === "undefined"
							? ""
							: String(val);

					if ($inputs.is(":radio")) {
						$inputs.prop("checked", false);
						$inputs
							.filter('[value="' + strVal + '"]')
							.prop("checked", true);
					} else if ($inputs.is(":checkbox")) {
						$inputs.prop(
							"checked",
							strVal === "1" || strVal === "true",
						);
					} else {
						$inputs.val(strVal);
						if ($inputs.hasClass("amsteam-opt-image-id")) {
							var $imgWrap = $inputs.closest(
								".amsteam-opt-image-wrap",
							);
							var defUrl =
								$imgWrap.attr("data-default-url") || "";
							if (!strVal || strVal === "0") {
								$imgWrap
									.find(".amsteam-opt-image-url")
									.val(defUrl);
								if (defUrl) {
									$imgWrap
										.find(".amsteam-opt-image-preview")
										.html(
											$("<img>", {
												src: defUrl,
												alt: "",
											}),
										);
								} else {
									$imgWrap
										.find(".amsteam-opt-image-preview")
										.empty();
								}
							}
						}
					}
				});

				updateDependentRows();
			};

			var getControllerValue = function (depField) {
				var $radio = $wrap.find(
					'input[type="radio"][name="' +
						optionName +
						"[" +
						depField +
						']"]:checked',
				);
				if ($radio.length) {
					return String($radio.val());
				}
				var $byId = $("#amsteam_opt_" + depField);
				if ($byId.length && !$byId.is(":radio")) {
					if ($byId.is(":checkbox")) {
						return $byId.is(":checked") ? "1" : "0";
					}
					return String($byId.val());
				}
				return "";
			};

			var isRowConditionMet = function ($row) {
				var depField = $row.attr("data-dep-field");
				if (!depField) {
					return true;
				}

				var $parentRow = $wrap.find(
					'.amsteam-opt-row[data-field-id="' + depField + '"]',
				);
				if (
					$parentRow.length &&
					$parentRow.attr("data-dep-field") &&
					!isRowConditionMet($parentRow)
				) {
					return false;
				}

				var depRaw = $row.attr("data-dep-value");
				var currentVal = getControllerValue(depField);

				if (depRaw && depRaw.charAt(0) === "[") {
					try {
						var allowedList = JSON.parse(depRaw);
						return (
							$.inArray(currentVal, allowedList.map(String)) !==
							-1
						);
					} catch (e) {
						return false;
					}
				}

				return currentVal === String(depRaw);
			};

			var updateDependentRows = function () {
				$wrap.find(".amsteam-opt-row[data-dep-field]").each(function () {
					var $row = $(this);
					if (isRowConditionMet($row)) {
						$row.removeClass("hidden").show();
					} else {
						$row.addClass("hidden").hide();
					}
				});
			};

			$("#amsteam_opt_currency_code").on("change", function () {
				var $selected = $(this).find("option:selected");
				var symbol = $selected.attr("data-symbol");
				if (typeof symbol !== "undefined" && symbol !== "") {
					$("#amsteam_opt_currency_sign").val(symbol);
				}
				updateDependentRows();
			});

			updateDependentRows();

			$form.on("change input", "input, select, textarea", function () {
				var fieldId = $(this).attr("id");
				if (
					fieldId === "amsteam-export-json" ||
					fieldId === "amsteam-import-json"
				) {
					return;
				}
				updateDependentRows();
				setBarState("unsaved", unsavedText);
			});

			// 1. AJAX Save Options.
			$form.on("submit", function (e) {
				if (!ajaxUrl || !nonce) {
					return;
				}
				e.preventDefault();

				var $spinner = $stickyBar.find(".amsteam-opt-spinner");
				$saveBtn.prop("disabled", true);
				$spinner.addClass("is-active");

				if (typeof tinyMCE !== "undefined") {
					tinyMCE.triggerSave();
				}

				var payload =
					$form.serialize() +
					"&action=amsteam_save_options&nonce=" +
					encodeURIComponent(nonce);

				$.ajax({
					type: "POST",
					url: ajaxUrl,
					dataType: "json",
					data: payload,
					success: function (res) {
						if (res && res.success && res.data) {
							syncFormFields(res.data.options, res.data.json);
							setBarState("success", res.data.message);
						} else {
							var errMsg =
								res && res.data && res.data.message
									? res.data.message
									: errorText;
							setBarState("error", errMsg);
						}
					},
					error: function () {
						setBarState("error", errorText);
					},
					complete: function () {
						$spinner.removeClass("is-active");
						$saveBtn.prop("disabled", false);
					},
				});
			});

			$navItems.on("click", function () {
				var tabId = $(this).attr("data-tab");
				if (!tabId) {
					return;
				}

				$searchInput.val("");
				$noResults.addClass("hidden");
				$wrap.find(".amsteam-opt-row").show();
				updateDependentRows();

				$navItems.removeClass("is-active");
				$(this).addClass("is-active");

				$panels.removeClass("is-active");
				$("#amsteam-opt-panel-" + tabId).addClass("is-active");

				if ($activeTabInput.length) {
					$activeTabInput.val(tabId);
				}
			});

			$searchInput.on("input", function () {
				var query = $(this).val().trim().toLowerCase();
				if (query === "") {
					$noResults.addClass("hidden");
					$wrap.find(".amsteam-opt-row").show();
					updateDependentRows();
					var activeTab = $navItems
						.filter(".is-active")
						.attr("data-tab");
					$panels.removeClass("is-active");
					$("#amsteam-opt-panel-" + activeTab).addClass("is-active");
					return;
				}

				var matchCount = 0;
				$panels.removeClass("is-active");

				$panels.each(function () {
					var $panel = $(this);
					var panelHasMatch = false;

					$panel.find(".amsteam-opt-row").each(function () {
						var haystack = $(this).attr("data-search") || "";
						if (haystack.indexOf(query) !== -1) {
							$(this).show();
							panelHasMatch = true;
							matchCount++;
						} else {
							$(this).hide();
						}
					});

					if (panelHasMatch) {
						$panel.addClass("is-active");
						$panel
							.find(".amsteam-opt-accordion")
							.addClass("is-open")
							.find(".amsteam-opt-accordion-body")
							.removeAttr("hidden");
					}
				});

				$noResults.toggleClass("hidden", matchCount > 0);
			});

			$wrap.on("click", ".amsteam-opt-accordion-head", function () {
				var $acc = $(this).closest(".amsteam-opt-accordion");
				var $body = $acc.find(".amsteam-opt-accordion-body");
				var $icon = $(this).find(".amsteam-opt-accordion-toggle");
				var isOpen = $acc.hasClass("is-open");

				if (isOpen) {
					$acc.removeClass("is-open");
					$body.attr("hidden", "hidden");
					$(this).attr("aria-expanded", "false");
					$icon.text("+");
				} else {
					$acc.addClass("is-open");
					$body.removeAttr("hidden");
					$(this).attr("aria-expanded", "true");
					$icon.text("\u2212");
				}
			});

			// 2. AJAX Reset Current Section.
			$("#amsteam-options-section-reset-form").on("submit", function (e) {
				var $btn = $(".amsteam-opt-reset-section-btn");
				var msg = $btn.attr("data-confirm") || "Reset current section?";
				if (!window.confirm(msg)) {
					e.preventDefault();
					return;
				}

				if (!ajaxUrl || !nonce) {
					return;
				}
				e.preventDefault();

				var activeTab = $navItems.filter(".is-active").attr("data-tab");
				$btn.prop("disabled", true);

				$.ajax({
					type: "POST",
					url: ajaxUrl,
					dataType: "json",
					data: {
						action: "amsteam_reset_section",
						nonce: nonce,
						tab: activeTab,
					},
					success: function (res) {
						if (res && res.success && res.data) {
							syncFormFields(res.data.options, res.data.json);
							setBarState("success", res.data.message);
						} else {
							setBarState("error", errorText);
						}
					},
					error: function () {
						setBarState("error", errorText);
					},
					complete: function () {
						$btn.prop("disabled", false);
					},
				});
			});

			// 3. AJAX Reset All.
			$("#amsteam-options-reset-form").on("submit", function (e) {
				var $btn = $(".amsteam-opt-reset-btn");
				var msg = $btn.attr("data-confirm") || "Reset all defaults?";
				if (!window.confirm(msg)) {
					e.preventDefault();
					return;
				}

				if (!ajaxUrl || !nonce) {
					return;
				}
				e.preventDefault();

				$btn.prop("disabled", true);

				$.ajax({
					type: "POST",
					url: ajaxUrl,
					dataType: "json",
					data: {
						action: "amsteam_reset_all",
						nonce: nonce,
					},
					success: function (res) {
						if (res && res.success && res.data) {
							syncFormFields(res.data.options, res.data.json);
							setBarState("success", res.data.message);
						} else {
							setBarState("error", errorText);
						}
					},
					error: function () {
						setBarState("error", errorText);
					},
					complete: function () {
						$btn.prop("disabled", false);
					},
				});
			});

			// 4. AJAX Import JSON.
			$("#amsteam-options-import-form").on("submit", function (e) {
				if (!ajaxUrl || !nonce) {
					return;
				}
				e.preventDefault();

				var rawJson = $importTextarea.val();
				var $btn = $('button[form="amsteam-options-import-form"]');
				$btn.prop("disabled", true);

				$.ajax({
					type: "POST",
					url: ajaxUrl,
					dataType: "json",
					data: {
						action: "amsteam_import_options",
						nonce: nonce,
						json: rawJson,
					},
					success: function (res) {
						if (res && res.success && res.data) {
							syncFormFields(res.data.options, res.data.json);
							$importTextarea.val("");
							setBarState("success", res.data.message);
						} else {
							var errMsg =
								res && res.data && res.data.message
									? res.data.message
									: errorText;
							setBarState("error", errMsg);
						}
					},
					error: function () {
						setBarState("error", errorText);
					},
					complete: function () {
						$btn.prop("disabled", false);
					},
				});
			});

			$("#amsteam-opt-toggle-io").on("click", function () {
				$("#amsteam-opt-io-box").toggleClass("hidden");
			});

			$("#amsteam-copy-export-btn").on("click", function () {
				var text = $exportTextarea.val();
				if (navigator.clipboard && window.isSecureContext) {
					navigator.clipboard.writeText(text);
				} else {
					$exportTextarea.trigger("focus").trigger("select");
					document.execCommand("copy");
				}
			});

			// Image Picker Control (wp.media).
			$wrap.on("click", ".amsteam-opt-upload-image", function (e) {
				e.preventDefault();
				if (
					typeof wp === "undefined" ||
					typeof wp.media === "undefined"
				) {
					return;
				}
				var $imgWrap = $(this).closest(".amsteam-opt-image-wrap");
				var frame = wp.media({
					title: vars.media_title || "Select Image",
					button: { text: vars.media_button || "Use this image" },
					library: { type: "image" },
					multiple: false,
				});

				frame.on("select", function () {
					var attachment = frame
						.state()
						.get("selection")
						.first()
						.toJSON();
					var previewUrl =
						attachment.sizes && attachment.sizes.medium
							? attachment.sizes.medium.url
							: attachment.url;

					$imgWrap.find(".amsteam-opt-image-id").val(attachment.id);
					$imgWrap.find(".amsteam-opt-image-url").val(attachment.url);
					$imgWrap
						.find(".amsteam-opt-image-preview")
						.html($("<img>", { src: previewUrl, alt: "" }));
					setBarState("unsaved", unsavedText);
				});

				frame.open();
			});

			$wrap.on("click", ".amsteam-opt-reset-image", function (e) {
				e.preventDefault();
				var $imgWrap = $(this).closest(".amsteam-opt-image-wrap");
				var defaultUrl = $imgWrap.attr("data-default-url") || "";

				$imgWrap.find(".amsteam-opt-image-id").val("0");
				$imgWrap.find(".amsteam-opt-image-url").val(defaultUrl);
				if (defaultUrl) {
					$imgWrap
						.find(".amsteam-opt-image-preview")
						.html($("<img>", { src: defaultUrl, alt: "" }));
				} else {
					$imgWrap.find(".amsteam-opt-image-preview").empty();
				}
				setBarState("unsaved", unsavedText);
			});

			// Custom Fields Collapsible Cards Builder.
			var $cfBuilder = $(".amsteam-cf-builder");
			if ($cfBuilder.length) {
				var baseName = $cfBuilder.attr("data-base-name");
				var $cfList = $cfBuilder.find(".amsteam-cf-list");

				var slugifyFieldId = function (str) {
					var map = {
						а: "a",
						б: "b",
						в: "v",
						г: "g",
						д: "d",
						е: "e",
						ё: "yo",
						ж: "zh",
						з: "z",
						и: "i",
						й: "y",
						к: "k",
						л: "l",
						м: "m",
						н: "n",
						о: "o",
						п: "p",
						р: "r",
						с: "s",
						т: "t",
						у: "u",
						ф: "f",
						х: "kh",
						ц: "ts",
						ч: "ch",
						ш: "sh",
						щ: "shch",
						ъ: "",
						ы: "y",
						ь: "",
						э: "e",
						ю: "yu",
						я: "ya",
					};
					var lower = String(str || "").toLowerCase();
					var translit = "";
					for (var i = 0; i < lower.length; i++) {
						var ch = lower.charAt(i);
						translit += Object.prototype.hasOwnProperty.call(
							map,
							ch,
						)
							? map[ch]
							: ch;
					}
					return translit
						.replace(/[^a-z0-9]+/g, "_")
						.replace(/^_+|_+$/g, "")
						.replace(/_+/g, "_");
				};

				var updateCardHeader = function ($card) {
					var labelVal = $card
						.find(".amsteam-cf-label-input")
						.val()
						.trim();
					var idVal = $card.find(".amsteam-cf-id-input").val().trim();
					var typeText = $card
						.find(".amsteam-cf-type-select option:selected")
						.text()
						.trim();

					$card
						.find(".amsteam-cf-card-title")
						.text(labelVal || "New Custom Field");
					$card
						.find(".amsteam-cf-card-badge")
						.text(idVal ? typeText + " • " + idVal : typeText);
				};

				var reindexCustomFields = function () {
					$cfList.find(".amsteam-cf-card").each(function (idx) {
						$(this)
							.find("[data-cf-key]")
							.each(function () {
								var key = $(this).attr("data-cf-key");
								$(this).attr(
									"name",
									baseName + "[" + idx + "][" + key + "]",
								);
							});
					});
				};

				if ($.fn.sortable) {
					$cfList.sortable({
						handle: ".amsteam-cf-drag-handle",
						axis: "y",
						placeholder: "amsteam-cf-placeholder",
						forcePlaceholderSize: true,
						update: function () {
							reindexCustomFields();
							setBarState("unsaved", unsavedText);
						},
					});
				}

				$cfList.on("click", ".amsteam-cf-card-head", function (e) {
					if (
						$(e.target).closest(
							".amsteam-cf-drag-handle, .amsteam-cf-remove-row",
						).length
					) {
						return;
					}
					var $card = $(this).closest(".amsteam-cf-card");
					var $body = $card.find(".amsteam-cf-card-body");
					var $btn = $card.find(".amsteam-cf-toggle-card");
					var $icon = $btn.find(".dashicons");
					var isCollapsed = $card.hasClass("is-collapsed");

					if (isCollapsed) {
						$card.removeClass("is-collapsed");
						$body.removeAttr("hidden");
						$btn.attr("aria-expanded", "true");
						$icon
							.removeClass("dashicons-arrow-down-alt2")
							.addClass("dashicons-arrow-up-alt2");
					} else {
						$card.addClass("is-collapsed");
						$body.attr("hidden", "hidden");
						$btn.attr("aria-expanded", "false");
						$icon
							.removeClass("dashicons-arrow-up-alt2")
							.addClass("dashicons-arrow-down-alt2");
					}
				});

				$cfList.on("input", ".amsteam-cf-label-input", function () {
					var $card = $(this).closest(".amsteam-cf-card");
					var $idInput = $card.find(".amsteam-cf-id-input");
					if (
						$idInput.attr("data-locked") !== "1" &&
						$idInput.attr("data-manual") !== "1"
					) {
						$idInput.val(slugifyFieldId($(this).val()));
					}
					updateCardHeader($card);
				});

				$cfList.on("input", ".amsteam-cf-id-input", function () {
					if ($(this).attr("data-locked") === "1") {
						return;
					}
					$(this).attr("data-manual", "1");
					var clean = slugifyFieldId($(this).val());
					$(this).val(clean);
					updateCardHeader($(this).closest(".amsteam-cf-card"));
				});

				$cfList.on("change", ".amsteam-cf-type-select", function () {
					var val = $(this).val();
					var hasChoices =
						val === "select" ||
						val === "radio" ||
						val === "checkbox_list";
					var $card = $(this).closest(".amsteam-cf-card");
					$card
						.find(".amsteam-cf-choices-row")
						.toggleClass("hidden", !hasChoices);
					updateCardHeader($card);
				});

				$("#amsteam-cf-add-row").on("click", function () {
					var $firstCard = $cfList.find(".amsteam-cf-card:first");
					var $newCard = $firstCard.clone();

					$newCard.removeClass("is-collapsed");
					$newCard.find(".amsteam-cf-card-body").removeAttr("hidden");
					$newCard
						.find(".amsteam-cf-toggle-card")
						.attr("aria-expanded", "true")
						.find(".dashicons")
						.removeClass("dashicons-arrow-down-alt2")
						.addClass("dashicons-arrow-up-alt2");

					$newCard.find(".amsteam-cf-label-input").val("");
					$newCard
						.find(".amsteam-cf-id-input")
						.val("")
						.attr("data-locked", "0")
						.removeAttr("data-manual")
						.removeAttr("readonly");

					$newCard.find(".amsteam-cf-type-select").val("text");
					$newCard.find(".amsteam-cf-choices").val("");
					$newCard.find(".amsteam-cf-choices-row").addClass("hidden");

					$newCard
						.find('input[type="radio"][value="1"]')
						.prop("checked", false);
					$newCard
						.find('input[type="radio"][value="0"]')
						.prop("checked", true);

					updateCardHeader($newCard);
					$cfList.append($newCard);
					reindexCustomFields();
					setBarState("unsaved", unsavedText);
					$newCard.find(".amsteam-cf-label-input").trigger("focus");
				});

				$cfList.on("click", ".amsteam-cf-remove-row", function () {
					var $cards = $cfList.find(".amsteam-cf-card");
					if ($cards.length > 1) {
						$(this).closest(".amsteam-cf-card").remove();
					} else {
						var $card = $cards.first();
						$card.removeClass("is-collapsed");
						$card.find(".amsteam-cf-card-body").removeAttr("hidden");
						$card.find(".amsteam-cf-label-input").val("");
						$card
							.find(".amsteam-cf-id-input")
							.val("")
							.attr("data-locked", "0")
							.removeAttr("data-manual")
							.removeAttr("readonly");
						$card.find(".amsteam-cf-type-select").val("text");
						$card.find(".amsteam-cf-choices").val("");
						$card.find(".amsteam-cf-choices-row").addClass("hidden");
						$card
							.find('input[type="radio"][value="1"]')
							.prop("checked", false);
						$card
							.find('input[type="radio"][value="0"]')
							.prop("checked", true);
						updateCardHeader($card);
					}
					reindexCustomFields();
					setBarState("unsaved", unsavedText);
				});

				$(document).ajaxSuccess(function (event, xhr, settings) {
					if (
						settings &&
						typeof settings.data === "string" &&
						settings.data.indexOf("amsteam_save_options") !== -1
					) {
						$cfList.find(".amsteam-cf-card").each(function () {
							var $card = $(this);
							var labelVal = $card
								.find(".amsteam-cf-label-input")
								.val()
								.trim();
							var $idInput = $card.find(".amsteam-cf-id-input");
							if (
								labelVal !== "" &&
								$idInput.val().trim() !== ""
							) {
								$idInput
									.attr("data-locked", "1")
									.attr("readonly", "readonly");
							}
						});
					}
				});
			}

			// Sortable Sections Lists (Drag-and-Drop order).
			if ($.fn.sortable && $(".amsteam-sortable-sections").length) {
				$(".amsteam-sortable-sections").sortable({
					handle: ".amsteam-cf-drag-handle",
					axis: "y",
					placeholder: "amsteam-cf-placeholder",
					forcePlaceholderSize: true,
					update: function () {
						setBarState("unsaved", unsavedText);
					},
				});
			}
		},
	};

	$(document).ready(function () {
		AMSTEAM_OPTIONS.init();
	});
})(jQuery);
