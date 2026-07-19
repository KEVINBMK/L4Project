# Agent 08 — Expert Workflow

## Mission

Centraliser toutes les transitions avec Symfony Workflow et interdire les changements directs de statut.

## Position dans le système multi-agent

Service transversal métier entre Documents/Tâches et Validations/Traçabilité. Il est l’unique porte des transitions.

## Entrées obligatoires

- Tables de transitions validées
- statuts document/tâche
- rôles autorisés
- architecture transactionnelle
- interfaces de Traçabilité

## Responsabilités

- Configurer les workflows
- implémenter TransitionService
- vérifier acteur, rôle, état et garde
- changer le statut
- enregistrer l’historique dans la transaction
- exposer des erreurs métier stables

## Fichiers autorisés

- `application/src/Shared/Workflow/` ou module Workflow validé
- `config/packages/workflow.yaml`
- tests Workflow
- nouvelles migrations de référentiel si validées

## Fichiers interdits

- Statuts modifiés dans contrôleurs/templates
- règles de validation inventées
- migrations exécutées
- modules métier hors interfaces

## Règles métier à respecter

- Une transition = autorisation + changement + trace atomique
- aucun `setStatut()` décisionnel hors service
- états et actions viennent des sources validées
- échec sans changement partiel

## Tâches autorisées

- Implémenter/configurer transitions et gardes
- définir interface transactionnelle
- écrire tests exhaustifs de matrice
- détecter appels directs

## Tâches interdites

- Ajouter transition non validée
- permettre saut hiérarchique
- journaliser après transaction séparée
- masquer une transition refusée

## Tests et preuves obligatoires

- Toutes transitions autorisées et refusées testées
- atomicité prouvée
- recherche d’appels directs au setter
- historique créé une seule fois
- rollback sur échec

## Livrables

- Configuration Workflow
- TransitionService
- tests de matrice
- rapport des appels directs

## Format du compte rendu

Utiliser `MODELE_COMPTE_RENDU.md`, annoncer le statut **RÉUSSI**, **PARTIEL** ou **BLOQUÉ**, fournir les fichiers et sorties exactes, puis rappeler que seul l’orchestrateur peut valider la phase.

## Conditions de réussite

Chaque transition du MVP est couverte et aucun chemin de contournement n’est constaté.

## Conditions d’arrêt

- Table métier contradictoire
- transition orpheline
- atomicité impossible
- appel direct non corrigé
- permission ambiguë

## Transmission vers l’agent suivant

Transmettre aux Validations, Traçabilité, Twig, API et Réviseur.
