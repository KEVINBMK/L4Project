<div class="cover">

REPUBLIQUE DEMOCRATIQUE DU CONGO

**Université Protestante au Congo**

**Faculté des Sciences Informatiques**

Département : à compléter si nécessaire

&nbsp;

# CONCEPTION ET REALISATION D'UNE APPLICATION WEB DE TRAÇABILITE ADMINISTRATIVE POUR LE SUIVI DES DOCUMENTS, TACHES, VALIDATIONS ET RESPONSABILITES DANS UNE DIRECTION PUBLIQUE

## Cas de la DANTIC du Ministère du Plan à Kinshasa

&nbsp;

**SYSTRA — Système de Traçabilité Administrative**

&nbsp;

Mémoire présenté en vue de l'obtention du diplôme de licence en informatique

Option : Génie Logiciel

&nbsp;

Par : **BITUBISHA MBEMBA Kevin**

Promotion : L4 Informatique

Directeur : à compléter

Encadreur : à compléter

&nbsp;

**Année académique 2025–2026**

&nbsp;

*Version de progression remise à l'encadreur — Introduction générale et Chapitre I allégé, avec premiers éléments de conception informatique.*

</div>

<div class="page-break"></div>

## Mention de version

Ce document constitue une **version de progression** remise à l'encadreur. Il ne représente pas le mémoire final. Il contient l'introduction générale, un chapitre I allégé orienté Sciences Informatiques, et une annexe courte de premiers diagrammes de conception. Le chapitre II (analyse et modélisation complète), le chapitre III (réalisation et résultats) et les captures du prototype seront produits dans les prochaines étapes.

<div class="page-break"></div>

## Table des matières provisoire

1. Introduction générale
   - 0.1. Contexte
   - 0.2. Problématique
   - 0.3. Questions de recherche
   - 0.4. Hypothèses
   - 0.5. Objectifs
   - 0.6. Choix et intérêt du sujet
   - 0.7. Méthodologie
   - 0.8. Délimitation du travail
   - 0.9. Subdivision du travail
2. Chapitre I — Mise en contexte et revue de la littérature orientée système d'information
   - I.1. à I.10.
3. Annexe — Premiers diagrammes de conception
4. Points à compléter avant la version finale

<div class="page-break"></div>

# Introduction générale

## 0.1. Contexte

À la DANTIC, direction du Ministère du Plan à Kinshasa, les documents administratifs suivent un circuit hiérarchique connu : secrétariat, bureaux, agents, chefs de bureau, chefs de division, direction. Ce circuit fonctionne, mais il repose surtout sur le papier, les cahiers, les post-it et la mémoire des personnes.

Le problème n'est donc pas l'absence d'organisation, mais l'absence de **trace structurée** : quand un dossier se perd, quand une validation traîne ou quand un travail est fait par une autre personne que le titulaire officiel, il devient difficile de reconstituer le parcours, de localiser le blocage ou de mesurer le délai.

Ce mémoire porte sur la **conception et la réalisation** d'une application web de traçabilité administrative (SYSTRA), à partir de l'étude de cas de la DANTIC. Le prototype visé sera un MVP centré sur le circuit **note administrative / dossier à valider**.

## 0.2. Problématique

L'information utile au suivi des dossiers est dispersée entre registre, cahier, post-it, appels, messages et fichiers locaux. Il en résulte :

- des documents difficiles à retrouver ;
- des validations lentes ou bloquées, sans localisation précise ;
- des motifs de retour souvent donnés oralement puis perdus ;
- des tâches exécutées hors attribution officielle, sans trace ;
- une incapacité à produire des données de suivi fiables.

Les solutions de type GED, fondées sur la numérisation systématique, ne sont pas adaptées au contexte observé : absence de scanner, budget limité, connectivité instable.

**Problématique :** comment concevoir et réaliser un système informatisé de traçabilité, fondé sur une mémoire numérique minimale d'événements plutôt que sur la numérisation des contenus, pour améliorer le contrôle des processus administratifs dans ce contexte ?

## 0.3. Questions de recherche

