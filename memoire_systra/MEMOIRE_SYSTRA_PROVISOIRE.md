<div class="cover">

REPUBLIQUE DEMOCRATIQUE DU CONGO

**[UNIVERSITE : à compléter]**

**[FACULTE / FASI : à compléter]**

**Département : [à compléter]**

&nbsp;

&nbsp;

# CONCEPTION ET REALISATION D'UNE APPLICATION WEB DE TRAÇABILITE ADMINISTRATIVE POUR LE SUIVI DES DOCUMENTS, TACHES, VALIDATIONS ET RESPONSABILITES DANS UNE DIRECTION PUBLIQUE

## Cas de la DANTIC du Ministère du Plan à Kinshasa

&nbsp;

**SYSTRA — Système de Traçabilité Administrative**

&nbsp;

&nbsp;

Mémoire présenté et défendu en vue de l'obtention du diplôme de licence en informatique

Option : Génie Logiciel

&nbsp;

Par : **[Nom et post-nom de l'étudiant : à compléter]**

Directeur : **[Nom du directeur : à compléter]**

Encadreur : **[Nom de l'encadreur : à compléter]**

&nbsp;

**Année académique 2025–2026**

*— Version provisoire de travail — les figures, captures et données terrain seront insérées ultérieurement —*

</div>

<div class="page-break"></div>

## Dédicace

À ma mère,

qui m'a soutenu émotionnellement tout au long de ce parcours. Grâce à elle, j'ai pu tenir bon face à l'envie d'abandonner mes études.

À mon père,

qui m'a toujours soutenu financièrement et qui a rendu possible la poursuite de ma formation.

À mon encadreur et à mon directeur de mémoire,

pour leurs orientations, leur disponibilité et le soutien qu'ils m'ont accordé dans la conduite de ce travail.

À toutes ces personnes, je dédie ce mémoire.

<div class="page-break"></div>

## Remerciements

Au terme de ce travail, nous tenons à exprimer notre gratitude à toutes les personnes qui ont contribué, de près ou de loin, à sa réalisation.

Nos remerciements s'adressent d'abord à notre directeur de mémoire, **[nom à compléter]**, et à notre encadreur, **[nom à compléter]**, pour leur disponibilité, leurs orientations et leurs remarques exigeantes qui ont permis de structurer cette recherche.

Nous remercions également les autorités et le personnel du **Ministère du Plan**, et particulièrement la direction et les agents de la **DANTIC**, pour leur accueil et pour les informations qu'ils ont bien voulu partager sur le fonctionnement réel de leurs circuits administratifs. Sans leur collaboration, l'ancrage de ce travail dans la réalité du terrain n'aurait pas été possible.

Nous exprimons enfin notre reconnaissance à notre famille et à nos proches pour leur soutien constant tout au long de notre parcours académique.

*(Section à compléter et personnaliser par l'auteur.)*

<div class="page-break"></div>

## Résumé

Dans de nombreuses organisations publiques de Kinshasa, les documents administratifs circulent selon des circuits hiérarchiques bien établis, mais sans laisser de trace exploitable : les supports sont dispersés (papier, cahiers, post-it, appels, messages, fichiers locaux), l'enregistrement est irrégulier et les motifs des décisions sont rarement conservés. Lorsqu'un document se perd ou qu'une validation traîne, personne ne peut reconstituer son parcours ni localiser le blocage. L'étude du cas de la DANTIC, direction du Ministère du Plan, a confirmé ce constat et révélé une difficulté supplémentaire : il n'existe aucune donnée de suivi structurée permettant de mesurer les délais, les retours ou les responsabilités réelles.

Ce mémoire propose la conception et la réalisation de **SYSTRA**, une application web de traçabilité administrative fondée sur une **mémoire numérique minimale** : plutôt que de numériser les contenus des documents — ce que le contexte local ne permet pas (absence de scanner, budget limité, connectivité instable) — le système enregistre les **métadonnées** et les **événements** du circuit (réception, mise en action, affectation, traitement, transmission, validation, rejet, blocage, clôture), avec leur auteur, leur date et leur motif. Cette mémoire, constituée en ajout seul, permet de reconstituer intégralement le parcours de chaque dossier, de distinguer la **responsabilité officielle** de la **responsabilité réelle**, de localiser les blocages et de produire des indicateurs simples pour la direction.

La démarche suivie articule une analyse de terrain, la formalisation des circuits administratifs existants et améliorés (AS-IS / TO-BE), la spécification d'un prototype MVP conforme aux critères Génie Logiciel de quatrième année, la modélisation des données et des traitements (MCD, MLD, UML) et la réalisation d'une application web (Laravel, PostgreSQL, Bootstrap) déployée en ligne et installable localement via Docker.

**Mots-clés :** traçabilité administrative, mémoire numérique minimale, suivi des documents, workflow, responsabilité officielle et réelle, application web, administration publique, Kinshasa.

<div class="page-break"></div>

## Abstract

In many public organizations in Kinshasa, administrative documents follow well-established hierarchical circuits, but leave almost no usable trace: information is scattered across paper, notebooks, sticky notes, phone calls, messages and local files; registration is irregular and the reasons behind decisions are rarely kept. When a document is lost or a validation stalls, nobody can reconstruct its path or locate the bottleneck. The case study of the DANTIC, a directorate of the Ministry of Planning, confirmed this situation and revealed an additional difficulty: no structured monitoring data exists that would allow delays, corrections or actual responsibilities to be measured.

This thesis proposes the design and implementation of **SYSTRA**, a web application for administrative traceability based on a **minimal digital memory**: instead of digitizing document contents — which the local context does not allow (no scanner, limited budget, unstable connectivity) — the system records the **metadata** and **events** of the circuit (reception, activation, assignment, processing, transmission, validation, rejection, blockage, closure), together with their author, date and reason. This append-only memory makes it possible to fully reconstruct the path of each file, to distinguish **official responsibility** from **actual responsibility**, to locate bottlenecks and to produce simple indicators for management.

The approach combines field analysis, the formalization of existing and improved administrative circuits (AS-IS / TO-BE), the specification of an MVP prototype compliant with fourth-year Software Engineering criteria, data and process modeling (ERD, relational model, UML) and the implementation of a web application (Laravel, PostgreSQL, Bootstrap) deployed online and installable locally with Docker.

**Keywords:** administrative traceability, minimal digital memory, document tracking, workflow, official and actual responsibility, web application, public administration, Kinshasa.

<div class="page-break"></div>

## Liste des sigles et abréviations

| Sigle | Signification |
|---|---|
| API | Application Programming Interface (interface de programmation) |
| AS-IS / TO-BE | État existant / état cible d'un processus |
| CRUD | Create, Read, Update, Delete (créer, lire, modifier, supprimer) |
| CSS | Cascading Style Sheets |
| DANTIC | Direction [intitulé exact à confirmer sur les textes officiels] du Ministère du Plan |
| GED | Gestion Électronique de Documents |
| HTML | HyperText Markup Language |
| HTTP | HyperText Transfer Protocol |
| JSON | JavaScript Object Notation |
| JWT | JSON Web Token |
| L4 | Quatrième année de licence |
| MCD | Modèle Conceptuel de Données (Merise) |
| MLD | Modèle Logique de Données (Merise) |
| MVC | Modèle-Vue-Contrôleur (architecture logicielle) |
| MVP | Minimum Viable Product (produit minimum viable) |
| ONG | Organisation Non Gouvernementale |
| PHP | PHP: Hypertext Preprocessor (langage de programmation) |
| POO | Programmation Orientée Objet |
| RDC | République Démocratique du Congo |
| REST | Representational State Transfer (style d'architecture d'API) |
| SGBD | Système de Gestion de Base de Données |
| SI | Système d'Information |
| SQL | Structured Query Language |
| SYSTRA | Système de Traçabilité Administrative |
| UML | Unified Modeling Language |

<div class="page-break"></div>

## Liste des figures

| N° | Titre | Page |
|---|---|---|
| Figure 1 | Extrait anonymisé d'un registre (cahier) administratif du secrétariat | — |
| Figure 2 | Exemple anonymisé de post-it administratif accompagnant un dossier | — |
| Figure 3 | Exemple anonymisé de document administratif en circulation | — |
| Figure 4 | Schéma du problème actuel : circuits sans mémoire exploitable | — |
| Figure 5 | Schéma comparatif AS-IS / TO-BE du circuit de référence | — |
| Figure 6 | Diagramme de cas d'utilisation du MVP SYSTRA | — |
| Figure 7 | Diagramme d'activité du circuit note/dossier à valider | — |
| Figure 8 | Modèle conceptuel de données (MCD) | — |
| Figure 9 | Modèle logique de données (MLD) | — |
| Figure 10 | Diagramme de classes conceptuel | — |
| Figure 11 | Diagramme de séquence du parcours d'une note administrative | — |
| Figure 12 | Cycles de vie et statuts du document et de la tâche | — |
| Figure 13 | Écran de connexion de SYSTRA | — |
| Figure 14 | Tableau de bord (vue directrice) | — |
| Figure 15 | Écran de création d'un document | — |
| Figure 16 | Écran de détail d'un document | — |
| Figure 17 | Écran d'affectation d'une tâche (responsable officiel / exécutant réel) | — |
| Figure 18 | Écran de validation / rejet / retour pour correction | — |
| Figure 19 | Historique complet d'un dossier | — |
| Figure 20 | Écran de recherche d'un document | — |
| Figure 21 | Backoffice administrateur | — |
| Figure 22 | Rapport simple filtré par période et bureau | — |
| Figure 23 | Lancement de l'application via Docker (terminal) | — |
| Figure 24 | Dépôt GitHub du projet et historique des commits | — |
| Figure 25 | Exécution réussie de la suite de tests PHPUnit | — |
| Figure 26 | Application déployée et accessible en ligne | — |
| Figure A1 | Extrait anonymisé du registre du secrétariat (annexe) | — |
| Figure A2 | Captures techniques supplémentaires (annexe) | — |

*(Les numéros de page seront complétés dans la version finale.)*

## Liste des tableaux

| N° | Titre | Page |
|---|---|---|
| Tableau 1 | Problèmes observés à la DANTIC (P1 à P11) | — |
| Tableau 2 | Acteurs de la DANTIC et rôles observés | — |
| Tableau 3 | Les sept rôles situationnels de la traçabilité | — |
| Tableau 4 | Les neuf événements canoniques enregistrés par SYSTRA | — |
| Tableau 5 | Ruptures observées dans les circuits actuels | — |
| Tableau 6 | Modules fonctionnels du MVP | — |
| Tableau 7 | Entités du modèle de données minimal | — |
| Tableau 8 | Extrait de la table des transitions de statut | — |
| Tableau 9 | Couverture des critères Génie Logiciel L4 par le MVP | — |
| Tableau 10 | Scénario de démonstration du prototype | — |
| Tableau 11 | Tests unitaires prévus | — |

*(Les numéros de page seront complétés dans la version finale.)*

<div class="page-break"></div>

## Table des matières

- Dédicace
- Remerciements
- Résumé / Abstract
- Liste des sigles et abréviations
- Liste des figures — Liste des tableaux
- **Introduction générale**
  - 0.1. Contexte
  - 0.2. Problématique
  - 0.3. Questions de recherche
  - 0.4. Hypothèses
  - 0.5. Objectifs
  - 0.6. Choix et intérêt du sujet
  - 0.7. Méthodologie
  - 0.8. Délimitation du travail
  - 0.9. Subdivision du travail
- **Chapitre I — Mise en contexte et revue de la littérature**
  - I.1. Présentation du cadre d'étude
  - I.2. Le circuit administratif observé et ses supports
  - I.3. Les problèmes observés
  - I.4. L'absence de données de suivi structurées
  - I.5. Notions de système d'information
  - I.6. La traçabilité administrative
  - I.7. Le concept de mémoire numérique minimale
  - I.8. Processus administratif, workflow et cycle de vie
  - I.9. Responsabilité officielle et responsabilité réelle
  - I.10. Positionnement par rapport aux solutions existantes
- **Chapitre II — Analyse, conception et modélisation du système**
  - II.1. Démarche d'analyse
  - II.2. Analyse de terrain et données de référence
  - II.3. Acteurs et responsabilités
  - II.4. Circuits administratifs AS-IS et TO-BE
  - II.5. Périmètre du prototype MVP
  - II.6. Modules fonctionnels
  - II.7. Règles métier
  - II.8. Données minimales
  - II.9. Modélisation fonctionnelle (UML)
  - II.10. Modélisation des données (MCD / MLD)
  - II.11. Architecture conceptuelle
- **Chapitre III — Réalisation, résultats, discussion et conclusion**
  - III.1. Environnement et choix techniques
  - III.2. Organisation de la réalisation
  - III.3. Présentation du prototype
  - III.4. Couverture des critères Génie Logiciel L4
  - III.5. Scénario de démonstration
  - III.6. Résultats attendus et observés
  - III.7. Discussion
  - III.8. Limites du travail
  - III.9. Perspectives
- **Conclusion générale**
- **Bibliographie provisoire**
- **Annexes**

*(Table des matières provisoire ; la pagination et la numérotation détaillée seront générées dans la version finale.)*

<div class="page-break"></div>

# Introduction générale

## 0.1. Contexte

Les administrations publiques de la République Démocratique du Congo, et particulièrement celles de Kinshasa, traitent chaque jour un volume important de documents : courriers, notes administratives, dossiers à faire valider, demandes diverses. Ces documents suivent des circuits hiérarchiques bien établis — du secrétariat vers les bureaux, des agents vers les chefs de bureau, puis vers les chefs de division et la direction — mais ces circuits reposent presque exclusivement sur le papier et sur la mémoire des personnes.

Le présent travail s'appuie sur l'étude du cas de la **DANTIC**, une direction du **Ministère du Plan** composée de plusieurs bureaux (Archives, Réseaux et Systèmes, Applications, Secrétariat, notamment). Les observations menées dans cette direction montrent un fonctionnement réel où les documents arrivent par le secrétariat, sont parfois enregistrés dans un registre, circulent avec des annotations sur post-it, sont traités par des agents, vérifiés par les chefs de bureau, confirmés par le chef de division et approuvés par la directrice. Ce circuit fonctionne, mais il ne laisse presque aucune trace durable et exploitable.

## 0.2. Problématique

Dans ce contexte, l'information relative au parcours des documents est dispersée sur des supports non reliés : papier, cahiers, post-it, appels téléphoniques, messages WhatsApp, fichiers locaux. Il en résulte des pertes de documents dont personne ne peut retracer le parcours, des validations lentes ou bloquées sans que le blocage soit localisable, des motifs de retour donnés oralement puis oubliés, et des tâches exécutées par d'autres personnes que leurs titulaires officiels sans que cet écart soit visible. La direction pilote ainsi ses processus sur des souvenirs et des déclarations, et non sur des faits.

Les solutions classiques de gestion électronique de documents (GED), fondées sur la numérisation systématique des contenus et sur une infrastructure robuste, sont inapplicables dans ce contexte : la DANTIC ne dispose pas de scanner, le budget est limité et la connectivité est instable.

Dès lors, la problématique de ce mémoire se formule ainsi : **comment concevoir et réaliser un système informatisé de traçabilité — fondé sur une mémoire numérique minimale d'événements plutôt que sur la numérisation des contenus — qui permette d'améliorer le contrôle des processus administratifs dans ce contexte contraint ?**

## 0.3. Questions de recherche

La question principale de recherche est la suivante : **en quoi une application web de traçabilité des documents, des tâches et des validations, fondée sur une mémoire numérique minimale et conçue pour les contraintes locales, peut-elle améliorer le contrôle des processus administratifs dans une direction publique à Kinshasa telle que la DANTIC ?**

De cette question principale découlent cinq questions spécifiques :

1. Quelles sont les caractéristiques réelles des circuits administratifs de la DANTIC (acteurs, documents, tâches, validations, supports), et où se situent précisément les pertes, retards et blocages ?
2. Quelles données minimales faut-il enregistrer, et sous quelle forme, pour reconstituer intégralement le parcours d'un document sans numériser son contenu ?
3. Comment représenter dans un système d'information la distinction entre responsabilité officielle et responsabilité réelle, ainsi que les validations et leurs motifs ?
4. Quels indicateurs permettent de mesurer objectivement l'amélioration du contrôle des processus (délais, blocages, pertes, reconstituabilité des parcours) ?
5. Quelle conception fonctionnelle, quelle modélisation et quelle réalisation technique rendent un tel système réalisable et utilisable dans les contraintes de la DANTIC (pas de scanner, internet instable, budget faible, utilisateurs peu technophiles) ?

## 0.4. Hypothèses

**Hypothèse générale.** L'enregistrement systématique et infalsifiable des événements administratifs — qui a fait quoi, quand, sur quel document, avec quelle décision et quel motif — sous forme d'une mémoire numérique minimale, permettrait d'améliorer significativement le contrôle des processus administratifs de la DANTIC : parcours des documents reconstituables, blocages localisables, retards mesurables, pertes réduites et responsabilités réelles rendues visibles, sans exiger de numérisation ni d'infrastructure lourde.

**Hypothèses secondaires.**

- H1 : la majorité des pertes et blocages observés se produisent aux étapes dont aucun support actuel ne garde la trace ;
- H2 : un ensemble réduit de métadonnées et d'événements suffit à reconstituer intégralement un parcours documentaire ;
- H3 : la traçabilité des validations et des motifs de retour réduit les rejets répétés et les délais de traitement.

## 0.5. Objectifs

**Objectif général.** Concevoir et réaliser une application web de traçabilité administrative (SYSTRA), fondée sur une mémoire numérique minimale et adaptée aux contraintes locales, pour le suivi des documents, tâches, validations et responsabilités, afin d'améliorer le contrôle des processus administratifs — à partir de l'étude du cas de la DANTIC du Ministère du Plan à Kinshasa.

**Objectifs spécifiques.**

1. analyser le fonctionnement réel des circuits administratifs de la DANTIC : acteurs, documents, tâches, validations, supports et dysfonctionnements ;
2. identifier les points de perte, de blocage et de retard dans ces circuits, ainsi que les écarts entre responsabilités officielles et réelles ;
3. déterminer les données minimales et les événements à tracer pour reconstituer tout parcours documentaire sans numérisation ;
4. définir les indicateurs de mesure du contrôle des processus et leur mode de calcul ;
5. concevoir le système SYSTRA : périmètre MVP, modules fonctionnels, règles de gestion, modélisation des processus et des données, architecture adaptée aux contraintes locales ;
6. réaliser un prototype fonctionnel conforme aux critères Génie Logiciel de quatrième année, et évaluer sa capacité à répondre aux problèmes observés.

## 0.6. Choix et intérêt du sujet

L'intérêt de ce sujet est triple. Sur le plan **pratique**, il répond à un besoin concret et documenté d'une direction publique : retrouver ses dossiers, suivre ses validations, localiser ses blocages et produire des rapports fiables. Sur le plan **scientifique**, il propose et opérationnalise le concept de **mémoire numérique minimale**, qui adapte la traçabilité aux environnements à faibles ressources, et il formalise la distinction entre **responsabilité officielle** et **responsabilité réelle**, rarement instrumentée dans les systèmes d'information administratifs. Sur le plan **académique**, il couvre l'ensemble du cycle d'ingénierie logicielle — de l'analyse de terrain à la réalisation d'un prototype web déployé — et mobilise les compétences attendues en fin de cycle de licence en génie logiciel.

## 0.7. Méthodologie

La démarche suivie combine plusieurs méthodes et techniques :

- une **étude de cas** assumée : la DANTIC est étudiée comme illustration d'un problème générique des organisations de Kinshasa, sans prétention de généralisation statistique ;
- des **techniques de collecte** : observation directe des circuits, entretiens semi-directifs auprès des profils clés (agent, secrétaire, chef de bureau, chef de division, secrétaire de la directrice), analyse des traces disponibles (registres, cahiers), suivi d'un mini-échantillon de dossiers ; *(les résultats chiffrés de cette collecte sont à compléter après la campagne de terrain)* ;
- une **méthode d'analyse et de conception** : formalisation des circuits AS-IS et TO-BE, définition d'un périmètre MVP, spécification des modules et des règles métier, modélisation Merise (MCD, MLD) et UML (cas d'utilisation, activité, classes, séquence) ;
- une **méthode de réalisation** : développement itératif d'un prototype web selon un ordre de construction par valeur, avec gestion de version (GitHub), tests unitaires (PHPUnit), conteneurisation (Docker) et déploiement en ligne.

## 0.8. Délimitation du travail

Ce travail est délimité dans l'espace, dans le temps et dans son objet. **Dans l'espace**, l'étude porte sur la DANTIC, direction du Ministère du Plan à Kinshasa ; les autres directions et institutions ne sont évoquées qu'au titre de la transférabilité. **Dans le temps**, les observations couvrent la période de [période à compléter], année académique 2025–2026. **Dans son objet**, le système conçu trace des métadonnées et des événements : il n'inclut ni la numérisation des contenus (GED), ni la signature électronique, ni la réorganisation administrative, ni la gestion des ressources humaines ; le prototype réalisé est un MVP centré sur le circuit de référence « note administrative / dossier à valider », les autres circuits étant traités comme des variantes paramétrées.

## 0.9. Subdivision du travail

Outre la présente introduction générale et la conclusion générale, ce mémoire est subdivisé en trois chapitres. Le **chapitre I** présente le cadre d'étude, les problèmes observés et les concepts fondamentaux mobilisés (système d'information, traçabilité administrative, mémoire numérique minimale, processus, responsabilités). Le **chapitre II** expose l'analyse du terrain, les acteurs et responsabilités, les circuits AS-IS et TO-BE, le périmètre du MVP, les modules fonctionnels, les règles métier, les données minimales et la modélisation complète du système. Le **chapitre III** présente la réalisation du prototype, la couverture des critères académiques, le scénario de démonstration, les résultats, la discussion, les limites et les perspectives.

<div class="page-break"></div>

# Chapitre I — Mise en contexte et revue de la littérature

## I.1. Présentation du cadre d'étude

### I.1.1. Le Ministère du Plan

Le Ministère du Plan est l'une des institutions centrales du gouvernement de la République Démocratique du Congo. Il est chargé, notamment, de la planification du développement national et de la coordination des programmes qui y concourent. *(Présentation institutionnelle détaillée à compléter à partir des textes officiels.)*

### I.1.2. La DANTIC

La DANTIC est une direction du Ministère du Plan. Elle n'est pas un simple service : c'est une direction composée de plusieurs bureaux, parmi lesquels le Bureau Archives, le Bureau Réseaux et Systèmes, le Bureau Applications et le Bureau Secrétariat. *(La liste exhaustive des bureaux et leurs attributions officielles sont à compléter après vérification des textes organiques.)*

La chaîne hiérarchique observée est la suivante : **agent → chef de bureau → chef de division → directrice → Secrétariat Général**. Le secrétariat constitue la porte d'entrée des documents ; la secrétaire de la directrice enregistre les informations reçues au niveau de la direction, note les provenances et destinations, puis transmet.

**Tableau 2 — Acteurs de la DANTIC et rôles observés**

| Acteur | Rôle observé |
|---|---|
| Secrétariat | Réception des documents, enregistrement (irrégulier), orientation vers les bureaux |
| Agents | Saisie de données, rédaction, préparation des dossiers, traitement des accusés de réception |
| Chefs de bureau | Vérification du travail des agents ; retour du travail non conforme ; confirmation et transmission |
| Chefs de division | Conseil, confirmation ou orientation des dossiers |
| Directrice | Approbation, rejet ou orientation |
| Secrétaire de la directrice | Enregistrement des entrées/sorties de la direction, transmission |
| Secrétariat Général | Niveau supérieur vers lequel certaines informations remontent |

## I.2. Le circuit administratif observé et ses supports

Le circuit type d'un document à la DANTIC peut être décrit ainsi : le document arrive par le secrétariat ; il est parfois enregistré avec une date, un numéro, une désignation, une destination et un accusé de réception ; il est orienté vers le bureau concerné ; un agent le traite (saisie, rédaction, préparation du dossier) puis le remet au chef de bureau ; celui-ci vérifie — si le travail n'est pas conforme, il le retourne à l'agent, le motif étant souvent donné oralement ou sur un post-it ; si le travail est correct, il le confirme et le transmet au niveau supérieur ; le chef de division conseille, confirme ou oriente ; la directrice approuve, rejette ou oriente ; certaines informations remontent enfin au Secrétariat Général.

Les supports utilisés pour accompagner ce circuit sont hétérogènes et non reliés : registre ou cahier du secrétariat, post-it collés sur les dossiers, appels téléphoniques, messages WhatsApp, fichiers bureautiques sur des postes individuels. Aucun de ces supports ne relie un document à ses tâches, à ses validations et à ses acteurs successifs.

<div class="img-placeholder" data-h="7">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 7 cm]</div>

**Figure 1 : Extrait anonymisé d'un registre (cahier) administratif du secrétariat.**
Source : auteur, à partir des observations terrain (photographie à insérer après anonymisation).

<div class="img-placeholder" data-h="6">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 6 cm]</div>

**Figure 2 : Exemple anonymisé de post-it administratif accompagnant un dossier.**
Source : auteur, à partir des observations terrain (photographie à insérer après anonymisation).

<div class="img-placeholder" data-h="7">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 7 cm]</div>

