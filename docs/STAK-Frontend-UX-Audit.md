# STAK — Front-End & UX/UI Audit

**Report date:** 23 September 2026
**Scope:** all agency-side and client-portal UI — SCSS (56 files / 38,956 lines), 122 Blade views, 43 shared components, the compiled asset bundle, and the live application rendered in a browser.
**Stack:** Laravel 12 · Blade + Alpine.js 3 · Bootstrap 5.3 (SASS source build, no Tailwind in use) · Vite 6 · Laravel Reverb · PHP 8.3.30 · MySQL 8.4
**Build status:** green — `npm run build` succeeds; app serves built assets (no `public/hot`).
**Test status:** green — `php artisan test` → **259 passed, 1 skipped, 847 assertions, 32.83s**.
**Git state:** 146 uncommitted entries (67 modified, 79 untracked). Last commit `7a2710f Format codebase with Laravel Pint`. Nothing in this report has been committed.

## How findings were established

Every number below was read from the running system, not from a specification:

| Evidence type | Method |
|---|---|
| Token / colour / typography / radius sprawl | Python scan of `resources/scss/**` (regex extraction + frequency counting) |
| Built payload and duplication | `public/build/manifest.json` + byte sizes + rule-by-rule set comparison of the two emitted app stylesheets |
| Contrast ratios | Live DOM walk on `127.0.0.1:8000` — computed styles, alpha-composited up the ancestor chain, WCAG 2.1 relative-luminance formula |
| Responsive breakage | Live viewport resize to 375 / 768 / 1440 with bounding-box geometry + `getComputedStyle` |
| Accessibility | Live `:focus-visible` rule extraction from all stylesheets matched against focusable elements; accessible-name resolution per control |
| Route/flow inventory | `php artisan route:list --except-vendor` (114 routes) |

**Explicitly unverified in this pass** (flagged again where relevant):
- Cumulative Layout Shift (CLS) *values* — the preview webview does not advance `requestAnimationFrame` or `PerformanceObserver`, so no shift entries could be recorded. Structural CLS evidence is reported instead.
- Screenshots — the preview webview is not compositing, so `preview_screenshot` failed throughout. All visual claims are geometry- and computed-style-based.
- Contrast on pages other than the dashboard — the contrast sweep was run on `/dashboard` in both themes. Other pages were sampled for geometry, not contrast.
- Tablet widths between 769px and 1199px — 768px and 1440px were measured directly; the 769–1199px range is *inferred* from the compiled CSS and is labelled as inference.
- Production compression — the local server is `artisan serve`, which does not compress. Gzip figures are computed locally, not observed from a production response.
- PDF invoice and HTML email rendering — not exercised in this pass.

---

## 1. Executive Summary

**Overall state.** STAK has a genuinely good *token foundation* and a *partially built component library*, but neither is enforced. The design system exists on paper (95 CSS custom properties, a full 50–900 accent ramp, semantic colour pairs, 3 shadow tokens, 2 motion tokens) while the screens that users actually touch bypass it: **137 distinct hex colours (104 used exactly once), 102 distinct font-size values, 70 distinct border-radius values, and zero spacing tokens at all.** The four modern form controls built earlier *are* adopted (7 form partials), but the structural components (`x-ui.card`, `x-ui.table`, `x-ui.field`) are used **zero** times against 172 hand-rolled `.card`, 32 raw `<table>` and 98 raw form controls.

There is also a hard layout failure below 1200px and a widespread WCAG AA contrast failure in the primary brand colour. Both are cheap to fix and both are currently shipping.

### Top 3 problems

**1. The brand orange fails WCAG AA wherever it carries text, and muted text fails badly (HIGH).**
Measured live: white on `#e85416` = **3.68:1** (needs 4.5:1 at the 13px size actually used), which is `.btn-primary` — the primary CTA on every screen — *and* the active sidebar nav item, *and* the white-on-orange notification badge (10px). Secondary/muted body text is worse: `.text-muted` (`rgb(150,160,181)`) measures **2.49:1** on the page background and **2.63:1** on white. The keyboard-shortcut hint `<kbd class="bg-light">⌘K</kbd>` renders at **1.03:1** — effectively invisible. **9 of 18 sampled text elements fail AA in light mode; 7 of 18 fail in dark mode.**

**2. The app is not usable below 1200px — the sidebar permanently covers the content (HIGH).**
`resources/scss/structure/_startbar.scss` line 288 contains `// display: none;` — the rule that would push the sidebar off-canvas is **commented out**, inside `@include media-breakpoint-down(xl)` (which compiles to `@media (max-width: 1199.98px)`). Meanwhile `.page-content { margin-left: 0 }` *does* apply in that same block, while the sidebar stays `position: fixed; left: 0; width: 270px; visibility: visible; z-index: 1005`. Net effect, measured at 375px: the sidebar overlaps the content by exactly **270px**, leaving **105px of usable width** on a 375px phone. At 768px it overlaps 270px of 498px usable, and a 7-column table's leading columns sit *underneath* the sidebar. A hamburger does work (it sets `body[data-sidebar-size="collapsed"]`, moving the sidebar to `margin-left: -270px`), but the default state on every viewport below 1200px is "sidebar open over your content", and no `.startbar-overlay` element exists in the DOM to dismiss it.

**3. The design system is not enforced, so nothing looks twice the same (HIGH).**
**102 distinct `font-size` values** across the SCSS — 42 of them inside the app's own `componets/` layer alone — mixing px (9, 10, 11, 12, 13, 14, 15, 16, 20) with rem. A type scale *is* defined (`$stak-text-display/h2/h3/body/small/micro`) but its custom properties are consumed in exactly **one** file. **70 distinct border-radius values** against 5 radius tokens. **Zero spacing tokens**, with the same value written two ways (`.5rem` ×27 vs `0.5rem` ×15). Motion is nominally tokenised (`--stak-dur-quick: 180ms`, `--stak-dur-ui: 220ms`) but the dominant declaration is a bare **`transition: 0.3s` ×18** — an untokenised 300ms that animates *all* properties. **55 distinct `box-shadow` values** against 3 shadow tokens. The result is measurable on a single screen: the Clients index renders 20 `.btn` in **5 distinct geometries** with font sizes of 13px, 12.992px and 12px and radii of 6.4px and 4px.

### Top 3 strengths

**1. The token layer is real and semantically complete.** `resources/scss/_tokens.scss` + `componets/_root.scss` declare **95 custom properties**: a full `--stak-accent-50 … 900` ramp, semantic `success/warning/danger/info` each with a `-soft` variant, ink/surface/line tokens, 5 radius tokens, 3 shadow tokens, 2 motion tokens with a shared easing curve, and a `--stak-focus-ring`. Light/dark values are defined side by side rather than patched ad hoc. This is the right foundation — the problem is adoption, not design.