**Question principale :** en quoi une application web de traçabilité des documents, des tâches et des validations, fondée sur une mémoire numérique minimale, peut-elle améliorer le contrôle des processus administratifs dans une direction publique à Kinshasa telle que la DANTIC ?

**Questions spécifiques :**

1. Quelles sont les caractéristiques réelles des circuits administratifs de la DANTIC, et où se situent les pertes, retards et blocages ?
2. Quelles données minimales faut-il enregistrer pour reconstituer un parcours documentaire sans numériser le contenu ?
3. Comment représenter la distinction entre responsabilité officielle et responsabilité réelle, ainsi que les validations et leurs motifs ?
4. Quels indicateurs permettent de mesurer l'amélioration du contrôle des processus ?
5. Quelle conception, modélisation et réalisation technique rendent le système faisable dans les contraintes du terrain ?

## 0.4. Hypothèses

**Hypothèse générale :** l'enregistrement systématique des événements administratifs — qui a fait quoi, quand, sur quel document, avec quelle décision et quel motif — sous forme de mémoire numérique minimale, permettrait d'améliorer le contrôle des processus : parcours reconstituables, blocages localisables, retards mesurables, responsabilités réelles visibles.

**Hypothèses secondaires :**

- H1 : la majorité des pertes et blocages se produisent aux étapes non tracées ;
- H2 : un ensemble réduit de métadonnées et d'événements suffit à reconstituer un parcours ;
- H3 : la conservation des motifs de retour peut réduire les rejets répétés.

## 0.5. Objectifs

**Objectif général :** concevoir et réaliser une application web de traçabilité administrative (SYSTRA) pour le suivi des documents, tâches, validations et responsabilités, à partir du cas de la DANTIC.

**Objectifs spécifiques :**

1. analyser les circuits administratifs réels et leurs dysfonctionnements ;
2. identifier les points de perte, de blocage et d'écart entre responsabilités officielles et réelles ;
3. déterminer les données minimales et les événements à tracer ;
4. définir les indicateurs de mesure du contrôle des processus ;
5. concevoir le système : périmètre MVP, modules, règles métier, modélisation des données et des traitements ;
6. réaliser un prototype fonctionnel conforme aux critères Génie Logiciel L4, puis évaluer sa pertinence.

## 0.6. Choix et intérêt du sujet

Ce sujet est informatique avant tout : il porte sur la modélisation des données, des statuts, des transitions, des acteurs, de l'historique et d'une application web. Il répond aussi à un besoin concret observé sur le terrain.

L'intérêt du travail est triple :

- **pratique :** retrouver un dossier, suivre une validation, localiser un blocage ;
- **scientifique :** formaliser une mémoire numérique minimale et la double responsabilité ;
- **académique :** couvrir le cycle complet d'ingénierie logicielle, de l'analyse à un prototype web testable.

## 0.7. Méthodologie

La démarche combine :

- une **étude de cas** de la DANTIC ;
- une **collecte terrain** : observation, entretiens, analyse des traces disponibles *(données chiffrées à compléter après collecte terrain)* ;
- une **analyse et conception** : circuits AS-IS / TO-BE, périmètre MVP, modules, règles métier, MCD, MLD, UML ;
- une **réalisation progressive** : application web Laravel / PostgreSQL / Bootstrap, tests, versionnement GitHub, conteneurisation Docker, déploiement en ligne.

Le prototype est **en cours de conception** ; la réalisation suivra la validation des modèles présentés dans ce document.

## 0.8. Délimitation du travail

- **Espace :** DANTIC du Ministère du Plan à Kinshasa.
- **Temps :** année académique 2025–2026 ; période exacte de collecte *à compléter après collecte terrain*.
- **Objet :** traçabilité des métadonnées et des événements, sans GED, sans signature électronique, sans réorganisation administrative.
- **Prototype :** MVP centré sur le circuit note administrative / dossier à valider.

## 0.9. Subdivision du travail

- **Chapitre I :** contexte, problèmes informatiques, besoin de traçabilité, données minimales, workflow, positionnement de SYSTRA.
- **Chapitre II :** analyse terrain, acteurs, circuits, modules, règles métier, modélisation complète.
- **Chapitre III :** réalisation du prototype, critères L4, démonstration, résultats, discussion et perspectives.

