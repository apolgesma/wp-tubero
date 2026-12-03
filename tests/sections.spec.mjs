// Browser tests for the homepage sections (Phase 4): every interaction, at each viewport,
// plus no-JS (server-side form) and reduced motion.
import { test, expect } from '@playwright/test';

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

async function still(page) {
	await page.waitForFunction(() => {
		const y = window.scrollY;
		const prev = window.__tbY;
		window.__tbY = y;
		window.__tbN = prev === y ? (window.__tbN || 0) + 1 : 0;
		return window.__tbN >= 4;
	}, null, { polling: 100, timeout: 15000 });
	await page.evaluate(() => { window.__tbY = null; window.__tbN = 0; });
}

/* Section top sits just under the fixed header. */
async function expectAtSection(page, id) {
	const r = await page.evaluate((id) => {
		const h = document.querySelector('[data-tb-header]').offsetHeight;
		return Math.round(document.getElementById(id).getBoundingClientRect().top - h);
	}, id);
	expect(Math.abs(r), `#${id} under the header (off by ${r}px)`).toBeLessThanOrEqual(2);
}

test('page structure: unique ids, one h1, accent only on booking buttons, no overflow', async ({ page }) => {
	await open(page);
	const dupes = await page.evaluate(() => {
		const seen = {};
		document.querySelectorAll('[id]').forEach((el) => { seen[el.id] = (seen[el.id] || 0) + 1; });
		return Object.keys(seen).filter((k) => seen[k] > 1);
	});
	expect(dupes).toEqual([]);
	await expect(page.locator('h1')).toHaveCount(1);
	const accentMisuse = await page.evaluate(() => {
		const bad = [];
		document.querySelectorAll('body *').forEach((el) => {
			const cs = getComputedStyle(el);
			if ((cs.backgroundColor === 'rgb(232, 80, 30)' || cs.color === 'rgb(232, 80, 30)') && !el.closest('.tb-btn--book')) bad.push(el.className || el.tagName);
		});
		return bad;
	});
	expect(accentMisuse, 'accent colour reserved for booking').toEqual([]);
	// Every in-page link points at something that exists.
	const broken = await page.evaluate(() => [...document.querySelectorAll('a[href^="#"]')].map((a) => a.getAttribute('href')).filter((h) => h.length > 1 && !document.getElementById(h.slice(1))));
	expect(broken).toEqual([]);
	expect(await page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth)).toBe(0);
});

test('navigation: header links or the mobile menu reach each section under the header', async ({ page }, info) => {
	await open(page);
	if (info.project.name === 'mobile') {
		const btn = page.locator('[data-tb-menu-btn]');
		await expect(btn).toBeVisible();
		await btn.click();
		await expect(btn).toHaveAttribute('aria-expanded', 'true');
		await expect(page.locator('.tb-menu')).toBeVisible();
		await expect(page.locator('.tb-menu__link').first()).toBeFocused();
		await page.keyboard.press('Escape');
		await expect(btn).toHaveAttribute('aria-expanded', 'false');
		await expect(btn).toBeFocused();
		await expect(page.locator('.tb-menu')).toBeHidden();
		await btn.click();
		await page.locator('.tb-menu__link[data-tb-spy="prices"]').click();
		await expect(btn).toHaveAttribute('aria-expanded', 'false');
		await still(page);
		await expectAtSection(page, 'prices');
		// A closed sheet never catches taps.
		expect(await page.locator('.tb-menu').evaluate((el) => getComputedStyle(el).pointerEvents)).toBe('none');
	} else {
		await expect(page.locator('[data-tb-menu-btn]')).toBeHidden();
		for (const id of ['prices', 'faq', 'services']) {
			await page.locator(`.tb-nav__link[data-tb-spy="${id}"]`).click();
			await still(page);
			await expectAtSection(page, id);
			await expect(page.locator(`.tb-nav__link[data-tb-spy="${id}"]`)).toHaveClass(/is-current/);
		}
	}
});

