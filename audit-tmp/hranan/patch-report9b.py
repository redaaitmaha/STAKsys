import io, sys

sys.stdout.reconfigure(encoding='utf-8')
p = r'C:\hranan\PHASE-REPORT-9.md'
t = io.open(p, encoding='utf-8', newline='').read()


def rep(old, new, label):
    global t
    assert old in t, 'NOT FOUND: ' + label
    t = t.replace(old, new, 1)
    print('patched:', label)


# --- zip evidence: real numbers from the rebuild after §1.6 ------------------
rep(
    "== kuvajmo.zip ==          36 entries  416.5 KB   php: 19, css: 2, js: 1   scan: clean",
    "== kuvajmo.zip ==          36 entries  416.6 KB   php: 19, css: 2, js: 1   scan: clean",
    'zip size kuvajmo',
)

rep(
    """`kuvajmo.zip` now ships `content.txt` (14.4 KB), `inc/seed.php` (29 KB), `inc/contact-form.php`, `template-parts/contact-form.php`; **no** `child` entry remains. Banned-token scan on the extracted zips: clean.""",
    """`kuvajmo.zip` now ships `content.txt` (14.4 KB), `inc/seed.php` (29 KB), `inc/contact-form.php`, `template-parts/contact-form.php`; **no** `child` entry remains. Banned-token scan on the extracted zips: clean.

The packages were rebuilt **after** the §1.6 footer fixes and then compared byte-for-byte against the source tree: 36/36 and 11/11 files identical, 0 mismatches (the pre-§1.6 zips were stale — they still carried the old `footer.php` and `functions.php`).""",
    'zip staleness note',
)

rep(
    "| Zips rebuilt + scanned | PASS | `build-zips.py` problems: 0; 2 packages; banned-token scan clean |",
    "| Zips rebuilt + scanned | PASS | `build-zips.py` problems: 0; 36/36 and 11/11 entries byte-identical to source; banned-token scan clean |",
    'zip table row',
)

io.open(p, 'w', encoding='utf-8', newline='').write(t)
print('\nreport lines now:', t.count('\n') + 1)