**Figure 3 : Exemple anonymisé de document administratif en circulation.**
Source : auteur, à partir des observations terrain (photographie à insérer après anonymisation).

## I.3. Les problèmes observés

Les observations et les échanges menés à la DANTIC ont permis d'établir le registre de problèmes suivant, qui fonde la problématique de ce mémoire.

**Tableau 1 — Problèmes observés à la DANTIC (P1 à P11)**

| Code | Problème |
|---|---|
| P1 | Absence d'archivage numérique fiable : aucune mémoire numérique organisée des documents et de leur traitement |
| P2 | Perte possible des documents papier, sans possibilité de retracer leur parcours |
| P3 | Manque de scanner (contrainte budgétaire) : toute solution exigeant la numérisation est inapplicable |
| P4 | Absences intempestives des agents et responsables : dossiers en attente sans trace de l'attente |
| P5 | Tâches exécutées hors des attributions officielles |
| P6 | Responsabilités réelles difficiles à identifier : l'écart entre l'officiel et le réel est invisible |
| P7 | Validations lentes ou bloquées, sans localisation ni mesure du blocage |
| P8 | Difficulté à savoir qui a fait quoi, quand, pourquoi et avec quelle décision |
| P9 | Supports dispersés et non reliés : papier, cahier, post-it, appels, WhatsApp, fichiers locaux |
| P10 | Difficulté du contrôle des processus pour les responsables (problème de synthèse) |
| P11 | Absence de données de suivi structurées : aucune statistique préexistante sur les étapes, durées, retours ou responsables réels |

