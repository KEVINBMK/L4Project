"""Génère la lettre finale en DOCX et PDF."""
from pathlib import Path
from docx import Document
from docx.shared import Pt, Cm
from docx.enum.text import WD_ALIGN_PARAGRAPH

BASE = Path(__file__).parent

DATE_LINE = "Kinshasa, le …………………"
STUDENT_NAME = "Nom et post-nom : …………………"
RECIPIENT_TITLE = "À Monsieur le …………………"
RECIPIENT_ROLE = "[Fonction : Doyen de la Faculté / Chef de Département / Directeur de mémoire]"
RECIPIENT_ORG = "Université Protestante au Congo"
SALUTATION = "Monsieur le …………………,"
CLOSING = (
    "Dans l'espoir d'une suite favorable à ma demande, je vous prie d'agréer, "
    "Monsieur le …………………, l'expression de mes salutations respectueuses."
)
SIGNATURE = "Signature : …………………"

OLD_SUBJECT = (
    "« Conception d'une plateforme prédictive d'estimation et d'optimisation de "
    "l'effort projet : intégration de modèles d'apprentissage automatique "
    "(Machine Learning) appliqués aux données de gestion administrative et numérique »"
)
NEW_SUBJECT = (
    "« Conception et réalisation d'une application web de traçabilité administrative "
    "pour le suivi des documents, tâches, validations et responsabilités dans une "
    "direction publique : cas de la DANTIC du Ministère du Plan à Kinshasa. »"
)

PARAGRAPHS = [
    (
        "Par la présente, je sollicite respectueusement votre autorisation de changer "
        "le sujet de mon mémoire de fin de cycle."
    ),
    f"Mon sujet initial était intitulé : {OLD_SUBJECT}.",
    (
        "Après mes premières recherches et observations, j'ai constaté que ce sujet "
        "était difficile à réaliser dans le temps qui m'est imparti. Il exige des "
        "données historiques de projets en quantité suffisante, que je n'ai pas pu "
        "réunir, et sa partie prédictive dépasse le cadre d'un projet de Génie "
        "Logiciel de quatrième année. Plutôt que de poursuivre un travail que je ne "
        "pourrais pas mener correctement à terme, je préfère me réorienter vers un "
        "sujet plus concret et plus faisable."
    ),
    "Le nouveau sujet que je propose est le suivant :",
    (
        "Ce sujet part d'un problème réel que j'ai observé sur le terrain. Dans cette "
        "direction, les documents circulent sans suivi structuré. Il est souvent "
        "difficile de savoir qui a traité un dossier, à quelle étape il se trouve, "
        "pourquoi il est bloqué ou pour quel motif il a été retourné."
    ),
    (
        "Ce nouveau sujet me permet de couvrir les exigences d'un projet de Génie "
        "Logiciel L4 : concevoir puis réaliser une application web complète, avec "
        "base de données, authentification, gestion des rôles, historique des "
        "actions, tableaux de bord et un prototype fonctionnel démontrable. Ce "
        "changement n'est donc pas un abandon, mais une réorientation réfléchie "
        "vers un travail plus clair, plus utile et que je pourrai défendre "
        "sérieusement."
    ),
]


def set_normal_style(doc: Document) -> None:
    style = doc.styles["Normal"]
    font = style.font
    font.name = "Times New Roman"
    font.size = Pt(12)
    style.paragraph_format.line_spacing = 1.0
    style.paragraph_format.space_after = Pt(4)


def add_paragraph(doc: Document, text: str, *, bold: bool = False, align=None):
    p = doc.add_paragraph()
    if align is not None:
        p.alignment = align
    run = p.add_run(text)
    run.bold = bold
    run.font.name = "Times New Roman"
    run.font.size = Pt(12)
    return p


