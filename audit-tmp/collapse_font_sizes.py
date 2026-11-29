"""
Collapse every font-size in the app SCSS onto the stak-ui-text type scale.

Mapping (semantic):
  <=12px  -> var(--stak-ui-text-xs)   (12px)
  ~13px   -> var(--stak-ui-text-sm)   (13px)
  14-16px -> var(--stak-ui-text-md)   (14px)
  17-20px -> var(--stak-ui-text-lg)   (18px)
  21-26px -> var(--stak-ui-text-xl)   (24px)
  27px+   -> var(--stak-ui-text-2xl)  (30px)

Excluded (intentional one-offs, documented at top of file):
  resources/scss/componets/_pages.scss   (not-found glyph art 98px)
  resources/scss/plugins/*               (vendor plugins: sweet-alert etc.)
  landing.scss                           (uses the fluid landing scale)
"""
import re
import pathlib
import sys

# intentionally left alone
EXCLUDED_FILES = {'_pages.scss', 'landing.scss'}
EXCLUDED_DIRS = {'plugins', 'fonts'}

def bucket(px):
    if px <= 12.5:  return '--stak-ui-text-xs'
    if px <= 13.4:  return '--stak-ui-text-sm'
    if px <= 16.5:  return '--stak-ui-text-md'
    if px <= 20.5:  return '--stak-ui-text-lg'
    if px <= 26.5:  return '--stak-ui-text-xl'
    return '--stak-ui-text-2xl'

def to_px(v):
    m = re.match(r'([0-9.]+)(rem|px|em|%)', v)
    if not m: return None
    n, unit = float(m.group(1)), m.group(2)
    if unit == '%': return None
    return n * 16 if unit in ('rem', 'em') else n

changed = 0
files_changed = []
for f in pathlib.Path('resources/scss').rglob('*.scss'):
    parts = {p for p in f.parts}
    if parts & EXCLUDED_FILES or parts & set(EXCLUDED_DIRS):
        continue
    t = orig = f.read_text(encoding='utf-8')

    def repl(m):
        px = to_px(m.group(1))
        return f'font-size: var({bucket(px)});' if px is not None else m.group(0)

    t = re.sub(r'font-size:\s*([0-9.]+(?:rem|px|em|%))\s*;', repl, t)
    if t != orig:
        f.write_text(t, encoding='utf-8')
        changed += 1
        files_changed.append(str(f))

print(f"rewrote {changed} files:")
for f in files_changed: print(" ", f)
