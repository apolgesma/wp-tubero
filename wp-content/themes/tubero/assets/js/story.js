/**
 * Tubero story: the section drawing.
 *
 * One GSAP timeline holds everything: camera, copy, callouts and drawing
 * events, with a label per sheet at whole seconds (s0 = 0 … s5 = 5).
 * - Motion: the timeline is scrubbed by a pinned ScrollTrigger that snaps to
 *   the nearest label (no inertia). The current sheet is read back from the
 *   timeline's own time, so copy, rail and drawing cannot drift apart.
 * - Reduced motion: no pinning; the same timeline is seeked to each sheet
 *   as it is read, so the drawing cuts between states without moving.
 * - No JS: the markup is already the finished, readable drawing and text.
 */
(function () {
	'use strict';

	var root = document.querySelector('[data-tb-story]');
	if (!root) {
		return;
	}
	window.tuberoStory = true;

	var html = document.documentElement;
	var gsap = window.gsap;
	var ScrollTrigger = window.ScrollTrigger;

	if (!gsap || !ScrollTrigger) {
		html.classList.remove('tb-motion');
		return;
	}
	gsap.registerPlugin(ScrollTrigger, window.ScrollToPlugin);

	var live = html.classList.contains('tb-motion');
	var toArray = function (list) { return Array.prototype.slice.call(list); };
	var clamp = function (v, a, b) { return Math.max(a, Math.min(b, v)); };

	var stage = root.querySelector('.tb-story__stage');
	var svg = root.querySelector('.tb-draw');
	var layer = root.querySelector('.tb-story__callouts');
	var steps = toArray(root.querySelectorAll('.tb-step'));
	var links = toArray(root.querySelectorAll('[data-tb-goto]'));
	var fill = root.querySelector('.tb-rail__fill');
	var nowNum = root.querySelector('[data-tb-now-num]');
	var nowName = root.querySelector('[data-tb-now-name]');
	var sheetHead = root.querySelector('.tb-sheethead');
	var liveRegion = root.querySelector('[data-tb-live]');
	var names = links.map(function (a) { return a.querySelector('.tb-rail__name').textContent; });
	var LAST = steps.length - 1;
	var mqMobile = window.matchMedia('(max-width: 899px)');
	var byId = function (id) { return svg.querySelector('#' + id); };
	var pad2 = function (n) { return (n < 10 ? '0' : '') + n; };

	/* ---------- Camera ---------- */

	var W = 1;
	var H = 1;
	var PAD = 0.9;
	var cam = { cx: 0, cy: 0, z: 0 };
	var viewX = 0;
	var viewY = 0;
	var viewS = 1;

	function measure() {
		var box = svg.getBoundingClientRect();
		W = Math.max(1, box.width);
		H = Math.max(1, box.height);
	}

	function rectOf(i) {
		var raw = steps[i].getAttribute(mqMobile.matches ? 'data-rect-m' : 'data-rect');
		return raw.trim().split(/[\s,]+/).map(Number);
	}

	/* Camera as centre + log-zoom, so zooming feels even across large ranges. */
	function camFor(i) {
		var r = rectOf(i);
		return {
			cx: r[0] + r[2] / 2,
			cy: r[1] + r[3] / 2,
			z: Math.log(Math.min(W / r[2], H / r[3]) * PAD)
		};
	}

	function applyCam() {
		var s = Math.exp(cam.z);
		var w = W / s;
		var h = H / s;
		viewX = cam.cx - w / 2;
		viewY = cam.cy - h / 2;
		viewS = s;
		svg.setAttribute('viewBox', viewX.toFixed(2) + ' ' + viewY.toFixed(2) + ' ' + w.toFixed(2) + ' ' + h.toFixed(2));
		placeCallouts();
	}

	/* ---------- Callouts (HTML, so labels stay crisp and a constant size) ---------- */

	var FLIP = { r: 'l', l: 'r', ur: 'ul', ul: 'ur', dr: 'dl', dl: 'dr' };
	var callouts = [];

	steps.forEach(function (step, i) {
		toArray(step.querySelectorAll('[data-x]')).forEach(function (li) {
			var el = document.createElement('div');
			el.className = 'tb-callout';
			el.innerHTML = '<span class="tb-callout__lead"></span><span class="tb-callout__dot"></span><span class="tb-callout__label"></span>';
			el.querySelector('.tb-callout__label').textContent = li.textContent.trim();
			el.setAttribute('data-side', li.getAttribute('data-side') || 'r');
			layer.appendChild(el);
			callouts.push({
				el: el,
				label: el.querySelector('.tb-callout__label'),
				x: parseFloat(li.getAttribute('data-x')),
				y: parseFloat(li.getAttribute('data-y')),
				side: li.getAttribute('data-side') || 'r',
				step: i,
				w: 0
			});
		});
	});

	/* Measure with every callout displayed: a dropped (display: none) label measures 0. */
	function measureLabels() {
		callouts.forEach(function (c) { c.el.classList.remove('is-off'); });
		callouts.forEach(function (c) {
			c.w = c.label.offsetWidth || c.w || 160;
			c.h = c.label.offsetHeight || c.h || 24;
		});
	}

	/* Where a label would sit for a given side (geometry mirrors story.css). */
	function labelBox(c, side, px, py) {
		var diag = side.length === 2;
		var v = side.charAt(0);
		var ex = diag ? 21 : 30;
		var ey = !diag ? 0 : (v === 'u' ? -21 : 21);
		var right = side.charAt(side.length - 1) === 'r';
		return { x: right ? px + ex : px - ex - c.w, y: py + ey - c.h / 2, w: c.w, h: c.h };
	}

	function overlaps(a, b) {
		var m = 4;
		return a.x < b.x + b.w + m && b.x < a.x + a.w + m && a.y < b.y + b.h + m && b.y < a.y + a.h + m;
	}

	/*
	 * Place each sheet's labels in order of importance: preferred side, then the
	 * mirrored side, nudged back inside the frame. A label that still collides
	 * with one already placed is dropped (it stays in the sheet's notes list).
	 */
	function placeCallouts() {
		var placed = {};
		for (var k = 0; k < callouts.length; k++) {
			var c = callouts[k];
			var px = (c.x - viewX) * viewS;
			var py = (c.y - viewY) * viewS;
			var ok = px > 6 && px < W - 6 && py > 6 && py < H - 6;
			var list = placed[c.step] || (placed[c.step] = []);
			var chosen = null;
			var shift = 0;
			if (ok) {
				var sides = [c.side, FLIP[c.side]];
				for (var s = 0; s < sides.length && !chosen; s++) {
					var box = labelBox(c, sides[s], px, py);
					var dx = 0;
					if (box.x < 8) { dx = 8 - box.x; }
					if (box.x + box.w > W - 8) { dx = W - 8 - (box.x + box.w); }
					if (Math.abs(dx) > box.w * 0.5 || box.y < 4 || box.y + box.h > H - 4) {
						continue;
					}
					box.x += dx;
					var clear = true;
					for (var j = 0; j < list.length; j++) {
						if (overlaps(box, list[j])) { clear = false; break; }
					}
					if (clear) {
						chosen = sides[s];
						shift = dx;
						list.push(box);
					}
				}
			}
			c.el.classList.toggle('is-off', !chosen);
			if (!chosen) {
				continue;
			}
			if (c.el.getAttribute('data-side') !== chosen) {
				c.el.setAttribute('data-side', chosen);
			}
			c.el.style.setProperty('--shift', shift.toFixed(1) + 'px');
			c.el.style.transform = 'translate(' + px.toFixed(1) + 'px,' + py.toFixed(1) + 'px)';
		}
	}

	/* ---------- Drawing elements ---------- */

	var el = {
		lit: toArray(svg.querySelectorAll('#tb-lit rect')),
		lead: byId('tb-lead'),
		svc: toArray(svg.querySelectorAll('.tb-svc')),
		coldDist: toArray(svg.querySelectorAll('.tb-colddist')),
		hotA: toArray(svg.querySelectorAll('.tb-hot-a')),
		hotB: toArray(svg.querySelectorAll('.tb-hot-b')),
		rain: byId('tb-rain'),
		sky: byId('tb-sky'),
		sewer: byId('tb-sewer-water'),
		backup: byId('tb-backup'),
		flap: byId('tb-flap'),
		sump: byId('tb-sump-water'),
		door: byId('tb-vanity-door'),
		ring: byId('tb-ring'),
		drip: byId('tb-drip'),
		datums: byId('tb-datums'),
		van: byId('tb-van'),
		wheels: toArray(svg.querySelectorAll('.tb-wheel')),
		dana: byId('tb-dana')
	};

	var HIDDEN = { strokeDasharray: '100 100', strokeDashoffset: 100 };

	/* Draw a set of paths on between two times (pathLength = 100; GSAP rounds px dash values, so 1 would snap). */
	function draw(tl, targets, at, dur) {
		tl.fromTo(targets, HIDDEN, { strokeDashoffset: 0, duration: dur, ease: 'power1.inOut', immediateRender: false }, at);
	}

	/* ---------- Timeline ---------- */

	function build(withText) {
		var tl = gsap.timeline({ paused: true, defaults: { ease: 'none' } });
		var i;

		for (i = 0; i <= LAST; i++) {
			tl.addLabel('s' + i, i);
		}

		/* Opening state of the drawing (the markup holds the finished state). */
		gsap.set(el.lead, { opacity: 1 });
		gsap.set(el.svc.concat(el.coldDist, el.hotA, el.hotB, el.ring), HIDDEN);
		gsap.set(el.backup, Object.assign({ visibility: 'visible' }, HIDDEN));
		gsap.set(el.rain, { autoAlpha: 0 });
		gsap.set(el.door, { attr: { transform: 'matrix(1 0 0 1 0 0)' } });
		gsap.set(el.van, { attr: { transform: 'translate(-620 0)' } });
		gsap.set(el.dana, { attr: { transform: 'translate(-80 0)' }, opacity: 0 });
		gsap.set(el.drip, { opacity: 0 });

		/* Camera: one segment per transition; 04 → 05 hops out and back in. */
		function camTo(k, key) { return function () { return camFor(k)[key]; }; }
		for (i = 0; i < LAST; i++) {
			tl.fromTo(cam,
				{ cx: camTo(i, 'cx'), cy: camTo(i, 'cy') },
				{ cx: camTo(i + 1, 'cx'), cy: camTo(i + 1, 'cy'), duration: 1, ease: 'power2.inOut', immediateRender: i === 0 },
				i);
			if (i === LAST - 1) {
				tl.fromTo(cam, { z: camTo(i, 'z') }, {
					z: (function (k) { return function () { return Math.min(camFor(k).z, camFor(k + 1).z) - 0.5; }; })(i),
					duration: 0.5, ease: 'power2.in', immediateRender: false
				}, i);
				tl.to(cam, { z: camTo(i + 1, 'z'), duration: 0.5, ease: 'power2.out' }, i + 0.5);
			} else {
				tl.fromTo(cam, { z: camTo(i, 'z') }, { z: camTo(i + 1, 'z'), duration: 1, ease: 'power2.inOut', immediateRender: i === 0 }, i);
			}
		}

		/* Level datums belong to the overview only; zoomed in, their text would balloon. */
		tl.fromTo(el.datums, { autoAlpha: 1 }, { autoAlpha: 0, duration: 0.15, immediateRender: false }, 0.06);

		/* 00 → 01  The street: lead out, copper in, water on. */
		draw(tl, el.svc, 0.5, 0.42);
		tl.fromTo(el.lead, { opacity: 1 }, { opacity: 0, duration: 0.25, immediateRender: false }, 0.62);
		draw(tl, el.coldDist, 0.86, 0.14);

		/* 01 → 02  The basement: storm, sewer surcharges, valve shuts, sump runs. */
		tl.fromTo(el.rain, { autoAlpha: 0 }, { autoAlpha: 1, duration: 0.2, immediateRender: false }, 1.25);
		tl.fromTo(el.sky, { opacity: 0 }, { opacity: 0.3, duration: 0.3, immediateRender: false }, 1.2);
		tl.fromTo(el.sewer, { attr: { y: 1318 } }, { attr: { y: 1250 }, duration: 0.45, ease: 'power1.in', immediateRender: false }, 1.38);
		draw(tl, el.backup, 1.55, 0.3);
		tl.fromTo(el.flap, { attr: { transform: 'rotate(75 745 1019)' } }, { attr: { transform: 'rotate(0 745 1019)' }, duration: 0.14, ease: 'back.out(2.5)', immediateRender: false }, 1.74);
		tl.fromTo(el.sump, { attr: { y: 1090 } }, { attr: { y: 1046 }, duration: 0.4, ease: 'power1.inOut', immediateRender: false }, 1.4);

		/* 02 → 03  Storm passes; the heater fires and hot water leaves the tank. */
		tl.to(el.rain, { autoAlpha: 0, duration: 0.2 }, 2.05);
		tl.to(el.sky, { opacity: 0, duration: 0.3 }, 2.05);
		tl.to(el.sewer, { attr: { y: 1318 }, duration: 0.4, ease: 'power1.out' }, 2.1);
		tl.to(el.backup, { strokeDashoffset: 100, duration: 0.3, ease: 'power1.in' }, 2.08);
		tl.to(el.flap, { attr: { transform: 'rotate(75 745 1019)' }, duration: 0.15, ease: 'power1.out' }, 2.36);
		tl.to(el.sump, { attr: { y: 1090 }, duration: 0.35 }, 2.15);
		draw(tl, el.hotA, 2.55, 0.4);

		/* 03 → 04  Hot water rises with the camera; the vanity opens on the leak. */
		draw(tl, el.hotB, 3.05, 0.7);
		tl.fromTo(el.door, { attr: { transform: 'matrix(1 0 0 1 0 0)' } }, { attr: { transform: 'matrix(0.08 0 0 1 1166.56 0)' }, duration: 0.2, ease: 'power2.inOut', immediateRender: false }, 3.68);
		draw(tl, el.ring, 3.82, 0.16);
		tl.fromTo(el.drip, { opacity: 0 }, { opacity: 1, duration: 0.05, immediateRender: false }, 3.86);

		/* 04 → 05  Back out to the street: the van pulls up, Dana walks to the gate. */
		tl.to(el.drip, { opacity: 0, duration: 0.05 }, 4.1);
		tl.fromTo(el.van, { attr: { transform: 'translate(-620 0)' } }, { attr: { transform: 'translate(0 0)' }, duration: 0.55, ease: 'power3.out', immediateRender: false }, 4.32);
		el.wheels.forEach(function (w, k) {
			var c = k === 0 ? '-140 888' : '118 888';
			tl.fromTo(w, { attr: { transform: 'rotate(0 ' + c + ')' } }, { attr: { transform: 'rotate(1080 ' + c + ')' }, duration: 0.55, ease: 'power3.out', immediateRender: false }, 4.32);
		});
		tl.fromTo(el.dana, { attr: { transform: 'translate(-80 0)' }, opacity: 0 }, { attr: { transform: 'translate(0 0)' }, opacity: 1, duration: 0.3, ease: 'power2.out', immediateRender: false }, 4.68);

		/* Callouts: each sheet's notes draw in just before it settles. */
		steps.forEach(function (step, s) {
			var own = callouts.filter(function (c) { return c.step === s; });
			if (!own.length) {
				return;
			}
			var items = own.map(function (c) { return c.el; });
			var dots = items.map(function (n) { return n.querySelector('.tb-callout__dot'); });
			var leads = items.map(function (n) { return n.querySelector('.tb-callout__lead'); });
			var labels = own.map(function (c) { return c.label; });
			gsap.set(items, { autoAlpha: 0 });
			tl.fromTo(items, { autoAlpha: 0 }, { autoAlpha: 1, duration: 0.01, immediateRender: false }, s - 0.4);
			tl.fromTo(dots, { scale: 0 }, { scale: 1, duration: 0.1, stagger: 0.03, ease: 'back.out(2)', immediateRender: false }, s - 0.4);
			/* Leads and labels use clip-path, not transforms: their CSS rotate/translate
			   change when a label flips or is nudged, and GSAP would freeze those. */
			tl.fromTo(leads, { clipPath: 'inset(0% 100% 0% 0%)' }, { clipPath: 'inset(0% 0% 0% 0%)', duration: 0.1, stagger: 0.03, immediateRender: false }, s - 0.34);
			tl.fromTo(labels, { autoAlpha: 0, clipPath: 'inset(0% 0% 100% 0%)' }, { autoAlpha: 1, clipPath: 'inset(0% 0% 0% 0%)', duration: 0.12, stagger: 0.03, ease: 'power2.out', immediateRender: false }, s - 0.28);
			if (s < LAST) {
				tl.to(items, { autoAlpha: 0, duration: 0.1 }, s + 0.04);
			}
		});

		/* Copy: the heading is drawn down like a pen line; the rest follows. */
		if (withText) {
			steps.forEach(function (step, s) {
				var head = step.querySelector('.tb-step__title');
				var parts = toArray(step.querySelectorAll('.tb-step__kicker, .tb-step__body, .tb-step__meta, .tb-step__fact, .tb-step__actions'));
				if (s > 0) {
					gsap.set(step, { autoAlpha: 0 });
					tl.fromTo(step, { autoAlpha: 0 }, { autoAlpha: 1, duration: 0.01, immediateRender: false }, s - 0.66);
					tl.fromTo(head, { clipPath: 'inset(0% 0% 100% 0%)', y: 26 }, { clipPath: 'inset(0% 0% 0% 0%)', y: 0, duration: 0.34, ease: 'power3.out', immediateRender: false }, s - 0.64);
					tl.fromTo(parts, { autoAlpha: 0, y: 14 }, { autoAlpha: 1, y: 0, duration: 0.22, stagger: 0.035, ease: 'power2.out', immediateRender: false }, s - 0.58);
				}
				if (s < LAST) {
					tl.fromTo(head, { clipPath: 'inset(0% 0% 0% 0%)', y: 0 }, { clipPath: 'inset(100% 0% 0% 0%)', y: -18, duration: 0.26, ease: 'power2.in', immediateRender: false }, s + 0.04);
					tl.fromTo(parts, { autoAlpha: 1, y: 0 }, { autoAlpha: 0, y: -10, duration: 0.18, stagger: 0.02, ease: 'power1.in', immediateRender: false }, s + 0.02);
					tl.fromTo(step, { autoAlpha: 1 }, { autoAlpha: 0, duration: 0.01, immediateRender: false }, s + 0.32);
				}
			});
		}

		/* Nothing may run past the last label, or s5 would not be the end of the scroll. */
		if (tl.duration() > LAST + 0.0001 && window.console) {
			window.console.warn('Tubero story: timeline runs past the last sheet', tl.duration());
		}
		return tl;
	}

	/* ---------- State, read back from the timeline ---------- */

	var tl;
	var current = -1;

	function sync() {
		var t = tl.time();
		var idx = clamp(Math.round(t), 0, LAST);
		var cls = svg.classList;
		cls.toggle('is-cold', t > 0.92);
		cls.toggle('is-raining', t > 1.25 && t < 2.25);
		cls.toggle('is-pumping', t > 1.6 && t < 2.4);
		cls.toggle('is-flame', t > 2.5);
		cls.toggle('is-hot', t > 2.95);
		cls.toggle('is-dripping', t > 3.86 && t < 4.1);
		if (sheetHead) {
			sheetHead.style.setProperty('--t', t.toFixed(4));
		}
		if (fill) {
			fill.style.transform = 'scaleY(' + (t / LAST).toFixed(4) + ')';
		}
		if (idx === current) {
			return;
		}
		current = idx;
		links.forEach(function (a, k) {
			if (k === idx) {
				a.setAttribute('aria-current', 'step');
			} else {
				a.removeAttribute('aria-current');
			}
		});
		if (nowNum) { nowNum.textContent = pad2(idx); }
		if (nowName) { nowName.textContent = names[idx]; }
		if (liveRegion) {
			liveRegion.textContent = 'Sheet ' + pad2(idx) + ': ' + names[idx];
		}
		root.setAttribute('data-tb-current', String(idx));
	}

	function render() {
		applyCam();
		sync();
	}

	/* ---------- Motion: pinned, scrubbed, snapped ---------- */

	var st = null;

	function initLive() {
		ScrollTrigger.config({ ignoreMobileResize: true });
		measure();
		tl = build(true);
		tl.eventCallback('onUpdate', render);

		st = ScrollTrigger.create({
			trigger: stage,
			start: 'top top',
			end: function () { return '+=' + Math.round(LAST * window.innerHeight * 0.9); },
			pin: stage,
			pinSpacing: true,
			anticipatePin: 1,
			scrub: 0.45,
			animation: tl,
			invalidateOnRefresh: true,
			snap: {
				snapTo: 'labels',
				inertia: false,
				delay: 0.08,
				duration: { min: 0.25, max: 0.6 },
				ease: 'power1.inOut'
			}
		});

		ScrollTrigger.addEventListener('refreshInit', measure);
		ScrollTrigger.addEventListener('refresh', function () {
			measureLabels();
			render();
		});

		render();

		/* Opening: the flats light up one by one (only when the page starts at the top). */
		if (window.scrollY < 10) {
			gsap.from(el.lit, { opacity: 0, duration: 0.7, stagger: 0.18, delay: 0.25, ease: 'power1.out' });
		}
	}

	function goTo(i) {
		i = clamp(i, 0, LAST);
		if (!st) {
			steps[i].scrollIntoView({ block: 'start' });
			return;
		}
		var y = st.labelToScroll('s' + i);
		var span = Math.abs(i - (current < 0 ? 0 : current));
		gsap.to(window, {
			scrollTo: { y: y, autoKill: true },
			duration: Math.min(1.5, 0.45 + span * 0.2),
			ease: 'power2.inOut',
			overwrite: 'auto'
		});
	}

	function inStory() {
		if (!st) {
			return false;
		}
		var y = window.scrollY;
		return y >= st.start - 2 && y <= st.end + 2;
	}

	function onKey(e) {
		if (e.defaultPrevented || e.altKey || e.ctrlKey || e.metaKey || !inStory()) {
			return;
		}
		var t = e.target;
		var tag = t && t.tagName;
		if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || tag === 'BUTTON' || (t && t.isContentEditable)) {
			return;
		}
		var k = e.key;
		var dir = 0;
		if (k === 'ArrowDown' || k === 'PageDown' || (k === ' ' && !e.shiftKey)) {
			dir = 1;
		} else if (k === 'ArrowUp' || k === 'PageUp' || (k === ' ' && e.shiftKey)) {
			dir = -1;
		} else if (k === 'ArrowRight' && t && t.hasAttribute && t.hasAttribute('data-tb-goto')) {
			dir = 1;
		} else if (k === 'ArrowLeft' && t && t.hasAttribute && t.hasAttribute('data-tb-goto')) {
			dir = -1;
		}
		if (!dir) {
			return;
		}
		var base = current < 0 ? 0 : current;
		var next = base + dir;
		/* At either end, let the page scroll on normally (out of the story). */
		if (next < 0 || next > LAST) {
			return;
		}
		e.preventDefault();
		goTo(next);
		if (t && t.hasAttribute && t.hasAttribute('data-tb-goto') && links[next]) {
			links[next].focus({ preventScroll: true });
		}
	}

	/* ---------- Reduced motion: cut between states as each sheet is read ---------- */

	function initStatic() {
		measure();
		tl = build(false);
		tl.progress(0);
		var active = 0;
		var seekTo = function (i) {
			active = i;
			tl.seek('s' + i, true);
			render();
		};
		measureLabels();
		seekTo(0);

		if ('IntersectionObserver' in window) {
			var io = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						seekTo(steps.indexOf(entry.target));
					}
				});
			}, { rootMargin: '-45% 0px -50% 0px' });
			steps.forEach(function (s) { io.observe(s); });
		}

		var raf = 0;
		window.addEventListener('resize', function () {
			cancelAnimationFrame(raf);
			raf = requestAnimationFrame(function () {
				measure();
				tl.invalidate();
				seekTo(active);
			});
		});
	}

	/* ---------- Boot ---------- */

	links.forEach(function (a) {
		a.addEventListener('click', function (e) {
			if (!st) {
				return; /* Reduced motion / static: the anchor jump is the right behaviour. */
			}
			e.preventDefault();
			goTo(parseInt(a.getAttribute('data-tb-goto'), 10));
		});
	});

	var start = function () {
		if (live) {
			initLive();
			document.addEventListener('keydown', onKey);
		} else {
			initStatic();
		}
		measureLabels();
		placeCallouts();
		/* Read-only hook for the browser tests. */
		window.tuberoStory = {
			live: live,
			last: LAST,
			time: function () { return tl.time(); },
			current: function () { return current; },
			scrollFor: function (i) { return st ? st.labelToScroll('s' + i) : null; },
			range: function () { return st ? [st.start, st.end] : null; },
			goTo: function (i) { goTo(i); },
			seek: function (t) { tl.time(t); render(); }
		};
	};

	/* Wait for fonts so headings and callout widths are measured correctly. */
	if (document.fonts && document.fonts.ready) {
		document.fonts.ready.then(start, start);
	} else {
		start();
	}
})();
