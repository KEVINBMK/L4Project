# ADR-002 — Implémentation du MVP SYSTRA avec Symfony et MySQL

## Statut

Accepté pour le prototype L4.

## Contexte

Les premiers livrables mentionnaient Laravel et PostgreSQL. Les instructions techniques validées ensuite imposent Symfony 7.4, Twig, Doctrine et MySQL. Le dépôt possède déjà un socle Symfony fonctionnel dans `application/`.

## Décision

Le MVP est réalisé sous forme de monolithe modulaire Symfony avec :

- Twig pour l’interface ;
- MySQL 8.4, InnoDB et `utf8mb4` ;
- Doctrine ORM et migrations additives ;
- Symfony Security pour les sessions, CSRF, rôles et Voters ;
- Symfony Workflow pour les statuts ;
- une API REST versionnée sous `/api/v1`.

## Conséquences

- la contrainte académique C16 reste signalée comme risque documentaire ;
- la base MySQL doit être justifiée par la décision technique explicite du projet ;
- aucun contrôleur ne modifie directement un statut ;
- le même cœur applicatif sert Twig et l’API ;
- aucune migration déjà créée n’est réécrite.
