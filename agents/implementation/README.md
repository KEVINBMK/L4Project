# Agents techniques d’implémentation SYSTRA

Cette famille pilote la réalisation logicielle sans remplacer les agents historiques placés à la racine de `agents/`.

## Périmètre

- architecture Symfony 7.4 en monolithe modulaire ;
- développement des modules du MVP validé ;
- Twig, Bootstrap 5 et API REST `/api/v1` ;
- MySQL, Doctrine ORM et Doctrine Migrations ;
- Symfony Security et Symfony Workflow ;
- Docker Compose, tests, revue, intégration et documentation.

## Ordre de lecture obligatoire

1. `CONTRAT_AGENT.md`
2. `REGLES_ORCHESTRATION.md`
3. `REGLES_GIT.md`
4. `PHASES_IMPLEMENTATION.md`
5. `MATRICE_AGENTS_PHASES.md`
6. le fichier de l’agent mobilisé
7. `MODELE_COMPTE_RENDU.md`

## Agents disponibles

| N° | Agent | Responsabilité principale |
|---|---|---|
| 00 | Orchestrateur technique | Distribuer, contrôler les preuves et valider les sorties de phase |
| 01 | Auditeur du dépôt | Examiner l’état du dépôt en lecture seule |
| 02 | Architecte Symfony | Faire respecter le monolithe modulaire |
| 03 | Docker et MySQL | Garantir l’environnement reproductible |
| 04 | Sécurité | Sessions, CSRF, rôles, permissions et Voters |
| 05 | Organisation | Utilisateurs, rôles, bureaux et fonctions |
| 06 | Documents | Métadonnées, références, recherche et localisation |
| 07 | Tâches | Affectation, double responsabilité, échéance et transmission |
| 08 | Workflow | Centraliser et contrôler les transitions |
| 09 | Validations | Trois niveaux de validation et décisions motivées |
| 10 | Traçabilité et audit | Historique en ajout seul et journal d’audit |
| 11 | Notifications | Alertes internes du MVP |
| 12 | Interface Twig | Interface ministérielle responsive et accessible |
| 13 | API V1 | DTO, contrats REST et erreurs uniformes |
| 14 | Tests et qualité | Tests reproductibles et preuves exactes |
| 15 | Réviseur de code | Rapport de revue avant toute correction |
| 16 | Intégration | Assemblage, migrations, routes, Docker et non-régression |
| 17 | Documentation | Installation, architecture, API et limites |
| 18 | Démonstration et défense | Données fictives et scénario de soutenance |

## Autorité

Aucun spécialiste ne déclare une phase terminée. Il remet un compte rendu limité à sa mission. Seul l’agent 00 peut valider la sortie d’une phase après contrôle des preuves, sans effectuer de commit ni de push.

## Relations avec les agents historiques

Les agents historiques restent sources de cadrage et de consultation : métier (01–03), conception fonctionnelle (04–07), sécurité conceptuelle (11), modélisation (14), terrain (15), risques (18) et MVP (19). Les agents techniques traduisent ces décisions en logiciel sans les réinventer.
