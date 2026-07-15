# Conversion du mémoire Markdown en HTML stylé A4, puis impression PDF via Edge headless.
import markdown, re, pathlib

base = pathlib.Path(__file__).parent
src = (base / "MEMOIRE_SYSTRA_PROVISOIRE.md").read_text(encoding="utf-8")

# Autoriser le markdown à l'intérieur des div (page de garde)
src = src.replace('<div class="cover">', '<div class="cover" markdown="1">')

body = markdown.markdown(src, extensions=["tables", "md_in_html"])

# Espaces réservés : hauteur réelle en cm depuis data-h
body = re.sub(
    r'<div class="img-placeholder" data-h="(\d+)">',
    lambda m: f'<div class="img-placeholder" style="height:{m.group(1)}cm">',
    body,
)

css = """
@page { size: A4; margin: 2.5cm 2.5cm 2.5cm 3cm; }
body { font-family: "Times New Roman", Georgia, serif; font-size: 12pt; line-height: 1.5;
       text-align: justify; color: #111; }
h1 { font-size: 16pt; margin-top: 1.2em; page-break-before: always; }
h1:first-of-type { page-break-before: avoid; }
h2 { font-size: 14pt; margin-top: 1.1em; }
h3 { font-size: 12.5pt; margin-top: 1em; }
h4 { font-size: 12pt; font-style: italic; }
h1, h2, h3, h4 { line-height: 1.25; page-break-after: avoid; color: #000; text-align: left; }
p { margin: 0.45em 0; }
table { border-collapse: collapse; width: 100%; margin: 0.8em 0; font-size: 10.5pt; line-height: 1.3; }
th, td { border: 1px solid #444; padding: 4px 7px; vertical-align: top; text-align: left; }
th { background: #eee; }
tr { page-break-inside: avoid; }
ul, ol { margin: 0.4em 0 0.4em 1.2em; }
li { margin: 0.2em 0; }
blockquote { margin: 0.6em 1em; font-style: italic; color: #333; }
.page-break { page-break-after: always; }
.cover { text-align: center; }
.cover h1 { font-size: 17pt; page-break-before: avoid; margin-top: 1em; }
.cover h2 { font-size: 14pt; }
.img-placeholder {
  border: 1.5px dashed #888; background: #fafafa;
  display: flex; align-items: center; justify-content: center;
  color: #777; font-size: 10.5pt; font-family: Arial, sans-serif;
  margin: 0.9em 0 0.3em 0; page-break-inside: avoid; text-align: center;
}
em { color: #222; }
"""

html = f"""<!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8">
<title>Mémoire SYSTRA — version provisoire</title>
<style>{css}</style></head>
<body>{body}</body></html>"""

out_html = base / "MEMOIRE_SYSTRA_PROVISOIRE.html"
out_html.write_text(html, encoding="utf-8")
print(f"HTML écrit : {out_html}")
