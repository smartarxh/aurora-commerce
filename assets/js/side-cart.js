(function () {
	'use strict';

	const config = window.auroraCommerceCart || {};
	let lastFocusedElement = null;

	function getDrawer() {
		return document.getElementById('ac-side-cart-drawer');
	}

	function getOverlay() {
		return document.getElementById('ac-side-cart-overlay');
	}

	function getTargetElement(target) {
		if (target instanceof Element) {
			return target;
		}
		if (target && target.parentElement) {
			return target.parentElement;
		}
		return null;
	}

	function applyFragments(fragments) {
		if (!fragments || typeof fragments !== 'object') {
			return;
		}
		Object.keys(fragments).forEach(function (selector) {
			const html = fragments[selector];
			if (typeof html !== 'string') {
				return;
			}
			const matches = document.querySelectorAll(selector);
			if (matches.length) {
				matches.forEach(function (existing) {
					existing.outerHTML = html;
				});
				return;
			}

			if (selector === 'div.ac-side-cart-inner') {
				const drawer = getDrawer();
				if (drawer) {
					drawer.innerHTML = html;
				}
			} else if (selector === 'button#ac-floating-cart' && html.trim()) {
				const temp = document.createElement('div');
				temp.innerHTML = html.trim();
				if (temp.firstElementChild) {
					document.body.appendChild(temp.firstElementChild);
				}
			}
		});
	}

	function showNotice(message) {
		const drawer = getDrawer();
		if (!drawer || !message) {
			return;
		}
		const notice = drawer.querySelector('.ac-side-cart-notice');
		if (!notice) {
			return;
		}
		notice.textContent = message;
		notice.removeAttribute('hidden');
	}

	function setLoading(isLoading) {
		const drawer = getDrawer();
		if (!drawer) {
			return;
		}
		const inner = drawer.querySelector('.ac-side-cart-inner');
		if (inner) {
			inner.classList.toggle('is-loading', isLoading);
		}
	}

	function refreshCart(silent) {
		if (!config.ajaxUrl) {
			return Promise.resolve(null);
		}
		const formData = new FormData();
		formData.append('action', 'aurora_commerce_cart_refresh');

		if (!silent) {
			setLoading(true);
		}

		return fetch(config.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			body: formData,
		})
			.then(function (res) {
				return res.json();
			})
			.then(function (json) {
				if (!silent) {
					setLoading(false);
				}
				if (json && json.success && json.data && json.data.fragments) {
					applyFragments(json.data.fragments);
					return json.data;
				}
				return null;
			})
			.catch(function (err) {
				if (!silent) {
					setLoading(false);
					throw err;
				}
				return null;
			});
	}

	function openDrawer(triggerEl) {
		const drawer = getDrawer();
		const overlay = getOverlay();
		if (!drawer || !overlay) {
			const fallbackUrl = (triggerEl && triggerEl.getAttribute('data-checkout-url')) || config.checkoutUrl || '';
			if (fallbackUrl) {
				window.location.href = fallbackUrl;
			}
			return;
		}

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

		refreshCart(true);
	}

	function closeDrawer() {
		const drawer = getDrawer();
		const overlay = getOverlay();
		if (!drawer || !overlay) {
			return;
		}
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
		if (!config.ajaxUrl) {
			return Promise.reject(new Error('Ajax URL missing.'));
		}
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

	// Capture-phase delegation so Elementor widgets/containers or other scripts cannot swallow #ac-floating-cart clicks.
	function handleCartClick(event) {
		const targetEl = getTargetElement(event.target);
		if (!targetEl) {
			return;
		}

		const floatingBtn = targetEl.closest('#ac-floating-cart');
		if (floatingBtn) {
			event.preventDefault();
			event.stopPropagation();
			const action = floatingBtn.getAttribute('data-click-action') || 'drawer';
			const targetUrl = floatingBtn.getAttribute('data-target-url') || '';
			if ((action === 'checkout' || action === 'cart') && targetUrl) {
				window.location.href = targetUrl;
				return;
			}
			openDrawer(floatingBtn);
			return;
		}

		const openTrigger = targetEl.closest('.ac-open-side-cart, a[href="#open-cart"]');
		if (openTrigger) {
			event.preventDefault();
			event.stopPropagation();
			const action = openTrigger.getAttribute('data-click-action') || 'drawer';
			const targetUrl = openTrigger.getAttribute('data-target-url') || '';
			if ((action === 'checkout' || action === 'cart') && targetUrl) {
				window.location.href = targetUrl;
				return;
			}
			openDrawer(openTrigger);
			return;
		}

		if (targetEl.closest('.ac-side-cart-close')) {
			event.preventDefault();
			event.stopPropagation();
			closeDrawer();
			return;
		}

		const minusBtn = targetEl.closest('.ac-qty-minus');
		if (minusBtn) {
			event.preventDefault();
			event.stopPropagation();
			const drawer = getDrawer();
			const key = minusBtn.getAttribute('data-cart-item-key');
			const input = drawer ? drawer.querySelector('.ac-qty-input[data-cart-item-key="' + key + '"]') : null;
			const nextQty = Math.max(0, (parseInt(input ? input.value : '1', 10) || 1) - 1);
			postAjax('aurora_commerce_cart_update_qty', { cart_item_key: key, quantity: nextQty });
			return;
		}

		const plusBtn = targetEl.closest('.ac-qty-plus');
		if (plusBtn) {
			event.preventDefault();
			event.stopPropagation();
			const drawer = getDrawer();
			const key = plusBtn.getAttribute('data-cart-item-key');
			const input = drawer ? drawer.querySelector('.ac-qty-input[data-cart-item-key="' + key + '"]') : null;
			const nextQty = (parseInt(input ? input.value : '1', 10) || 1) + 1;
			postAjax('aurora_commerce_cart_update_qty', { cart_item_key: key, quantity: nextQty });
			return;
		}

		const removeBtn = targetEl.closest('.ac-side-cart-remove');
		if (removeBtn) {
			event.preventDefault();
			event.stopPropagation();
			const key = removeBtn.getAttribute('data-cart-item-key');
			postAjax('aurora_commerce_cart_remove_item', { cart_item_key: key });
			return;
		}

		if (targetEl.closest('#ac-side-cart-overlay')) {
			if (config.closeOverlay !== false) {
				event.preventDefault();
				event.stopPropagation();
				closeDrawer();
			}
		}
	}

	document.addEventListener('click', handleCartClick, true);

	// Direct quantity input change (delegated on document so it works even after fragment replacement).
	document.addEventListener('change', function (event) {
		const targetEl = getTargetElement(event.target);
		const input = targetEl ? targetEl.closest('#ac-side-cart-drawer .ac-qty-input') : null;
		if (!input) {
			return;
		}
		const key = input.getAttribute('data-cart-item-key');
		const nextQty = Math.max(0, parseInt(input.value, 10) || 0);
		postAjax('aurora_commerce_cart_update_qty', { cart_item_key: key, quantity: nextQty });
	});

	// Escape key & focus trap.
	document.addEventListener('keydown', function (event) {
		const drawer = getDrawer();
		if (!drawer || !drawer.classList.contains('is-open')) {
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
		const targetEl = getTargetElement(event.target);
		const form = targetEl ? targetEl.closest('form.cart') : null;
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

	// Listen for WooCommerce archive Ajax & fragment events (jQuery custom events if jQuery is present).
	if (window.jQuery) {
		window.jQuery(document.body).on('added_to_cart', function (_event, fragments) {
			if (fragments) {
				applyFragments(fragments);
			}
			if (config.autoOpen !== false) {
				openDrawer();
			}
		});

		window.jQuery(document.body).on('removed_from_cart wc_fragments_refreshed wc_fragments_loaded', function (_event, fragments) {
			if (fragments) {
				applyFragments(fragments);
			}
		});
	}

	// Sync cart state on page load so cached HTML reveals #ac-floating-cart with live count & items.
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () {
			refreshCart(true);
		});
	} else {
		refreshCart(true);
	}

	window.auroraCommerceOpenCart = openDrawer;
	window.auroraCommerceCloseCart = closeDrawer;
})();
