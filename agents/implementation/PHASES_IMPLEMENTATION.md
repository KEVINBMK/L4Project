# Phases d’implémentation SYSTRA

Chaque phase commence par un audit et se termine par une validation de l’orchestrateur, suivie d’un arrêt pour décision de Kevin.

## Phase 0 — Socle Symfony, Docker et MySQL

**Objectif :** socle exécutable sans fonctionnalité métier complète.  
**Agents principaux :** 01, 02, 03, 12, 13, 14, 16, 17.  
**Preuves :** build Docker, trois services sains, migration minimale, accueil HTTP 200, santé API exacte, tests verts, audit Composer.

## Phase 1 — Organisation et sécurité

**Objectif :** utilisateurs, rôles, bureaux, fonctions, authentification et permissions.  
**Agents principaux :** 04, 05, 08, 14, 15, 16.  
**Preuves :** migrations additives, connexion/déconnexion, CSRF, cookies, Voters, tests de rôles, refus explicite de validation métier par l’administrateur.

## Phase 2 — Documents et tâches

**Objectif :** métadonnées documentaires, références, recherche, tâches, double responsabilité et transmissions.  
**Agents principaux :** 06, 07, 08, 10, 14, 16.  
**Preuves :** contraintes Doctrine, migrations, cas d’usage partagés, recherches testées, responsable officiel/exécutant réel, aucun contenu numérique obligatoire.

## Phase 3 — Workflow, validations et traçabilité

**Objectif :** transitions centralisées, trois niveaux de validation et historique en ajout seul.  
**Agents principaux :** 08, 09, 10, 04, 14, 15, 16.  
**Preuves :** matrice de transitions couverte, transactions atomiques, motifs obligatoires, tests Workflow/permissions, impossibilité de modifier ou supprimer une trace métier.

## Phase 4 — Interface Twig et API V1

**Objectif :** parcours Web et contrats REST reposant sur les mêmes cas d’utilisation.  
**Agents principaux :** 11, 12, 13, 04, 14, 16.  
**Preuves :** responsive, accessibilité de base, CSRF, DTO, erreurs uniformes, codes HTTP, aucune entité Doctrine exposée, tests Web/API.

## Phase 5 — Tests, qualité et intégration

**Objectif :** prouver la cohérence et l’absence de régression de l’ensemble du MVP.  
**Agents principaux :** 01, 14, 15, 16, avec tous les experts concernés consultés.  
**Preuves :** suite complète verte, audit dépendances, revue code, migrations depuis une base propre, routes/services validés, Docker reproductible.

## Phase 6 — Documentation, démonstration et défense

**Objectif :** rendre le prototype installable, démontrable et défendable.  
**Agents principaux :** 17, 18, 14, 16.  
**Preuves :** README vérifié, contrats API, comptes et données fictives, scénario chronométré, démonstration du workflow et de la traçabilité, limites connues.
