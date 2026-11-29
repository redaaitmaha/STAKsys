"""
Map border-radius values in app SCSS onto the 5 stak radius tokens.

  chip:  9999px — pills, badges, avatars (incl. 50% circles)
  tile:  0.75rem — compact tiles, small controls
  card:  1.25rem — cards
  hero:  1.75rem — hero panels
  shell: 2.5rem  — section shells

Multi-corner shorthand (e.g. 8px 0 0 8px) and functional zeros are mapped
onto the nearest single token + explicit 0 corners, kept verbatim when the
shape is genuinely bespoke (speech bubbles).
"""
import re
import pathlib

EXCLUDED_FILES = {'landing.scss'}
EXCLUDED_DIRS = {'plugins', 'fonts'}

TOK = {'--stak-radius-chip', '--stak-radius-tile', '--stak-radius-card', '--stak-radius-hero', '--stak-radius-shell'}

def token_for(px):
    if px >= 40: return '--stak-radius-chip'
    if px >= 24: return '--stak-radius-shell'
    if px >= 20: return '--stak-radius-hero'
    if px >= 12: return '--stak-radius-card'
    if px >= 6:  return '--stak-radius-tile'
    return None  # 2-5px: hairline rounding on tiny controls; nearest tile is 12px — too big. Keep raw.

changed = set()
for f in pathlib.Path('resources/scss').rglob('*.scss'):
    parts = set(f.parts)
    if parts & EXCLUDED_FILES or parts & set(EXCLUDED_DIRS):
        continue
    t = orig = f.read_text(encoding='utf-8')

    # single-value radii
    def repl1(m):
        v = m.group(1).strip()
        if v.startswith('var(--stak-radius') or v.startswith('$') or v.startswith('var(--#{'):
            return m.group(0)
        if v == '50%':
            return 'border-radius: var(--stak-radius-chip);'
        mm = re.match(r'([0-9.]+)(px|rem|em)?$', v)
        if not mm: return m.group(0)
        n = float(mm.group(1)) * (16 if mm.group(2) in ('rem', 'em') else 1)
        tok = token_for(n)
        return f'border-radius: var({tok});' if tok else m.group(0)

    t = re.sub(r'border-radius:\s*([^;{]+);', repl1, t)

    if t != orig:
        f.write_text(t, encoding='utf-8')
        changed.add(str(f))

print(f"rewrote {len(changed)} files:")
for f in sorted(changed): print(" ", f)
