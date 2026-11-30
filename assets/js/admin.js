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

		// Form Builder: Add / Remove field rows.
		$(document).on('click', '#ac-add-field-row', function () {
			const $tbody = $('#ac-form-fields-rows');
			const idx = Date.now();
			const rowHtml =
				'<tr class="ac-form-field-row">' +
					'<td><input type="text" name="ac_fields[' + idx + '][label]" value="" class="widefat" placeholder="Field Label" required></td>' +
					'<td><input type="text" name="ac_fields[' + idx + '][name]" value="" class="widefat code" placeholder="field_key" required></td>' +
					'<td><select name="ac_fields[' + idx + '][type]" class="widefat">' +
						'<option value="text">Text</option>' +
						'<option value="email">Email</option>' +
						'<option value="tel">Phone</option>' +
						'<option value="number">Number</option>' +
						'<option value="select">Dropdown (Select)</option>' +
						'<option value="textarea">Textarea (Message)</option>' +
					'</select></td>' +
					'<td><input type="text" name="ac_fields[' + idx + '][placeholder]" value="" class="widefat" placeholder="Placeholder or Option 1, Option 2"></td>' +
					'<td style="text-align:center;"><input type="checkbox" name="ac_fields[' + idx + '][required]" value="1"></td>' +
					'<td><button type="button" class="button ac-remove-field-row">Remove</button></td>' +
				'</tr>';
			$tbody.append(rowHtml);
		});

		$(document).on('click', '.ac-remove-field-row', function () {
			const $tbody = $('#ac-form-fields-rows');
			if ($tbody.find('.ac-form-field-row').length > 1) {
				$(this).closest('tr').remove();
			}
		});
	});
})(jQuery);
