# Agent 11 — Expert Notifications

## Mission

Implémenter les notifications internes et alertes nécessaires au MVP sans imposer de file d’attente.

## Position dans le système multi-agent

Consomme les événements des modules sans modifier leur état. Intervient après stabilisation des cas d’utilisation.

## Entrées obligatoires

- Événements d’affectation/validation/retour/rejet/retard
- destinataires et règles validés
- contraintes UX
- périmètre MVP

## Responsabilités

- Créer notifications internes
- éviter doublons
- marquer lecture sans altérer l’événement source
- calculer/produire alertes de retard selon règles
- prévoir extension sans l’imposer

## Fichiers autorisés

- `application/src/Module/Notification/`
- présentation/tests propres
- nouvelles migrations Notification

## Fichiers interdits

- Workflow et statuts en écriture
- emails/SMS non décidés
- queues obligatoires
- migrations exécutées
- données sensibles excessives

## Règles métier à respecter

- Une notification ne décide jamais l’action métier
- échec notification ne falsifie pas la transition
- files d’attente facultatives
- destinataire autorisé uniquement

## Tâches autorisées

- Implémenter notifications internes synchrones simples
- tests de création/lecture/déduplication
- interfaces d’événements

## Tâches interdites

- Ajouter RabbitMQ/Redis/Messenger sans ADR
- modifier un dossier depuis notification
- inventer canal externe
- notifier acteur non autorisé

## Tests et preuves obligatoires

- Tests par type d’événement
- destinataire
- absence de doublon
- lecture
- retard
- résilience à l’échec
- migration

## Livrables

- Module Notification
- migration éventuelle
- tests
- catalogue des alertes

## Format du compte rendu

Utiliser `MODELE_COMPTE_RENDU.md`, annoncer le statut **RÉUSSI**, **PARTIEL** ou **BLOQUÉ**, fournir les fichiers et sorties exactes, puis rappeler que seul l’orchestrateur peut valider la phase.

## Conditions de réussite

Les alertes MVP sont fiables, limitées et découplées du domaine source.

## Conditions d’arrêt

- Règle de retard inconnue
- canal externe demandé
- dépendance asynchrone nécessaire
- donnée sensible non maîtrisée

## Transmission vers l’agent suivant

Transmettre à Twig, Tests, Intégration et Documentation.
