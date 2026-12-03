/*
 * Tubero homepage sections: tabs, before/after sliders, the estimator, the
 * request form and the one-time reveals. Without this script every project,
 * review and price group is listed in full and the form validates on the
 * server; nothing is hidden that needs JS to show again.
 */
(function () {
	'use strict';

	var html = document.documentElement;
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
	var $$ = function (sel, root) {
		return Array.prototype.slice.call((root || document).querySelectorAll(sel));
	};

	/* ---------- Reveal once, on first view (motion only) ---------- */

	if (!reduce.matches && 'IntersectionObserver' in window) {
		var revealed = $$('[data-tb-reveal], [data-tb-night]');
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-in');
					io.unobserve(entry.target);
				}
			});
		}, { rootMargin: '0px 0px -8% 0px' });
		/* Anything already above the fold stays visible: no flash on load or on a reload half way down. */
		revealed.forEach(function (el) {
			if (el.getBoundingClientRect().top < window.innerHeight) {
				el.classList.add('is-in');
			} else {
				io.observe(el);
			}
		});
		html.classList.add('tb-reveal');
	}

	/* ---------- Tabs (projects, reviews, price groups) ---------- */

	function initTabs(list) {
		var tabs = $$('[role="tab"]', list);
		var panels = tabs.map(function (t) {
			return document.getElementById(t.getAttribute('aria-controls'));
		});
		var vertical = list.getAttribute('aria-orientation') === 'vertical';

		panels.forEach(function (p, i) {
			p.setAttribute('role', 'tabpanel');
			p.setAttribute('aria-labelledby', tabs[i].id);
			if (!p.querySelector('a, button, input, select, textarea')) {
				p.tabIndex = 0;
			}
		});

		function reveal(tab) {
			/* Keep the chosen tab in view inside a swiping row, without moving the page. */
			if (list.scrollWidth <= list.clientWidth) {
				return;
			}
			var pad = parseFloat(getComputedStyle(list).paddingLeft) || 0;
			var left = tab.offsetLeft - list.offsetLeft;
			if (left < list.scrollLeft || left + tab.offsetWidth > list.scrollLeft + list.clientWidth) {
				list.scrollTo({ left: Math.max(0, left - pad), behavior: reduce.matches ? 'auto' : 'smooth' });
			}
		}

		function select(i, focus) {
			tabs.forEach(function (t, j) {
				var on = j === i;
				t.setAttribute('aria-selected', on ? 'true' : 'false');
				t.tabIndex = on ? 0 : -1;
				panels[j].hidden = !on;
			});
			if (focus) {
				tabs[i].focus();
			}
			reveal(tabs[i]);
			list.dispatchEvent(new CustomEvent('tb:tab', { detail: { index: i, tab: tabs[i] } }));
		}

		tabs.forEach(function (t, i) {
			t.addEventListener('click', function () {
				select(i, false);
			});
			t.addEventListener('keydown', function (e) {
				var next = null;
				var fwd = vertical ? 'ArrowDown' : 'ArrowRight';
				var back = vertical ? 'ArrowUp' : 'ArrowLeft';
				if (e.key === fwd || (!vertical && e.key === 'ArrowDown') || (vertical && e.key === 'ArrowRight')) {
					next = (i + 1) % tabs.length;
				} else if (e.key === back || (!vertical && e.key === 'ArrowUp') || (vertical && e.key === 'ArrowLeft')) {
					next = (i - 1 + tabs.length) % tabs.length;
				} else if (e.key === 'Home') {
					next = 0;
				} else if (e.key === 'End') {
					next = tabs.length - 1;
				}
				if (next !== null) {
					e.preventDefault();
					select(next, true);
				}
			});
		});

		var start = tabs.findIndex(function (t) {
			return t.getAttribute('aria-selected') === 'true';
		});
		select(start < 0 ? 0 : start, false);
		list.tbSelect = select;
		list.tbTabs = tabs;
	}

	$$('[data-tb-tabs]').forEach(initTabs);

	/* ---------- Before / after sliders ---------- */

	$$('[data-tb-compare]').forEach(function (box) {
		var range = box.querySelector('[data-tb-range]');
		if (!range) {
			return;
		}
		box.classList.add('is-live');
		var set = function (v) {
			v = Math.max(0, Math.min(100, v));
			range.value = String(Math.round(v));
			box.style.setProperty('--pos', v + '%');
		};
		var fromX = function (x) {
			var r = box.getBoundingClientRect();
			set(((x - r.left) / r.width) * 100);
		};
		var dragging = false;
		range.addEventListener('input', function () {
			set(parseFloat(range.value));
		});
		range.addEventListener('pointerdown', function (e) {
			dragging = true;
			e.preventDefault();
			range.focus({ preventScroll: true });
			if (range.setPointerCapture) {
				range.setPointerCapture(e.pointerId);
			}
			fromX(e.clientX);
		});
		range.addEventListener('pointermove', function (e) {
			if (dragging) {
				fromX(e.clientX);
			}
		});
		var stop = function () {
			dragging = false;
		};
		range.addEventListener('pointerup', stop);
		range.addEventListener('pointercancel', stop);
		set(parseFloat(range.value) || 50);
	});

	/* ---------- Links that act on other sections ---------- */

	var jobSelect = document.getElementById('tb-f-job');
	var pricesTabs = document.querySelector('[data-tb-tabs="prices"]');

	document.addEventListener('click', function (e) {
		var a = e.target.closest ? e.target.closest('a') : null;
		if (!a) {
			return;
		}
		/* Booking links pre-select the job in the request form (the link still scrolls there). */
		var job = a.getAttribute('data-tb-job');
		if (job && jobSelect && jobSelect.querySelector('option[value="' + job + '"]')) {
			jobSelect.value = job;
			jobSelect.dispatchEvent(new Event('change', { bubbles: true }));
		}
		/* "Prices" on a service row opens that group. */
		var key = a.getAttribute('data-tb-show-prices');
		if (key && pricesTabs && pricesTabs.tbTabs) {
			var idx = pricesTabs.tbTabs.findIndex(function (t) {
				return t.getAttribute('data-tb-key') === key;
			});
			if (idx >= 0) {
				pricesTabs.tbSelect(idx, false);
			}
		}
		/* "See it on sheet P–0x" goes back up to that state of the story. */
		var sheet = a.getAttribute('data-tb-sheet');
		if (sheet !== null && window.tuberoStory && typeof window.tuberoStory.goTo === 'function') {
			e.preventDefault();
			window.tuberoStory.goTo(parseInt(sheet, 10));
		}
	});

	/* ---------- Estimator ---------- */

	var est = document.querySelector('[data-tb-est]');
	if (est) {
		var estJob = est.querySelector('[data-tb-est-job]');
		var estOut = est.querySelector('[data-tb-est-out]');
		var estBook = est.querySelector('[data-tb-job]');
		var money = function (n) {
			return '$' + Math.round(n).toLocaleString('en-US');
		};
		var round5 = function (n) {
			return Math.round(n / 5) * 5;
		};
		var calc = function () {
			var opt = estJob.options[estJob.selectedIndex];
			var b = est.querySelector('input[name="tb_est_building"]:checked');
			var w = est.querySelector('input[name="tb_est_when"]:checked');
			var m = b ? parseFloat(b.getAttribute('data-m')) : 1;
			var fee = w ? parseInt(w.getAttribute('data-fee'), 10) : 0;
			var lo = parseInt(opt.getAttribute('data-lo'), 10);
			var hi = parseInt(opt.getAttribute('data-hi'), 10);
			/* Fixed-price jobs do not change with the building. */
			var text = hi ? money(round5(lo * m) + fee) + '–' + money(round5(hi * m) + fee) : money(lo + fee);
			estOut.textContent = text;
			if (estBook) {
				estBook.setAttribute('data-tb-job', opt.getAttribute('data-cat'));
			}
		};
		est.addEventListener('change', calc);
		est.addEventListener('submit', function (e) {
			e.preventDefault();
		});
		if (pricesTabs) {
			pricesTabs.addEventListener('tb:tab', function (e) {
				var key = e.detail.tab.getAttribute('data-tb-key');
				var current = estJob.options[estJob.selectedIndex];
				if (current && current.getAttribute('data-cat') !== key) {
					var first = estJob.querySelector('option[data-cat="' + key + '"]');
					if (first) {
						estJob.value = first.value;
						calc();
					}
				}
			});
		}
		calc();
	}

	/* ---------- Request form ---------- */

	var form = document.querySelector('[data-tb-form]');
	if (!form) {
		return;
	}
	var msgs = {};
	try {
		msgs = JSON.parse(form.getAttribute('data-tb-messages') || '{}');
	} catch (err) {
		msgs = {};
	}
	var demo = form.getAttribute('data-demo') === '1';
	var summaryBox = form.querySelector('[data-tb-errors]');
	var demoDone = document.querySelector('[data-tb-demo-done]');
	var emergencyNote = form.querySelector('[data-tb-emergency-note]');
	var attempted = false;

	var fields = {
		name: function () {
			return form.elements.tb_name.value.trim().length >= 2;
		},
		phone: function () {
			var d = form.elements.tb_phone.value.replace(/\D/g, '');
			return d.length >= 10 && d.length <= 11;
		},
		email: function () {
			var v = form.elements.tb_email.value.trim();
			return v === '' || /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v);
		},
		zip: function () {
			return /^\d{5}$/.test(form.elements.tb_zip.value.trim());
		},
		job: function () {
			return form.elements.tb_job.value !== '';
		},
		urgency: function () {
			return !!form.querySelector('input[name="tb_urgency"]:checked');
		},
		message: function () {
			return form.elements.tb_message.value.length <= 2000;
		}
	};
	var targets = {
		name: 'tb-f-name',
		phone: 'tb-f-phone',
		email: 'tb-f-email',
		zip: 'tb-f-zip',
		job: 'tb-f-job',
		urgency: 'tb-f-urgency',
		message: 'tb-f-message'
	};

	function check(key) {
		var ok = fields[key]();
		var el = document.getElementById(targets[key]);
		var slot = form.querySelector('[data-tb-error="' + key + '"]');
		if (ok) {
			el.removeAttribute('aria-invalid');
			slot.textContent = '';
		} else {
			el.setAttribute('aria-invalid', 'true');
			slot.textContent = msgs[key] || '';
		}
		return ok;
	}

	function showSummary(bad) {
		summaryBox.textContent = '';
		if (!bad.length) {
			summaryBox.hidden = true;
			return;
		}
		var p = document.createElement('p');
		p.textContent = msgs.summary || '';
		var ul = document.createElement('ul');
		bad.forEach(function (key) {
			var li = document.createElement('li');
			var a = document.createElement('a');
			a.href = '#' + targets[key];
			a.textContent = msgs[key] || key;
			a.addEventListener('click', function (e) {
				e.preventDefault();
				var el = document.getElementById(targets[key]);
				var focusable = el.matches('input, select, textarea') ? el : el.querySelector('input');
				el.scrollIntoView({ block: 'center', behavior: reduce.matches ? 'auto' : 'smooth' });
				(focusable || el).focus({ preventScroll: true });
			});
			li.appendChild(a);
			ul.appendChild(li);
		});
		summaryBox.appendChild(p);
		summaryBox.appendChild(ul);
		summaryBox.hidden = false;
	}

	/* Validate a field when you leave it with something typed, and keep checking it once it has been marked wrong. */
	Object.keys(targets).forEach(function (key) {
		var el = document.getElementById(targets[key]);
		var on = el.matches('input, select, textarea') ? [el] : $$('input', el);
		on.forEach(function (input) {
			input.addEventListener('blur', function () {
				if (attempted || (input.value && input.type !== 'radio')) {
					check(key);
				}
			});
			input.addEventListener(input.tagName === 'SELECT' || input.type === 'radio' ? 'change' : 'input', function () {
				if (attempted || el.getAttribute('aria-invalid') === 'true') {
					check(key);
					if (attempted) {
						showSummary(Object.keys(fields).filter(function (k) {
							return !fields[k]();
						}));
					}
				}
			});
		});
	});

	form.elements.tb_job.addEventListener('change', function () {
		if (emergencyNote) {
			emergencyNote.hidden = form.elements.tb_job.value !== 'emergency';
		}
	});
	if (emergencyNote) {
		emergencyNote.hidden = form.elements.tb_job.value !== 'emergency';
	}

	function labelOf(input) {
		var span = input.parentNode.querySelector('span');
		return span ? span.textContent : input.value;
	}

	function fillSummary() {
		var dl = demoDone.querySelector('[data-tb-summary]');
		dl.textContent = '';
		var add = function (term, value) {
			var dt = document.createElement('dt');
			var dd = document.createElement('dd');
			dt.textContent = term;
			dd.textContent = value || '—';
			dl.appendChild(dt);
			dl.appendChild(dd);
		};
		var el = form.elements;
		var windows = $$('input[name="tb_windows[]"]:checked', form).map(labelOf).join(', ');
		var urgency = form.querySelector('input[name="tb_urgency"]:checked');
		add(form.querySelector('label[for="tb-f-name"]').textContent, el.tb_name.value.trim());
		add(form.querySelector('label[for="tb-f-phone"]').textContent, el.tb_phone.value.trim());
		add(form.querySelector('label[for="tb-f-email"]').firstChild.textContent.trim(), el.tb_email.value.trim());
		add(form.querySelector('label[for="tb-f-zip"]').textContent, el.tb_zip.value.trim());
		add(form.querySelector('label[for="tb-f-job"]').textContent, el.tb_job.options[el.tb_job.selectedIndex].text);
		add(document.getElementById('tb-urgency-label').textContent, urgency ? labelOf(urgency) : '');
		add(document.getElementById('tb-windows-label').firstChild.textContent.trim(), windows);
		if (el.tb_building.value) {
			add(form.querySelector('label[for="tb-f-building"]').textContent, el.tb_building.options[el.tb_building.selectedIndex].text);
		}
		if (el.tb_access.value.trim()) {
			add(form.querySelector('label[for="tb-f-access"]').textContent, el.tb_access.value.trim());
		}
		add(form.querySelector('label[for="tb-f-message"]').firstChild.textContent.trim(), el.tb_message.value.trim());
	}

	form.addEventListener('submit', function (e) {
		attempted = true;
		var bad = Object.keys(fields).filter(function (k) {
			return !check(k);
		});
		if (bad.length) {
			e.preventDefault();
			showSummary(bad);
			summaryBox.focus({ preventScroll: true });
			summaryBox.scrollIntoView({ block: 'center', behavior: reduce.matches ? 'auto' : 'smooth' });
			return;
		}
		showSummary([]);
		if (demo) {
			/* Demo: nothing leaves the browser. Show what would have been sent. */
			e.preventDefault();
			fillSummary();
			form.hidden = true;
			demoDone.hidden = false;
			demoDone.focus({ preventScroll: true });
			demoDone.scrollIntoView({ block: 'start', behavior: reduce.matches ? 'auto' : 'smooth' });
			return;
		}
		var submit = form.querySelector('[type="submit"]');
		if (submit) {
			submit.disabled = true;
		}
	});

	var again = document.querySelector('[data-tb-again]');
	if (again) {
		again.addEventListener('click', function () {
			demoDone.hidden = true;
			form.hidden = false;
			form.elements.tb_name.focus();
		});
	}

	/* A server-side result (no-JS fallback or real send) takes focus so it is announced. */
	var done = document.querySelector('[data-tb-done]');
	if (done) {
		done.focus({ preventScroll: true });
	}
	if (summaryBox && !summaryBox.hidden) {
		attempted = true;
		summaryBox.focus({ preventScroll: true });
	}
})();
