# PHASE 4 — Audit Notifications, Recherche, Filtres, Indicateurs, Rapports, Exports et Tableaux de bord

**Date :** 19 juillet 2026  
**Dépôt :** KEVINBMK/L4Project  
**Branche :** `feature/phase-4-notifications-rapports`  
**HEAD de base :** `a17c5e9` — feat: centraliser le workflow hiérarchique de SYSTRA  
**Agents mobilisés :** 00 Orchestrateur, 01 Auditeur, 02 Architecte (consultation), 04 Sécurité, 05 Organisation, 06 Documents, 07 Tâches, 08 Workflow, 09 Validations, 10 Traçabilité, 11 Notifications, 12 Twig, 13 API, 14 Tests, 15 Réviseur (consultation), 16 Intégration (consultation), 17 Documentation, 18 Démonstration (consultation)  

**Mutation fonctionnelle :** aucune dans ce micro-lot (audit seul — Commit 1).

---

## 1. État initial (contrôle Git)

| Élément | Valeur |
|---|---|
| Branche active | `feature/phase-4-notifications-rapports` (exacte — OK) |
| Suivi distant | à jour avec `origin/feature/phase-4-notifications-rapports` |
| Remote | `origin` → `https://github.com/KEVINBMK/L4Project.git` |
| user.name / email | KEVINBMK / bitubishakevin5@gmail.com (**non modifié**) |
| Phases 1–3 | Terminées (organisation, documents/tâches, workflow hiérarchique) |
| Migration courante | `DoctrineMigrations\Version20260719150000` (4 exécutées, 0 nouvelle) |
| lint:container | `[OK]` |
| ReportPageTest | OK (2 tests, 11 assertions) |
| Fichiers hors périmètre non suivis | mémoire, diagrammes, `HISTORIQUE DU MIN.PLAN.docx` — **ne pas indexer** |

---

## 2. Fonctionnalités existantes réutilisables

### 2.1 Notifications

| Élément | Chemin / détail | État |
|---|---|---|
| Entité `Notification` | `application/src/Module/Notification/Domain/Entity/Notification.php` | Oui — `destinataire`, `titre`, `message`, `type` (string, défaut `INFO`), `lueLe`, `createdAt`, `publicId` (ULID) |
| Repository | `…/NotificationRepository.php` | `findForUser($userId, $limit=50)`, `countUnread($userId)` |
| Service | `…/NotificationService.php` | `notify()` — persist **sans flush** dédié |
| Twig liste | `GET /notifications` → `app_notifications_index` | Oui |
| Marquer lue | `POST /notifications/{publicId}/lire` + CSRF | Oui — scope `destinataire` (anti-IDOR) |
| Template | `templates/notification/index.html.twig` | Oui |
| Badge header | `templates/base.html.twig` | **Partiel** — icône cloche sans compteur global |
| Compteur dashboard | `DashboardController` + `_secretariat.html.twig` | Seulement secrétariat |
| Lien document / tâche | FK + champ `lien` | **Absent** |
| Enum types métier P4 | `TACHE_AFFECTEE`, `VALIDATION_*`, etc. | **Absent** (`INFO` / `ALERTE` ad hoc) |
| `POST /notifications/tout-lire` | — | **Absent** |
| Pagination / filtre lu-non lu | — | **Absent** (limite fixe 50) |
| NotificationVoter | — | **Absent** |
| API `/api/v1/notifications*` | — | **Absent** |
| Tests | — | **Absents** |
| Index | `IDX_NOTIFICATION_USER` (`destinataire_id`) | Partiel — manque `(destinataire_id, lue_le)` |

**Création actuelle (Phase 3) :** uniquement `DocumentTransitionService::notifyRelevantUser()` :

| Action | Destinataire | Type |
|---|---|---|
| `AFFECTER` | exécutant réel ou responsable officiel | INFO |
| `RETOURNER_*` / `RETOURNER_CORRECTION` | idem | INFO |
| `BLOQUER` | responsable officiel | ALERTE |

