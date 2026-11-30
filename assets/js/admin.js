(function ($) {
	'use strict';

	$(function () {
		if ($.fn.wpColorPicker) {
			$('.ac-color-picker').wpColorPicker();
		}

		$(document).on('click', '.ac-media-upload-btn', function (e) {
			e.preventDefault();
			const $btn = $(this);
			const $wrap = $btn.closest('.ac-media-field');
			const $input = $wrap.find('.ac-media-id-input');
			const $preview = $wrap.find('.ac-media-preview');

			const frame = wp.media({
				title: $btn.data('title') || 'Select Image',
				button: { text: $btn.data('button') || 'Use Image' },
				multiple: false,
			});

			frame.on('select', function () {
				const attachment = frame.state().get('selection').first().toJSON();
				$input.val(attachment.id);
				$preview.html('<img src="' + attachment.url + '" alt="">');
			});

			frame.open();
		});

		$(document).on('click', '.ac-media-remove-btn', function (e) {
			e.preventDefault();
			const $wrap = $(this).closest('.ac-media-field');
			$wrap.find('.ac-media-id-input').val('0');
			$wrap.find('.ac-media-preview').empty();
		});

		$(document).on('click', '.ac-font-upload-btn', function (e) {
			e.preventDefault();
			const $wrap = $(this).closest('.ac-font-field');
			const $input = $wrap.find('.ac-font-url-input');

			const frame = wp.media({
				title: 'Select or Upload WOFF2 Font',
				button: { text: 'Use Font File' },
				multiple: false,
			});

			frame.on('select', function () {
				const attachment = frame.state().get('selection').first().toJSON();
				$input.val(attachment.url);
			});

			frame.open();
		});
	});
})(jQuery);
