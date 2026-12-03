# Tubero — Plumbing homepage (WordPress theme + static preview)

> Status: **Phase 4 sections built and browser-tested — waiting for review.** (Static preview, Netlify, README and theme screenshot are still to do.)
> Decision (Phase 1): **Direction A "Section Drawing"**, with Direction B's night scene kept as the
> dark showpiece section in Phase 4 ("When the basement floods at 2 am").
>
> Phase 2 as built: `wp-content/themes/tubero/` — story data `inc/story.php`, drawing
> `template-parts/story/drawing.php`, engine `assets/js/story.js`, styles `assets/css/story.css`.
> Tests: `npx playwright test` (24 passing: desktop 1440×900, laptop 1280×720, mobile 390×844),
> screenshots in `screenshots/phase2/` (`node tests/story-shots.mjs`, re-shot after Phase 3).
> Not yet verified: Safari/iOS momentum scrolling, Firefox.

---

## 0. Brief

Act as an award-winning creative director, senior WordPress developer, UI/UX designer,
conversion-focused web designer and frontend engineer.

| | |
|---|---|
| Industry | Plumbing |
| Business name | Tubero (fictional) |
| Location / market | Chicago, Illinois, United States |
| Primary conversion | Book a service |
| Calculator idea | Not specified — proposal per direction below (default: a "what will this visit cost" estimator) |

**Goal:** a realistic, polished homepage that shows what can be built for businesses in this
industry. It must look like a real business's website — never a generic AI-generated
WordPress theme or a portfolio template.

### Environment (checked 2026-12-03)
- Local WordPress already installed at `c:\laragon\www\tubero` (Laragon). Theme goes in
  `wp-content/themes/tubero/`. Only the default Twenty* themes exist so far.
- PHP 8.3 CLI, Node 24, npx 11 available locally (Node used for QA only, never for the Netlify build).
- Not a git repository yet.

---

## Phase 1 — Art direction (no code) · **STOP for choice**

Three radically different directions, a recommendation and the reasons (section 1 below).

## Phase 2 — Signature scroll experience (build first) · **STOP for review**

The chosen direction's signature experience is built before any other section; it is the
most important part of the site.

- GSAP ScrollTrigger (+ SplitText if useful), vendored. Pinned scene; text and visuals
  change in sync through several distinct states with animated transitions between them.
- Visuals: designed SVG illustration, layered images or Three.js. No stock-looking vectors;
  no ordinary fade-ins standing in for a real experience.
- It is the hero: exactly one `h1`; opening composition designed separately for desktop and mobile.
- Snap to the nearest state (no velocity inertia, fast flicks never skip states). The current
  state is derived from the timeline's own progress, so text, rail and visual never drift.
- A rail to jump between states; full keyboard access.
- Responsive. Reduced motion → a static, readable sequence of the states. No JS → everything readable.
- Grain/texture overlays counter-scaled so they never scale with zoom transforms.
- Tested in a real browser (desktop, laptop, mobile): every state, fast flicks, reverse
  scrolling, scrolling past the end, no overflow, no console errors. Screenshots shown.

## Phase 3 — Brutally honest review

Creative-director review of the real implementation: generic layouts, repetitive sections,
weak typography, poor hierarchy, unnecessary gradients, unconvincing imagery, weak animation
timing, unnecessary scroll effects, inconsistent spacing, poor mobile behaviour. Rank the five
biggest problems and **fix them in code**, not just describe them.

### Phase 3 — findings and what was changed (done)

1. **The drawing looked like a wireframe, not a drawing.** The building was hairlines and
   hatch patterns, with stick figures and a lollipop tree, so it read as clip art.
   *Fixed (`drawing.php`, `story.css`):*
   - Cut walls and slabs are now solid poché.
   - Floors are dark.
   - People are solid silhouettes.
   - The tree is a recursive winter tree.
   - The ground has a frost line (−3′-6″) and fill/blue-clay strata.
   - The skyline is outline only.
   - The sky darkens during the storm sheet.
   - The hatch patterns are gone.