Ces problèmes se regroupent en quatre familles : les problèmes de **supports et de mémoire** (P1, P3, P9), les problèmes de **traçabilité des parcours et des décisions** (P2, P7, P8), les problèmes d'**acteurs et de responsabilités** (P4, P5, P6) et le problème de **mesure** (P11). Le problème P10 — la perte de contrôle des processus — en est la synthèse : c'est lui que SYSTRA vise directement.

<div class="img-placeholder" data-h="8">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 8 cm]</div>

**Figure 4 : Schéma du problème actuel : circuits sans mémoire exploitable.**
Source : auteur, à partir des observations terrain / conception SYSTRA.

## I.4. L'absence de données de suivi structurées

Le constat P11 mérite un développement particulier, car il a une conséquence méthodologique majeure sur l'ensemble du travail. Dans l'administration observée, les données de suivi ne sont généralement pas collectées de manière structurée ou régulière. Il n'existe pas de suivi précis permettant de savoir à quelle étape exacte se trouve un document, combien de temps il est resté chez un agent ou un chef, pourquoi il a été retardé, qui l'a réellement traité, combien de fois il a été retourné, ni quel est le délai exact de validation.

Les seules informations généralement disponibles sont des **traces simples** : la date de réception ou de mise en action du document, la date ou le moment de sa remise ou transmission, parfois une mention orale ou écrite d'un retard, parfois une observation ponctuelle dans un registre, un cahier ou un post-it. Les délais réels sont souvent connus verbalement, mais non mesurés.

Il en découle deux conséquences pour ce mémoire. Premièrement, l'analyse de terrain ne peut pas s'appuyer sur des statistiques préexistantes : elle doit partir des traces minimales disponibles, distinguer les données réellement disponibles des données souhaitées, et déclarer honnêtement l'origine de chaque chiffre (relevé, comptage observé ou déclaration verbale). Deuxièmement, le système proposé ne vient pas exploiter des données existantes : il vient **créer la capacité de mesure**. L'amélioration apportée par SYSTRA est donc double : rendre les documents et tâches **traçables**, et rendre les délais, responsabilités et blocages **mesurables**.

## I.5. Notions de système d'information

Un **système d'information** peut être défini comme un ensemble organisé de ressources (personnes, matériels, logiciels, données et procédures) permettant d'acquérir, de stocker, de traiter et de diffuser l'information au sein d'une organisation. Le système d'information ne se confond ni avec le système informatique (qui n'en est que le support technique), ni avec l'organisation elle-même : il en est la mémoire et le système nerveux.

Dans le cas de la DANTIC, il existe bien un système d'information au sens large — les registres, les cahiers, les accusés de réception et la mémoire des personnes en font partie — mais ce système est fragmentaire, non relié et volatil. Le présent travail consiste précisément à doter ce système d'information d'un support numérique structuré, sans bouleverser l'organisation qu'il sert : le document papier continue de circuler ; c'est sa **trace** qui devient numérique.

## I.6. La traçabilité administrative

La **traçabilité** désigne, de manière générale, l'aptitude à retrouver l'historique, l'utilisation ou la localisation d'une entité au moyen d'identifications enregistrées. Appliquée au domaine administratif, la traçabilité consiste à pouvoir reconstituer, pour chaque document ou dossier : qui l'a reçu, qui l'a enregistré, à qui il a été affecté, qui l'a réellement traité, à qui il a été transmis, qui l'a validé ou rejeté, pour quel motif, à quelles dates, et où il se trouve actuellement.

La traçabilité administrative se distingue de l'**archivage** (conservation organisée des documents eux-mêmes) et de la **gestion électronique de documents** (numérisation, stockage et consultation des contenus). Elle porte sur les **événements** du circuit, non sur les contenus. C'est cette distinction qui rend la traçabilité accessible aux organisations dépourvues de scanner et d'infrastructure lourde : enregistrer un événement (quelques métadonnées saisies en quelques secondes) est beaucoup moins coûteux que numériser un document.

## I.7. Le concept de mémoire numérique minimale

Le concept central de ce mémoire est celui de **mémoire numérique minimale**. Nous le définissons comme suit : *un enregistrement numérique structuré, léger et durable des métadonnées et des événements d'un circuit administratif — qui a fait quoi, quand, sur quel objet, avec quelle décision et quel motif — suffisant pour reconstituer tout parcours et mesurer tout délai, sans exiger la numérisation des contenus*.