**Non couverts :** validations, rejets, transmissions, clôture, archivage, décision direction, déblocage, tâche réaffectée.

### 2.2 Documents — recherche et filtres

| Élément | État |
|---|---|
| `DocumentRepository::searchVisible` | Oui — scoped via `visibleQueryBuilder` |
| `search` / `searchReport` / `reportCounts` / `countsForUser` | Oui |
| Filtres UI `/documents` | `q`, `statut`, `bureau` seulement |
| Filtres rapports | + `type`, `du`, `au` |
| `findAll()` métier dans `src/` | **Non trouvé** |
| Query Object / DTO recherche | **Absent** |
| Archives exclues par défaut | **Non** |
| Filtres avancés P4 | **Manquants** : référence dédiée, objet, confidentialité, provenance, destination, créateur, responsable, exécutant, bloqués/retournés/rejetés/archivés |

### 2.3 Tâches — recherche et filtres

| Élément | État |
|---|---|
| `TacheRepository::findVisibleForUser` | Oui (sans limite SQL pour division/directrice) |
| Filtres UI `/taches` | **Absents** |
| `findOverdue` | Oui — **sans scope utilisateur** (batch système) |
| `TaskStatus::isTerminal()` | **Absent** (contrairement à `DocumentStatus::isTerminal()`) |
| Statuts terminaux centralisés | **Partiels** — listes dupliquées (repo, dashboard, commande) |
| Filtre retard / priorité / bureau / exécutant | **Absent** en UI |

**Écart secrétariat/auditeur :** scope document global, mais tâches filtrées comme agent (assignation seulement).

### 2.4 Validations et historique

| Élément | État |
|---|---|
| `ValidationRepository` | Coquille vide — pas de méthodes métier / agrégations |
| Page `/validations` | Boucles PHP sur `searchVisible` (filtrage mémoire) |
| `HistoriqueActionRepository` | `findByDocumentPublicId` seulement |
| Page `/historique` | `findBy([], …, 200)` puis filtre PHP via `DocumentVisibilityService` |

### 2.5 Indicateurs / tableaux de bord

| Élément | État |
|---|---|
| `DashboardScopeService` | Oui — partials par rôle (`_agent`, `_secretariat`, `_chef_bureau`, `_chef_division`, `_directrice`, `_administrateur`) |
| `AdministrativeIndicatorService` | **Absent** |
| Compteurs documents par statut | Oui via `countsForUser` (SQL) |
| Délais moyens (AVG) | **Absents** |
| Comparaison bureaux | Partiel — agrégation PHP sur 200 docs (`documentsByBureau`) |
| API `/api/v1/dashboard` | Oui — compteurs partiels, **sans** `unread_notifications` |

### 2.6 Rapports et exports

| Élément | Chemin / détail | État |
|---|---|---|
| `GET /rapports` | `ReportController::index` → `report/index.html.twig` | Oui — HTML 200, **pas** d’attachment |
| Menu → `/rapports` | header, mobile (même partial), footer, dashboard | Oui — pointe vers `app_rapport_index` |
| Attribut `download` menu | — | **Absent** (testé dans `ReportPageTest`) |
| `GET /rapports/export.csv` | attachment `systra-rapports.csv`, BOM UTF-8, `;` | Oui — bouton explicite |
| `GET /rapports/export.pdf` | `SimplePdfExporter`, attachment | Oui — bouton explicite |
| Legacy `/rapports/documents.csv` | Redirect 302 → index | Oui |
| Aperçu imprimable `/rapports/apercu` | — | **Absent** |
| Rapport différencié par rôle | Même page ; périmètre via visibilité | **Partiel** |
| Injection CSV (`=+-@`) | — | **Non neutralisée** |
| Nom de fichier daté / bureau | `systra-rapports.csv` fixe | À enrichir |
| Voters `REPORT_*` / `INDICATOR_*` | — | **Absents** — accès via `RolePolicy::assertCanAccessBusiness` |
| Tests | `tests/Functional/ReportPageTest.php` | HTML + PDF disposition (2 tests) |