2. **The cameras framed things badly.** The opening house was small in an empty sheet, and
   the street and basement crops cut through their subjects. *Fixed:* new desktop and mobile
   rects for sheets 0–2 (`inc/story.php`).
3. **The same information appeared three times and nothing anchored the column.** The kicker,
   a floating sheet number and the rail all said "02 Basement". *Fixed:* one sheet header,
   "P–02 / BASEMENT / Plumbing sheets · Section A–A", with a numeral that rolls with the
   timeline. The kicker is hidden while the story is pinned, and the duplicate number is
   removed.
4. **Weak typographic hierarchy.** Every sheet ended in small mono footnotes, and nothing told
   a homeowner what the work costs. *Fixed:*
   - Each sheet now ends on a fact row: the job, then a large condensed figure ("from $2,450"),
     labelled as a sample price.
   - The arrival window follows the same pattern.
   - Trust lines are set in Archivo instead of mono.
   - Titles scale with viewport height as well as width, so tall sheets never collide with
     the sheet index.
5. **Mobile panel.** The call to action floated at a different height on every sheet, and the
   panel was crowded. *Fixed:*
   - The CTA is pinned to the foot of the panel.
   - The trust line is folded away on phones.
   - The phone number is left to the header.
   - The price row is a single row.

**Animation timing:** copy now leaves quickly (0.18s) and arrives just ahead of the camera
(s−0.64), so text never lags behind the drawing on fast scrolls.

**New guard in the test suite:** at every resting state, it fails if any visible line of the
sheet runs past its panel. This caught the 1440×900 basement sheet (link over the sheet index)
and the 1280×720 opening sheet (14px).

## Phase 4 — Remaining homepage sections, same style

### Phase 4 — as built (done)

Order and volume (sheet numbers continue the story):

| Sheet | Section | Layout | Volume |
|---|---|---|---|
| P–06 | Services | Index of rows that open (native `<details>`), links to book, to prices and back to the story sheet | medium |
| P–07 | Emergencies | Dark night section: 2 am drawing, phone in lit yellow (not the accent), four steps | loud |
| P–08 | Guarantees | Sample work order beside four promises; hovering a promise marks its ticket line | medium |
| P–09 | Projects | Swiping tabs, before/after compare slider (native range input), numbered legends | loud |
| P–10 | Founder | Letter in one centred column; the signature is the page's only italic | quiet |
| P–11 | Reviews | One big quote and an index of reviewers (vertical tabs; a swiping row on phones) | loud, colour |
| P–12 | Prices | Price sheet with dotted leaders, swiping group tabs, estimator using the same numbers | medium |
| P–13 | FAQ | Sticky heading beside ruled questions | quiet |
| P–14 | Booking | Request form plus illustrated service-area map (square crop on phones) | loud |

- **Header, menu and dock:**
  - At 1200px and wider, the header shows a section nav that marks the current section.
  - Below that, a menu button opens a full sheet. Esc closes it, focus stays inside while it's open, and a closed sheet is inert with pointer-events none.
  - On front-page phones, booking moves into a dock at the foot of the screen. The dock is hidden during the story and while the form is in view.
  - Without JS, the menu button is a link to the footer index.
- **Form:**
  - Server side: nonce, honeypot, `tb_`-prefixed fields (a POSTed `name` would 404 the front page), whitelisted job, urgency, window and building values, then post/redirect/get.
  - Demo mode is on by default in the Customizer: a request is validated, then neither sent nor stored. The page says so before and after.
  - In the browser: the same messages as the server, an error summary with links to the fields, and `aria-invalid` and `aria-describedby` on each field.
  - Fieldsets never scroll; the window chips scroll inside their own row.