**2. Focus handling and dialog semantics are done properly.**
The compiled CSS carries **62 `:focus-visible` rules**, and on the dashboard **0 of 13 focusable elements** lack one. `<x-ui.modal>` renders `role="dialog"`, `aria-modal="true"` and `aria-labelledby` pointing at its own title. Icon-only row-action buttons in tables carry descriptive accessible names (`aria-label="Actions for Villa Anfa — Full Identity"`), as does the dark-mode toggle (`aria-label="Toggle dark mode"`). `[x-cloak] { display: none !important }` is globally defined, and the theme is applied by a blocking inline head script *before* `@vite`, so there is no dark-mode flash. These are the things teams usually get wrong.

**3. Route and state vocabulary are professional and deliberate.** Of 114 routes, no client-facing URL exposes a sequential integer: invoices resolve by `invoice_number` (`INV-00042`), conversations and messages by UUID, clients and projects by slug — with `routes/legacy.php` providing 301 redirects for every old numeric-ID URL so previously emailed links still resolve. Independent accessibility work item: empty/loading/error/toast states exist in most modules (see §5), and destructive actions use a purpose-built `<x-ui.delete-confirm>` dialog rather than `confirm()`.

---

## 2. Design System

### 2.1 Tokens that exist

| Category | Tokens defined | Where |
|---|---|---|
| Colour — accent | `--stak-accent`, `-deep`, `-soft`, plus a full ramp `--stak-accent-50 … -900` | `_tokens.scss` 115–153 |
| Colour — semantic | `--stak-success`, `-warning`, `-danger`, `-info`, each + `-soft`; `--stak-ink`, `-ink-muted`, `--stak-line`, `--stak-surface` | `_tokens.scss` |
| Typography | `$stak-text-display` / `h2` / `h3` (all `clamp()`), `body` 1rem, `small` .875rem, `micro` .75rem | `_tokens.scss` 27–32 |
| Typography — exported | only `display`, `h2`, `h3` are exposed as custom properties | `_root.scss` 126–128 |
| Radius | `--stak-radius-chip`, `-tile`, `-card`, `-hero`, `-shell` (5) | `_tokens.scss` 130–134 |
| Shadow | `--stak-shadow-flat`, `-raised`, `-hero` (3) | `_tokens.scss` 60–62, 136–138 |
| Motion | `--stak-dur-quick: 180ms`, `--stak-dur-ui: 220ms`, `--stak-ease-out: cubic-bezier(.22,.8,.2,1)` | `_tokens.scss` 68–70 |
| Focus | `--stak-focus-ring` | `_tokens.scss` 207 |
| **Spacing** | **none — zero spacing tokens exist** (`grep -- '--stak-space'` → 0 matches) | — |

### 2.2 Tokens that are duplicated or one-off

| Signal | Measured | Note |
|---|---|---|
| Distinct hex colours in SCSS | **137** (220 total occurrences) | **104 appear exactly once** — these are one-off decisions, not a palette |
| Raw `rgba()` literals | **49** | bypasses the colour tokens entirely |
| Brand orange hardcoded | `#e85416` ×3, `#f09433` ×3 | the accent has a token; six sites still spell it out |
| Distinct `font-size` values | **102** overall — `componets/` **42**, `plugins/` 30, `config/` 20, `pages/` 6, `structure/` 4 | px and rem mixed; `9px`…`20px` all present |
| `font-size` using a type token | **10 declarations, in `_landing.scss` only** | `--stak-text-body/small/micro` are never exported, so components *cannot* consume them |
| Distinct `border-radius` values | **70** — `componets/` 30, `config/` 16, `plugins/` 16, `pages/` 7, `structure/` 6 | against 5 radius tokens |
| Radius near-duplicates | `9999px` ×11 **and** `999px` ×5 **and** `50%` ×16 | three idioms for "pill/circle" |
| Distinct `box-shadow` values | **55** across 93 declarations | against 3 shadow tokens |
| Spacing values | 20+ distinct raw rems; no tokens | `.5rem` ×27 vs `0.5rem` ×15; `.75rem` ×9 vs `0.75rem` ×11; `.25rem` ×9 vs `0.25rem` ×15; plus `.4/.6/.7/.85/.9rem` |
| Motion | `transition: 0.3s` **×18** (bare, animates *all*), 0.15s ×5, 0.2s ×3, 0.4s ×2, 0.6s ×2, 300ms ×2, 0.1s ×1, 1ms ×2, 0.01ms ×2 | tokens exist but are used in ~8 places; `.3s` is untokenised and 1.36× `--stak-dur-ui` |
| Breakpoints | **14 distinct**: 1024 (×10), 768 (×9), 900 (×8), 767 (×4), 767.98 (×3), 1199.98 (×2), 575.98 (×2), 1023.98 (×2), 1280, 991.98, 680, 660, 568, 380 | Bootstrap's 4 defaults mixed with 10 ad-hoc additions; note `768` and `767.98` coexist |
| `z-index` values | **16 distinct**: −1, 1, 2, 10, 20, 50, 60, 100, 500, 1000, 1003, 1005, 9999, `$zindex-modal`, + vendor | no layering scale; toasts at 9999 vs flatpickr at 99999 vs modal at 1055 |
| `font-family` declarations | **388**, 19 distinct | only 2 are the app's own (`--stak-font-body`, `--stak-font-display`); the other 17 are icon-font families |

### 2.3 Blade component adherence

The decisive measure is components-built versus components-used-as-intended:

| Component | Uses | Hand-rolled equivalent still in views |
|---|---|---|
| `<x-ui.card>` | **0** | **172** `class="…card…"` |
| `<x-ui.table>` | **0** | **32** raw `<table>` |
| `<x-ui.field>` | **0** | ~**98** raw `.form-control` / `.form-select` |
| `<x-ui.button>` | **1** | **162** raw `class="…btn…"` |
| `<x-ui.combobox>` | **11** | **5** raw `<select>` remain |
| `<x-ui.date-picker>` | **8** | **1** `input[type="date"]` remains |
| `<x-ui.pill-select>` | **4** | — |
| `<x-ui.currency-input>` | **3** | — |
| `<x-ui.submit-button>` | **35** | 1 raw `btn-primary` submit in the messages composer |
| `<x-ui.breadcrumbs>` | 5 | — |
| `<x-ui.stat-card>` | 5 | — |
| `<x-ui.page-header>` | **1** | page headers are hand-built per view |
| `<x-ui.delete-confirm>` | 1 | — |

**Assessment:** the four "modern input" components from the earlier pass are genuinely adopted and are the best-adopted part of the library after `submit-button`. The *structural* primitives — card, table, field, button — are effectively dead code. That is why 172 cards and 162 buttons can each drift independently.