**Navigation incohérente :**

- AGENT : pas de lien Rapports dans le header ; lien footer + accès HTTP possible.
- ADMIN : pas de lien Rapports (conformité métier) ; dashboard sans bouton Rapports.
- AUDITEUR : accès business possible, pas de lien header Rapports.

### 2.7 Dépendances Composer (CSV / PDF)

| Besoin | Dépendance | Décision audit |
|---|---|---|
| CSV | Aucune — `fputcsv()` natif | Réutiliser |
| PDF | Aucune (dompdf/tcpdf/mpdf/fpdf absents) | Réutiliser `SimplePdfExporter` |
| league/csv / PhpSpreadsheet | Absents | Ne pas ajouter sans autorisation Kevin |

**Limite PDF actuel :** ASCII translittéré, ~1 page (~50 lignes), troncature silencieuse malgré limite requête 500.

### 2.8 API v1

| Endpoint | Existe |
|---|---|
| `/api/v1/dashboard` | Oui (partiel) |
| `/api/v1/documents`, `/api/v1/taches` | Oui |
| `/api/v1/notifications*` | **Non** |
| `/api/v1/rapports*` | **Non** |
| `/api/v1/indicateurs/dashboard` | **Non** |

### 2.9 Visibilité (ne pas tripler)

| Composant | Fichier |
|---|---|
| `DocumentVisibilityService` | `…/Security/Domain/Service/DocumentVisibilityService.php` |
| `DocumentRepository::visibleQueryBuilder` | Règles **parallèles** (ADMIN=`1=0`, global, bureau, agent) |
| Visibilité tâches | Dans `TacheRepository::findVisibleForUser` — **pas** de `TacheVisibilityService` |
| `DashboardScopeService` | Agrège selon `primaryDashboardRole()` |
| `RolePolicy` | Accès business, validation par niveau, exclusion admin métier |

Phase 4 doit **réutiliser** service + QB existants, pas inventer une troisième copie.

### 2.10 Index déjà présents (migrations)

| Table | Index utiles |
|---|---|
| documents | type, bureau, creator, `idx_document_statut`, `idx_document_reference` |
| taches | official, actual, `UNIQ_TASK_DOCUMENT` — **pas** statut / échéance |
| validations | document, user, `idx_validation_document_niveau` |
| historique_actions | document, task, actor, `idx_historique_document_date` |
| notifications | `IDX_NOTIFICATION_USER` (destinataire seul) |

---

## 3. Problèmes trouvés (preuves)

| # | Problème | Gravité | Preuve |
|---|---|---|---|
| P1 | Notifications sans lien document/tâche ni types métier P4 | Haute | Entité `Notification.php` |
| P2 | Couverture workflow notifications ~6/25 actions | Haute | `DocumentTransitionService::notifyRelevantUser` |
| P3 | Pas de « tout lire », pagination, filtre lu/non lu | Haute | `NotificationController` / repository |
| P4 | Badge header sans compteur non-lus | Moyenne | `base.html.twig` |
| P5 | Filtres documents incomplets (UI + DTO) | Haute | `DocumentController` / templates |
| P6 | Aucun filtre UI tâches | Haute | `task/index.html.twig` |
| P7 | `findOverdue` sans scope utilisateur | Haute (si réutilisé UI) | `TacheRepository` |
| P8 | Pas de `TaskStatus::isTerminal()` central | Moyenne | `TaskStatus.php` vs `DocumentStatus::isTerminal()` |
| P9 | Indicateurs dispersés ; pas de délais moyens | Haute | `DashboardScopeService` |
| P10 | Agrégations PHP (`by_bureau`, overdue agent, historique, validations) | Haute | Dashboard / History / Validation controllers |
| P11 | `ValidationRepository` vide | Moyenne | fichier repository |
| P12 | Pas d’aperçu imprimable dédié | Moyenne | routes rapports |
| P13 | Injection CSV non neutralisée | Haute | `ReportController::exportCsv` |
| P14 | PDF tronqué / non UTF-8 | Moyenne | `SimplePdfExporter` |
| P15 | Pas de voters `NOTIFICATION_*`, `REPORT_*`, `INDICATOR_*` | Moyenne | module Security |
| P16 | API notifications / rapports / indicateurs absente | Haute | contrôleurs API |
| P17 | Aucun test notifications / CSV / indicateurs | Haute | `tests/` |
| P18 | Nav Rapports incohérente (agent header vs footer) | Basse | `app_navigation` vs footer |
| P19 | Notification dans la transaction métier (rollback croisé) | Moyenne | `DocumentTransitionService` |
| P20 | Index manquants recherche/indicateurs | Moyenne | migrations / entités |
| P21 | Duplication règles visibilité document (service ↔ QB) | Moyenne | risque divergence P4 |
| P22 | `ValidationVoter` sans contrôle bureau (dette Phase 3) | Moyenne | hors correctif direct P4 sauf si touché |

