"""Génère DOCX, HTML et PDF du début de mémoire SYSTRA V2."""
import re
import subprocess
import pathlib
from docx import Document
from docx.shared import Pt, Cm, Inches
from docx.enum.text import WD_ALIGN_PARAGRAPH
import markdown

BASE = pathlib.Path(__file__).parent
SRC = BASE / "DEBUT_MEMOIRE_SYSTRA_INTRO_CHAPITRE1_V2.md"
EDGE = r"C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe"
LOGO_PATHS = [
    BASE.parent / "assets" / "upc_logo.png",
    BASE.parent / "assets" / "logo_upc.png",
    BASE / "assets" / "upc_logo.png",
    BASE / "logo_upc.png",
]


def find_logo() -> pathlib.Path | None:
    for p in LOGO_PATHS:
        if p.exists():
            return p
    return None


def md_to_html(src: str, logo: pathlib.Path | None) -> str:
    src = src.replace('<div class="cover">', '<div class="cover" markdown="1">')
    if logo:
        src = src.replace(
            '<div class="logo-placeholder">[Logo UPC à insérer]</div>',
            f'<img class="cover-logo" src="{logo.as_posix()}" alt="Logo UPC" />',
        )
    body = markdown.markdown(src, extensions=["tables", "md_in_html"])
    body = re.sub(
        r'<div class="terrain-placeholder" data-h="(\d+)">',
        lambda m: f'<div class="terrain-placeholder" style="height:{m.group(1)}cm">',
        body,
    )
    body = re.sub(
        r'<img alt="([^"]*)" src="([^"]+)" />',
        lambda m: (
            f'<img class="figure-img" alt="{m.group(1)}" src="{m.group(2)}" />'
        ),
        body,
    )
    css = """
@page { size: A4; margin: 2.3cm 2.3cm 2.3cm 2.8cm; }
body { font-family: "Times New Roman", Georgia, serif; font-size: 12pt; line-height: 1.5;
       text-align: justify; color: #111; }
h1 { font-size: 16pt; margin-top: 1em; page-break-before: always; }
.cover h1, .cover h2 { page-break-before: avoid; }
h2 { font-size: 14pt; margin-top: 1em; }
h3 { font-size: 12.5pt; margin-top: 0.9em; }
h1, h2, h3 { line-height: 1.25; page-break-after: avoid; text-align: left; }
p { margin: 0.4em 0; }
table { border-collapse: collapse; width: 100%; margin: 0.7em 0; font-size: 10.5pt; }
th, td { border: 1px solid #444; padding: 4px 7px; vertical-align: top; }
th { background: #eee; }
.cover { text-align: center; }
.cover p, .cover strong { text-align: center; }
.cover-logo { width: 90px; margin: 0 auto 1.2em auto; display: block; }
.logo-placeholder {
  width: 90px; height: 90px; margin: 0 auto 1.2em auto;
  border: 1px dashed #aaa; color: #888; font-size: 9pt;
  display: flex; align-items: center; justify-content: center; text-align: center;
}
.figure-block { text-align: center; margin: 1em 0; page-break-inside: avoid; }
.figure-img { width: 96%; max-width: 680px; display: block; margin: 0 auto; }
.figure-block p { text-align: center; font-size: 11pt; margin-top: 0.4em; }
.terrain-placeholder {
  border: 1.5px dashed #888; background: #fafafa; color: #666;
  display: flex; align-items: center; justify-content: center;
  font-size: 10pt; margin: 0.8em auto; width: 85%; page-break-inside: avoid;
}
.page-break { page-break-after: always; }
"""
    return (
        "<!DOCTYPE html><html lang='fr'><head><meta charset='utf-8'>"
        "<title>Début de mémoire SYSTRA V2</title>"
        f"<style>{css}</style></head><body>{body}</body></html>"
    )


def add_run(paragraph, text: str):
    parts = re.split(r"(\*\*.*?\*\*|\*.*?\*)", text)
    for part in parts:
        if part.startswith("**") and part.endswith("**"):
            run = paragraph.add_run(part[2:-2])
            run.bold = True
        elif part.startswith("*") and part.endswith("*") and not part.startswith("**"):
            run = paragraph.add_run(part[1:-1])
            run.italic = True
        elif part:
            paragraph.add_run(part)
        for run in paragraph.runs:
            run.font.name = "Times New Roman"
            run.font.size = Pt(12)


def parse_table(lines: list[str]) -> list[list[str]]:
    rows = []
    for line in lines:
        if re.match(r"^\|[-| :]+\|$", line.strip()):
            continue
        rows.append([c.strip() for c in line.strip().strip("|").split("|")])
    return rows


