"""Génère les diagrammes PNG haute lisibilité pour le mémoire V2."""
from pathlib import Path
from PIL import Image, ImageDraw, ImageFont

OUT = Path(__file__).parent


def font(size: int, bold: bool = False):
    try:
        name = "arialbd.ttf" if bold else "arial.ttf"
        return ImageFont.truetype(name, size)
    except OSError:
        return ImageFont.load_default()


def box(draw, xy, text, fill="#f5f5f5", outline="#333", w=200, h=58):
    x, y = xy
    draw.rounded_rectangle([x, y, x + w, y + h], radius=10, fill=fill, outline=outline, width=2)
    f = font(13)
    lines = text.split("\n")
    ty = y + (h - len(lines) * 16) // 2
    for line in lines:
        tw = draw.textlength(line, font=f)
        draw.text((x + (w - tw) / 2, ty), line, fill="#111", font=f)
        ty += 16


def arrow(draw, start, end, color="#444", width=3):
    draw.line([start, end], fill=color, width=width)
    ex, ey = end
    sx, sy = start
    if abs(ex - sx) > abs(ey - sy):
        tip = 10 if ex > sx else -10
        draw.polygon([(ex, ey), (ex - tip, ey - 6), (ex - tip, ey + 6)], fill=color)
    else:
        tip = 10 if ey > sy else -10
        draw.polygon([(ex, ey), (ex - 6, ey - tip), (ex + 6, ey - tip)], fill=color)


def save(img, name):
    path = OUT / name
    img.save(path, "PNG", dpi=(200, 200))
    print(path)


def probleme_actuel():
    img = Image.new("RGB", (1400, 480), "white")
    d = ImageDraw.Draw(img)
    nodes = [
        (50, 140, "Document\npapier", "#e8f4fc", 190, 62),
        (280, 140, "Secrétariat", "#fff", 190, 62),
        (510, 90, "Registre /\ncahier", "#fff3cd", 190, 62),
        (510, 210, "Bureau", "#fff", 190, 62),
        (750, 140, "Agent", "#fff", 190, 62),
        (990, 90, "Post-it /\noral", "#f8d7da", 190, 62),
        (990, 210, "Chef de\nbureau", "#fff", 190, 62),
    ]
    for x, y, t, c, w, h in nodes:
        box(d, (x, y), t, fill=c, w=w, h=h)
    arrow(d, (240, 171), (280, 171))
    arrow(d, (470, 171), (510, 171))
    arrow(d, (605, 121), (750, 155))
    arrow(d, (605, 241), (750, 185))
    arrow(d, (700, 171), (750, 171))
    arrow(d, (940, 171), (990, 171))
    box(d, (430, 340), "Mémoire dispersée\n→ perte, blocage, retard non mesurable", fill="#fdecea", w=540, h=70)
    arrow(d, (605, 121), (605, 340), color="#c0392b")
    arrow(d, (1085, 121), (700, 340), color="#c0392b")
    save(img, "probleme_actuel.png")


def as_is_to_be():
    img = Image.new("RGB", (1400, 560), "white")
    d = ImageDraw.Draw(img)
    d.text((70, 40), "AS-IS", fill="#333", font=font(15, True))
    d.text((720, 40), "TO-BE avec SYSTRA", fill="#333", font=font(15, True))
    asis = ["Document reçu", "Enregistrement partiel", "Traitement", "Validation", "Clôture"]
    tobe = ["Document reçu", "Enregistrement + référence", "Affectation + traitement",
            "Transmission + validation", "Clôture + historique"]
    y = 85
    for i, label in enumerate(asis):
        box(d, (70, y), label, fill="#f8f9fa", w=240, h=54)
        if i < len(asis) - 1:
            arrow(d, (190, y + 54), (190, y + 72))
        y += 72
    box(d, (70, y + 12), "Ruptures : pas de trace complète", fill="#fdecea", w=280, h=54)
    y = 85
    for i, label in enumerate(tobe):
        box(d, (720, y), label, fill="#e8f8f0", w=300, h=54)
        if i < len(tobe) - 1:
            arrow(d, (870, y + 54), (870, y + 72))
        y += 72
    box(d, (720, y + 12), "Chaque étape génère un événement tracé", fill="#e8f8f0", w=340, h=54)
    save(img, "as_is_to_be.png")


def cas_utilisation():
    img = Image.new("RGB", (1400, 700), "white")
    d = ImageDraw.Draw(img)
    actors = ["Secrétaire", "Agent", "Chef bureau", "Chef division", "Directrice", "Administrateur"]
    ax = 50
    for a in actors:
        box(d, (ax, 50), a, fill="#e8f4fc", w=140, h=46)
        ax += 155
    cases = [
        "Se connecter", "Enregistrer\ndocument", "Affecter tâche", "Traiter tâche",
        "Transmettre", "Valider", "Rejeter /\nretourner", "Consulter\nhistorique",
        "Rechercher", "Tableau de bord", "Administrer\nréférentiels", "Historiser\n(inclus)",
    ]
    x, y = 50, 150
    for i, c in enumerate(cases):
        box(d, (x, y), c, fill="#fff" if "Historiser" not in c else "#fff3cd", w=170, h=58)
        x += 190
        if (i + 1) % 4 == 0:
            x = 50
            y += 90
    d.text((50, 600), "Chaque action métier inclut l'historisation automatique.", fill="#444", font=font(12))
    save(img, "cas_utilisation.png")


def activite_circuit():
    img = Image.new("RGB", (1100, 820), "white")
    d = ImageDraw.Draw(img)
    steps = [
        "Document reçu", "Enregistrement", "Mise en action", "Affectation",
        "Traitement", "Transmission", "Demande de validation", "Décision",
        "Validé / Retour / Rejet / Blocage", "Clôture", "Parcours reconstituable",
    ]
    y = 50
    for i, s in enumerate(steps):
        fill = "#e8f8f0" if i in (0, len(steps) - 1) else "#fff"
        if "Décision" in s or "Validé" in s:
            fill = "#fff3cd"
        box(d, (320, y), s, fill=fill, w=360, h=54)
        if i < len(steps) - 1:
            arrow(d, (500, y + 54), (500, y + 66))
            d.text((512, y + 54), "historique", fill="#666", font=font(10))
        y += 66
    save(img, "activite_circuit_reference.png")


if __name__ == "__main__":
    probleme_actuel()
    as_is_to_be()
    cas_utilisation()
    activite_circuit()