test('services: rows open one at a time and link to booking, prices and the drawing', async ({ page }) => {
	await open(page);
	const rows = page.locator('.tb-svcrow');
	await rows.nth(0).locator('summary').scrollIntoViewIfNeeded();
	await rows.nth(0).locator('summary').click();
	await expect(rows.nth(0)).toHaveAttribute('open', '');
	await rows.nth(2).locator('summary').click();
	await expect(rows.nth(2)).toHaveAttribute('open', '');
	await expect(rows.nth(0)).not.toHaveAttribute('open', '');

	// "Prices" opens the matching price group.
	await rows.nth(2).locator('[data-tb-show-prices]').click();
	await still(page);
	await expectAtSection(page, 'prices');
	await expect(page.locator('#tb-prices-tab-flood')).toHaveAttribute('aria-selected', 'true');
	await expect(page.locator('#tb-prices-flood')).toBeVisible();

	// "Book" pre-selects the job in the form.
	await page.locator('#services').scrollIntoViewIfNeeded();
	await rows.nth(1).locator('summary').click();
	await rows.nth(1).locator('.tb-svcrow__go').click();
	await still(page);
	await expectAtSection(page, 'book');
	await expect(page.locator('#tb-f-job')).toHaveValue('water-heater');

	// "See it on sheet P–03" goes back up to that state of the story.
	await page.locator('#services').scrollIntoViewIfNeeded();
	if (!(await rows.nth(1).evaluate((d) => d.open))) await rows.nth(1).locator('summary').click();
	await expect(rows.nth(1)).toHaveAttribute('open', '');
	await rows.nth(1).locator('[data-tb-sheet]').click();
	await still(page);
	await page.waitForFunction(() => window.tuberoStory.current() === 3, null, { timeout: 8000 });
});

test('projects: tabs switch by click and arrow keys; the slider moves by keyboard and drag', async ({ page }) => {
	await open(page);
	const tabs = page.locator('[data-tb-tabs="work"] [role="tab"]');
	await tabs.nth(0).scrollIntoViewIfNeeded();
	await expect(page.locator('#tb-proj-lead')).toBeVisible();
	await expect(page.locator('#tb-proj-flood')).toBeHidden();
	await tabs.nth(1).click();
	await expect(page.locator('#tb-proj-flood')).toBeVisible();
	await expect(page.locator('#tb-proj-lead')).toBeHidden();
	await tabs.nth(1).focus();
	await page.keyboard.press('ArrowRight');
	await expect(tabs.nth(2)).toBeFocused();
	await expect(tabs.nth(2)).toHaveAttribute('aria-selected', 'true');
	await expect(page.locator('#tb-proj-stack')).toBeVisible();

	const box = page.locator('#tb-proj-stack [data-tb-compare]');
	const pos = () => box.evaluate((el) => parseFloat(el.style.getPropertyValue('--pos')));
	await expect(box).toHaveClass(/is-live/);
	await box.locator('[data-tb-range]').focus();
	await page.keyboard.press('ArrowRight');
	await page.keyboard.press('ArrowRight');
	expect(await pos()).toBe(52);
	const r = await box.boundingBox();
	await page.mouse.move(r.x + r.width * 0.5, r.y + r.height / 2);
	await page.mouse.down();
	await page.mouse.move(r.x + r.width * 0.2, r.y + r.height / 2, { steps: 5 });
	await page.mouse.up();
	expect(Math.abs((await pos()) - 20)).toBeLessThan(2);
});

test('reviews: picking a reviewer shows only that quote', async ({ page }) => {
	await open(page);
	const who = page.locator('[data-tb-tabs="reviews"] [role="tab"]');
	await who.nth(0).scrollIntoViewIfNeeded();
	await expect(page.locator('#tb-review-0')).toBeVisible();
	await who.nth(2).click();
	await expect(page.locator('#tb-review-2')).toBeVisible();
	await expect(page.locator('#tb-review-0')).toBeHidden();
	await expect(page.locator('#tb-review-2')).toContainText('vanity');
	await expect(page.locator('#tb-review-2')).toContainText('Sample review');
});

test('prices: groups switch, and the estimator follows the numbers in the price list', async ({ page }) => {
	await open(page);
	await page.locator('#prices').scrollIntoViewIfNeeded();
	await page.locator('#tb-prices-tab-flood').click();
	await expect(page.locator('#tb-prices-flood')).toBeVisible();
	await expect(page.locator('#tb-prices-drain')).toBeHidden();
	// Picking a group moves the estimator to that group's first job.
	await expect(page.locator('#tb-est-job')).toHaveValue('flood:0');
	const out = page.locator('[data-tb-est-out]');
	await expect(out).toHaveText('$2,450–$3,400');
	await page.locator('.tb-est .tb-chip', { hasText: 'Greystone' }).click();
	await page.locator('.tb-est .tb-chip', { hasText: 'After hours' }).click();
	await expect(out).toHaveText('$3,135–$4,275');
	// Fixed prices ignore the building, but not the timing.
	await page.locator('#tb-est-job').selectOption('service-line:0');
	await expect(out).toHaveText('$384');
	await page.locator('.tb-est__book').click();
	await still(page);
	await expect(page.locator('#tb-f-job')).toHaveValue('service-line');
});

