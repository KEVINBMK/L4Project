# Évolution du système multi-agent SYSTRA

**Date :** 18 juillet 2026  
**Périmètre :** `agents/` et présent rapport uniquement  
**Statut :** RÉUSSI  
**Git :** aucune indexation, aucun commit, aucun push, aucune Pull Request

## 1. État initial

Le dossier `agents/` contenait 20 agents et un guide. Cette famille était volontairement
consacrée aux étapes non techniques : terrain, métier, gouvernance, processus, conception
fonctionnelle, architecture conceptuelle, UX, stratégie, mémoire, modélisation et défense.

Le guide historique indiquait explicitement qu’une future équipe de développement, tests et
déploiement devrait être créée après la préparation du prototype.

### Inventaire et rôles

| Fichier existant | Rôle |
|---|---|
| `00_ORCHESTRATEUR_INTELLIGENT_DES_AGENTS.md` | Orchestration de la réflexion et critique croisée |
| `01_ANALYSTE_METIER_ADMINISTRATION_PUBLIQUE.md` | Analyse terrain, documents, pratiques et glossaire |
| `02_EXPERT_GOUVERNANCE_ADMINISTRATIVE.md` | Hiérarchie et double responsabilité |
| `03_EXPERT_PROCESSUS_WORKFLOW.md` | Circuits, statuts et transitions conceptuelles |
| `04_INGENIEUR_LOGICIEL.md` | Modules et objets fonctionnels sans code |
| `05_ARCHITECTE_SYSTEME_INFORMATION.md` | Architecture conceptuelle progressive |
| `06_EXPERT_DONNEES_INDICATEURS.md` | Données minimales, indicateurs et baseline |
| `07_EXPERT_UX_ADMINISTRATIF.md` | Parcours et écrans décrits sans HTML |
| `08_EXPERT_MARKETING_B2B_B2G.md` | Marché et proposition de valeur |
| `09_EXPERT_COMMERCIAL_INSTITUTIONNEL.md` | Offres et vente institutionnelle |
| `10_EXPERT_MODELE_ECONOMIQUE.md` | Coûts, tarification et viabilité |
| `11_EXPERT_SECURITE_AUDIT.md` | Sécurité, audit et sauvegarde au niveau conceptuel |
| `12_RAPPORTEUR_UNIVERSITAIRE_EXIGEANT.md` | Contrôle académique sévère |
| `13_EXPERT_REDACTION_MEMOIRE.md` | Rédaction universitaire |
| `14_EXPERT_MODELISATION_UML_MERISE.md` | Modélisation UML/MERISE |
| `15_EXPERT_VALIDATION_TERRAIN.md` | Enquêtes et validation des hypothèses |
| `16_EXPERT_INNOVATION_PUBLIQUE.md` | Contribution et impact public |
| `17_EXPERT_DEFENSE_ORALE.md` | Soutenance et questions du jury |
| `18_EXPERT_RISQUES_LIMITES.md` | Risques, limites et parades |
| `19_EXPERT_PRODUIT_MVP.md` | Frontière MVP/standard/futur |
| `README_EQUIPE_AGENTS.md` | Guide de la famille historique |

## 2. Classification des anciens agents

### Orientés métier et terrain

- 01 Analyste métier ;
- 02 Gouvernance ;
- 03 Processus et Workflow ;
- 06 Données et indicateurs ;
- 07 UX administratif ;
- 11 Sécurité et audit conceptuel ;
- 15 Validation terrain ;
- 19 Produit MVP.

### Orientés mémoire, méthodologie et défense

- 12 Rapporteur universitaire ;
- 13 Rédaction mémoire ;
- 14 Modélisation UML/MERISE ;
- 15 Validation terrain ;
- 16 Innovation publique ;
- 17 Défense orale ;
- 18 Risques et limites.

### Orientés produit et stratégie

- 08 Marketing ;
- 09 Commercial ;
- 10 Modèle économique ;
- 16 Innovation ;
- 18 Risques ;
- 19 Produit MVP.

### Réutilisables comme sources du développement

