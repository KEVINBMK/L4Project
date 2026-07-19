# PHASE 0 — Audit du dépôt SYSTRA

**Date :** 18 juillet 2026  
**Branche locale :** `develop/phase0-socle-symfony`  
**Agent :** 01 — Audit du dépôt  
**Dépôt distant :** https://github.com/KEVINBMK/L4Project  

---

## 1. État Git

| Élément | Valeur |
|---|---|
| Branche courante | `develop/phase0-socle-symfony` (déjà existante, réutilisée) |
| Branches locales | `main`, `memoire/chapitre2-diagrammes`, `develop/phase0-socle-symfony` |
| Branches distantes | `origin/main`, `origin/Archive`, `origin/memoire/chapitre2-diagrammes` |
| Projet Symfony existant | **Non** |
| `composer.json` à la racine | **Non** |
| Dossier `application/` | **Absent** avant Phase 0 |
| Dossier `docs/` | **Absent** avant Phase 0 |

Derniers commits observés (lecture seule) :

- `bb1b932` — docs: insérer les premiers schémas du chapitre 2
- `992bdea` — docs: ajouter la version LaTeX active du mémoire SYSTRA
- `deab3be` — Initialisation du projet SYSTRA sur main

---

## 2. Contenu préservé (ne pas supprimer)

| Zone | Contenu | Statut |
|---|---|---|
| `agents/` | 20 agents + README équipe | À préserver |
| `contexte/` | Notes terrain, glossaire, vision, problèmes | À préserver |
| `livrables_reflexion/` | Livrables 00–13 (cadrage, acteurs, circuits, MVP, données, modélisation) | À préserver |
| `memoire_systra/` | Mémoire LaTeX (`Mon_memoire/`), diagrammes, archives | À préserver |
| `JOURNAL_DECISIONS.md` | Journal des décisions métier et techniques antérieures | À préserver |
| `Criteres_L4.pdf` | Critères FASI | À préserver |
| `Guide_Redaction_Monographie.pdf` | Guide rédaction | À préserver |

---

## 3. Contenu obsolète ou à corriger (sans suppression)

| Élément | Constat | Action Phase 0 |
|---|---|---|
| `README.md` racine | Ancien sujet « Estimation et planification d’effort » ; ne décrit plus SYSTRA | Remplacer / réécrire |
| Branche `origin/Archive` | Ancien L4 (hors SYSTRA) | Ne pas modifier |
| Stack dans `JOURNAL_DECISIONS.md` (Décision n°9) | Laravel 11 + PostgreSQL 16 + JWT | **Contradiction** avec la décision Phase 0 (Symfony + MySQL + sessions). Priorité : dernière instruction de Kevin. Documenter dans ADR, proposer entrée journal après validation. |

---

## 4. Environnement machine

| Outil | Présent |
|---|---|
| Docker | Oui (29.1.3) |
| Docker Compose | Oui (2.40.3) |
| PHP local | **Non** |
| Composer local | **Non** |
| Symfony CLI | **Non** |

Conséquence : l’initialisation Symfony et les validations Phase 0 passent par Docker.

---

## 5. Emplacement recommandé pour l’application

**Décision :** placer le code Symfony dans `application/` à la racine du dépôt.

**Justification :**

1. La racine contient déjà la documentation métier et le mémoire.
2. Un monolithe Symfony à la racine écraserait le README et mélangerait code et livrables.
3. `application/` isole le socle technique sans détruire les documents existants.

---

## 6. Fichiers Git non liés à la Phase 0 (laissés intacts)

Des modifications locales non liées au socle étaient présentes au moment de l’audit (diagrammes mémoire, ZIP, fichiers `.tex` corrigés).  
**Aucune de ces modifications n’est touchée par la Phase 0.**

---

## 7. Conclusion de l’audit

- Le dépôt est un **projet de conception / mémoire** sans code applicatif.
- La Phase 0 peut créer `application/` + `docs/` sans conflit structurel.
- La stack Phase 0 (Symfony + MySQL) **remplace** la stack Laravel + PostgreSQL pour le prototype, sur instruction explicite du propriétaire.
- Critères d’acceptation Phase 0 : démarrage Docker, MySQL healthy, Twig `/`, API `/api/v1/health`, PHPUnit vert, README à jour, aucun secret, aucun module métier complet.
