/**
 * FERAN & WAJU — front-end behaviour.
 */
(function () {
	'use strict';

	var root = document.documentElement;

	/* Header: solid background once the page scrolls. */
	var header = document.getElementById('site-header');
	if (header) {
		var onScroll = function () {
			header.classList.toggle('is-scrolled', window.scrollY > 24);
		};
		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });
	}

	/* Mobile menu. */
	var toggle = document.querySelector('.nav-toggle');
	var menu = document.getElementById('mobile-menu');
	if (toggle && menu) {
		var setOpen = function (open) {
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			menu.classList.toggle('is-open', open);
			root.classList.toggle('menu-open', open);
			if (open) {
				menu.removeAttribute('inert');
				if (header) header.classList.add('is-scrolled');
			} else {
				menu.setAttribute('inert', '');
				if (header) header.classList.toggle('is-scrolled', window.scrollY > 24);
			}
		};

		toggle.addEventListener('click', function () {
			setOpen(toggle.getAttribute('aria-expanded') !== 'true');
		});
		menu.addEventListener('click', function (e) {
			if (e.target.closest('a')) setOpen(false);
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && menu.classList.contains('is-open')) {
				setOpen(false);
				toggle.focus();
			}
		});
		window.matchMedia('(min-width: 1181px)').addEventListener('change', function (mq) {
			if (mq.matches) setOpen(false);
		});
	}

	/* Reveal on scroll. */
	var reveals = document.querySelectorAll('.reveal');
	var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	if (!('IntersectionObserver' in window) || reduced) {
		reveals.forEach(function (el) { el.classList.add('is-visible'); });
	} else {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-visible');
					io.unobserve(entry.target);
				}
			});
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
		reveals.forEach(function (el) { io.observe(el); });
	}

	/* Homepage hero background slideshow. */
	var hero = document.querySelector('.hero--slides');
	var slides = hero ? hero.querySelectorAll('.hero__slide') : [];
	if (slides.length > 1) {
		var dots = hero.querySelectorAll('.hero__dot');
		var pauseBtn = hero.querySelector('.hero__pause');
		var delay = parseInt(hero.dataset.interval, 10) || 7000;
		var active = 0;
		var timer = null;
		var paused = reduced;

		var goTo = function (index) {
			slides[active].classList.remove('is-active');
			dots[active].classList.remove('is-active');
			dots[active].removeAttribute('aria-current');
			active = (index + slides.length) % slides.length;
			slides[active].classList.add('is-active');
			dots[active].setAttribute('aria-current', 'true');
			// Force a reflow so the progress bar animation restarts.
			void dots[active].offsetWidth;
			dots[active].classList.add('is-active');
		};

		var play = function () {
			clearInterval(timer);
			if (!paused) timer = setInterval(function () { goTo(active + 1); }, delay);
		};

		var setPaused = function (value) {
			paused = value;
			hero.classList.toggle('is-paused', paused);
			if (pauseBtn) {
				pauseBtn.setAttribute('aria-pressed', paused ? 'true' : 'false');
				pauseBtn.setAttribute('aria-label', paused ? pauseBtn.dataset.labelPlay : pauseBtn.dataset.labelPause);
			}
			play();
		};

		dots.forEach(function (dot) {
			dot.addEventListener('click', function () {
				goTo(parseInt(dot.dataset.slide, 10));
				play();
			});
		});
		if (pauseBtn) pauseBtn.addEventListener('click', function () { setPaused(!paused); });

		document.addEventListener('visibilitychange', function () {
			if (document.hidden) clearInterval(timer);
			else play();
		});

		setPaused(paused);
	}

	/* Forms: prevent double submits and show progress. */
	document.querySelectorAll('[data-fw-form]').forEach(function (form) {
		form.addEventListener('submit', function () {
			var btn = form.querySelector('button[type="submit"]');
			if (!btn) return;
			btn.disabled = true;
			var label = btn.querySelector('span');
			if (label && btn.dataset.labelSending) label.textContent = btn.dataset.labelSending;
		});
	});

	/* Developments: filter the portfolio by stage. */
	var filterBtns = document.querySelectorAll('.portfolio-filter__btn');
	var portfolio = document.querySelector('[data-portfolio]');
	if (filterBtns.length && portfolio) {
		filterBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var stage = btn.dataset.filter;
				filterBtns.forEach(function (other) {
					other.setAttribute('aria-pressed', other === btn ? 'true' : 'false');
				});
				portfolio.querySelectorAll('.project-card').forEach(function (card) {
					card.hidden = stage !== 'all' && card.dataset.stage !== stage;
					if (!card.hidden) card.classList.add('is-visible');
				});
			});
		});
	}

	/* Development gallery lightbox. */
	var lightbox = document.querySelector('.lightbox');
	var links = Array.prototype.slice.call(document.querySelectorAll('[data-lightbox]'));
	if (lightbox && links.length && typeof lightbox.showModal === 'function') {
		var img = lightbox.querySelector('.lightbox__img');
		var caption = lightbox.querySelector('.lightbox__caption');
		var counter = lightbox.querySelector('.lightbox__count');
		var current = 0;
		var opener = null;

		var show = function (index) {
			current = (index + links.length) % links.length;
			var link = links[current];
			img.classList.add('is-loading');
			img.onload = function () { img.classList.remove('is-loading'); };
			img.src = link.href;
			img.alt = link.dataset.caption || '';
			caption.textContent = link.dataset.caption || '';
			counter.textContent = String(current + 1).padStart(2, '0') + ' / ' + String(links.length).padStart(2, '0');
			// Preload the neighbour so "next" feels instant.
			new Image().src = links[(current + 1) % links.length].href;
		};

		links.forEach(function (link, i) {
			link.addEventListener('click', function (e) {
				e.preventDefault();
				opener = link;
				show(i);
				lightbox.showModal();
				root.classList.add('lightbox-open');
			});
		});

		lightbox.addEventListener('close', function () {
			root.classList.remove('lightbox-open');
			if (opener) opener.focus();
		});
		lightbox.addEventListener('click', function (e) {
			if (e.target.closest('[data-lightbox-close]') || e.target === lightbox || e.target.classList.contains('lightbox__stage')) lightbox.close();
			if (e.target.closest('[data-lightbox-prev]')) show(current - 1);
			if (e.target.closest('[data-lightbox-next]')) show(current + 1);
		});
		lightbox.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowLeft') show(current - 1);
			if (e.key === 'ArrowRight') show(current + 1);
		});

		var touchX = null;
		lightbox.addEventListener('touchstart', function (e) { touchX = e.touches[0].clientX; }, { passive: true });
		lightbox.addEventListener('touchend', function (e) {
			if (touchX === null) return;
			var dx = e.changedTouches[0].clientX - touchX;
			if (Math.abs(dx) > 50) show(current + (dx < 0 ? 1 : -1));
			touchX = null;
		});
	}

	/* After a redirect back to a form, move focus to the result for screen readers. */
	var result = document.querySelector('.form-success, .form-alert');
	if (result) {
		var target = result.classList.contains('form-alert') ? result.parentElement.querySelector('[aria-invalid="true"]') : result;
		if (target) target.focus({ preventScroll: true });
	}
})();
