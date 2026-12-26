(function ($) {
	'use strict';

	var AMSTEAM_ADMIN = {
		init: function () {
			this.countrySelect2Process();
			this.colorPickerProcess();
			this.mediaUploaderProcess();
			this.metaboxTabsProcess();
			this.locationCascadeProcess();
			this.mapPickerProcess();
			this.carMetaboxProcess();
			this.packageMetaboxProcess();
			this.userPackageMetaboxProcess();
		},

		countrySelect2Process: function () {
			if ($.fn.select2 && $('.amsteam-country-select2').length) {
				$('.amsteam-country-select2').select2();
			}
		},

		colorPickerProcess: function () {
			if ($.fn.wpColorPicker && $('.amsteam-color-picker').length) {
				$('.amsteam-color-picker').wpColorPicker();
			}

			$('.amsteam-color-badge[data-color]').each(function () {
				var color = $(this).attr('data-color');
				if (color) {
					$(this).css('background-color', color);
				}
			});
		},

		mediaUploaderProcess: function () {
			if (typeof wp === 'undefined' || typeof wp.media === 'undefined') {
				return;
			}

			var mediaTitle =
				typeof amsteam_admin_vars !== 'undefined' &&
				amsteam_admin_vars.media_title
					? amsteam_admin_vars.media_title
					: 'Select Image';
			var mediaButton =
				typeof amsteam_admin_vars !== 'undefined' &&
				amsteam_admin_vars.media_button
					? amsteam_admin_vars.media_button
					: 'Use this image';

			$(document).on('click', '.amsteam-upload-icon-btn', function (e) {
				e.preventDefault();
				var $wrap = $(this).closest('.amsteam-icon-field-wrap');
				var frame = wp.media({
					title: mediaTitle,
					button: { text: mediaButton },
					library: { type: 'image' },
					multiple: false,
				});

				frame.on('select', function () {
					var attachment = frame
						.state()
						.get('selection')
						.first()
						.toJSON();
					$wrap.find('.amsteam-icon-id').val(attachment.id);
					$wrap.find('.amsteam-icon-url').val(attachment.url);
					$wrap.find('.amsteam-icon-preview').html(
						$('<img>', {
							src: attachment.url,
							alt: '',
						}),
					);
					$wrap
						.find('.amsteam-remove-icon-btn')
						.removeClass('hidden');
				});

				frame.open();
			});

			$(document).on('click', '.amsteam-remove-icon-btn', function (e) {
				e.preventDefault();
				var $wrap = $(this).closest('.amsteam-icon-field-wrap');
				$wrap.find('.amsteam-icon-id').val('');
				$wrap.find('.amsteam-icon-url').val('');
				$wrap.find('.amsteam-icon-preview').empty();
				$(this).addClass('hidden');
			});
		},

		metaboxTabsProcess: function () {
			$(document).on('click', '.amsteam-metabox-nav li', function () {
				var $tab = $(this);
				var target = $tab.attr('data-tab');
				var $wrap = $tab.closest('.amsteam-metabox-tabs-wrap');

				if (!target || !$wrap.length) {
					return;
				}

				$wrap.find('.amsteam-metabox-nav li').removeClass('is-active');
				$tab.addClass('is-active');

				var $panel = $wrap.find('#amsteam-tab-' + target);
				$wrap.find('.amsteam-metabox-panel').removeClass('is-active');
				$panel.addClass('is-active');

				$panel.find('.amsteam-map-picker').each(function () {
					var instance = $(this).data('amsMapInstance');
					if (instance && typeof instance.invalidate === 'function') {
						setTimeout(function () {
							instance.invalidate();
						}, 50);
					}
				});
			});
		},

		locationCascadeProcess: function () {
			if (typeof amsteam_admin_vars === 'undefined') {
				return;
			}

			var ajaxUrl = amsteam_admin_vars.ajax_url;
			var nonce = amsteam_admin_vars.nonce;
			var $wrap = $(
				'.amsteam-select-meta-box-wrap, .amsteam-car-select-meta-box-wrap',
			).closest('form, #poststuff');

			if (!$wrap.length) {
				$wrap = $(document);
			}

			var $countrySelect = $wrap.find('.amsteam-car-country-ajax');
			var $stateSelect = $wrap.find('.amsteam-car-state-ajax');
			var $citySelect = $wrap.find('.amsteam-car-city-ajax');
			var $neighborhoodSelect = $wrap.find(
				'.amsteam-car-neighborhood-ajax',
			);

			if (
				amsteam_admin_vars.enable_filter_location === '1' &&
				$.fn.select2
			) {
				$countrySelect.select2();
				$stateSelect.select2();
				$citySelect.select2();
				$neighborhoodSelect.select2();
			}

			var getStatesByCountry = function () {
				if (!$countrySelect.length || !$stateSelect.length) {
					return;
				}

				var selectedCountry = $countrySelect.val();
				var isSlug = $stateSelect.attr('data-slug');
				if (typeof isSlug === 'undefined') {
					isSlug = '1';
				}

				$.ajax({
					type: 'POST',
					url: ajaxUrl,
					data: {
						action: 'amsteam_get_states_by_country_ajax',
						nonce: nonce,
						country: selectedCountry,
						type: 0,
						is_slug: isSlug,
					},
					beforeSend: function () {
						$stateSelect.parent().find('.amsteam-loading').remove();
						$stateSelect
							.parent()
							.append(
								'<span class="amsteam-loading spinner is-active"></span>',
							);
					},
					success: function (response) {
						if (
							response &&
							response.success &&
							response.data &&
							typeof response.data.html !== 'undefined'
						) {
							$stateSelect.html(response.data.html);
							var valSelected =
								$stateSelect.attr('data-selected');
							if (
								typeof valSelected !== 'undefined' &&
								valSelected !== ''
							) {
								$stateSelect.val(valSelected);
								$stateSelect.removeAttr('data-selected');
							}
							$stateSelect.trigger('change');
						}
					},
					complete: function () {
						$stateSelect.parent().find('.amsteam-loading').remove();
					},
				});
			};

			var getCitiesByState = function () {
				if (!$stateSelect.length || !$citySelect.length) {
					return;
				}

				var selectedState = $stateSelect.val();
				var isSlug = $citySelect.attr('data-slug');
				if (typeof isSlug === 'undefined') {
					isSlug = '1';
				}

				$.ajax({
					type: 'POST',
					url: ajaxUrl,
					data: {
						action: 'amsteam_get_cities_by_state_ajax',
						nonce: nonce,
						state: selectedState,
						type: 0,
						is_slug: isSlug,
					},
					beforeSend: function () {
						$citySelect.parent().find('.amsteam-loading').remove();
						$citySelect
							.parent()
							.append(
								'<span class="amsteam-loading spinner is-active"></span>',
							);
					},
					success: function (response) {
						if (
							response &&
							response.success &&
							response.data &&
							typeof response.data.html !== 'undefined'
						) {
							$citySelect.html(response.data.html);
							var valSelected = $citySelect.attr('data-selected');
							if (
								typeof valSelected !== 'undefined' &&
								valSelected !== ''
							) {
								$citySelect.val(valSelected);
								$citySelect.removeAttr('data-selected');
							}
							$citySelect.trigger('change');
						}
					},
					complete: function () {
						$citySelect.parent().find('.amsteam-loading').remove();
					},
				});
			};

			var getNeighborhoodsByCity = function () {
				if (!$citySelect.length || !$neighborhoodSelect.length) {
					return;
				}

				var selectedCity = $citySelect.val();
				var isSlug = $neighborhoodSelect.attr('data-slug');
				if (typeof isSlug === 'undefined') {
					isSlug = '1';
				}

				$.ajax({
					type: 'POST',
					url: ajaxUrl,
					data: {
						action: 'amsteam_get_neighborhoods_by_city_ajax',
						nonce: nonce,
						city: selectedCity,
						type: 0,
						is_slug: isSlug,
					},
					beforeSend: function () {
						$neighborhoodSelect
							.parent()
							.find('.amsteam-loading')
							.remove();
						$neighborhoodSelect
							.parent()
							.append(
								'<span class="amsteam-loading spinner is-active"></span>',
							);
					},
					success: function (response) {
						if (
							response &&
							response.success &&
							response.data &&
							typeof response.data.html !== 'undefined'
						) {
							$neighborhoodSelect.html(response.data.html);
							var valSelected =
								$neighborhoodSelect.attr('data-selected');
							if (
								typeof valSelected !== 'undefined' &&
								valSelected !== ''
							) {
								$neighborhoodSelect.val(valSelected);
								$neighborhoodSelect.removeAttr('data-selected');
							}
						}
					},
					complete: function () {
						$neighborhoodSelect
							.parent()
							.find('.amsteam-loading')
							.remove();
					},
				});
			};

			if ($countrySelect.length && $stateSelect.length) {
				getStatesByCountry();
				$countrySelect.on('change', function () {
					getStatesByCountry();
				});
			}

			if ($stateSelect.length && $citySelect.length) {
				if (!$countrySelect.length) {
					getCitiesByState();
				}
				$stateSelect.on('change', function () {
					getCitiesByState();
				});
			}

			if ($citySelect.length && $neighborhoodSelect.length) {
				if (!$stateSelect.length) {
					getNeighborhoodsByCity();
				}
				$citySelect.on('change', function () {
					getNeighborhoodsByCity();
				});
			}
		},

		mapPickerProcess: function () {
			var $pickers = $('.amsteam-map-picker');
			if (!$pickers.length || typeof amsteam_admin_vars === 'undefined') {
				return;
			}

			var provider = amsteam_admin_vars.map_provider || 'none';
			if (provider === 'none') {
				$pickers.hide();
				return;
			}

			var defaultLat =
				parseFloat(amsteam_admin_vars.map_default_lat) || 40.7128;
			var defaultLng =
				parseFloat(amsteam_admin_vars.map_default_lng) || -74.006;
			var defaultZoom =
				parseInt(amsteam_admin_vars.map_default_zoom, 10) || 12;
			var notFoundMsg =
				amsteam_admin_vars.map_not_found || 'Address not found.';

			var parseCoords = function (str) {
				if (!str || typeof str !== 'string') {
					return null;
				}
				var parts = str.split(',');
				if (parts.length !== 2) {
					return null;
				}
				var lat = parseFloat(parts.shift().trim());
				var lng = parseFloat(parts.shift().trim());
				if (isNaN(lat) || isNaN(lng)) {
					return null;
				}
				return { lat: lat, lng: lng };
			};

			var formatCoords = function (lat, lng) {
				return lat.toFixed(6) + ', ' + lng.toFixed(6);
			};

			var updateGeoFields = function ($picker, geo) {
				if (!geo) {
					return;
				}
				$picker
					.find('.amsteam-geo-country-code')
					.val(geo.country_code || '');
				$picker.find('.amsteam-geo-country').val(geo.country || '');
				$picker.find('.amsteam-geo-state').val(geo.state || '');
				$picker.find('.amsteam-geo-city').val(geo.city || '');
				$picker
					.find('.amsteam-geo-neighborhood')
					.val(geo.neighborhood || '');
			};

			$pickers.each(function () {
				var $picker = $(this);
				var $canvas = $picker.find('.amsteam-map-canvas');
				var $searchInput = $picker.find('.amsteam-map-search-input');
				var $findBtn = $picker.find('.amsteam-map-find-btn');

				var addressTarget = $picker.attr('data-address-target');
				var locationTarget = $picker.attr('data-location-target');
				var $addressInput = addressTarget ? $(addressTarget) : $();
				var $locationInput = locationTarget ? $(locationTarget) : $();

				var initialCoords = parseCoords($locationInput.val());
				var startLat = initialCoords ? initialCoords.lat : defaultLat;
				var startLng = initialCoords ? initialCoords.lng : defaultLng;
				var startZoom = initialCoords ? 15 : defaultZoom;

				var syncInputs = function (lat, lng, addressText, geoParts) {
					if ($locationInput.length) {
						$locationInput.val(formatCoords(lat, lng));
					}
					if (typeof addressText === 'string' && addressText !== '') {
						$searchInput.val(addressText);
						if ($addressInput.length) {
							$addressInput.val(addressText);
						}
					}
					if (geoParts) {
						updateGeoFields($picker, geoParts);
					}
				};

				if ($addressInput.length) {
					$addressInput.on('input', function () {
						$searchInput.val($(this).val());
					});
				}

				if (
					provider === 'google' &&
					typeof google !== 'undefined' &&
					typeof google.maps !== 'undefined'
				) {
					var gCenter = new google.maps.LatLng(startLat, startLng);
					var gMap = new google.maps.Map($canvas.get(0), {
						center: gCenter,
						zoom: startZoom,
						mapTypeControl: false,
						streetViewControl: false,
						styles: Array.isArray(
							amsteam_admin_vars.google_map_style,
						)
							? amsteam_admin_vars.google_map_style
							: [],
					});

					var gMarker = new google.maps.Marker({
						position: gCenter,
						map: gMap,
						draggable: true,
					});

					var geocoder = new google.maps.Geocoder();

					var parseGoogleComponents = function (components) {
						var geo = {
							country_code: '',
							country: '',
							state: '',
							city: '',
							neighborhood: '',
						};
						if (!Array.isArray(components)) {
							return geo;
						}
						components.forEach(function (comp) {
							if (comp.types.indexOf('country') !== -1) {
								geo.country_code = comp.short_name || '';
								geo.country = comp.long_name || '';
							} else if (
								comp.types.indexOf(
									'administrative_area_level_1',
								) !== -1
							) {
								geo.state = comp.long_name || '';
							} else if (
								comp.types.indexOf('locality') !== -1 ||
								comp.types.indexOf('postal_town') !== -1
							) {
								geo.city = comp.long_name || '';
							} else if (
								comp.types.indexOf('sublocality') !== -1 ||
								comp.types.indexOf('neighborhood') !== -1
							) {
								geo.neighborhood = comp.long_name || '';
							}
						});
						return geo;
					};

					var reverseGeocodeGoogle = function (latLng) {
						geocoder.geocode(
							{ location: latLng },
							function (results, status) {
								if (status === 'OK' && results && results[0]) {
									var geo = parseGoogleComponents(
										results[0].address_components,
									);
									syncInputs(
										latLng.lat(),
										latLng.lng(),
										results[0].formatted_address,
										geo,
									);
								} else {
									syncInputs(latLng.lat(), latLng.lng());
								}
							},
						);
					};

					var searchGoogleAddress = function () {
						var query = $searchInput.val().trim();
						if (!query) {
							return;
						}
						geocoder.geocode(
							{ address: query },
							function (results, status) {
								if (status === 'OK' && results && results[0]) {
									var loc = results[0].geometry.location;
									var geo = parseGoogleComponents(
										results[0].address_components,
									);
									gMap.setCenter(loc);
									gMap.setZoom(15);
									gMarker.setPosition(loc);
									syncInputs(
										loc.lat(),
										loc.lng(),
										results[0].formatted_address,
										geo,
									);
								} else {
									window.alert(notFoundMsg);
								}
							},
						);
					};

					if (
						typeof google.maps.places !== 'undefined' &&
						typeof google.maps.places.Autocomplete !== 'undefined'
					) {
						var acOptions = {};
						if (
							Array.isArray(amsteam_admin_vars.map_countries) &&
							amsteam_admin_vars.map_countries.length > 0
						) {
							acOptions.componentRestrictions = {
								country: amsteam_admin_vars.map_countries.slice(
									0,
									5,
								),
							};
						}
						var autocomplete = new google.maps.places.Autocomplete(
							$searchInput.get(0),
						);

						autocomplete.bindTo('bounds', gMap);
						autocomplete.addListener('place_changed', function () {
							var place = autocomplete.getPlace();
							if (!place.geometry || !place.geometry.location) {
								return;
							}
							var loc = place.geometry.location;
							var geo = parseGoogleComponents(
								place.address_components,
							);
							gMap.setCenter(loc);
							gMap.setZoom(15);
							gMarker.setPosition(loc);
							syncInputs(
								loc.lat(),
								loc.lng(),
								place.formatted_address || $searchInput.val(),
								geo,
							);
						});
					}

					google.maps.event.addListener(
						gMarker,
						'dragend',
						function () {
							reverseGeocodeGoogle(gMarker.getPosition());
						},
					);

					google.maps.event.addListener(gMap, 'click', function (e) {
						gMarker.setPosition(e.latLng);
						reverseGeocodeGoogle(e.latLng);
					});

					$findBtn.on('click', function (e) {
						e.preventDefault();
						searchGoogleAddress();
					});

					$searchInput.on('keydown', function (e) {
						if (e.key === 'Enter') {
							e.preventDefault();
							searchGoogleAddress();
						}
					});

					if ($locationInput.length) {
						$locationInput.on('change', function () {
							var c = parseCoords($(this).val());
							if (c) {
								var pos = new google.maps.LatLng(c.lat, c.lng);
								gMap.setCenter(pos);
								gMarker.setPosition(pos);
							}
						});
					}

					$picker.data('amsMapInstance', {
						invalidate: function () {
							var center = gMap.getCenter();
							google.maps.event.trigger(gMap, 'resize');
							gMap.setCenter(center);
						},
					});
				} else if (provider === 'osm' && typeof L !== 'undefined') {
					var svgPin =
						'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 36" width="28" height="42">' +
						'<path fill="#d63638" stroke="#ffffff" stroke-width="1.5" d="M12 1C6.48 1 2 5.48 2 11c0 7.5 10 23 10 23s10-15.5 10-23c0-5.52-4.48-10-10-10z"/>' +
						'<circle fill="#ffffff" cx="12" cy="11" r="4"/>' +
						'</svg>';

					var pinIcon = L.divIcon({
						html: svgPin,
						className: 'amsteam-leaflet-pin',
						iconSize: L.point(28, 42),
						iconAnchor: L.point(14, 42),
						popupAnchor: L.point(0, -38),
					});

					var lMap = L.map($canvas.get(0)).setView(
						[startLat, startLng],
						startZoom,
					);

					var osmTileUrl =
						amsteam_admin_vars.osm_tile_url ||
						'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png';

					L.tileLayer(osmTileUrl, {
						maxZoom: 19,
						attribution:
							'&copy; <a href="https://openstreetmap.org">OpenStreetMap</a>',
					}).addTo(lMap);

					var lMarker = L.marker([startLat, startLng], {
						draggable: true,
						icon: pinIcon,
					}).addTo(lMap);

					var parseNominatimAddress = function (addr) {
						if (!addr) {
							return null;
						}
						return {
							country_code: addr.country_code
								? addr.country_code.toUpperCase()
								: '',
							country: addr.country || '',
							state:
								addr.state ||
								addr.region ||
								addr.province ||
								'',
							city:
								addr.city ||
								addr.town ||
								addr.village ||
								addr.municipality ||
								'',
							neighborhood:
								addr.suburb ||
								addr.city_district ||
								addr.neighbourhood ||
								addr.quarter ||
								'',
						};
					};

					var reverseGeocodeOSM = function (lat, lng) {
						$.ajax({
							type: 'POST',
							url: amsteam_admin_vars.ajax_url,
							dataType: 'json',
							data: {
								action: 'amsteam_geocode_osm_ajax',
								nonce: amsteam_admin_vars.nonce,
								mode: 'reverse',
								lat: lat,
								lng: lng,
							},
							success: function (res) {
								var data = res && res.success ? res.data : null;
								if (data && data.display_name) {
									var geo = parseNominatimAddress(
										data.address,
									);
									syncInputs(
										lat,
										lng,
										data.display_name,
										geo,
									);
								} else {
									syncInputs(lat, lng);
								}
							},
							error: function () {
								syncInputs(lat, lng);
							},
						});
					};

					var searchOSMAddress = function () {
						var query = $searchInput.val().trim();
						if (!query) {
							return;
						}
						$findBtn.prop('disabled', true);
						$.ajax({
							type: 'POST',
							url: amsteam_admin_vars.ajax_url,
							dataType: 'json',
							data: {
								action: 'amsteam_geocode_osm_ajax',
								nonce: amsteam_admin_vars.nonce,
								mode: 'search',
								query: query,
							},
							success: function (res) {
								var results =
									res && res.success ? res.data : null;
								if (
									Array.isArray(results) &&
									results.length > 0
								) {
									var item = results.shift();
									var lat = parseFloat(item.lat);
									var lng = parseFloat(item.lon);
									var geo = parseNominatimAddress(
										item.address,
									);
									lMap.setView([lat, lng], 15);
									lMarker.setLatLng([lat, lng]);
									syncInputs(
										lat,
										lng,
										item.display_name,
										geo,
									);
								} else {
									window.alert(notFoundMsg);
								}
							},
							error: function () {
								window.alert(notFoundMsg);
							},
							complete: function () {
								$findBtn.prop('disabled', false);
							},
						});
					};

					lMarker.on('dragend', function () {
						var pos = lMarker.getLatLng();
						reverseGeocodeOSM(pos.lat, pos.lng);
					});

					lMap.on('click', function (e) {
						lMarker.setLatLng(e.latlng);
						reverseGeocodeOSM(e.latlng.lat, e.latlng.lng);
					});

					$findBtn.on('click', function (e) {
						e.preventDefault();
						searchOSMAddress();
					});

					$searchInput.on('keydown', function (e) {
						if (e.key === 'Enter') {
							e.preventDefault();
							searchOSMAddress();
						}
					});

					if ($locationInput.length) {
						$locationInput.on('change', function () {
							var c = parseCoords($(this).val());
							if (c) {
								lMap.setView([c.lat, c.lng], lMap.getZoom());
								lMarker.setLatLng([c.lat, c.lng]);
							}
						});
					}

					$picker.data('amsMapInstance', {
						invalidate: function () {
							lMap.invalidateSize();
						},
					});
				}
			});
		},

		carMetaboxProcess: function () {
			if (!$('#amsteam_car_details').length) {
				return;
			}

			// 1. Live Price Preview, Validation & Price on Call Toggle.
			var $priceBox = $('.amsteam-price-box');
			var $priceInput = $('#amsteam_car_price');
			var $unitSelect = $('#amsteam_car_price_unit');
			var $previewEl = $('#amsteam-price-preview');
			var $priceError = $('#amsteam-price-error');
			var $priceOnCall = $('#amsteam_car_price_on_call');
			var $priceTargets = $('.amsteam-price-toggle-target');

			var formatPricePreview = function (isBlur) {
				if (!$priceBox.length || !$previewEl.length) {
					return;
				}
				var rawStr = $priceInput.val().trim();
				if (rawStr === '') {
					$priceInput.removeClass('amsteam-input-invalid');
					$priceError.addClass('hidden');
					$previewEl.text('–');
					return;
				}

				var cleaned = rawStr.replace(/\s+/g, '');
				var pattern = isBlur ? /^\d+([.,]\d+)?$/ : /^\d+([.,]\d*)?$/;

				if (!pattern.test(cleaned)) {
					$priceInput.addClass('amsteam-input-invalid');
					$priceError.removeClass('hidden');
					$previewEl.text('–');
					return;
				}

				var normalized = cleaned.replace(',', '.');
				if (isBlur && normalized.slice(-1) === '.') {
					normalized = normalized.slice(0, -1);
					$priceInput.val(normalized);
				}

				$priceInput.removeClass('amsteam-input-invalid');
				$priceError.addClass('hidden');

				var raw = parseFloat(normalized);
				if (isNaN(raw)) {
					$previewEl.text('–');
					return;
				}

				var unit = parseInt($unitSelect.val(), 10) || 1;
				var total = raw * unit;
				var sign = $priceBox.attr('data-currency-sign') || '$';
				var pos = $priceBox.attr('data-currency-pos') || 'before';
				var thousandSep = $priceBox.attr('data-thousand-sep') || ',';
				var decimalSep = $priceBox.attr('data-decimal-sep') || '.';
				var configuredDecimals =
					parseInt($priceBox.attr('data-decimals'), 10) || 0;
				var dotPos = normalized.indexOf('.');
				var enteredDecimals =
					dotPos !== -1
						? Math.min(normalized.length - dotPos - 1, 2)
						: 0;
				var decimals = Math.max(configuredDecimals, enteredDecimals);

				var fixed = total.toFixed(decimals);
				var parts = fixed.split('.');

				var intPart = parts
					.shift()
					.replace(/\B(?=(\d{3})+(?!\d))/g, thousandSep);
				parts.unshift(intPart);

				if (parts.length > 1 && configuredDecimals === 0) {
					parts[1] = parts[1].replace(/0+$/, '');
				}
				var formatted =
					parts.length > 1 && parts[1] !== ''
						? parts.join(decimalSep)
						: parts[0];

				if (pos === 'after') {
					$previewEl.text(formatted + ' ' + sign);
				} else {
					$previewEl.text(sign + formatted);
				}
			};

			var togglePriceOnCall = function () {
				var isOnCall = $priceOnCall.is(':checked');
				$priceTargets.toggleClass(
					'amsteam-price-fields-disabled',
					isOnCall,
				);
				$priceTargets.find('input, select').prop('disabled', isOnCall);
				if (isOnCall) {
					$priceInput.removeClass('amsteam-input-invalid');
					$priceError.addClass('hidden');
				} else {
					formatPricePreview(true);
				}
			};

			if ($priceInput.length) {
				formatPricePreview(true);
				$priceInput.on('input', function () {
					formatPricePreview(false);
				});
				$priceInput.on('blur change', function () {
					formatPricePreview(true);
				});
				$unitSelect.on('change', function () {
					formatPricePreview(true);
				});
			}

			if ($priceOnCall.length) {
				togglePriceOnCall();
				$priceOnCall.on('change', togglePriceOnCall);
			}

			// 2. Additional Specifications Repeater.
			$('#amsteam-add-repeater-row').on('click', function (e) {
				e.preventDefault();
				var $tr = $('<tr>');
				var $tdTitle = $('<td>').append(
					$('<input>', {
						type: 'text',
						name: 'amsteam_meta_car_additional_features[title][]',
						value: '',
						class: 'widefat',
					}),
				);
				var $tdValue = $('<td>').append(
					$('<input>', {
						type: 'text',
						name: 'amsteam_meta_car_additional_features[value][]',
						value: '',
						class: 'widefat',
					}),
				);
				var $tdAction = $('<td>').append(
					$('<button>', {
						type: 'button',
						class: 'button button-link-delete amsteam-remove-repeater-row',
						text: '\u00d7',
					}),
				);
				$tr.append($tdTitle, $tdValue, $tdAction);
				$('#amsteam-additional-features-table tbody').append($tr);
			});

			$(document).on(
				'click',
				'.amsteam-remove-repeater-row',
				function (e) {
					e.preventDefault();
					$(this).closest('tr').remove();
				},
			);

			// 3. Features Tab: Toggle All & Quick AJAX Add.
			$(document).on(
				'click',
				'.amsteam-toggle-feature-group',
				function (e) {
					e.preventDefault();
					var $group = $(this).closest('.amsteam-feature-group');
					var $boxes = $group.find('input[type="checkbox"]');
					var allChecked =
						$boxes.length > 0 &&
						$boxes.filter(':checked').length === $boxes.length;
					$boxes.prop('checked', !allChecked);
				},
			);

			$('#amsteam-add-feature-btn').on('click', function (e) {
				e.preventDefault();
				var $btn = $(this);
				var $nameInput = $('#amsteam-new-feature-name');
				var $parentSelect = $('#amsteam-new-feature-parent');
				var name = $nameInput.val().trim();
				var parentId = parseInt($parentSelect.val(), 10) || 0;

				if (!name || typeof amsteam_admin_vars === 'undefined') {
					return;
				}

				$btn.prop('disabled', true);
				$.ajax({
					type: 'POST',
					url: amsteam_admin_vars.ajax_url,
					data: {
						action: 'amsteam_add_car_feature_ajax',
						nonce: amsteam_admin_vars.car_meta_nonce,
						name: name,
						parent: parentId,
					},
					success: function (res) {
						if (res && res.success && res.data) {
							var term = res.data;
							var $targetGroup = $(
								'.amsteam-feature-group[data-group-id="' +
									term.parent +
									'"] .amsteam-feature-list',
							);
							if (
								$targetGroup.length &&
								!$targetGroup.find(
									'input[value="' + term.term_id + '"]',
								).length
							) {
								var $label = $('<label>', {
									class: 'amsteam-checkbox-label',
								});
								$label.append(
									$('<input>', {
										type: 'checkbox',
										name: 'amsteam_car_features[]',
										value: term.term_id,
										checked: true,
									}),
								);
								$label.append(' ');
								$label.append($('<span>').text(term.name));
								$targetGroup.append($label);
							}
							$nameInput.val('');
						} else if (res && res.data && res.data.message) {
							window.alert(res.data.message);
						}
					},
					complete: function () {
						$btn.prop('disabled', false);
					},
				});
			});

			// 4. Gallery Images (Multiple Select + Drag-and-Drop Sort).
			var syncMediaIds = function ($list, $hiddenInput) {
				var ids = [];
				$list.children('li').each(function () {
					var id = $(this).attr('data-id');
					if (id) {
						ids.push(id);
					}
				});
				$hiddenInput.val(ids.join('|'));
			};

			var $galleryList = $('#amsteam-car-gallery-list');
			var $galleryInput = $('#amsteam_car_images');

			if ($galleryList.length && $.fn.sortable) {
				$galleryList.sortable({
					update: function () {
						syncMediaIds($galleryList, $galleryInput);
					},
				});
			}

			$('#amsteam-add-gallery-images').on('click', function (e) {
				e.preventDefault();
				if (
					typeof wp === 'undefined' ||
					typeof wp.media === 'undefined'
				) {
					return;
				}
				var frame = wp.media({
					library: { type: 'image' },
					multiple: true,
				});
				frame.on('select', function () {
					var selection = frame.state().get('selection').toJSON();
					selection.forEach(function (att) {
						if (
							!$galleryList.find('li[data-id="' + att.id + '"]')
								.length
						) {
							var thumbUrl =
								att.sizes && att.sizes.thumbnail
									? att.sizes.thumbnail.url
									: att.url;
							var $li = $('<li>', {
								class: 'amsteam-gallery-item',
								'data-id': att.id,
							});
							$li.append($('<img>', { src: thumbUrl, alt: '' }));
							$li.append(
								$('<button>', {
									type: 'button',
									class: 'amsteam-remove-media-item',
									html: '&times;',
								}),
							);
							$galleryList.append($li);
						}
					});
					syncMediaIds($galleryList, $galleryInput);
				});
				frame.open();
			});

			// 5. File Attachments (Multiple Select).
			var $attList = $('#amsteam-car-attachments-list');
			var $attInput = $('#amsteam_car_attachments');

			$('#amsteam-add-attachments').on('click', function (e) {
				e.preventDefault();
				if (
					typeof wp === 'undefined' ||
					typeof wp.media === 'undefined'
				) {
					return;
				}
				var frame = wp.media({
					multiple: true,
				});
				frame.on('select', function () {
					var selection = frame.state().get('selection').toJSON();
					selection.forEach(function (att) {
						if (
							!$attList.find('li[data-id="' + att.id + '"]')
								.length
						) {
							var $li = $('<li>', {
								class: 'amsteam-attachment-item',
								'data-id': att.id,
							});
							$li.append(
								$('<span>', {
									class: 'dashicons dashicons-media-default',
								}),
							);
							$li.append(
								$('<a>', {
									href: att.url,
									target: '_blank',
									rel: 'noopener noreferrer',
								}).text(att.filename || att.title),
							);
							$li.append(
								$('<button>', {
									type: 'button',
									class: 'button button-link-delete amsteam-remove-media-item',
								}).text('Remove'),
							);
							$attList.append($li);
						}
					});
					syncMediaIds($attList, $attInput);
				});
				frame.open();
			});

			$(document).on('click', '.amsteam-remove-media-item', function (e) {
				e.preventDefault();
				var $li = $(this).closest('li');
				var $list = $li.parent();
				var $hidden = $list.siblings('input[type="hidden"]');
				$li.remove();
				syncMediaIds($list, $hidden);
			});

			// 6. Virtual Tour 360 & Contact Mode Subpanels.
			$(document).on(
				'change',
				'.amsteam-virtual-type-radio',
				function () {
					var mode = $(this).val();
					$('.amsteam-virtual-panel').addClass('hidden');
					$(
						'.amsteam-virtual-panel[data-virtual-mode="' +
							mode +
							'"]',
					).removeClass('hidden');
				},
			);

			$(document).on(
				'change',
				'.amsteam-contact-mode-radio',
				function () {
					var mode = $(this).val();
					$('.amsteam-contact-subpanel').addClass('hidden');
					$(
						'.amsteam-contact-subpanel[data-contact-mode="' +
							mode +
							'"]',
					).removeClass('hidden');
				},
			);

			// 7. External Video URL Button & Local MP4 Upload.
			var $videoUrlInput = $('#amsteam_car_video_url');
			var $openVideoBtn = $('#amsteam-open-video-btn');

			if ($videoUrlInput.length && $openVideoBtn.length) {
				$videoUrlInput.on('input change', function () {
					var url = $(this).val().trim();
					if (url !== '' && /^https?:\/\//i.test(url)) {
						$openVideoBtn.attr('href', url).removeClass('disabled');
					} else {
						$openVideoBtn.attr('href', '#').addClass('disabled');
					}
				});

				$openVideoBtn.on('click', function (e) {
					if ($(this).hasClass('disabled')) {
						e.preventDefault();
					}
				});
			}

			$(document).on('click', '.amsteam-upload-video-btn', function (e) {
				e.preventDefault();
				if (
					typeof wp === 'undefined' ||
					typeof wp.media === 'undefined'
				) {
					return;
				}
				var $wrap = $(this).closest('.amsteam-video-file-wrap');
				var frame = wp.media({
					library: { type: 'video' },
					multiple: false,
				});

				frame.on('select', function () {
					var attachment = frame
						.state()
						.get('selection')
						.first()
						.toJSON();
					$wrap.find('.amsteam-video-file-id').val(attachment.id);
					$wrap.find('.amsteam-video-file-url').val(attachment.url);
					$wrap
						.find('.amsteam-remove-video-btn')
						.removeClass('hidden');
				});

				frame.open();
			});

			$(document).on('click', '.amsteam-remove-video-btn', function (e) {
				e.preventDefault();
				var $wrap = $(this).closest('.amsteam-video-file-wrap');
				$wrap.find('.amsteam-video-file-id').val('');
				$wrap.find('.amsteam-video-file-url').val('');
				$(this).addClass('hidden');
			});
		},

		packageMetaboxProcess: function () {
			var $wrap = $('.amsteam-package-metabox-wrap');
			if (!$wrap.length) {
				return;
			}

			var bindToggle = function (checkboxSelector, targetSelector) {
				var $cb = $(checkboxSelector);
				var $targets = $(targetSelector);
				if (!$cb.length || !$targets.length) {
					return;
				}
				var update = function () {
					var checked = $cb.is(':checked');
					$targets.toggleClass(
						'amsteam-price-fields-disabled',
						checked,
					);
					$targets.find('input, select').prop('disabled', checked);
				};
				update();
				$cb.on('change', update);
			};

			bindToggle('#amsteam_package_free', '.amsteam-pkg-price-target');
			bindToggle(
				'#amsteam_package_unlimited_time',
				'.amsteam-pkg-time-target',
			);
			bindToggle(
				'#amsteam_package_unlimited_listing',
				'.amsteam-pkg-listings-target',
			);
		},

		userPackageMetaboxProcess: function () {
			var $wrap = $('.amsteam-user-package-metabox-wrap');
			if (!$wrap.length) {
				return;
			}

			var bindToggle = function (checkboxSelector, targetSelector) {
				var $cb = $(checkboxSelector);
				var $targets = $(targetSelector);
				if (!$cb.length || !$targets.length) {
					return;
				}
				var update = function () {
					var checked = $cb.is(':checked');
					$targets.toggleClass(
						'amsteam-price-fields-disabled',
						checked,
					);
					$targets.find('input, select').prop('disabled', checked);
				};
				update();
				$cb.on('change', update);
			};

			bindToggle(
				'#amsteam_user_package_unlimited_listing',
				'.amsteam-upkg-listings-target',
			);
			bindToggle(
				'#amsteam_user_package_unlimited_time',
				'.amsteam-upkg-time-target',
			);

			var $pkgSelect = $('#amsteam_user_package_id');
			$pkgSelect.on('change', function () {
				var $opt = $(this).find('option:selected');
				var pkgId = parseInt($(this).val(), 10) || 0;
				if (!pkgId) {
					return;
				}

				var listings = parseInt($opt.attr('data-listings'), 10) || 0;
				var unlimListings =
					parseInt($opt.attr('data-unlimited-listing'), 10) === 1;
				var featured = parseInt($opt.attr('data-featured'), 10) || 0;
				var timeUnit = parseInt($opt.attr('data-time-unit'), 10) || 30;
				var period = $opt.attr('data-period') || 'Day';
				var unlimTime =
					parseInt($opt.attr('data-unlimited-time'), 10) === 1;

				$('#amsteam_user_package_number_listings').val(listings);
				$('#amsteam_user_package_unlimited_listing')
					.prop('checked', unlimListings)
					.trigger('change');
				$('#amsteam_user_package_number_featured').val(featured);
				$('#amsteam_user_package_unlimited_time')
					.prop('checked', unlimTime)
					.trigger('change');

				var baseStr = $('#amsteam_user_package_activate_date').val();
				var baseDate = baseStr
					? new Date(baseStr + 'T00:00:00')
					: new Date();
				if (!isNaN(baseDate.getTime())) {
					if (period === 'Day') {
						baseDate.setDate(baseDate.getDate() + timeUnit);
					} else if (period === 'Week') {
						baseDate.setDate(baseDate.getDate() + timeUnit * 7);
					} else if (period === 'Month') {
						baseDate.setMonth(baseDate.getMonth() + timeUnit);
					} else if (period === 'Year') {
						baseDate.setFullYear(baseDate.getFullYear() + timeUnit);
					}
					var yyyy = baseDate.getFullYear();
					var mm = String(baseDate.getMonth() + 1).padStart(2, '0');
					var dd = String(baseDate.getDate()).padStart(2, '0');
					$('#amsteam_user_package_expire_date').val(
						yyyy + '-' + mm + '-' + dd,
					);
				}
			});
		},
	};

	$(document).ready(function () {
		AMSTEAM_ADMIN.init();
	});
})(jQuery);