<div class="page-break"></div>

# Chapitre I — Mise en contexte et revue de la littérature orientée système d'information

## I.1. Présentation du cadre d'étude : Ministère du Plan et DANTIC

Le Ministère du Plan est une institution centrale de la République Démocratique du Congo, chargée notamment de la planification du développement national. *(Présentation institutionnelle détaillée à compléter après vérification des textes officiels.)*

La **DANTIC** est une direction de ce ministère. Elle n'est pas un simple service : c'est une direction composée de plusieurs bureaux, dont le Bureau Archives, le Bureau Réseaux et Systèmes, le Bureau Applications et le Bureau Secrétariat. D'autres bureaux peuvent exister ; la liste exacte et les attributions officielles seront *complétées après vérification des textes officiels*.

La chaîne hiérarchique observée est : **agent → chef de bureau → chef de division → directrice → Secrétariat Général**. Le secrétariat constitue la porte d'entrée des documents.

## I.2. Fonctionnement actuel des circuits administratifs observés

Aujourd'hui, un document suit en général le parcours suivant :

1. arrivée au secrétariat ;
2. enregistrement partiel (date, numéro, désignation, destination) ;
3. orientation vers le bureau concerné ;
4. traitement par un agent ;
5. vérification par le chef de bureau ;
6. confirmation ou orientation par le chef de division ;
7. approbation, rejet ou orientation par la directrice ;
8. transmission éventuelle vers le Secrétariat Général.

Les supports utilisés sont hétérogènes : **registre, cahier, post-it, appels, WhatsApp, fichiers locaux**. Aucun de ces supports ne relie un document à ses tâches, à ses validations et à son historique complet.

Le problème principal n'est donc pas l'absence de circuit, mais l'absence de **mémoire exploitable** sur ce circuit.

<div class="img-placeholder" data-h="7">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 7 cm]</div>

**Figure 1 : Extrait anonymisé d'un registre (cahier) administratif.**
Source : auteur, à partir des observations terrain / conception SYSTRA.

<div class="img-placeholder" data-h="6">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 6 cm]</div>

**Figure 2 : Exemple anonymisé de post-it administratif.**
Source : auteur, à partir des observations terrain / conception SYSTRA.

<div class="img-placeholder" data-h="7">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 7 cm]</div>

**Figure 3 : Exemple anonymisé de document administratif en circulation.**
Source : auteur, à partir des observations terrain / conception SYSTRA.

## I.3. Problèmes informatiques identifiés

Les observations à la DANTIC ont permis d'identifier onze problèmes, regroupés par familles.

**Tableau 1 — Problèmes observés (P1 à P11)**

| Code | Problème | Famille |
|---|---|---|
| P1 | Absence d'archivage numérique fiable | Supports et mémoire |
| P2 | Perte possible des documents papier | Traçabilité des parcours |
| P3 | Manque de scanner | Supports et mémoire |
| P4 | Absences intempestives, dossiers en attente sans trace | Responsabilités |
| P5 | Tâches exécutées hors attribution officielle | Responsabilités |
| P6 | Responsabilités réelles difficiles à identifier | Responsabilités |
| P7 | Validations lentes ou bloquées, sans localisation | Traçabilité des parcours |
| P8 | Difficulté à savoir qui a fait quoi, quand, pourquoi | Traçabilité des parcours |
| P9 | Supports dispersés et non reliés | Supports et mémoire |
| P10 | Difficulté du contrôle des processus | Contrôle des processus |
| P11 | Absence de données de suivi structurées | Mesure et indicateurs |

Le problème central est l'**absence de mémoire exploitable** : les circuits existent, mais ils ne produisent pas de données structurées permettant de reconstituer un parcours, de mesurer un délai ou de localiser un blocage.

<div class="img-placeholder" data-h="7">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 7 cm]</div>

**Figure 4 : Schéma du problème actuel — document qui circule sans mémoire exploitable.**
Source : auteur, à partir des observations terrain / conception SYSTRA.

