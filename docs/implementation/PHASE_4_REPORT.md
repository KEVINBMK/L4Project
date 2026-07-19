# PHASE 4 — Rapport final — Notifications, recherche, filtres, indicateurs, rapports, exports et tableaux de bord

**Statut :** RÉUSSI  
**Date :** 19 juillet 2026  
**Branche :** `feature/phase-4-notifications-rapports`  
**Dépôt :** KEVINBMK/L4Project  

---

## 1. État initial

Phases 1–3 terminées. Commit 1 (audit) et Commit 2 (modèle Notification + migration `Version20260719180000`) déjà intégrés. Le lot final finalise consultation notifications, filtres, indicateurs, rapports, CSV/PDF, dashboards, API v1, fixtures et tests.

## 2. Agents utilisés

00 Orchestrateur, 01 Auditeur, 02 Architecte, 04 Sécurité, 05 Organisation, 06 Documents, 07 Tâches, 08 Workflow, 09 Validations, 10 Traçabilité, 11 Notifications, 12 Twig, 13 API, 14 Tests, 15 Réviseur, 16 Intégration, 17 Documentation, 18 Démonstration.

## 3. Architecture

Monolithe Symfony 7.4 / Twig / Bootstrap / Doctrine / MySQL. Réutilisation de `DocumentVisibilityService`, `DashboardScopeService`, `SimplePdfExporter`. Nouveau service central `AdministrativeIndicatorService` (sans doublon de scope). Pas de nouvelle lib PDF, pas de Messenger/Redis/WebSocket.

## 4. Notifications

- Consultation paginée `/notifications` (non lues d’abord, filtres toutes/non lues/lues)
- `POST /notifications/{publicId}/lire` + `POST /notifications/tout-lire` (CSRF)
- Badge header via `systra_unread_notification_count()`
- `NotificationVoter` (`NOTIFICATION_VIEW`, `NOTIFICATION_MARK_READ`)
- Admin ne voit pas les notifications métier des autres

## 5. Sécurité

Voters notifications ; filtres scoped SQL ; anti-IDOR publicId ; CSRF Twig ; liens internes uniquement ; CSV sanitizer ; admin technique sans données métier automatiques.

## 6. Filtres documents

`DocumentSearchCriteria` + `DocumentRepository::searchAdvanced` — référence, objet, type, statut, bureaux, provenance/destination, confidentialité, dates, acteurs, vues rapides, archives exclues par défaut, pagination.

## 7. Filtres tâches

`TaskSearchCriteria` + `TacheRepository::searchAdvanced` — titre, document, statut, priorité, bureau, acteurs, échéances, retard (`TaskStatus::isTerminal()` / `nonTerminalValues()` centralisés).

## 8. Indicateurs

`AdministrativeIndicatorService` : documents, tâches, validations, délais (heures via `HistoriqueActionRepository::averageDelayHours`), technique admin. Null si aucune donnée — pas de division par zéro.

**Méthode délais :** moyenne des écarts horaires entre paires d’événements historiques (ex. RECEPTION → MISE_EN_ACTION), filtrées par visibilité utilisateur.

## 9. Rapports par rôle

`ReportBuilderService` adapte titre, périmètre et contenu (agent, secrétariat, chef bureau, chef division, directrice, admin technique).

## 10. Page Rapports

`GET /rapports` → HTTP 200 `text/html`, aucun téléchargement automatique. Filtres URL, indicateurs, tableau, boutons export séparés.

## 11. CSV

`GET /rapports/export/csv` (+ alias legacy `.csv`) — UTF-8 BOM, `;`, nom daté, `CsvSanitizer` pour `=+-@`.

## 12. Aperçu imprimable

`GET /rapports/apercu` — HTML, identité SYSTRA/DANTIC/Ministère du Plan, CSS print, sans attachment.

## 13. PDF

`GET /rapports/export/pdf` — `SimplePdfExporter` uniquement, `application/pdf` + `Content-Disposition: attachment`.

## 14. Tableaux de bord

Enrichis via indicateurs centralisés + retards SQL + notifications non lues (selon rôle).

## 15. API v1

- `/api/v1/notifications` (+ count, lire, tout-lire)
- `/api/v1/rapports/synthese|documents|taches|validations`
- `/api/v1/indicateurs/dashboard`

DTO JSON, mêmes règles de périmètre que Twig.

## 16. Performances

Pas de `findAll()` métier ; recherches QueryBuilder ; COUNT/GROUP BY ; retards SQL ; `countByBureauForUser` ; pagination listes.

## 17. Migrations

| Fichier | Tables | Colonnes | Index | FK | DROP | NOT NULL | Appliquée |
|---|---|---|---|---|---|---|---|
| `Version20260719180000` | notifications | lien, document_id, tache_id ; type VARCHAR(40) | USER_LUE, DOCUMENT, TACHE | document/tache SET NULL | aucun | aucun nouveau | **Oui** |

Aucune migration supplémentaire dans ce lot final.

## 18. Fixtures

`app:fixtures:phase4-notifications-rapports` — idempotente, sans purge (réfs DANTIC/2026/9401–9410 + notifications).

## 19. Tests

Suite PHPUnit : **OK (90 tests, 294 assertions)**. lint:container OK, lint:twig 39 fichiers OK, mapping 10 entités.

## 20. Recette manuelle

| Profil | Parcours |
|---|---|
| Agent | `/notifications`, `/taches?filtre=en_retard`, `/documents`, `/rapports`, CSV |
| Secrétariat | filtres documents reçus, rapport administratif, pas de confidentiel |
| Chef bureau | validations, tâches bureau, rapport bureau |
| Chef division | validations division, comparaison bureaux |
| Directrice | décisions, rapport global, délais, PDF |
| Admin | `/rapports` technique, API indicateurs sans documents métier |

## 21. Captures recommandées

Header badge notifications ; page filtres documents ; page rapports HTML ; aperçu print ; téléchargement CSV/PDF séparés ; dashboard Directrice vs Admin.

## 22. Limites

- PDF maison (ASCII, volume limité)
- Certains délais validation division/direction restent `null` faute de paires d’événements suffisamment discriminées
- Pas de graphiques complexes
- Pas de notifications externes

## 23. Réservé Phase 5

Durcissement sécurité final, optimisation Docker, déploiement, audit sécu final, préparation mémoire/défense.
