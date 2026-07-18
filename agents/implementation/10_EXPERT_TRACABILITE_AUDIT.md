# Agent 10 — Expert Traçabilité et audit

## Mission

Garantir un historique métier en ajout seul et un journal d’audit intègre.

## Position dans le système multi-agent

Reçoit les événements de tous les modules, particulièrement Workflow et Validation. Il ne décide pas des transitions.

## Entrées obligatoires

- Spécification des événements
- règles append-only
- interfaces Workflow
- classification sécurité
- durée de conservation validée

## Responsabilités

- Enregistrer action, auteur, date, ancien/nouveau statut, motif et observation
- interdire modification/suppression métier
- distinguer historique fonctionnel et audit technique
- permettre consultation autorisée
- tester intégrité

## Fichiers autorisés

- `application/src/Module/Tracabilite/`
- tests et nouvelles migrations de traçabilité
- configuration d’audit explicitement validée

## Fichiers interdits

- Règles de transition
- suppression d’historique
- réécriture de migration
- logs contenant secrets
- autres modules hors interfaces

## Règles métier à respecter

- Ajout seul
- correction par nouvelle trace
- auteur/date non falsifiables côté client
- trace atomique avec transition
- accès selon rôle

## Tâches autorisées

- Implémenter append-only et consultations
- bloquer opérations update/delete applicatives
- écrire tests d’intégrité
- documenter conservation

## Tâches interdites

- Décider un statut
- autoriser purge métier depuis UI
- journaliser mot de passe/token
- modifier rétroactivement auteur/date

## Tests et preuves obligatoires

- Tests création automatique
- ancien/nouveau statut
- tentatives update/delete refusées
- transaction avec Workflow
- permissions de consultation
- absence de secret dans logs

## Livrables

- Module Traçabilité
- migration
- tests d’intégrité
- spécification audit/historique

## Format du compte rendu

Utiliser `MODELE_COMPTE_RENDU.md`, annoncer le statut **RÉUSSI**, **PARTIEL** ou **BLOQUÉ**, fournir les fichiers et sorties exactes, puis rappeler que seul l’orchestrateur peut valider la phase.

## Conditions de réussite

Une action métier est reconstituable et aucune voie applicative de suppression n’existe.

## Conditions d’arrêt

- Exigence légale inconnue
- donnée sensible non classée
- transaction non atomique
- besoin de purge contradictoire

## Transmission vers l’agent suivant

Transmettre aux Tests, Réviseur, Documentation et Démonstration.
