// Screenshot every story state at a given viewport and report console errors.
// Usage: node tests/story-shots.mjs [baseURL] [outDir]
import { chromium } from '@playwright/test';
import fs from 'node:fs';

const base = process.argv[2] || 'http://tubero.test/';
const out = process.argv[3] || 'screenshots/phase2';
fs.mkdirSync(out, { recursive: true });

const viewports = [
	{ name: 'desktop', width: 1440, height: 900 },
	{ name: 'laptop', width: 1280, height: 720 },
	{ name: 'mobile', width: 390, height: 844, isMobile: true, hasTouch: true, deviceScaleFactor: 2 },
];
const only = process.env.VP ? process.env.VP.split(',') : null;

const browser = await chromium.launch();
for (const vp of viewports) {
	if (only && !only.includes(vp.name)) continue;
	const ctx = await browser.newContext({ viewport: { width: vp.width, height: vp.height }, isMobile: vp.isMobile, hasTouch: vp.hasTouch, deviceScaleFactor: vp.deviceScaleFactor || 1 });
	const page = await ctx.newPage();
	const errors = [];
	page.on('console', (m) => { if (m.type() === 'error' || m.type() === 'warning') errors.push(`${m.type()}: ${m.text()}`); });
	page.on('pageerror', (e) => errors.push('pageerror: ' + e.message));
	await page.goto(base, { waitUntil: 'networkidle' });
	await page.waitForFunction(() => window.ScrollTrigger && window.ScrollTrigger.getAll().length > 0);
	await page.waitForTimeout(1500);
	const n = await page.locator('.tb-step').count();
	for (let i = 0; i < n; i++) {
		const y = await page.evaluate((i) => window.ScrollTrigger.getAll()[0].labelToScroll('s' + i), i);
		await page.evaluate((y) => window.scrollTo(0, y), y);
		await page.waitForTimeout(1600);
		const cur = await page.getAttribute('[data-tb-story]', 'data-tb-current');
		const overflow = await page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth);
		console.log(`${vp.name} s${i}: current=${cur} overflowX=${overflow}`);
		await page.screenshot({ path: `${out}/${vp.name}-s${i}.png` });
	}
	console.log(`${vp.name} console:`, errors.length ? errors : 'clean');
	await ctx.close();
}
await browser.close();
