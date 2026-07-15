# Livrables de réflexion — Projet SYSTRA

Titre officiel du projet (Décision n°8) : **« Conception et réalisation d'une application web de traçabilité administrative pour le suivi des documents, tâches, validations et responsabilités dans une direction publique : cas de la DANTIC du Ministère du Plan à Kinshasa. »**

## Objectif du dossier

Ce dossier rassemble les **livrables produits phase par phase** pendant la réflexion, l'analyse et la conception du projet SYSTRA. Chaque fichier est le résultat consolidé d'une phase : il est produit sous la conduite de l'orchestrateur intelligent (`agents/00_ORCHESTRATEUR_INTELLIGENT_DES_AGENTS.md`), avec les agents spécialistes concernés, puis validé avant de passer à la phase suivante.

Aucun livrable ne contient de code : uniquement de la réflexion, de l'analyse, de la stratégie et de la préparation.

## Liste des livrables prévus

| Fichier | Phase | Agents principaux | Statut |
|---|---|---|---|
| `00_ALIGNEMENT_CRITERES_L4.md` | Transversal — conformité aux critères FASI | 12 Rapporteur, 19 MVP, 04 Ingénieur logiciel, 05 Architecte | **Terminé** — D-A à D-F toutes actées (Décisions n°7, n°8 et n°9) |
| `01_CADRAGE_DU_PROBLEME.md` | Cadrage du problème | Orchestrateur, 01 Analyste métier, 12 Rapporteur, 13 Rédaction | Produit |
| `02_ANALYSE_TERRAIN.md` | Analyse terrain | 15 Validation terrain, 01 Analyste métier, 06 Données | Produit (collecte terrain à exécuter) |
| `03_ACTEURS_RESPONSABILITES.md` | Acteurs et responsabilités | 02 Gouvernance, 01 Analyste métier, 03 Processus, 15 Terrain | Produit (vérifications terrain en attente) |
| `04_CIRCUITS_ADMINISTRATIFS.md` | Circuits administratifs | 03 Processus, 01 Analyste métier, 02 Gouvernance, 06 Données, 15 Terrain | Produit (vérifications terrain en attente) |
| `05_PROPOSITION_VALEUR.md` | Proposition de valeur | 16 Innovation, 08 Marketing, 09 Commercial, 10 Modèle économique, 19 MVP, 06 Données | Produit |
| `06_MARCHE_CLIENTS.md` | Marché et clients | 08 Marketing, 09 Commercial, 10 Modèle économique | À produire |
| `07_PERIMETRE_MVP.md` | Périmètre du MVP (phase prioritaire, conformité L4) | 19 Produit MVP, 04 Ingénieur logiciel, 05 Architecte, 06 Données, 12 Rapporteur | **Produit** — Décision n°9 ; décisions techniques D-C à D-F actées |
| `08_MODULES_FONCTIONNELS.md` | Modules fonctionnels détaillés | 04 Ingénieur logiciel, 19 MVP, 05 Architecte, 06 Données, 12 Rapporteur | **Produit** — Décision n°10 ; 20 MF + 12 MT détaillés |
| `09_DONNEES_MINIMALES.md` | Données minimales | 06 Données, 04 Ingénieur logiciel, 05 Architecte, 14 UML/Merise, 19 MVP, 12 Rapporteur | **Produit** — Décision n°11 ; 14 entités, dictionnaires, MCD/MLD préparés |
| `10_INDICATEURS.md` | Indicateurs | 06 Données, 02 Gouvernance | À produire |
| `11_RISQUES_LIMITES.md` | Risques et limites | 18 Risques, 11 Sécurité, 15 Terrain | À produire |
| `12_ARCHITECTURE_CONCEPTUELLE.md` | Architecture conceptuelle | 05 Architecte SI, 04 Ingénieur logiciel | À produire |
| `13_MODELISATION.md` | Modélisation MCD/MLD/UML | 14 UML/Merise, 04 Ingénieur logiciel, 05 Architecte, 06 Données, 19 MVP, 12 Rapporteur | **Produit** — Décision n°12 ; MCD 15 entités, MLD 16 tables, 4 diagrammes UML (sources Mermaid/dbdiagram) |
| `14_PLAN_MEMOIRE.md` | Plan du mémoire | 13 Rédaction, 12 Rapporteur | À produire |
| `15_PREPARATION_DEFENSE.md` | Préparation de la défense | 17 Défense orale, 12 Rapporteur | À produire |

## Règles de production

1. **Ordre** : les livrables se produisent dans l'ordre de la numérotation ; un livrable peut être révisé plus tard, mais la révision est enregistrée dans `JOURNAL_DECISIONS.md`.
2. **Sources** : chaque livrable s'appuie sur les fichiers de `contexte/` et sur les livrables précédents ; les hypothèses non vérifiées sur le terrain sont marquées « à vérifier ».
3. **Validation** : un livrable est terminé quand il satisfait les critères de fin de phase définis dans `agents/00_ORCHESTRATEUR_INTELLIGENT_DES_AGENTS.md` et qu'il a résisté à la critique du Rapporteur (agent 12) lorsque c'est pertinent.
4. **Cohérence** : le vocabulaire utilisé est celui de `contexte/GLOSSAIRE_ADMINISTRATIF.md` ; toute décision structurante est reportée dans `JOURNAL_DECISIONS.md`.
5. **Double finalité** : chaque livrable doit servir à la fois le mémoire académique et le futur produit réel.
