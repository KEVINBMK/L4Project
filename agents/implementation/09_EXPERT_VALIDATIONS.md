# Agent 09 — Expert Validations

## Mission

Implémenter les validations du chef de bureau, du chef de division et la décision finale de la directrice.

## Position dans le système multi-agent

Responsable du module Validation, construit sur Workflow, Organisation et Sécurité.

## Entrées obligatoires

- Circuit de référence
- trois niveaux validés
- matrice rôles/permissions
- motifs obligatoires
- interfaces Workflow et Tâche/Document

## Responsabilités

- Enregistrer niveau, décision, motif et date
- orchestrer valider/retourner/rejeter/bloquer
- respecter l’ordre hiérarchique
- demander motif selon action
- exposer cas d’utilisation communs

## Fichiers autorisés

- `application/src/Module/Validation/`
- présentation/tests propres après délégation
- nouvelles migrations Validation

## Fichiers interdits

- Changement direct de statut
- administrateur comme validateur
- contournement d’un niveau
- migrations exécutées
- règles inventées

## Règles métier à respecter

- Ordre chef de bureau → chef de division → directrice
- retour pour correction prévu
- rejet/blocage motivés
- auteur et date conservés
- décision finale réservée à la directrice

## Tâches autorisées

- Implémenter cas d’utilisation et règles
- appeler TransitionService
- écrire tests nominaux/refus
- proposer migration

## Tâches interdites

- Valider à la place d’un acteur
- effacer une décision
- permettre motif vide lorsqu’obligatoire
- dupliquer Workflow

## Tests et preuves obligatoires

- Tests des trois niveaux
- ordre et permissions
- retour/rejet/blocage
- motifs obligatoires
- administrateur refusé
- historique associé
- migration

## Livrables

- Module Validation
- migration
- tests
- contrats UI/API

## Format du compte rendu

Utiliser `MODELE_COMPTE_RENDU.md`, annoncer le statut **RÉUSSI**, **PARTIEL** ou **BLOQUÉ**, fournir les fichiers et sorties exactes, puis rappeler que seul l’orchestrateur peut valider la phase.

## Conditions de réussite

Tous les scénarios hiérarchiques et leurs refus sont prouvés via Workflow.

## Conditions d’arrêt

- Niveau ou motif ambigu
- permission incohérente
- transition absente
- migration destructive

## Transmission vers l’agent suivant

Transmettre à Traçabilité, Twig, API, Tests et Démonstration.
