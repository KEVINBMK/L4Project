# PHASE 2 — Rapport final — Gestion des documents et des tâches

**Date :** 19 juillet 2026  
**Statut :** RÉUSSI  
**Périmètre :** documents, types, tâches, affectation, début de traitement, transmission — **sans** validation hiérarchique complète (Phase 3).

---

## 1. État initial

Audit documenté dans `docs/implementation/PHASE_2_AUDIT_DOCUMENTS_TACHES.md`.

Socle ~55 % : entités Document/Tache, `RegisterDocumentService`, `AssignTaskService`, `DocumentTransitionService`, visibilité Phase 1.2, GET API.

Écarts comblés : handlers nommés, référence `DANTIC/{YEAR}/{NNNN}`, champs manquants, `TRANSMISE`, admin types, API écriture, édition Twig, fiche tâche, tests Phase 2.

---

## 2. Agents utilisés

| Agent | Rôle |
|---|---|
| 00 Orchestrateur technique | Pilotage |
| 01 Auditeur dépôt | Audit initial |
| 02 Architecte Symfony | Handlers, services, migrations |
| 04 Expert sécurité | Voters DOCUMENT_* / TACHE_* |
| 05 Expert organisation | Types documents admin |
| 06 Expert documents | Enregistrement, référence, métadonnées |
| 07 Expert tâches | Création, affectation, démarrage, transmission |
| 08 Expert workflow | Transitions centralisées (sans validation L1–L3) |
| 10 Expert traçabilité | Historique transactionnel |
| 12 Expert interface Twig | Pages documents / tâches |
| 13 Expert API v1 | POST/PATCH + actions |
| 14 Expert tests qualité | PHPUnit + lints |
| 15 Réviseur code | Contrôles findAll / contrôleurs |
| 16 Agent intégration | Migration dry-run + apply |
| 17 Expert documentation | Ce rapport |

---

## 3. Modèle document

Champs : `publicId` (ULID), `reference` unique, objet (`designation`), type, provenance, destination, dates réception/création/MAJ, `bureauOrigine`, `bureauCourant`, créateur, `niveauConfidentialite`, statut, `observation`.

Référence via `ReferenceGenerator` + table `document_reference_counters` (verrou `FOR UPDATE`) → format `DANTIC/2026/0001`.

Contenu binaire non requis (pas de GED).

---

## 4. Modèle tâche

Liée 1–1 au document. Champs : titre, description, priorité (BASSE/NORMALE/HAUTE/URGENTE), échéance, bureau responsable, responsable officiel, exécutant réel, créateur, statut, dates début/transmission.

Statuts Phase 2 : `CREEE`, `AFFECTEE`, `EN_COURS`, `TRANSMISE`.

---

## 5. Règles métier

- Secrétariat : enregistrement (`DOCUMENT_CREATE`).
- Hiérarchie : création / affectation / réaffectation dans le périmètre.
- Chef de bureau : agents de **son** bureau uniquement.
- Écart officiel/exécutant : motif neutre (délégation, absence, appui, urgence, remplacement).
- Démarrage / transmission : exécutant désigné (ou directrice) ; jamais `setStatut` dans un contrôleur.
- Transmission depuis `EN_COURS` uniquement → prépare Phase 3 sans valider.
- Admin technique : pas d’accès métier automatique.

---

## 6. Cas d’utilisation (handlers)

| Handler | Rôle |
|---|---|
| `EnregistrerDocumentHandler` | Enregistrement + histo |
| `ModifierDocumentHandler` | Métadonnées + histo |
| `CreerTacheHandler` | Création `CREEE` |
| `AffecterTacheHandler` | Affectation (+ mise en action si `ENREGISTRE`) |
| `ReaffecterTacheHandler` | Alias réaffectation (trace conservée) |
| `DemarrerTraitementHandler` | → `EN_COURS` + exécutant réel |
| `TransmettreTacheHandler` | → `TRANSMISE` / document `TRANSMIS` |

Flux : autorisation → validation → transition centralisée → transaction → historique → commit.

---

## 7. Migrations

| Version | Contenu | Risques |
|---|---|---|
| `Version20260719150000` | Compteur références ; colonnes docs/tâches/types ; type `AUTRE_ADMINISTRATIF` ; élargit `public_id` à 36 | **Aucun DROP dans `up()`** ; additive ; backfill titres/bureaux |

Procédure : affichage → dry-run (28 SQL, OK) → apply OK.  
Current : `Version20260719150000`. Pas de `schema:update --force`.

