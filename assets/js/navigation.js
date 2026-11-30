(function () {
	'use strict';

	const toggle = document.querySelector('.ac-mobile-toggle');
	const nav = document.getElementById('ac-primary-nav');
	const backToTop = document.getElementById('ac-back-to-top');
	const config = window.auroraCommerceNav || {};

	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			const isOpen = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
			toggle.setAttribute('aria-label', isOpen ? (config.closeLabel || 'Close menu') : (config.openLabel || 'Open menu'));
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && nav.classList.contains('is-open')) {
				nav.classList.remove('is-open');
				toggle.setAttribute('aria-expanded', 'false');
				toggle.focus();
			}
		});
	}

	if (backToTop) {
		const updateVisibility = function () {
			if (window.scrollY > 360) {
				backToTop.removeAttribute('hidden');
			} else {
				backToTop.setAttribute('hidden', 'hidden');
			}
		};

		window.addEventListener('scroll', updateVisibility, { passive: true });
		updateVisibility();

		backToTop.addEventListener('click', function () {
			window.scrollTo({
				top: 0,
				behavior: config.smoothScroll ? 'smooth' : 'auto',
			});
		});
	}

	// Responsive Side Modal Navigation Drawer (Elementor Nav Menu Widget).
	let activeNavDrawer = null;
	let lastNavTrigger = null;

	function closeNavDrawer() {
		if (!activeNavDrawer) {
			return;
		}
		const id = activeNavDrawer.id;
		const overlay = document.querySelector('[data-ac-drawer-overlay="' + id + '"]');
		activeNavDrawer.classList.remove('is-open');
		activeNavDrawer.setAttribute('aria-hidden', 'true');
		if (overlay) {
			overlay.classList.remove('is-open');
			overlay.setAttribute('aria-hidden', 'true');
		}
		document.body.classList.remove('ac-nav-drawer-open');
		if (lastNavTrigger) {
			lastNavTrigger.setAttribute('aria-expanded', 'false');
			lastNavTrigger.focus();
		}
		activeNavDrawer = null;
	}

	function openNavDrawer(id, trigger) {
		const drawer = document.getElementById(id);
		const overlay = document.querySelector('[data-ac-drawer-overlay="' + id + '"]');
		if (!drawer) {
			return;
		}
		activeNavDrawer = drawer;
		lastNavTrigger = trigger;
		drawer.classList.add('is-open');
		drawer.setAttribute('aria-hidden', 'false');
		if (overlay) {
			overlay.classList.add('is-open');
			overlay.setAttribute('aria-hidden', 'false');
		}
		document.body.classList.add('ac-nav-drawer-open');
		if (trigger) {
			trigger.setAttribute('aria-expanded', 'true');
		}
		const closeBtn = drawer.querySelector('.ac-nav-drawer-close');
		if (closeBtn) {
			closeBtn.focus();
		}
	}

	document.addEventListener('click', function (event) {
		const openBtn = event.target.closest('[data-ac-drawer-open]');
		if (openBtn) {
			event.preventDefault();
			openNavDrawer(openBtn.getAttribute('data-ac-drawer-open'), openBtn);
			return;
		}
		if (event.target.closest('[data-ac-drawer-close]') || event.target.closest('[data-ac-drawer-overlay]')) {
			event.preventDefault();
			closeNavDrawer();
		}
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && activeNavDrawer) {
			closeNavDrawer();
		}
	});
})();