- **Content:**
  - `inc/content.php` is the single source for prices; the story, price list and estimator all agree.
  - CPTs `tubero_service` and `tubero_testimonial` replace the sample rows when published.
  - Every sample is labelled: sample price, figure, review, slot, project illustrations, fictional founder, and a not-to-scale map.
- **Assets:** manifest adds `sections.css` and `sections.js` (front page only) and `site.js` (every page). There are also `404.php` and `search.php`.
- **Tests:**
  - `npx playwright test` runs 58 tests (2 skipped: the dock test only runs on phones).
  - `tests/sections.spec.mjs` covers:
    - navigation and the menu
    - services links
    - tabs and the slider by keyboard and drag
    - the estimator's numbers
    - form errors and the demo confirmation (no POST is made)
    - the dock
    - reduced motion and no JS (server-side errors and the demo result)
    - forged POSTs (bad nonce, honeypot, values not on the whitelist)
    - inner pages
    - duplicate ids, broken anchors, and accent use outside booking
  - `node tests/section-shots.mjs` writes `screenshots/phase4/`.
- **Debug:** WordPress debug logging is on locally (`WP_DEBUG_LOG`, display off). The log stayed empty through the front page, search, 404 and all form posts.

Navigation, services, about/founder, why choose us, projects/gallery (or before/after),
testimonials, pricing/packages, FAQ, contact + location, footer, sticky contact CTA.

- Every section has its own layout (index lists, letters, ruled lists, compare sliders, single
  large quotes, price lists with dotted leaders, sticky-heading FAQ). No repeated card grids; not
  the same "small label + giant heading" opener everywhere. Story numbering may continue (06, 07…).
- **One accent colour, reserved for the main conversion action** (Book a service).
- Interactions: animated nav, smooth anchors, expandable service rows, counters, hover states,
  calculator, validated request form, mobile menu, sticky CTA. Motion is subtle, plays once,
  and is off under reduced motion.
- Form: client-side validation with accessible errors; in WordPress it sends with `wp_mail()`
  (nonce, honeypot, server-side validation, whitelisted checkbox values). Contact fields first;
  optional preferences folded behind a disclosure.
- Rhythm: loud / medium / quiet volumes (one dark showpiece with extra air; one quiet single
  centred column), visibly different backgrounds next to each other, varied vertical padding.
  Avoid the "statement, *italic tail*" headline formula; italics for one moment only.
- Imagery without photography: extend the story's illustration system (founder portrait, a
  room-by-room band, line drawings plus a reference strip such as a pipe-material/gauge guide),
  labelled as illustration. Same people/names in every drawing and caption.
- Figures: real numbers rendered in the markup; never count up from 0.
- Mobile is designed, not squeezed: compact story header with the step named on the rail; tab
  rows that swipe instead of wrapping (`scroll-padding` + scroll snap); square map crop with
  bigger labels; hero helper as a bottom sheet. A closed fixed sheet is `pointer-events: none`.
  Never `overflow` on a `<fieldset>` — scroll an inner row instead.

## Technical requirements

- Custom WordPress theme: PHP, HTML5, CSS3, JS (GSAP vendored, no CDN). WordPress coding
  standards, template hierarchy, reusable template parts; theme supports for custom logo,
  menus, featured images; Customizer for business details and hero copy; CPTs where useful
  (`tubero_service`, `tubero_testimonial`) with demo fallbacks when empty.
- Self-hosted fonts with their licences included. **One asset manifest** (`assets.json`) used by
  both the theme's enqueue and the static renderer; front-page-only CSS/JS loaded only on the front page.
- Static Netlify preview rendered **from the theme's own templates** by a PHP script that stubs
  WordPress functions, so the two cannot drift. The rendered output is committed; the Netlify
  build needs no PHP and no `npm install`.
- Component classes prefixed/scoped (`tb-…`). Never style bare body classes such as `.page`,
  `.home`, `.single`, `.search`.

