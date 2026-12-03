// Browser tests for the signature story (Phases 2–3).
import { test, expect } from '@playwright/test';

const pad = (n) => String(n).padStart(2, '0');

let errors = [];
test.beforeEach(async ({ page }) => {
	errors = [];
	page.on('console', (m) => { if (m.type() === 'error' || m.type() === 'warning') errors.push(m.text()); });
	page.on('pageerror', (e) => errors.push(e.message));
});
test.afterEach(async () => {
	expect(errors, 'console errors/warnings').toEqual([]);
});

async function open(page) {
	await page.goto('/', { waitUntil: 'networkidle' });
	await page.waitForFunction(() => window.tuberoStory && typeof window.tuberoStory.time === 'function');
}

/* Wait until the page has stopped scrolling and the scrubbed timeline has caught up. */
async function settle(page) {
	await page.waitForFunction(() => {
		const s = window.tuberoStory;
		const now = { y: window.scrollY, t: s.time() };
		const prev = window.__tbPrev;
		window.__tbPrev = now;
		if (!prev) return false;
		const still = prev.y === now.y && Math.abs(prev.t - now.t) < 0.0005;
		window.__tbStill = still ? (window.__tbStill || 0) + 1 : 0;
		return window.__tbStill >= 4;
	}, null, { polling: 120, timeout: 15000 });
	await page.evaluate(() => { window.__tbPrev = null; window.__tbStill = 0; });
}

async function state(page) {
	return page.evaluate(() => {
		const s = window.tuberoStory;
		const steps = [...document.querySelectorAll('.tb-step')];
		const visible = steps
			.map((el, i) => (getComputedStyle(el).visibility === 'visible' ? i : -1))
			.filter((i) => i >= 0);
		const rail = [...document.querySelectorAll('[data-tb-goto]')].findIndex((a) => a.getAttribute('aria-current') === 'step');
		return {
			t: s.time(),
			cur: s.current(),
			visible,
			rail,
			roll: parseFloat(getComputedStyle(document.querySelector('.tb-sheethead')).getPropertyValue('--t') || 'NaN'),
			now: document.querySelector('[data-tb-now-num]').textContent.trim(),
			// How far any visible line of the current sheet runs past the bottom of its panel.
			spill: (() => {
				const el = steps[s.current()];
				if (!el) return 0;
				const floor = el.getBoundingClientRect().bottom;
				const boxes = [...el.querySelectorAll('h1, h2, p, a, span')].filter((c) => c.getClientRects().length && getComputedStyle(c).visibility === 'visible' && !c.closest('.tb-step__notes'));
				return Math.max(0, ...boxes.map((c) => c.getBoundingClientRect().bottom - floor));
			})(),
			viewBox: document.querySelector('.tb-draw').getAttribute('viewBox'),
		};
	});
}

/* Text, rail, title block and drawing all agree, and we rest exactly on a state. */
async function expectSynced(page, expected) {
	const s = await state(page);
	const nearest = Math.round(s.t);
	expect(Math.abs(s.t - nearest), `rest on a state (t=${s.t})`).toBeLessThan(0.01);
	expect(s.cur).toBe(nearest);
	if (expected !== undefined) expect(s.cur).toBe(expected);
	expect(s.visible).toEqual([s.cur]);
	expect(s.rail).toBe(s.cur);
	if (!Number.isNaN(s.roll)) expect(Math.abs(s.roll - s.cur), 'sheet header roll').toBeLessThan(0.01);
	expect(s.now).toBe(pad(s.cur));
	expect(s.spill, 'sheet copy fits its panel').toBeLessThanOrEqual(1);
	return s;
}

async function scrollTo(page, y) {
	await page.evaluate((y) => window.scrollTo(0, y), y);
}

async function noOverflow(page) {
	const o = await page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth);
	expect(o, 'horizontal overflow').toBe(0);
}

test('opening: one h1, story pinned, no overflow', async ({ page }) => {
	await open(page);
	await expect(page.locator('h1')).toHaveCount(1);
	await expect(page.locator('h1')).toBeVisible();
	expect(await page.evaluate(() => document.documentElement.classList.contains('tb-motion'))).toBe(true);
	await expect(page.locator('.pin-spacer')).toHaveCount(1);
	await expectSynced(page, 0);
	await noOverflow(page);
});

test('every state is reached by scrolling, and snaps to the nearest one', async ({ page }) => {
	await open(page);
	const last = await page.evaluate(() => window.tuberoStory.last);
	const viewBoxes = new Set();
	for (let i = 0; i <= last; i++) {
		const y = await page.evaluate((i) => window.tuberoStory.scrollFor(i), i);
		const next = i < last ? await page.evaluate((i) => window.tuberoStory.scrollFor(i + 1), i) : y;
		// Stop 30% of the way towards the next state: snapping must bring us back to i.
		await scrollTo(page, Math.round(y + (next - y) * 0.3));
		await settle(page);
		const s = await expectSynced(page, i);
		viewBoxes.add(s.viewBox);
		await noOverflow(page);
	}
	expect(viewBoxes.size, 'each state has its own camera').toBe(last + 1);
});