def build_docx(logo: pathlib.Path | None) -> pathlib.Path:
    lines = SRC.read_text(encoding="utf-8").splitlines()
    doc = Document()
    section = doc.sections[0]
    section.top_margin = Cm(2.3)
    section.bottom_margin = Cm(2.3)
    section.left_margin = Cm(2.8)
    section.right_margin = Cm(2.3)
    style = doc.styles["Normal"]
    style.font.name = "Times New Roman"
    style.font.size = Pt(12)
    style.paragraph_format.line_spacing = 1.15

    i = 0
    in_cover = False
    img_re = re.compile(r"!\[([^\]]*)\]\(([^)]+)\)")

    while i < len(lines):
        line = lines[i]

        if line.strip() == '<div class="cover">':
            in_cover = True
            i += 1
            continue
        if line.strip() == '</div>' and in_cover:
            in_cover = False
            doc.add_page_break()
            i += 1
            continue
        if line.strip() == '<div class="page-break"></div>':
            doc.add_page_break()
            i += 1
            continue
        if line.strip().startswith('<div class="logo-placeholder"'):
            p = doc.add_paragraph()
            p.alignment = WD_ALIGN_PARAGRAPH.CENTER
            if logo and logo.exists():
                run = p.add_run()
                run.add_picture(str(logo), width=Inches(1.0))
            else:
                add_run(p, "[Logo UPC à insérer]")
            i += 1
            continue
        if line.strip().startswith('<div class="terrain-placeholder"'):
            p = doc.add_paragraph()
            p.alignment = WD_ALIGN_PARAGRAPH.CENTER
            add_run(p, "[Image à insérer après anonymisation des documents terrain]")
            i += 1
            continue
        if line.strip() in ('<div class="figure-block">', '</div>') and not in_cover:
            i += 1
            continue

        m = img_re.match(line.strip())
        if m:
            img_path = BASE / m.group(2)
            if img_path.exists():
                p = doc.add_paragraph()
                p.alignment = WD_ALIGN_PARAGRAPH.CENTER
                run = p.add_run()
                run.add_picture(str(img_path), width=Inches(6.3))
            i += 1
            continue

        if not line.strip():
            i += 1
            continue

        if line.startswith("# "):
            h = doc.add_heading(line[2:].strip(), level=1)
            if in_cover:
                h.alignment = WD_ALIGN_PARAGRAPH.CENTER
            i += 1
            continue
        if line.startswith("## "):
            h = doc.add_heading(line[3:].strip(), level=2)
            if in_cover:
                h.alignment = WD_ALIGN_PARAGRAPH.CENTER
            i += 1
            continue
        if line.startswith("### "):
            doc.add_heading(line[4:].strip(), level=3)
            i += 1
            continue

        if line.strip().startswith("|"):
            table_lines = []
            while i < len(lines) and lines[i].strip().startswith("|"):
                table_lines.append(lines[i])
                i += 1
            rows = parse_table(table_lines)
            if rows:
                table = doc.add_table(rows=len(rows), cols=len(rows[0]))
                table.style = "Table Grid"
                for r, row in enumerate(rows):
                    for c, cell in enumerate(row):
                        table.rows[r].cells[c].text = cell
            continue

        if line.strip() in ("&nbsp;", "<br>"):
            i += 1
            continue

        p = doc.add_paragraph()
        if in_cover:
            p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        add_run(p, line.strip())
        i += 1

    out = BASE / "DEBUT_MEMOIRE_SYSTRA_INTRO_CHAPITRE1_V2.docx"
    doc.save(out)
    return out


def build_pdf(html_path: pathlib.Path, pdf_path: pathlib.Path) -> None:
    subprocess.run(
        [EDGE, "--headless", "--disable-gpu", "--no-pdf-header-footer",
         f"--print-to-pdf={pdf_path}", html_path.as_uri()],
        check=False, capture_output=True,
    )


if __name__ == "__main__":
    logo = find_logo()
    src = SRC.read_text(encoding="utf-8")
    html_path = BASE / "DEBUT_MEMOIRE_SYSTRA_INTRO_CHAPITRE1_V2.html"
    html_path.write_text(md_to_html(src, logo), encoding="utf-8")
    pdf_path = BASE / "DEBUT_MEMOIRE_SYSTRA_INTRO_CHAPITRE1_V2.pdf"
    docx_path = build_docx(logo)
    build_pdf(html_path, pdf_path)
    print(f"Logo : {'trouvé' if logo else 'emplacement réservé'}")
    print(f"DOCX : {docx_path}")
    print(f"PDF  : {pdf_path}")