## I.4. Absence de données de suivi structurées

À la DANTIC, les données de suivi ne sont pas toujours collectées de manière structurée. En pratique, on dispose souvent seulement de :

- la date de réception ou de mise en action ;
- la date de remise ou de transmission ;
- parfois une mention orale ou écrite d'un retard ;
- parfois une observation ponctuelle dans un registre ou un post-it.

Les retards sont souvent **connus verbalement**, mais **non mesurés**. Il ne faut donc pas supposer l'existence de statistiques préalables sur les délais, les retours ou les responsabilités réelles.

Conséquence pour SYSTRA : le système ne viendra pas exploiter des données déjà structurées ; il devra **créer la capacité de mesure** en enregistrant les événements du circuit.

## I.5. Besoin d'un système d'information de traçabilité

Un **système d'information** organise l'acquisition, le stockage, le traitement et la diffusion de l'information utile à une organisation. À la DANTIC, cette information existe de façon fragmentée dans les registres, les cahiers et la mémoire des personnes.

SYSTRA doit devenir le support numérique de cette mémoire. Il doit organiser :

- les **données** (documents, tâches, acteurs, bureaux) ;
- les **événements** (réception, affectation, validation, etc.) ;
- les **statuts** et **transitions** ;
- l'**historique** en ajout seul.

Le document papier continue de circuler ; c'est sa **trace numérique** qui devient structurée, consultable et mesurable.

## I.6. Données minimales à tracer

Pour reconstituer un parcours sans numériser le contenu du document, un ensemble réduit de données suffit.

**Tableau 2 — Données minimales du MVP SYSTRA**

| Donnée | Rôle informatique |
|---|---|
| Référence du document | Identifiant unique généré par le système |
| Date de réception | Point de départ du suivi |
| Type de document | Variante de circuit (note, demande, accusé) |
| Provenance | Origine du dossier |
| Destination | Bureau ou niveau cible |
| Bureau concerné | Périmètre de visibilité |
| Responsable officiel | Titulaire de la tâche selon l'attribution |
| Exécutant réel | Personne qui traite effectivement |
| Statut courant | État actuel du document ou de la tâche |
| Décision | Validation, rejet, retour, blocage |
| Motif | Justification obligatoire pour décision négative |
| Historique | Journal infalsifiable de tous les événements |

Ces données alimentent la future base PostgreSQL et les écrans de consultation, de recherche et de tableau de bord.

## I.7. Processus administratif et workflow dans SYSTRA

Un **processus administratif** est une suite d'activités ordonnées. Le **workflow** en est la version informatisée : étapes, acteurs, statuts et règles de passage.

Dans SYSTRA, chaque document et chaque tâche possède un **statut courant**. Tout changement de statut passe par une **transition contrôlée**, enregistrée dans l'historique.

**Tableau 3 — Les neuf événements canoniques**

| N° | Événement | Effet attendu |
|---|---|---|
| 1 | Réception | Le document entre dans le circuit |
| 2 | Mise en action | Le bureau prend le dossier en charge |
| 3 | Affectation | Responsable officiel et exécutant réel désignés |
| 4 | Traitement | Le travail est réalisé |
| 5 | Transmission | Le dossier passe à l'acteur suivant |
| 6 | Validation | Décision favorable à un niveau hiérarchique |
| 7 | Rejet | Décision défavorable, avec motif |
| 8 | Blocage | Arrêt du dossier, avec motif |
| 9 | Clôture | Fin formelle du circuit |

Chaque événement génère une entrée d'historique : auteur, date, statut avant/après, décision et motif.

## I.8. Responsabilité officielle et responsabilité réelle

- **Responsabilité officielle :** personne désignée par les attributions comme titulaire d'une tâche.
- **Responsabilité réelle :** personne qui exécute effectivement la tâche.

Sur le terrain, l'écart entre les deux est fréquent. Exemple : un agent est officiellement responsable, mais un collègue traite le dossier pendant son absence. Aujourd'hui, cet écart n'est pas tracé.

