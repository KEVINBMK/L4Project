<div class="cover">

<div class="logo-placeholder">[Logo UPC à insérer]</div>

REPUBLIQUE DEMOCRATIQUE DU CONGO

UNIVERSITE PROTESTANTE AU CONGO

FACULTE DES SCIENCES INFORMATIQUES

Département : à compléter si nécessaire

&nbsp;

**« Conception et réalisation d'une application web de traçabilité administrative pour le suivi des documents, tâches, validations et responsabilités dans une direction publique : cas de la DANTIC du Ministère du Plan à Kinshasa. »**

&nbsp;

**SYSTRA — Système de Traçabilité Administrative**

&nbsp;

Mémoire présenté en vue de l'obtention du diplôme de licence en informatique

Option : Génie Logiciel

&nbsp;

Présenté par :

**BITUBISHA MBEMBA Kevin**

Promotion : L4 Informatique

&nbsp;

Directeur : à compléter

Encadreur : à compléter

&nbsp;

Année académique : 2025–2026

</div>

<div class="page-break"></div>

# Introduction générale

## 0.1. Contexte

Dans plusieurs administrations de Kinshasa, les documents ne disparaissent pas faute de règles. Les circuits existent : un courrier arrive, il est orienté, un agent le traite, un chef vérifie, la direction valide. En revanche, le suivi repose encore largement sur le papier, les cahiers, les post-it, les appels téléphoniques et les échanges informels.

Les observations menées à la **DANTIC**, direction du Ministère du Plan, montrent que les dossiers circulent et que le travail avance, mais que les informations de suivi restent difficiles à reconstituer. Lorsqu'il s'agit de déterminer où se trouve un document, qui l'a traité, pourquoi il est bloqué ou depuis combien de temps il attend une validation, les réponses demeurent souvent imprécises. On retrouve parfois une date dans un registre, une consigne sur un post-it ou une information transmise à l'oral. Aucun de ces éléments ne constitue, à lui seul, une mémoire fiable et consultable.

Ce mémoire s'appuie sur ce constat. Il vise la **conception et la réalisation** d'une application web de traçabilité administrative, appelée **SYSTRA**, pour suivre les documents, les tâches, les validations et les responsabilités dans une direction publique.

## 0.2. Problématique

Sur le terrain, l'absence de trace structurée produit des conséquences concrètes. Un dossier peut se perdre sans que son parcours soit reconstituable. Une validation peut rester en attente sans que le blocage soit localisable. Un motif de retour peut être communiqué oralement puis oublié. Une tâche peut être exécutée par une autre personne que le titulaire officiel, sans que cet écart soit visible.

Les pratiques actuelles — registre, cahier, post-it, WhatsApp, fichiers locaux — ne suffisent pas à produire une mémoire administrative exploitable. Une solution de type GED, fondée sur la numérisation complète des documents, n'est pas réaliste dans ce contexte : absence de scanner, budget limité, connectivité instable.

Il faut donc un système qui enregistre les **événements** du circuit plutôt que le contenu des documents.

**Question principale :** comment concevoir et réaliser une application web permettant de tracer le parcours des documents, tâches, validations et responsabilités afin d'améliorer le contrôle des processus administratifs dans une direction publique telle que la DANTIC ?

**Question secondaire :** quelles données minimales faut-il enregistrer pour rendre les documents reconstituables, les validations suivables et les blocages mesurables sans imposer une numérisation complète des documents ?

## 0.3. Hypothèse

**Hypothèse générale :** la mise en place d'une application web fondée sur l'enregistrement des événements administratifs essentiels permettrait de rendre les parcours des dossiers plus visibles, de localiser les blocages, de conserver les motifs de décision et d'améliorer le contrôle des processus administratifs.

**Hypothèses secondaires :**

- **H1 :** les pertes, retards et blocages proviennent principalement des étapes non tracées ;
- **H2 :** un ensemble réduit de métadonnées et d'événements suffit à reconstituer le parcours d'un dossier sans numériser son contenu.

## 0.4. Objectifs

**Objectif général :** concevoir et réaliser une application web de traçabilité administrative permettant de suivre les documents, tâches, validations et responsabilités dans une direction publique, à partir du cas de la DANTIC du Ministère du Plan à Kinshasa.

**Objectifs spécifiques :**

1. analyser le circuit administratif actuel de la DANTIC ;
2. identifier les données minimales nécessaires à la traçabilité ;
3. modéliser les acteurs, documents, tâches, validations, statuts et historiques ;
4. réaliser un prototype web conforme aux critères de Génie Logiciel L4 ;
5. évaluer la capacité du prototype à reconstituer le parcours d'un dossier.

