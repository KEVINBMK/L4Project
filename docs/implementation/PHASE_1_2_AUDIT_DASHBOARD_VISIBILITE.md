# PHASE 1.2 — Audit Tableau de bord et visibilité des dossiers

**Date :** 19 juillet 2026  
**Agents :** 01 (via orchestrateur), 00 Orchestrateur  
**Mutation :** aucune (audit lecture seule)  

---

## 1. État initial audité

| Composant | Fichier | Constat |
|---|---|---|
| DashboardController | `src/Module/Administration/Presentation/Web/DashboardController.php` | Compteurs + 8 derniers documents **globaux** |
| DashboardService | — | **Absent** |
| DocumentRepository | `…/DocumentRepository.php` | `dashboardCounts()`, `latest()`, `search*` sans filtre User |
| TacheRepository | `…/TacheRepository.php` | `findForUser` existe ; non utilisé au dashboard |
| Template dashboard | `templates/dashboard/index.html.twig` | **Unique** pour tous les rôles métier |
| Menus | `app_navigation.html.twig` | Bifurcation admin technique vs reste uniquement |
| DocumentVoter | `DOCUMENT_VIEW`, `DOCUMENT_TRANSITION` | Accès métier global, pas de scope dossier |
| security.yaml | `ROLE_USER` sur `/` | Pas de scope métier |
| API documents | `DocumentApiController` | Même `search()` pour tous les rôles métier |

---

## 2. Cause exacte du tableau de bord identique

1. Un seul contrôleur et un seul template pour tous les rôles métier.  
2. `DocumentRepository::dashboardCounts()` et `::latest()` agrègent **toute** la table `documents`.  
3. Aucun service de scope / visibilité.  
4. Seule exception : admin technique pur (`ROLE_ADMIN` + 2 rôles) redirigé vers `/administration`.  

Les différences Twig (bouton « Nouveau document ») sont cosmétiques et ne changent pas les données.

---

## 3. Écarts vs exigences Phase 1.2

| Exigence | Statut |
|---|---|
| Visibilité par rôle (agent limité, chef bureau, etc.) | **Manquant** |
| DocumentVisibilityService / DashboardScopeService | **Manquant** |
| Partials dashboard par rôle | **Manquant** |
| Menus différenciés + protection backend | **Partiel** (admin seulement) |
| Voters DOCUMENT_EDIT / ASSIGN / VALIDATE / VIEW_CONFIDENTIAL | **Manquant** |
| API filtrée par visibilité | **Manquant** |
| 403/404 uniforme sur dossier non autorisé | **Partiel** (VIEW trop large) |
| Tests de visibilité | **Manquant** |

---

## 4. Décisions d’implémentation (orchestrateur)

1. Créer `DocumentVisibilityService` + `DashboardScopeService` (règles centralisées).  
2. Enrichir `DocumentVoter` (VIEW, EDIT, ASSIGN, VALIDATE, VIEW_CONFIDENTIAL).  
3. Requêtes repository paramétrées par scope (pas de `findAll()` métier).  
4. Partials Twig `templates/dashboard/_*.html.twig` + menu par rôle.  
5. API documents/dashboard alignées sur les mêmes services.  
6. Politique d’accès dossier non autorisé : **HTTP 403** uniforme.  
7. Aucune migration schéma si non nécessaire.  
8. Aucune mutation Git.

**Verdict auditeur :** POURSUIVRE l’implémentation Phase 1.2.
