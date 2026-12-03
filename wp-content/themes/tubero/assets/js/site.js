/*
 * Tubero site behaviour on every page: the mobile menu, in-page anchors
 * that clear the fixed header, the header's current-section marker and the
 * mobile booking dock. Everything here is an enhancement: without it the
 * menu button is a link to the footer index and anchors jump natively.
 */
(function () {
	'use strict';

	var html = document.documentElement;
	var header = document.querySelector('[data-tb-header]');
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
	var wide = window.matchMedia('(min-width: 1200px)');
	var phone = window.matchMedia('(max-width: 899px)');

	function headerH() {
		return header ? header.offsetHeight : 0;
	}

	/* ---------- Menu ---------- */

	var btn = document.querySelector('[data-tb-menu-btn]');
	var menu = document.querySelector('[data-tb-menu]');

	function isOpen() {
		return html.classList.contains('tb-menu-open');
	}

	function setMenu(open, returnFocus) {
		if (!btn || !menu) {
			return;
		}
		html.classList.toggle('tb-menu-open', open);
		btn.setAttribute('aria-expanded', open ? 'true' : 'false');
		menu.inert = !open;
		if (open) {
			var first = menu.querySelector('a');
			if (first) {
				first.focus({ preventScroll: true });
			}
		} else if (returnFocus) {
			btn.focus({ preventScroll: true });
		}
		update();
	}

	if (btn && menu) {
		menu.inert = true;
		btn.addEventListener('click', function () {
			setMenu(!isOpen(), true);
		});
		document.addEventListener('keydown', function (e) {
			if (!isOpen()) {
				return;
			}
			if (e.key === 'Escape') {
				e.preventDefault();
				setMenu(false, true);
				return;
			}
			if (e.key === 'Tab') {
				var items = [btn].concat(Array.prototype.slice.call(menu.querySelectorAll('a, button')));
				var i = items.indexOf(document.activeElement);
				if (e.shiftKey && i <= 0) {
					e.preventDefault();
					items[items.length - 1].focus();
				} else if (!e.shiftKey && i === items.length - 1) {
					e.preventDefault();
					items[0].focus();
				}
			}
		});
		wide.addEventListener('change', function (e) {
			if (e.matches && isOpen()) {
				setMenu(false, false);
			}
		});
	}

	/* ---------- In-page anchors that clear the fixed header ---------- */

	function targetTop(el) {
		return Math.max(0, Math.round(el.getBoundingClientRect().top + window.scrollY - headerH()));
	}

	function scrollToEl(el) {
		window.scrollTo({ top: targetTop(el), behavior: reduce.matches ? 'auto' : 'smooth' });
		/* Content above can change height during a smooth scroll (rows closing, reveals): land exactly. */
		var settle = function () {
			window.removeEventListener('scrollend', settle);
			clearTimeout(timer);
			var top = targetTop(el);
			if (Math.abs(top - window.scrollY) > 1) {
				window.scrollTo({ top: top, behavior: 'auto' });
			}
		};
		var timer = setTimeout(settle, 1500);
		if ('onscrollend' in window) {
			window.addEventListener('scrollend', settle);
		}
	}

	document.addEventListener('click', function (e) {
		if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
			return;
		}
		var a = e.target.closest ? e.target.closest('a[href*="#"]') : null;
		/* The story's rail and sheet links are driven by the story itself. */
		if (!a || a.hasAttribute('data-tb-goto') || a.hasAttribute('data-tb-sheet')) {
			return;
		}
		var url = new URL(a.href, window.location.href);
		if (!url.hash || url.origin !== window.location.origin || url.pathname !== window.location.pathname) {
			return;
		}
		var target = document.getElementById(decodeURIComponent(url.hash.slice(1)));
		if (!target) {
			return;
		}
		e.preventDefault();
		if (isOpen()) {
			setMenu(false, false);
		}
		scrollToEl(target);
		if (window.history && window.history.pushState) {
			window.history.pushState(null, '', url.hash);
		}
		if (!target.hasAttribute('tabindex') && !/^(A|BUTTON|INPUT|SELECT|TEXTAREA)$/.test(target.tagName)) {
			target.setAttribute('tabindex', '-1');
		}
		target.focus({ preventScroll: true });
	});

	/* ---------- Current section in the nav, and the mobile dock ---------- */

	var spyLinks = Array.prototype.slice.call(document.querySelectorAll('.tb-nav [data-tb-spy], .tb-menu [data-tb-spy]'));
	var spyIds = [];
	spyLinks.forEach(function (a) {
		var id = a.getAttribute('data-tb-spy');
		if (spyIds.indexOf(id) < 0 && document.getElementById(id)) {
			spyIds.push(id);
		}
	});
	var dock = document.querySelector('[data-tb-dock]');
	var story = document.getElementById('story');
	var book = document.getElementById('book');
	var lastCurrent = null;

	function spy() {
		var line = headerH() + window.innerHeight * 0.3;
		/* The section whose top has most recently passed the line (nav order need not be page order). */
		var current = '';
		var best = -Infinity;
		spyIds.forEach(function (id) {
			var top = document.getElementById(id).getBoundingClientRect().top;
			if (top <= line && top > best) {
				best = top;
				current = id;
			}
		});
		/* Past the last section (the footer), nothing is current. */
		if (current && document.getElementById(current).getBoundingClientRect().bottom < headerH()) {
			current = '';
		}
		if (current === lastCurrent) {
			return;
		}
		lastCurrent = current;
		spyLinks.forEach(function (a) {
			var on = a.getAttribute('data-tb-spy') === current;
			a.classList.toggle('is-current', on);
			if (on) {
				a.setAttribute('aria-current', 'true');
			} else {
				a.removeAttribute('aria-current');
			}
		});
	}

	function dockState() {
		if (!dock) {
			return;
		}
		var on = false;
		if (phone.matches && !isOpen()) {
			var vh = window.innerHeight;
			var storyDone = !story || story.getBoundingClientRect().bottom < vh * 0.6;
			var b = book ? book.getBoundingClientRect() : null;
			var atForm = b && b.top < vh * 0.85 && b.bottom > vh * 0.25;
			on = storyDone && !atForm;
		}
		html.classList.toggle('tb-dock-on', on);
		dock.inert = !on;
	}

	var raf = 0;
	function update() {
		cancelAnimationFrame(raf);
		raf = requestAnimationFrame(function () {
			spy();
			dockState();
		});
	}

	window.addEventListener('scroll', update, { passive: true });
	window.addEventListener('resize', update);
	phone.addEventListener('change', update);
	update();
})();
