# PHASE 2 — Audit Documents et Tâches

**Date :** 19 juillet 2026  
**Agents :** 01 Auditeur (via 00), lecture seule  
**Mutation code :** aucune avant validation de cet audit  

---

## 1. Synthèse

Socle MVP **présent** (~55 %) : entités Document/TypeDocument/Tache, double responsabilité, historique transactionnel, workflow, visibilité Phase 1.2, GET API.

**Écarts majeurs Phase 2 :** champs manquants, handlers explicites absents, référence ≠ `DANTIC/AAAA/nnnn`, pas d’ULID, `TaskStatus::TRANSMISE` absent, types admin absents, API écriture absente, édition document absente.

---

## 2. Inventaire factuel

| Zone | Existe | Fonctionne | Incomplet |
|---|---|---|---|
| Document | Oui | Enregistrement, liste scoped, fiche | confidentialité, observation, bureauOrigine, ULID, réf. |
| TypeDocument | Oui | 3 seeds | Autre ; admin CRUD ; désactivation |
| Tache | Oui | Affectation via AssignTaskService | titre, description, bureauResponsable, createur, TRANSMISE |
| HistoriqueAction | Oui | Register + Transition | — |
| ReferenceGenerator | Oui | `DANTIC-Ymd-######` | Format Phase 2 |
| RegisterDocumentService | Oui | Transaction + histo | Pas de Handler nommé |
| AssignTaskService | Oui | Officiel/exécutant/motif | Pas CreerTache séparé |
| DocumentTransitionService | Oui | démarrer/transmettre + **validation L1–L3** | Ne pas étendre validation en P2 |
| Twig Document/Task | Oui | new, index, show, assign | edit, fiche tâche, admin types |
| API | GET seulement | Visibilité | POST/PATCH documents, POST taches, actions |
| DocumentVisibilityService | Oui | Listes/voters | — |
| findAll() listes métier | Non utilisé | searchVisible OK | History findBy large |

---

## 3. Règles dispersées / contrôleurs lourds

- Transitions + validation dans `TransitionController` / `DocumentTransitionService` (garder démarrer/transmettre ; **ne pas enrichir** valider/rejeter).
- Logique d’affectation dans service (OK) mais pas de handlers CQRS.
- Show Twig expose déjà boutons validation Phase 3 (laisser tels quels, hors périmètre P2).

---

## 4. Décisions d’implémentation (orchestrateur)

1. Migration **additive** uniquement (pas de modification des migrations exécutées).  
2. Handlers : EnregistrerDocument, ModifierDocument, CreerTache, AffecterTache, ReaffecterTache, DemarrerTraitement, TransmettreTache.  
3. Référence `DANTIC/{YEAR}/{seq}` via service + compteur.  
4. `publicId` : conserver VARCHAR(32) ; générer ULID-compatible (26 Crockford) ou garder hex — **aligner sur ULID 26** si colonne élargie ou rester 32 avec ULID tronqué/padded. Préférer élargir à 26–36 additive.  
5. Ajouter `TRANSMISE` à TaskStatus ; transmission Phase 2 → TRANSMISE (prépare P3 sans valider).  
6. Admin types : désactivation, pas de delete.  
7. Dry-run migration + validation avant apply.  
8. Aucun git add/commit/push.  
9. Phase 3 validation hiérarchique : **ne pas commencer**.

**Verdict :** POURSUIVRE Phase 2.
