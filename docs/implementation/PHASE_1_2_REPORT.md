# PHASE 1.2 — Rapport Tableau de bord par rôle et visibilité

**Date :** 19 juillet 2026  
**Statut proposé à l’orchestrateur :** RÉUSSI  
**Mutation Git :** aucune  

---

## 1. État initial

Le dashboard chargeait `dashboardCounts()` et `latest()` **sans filtre** utilisateur/rôle.  
Un seul template `dashboard/index.html.twig` servait tous les profils métier.  
`DocumentVoter::VIEW` n’exigeait que `canAccessBusiness`.  
Les listes documents (Twig + API) utilisaient `search()` global.

## 2. Cause du tableau de bord identique

Absence de service de scope ; requêtes repository globales ; pas de partials par rôle.

## 3. Agents mobilisés

00 Orchestrateur, 04 Sécurité, 05 Organisation, 06 Documents, 07 Tâches, 12 Twig, 13 API, 14 Tests, 15 Revue (autocontrôle), 16 Intégration, 17 Documentation.

## 4. Règles de visibilité implémentées

| Rôle | Visibilité dossiers |
|---|---|
| `ROLE_ADMIN` | Aucun contenu métier |
| `ROLE_SECRETARIAT` / `ROLE_SECRETAIRE_DIRECTION` | Tous (métadonnées) ; pas de confidentiel ; pas de validation |
| `ROLE_AGENT` | Créés / tâches (officiel ou exécutant) / historique personnel |
| `ROLE_CHEF_BUREAU` | Dossiers de **son** bureau |
| `ROLE_CHEF_DIVISION` | Périmètre DANTIC global (pas de table hiérarchie bureau→division) |
| `ROLE_DIRECTRICE` | Tous les dossiers DANTIC |
| Accès dossier refusé | **HTTP 403** uniforme |

## 5. Contenu dashboard par rôle

Partials : `_secretariat`, `_agent`, `_chef_bureau`, `_chef_division`, `_directrice`, `_administrateur`.

## 6. Menus par rôle

`app_navigation.html.twig` différencie admin, agent, secrétariat, chef bureau, chef division, directrice.  
Routes backend protégées via RolePolicy / Voters / `searchVisible`.

## 7. Services / Voters / repositories

- `DocumentVisibilityService`
- `DashboardScopeService`
- `DocumentVoter` : VIEW, EDIT, ASSIGN, VALIDATE, VIEW_CONFIDENTIAL, TRANSITION
- `DocumentRepository::visibleQueryBuilder` / `searchVisible` / `countsForUser` / `latestForUser`
- `TacheRepository::findVisibleForUser`

## 8. API

- `GET /api/v1/documents` filtré
- `GET /api/v1/documents/{id}` + 403 si hors périmètre
- `GET /api/v1/taches` filtré
- `GET /api/v1/dashboard` indicateurs selon rôle (admin sans dossiers)

## 9. Tests

- Unitaires visibilité / voters
- Fonctionnels menus, dashboards, 403 agent, API admin, API dashboard

## 10. Résultats exacts

```
lint:container → OK
lint:twig → 35 fichiers OK
doctrine:migrations:status → Current Version20260719130000, 0 new
PHPUnit → OK (42 tests, 110 assertions, 1 skipped)
```

## 11. Limites

- Chef de division : pas de rattachement formel « bureaux supervisés » en schéma → scope global DANTIC.
- Historique index filtré en mémoire (200 derniers événements).
- Export PDF textuel minimal (sans lib PDF).
- Phase 2 workflow non démarrée.

## 12. Captures recommandées

1. Dashboard agent vs chef bureau vs directrice  
2. Menu agent vs secrétariat vs admin  
3. 403 agent sur dossier étranger  
4. Dashboard admin sans dossiers métier  

## 13. Prochaine phase

Phase 2 — Documents et Tâches (circuits métier complets), après validation humaine.

## 14. Git

Aucun `git add`, `commit` ou `push`.
