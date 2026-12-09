(function () {
	'use strict';

	const config = window.auroraCommerceCart || {};
	const drawer = document.getElementById('ac-side-cart-drawer');
	const overlay = document.getElementById('ac-side-cart-overlay');
	let lastFocusedElement = null;

	if (!drawer || !overlay) {
		return;
	}

	function applyFragments(fragments) {
		if (!fragments || typeof fragments !== 'object') {
			return;
		}
		Object.keys(fragments).forEach(function (selector) {
			const html = fragments[selector];
			const existing = document.querySelector(selector);
			if (existing && typeof html === 'string') {
				existing.outerHTML = html;
			}
		});
	}

	function showNotice(message) {
		const notice = drawer.querySelector('.ac-side-cart-notice');
		if (!notice || !message) {
			return;
		}
		notice.textContent = message;
		notice.removeAttribute('hidden');
	}

	function setLoading(isLoading) {
		const inner = drawer.querySelector('.ac-side-cart-inner');
		if (inner) {
			inner.classList.toggle('is-loading', isLoading);
		}
	}

	function openDrawer(triggerEl) {
		lastFocusedElement = triggerEl || document.activeElement;
		drawer.classList.add('is-open');
		overlay.classList.add('is-open');
		drawer.setAttribute('aria-hidden', 'false');
		overlay.setAttribute('aria-hidden', 'false');
		document.body.classList.add('ac-cart-drawer-open');

		const floatingBtn = document.getElementById('ac-floating-cart');
		if (floatingBtn) {
			floatingBtn.setAttribute('aria-expanded', 'true');
		}

		const closeBtn = drawer.querySelector('.ac-side-cart-close');
		if (closeBtn) {
			closeBtn.focus();
		} else {
			drawer.focus();
		}
	}

	function closeDrawer() {
		drawer.classList.remove('is-open');
		overlay.classList.remove('is-open');
		drawer.setAttribute('aria-hidden', 'true');
		overlay.setAttribute('aria-hidden', 'true');
		document.body.classList.remove('ac-cart-drawer-open');

		const floatingBtn = document.getElementById('ac-floating-cart');
		if (floatingBtn) {
			floatingBtn.setAttribute('aria-expanded', 'false');
		}

		if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
			lastFocusedElement.focus();
		}
	}

	function postAjax(action, data) {
		const formData = new FormData();
		formData.append('action', action);
		formData.append('nonce', config.nonce || '');
		Object.keys(data).forEach(function (key) {
			formData.append(key, data[key]);
		});

		setLoading(true);
		return fetch(config.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			body: formData,
		})
			.then(function (res) {
				return res.json();
			})
			.then(function (json) {
				setLoading(false);
				if (json && json.success && json.data) {
					applyFragments(json.data.fragments);
					return json.data;
				}
				const errMsg = (json && json.data && json.data.message) || (config.i18n && config.i18n.error) || 'Error updating cart.';
				showNotice(errMsg);
				throw new Error(errMsg);
			})
			.catch(function (err) {
				setLoading(false);
				throw err;
			});
	}

	// Delegate clicks for floating cart, universal .ac-open-side-cart / #open-cart triggers, close button, quantity +/-, and remove item.
	document.addEventListener('click', function (event) {
		const floatingBtn = event.target.closest('#ac-floating-cart');
		if (floatingBtn) {
			const action = floatingBtn.getAttribute('data-click-action') || 'drawer';
			const targetUrl = floatingBtn.getAttribute('data-target-url') || '';
			if ((action === 'checkout' || action === 'cart') && targetUrl) {
				event.preventDefault();
				window.location.href = targetUrl;
				return;
			}
			event.preventDefault();
			openDrawer(floatingBtn);
			return;
		}

		const openTrigger = event.target.closest('.ac-open-side-cart, a[href="#open-cart"]');
		if (openTrigger) {
			const action = openTrigger.getAttribute('data-click-action') || 'drawer';
			const targetUrl = openTrigger.getAttribute('data-target-url') || '';
			if ((action === 'checkout' || action === 'cart') && targetUrl) {
				event.preventDefault();
				window.location.href = targetUrl;
				return;
			}
			event.preventDefault();
			openDrawer(openTrigger);
			return;
		}

		if (event.target.closest('.ac-side-cart-close')) {
			event.preventDefault();
			closeDrawer();
			return;
		}

		const minusBtn = event.target.closest('.ac-qty-minus');
		if (minusBtn) {
			event.preventDefault();
			const key = minusBtn.getAttribute('data-cart-item-key');
			const input = drawer.querySelector('.ac-qty-input[data-cart-item-key="' + key + '"]');
			const nextQty = Math.max(0, (parseInt(input ? input.value : '1', 10) || 1) - 1);
			postAjax('aurora_commerce_cart_update_qty', { cart_item_key: key, quantity: nextQty });
			return;
		}

		const plusBtn = event.target.closest('.ac-qty-plus');
		if (plusBtn) {
			event.preventDefault();
			const key = plusBtn.getAttribute('data-cart-item-key');
			const input = drawer.querySelector('.ac-qty-input[data-cart-item-key="' + key + '"]');
			const nextQty = (parseInt(input ? input.value : '1', 10) || 1) + 1;
			postAjax('aurora_commerce_cart_update_qty', { cart_item_key: key, quantity: nextQty });
			return;
		}

		const removeBtn = event.target.closest('.ac-side-cart-remove');
		if (removeBtn) {
			event.preventDefault();
			const key = removeBtn.getAttribute('data-cart-item-key');
			postAjax('aurora_commerce_cart_remove_item', { cart_item_key: key });
		}
	});

	// Direct quantity input change.
	drawer.addEventListener('change', function (event) {
		const input = event.target.closest('.ac-qty-input');
		if (!input) {
			return;
		}
		const key = input.getAttribute('data-cart-item-key');
		const nextQty = Math.max(0, parseInt(input.value, 10) || 0);
		postAjax('aurora_commerce_cart_update_qty', { cart_item_key: key, quantity: nextQty });
	});

	// Overlay click close.
	overlay.addEventListener('click', function () {
		if (config.closeOverlay !== false) {
			closeDrawer();
		}
	});

	// Escape key & focus trap.
	document.addEventListener('keydown', function (event) {
		if (!drawer.classList.contains('is-open')) {
			return;
		}
		if (event.key === 'Escape') {
			closeDrawer();
			return;
		}
		if (event.key === 'Tab') {
			const focusables = drawer.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex="-1"])');
			if (!focusables.length) {
				return;
			}
			const first = focusables[0];
			const last = focusables[focusables.length - 1];
			if (event.shiftKey && document.activeElement === first) {
				event.preventDefault();
				last.focus();
			} else if (!event.shiftKey && document.activeElement === last) {
				event.preventDefault();
				first.focus();
			}
		}
	});

	// Single product Ajax Add-to-Cart (simple & variable products).
	document.addEventListener('submit', function (event) {
		const form = event.target.closest('form.cart');
		if (!form || form.classList.contains('grouped_form')) {
			return;
		}
		// Allow "Buy Now" direct checkout button to submit natively.
		if (event.submitter && event.submitter.classList.contains('ac-buy-now-btn')) {
			return;
		}
		const addBtn = form.querySelector('[name="add-to-cart"], .single_add_to_cart_button');
		if (!addBtn || addBtn.classList.contains('disabled')) {
			return;
		}

		event.preventDefault();
		const formData = new FormData(form);
		const payload = {
			product_id: formData.get('add-to-cart') || (addBtn.value || 0),
			quantity: formData.get('quantity') || 1,
			variation_id: formData.get('variation_id') || 0,
		};

		formData.forEach(function (value, key) {
			if (key.indexOf('attribute_') === 0) {
				payload[key] = value;
			}
		});

		postAjax('aurora_commerce_cart_add_single', payload)
			.then(function () {
				if (config.autoOpen !== false) {
					openDrawer(addBtn);
				}
			})
			.catch(function () {
				if (config.autoOpen !== false) {
					openDrawer(addBtn);
				}
			});
	});

	// Listen for WooCommerce archive Ajax added_to_cart event (jQuery custom event if jQuery is present).
	if (window.jQuery) {
		window.jQuery(document.body).on('added_to_cart', function (_event, fragments) {
			if (fragments) {
				applyFragments(fragments);
			}
			if (config.autoOpen !== false) {
				openDrawer();
			}
		});
	}
})();
