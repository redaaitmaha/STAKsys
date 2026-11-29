import io, sys

sys.stdout.reconfigure(encoding='utf-8')
p = r'C:\hranan\PHASE-REPORT-9.md'
t = io.open(p, encoding='utf-8', newline='').read()
orig = t


def rep(old, new, label):
    global t
    assert old in t, 'NOT FOUND: ' + label
    t = t.replace(old, new, 1)
    print('patched:', label)


# --- 1.5 tooling bullet: new preview tool ------------------------------------
rep(
    "* `tools/render-contact-preview.php` (new): renders the real contact page body (from `content.txt`) + the real form template through a preview-only WP shim into `kuvajmo-preview-kontakt.html`, which loads the real `style.css`/`fonts.css`.",
    "* `tools/render-preview.php` (new, replaces `tools/render-contact-preview.php`): renders the **whole site** through the real `header.php` / `front-page.php` / `page.php` / `footer.php` against a preview-only WP shim — `kuvajmo-preview/index.html` plus one file per page in `content.txt`. Menus come from `kuvajmo_menu_items()`, the same data the seed writes into WordPress, so the preview shows what a visitor sees: the header nav, the „Istraži“/„Pravno“ columns in the footer, and the form on Kontakt only.",
    '1.5 tooling bullet',
)

# --- new section 1.6: footer navigation fixes --------------------------------
rep(
    "## 2. Real test evidence (commands + output)",
    """### 1.6 Footer navigation — two real bugs found and fixed

Checking how a visitor actually reaches the pages turned up two defects:

* **The „Pravno“ column could vanish.** `kuvajmo_footer_pages()` looked up **English** slugs (`about, privacy, cookie, terms, disclaimer`) that this site never has, so the legal column rendered empty. It now reads the pages seeded from `content.txt` (the `_kuvajmo_content_key` marker) and prints their titles as they stand in WordPress.
* **The seeded `footer` menu location was rendered by no template.** The seed builds „Footer Menu“ (all 8 pages + „Podešavanja kolačića“) and attaches it to the location, but `footer.php` rendered only `primary`. `footer.php` now renders the `footer` location when it is assigned and falls back to the `content.txt` pages when it is not, so no page can be unreachable either way. (A stray backslash in the `items_wrap` placeholder was caught and fixed in the same pass.)

## 2. Real test evidence (commands + output)""",
    'new section 1.6',
)

# --- harness evidence: exit status + footer assertion ------------------------
rep(
    """===== ASSERTIONS =====
ALL CHECKS PASSED — seed is idempotent, content and menus are correct.
```""",
    """===== ASSERTIONS =====
ALL CHECKS PASSED — seed is idempotent, content and menus are correct.
exit status (captured directly, no pipe): 0
footer: bez menija -> 8 linkova ka stranicama iz content.txt; sa menijem -> stavke menija „Footer Menu“
```""",
    'harness exit status + footer assertion',
)

# --- preview evidence block --------------------------------------------------
start = t.index('**Contact page preview')
end = t.index('```', t.index('kuvajmo_pristanak')) + 3
t = t[:start] + """**Whole-site preview (`tools/render-preview.php`, real theme templates):**

```
OK  C:\\hranan/kuvajmo-preview
    fajlova: 9 -> index.html, o-nama.html, kontakt.html, politika-privatnosti.html,
            uslovi-koriscenja.html, odricanje-odgovornosti.html, politika-kolacica.html,
            autorska-prava-i-izvori-slika.html, oglasavanje.html
    meni (primary): 4 stavki, meni (footer): 9 stavki
    stilova iz teme: 1, skripti: 1
```""" + t[end:]
print('patched: preview evidence block')

rep(
    "Browser check of that file (Chromium via the preview panel, at 1280×900 and 390×760):",
    "Browser check of the Kontakt page (Chromium via the preview panel; desktop and 390 px):",
    'browser check intro',
)

# --- navigation evidence, right after the browser canvas block ---------------
anchor = "console/network errors: 0\n```\n"
rep(
    anchor,
    anchor + """
**Page reachability in the same browser (desktop 1440×900 and mobile 390×844):**

```
files rendered                      9   (index + 8 pages from content.txt)
header nav items per file           4   (Početna, Recepti, O nama, Kontakt)
footer menu items per file         13   (Istraži: 4, Pravno: 9)
pages with the contact form         1   (kontakt.html only)
current page marked (aria-current)  yes, in header nav and footer menu
click-through in the browser        Kontakt (header nav) -> /uslovi-koriscenja/ (footer) -> /autorska-prava-i-izvori-slika/
desktop 1440px                      burger hidden, nav visible, footer 3 columns side by side, overflow 0
mobile 390px                        burger toggles aria-expanded true, .navbar open, all 4 links inside the viewport, overflow 0
console errors / failed requests    0  (style.css, fonts.css, theme.js, 4 woff2 — all 200, no duplicate style.css)
```
""",
    'navigation evidence block',
)

# --- verification table rows -------------------------------------------------
rep(
    "| Privacy-policy link in the consent line | PASS (code) |",
    """| Every `content.txt` page reachable from the header nav / footer | PASS | 9 rendered files: 4 nav items, 13 footer links each; current page marked |
| Footer menu location rendered + fallback to `content.txt` pages | PASS | harness executes the real `footer.php` both ways; browser click-through of 3 pages |
| Privacy-policy link in the consent line | PASS (code) |""",
    'table rows for navigation',
)

# --- limitations bullet ------------------------------------------------------
rep(
    "* The preview file `kuvajmo-preview-kontakt.html` is a static render through a shim — it proves markup/CSS, not WordPress behaviour, and (like `kuvajmo-preview.html`) is **not** part of the zips.",
    "* `kuvajmo-preview/` is a static render through a shim (fake page store, no recipes): it proves markup, CSS and navigation, **not** WordPress behaviour, and is **not** part of the zips. Non-page links (the „Recepti“ archive) are deliberately marked `.km-preview-off` because the archive only exists with the recipes plugin active.",
    'limitations bullet',
)

io.open(p, 'w', encoding='utf-8', newline='').write(t)
print('\nlines: %d -> %d' % (orig.count('\n') + 1, t.count('\n') + 1))