*(Method note: counts are `<x-ui.*` / raw-tag occurrences across `resources/views/**`. `x-ui.card/table/field = 0` was double-checked with a whitespace-tolerant pattern.)*

---

## 3. Accessibility

### 3.1 Contrast — measured live (WCAG 2.1, alpha-composited)

Measured on `/dashboard` with CSS transitions disabled to prevent the frozen-animation artifact described in §4.4. `need` = 4.5 for normal text, 3.0 for large (≥24px, or ≥18.66px at weight ≥700).

**Light mode — 9 of 18 sampled elements fail AA (50%)**

| Text | Foreground | Background | Ratio | Needs | Verdict |
|---|---|---|---|---|---|
| `⌘K` keyboard hint (`<kbd class="bg-light">`) | `#f7f9fb` | `#f4f6f9` | **1.03** | 4.5 | **FAIL — invisible** |
| `p.text-muted` "Overview of your business." | `rgb(150,160,181)` | `#f7f9fb` | **2.49** | 4.5 | **FAIL** |
| `p.text-muted` footer "© 2026 STAK" | `rgb(150,160,181)` | `#ffffff` | **2.63** | 4.5 | **FAIL** |
| White on orange — `.btn-primary` "New Client" (13px) | `#ffffff` | `#e85416` | **3.68** | 4.5 | **FAIL** |
| Notification badge (10px) | `#ffffff` | `#e85416` | **3.68** | 4.5 | **FAIL** |
| Active nav item (13px) | `#e85416` | `#ffffff` | **3.68** | 4.5 | **FAIL** |
| Sidebar group labels "Workspace / Client-Facing / Finance" (11px) | `rgb(113,127,167)` | `#ffffff` | **3.97** | 4.5 | **FAIL** |
| Search placeholder (13px) | `rgb(108,117,125)` | `#f4f6f9` | **4.33** | 4.5 | **FAIL** |
| `h1` page title | `rgb(43,45,59)` | `#f7f9fb` | 12.91 | 4.5 | pass |
| Sidebar nav items | `rgb(6,18,55)` | `#ffffff` | 18.27 | 4.5 | pass |

**Dark mode — 7 of 18 fail AA (39%)**

| Text | Foreground | Background | Ratio | Verdict |
|---|---|---|---|---|
| `⌘K` hint | `#0f1411` | `rgb(48,50,49)` | **1.44** | **FAIL** |
| Search placeholder | `rgb(108,117,125)` | `rgb(48,50,49)` | **2.75** | **FAIL** |
| White on orange `.btn-primary` | `#ffffff` | `#e85416` | **3.68** | **FAIL** |
| Sidebar group labels | `rgb(113,127,167)` | `#202221` | **4.04** | **FAIL** (marginal) |
| Active nav item | `#e85416` | `#202221` | **4.35** | **FAIL** (marginal) |
| `p.text-muted` (page) | `rgb(170,176,185)` | `#0f1411` | 8.52 | pass |
| `p.text-muted` (card) | `rgb(170,176,185)` | `rgb(32,34,33)` | 7.33 | pass |

**Reading:** muted text is a **light-mode-only** defect (dark mode substitutes a lighter secondary colour and passes at 7.3–8.5). The orange is a **both-theme** defect — and fixing it means darkening the orange for text/white-on-orange use, not just lightening backgrounds. `#e85416` needs to reach roughly **4.5:1 against white**, which requires a darker step from the existing `--stak-accent-700`/`-800` range; the 50–900 ramp already available makes this a token swap rather than a new colour.

### 3.2 Alt text

**6 of 18 `<img>` elements have no `alt` attribute** (33% of images). Unverified: whether any are decorative-only by intent.

### 3.3 ARIA labels

- **0** `aria-label` / `aria-labelledby` on form controls (correct, since visible labels are used — see 3.4).
- **5 icon-only buttons carry no accessible name** (static scan). Confirmed live: `#togglemenu` (the mobile nav toggle — the *only* control for mobile navigation) contains just `<i class="icofont-navigation-menu"></i>` with no `aria-label` and **no `aria-expanded`**, so assistive tech can neither identify it nor learn the sidebar's state. Also confirmed live: a topbar icon-only `type="submit"` button with no name.
- Positives: `aria-label="Toggle dark mode"` on the theme switch; `aria-label="Actions for <record name>"` on every table row-action button; `role="dialog" aria-modal="true" aria-labelledby="modal-createProject-title"` on `<x-ui.modal>`; `nav aria-label="breadcrumb" aria-current="page"` in `<x-ui.breadcrumbs>`.

### 3.4 Form audit — are inputs bound to labels?

Sampled live on `/clients/create` (5 visible controls): **all 5 resolve to `label[for]`.** The create form uses explicit `for`/`id` pairs throughout, which is the correct pattern and better than `aria-label`. Static scan: **68 of 104** visible inputs carry an `id` — so ~36 rely on a wrapping or adjacent label, which is valid HTML and was spot-verified as fine on the sampled page.

**Gaps found on other surfaces (live):**
- The topbar search input is **placeholder-only** — no label, no `aria-label`. Placeholders are not accessible names.
- The index filter `<select name="status">` on `/projects` resolves to **NONE** (no label association).
- `aria-invalid` support: **0** occurrences — validation state is conveyed visually only.
- No `fieldset`/`legend` grouping anywhere (0 occurrences).
- `<x-ui.field>`, which implements label + error + help + `required`, is used **0 times** — so every form re-implements this by hand.

### 3.5 Focus states and keyboard navigation

- **62 `:focus-visible` rules** in the compiled CSS; **0 of 13** dashboard focusable elements uncovered. Ring is defined via `--stak-focus-ring` with `outline: none` correctly paired with a replacement box-shadow (the 15 `outline: none` declarations in the SCSS are all accompanied by a ring) — no "outline removed with nothing in its place" cases found.
- `[x-cloak] { display: none !important }` is defined globally (`app.scss:53`), so Alpine-driven UI does not flash unstyled.
- Real caveat on method: **keyboard traversal could not be driven in this environment** — the preview webview does not deliver `Tab` events and does not advance `requestAnimationFrame`. Focus coverage was therefore established by extracting every `:focus-visible` rule from the stylesheets and testing each focusable element against the cleaned selector list. This proves a *rule exists and matches*; it does not prove tab order is sensible. **Tab order is unverified.**
- Known keyboard-relevant gap: the mobile nav toggle's missing `aria-expanded` (3.3).

---

## 4. Responsiveness

### 4.1 Breakpoints actually in use

14 distinct breakpoints (frequency in parentheses): `1024px` (10), `768px` (9), `900px` (8), `767px` (4), `767.98px` (3), `1199.98px` (2), `575.98px` (2), `1023.98px` (2), `1280px`, `991.98px`, `680px`, `660px`, `568px`, `380px`.

