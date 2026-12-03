// Playwright config for the Tubero theme. BASE_URL defaults to the local WordPress (Laragon).
import { defineConfig } from '@playwright/test';

export default defineConfig({
	testDir: 'tests',
	testMatch: /.*\.spec\.mjs/,
	timeout: 90_000,
	fullyParallel: false,
	workers: 1,
	reporter: [['list']],
	use: {
		baseURL: process.env.BASE_URL || 'http://tubero.test/',
		browserName: 'chromium',
	},
	projects: [
		{ name: 'desktop', use: { viewport: { width: 1440, height: 900 } } },
		{ name: 'laptop', use: { viewport: { width: 1280, height: 720 } } },
		{ name: 'mobile', use: { viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true, deviceScaleFactor: 2 } },
	],
});
