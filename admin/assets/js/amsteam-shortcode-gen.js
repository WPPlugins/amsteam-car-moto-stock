(function ($) {
	"use strict";

	var AMSTEAM_SC_GEN = {
		activeEditor: "content",

		defaults: {
			style: "compact",
			layout: "grid",
			columns: "3",
			per_page: "12",
			number: "12",
			orderby: "date",
			order: "DESC",
			pagination: "1",
		},

		init: function () {
			if (!$("#amsteam-sc-modal").length) {
				return;
			}
			this.bindEvents();
			this.syncFields();
		},

		openModal: function (editorId) {
			this.activeEditor = editorId || "content";
			this.syncFields();
			$("#amsteam-sc-modal").removeAttr("hidden");
			$("#amsteam-sc-tag").trigger("focus");
		},

		closeModal: function () {
			$("#amsteam-sc-modal").attr("hidden", "hidden");
		},

		syncFields: function () {
			var tag = $("#amsteam-sc-tag").val() || "amsteam_cars";
			var $rows = $("#amsteam-sc-modal .amsteam-sc-params .amsteam-sc-row");

			$rows.each(function () {
				var $row = $(this);
				var allowed = ($row.attr("data-for") || "").split(/\s+/);
				if (allowed.indexOf(tag) !== -1) {
					$row.removeClass("hidden").show();
				} else {
					$row.addClass("hidden").hide();
				}
			});

			var $layoutSelect = $("#amsteam-sc-layout");
			$layoutSelect.find("option[data-only]").each(function () {
				var $opt = $(this);
				var onlyFor = ($opt.attr("data-only") || "").split(/\s+/);
				var isAllowed = onlyFor.indexOf(tag) !== -1;
				$opt.prop("disabled", !isAllowed).toggle(isAllowed);
				if (!isAllowed && $layoutSelect.val() === $opt.val()) {
					$layoutSelect.val("grid");
				}
			});

			if (tag === "amsteam_featured_cars") {
				$("#amsteam-sc-pagination").val("0");
			} else if (tag === "amsteam_cars") {
				$("#amsteam-sc-pagination").val("1");
			}

			this.buildPreview();
		},

		buildPreview: function () {
			var self = this;
			var tag = $("#amsteam-sc-tag").val() || "amsteam_cars";
			var parts = [tag];

			$(
				"#amsteam-sc-modal .amsteam-sc-params .amsteam-sc-row:not(.hidden) [data-attr]",
			).each(function () {
				var $field = $(this);
				var attr = $field.attr("data-attr");
				var val = $.trim($field.val() || "");

				if (!attr || val === "") {
					return;
				}

				if (
					tag === "amsteam_featured_cars" &&
					attr === "pagination" &&
					val === "0"
				) {
					return;
				}

				if (
					Object.prototype.hasOwnProperty.call(self.defaults, attr) &&
					self.defaults[attr] === val
				) {
					return;
				}

				var safeVal = val.replace(/"/g, "");
				parts.push(attr + '="' + safeVal + '"');
			});

			$("#amsteam-sc-preview").val("[" + parts.join(" ") + "]");
		},

		insertShortcode: function () {
			var code = $("#amsteam-sc-preview").val() || "";
			if (!code) {
				return;
			}

			if (
				typeof window.wpActiveEditor !== "undefined" &&
				this.activeEditor
			) {
				window.wpActiveEditor = this.activeEditor;
			}

			if (typeof window.send_to_editor === "function") {
				window.send_to_editor(code);
			} else {
				var $textarea = $("#" + this.activeEditor);
				if ($textarea.length) {
					$textarea.val($textarea.val() + "\n" + code);
				}
			}

			this.closeModal();
		},

		bindEvents: function () {
			var self = this;

			$(document).on("click", ".amsteam-open-shortcode-modal", function (e) {
				e.preventDefault();
				self.openModal($(this).attr("data-editor"));
			});

			$(document).on("click", "[data-sc-close]", function (e) {
				e.preventDefault();
				self.closeModal();
			});

			$(document).on("keydown", function (e) {
				if (e.key === "Escape" && !$("#amsteam-sc-modal").attr("hidden")) {
					self.closeModal();
				}
			});

			$("#amsteam-sc-tag").on("change", function () {
				self.syncFields();
			});

			$("#amsteam-sc-modal").on("change input", "[data-attr]", function () {
				self.buildPreview();
			});

			$("#amsteam-sc-insert").on("click", function (e) {
				e.preventDefault();
				self.insertShortcode();
			});
		},
	};

	$(document).ready(function () {
		AMSTEAM_SC_GEN.init();
	});
})(jQuery);