There is no coherent scale. Bootstrap's four canonical steps (`575.98`, `767.98`, `991.98`, `1199.98`) coexist with ten custom additions and two pairs that mean nearly the same thing (`768` / `767.98`, and `1024` / `1023.98`). Any future layout change has to reason about all 14.

### 4.2 The layout failure below 1200px — confirmed root cause

`resources/scss/structure/_startbar.scss`, inside `@include media-breakpoint-down(xl)` (line 283):

```scss
@include media-breakpoint-down(xl) {

  // @media (max-width: 1023.98px) {
  body[data-sidebar-size="collapsed"] {
    .startbar {
      // display: none;
      margin-left: calc(var(--#{$prefix}startbar-width) * -1);
    }
  }

  .page-wrapper {
    .page-content {
      margin-left: 0;
    }
  }
```

The rule that hides the sidebar is **commented out at line 288**, and the wrapper media query is commented out at 285 while its inner `body[data-sidebar-size="collapsed"]` scope no longer matches the default state. Verified in the compiled CSS:

- base: `.page-content { width:100%; margin-left: var(--bs-startbar-width); … }` — unconditional
- `@media (max-width: 1199.98px)`: `.page-content { width:100%; transition:.3s; margin-left:0 }` **and nothing that hides `.startbar`**
- A full scan of every media block found **no** `display:none` or off-canvas `transform` ever applied to `.startbar` itself — the only `display:none` rules in that range target `.startbar-menu .navbar-nav .menu-*` children.

### 4.3 Measured behaviour

| Viewport | Sidebar | `.page-content` | Overlap | Usable content | Horizontal page scroll |
|---|---|---|---|---|---|
| **375px** (phone) | `left:0 right:270 w:270`, `display:block`, `visibility:visible`, `transform:none`, `z-index:1005` | `left:0`, `margin-left:0` | **270px** | **105px of 375** | no |
| **768px** (tablet) | same, fully painted | `left:0`, `margin-left:0` | **270px** | 498px of 768 | no |
| **1440px** (desktop) | `w:270` | `left:270` | 0 | correct | no |

At 375px the sidebar occupies **72% of the viewport** on first load. At 768px, a 7-column table with a natural width of 711px sits inside a full-width container whose leading 270px are *underneath* the sidebar — and it does **not** scroll to compensate (the wrapper is wider than its own content, so `scrollWidth > clientWidth` is false). The covered columns are simply unreadable.

The hamburger **does** work: clicking `#togglemenu` sets `body[data-sidebar-size="collapsed"]`, which moves the sidebar to `margin-left: -270px` and restores the full 375px content width (verified live). So the defect is not "mobile nav is broken" — it is **"mobile nav starts in the wrong state, with no backdrop and no label."**

At ≥1200px the layout is correct (verified at 1440px: content starts at x=270, sidebar 270px, zero overlap, no overflow).

*Inference (not measured):* 1024–1199px falls in the same `max-width: 1199.98px` block, so the overlap is expected to persist there too.

### 4.4 A rendering caveat that matters for the report itself

This webview does not advance `requestAnimationFrame`, so **CSS transitions freeze at their start value**. This produced two false readings that I caught and discounted:

1. At 375px I first measured `contentLeft: 270` and a 628px document scroll width. Both were `.page-content`'s `margin-left` transition (270 → 0) frozen mid-flight. Measured again with transitions disabled, the settled values are `margin-left: 0` and no horizontal scroll. **The responsive numbers in 4.3 are the settled ones.**
2. In dark mode the topbar and sidebar initially computed to `rgb(255,255,255)` — which would have been a severe dark-mode bug. With transitions disabled they compute to `rgb(32,34,33)` = `#202221`, exactly the declared `$topbar-bg-dark` / `$startbar-bg-dark`. **Dark-mode theming is correct.** There is no dark-mode surface bug.

The underlying code smell that made this possible is real, though: those containers animate with bare `transition: 0.3s`, i.e. `transition-property: all`. See UX-05.

### 4.5 Table degradation on small screens

- **32** raw `<table>` elements across the views; **13** files wrap them in `.table-responsive`.
- **Zero** stacked / alternate mobile representation exists anywhere: `data-label`, `table-stacked` and `d-md-none` card-list patterns all return **0 matches** across all 122 views.

So tables do **not** degrade to an alternate view on small screens. Where wrapped, they scroll horizontally *once the sidebar overlap is fixed*; where not wrapped (19 of 32 tables), they simply overflow.

---

## 5. Interaction Consistency

### 5.1 Buttons, fields, dropdowns — measured on `/clients` at 1440px

**Buttons: 20 instances, 5 distinct geometries on one page.**

| Class | Height | Radius | Padding | Font size | Weight |
|---|---|---|---|---|---|
| `.btn.btn-light border-0` | 35.1px | 6.4px | 6px 15.2px | **13px** | 500 |
| `.btn.btn-light` | 38.0px | 6.4px | 8.272px 15.2px | **12.992px** | 500 |
| `.btn.btn-sm.btn-light border-0` | 27.6px | **4px** | 4.8px 9.6px | **12px** | 500 |
| `.btn.btn-link.btn-sm` | — | 4px | 0 | 12px | 500 |
| `.btn.btn-danger.stak-submit` | — | 6.4px | 8.272px 15.2px | 12.992px | 500 |

Two radii (6.4 / 4), **three** font sizes (13 / 12.992 / 12), and heights of 27.6 / 35.1 / 38px. The `12.992px` value is the giveaway: it is an ad-hoc rem (`0.812rem`) rather than a step on any scale, and it sits one hundredth of a pixel away from 13px elsewhere. Buttons are consistent in *radius family* and inconsistent in *type size and height*.

**Fields: 1 geometry — consistently 38px tall, 6.4px radius, 12.992px text.** The form controls are the most consistent element in the UI.

**Feedback/transition:** every one of those buttons computes `transition-duration: 0s` — button hover states are not animated at all, despite the motion tokens existing. Motion is concentrated in layout chrome (the 18 `transition: 0.3s` declarations on startbar/topbar) and absent from the controls users actually hover.

### 5.2 State coverage by module

Counts of state-handling markers per module directory (empty-state / loading / error / toast / inline styles):

| Module | views | empty-state | loading | error | toast/flash | inline `style=` |
|---|---|---|---|---|---|---|
| clients | 4 | 6 | 8 | 28 | 0 | 1 |
| projects | 5 | 4 | 7 | 4 | 0 | 2 |
| tasks | 5 | 3 | 5 | 2 | 0 | 3 |
| invoices | 8 | 3 | 10 | 18 | **0** | **29** |
| payments | 5 | 1 | 5 | 6 | 0 | 0 |
| messages | 3 | 4 | 5 | 0 | 0 | 1 |
| **calendar** | 1 | **0** | **0** | 2 | **0** | **10** |
| **portal** | 8 | 5 | **0** | 10 | 5 | 2 |
| profile | 4 | 0 | 1 | 15 | 1 | 2 |
| auth | 6 | 0 | **0** | 11 | 4 | 0 |
| components | 43 | 0 | 42 | 6 | 32 | 21 |

