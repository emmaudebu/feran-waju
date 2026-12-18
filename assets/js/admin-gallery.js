/**
 * Development gallery picker (wp-admin).
 */
jQuery(function ($) {
	var $box = $('.fw-gallery-admin');
	if (!$box.length) return;

	var $input = $box.find('.fw-gallery-admin__input');
	var $list = $box.find('.fw-gallery-admin__list');
	var frame;

	function sync() {
		$input.val($list.children('li').map(function () { return $(this).data('id'); }).get().join(','));
	}

	function item(attachment) {
		var sizes = attachment.sizes || {};
		var thumb = (sizes.thumbnail || sizes.medium || sizes.full || { url: attachment.url }).url;
		return $('<li>').attr('data-id', attachment.id)
			.append($('<img>').attr({ src: thumb, alt: '' }))
			.append($('<button type="button" class="fw-gallery-admin__remove" aria-label="Remove image">&times;</button>'));
	}

	$list.sortable({ items: 'li', tolerance: 'pointer', update: sync });

	$list.on('click', '.fw-gallery-admin__remove', function () {
		$(this).closest('li').remove();
		sync();
	});

	$box.on('click', '.fw-gallery-admin__add', function (e) {
		e.preventDefault();

		if (!frame) {
			frame = wp.media({
				title: 'Project Gallery',
				button: { text: 'Use these images' },
				library: { type: 'image' },
				multiple: 'add'
			});

			// Pre-select the current gallery when the picker opens.
			frame.on('open', function () {
				var selection = frame.state().get('selection');
				selection.reset();
				$input.val().split(',').filter(Boolean).forEach(function (id) {
					var attachment = wp.media.attachment(id);
					attachment.fetch();
					selection.add(attachment);
				});
			});

			frame.on('select', function () {
				$list.empty();
				frame.state().get('selection').each(function (model) {
					$list.append(item(model.toJSON()));
				});
				sync();
			});
		}

		frame.open();
	});
});
