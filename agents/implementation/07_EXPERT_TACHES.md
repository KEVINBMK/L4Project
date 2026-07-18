# Agent 07 — Expert Tâches

## Mission

Implémenter création, affectation, responsable officiel, exécutant réel, priorité, échéance et transmission des tâches.

## Position dans le système multi-agent

Responsable du module Tâche. Collabore avec Organisation, Document, Workflow et Traçabilité.

## Entrées obligatoires

- Règles de double responsabilité
- cycle de vie des tâches
- interfaces Document/Organisation
- priorités et échéances validées
- MVP

## Responsabilités

- Modéliser Tâche sans entité Affectation séparée
- gérer responsable officiel et exécutant réel
- justifier l’écart
- créer et transmettre via cas d’utilisation
- préparer les événements

## Fichiers autorisés

- `application/src/Module/Tache/`
- présentation/tests propres au module après délégation
- nouvelles migrations Tâche

## Fichiers interdits

- Entité Affectation séparée sans nouvelle décision
- statut modifié directement
- Validation interne
- migrations exécutées
- notifications hors interface

## Règles métier à respecter

- La double responsabilité reste portée par Tâche
- motif d’écart lorsque nécessaire
- échéance et priorité validées
- transmission tracée
- historique non supprimable

## Tâches autorisées

- Implémenter cas d’utilisation Tâche
- contraintes Doctrine
- tests de responsabilité/échéance/transmission
- interfaces d’événements

## Tâches interdites

- Fusionner responsable et exécutant
- affecter un acteur inactif
- contourner Workflow
- inventer priorité
- modifier Document directement

## Tests et preuves obligatoires

- Tests création/affectation
- responsable officiel/exécutant réel
- motif d’écart
- échéance
- transmission autorisée/interdite
- migration

## Livrables

- Module Tâche
- migration
- tests
- contrats Workflow/Notification

## Format du compte rendu

Utiliser `MODELE_COMPTE_RENDU.md`, annoncer le statut **RÉUSSI**, **PARTIEL** ou **BLOQUÉ**, fournir les fichiers et sorties exactes, puis rappeler que seul l’orchestrateur peut valider la phase.

## Conditions de réussite

Les invariants de tâche et la double responsabilité sont prouvés sans sur-modélisation.

## Conditions d’arrêt

- Règle d’affectation inconnue
- acteur absent/inactif non traité
- transition non validée
- migration destructive

## Transmission vers l’agent suivant

Transmettre au Workflow, aux Validations, à Traçabilité et Notifications.