def build_docx() -> Path:
    doc = Document()
    section = doc.sections[0]
    section.top_margin = Cm(2.5)
    section.bottom_margin = Cm(2.5)
    section.left_margin = Cm(2.5)
    section.right_margin = Cm(2.5)
    set_normal_style(doc)

    add_paragraph(doc, DATE_LINE, align=WD_ALIGN_PARAGRAPH.RIGHT)
    doc.add_paragraph()

    for line in [
        STUDENT_NAME,
        "Étudiant en L4 Informatique",
        "Faculté des Sciences Informatiques",
        "Université Protestante au Congo",
    ]:
        add_paragraph(doc, line)

    doc.add_paragraph()
    for line in [RECIPIENT_TITLE, RECIPIENT_ROLE, RECIPIENT_ORG]:
        add_paragraph(doc, line)

    doc.add_paragraph()
    add_paragraph(doc, "Objet : Demande de changement de sujet de mémoire", bold=True)
    doc.add_paragraph()
    add_paragraph(doc, SALUTATION)
    doc.add_paragraph()

    for i, text in enumerate(PARAGRAPHS):
        add_paragraph(doc, text)
        if i == 3:
            add_paragraph(doc, NEW_SUBJECT, bold=True)

    doc.add_paragraph()
    add_paragraph(doc, CLOSING)
    doc.add_paragraph()
    doc.add_paragraph()
    add_paragraph(doc, SIGNATURE)
    doc.add_paragraph()
    for line in [
        STUDENT_NAME,
        "Promotion : L4 Informatique",
        "Faculté des Sciences Informatiques — Université Protestante au Congo",
    ]:
        add_paragraph(doc, line)

    out = BASE / "LETTRE_CHANGEMENT_SUJET_FINAL.docx"
    doc.save(out)
    return out


def build_html() -> Path:
    body = f"""
<div class="date">{DATE_LINE}</div>
<p>{STUDENT_NAME}<br>
Étudiant en L4 Informatique<br>
Faculté des Sciences Informatiques<br>
Université Protestante au Congo</p>
<p>{RECIPIENT_TITLE}<br>
{RECIPIENT_ROLE}<br>
{RECIPIENT_ORG}</p>
<p class="objet"><strong>Objet : Demande de changement de sujet de mémoire</strong></p>
<p>{SALUTATION}</p>
<p>{PARAGRAPHS[0]}</p>
<p>{PARAGRAPHS[1]}</p>
<p>{PARAGRAPHS[2]}</p>
<p>{PARAGRAPHS[3]}</p>
<p class="sujet"><strong>{NEW_SUBJECT}</strong></p>
<p>{PARAGRAPHS[4]}</p>
<p>{PARAGRAPHS[5]}</p>
<p>{CLOSING}</p>
<div class="signature-block">
<p>{SIGNATURE}</p>
<p>{STUDENT_NAME}<br>
Promotion : L4 Informatique<br>
Faculté des Sciences Informatiques — Université Protestante au Congo</p>
</div>
"""
    css = """
@page { size: A4; margin: 2cm 2.2cm; }
body { font-family: "Times New Roman", Georgia, serif; font-size: 12pt; line-height: 1.2; color: #111; }
p { margin: 0 0 0.45em 0; text-align: justify; }
.date { text-align: right; margin-bottom: 0.8em; }
.objet { margin-top: 0.6em; margin-bottom: 0.6em; text-align: left; }
.sujet { text-align: left; margin: 0.2em 0 0.5em 0; }
.signature-block { margin-top: 1.2em; }
"""
    html = (
        "<!DOCTYPE html><html lang='fr'><head><meta charset='utf-8'>"
        "<title>Lettre de changement de sujet</title>"
        f"<style>{css}</style></head><body>{body}</body></html>"
    )
    out = BASE / "LETTRE_CHANGEMENT_SUJET_FINAL.html"
    out.write_text(html, encoding="utf-8")
    return out


if __name__ == "__main__":
    docx_path = build_docx()
    html_path = build_html()
    print(f"DOCX : {docx_path}")
    print(f"HTML : {html_path}")