test('request form: accessible errors, then a demo confirmation that sends nothing', async ({ page }) => {
	await open(page);
	const posts = [];
	page.on('request', (r) => { if (r.method() === 'POST') posts.push(r.url()); });
	await page.locator('#book').scrollIntoViewIfNeeded();
	await expect(page.locator('.tb-form__demo')).toContainText('nothing is sent or stored');

	await page.locator('.tb-form__submit').click();
	const summary = page.locator('[data-tb-errors]');
	await expect(summary).toBeVisible();
	await expect(summary).toBeFocused();
	await expect(summary.locator('li')).toHaveCount(5);
	await expect(page.locator('#tb-f-name')).toHaveAttribute('aria-invalid', 'true');
	await expect(page.locator('#tb-err-name')).not.toBeEmpty();
	// A link in the summary takes you to the field.
	await summary.locator('a[href="#tb-f-phone"]').click();
	await expect(page.locator('#tb-f-phone')).toBeFocused();

	await page.locator('#tb-f-name').fill('Sam Ortiz');
	await expect(page.locator('#tb-f-name')).not.toHaveAttribute('aria-invalid', 'true');
	await page.locator('#tb-f-phone').fill('312 555 0199');
	await page.locator('#tb-f-email').fill('not-an-email');
	await page.locator('#tb-f-zip').fill('6061');
	await page.locator('#tb-f-job').selectOption('emergency');
	await expect(page.locator('[data-tb-emergency-note]')).toBeVisible();
	await page.locator('#tb-f-job').selectOption('drain');
	await expect(page.locator('[data-tb-emergency-note]')).toBeHidden();
	await page.locator('.tb-form .tb-chip', { hasText: 'Book a window' }).click();
	await page.locator('.tb-form .tb-chip', { hasText: '8–10 am' }).click();
	await page.locator('.tb-form__submit').click();
	await expect(summary.locator('li')).toHaveCount(2);
	await page.locator('#tb-f-email').fill('');
	await page.locator('#tb-f-zip').fill('60618');
	await page.locator('.tb-form__more summary').click();
	await page.locator('#tb-f-building').selectOption('two-flat');
	await page.locator('.tb-form__submit').click();

	const done = page.locator('[data-tb-demo-done]');
	await expect(done).toBeVisible();
	await expect(done).toBeFocused();
	await expect(done).toContainText('nothing was stored');
	await expect(done.locator('dd', { hasText: 'Sam Ortiz' })).toHaveCount(1);
	await expect(done.locator('dd', { hasText: '8–10 am' })).toHaveCount(1);
	await expect(page.locator('[data-tb-form]')).toBeHidden();
	expect(posts, 'demo mode never posts').toEqual([]);
	await done.locator('[data-tb-again]').click();
	await expect(page.locator('#tb-f-name')).toHaveValue('Sam Ortiz');
	await expect(page.locator('#tb-f-name')).toBeFocused();
});

test('mobile dock: hidden during the story and at the form, shown in between', async ({ page }, info) => {
	test.skip(info.project.name !== 'mobile', 'The dock is a phone feature; wider screens keep booking in the header.');
	await open(page);
	const dockOn = () => page.evaluate(() => document.documentElement.classList.contains('tb-dock-on'));
	expect(await dockOn()).toBe(false);
	expect(await page.locator('.tb-dock').evaluate((el) => getComputedStyle(el).pointerEvents)).toBe('none');
	await page.locator('#why').scrollIntoViewIfNeeded();
	await page.waitForFunction(() => document.documentElement.classList.contains('tb-dock-on'));
	await expect(page.locator('.tb-dock .tb-btn--book')).toBeVisible();
	await page.locator('#tb-f-name').scrollIntoViewIfNeeded();
	await page.waitForFunction(() => !document.documentElement.classList.contains('tb-dock-on'));
	// The dock's own button reaches the form.
	await page.locator('#prices').scrollIntoViewIfNeeded();
	await page.waitForFunction(() => document.documentElement.classList.contains('tb-dock-on'));
	await page.locator('.tb-dock .tb-btn--book').click();
	await still(page);
	await expectAtSection(page, 'book');
	expect(await dockOn()).toBe(false);
});

test('reduced motion: no reveals, all sections visible, tabs still work', async ({ browser }, info) => {
	const ctx = await browser.newContext({ ...info.project.use, reducedMotion: 'reduce' });
	const page = await ctx.newPage();
	const errs = [];
	page.on('pageerror', (e) => errs.push(e.message));
	await page.goto('/', { waitUntil: 'networkidle' });
	expect(await page.evaluate(() => document.documentElement.classList.contains('tb-reveal'))).toBe(false);
	for (const sel of ['.tb-services__title', '.tb-night__title', '.tb-why__title', '.tb-work__title', '.tb-prices__title', '.tb-book__title']) {
		await page.locator(sel).scrollIntoViewIfNeeded();
		expect(await page.locator(sel).evaluate((el) => getComputedStyle(el).opacity)).toBe('1');
	}
	await page.locator('#tb-work-tab-flood').click();
	await expect(page.locator('#tb-proj-flood')).toBeVisible();
	await page.locator('#book').scrollIntoViewIfNeeded();
	await page.screenshot({ path: `screenshots/phase4/${info.project.name}-reduced-motion-book.png` });
	expect(errs).toEqual([]);
	await ctx.close();
});

