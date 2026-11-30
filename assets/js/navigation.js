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
})();
