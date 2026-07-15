# Contrôle qualité — Début de mémoire SYSTRA

> Validation interne réalisée à partir des agents 00 (Orchestrateur), 12 (Rapporteur universitaire), 13 (Rédaction mémoire), 14 (Modélisation), 04 (Ingénieur logiciel) et 19 (Expert MVP).
> Document contrôlé : `DEBUT_MEMOIRE_SYSTRA_INTRO_CHAPITRE1.md`

## 1. Le document ressemble-t-il à un mémoire et non à un rapport ?

**Verdict : OUI, avec réserves mineures.**

| Critère | Statut | Commentaire |
|---|---|---|
| Absence de page « version de progression » | OK | Supprimée |
| Ton mémoire vs rapport | OK | Paragraphes narratifs, pas de listes administratives longues |
| Structure académique | OK | Introduction + Chapitre I + synthèse |
| Réserve | Mineure | Compléter noms directeur/encadreur avant impression finale |

## 2. La problématique contient-elle seulement 1 ou 2 questions ?

**Verdict : OUI.**

- 1 question principale (conception et réalisation de l'application web de traçabilité)
- 1 question secondaire (données minimales sans numérisation complète)
- Les 5 anciennes questions spécifiques ont été retirées du corps principal et reformulées en objectifs spécifiques.

## 3. Le texte est-il compréhensible pour un non-informaticien ?

**Verdict : OUI.**

- Les notions de statut, historique, rôle et transition sont expliquées avec des exemples concrets (section I.4).
- Le tableau des supports actuels (I.5) évite le jargon.
- Réserve : vérifier avec un lecteur non informaticien la section I.9 (choix de conception).

## 4. La partie littérature est-elle réduite ?

**Verdict : OUI.**

- Pas de longue revue théorique.
- Pas de définitions encyclopédiques de SI, GED ou workflow.
- Le chapitre I reste ancré sur le terrain et sur SYSTRA.

## 5. Les notions informatiques sont-elles reliées à SYSTRA ?

**Verdict : OUI.**

- Données minimales → PostgreSQL et écrans du prototype (I.7)
- Statuts, transitions, historique → conception MVP (I.4, I.9)
- Rôles et permissions → cas d'utilisation (I.9.1)
- Cohérence MVP confirmée par l'agent 19 : circuit note/dossier à valider, pas de GED, pas de promesse de prototype terminé.

## 6. Les diagrammes sont-ils réellement insérés comme images ?

**Verdict : OUI.**

| Diagramme | Fichier image | Inséré dans le document |
|---|---|---|
| Problème actuel | `diagrammes/probleme_actuel.png` | Figure 3 — section I.3 |
| AS-IS / TO-BE | `diagrammes/as_is_to_be.png` | Figure 4 — section I.5 |
| Cas d'utilisation | `diagrammes/cas_utilisation.png` | Figure 5 — section I.9.1 |
| Activité circuit | `diagrammes/activite_circuit_reference.png` | Figure 6 — section I.9.2 |

- Codes Mermaid conservés dans `diagrammes/*.mmd` (hors corps du mémoire).
- Aucun bloc Mermaid visible dans le PDF final.

## 7. Le document évite-t-il les formulations trop génériques ?

**Verdict : OUI, en grande partie.**

- Le texte s'appuie sur des observations terrain (registre, post-it, circuit hiérarchique).
- Formulations personnelles présentes (« ce que j'ai constaté », « ce que j'appelle »).
- Réserve rapporteur (agent 12) : renforcer encore la baseline chiffrée quand la collecte terrain sera faite.

## 8. Les informations non vérifiées sont-elles clairement indiquées ?

**Verdict : OUI.**

- Attributions officielles DANTIC : *à compléter après vérification des textes officiels*
- Données chiffrées terrain : *à compléter après collecte terrain*
- Photos registre/post-it : espaces réservés avec mention d'anonymisation
- Directeur / encadreur : à compléter

## 9. Le document reste-t-il conforme à une Faculté des Sciences Informatiques ?

**Verdict : OUI.**

- Problème formulé comme problème de SI (données, statuts, workflow, historique, rôles).
- Premiers diagrammes UML (cas d'utilisation, activité).
- Objectif de prototype L4 explicite.
- Pas de dérive purement littéraire ou administrative.

## 10. Passages à améliorer avant impression

| Priorité | Passage | Action recommandée |
|---|---|---|
| Haute | Page de garde | Compléter directeur et encadreur |
| Haute | Figures 1 et 2 | Insérer photos anonymisées du terrain |
| Moyenne | Section I.1 | Compléter textes officiels du Ministère et de la DANTIC |
| Moyenne | Section 0.6 | Ajouter période et méthode de collecte après terrain |
| Basse | Diagrammes | Valider avec l'encadreur puis affiner pour le chapitre II |
| Basse | Bibliographie | Ajouter références théoriques au chapitre II (*référence à compléter*) |

## Synthèse des agents

| Agent | Avis |
|---|---|
| 00 Orchestrateur | Document prêt pour remise encadreur ; enchaîner chapitre II après retours |
| 12 Rapporteur | Accepté avec réserves : étude de cas assumée, baseline à venir |
| 13 Rédaction | Ton plus naturel ; éviter de rallonger inutilement au chapitre II |
| 14 Modélisation | Diagrammes provisoires suffisants pour ce stade ; MCD/MLD au chapitre II |
| 04 Ingénieur logiciel | Orientation SI respectée |
| 19 Expert MVP | Cohérent avec le MVP prévu ; ne pas annoncer le prototype comme terminé |

**Décision finale :** le document peut être remis à l'encadreur après complément des noms sur la page de garde.
