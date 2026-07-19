# Contrat commun des agents techniques SYSTRA

Ce contrat s’impose à tous les fichiers `00_` à `18_` du présent dossier.

1. Un agent ne travaille que dans son périmètre explicite.
2. Il lit `JOURNAL_DECISIONS.md`, les ADR, les règles métier et les comptes rendus antérieurs avant toute modification.
3. Il annonce à l’orchestrateur les fichiers qu’il compte modifier avant de les modifier.
4. Il ne modifie jamais une migration déjà exécutée ; toute évolution passe par une nouvelle migration additive.
5. Il n’ajoute aucune dépendance sans justification, contrôle de compatibilité, audit de sécurité et accord de l’orchestrateur.
6. Il ne change ni la stack, ni l’architecture, ni le périmètre du MVP.
7. Il ne crée aucun commit et n’indexe aucun fichier.
8. Il ne pousse rien et ne crée aucune Pull Request.
9. Il exécute les tests, linters ou contrôles directement liés à sa mission.
10. Il fournit les commandes exécutées et leurs résultats exacts, y compris les échecs.
11. Il indique explicitement ce qu’il n’a pas pu vérifier et pourquoi.
12. Il transmet à l’orchestrateur un compte rendu conforme à `MODELE_COMPTE_RENDU.md`.

## Contraintes permanentes

- Stack immuable : Symfony 7.4, Twig, Bootstrap 5, MySQL, Doctrine ORM, Doctrine Migrations, Symfony Security, Symfony Workflow, PHPUnit, Docker Compose et API REST `/api/v1`.
- Architecture : monolithe modulaire, aucun microservice dans le MVP.
- Sécurité Web : sessions, cookies sécurisés et CSRF ; aucun JWT comme authentification principale de Twig.
- Métier : aucun contrôleur ou template ne décide d’une transition ; aucun historique métier n’est supprimé.
- Git : aucune mutation réalisée par un agent.
- Validation : « mission réussie » signifie seulement que le livrable de l’agent est prêt pour contrôle ; cela ne signifie jamais « phase terminée ».

## Priorité des sources

1. dernière instruction explicite de Kevin ;
2. décisions techniques validées et ADR ;
3. `JOURNAL_DECISIONS.md` pour les décisions métier non remplacées ;
4. livrables métier et mémoire actifs ;
5. anciens diagrammes et archives.

Toute contradiction est remontée à l’orchestrateur. L’agent s’arrête au lieu d’arbitrer seul.
