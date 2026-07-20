# Phase 5.1 — Audit UX simplification SYSTRA

**Branche :** `feature/phase-5-1-ux-simplification`  
**Date :** 2026-07-20  
**Périmètre :** 43 templates Twig, CSS connecté, dashboards, navigation

---

## Problèmes initiaux (synthèse)

1. Logique métier de transitions dans `document/show.html.twig` (~80 lignes).
2. Navigation trop longue, « Mot de passe » en lien principal, conditions Twig lourdes.
3. Notifications masquées sur mobile (CSS).
4. Dashboards : 4 métriques + listes longues (8–10), peu d’action principale claire.
5. Filtres documents (17) et tâches (12) toujours ouverts.
6. Footer connecté = footer public institutionnel complet.
7. Traits longs « — » : ~63 dans templates (titres, placeholders, séparateurs).
8. Espace connecté trop décoratif / peu dense.
9. Validations : libellés techniques « N1 / N2 ».
10. Actions Valider / Rejeter au même niveau visuel.

## Décisions retenues

- `NavigationBuilder` serveur (même modèle desktop/mobile).
- Menu utilisateur : Profil, Mot de passe, Déconnexion.
- Footer connecté compact vs footer public riche.
- ViewModel d’actions document côté PHP.
- Dashboards : 3 indicateurs, 5 éléments, 1 CTA.
- Filtres avancés en accordéon.
- Remplacement des « — » par formulations explicites ou « | » dans les titres.
- CSS `.app-body--connected` plus calme.

## Hors périmètre

- Pas de migration DB.
- Pas de changement de Voters / CSRF / Workflow.
- Pas de Phase 6.

## Suite

Implémentation immédiate des corrections listées dans le rapport Phase 5.1.