## 0.5. Choix et intérêt du sujet

L'intérêt de ce sujet se situe à trois niveaux.

Sur le plan **pratique**, il répond à un problème réel observé dans une direction publique : retrouver un dossier, comprendre son parcours et localiser un blocage.

Sur le plan **informatique**, il concerne les données, les statuts, les transitions, les rôles, l'historique, les tableaux de bord et une application web complète. Il s'agit donc d'un problème de système d'information, et non d'un simple sujet administratif.

Sur le plan **académique**, il permet de mener une étude de cas, de modéliser un système (UML, Merise) et de produire un prototype défendable en Génie Logiciel.

## 0.6. Méthodologie

La démarche retenue combine l'observation du terrain, des entretiens avec les acteurs concernés, l'analyse des supports existants (registres, cahiers, pratiques de transmission), la modélisation des processus et des données, puis la réalisation progressive d'un prototype web.

Les données chiffrées de terrain seront *complétées après la collecte terrain*. Le prototype est actuellement en phase de conception ; sa réalisation suivra la validation des modèles présentés dans ce mémoire.

## 0.7. Délimitation du travail

L'étude porte sur la **DANTIC** du Ministère du Plan à Kinshasa. Le prototype MVP sera centré sur le circuit **note administrative / dossier à valider**.

Le système ne vise pas une GED complète, ni la signature électronique, ni la gestion de l'ensemble du ministère. Il trace les métadonnées et les événements du circuit, sans numériser le contenu des documents.

## 0.8. Subdivision du travail

Le mémoire est organisé en trois chapitres.

Le **chapitre I** présente le cadre d'étude, le problème observé et les fondements du système proposé.

Le **chapitre II** développera l'analyse terrain, la conception fonctionnelle, les règles métier et la modélisation complète (MCD, MLD, UML).

Le **chapitre III** présentera la réalisation du prototype, les résultats, la discussion, les limites et les perspectives.

<div class="page-break"></div>

# Chapitre I — Cadre d'étude, problème observé et fondements du système proposé

## I.1. Présentation du cadre d'étude

Le Ministère du Plan est l'une des institutions centrales de la République Démocratique du Congo. Il intervient notamment dans la planification du développement national. *(Présentation institutionnelle détaillée à compléter après vérification des textes officiels.)*

La **DANTIC** est une direction de ce ministère. Il ne s'agit pas d'un simple service, mais d'une direction composée de plusieurs bureaux, dont le Bureau Archives, le Bureau Réseaux et Systèmes, le Bureau Applications et le Bureau Secrétariat. D'autres bureaux peuvent exister ; leurs attributions exactes seront *complétées après vérification des textes officiels*.

La hiérarchie observée suit en général la chaîne suivante : agent, chef de bureau, chef de division, directrice, puis remontée éventuelle vers le Secrétariat Général. Le secrétariat constitue la porte d'entrée des documents.

## I.2. Fonctionnement administratif observé

Lorsqu'un document arrive à la DANTIC, il passe généralement d'abord par le secrétariat. Il peut y être noté dans un registre ou un cahier : date, numéro, désignation, provenance, destination. Ensuite, il est transmis au bureau concerné. Un agent le traite, prépare le dossier ou rédige la réponse, puis le remet à son chef de bureau.

Le chef vérifie le travail. Si celui-ci n'est pas conforme, il le retourne, parfois avec une mention sur un post-it, parfois à l'oral. Si le travail est correct, il le fait monter vers le chef de division, puis vers la direction. La directrice approuve, rejette ou oriente. Certaines informations remontent ensuite vers le Secrétariat Général.

Ce circuit existe. Les traces qui l'accompagnent, elles, restent faibles ou dispersées.

<div class="terrain-placeholder" data-h="6">[Image à insérer après anonymisation des documents terrain]</div>

**Figure 1 : Extrait anonymisé d'un registre ou cahier administratif.**
Source : auteur, observations terrain.

<div class="terrain-placeholder" data-h="5">[Image à insérer après anonymisation des documents terrain]</div>

**Figure 2 : Exemple anonymisé de post-it accompagnant un dossier.**
Source : auteur, observations terrain.

## I.3. Problème central constaté

