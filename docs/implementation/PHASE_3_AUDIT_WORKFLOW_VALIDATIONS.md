# PHASE 3 — Audit Workflow & Validations hiérarchiques

**Date :** 19 juillet 2026  
**Dépôt :** KEVINBMK/L4Project  
**Branche :** `feature/phase-3-workflow-validations`  
**Base :** Phase 2 validée (commit `0f9b926`)  
**Agents :** 00 Orchestrateur, 01 Auditeur, 02 Architecte, 04 Sécurité, 08 Workflow, 09 Validations, 10 Traçabilité, 11 Notifications, 14 Tests, 15 Réviseur, 17 Documentation  

**Mutation code métier :** aucune dans ce commit (audit seul).

---

## 1. État initial

### 1.1 Contrôle Git

| Élément | Valeur |
|---|---|
| Branche active | `feature/phase-3-workflow-validations` |
| Remote | `origin` → `https://github.com/KEVINBMK/L4Project.git` |
| HEAD | `0f9b926` — feat: intégrer SYSTRA jusqu'à la phase 2 |
| user.name / email | KEVINBMK / bitubishakevin5@gmail.com (non modifié) |

### 1.2 Socle Phase 2 réutilisable

| Élément | Existe | État |
|---|---|---|
| Document + champs P2 | Oui | Opérationnel |
| Tache + TRANSMISE | Oui | Opérationnel |
| Handlers P2 (enregistrer, affecter, démarrer, transmettre…) | Oui | À conserver |
| `DocumentTransitionService` + Symfony Workflow | Oui | **Socle unique à étendre** |
| `TransitionController` Twig | Oui | Boutons validation présents |
| Entité `Validation` | Oui | Minimale (niveau int, décision, motif) |
| `HistoriqueAction` append-only | Oui | Transactionnel via wrapInTransaction |
| `Notification` + `NotificationService` | Oui | Basique (pas de lien dossier) |
| `DocumentVisibilityService` / Voters | Oui | VIEW/EDIT/ASSIGN ; ValidationVoter niveaux 1–3 |
| API documents/tâches P2 | Oui | **Pas** d’endpoints validation P3 |
| Page `/validations` | Oui | Liste filtrée par `niveauValidation` |
| `/archives` | Non | À créer |
| Fixtures P2 | Oui | `app:fixtures:phase2-documents-taches` |

### 1.3 Moteur unique

Un seul moteur : `state_machine.document_lifecycle` + `DocumentTransitionService`.

**Décision d’architecture (orchestrateur) :** ne pas créer un second moteur. Enrichir le workflow et envelopper les actions P3 par des handlers nommés qui appellent le service centralisé.

---

## 2. Correspondance des statuts

### 2.1 Document — actuel vs requis Phase 3

| Requis P3 | Actuel | Action |
|---|---|---|
| RECU | `RECU` (place workflow, peu utilisée) | Conserver |
| ENREGISTRE | `ENREGISTRE` | Conserver |
| MIS_EN_ACTION | `MIS_EN_ACTION` | Conserver |
| AFFECTE | `AFFECTE` | Conserver |
| EN_TRAITEMENT | `EN_TRAITEMENT` | Conserver |
| TRANSMIS | `TRANSMIS` | Conserver |
| EN_ATTENTE_VALIDATION_BUREAU | **Absent** — unique `EN_ATTENTE_VALIDATION` | **Ajouter** place + transition |
| EN_ATTENTE_VALIDATION_DIVISION | **Absent** (simulé par `niveauValidation=1`) | **Ajouter** |
| EN_ATTENTE_DECISION_DIRECTION | **Absent** (simulé par `niveauValidation=2`) | **Ajouter** |
| RETOURNE_CORRECTION | `RETOURNE_CORRECTION` | Conserver |
| REJETE | `REJETE` | Conserver |
| BLOQUE | `BLOQUE` | Conserver |
| VALIDE | `VALIDE` | Conserver |
| CLOTURE | `CLOTURE` | Conserver |
| ARCHIVE | `ARCHIVE` | Conserver |

**Stratégie de migration sûre :**  
1. Ajouter les 3 places et transitions (additif).  
2. Migrer les lignes `statut_courant = 'EN_ATTENTE_VALIDATION'` selon `niveau_validation` :  
   - 0 → `EN_ATTENTE_VALIDATION_BUREAU`  
   - 1 → `EN_ATTENTE_VALIDATION_DIVISION`  
   - ≥2 → `EN_ATTENTE_DECISION_DIRECTION`  
3. Conserver temporairement la place `EN_ATTENTE_VALIDATION` (legacy) ou la retirer seulement après backfill et absence en base.  
4. **Ne pas** renommer brutalement sans UPDATE préalable.

### 2.2 Tâche — actuel vs requis

| Requis P3 | Actuel | Action |
|---|---|---|
| CREEE / AFFECTEE / EN_COURS / TRANSMISE | Présents | OK |
| EN_VALIDATION_BUREAU | Absent (`EN_ATTENTE_VALIDATION`) | Ajouter enum |
| EN_VALIDATION_DIVISION | Absent | Ajouter |
| EN_DECISION_DIRECTION | Absent | Ajouter |
| RETOURNEE_CORRECTION / REJETEE / BLOQUEE / TERMINEE / CLOTUREE | Présents | OK |