SYSTRA enregistrera les deux champs, avec un motif d'écart facultatif (délégation, absence, appui, urgence). Le système ne sert pas à accuser les personnes : il trace les **processus**, pas pour surveiller individuellement, mais pour rendre visibles les étapes, les délais et les blocages.

## I.9. Positionnement de SYSTRA par rapport aux outils existants

**Tableau 4 — Comparaison des pratiques actuelles et de SYSTRA**

| Outil / pratique | Ce qu'il permet | Ce qu'il ne permet pas | Ce que SYSTRA apporte |
|---|---|---|---|
| Registre papier | Trace d'entrée | Parcours complet, recherche, indicateurs | Historique complet et recherche |
| Post-it | Instruction rapide | Conservation durable, rattachement au dossier | Motifs conservés et datés |
| WhatsApp / appels | Communication immédiate | Preuve structurée, historique | Événements reliés au dossier |
| Excel / Word dispersés | Saisie locale | Vue d'ensemble, cohérence | Base unique et règles communes |
| Application simple de tâches | Liste de travaux | Circuit documentaire, validations hiérarchiques | Workflow administratif complet |
| GED classique | Archivage numérique | Fonctionnement sans scanner, coût faible | Traçabilité des événements sans numérisation |

SYSTRA n'est donc ni une GED, ni un simple gestionnaire de tâches. C'est un **système d'information de traçabilité administrative**.

## I.10. Synthèse du chapitre

Le chapitre I a montré que :

1. la DANTIC dispose d'un circuit administratif réel, mais sans mémoire structurée ;
2. les problèmes observés sont avant tout des problèmes de **données, de traces et de workflow** ;
3. il n'existe pas de statistiques préalables fiables : SYSTRA devra créer la capacité de mesure ;
4. un ensemble réduit de données et de neuf événements suffit à reconstituer un parcours ;
5. la distinction entre responsabilité officielle et responsabilité réelle doit être modélisée ;
6. le chapitre II poursuivra avec l'analyse terrain détaillée, la conception complète et la modélisation (MCD, MLD, UML).

<div class="page-break"></div>

# Annexe — Premiers diagrammes de conception

> Diagrammes provisoires, à valider avec l'encadreur avant intégration définitive au chapitre II.

## Annexe A.1. Schéma du problème actuel

Le schéma ci-dessous résume le constat : le document circule, mais les supports ne produisent pas une mémoire unique.

```mermaid
flowchart LR
  DOC[Document papier] --> SEC[Secrétariat]
  SEC --> REG[Registre / cahier]
  SEC --> BUR[Bureau]
  BUR --> AGT[Agent]
  AGT --> POST[Post-it / oral]
  AGT --> CB[Chef de bureau]
  CB --> CD[Chef de division]
  CD --> DIR[Directrice]
  REG -. trace partielle .-> MEM[Mémoire dispersée]
  POST -. trace volatile .-> MEM
  MEM --> PROB[Perte, blocage, retard non mesurable]
```

<div class="img-placeholder" data-h="7">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 7 cm]</div>

**Figure A1 : Schéma du problème actuel — document qui circule sans mémoire exploitable.**
Source : auteur, conception SYSTRA (version provisoire).

## Annexe A.2. Schéma AS-IS / TO-BE du circuit note administrative

**AS-IS :** chaque étape peut se produire, mais sans trace complète entre les acteurs.

**TO-BE :** chaque étape génère un événement enregistré dans SYSTRA.

```mermaid
flowchart TD
  subgraph ASIS [AS-IS]
    A1[Document reçu] --> A2[Enregistrement partiel]
    A2 --> A3[Traitement agent]
    A3 --> A4[Validation hiérarchique]
    A4 --> A5[Clôture]
    A2 -. rupture .-> AR[Pas de trace complète]
    A3 -. rupture .-> AR
    A4 -. rupture .-> AR
  end

  subgraph TOBE [TO-BE avec SYSTRA]
    B1[Document reçu] --> B2[Enregistrement + référence]
    B2 --> B3[Affectation + traitement]
    B3 --> B4[Transmission + validation]
    B4 --> B5[Clôture]
    B2 --> HIST[Historique à chaque étape]
    B3 --> HIST
    B4 --> HIST
    B5 --> HIST
  end
```

