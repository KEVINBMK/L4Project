# ADR-001 — Monolithe modulaire Symfony pour SYSTRA

**Statut :** Accepté (Phase 0)  
**Date :** 18 juillet 2026  
**Décideurs :** Kevin Bitubisha Mbemba (propriétaire), orchestrateur technique Phase 0  

---

## Contexte

SYSTRA doit livrer un prototype MVP L4 démontrable (documents, tâches, validations, historique) dans un délai étudiant, tout en préservant les livrables de conception et le mémoire LaTeX déjà présents à la racine du dépôt.

Une décision antérieure du journal (`JOURNAL_DECISIONS.md`, Décision n°9) retenait Laravel 11 + PostgreSQL 16 + JWT.  
**Instruction propriétaire Phase 0 (priorité maximale) :** adopter **Symfony + Twig + MySQL + sessions/CSRF**, monolithe modulaire, API REST versionnée `/api/v1`.

## Décision

1. Placer l’application dans `application/` (racine réservée aux documents de préparation et au mémoire).
2. Construire un **monolithe modulaire** Symfony 7.4 LTS :
   - modules métier sous `src/Module/*` ;
   - socle partagé sous `src/Shared/*` ;
   - contrôleurs Twig et API séparés appelant les mêmes cas d’usage ;
   - transitions de statut centralisées (Symfony Workflow + service métier) — aucun contrôleur ne modifie directement un statut.
3. Stack Phase 0 / MVP :
   - Framework : Symfony 7.4 LTS
   - Vue : Twig
   - UI : Bootstrap 5 (style administratif)
   - SGBD : MySQL 8.x (InnoDB, utf8mb4)
   - ORM : Doctrine
   - Auth web : Symfony Security (sessions, cookies HttpOnly, CSRF)
   - API : REST `/api/v1` (DTO, pas d’entités Doctrine exposées)
   - Conteneurisation : Docker Compose
   - Tests : PHPUnit
4. Hors Phase 0 : Messenger, Redis, RabbitMQ, microservices, JWT comme auth principale Twig, React/Vue/Angular.

## Conséquences

- Cohérence avec les critères L4 généraux (MVC, ORM, tests, Docker, API, rôles).
- Divergence temporaire avec la Décision n°9 du journal : une **nouvelle entrée de journal** devra être validée par Kevin pour officialiser Symfony + MySQL.
- Risque académique à faire valider : le livrable `00_ALIGNEMENT_CRITERES_L4.md` formule C16 comme « PostgreSQL ou SQL Server ». MySQL respecte l’instruction actuelle de Kevin, mais ne couvre pas littéralement ce critère tel qu’il est rédigé.
- Les documents existants (`agents/`, `contexte/`, `livrables_reflexion/`, `memoire_systra/`) restent intacts.
- La Phase 0 crée uniquement le socle, la santé API et le squelette UI ; les entités et cas d’usage métier restent reportés à partir de la Phase 1.