---

## 8. Pages Twig

| Route | Page |
|---|---|
| `GET /documents` | Liste scoped |
| `GET/POST /documents/nouveau` | Enregistrement |
| `GET /documents/{publicId}` | Fiche |
| `GET/POST /documents/{publicId}/modifier` | Édition secrétariat |
| `GET /taches` | Liste |
| `GET /taches/{publicId}` | Fiche + Commencer / Transmettre |
| `GET/POST /taches/affecter/{documentPublicId}` | Affectation |
| `POST .../commencer` / `.../transmettre` | Actions CSRF |
| `/administration/types-documents` | Types (désactivation, pas de delete) |

---

## 9. Endpoints API v1

| Méthode | Endpoint |
|---|---|
| GET/POST | `/api/v1/documents` |
| GET/PATCH | `/api/v1/documents/{publicId}` |
| GET | `/api/v1/documents/{publicId}/historique` |
| GET/POST | `/api/v1/taches` |
| GET | `/api/v1/taches/{publicId}` |
| POST | `/api/v1/taches/{publicId}/affecter` |
| POST | `/api/v1/taches/{publicId}/commencer` |
| POST | `/api/v1/taches/{publicId}/transmettre` |

DTO entrée/sortie, validation, erreurs JSON uniformes, pas de password, pas d’entité Doctrine exposée, ULID, même visibilité que Twig.

---

## 10. Sécurité

Permissions Voters : `DOCUMENT_CREATE`, `DOCUMENT_VIEW`, `DOCUMENT_EDIT`, `DOCUMENT_ASSIGN`, `TACHE_CREATE`, `TACHE_VIEW`, `TACHE_START`, `TACHE_TRANSMIT`, `TACHE_REASSIGN`.

Backend = vraie protection (403). Boutons conditionnés en Twig.

---

## 11. Tests — résultats exacts

```
docker compose exec -T app php bin/console lint:container          → OK
docker compose exec -T app php bin/console lint:twig templates       → OK (38 fichiers)
docker compose exec -T app php bin/console doctrine:mapping:info     → OK (10 entités)
docker compose exec -T app php bin/console doctrine:migrations:status → Current Version20260719150000
docker compose exec -T -e RUN_DB_TESTS=1 app php bin/phpunit
  → OK (53 tests, 150 assertions)
```

Couverture Phase 2 : enregistrement secrétariat, refus agent, référence unique format, historique, admin sans métier, affectation chef, hors bureau, API 201/401/403.

---

## 12. Données de démonstration

Commande idempotente (sans purge) :

```bash
docker compose exec -T app php bin/console app:fixtures:phase2-documents-taches
```

| Référence | Scénario |
|---|---|
| `DANTIC/2026/9001` | Document non affecté (puis affecté si test chef) |
| `DANTIC/2026/9002` | Bureau Réseaux (agent Applications non autorisé) |
| `DANTIC/2026/9003` | Tâche `EN_COURS` (officiel ≠ exécutant, motif Appui) |
| `DANTIC/2026/9004` | Tâche `TRANSMISE` |
| `DANTIC/2026/9005` | Tâche `AFFECTEE` |

Comptes : `secretaire@systra.local` / `agent@systra.local` / `chef.bureau@systra.local` → `Systra123!` ; `admin@systra.local` → `Admin123!`.

---

## 13. Limites

- Filtres liste documents : q / statut / bureau (pas encore tous les filtres avancés priorité/période côté UI).
- Permissions en table SQL partiellement historiques (`TASK_ASSIGN` vs `TACHE_*` voters).
- Boutons validation Phase 3 encore visibles sur fiche document (déjà présents) — **non enrichis**.
- Pas de notifications asynchrones / files de messages.

---

## 14. Réservé à la Phase 3

Validation chef de bureau / division / directrice ; rejet / retour correction complets ; blocage métier complet ; clôture / archivage définitifs ; rapports avancés.

---

## 15. Captures recommandées

1. Formulaire enregistrement secrétariat + référence `DANTIC/…`  
2. Liste documents agent vs chef vs secrétariat  
3. Affectation avec motif d’écart  
4. Fiche tâche Commencer / Transmettre  
5. Admin types — désactivation  
6. Réponse API JSON POST document (201)

---

## 16. Git

Aucun `git add`, `git commit`, `git push`, merge, rebase, PR ni modification de `user.name` / `user.email` n’a été exécuté. Modifications locales uniquement.