test('no JavaScript: everything listed, and the form validates and answers on the server', async ({ browser }, info) => {
	const ctx = await browser.newContext({ ...info.project.use, javaScriptEnabled: false });
	const page = await ctx.newPage();
	await page.goto('/', { waitUntil: 'load' });
	await expect(page.locator('.tb-proj')).toHaveCount(3);
	for (const id of ['#tb-proj-lead', '#tb-proj-flood', '#tb-proj-stack', '#tb-review-3', '#tb-prices-leak']) {
		await expect(page.locator(id)).toBeVisible();
	}
	await expect(page.locator('.tb-est')).toBeHidden();
	await expect(page.locator('[data-tb-tabs]').first()).toBeHidden();
	await expect(page.locator('a.tb-menu-btn')).toHaveAttribute('href', '#tb-footer-nav');
	expect(await page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth)).toBe(0);

	// Empty submit: the server answers with the errors and keeps the page.
	await page.locator('#tb-f-name').fill('Sam Ortiz');
	await page.locator('#tb-f-zip').fill('606');
	await page.locator('.tb-form__submit').click();
	await page.waitForLoadState('load');
	await expect(page.locator('[data-tb-errors]')).toBeVisible();
	await expect(page.locator('[data-tb-errors] li')).toHaveCount(4);
	await expect(page.locator('#tb-f-name')).toHaveValue('Sam Ortiz');
	await expect(page.locator('#tb-f-zip')).toHaveAttribute('aria-invalid', 'true');

	// Valid submit: post/redirect/get to an honest demo result.
	await page.locator('#tb-f-phone').fill('(312) 555-0199');
	await page.locator('#tb-f-zip').fill('60618');
	await page.locator('#tb-f-job').selectOption('leak');
	await page.locator('.tb-form .tb-chip', { hasText: 'I’m flexible' }).click();
	await page.locator('.tb-form__submit').click();
	await page.waitForURL(/tb_request=demo/);
	await expect(page.locator('[data-tb-done]')).toContainText('not sent to anyone');
	await page.locator('#book').screenshot({ path: `screenshots/phase4/${info.project.name}-no-js-done.png` });
	await ctx.close();
});

test('server rejects forged values: bad nonce, honeypot, non-whitelisted choices', async ({ request }) => {
	const html = await (await request.get('/')).text();
	const nonce = html.match(/name="_tbnonce" value="([^"]+)"/)[1];
	const base = { tb_action: 'request', _tbnonce: nonce, tb_name: 'Sam', tb_phone: '3125550199', tb_zip: '60618', tb_job: 'leak', tb_urgency: 'window' };

	let r = await request.post('/', { form: { ...base, _tbnonce: 'forged' }, maxRedirects: 0 });
	expect(r.status()).toBe(200);
	expect(await r.text()).toContain('open too long');

	r = await request.post('/', { form: { ...base, tb_job: 'rm -rf', tb_urgency: 'yesterday' }, maxRedirects: 0 });
	const body = await r.text();
	expect(body).toContain('Choose what the visit is for.');
	expect(body).toContain('Choose when you need us.');

	r = await request.post('/', { form: { ...base, tb_website: 'http://spam.example' }, maxRedirects: 0 });
	expect(r.status()).toBe(303);
	expect(r.headers().location).toContain('tb_request=demo');

	r = await request.post('/', { form: { ...base, 'tb_windows[]': 'w99' }, maxRedirects: 0 });
	expect(r.status()).toBe(303);
});

test('inner pages: search and 404 use the same header, link back to the homepage sections', async ({ page }) => {
	const missing = [];
	page.on('response', (r) => { if (r.status() === 404 && r.request().resourceType() !== 'document') missing.push(r.url()); });
	for (const [path, status] of [['/?s=pipe', 200], ['/no-such-page/', 404]]) {
		const res = await page.goto(path, { waitUntil: 'networkidle' });
		expect(res.status()).toBe(status);
		await expect(page.locator('h1')).toHaveCount(1);
		const book = await page.locator('.tb-header .tb-btn--book').getAttribute('href');
		expect(book).toMatch(/\/#book$/);
		expect(await page.evaluate(() => document.documentElement.classList.contains('tb-motion'))).toBe(false);
		expect(await page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth)).toBe(0);
	}
	await page.screenshot({ path: `screenshots/phase4/${test.info().project.name}-404.png` });
	expect(missing, 'no missing assets').toEqual([]);
	// The 404 page's own status is logged by the browser; it is the expected response, not an error.
	errors = errors.filter((e) => !/status of 404/.test(e));
});
