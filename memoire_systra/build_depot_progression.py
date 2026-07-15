"""Génère DOCX, HTML et PDF pour le dépôt de progression."""
import re
import subprocess
import pathlib
from docx import Document
from docx.shared import Pt, Cm
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.oxml.ns import qn

BASE = pathlib.Path(__file__).parent
SRC = BASE / "DEPOT_PROGRESSION_INTRO_CHAPITRE1_ALLEGE.md"
EDGE = r"C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe"


def md_to_html(src: str) -> str:
    src = src.replace('<div class="cover">', '<div class="cover" markdown="1">')
    import markdown

    body = markdown.markdown(src, extensions=["tables", "md_in_html", "fenced_code"])
    body = re.sub(
        r'<div class="img-placeholder" data-h="(\d+)">',
        lambda m: f'<div class="img-placeholder" style="height:{m.group(1)}cm">',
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
pre, code { font-family: Consolas, monospace; font-size: 9pt; }
pre { background: #f7f7f7; border: 1px solid #ddd; padding: 8px; white-space: pre-wrap; }
.page-break { page-break-after: always; }
.cover { text-align: center; }
.cover h1 { font-size: 16pt; }
.cover h2 { font-size: 13pt; }
.img-placeholder {
  border: 1.5px dashed #888; background: #fafafa; color: #777;
  display: flex; align-items: center; justify-content: center;
  font-size: 10pt; margin: 0.8em 0 0.2em 0; page-break-inside: avoid;
}
.version-note { font-style: italic; margin: 1em 0; }
"""
    return (
        "<!DOCTYPE html><html lang='fr'><head><meta charset='utf-8'>"
        "<title>Dépôt progression SYSTRA</title>"
        f"<style>{css}</style></head><body>{body}</body></html>"
    )


def add_run(paragraph, text: str, bold: bool = False):
    parts = re.split(r"(\*\*.*?\*\*)", text)
    for part in parts:
        if part.startswith("**") and part.endswith("**"):
            run = paragraph.add_run(part[2:-2])
            run.bold = True
        elif part:
            run = paragraph.add_run(part)
            run.bold = bold
        for run in paragraph.runs:
            run.font.name = "Times New Roman"
            run.font.size = Pt(12)


def parse_table(lines: list[str]) -> list[list[str]]:
    rows = []
    for line in lines:
        if re.match(r"^\|[-| :]+\|$", line.strip()):
            continue
        cells = [c.strip() for c in line.strip().strip("|").split("|")]
        rows.append(cells)
    return rows


def build_docx() -> pathlib.Path:
    text = SRC.read_text(encoding="utf-8")
    lines = text.splitlines()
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
    in_code = False
    code_lines: list[str] = []
    in_cover = False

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
        if line.strip().startswith('<div class="img-placeholder"'):
            p = doc.add_paragraph()
            p.alignment = WD_ALIGN_PARAGRAPH.CENTER
            add_run(p, "[ESPACE RÉSERVÉ POUR IMAGE]")
            i += 2
            continue
        if line.strip().startswith("```"):
            if not in_code:
                in_code = True
                code_lines = []
            else:
                p = doc.add_paragraph()
                run = p.add_run("\n".join(code_lines))
                run.font.name = "Consolas"
                run.font.size = Pt(9)
                in_code = False
            i += 1
            continue
        if in_code:
            code_lines.append(line)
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

    out = BASE / "DEPOT_PROGRESSION_INTRO_CHAPITRE1_ALLEGE.docx"
    doc.save(out)
    return out


def build_pdf(html_path: pathlib.Path, pdf_path: pathlib.Path) -> None:
    subprocess.run(
        [
            EDGE,
            "--headless",
            "--disable-gpu",
            "--no-pdf-header-footer",
            f"--print-to-pdf={pdf_path}",
            html_path.as_uri(),
        ],
        check=False,
        capture_output=True,
    )


if __name__ == "__main__":
    src = SRC.read_text(encoding="utf-8")
    html = md_to_html(src)
    html_path = BASE / "DEPOT_PROGRESSION_INTRO_CHAPITRE1_ALLEGE.html"
    html_path.write_text(html, encoding="utf-8")
    pdf_path = BASE / "DEPOT_PROGRESSION_INTRO_CHAPITRE1_ALLEGE.pdf"
    docx_path = build_docx()
    build_pdf(html_path, pdf_path)
    print(f"DOCX : {docx_path}")
    print(f"PDF  : {pdf_path}")