L'observation de ce fonctionnement met en évidence plusieurs difficultés récurrentes. Un document peut être difficile à retrouver. Une validation peut rester longtemps en attente sans localisation précise du blocage. Un motif de retour peut être connu par l'agent concerné, mais ne laisse aucune trace durable. Parfois, le travail est réalisé par une autre personne que celle officiellement responsable, sans que cet écart apparaisse dans les supports existants.

Le tableau ci-dessous résume les principaux constats issus du terrain.

**Tableau 1 — Principaux problèmes observés**

| Code | Problème constaté |
|---|---|
| P1–P3 | Supports dispersés, pas d'archivage numérique, pas de scanner |
| P4–P6 | Absences, tâches hors attribution, responsabilités réelles invisibles |
| P7–P8 | Validations lentes, difficulté à savoir qui a fait quoi et pourquoi |
| P9 | Information éclatée entre papier, oral, WhatsApp et fichiers locaux |
| P10 | Direction sans vue fiable sur l'avancement des dossiers |
| P11 | Absence de données de suivi structurées |

Le problème central n'est donc pas l'absence d'organisation, mais l'**absence de mémoire administrative exploitable** : une mémoire permettant de reconstituer un parcours, de mesurer un délai, de conserver un motif et de localiser un blocage.

<div class="figure-block">

![Schéma du problème actuel](diagrammes/probleme_actuel.png)

**Figure 3 : Schéma conceptuel du problème actuel — circuit sans mémoire exploitable.**
Source : auteur, conception SYSTRA à partir des observations terrain.

</div>

## I.4. Le problème de suivi comme problème informatique

Ce constat n'est pas seulement administratif. Il constitue également un **problème informatique**.

Pour qu'un système puisse réellement aider la direction, il faut organiser des **données** : référence du document, type, bureau, acteurs, dates. Il faut gérer des **statuts** : reçu, en traitement, en attente de validation, bloqué, clôturé. Il faut enregistrer un **historique** infalsifiable : qui a fait quoi, quand, avec quelle décision. Il faut définir des **rôles** et des **droits** : la secrétaire enregistre, l'agent traite, le chef valide. Il faut contrôler les **transitions** : un dossier ne peut pas être clôturé s'il n'a pas été validé. Enfin, il faut permettre la **recherche** et produire des **indicateurs** simples.

Le problème observé sur le terrain appelle ainsi une solution de système d'information, et non seulement une amélioration des habitudes papier.

## I.5. Limites des supports actuels

Les outils utilisés aujourd'hui répondent à des besoins immédiats, mais chacun demeure incomplet.

**Tableau 2 — Limites des pratiques actuelles**

| Support | Ce qu'il permet | Ce qu'il ne permet pas |
|---|---|---|
| Registre papier | Noter l'arrivée d'un document | Suivre tout le parcours, rechercher rapidement, mesurer les délais |
| Post-it | Donner une consigne rapide | Conserver durablement le motif, le relier au dossier |
| Appels / WhatsApp | Transmettre une information urgente | Produire une preuve structurée et consultable |
| Excel / Word dispersés | Saisir localement | Donner une vue d'ensemble cohérente |
| GED classique | Archiver numériquement | Fonctionner sans scanner ni infrastructure lourde |

SYSTRA ne remplace pas le papier. Il complète le circuit en créant une trace numérique structurée des événements importants.

<div class="figure-block">

![Comparaison AS-IS et TO-BE](diagrammes/as_is_to_be.png)

**Figure 4 : Comparaison AS-IS / TO-BE du circuit note administrative / dossier à valider.**
Source : auteur, conception SYSTRA.

</div>

## I.6. Principe de la mémoire numérique minimale

Plutôt que de numériser tous les documents, SYSTRA enregistre uniquement les **événements importants** du parcours. Le document papier continue de circuler ; c'est sa trace qui devient numérique.

Concrètement, le système retient notamment :

- qu'un document a été **reçu** ;
- qu'il a été **affecté** à un responsable ;
- qu'il a été **traité** ;
- qu'il a été **transmis** ;
- qu'il a été **validé**, **rejeté**, **retourné pour correction** ou **bloqué** ;
- qu'il a été **clôturé**.

Chaque événement est daté, associé à son auteur et, si nécessaire, accompagné d'un motif. On parle ici de **mémoire numérique minimale** : un enregistrement suffisant pour reconstituer un parcours, sans exiger la numérisation du contenu.

## I.7. Données minimales à enregistrer

Pour répondre à la question secondaire du mémoire, un ensemble réduit de données suffit.

**Tableau 3 — Données minimales du système SYSTRA**

