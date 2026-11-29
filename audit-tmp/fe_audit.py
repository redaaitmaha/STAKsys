import os, re, json, collections

ROOT = r"C:\laragon\www\STAK"
SCSS = os.path.join(ROOT, "resources", "scss")
VIEWS = os.path.join(ROOT, "resources", "views")

def read(p):
    try:
        return open(p, encoding="utf-8", errors="replace").read()
    except Exception:
        return ""

def walk(d, ext):
    for base, dirs, files in os.walk(d):
        dirs[:] = [x for x in dirs if x not in ("node_modules", ".git")]
        for f in files:
            if f.endswith(ext):
                yield os.path.join(base, f)

# ---------------- SCSS ----------------
scss_files = sorted(walk(SCSS, ".scss"))
scss_text = {p: read(p) for p in scss_files}
all_scss = "\n".join(scss_text.values())

hexes = collections.Counter(h.lower() for h in re.findall(r"#([0-9a-fA-F]{3,8})\b", all_scss))
rgbs = collections.Counter(re.findall(r"rgba?\(\s*[0-9,\s.%]+\)", all_scss))
fontfam = [m.strip() for m in re.findall(r"font-family\s*:\s*([^;]+);", all_scss)]
radii = collections.Counter(m.strip() for m in re.findall(r"border-radius\s*:\s*([^;]+);", all_scss))
durations = collections.Counter(m.strip() for m in re.findall(r"transition[^:]*:\s*([^;]+);", all_scss))
bp = collections.Counter(re.findall(r"@media[^{]*?\((?:min|max)-width\s*:\s*([^)]+)\)", all_scss))
zindex = collections.Counter(m.strip() for m in re.findall(r"z-index\s*:\s*([^;]+);", all_scss))
cssvars = collections.Counter(re.findall(r"^\s*(--[a-z0-9-]+)\s*:", all_scss, re.M))

# longhand transition durations (duration/ease) for the motion standard
durs = collections.Counter(m.strip() for m in re.findall(r"transition-duration\s*:\s*([^;]+);", all_scss))
anim_durs = collections.Counter(m.strip() for m in re.findall(r"animation(?:-duration)?\s*:\s*([^;]+);", all_scss))

# ---------------- VIEWS ----------------
view_files = sorted(walk(VIEWS, ".blade.php"))
views = {p: read(p) for p in view_files}
all_views = "\n".join(views.values())

inline_style_attrs = re.findall(r'style="([^"]*)"', all_views)
hardcoded_hex_in_style = [s for s in inline_style_attrs if re.search(r"#[0-9a-fA-F]{3,8}\b", s)]
style_blocks = re.findall(r"<style[^>]*>", all_views, re.I)

# components
comp_dir = os.path.join(VIEWS, "components")
components = sorted(walk(comp_dir, ".blade.php"))
comp_names = []
for p in components:
    rel = os.path.relpath(p, comp_dir).replace("\\", "/")
    comp_names.append(rel[:-len(".blade.php")].replace("/", "."))

usage = {}
for name in comp_names:
    tag = "x-" + name
    n = len(re.findall(r"<" + re.escape(tag) + r"[\s/>]", all_views))
    usage[name] = n
unused = sorted([k for k, v in usage.items() if v == 0])

# inputs & labels
inputs = re.findall(r"<(?:input|select|textarea)\b[^>]*>", all_views, re.I)
input_names = []
for t in inputs:
    tn = re.search(r'type="([^"]*)"', t)
    if tn and tn.group(1).lower() in ("hidden", "submit", "button", "reset"):
        continue
    nm = re.search(r'\bname="([^"]*)"', t)
    idd = re.search(r'\bid="([^"]*)"', t)
    input_names.append({"name": nm.group(1) if nm else None,
                        "id": idd.group(1) if idd else None,
                        "aria": bool(re.search(r"aria-label|aria-labelledby", t))})