- 01 et 02 pour Organisation et permissions ;
- 03 pour Workflow et Validations ;
- 04 pour les frontières fonctionnelles ;
- 05 pour les contraintes d’architecture ;
- 06 pour le modèle de données et les preuves ;
- 07 pour Twig ;
- 11 pour Sécurité et Traçabilité ;
- 14 pour les modèles et relations ;
- 15 pour le réalisme des parcours ;
- 18 et 19 pour les risques et le périmètre.

Ils restent consultatifs : leur interdiction historique de coder est conservée.

## 3. Chevauchements identifiés

Il n’existait aucun doublon strict. Les chevauchements sont complémentaires :

| Agent historique | Nouvel agent technique | Frontière retenue |
|---|---|---|
| 00 Orchestrateur intelligent | 00 Orchestrateur technique | Réflexion/mémoire vs réalisation/preuves |
| 03 Processus et Workflow | 08 Workflow, 09 Validations | Règles conceptuelles vs code Symfony |
| 04 Ingénieur logiciel | 05 à 13 techniques | Conception fonctionnelle vs modules exécutables |
| 05 Architecte SI | 02 Architecte Symfony, 03 Docker/MySQL | Contraintes conceptuelles vs architecture technique |
| 07 UX administratif | 12 Interface Twig | Parcours et simplicité vs templates/composants |
| 11 Sécurité et audit | 04 Sécurité, 10 Traçabilité | Exigences conceptuelles vs implémentation séparée |
| 14 UML/MERISE | 02 et experts métier | Modèles de référence vs code et migrations |
| 17 Défense orale | 18 Démonstration/défense | Soutenance générale vs démonstration du logiciel |
| 18 Risques | 14 Tests, 15 Revue, 16 Intégration | Risques globaux vs contrôles techniques |
| 19 Produit MVP | 00 Orchestrateur technique | Périmètre fonctionnel vs prévention de dérive |

## 4. Fonctions techniques initialement absentes

- orchestration technique avec portes de phase et preuves ;
- audit du dépôt avant développement ;
- architecture Symfony modulaire ;
- Docker Compose et MySQL ;
- sécurité Symfony exécutable ;
- modules Organisation, Documents, Tâches, Workflow, Validations et Traçabilité ;
- notifications internes ;
- réalisation Twig/Bootstrap ;
- API REST versionnée et DTO ;
- stratégie et exécution des tests ;
- revue de code indépendante ;
- intégration et non-régression ;
- documentation technique ;
- démonstration reproductible ;
- contrat Git interdisant toute écriture par les agents.

## 5. Organisation retenue

```text
agents/
├── 00_... à 19_...                 # famille historique préservée
├── README_EQUIPE_AGENTS.md          # guide historique préservé
├── README.md                        # nouvel index général
└── implementation/
    ├── règles, phases, matrice et modèle de compte rendu
    └── 00_ORCHESTRATEUR_TECHNIQUE.md à
        18_AGENT_DEMONSTRATION_DEFENSE.md
```

Les familles ne se remplacent pas. Les agents historiques valident le sens métier ; les
agents techniques réalisent une règle déjà validée ; l’orchestrateur technique contrôle les
preuves ; Kevin conserve la validation humaine et toutes les opérations Git d’écriture.

## 6. Nouveaux fichiers créés

### Index général

- `agents/README.md`

### Contrats et orchestration

- `agents/implementation/README.md`
- `agents/implementation/CONTRAT_AGENT.md`
- `agents/implementation/REGLES_ORCHESTRATION.md`
- `agents/implementation/REGLES_GIT.md`
- `agents/implementation/PHASES_IMPLEMENTATION.md`
- `agents/implementation/MATRICE_AGENTS_PHASES.md`
- `agents/implementation/MODELE_COMPTE_RENDU.md`

### Agents techniques