**Recherches ciblées demandées :**

| Recherche | Résultat |
|---|---|
| `findAll()` pages métier | **Absent** de `application/src/` |
| Téléchargement auto depuis menu Rapports | **Corrigé** — menu → `/rapports` HTML |
| `Content-Disposition: attachment` sur `/rapports` | **Non** — seulement export.csv / export.pdf |
| Attribut `download` liens menu | **Absent** |
| Compteurs sans périmètre | Risque `findOverdue` + agrégations PHP tronquées |
| Notification visible par mauvais user | **Mitigé** via `destinataire` sur lecture |

---

## 4. Règles de visibilité (à respecter en Phase 4)

| Rôle | Notifications | Listes / filtres | Rapports | Indicateurs |
|---|---|---|---|---|
| **ROLE_AGENT** | Siennes uniquement | Ses docs / tâches | Personnel | Personnels |
| **ROLE_SECRETARIAT** | Siennes | Métadonnées globales | Suivi administratif | Suivi admin ; **pas** confidentiel / décision métier |
| **ROLE_CHEF_BUREAU** | Siennes | Son bureau | Rapport bureau | Bureau (validations L1, retards, blocages) |
| **ROLE_CHEF_DIVISION** | Siennes | Périmètre DANTIC MVP documenté | Division + comparaison bureaux | Division |
| **ROLE_DIRECTRICE** | Siennes | Global DANTIC | Rapport global | Globaux + délais |
| **ROLE_ADMIN** | Techniques / siennes | **Pas** de métier auto | Technique seulement | Technique (users, bureaux, types) |
| **ROLE_AUDITEUR** | Siennes | Lecture docs (selon service) | À clarifier (lecture agrégée) | Agrégés si déjà prévu |

**Principes :**

- Ne jamais envoyer toutes les données au template puis masquer.
- Le service retourne **uniquement** les données autorisées.
- Twig et API partagent les **mêmes** règles.
- Admin technique ≠ contenu métier confidentiel automatique.

---

## 5. Architecture proposée

```
Twig / API v1
  → Contrôleurs minces (+ CSRF Twig POST)
      → DocumentSearchService / TaskSearchService (+ Query Objects / DTO)
      → AdministrativeIndicatorService (agrégations SQL + rôle)
            ↳ réutilise DashboardScopeService (pas de doublon de scope)
      → ReportBuilder / ReportService (synthèse, aperçu, CSV, PDF)
      → NotificationService (création + lecture + tout-lire)
            → DocumentVisibilityService / RolePolicy / Voters
            → Repositories QueryBuilder (COUNT, AVG, GROUP BY, pagination)
```

**Décisions d’architecture (Commit 1) :**

