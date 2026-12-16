(function () {
	'use strict';

	const config = window.auroraCommerceWishlist || {};
	const STORAGE_KEY = 'ac_wishlist_ids';
	let toastTimer = null;
	let toastEl = null;

	function normalizeIds(raw) {
		const list = Array.isArray(raw) ? raw : String(raw || '').split(',');
		const seen = {};
		const clean = [];
		list.forEach(function (item) {
			const id = parseInt(item, 10);
			if (id > 0 && !seen[id]) {
				seen[id] = true;
				clean.push(id);
			}
		});
		return clean.slice(0, 100);
	}

	function readCookieIds() {
		const match = document.cookie.match(/(?:^|;\s*)ac_wishlist_ids=([^;]*)/);
		if (!match || !match[1]) {
			return [];
		}
		return normalizeIds(decodeURIComponent(match[1]));
	}

	function writeCookieIds(ids) {
		const val = encodeURIComponent(ids.join(','));
		document.cookie = STORAGE_KEY + '=' + val + '; path=/; max-age=2592000; SameSite=Lax';
	}

	function getWishlistIds() {
		let stored = [];
		try {
			const raw = window.localStorage.getItem(STORAGE_KEY);
			if (raw !== null) {
				stored = normalizeIds(JSON.parse(raw));
			}
		} catch (e) {
			stored = [];
		}

		const cookieIds = readCookieIds();
		const serverIds = normalizeIds(config.items || []);

		if (stored.length === 0 && cookieIds.length === 0 && serverIds.length === 0) {
			return [];
		}

		// Merge server items for logged-in accounts with local guest items.
		return normalizeIds(serverIds.concat(stored, cookieIds));
	}

	function saveWishlistIds(ids) {
		const clean = normalizeIds(ids);
		try {
			window.localStorage.setItem(STORAGE_KEY, JSON.stringify(clean));
		} catch (e) {
			// Ignore storage quota / private mode errors.
		}
		writeCookieIds(clean);
		config.items = clean;
		return clean;
	}

	function syncServerWishlist(ids) {
		if (!config.ajaxUrl || !config.nonce) {
			return;
		}
		const formData = new FormData();
		formData.append('action', 'aurora_commerce_wishlist_sync');
		formData.append('nonce', config.nonce);
		formData.append('ids', ids.join(','));

		fetch(config.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			body: formData,
		}).catch(function () {});
	}

	function updateAllUI(ids) {
		const activeSet = {};
		ids.forEach(function (id) {
			activeSet[id] = true;
		});

		const i18n = config.i18n || {};
		document.querySelectorAll('.ac-wishlist-toggle[data-product-id]').forEach(function (btn) {
			const pid = parseInt(btn.getAttribute('data-product-id'), 10);
			const isActive = !!activeSet[pid];
			btn.classList.toggle('is-active', isActive);
			btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
			if (btn.hasAttribute('data-tooltip')) {
				btn.setAttribute('data-tooltip', isActive ? (i18n.savedLabel || 'Saved in Wishlist') : (i18n.saveLabel || 'Add to Wishlist'));
			}

			const labelEl = btn.querySelector('.ac-wishlist-single-label');
			if (labelEl) {
				labelEl.textContent = isActive ? (i18n.savedLabel || 'Saved in Wishlist') : (i18n.saveLabel || 'Save to Wishlist');
			}
		});

		document.querySelectorAll('.ac-wishlist-trigger-count, .ac-wishlist-count-pill').forEach(function (badge) {
			badge.textContent = String(ids.length);
			badge.setAttribute('data-count', String(ids.length));
		});
	}

	function showToast(message) {
		if (!message) {
			return;
		}
		if (!toastEl) {
			toastEl = document.createElement('div');
			toastEl.className = 'ac-wishlist-toast';
			toastEl.setAttribute('role', 'status');
			toastEl.setAttribute('aria-live', 'polite');
			toastEl.innerHTML = '<span class="ac-wishlist-toast-msg"></span><a class="ac-wishlist-toast-link" href="#"></a>';
			document.body.appendChild(toastEl);
		}
		const msgEl = toastEl.querySelector('.ac-wishlist-toast-msg');
		const linkEl = toastEl.querySelector('.ac-wishlist-toast-link');
		const i18n = config.i18n || {};

		msgEl.textContent = message;
		if (config.wishlistUrl && window.location.pathname.indexOf('/wishlist') === -1) {
			linkEl.href = config.wishlistUrl;
			linkEl.textContent = i18n.viewWishlist || 'View Wishlist';
			linkEl.style.display = 'inline';
		} else {
			linkEl.style.display = 'none';
		}

		toastEl.classList.add('is-visible');
		window.clearTimeout(toastTimer);
		toastTimer = window.setTimeout(function () {
			if (toastEl) {
				toastEl.classList.remove('is-visible');
			}
		}, 3200);
	}

	function renderWishlistPage(ids) {
		const root = document.querySelector('[data-ac-wishlist-root="1"]');
		if (!root || !config.ajaxUrl) {
			return Promise.resolve();
		}
		const formData = new FormData();
		formData.append('action', 'aurora_commerce_wishlist_render');
		formData.append('ids', ids.join(','));

		return fetch(config.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			body: formData,
		})
			.then(function (res) {
				return res.json();
			})
			.then(function (json) {
				if (json && json.success && json.data && typeof json.data.html === 'string') {
					root.innerHTML = json.data.html;
					updateAllUI(ids);
				}
			})
			.catch(function () {});
	}

	function addSingleToCart(productId, triggerBtn) {
		if (!config.ajaxUrl || !config.cartNonce) {
			const fallbackUrl = triggerBtn ? triggerBtn.getAttribute('data-product-url') : '';
			if (fallbackUrl) {
				window.location.href = fallbackUrl;
			}
			return Promise.resolve(false);
		}

		const formData = new FormData();
		formData.append('action', 'aurora_commerce_cart_add_single');
		formData.append('nonce', config.cartNonce);
		formData.append('product_id', String(productId));
		formData.append('quantity', '1');
		formData.append('variation_id', '0');

		return fetch(config.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			body: formData,
		})
			.then(function (res) {
				return res.json();
			})
			.then(function (json) {
				if (json && json.success && json.data) {
					if (window.jQuery && json.data.fragments) {
						window.jQuery(document.body).trigger('added_to_cart', [json.data.fragments]);
					} else if (typeof window.auroraCommerceOpenCart === 'function') {
						window.auroraCommerceOpenCart(triggerBtn);
					}
					return true;
				}
				return false;
			})
			.catch(function () {
				return false;
			});
	}

	document.addEventListener('click', function (event) {
		const target = event.target instanceof Element ? event.target : (event.target && event.target.parentElement);
		if (!target) {
			return;
		}

		const toggleBtn = target.closest('.ac-wishlist-toggle[data-product-id]');
		if (toggleBtn) {
			event.preventDefault();
			const pid = parseInt(toggleBtn.getAttribute('data-product-id'), 10);
			if (!pid) {
				return;
			}
			const ids = getWishlistIds();
			const idx = ids.indexOf(pid);
			const i18n = config.i18n || {};
			let added = false;

			if (idx === -1) {
				ids.push(pid);
				added = true;
			} else {
				ids.splice(idx, 1);
			}

			const updated = saveWishlistIds(ids);
			updateAllUI(updated);
			syncServerWishlist(updated);
			showToast(added ? (i18n.added || 'Saved to your wishlist.') : (i18n.removed || 'Removed from your wishlist.'));
			return;
		}

		const removeCardBtn = target.closest('.ac-wishlist-remove-card[data-product-id]');
		if (removeCardBtn) {
			event.preventDefault();
			const pid = parseInt(removeCardBtn.getAttribute('data-product-id'), 10);
			const updated = saveWishlistIds(getWishlistIds().filter(function (id) {
				return id !== pid;
			}));
			updateAllUI(updated);
			syncServerWishlist(updated);
			renderWishlistPage(updated);
			return;
		}

		const wlViewBtn = target.closest('.ac-wl-view-btn[data-ac-wl-view]');
		if (wlViewBtn) {
			event.preventDefault();
			const view = wlViewBtn.getAttribute('data-ac-wl-view') === 'grid' ? 'grid' : 'list';
			try {
				window.localStorage.setItem('ac_wl_view', view);
			} catch (e) {}
			applyWishlistView(view);
			return;
		}

		const clearBtn = target.closest('.ac-wishlist-clear-btn');
		if (clearBtn) {
			event.preventDefault();
			const updated = saveWishlistIds([]);
			updateAllUI(updated);
			syncServerWishlist(updated);
			renderWishlistPage(updated);
			return;
		}

		const atcBtn = target.closest('.ac-wishlist-atc-btn[data-product-id]');
		if (atcBtn) {
			event.preventDefault();
			const pid = parseInt(atcBtn.getAttribute('data-product-id'), 10);
			if (!pid) {
				return;
			}
			const origText = atcBtn.textContent;
			atcBtn.disabled = true;
			addSingleToCart(pid, atcBtn).then(function (ok) {
				atcBtn.disabled = false;
				if (ok && config.i18n && config.i18n.addedToCart) {
					atcBtn.textContent = config.i18n.addedToCart;
					window.setTimeout(function () {
						atcBtn.textContent = origText;
					}, 1600);
				}
			});
			return;
		}

		const addAllBtn = target.closest('.ac-wishlist-add-all-btn');
		if (addAllBtn) {
			event.preventDefault();
			const buttons = Array.prototype.slice.call(document.querySelectorAll('.ac-wishlist-atc-btn[data-product-id]'));
			if (!buttons.length) {
				return;
			}
			addAllBtn.disabled = true;
			let chain = Promise.resolve();
			buttons.forEach(function (btn) {
				const pid = parseInt(btn.getAttribute('data-product-id'), 10);
				if (pid > 0) {
					chain = chain.then(function () {
						return addSingleToCart(pid, addAllBtn);
					});
				}
			});
			chain.then(function () {
				addAllBtn.disabled = false;
			});
		}
	});

	function applyWishlistView(view) {
		const normalized = view === 'grid' ? 'grid' : 'list';
		document.querySelectorAll('.ac-wishlist-items').forEach(function (wrap) {
			wrap.classList.toggle('ac-wl-view-grid', normalized === 'grid');
			wrap.classList.toggle('ac-wl-view-list', normalized !== 'grid');
		});
		document.querySelectorAll('.ac-wl-view-btn[data-ac-wl-view]').forEach(function (btn) {
			const isActive = btn.getAttribute('data-ac-wl-view') === normalized;
			btn.classList.toggle('is-active', isActive);
			btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
		});
	}

	function initWishlist() {
		const ids = saveWishlistIds(getWishlistIds());
		updateAllUI(ids);

		let savedView = 'list';
		try {
			savedView = window.localStorage.getItem('ac_wl_view') || 'list';
		} catch (e) {}
		applyWishlistView(savedView);

		// Sync cached /wishlist/ page if localStorage holds different items than rendered HTML.
		const root = document.querySelector('[data-ac-wishlist-root="1"]');
		if (root) {
			const renderedIds = Array.prototype.slice.call(root.querySelectorAll('.ac-wishlist-card[data-product-id]')).map(function (el) {
				return parseInt(el.getAttribute('data-product-id'), 10);
			});
			if (JSON.stringify(renderedIds) !== JSON.stringify(ids)) {
				renderWishlistPage(ids).then(function () {
					applyWishlistView(savedView);
				});
			}
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initWishlist);
	} else {
		initWishlist();
	}
})();