Cette mémoire est **minimale** à trois titres : par son contenu (elle ne conserve que l'essentiel : référence, désignation, provenance, destination, acteurs, événements, décisions, motifs), par son coût de saisie (chaque événement doit pouvoir être enregistré en quelques secondes, faute de quoi il ne le sera pas) et par ses exigences techniques (elle doit fonctionner avec le matériel existant, sans scanner ni infrastructure dédiée).

Elle est structurée autour de **neuf événements canoniques** qui couvrent l'ensemble du cycle de vie d'un dossier administratif :

**Tableau 4 — Les neuf événements canoniques enregistrés par SYSTRA**

| N° | Événement | Signification |
|---|---|---|
| 1 | Réception | Le document est physiquement ou formellement reçu |
| 2 | Mise en action | Le dossier est pris en charge par le bureau destinataire |
| 3 | Affectation | Un responsable officiel (et éventuellement un exécutant réel) est désigné |
| 4 | Traitement | Le travail est effectivement réalisé |
| 5 | Transmission | Le dossier passe d'un acteur ou bureau à un autre, avec confirmation de réception |
| 6 | Validation | Une décision favorable est rendue (vérification, confirmation, approbation) |
| 7 | Rejet | Une décision défavorable est rendue (rejet définitif ou retour pour correction), avec motif |
| 8 | Blocage | Le dossier est arrêté, avec motif (déclaré ou détecté automatiquement) |
| 9 | Clôture | Le circuit est formellement terminé |

Chaque événement enregistré porte obligatoirement son **auteur**, sa **date et heure**, l'**objet concerné** (document, tâche), la **décision** éventuelle et le **motif** éventuel. L'ensemble constitue un journal en **ajout seul** : aucune entrée n'est modifiable ni supprimable ; une correction est une nouvelle entrée. C'est cette propriété qui fait de la mémoire minimale une mémoire fiable.

## I.8. Processus administratif, workflow et cycle de vie

Un **processus administratif** est un enchaînement ordonné d'activités, réalisées par des acteurs identifiés, qui transforme une demande ou un document entrant en un résultat (décision, réponse, classement). Le terme **workflow** désigne la modélisation et la gestion informatisée de cet enchaînement : étapes, acteurs, règles de passage, états.

La notion de **cycle de vie** complète ces concepts : chaque document et chaque tâche passe par une succession d'**états** (ou statuts) — reçu, enregistré, affecté, en traitement, transmis, en attente de validation, retourné, rejeté, bloqué, validé, clôturé — et les passages d'un état à un autre (les **transitions**) obéissent à des règles précises : qui peut déclencher la transition, à quelle condition, avec quelle trace. La formalisation de ces états et transitions, présentée au chapitre II, constitue le cœur technique du système proposé.

## I.9. Responsabilité officielle et responsabilité réelle

L'un des apports de ce travail est la formalisation de la distinction entre deux notions que les registres administratifs classiques confondent :

- la **responsabilité officielle** : le fait, pour une personne, d'être désignée par les attributions officielles (poste, fonction, organigramme) comme titulaire d'une activité ;
- la **responsabilité réelle** : le fait, constaté par l'enregistrement d'un événement, qu'une personne a effectivement accompli une activité, indépendamment de l'attribution officielle.

Sur le terrain observé, l'écart entre les deux est fréquent : un agent d'un bureau peut être sollicité par un autre bureau ; le titulaire officiel d'une tâche peut être absent ; le travail est alors fait par quelqu'un d'autre, sans que cet écart laisse la moindre trace. Cet écart n'est pas, en soi, un dysfonctionnement — il traduit souvent l'entraide et la continuité du service — mais son invisibilité pose trois problèmes : les délais ne sont pas attribuables à leur véritable étape, les agents réellement actifs ne sont pas reconnus, et la continuité du service en cas d'absence n'est pas gérable.

Le système proposé enregistre donc, pour chaque tâche, le **responsable officiel** et, s'il est différent, l'**exécutant réel**, avec un motif d'écart facultatif choisi dans une liste neutre (délégation, absence, appui, urgence). Un cadrage éthique strict accompagne cette fonctionnalité : le système mesure des **processus**, jamais des personnes ; les restitutions sont agrégées par bureau ou par processus, jamais nominatives ; le vocabulaire est strictement factuel.

## I.10. Positionnement par rapport aux solutions existantes

Le tableau suivant situe SYSTRA par rapport aux pratiques et outils existants.

| Pratique / outil | Ce qu'il permet | Ce qu'il ne permet pas | Ce que SYSTRA apporte en plus |
|---|---|---|---|
| Registre / cahier papier | Trace d'entrée (date, numéro) | Suivi du parcours, recherche rapide, mesure des délais | Parcours complet, recherche par référence, indicateurs |
| Post-it, appels, WhatsApp | Instruction rapide, informelle | Conservation, rattachement au dossier, preuve | Motifs conservés, rattachés au dossier, datés et signés |
| Fichiers Excel/Word dispersés | Saisie locale ponctuelle | Vue d'ensemble, données reliées, historique fiable | Base unique, historique en ajout seul, vues par rôle |
| Application de gestion de tâches | Listes de tâches, échéances | Cycle de vie documentaire, validations hiérarchiques, double responsabilité | Circuit administratif complet, chaîne de validation, officiel/réel |
| GED classique | Numérisation et archivage des contenus | Fonctionnement sans scanner, coût accessible | Traçabilité des événements sans numérisation |

Ce positionnement conduit à une définition en creux : SYSTRA n'est ni un gestionnaire de tâches, ni une GED, ni un instrument de surveillance des personnes, ni une plateforme de transformation numérique globale. C'est un système de traçabilité administrative et de mémoire numérique minimale, au service du contrôle des processus.

*(La revue de la littérature — références théoriques sur les systèmes d'information, le workflow, l'e-gouvernement et le contrôle interne — sera étoffée dans la version finale à partir de la bibliographie provisoire.)*

<div class="page-break"></div>

# Chapitre II — Analyse, conception et modélisation du système

## II.1. Démarche d'analyse

L'analyse a été conduite par étapes successives, chacune produisant un livrable validé avant de passer à la suivante : cadrage du problème, analyse de terrain, analyse des acteurs et responsabilités, formalisation des circuits AS-IS et TO-BE, définition du périmètre MVP, spécification des modules fonctionnels, spécification des données minimales, et enfin modélisation formelle (Merise et UML). Les décisions structurantes ont été consignées dans un journal des décisions tenu tout au long du projet.

## II.2. Analyse de terrain et données de référence

### II.2.1. Méthode retenue

Compte tenu des contraintes d'accès et du constat P11 (absence de données structurées), l'analyse de terrain suit une **méthode d'étude ciblée** : observation de deux à trois circuits représentatifs (en priorité le circuit note/dossier à valider), suivi d'un mini-échantillon de cinq à dix dossiers documentés à l'aide d'une grille d'observation, mesure d'une base de référence (volumes, taux d'enregistrement, délais reconstituables, retours, test de reconstituabilité de documents anciens) et entretiens semi-directifs auprès de trois à six profils (agent, secrétaire, chef de bureau, chef de division, secrétaire de la directrice).

Chaque donnée collectée est classée selon sa disponibilité réelle : **classe A** (disponible dans les traces simples existantes), **classe B** (reconstituable par comptage ou suivi de cas pendant l'étude), **classe C** (non mesurable avant la mise en place du système). Cette classification, imposée par le constat P11, garantit l'honnêteté méthodologique du travail : les données de classe C ne sont pas estimées, elles sont déclarées non mesurables — et leur inexistence constitue en elle-même une preuve du problème.

### II.2.2. Données de référence (baseline)

Les grandeurs suivantes constituent la base de référence de l'étude : nombre moyen de documents reçus par semaine ; part des documents effectivement enregistrés à l'arrivée ; délais reconstituables entre réception et transmission ; nombre de retours pour correction observés sur l'échantillon ; résultat du test de reconstituabilité (tenter de reconstituer le parcours complet de cinq documents anciens à partir des traces existantes).

*Les valeurs chiffrées de la baseline sont à compléter après collecte terrain. Conformément à la méthode retenue, chaque valeur sera accompagnée de son origine : relevé documentaire, comptage observé ou déclaration verbale.*

### II.2.3. Indicateurs retenus

Les indicateurs suivants, organisés en paliers progressifs, serviront à comparer la situation avant et après SYSTRA : taux d'enregistrement des documents entrants (I1) ; délai entre réception et mise en action ; délai entre transmission et validation ; nombre de retours pour correction par dossier ; nombre de dossiers bloqués ou sans mouvement (I6) ; taux de reconstituabilité des parcours (I4), c'est-à-dire la proportion de dossiers dont le parcours complet peut être reconstitué à partir des traces. Les indicateurs de délai ne deviennent pleinement mesurables qu'avec le système en fonctionnement : c'est précisément l'une des améliorations apportées.

## II.3. Acteurs et responsabilités

### II.3.1. Acteurs retenus pour le système

Sept acteurs métier sont retenus pour le MVP : la **secrétaire** (enregistrement et orientation des documents), l'**agent** (traitement des tâches), le **chef de bureau** (affectation, vérification, validation de premier niveau), le **chef de division** (confirmation de deuxième niveau), la **secrétaire de la directrice** (enregistrement au niveau de la direction), la **directrice** (approbation finale, pilotage) et l'**administrateur système** (gestion des comptes et référentiels, sans aucun accès aux dossiers). Le Secrétariat Général reste un acteur externe destinataire d'informations ; l'auditeur est un rôle futur en lecture seule.

### II.3.2. Les sept rôles situationnels

Au-delà des postes, l'analyse a montré que la traçabilité repose sur sept **rôles situationnels** — des positions occupées par les acteurs au fil du circuit, indépendamment de leur poste :

**Tableau 3 — Les sept rôles situationnels de la traçabilité**

| Rôle situationnel | Définition |
|---|---|
| Responsable officiel | Titulaire de l'activité selon les attributions |
| Exécutant réel | Personne qui accomplit effectivement l'activité |
| Transmetteur | Personne qui fait passer le dossier à l'acteur suivant |
| Validateur | Personne qui rend une décision (vérification, confirmation, approbation) |
| Correcteur | Personne qui retourne un travail pour correction, avec motif |
| Point de blocage | Étape ou personne chez qui le dossier est arrêté |
| Clôtureur | Personne qui termine formellement le circuit |

### II.3.3. Besoins et douleurs par acteur

L'analyse des besoins a montré une convergence remarquable : chaque acteur attend du système ce que les supports actuels ne lui donnent pas. L'agent veut retrouver les motifs de retour par écrit et garder la preuve de ses remises ; la secrétaire veut un enregistrement rapide et une recherche instantanée ; le chef de bureau veut voir les dossiers en cours de son bureau et prouver ses transmissions ; le chef de division veut repérer les dossiers en souffrance avant d'être relancé ; la directrice veut localiser n'importe quel dossier, disposer des motifs des décisions et produire des rapports fiables vers le Secrétariat Général.

## II.4. Circuits administratifs AS-IS et TO-BE

### II.4.1. Les trois circuits représentatifs

Trois circuits représentatifs ont été retenus : le circuit de l'**accusé de réception** (circuit court : réception, orientation, remise), le circuit de la **demande de stage** (circuit avec décision : réception, examen, avis, validation à plusieurs niveaux, notification) et le circuit de la **note administrative ou dossier à valider** (circuit complet : réception ou instruction, enregistrement, affectation, traitement, transmissions successives, validations à trois niveaux avec retours possibles, approbation, clôture). Ce dernier constitue le **circuit de référence** de l'étude et du prototype, car il mobilise l'intégralité des neuf événements canoniques et des sept rôles situationnels.

### II.4.2. Ruptures observées dans les circuits actuels

**Tableau 5 — Ruptures observées dans les circuits actuels**

| Code | Rupture |
|---|---|
| RU1 | Document reçu mais mal enregistré, ou pas enregistré du tout |
| RU2 | Document transmis sans preuve de remise |
| RU3 | Tâche confiée oralement, sans trace |
| RU4 | Exécution hors attribution invisible |
| RU5 | Validation en attente sans date ni file identifiable |
| RU6 | Retour pour correction non enregistré, motif perdu |
| RU7 | Retard connu verbalement mais non mesuré |
| RU8 | Document difficile à retrouver |
| RU9 | Responsable officiel différent de l'exécutant réel, écart non documenté |
| RU10 | Absence de clôture formelle : dossiers « terminés » sans fin identifiable |

### II.4.3. Circuits TO-BE avec SYSTRA

Dans les circuits améliorés, chaque étape du circuit existant est conservée — le système ne réorganise pas l'administration — mais chaque étape génère désormais un événement enregistré : l'enregistrement crée la fiche du document avec une référence unique générée par le système ; l'affectation désigne le responsable officiel et l'exécutant réel éventuel ; le traitement, la transmission (avec confirmation de réception par le destinataire), la validation, le retour ou le rejet (avec motif obligatoire), le blocage (déclaré ou détecté automatiquement après un délai paramétrable en jours ouvrés) et la clôture laissent chacun leur trace. L'historique ainsi constitué permet de reconstituer tout parcours et alimente les indicateurs.

<div class="img-placeholder" data-h="9">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 9 cm]</div>

**Figure 5 : Schéma comparatif AS-IS / TO-BE du circuit de référence.**
Source : auteur, conception SYSTRA.

## II.5. Périmètre du prototype MVP

Le prototype réalisé est un **MVP** (produit minimum viable) dont le périmètre a été fermé selon trois principes : un seul circuit porte la démonstration (le circuit de référence note/dossier à valider, implémenté complètement) ; les deux autres circuits sont des variantes de paramétrage par type de document, sans code spécifique ; chaque fonctionnalité doit servir un critère académique ou une douleur terrain documentée — dans le doute, elle est exclue.

Sont explicitement **exclus** du MVP : la gestion électronique de documents complète, la signature électronique, le scan automatique, l'intégration de messageries, l'intelligence artificielle, la gestion de tout le ministère, les statistiques avancées, l'archivage physique et les notifications par e-mail ou SMS. Ces exclusions protègent la faisabilité du prototype par un étudiant seul et la cohérence du positionnement (traçabilité minimale).

## II.6. Modules fonctionnels

Le MVP est structuré en vingt modules fonctionnels et douze modules techniques. Le tableau suivant présente les modules fonctionnels et leur priorité (A : indispensable ; B : utile, réalisable après le cœur).

**Tableau 6 — Modules fonctionnels du MVP**

| Code | Module | Priorité |
|---|---|---|
| MF01 | Authentification | A |
| MF02 | Gestion des utilisateurs | A |
| MF03 | Gestion des rôles et permissions | A |
| MF04 | Gestion des bureaux | A |
| MF05 | Enregistrement des documents (référence unique générée) | A |
| MF06 | Création et affectation des tâches (responsable officiel / exécutant réel) | A |
| MF07 | Suivi des statuts (machine à états contrôlée) | A |
| MF08 | Traitement d'une tâche | A |
| MF09 | Transmission d'un dossier (avec confirmation de réception) | A |
| MF10 | Validation / rejet / retour pour correction (motif obligatoire si négatif) | A |
| MF11 | Blocage avec motif (manuel et automatique en jours ouvrés) | A |
| MF12 | Clôture d'un dossier | A |
| MF13 | Historique automatique (journal en ajout seul) | A |
| MF14 | Recherche et consultation d'un document | A |
| MF15 | Tableau de bord (vues par rôle, indicateurs agrégés) | A |
| MF16 | Rapports simples | B |
| MF17 | Backoffice administrateur | A |
| MF18 | Notifications / alertes internes | B |
| MF19 | Consommation d'une API externe de jours fériés | A |
| MF20 | Export simple d'un rapport | B |

Les modules MF05 à MF13 partagent une mécanique unique — un événement déclenche une transition de statut contrôlée et génère une entrée d'historique, le tout dans une même transaction — ce qui rend le volume fonctionnel maîtrisable : l'essentiel de la complexité est concentré dans un service central de transition, unique point d'écriture des statuts et de l'historique.

## II.7. Règles métier

Dix règles métier gouvernent le système :

1. tout document possède une référence unique générée par le système, jamais saisie manuellement ;
2. chaque événement canonique crée automatiquement une entrée d'historique, en ajout seul : aucune entrée n'est modifiable ni supprimable ;
3. seul un rôle autorisé peut valider, au niveau prévu (chef de bureau, puis chef de division, puis directrice), sans saut de niveau ;
4. un rejet, un retour pour correction ou un blocage exige un motif ;
5. une tâche a toujours un responsable officiel et peut avoir un exécutant réel différent, avec motif d'écart facultatif choisi dans une liste neutre ;
6. tout changement de statut doit respecter la table des transitions ; toute transition non prévue est refusée ;
7. la clôture n'est possible que si le traitement est terminé et la décision finale rendue ;
8. les actions sensibles sont historisées avec leur auteur, y compris dans le backoffice ;
9. un document sans mouvement depuis un nombre paramétrable de jours ouvrés est automatiquement déclaré bloqué, le calcul excluant week-ends et jours fériés ;
10. les indicateurs sont restitués agrégés par bureau ou processus, jamais sous forme de classement individuel.

## II.8. Données minimales

Le modèle de données du MVP compte quatorze entités, dont douze obligatoires et deux secondaires.

**Tableau 7 — Entités du modèle de données minimal**

| Entité | Rôle | Statut |
|---|---|---|
| Utilisateur | Compte d'accès ; auteur de chaque action tracée | Obligatoire |
| Rôle | Niveau fonctionnel et hiérarchique (6 rôles + administrateur) | Obligatoire |
| Permission | Action fonctionnelle élémentaire autorisable | Obligatoire |
| Bureau | Périmètre d'affectation et de visibilité | Obligatoire |
| TypeDocument | Variante de circuit par paramétrage (3 types) | Obligatoire |
| DocumentAdministratif | Objet central : référence, métadonnées, statut courant | Obligatoire |
| TacheAdministrative | Travail lié à un document ; double responsabilité | Obligatoire |
| Validation | Décision d'un validateur à un niveau donné, avec motif | Obligatoire |
| HistoriqueAction | Journal en ajout seul : la mémoire administrative minimale | Obligatoire |
| Statut / TransitionStatut | Référentiels des états et des transitions autorisées | Obligatoire |
| Motif | Référentiel neutre des motifs (retour, rejet, blocage, écart) | Obligatoire |
| JourFerieCache | Cache local des jours fériés (calcul des jours ouvrés) | Obligatoire |
| NotificationAlerte | Alerte interne sur le tableau de bord | Secondaire |
| Rapport | Paramètres d'un rapport généré (contenu recalculé) | Secondaire |

Le dictionnaire des données complet (champs, types, contraintes, exemples) figure en annexe. Deux choix de conception méritent d'être soulignés. Premièrement, la **table des transitions est stockée en base de données** : la machine à états est une donnée de référence, consultée par le service central, et non une logique dispersée dans le code — ce qui la rend visible, testable et démontrable. Deuxièmement, le champ « statut courant » porté par les documents et les tâches est une **dénormalisation assumée et documentée** : la vérité reste l'historique ; le champ n'est écrit que par le service central, dans la même transaction que l'entrée d'historique, et un test d'intégrité croisée vérifie leur cohérence.

## II.9. Modélisation fonctionnelle (UML)

### II.9.1. Diagramme de cas d'utilisation

Le diagramme de cas d'utilisation présente les huit acteurs et les cas principaux : se connecter, enregistrer un document, affecter une tâche, traiter, transmettre, valider, rejeter, retourner pour correction, déclarer un blocage, clôturer, consulter l'historique, rechercher, consulter le tableau de bord, générer un rapport et administrer les référentiels. Un cas inclus commun, « historiser l'action », est rattaché à tous les cas métier : c'est la traduction fonctionnelle de la règle d'historisation systématique — la signature du système.

<div class="img-placeholder" data-h="10">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 10 cm]</div>

**Figure 6 : Diagramme de cas d'utilisation du MVP SYSTRA.**
Source : auteur, conception SYSTRA.

### II.9.2. Diagramme d'activité du circuit de référence

Le diagramme d'activité modélise le parcours complet d'une note administrative : enregistrement (référence générée), mise en action, affectation (responsable officiel et exécutant réel éventuel), traitement, transmission avec confirmation, mise en attente de validation, puis décision du validateur — validation (avec passage au niveau supérieur jusqu'à l'approbation de la directrice), retour pour correction (avec motif, et reprise du traitement) ou rejet définitif (avec motif) — et enfin clôture. Le blocage est représenté comme un état transversal accessible depuis toute étape active, avec reprise vers le statut précédent. Chaque action génère sa trace d'historique.

<div class="img-placeholder" data-h="10">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 10 cm]</div>

