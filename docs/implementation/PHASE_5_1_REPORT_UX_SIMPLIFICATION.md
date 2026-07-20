# Phase 5.1 — Rapport UX simplification SYSTRA

**Branche :** `feature/phase-5-1-ux-simplification`  
**Date :** 2026-07-20  
**Statut :** RÉUSSI

## Problèmes initiaux

Charge mentale élevée : navigation longue, « Mot de passe » en lien principal, dashboards à 4 métriques + listes longues, filtres toujours ouverts, logique métier dans Twig, footer institutionnel dans l’espace connecté, notifications masquées sur mobile, ~63 traits longs « — » dans les templates.

## Décisions UX

- NavigationBuilder serveur (max 5 destinations + menu Plus).
- Menu utilisateur : profil, mot de passe, déconnexion.
- Footer connecté compact.
- DocumentPageViewModelFactory pour la prochaine action.
- Dashboards : 3 indicateurs, 5 éléments, 1 CTA.
- Filtres avancés repliés.
- Suppression des traits longs visibles dans templates (+ exports UI).

## Navigation avant / après

Avant : 5–6 liens + Mot de passe, conditions Twig par rôle.  
Après : Accueil + 3 destinations + Plus ; même modèle desktop/mobile.

## Dashboards

Recentrés sur « Que dois-je faire maintenant ? » avec métriques compactes et listes limitées.

## Filtres / fiches / validations / notifications / admin

Filtres simples + accordéon ; fiche document avec Prochaine étape ; validations en libellés métier ; notifications en liste compacte ; administration en hub.

## Traits longs

- Avant (templates) : ~63  
- Après (templates + public/js) : **0**  
- Fixtures console : conservées (données de démo hors UI)

## Tests

103 tests, 360 assertions, OK. Cache prod OK. Lint Twig/YAML/container OK.

## Limites

- Pas de redesign public landing.
- CSP / sécurité Phase 5 inchangées.
- Historique complet toujours disponible en accordéon (5 événements affichés d’abord).
- Recette manuelle multi-viewport à compléter par Kevin.
