import os, re, collections, json

BLADE = []
for base, dirs, files in os.walk('resources/views'):
    for f in files:
        if f.endswith('.blade.php'):
            BLADE.append(os.path.join(base, f).replace('\\', '/'))

def read(p):
    return open(p, encoding='utf-8', errors='replace').read()

out = {}

# ---------- images without alt ----------
img_total = 0
img_no_alt = []
for p in BLADE:
    for m in re.finditer(r'<img\b[^>]*>', read(p)):
        img_total += 1
        tag = m.group(0)
        if 'alt=' not in tag:
            img_no_alt.append(p + ' :: ' + ' '.join(tag.split())[:90])
out['img_total'] = img_total
out['img_missing_alt_count'] = len(img_no_alt)
out['img_missing_alt'] = img_no_alt[:12]

# ---------- icon-only buttons: <button> whose only content is an <i> and has no label ----------
btn_total = 0
btn_unlabelled = []
for p in BLADE:
    s = read(p)
    for m in re.finditer(r'<button\b([^>]*)>(.*?)</button>', s, re.S):
        btn_total += 1
        attrs, inner = m.group(1), m.group(2)
        text = re.sub(r'<[^>]+>', '', inner).strip()
        has_i = '<i ' in inner or '<i>' in inner
        labelled = ('aria-label' in attrs) or ('title=' in attrs)
        if has_i and not text and not labelled:
            btn_unlabelled.append(p + ' :: <button' + ' '.join(attrs.split())[:80] + '>')
out['button_total'] = btn_total
out['icon_only_button_unlabelled_count'] = len(btn_unlabelled)
out['icon_only_button_unlabelled'] = btn_unlabelled[:14]

# ---------- anchor targets: <a> whose only content is an <i> ----------
a_total, a_unlabelled = 0, []
for p in BLADE:
    s = read(p)
    for m in re.finditer(r'<a\b([^>]*)>(.*?)</a>', s, re.S):
        a_total += 1
        attrs, inner = m.group(1), m.group(2)
        text = re.sub(r'<[^>]+>', '', inner).strip()
        labelled = ('aria-label' in attrs) or ('title=' in attrs)
        if '<i ' in inner and not text and not labelled:
            a_unlabelled.append(p + ' :: <a' + ' '.join(attrs.split())[:80] + '>')
out['anchor_total'] = a_total
out['icon_only_anchor_unlabelled_count'] = len(a_unlabelled)
out['icon_only_anchor_unlabelled'] = a_unlabelled[:10]

# ---------- form controls vs labels ----------
# Collect label[for] and control ids, plus aria-label / aria-labelledby usage.
ctrls_by_page = collections.Counter()
has_label_for = collections.Counter()
unlabelled = []
label_for_re = re.compile(r'<label\b[^>]*\bfor="([^"]+)"', re.I)
control_re = re.compile(r'<(input|select|textarea)\b([^>]*)>', re.I)

for p in BLADE:
    s = read(p)
    fors = set(label_for_re.findall(s))
    wrapper_labels = len(re.findall(r'<x-ui\.field\b', s))
    ctrl_ids = []
    for m in control_re.finditer(s):
        tag = m.group(1).lower()
        attrs = m.group(2)
        t = re.search(r'type="([^"]+)"', attrs)
        typ = (t.group(1).lower() if t else 'text')
        if typ in ('hidden', 'submit', 'button', 'reset', 'file', 'image'):
            continue
        ctrls_by_page[p] += 1
        idm = re.search(r'\bid="([^"]+)"', attrs)
        cid = idm.group(1) if idm else None
        ctrl_ids.append(cid)
        ok = (cid and cid in fors) or ('aria-label' in attrs) or ('aria-labelledby' in attrs)
        if ok:
            has_label_for[p] += 1
        else:
            unlabelled.append({
                'file': p,
                'tag': tag + ':' + typ,
                'name': (re.search(r'name="([^"]+)"', attrs) or [None, None])[1]
                        if re.search(r'name="([^"]+)"', attrs) else None,
                'id': cid,
            })
out['controls_total'] = sum(ctrls_by_page.values())
out['controls_with_accessible_name'] = sum(has_label_for.values())
out['controls_unlabelled_count'] = len(unlabelled)
out['controls_unlabelled'] = unlabelled[:25]
out['files_with_controls'] = len(ctrls_by_page)

# ---------- outline removal (focus) ----------
outline_none, outline_replaced = [], []
for p in BLADE + [x for x in
                  [os.path.join(b, f).replace('\\', '/') for b, d, fs in os.walk('resources/scss')
                   for f in fs if f.endswith('.scss')]]:
    s = read(p)
    for m in re.finditer(r'(?:outline\s*:\s*(?:none|0)[^;]*)', s):
        start = max(0, m.start() - 220)
        ctx = s[start:m.end() + 220]
        (outline_replaced if ('focus-ring' in ctx or 'box-shadow' in ctx) else outline_none).append(p)
out['outline_none_no_replacement'] = collections.Counter(outline_none).most_common()
out['outline_none_with_ring'] = collections.Counter(outline_replaced).most_common(12)

# ---------- aria / role usage ----------
counts = collections.Counter()
for p in BLADE:
    s = read(p)
    counts['aria-label'] += len(re.findall(r'aria-label=', s))
    counts['aria-labelledby'] += len(re.findall(r'aria-labelledby=', s))
    counts['aria-describedby'] += len(re.findall(r'aria-describedby=', s))
    counts['aria-expanded'] += len(re.findall(r'aria-expanded=', s))
    counts['aria-hidden'] += len(re.findall(r'aria-hidden=', s))
    counts['aria-current'] += len(re.findall(r'aria-current=', s))
    counts['aria-live'] += len(re.findall(r'aria-live=', s))
    counts['role='] += len(re.findall(r'\brole=', s))
    counts['tabindex'] += len(re.findall(r'tabindex=', s))
    counts['sr-only / visually-hidden'] += len(re.findall(r'visually-hidden|sr-only', s))
    counts['<x-ui.field> wrappers'] += len(re.findall(r'<x-ui\.field\b', s))
out['aria_counts'] = dict(counts)

print(json.dumps(out, indent=1)[:9000])
