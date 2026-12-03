# Tubero: a WordPress homepage for a fictional Chicago plumber

A custom WordPress theme for **Tubero**, a plumbing company in Chicago that does not exist. The homepage's main action is **Book a service**.

> **Design demo.** Tubero, its people, prices, reviews, figures, projects and drawings are all made up, and each one is labelled as a sample on the page. The booking form is in demo mode by default: it checks what you type, then neither sends nor stores it.

![Desktop: the services section](screenshots/phase4/desktop-services.png)

## What's on the page

The homepage opens with a scroll-driven **section drawing** of a Chicago two-flat, from the street to the roof. Six sheets, P–00 to P–05, walk through:

- the building
- the lead service line under the parkway
- the basement in a storm
- the water heater
- a leaking joint behind the vanity
- the plumber arriving

The drawing is pinned in place. The camera, copy, notes and sheet index all run from one GSAP timeline, and scrolling always comes to rest on one sheet.

After the story, the page continues as sheets P–06 to P–14. Each has its own layout:

| Sheet | Section | Layout |
|---|---|---|
| P–06 | Services | Rows that open. Each links to booking with the job filled in, to its prices, and back to its sheet in the story |
| P–07 | Emergencies | The same building drawn at 2 am, with what to do before the plumber arrives |
| P–08 | Guarantees | A sample work order beside four promises |
| P–09 | Projects | Before and after drawings with a compare slider |
| P–10 | Founder | A letter in one quiet column |
| P–11 | Reviews | One large quote at a time |
| P–12 | Prices | A price list with dotted leaders, and a rough-price calculator |
| P–13 | FAQ | Questions beside a heading that stays on screen |
| P–14 | Booking | The request form and an illustrated service-area map |

Only booking buttons use the orange accent colour.

### Without JavaScript, and with reduced motion

- **Without JavaScript:** every section is readable. All projects, reviews and price groups are listed in full, and the server checks the form.
- **With reduced motion:** the story becomes a still sequence of sheets that follows the text.

## Running it locally

**You need:** WordPress 6.5 or later, and PHP 8.1 or later. It was built on Laragon with WordPress 7.1 and PHP 8.3.

1. Clone the repo into a WordPress install, or copy `wp-content/themes/tubero` into your own `wp-content/themes/` folder.
2. Activate **Tubero** under **Appearance → Themes**.
3. Under **Settings → Reading**, choose **A static page** for the homepage. With "Your latest posts" selected, WordPress still uses `front-page.php`.

### Settings

Under **Appearance → Customize**:

- **Business details:** phone number, email, address, opening hours, the booking button's label, the next arrival window and the licence line.
- **Homepage story: opening:** the page heading and the introduction.
- **Booking form:** demo mode (on by default) and the address that receives requests.

  Turn demo mode off only if the site belongs to a real business and someone reads that address. Requests are then sent with `wp_mail()`.

### Your own content

- **Services** and **Reviews** are their own post types in the admin. Once you publish any, they replace the sample rows.
- Prices, projects and FAQs come from `inc/content.php` and can be changed with the `tubero_price_list`, `tubero_projects` and `tubero_faqs` filters.
- The story's copy uses the `tubero_story_states` filter.
- Prices are defined once, so the story, the price list and the calculator always agree.

## Theme structure

```
wp-content/themes/tubero/
├── assets.json                 One asset list for every script and stylesheet (front-page-only assets marked)
├── assets/
│   ├── css/                    base.css (every page), story.css + sections.css (front page)
│   ├── js/                     site.js (every page), story.js + sections.js (front page)
│   ├── fonts/                  Archivo, IBM Plex Mono, Instrument Serif (self-hosted, OFL licences included)
│   └── vendor/gsap/            GSAP 3 + ScrollTrigger + ScrollToPlugin (no CDN)
├── inc/
│   ├── story.php               The six story sheets: copy, camera frames, drawing notes
│   ├── content.php             Services, prices, projects, reviews, FAQs, the form's allowed values
│   ├── form.php                The booking request: nonce, honeypot, checks, wp_mail, demo mode
│   ├── cpt.php                 The Services and Reviews post types
│   ├── customizer.php, defaults.php, assets.php, setup.php, template-tags.php
├── template-parts/
│   ├── story/                  The story section and its SVG drawing
│   ├── sections/               One file per homepage section, plus the project drawings and the map
│   └── site/                   Header, menu and nav list
└── front-page.php, header.php, footer.php, index.php, search.php, 404.php
```

## Tests

The browser tests use Playwright at three sizes: desktop (1440×900), laptop (1280×720) and mobile (390×844).

```bash
npm install
npx playwright install chromium
npx playwright test                      # 60 tests; set BASE_URL if not http://tubero.test/
node tests/story-shots.mjs               # screenshots of each story sheet → screenshots/phase2/
node tests/section-shots.mjs             # screenshots of each section → screenshots/phase4/
```

**What they cover:**

- **Story:** it always comes to rest on a sheet, even after fast flicks or scrolling backwards. The text, sheet index and drawing stay in step, and keyboard and sheet-index jumps work.
- **Sections:** navigation and the mobile menu, opening service rows, tabs and the compare slider (by keyboard and drag), the price calculator's numbers, form errors and the demo confirmation (nothing is sent), and the mobile booking bar.
- **The server-side form:** with JavaScript off, and with tampered submissions (a forged security token, the hidden anti-spam field filled in, values not on the allowed lists).
- **Page checks:** no duplicate IDs, no broken anchors, the accent colour only on booking buttons, no sideways scrolling, and the search and 404 pages.
- **Settings:** reduced motion and no JavaScript.

![Mobile: the booking form](screenshots/phase4/mobile-book.png)

## Status

| Phase | Status |
|---|---|
| Art direction | Done |
| Signature scroll story | Done |
| Creative-director review and fixes | Done |
| Remaining homepage sections | Done |
| Theme `screenshot.png` | Done |
| Static Netlify preview, `netlify.toml` | Not started |

[PLAN.md](PLAN.md) holds the full brief, the decisions made so far, and what hasn't been checked yet (Safari/iOS and Firefox).

## Licences

- **Fonts:** SIL Open Font License; the licence files are in `assets/fonts/`.
- **GSAP:** GreenSock's standard "no charge" licence.
- **Drawings:** made for this demo.