**Figure 7 : Diagramme d'activité du circuit note/dossier à valider.**
Source : auteur, conception SYSTRA.

### II.9.3. Diagramme de classes conceptuel

Le diagramme de classes présente les classes métier (Utilisateur, Rôle, Permission, Bureau, TypeDocument, DocumentAdministratif, TacheAdministrative, Validation, HistoriqueAction, Statut, TransitionStatut, Motif, JourFerieCache) et une classe de service, TransitionService, qui porte les deux règles centrales : la vérification des transitions autorisées et l'écriture conjointe du statut et de l'historique en transaction. La classe TacheAdministrative porte deux associations distinctes vers Utilisateur — le responsable officiel (obligatoire) et l'exécutant réel (facultatif) — traduction directe de la problématique du mémoire dans le modèle.

<div class="img-placeholder" data-h="10">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 10 cm]</div>

**Figure 10 : Diagramme de classes conceptuel.**
Source : auteur, conception SYSTRA.

### II.9.4. Diagramme de séquence principal

Le diagramme de séquence formalise le scénario nominal : la secrétaire enregistre un document (le contrôleur appelle le service de transition, qui vérifie la transition, insère le document avec sa référence générée, écrit l'entrée d'historique et valide la transaction — ou annule tout en cas d'échec) ; le chef de bureau affecte la tâche ; l'agent traite et transmet ; le chef valide ou retourne avec motif ; la directrice consulte le tableau de bord, dont les compteurs reflètent les données validées. Le message essentiel de ce diagramme est qu'aucune écriture de statut ne contourne le service central.

<div class="img-placeholder" data-h="10">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 10 cm]</div>

