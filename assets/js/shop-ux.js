(function () {
	'use strict';

	const config = window.auroraCommerceShop || {};
	const SHOP_VIEW_KEY = 'ac_shop_view';
	let lastFocusedEl = null;

	function getTargetElement(target) {
		if (target instanceof Element) {
			return target;
		}
		if (target && target.parentElement) {
			return target.parentElement;
		}
		return null;
	}

	// 1. Shop Grid / List View Switcher
	function applyShopView(view) {
		const normalized = view === 'list' ? 'list' : 'grid';
		document.querySelectorAll('.ac-wc-enhanced ul.products').forEach(function (list) {
			list.classList.toggle('ac-view-list', normalized === 'list');
		});
		document.querySelectorAll('.ac-view-btn[data-ac-shop-view]').forEach(function (btn) {
			const isActive = btn.getAttribute('data-ac-shop-view') === normalized;
			btn.classList.toggle('is-active', isActive);
			btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
		});
	}

	// 2. Quick View Modal
	function getModal() {
		return document.getElementById('ac-quickview-modal');
	}

	function closeQuickView() {
		const modal = getModal();
		if (!modal) {
			return;
		}
		modal.classList.remove('is-open');
		modal.setAttribute('aria-hidden', 'true');
		document.body.classList.remove('ac-qv-open');
		if (lastFocusedEl && typeof lastFocusedEl.focus === 'function') {
			lastFocusedEl.focus();
		}
	}

	function syncWishlistStateInModal(modal) {
		if (!modal) {
			return;
		}
		const wlBtn = modal.querySelector('.ac-wishlist-toggle[data-product-id]');
		if (!wlBtn) {
			return;
		}
		let ids = [];
		try {
			const raw = window.localStorage.getItem('ac_wishlist_ids');
			if (raw) {
				ids = JSON.parse(raw);
			}
		} catch (e) {}
		if (!Array.isArray(ids) || !ids.length) {
			return;
		}
		const pid = parseInt(wlBtn.getAttribute('data-product-id'), 10);
		const isActive = ids.indexOf(pid) !== -1;
		wlBtn.classList.toggle('is-active', isActive);
		wlBtn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
	}

	function openQuickView(productId, triggerEl) {
		const modal = getModal();
		if (!modal || !config.ajaxUrl) {
			return;
		}
		const body = modal.querySelector('.ac-qv-body');
		if (!body) {
			return;
		}

		lastFocusedEl = triggerEl || document.activeElement;
		body.innerHTML = '<div class="ac-qv-loading"><span class="ac-qv-spinner" aria-hidden="true"></span><span>' + (config.i18n && config.i18n.loading ? config.i18n.loading : 'Loading product…') + '</span></div>';
		modal.classList.add('is-open');
		modal.setAttribute('aria-hidden', 'false');
		document.body.classList.add('ac-qv-open');

		const closeBtn = modal.querySelector('.ac-qv-close');
		if (closeBtn) {
			closeBtn.focus();
		}

		const formData = new FormData();
		formData.append('action', 'aurora_commerce_quickview');
		formData.append('product_id', String(productId));

		fetch(config.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			body: formData,
		})
			.then(function (res) {
				return res.json();
			})
			.then(function (json) {
				if (json && json.success && json.data && typeof json.data.html === 'string') {
					body.innerHTML = json.data.html;
					syncWishlistStateInModal(modal);
				} else {
					const errText = (json && json.data && json.data.message) || (config.i18n && config.i18n.error) || 'Unable to load product.';
					body.innerHTML = '<p class="ac-qv-error">' + errText + '</p>';
				}
			})
			.catch(function () {
				body.innerHTML = '<p class="ac-qv-error">' + ((config.i18n && config.i18n.error) || 'Unable to load product.') + '</p>';
			});
	}

	document.addEventListener('click', function (event) {
		const target = getTargetElement(event.target);
		if (!target) {
			return;
		}

		const viewBtn = target.closest('.ac-view-btn[data-ac-shop-view]');
		if (viewBtn) {
			event.preventDefault();
			const view = viewBtn.getAttribute('data-ac-shop-view') === 'list' ? 'list' : 'grid';
			try {
				window.localStorage.setItem(SHOP_VIEW_KEY, view);
			} catch (e) {}
			applyShopView(view);
			return;
		}

		const qvTrigger = target.closest('.ac-quickview-trigger[data-product-id]');
		if (qvTrigger) {
			event.preventDefault();
			event.stopPropagation();
			const pid = parseInt(qvTrigger.getAttribute('data-product-id'), 10);
			if (pid > 0) {
				openQuickView(pid, qvTrigger);
			}
			return;
		}

		if (target.closest('[data-ac-qv-close="1"]')) {
			event.preventDefault();
			closeQuickView();
			return;
		}

		const qvMinus = target.closest('.ac-qv-qty-minus');
		if (qvMinus) {
			event.preventDefault();
			const wrap = qvMinus.closest('.ac-qv-qty-wrap');
			const input = wrap ? wrap.querySelector('.ac-qv-qty-input') : null;
			if (input) {
				const min = input.min ? parseInt(input.min, 10) : 1;
				input.value = String(Math.max(min, (parseInt(input.value, 10) || 1) - 1));
			}
			return;
		}

		const qvPlus = target.closest('.ac-qv-qty-plus');
		if (qvPlus) {
			event.preventDefault();
			const wrap = qvPlus.closest('.ac-qv-qty-wrap');
			const input = wrap ? wrap.querySelector('.ac-qv-qty-input') : null;
			if (input) {
				const max = input.max ? parseInt(input.max, 10) : Infinity;
				input.value = String(Math.min(max, (parseInt(input.value, 10) || 1) + 1));
			}
			return;
		}

		const qvAtc = target.closest('.ac-qv-atc-btn[data-product-id]');
		if (qvAtc && !qvAtc.disabled && config.ajaxUrl && config.cartNonce) {
			event.preventDefault();
			const pid = parseInt(qvAtc.getAttribute('data-product-id'), 10);
			const modal = getModal();
			const qtyInput = modal ? modal.querySelector('.ac-qv-qty-input') : null;
			const qty = Math.max(1, parseInt(qtyInput ? qtyInput.value : '1', 10) || 1);

			qvAtc.disabled = true;
			const formData = new FormData();
			formData.append('action', 'aurora_commerce_cart_add_single');
			formData.append('nonce', config.cartNonce);
			formData.append('product_id', String(pid));
			formData.append('quantity', String(qty));
			formData.append('variation_id', '0');

			fetch(config.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: formData,
			})
				.then(function (res) {
					return res.json();
				})
				.then(function (json) {
					qvAtc.disabled = false;
					if (json && json.success && json.data) {
						closeQuickView();
						if (window.jQuery && json.data.fragments) {
							window.jQuery(document.body).trigger('added_to_cart', [json.data.fragments]);
						} else if (typeof window.auroraCommerceOpenCart === 'function') {
							window.auroraCommerceOpenCart();
						}
					}
				})
				.catch(function () {
					qvAtc.disabled = false;
				});
		}
	});

	document.addEventListener('keydown', function (event) {
		const modal = getModal();
		if (event.key === 'Escape' && modal && modal.classList.contains('is-open')) {
			closeQuickView();
		}
	});

	function initShopUX() {
		let savedView = 'grid';
		try {
			savedView = window.localStorage.getItem(SHOP_VIEW_KEY) || 'grid';
		} catch (e) {}
		applyShopView(savedView);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initShopUX);
	} else {
		initShopUX();
	}
})();