- **Calendar is the least-complete module**: no empty state and no loading state across its single view, with 10 inline styles.
- **Portal has no loading state at all** across 8 views, despite being the surface an external client sees.
- **Invoices carry 29 inline `style=` attributes** — the highest in the app — and no toast/flash handling.
- **Auth has no loading state** on submit.
- Clients is best-covered (empty + loading + error). Note `error` counts include `@error`, `text-danger` and `invalid-feedback`, so they mix inline-validation and destructive-action styling.

### 5.3 Toasts and modals

- **Toasts** are a single shared implementation (`<x-ui.toast>` + an Alpine `toast` store) used 32 times in the component layer, and `UndoDeleteTest` asserts deletion flashes an undo action — good, and tested.
- **Modals** are unified on one shell with `role="dialog"`, `aria-modal`, `aria-labelledby`, a ghost close button, an entrance animation honouring `prefers-reduced-motion`, and a footer with a spinner + `aria-busy` primary button. Rendered geometry is consistent across the project, task and invoice modals.
- **Inconsistency that stands out:** the modal *shell* is consistent, but **create actions are split between modals and full pages**. Projects, tasks, invoices and payments each expose **both** a modal on the index and a dedicated `/create` route; clients uses a full page. A user who learns "New Client opens a page" is wrong the moment they click "New Project". Two routes also exist for invoice authoring (`/invoices/create` and `/invoices/create-flow`), i.e. two competing invoice flows.
- **Breadcrumbs** exist (`<x-ui.breadcrumbs>`, 5 uses) but are absent on the Clients index.

---

## 6. Perceived Performance

### 6.1 Payload — measured live on `/dashboard` (`performance.getEntriesByType('resource')`)

| Resource | Transferred (local, uncompressed) | gzip |
|---|---|---|
| `/build/assets/app-DL94nAGw.css` | **319.3 KB** | 46.9 KB |
| `/build/assets/app-1xJHNo6J.css` | **337.6 KB** | 49.9 KB |
| `/build/assets/icons-CS1kLzXE.css` | **261.3 KB** | 53.1 KB |
| **CSS total** | **918.2 KB (3 stylesheets)** | **149.9 KB** |
| `/build/assets/app-DFGxy66W.js` | 235.2 KB | 75.6 KB |
| `icofont-CegLT4Ez.woff2` (icon font) | **525.3 KB** | — |
| 3× Google Fonts `woff2` subsets (Be Vietnam Pro) | ~63.6 KB | — |
| Google Fonts CSS (third-party) | 0.6 KB | — |
| **Grand total, first load** | **≈1.74 MB** | ≈363 KB |

DOM: **502 nodes**, 60.4 KB of markup. Because all three stylesheets and the JS are declared in the shared layout (`@vite(['resources/scss/app.scss','resources/scss/icons.scss','resources/js/app.js'])`), this payload is **fixed per page** — it is not a dashboard-specific cost.

### 6.2 The app stylesheet is downloaded twice — 100% of the first copy is redundant

`resources/js/app.js` line 5 does `import '../scss/app.scss'`, *and* `resources/scss/app.scss` is declared as its own Vite entry in `@vite`. Vite therefore emits two independent stylesheets and the layout links both.

Rule-by-rule comparison of the two built files:

- `app-DL94nAGw.css` (from the explicit `app.scss` entry): 326,947 B, **3,476 rules**
- `app-1xJHno6J.css` (from `app.js`): 345,736 B, **3,613 rules**
- Rules present in *both*: **3,359**
- Rules unique to `app-DL94nAGw.css`: **0**
- Rules unique to `app-1xJHno6J.css`: **121** (flatpickr + datepicker overrides, pulled in via JS)

So **the entire explicit entry is a strict subset** — 326,947 raw bytes / **46.9 KB gzipped downloaded, parsed and discarded on every single page load.** One line fixes it, and the second copy must be kept because it is the superset.

### 6.3 Icon fonts — 67% of the icon CSS is unreachable

`resources/scss/icons.scss` imports three families (`plugins/icofont`, `plugins/fontawesome`, `plugins/line-awesome`). The built `icons-CS1kLzXE.css` contains **6,599 rule blocks** and **14 `@font-face` declarations**:

| Family | Rules | Bytes of rule text | References in Blade |
|---|---|---|---|
| FontAwesome (`fa-*`) | **2,522** | 54,536 | **0** |
| Line Awesome (`la-*`) | **1,901** | 41,502 | **0** |
| Icofont | 2,128 | 54,304 | **183** |
| other | 48 | — | — |

**4,423 of 6,599 rules (67%) style icon families that appear zero times in the codebase.** 13 of 14 `@font-face` declarations are for unused families.

The one family in use costs **525.3 KB** for a single `woff2`. `public/build` ships **5.17 MB of font files across 25 files**, the largest being two Line Awesome SVGs at 927 KB and 923 KB.

### 6.4 Font loading, FOUC and layout shift

- **`font-display: block` on 10 `@font-face` rules** (`auto` on 3). `block` is the worst choice for an icon font: text/icons stay invisible for up to 3s before falling back. Combined with a 525 KB file and no preload, this is the mechanism behind the "slow network detected / fallback font" warning observed in the console on every load.
- **No `rel="preload"` for any font.** `preconnect` to `fonts.googleapis.com` and `fonts.gstatic.com` *is* present (good), but the icon font cannot be discovered until `icons.css` has parsed — an extra round trip on the critical path.
- **Google Fonts is loaded as a render-blocking third-party stylesheet** from the layout head.
- **Dark-mode FOUC: correctly prevented.** A blocking inline `<script>` in `<head>` reads `localStorage['stak-theme']` and sets `data-bs-theme` *before* `@vite` is emitted. Verified in source (`app.blade.php` lines 11–18) and live.
- **Alpine FOUC: prevented.** `[x-cloak] { display: none !important }` is global, with 21 `x-cloak` attributes in use.
- **CLS numbers: unverified** (see header). Structurally, the risk is low for the shell (fixed-height topbar, fixed-width sidebar, no image-driven reflow in the chrome) and concentrated in the 525 KB icon font, whose `block` display property *deliberately* withholds glyphs and can shift inline icon+label rows when it swaps in.

---

## 7. Core User Flows

Traced against the real route table (114 routes) and the rendered pages. Friction items are marked **[F]**; inconsistencies **[I]**.

