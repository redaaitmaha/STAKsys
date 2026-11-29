import json, os, glob
ROOT = r"C:\laragon\www\STAK"

man = json.load(open(os.path.join(ROOT, "public/build/manifest.json"), encoding="utf-8"))
entries = {k: v for k, v in man.items() if not k.startswith("resources/fonts")}
print("=== NON-FONT MANIFEST ENTRIES ===")
for k, v in entries.items():
    print(f"  {k}\n     file={v.get('file')}\n     css={v.get('css')}\n     imports={v.get('imports')}\n     dynamic={v.get('dynamicImports')}")

print("\n=== TOP 12 BUILT ASSETS BY SIZE ===")
files = []
for p in glob.glob(os.path.join(ROOT, "public/build/assets/*")):
    files.append((os.path.getsize(p), os.path.basename(p)))
files.sort(reverse=True)
for s, n in files[:12]:
    print(f"  {s:>10,}  {n}")

print("\n=== TOTALS ===")
print(f"  assets dir: {sum(s for s,_ in files):,} bytes across {len(files)} files")

fonts = glob.glob(os.path.join(ROOT, "public/build/assets/*.woff2")) + \
        glob.glob(os.path.join(ROOT, "public/build/assets/*.woff")) + \
        glob.glob(os.path.join(ROOT, "public/build/assets/*.ttf")) + \
        glob.glob(os.path.join(ROOT, "public/build/assets/*.eot")) + \
        glob.glob(os.path.join(ROOT, "public/build/assets/*.svg"))
fsz = sum(os.path.getsize(f) for f in fonts)
print(f"  font files: {len(fonts)} totalling {fsz:,} bytes ({fsz/1048576:.2f} MB)")

print("\n=== THE TWO app.css COPIES (from manifest) ===")
for k, v in entries.items():
    for c in (v.get("css") or []):
        p = os.path.join(ROOT, "public/build", c)
        if os.path.exists(p):
            print(f"  {c}: {os.path.getsize(p):,} bytes")