**Figure 11 : Diagramme de séquence du parcours d'une note administrative.**
Source : auteur, conception SYSTRA.

### II.9.5. Cycles de vie et statuts

Le cycle de vie du document compte treize statuts (RECU, ENREGISTRE, MIS_EN_ACTION, AFFECTE, EN_TRAITEMENT, TRANSMIS, EN_ATTENTE_VALIDATION, RETOURNE_CORRECTION, REJETE, BLOQUE, VALIDE, CLOTURE, ARCHIVE) et celui de la tâche neuf statuts (CREEE, AFFECTEE, EN_COURS, EN_ATTENTE_VALIDATION, RETOURNEE_CORRECTION, REJETEE, BLOQUEE, TERMINEE, CLOTUREE). Les passages autorisés entre statuts sont définis par la table des transitions, dont un extrait figure ci-dessous et dont la version complète est donnée en annexe.

**Tableau 8 — Extrait de la table des transitions de statut**

| Objet | Statut départ | Action | Statut arrivée | Rôle autorisé | Trace générée |
|---|---|---|---|---|---|
| Document | RECU | Enregistrer | ENREGISTRE | Secrétaire | Réception |
| Document + Tâche | MIS_EN_ACTION | Affecter | AFFECTE | Chef de bureau | Affectation (officiel + réel) |
| Tâche | AFFECTEE | Traiter | EN_COURS | Exécutant réel | Traitement |
| Document + Tâche | EN_ATTENTE_VALIDATION | Valider | VALIDE / TERMINEE | Validateur du niveau | Validation |
| Document + Tâche | EN_ATTENTE_VALIDATION | Retourner pour correction | RETOURNE_CORRECTION | Validateur (motif obligatoire) | Rejet (retour) + motif |
| Document + Tâche | tout statut actif | Déclarer blocage | BLOQUE | Tout acteur ou système | Blocage + motif |
| Document | VALIDE (niveau 3) | Clôturer | CLOTURE | Clôtureur autorisé | Clôture |

<div class="img-placeholder" data-h="8">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 8 cm]</div>

**Figure 12 : Cycles de vie et statuts du document et de la tâche.**
Source : auteur, conception SYSTRA.

## II.10. Modélisation des données (MCD / MLD)

### II.10.1. Modèle conceptuel de données

Le MCD compte quinze entités reliées par des associations dont les cardinalités traduisent les règles métier : un utilisateur possède un rôle (1,1) et appartient à un bureau (0,1) ; un rôle dispose de plusieurs permissions (association plusieurs-à-plusieurs, la seule du modèle) ; un document est d'un type (1,1) et se trouve dans un bureau courant (0,1) ; une tâche porte sur un document (1,1), est confiée à un responsable officiel (1,1) et peut être exécutée par un exécutant réel (0,1) ; une validation concerne un document (1,1) et est décidée par un utilisateur (1,1) ; une entrée d'historique trace un document (1,1) — et tout document a au moins une entrée (1,N) — avec un auteur obligatoire ; une transition relie un statut de départ et un statut d'arrivée.

<div class="img-placeholder" data-h="10">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 10 cm]</div>

**Figure 8 : Modèle conceptuel de données (MCD).**
Source : auteur, conception SYSTRA.

### II.10.2. Modèle logique de données

Le MLD dérivé compte seize tables en troisième forme normale : les référentiels (roles, permissions, role_permission, bureaux, types_document, statuts, transitions_statut, motifs, jours_feries_cache), les tables métier (utilisateurs, documents_administratifs, taches_administratives, validations, historique_actions) et les tables secondaires (notifications_alertes, rapports). Les contraintes principales sont : l'unicité de la référence du document, de l'e-mail de l'utilisateur et des codes de référentiels ; l'obligation du motif pour toute décision négative ; le caractère « ajout seul » de la table d'historique ; et un index de reconstitution sur l'historique (document, date de l'événement).

<div class="img-placeholder" data-h="10">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 10 cm]</div>

**Figure 9 : Modèle logique de données (MLD).**
Source : auteur, conception SYSTRA.

## II.11. Architecture conceptuelle

L'architecture retenue est volontairement simple et adaptée au niveau du projet comme aux contraintes du terrain : une **application web monolithique en architecture MVC** (modèles, vues, contrôleurs), complétée par une couche de services métier (dont le service central de transition), une base de données relationnelle unique, une API REST interne en lecture (documents, statuts, historique) sécurisée par jetons, et un service consommant une API externe de jours fériés avec cache local de repli. Le déploiement suit une stratégie à deux niveaux : une instance de démonstration en ligne, et une installation locale conteneurisée (Docker) pour la direction, adaptée à la connectivité instable.

<div class="page-break"></div>

# Chapitre III — Réalisation, résultats, discussion et conclusion

## III.1. Environnement et choix techniques

Le choix de l'environnement technique a fait l'objet d'une comparaison entre trois cadres de développement web courants : Laravel (PHP), Django (Python) et Spring Boot (Java). Les critères de comparaison étaient la rapidité de développement, le support natif de l'architecture MVC et de la programmation orientée objet, la facilité de mise en œuvre de l'authentification, des rôles et d'une API REST, le support de PostgreSQL, l'intégration des tests, la conteneurisation, la simplicité et le coût du déploiement, et l'adéquation au niveau d'un étudiant de quatrième année travaillant seul.

La pile retenue est la suivante : **Laravel 11** (PHP 8) pour le cadre applicatif, **PostgreSQL 16** pour la base de données, **Bootstrap 5** pour l'interface responsive, **PHPUnit** pour les tests unitaires, **JWT** pour l'authentification de l'API, **Nager.Date** comme API externe de jours fériés (avec cache local de repli), **Docker / docker-compose** pour la conteneurisation, **GitHub** pour la gestion de version et une **instance de démonstration en ligne** pour le déploiement. Laravel l'a emporté notamment pour sa couverture native de la quasi-totalité des exigences techniques, la simplicité de son hébergement à faible coût et la disponibilité des compétences PHP à Kinshasa, gage de maintenabilité locale.

## III.2. Organisation de la réalisation

La réalisation suit un ordre de construction par valeur, conçu pour réduire les risques : d'abord la chaîne d'ingénierie (dépôt GitHub, environnement Docker, projet Laravel, base PostgreSQL), puis l'authentification, les référentiels (utilisateurs, rôles, bureaux), l'objet document, les tâches, le moteur de statuts et l'historique — à ce stade, le cœur du système est démontrable — puis la chaîne de validation, le blocage avec calcul des jours ouvrés, la recherche, le tableau de bord, l'API, les tests et le déploiement. La gestion de version est engagée avant la première ligne de code, et le déploiement en ligne dès que l'authentification fonctionne, afin d'éviter l'écueil classique du déploiement de dernière minute.

*(Cette section sera complétée par le calendrier effectif de réalisation et les difficultés rencontrées, au fur et à mesure du développement.)*

## III.3. Présentation du prototype

Le prototype comprend treize écrans, présentés ci-dessous dans l'ordre du parcours utilisateur. *(Les captures d'écran seront insérées au fur et à mesure de la réalisation du prototype.)*

### III.3.1. Connexion et tableau de bord

L'écran de connexion authentifie l'utilisateur par identifiant et mot de passe (haché). Après connexion, chaque utilisateur accède à un tableau de bord adapté à son rôle : l'agent voit ses tâches, le chef de bureau les dossiers de son bureau, la directrice l'ensemble de la direction avec les compteurs (dossiers en cours, en attente de validation, bloqués) et les indicateurs agrégés.

<div class="img-placeholder" data-h="8">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 8 cm]</div>

**Figure 13 : Écran de connexion de SYSTRA.**
Source : auteur, capture du prototype (à insérer).

<div class="img-placeholder" data-h="8">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 8 cm]</div>

**Figure 14 : Tableau de bord (vue directrice).**
Source : auteur, capture du prototype (à insérer).

### III.3.2. Enregistrement et consultation des documents

L'écran de création d'un document saisit les métadonnées minimales (type, désignation, provenance, destination) ; la référence est générée automatiquement. L'écran de détail présente les métadonnées, le statut courant, les tâches liées, et les boutons d'action correspondant aux transitions autorisées pour le rôle connecté.

<div class="img-placeholder" data-h="8">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 8 cm]</div>

**Figure 15 : Écran de création d'un document.**
Source : auteur, capture du prototype (à insérer).

<div class="img-placeholder" data-h="8">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 8 cm]</div>

**Figure 16 : Écran de détail d'un document.**
Source : auteur, capture du prototype (à insérer).

### III.3.3. Affectation, traitement et validation

L'écran d'affectation désigne le responsable officiel et, s'il est différent, l'exécutant réel avec un motif d'écart facultatif. L'agent déclare le début et la fin du traitement, puis transmet ; le destinataire confirme la réception. Le validateur du niveau courant valide, retourne pour correction ou rejette — le motif étant obligatoire pour toute décision négative, ainsi que pour tout blocage.

