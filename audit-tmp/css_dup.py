import re, os, gzip, json
B = r"C:\laragon\www\STAK\public\build\assets"
def txt(n):
    return open(os.path.join(B, n), encoding="utf-8", errors="replace").read()

def rules(t):
    t = re.sub(r"/\*.*?\*/", "", t, flags=re.S)
    # top-level rule blocks (best-effort, no nesting in this output)
    return [re.sub(r"\s+", " ", x).strip() for x in re.findall(r"([^{}]+)\{[^{}]*\}", t)]

a = txt("app-DL94nAGw.css")      # from the explicit resources/scss/app.scss entry
b = txt("app-1xJHno6J.css")      # from resources/js/app.js's css array
i = txt("icons-CS1kLzXE.css")

ra, rb = rules(a), rules(b)
sa, sb = set(ra), set(rb)
dupes = sa & sb

print("=== app.scss-entry stylesheet (app-DL94nAGw.css) ===")
print(f"  {len(a):,} bytes, {len(ra):,} rules")
print("=== app.js stylesheet (app-1xJHNo6J.css) ===")
print(f"  {len(b):,} bytes, {len(rb):,} rules")
print(f"  rules also present in the other: {len(dupes):,}  ({100*len(dupes)/max(len(sa),1):.1f}% of the first)")
print(f"  rules unique to it: {len(sb-sa):,}")
print(f"  rules unique to app-DL94nAGw: {len(sa-sb):,}")

print("\n=== sample rules UNIQUE to app.js's stylesheet (why it isn't dead) ===")
for r in list(sb - sa)[:6]:
    print("   ", r[:120])

print("\n=== gzip sizes (production-realistic) ===")
for n in ["app-DL94nAGw.css", "app-1xJHno6J.css", "icons-CS1kLzXE.css", "app-DFGxy66W.js"]:
    raw = os.path.getsize(os.path.join(B, n))
    gz = len(gzip.compress(txt(n).encode(), 6))
    print(f"  {n:<24} raw {raw:>9,}   gzip {gz:>8,}  ({gz/1024:.1f} KB)")

print("\n=== icon families actually referenced in Blade ===")
V = r"C:\laragon\www\STAK\resources\views"
blade = ""
for base, dirs, files in os.walk(V):
    for f in files:
        if f.endswith(".blade.php"):
            blade += open(os.path.join(base, f), encoding="utf-8", errors="replace").read()
for label, pat in [("icofont (icofont-*, 'icofont')", r"\bicofont\b"),
                   ("fontawesome fa-*", r"\bfa[srlb]?-[a-z]"),
                   ("line-awesome la-*", r"\bla-[a-z]")]:
    print(f"  {label:<36} {len(re.findall(pat, blade)):>6}")

print("\n=== @font-face count in the built CSS ===")
for name, t in [("app-DL94nAGw", a), ("icons", i)]:
    print(f"  {name}: {len(re.findall(r'@font-face', t))} font-face declarations")