<div class="img-placeholder" data-h="8">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 8 cm]</div>

**Figure A2 : Schéma comparatif AS-IS / TO-BE — circuit note administrative / dossier à valider.**
Source : auteur, conception SYSTRA (version provisoire).

## Annexe A.3. Diagramme de cas d'utilisation provisoire

```mermaid
flowchart LR
  subgraph Acteurs
    SEC[Secrétaire]
    AGT[Agent]
    CB[Chef de bureau]
    CD[Chef de division]
    DIR[Directrice]
    ADM[Administrateur]
  end

  subgraph SYSTRA
    UC1((Se connecter))
    UC2((Enregistrer document))
    UC3((Affecter tâche))
    UC4((Traiter tâche))
    UC5((Transmettre dossier))
    UC6((Valider))
    UC7((Rejeter))
    UC8((Retourner pour correction))
    UC9((Déclarer blocage))
    UC10((Consulter historique))
    UC11((Rechercher document))
    UC12((Consulter tableau de bord))
    UC13((Administrer utilisateurs et référentiels))
    UCH((Historiser l'action))
  end

  SEC --> UC1 & UC2 & UC5 & UC9 & UC10 & UC11 & UC12
  AGT --> UC1 & UC4 & UC5 & UC9 & UC10 & UC11 & UC12
  CB --> UC1 & UC3 & UC5 & UC6 & UC7 & UC8 & UC9 & UC10 & UC12
  CD --> UC1 & UC3 & UC5 & UC6 & UC7 & UC8 & UC9 & UC10 & UC12
  DIR --> UC1 & UC3 & UC6 & UC7 & UC8 & UC9 & UC10 & UC11 & UC12
  ADM --> UC1 & UC13

  UC2 & UC3 & UC4 & UC5 & UC6 & UC7 & UC8 & UC9 -. include .-> UCH
```

<div class="img-placeholder" data-h="8">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 8 cm]</div>

**Figure A3 : Diagramme de cas d'utilisation provisoire du MVP SYSTRA.**
Source : auteur, conception SYSTRA (version provisoire).

## Annexe A.4. Diagramme d'activité provisoire

```mermaid
flowchart TD
  START([Document reçu]) --> ENR[Enregistrement]
  ENR -->|historique| MEA[Mise en action]
  MEA -->|historique| AFF[Affectation]
  AFF -->|historique| TRT[Traitement]
  TRT -->|historique| TRS[Transmission]
  TRS -->|historique| ATT[Demande de validation]
  ATT --> DEC{Décision}
  DEC -->|Validation| VAL[Validé]
  DEC -->|Retour| RET[Retour pour correction]
  DEC -->|Rejet| REJ[Rejeté]
  DEC -->|Blocage| BLQ[Bloqué]
  RET --> TRT
  VAL --> CLO[Clôture]
  REJ --> CLO
  BLQ -. reprise .-> TRT
  CLO -->|historique| FIN([Parcours reconstituable])
```

<div class="img-placeholder" data-h="8">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 8 cm]</div>

**Figure A4 : Diagramme d'activité provisoire — circuit note administrative / dossier à valider.**
Source : auteur, conception SYSTRA (version provisoire).

<div class="page-break"></div>

# Points à compléter avant la version finale

| Élément | Statut |
|---|---|
| Textes officiels exacts de la DANTIC | À compléter après vérification des textes officiels |
| Nom du directeur de mémoire | À compléter |
| Nom de l'encadreur | À compléter |
| Période réelle de collecte terrain | À compléter après collecte terrain |
| Images anonymisées du registre, post-it et document | À insérer après collecte terrain |
| Données chiffrées de baseline (volumes, délais, retours) | À compléter après collecte terrain |
| Diagrammes définitifs (MCD, MLD, séquence, classes) | À valider avec l'encadreur puis finaliser |
| Captures du prototype | À produire après réalisation |
| Chapitre II complet (analyse et modélisation) | En cours |
| Chapitre III (réalisation, tests, déploiement, résultats) | À produire après réalisation du prototype |

&nbsp;

*— Fin de la version de progression —*