Enums applicatifs : pas de contrainte DB ENUM MySQL stricte sur les valeurs (VARCHAR) → migration de données + code, sans ALTER type destructif.

---

## 3. Transitions actuelles vs attendues

### 3.1 Existant (`workflow.yaml`)

```
ENREGISTRE → MIS_EN_ACTION → AFFECTE → EN_TRAITEMENT → TRANSMIS
→ EN_ATTENTE_VALIDATION (demander_validation)
→ VALIDE (valider_final) | EN_ATTENTE_VALIDATION (valider_intermediaire)
→ RETOURNE_CORRECTION | REJETE | BLOQUE | CLOTURE | ARCHIVE
```

### 3.2 Lacunes Phase 3

| Transition attendue | État actuel |
|---|---|
| soumettre_validation_bureau | ≈ `demander_validation` (générique) |
| valider_bureau / retourner_bureau / rejeter_bureau | Fusionnés dans `valider` / `retourner` / `rejeter` + `niveauValidation` |
| valider_division / … | Idem |
| soumettre_direction / décision direction | `valider_final` si niveau ≥ 2 |
| debloquer | ≈ `reprendre_*` (3 variantes) — à clarifier / renommer sémantiquement |
| cloturer | Existe — **autorise aussi REJETE** (écart métier P3) |
| archiver | Existe |

### 3.3 Incohérences Document ↔ Tâche

- Validation intermédiaire : document reste `EN_ATTENTE_VALIDATION`, tâche reste `EN_ATTENTE_VALIDATION` — pas de distinction bureau/division/direction.  
- `VALIDER_INTERMEDIAIRE` ne met pas à jour le statut tâche vers un sous-état.  
- Après `TRANSMETTRE`, tâche = `TRANSMISE` ; soumission validation = autre transition (`DEMANDER_VALIDATION`) — **aligné** avec P3 (transmission ≠ soumission).

---

## 4. Entité Validation — écarts

