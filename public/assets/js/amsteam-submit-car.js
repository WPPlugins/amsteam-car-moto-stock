(function ($) {
	"use strict";

	var AMSTEAM_SUBMIT = {
		currentStep: 0,
		maxVisitedStep: 0,
		totalSteps: 0,
		mapInstance: null,
		mapMarker: null,

		init: function () {
			var $form = $("#amsteam-submit-car-form");
			if (!$form.length) {
				return;
			}

			this.totalSteps = $form.find(".amsteam-wizard-panel").length;
			this.initWizard($form);
			this.initStepControls($form);
			this.initMediaUploaders($form);
			this.initLocationAndMap($form);
			this.initFormSubmit($form);
		},

		initWizard: function ($form) {
			var self = this;
			var $titleInput = $("#amsteam-car-title");
			var $nextBtn = $form.find(".amsteam-wizard-next");

			if ($.trim($titleInput.val()) === "") {
				$nextBtn.hide();
			}

			$titleInput.on("input keyup change", function () {
				if (self.currentStep === 0) {
					if ($.trim($(this).val()) !== "") {
						$nextBtn.fadeIn(150);
					} else {
						$nextBtn.fadeOut(150);
					}
				}
			});

			$form.on("input change", "input, select, textarea", function () {
				if (
					$(this).hasClass("is-invalid") &&
					$.trim($(this).val() || "") !== ""
				) {
					$(this).removeClass("is-invalid");
				}
				var $fb = $form.find(".amsteam-form-feedback");
				if ($fb.hasClass("is-error")) {
					$fb.removeClass("is-error").text("");
				}
			});

			$nextBtn.on("click", function () {
				if (self.validateStep($form, self.currentStep)) {
					self.goToStep($form, self.currentStep + 1);
				}
			});

			$form.find(".amsteam-wizard-prev").on("click", function () {
				if (self.currentStep > 0) {
					self.goToStep($form, self.currentStep - 1);
				}
			});

			$(document).on(
				"click",
				".amsteam-wizard-step.is-completed .amsteam-wizard-step-btn",
				function () {
					var targetIdx = parseInt(
						$(this)
							.closest(".amsteam-wizard-step")
							.attr("data-step-index"),
						10,
					);
					if (!isNaN(targetIdx) && targetIdx <= self.maxVisitedStep) {
						self.goToStep($form, targetIdx);
					}
				},
			);

			this.updateWizardUI($form);
		},

		validateStep: function ($form, stepIndex) {
			var $panel = $form.find(
				'.amsteam-wizard-panel[data-step-index="' + stepIndex + '"]',
			);
			var isValid = true;
			var $firstInvalid = null;

			$panel.find("[required]").each(function () {
				var $field = $(this);
				if ($field.prop("disabled")) {
					return;
				}
				var val = $.trim($field.val() || "");
				if (val === "") {
					isValid = false;
					$field.addClass("is-invalid");
					if (!$firstInvalid) {
						$firstInvalid = $field;
					}
				} else {
					$field.removeClass("is-invalid");
				}
			});

			if (!isValid && $firstInvalid) {
				$firstInvalid.trigger("focus");
			}

			return isValid;
		},

		goToStep: function ($form, targetIndex) {
			if (targetIndex < 0 || targetIndex >= this.totalSteps) {
				return;
			}

			if (typeof window.tinyMCE !== "undefined") {
				window.tinyMCE.triggerSave();
			}

			this.currentStep = targetIndex;
			if (targetIndex > this.maxVisitedStep) {
				this.maxVisitedStep = targetIndex;
			}

			this.updateWizardUI($form);

			if (
				this.mapInstance &&
				$form.find(
					".amsteam-wizard-panel.is-active .amsteam-submit-map-canvas",
				).length
			) {
				var map = this.mapInstance;
				setTimeout(function () {
					if (typeof map.invalidateSize === "function") {
						map.invalidateSize();
					}
				}, 120);
			}
		},

		updateWizardUI: function ($form) {
			var idx = this.currentStep;
			var isLast = idx === this.totalSteps - 1;
			var $prevBtn = $form.find(".amsteam-wizard-prev");
			var $nextBtn = $form.find(".amsteam-wizard-next");
			var $submitBtn = $form.find(".amsteam-submit-car-btn");

			$form.find(".amsteam-wizard-panel").removeClass("is-active");
			$form
				.find('.amsteam-wizard-panel[data-step-index="' + idx + '"]')
				.addClass("is-active");

			$(".amsteam-wizard-step").each(function () {
				var $li = $(this);
				var sIdx = parseInt($li.attr("data-step-index"), 10);
				$li.toggleClass("is-active", sIdx === idx);
				if (sIdx <= idx) {
					$li.addClass("is-completed")
						.find("button")
						.prop("disabled", false);
				}
			});

			$prevBtn.toggle(idx > 0);
			$submitBtn.toggle(isLast);

			if (isLast) {
				$nextBtn.hide();
			} else if (idx === 0) {
				$nextBtn.toggle($.trim($("#amsteam-car-title").val()) !== "");
			} else {
				$nextBtn.show();
			}
		},

		initStepControls: function ($form) {
			$("#amsteam-add-spec-row").on("click", function () {
				var $row = $("<div>", { class: "amsteam-repeater-row" }).append(
					$("<input>", {
						type: "text",
						name: "car_additional_features[title][]",
						class: "amsteam-input",
					}),
					$("<input>", {
						type: "text",
						name: "car_additional_features[value][]",
						class: "amsteam-input",
					}),
					$("<button>", {
						type: "button",
						class: "amsteam-btn amsteam-btn-outline amsteam-btn-sm amsteam-remove-spec-row",
						text: "\u00d7",
					}),
				);
				$("#amsteam-custom-specs-list").append($row);
			});

			$(document).on("click", ".amsteam-remove-spec-row", function () {
				$(this).closest(".amsteam-repeater-row").remove();
			});

			$("#amsteam-features-filter").on("input", function () {
				var q = $.trim($(this).val().toLowerCase());
				$(".amsteam-features-grid .amsteam-checkbox-card").each(
					function () {
						var name = $(this).attr("data-feature-name") || "";
						$(this).toggle(q === "" || name.indexOf(q) !== -1);
					},
				);
			});

			$("#amsteam-field-car_price_on_call")
				.on("change", function () {
					var isOnCall = $(this).is(":checked");
					var $price = $("#amsteam-field-car_price");
					var $targets = $(
						"#amsteam-field-car_price, #amsteam-field-car_price_unit, #amsteam-field-car_price_prefix, #amsteam-field-car_price_postfix",
					);

					$targets.prop("disabled", isOnCall);
					$targets
						.closest(".amsteam-form-group")
						.toggleClass("is-disabled-field", isOnCall);

					if (
						!isOnCall &&
						$(this).attr("data-required-price") === "1"
					) {
						$price.attr("required", "required");
					} else {
						$price.removeAttr("required").removeClass("is-invalid");
					}
				})
				.trigger("change");

			$form.on(
				"change",
				'input[name="car_agent_display_option"]',
				function () {
					$("#amsteam-custom-contact-fields").prop(
						"hidden",
						$(this).val() !== "other_info",
					);
				},
			);
			$form
				.find('input[name="car_agent_display_option"]:checked')
				.trigger("change");
		},

		initMediaUploaders: function ($form) {
			var vars = window.amsteam_submit_vars || {};
			var nonce = $form.find('[name="amsteam_submit_car_nonce"]').val();

			var bindDropzone = function (zoneId, inputId, kind, onUploaded) {
				var $zone = $(zoneId);
				var $input = $(inputId);
				if (!$zone.length || !$input.length) {
					return;
				}
				var activeUploads = 0;
				var uploadFiles = function (files) {
					$.each(files, function (_, file) {
						var fd = new FormData();
						fd.append("action", "amsteam_upload_car_media");
						fd.append("nonce", nonce);
						fd.append("media_kind", kind);
						fd.append("media_file", file);
						activeUploads++;
						$zone.addClass("is-uploading");
						$.ajax({
							url: vars.ajax_url,
							type: "POST",
							data: fd,
							processData: false,
							contentType: false,
							success: function (res) {
								if (res && res.success && res.data) {
									onUploaded(res.data);
								}
							},
							complete: function () {
								activeUploads = Math.max(0, activeUploads - 1);
								if (activeUploads === 0) {
									$zone.removeClass("is-uploading");
								}
							},
						});
					});
				};
				$zone
					.on("click", function (e) {
						if (e.target !== $input[0]) {
							$input.trigger("click");
						}
					})
					.on("dragover dragenter", function (e) {
						e.preventDefault();
						$zone.addClass("is-dragover");
					})
					.on("dragleave drop", function (e) {
						e.preventDefault();
						$zone.removeClass("is-dragover");
					})
					.on("drop", function (e) {
						var files = e.originalEvent.dataTransfer
							? e.originalEvent.dataTransfer.files
							: [];
						uploadFiles(files);
					});
				$input.on("change", function () {
					uploadFiles(this.files || []);
					$(this).val("");
				});
			};

			var syncGallery = function () {
				var ids = [];
				$(
					"#amsteam-gallery-preview-grid .amsteam-gallery-thumb-card",
				).each(function () {
					ids.push($(this).attr("data-attachment-id"));
				});
				$("#amsteam-car-gallery-ids").val(ids.join(","));
				var $cnt = $("#amsteam-gallery-counter");
				$cnt.text($cnt.text().replace(/\d+/, ids.length));
				if (ids.length > 0) {
					$form
						.find(".amsteam-form-feedback.is-error")
						.removeClass("is-error")
						.text("");
				}
			};

			bindDropzone(
				"#amsteam-gallery-dropzone",
				"#amsteam-gallery-input",
				"image",
				function (item) {
					var max = parseInt(vars.max_images || "20", 10);
					if (
						$(
							"#amsteam-gallery-preview-grid .amsteam-gallery-thumb-card",
						).length >= max
					) {
						return;
					}
					var isFirst =
						$(
							"#amsteam-gallery-preview-grid .amsteam-gallery-thumb-card",
						).length === 0;
					var attachmentId = parseInt(item.id, 10) || 0;
					var $card = $("<div>", {
						class:
							"amsteam-gallery-thumb-card" +
							(isFirst ? " is-cover" : ""),
						"data-attachment-id": attachmentId,
					});
					$card.append(
						$("<img>", {
							src: String(item.thumb || ""),
							alt: "",
						}),
					);
					if (isFirst) {
						$card.append(
							$("<span>", {
								class: "amsteam-cover-badge",
								text: "Cover",
							}),
						);
					}
					var $actions = $("<div>", {
						class: "amsteam-thumb-actions",
					})
						.append(
							$("<button>", {
								type: "button",
								class: "amsteam-thumb-set-cover",
								html: "&#9733;",
							}),
						)
						.append(
							$("<button>", {
								type: "button",
								class: "amsteam-thumb-remove",
								html: "&times;",
							}),
						);
					$card.append($actions);
					$("#amsteam-gallery-preview-grid").append($card);
					if (isFirst) {
						$("#amsteam-car-thumbnail-id").val(attachmentId);
					}
					syncGallery();
				},
			);

			$(document)
				.on("click", ".amsteam-thumb-set-cover", function () {
					var $card = $(this).closest(".amsteam-gallery-thumb-card");
					$(
						"#amsteam-gallery-preview-grid .amsteam-gallery-thumb-card",
					)
						.removeClass("is-cover")
						.find(".amsteam-cover-badge")
						.remove();
					$card.addClass("is-cover").append(
						$("<span>", {
							class: "amsteam-cover-badge",
							text: "Cover",
						}),
					);
					$("#amsteam-car-thumbnail-id").val(
						$card.attr("data-attachment-id"),
					);
				})
				.on("click", ".amsteam-thumb-remove", function () {
					$(this).closest(".amsteam-gallery-thumb-card").remove();
					syncGallery();
				});

			bindDropzone(
				"#amsteam-attachments-dropzone",
				"#amsteam-attachments-input",
				"attachment",
				function (item) {
					var attachmentId = parseInt(item.id, 10) || 0;
					var $li = $("<li>", {
						class: "amsteam-attachment-item",
						"data-attachment-id": attachmentId,
					})
						.append(
							$("<span>", {
								class: "amsteam-doc-badge",
								text: "DOC",
							}),
						)
						.append(
							$("<a>", {
								href: String(item.url || ""),
								target: "_blank",
								rel: "noopener noreferrer",
								class: "amsteam-doc-name",
							}).text(String(item.filename || "")),
						)
						.append(
							$("<button>", {
								type: "button",
								class: "amsteam-btn amsteam-btn-outline amsteam-btn-sm amsteam-doc-remove",
								html: "&times;",
							}),
						);
					$("#amsteam-attachments-list").append($li);
					var ids = $(
						"#amsteam-attachments-list .amsteam-attachment-item",
					)
						.map(function () {
							return $(this).attr("data-attachment-id");
						})
						.get();
					$("#amsteam-car-attachment-ids").val(ids.join(","));
				},
			);

			$(document).on("click", ".amsteam-doc-remove", function () {
				$(this).closest(".amsteam-attachment-item").remove();
				var ids = $(
					"#amsteam-attachments-list .amsteam-attachment-item",
				)
					.map(function () {
						return $(this).attr("data-attachment-id");
					})
					.get();
				$("#amsteam-car-attachment-ids").val(ids.join(","));
			});

			bindDropzone(
				"#amsteam-360-dropzone",
				"#amsteam-360-input",
				"image",
				function (item) {
					var attachmentId = parseInt(item.id, 10) || 0;
					$("#amsteam-car-360-image-id").val(attachmentId);
					var $card360 = $("<div>", {
						class: "amsteam-gallery-thumb-card",
						"data-attachment-id": attachmentId,
					})
						.append(
							$("<img>", {
								src: String(item.thumb || ""),
								alt: "",
							}),
						)
						.append(
							$("<div>", {
								class: "amsteam-thumb-actions",
							}).append(
								$("<button>", {
									type: "button",
									class: "amsteam-360-remove",
									html: "&times;",
								}),
							),
						);
					$("#amsteam-360-preview-wrap")
						.removeAttr("hidden")
						.empty()
						.append($card360);
				},
			);

			$(document).on("click", ".amsteam-360-remove", function () {
				$("#amsteam-car-360-image-id").val("0");
				$("#amsteam-360-preview-wrap").attr("hidden", "hidden").empty();
			});
		},

		initLocationAndMap: function ($form) {
			var self = this;
			var vars = window.amsteam_submit_vars || {};
			var $mapEl = $("#amsteam-submit-map");
			var lat =
				parseFloat($("#amsteam-ui-car_lat").val()) ||
				parseFloat(vars.map_default_lat) ||
				40.7128;
			var lng =
				parseFloat($("#amsteam-ui-car_lng").val()) ||
				parseFloat(vars.map_default_lng) ||
				-74.006;

			var movePin = function (newLat, newLng, zoom) {
				var fLat = Number(newLat).toFixed(6);
				var fLng = Number(newLng).toFixed(6);
				$("#amsteam-ui-car_lat").val(fLat);
				$("#amsteam-ui-car_lng").val(fLng);
				$("#amsteam-field-car_map_location").val(fLat + ", " + fLng);

				if (self.mapInstance && self.mapMarker) {
					if (
						vars.map_provider === "google" &&
						window.google &&
						window.google.maps
					) {
						var gPos = new window.google.maps.LatLng(
							parseFloat(fLat),
							parseFloat(fLng),
						);
						self.mapMarker.setPosition(gPos);
						self.mapInstance.setCenter(gPos);
						if (zoom) {
							self.mapInstance.setZoom(zoom);
						}
					} else if (typeof self.mapMarker.setLatLng === "function") {
						self.mapMarker.setLatLng([fLat, fLng]);
						self.mapInstance.setView(
							[fLat, fLng],
							zoom || self.mapInstance.getZoom(),
						);
					}
				}
			};

			if (!vars.map_provider || vars.map_provider === "none") {
				$mapEl.hide();
				$("#amsteam-geocode-address-btn").hide();
			} else if ($mapEl.length) {
				var defZoom = parseInt(vars.map_default_zoom || "12", 10);
				if (
					vars.map_provider === "google" &&
					window.google &&
					window.google.maps
				) {
					var gCenter = { lat: lat, lng: lng };
					self.mapInstance = new window.google.maps.Map($mapEl[0], {
						center: gCenter,
						zoom: defZoom,
					});
					self.mapMarker = new window.google.maps.Marker({
						position: gCenter,
						map: self.mapInstance,
						draggable: true,
					});
					self.mapMarker.addListener("dragend", function () {
						var p = self.mapMarker.getPosition();
						movePin(p.lat(), p.lng());
					});
					self.mapInstance.addListener("click", function (e) {
						movePin(e.latLng.lat(), e.latLng.lng());
					});
				} else if (
					vars.map_provider === "osm" &&
					typeof window.L !== "undefined"
				) {
					var svgPin =
						'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 36" width="28" height="42">' +
						'<path fill="#dc2626" stroke="#ffffff" stroke-width="1.5" d="M12 1C6.48 1 2 5.48 2 11c0 7.5 10 23 10 23s10-15.5 10-23c0-5.52-4.48-10-10-10z"/>' +
						'<circle fill="#ffffff" cx="12" cy="11" r="4"/>' +
						"</svg>";
					var pinIcon = window.L.divIcon({
						html: svgPin,
						className: "amsteam-leaflet-pin",
						iconSize: window.L.point(28, 42),
						iconAnchor: window.L.point(14, 42),
					});
					self.mapInstance = window.L.map(
						"amsteam-submit-map",
					).setView([lat, lng], defZoom);
					window.L.tileLayer(
						vars.osm_tile_url ||
							"https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",
					).addTo(self.mapInstance);
					self.mapMarker = window.L.marker([lat, lng], {
						draggable: true,
						icon: pinIcon,
					}).addTo(self.mapInstance);

					self.mapMarker.on("dragend", function (e) {
						var p = e.target.getLatLng();
						movePin(p.lat, p.lng);
					});
					self.mapInstance.on("click", function (e) {
						movePin(e.latlng.lat, e.latlng.lng);
					});
				}
			}

			$("#amsteam-ui-car_lat, #amsteam-ui-car_lng").on(
				"change",
				function () {
					var cLat = parseFloat($("#amsteam-ui-car_lat").val());
					var cLng = parseFloat($("#amsteam-ui-car_lng").val());
					if (!isNaN(cLat) && !isNaN(cLng)) {
						movePin(cLat, cLng);
					}
				},
			);

			$("#amsteam-geolocate-me-btn").on("click", function () {
				if (navigator.geolocation) {
					navigator.geolocation.getCurrentPosition(function (pos) {
						movePin(pos.coords.latitude, pos.coords.longitude, 14);
					});
				}
			});

			$("#amsteam-geocode-address-btn").on("click", function () {
				if (!vars.map_provider || vars.map_provider === "none") {
					return;
				}
				var addr = $.trim($("#amsteam-field-car_address").val());
				if (!addr) {
					return;
				}
				$.post(
					vars.ajax_url,
					{
						action: "amsteam_geocode_osm_ajax",
						nonce: vars.location_nonce,
						mode: "search",
						query: addr,
					},
					function (res) {
						var first =
							res && res.success && res.data
								? Array.isArray(res.data)
									? res.data[0]
									: res.data
								: null;
						var foundLat = first ? parseFloat(first.lat) : NaN;
						var foundLng = first
							? parseFloat(first.lon || first.lng)
							: NaN;

						if (!isNaN(foundLat) && !isNaN(foundLng)) {
							movePin(foundLat, foundLng, 15);
						} else if (vars.map_not_found) {
							$form
								.find(".amsteam-form-feedback")
								.addClass("is-error")
								.text(vars.map_not_found);
						}
					},
				);
			});

			var $country = $form.find(".amsteam-car-country-ajax");
			var $state = $form.find(".amsteam-car-state-ajax");
			var $city = $form.find(".amsteam-car-city-ajax");
			var $neighborhood = $form.find(".amsteam-car-neighborhood-ajax");

			var applyPreselected = function ($select) {
				var preselected = String($select.attr("data-selected") || "");
				if (preselected && preselected !== "0") {
					if (
						$select.find('option[value="' + preselected + '"]')
							.length
					) {
						$select.val(preselected);
					}
					$select.attr("data-selected", "0");
				}
			};

			var setFieldLoading = function ($select, isLoading) {
				$select.prop("disabled", isLoading);
				$select
					.closest(".amsteam-form-group")
					.toggleClass("is-loading", isLoading);
			};

			if ($country.length && $state.length) {
				$country.on("change", function () {
					var countryVal = $(this).val();
					if (!countryVal) {
						$state
							.html('<option value="">None</option>')
							.val("")
							.trigger("change");
						return;
					}
					setFieldLoading($state, true);
					$.post(
						vars.ajax_url,
						{
							action: "amsteam_get_states_by_country_ajax",
							nonce: vars.location_nonce,
							country: countryVal,
							type: 0,
							is_slug: "0",
						},
						function (res) {
							if (
								res &&
								res.success &&
								res.data &&
								res.data.html
							) {
								$state.html(res.data.html);
								applyPreselected($state);
								$state.trigger("change");
							}
						},
					).always(function () {
						setFieldLoading($state, false);
					});
				});
			}

			if ($state.length && $city.length) {
				$state.on("change", function () {
					var stateVal = $(this).val();
					if (!stateVal) {
						$city
							.html('<option value="">None</option>')
							.val("")
							.trigger("change");
						return;
					}
					setFieldLoading($city, true);
					$.post(
						vars.ajax_url,
						{
							action: "amsteam_get_cities_by_state_ajax",
							nonce: vars.location_nonce,
							state: stateVal,
							type: 0,
							is_slug: "0",
						},
						function (res) {
							if (
								res &&
								res.success &&
								res.data &&
								res.data.html
							) {
								$city.html(res.data.html);
								applyPreselected($city);
								$city.trigger("change");
							}
						},
					).always(function () {
						setFieldLoading($city, false);
					});
				});
			}

			if ($city.length && $neighborhood.length) {
				$city.on("change", function () {
					var cityVal = $(this).val();
					if (!cityVal) {
						$neighborhood
							.html('<option value="">None</option>')
							.val("");
						return;
					}
					setFieldLoading($neighborhood, true);
					$.post(
						vars.ajax_url,
						{
							action: "amsteam_get_neighborhoods_by_city_ajax",
							nonce: vars.location_nonce,
							city: cityVal,
							type: 0,
							is_slug: "0",
						},
						function (res) {
							if (
								res &&
								res.success &&
								res.data &&
								res.data.html
							) {
								$neighborhood.html(res.data.html);
								applyPreselected($neighborhood);
							}
						},
					).always(function () {
						setFieldLoading($neighborhood, false);
					});
				});
			}

			if ($country.length && $country.val()) {
				$country.trigger("change");
			}
		},

		initFormSubmit: function ($form) {
			var self = this;
			var vars = window.amsteam_submit_vars || {};

			$form.on("submit", function (e) {
				e.preventDefault();
				if ($form.data("submitting")) {
					return;
				}

				var $feedback = $form.find(".amsteam-form-feedback");
				$feedback.removeClass("is-error is-success").text("");

				for (var s = 0; s < self.totalSteps; s++) {
					if (!self.validateStep($form, s)) {
						self.goToStep($form, s);
						return;
					}
				}

				if (typeof window.tinyMCE !== "undefined") {
					window.tinyMCE.triggerSave();
				}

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
							.execute(siteKey, { action: "submit_car" })
							.then(function (token) {
								self.submitCarForm($form, token);
							})
							.catch(function () {
								self.submitCarForm($form, "");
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
							self.submitCarForm($form, token);
						},
						"error-callback": function () {
							self.submitCarForm($form, "");
						},
					});
					return;
				}

				self.submitCarForm($form, "");
			});
		},

		submitCarForm: function ($form, captchaToken) {
			var self = this;
			var vars = window.amsteam_submit_vars || {};
			var $feedback = $form.find(".amsteam-form-feedback");
			var $btn = $form.find(".amsteam-submit-car-btn");

			$form.data("submitting", true);
			$btn.addClass("is-loading").prop("disabled", true);

			var payload =
				$form.serialize() +
				"&action=amsteam_submit_car_ajax&nonce=" +
				encodeURIComponent(
					$form.find('[name="amsteam_submit_car_nonce"]').val(),
				) +
				"&captcha_token=" +
				encodeURIComponent(captchaToken || "");

			$.post(vars.ajax_url, payload, function (res) {
				$form.data("submitting", false);
				$btn.removeClass("is-loading").prop("disabled", false);
				if (res && res.success) {
					$feedback
						.addClass("is-success")
						.text(res.data.message || "Saved!");
					if (res.data.redirect_url) {
						window.location.href = res.data.redirect_url;
					}
				} else {
					var errMsg =
						res && res.data && res.data.message
							? res.data.message
							: "Error";
					if (res && res.data && res.data.step_key) {
						var $targetPanel = $form.find(
							'.amsteam-wizard-panel[data-step-key="' +
								res.data.step_key +
								'"]',
						);
						if ($targetPanel.length) {
							var targetIdx = parseInt(
								$targetPanel.attr("data-step-index"),
								10,
							);
							if (!isNaN(targetIdx)) {
								self.goToStep($form, targetIdx);
							}
						}
					}
					$feedback.addClass("is-error").text(errMsg);
				}
			}).fail(function () {
				$form.data("submitting", false);
				$btn.removeClass("is-loading").prop("disabled", false);
				$feedback
					.addClass("is-error")
					.text("Network error. Please try again.");
			});
		},
	};

	$(document).ready(function () {
		AMSTEAM_SUBMIT.init();
	});
})(jQuery);