### Planned structure
```
wp-content/themes/tubero/
  style.css  functions.php  assets.json  screenshot.png
  front-page.php  index.php  page.php  single.php  search.php  404.php  header.php  footer.php
  inc/        setup.php  enqueue.php  customizer.php  cpt.php  demo-content.php  form-handler.php
  template-parts/story/*  template-parts/sections/*  template-parts/ui/*
  assets/css  assets/js  assets/vendor/gsap  assets/fonts (+ licences)  assets/svg
tools/render-static.php   (stubs WP, renders theme templates → preview/)
tools/build-check.mjs     (links, assets, anchors, duplicate IDs)
tests/                    (Playwright, desktop + mobile)
preview/                  (static site, published by Netlify)
netlify.toml  README.md  PLAN.md
```

## Honesty

- Business, people, reviews, prices, statistics and case images are fictional: labelled on the
  page ("sample", "illustration") and in a footer disclaimer.
- The static preview never claims the form or booking is connected: the demo form states that
  nothing is sent or stored. `robots.txt`: `Disallow: /` (demo).
- Chicago-specific facts used in copy (lead service lines, overhead sewers, freeze season) are
  phrased generally and checked before publishing; no invented licence numbers presented as real.

## Quality assurance (results shown, not claimed)

- `php -l` on every PHP file; production build that verifies links, assets, anchors, duplicate IDs.
- Playwright at desktop and mobile: every interaction, calculator maths, form validation and the
  demo message, reduced motion, no-JS, no horizontal overflow, no console errors.
- Theme rendered through the real local WordPress (front page, search, 404), checked for PHP warnings.
- Screenshots taken and actually looked at; fix what looks wrong, not just what fails.

## Deliverables

Theme source, static preview, Netlify config (build, headers, 404), README (features, structure,
install, GitHub, Netlify, what needs a plugin/backend, QA results, what was not verified,
screenshots, licences), screenshots, and the theme's `screenshot.png`.

---

## 1. Phase 1 — Art direction

### Industry read: what a Chicago homeowner actually needs from this page

- **The housing stock is the story.** Greystones, brick two-flats, bungalows and workers'
  cottages, many over a century old. The problems are specific to that stock: lead service
  lines, cast-iron stacks, basements that flood when the combined sewer backs up, overhead
  sewer and backflow conversions, pipes on exterior walls that freeze in January.
- **Two visitors, two speeds.** The *emergency* visitor (water on the floor, no heat, frozen
  pipe) needs a phone number and the next slot within one glance. The *planned* visitor (water
  heater replacement, lead line, basement flood-proofing, remodel rough-in) needs to understand
  the job, the price range and who will turn up. The page must serve both without the emergency
  CTA shouting over everything.
- **Trust in this trade is earned with specifics:** licensed and insured, named technicians,
  upfront flat-rate prices, a clean-floor promise, warranty in writing, arrival windows that hold.
- **What competitors look like:** stock photos of a smiling man with a wrench, blue-and-red
  "trust badges", coupon banners, a hero carousel. Every direction below rejects that.

---

### Direction A — "Section Drawing" (the house, cut open)

**Idea.** The hero is an architectural cross-section of a Chicago two-flat, drawn like a
builder's section sheet. Scrolling travels the water's route through the building — from the
main under the street to the attic vent stack — and each stop is a service Tubero does.

- **Visual identity:** precise ink linework on limestone-coloured paper, hatching for brick and
  earth, hand-lettered-style callout leaders, sheet borders with a title block (`TUBERO · SHEET
  02 OF 06 · BASEMENT`). Water is the only thing drawn in colour: cold in lake slate, hot in
  muted brick. Feels like a well-run trade business that knows your building, not a startup.