### 7.1 Agency registration → dashboard
`GET /register` → `POST /register` → `GET /dashboard`.
Register exists and is self-serve. **No loading/disabled state on the auth submit button** (0 loading markers across 6 auth views) **[F]** — on a route that hashes a password, the button gives no feedback. After registration there is no onboarding step or "create your first client" empty-state CTA path beyond the dashboard's own affordances.

### 7.2 Dashboard → create a client
`/dashboard` → "New Client" (primary CTA in the page header — verified present) → `GET /clients/create` (full page) → submit → index.
The CTA placement is correct and consistent. **[I]** This is a full page while Projects/Tasks/Invoices create via modal, so the interaction model changes between modules.

### 7.3 Manage clients
`/clients` → row → `/clients/{client:slug}`.
Slug URLs are readable and non-guessable-by-ID. **[F]** Clients index has **no breadcrumbs** while other modules do. **[F]** Portal access is a *four*-endpoint sub-flow on the client (`portal-link`, `portal-password`, `portal-revoke`, `invite`) surfaced as separate actions — a reasonable design, but the client's own password is set by the agency, and there is no in-page explanation of portal state (invited / password-set / revoked) that I could verify.

### 7.4 Create a project
Two paths: the index modal (`modal-createProject-title` confirmed in the DOM, with combobox + pill-select + currency-input + 2 date-pickers, no native `<select>` or `type="date"`) and `GET /projects/create`. **[I]** Duplicated flow; the modal is the one users see.

### 7.5 Invoice
Two authoring paths: `/invoices/create` (modal form) and `/invoices/create-flow` (the multi-step wizard with a live paper preview). **[I]** Two competing flows for the same object is the single largest flow inconsistency in the app.
`/invoices/create-flow` was verified working end-to-end in an earlier pass (combobox selection syncs the wizard, line items render, invoice number and address line now populate). **[F]** The creator carries **29 inline `style=` attributes** and has **no toast/flash handling**.

### 7.6 Payment
Agency: `/payments` + modal. Client: `/portal/invoices/{invoice:invoice_number}` → `POST /portal/invoices/{invoice}/pay` (Stripe Checkout) → `/portal/invoices/{invoice}/paid`, with `POST /stripe/webhook` reconciling. The non-sequential invoice number in the URL is correct for emailed documents. **[F]** The portal has **no loading state on any of its 8 views**, on the one flow where a third party is waiting on a redirect to a payment provider.

### 7.7 Client portal
`/portal/login` (not `/client/login` — `/client/{path?}` is a legacy catch-all that 301s, so old links still work). Portal nav is reduced to dashboard / invoices / messages.
**[F]** There is **no `/portal/settings` route** (the earlier specification called for one); the only self-service is `portal/password-setup/{token}` and `POST /portal/password-setup`, so once a client has set a password they have no route to change it. **[F]** `/portal` correctly uses the bare path rather than `/portal/dashboard`, and the legacy path redirects.

### 7.8 Cross-cutting flow observations
- **Notices/attention:** the dashboard surfaces stat cards plus an insight card; whether it aggregates *overdue invoices + tasks due + unread messages* into a single "needs attention" block was not verified in this pass.
- **Copy consistency:** required-field convention has been normalised (no asterisks; optional fields labelled).
- **Legacy URLs:** every numeric-ID route has a redirect, so emailed/bookmarked links from before the URL overhaul resolve. This is well done and is the flow requirement most often skipped.

---

## 8. Component Inventory

43 components exist — 29 in `resources/views/components/`, 14 in `components/ui/`.

### 8.1 `x-ui.*` — the intended design system

| Component | Uses | Props | Assessment |
|---|---|---|---|
| `ui.submit-button` | **35** | `form, label, savingLabel, icon, variant` | Best-adopted. Loading state + `aria-busy`, consistent. |
| `ui.combobox` | 11 | `name, options, selected, placeholder, searchable, emptyMessage, createUrl, createLabel, invalid, required` | Adopted in 7 form partials. Rich, consistent API. |
| `ui.date-picker` | 8 | `name, value, placeholder, min, max, id, altFormat, invalid` | Adopted. Wraps flatpickr; submits `Y-m-d`. |
| `ui.breadcrumbs` | 5 | `items[]` | Consistent, correct ARIA. Under-used (absent on Clients index). |
| `ui.stat-card` | 5 | `label, value, hint, icon, accent, href` | Adopted on dashboards. |
| `ui.pill-select` | 4 | `name, options, selected, tones, invalid` | Adopted. Semantic tones rather than defaulting to orange — correct. |
| `ui.currency-input` | 3 | `name, value, symbol, decimals, id, invalid` | Adopted. |
| `ui.button` | **1** | `variant(6), size(3), type, href, icon, loading` | **Effectively unused** vs 162 raw `.btn`. |
| `ui.page-header` | **1** | `title, subtitle` | **Effectively unused**; headers hand-built per view. |
| `ui.delete-confirm` | 1 | `description, method` | Correct choice over `confirm()`; used on project delete only. |
| `ui.card` | **0** | `title, flush` | Dead. 172 hand-rolled cards. |
| `ui.table` | **0** | *(none)* | Dead. 32 raw tables. |
| `ui.field` | **0** | `label, name, error, help, required, id` | Dead. This is *why* labels/errors are re-implemented and why `aria-invalid` usage is 0. |

### 8.2 Naming, props and variant consistency

- **Prop naming is coherent**: `variant`/`size` on `ui.button`, `status` tones via `tones` on `ui.pill-select`, `invalid` shared across all four input components, `id` shared across the three form controls. No conflicting conventions found.
- **`ui.button` declares six variants** (`primary, secondary, ghost, danger, outline-danger, outline-primary`) and three sizes, which is a sensible vocabulary — but with one use, none of those variants are proven in situ.
- **`ui.table` declares no props at all** yet passes `$attributes` through — so it cannot carry a caption, empty state, or column config, which is a plausible reason nobody adopted it.
- **Two parallel namespaces** (`components/` and `components/ui/`) with no documented boundary: `stat-card` lives in `ui/` while the older `stat-tile` sits in `components/` and is **unused**, alongside `primary-button`/`secondary-button`/`text-input`/`input-label`, which are Breeze-era leftovers now superseded by `ui.*`.
- **14 unused components**: `danger-button`, `faq-item`, `feature-tile`, `input-label`, `pricing-tier`, `primary-button`, `secondary-button`, `stat-tile`, `testimonial-card`, `text-input`, `ui.card`, `ui.field`, `ui.table`, `workflow-step`. Five of these (`primary-button`, `secondary-button`, `text-input`, `input-label`, `danger-button`) are superseded Breeze scaffolding and are safe deletions; `ui.card`/`ui.field`/`ui.table` are *intended* infrastructure that was never wired up.
- **`testimonial-card`, `pricing-tier`, `faq-item`, `feature-tile`, `workflow-step`** are marketing/landing components unused by the app shell — they may be intentional `welcome.blade.php` assets; unverified.

