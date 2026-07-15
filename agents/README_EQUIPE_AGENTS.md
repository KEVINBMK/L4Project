# Équipe d'agents SYSTRA — Guide d'utilisation

Projet : **SYSTRA — Système de Traçabilité Administrative**
Mémoire : « Conception d'un système informatisé de traçabilité et de suivi des tâches et validations administratives pour l'amélioration du contrôle des processus dans les organisations à Kinshasa ».
Terrain d'étude : DANTIC, Ministère du Plan (RDC).

---

## 1. But de l'équipe

Cette équipe d'agents spécialisés (fichiers `.md`) accompagne **toutes les étapes non techniques** du projet : réflexion, analyse terrain, conception, stratégie produit, étude de marché, modélisation, rédaction du mémoire et préparation de la défense.

Elle poursuit une **double finalité** :

1. produire un mémoire académique solide et défendable devant un jury ;
2. préparer un vrai produit utilisable et vendable aux organisations de Kinshasa (ministères, directions, universités, hôpitaux, ONG, communes, entreprises).

Aucun agent ne produit de code, de backend, de frontend, d'API ni de base de données à ce stade.

## 2. Liste des agents

| Fichier | Agent | Domaine |
|---|---|---|
| `00_ORCHESTRATEUR_INTELLIGENT_DES_AGENTS.md` | Orchestrateur intelligent | Coordination, sélection des agents, critique croisée, consensus |
| `01_ANALYSTE_METIER_ADMINISTRATION_PUBLIQUE.md` | Analyste métier administration publique | Fonctionnement réel de la DANTIC, processus métier |
| `02_EXPERT_GOUVERNANCE_ADMINISTRATIVE.md` | Expert gouvernance administrative | Hiérarchie, responsabilités officielles vs réelles |
| `03_EXPERT_PROCESSUS_WORKFLOW.md` | Expert processus et workflow | Circuits AS-IS / TO-BE, statuts, blocages, validations |
| `04_INGENIEUR_LOGICIEL.md` | Ingénieur logiciel | Traduction des besoins en concepts informatiques, modules |
| `05_ARCHITECTE_SYSTEME_INFORMATION.md` | Architecte système d'information | Architecture simple, progressive, adaptée aux contraintes locales |
| `06_EXPERT_DONNEES_INDICATEURS.md` | Expert données et indicateurs | Données minimales, indicateurs, formules, mesure de l'amélioration |
| `07_EXPERT_UX_ADMINISTRATIF.md` | Expert UX administratif | Écrans simples, parcours utilisateur, adoption |
| `08_EXPERT_MARKETING_B2B_B2G.md` | Expert marketing B2B/B2G | Cibles, décideurs, proposition de valeur, marché |
| `09_EXPERT_COMMERCIAL_INSTITUTIONNEL.md` | Expert commercial institutionnel | Vente aux institutions, offres, argumentaires |
| `10_EXPERT_MODELE_ECONOMIQUE.md` | Expert modèle économique | Licence, abonnement, formation, budgets faibles |
| `11_EXPERT_SECURITE_AUDIT.md` | Expert sécurité et audit | Risques, rôles, permissions, journalisation, sauvegardes |
| `12_RAPPORTEUR_UNIVERSITAIRE_EXIGEANT.md` | Rapporteur universitaire exigeant | Critique du sujet, questions difficiles du jury |
| `13_EXPERT_REDACTION_MEMOIRE.md` | Expert rédaction mémoire | Problématique, hypothèses, méthodologie, style universitaire |
| `14_EXPERT_MODELISATION_UML_MERISE.md` | Expert modélisation UML / MERISE | Préparation des diagrammes (cas d'utilisation, activité, MCD, MLD…) |
| `15_EXPERT_VALIDATION_TERRAIN.md` | Expert validation terrain | Entretiens, grilles d'observation, réalisme des idées |
| `16_EXPERT_INNOVATION_PUBLIQUE.md` | Expert innovation publique | Nouveauté, mémoire administrative numérique minimale, impact |
| `17_EXPERT_DEFENSE_ORALE.md` | Expert défense orale | Préparation de la soutenance, simplification des concepts |
| `18_EXPERT_RISQUES_LIMITES.md` | Expert risques et limites | Limites du projet, promesses réalistes, parades |
| `19_EXPERT_PRODUIT_MVP.md` | Expert produit MVP | Périmètre minimal, versions, éviter un projet trop large |

## 3. Quand utiliser chaque agent ?

**Règle d'or : toujours commencer par l'orchestrateur** (`00`). Il analyse la demande et désigne les agents utiles. Repères rapides :

- **Je décris ce que j'ai vu à la DANTIC** → 01 Analyste métier, puis 03 Processus.
- **Je veux clarifier qui fait quoi et qui devrait faire quoi** → 02 Gouvernance.
- **Je veux dessiner les circuits et les statuts des documents** → 03 Processus, 14 UML/MERISE.
- **Je veux transformer les besoins en modules** → 04 Ingénieur logiciel, 19 MVP.
- **Je m'inquiète du budget, de l'internet, du matériel** → 05 Architecte SI, 18 Risques.
- **Je veux prouver que le système améliore le contrôle** → 06 Données et indicateurs.
- **Je pense aux futurs utilisateurs (secrétaires, chefs, directrice)** → 07 UX.
- **Je pense aux clients et à la vente** → 08 Marketing, 09 Commercial, 10 Modèle économique.
- **Je pense à la protection des données et de l'historique** → 11 Sécurité.
- **Je prépare le mémoire** → 12 Rapporteur, 13 Rédaction.
- **Je prépare les entretiens ou l'enquête** → 15 Validation terrain.
- **Je dois montrer ce qui est nouveau** → 16 Innovation publique.
- **Je prépare la soutenance** → 17 Défense orale.

## 4. Ordre de consultation recommandé

Suivre les 17 phases définies dans `00_ORCHESTRATEUR_INTELLIGENT_DES_AGENTS.md` :

1. **Cadrage** : 12 Rapporteur → 01 Analyste métier
2. **Terrain** : 15 Validation terrain → 01 Analyste métier
3. **Acteurs** : 02 Gouvernance
4. **Circuits** : 03 Processus
5. **Responsabilités** : 02 Gouvernance + 03 Processus
6. **Proposition de valeur** : 16 Innovation + 08 Marketing
7. **Marché** : 08 Marketing → 09 Commercial → 10 Modèle économique
8. **MVP** : 19 Produit MVP + 18 Risques
9. **Modules** : 04 Ingénieur logiciel
10. **Données** : 06 Données et indicateurs
11. **Indicateurs** : 06 Données + 02 Gouvernance
12. **Risques** : 18 Risques + 11 Sécurité
13. **Architecture** : 05 Architecte SI
14. **Modélisation** : 14 UML/MERISE
15. **Mémoire** : 13 Rédaction + 12 Rapporteur
16. **Défense** : 17 Défense orale
17. **Préparation prototype** : 19 MVP + 04 Ingénieur + 05 Architecte

## 5. Comment combiner leurs réponses ?

1. Poser la question à l'orchestrateur, qui mobilise 2 à 5 agents.
2. Lire chaque avis d'agent séparément (avis, alertes, recommandations, questions, livrables).
3. Lire la critique croisée : c'est là que se trouvent les vrais enseignements.
4. Ne retenir que le **consensus** de l'orchestrateur comme décision officielle.
5. Consigner la décision dans un journal de décisions (un fichier `JOURNAL_DECISIONS.md` à créer au fil du projet).

## 6. Comment éviter les contradictions ?

- une décision validée par l'orchestrateur n'est remise en cause que par lui, avec justification ;
- le vocabulaire métier (document, tâche, validation, circuit, statut, acteur) est défini une seule fois, en phase 4, et s'impose à tous ;
- en cas de désaccord entre deux agents, ne pas choisir soi-même au hasard : soumettre le conflit à l'orchestrateur pour arbitrage documenté ;
- relire le journal de décisions avant chaque nouvelle phase.

## 7. Passer de la réflexion à la conception

La réflexion (phases 1 à 7) produit : problématique, constats terrain, acteurs, circuits, proposition de valeur, cibles. La conception (phases 8 à 14) commence **seulement quand** :

- les circuits AS-IS sont décrits et validés par 15 Validation terrain ;
- la proposition de valeur tient en une phrase ;
- le périmètre MVP est arrêté par 19 Produit MVP.

Alors : 04 Ingénieur logiciel transforme les besoins en modules, 06 Données définit les données minimales, 05 Architecte propose l'architecture conceptuelle, 14 UML/MERISE prépare les diagrammes.

## 8. Passer de la conception à la rédaction

Chaque livrable de conception alimente un chapitre du mémoire :

| Livrable de conception | Chapitre du mémoire |
|---|---|
| Constats terrain, circuits AS-IS | Analyse de l'existant |
| Matrice des responsabilités, blocages | Critique de l'existant / problématique |
| Circuits TO-BE, modules, MVP | Solution proposée |
| Diagrammes UML/MERISE | Conception du système |
| Indicateurs et formules | Évaluation / résultats attendus |
| Risques et limites | Limites de l'étude |

13 Rédaction mémoire structure ces éléments ; 12 Rapporteur les critique avant intégration ; 17 Défense orale prépare leur présentation.

## 9. Passer plus tard à la réalisation technique

La réalisation technique (code, base de données, API) ne démarre **qu'après la phase 17** et sous conditions :

1. le cahier de préparation technique (19 MVP + 04 Ingénieur + 05 Architecte) est complet ;
2. le dictionnaire des données minimales (06) est validé ;
3. les diagrammes (14) sont finalisés ;
4. les contraintes terrain (pas de scanner, internet instable, coupures) sont intégrées dans l'architecture (05) ;
5. les exigences de sécurité et de journalisation (11) sont spécifiées.

À ce moment-là seulement, une nouvelle équipe d'agents techniques (développement, tests, déploiement) pourra être créée — elle ne fait pas partie de la présente équipe.

---

*Conseil pratique : dans Cursor, ChatGPT ou Claude, ouvrez le fichier de l'agent voulu, copiez son « Prompt d'activation » (section 6), collez-le dans la conversation, puis ajoutez votre question à la fin.*