- **Typography:** *Archivo* (OFL, variable width axis) — condensed widths for headlines, normal
  for text; *IBM Plex Mono* (OFL) for callouts, sheet numbers, prices; *Instrument Serif* italic
  (OFL) used exactly once (the founder's sign-off).
- **Palette:** Limestone `#ECE6DA` · Ink `#17191C` · Graphite `#5C5F62` · Lake slate `#3D6E7A`
  (cold water, illustration only) · Brick `#9A4A36` (hot water, illustration only) · Night
  `#121619` (one dark showpiece) · **Accent: Signal orange `#E8501E` — Book a service only.**
- **Hero composition.**
  *Desktop:* full-bleed sheet; the building sits right-of-centre, 60% width, cut open from
  sidewalk to roof; `h1` top-left in condensed Archivo — "Every pipe in a Chicago two-flat, from
  the street to the stack." Vertical numbered rail on the left edge, the title block bottom-right
  holds the Book button and today's next open slot.
  *Mobile:* the drawing is cropped to a tall slice (sidewalk + basement) filling the top 58% of
  the screen; `h1` and copy sit on a paper sheet below; the rail becomes a compact horizontal
  header that names the current step ("02 · Basement").
- **Signature scroll experience (pinned, 6 states):** the camera moves *through the drawing*
  (scale + translate on the SVG group, grain counter-scaled).
  `00 The building` — whole section at dusk, lights on in both flats.
  `01 The street` — down under the sidewalk: water main → shut-off → service line; the line is
  re-drawn from grey lead to copper as the copy explains replacement.
  `02 The basement` — a storm passes, the sewer line fills, the backflow valve closes, the sump
  kicks on; water stops at the floor drain.
  `03 The heater` — the tank, the flue, the expansion tank; hot water lines light up in brick
  as they rise through the house.
  `04 Kitchen & bath` — the walls open around the fixtures; a drip is traced back to its joint.
  `05 The visit` — pull back to the street: the Tubero van at the curb, technician Dana Reyes
  at the gate, the arrival window, Book a service.
  Each line is drawn with stroke-dash animation in sync with the copy; transitions are camera
  moves, not fades.
- **Interactive elements:** hotspots on the drawing open a short service note (bottom sheet on
  mobile); a "what will this visit cost" calculator styled as a sheet's schedule table; a
  before/after compare slider on a drawn basement (flooded → backflow valve fitted); a
  room-by-room band reused in services; a pipe-material reference strip (lead / galvanised /
  copper / PEX) as the "shade guide" equivalent.
- **Conversion strategy:** the title block is a persistent booking anchor; each state ends on a
  quiet link ("Book a basement visit") that pre-fills the form's job type; emergency phone in the
  nav in ink, not orange, so the single accent stays on Book. Flat-rate price ranges shown per
  state build confidence before the form.

### Direction B — "Night Shift" (one January night in Chicago)

**Idea.** A pinned night scene: a block of bungalows during a deep freeze. The scroll is a
clock running from 6 pm to 6 am, following one call from the moment a pipe starts to freeze to
the moment water runs again — dispatch-log storytelling.

- **Visual identity:** layered parallax SVG street at night, sodium-vapour light pools, frost
  creeping across a window pane as the temperature drops, a dispatch log typed in the margin.
  Cinematic, urgent, very Chicago.
- **Typography:** *Barlow Condensed* (OFL) heavy for headlines, *JetBrains Mono* (OFL) for the
  log and timestamps.
- **Palette:** Midnight `#0E1622` · Frost `#E9EEF2` · Steel `#6A7785` · Sodium `#D9A441`
  (lamp light, illustration only) · **Accent: Signal red `#E0342B` — Book / Call only.**
- **Hero composition:** *Desktop:* wide street panorama; thermometer and clock pinned at right;
  `h1` "Pipes freeze at night. So do we answer at night." *Mobile:* a single house front fills
  the screen vertically; clock becomes a small header pill.
- **Signature scroll (5 states):** `18:00 −2°F` lights on → `22:40` frost on the window, a
  pipe on the exterior wall ices up → `01:15` the call, dispatch log types out → `01:52` the van
  arrives, the pipe is thawed and re-insulated → `06:00` dawn, water running, the invoice
  matches the quote.
- **Interactive elements:** freeze-risk checker (outside temp + pipe location), live-feeling
  dispatch log, emergency toggle on the form.
- **Conversion strategy:** emergency-first: call + "next available tonight" up top, booking
  second. **Risk:** it positions Tubero as an emergency-only, winter-only firm and sells
  less of the planned, higher-value work (lead lines, water heaters, flood-proofing). Dark
  throughout makes the one-dark-showpiece rhythm impossible.

### Direction C — "Work Order" (the honest ticket)

**Idea.** The whole brand is built on a carbon-copy work order. The hero is a ticket that fills
itself in as you scroll — problem, diagnosis, flat-rate quote, the fix, the guarantee stamp —
and at the end it becomes the actual booking form.

- **Visual identity:** manila and carbon paper, perforations, rubber stamps, typewriter fields,
  ruled ledgers; layered paper sheets sliding over each other. Plain-dealing, union-hall
  editorial.
- **Typography:** *Newsreader* (OFL) display serif, *Courier Prime* (OFL) for the filled-in
  fields, *Archivo* for UI.
- **Palette:** Manila `#E8DCC2` · Carbon `#1D1C1A` · Ledger blue `#2E4A7A` (rules only) ·
  **Accent: Stamp red `#C8321E` — Book only.**
- **Hero composition:** *Desktop:* the ticket at a slight angle on a desk-coloured field, `h1`
  printed as the ticket's header "Tubero Plumbing — Work Order No. 1"; *Mobile:* ticket fills
  the width, fields stack.
- **Signature scroll (5 states):** carbon sheet lifts → problem written in → technician's
  diagnosis sketch → price written and circled, "no surprise" stamp → guarantee stamp, sheet
  tears off into the booking form.
- **Interactive elements:** price list with dotted leaders, quote calculator, stamp hover states.
- **Conversion strategy:** transparency-first; the price is the hook. **Risk:** the visuals are
  paper and stamps, not plumbing — it would suit any trade, and an animated form is a thinner
  showpiece than an illustrated world.

---

### Recommendation: **Direction A — "Section Drawing"**

1. **It is about the customer's building, not about the plumber.** A Chicago homeowner sees
   their own two-flat cut open and recognises their basement, their water heater, their lead
   line. That recognition is what makes a trade site feel real rather than templated.
2. **The story *is* the service menu.** Each scroll state maps to a revenue line (service line,
   flood-proofing, water heaters, kitchen & bath, emergencies), so the showpiece sells instead
   of decorating — and it feeds Phase 4 directly (room-by-room band, hotspots, compare slider,
   pipe-material strip, the calculator as a schedule table).
3. **It is the strongest scroll experience technically:** genuine camera moves through one
   continuous drawing, lines drawn in sync with copy, state-specific events (storm, valve
   closing, hot water rising) — not fades between cards. It exercises every requirement in
   Phase 2 (pinning, snapping, rail, zoom with counter-scaled grain).
4. **It gives the page rhythm room:** a light paper world with one dark showpiece (the night
   storm / emergency section) and a single orange accent that never competes with the drawing.
5. **It keeps the best of the others:** B's winter emergency becomes the dark showpiece
   section ("When the basement floods at 2 am"); C's honest ticket becomes the pricing list
   and the request form's styling.

**Calculator (proposed for A):** "What will this visit cost?" — pick the job (water heater,
drain/sewer rodding, backflow valve, fixture, lead service line assessment), the building type
(single-family / two-flat / greystone / condo) and urgency (scheduled / same day / after hours);
it returns a sample flat-rate range plus the next arrival window. Clearly labelled sample prices.

**Fictional cast (kept consistent everywhere):** founder **Ray Kowalczyk** (third-generation
plumber, Avondale); lead technician **Dana Reyes**; apprentice **Theo Banks**. Sample customers
for testimonials named and labelled as samples.

> **Waiting for your choice:** A, B, C, or a combination (e.g. "A with B's night section").
