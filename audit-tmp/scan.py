import os, re, collections, json, sys

ROOT = '.'
SCSS_APP = []      # app-authored SCSS (excludes plugins/ and config/)
SCSS_TEMPLATE = [] # template-inherited SCSS
BLADE = []

for base, dirs, files in os.walk('resources/scss'):
    for f in files:
        if not f.endswith('.scss'):
            continue
        p = os.path.join(base, f).replace('\\', '/')
        if '/plugins/' in p or '/config/' in p:
            SCSS_TEMPLATE.append(p)
        elif f == '_tokens.scss':
            continue
        else:
            SCSS_APP.append(p)

for base, dirs, files in os.walk('resources/views'):
    for f in files:
        if f.endswith('.blade.php'):
            BLADE.append(os.path.join(base, f).replace('\\', '/'))

def read(p):
    return open(p, encoding='utf-8', errors='replace').read()

hexre = re.compile(r'#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6})\b')
rgbare = re.compile(r'rgba?\(\s*\d+\s*,\s*\d+\s*,\s*\d+(?:\s*,\s*[\d.]+)?\s*\)')
fontfam = re.compile(r'font-family\s*:\s*([^;}]+)')
fonsize = re.compile(r'font-size\s*:\s*([^;}]+)')

out = {}

# ---- 1. hardcoded colours in app SCSS ----
scss_hex = collections.Counter()
scss_rgba = collections.Counter()
for p in SCSS_APP:
    s = read(p)
    for m in hexre.findall(s):
        scss_hex[m.lower()] += 1
    for m in rgbare.findall(s):
        scss_rgba[re.sub(r'\s+', '', m)] += 1
out['scss_hex_distinct'] = len(scss_hex)
out['scss_hex_total'] = sum(scss_hex.values())
out['scss_hex_top'] = scss_hex.most_common(22)
out['scss_rgba_distinct'] = len(scss_rgba)
out['scss_rgba_total'] = sum(scss_rgba.values())
out['scss_rgba_top'] = scss_rgba.most_common(14)

# ---- 2. hardcoded colours in Blade ----
blade_hex = collections.Counter()
hex_locations = collections.defaultdict(list)
for p in BLADE:
    s = read(p)
    for m in hexre.findall(s):
        blade_hex[m.lower()] += 1
        if len(hex_locations[m.lower()]) < 4:
            hex_locations[m.lower()].append(p)
out['blade_hex_distinct'] = len(blade_hex)
out['blade_hex_total'] = sum(blade_hex.values())
out['blade_hex_top'] = [(v, n, hex_locations[v]) for v, n in blade_hex.most_common(20)]

# ---- 3. font families ----
fams = collections.Counter()
for p in SCSS_APP + SCSS_TEMPLATE:
    for m in fontfam.findall(read(p)):
        fams[' '.join(m.split())] += 1
out['scss_font_family'] = fams.most_common()
blade_fams = collections.Counter()
for p in BLADE:
    for m in fontfam.findall(read(p)):
        blade_fams[' '.join(m.split())] += 1
out['blade_font_family'] = blade_fams.most_common()

# ---- 4. font-size literals ----
sizes = collections.Counter()
for p in SCSS_APP:
    s = read(p)
    for m in fonsize.findall(s):
        v = ' '.join(m.split())
        if v.startswith('var(') or v.startswith('$'):
            continue
        sizes[v] += 1
out['scss_fontsize_literals'] = sizes.most_common(30)
out['scss_fontsize_literal_distinct'] = len(sizes)
out['scss_fontsize_literal_total'] = sum(sizes.values())

# ---- 5. inline styles in blade ----
inline = collections.Counter()
for p in BLADE:
    for m in re.findall(r'style="([^"]*)"', read(p)):
        inline[' '.join(m.split())] += 1
out['blade_inline_style_total'] = sum(inline.values())
out['blade_inline_style_distinct'] = len(inline)
out['blade_inline_style_top'] = inline.most_common(18)

print(json.dumps(out, indent=1)[:9000])