1. **Un** modèle `Notification` enrichi — pas de doublon / pas de `NotificationAlerte` parallèle.
2. Réutiliser `SimplePdfExporter` ; **ne pas** `composer require` PDF sans accord Kevin.
3. Exports uniquement via routes dédiées + boutons explicites (`/rapports/export/csv`, `/rapports/export/pdf` — normalisation des paths possible au Commit 9/11).
4. Menu `/rapports` reste HTML (déjà le cas — tests à renforcer).
5. Types de notification : enum PHP string-backed aligné sur le cahier Phase 4.
6. Statuts terminaux tâches : centraliser dans `TaskStatus` (ex. `isTerminal()` / `isActiveForOverdue()`).
7. Index additifs uniquement, justifiés par les requêtes réelles.
8. Pas de Redis / RabbitMQ / WebSocket / email complexe / Messenger obligatoire.

---

## 6. Indicateurs retenus

### Documents
total visible, enregistrés, en traitement, validation bureau, validation division, décision direction, validés, clôturés, archivés, retournés, rejetés, bloqués.

### Tâches
créées, affectées, en cours, transmises, en validation, terminées, **en retard**, urgentes, non affectées.

**Définition retard :** `dateEcheance < maintenant` ET statut non terminal ET non archivée.

### Validations
en attente L1 / L2 / L3, effectuées, retours, rejets, blocages.

### Délais (AVG)
enregistrement → mise en action ; traitement ; validation bureau ; validation division ; décision direction ; global jusqu’à validation finale.

**Méthode de calcul (à documenter à l’implémentation) :**

- privilégier dates métier fiables si présentes ;
- sinon événements `HistoriqueAction` append-only (timestamps) ;
- si échantillon vide → `null` / « Non disponible » ;
- **jamais** de division par zéro.

---

## 7. Dépendances disponibles

| Composant | Disponibilité |
|---|---|
| Symfony 7.4 + Twig + Security + Workflow | Oui |
| Doctrine ORM 3.6 + Migrations | Oui |
| PHPUnit 11.5 | Oui (dev) |
| Bibliothèques PDF/CSV tierces | **Aucune** |
| Stack Docker Compose (`app`, `web`, `database`) | Opérationnelle (healthy) |

---

## 8. Risques

| Risque | Mitigation |
|---|---|
| Triple logique de visibilité | Réutiliser service + QB ; pas de 3ᵉ copie |
| Notifs manquantes Phase 3 | Enrichir producteurs (Commit 2) hors ou avec try/catch transaction |
| Perf AVG / listes | Agrégations SQL + pagination ; interdire `findAll` / filtres mémoire massifs |
| PDF insuffisant | Garder SimplePdf ; proposer lib plus tard si Kevin autorise |
| Export hors périmètre | Voters `REPORT_VIEW` / `REPORT_EXPORT` + filtres serveur |
| Injection CSV | Neutraliser préfixe `'` sur valeurs `=+-@` |
| XSS filtres | Escape Twig + validation dates serveur |
| Plages de dates excessives | Valider / plafonner côté DTO |
| IDOR notification | Conserver filtre `destinataire` + voter |
| Paramètre bureau modifié manuellement | Ignorer / refuser si hors périmètre rôle |
| Migration destructive | Dry-run + accord Kevin ; jamais rewrite migration exécutée |

---

## 9. Migrations éventuelles

Migration **additive** probable (après Commit 2, **pas** dans Commit 1) :

| Élément | Détail |
|---|---|
| Colonnes `notifications` | `lien` (nullable), `document_id` (FK nullable), `tache_id` (FK nullable) ; `type` string élargi si besoin |
| Index notifications | `(destinataire_id, lue_le)`, éventuellement `(destinataire_id, created_at)` |
| Index tâches | `(statut)`, `(echeance, statut)` pour retards |
| Index documents | `(date_reception)` ou composite `(statut_courant, date_reception)` si filtres période |

**Avant apply (obligatoire) :** générer → afficher contenu → dry-run → tables/colonnes/index/FK/DROP/NOT NULL → risques → **attendre Kevin**.

Aucune migration dans Commit 1.

---

## 10. Plan de tests (Phase 4)

