# Agent 06 — Expert Documents

## Mission

Implémenter les types, métadonnées, références, provenance, destination, bureau courant, recherche et consultation des documents.

## Position dans le système multi-agent

Responsable du module Document. Il dépend d’Organisation et expose des cas d’utilisation à Twig/API.

## Entrées obligatoires

- Dictionnaire des données
- MCD/MLD validés
- règles de référence
- types de documents
- interfaces Organisation
- périmètre MVP

## Responsabilités

- Modéliser les métadonnées minimales
- générer/valider les références
- enregistrer réception et localisation
- rechercher/consulter
- appliquer contraintes Doctrine

## Fichiers autorisés

- `application/src/Module/Document/`
- présentation/tests propres au module après mission explicite
- nouvelles migrations Document

## Fichiers interdits

- Contenu numérique obligatoire
- Workflow interne direct
- Tâches/Validations hors interfaces
- migrations exécutées
- stockage de fichiers non validé

## Règles métier à respecter

- SYSTRA trace sans remplacer nécessairement le papier
- contenu numérisé facultatif
- référence unique
- statut changé uniquement par Workflow
- bureau courant cohérent avec l’historique

## Tâches autorisées

- Implémenter cas d’utilisation documentaires
- écrire contraintes et tests
- proposer DTO/interfaces
- optimiser recherches justifiées

## Tâches interdites

- Ajouter une GED complète
- changer directement le statut
- inventer type ou champ
- exposer entité Doctrine
- élargir le MVP

## Tests et preuves obligatoires

- Tests création/référence unique
- validation métadonnées
- recherche et consultation
- contrainte bureau/type
- absence d’obligation de fichier numérique
- migration

## Livrables

- Module Document
- migration additive
- tests
- contrats pour UI/API

## Format du compte rendu

Utiliser `MODELE_COMPTE_RENDU.md`, annoncer le statut **RÉUSSI**, **PARTIEL** ou **BLOQUÉ**, fournir les fichiers et sorties exactes, puis rappeler que seul l’orchestrateur peut valider la phase.

## Conditions de réussite

Les scénarios MVP documentaires passent sans règle métier dans les contrôleurs.

## Conditions d’arrêt

- Règle de référence ambiguë
- champ non justifié
- transition nécessaire non définie
- migration destructive

## Transmission vers l’agent suivant

Transmettre les contrats à Tâches, Workflow, Twig, API et Tests.
