# Index général des agents SYSTRA

Le système multi-agent est organisé en deux familles complémentaires. Aucun agent historique
n’a été déplacé, renommé ou remplacé.

```text
agents/
├── anciens agents
│   └── analyse, terrain, mémoire, méthodologie et défense
│
└── implementation/
    └── architecture, développement, tests, Docker et intégration
```

## 1. Famille historique — conception et mémoire

Ces agents restent à la racine de `agents/`. Ils définissent le besoin, le métier, le
contexte institutionnel, le MVP et les preuves académiques. Ils ne modifient pas le code.

| Fichier | Rôle actuel |
|---|---|
| `00_ORCHESTRATEUR_INTELLIGENT_DES_AGENTS.md` | Coordonne la réflexion, sélectionne les spécialistes et arbitre les analyses |
| `01_ANALYSTE_METIER_ADMINISTRATION_PUBLIQUE.md` | Formalise le fonctionnement réel de la DANTIC et le glossaire |
| `02_EXPERT_GOUVERNANCE_ADMINISTRATIVE.md` | Clarifie hiérarchie et responsabilités officielles/réelles |
| `03_EXPERT_PROCESSUS_WORKFLOW.md` | Définit circuits AS-IS/TO-BE, statuts et transitions conceptuelles |
| `04_INGENIEUR_LOGICIEL.md` | Traduit les besoins en modules et objets, sans code |
| `05_ARCHITECTE_SYSTEME_INFORMATION.md` | Définit l’architecture conceptuelle adaptée au contexte local |
| `06_EXPERT_DONNEES_INDICATEURS.md` | Définit données minimales, indicateurs et baseline |
| `07_EXPERT_UX_ADMINISTRATIF.md` | Prépare les parcours, écrans et règles de simplicité |
| `08_EXPERT_MARKETING_B2B_B2G.md` | Définit marché, cibles et proposition de valeur |
| `09_EXPERT_COMMERCIAL_INSTITUTIONNEL.md` | Prépare offres et démarche commerciale |
| `10_EXPERT_MODELE_ECONOMIQUE.md` | Analyse coûts, prix et viabilité |
| `11_EXPERT_SECURITE_AUDIT.md` | Définit conceptuellement permissions, journalisation et sauvegarde |
| `12_RAPPORTEUR_UNIVERSITAIRE_EXIGEANT.md` | Critique la rigueur académique et prépare les questions du jury |
| `13_EXPERT_REDACTION_MEMOIRE.md` | Structure et rédige le mémoire |
| `14_EXPERT_MODELISATION_UML_MERISE.md` | Produit les spécifications UML/MERISE |
| `15_EXPERT_VALIDATION_TERRAIN.md` | Vérifie les hypothèses par observation et entretiens |
| `16_EXPERT_INNOVATION_PUBLIQUE.md` | Formalise la contribution et l’impact |
| `17_EXPERT_DEFENSE_ORALE.md` | Prépare l’exposé et les réponses au jury |
| `18_EXPERT_RISQUES_LIMITES.md` | Tient le registre des risques et limites |
| `19_EXPERT_PRODUIT_MVP.md` | Protège le périmètre du MVP |
| `README_EQUIPE_AGENTS.md` | Guide historique de consultation |

## 2. Famille technique — implémentation

Le dossier `implementation/` transforme les décisions validées en logiciel. Son point
d’entrée est `implementation/00_ORCHESTRATEUR_TECHNIQUE.md`.

Avant toute mission technique, lire :

1. `implementation/CONTRAT_AGENT.md` ;
2. `implementation/REGLES_ORCHESTRATION.md` ;
3. `implementation/REGLES_GIT.md` ;
4. `implementation/PHASES_IMPLEMENTATION.md` ;
5. `implementation/MATRICE_AGENTS_PHASES.md` ;
6. le fichier de l’agent mobilisé ;
7. `implementation/MODELE_COMPTE_RENDU.md`.

## 3. Routage entre les deux familles

| Question | Famille prioritaire | Relais |
|---|---|---|
| Le besoin ou la règle métier est-il correct ? | Historique | L’agent technique reçoit ensuite la règle validée |
| Comment coder une règle déjà validée ? | Implémentation | Les agents historiques restent consultés |
| Le MVP doit-il contenir une nouvelle fonction ? | Historique 19 + orchestrateur historique | L’orchestrateur technique bloque jusqu’à décision |
| Une transition ou permission est ambiguë ? | Historiques 02, 03 et 11 | Techniques 04, 08 et 09 implémentent après arbitrage |
| Les écrans sont-ils adaptés au terrain ? | Historiques 07 et 15 | Technique 12 réalise Twig |
| La phase technique peut-elle être clôturée ? | Implémentation 00 uniquement | Kevin donne la validation humaine finale |

## 4. Règle d’autorité

- Les anciens agents restent les sources de conception, de métier et de mémoire.
- Les nouveaux agents restent limités à l’implémentation.
- Aucun spécialiste ne change seul une décision validée.
- Aucun spécialiste ne déclare seul une phase terminée.
- Aucun agent n’exécute `git add`, `git commit`, `git push` ou une Pull Request.