---

## 9. Technical Debt Register (UX/UI)

Sorted by severity. `Fix` names the smallest change that removes the defect.

| ID | Severity | Finding | Impact | Fix |
|---|---|---|---|---|
| **UX-01** | **HIGH** | Sidebar is never hidden below 1200px — `_startbar.scss:288` has `// display: none;` commented out inside `media-breakpoint-down(xl)`, while `.page-content{margin-left:0}` applies. Measured: 270px overlap, 105px usable at 375px, 498px at 768px with a 711px-wide table's leading columns underneath. | The app is unusable on phones and tablets. Every mobile visitor gets a nav panel covering 72% of their screen with no backdrop. | Restore the off-canvas rule in that media block (`display: none` for the default state, or a `-100%` transform), give the sidebar a closed default, and render `.startbar-overlay` so the open state is dismissible. |
| **UX-02** | **HIGH** | Brand orange fails WCAG AA with text: white on `#e85416` = **3.68:1** (used by `.btn-primary` at 13px, the notification badge at 10px) and orange on white = **3.68:1** (active nav). 9/18 sampled light-mode elements fail AA. | Accessibility failure on the most-clicked control in the product; blocks WCAG 2.1 AA conformance. | Point primary-button/white-text and orange-text usages at a darker accent step (`--stak-accent-700`/`-800` already exist) to reach ≥4.5:1; keep `#e85416` for fills behind large text only. |
| **UX-03** | **HIGH** | Design-system primitives unused: `x-ui.card` 0 uses vs 172 hand-rolled `.card`; `x-ui.table` 0 vs 32 raw `<table>`; `x-ui.field` 0 vs ~98 raw form controls; `x-ui.button` 1 vs 162 raw `.btn`. | Every screen can drift independently — which is exactly what the typography/radius/shadow sprawl shows. No leverage from fixing a component once. | Wire the CRUD index/show/create views onto `ui.card`/`ui.table`/`ui.field`/`ui.button`, module by module, deleting the equivalent hand-rolled markup each time. |
| **UX-04** | **HIGH** | The app stylesheet is emitted and downloaded **twice**: `app.js` imports `../scss/app.scss` *and* it is a Vite entry. All 3,359 distinct rules of the explicit entry exist in the other copy; **0 rules are unique**. 326,947 B / 46.9 KB gzip discarded per page load. | ~47 KB gzipped of dead transfer plus a full duplicate parse/stylesheet on every page. | Remove `resources/scss/app.scss` from the `@vite([...])` call in all three layouts (the `app.js` copy is the superset — it already includes flatpickr). |
| **UX-05** | **HIGH** | **102 distinct `font-size` values** (42 in `componets/` alone), **70 distinct radii** (30 in `componets/`), **55 distinct box-shadows**, **zero spacing tokens**, and 18 bare `transition: 0.3s` (untokenised 300ms animating *all* properties) despite `--stak-dur-ui: 220ms`. Type/radius/shadow/motion tokens exist but are near-unused. | Visual inconsistency is measurable on one screen (5 button geometries, 3 font sizes). `transition: all` is the worst-performing transition form and caused the frozen-animation artifacts in this very audit. | Export `--stak-text-body/small/micro`; collapse font sizes onto the 6-step scale; map radii to the 5 radius tokens; replace `transition: 0.3s` with `var(--stak-dur-ui) var(--stak-ease-out)` listing explicit properties; add a spacing scale and adopt it in new/edited rules. |
| **UX-06** | **MEDIUM** | `kbd` keyboard hint renders at **1.03:1** in light mode and 1.44:1 in dark — invisible. Bootstrap's `kbd` sets `color: var(--bs-body-bg)` and `.bg-light` overrides only the background. | A visible-but-unreadable affordance in the topbar; looks like a rendering bug. | Style `kbd` explicitly (ink colour over a subtle surface) instead of relying on Bootstrap's inverted default plus `.bg-light`. |
| **UX-07** | **MEDIUM** | Muted/secondary text fails AA in light mode: `.text-muted` = **2.49:1** on the page background, **2.63:1** on white, at 13px. (Dark mode passes at 7.3–8.5.) | Every subtitle, helper line and footer is hard to read for low-vision users; light mode only. | Darken `--bs-secondary-color` for light theme to reach ≥4.5:1 on `#f7f9fb` and `#ffffff`. |
| **UX-08** | **MEDIUM** | 67% of the icon CSS is unreachable: 2,522 FontAwesome + 1,901 Line Awesome rules (4,423 of 6,599) for families with **0** references; 13 of 14 `@font-face` rules are unused families; 5.17 MB of font files shipped. `font-display: block` ×10 plus no preload makes the one used font (525 KB) arrive late and invisibly. | 261 KB CSS + megabytes of fonts on every deploy, and the "fallback font / slow network" warning on every page load. | Drop the FontAwesome and Line Awesome imports from `icons.scss`; subset Icofont to the 58 glyphs actually used; switch to `font-display: swap` and preload the (much smaller) woff2. |
| **UX-09** | **MEDIUM** | No stacked/alternate mobile table view anywhere: `data-label`, `table-stacked`, `d-md-none` all return 0; 19 of 32 tables are not even in a `.table-responsive` wrapper. | Wide tables are unreadable on small screens even once UX-01 is fixed. | Add one shared responsive-table pattern (either stacked `data-label` rows below `md`, or guarantee every table sits in a scroll wrapper) and adopt it via `x-ui.table`. |
| **UX-10** | **MEDIUM** | Create actions are split between modals and full pages: projects/tasks/invoices/payments each expose **both** an index modal and a `/create` route; clients uses a page only. Invoice authoring has two flows (`/invoices/create` and `/invoices/create-flow`). | Users cannot form one mental model; duplicate code paths must both be maintained and styled. | Pick modals as the single create pattern for CRUD-embedded objects, retire the duplicate `/create` entry points, and choose one invoice-authoring flow. |
| **UX-11** | **MEDIUM** | Icon-only controls without accessible names: `#togglemenu` (the only mobile-nav control, no `aria-label`, no `aria-expanded`), a topbar icon-only submit, and the messages composer send button. Topbar search input is placeholder-only; `/projects` filter `<select name="status">` has no label. | Screen-reader users cannot identify these controls or learn the sidebar state. | Add `aria-label` to each, `aria-expanded` to the nav toggle, a visually-hidden label (or `aria-label`) to the search input, and label the filter selects. |
| **UX-12** | **LOW–MEDIUM** | State coverage is uneven: `/calendar` has no empty state and no loading state (10 inline styles); the **portal has no loading state across all 8 views**; auth submits have no loading state; invoices carry 29 inline `style=` attributes and no toast/flash. | Silent or blank moments on slow connections, most visibly on the client-facing payment path. | Add a shared skeleton/empty-state component usage pass to calendar, portal, auth; move the invoice creator's inline styles into the `_creator.scss` partial (already exists). |
| **UX-13** | **LOW–MEDIUM** | 14 breakpoints with no scale — BTC defaults (575.98/767.98/991.98/1199.98) mixed with 10 ad-hoc additions, including near-duplicate pairs (`768` vs `767.98`, `1024` vs `1023.98`). 16 distinct `z-index` values with toasts at 9999 and flatpickr at 99999. | Any responsive or layering change must reason about all 14 breakpoints and 16 layers. | Declare a 4–5 step breakpoint scale and a small z-index scale as tokens, then migrate. |
| **UX-14** | **LOW** | 6 of 18 `<img>` lack `alt`; **0** uses of `aria-invalid`; no `fieldset`/`legend` anywhere; 92 inline `style=` attributes (11 containing hex); 3 `<style>` blocks remain (print PDF, mail HTML, landing — the last two/three are intentional). | Minor a11y and maintainability drag. | Add `alt` (or `alt=""` if decorative); adopt `x-ui.field` so `aria-invalid` and error wiring come for free. |
| **UX-15** | **LOW** | No `/portal/settings`. Client self-service is limited to the one-time `portal/password-setup/{token}`; a client cannot change their password afterwards. | A client who forgets their password after setup has no self-service route inside the portal. | Add `/portal/settings` with password change (the earlier specification already called for it). |
| **UX-16** | **LOW** | Buttons compute `transition-duration: 0s` — no hover motion at all, while the *layout chrome* is heavily animated with `transition: all 0.3s`. | Motion is inverted from where it helps: chrome animates a lot, controls do not respond. | Add tokenised transitions to `.btn`/inputs (150–200ms, explicit properties). |