test('fast flicks never leave the story between states', async ({ page }, info) => {
	await open(page);
	const mobile = info.project.name === 'mobile';
	const flick = async (dy) => {
		for (let k = 0; k < 6; k++) {
			if (mobile) await page.evaluate((dy) => window.scrollBy(0, dy), dy / 2);
			else await page.mouse.wheel(0, dy);
			await page.waitForTimeout(25);
		}
	};
	await page.mouse.move(700, 400);
	for (const dy of [900, 1400, -700, 2200, -2600, 600]) {
		await flick(dy);
		await settle(page);
		const [start, end] = await page.evaluate(() => window.tuberoStory.range());
		const y = await page.evaluate(() => window.scrollY);
		if (y >= start && y <= end) await expectSynced(page);
	}
});

test('reverse scrolling walks back through every state', async ({ page }) => {
	await open(page);
	const last = await page.evaluate(() => window.tuberoStory.last);
	await scrollTo(page, await page.evaluate((l) => window.tuberoStory.scrollFor(l), last));
	await settle(page);
	await expectSynced(page, last);
	for (let i = last - 1; i >= 0; i--) {
		const y = await page.evaluate((i) => window.tuberoStory.scrollFor(i), i);
		const after = await page.evaluate((i) => window.tuberoStory.scrollFor(i + 1), i);
		await scrollTo(page, Math.round(y + (after - y) * 0.35));
		await settle(page);
		await expectSynced(page, i);
	}
});

test('scrolling past the end releases the pin and comes back cleanly', async ({ page }) => {
	await open(page);
	await scrollTo(page, await page.evaluate(() => document.documentElement.scrollHeight));
	await page.waitForTimeout(800);
	await expect(page.locator('.tb-footer')).toBeInViewport();
	const stage = await page.evaluate(() => {
		const el = document.querySelector('.tb-story__stage');
		return { position: getComputedStyle(el).position, top: el.getBoundingClientRect().top };
	});
	expect(stage.position, 'pin released').not.toBe('fixed');
	expect(stage.top, 'stage has scrolled away').toBeLessThan(0);
	const s = await state(page);
	expect(s.cur).toBe(await page.evaluate(() => window.tuberoStory.last));
	await noOverflow(page);
	await scrollTo(page, 0);
	await settle(page);
	await expectSynced(page, 0);
});

test('rail jumps and keyboard steps between states', async ({ page }) => {
	await open(page);
	await page.locator('[data-tb-goto="3"]').click();
	await settle(page);
	await expectSynced(page, 3);
	await page.locator('[data-tb-goto="1"]').click();
	await settle(page);
	await expectSynced(page, 1);

	await page.locator('body').click({ position: { x: 5, y: 300 } }).catch(() => {});
	await page.keyboard.press('ArrowDown');
	await settle(page);
	await expectSynced(page, 2);
	await page.keyboard.press('PageDown');
	await settle(page);
	await expectSynced(page, 3);
	await page.keyboard.press('ArrowUp');
	await settle(page);
	await expectSynced(page, 2);

	await page.locator('[data-tb-goto="2"]').focus();
	await page.keyboard.press('ArrowRight');
	await settle(page);
	await expectSynced(page, 3);
	await expect(page.locator('[data-tb-goto="3"]')).toBeFocused();
});

test('reduced motion: static, readable sequence that still follows the text', async ({ browser }, info) => {
	const ctx = await browser.newContext({ ...info.project.use, reducedMotion: 'reduce' });
	const page = await ctx.newPage();
	const errs = [];
	page.on('pageerror', (e) => errs.push(e.message));
	page.on('console', (m) => { if (m.type() === 'error') errs.push(m.text()); });
	await page.goto('/', { waitUntil: 'networkidle' });
	await page.waitForFunction(() => window.tuberoStory && typeof window.tuberoStory.time === 'function');
	expect(await page.evaluate(() => document.documentElement.classList.contains('tb-motion'))).toBe(false);
	await expect(page.locator('.pin-spacer')).toHaveCount(0);
	const steps = page.locator('.tb-step');
	const n = await steps.count();
	for (let i = 0; i < n; i++) await expect(steps.nth(i)).toBeVisible();
	await steps.nth(3).scrollIntoViewIfNeeded();
	await page.evaluate(() => window.scrollBy(0, 1));
	await page.waitForFunction(() => window.tuberoStory.current() === 3);
	await noOverflow(page);
	await page.screenshot({ path: `screenshots/phase2/${info.project.name}-reduced-motion.png` });
	expect(errs).toEqual([]);
	await ctx.close();
});

test('no JavaScript: everything is readable', async ({ browser }, info) => {
	const ctx = await browser.newContext({ ...info.project.use, javaScriptEnabled: false });
	const page = await ctx.newPage();
	await page.goto('/', { waitUntil: 'load' });
	expect(await page.evaluate(() => document.documentElement.className)).toContain('no-js');
	await expect(page.locator('h1')).toBeVisible();
	const steps = page.locator('.tb-step');
	for (let i = 0; i < (await steps.count()); i++) {
		await expect(steps.nth(i).locator('.tb-step__title')).toBeVisible();
	}
	await expect(page.locator('.tb-step__notes').first()).toBeVisible();
	await noOverflow(page);
	await page.screenshot({ path: `screenshots/phase2/${info.project.name}-no-js.png`, fullPage: true });
	await ctx.close();
});
