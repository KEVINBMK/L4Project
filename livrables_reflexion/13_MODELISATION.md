# 13 — Modélisation MCD / MLD / UML du MVP SYSTRA

> Livrable de la phase 13 « Modélisation », produit selon la méthode de l'orchestrateur intelligent.
> Agents consultés : 00 Orchestrateur, 14 Expert modélisation UML/Merise, 04 Ingénieur logiciel, 05 Architecte système d'information, 06 Expert données et indicateurs, 19 Expert produit MVP, 12 Rapporteur universitaire exigeant.
> Sources : livrables 03, 04 (table des transitions, section 14), 07, 08, 09 (dictionnaire des données, MCD/MLD préparés), `JOURNAL_DECISIONS.md` (décisions n°1 à n°11).
> Date : 10 juillet 2026.

---

## 1. Objectif de la phase

Transformer les données minimales (livrable 09), les modules fonctionnels (livrable 08), les circuits administratifs (livrable 04) et les règles métier en **modèles formels, simples et défendables** : MCD Merise, MLD relationnel PostgreSQL et diagrammes UML (cas d'utilisation, activité, classes, séquence). Les modèles sont livrés en **texte exploitable** (Mermaid, dbdiagram.io) prêt à copier dans les outils — aucune image, aucun code applicatif, aucune migration dans cette phase.

## 2. Rappel du périmètre modélisé

Le modèle couvre **uniquement le MVP** (Décisions n°9 et n°10) :

- le **circuit de référence** note administrative / dossier à valider, complet (9 événements canoniques, 3 niveaux de validation) ;
- les **variantes par type de document** : accusé de réception (circuit court) et demande de stage (circuit complet), sans entité ni code supplémentaires ;
- les objets : documents, tâches, validations, statuts, transitions, historique, rôles et permissions, bureaux, motifs, cache des jours fériés (API Nager.Date) ;
- les entités secondaires sacrifiables : notifications/alertes et rapports (priorité B, Décision n°11).

Hors modèle : GED, contenus numérisés, signature électronique, divisions comme entité distincte, workflow inter-institutions (exclusions des livrables 07-08).

## 3. Règles de gestion principales

| # | Règle de gestion | Source |
|---|---|---|
| RG1 | Tout document possède une référence unique générée par le système, jamais saisie | RM1, CM1 |
| RG2 | Tout changement de statut crée une entrée d'historique dans la même transaction ; l'historique est en ajout seul | RM2, CM5, CM10 |
| RG3 | Une validation est rendue par un utilisateur dont le rôle porte le niveau requis ; aucun niveau n'est sauté (1 bureau → 2 division → 3 direction) | RM3, CM6 |
| RG4 | Un rejet, un retour pour correction ou un blocage exige un motif | RM4, CM7-CM8 |
| RG5 | Une tâche a toujours un responsable officiel et peut avoir un exécutant réel différent, avec motif d'écart facultatif | RM5, CM4, Décision n°4 |
| RG6 | Toute transition de statut doit exister dans le référentiel des transitions ; sinon elle est refusée | RM6, CM12 |
| RG7 | La clôture n'est possible qu'après décision finale (approbation ou rejet définitif) | RM7, CM9 |
| RG8 | Aucune suppression physique des objets sensibles ; désactivation ou statut uniquement | RM8, CM11 |
| RG9 | Un document sans mouvement depuis N jours ouvrés (calcul via jours fériés en cache) passe à BLOQUE automatiquement | RM9 |
| RG10 | Les restitutions d'indicateurs sont agrégées par bureau ou processus, jamais nominatives | RM10, CM14 |

## 4. MCD Merise — Entités

| Entité | Identifiant | Attributs principaux (hors identifiant) | Statut MVP |
|---|---|---|---|
| UTILISATEUR | id_utilisateur | nom, prénom, email (unique), mot_de_passe, fonction_officielle, actif | Obligatoire |
| ROLE | id_role | code (unique), libellé, niveau_validation | Obligatoire |
| PERMISSION | id_permission | code (unique), libellé | Obligatoire (≈ 20 codes max) |
| BUREAU | id_bureau | code (unique), libellé, actif | Obligatoire |
| TYPE_DOCUMENT | id_type | code (unique), libellé, circuit_complet, préfixe_référence | Obligatoire |
| DOCUMENT_ADMINISTRATIF | id_document | référence (unique, générée), désignation, provenance, destination, date_réception, statut_courant, observations | Obligatoire |
| TACHE_ADMINISTRATIVE | id_tache | intitulé, statut_courant, échéance | Obligatoire |
| VALIDATION | id_validation | niveau, décision (VALIDE/REJETE/RETOURNE), commentaire, décidé_le | Obligatoire |
| HISTORIQUE_ACTION | id_historique | événement (9 canoniques), statut_avant, statut_après, détails, survenu_le | Obligatoire — ajout seul |
| STATUT | id_statut | code, libellé, objet (DOCUMENT/TACHE), ordre_affichage | Obligatoire (référentiel) |
| TRANSITION_STATUT | id_transition | action, objet, permission_requise | Obligatoire (référentiel) |
| MOTIF | id_motif | code (unique), libellé, catégorie (RETOUR/REJET/BLOCAGE/ECART_EXECUTION), actif | Obligatoire (référentiel) |
| NOTIFICATION_ALERTE | id_notification | type_alerte, message, lue, créée_le | **Secondaire — sacrifiable** |
| RAPPORT | id_rapport | période_début, période_fin, statut_filtre, généré_le | **Secondaire — sacrifiable** |
| JOUR_FERIE_CACHE | id_jour_ferie | date_férié (unique), libellé, année, source | Obligatoire (repli hors ligne D-E) |

## 5. MCD Merise — Associations et cardinalités

| Association | Entités reliées | Cardinalités | Signification |
|---|---|---|---|
| APPARTIENT_A | UTILISATEUR — BUREAU | Utilisateur (0,1) — Bureau (0,N) | Rattachement ; facultatif pour directrice/administrateur |
| POSSEDE | UTILISATEUR — ROLE | Utilisateur (1,1) — Rôle (0,N) | Un seul rôle par utilisateur au MVP |
| DISPOSE_DE | ROLE — PERMISSION | Rôle (0,N) — Permission (0,N) | **Plusieurs-à-plusieurs** → table de liaison au MLD |
| EST_DE_TYPE | DOCUMENT — TYPE_DOCUMENT | Document (1,1) — Type (0,N) | Le type détermine la variante de circuit |
| SE_TROUVE_DANS | DOCUMENT — BUREAU | Document (0,1) — Bureau (0,N) | Bureau courant, mis à jour à chaque transmission |
| EST_CREE_PAR | DOCUMENT — UTILISATEUR | Document (1,1) — Utilisateur (0,N) | Créateur du document |
| PORTE_SUR | TACHE — DOCUMENT | Tâche (1,1) — Document (0,N) | Toute tâche est liée à un document (RG5) |
| EST_CONFIEE_A | TACHE — UTILISATEUR | Tâche (1,1) — Utilisateur (0,N) | Responsable officiel (obligatoire) |
| EST_EXECUTEE_PAR | TACHE — UTILISATEUR | Tâche (0,1) — Utilisateur (0,N) | Exécutant réel (facultatif) — **double lien vers Utilisateur, traduction directe du sujet** |
| EST_AFFECTEE_PAR | TACHE — UTILISATEUR | Tâche (1,1) — Utilisateur (0,N) | Auteur de l'affectation |
| S_EXPLIQUE_PAR | TACHE — MOTIF | Tâche (0,1) — Motif (0,N) | Motif d'écart d'exécution (facultatif, liste neutre) |
| CONCERNE_V | VALIDATION — DOCUMENT | Validation (1,1) — Document (0,N) | Chaîne de validation du dossier |
| CONCERNE_VT | VALIDATION — TACHE | Validation (0,1) — Tâche (0,N) | Validation d'une tâche précise (optionnel) |
| DECIDE | VALIDATION — UTILISATEUR | Validation (1,1) — Utilisateur (0,N) | Validateur autorisé (RG3) |
| MOTIVE_V | VALIDATION — MOTIF | Validation (0,1) — Motif (0,N) | Obligatoire si décision négative (RG4) |
| TRACE | HISTORIQUE — DOCUMENT | Historique (1,1) — Document (1,N) | Tout document a au moins une entrée dès la création |
| TRACE_T | HISTORIQUE — TACHE | Historique (0,1) — Tâche (0,N) | Entrée liée à une tâche si applicable |
| EST_AUTEUR_DE | HISTORIQUE — UTILISATEUR | Historique (1,1) — Utilisateur (0,N) | Auteur = exécutant réel connecté, jamais nul |
| MOTIVE_H | HISTORIQUE — MOTIF | Historique (0,1) — Motif (0,N) | Obligatoire pour REJET et BLOCAGE |
| PART_DE / ARRIVE_A | TRANSITION — STATUT | Transition (1,1) x2 — Statut (0,N) | Référentiel unique des transitions (RG6) |
| ALERTE | NOTIFICATION — DOCUMENT, UTILISATEUR | Notification (1,1) — Document (0,N) ; (1,1) — Utilisateur (0,N) | Alerte par dossier, destinataire responsable |
| GENERE | RAPPORT — UTILISATEUR, BUREAU | Rapport (1,1) — Utilisateur (0,N) ; (0,1) — Bureau (0,N) | Paramètres seuls, contenu recalculé |

**Associations plusieurs-à-plusieurs** : une seule, DISPOSE_DE (Rôle—Permission), résolue en table de liaison `role_permission` au MLD. Toutes les autres sont des 1,N — le modèle reste volontairement simple.

**Entités secondaires sacrifiables** : NOTIFICATION_ALERTE et RAPPORT (priorité B) — leur retrait ne casse aucune association obligatoire.

## 6. MCD Merise — Règles de gestion

Les règles RG1 à RG10 (section 3) sont portées sur le MCD. Trois règles structurelles méritent d'être annotées sur le schéma :

1. **RG2 sur HISTORIQUE_ACTION** : entité en ajout seul — aucune opération de mise à jour ou suppression ; la cardinalité TRACE (1,N) côté document garantit qu'aucun document n'existe sans trace.
2. **RG5 sur TACHE** : les deux associations EST_CONFIEE_A (1,1) et EST_EXECUTEE_PAR (0,1) vers UTILISATEUR matérialisent la distinction responsabilité officielle / responsabilité réelle — c'est le cœur conceptuel du sujet, à commenter dans le mémoire.
3. **RG6 sur TRANSITION_STATUT** : entité référentielle à double lien vers STATUT (départ, arrivée) — la machine à états est **une donnée**, pas du code dispersé.

## 7. MLD relationnel PostgreSQL

*Convention Laravel : tables au pluriel (snake_case), clé primaire `id`, horodatages `created_at`/`updated_at` implicites (non répétés ci-dessous).*

| Table | PK | FK | Champs principaux | Contraintes | Index utiles |
|---|---|---|---|---|---|
| `roles` | id | — | code, libelle, niveau_validation | UNIQUE(code) | — |
| `permissions` | id | — | code, libelle | UNIQUE(code) | — |
| `role_permission` | (role_id, permission_id) | → roles, → permissions | — | PK composite | — |
| `bureaux` | id | — | code, libelle, actif | UNIQUE(code) | — |
| `utilisateurs` | id | role_id → roles ; bureau_id → bureaux (NULL) | nom, prenom, email, mot_de_passe, fonction_officielle, actif | UNIQUE(email) ; pas de DELETE physique (RG8) | (bureau_id) |
| `types_document` | id | — | code, libelle, circuit_complet, prefixe_reference | UNIQUE(code), UNIQUE(prefixe_reference) | — |
| `statuts` | id | — | code, libelle, objet, ordre_affichage | UNIQUE(code, objet) | — |
| `transitions_statut` | id | statut_depart_id → statuts ; statut_arrivee_id → statuts | action, objet, permission_requise | UNIQUE(statut_depart_id, action, objet) | — |
| `motifs` | id | — | code, libelle, categorie, actif | UNIQUE(code) | (categorie) |
| `documents_administratifs` | id | type_document_id → types_document ; bureau_courant_id → bureaux (NULL) ; cree_par_id → utilisateurs | reference, designation, provenance, destination, date_reception, statut_courant, observations | UNIQUE(reference) ; CHECK statut_courant ∈ statuts document | (statut_courant), (bureau_courant_id), (date_reception) |
| `taches_administratives` | id | document_id → documents ; responsable_officiel_id → utilisateurs ; executant_reel_id → utilisateurs (NULL) ; motif_ecart_id → motifs (NULL) ; affectee_par_id → utilisateurs | intitule, statut_courant, echeance | document_id NOT NULL ; responsable NOT NULL (RG5) | (document_id), (executant_reel_id) |
| `validations` | id | document_id → documents ; tache_id → taches (NULL) ; validateur_id → utilisateurs ; motif_id → motifs (NULL) | niveau, decision, commentaire, decide_le | CHECK : motif_id NOT NULL si decision ∈ {REJETE, RETOURNE} (RG4) | (document_id, niveau) |
| `historique_actions` | id | document_id → documents ; tache_id → taches (NULL) ; auteur_id → utilisateurs ; motif_id → motifs (NULL) | evenement, statut_avant, statut_apres, details, survenu_le | **Ajout seul** (aucun UPDATE/DELETE applicatif, RG2) ; auteur NOT NULL | **(document_id, survenu_le)** — index principal de reconstitution |
| `notifications_alertes` | id | document_id → documents ; tache_id → taches (NULL) ; destinataire_id → utilisateurs | type_alerte, message, lue, creee_le | Priorité B | (destinataire_id, lue) |
| `rapports` | id | genere_par_id → utilisateurs ; bureau_id → bureaux (NULL) | periode_debut, periode_fin, statut_filtre, genere_le | Priorité B ; paramètres seuls | — |
| `jours_feries_cache` | id | — | date_ferie, libelle, annee, source, recupere_le | UNIQUE(date_ferie) | (annee) |

**Remarques de normalisation** : toutes les tables sont en 3e forme normale — pas de groupe répétitif, dépendances fonctionnelles complètes sur les clés, pas de dépendance transitive. Les seuls écarts assumés sont : (1) `statut_courant` (section 8) ; (2) `statut_avant`/`statut_apres` de l'historique en codes texte (photographie immuable de l'état au moment de l'événement — dupliquer volontairement, car le référentiel `statuts` pourrait évoluer).

## 8. Justification de la dénormalisation statut_courant

Le statut d'un document est **déductible** de sa dernière entrée d'historique (`statut_apres` de la ligne la plus récente) : stocker `statut_courant` sur `documents_administratifs` et `taches_administratives` est donc une redondance.

**Elle est retenue pour trois raisons** : (1) **performance des listes** — la liste des documents et le tableau de bord filtrent par statut à chaque affichage ; sans champ direct, chaque ligne exigerait une sous-requête sur l'historique ; (2) **simplicité du code L4** — les requêtes Eloquent restent lisibles pour un étudiant seul ; (3) **le champ n'est jamais la vérité** — la vérité reste l'historique (RG2).

**Garanties d'intégrité** : le champ n'est écrit que par le service central de transition (`TransitionService`, Décision n°10), dans la **même transaction** que l'entrée d'historique (CM5, critère C14) ; un test unitaire d'intégrité croisée vérifie que `statut_courant` = `statut_apres` de la dernière entrée. Présenté ainsi au jury, ce choix est un argument de conception, pas une faute de normalisation.

## 9. Diagramme de cas d'utilisation

**Acteurs** : Secrétaire, Agent, Chef de bureau, Chef de division, Secrétaire de la directrice, Directrice, Administrateur, Auditeur/direction (lecture seule, rôle futur — représenté pour la complétude, non implémenté comme compte distinct au MVP).

**Cas d'utilisation par acteur** (généralisation : un « Acteur métier » abstrait regroupe les cas communs) :

| Cas d'utilisation | Acteurs principaux | Include / extend |
|---|---|---|
| Se connecter | Tous | Include de tous les autres cas |
| Enregistrer un document | Secrétaire, Secrétaire de la directrice | Include « Générer référence unique » ; include « Historiser l'action » |
| Affecter une tâche | Chef de bureau, Chef de division, Directrice | Extend « Déclarer un exécutant réel différent » ; include « Historiser » |
| Traiter une tâche | Agent (Secrétaire, Chef de bureau dans leur périmètre) | Include « Historiser » |
| Transmettre un dossier | Tous les acteurs métier | Include « Confirmer la réception » ; include « Historiser » |
| Demander validation | Agent, Chef de bureau, Chef de division | Include « Historiser » |
| Valider | Chef de bureau (niv. 1), Chef de division (niv. 2), Directrice (niv. 3) | Include « Historiser » |
| Rejeter | Validateurs | Include « Saisir un motif » ; include « Historiser » |
| Retourner pour correction | Validateurs | Include « Saisir un motif » ; include « Historiser » |
| Déclarer un blocage | Tous les acteurs métier (+ Système via scheduler) | Include « Saisir un motif » ; include « Historiser » |
| Clôturer un dossier | Secrétaire, Chef de bureau, Secrétaire de la directrice, Directrice | Include « Historiser » |
| Consulter l'historique | Tous (périmètre selon rôle), Auditeur | — |
| Rechercher un document | Tous (périmètre selon rôle) | — |
| Consulter le tableau de bord | Tous (vue selon rôle) | — |
| Générer un rapport simple | Chef de bureau, Chef de division, Directrice | Extend « Exporter » |
| Gérer les utilisateurs | Administrateur | — |
| Gérer les rôles et permissions | Administrateur | — |
| Gérer les bureaux | Administrateur | — |
| Administrer les référentiels (motifs, paramètre N) | Administrateur | — |

*Point structurant : « Historiser l'action » est un include commun à tous les cas métier — traduction UML de la règle RG2, à souligner en soutenance.*

## 10. Diagramme d'activité du circuit de référence

Flux du circuit note/dossier à valider (chaque action encadrée génère une trace) :

1. **Début** — document reçu ou instruction de la hiérarchie.
2. **Enregistrer** (secrétaire) → référence générée, statut ENREGISTRE — *trace RECEPTION*.
3. **Mettre en action** (bureau destinataire) → MIS_EN_ACTION — *trace MISE_EN_ACTION*.
4. **Affecter** (chef de bureau : responsable officiel + exécutant réel éventuel) → AFFECTE — *trace AFFECTATION*.
5. **Traiter** (exécutant réel) → EN_TRAITEMENT / EN_COURS — *trace TRAITEMENT*.
6. **Transmettre** (exécutant → chef) + confirmation de réception → TRANSMIS — *trace TRANSMISSION*.
7. **Demander validation** → EN_ATTENTE_VALIDATION.
8. **Décision** (branchement du validateur au niveau courant) :
   - **Valider** → si niveau < 3 : transmission au niveau supérieur (retour à l'étape 6) ; si niveau 3 (directrice) : VALIDE — *trace VALIDATION* ;
   - **Retourner pour correction** (motif obligatoire) → RETOURNE_CORRECTION → retour à l'étape 5 — *trace REJET (retour)* ;
   - **Rejeter définitivement** (motif obligatoire) → REJETE — *trace REJET*.
9. **Blocage** (transversal) : à toute étape active, déclaration manuelle ou détection automatique (N jours ouvrés sans mouvement, jours fériés exclus) → BLOQUE — *trace BLOCAGE* ; **Reprendre** → retour au statut précédent.
10. **Clôturer** (après VALIDE ou REJETE définitif) → CLOTURE — *trace CLOTURE*.
11. **Fin** — dossier reconstituable intégralement depuis l'historique.

## 11. Diagramme de classes conceptuel

| Classe | Attributs principaux | Méthodes conceptuelles | Relations (multiplicités) | Responsabilité métier |
|---|---|---|---|---|
| **Utilisateur** | nom, prenom, email, actif | seConnecter(), peutFaire(permission) | 1 Rôle ; 0..1 Bureau | Identité et droits de l'acteur |
| **Role** | code, libelle, niveauValidation | possede(permission) | * Permissions | Niveau fonctionnel et hiérarchique |
| **Permission** | code, libelle | — | * Rôles | Action élémentaire autorisable |
| **Bureau** | code, libelle, actif | — | * Utilisateurs ; * Documents | Périmètre organisationnel |
| **TypeDocument** | code, libelle, circuitComplet, prefixe | genererReference() | * Documents | Variante de circuit par paramétrage |
| **DocumentAdministratif** | reference, designation, provenance, dateReception, statutCourant | enregistrer(), transmettre(dest), cloturer(), reconstituerParcours() | 1 TypeDocument ; 0..1 Bureau ; * Tâches ; * Validations ; 1..* Historique | Objet central tracé |
| **TacheAdministrative** | intitule, statutCourant, echeance | demarrer(), terminer() | 1 Document ; 1 Utilisateur (responsable) ; 0..1 Utilisateur (exécutant) ; 0..1 Motif (écart) | Travail et double responsabilité |
| **Validation** | niveau, decision, commentaire, decideLe | — | 1 Document ; 0..1 Tâche ; 1 Utilisateur (validateur) ; 0..1 Motif | Décision hiérarchique tracée |
| **HistoriqueAction** | evenement, statutAvant, statutApres, details, survenuLe | — (immuable) | 1 Document ; 0..1 Tâche ; 1 Utilisateur (auteur) ; 0..1 Motif | Mémoire en ajout seul |
| **Statut** | code, libelle, objet | — | * Transitions (départ/arrivée) | Référentiel d'états |
| **TransitionStatut** | action, objet, permissionRequise | estAutorisee(role) | 1 Statut départ ; 1 Statut arrivée | Machine à états comme donnée |
| **Motif** | code, libelle, categorie | — | — | Vocabulaire neutre des causes |
| **JourFerieCache** | dateFerie, libelle, annee, source | estJourOuvre(date) | — | Calcul des délais réels |
| **TransitionService** *(classe de service)* | — | changerStatut(objet, action, auteur, motif?) | Utilise TransitionStatut, écrit HistoriqueAction | **Point d'écriture unique** statut + historique en transaction (RG2, RG6) |

*La classe de service `TransitionService` est incluse au diagramme conceptuel car elle porte les deux règles centrales du système ; elle deviendra une classe POO concrète (critère C9).*

## 12. Diagramme de séquence principal

Scénario « parcours d'une note administrative » (aligné sur le plan de démonstration, livrable 07 section 17) — objets : Acteur, Interface (vue), Contrôleur, TransitionService, ServiceHistorique, Base de données, ServiceNotification (optionnel B).

1. **Secrétaire → Interface** : saisit le formulaire d'enregistrement.
2. **Interface → Contrôleur** : soumet les métadonnées.
3. **Contrôleur → TransitionService** : `changerStatut(document, ENREGISTRER, secrétaire)`.
4. **TransitionService → BD** : *début de transaction* — vérifie la transition dans `transitions_statut`, insère le document (référence générée), écrit `statut_courant`.
5. **TransitionService → ServiceHistorique → BD** : insère l'entrée RECEPTION/MISE_EN_ACTION — *commit* (échec → rollback complet, RG2).
6. **Chef de bureau → Contrôleur → TransitionService** : affectation (responsable officiel, exécutant réel, motif d'écart) → trace AFFECTATION.
7. **Agent → Contrôleur → TransitionService** : traitement (démarrer/terminer) → trace TRAITEMENT.
8. **Agent → TransitionService** : transmission → statut TRANSMIS, trace TRANSMISSION ; **Chef → TransitionService** : confirmation de réception.
9. **Chef de bureau → TransitionService** : décision — valider (→ EN_ATTENTE_VALIDATION niveau 2, trace VALIDATION) **ou** retourner avec motif (→ RETOURNE_CORRECTION, trace REJET ; retour à l'étape 7).
10. **TransitionService → ServiceNotification** *(optionnel)* : alerte au responsable concerné.
11. **Directrice → Interface** : consulte le tableau de bord — le Contrôleur agrège par requêtes (jointures documents-historique-bureaux) ; les compteurs reflètent la transaction commitée.

*Message clé du diagramme : toutes les écritures de statut passent par le même couple TransitionService + ServiceHistorique en transaction — aucun contrôleur n'écrit un statut directement.*

## 13. Table des transitions de statut

*Reprise fidèle du livrable 04 (section 14), enrichie du rôle autorisé et de l'erreur en cas de transition interdite. Cette table est chargée en base (`transitions_statut`) par seeder et constitue le référentiel unique consulté par le TransitionService (RG6).*

| Objet | Statut départ | Action | Statut arrivée | Rôle autorisé | Condition | Historique généré | Erreur si interdite |
|---|---|---|---|---|---|---|---|
| Document | — | Réceptionner | RECU | Secrétaire, Secr. directrice | Document reçu | RECEPTION | « Création réservée au secrétariat » |
| Document | RECU | Enregistrer | ENREGISTRE | Secrétaire, Secr. directrice | Métadonnées minimales saisies | RECEPTION (complément) | « Document déjà enregistré » |
| Document | ENREGISTRE | Mettre en action | MIS_EN_ACTION | Chef de bureau, Agent du bureau destinataire | Dossier pris en charge | MISE_EN_ACTION | « Le document n'est pas encore enregistré » |
| Document + Tâche | MIS_EN_ACTION | Affecter | AFFECTE / CREEE→AFFECTEE | Chef de bureau, Chef de division, Directrice | Responsable officiel désigné | AFFECTATION | « Affectation réservée à la hiérarchie » |
| Tâche | AFFECTEE | Traiter | EN_COURS | Exécutant réel ou responsable officiel | Travail démarré | TRAITEMENT | « Vous n'êtes pas l'exécutant désigné » |
| Document + Tâche | EN_TRAITEMENT / EN_COURS | Transmettre | TRANSMIS / EN_ATTENTE_VALIDATION | Acteur du périmètre | Travail jugé achevé | TRANSMISSION (envoi + confirmation) | « Transition non autorisée depuis ce statut » |
| Document + Tâche | TRANSMIS | Demander validation | EN_ATTENTE_VALIDATION | Système (à confirmation) ou transmetteur | Destinataire identifié | Entrée horodatée | — |
| Document + Tâche | EN_ATTENTE_VALIDATION | Valider | VALIDE / TERMINEE | Validateur du niveau courant (1→2→3) | Décision favorable | VALIDATION | « Niveau de validation insuffisant » |
| Document + Tâche | EN_ATTENTE_VALIDATION | Rejeter | REJETE / REJETEE | Validateur du niveau courant | **Motif obligatoire** | REJET + motif | « Motif obligatoire » / « Rôle non autorisé » |
| Document + Tâche | EN_ATTENTE_VALIDATION | Retourner pour correction | RETOURNE_CORRECTION / RETOURNEE_CORRECTION | Validateur du niveau courant | **Motif obligatoire** | REJET (retour) + motif | idem |
| Document + Tâche | RETOURNE_CORRECTION | Traiter à nouveau | EN_TRAITEMENT / EN_COURS | Exécutant réel | Corrections engagées | TRAITEMENT (lié au retour) | — |
| Document + Tâche | tout statut actif | Déclarer blocage | BLOQUE / BLOQUEE | Tout acteur métier ou Système (scheduler, N jours ouvrés) | **Motif obligatoire** (auto : « délai dépassé ») | BLOCAGE + motif | « Motif obligatoire » |
| Document + Tâche | BLOQUE / BLOQUEE | Reprendre | (statut précédent) | Acteur concerné ou hiérarchie | Motif du blocage levé | Reprise (détails) | — |
| Document | VALIDE (niveau 3) | Clôturer | CLOTURE / CLOTUREE | Secrétaire, Chef de bureau, Secr. directrice, Directrice | Décision finale rendue (RG7) | CLOTURE | « Clôture impossible : validation finale manquante » |
| Document | CLOTURE | Archiver | ARCHIVE | Clôtureur / Bureau Archives | Classement effectué | CLOTURE (complément) | *Extension hors MVP obligatoire* |

**Comportement général en cas de transition interdite** : le TransitionService refuse (aucune écriture), retourne une erreur explicite en français administratif, et rien n'est historisé (l'action n'a pas eu lieu). Cas de test dédiés n°3-4 du plan de tests (livrable 07).

## 14. Correspondance modélisation / critères L4

| Préparation | Comment la modélisation la couvre |
|---|---|
| Base de données (C1, C16) | MLD 16 tables normalisées 3FN, clés primaires/étrangères, contraintes UNIQUE et CHECK — prêt pour les migrations PostgreSQL |
| Relations | 1,1 / 1,N partout + 1 N,N (role_permission) — exactement les types exigés par les critères |
| CRUD | Entités Document, Tâche, Utilisateur, Bureau = 4 CRUD complets identifiés dans le diagramme de cas d'utilisation |
| Transactions (C14) | Diagramme de séquence : TransitionService = transaction statut + historique avec rollback |
| Jointures (C14) | Reconstitution de parcours (documents × historique × utilisateurs) ; tableau de bord (agrégations par bureau) |
| Rôles et permissions (C7) | MCD Rôle-Permission N,N + niveau_validation ; cas d'utilisation par acteur |
| API (C8) | JourFerieCache modélise la consommation Nager.Date ; les classes Document/Historique définissent les ressources de l'API REST exposée |
| Backoffice (C15) | Cas d'utilisation « Gérer utilisateurs / rôles / bureaux / référentiels » isolés sur l'acteur Administrateur |
| Tests (C11) | La table des transitions (section 13) est le plan de tests : chaque ligne = 1 cas nominal + 1 cas d'interdiction |
| Démonstration | Le diagramme de séquence (section 12) est le scénario de démonstration de 7 minutes formalisé |

## 15. Code Mermaid — Cas d'utilisation

*Mermaid n'a pas de type natif « use case » : représentation en graphe, lisible et acceptée académiquement en complément du schéma redessiné. Version simplifiée centrée sur les cas majeurs.*

```text
flowchart LR
  subgraph Acteurs
    SEC[Secrétaire]
    AGT[Agent]
    CB[Chef de bureau]
    CD[Chef de division]
    SD[Secrétaire de la directrice]
    DIR[Directrice]
    ADM[Administrateur]
    AUD[Auditeur / direction]
  end

  subgraph SYSTRA
    UC1((Se connecter))
    UC2((Enregistrer un document))
    UC3((Affecter une tâche))
    UC4((Traiter une tâche))
    UC5((Transmettre un dossier))
    UC6((Valider / rejeter / retourner))
    UC7((Déclarer un blocage))
    UC8((Clôturer un dossier))
    UC9((Consulter l'historique))
    UC10((Rechercher un document))
    UC11((Consulter le tableau de bord))
    UC12((Générer un rapport simple))
    UC13((Gérer utilisateurs, rôles, bureaux))
    UCH((Historiser l'action))
  end

  SEC --> UC1 & UC2 & UC5 & UC7 & UC8 & UC9 & UC10 & UC11
  SD --> UC2 & UC5 & UC7 & UC8 & UC9 & UC11
  AGT --> UC1 & UC4 & UC5 & UC7 & UC9 & UC10 & UC11
  CB --> UC1 & UC3 & UC5 & UC6 & UC7 & UC8 & UC9 & UC11 & UC12
  CD --> UC1 & UC3 & UC5 & UC6 & UC7 & UC9 & UC11 & UC12
  DIR --> UC1 & UC3 & UC6 & UC8 & UC9 & UC10 & UC11 & UC12
  ADM --> UC1 & UC13
  AUD -.lecture seule.-> UC9 & UC11

  UC2 -. include .-> UCH
  UC3 -. include .-> UCH
  UC4 -. include .-> UCH
  UC5 -. include .-> UCH
  UC6 -. include .-> UCH
  UC7 -. include .-> UCH
  UC8 -. include .-> UCH
```

## 16. Code Mermaid — Activité

```text
flowchart TD
  START([Début : document reçu ou instruction]) --> ENR[Enregistrer le document<br/>référence générée]
  ENR -->|trace RECEPTION| MEA[Mettre en action]
  MEA -->|trace MISE_EN_ACTION| AFF[Affecter la tâche<br/>responsable officiel + exécutant réel]
  AFF -->|trace AFFECTATION| TRT[Traiter la tâche]
  TRT -->|trace TRAITEMENT| TRS[Transmettre + confirmation de réception]
  TRS -->|trace TRANSMISSION| ATT[En attente de validation<br/>niveau courant]
  ATT --> DEC{Décision du validateur}
  DEC -->|Valider| NIV{Niveau < 3 ?}
  NIV -->|Oui : passer au niveau supérieur| TRS
  NIV -->|"Non : approbation directrice<br/>trace VALIDATION"| VAL[VALIDE]
  DEC -->|"Retourner pour correction<br/>motif obligatoire — trace REJET"| RET[RETOURNE_CORRECTION]
  RET --> TRT
  DEC -->|"Rejeter définitivement<br/>motif obligatoire — trace REJET"| REJ[REJETE]
  VAL --> CLO[Clôturer le dossier]
  REJ --> CLO
  CLO -->|trace CLOTURE| FIN([Fin : parcours reconstituable])

  BLQ[BLOQUE<br/>motif obligatoire — trace BLOCAGE]
  MEA -. blocage manuel ou auto N jours ouvrés .-> BLQ
  TRT -. blocage .-> BLQ
  ATT -. blocage .-> BLQ
  BLQ -. reprise : retour au statut précédent .-> TRT
```

## 17. Code Mermaid — Classes

```text
classDiagram
  class Utilisateur {
    +nom
    +prenom
    +email
    +actif
    +seConnecter()
    +peutFaire(permission)
  }
  class Role {
    +code
    +libelle
    +niveauValidation
  }
  class Permission {
    +code
    +libelle
  }
  class Bureau {
    +code
    +libelle
    +actif
  }
  class TypeDocument {
    +code
    +libelle
    +circuitComplet
    +prefixeReference
    +genererReference()
  }
  class DocumentAdministratif {
    +reference
    +designation
    +provenance
    +dateReception
    +statutCourant
    +reconstituerParcours()
  }
  class TacheAdministrative {
    +intitule
    +statutCourant
    +echeance
    +demarrer()
    +terminer()
  }
  class Validation {
    +niveau
    +decision
    +commentaire
    +decideLe
  }
  class HistoriqueAction {
    +evenement
    +statutAvant
    +statutApres
    +details
    +survenuLe
  }
  class Statut {
    +code
    +libelle
    +objet
  }
  class TransitionStatut {
    +action
    +objet
    +permissionRequise
    +estAutorisee(role)
  }
  class Motif {
    +code
    +libelle
    +categorie
  }
  class JourFerieCache {
    +dateFerie
    +libelle
    +annee
    +estJourOuvre(date)
  }
  class TransitionService {
    +changerStatut(objet, action, auteur, motif)
  }

  Utilisateur "0..*" --> "1" Role : possède
  Role "0..*" --> "0..*" Permission : dispose de
  Utilisateur "0..*" --> "0..1" Bureau : appartient à
  DocumentAdministratif "0..*" --> "1" TypeDocument : est de type
  DocumentAdministratif "0..*" --> "0..1" Bureau : se trouve dans
  TacheAdministrative "0..*" --> "1" DocumentAdministratif : porte sur
  TacheAdministrative "0..*" --> "1" Utilisateur : responsable officiel
  TacheAdministrative "0..*" --> "0..1" Utilisateur : exécutant réel
  TacheAdministrative "0..*" --> "0..1" Motif : motif d'écart
  Validation "0..*" --> "1" DocumentAdministratif : concerne
  Validation "0..*" --> "0..1" TacheAdministrative : concerne
  Validation "0..*" --> "1" Utilisateur : décidée par
  Validation "0..*" --> "0..1" Motif : motivée par
  HistoriqueAction "1..*" --> "1" DocumentAdministratif : trace
  HistoriqueAction "0..*" --> "0..1" TacheAdministrative : trace
  HistoriqueAction "0..*" --> "1" Utilisateur : auteur
  HistoriqueAction "0..*" --> "0..1" Motif : motivée par
  TransitionStatut "0..*" --> "1" Statut : départ
  TransitionStatut "0..*" --> "1" Statut : arrivée
  TransitionService ..> TransitionStatut : consulte
  TransitionService ..> HistoriqueAction : écrit en transaction
  TransitionService ..> JourFerieCache : calcule jours ouvrés
```

## 18. Code Mermaid — Séquence

```text
sequenceDiagram
  actor SEC as Secrétaire
  actor CB as Chef de bureau
  actor AGT as Agent
  actor DIR as Directrice
  participant UI as Interface (Blade)
  participant CTRL as Contrôleur
  participant TS as TransitionService
  participant HIST as ServiceHistorique
  participant BD as Base de données

  SEC->>UI: Saisir le formulaire d'enregistrement
  UI->>CTRL: Soumettre les métadonnées
  CTRL->>TS: changerStatut(document, ENREGISTRER, secrétaire)
  activate TS
  TS->>BD: BEGIN TRANSACTION
  TS->>BD: Vérifier transition autorisée (transitions_statut)
  TS->>BD: Insérer document (référence générée) + statut_courant
  TS->>HIST: enregistrerEvenement(RECEPTION, auteur, horodatage)
  HIST->>BD: INSERT historique_actions (ajout seul)
  TS->>BD: COMMIT (rollback complet si échec)
  deactivate TS
  CTRL-->>UI: Document NA-2026-0045 enregistré

  CB->>CTRL: Affecter la tâche (responsable + exécutant réel, motif écart)
  CTRL->>TS: changerStatut(tâche, AFFECTER, chef)
  TS->>HIST: enregistrerEvenement(AFFECTATION)
  HIST->>BD: INSERT historique

  AGT->>CTRL: Traiter puis transmettre
  CTRL->>TS: changerStatut(TRAITER) puis changerStatut(TRANSMETTRE)
  TS->>HIST: TRAITEMENT puis TRANSMISSION
  CB->>CTRL: Confirmer la réception

  CB->>CTRL: Décision (valider / retourner avec motif)
  CTRL->>TS: changerStatut(VALIDER ou RETOURNER, motif)
  TS->>BD: Vérifier niveau de validation (RG3) + motif (RG4)
  TS->>HIST: VALIDATION ou REJET (retour)

  DIR->>UI: Consulter le tableau de bord
  UI->>CTRL: Demander les agrégats
  CTRL->>BD: Jointures documents × historique × bureaux
  BD-->>UI: Compteurs (en cours, en attente, bloqués) + indicateurs
```

## 19. Code dbdiagram.io — MLD

```text
Table roles {
  id int [pk, increment]
  code varchar [unique, not null]
  libelle varchar [not null]
  niveau_validation int
}

Table permissions {
  id int [pk, increment]
  code varchar [unique, not null]
  libelle varchar [not null]
}

Table role_permission {
  role_id int [ref: > roles.id]
  permission_id int [ref: > permissions.id]
  indexes {
    (role_id, permission_id) [pk]
  }
}

Table bureaux {
  id int [pk, increment]
  code varchar [unique, not null]
  libelle varchar [not null]
  actif boolean [default: true]
}

Table utilisateurs {
  id int [pk, increment]
  nom varchar [not null]
  prenom varchar [not null]
  email varchar [unique, not null]
  mot_de_passe varchar [not null, note: 'haché bcrypt']
  fonction_officielle varchar
  actif boolean [default: true]
  role_id int [ref: > roles.id, not null]
  bureau_id int [ref: > bureaux.id, note: 'nullable pour directrice/admin']
}

Table types_document {
  id int [pk, increment]
  code varchar [unique, not null]
  libelle varchar [not null]
  circuit_complet boolean [default: true]
  prefixe_reference varchar [unique, not null]
}

Table statuts {
  id int [pk, increment]
  code varchar [not null]
  libelle varchar [not null]
  objet varchar [not null, note: 'DOCUMENT ou TACHE']
  ordre_affichage int
  indexes {
    (code, objet) [unique]
  }
}

Table transitions_statut {
  id int [pk, increment]
  statut_depart_id int [ref: > statuts.id]
  statut_arrivee_id int [ref: > statuts.id, not null]
  action varchar [not null]
  objet varchar [not null]
  permission_requise varchar
  indexes {
    (statut_depart_id, action, objet) [unique]
  }
}

Table motifs {
  id int [pk, increment]
  code varchar [unique, not null]
  libelle varchar [not null]
  categorie varchar [not null, note: 'RETOUR / REJET / BLOCAGE / ECART_EXECUTION']
  actif boolean [default: true]
}

Table documents_administratifs {
  id int [pk, increment]
  reference varchar [unique, not null, note: 'générée, jamais saisie (RG1)']
  type_document_id int [ref: > types_document.id, not null]
  designation varchar [not null]
  provenance varchar [not null]
  destination varchar
  date_reception date [not null]
  statut_courant varchar [not null, note: 'dénormalisation documentée, vérité = historique']
  bureau_courant_id int [ref: > bureaux.id]
  cree_par_id int [ref: > utilisateurs.id, not null]
  observations text
  indexes {
    statut_courant
    bureau_courant_id
    date_reception
  }
}

Table taches_administratives {
  id int [pk, increment]
  document_id int [ref: > documents_administratifs.id, not null]
  intitule varchar [not null]
  responsable_officiel_id int [ref: > utilisateurs.id, not null]
  executant_reel_id int [ref: > utilisateurs.id, note: 'nullable, défaut = responsable']
  motif_ecart_id int [ref: > motifs.id, note: 'nullable, liste neutre']
  statut_courant varchar [not null]
  echeance date
  affectee_par_id int [ref: > utilisateurs.id, not null]
  indexes {
    document_id
    executant_reel_id
  }
}

Table validations {
  id int [pk, increment]
  document_id int [ref: > documents_administratifs.id, not null]
  tache_id int [ref: > taches_administratives.id]
  validateur_id int [ref: > utilisateurs.id, not null]
  niveau int [not null, note: '1 bureau, 2 division, 3 direction']
  decision varchar [not null, note: 'VALIDE / REJETE / RETOURNE']
  motif_id int [ref: > motifs.id, note: 'NOT NULL si decision négative (CHECK)']
  commentaire text
  decide_le timestamp [not null]
  indexes {
    (document_id, niveau)
  }
}

Table historique_actions {
  id int [pk, increment]
  document_id int [ref: > documents_administratifs.id, not null]
  tache_id int [ref: > taches_administratives.id]
  evenement varchar [not null, note: '9 événements canoniques']
  statut_avant varchar
  statut_apres varchar
  auteur_id int [ref: > utilisateurs.id, not null]
  motif_id int [ref: > motifs.id]
  details text
  survenu_le timestamp [not null]
  Note: 'AJOUT SEUL : aucun UPDATE/DELETE applicatif (RG2)'
  indexes {
    (document_id, survenu_le)
  }
}

Table notifications_alertes {
  id int [pk, increment]
  document_id int [ref: > documents_administratifs.id, not null]
  tache_id int [ref: > taches_administratives.id]
  type_alerte varchar [not null]
  destinataire_id int [ref: > utilisateurs.id, not null]
  message varchar [not null]
  lue boolean [default: false]
  creee_le timestamp [not null]
  Note: 'Priorité B — sacrifiable'
  indexes {
    (destinataire_id, lue)
  }
}

Table rapports {
  id int [pk, increment]
  genere_par_id int [ref: > utilisateurs.id, not null]
  periode_debut date [not null]
  periode_fin date [not null]
  bureau_id int [ref: > bureaux.id]
  statut_filtre varchar
  genere_le timestamp [not null]
  Note: 'Priorité B — paramètres seuls, contenu recalculé'
}

Table jours_feries_cache {
  id int [pk, increment]
  date_ferie date [unique, not null]
  libelle varchar [not null]
  annee int [not null]
  source varchar [not null, note: 'API ou MANUEL']
  recupere_le timestamp [not null]
  indexes {
    annee
  }
}
```

## 20. Diagrammes à mettre dans le mémoire

*Recommandation des agents 14 et 12 : le corps du mémoire montre les modèles qui racontent le sujet ; le reste va en annexe.*

1. **Diagramme de cas d'utilisation** (section 15) — présente les acteurs et le périmètre fonctionnel ; version simplifiée redessinée proprement.
2. **Diagramme d'activité du circuit de référence** (section 16) — c'est la traduction visuelle du TO-BE de la phase 4 ; pièce centrale du chapitre de conception.
3. **MCD simplifié** — les 8 entités cœur (Utilisateur, Rôle, Bureau, TypeDocument, Document, Tâche, Validation, HistoriqueAction) avec cardinalités ; les référentiels (Statut, Transition, Motif) mentionnés dans le texte.
4. **Diagramme de séquence principal** (section 18) — démontre la transaction statut + historique, argument technique clé (C14).
5. **Extrait de la table des transitions** (5-6 lignes représentatives) — le tableau complet va en annexe.

## 21. Diagrammes à mettre en annexe

1. **MCD complet** (15 entités, toutes associations et cardinalités — sections 4-5).
2. **MLD complet** (16 tables — section 7 + schéma dbdiagram section 19).
3. **Dictionnaire des données complet** (livrable 09, sections 4-17).
4. **Table des transitions complète** (section 13).
5. **Diagramme de classes complet** (section 17).
6. **Correspondance modélisation / critères L4** (section 14) — utile pour la commission.

## 22. Risques de modélisation

| # | Risque | Gravité |
|---|---|---|
| RQ1 | Écart entre les diagrammes du mémoire et le code réellement livré (modèle « décoratif ») | Sérieuse |
| RQ2 | Diagramme de classes confondu avec le MLD par le jury (redondance mal expliquée) | Moyenne |
| RQ3 | Diagrammes Mermaid bruts peu esthétiques pour le document final | Faible |
| RQ4 | Cardinalités du double lien Tâche→Utilisateur mal dessinées (erreur classique) | Moyenne |
| RQ5 | Sur-détail UML (états, composants, déploiement…) au détriment du temps de codage | Moyenne |

## 23. Réponses réalistes aux risques

| Risque | Réponse |
|---|---|
| RQ1 | Le MLD (section 7/19) est la **source directe** des futures migrations ; toute divergence en cours de codage est reportée dans le livrable et le journal (nouvelle décision si structurelle) — le mémoire présente le modèle final, pas le modèle initial |
| RQ2 | Message clair dans le mémoire : le diagramme de classes est **conceptuel** (responsabilités et méthodes métier) ; le MLD est **physique** (tables et clés) ; les deux vues sont complémentaires et c'est un attendu Merise + UML du niveau L4 |
| RQ3 | Les codes Mermaid/dbdiagram servent de source ; pour le document final, exporter les rendus des outils (mermaid.live, dbdiagram.io) en images propres — travail de mise en forme, pas de re-conception |
| RQ4 | Les deux associations sont nommées explicitement (responsable officiel 1,1 ; exécutant réel 0,1) dans tous les modèles ; vérification croisée avec le dictionnaire (livrable 09, section 10) |
| RQ5 | Périmètre UML fermé : cas d'utilisation, activité, classes, séquence — les 4 exigés ; le diagramme d'états est **remplacé** par la table des transitions (plus précise et directement testable) ; pas d'autres diagrammes sans décision |

## 24. Critique du rapporteur universitaire

*Consultation virtuelle de l'agent 12.*

1. **Lourdeur du modèle : maîtrisée.** 15 entités dont 2 sacrifiables et 3 référentiels simples ; une seule association N,N. C'est un modèle L4 solide sans être universitaire-décoratif. La séparation corps du mémoire (8 entités cœur) / annexes (modèle complet) est la bonne stratégie de présentation.
2. **Cardinalités : correctes et vérifiées** contre le dictionnaire du livrable 09. Le point délicat (double lien Tâche→Utilisateur) est correctement traité : associations nommées, multiplicités distinctes (1,1 vs 0,1), justification métier explicite.
3. **Cohérence avec le MVP : totale.** Chaque élément modélisé correspond à un module A ou B du livrable 08 ; les exclusions (division, GED, archivage physique) sont respectées ; la table des transitions reprend fidèlement le livrable 04.
4. **Défendabilité : forte, à trois conditions.** (a) Savoir expliquer oralement la dénormalisation `statut_courant` (section 8 fournit l'argumentaire) ; (b) savoir justifier le remplacement du diagramme d'états par la table des transitions — réponse : la table est plus riche (rôles, conditions, erreurs) et directement chargée en base, donc testable ; (c) présenter l'include « Historiser l'action » comme la signature du système.
5. **Niveau L4 : adapté.** Merise (MCD/MLD) + UML (4 diagrammes) couvre les attentes des deux écoles de modélisation enseignées ; la correspondance critères (section 14) arme la soutenance.
6. **Entités secondaires : reportables sans dommage.** NotificationAlerte et Rapport peuvent disparaître du MCD final si le codage les élimine — prévoir cette variante dans le texte du mémoire (« le modèle complet inclut deux entités optionnelles… »).

**Verdict : accepté** — avec l'exigence que le modèle présenté dans le mémoire soit celui du code réellement livré (RQ1), quitte à réviser ce livrable en fin de développement.

## 25. Consensus des agents

- **MCD retenu** : 15 entités (13 obligatoires + 2 secondaires), 1 seule association N,N, règles de gestion RG1-RG10 annotées.
- **MLD retenu** : 16 tables 3FN avec dénormalisation documentée de `statut_courant`, index de reconstitution sur l'historique, contraintes CHECK sur les motifs obligatoires.
- **Diagrammes UML indispensables** : cas d'utilisation, activité du circuit de référence, classes conceptuel, séquence principal.
- **Diagrammes facultatifs** : diagramme d'états (remplacé par la table des transitions), composants/déploiement (hors périmètre L4 utile).
- **Corps du mémoire** : cas d'utilisation, activité, MCD simplifié (8 entités), séquence, extrait des transitions.
- **Annexes** : MCD/MLD complets, dictionnaire, table des transitions complète, diagramme de classes, correspondance critères.

## 26. Décision recommandée

Adopter le **modèle hybride** (option 3), en continuité directe de la Décision n°11 : MCD de 15 entités avec 2 secondaires sacrifiables, MLD de 16 tables prêt pour les migrations, 4 diagrammes UML en sources Mermaid + MLD en source dbdiagram.io, diagramme d'états remplacé par la table des transitions chargée en base. La modélisation est désormais **suffisante pour commencer le développement** : le prochain code écrit sera les migrations dérivées de la section 19. Enregistrer cette décision comme **Décision n°12** dans `JOURNAL_DECISIONS.md`.

## 27. Prochaine phase recommandée

Deux chemins possibles, dans l'ordre recommandé par l'orchestrateur :

1. **Compléter les livrables de réflexion courts encore manquants** — Phase 10 (indicateurs, largement préparée par le livrable 09 section 21), Phase 11 (risques et limites consolidés), Phase 12 (architecture conceptuelle, en grande partie actée par les décisions D-C/D-D) — utile pour le mémoire mais rapide.
2. **Ouvrir le chantier de réalisation** (recommandé si le calendrier presse) : créer le dépôt GitHub, initialiser docker-compose + Laravel + PostgreSQL (étape 1 de l'ordre de construction, livrable 08 section 13), puis dériver les migrations de la section 19 du présent livrable. La semaine 0 d'apprentissage Laravel (Décision n°9) démarre à ce moment.

Critère de fin de phase 13 (orchestrateur) : MCD, MLD et 4 diagrammes UML produits en sources exploitables ; table des transitions consolidée avec rôles et erreurs ; répartition mémoire/annexes décidée ; correspondance critères L4 vérifiée — **atteint**.
