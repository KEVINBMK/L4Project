"""Génère les diagrammes PNG pour le début de mémoire SYSTRA."""
from pathlib import Path
from PIL import Image, ImageDraw, ImageFont

OUT = Path(__file__).parent
FONT = "arial.ttf"
FONT_BOLD = "arialbd.ttf"


def font(size: int, bold: bool = False):
    try:
        return ImageFont.truetype(FONT_BOLD if bold else FONT, size)
    except OSError:
        return ImageFont.load_default()


def box(draw, xy, text, fill="#f5f5f5", outline="#333", w=170, h=52):
    x, y = xy
    draw.rounded_rectangle([x, y, x + w, y + h], radius=8, fill=fill, outline=outline, width=2)
    f = font(11)
    lines = text.split("\n")
    ty = y + (h - len(lines) * 14) // 2
    for line in lines:
        tw = draw.textlength(line, font=f)
        draw.text((x + (w - tw) / 2, ty), line, fill="#111", font=f)
        ty += 14
    return x + w // 2, y + h // 2, w, h


def arrow(draw, start, end, color="#444"):
    draw.line([start, end], fill=color, width=2)
    ex, ey = end
    sx, sy = start
    if abs(ex - sx) > abs(ey - sy):
        tip = 8 if ex > sx else -8
        draw.polygon([(ex, ey), (ex - tip, ey - 5), (ex - tip, ey + 5)], fill=color)
    else:
        tip = 8 if ey > sy else -8
        draw.polygon([(ex, ey), (ex - 5, ey - tip), (ex + 5, ey - tip)], fill=color)


def title(draw, text):
    draw.text((30, 18), text, fill="#000", font=font(14, True))


def save(img, name):
    path = OUT / name
    img.save(path, "PNG")
    print(path)


def probleme_actuel():
    img = Image.new("RGB", (1100, 420), "white")
    d = ImageDraw.Draw(img)
    title(d, "Figure 3 — Problème actuel : circuit sans mémoire exploitable")
    nodes = [
        (40, 120, "Document\npapier", "#e8f4fc"),
        (240, 120, "Secrétariat", "#fff"),
        (440, 80, "Registre /\ncahier", "#fff3cd"),
        (440, 180, "Bureau", "#fff"),
        (640, 120, "Agent", "#fff"),
        (840, 80, "Post-it /\noral", "#f8d7da"),
        (840, 180, "Chef de\nbureau", "#fff"),
    ]
    centers = []
    for x, y, t, c in nodes:
        cx, cy, w, h = box(d, (x, y), t, fill=c)
        centers.append((cx, cy, w, h, x, y))
    arrow(d, (210, 146), (240, 146))
    arrow(d, (410, 146), (440, 146))
    arrow(d, (530, 106), (640, 130))
    arrow(d, (530, 206), (640, 160))
    arrow(d, (610, 146), (640, 146))
    arrow(d, (810, 146), (840, 146))
    box(d, (360, 300), "Mémoire dispersée\n→ perte, blocage, retard non mesurable", fill="#fdecea", w=380, h=60)
    arrow(d, (485, 106), (485, 300), color="#c0392b")
    arrow(d, (925, 106), (550, 300), color="#c0392b")
    save(img, "probleme_actuel.png")


def as_is_to_be():
    img = Image.new("RGB", (1100, 500), "white")
    d = ImageDraw.Draw(img)
    title(d, "Figure 4 — Comparaison AS-IS / TO-BE (circuit note / dossier à valider)")
    d.text((60, 55), "AS-IS", fill="#333", font=font(12, True))
    d.text((580, 55), "TO-BE avec SYSTRA", fill="#333", font=font(12, True))
    asis = ["Document reçu", "Enregistrement partiel", "Traitement", "Validation", "Clôture"]
    tobe = ["Document reçu", "Enregistrement + référence", "Affectation + traitement", "Transmission + validation", "Clôture + historique"]
    y = 90
    for i, label in enumerate(asis):
        box(d, (60, y), label, fill="#f8f9fa", w=200, h=48)
        if i < len(asis) - 1:
            arrow(d, (160, y + 48), (160, y + 68))
        y += 68
    box(d, (60, y + 10), "Ruptures : pas de trace complète", fill="#fdecea", w=240, h=48)
    y = 90
    for i, label in enumerate(tobe):
        box(d, (580, y), label, fill="#e8f8f0", w=260, h=48)
        if i < len(tobe) - 1:
            arrow(d, (710, y + 48), (710, y + 68))
        y += 68
    box(d, (580, y + 10), "Chaque étape génère un événement tracé", fill="#e8f8f0", w=300, h=48)
    save(img, "as_is_to_be.png")


def cas_utilisation():
    img = Image.new("RGB", (1100, 620), "white")
    d = ImageDraw.Draw(img)
    title(d, "Figure 5 — Cas d'utilisation provisoires du MVP SYSTRA")
    actors = ["Secrétaire", "Agent", "Chef bureau", "Chef division", "Directrice", "Administrateur"]
    ax = 40
    for a in actors:
        box(d, (ax, 70), a, fill="#e8f4fc", w=120, h=40)
        ax += 135
    cases = [
        "Se connecter", "Enregistrer\ndocument", "Affecter tâche", "Traiter tâche",
        "Transmettre", "Valider", "Rejeter / retourner", "Consulter\nhistorique",
        "Rechercher", "Tableau de bord", "Administrer\nréférentiels", "Historiser\n(inclus)",
    ]
    x, y = 40, 170
    for i, c in enumerate(cases):
        box(d, (x, y), c, fill="#fff" if "Historiser" not in c else "#fff3cd", w=150, h=52)
        x += 170
        if (i + 1) % 4 == 0:
            x = 40
            y += 80
    d.text((40, 520), "Chaque action métier inclut l'historisation automatique.", fill="#444", font=font(11))
    save(img, "cas_utilisation.png")


def activite_circuit():
    img = Image.new("RGB", (900, 700), "white")
    d = ImageDraw.Draw(img)
    title(d, "Figure 6 — Activité du circuit note / dossier à valider")
    steps = [
        "Document reçu", "Enregistrement", "Mise en action", "Affectation",
        "Traitement", "Transmission", "Demande de validation", "Décision",
        "Validé / Retour / Rejet / Blocage", "Clôture", "Parcours reconstituable",
    ]
    y = 60
    for i, s in enumerate(steps):
        fill = "#e8f8f0" if i in (0, len(steps) - 1) else "#fff"
        if "Décision" in s or "Validé" in s:
            fill = "#fff3cd"
        box(d, (300, y), s, fill=fill, w=300, h=48)
        if i < len(steps) - 1:
            arrow(d, (450, y + 48), (450, y + 58))
            d.text((460, y + 48), "historique", fill="#666", font=font(9))
        y += 58
    save(img, "activite_circuit_reference.png")


if __name__ == "__main__":
    probleme_actuel()
    as_is_to_be()
    cas_utilisation()
    activite_circuit()