<div class="img-placeholder" data-h="8">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 8 cm]</div>

**Figure 17 : Écran d'affectation d'une tâche (responsable officiel / exécutant réel).**
Source : auteur, capture du prototype (à insérer).

<div class="img-placeholder" data-h="8">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 8 cm]</div>

**Figure 18 : Écran de validation / rejet / retour pour correction.**
Source : auteur, capture du prototype (à insérer).

### III.3.4. Historique et recherche

L'écran d'historique présente la chronologie complète des événements d'un dossier : qui, quoi, quand, avec quelle décision et quel motif. C'est la réponse directe au problème central du mémoire : le parcours de tout dossier devient reconstituable en moins d'une minute. L'écran de recherche permet de retrouver un document par référence, désignation, provenance, statut ou bureau.

<div class="img-placeholder" data-h="8">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 8 cm]</div>

**Figure 19 : Historique complet d'un dossier.**
Source : auteur, capture du prototype (à insérer).

<div class="img-placeholder" data-h="8">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 8 cm]</div>

**Figure 20 : Écran de recherche d'un document.**
Source : auteur, capture du prototype (à insérer).

### III.3.5. Backoffice et rapports

Le backoffice, réservé à l'administrateur, gère les comptes, les rôles, les bureaux et les paramètres (dont le délai de blocage automatique) ; l'administrateur n'a aucun accès aux dossiers métier, par séparation des pouvoirs. Le module de rapports produit des listes filtrées par période, bureau et statut, exportables.

<div class="img-placeholder" data-h="8">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 8 cm]</div>

**Figure 21 : Backoffice administrateur.**
Source : auteur, capture du prototype (à insérer).

<div class="img-placeholder" data-h="8">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 8 cm]</div>

**Figure 22 : Rapport simple filtré par période et bureau.**
Source : auteur, capture du prototype (à insérer).

### III.3.6. Preuves techniques

Les preuves techniques de la réalisation seront documentées par les captures suivantes : lancement de l'application par docker-compose, dépôt GitHub avec l'historique des commits, exécution réussie de la suite de tests PHPUnit et accès à l'instance déployée en ligne.

<div class="img-placeholder" data-h="7">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 7 cm]</div>

**Figure 23 : Lancement de l'application via Docker (terminal).**
Source : auteur, capture du prototype (à insérer).

<div class="img-placeholder" data-h="7">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 7 cm]</div>

**Figure 24 : Dépôt GitHub du projet et historique des commits.**
Source : auteur, capture du prototype (à insérer).

<div class="img-placeholder" data-h="7">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 7 cm]</div>

**Figure 25 : Exécution réussie de la suite de tests PHPUnit.**
Source : auteur, capture du prototype (à insérer).

<div class="img-placeholder" data-h="7">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 7 cm]</div>

**Figure 26 : Application déployée et accessible en ligne.**
Source : auteur, capture du prototype (à insérer).

## III.4. Couverture des critères Génie Logiciel L4

Le prototype a été spécifié pour couvrir l'intégralité des critères d'acceptabilité des projets de génie logiciel de quatrième année.

**Tableau 9 — Couverture des critères Génie Logiciel L4 par le MVP**

| Critère | Couverture par SYSTRA |
|---|---|
| Base de données relationnelle | PostgreSQL, 16 tables normalisées, CRUD complet, clés et contraintes |
| Langage backend | PHP 8 avec Laravel 11 |
| Authentification | Mots de passe hachés, sessions ; JWT pour l'API |
| Déploiement sur Internet | Instance de démonstration en ligne + installation locale Docker |
| Responsive design | Bootstrap 5, interface testée sur ordinateur et smartphone |
| Architecture MVC | MVC natif de Laravel (modèles, vues, contrôleurs) |
| Rôles et permissions | 6 rôles métier + administrateur, permissions par périmètre |
| API RESTful (création et consommation) | API interne en lecture (JWT) ; consommation de l'API de jours fériés |
| Programmation orientée objet | Classes métier et services (dont le service central de transition) |
| Git et dépôt distant | GitHub, dépôt créé avant la première ligne de code |
| Tests unitaires | PHPUnit, cas dérivés de la table des transitions |
| Docker | docker-compose (application + base de données) |
| Automatisation | Sauvegarde planifiée + détection automatique des blocages |
| Transactions et jointures | Transaction statut + historique ; jointures de reconstitution et d'agrégation |
| Backoffice | Administration des comptes, rôles, bureaux et paramètres |
| PostgreSQL / SQL Server | PostgreSQL 16 |

## III.5. Scénario de démonstration

La démonstration du prototype suit un scénario de cinq à sept minutes, qui rejoue le parcours complet d'une note administrative avec des comptes de démonstration.

**Tableau 10 — Scénario de démonstration du prototype**

| Minute | Étape | Compte utilisé |
|---|---|---|
| 0–1 | Connexion et enregistrement d'un document (référence générée) | Secrétaire |
| 1–2 | Affectation de la tâche, avec exécutant réel différent du titulaire (motif : absence) | Chef de bureau |
| 2–3 | Traitement puis transmission au chef, avec confirmation de réception | Agent |
| 3–4 | Retour pour correction avec motif, re-traitement, validation de niveau bureau | Chef de bureau |
| 4–5 | Confirmation de niveau division puis approbation finale | Chef de division, Directrice |
| 5–6 | Consultation de l'historique complet et recherche du dossier | Directrice |
| 6–7 | Tableau de bord (dossiers bloqués détectés en jours ouvrés) et backoffice | Directrice, Administrateur |

Hors chronomètre, sont également présentés : l'URL de l'instance en ligne, le dépôt GitHub, l'appel de l'API interne (réponse JSON authentifiée), l'appel de l'API de jours fériés avec son cache de repli, l'exécution des tests et le lancement local par Docker.

## III.6. Résultats attendus et observés

Les **résultats attendus** du prototype sont directement dérivés des problèmes observés : tout document enregistré devient localisable et son parcours reconstituable en moins d'une minute (réponse à P2 et P8) ; les motifs de retour, de rejet et de blocage sont conservés et consultables (réponse à P8 et P9) ; les écarts entre responsable officiel et exécutant réel deviennent visibles de manière factuelle et neutre (réponse à P5 et P6) ; les dossiers sans mouvement sont détectés automatiquement (réponse à P4 et P7) ; la direction dispose de compteurs et de rapports fondés sur des faits (réponse à P10) ; et la capacité de mesure des délais, inexistante aujourd'hui (P11), est créée par le système lui-même.

**Tableau 11 — Tests unitaires prévus**

| Test | Règle vérifiée |
|---|---|
| Création d'un document : référence unique, statut initial, historique créé | Règles 1 et 2 |
| Affectation : responsable officiel obligatoire, exécutant réel optionnel | Règle 5 |
| Transition de statut valide acceptée | Règle 6 |
| Transition de statut interdite refusée | Règle 6 |
| Validation autorisée selon le rôle et le niveau | Règle 3 |
| Validation refusée pour un rôle non autorisé | Règle 3 |
| Historique généré après chaque action, non modifiable | Règles 2 et 8 |
| Blocage refusé sans motif ; accepté avec motif | Règle 4 |
| Calcul des jours ouvrés (week-ends et jours fériés exclus) | Règle 9 |
| Transaction atomique : échec de l'historique = annulation du changement de statut | Règle 2 |

*Les résultats observés (exécution des tests, mesures effectuées sur le jeu de données de démonstration, retours éventuels des utilisateurs pilotes) sont à compléter après la réalisation et, le cas échéant, l'expérimentation à la DANTIC.*

## III.7. Discussion

Trois points méritent discussion. Premièrement, la **portée de la démonstration** : ce travail démontre qu'un système de traçabilité fondé sur une mémoire minimale est concevable et réalisable dans les contraintes du terrain ; il ne démontre pas encore son adoption effective par les utilisateurs, qui dépendra de la conduite du changement (formation, implication des chefs, démarrage sur un circuit pilote) et de la discipline de saisie. La règle produit adoptée — un événement se saisit en quelques secondes — vise précisément à réduire ce risque.

Deuxièmement, la **sensibilité de la double responsabilité** : rendre visible l'écart entre l'officiel et le réel peut susciter des craintes de surveillance. Le cadrage retenu — saisie factuelle, motif facultatif en liste neutre, restitutions agrégées uniquement, aucun classement individuel — répond à cette crainte dans la conception même du système, mais devra être accompagné d'une charte d'usage validée par la direction.

Troisièmement, la **valeur de l'absence de données** : le constat P11 aurait pu invalider la démarche de mesure ; il en devient au contraire un résultat — documenter ce qui est aujourd'hui impossible à mesurer constitue la preuve du problème, et la création de la capacité de mesure constitue l'apport du système. La comparaison avant/après complète ne sera possible qu'après une période d'utilisation réelle.

## III.8. Limites du travail

Ce travail présente des limites qu'il convient de déclarer honnêtement : il s'agit d'une **étude de cas** portant sur une seule direction, dont les conclusions sont transférables sous conditions mais non généralisables statistiquement ; la **baseline terrain** repose sur un échantillon réduit et sur des traces partielles, ses valeurs devant être lues comme des ordres de grandeur ; le prototype est un **MVP** dont certains modules (rapports avancés, alertes, export) sont volontairement minimaux ; l'**amélioration effective** du contrôle des processus ne pourra être mesurée qu'après un déploiement pilote d'une durée suffisante ; enfin, le système ne résout pas à lui seul les contraintes matérielles (équipement, énergie, connectivité) ni les facteurs humains (absences, résistances), qu'il rend seulement visibles et mesurables.

## III.9. Perspectives

Les perspectives de ce travail sont de trois ordres. À **court terme** : déploiement pilote à la DANTIC sur le circuit de référence, formation des utilisateurs, mesure des indicateurs sur une période réelle et comparaison avec la baseline. À **moyen terme** : extension aux autres circuits et bureaux de la direction, ajout des notifications, enrichissement des rapports, éventuellement lecture seule pour un auditeur. À **long terme** : généralisation à d'autres directions du ministère, voire à d'autres institutions de Kinshasa (administrations, universités, hôpitaux, ONG) — le caractère générique du modèle (événements, transitions, historique) et son adaptation aux contraintes locales en font une base transférable.

<div class="page-break"></div>

# Conclusion générale