| Donnée | Utilité |
|---|---|
| Référence | Identifier chaque dossier de façon unique |
| Type | Distinguer note, demande, accusé de réception, etc. |
| Date | Situer l'événement dans le temps |
| Provenance / destination | Savoir d'où vient le dossier et où il va |
| Bureau | Limiter la visibilité et les statistiques par unité |
| Responsable officiel | Titulaire prévu de la tâche |
| Exécutant réel | Personne qui a effectivement traité |
| Statut | État courant du document ou de la tâche |
| Motif | Justifier un retour, un rejet ou un blocage |
| Historique | Reconstituer tout le parcours |

Ces données alimenteront la base PostgreSQL du prototype et les écrans de consultation.

## I.8. Responsabilité officielle et responsabilité réelle

Dans l'administration, deux réalités coexistent souvent.

La **responsabilité officielle** désigne la personne prévue par les attributions pour traiter une tâche. La **responsabilité réelle** désigne celle qui exécute effectivement le travail. Sur le terrain, l'écart entre les deux est fréquent : un agent peut être absent et un collègue peut assurer le traitement. Le dossier avance, mais cette substitution n'est pas toujours tracée.

SYSTRA prévoit d'enregistrer les deux champs. L'objectif n'est pas de surveiller les agents individuellement. Il s'agit de rendre visible le **fonctionnement réel du processus** : l'étape où le dossier s'arrête, la durée de l'attente et les motifs de retour en correction.

## I.9. Premiers choix de conception du système

À ce stade, les premiers choix de conception sont les suivants.

SYSTRA sera une **application web** accessible selon le rôle de l'utilisateur. Chaque personne se connectera avec un compte : secrétaire, agent, chef de bureau, chef de division, directrice, administrateur. Le système gérera des **documents**, des **tâches**, des **statuts**, un **historique** en ajout seul et des **tableaux de bord** simples.

Le prototype visé sera un **MVP** : le plus petit système capable de démontrer la traçabilité complète d'une note administrative ou d'un dossier à valider. Les autres circuits pourront ensuite être ajoutés comme variantes.

Les diagrammes ci-dessous présentent les premières propositions de conception.

### I.9.1. Cas d'utilisation provisoires

<div class="figure-block">

![Cas d'utilisation SYSTRA](diagrammes/cas_utilisation.png)

**Figure 5 : Diagramme de cas d'utilisation provisoire du MVP SYSTRA.**
Source : auteur, conception SYSTRA.

</div>

### I.9.2. Activité du circuit de référence

<div class="figure-block">

![Activité du circuit](diagrammes/activite_circuit_reference.png)

**Figure 6 : Diagramme d'activité provisoire — circuit note / dossier à valider.**
Source : auteur, conception SYSTRA.

</div>

## I.10. Synthèse du chapitre

Ce premier chapitre a montré que la DANTIC dispose d'un circuit administratif réel, mais d'une mémoire de suivi très fragile. Les documents circulent ; les traces, elles, restent dispersées. Il ne s'agit pas seulement d'un problème de gestion administrative : il s'agit aussi d'un problème de données, de statuts, d'historique, de rôles et de transitions.

La solution proposée, SYSTRA, repose sur une idée simple : enregistrer les événements essentiels du parcours sans numériser les contenus. Cette mémoire numérique minimale doit permettre de retrouver un dossier, de comprendre son historique, de conserver les motifs de décision et de donner à la direction une base factuelle pour piloter ses processus.

Le chapitre II poursuivra ce travail en approfondissant l'analyse terrain, en détaillant les acteurs et les circuits, puis en présentant la modélisation complète du système avant la réalisation du prototype.

<div class="page-break"></div>

# Éléments à compléter avant la version finale

| Élément | État actuel | Action à faire |
|---|---|---|
| Logo UPC | absent | insérer le fichier logo officiel |
| Directeur de mémoire | à compléter | ajouter le nom après confirmation |
| Encadreur | à compléter | ajouter le nom après confirmation |
| Département exact | à confirmer | compléter selon la faculté |
| Textes officiels de la DANTIC | à vérifier | compléter après consultation des textes officiels |
| Période de collecte terrain | à compléter | ajouter les dates réelles |
| Figure 1 registre/cahier | à insérer | photo anonymisée |
| Figure 2 post-it | à insérer | photo anonymisée |
| Données chiffrées terrain | à compléter | ajouter après observation |
| Diagrammes définitifs | provisoires | valider avec l'encadreur |
| Chapitre II | à développer | analyse, conception, MCD, MLD, UML |
| Chapitre III | à développer | réalisation, tests, déploiement, résultats |