| Champ recommandé P3 | Actuel | Écart |
|---|---|---|
| publicId ULID | Oui | OK |
| document | Oui | OK |
| tâche | Non | À ajouter (nullable) |
| niveau BUREAU/DIVISION/DIRECTION | `int` 1–3 | Mapper enum ou conserver int + documenter |
| décision VALIDEE/RETOURNEE/REJETEE/**BLOQUEE** | 3 valeurs | Ajouter `BLOQUEE` |
| validateur | Oui | OK |
| rôle utilisé | Non | À ajouter |
| bureau | Non | À ajouter |
| motif / observation | motif seul | Ajouter observation |
| statut précédent / suivant | Non | À ajouter |
| date décision | = createdAt | OK ou expliciter |

Chaque validation est déjà une **nouvelle ligne** (pas d’écrasement) — bon.

---

## 5. Sécurité — écarts

| Règle P3 | Actuel | Risque |
|---|---|---|
| Chef bureau = son bureau | `canAssign` scoped ; validation via rôle seul | **Chef bureau autre bureau peut valider** si document visible (global pour division/directrice ; chef bureau scoped VIEW mais ValidationVoter ne vérifie pas le bureau du document) |
| Admin sans validation métier | RolePolicy bloque ADMIN sur assertCanValidate | OK |
| Permissions VALIDATION_BUREAU, DOCUMENT_RETURN… | Absentes (VALIDATE_LEVEL_*) | À aligner / compléter |
| Impossible de sauter un niveau | `niveauValidation + 1` | OK en intention ; à renforcer avec places distinctes |
| Directrice seule en L3 | ROLE_DIRECTRICE | OK |

**Bug à corriger :** `ValidationVoter` / `assertCanValidate` ne croisent pas `DocumentVisibilityService.canValidate` + même bureau pour L1.

---

## 6. Contrôleurs / setStatut / boutons

| Constat | Détail |
|---|---|
| Pas de `setStatut` dans contrôleurs Twig/API | Transitions via service — **bon** |
| `setStatut` dans `DocumentTransitionService` / handlers P2 / fixtures | Acceptable si centralisé |
| Boutons validation sur `document/show.html.twig` | Présents (valider, retourner, rejeter, bloquer, clôturer, archiver) |
| Handlers P3 nommés | **Absents** — logique dans TransitionController + service |
| API validation | **Absente** |
| `/validations/bureau|division|direction` | **Absents** (une seule page) |
| `/documents/{id}/parcours` | **Absent** (historique sur fiche) |
| `/archives` | **Absent** |

---

## 7. Historique & transactions

- `DocumentTransitionService::apply` : `wrapInTransaction` → workflow + tâche + Validation + Historique + Notification + persist document.  
- Si Historique/Validation échoue → rollback — **conforme**.  
- Historique : pas de rôle/bureau/niveau dédiés — à enrichir (colonnes additives ou texte dans `action`/`observation`).  
- Listener immutabilité historique : à vérifier (présent en P1).  
- Notifications : créées **dans** la transaction ; échec notif pourrait rollback métier — P3 autorise notif après commit critique → **à ajuster** (stratégie documentée : flush critique puis notify hors contrainte stricte, ou try/catch notif).

---

## 8. Notifications — écarts

| Attendu | Actuel |
|---|---|
| Destinataire, titre, message, type, date, lu | Oui |
| Lien vers dossier | **Non** |
| Notif soumission → chef bureau | Non (seulement affectation / retour / blocage partiel) |
| Notif validation → niveau suivant | Non |
| Notif décision / clôture / archivage | Non |

---

## 9. Migrations probablement nécessaires

Migration additive prévue (ex. `Version20260719170000`) :

1. Colonnes `validations` : `tache_id`, `role_utilise`, `bureau_id`, `observation`, `statut_precedent`, `statut_suivant`, éventuellement `niveau_code`.  
2. Élargir `ValidationDecision` avec `BLOQUEE`.  
3. Backfill `documents.statut_courant` depuis `EN_ATTENTE_VALIDATION`.  
4. Optionnel : colonnes historique `role_utilise`, `niveau`, `bureau_id` ; notification `document_id` / `lien`.  
5. **Aucun DROP** dans `up()` sans validation Kevin.  

**Avant apply :** afficher fichier + dry-run + **attendre autorisation Kevin**.

---

## 10. Risques

| Risque | Mitigation |
|---|---|
| Données `EN_ATTENTE_VALIDATION` en prod démo | Backfill avant retrait de place |
| Double moteur workflow | Interdit — étendre l’existant |
| Chef bureau hors périmètre | Voter + assert bureau |
| Clôture depuis REJETE | Retirer de workflow / handler |
| Chef division sans table hiérarchie | MVP : scope DANTIC global (documenté + testé) |
| Breaking API Twig boutons | Alias transitions + handlers |
| Commit sur mauvaise branche | Contrôle Git systématique |

---

## 11. Plan d’implémentation

1. **Commit 1 (ce document)** — audit.  
2. **Commit 2** — enums + `workflow.yaml` places/transitions hiérarchiques + sync tâche + tests unitaires workflow.  
3. **Commit 3** — enrichir `Validation` + migration (attente Kevin) + handlers ValiderBureau/Division/Direction + SoumettreValidationBureau.  
4. **Commit 4** — retours / rejets / blocages / déblocages + motifs.  
5. **Commit 5** — clôture stricte + archivage + `/archives`.  
6. **Commit 6** — notifications enrichies.  
7. **Commit 7** — Twig (listes, parcours, formulaires) + API v1 + voters.  
8. **Commit 8** — tests recette + fixtures `app:fixtures:phase3-workflow-validations`.  
9. **Commit 9** — `PHASE_3_REPORT.md`.

Handlers : wrappers explicites autour du service central (pas de duplication métier).

---

## 12. Plan de tests

| Lot | Contenu |
|---|---|
| A | Soumission depuis TRANSMISE uniquement |
| B | Validation bureau + 403 hors bureau / agent / admin |
| C | Division après bureau ; pas de saut |
| D | Direction seule ; VALIDE + TERMINEE |
| E | Retour motif + conservation validations |
| F | Rejet motivé ; pas de clôture « validée » |
| G | Blocage / déblocage + statut précédent |
| H–I | Clôture / archivage |
| J | API 200/400/401/403/404/409 |
| K | Rollback si Validation/Historique échoue |

Commandes finales : lint container/twig, mapping:info, migrations:status, phpunit `RUN_DB_TESTS=1`.

---

## 13. Plan de commits Git

| # | Message |
|---|---|
| 1 | `docs: auditer le workflow et les validations de la phase 3` |
| 2 | `feat: centraliser le workflow hiérarchique de SYSTRA` |
| 3 | `feat: ajouter les validations bureau division et direction` |
| 4 | `feat: gérer les retours rejets et blocages` |
| 5 | `feat: ajouter la clôture et l'archivage logique` |
| 6 | `feat: ajouter les notifications internes du workflow` |
| 7 | `feat: exposer le workflow dans Twig et l'API v1` |
| 8 | `test: compléter la recette de la phase 3` |
| 9 | `docs: finaliser le rapport de la phase 3` |

Push uniquement : `origin/feature/phase-3-workflow-validations`.  
Interdit : main, branches Phase 2, force, merge, rebase, PR.

---

## 14. Verdict

**POURSUIVRE** la Phase 3 sur la branche actuelle.

Éléments à **réutiliser** : `DocumentTransitionService`, Workflow Symfony, Validation, Historique, Notification, TransitionController (à alléger), RolePolicy, DocumentVisibilityService, handlers P2.

Éléments à **corriger / compléter** : places hiérarchiques distinctes, handlers P3, Validation enrichie, voters bureau, API, archives, notifications ciblées, clôture sans REJETE, fixtures et tests P3.

**Prochaine étape après ce commit :** Commit 2 (workflow centralisé) — **sans** appliquer de migration tant que Kevin n’a pas validé le dry-run du Commit 3.
