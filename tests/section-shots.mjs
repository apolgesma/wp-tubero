// Screenshot each homepage section (and the header/menu) per viewport; report console errors and overflow.
// Usage: node tests/section-shots.mjs [baseURL] [outDir]   (VP=desktop,mobile to filter)
import { chromium } from '@playwright/test';
import fs from 'node:fs';

const base = process.argv[2] || 'http://tubero.test/';
const out = process.argv[3] || 'screenshots/phase4';
fs.mkdirSync(out, { recursive: true });

const viewports = [
	{ name: 'desktop', width: 1440, height: 900 },
	{ name: 'laptop', width: 1280, height: 720 },
	{ name: 'mobile', width: 390, height: 844, isMobile: true, hasTouch: true, deviceScaleFactor: 2 },
];
const only = process.env.VP ? process.env.VP.split(',') : null;
const sections = ['services', 'emergency', 'why', 'work', 'about', 'reviews', 'prices', 'faq', 'book'];

const browser = await chromium.launch();
for (const vp of viewports) {
	if (only && !only.includes(vp.name)) continue;
	const ctx = await browser.newContext({ viewport: { width: vp.width, height: vp.height }, isMobile: vp.isMobile, hasTouch: vp.hasTouch, deviceScaleFactor: vp.deviceScaleFactor || 1 });
	const page = await ctx.newPage();
	const errors = [];
	page.on('console', (m) => { if (m.type() === 'error' || m.type() === 'warning') errors.push(`${m.type()}: ${m.text()}`); });
	page.on('pageerror', (e) => errors.push('pageerror: ' + e.message));
	await page.goto(base, { waitUntil: 'networkidle' });
	await page.waitForFunction(() => window.tuberoStory && typeof window.tuberoStory.time === 'function');
	// Walk down the page so one-time reveals have played.
	const h = await page.evaluate(() => document.documentElement.scrollHeight);
	for (let y = 0; y < h; y += Math.round(vp.height * 0.7)) {
		await page.evaluate((y) => window.scrollTo(0, y), y);
		await page.waitForTimeout(60);
	}
	await page.waitForTimeout(900);
	// Fixed chrome would be stitched into tall element shots; the header and dock are shot separately.
	await page.addStyleTag({ content: '.tb-header,.tb-dock,.tb-skip{visibility:hidden!important}' });
	for (const id of sections) {
		const el = page.locator('#' + id);
		await el.scrollIntoViewIfNeeded();
		await page.waitForTimeout(250);
		await el.screenshot({ path: `${out}/${vp.name}-${id}.png` });
	}
	await page.locator('.tb-footer').screenshot({ path: `${out}/${vp.name}-footer.png` });
	// Chrome: header (and the phone menu and dock), in the viewport.
	await page.addStyleTag({ content: '.tb-header,.tb-dock{visibility:visible!important}' });
	await page.locator('#why').scrollIntoViewIfNeeded();
	await page.waitForTimeout(500);
	await page.screenshot({ path: `${out}/${vp.name}-viewport-why.png` });
	if (vp.isMobile) {
		await page.locator('[data-tb-menu-btn]').click();
		await page.waitForTimeout(400);
		await page.screenshot({ path: `${out}/${vp.name}-menu-open.png` });
		await page.keyboard.press('Escape');
	}
	const overflow = await page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth);
	console.log(`${vp.name}: overflowX=${overflow} height=${h}`);
	console.log(`${vp.name} console: ${errors.length ? errors.join(' | ') : 'clean'}`);
	await ctx.close();
}
await browser.close();