| Domaine | Couverture minimale |
|---|---|
| **A. Notifications** | destinataire, isolation users, compteur, lire, tout-lire, date lecture, lien, mauvais publicId, CSRF |
| **B. Filtres documents** | référence, objet, type, statut, bureau, période, archives, combinaison, pagination, isolation agent |
| **C. Filtres tâches** | statut, priorité, bureau, exécutant, échéance, retard, combinaison, périmètre |
| **D. Indicateurs** | compteurs, rôle, admin sans métier, moyenne vide, pas de /0, archives |
| **E. Rapports** | GET `/rapports` → 200 HTML, pas d’attachment, filtres, rôle, bureau interdit, aperçu, query string |
| **F. CSV** | Content-Type, Disposition, nom, filtres, périmètre, UTF-8, injection, pas de sensible |
| **G. PDF** | protégé, `application/pdf`, attachment **seulement** route PDF, filtres, erreur propre |
| **H. Dashboards** | contenu par rôle, compteurs, notifs, secrétariat sans confidentiel, admin technique |
| **I. API** | 200/400/401/403/404, JSON uniforme, filtres, pagination, mêmes règles que Twig |
| **J. Perf** | pas de `findAll` listes métier, pas de filtre mémoire global, agrégations centralisées, pagination |

---

## 11. Plan des micro-commits (rappel obligatoire)

| # | Message |
|---|---|
| 1 | `docs: auditer les notifications et rapports de la phase 4` ← **ce lot** |
| 2 | `feat: finaliser le modèle des notifications internes` |
| 3 | `feat: ajouter la consultation et la lecture des notifications` |
| 4 | `feat: ajouter les filtres avancés des documents` |
| 5 | `feat: ajouter les filtres avancés des tâches` |
| 6 | `feat: calculer les indicateurs administratifs de SYSTRA` |
| 7 | `feat: créer la page de consultation des rapports` |
| 8 | `feat: adapter les rapports aux rôles et aux bureaux` |
| 9 | `feat: ajouter l'export CSV des rapports` |
| 10 | `feat: ajouter l'aperçu imprimable des rapports` |
| 11 | `feat: ajouter l'export PDF simple des rapports` |
| 12 | `feat: enrichir les tableaux de bord par rôle` |
| 13 | `feat: exposer les notifications et rapports dans l'API v1` |
| 14 | `perf: optimiser les recherches et indicateurs administratifs` |
| 15 | `test: valider la recette fonctionnelle de la phase 4` |
| 16 | `docs: finaliser le rapport de la phase 4` |

Un seul micro-lot à la fois. Attendre confirmation Kevin entre chaque commit.

---

## 12. Répartition agents (orchestrateur)

| Micro-lots | Agents principaux |
|---|---|
| 1 Audit | 01 + 00 |
| 2–3 Notifications | 11, 04, 08, 12, 14 |
| 4 Documents filtres | 06, 04, 12, 14 |
| 5 Tâches filtres | 07, 04, 12, 14 |
| 6 Indicateurs | 05, 09, 10, 02, 14 |
| 7–11 Rapports / exports | 12, 05, 04, 13, 14 |
| 12 Dashboards | 12, 05, 11 |
| 13 API | 13, 04, 14 |
| 14 Perf | 02, 06, 07, 14 |
| 15–16 Tests / docs / démo | 14, 15, 16, 17, 18 |

Hors périmètre Phase 4 : Phase 5, durcissement final, déploiement final, audit sécu final, Docker final, mémoire/défense.

---

## 13. Verdict

**POURSUIVRE** la Phase 4 sur `feature/phase-4-notifications-rapports`.

Socle déjà sain pour le menu Rapports (HTML sans download automatique). Priorités : modèle notifications enrichi, consultation complète, filtres avancés, indicateurs centralisés, différenciation rapports par rôle, aperçu imprimable, CSV sécurisé, PDF simple, dashboards, API, perf/index, tests et documentation.

**Prochaine étape :** attendre confirmation Kevin, puis Commit 2 — `feat: finaliser le modèle des notifications internes`.