- `00_ORCHESTRATEUR_TECHNIQUE.md`
- `01_AUDITEUR_DEPOT.md`
- `02_ARCHITECTE_SYMFONY.md`
- `03_EXPERT_DOCKER_MYSQL.md`
- `04_EXPERT_SECURITE.md`
- `05_EXPERT_ORGANISATION.md`
- `06_EXPERT_DOCUMENTS.md`
- `07_EXPERT_TACHES.md`
- `08_EXPERT_WORKFLOW.md`
- `09_EXPERT_VALIDATIONS.md`
- `10_EXPERT_TRACABILITE_AUDIT.md`
- `11_EXPERT_NOTIFICATIONS.md`
- `12_EXPERT_INTERFACE_TWIG.md`
- `13_EXPERT_API_V1.md`
- `14_EXPERT_TESTS_QUALITE.md`
- `15_REVISEUR_CODE.md`
- `16_AGENT_INTEGRATION.md`
- `17_EXPERT_DOCUMENTATION.md`
- `18_AGENT_DEMONSTRATION_DEFENSE.md`

### Rapport

- `docs/implementation/EVOLUTION_SYSTEME_MULTI_AGENT.md`

## 7. Matrice agents/phases

La matrice RACI complète est dans
`agents/implementation/MATRICE_AGENTS_PHASES.md`.

| Phase | Réalisateurs principaux | Validateur |
|---|---|---|
| 0 — Socle Symfony, Docker, MySQL | 01, 02, 03, 12, 13, 16 | 00 |
| 1 — Organisation et sécurité | 04, 05 | 00 |
| 2 — Documents et tâches | 06, 07 | 00 |
| 3 — Workflow, validations, traçabilité | 08, 09, 10 | 00 |
| 4 — Twig et API V1 | 11, 12, 13 | 00 |
| 5 — Tests, qualité, intégration | 01, 14, 15, 16 | 00 |
| 6 — Documentation, démonstration, défense | 17, 18 | 00 |

L’agent 00 est **A** pour chaque phase. Aucun autre agent ne possède le rôle **A**.

## 8. Règles Git

Les agents ne peuvent exécuter aucune commande d’écriture Git, notamment :

- add, commit, push ;
- merge, rebase, tag ;
- reset destructif, clean ;
- Pull Request ;
- changement de configuration ou d’identité Git.

Les commandes de lecture autorisées sont limitées à l’audit : status, diff, log, show et
affichage de la branche. Sur `main` ou `master`, un agent s’arrête avant toute écriture et
demande à Kevin de changer de branche.

## 9. Preuves obligatoires

Une mission technique doit présenter :

- fichiers annoncés et réellement modifiés ;
- commandes et codes de sortie ;
- résultats exacts des tests ;
- migrations nouvelles et jamais réécrites ;
- contrôles de sécurité et absence de secrets ;
- limites et éléments non vérifiés ;
- état Git final sans indexation ;
- transmission vers le spécialiste suivant.

Seul l’orchestrateur peut accepter une sortie de phase après revue de ces preuves.

## 10. Fichiers existants modifiés ou supprimés

- Fichiers historiques modifiés : **aucun**.
- Fichiers historiques renommés : **aucun**.
- Fichiers historiques déplacés : **aucun**.
- Fichiers historiques supprimés : **aucun**.
- Fichiers de `application/` modifiés pendant cette mission : **aucun**.

## 11. Limites

- Les nouveaux agents sont des contrats Markdown ; leur bonne application dépend de
  l’orchestrateur qui les active.
- Les matrices métier détaillées restent dans les livrables existants et ne sont pas
  recopiées dans chaque agent.
- Le conflit documentaire historique Laravel/PostgreSQL reste à traiter dans le journal ;
  les agents techniques verrouillent néanmoins la décision actuelle Symfony 7.4/MySQL.
- Cette mission n’installe, ne met à jour et ne teste aucun composant Symfony.

## 12. Prochaine étape recommandée

1. Kevin valide cette nouvelle famille d’agents.
2. L’agent 00 technique lit les rapports existants et vérifie l’état réel de la Phase 0.
3. L’agent 01 produit un audit d’ouverture de la prochaine phase autorisée.
4. L’orchestrateur distribue ensuite une seule mission bornée et s’arrête à sa porte de
   validation.

Message de commit suggéré, non exécuté :

```text
docs: ajouter le système multi-agent d’implémentation SYSTRA
```