Ce mémoire est parti d'un constat simple et documenté : à la DANTIC du Ministère du Plan, comme dans de nombreuses organisations de Kinshasa, les circuits administratifs fonctionnent mais ne laissent presque aucune trace exploitable. Les documents se perdent sans que leur parcours puisse être retracé ; les validations traînent sans que les blocages soient localisables ; les motifs des décisions s'évanouissent avec les post-it qui les portaient ; les personnes qui font réellement le travail ne sont pas celles que désignent les registres ; et rien de tout cela n'est mesurable, faute de données de suivi structurées.

Face à ce constat, nous avons proposé, conçu et réalisé **SYSTRA**, une application web de traçabilité administrative fondée sur un concept adapté aux contraintes du terrain : la **mémoire numérique minimale**. Plutôt que de numériser les contenus — ce que l'absence de scanner, le budget et la connectivité interdisent — le système enregistre les métadonnées et les neuf événements canoniques du circuit administratif, avec leur auteur, leur date, leur décision et leur motif, dans un journal infalsifiable en ajout seul. Cette mémoire rend les parcours reconstituables, les blocages localisables, les délais mesurables et les responsabilités réelles visibles — de manière factuelle, agrégée et non stigmatisante.

La démarche a couvert l'ensemble du cycle d'ingénierie : analyse de terrain avec une méthode adaptée à l'absence de données préexistantes ; formalisation des acteurs, des sept rôles situationnels et des circuits AS-IS et TO-BE ; définition d'un périmètre MVP strict ; spécification de vingt modules fonctionnels et dix règles métier ; modélisation complète des données et des traitements (MCD, MLD, diagrammes UML, table des transitions) ; et réalisation d'un prototype web (Laravel, PostgreSQL, Bootstrap) conforme aux critères académiques de génie logiciel, versionné, testé, conteneurisé et déployé en ligne.

Les hypothèses formulées en introduction trouvent dans ce travail leurs premiers éléments de réponse : un ensemble réduit de métadonnées et d'événements suffit bien à reconstituer un parcours documentaire ; les étapes non tracées sont bien celles où se concentrent les pertes et blocages observés ; et la conservation des motifs crée les conditions d'une réduction des rejets répétés — la vérification complète de ces hypothèses exigeant toutefois une période d'utilisation réelle, qui constitue la principale perspective de ce travail.

Au-delà du cas de la DANTIC, ce mémoire voudrait avoir montré qu'une informatisation utile n'est pas nécessairement une informatisation lourde : dans les organisations à faibles ressources, c'est en visant la trace plutôt que le contenu, l'événement plutôt que le document, le minimal plutôt que l'exhaustif, que le numérique peut rendre aux responsables ce qui leur manque le plus — la mémoire de leurs propres processus.

<div class="page-break"></div>

# Bibliographie provisoire

*(Bibliographie indicative, à compléter et à mettre aux normes de citation exigées par l'université.)*

**Ouvrages et références théoriques**

1. LAUDON K., LAUDON J., *Management des systèmes d'information*, Pearson, Paris (édition récente à préciser).
2. SOMMERVILLE I., *Software Engineering*, Pearson (édition récente à préciser).
3. PRESSMAN R., MAXIM B., *Software Engineering: A Practitioner's Approach*, McGraw-Hill (édition à préciser).
4. ROQUES P., *UML 2 par la pratique — Études de cas et exercices corrigés*, Eyrolles, Paris (édition à préciser).
5. TARDIEU H., ROCHFELD A., COLLETTI R., *La méthode MERISE — Principes et outils*, Éditions d'Organisation, Paris.
6. GABAY J., GABAY D., *UML 2 — Analyse et conception*, Dunod, Paris (édition à préciser).
7. [Références sur l'e-gouvernement et la modernisation administrative en Afrique : à compléter.]
8. [Références sur le contrôle interne et l'audit des processus administratifs : à compléter.]
9. [Mémoires et travaux académiques antérieurs consultés : à compléter.]

**Documentation technique**

10. Documentation officielle de Laravel 11 — https://laravel.com/docs
11. Documentation officielle de PostgreSQL 16 — https://www.postgresql.org/docs/
12. Documentation officielle de Bootstrap 5 — https://getbootstrap.com/docs/
13. Documentation officielle de PHPUnit — https://phpunit.de/documentation.html
14. Documentation officielle de Docker — https://docs.docker.com/
15. API Nager.Date (jours fériés) — https://date.nager.at/

**Sources internes du projet**

16. Notes de terrain, grilles d'observation et guides d'entretien réalisés à la DANTIC (annexes du présent mémoire).
17. Journal des décisions du projet SYSTRA (document de travail de l'auteur).

<div class="page-break"></div>

# Annexes

## Annexe A — Grille d'observation terrain

Grille utilisée pour documenter chaque dossier suivi pendant l'étude :

| Rubrique | Contenu à relever |
|---|---|
| Type de document | Nature du document observé |
| Numéro / référence | Référence existante, le cas échéant |
| Date d'arrivée | Date de réception constatée ou reconstituée |
| Provenance / destination | Origine et destination du document |
| Bureau concerné | Bureau de traitement |
| Personne ayant reçu | Fonction (jamais le nom) de la personne réceptionnaire |
| Personne chargée du traitement | Fonction du titulaire officiel |
| Personne ayant réellement traité | Fonction de l'exécutant réel, si différent |
| Validateur | Fonction du ou des validateurs |
| Statut actuel | État du dossier au moment de l'observation |
| Support utilisé | Registre, cahier, post-it, oral, fichier local, etc. |
| Preuve existante | Trace matérielle disponible |
| Délai observé | Durée reconstituable, avec origine de l'information |
| Blocage constaté | Existence, localisation et motif éventuel |
| Remarque terrain | Observation libre |

## Annexe B — Guide d'entretien (extraits)

Exemples de questions posées lors des entretiens semi-directifs, adaptées à chaque profil :

- Comment les documents arrivent-ils dans votre bureau, et comment sont-ils enregistrés ?
- Comment savez-vous ce que vous avez à traiter, et comment vous transmet-on les instructions ?
- Quand un travail est retourné pour correction, comment le motif vous est-il communiqué ? Est-il conservé ?
- Comment retrouvez-vous un document ancien ? Combien de temps cela prend-il ?
- Que se passe-t-il quand la personne chargée d'un dossier est absente ?
- Pouvez-vous savoir, aujourd'hui, où se trouve un dossier précis et depuis combien de temps il y est ?
- Quelles preuves gardez-vous de vos remises et transmissions ?
- Quelles sont, selon vous, les principales difficultés du circuit actuel ?

*(Guides complets par profil : document de travail de l'auteur, disponibles sur demande.)*

## Annexe C — Extrait anonymisé du registre

<div class="img-placeholder" data-h="8">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 8 cm]</div>

**Figure A1 : Extrait anonymisé du registre du secrétariat (annexe).**
Source : auteur, à partir des observations terrain (à insérer après anonymisation, si disponible).

## Annexe D — Table complète des transitions de statut

| Objet | Statut départ | Action | Statut arrivée | Rôle autorisé | Condition | Trace générée |
|---|---|---|---|---|---|---|
| Document | — | Réceptionner | RECU | Secrétaire, Secr. directrice | Document reçu | Réception |
| Document | RECU | Enregistrer | ENREGISTRE | Secrétaire, Secr. directrice | Métadonnées minimales saisies | Réception (complément) |
| Document | ENREGISTRE | Mettre en action | MIS_EN_ACTION | Bureau destinataire | Dossier pris en charge | Mise en action |
| Document + Tâche | MIS_EN_ACTION | Affecter | AFFECTE / AFFECTEE | Chef de bureau, Chef de division, Directrice | Responsable officiel désigné | Affectation |
| Tâche | AFFECTEE | Traiter | EN_COURS | Exécutant réel ou responsable | Travail démarré | Traitement |
| Document + Tâche | EN_TRAITEMENT / EN_COURS | Transmettre | TRANSMIS / EN_ATTENTE_VALIDATION | Acteur du périmètre | Travail jugé achevé | Transmission + confirmation |
| Document + Tâche | TRANSMIS | Demander validation | EN_ATTENTE_VALIDATION | Système ou transmetteur | Destinataire identifié | Entrée horodatée |
| Document + Tâche | EN_ATTENTE_VALIDATION | Valider | VALIDE / TERMINEE | Validateur du niveau courant | Décision favorable | Validation |
| Document + Tâche | EN_ATTENTE_VALIDATION | Rejeter | REJETE / REJETEE | Validateur du niveau courant | Motif obligatoire | Rejet + motif |
| Document + Tâche | EN_ATTENTE_VALIDATION | Retourner pour correction | RETOURNE_CORRECTION | Validateur du niveau courant | Motif obligatoire | Rejet (retour) + motif |
| Document + Tâche | RETOURNE_CORRECTION | Traiter à nouveau | EN_TRAITEMENT / EN_COURS | Exécutant réel | Corrections engagées | Traitement (lié au retour) |
| Document + Tâche | tout statut actif | Déclarer blocage | BLOQUE / BLOQUEE | Tout acteur ou système | Motif obligatoire | Blocage + motif |
| Document + Tâche | BLOQUE / BLOQUEE | Reprendre | (statut précédent) | Acteur concerné ou hiérarchie | Motif levé | Reprise |
| Document | VALIDE (niveau 3) | Clôturer | CLOTURE | Clôtureur autorisé | Décision finale rendue | Clôture |
| Document | CLOTURE | Archiver | ARCHIVE | Bureau Archives / clôtureur | Classement effectué | Clôture (complément) |

## Annexe E — Dictionnaire des données (résumé)

Le dictionnaire des données complet (14 entités, champs, types, contraintes et exemples) constitue un document de conception de l'auteur ; ses éléments essentiels sont résumés ici. À titre d'exemple, l'entité **HistoriqueAction**, cœur du système, comprend : le document concerné (obligatoire), la tâche concernée (facultative), l'événement canonique (l'un des neuf), le statut avant et après, l'auteur (obligatoire — l'utilisateur connecté), le motif (obligatoire pour rejet et blocage), les détails éventuels et l'horodatage. Cette table est en ajout seul : aucune entrée n'est modifiable ni supprimable.

*(Le dictionnaire complet sera joint en annexe de la version finale, avec le schéma de la base de données.)*

## Annexe F — Captures techniques supplémentaires

<div class="img-placeholder" data-h="8">[ESPACE RÉSERVÉ POUR IMAGE — hauteur : 8 cm]</div>

**Figure A2 : Captures techniques supplémentaires (annexe).**
Source : auteur, captures du prototype (structure du projet, configuration Docker, appels d'API — à insérer).

&nbsp;

*— Fin de la version provisoire —*
