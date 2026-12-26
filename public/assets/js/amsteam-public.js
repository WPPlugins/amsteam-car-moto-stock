(function ($) {
	'use strict';

	var AMSTEAM_PUBLIC = {
		init: function () {
			this.galleryProcess();
			this.mediaTabsProcess();
			this.singleMapProcess();
			this.shareLinkProcess();
			this.carsCarouselProcess();
			this.managersCarouselProcess();
			this.archiveSortProcess();
			this.initContactForms();
		},

		archiveSortProcess: function () {
			$(document).on(
				'change',
				'.amsteam-archive-sort-form .amsteam-sort-select',
				function () {
					var hasAjaxSearch =
						$('.amsteam-search-wrap[data-ajax-search="1"]').length >
							0 && $('.amsteam-cars-loop').length > 0;
					if (!hasAjaxSearch && this.form) {
						this.form.submit();
					}
				},
			);
		},

		galleryProcess: function () {
			var mainEl = document.querySelector('.amsteam-car-gallery-main');
			if (mainEl && typeof Swiper !== 'undefined') {
				var thumbsSwiper = null;
				var thumbsEl = document.querySelector(
					'.amsteam-car-gallery-thumbs',
				);
				if (thumbsEl) {
					thumbsSwiper = new Swiper(thumbsEl, {
						spaceBetween: 10,
						slidesPerView: 5,
						freeMode: true,
						watchSlidesProgress: true,
						breakpoints: {
							0: { slidesPerView: 3 },
							640: { slidesPerView: 5 },
						},
					});
				}

				new Swiper(mainEl, {
					spaceBetween: 10,
					navigation: {
						nextEl: '.amsteam-car-gallery-main .swiper-button-next',
						prevEl: '.amsteam-car-gallery-main .swiper-button-prev',
					},
					thumbs: thumbsSwiper ? { swiper: thumbsSwiper } : undefined,
				});
			}

			if (
				typeof GLightbox !== 'undefined' &&
				document.querySelector('.amsteam-lightbox-item')
			) {
				GLightbox({
					selector: '.amsteam-lightbox-item',
				});
			}
		},

		carsCarouselProcess: function () {
			var carousels = document.querySelectorAll('.amsteam-cars-carousel');
			if (!carousels.length || typeof Swiper === 'undefined') {
				return;
			}

			carousels.forEach(function (carouselEl) {
				new Swiper(carouselEl, {
					spaceBetween: 24,
					slidesPerView: 1,
					navigation: {
						nextEl: carouselEl.querySelector('.swiper-button-next'),
						prevEl: carouselEl.querySelector('.swiper-button-prev'),
					},
					breakpoints: {
						640: { slidesPerView: 2 },
						1024: { slidesPerView: 3 },
					},
				});
			});
		},

		managersCarouselProcess: function () {
			var carouselEl = document.querySelector(
				'.amsteam-managers-carousel',
			);
			if (carouselEl && typeof Swiper !== 'undefined') {
				new Swiper(carouselEl, {
					spaceBetween: 24,
					slidesPerView: 1,
					navigation: {
						nextEl: '.amsteam-managers-carousel .swiper-button-next',
						prevEl: '.amsteam-managers-carousel .swiper-button-prev',
					},
					breakpoints: {
						640: { slidesPerView: 2 },
						1024: { slidesPerView: 3 },
					},
				});
			}
		},

		mediaTabsProcess: function () {
			$(document).on('click', '.amsteam-media-tab', function () {
				var $tab = $(this);
				var target = $tab.attr('data-media-target');
				var $wrap = $tab.closest('.amsteam-single-gallery-wrap');

				if (!target || !$wrap.length) {
					return;
				}

				$wrap
					.find('.amsteam-media-tab')
					.removeClass('is-active')
					.attr('aria-selected', 'false');
				$tab.addClass('is-active').attr('aria-selected', 'true');

				$wrap
					.find('.amsteam-media-panel')
					.removeClass('is-active')
					.attr('hidden', 'hidden');
				$wrap
					.find(
						'.amsteam-media-panel[data-media-panel="' +
							target +
							'"]',
					)
					.addClass('is-active')
					.removeAttr('hidden');
			});
		},

		singleMapProcess: function () {
			var $canvas = $('.amsteam-single-map-canvas');
			if (!$canvas.length || typeof amsteam_public_vars === 'undefined') {
				return;
			}

			var lat = parseFloat($canvas.attr('data-lat'));
			var lng = parseFloat($canvas.attr('data-lng'));
			var title = $canvas.attr('data-title') || '';
			var zoom = parseInt(amsteam_public_vars.map_single_zoom, 10) || 15;
			var provider = amsteam_public_vars.map_provider || 'none';

			if (provider === 'none' || isNaN(lat) || isNaN(lng)) {
				return;
			}

			if (
				provider === 'google' &&
				typeof google !== 'undefined' &&
				typeof google.maps !== 'undefined'
			) {
				var pos = new google.maps.LatLng(lat, lng);
				var gMap = new google.maps.Map($canvas.get(0), {
					center: pos,
					zoom: zoom,
					mapTypeControl: false,
					styles: Array.isArray(amsteam_public_vars.google_map_style)
						? amsteam_public_vars.google_map_style
						: [],
				});

				new google.maps.Marker({
					position: pos,
					map: gMap,
					title: title,
				});
			} else if (provider === 'osm' && typeof L !== 'undefined') {
				var svgPin =
					'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 36" width="28" height="42">' +
					'<path fill="#2271b1" stroke="#ffffff" stroke-width="1.5" d="M12 1C6.48 1 2 5.48 2 11c0 7.5 10 23 10 23s10-15.5 10-23c0-5.52-4.48-10-10-10z"/>' +
					'<circle fill="#ffffff" cx="12" cy="11" r="4"/>' +
					'</svg>';

				var pinIcon = L.divIcon({
					html: svgPin,
					className: 'amsteam-leaflet-pin',
					iconSize: L.point(28, 42),
					iconAnchor: L.point(14, 42),
				});

				var lMap = L.map($canvas.get(0)).setView([lat, lng], zoom);
				var tileUrl =
					amsteam_public_vars.osm_tile_url ||
					'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png';

				L.tileLayer(tileUrl, {
					maxZoom: 19,
					attribution:
						'&copy; <a href="https://openstreetmap.org">OpenStreetMap</a>',
				}).addTo(lMap);

				L.marker([lat, lng], { icon: pinIcon }).addTo(lMap);
			}

			$(document).on('submit', '.amsteam-directions-form', function (e) {
				e.preventDefault();
				var $form = $(this);
				var origin = $form
					.find('.amsteam-directions-input')
					.val()
					.trim();
				var destLat = $form.attr('data-dest-lat');
				var destLng = $form.attr('data-dest-lng');

				if (!destLat || !destLng) {
					return;
				}

				var url =
					provider === 'google'
						? 'https://www.google.com/maps/dir/?api=1&origin=' +
							encodeURIComponent(origin) +
							'&destination=' +
							encodeURIComponent(destLat + ',' + destLng)
						: 'https://www.openstreetmap.org/directions?engine=fossgis_osrm_car&route=' +
							encodeURIComponent(';' + destLat + ',' + destLng);

				window.open(url, '_blank', 'noopener,noreferrer');
			});
		},

		shareLinkProcess: function () {
			$(document).on('click', '.amsteam-copy-link-btn', function () {
				var $btn = $(this);
				var url = $btn.attr('data-share-url') || window.location.href;
				var copiedText =
					typeof amsteam_public_vars !== 'undefined' &&
					amsteam_public_vars.copied_msg
						? amsteam_public_vars.copied_msg
						: 'Link copied!';

				if (navigator.clipboard && window.isSecureContext) {
					navigator.clipboard.writeText(url);
				}

				var $label = $btn.find('span').last();
				var origText = $label.text();
				$label.text(copiedText);
				setTimeout(function () {
					$label.text(origText);
				}, 2000);
			});
		},

		initContactForms: function () {
			var self = this;

			$(document).on(
				'submit',
				'.amsteam-contact-seller-form',
				function (e) {
					e.preventDefault();
					var $form = $(this);
					if ($form.data('submitting')) {
						return;
					}

					var $feedback = $form.find('.amsteam-form-feedback');
					$feedback.removeClass('is-success is-error').text('');

					var $name = $form.find('[name="sender_name"]');
					var $email = $form.find('[name="sender_email"]');
					var $message = $form.find('[name="message"]');

					var nameVal = $.trim($name.val() || '');
					var emailVal = $.trim($email.val() || '');
					var msgVal = $.trim($message.val() || '');
					var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

					if (nameVal.length < 2) {
						$feedback
							.addClass('is-error')
							.text(
								(typeof amsteam_public_vars !== 'undefined' &&
									amsteam_public_vars.err_name_required) ||
									'Please enter your name.',
							);
						$name.trigger('focus');
						return;
					}

					if (!emailRegex.test(emailVal)) {
						$feedback
							.addClass('is-error')
							.text(
								(typeof amsteam_public_vars !== 'undefined' &&
									amsteam_public_vars.err_email_invalid) ||
									'Please enter a valid email address.',
							);
						$email.trigger('focus');
						return;
					}

					if (msgVal.length < 5) {
						$feedback
							.addClass('is-error')
							.text(
								(typeof amsteam_public_vars !== 'undefined' &&
									amsteam_public_vars.err_message_required) ||
									'Please enter your message.',
							);
						$message.trigger('focus');
						return;
					}

					var provider =
						typeof amsteam_public_vars !== 'undefined'
							? amsteam_public_vars.captcha_provider
							: 'none';
					var siteKey =
						typeof amsteam_public_vars !== 'undefined'
							? amsteam_public_vars.captcha_site_key
							: '';

					if (
						provider === 'recaptcha_v3' &&
						siteKey &&
						typeof grecaptcha !== 'undefined' &&
						typeof grecaptcha.ready === 'function'
					) {
						grecaptcha.ready(function () {
							grecaptcha
								.execute(siteKey, { action: 'contact_form' })
								.then(function (token) {
									self.submitContactForm($form, token);
								})
								.catch(function () {
									self.submitContactForm($form, '');
								});
						});
						return;
					}

					if (
						provider === 'turnstile' &&
						siteKey &&
						typeof turnstile !== 'undefined'
					) {
						var $tsBox = $form.find('.amsteam-turnstile-holder');
						if (!$tsBox.length) {
							$tsBox = $(
								'<div class="amsteam-turnstile-holder"></div>',
							).appendTo($form);
						}
						$tsBox.empty();
						turnstile.render($tsBox[0], {
							sitekey: siteKey,
							size: 'invisible',
							callback: function (token) {
								self.submitContactForm($form, token);
							},
							'error-callback': function () {
								self.submitContactForm($form, '');
							},
						});
						return;
					}

					self.submitContactForm($form, '');
				},
			);
		},

		submitContactForm: function ($form, captchaToken) {
			var $btn = $form.find('button[type="submit"]');
			var $feedback = $form.find('.amsteam-form-feedback');

			$form.data('submitting', true);
			$btn.prop('disabled', true).addClass('is-loading');

			var payload = {
				action: 'amsteam_send_contact_message',
				nonce: $form.find('[name="amsteam_contact_nonce"]').val() || '',
				amsteam_website_hp:
					$form.find('[name="amsteam_website_hp"]').val() || '',
				car_id: $form.find('[name="car_id"]').val() || 0,
				manager_id: $form.find('[name="manager_id"]').val() || 0,
				dealer_id: $form.find('[name="dealer_id"]').val() || 0,
				sender_name: $.trim(
					$form.find('[name="sender_name"]').val() || '',
				),
				sender_email: $.trim(
					$form.find('[name="sender_email"]').val() || '',
				),
				sender_phone: $.trim(
					$form.find('[name="sender_phone"]').val() || '',
				),
				message: $.trim($form.find('[name="message"]').val() || ''),
				captcha_token: captchaToken || '',
			};

			$.ajax({
				type: 'POST',
				url: amsteam_public_vars.ajax_url,
				dataType: 'json',
				data: payload,
				success: function (res) {
					if (res && res.success) {
						$feedback
							.removeClass('is-error')
							.addClass('is-success')
							.text(
								(res.data && res.data.message) ||
									'Message sent successfully.',
							);
						$form[0].reset();
					} else {
						var errMsg =
							(res && res.data && res.data.message) ||
							'Error sending message.';
						$feedback
							.removeClass('is-success')
							.addClass('is-error')
							.text(errMsg);
						if (res && res.data && res.data.field) {
							$form
								.find('[name="' + res.data.field + '"]')
								.trigger('focus');
						}
					}
				},
				error: function () {
					$feedback
						.removeClass('is-success')
						.addClass('is-error')
						.text('Network error. Please try again.');
				},
				complete: function () {
					$form.data('submitting', false);
					$btn.prop('disabled', false).removeClass('is-loading');
				},
			});
		},
	};

	$(document).ready(function () {
		AMSTEAM_PUBLIC.init();
	});
})(jQuery);
