"""
Subset IcoFont to the glyphs actually used by STAK.

Inputs:
  audit-tmp/used-icons.txt   - one icofont-<name> per line (from grep of views+js)
  resources/scss/plugins/_icofont.scss - the full 6,475-line IcoFont stylesheet
  resources/fonts/icofont.woff2 / .woff - the full font

Outputs:
  public/fonts/icofont-subset.woff2 / .woff
  resources/scss/plugins/_icofont.scss  - rewritten in place (backup first)
"""
import re
import subprocess
import shutil
import sys

USED_FILE = "audit-tmp/used-icons.txt"
SCSS = "resources/scss/plugins/_icofont.scss"
FONT_TTF = "resources/fonts/icofont.ttf"
OUT_WOFF2 = "public/fonts/icofont-subset.woff2"
OUT_WOFF = "public/fonts/icofont-subset.woff"

used = sorted({l.strip() for l in open(USED_FILE) if l.strip()})
names = [u.removeprefix("icofont-") for u in used]
print(f"used glyph classes: {len(names)}")

scss_text = open(SCSS + ".bak", encoding="utf-8").read()  # full original glyph map

# Map glyph class name -> codepoint from the SCSS.
# SCSS content values look like:  content: "\ea5c";
cp = {}
for m in re.finditer(
    r'\.icofont-([a-z0-9-]+):before\s*\{\s*content:\s*"\\([0-9a-fA-F]{4})"\s*;?\s*\}',
    scss_text,
):
    cp[m.group(1)] = m.group(2)

missing = [n for n in names if n not in cp]
if missing:
    print(f"ERROR: no codepoint found for: {missing}")
    sys.exit(1)

unicodes = [cp[n] for n in names]
print(f"codepoints resolved: {len(unicodes)}")

# Subset the TTF (has all glyphs; woff2/woff are containers of the same).
# --no-layout-closure keeps exactly the requested unicodes.
subprocess.run(
    [
        "pyftsubset",
        FONT_TTF,
        f"--output-file={OUT_WOFF2}",
        "--flavor=woff2",
        f"--unicodes={','.join(unicodes)}",
        "--no-layout-closure",
        "--layout-features=",
        "--no-hinting",
        "--desubroutinize",
    ],
    check=True,
)
subprocess.run(
    [
        "pyftsubset",
        FONT_TTF,
        f"--output-file={OUT_WOFF}",
        f"--unicodes={','.join(unicodes)}",
        "--no-layout-closure",
        "--layout-features=",
        "--no-hinting",
        "--desubroutinize",
    ],
    check=True,
)

# Rewrite the SCSS: keep the header, swap @font-face to the subset + swap,
# keep the base class block, then only the used glyph rules.
font_face = """@font-face {
  font-family: IcoFont;
  font-weight: 400;
  font-style: Regular;
  font-display: swap;
  src: url('/fonts/icofont-subset.woff2') format("woff2"),
    url('/fonts/icofont-subset.woff') format("woff");
}"""

base = re.search(
    r'(\[class\*=" icofont-"\],\s*\[class\^="icofont-"\] \{.*?\})',
    scss_text,
    re.S,
).group(1)

glyph_rules = []
for name in names:
    m = re.search(
        r'(\.icofont-' + re.escape(name) + r':before\s*\{\s*content:\s*"\\' + cp[name] + r'"\s*;?\s*\})',
        scss_text,
    )
    glyph_rules.append(m.group(1))

out = f"""/*!
* IcoFont subset for STAK - {len(names)} glyphs actually used by the app.
* Regenerate with: python audit-tmp/subset_icofont.py
* Full upstream font + stylesheet kept in git history (2026-09-23).
*/
{font_face}

{base}

""" + "\n".join(glyph_rules) + "\n"

shutil.copy(SCSS, SCSS + ".bak")
open(SCSS, "w", encoding="utf-8").write(out)
print(f"wrote {OUT_WOFF2} ({len(open(OUT_WOFF2,'rb').read())} bytes)")
print(f"wrote {OUT_WOFF} ({len(open(OUT_WOFF,'rb').read())} bytes)")
print(f"wrote trimmed {SCSS}")