---

## 10. Recommended Roadmap

### Immediate — cheap, high impact (hours)

1. **Fix the ≤1200px layout (UX-01).** Restore the off-canvas rule in `_startbar.scss`, default the sidebar closed below 1200px, and render `.startbar-overlay`. Highest user-visible return of anything in this list.
2. **Delete the duplicate stylesheet entry (UX-04).** Remove `resources/scss/app.scss` from `@vite([...])` in the three layouts; ~47 KB gzip discarded per page-load gone, zero risk (the remaining copy is a strict superset).
3. **Fix the `kbd` hint (UX-06)** — one rule, and it currently reads as a rendering defect.
4. **Darken muted text and the primary/orange text pair (UX-02, UX-07)** — token changes only, using accent steps that already exist. This is the difference between "conforms to WCAG AA" and "does not".
5. **Add accessible names to the icon-only controls and label the topbar search and filter selects (UX-11)** — small, contained, and it unlocks keyboard/screen-reader use of mobile nav.

### Short term — design-system consolidation (days)

6. **Make the typography, radius, shadow, spacing and motion tokens authoritative (UX-05).** Export `--stak-text-body/small/micro`; collapse the 102 font sizes and 70 radii onto the existing scales; add a spacing scale; replace the 18 `transition: 0.3s` with `--stak-dur-ui`/`--stak-ease-out`.
7. **Adopt the structural primitives (UX-03).** Migrate one module end-to-end (Clients is best-covered already) onto `x-ui.card` / `x-ui.table` / `x-ui.field` / `x-ui.button`; then Projects, then Invoices.
8. **Delete the 14 dead components**, starting with the 5 superseded Breeze leftovers, and document the `components/` vs `components/ui/` boundary.
9. **Audit icon fonts and fonts (UX-08).** Drop FontAwesome + Line Awesome, subset Icofont, switch to `font-display: swap`, preload the reduced file.
10. **Unify create flows (UX-10).** One pattern for CRUD create; retire the duplicate `/create` routes and one of the two invoice flows.

### Medium term — accessibility and responsiveness overhaul (weeks)

11. **WCAG 2.1 AA sweep** with automated contrast checks in CI, covering every module in both themes (this audit verified the dashboard; the rest of the app is unmeasured).
12. **Real mobile support (UX-09):** a shared responsive-table component, verified at 375/768/1440 on every index page, plus the responsive pass across the other 13 breakpoints.
13. **Complete the state matrix (UX-12):** skeleton loading, tailored empty states and error states on calendar, portal, auth and invoices; move the creator's 29 inline styles into SCSS.
14. **Keyboard and screen-reader pass** on the flows in §7, including tab order verification (unverified in this audit) and modal focus trapping.
15. **Stand up the measurement that was missing here:** wire a real CLS/LCP budget and a contrast check into CI, so regressions in §3 and §6 are caught rather than re-audited.

---

## Appendix A — Environment notes

- MySQL (Laragon, `mysql-8.4.3-winx64`) and the Reverb WebSocket server had to be started to run this audit; `artisan serve` on `127.0.0.1:8000` serves built assets.
- The preview webview does not composite, so `preview_screenshot` failed and `requestAnimationFrame` never advanced. All conclusions were reached through **measured geometry, computed styles and the compiled CSS**, which is why the two false readings in §4.4 were caught rather than reported.
- Contrast was measured with transitions disabled. Reports of dark-mode white surfaces are **artifacts** and were disproven; dark-mode surfaces are correct.

## Appendix B — Raw measurements index

SCSS: 56 files / 38,956 lines · 95 custom properties · 137 hex (104 one-off) · 49 `rgba()` · 388 `font-family` (19 distinct) · 102 font sizes · 70 radii · 55 box-shadows · 18× `transition: 0.3s` · 0 spacing tokens · 14 breakpoints · 16 z-index values.

Views: 122 files · 43 components (14 unused) · 92 inline `style=` (11 with hex) · 3 `<style>` blocks · 104 visible inputs (68 with `id`, 0 `aria-label`) · 18 images (6 without `alt`) · 5 icon-only buttons without an accessible name · 162 raw `.btn` · 172 raw `.card` · 32 raw `<table>` (13 wrapped) · 98 raw form controls · 5 raw `<select>` · 1 `input[type=date]`.

Build: `app-DFGxy66W.js` 240,863 B (gzip 77,376) · `app-1xJHNo6J.css` 345,736 B (gzip 51,075) · `app-DL94nAGw.css` 326,947 B (gzip 48,022, **100% redundant**) · `icons-CS1kLzXE.css` 267,527 B (gzip 54,420, **67% unreachable**) · fonts 5.17 MB / 25 files · `public/build` 6.5 MB.

Live `/dashboard` first load: 3 stylesheets totalling 918.2 KB · 1 script 235.2 KB · icon font 525.3 KB · 3 Google font subsets 63.6 KB · 502 DOM nodes · 60.4 KB markup.

Keyboard-free test suite: 259 passed, 1 skipped, 847 assertions.
