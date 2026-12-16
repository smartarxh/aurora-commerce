(function () {
	'use strict';

	// 1. Convert WooCommerce variation dropdowns into modern clickable pill swatches.
	function initVariationSwatches() {
		const forms = document.querySelectorAll('form.variations_form');
		if (!forms.length) {
			return;
		}

		forms.forEach(function (form) {
			const selects = form.querySelectorAll('.variations select');
			if (!selects.length) {
				return;
			}

			function buildPillsForSelect(select) {
				const cell = select.closest('.value') || select.parentElement;
				if (!cell) {
					return;
				}
				let wrap = cell.querySelector('.ac-variation-pills');
				if (!wrap) {
					wrap = document.createElement('div');
					wrap.className = 'ac-variation-pills';
					wrap.setAttribute('role', 'radiogroup');
					cell.insertBefore(wrap, select);
					cell.classList.add('ac-has-swatches');
				}

				wrap.innerHTML = '';
				const currentVal = select.value;

				Array.prototype.forEach.call(select.options, function (opt) {
					if (!opt.value) {
						return;
					}
					const btn = document.createElement('button');
					btn.type = 'button';
					btn.className = 'ac-var-pill';
					btn.textContent = opt.textContent.trim();
					btn.setAttribute('data-value', opt.value);
					btn.setAttribute('role', 'radio');
					const isSelected = currentVal === opt.value;
					btn.setAttribute('aria-checked', isSelected ? 'true' : 'false');
					if (isSelected) {
						btn.classList.add('is-selected');
					}
					if (opt.disabled) {
						btn.disabled = true;
						btn.classList.add('is-disabled');
					}

					btn.addEventListener('click', function () {
						if (btn.disabled) {
							return;
						}
						const nextVal = select.value === opt.value ? '' : opt.value;
						select.value = nextVal;
						select.dispatchEvent(new Event('change', { bubbles: true }));
						if (window.jQuery) {
							window.jQuery(select).trigger('change');
						}
						refreshAll();
					});

					wrap.appendChild(btn);
				});
			}

			function refreshAll() {
				selects.forEach(buildPillsForSelect);
			}

			refreshAll();

			if (window.jQuery) {
				window.jQuery(form).on('woocommerce_update_variation_values reset_data found_variation', function () {
					window.setTimeout(refreshAll, 20);
				});
			}
		});
	}

	// 2. Enhance single product quantity input with sleek - / + stepper buttons.
	function initQuantityStepper() {
		const qtyBoxes = document.querySelectorAll('.single-product form.cart .quantity');
		qtyBoxes.forEach(function (box) {
			const input = box.querySelector('input.qty');
			if (!input || input.type === 'hidden' || box.classList.contains('ac-qty-enhanced')) {
				return;
			}
			box.classList.add('ac-qty-enhanced');

			const minus = document.createElement('button');
			minus.type = 'button';
			minus.className = 'ac-sp-qty-btn ac-sp-qty-minus';
			minus.setAttribute('aria-label', 'Decrease quantity');
			minus.textContent = '−';

			const plus = document.createElement('button');
			plus.type = 'button';
			plus.className = 'ac-sp-qty-btn ac-sp-qty-plus';
			plus.setAttribute('aria-label', 'Increase quantity');
			plus.textContent = '+';

			box.insertBefore(minus, input);
			box.appendChild(plus);

			function stepQty(delta) {
				const step = parseFloat(input.step) || 1;
				const min = input.min !== '' ? parseFloat(input.min) : 1;
				const max = input.max !== '' ? parseFloat(input.max) : Infinity;
				const current = parseFloat(input.value) || min;
				const next = Math.min(max, Math.max(min, current + delta * step));
				input.value = String(next);
				input.dispatchEvent(new Event('change', { bubbles: true }));
			}

			minus.addEventListener('click', function () {
				stepQty(-1);
			});
			plus.addEventListener('click', function () {
				stepQty(1);
			});
		});
	}

	// 3. Sticky Single Product Add-to-Cart Bar on Scroll.
	function initStickyAtcBar() {
		const bar = document.getElementById('ac-sticky-atc-bar');
		const mainForm = document.querySelector('.single-product form.cart');
		if (!bar || !mainForm) {
			return;
		}

		function setVisible(visible) {
			bar.classList.toggle('is-visible', visible);
			bar.setAttribute('aria-hidden', visible ? 'false' : 'true');
		}

		if ('IntersectionObserver' in window) {
			const observer = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					setVisible(!entry.isIntersecting && entry.boundingClientRect.top < 0);
				});
			}, { threshold: 0 });
			observer.observe(mainForm);
		} else {
			window.addEventListener('scroll', function () {
				const rect = mainForm.getBoundingClientRect();
				setVisible(rect.bottom < 0);
			}, { passive: true });
		}

		const stickyBtn = bar.querySelector('.ac-sticky-atc-btn');
		if (stickyBtn) {
			stickyBtn.addEventListener('click', function () {
				const mode = stickyBtn.getAttribute('data-mode') || 'scroll';
				if (mode === 'simple') {
					const mainAddBtn = mainForm.querySelector('.single_add_to_cart_button');
					if (mainAddBtn && !mainAddBtn.classList.contains('disabled')) {
						mainAddBtn.click();
						return;
					}
				}
				mainForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
			});
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () {
			initVariationSwatches();
			initQuantityStepper();
			initStickyAtcBar();
		});
	} else {
		initVariationSwatches();
		initQuantityStepper();
		initStickyAtcBar();
	}
})();
