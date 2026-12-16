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

	// Silky Smooth Anchor Scroll (#contact, #services, etc.) with cubic ease-in-out.
	const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function smoothScrollToY(targetY, duration) {
		const startY = window.pageYOffset || document.documentElement.scrollTop || 0;
		const distance = targetY - startY;
		if (prefersReducedMotion || duration <= 0 || Math.abs(distance) < 2) {
			window.scrollTo(0, targetY);
			return;
		}
		let startTime = null;
		function easeInOutCubic(t) {
			return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
		}
		function step(timestamp) {
			if (!startTime) {
				startTime = timestamp;
			}
			const elapsed = timestamp - startTime;
			const progress = Math.min(elapsed / duration, 1);
			window.scrollTo(0, startY + distance * easeInOutCubic(progress));
			if (progress < 1) {
				window.requestAnimationFrame(step);
			}
		}
		window.requestAnimationFrame(step);
	}

	if (config.smoothScroll !== false) {
		document.addEventListener('click', function (event) {
			const link = event.target.closest('a[href*="#"]');
			if (!link) {
				return;
			}
			const href = link.getAttribute('href') || '';
			if (href === '#' || href === '#open-cart' || link.classList.contains('ac-open-side-cart')) {
				return;
			}
			// Only handle same-page anchors.
			let url;
			try {
				url = new URL(link.href, window.location.href);
			} catch (e) {
				return;
			}
			if (url.pathname.replace(/\/$/, '') !== window.location.pathname.replace(/\/$/, '') || !url.hash) {
				return;
			}
			const targetId = decodeURIComponent(url.hash.slice(1));
			if (!targetId) {
				return;
			}
			const targetEl = document.getElementById(targetId);
			if (!targetEl) {
				return;
			}

			event.preventDefault();
			if (activeNavDrawer) {
				closeNavDrawer();
			}
			const offset = typeof config.scrollOffset === 'number' ? config.scrollOffset : 84;
			const rect = targetEl.getBoundingClientRect();
			const targetY = Math.max(0, rect.top + (window.pageYOffset || document.documentElement.scrollTop) - offset);
			const duration = typeof config.scrollSpeed === 'number' ? config.scrollSpeed : 750;
			smoothScrollToY(targetY, duration);

			if (window.history && window.history.pushState) {
				window.history.pushState(null, '', '#' + targetId);
			}
		});
	}

	// Lightweight Scroll Reveal Animations (IntersectionObserver).
	if (config.scrollReveal !== false && !prefersReducedMotion && 'IntersectionObserver' in window) {
		const revealTargets = document.querySelectorAll('.ac-reveal, .ac-reveal-up, .ac-reveal-left, .ac-reveal-right, .ac-reveal-zoom, .elementor-element.e-con.e-parent');
		if (revealTargets.length) {
			const defaultStyle = config.revealStyle || 'fade-up';
			const observer = new IntersectionObserver(function (entries, obs) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('ac-is-visible');
						obs.unobserve(entry.target);
					}
				});
			}, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

			revealTargets.forEach(function (el, index) {
				// Keep first above-the-fold hero section visible immediately (no LCP delay).
				if (index === 0 && el.classList.contains('e-parent')) {
					return;
				}
				if (!el.classList.contains('ac-reveal-up') && !el.classList.contains('ac-reveal-left') && !el.classList.contains('ac-reveal-right') && !el.classList.contains('ac-reveal-zoom')) {
					el.classList.add('ac-anim-' + defaultStyle);
				}
				el.classList.add('ac-reveal-ready');
				observer.observe(el);
			});
		}
	}

	// Lightweight Built-in Lightbox for Aurora Masonry Gallery Widget.
	let lbModal = null;
	let lbItems = [];
	let lbIndex = 0;

	function ensureLightbox() {
		if (lbModal) {
			return lbModal;
		}
		lbModal = document.createElement('div');
		lbModal.className = 'ac-lightbox-modal';
		lbModal.setAttribute('role', 'dialog');
		lbModal.setAttribute('aria-modal', 'true');
		lbModal.setAttribute('hidden', 'hidden');
		lbModal.innerHTML =
			'<button type="button" class="ac-lightbox-close" aria-label="Close lightbox">&times;</button>' +
			'<button type="button" class="ac-lightbox-prev" aria-label="Previous image">&#8249;</button>' +
			'<div class="ac-lightbox-content"><img src="" alt=""><div class="ac-lightbox-caption"></div></div>' +
			'<button type="button" class="ac-lightbox-next" aria-label="Next image">&#8250;</button>';
		document.body.appendChild(lbModal);

		lbModal.querySelector('.ac-lightbox-close').addEventListener('click', closeLightbox);
		lbModal.querySelector('.ac-lightbox-prev').addEventListener('click', function () { showLightbox(lbIndex - 1); });
		lbModal.querySelector('.ac-lightbox-next').addEventListener('click', function () { showLightbox(lbIndex + 1); });
		lbModal.addEventListener('click', function (e) {
			if (e.target === lbModal) {
				closeLightbox();
			}
		});
		return lbModal;
	}

	function showLightbox(idx) {
		if (!lbItems.length) {
			return;
		}
		lbIndex = (idx + lbItems.length) % lbItems.length;
		const modal = ensureLightbox();
		const item = lbItems[lbIndex];
		const img = modal.querySelector('img');
		const cap = modal.querySelector('.ac-lightbox-caption');
		img.src = item.href;
		img.alt = item.caption || '';
		cap.textContent = item.caption || '';
		modal.removeAttribute('hidden');
		document.body.style.overflow = 'hidden';
	}

	function closeLightbox() {
		if (lbModal) {
			lbModal.setAttribute('hidden', 'hidden');
			document.body.style.overflow = '';
		}
	}

	document.addEventListener('click', function (event) {
		const trigger = event.target.closest('.ac-lightbox-trigger[data-ac-lightbox]');
		if (!trigger) {
			return;
		}
		event.preventDefault();
		const gid = trigger.getAttribute('data-ac-lightbox');
		const triggers = Array.prototype.slice.call(document.querySelectorAll('.ac-lightbox-trigger[data-ac-lightbox="' + gid + '"]'));
		lbItems = triggers.map(function (el) {
			return { href: el.href, caption: el.getAttribute('data-ac-caption') || '' };
		});
		showLightbox(triggers.indexOf(trigger));
	});

	document.addEventListener('keydown', function (event) {
		if (!lbModal || lbModal.hasAttribute('hidden')) {
			return;
		}
		if (event.key === 'Escape') {
			closeLightbox();
		} else if (event.key === 'ArrowLeft') {
			showLightbox(lbIndex - 1);
		} else if (event.key === 'ArrowRight') {
			showLightbox(lbIndex + 1);
		}
	});

	// Aurora Futuristic Typing Text Effect (Vanilla JS).
	if (!prefersReducedMotion) {
		document.querySelectorAll('[data-ac-typing="1"]').forEach(function (el) {
			const target = el.querySelector('.ac-typing-dynamic');
			if (!target) {
				return;
			}
			let phrases = [];
			try {
				phrases = JSON.parse(el.getAttribute('data-phrases') || '[]');
			} catch (e) {
				phrases = [];
			}
			if (!phrases.length) {
				return;
			}
			const typeSpeed = parseInt(el.getAttribute('data-type-speed') || '75', 10);
			const deleteSpeed = parseInt(el.getAttribute('data-delete-speed') || '45', 10);
			const pauseDelay = parseInt(el.getAttribute('data-pause') || '1600', 10);
			const shouldLoop = el.getAttribute('data-loop') !== '0';

			let pIdx = 0;
			let cIdx = phrases[0].length;
			let deleting = true;

			function tick() {
				const current = String(phrases[pIdx] || '');
				if (deleting) {
					cIdx--;
					target.textContent = current.slice(0, Math.max(0, cIdx));
					if (cIdx <= 0) {
						deleting = false;
						pIdx = (pIdx + 1) % phrases.length;
						window.setTimeout(tick, 320);
						return;
					}
					window.setTimeout(tick, deleteSpeed);
				} else {
					cIdx++;
					target.textContent = current.slice(0, cIdx);
					if (cIdx >= current.length) {
						if (!shouldLoop && pIdx === phrases.length - 1) {
							return;
						}
						deleting = true;
						window.setTimeout(tick, pauseDelay);
						return;
					}
					window.setTimeout(tick, typeSpeed);
				}
			}

			window.setTimeout(tick, pauseDelay);
		});
	}

	// Aurora Content Accordion Widget (Accessible Click Delegation).
	document.addEventListener('click', function (event) {
		const trigger = event.target.closest('.ac-acc-trigger');
		if (!trigger) {
			return;
		}
		const item = trigger.closest('.ac-acc-item');
		const wrapper = trigger.closest('[data-ac-accordion="1"]');
		if (!item || !wrapper) {
			return;
		}
		const panelId = trigger.getAttribute('aria-controls');
		const panel = panelId ? document.getElementById(panelId) : item.querySelector('.ac-acc-panel');
		const isOpen = item.classList.contains('is-open');
		const allowMultiple = wrapper.getAttribute('data-allow-multiple') === '1';

		if (!allowMultiple && !isOpen) {
			wrapper.querySelectorAll('.ac-acc-item.is-open').forEach(function (other) {
				other.classList.remove('is-open');
				const oBtn = other.querySelector('.ac-acc-trigger');
				const oPanel = other.querySelector('.ac-acc-panel');
				if (oBtn) {
					oBtn.setAttribute('aria-expanded', 'false');
				}
				if (oPanel) {
					oPanel.setAttribute('hidden', 'hidden');
				}
			});
		}

		if (isOpen) {
			item.classList.remove('is-open');
			trigger.setAttribute('aria-expanded', 'false');
			if (panel) {
				panel.setAttribute('hidden', 'hidden');
			}
		} else {
			item.classList.add('is-open');
			trigger.setAttribute('aria-expanded', 'true');
			if (panel) {
				panel.removeAttribute('hidden');
			}
		}
	});

	// Aurora Live Ajax Product Search (.ac-ajax-search).
	const searchBoxes = document.querySelectorAll('.ac-ajax-search');
	if (searchBoxes.length && config.ajaxUrl) {
		searchBoxes.forEach(function (box) {
			const input = box.querySelector('.ac-ajax-search-input');
			const resultsEl = box.querySelector('.ac-ajax-search-results');
			const limit = parseInt(box.getAttribute('data-limit') || '6', 10) || 6;
			if (!input || !resultsEl) {
				return;
			}

			let timer = null;
			let activeController = null;

			function hideResults() {
				resultsEl.setAttribute('hidden', 'hidden');
			}

			input.addEventListener('input', function () {
				const q = input.value.trim();
				window.clearTimeout(timer);
				if (q.length < 2) {
					hideResults();
					resultsEl.innerHTML = '';
					return;
				}

				timer = window.setTimeout(function () {
					if (activeController && typeof activeController.abort === 'function') {
						activeController.abort();
					}
					activeController = typeof AbortController === 'function' ? new AbortController() : null;

					const formData = new FormData();
					formData.append('action', 'aurora_commerce_product_search');
					formData.append('q', q);
					formData.append('limit', String(limit));

					fetch(config.ajaxUrl, {
						method: 'POST',
						credentials: 'same-origin',
						body: formData,
						signal: activeController ? activeController.signal : undefined,
					})
						.then(function (res) {
							return res.json();
						})
						.then(function (json) {
							if (json && json.success && json.data && typeof json.data.html === 'string' && json.data.html) {
								resultsEl.innerHTML = json.data.html;
								resultsEl.removeAttribute('hidden');
							} else {
								hideResults();
							}
						})
						.catch(function () {});
				}, 280);
			});

			input.addEventListener('focus', function () {
				if (resultsEl.innerHTML.trim() !== '' && input.value.trim().length >= 2) {
					resultsEl.removeAttribute('hidden');
				}
			});

			document.addEventListener('click', function (ev) {
				if (!box.contains(ev.target)) {
					hideResults();
				}
			});

			document.addEventListener('keydown', function (ev) {
				if (ev.key === 'Escape') {
					hideResults();
				}
			});
		});
	}
})();