# images without alt
imgs = re.findall(r"<img\b[^>]*>", all_views, re.I)
img_no_alt = [t for t in imgs if not re.search(r"\balt\s*=", t)]

# icon-only buttons with no accessible name
buttons = re.findall(r"<button\b[^>]*>(.*?)</button>", all_views, re.I | re.S)
icon_only = []
for full in re.findall(r"<button\b[^>]*>.*?</button>", all_views, re.I | re.S):
    open_tag = full[: full.find(">") + 1]
    inner = full[full.find(">") + 1: full.rfind("</button>")]
    has_aria = bool(re.search(r"aria-label|aria-labelledby", open_tag))
    text = re.sub(r"<[^>]+>", "", inner)
    text = re.sub(r"\{\{[^}]*\}\}", "X", text).strip()
    has_icon = bool(re.search(r"<(i|svg)\b", inner))
    if has_icon and not text and not has_aria:
        icon_only.append(re.sub(r"\s+", " ", open_tag)[:110])

# state coverage per module dir
module_dirs = sorted([d for d in os.listdir(VIEWS) if os.path.isdir(os.path.join(VIEWS, d))])
states = {}
for d in module_dirs:
    files = list(walk(os.path.join(VIEWS, d), ".blade.php"))
    txt = "\n".join(read(f) for f in files)
    states[d] = {
        "views": len(files),
        "empty_state": len(re.findall(r"empty-state|empty_state|No [A-Za-z]+ yet|no data", txt, re.I)),
        "spinner_or_loading": len(re.findall(r"spinner|loading|skeleton|aria-busy|Saving", txt, re.I)),
        "error_block": len(re.findall(r"@error|x-show=\"errors|text-danger|invalid-feedback", txt, re.I)),
        "toast_or_flash": len(re.findall(r"toast|session\('success|session\('status|flash", txt, re.I)),
        "wire_targets": len(re.findall(r"wire:", txt)),
        "alpine_data": len(re.findall(r"x-data", txt)),
        "inline_style": len(re.findall(r'style="', txt)),
    }

out = {
    "scss_files": len(scss_files),
    "scss_lines": sum(t.count("\n") + 1 for t in scss_text.values()),
    "hex_distinct": len(hexes),
    "hex_total_occurrences": sum(hexes.values()),
    "hex_top": hexes.most_common(22),
    "hex_used_once": sum(1 for v in hexes.values() if v == 1),
    "rgb_occurrences": sum(rgbs.values()),
    "font_family_decls": len(fontfam),
    "font_family_distinct": len(set(fontfam)),
    "font_family_values": sorted(set(fontfam))[:30],
    "radius_distinct": len(radii),
    "radius_top": radii.most_common(20),
    "transition_shorthand": len(durations),
    "transition_duration_decls": durs.most_common(12),
    "animation_shorthand": anim_durs.most_common(12),
    "breakpoints": sorted(bp.items(), key=lambda x: -x[1]),
    "zindex_distinct": len(zindex),
    "zindex_top": zindex.most_common(18),
    "css_custom_props_declared": len(cssvars),
    "css_custom_props_top": cssvars.most_common(30),
    "view_files": len(view_files),
    "inline_style_attrs": len(inline_style_attrs),
    "inline_style_with_hex": len(hardcoded_hex_in_style),
    "inline_style_blocks": len(style_blocks),
    "components_total": len(comp_names),
    "components_unused": unused,
    "components_top_usage": sorted(usage.items(), key=lambda x: -x[1])[:30],
    "inputs_visible": len(input_names),
    "inputs_with_id": sum(1 for i in input_names if i["id"]),
    "inputs_with_aria_label": sum(1 for i in input_names if i["aria"]),
    "images": len(imgs),
    "images_without_alt": len(img_no_alt),
    "icon_only_buttons_no_aria": icon_only,
    "module_state_coverage": states,
}
print(json.dumps(out, indent=1))
