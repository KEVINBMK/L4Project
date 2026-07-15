# Journal des décisions — Projet SYSTRA

## Objectif du journal

Ce fichier conserve les décisions importantes prises pendant la réflexion du projet : sujet, périmètre, acteurs, processus, marché, MVP, risques, modélisation, mémoire et future réalisation.

Règles d'utilisation :
- toute décision validée par l'orchestrateur intelligent est enregistrée ici ;
- une décision enregistrée ne peut être remise en cause que par une nouvelle décision qui la référence explicitement ;
- relire ce journal avant de commencer chaque nouvelle phase.

## Format d'une décision

### Décision n°X — Titre de la décision
- Date :
- Phase concernée :
- Agents consultés :
- Problème étudié :
- Options discutées :
- Décision retenue :
- Justification :
- Risques :
- Conséquences sur le mémoire :
- Conséquences sur le futur prototype :

## Décisions prises

### Décision n°1 — Orientation centrale du projet SYSTRA
- **Date :** 9 juillet 2026
- **Phase concernée :** cadrage du problème (phase 1)
- **Agents consultés :** Orchestrateur intelligent, Analyste métier administration publique, Rapporteur universitaire exigeant, Expert rédaction mémoire
- **Problème étudié :** clarification du problème central du mémoire et du positionnement du système
- **Options discutées :**
  1. simple application de gestion des tâches ;
  2. système de traçabilité administrative ;
  3. outil complet de transformation numérique de l'administration.
- **Décision retenue :** positionner SYSTRA comme un **système de traçabilité administrative et de mémoire numérique minimale** pour les documents, tâches, validations et responsabilités réelles.
- **Justification :** ce positionnement est plus fort, plus adapté au terrain (DANTIC : pas de scanner, budget limité, supports dispersés), plus défendable devant un jury et plus utile aux institutions.
- **Risques :** sujet trop large si l'on veut tout traiter (archivage complet, réforme organisationnelle, transformation numérique globale).
- **Conséquences sur le mémoire :** rester centré sur traçabilité, suivi, validation, responsabilité et contrôle des processus ; écarter tout ce qui relève de la réforme administrative ou de la numérisation intégrale des contenus.
- **Conséquences sur le futur prototype :** construire d'abord un MVP simple centré sur documents, tâches, validations, historique et indicateurs.

### Décision n°2 — Méthode d'analyse terrain
- **Date :** 9 juillet 2026
- **Phase concernée :** analyse terrain (phase 2)
- **Agents consultés :** Orchestrateur intelligent, Expert validation terrain, Analyste métier administration publique, Expert données et indicateurs, Rapporteur universitaire exigeant
- **Problème étudié :** comment observer et mesurer le fonctionnement réel des circuits administratifs de la DANTIC
- **Options discutées :**
  1. observation complète de tous les bureaux ;
  2. étude ciblée de quelques circuits représentatifs ;
  3. collecte minimale par entretiens uniquement.
- **Décision retenue :** méthode d'**étude ciblée** — observer 2 à 3 circuits représentatifs (priorité : note/dossier à valider, puis accusé de réception, puis demande de stage), suivre un mini-échantillon de 5 à 10 cas documentés avec la grille d'observation, mesurer une baseline obligatoire (B1-B6 : volumes, taux d'enregistrement, délais, retours, test de reconstituabilité de 5 documents anciens), compléter par des entretiens semi-directifs tracés par écrit auprès de 3 à 6 profils.
- **Justification :** l'observation exhaustive de tous les bureaux est irréaliste (temps et accès limités) ; la collecte purement déclarative ne fournit aucune preuve mesurable ; l'étude ciblée concilie faisabilité, valeur de preuve pour le mémoire et matière suffisante pour la conception.
- **Risques :** échantillon réduit (résultats à présenter comme ordres de grandeur d'une étude de cas, jamais comme statistiques) ; effet de l'observateur sur les pratiques ; données sensibles (tâches hors attribution) possiblement inaccessibles — repli qualitatif prévu ; dépendance à l'accès réel de Kevin au terrain.
- **Conséquences sur le mémoire :** le chapitre méthodologie décrira précisément échantillon, période, protocole et limites ; le test de reconstituabilité des parcours (indicateur I4) devient la preuve centrale du problème ; toute donnée non collectée sera déclarée comme limite, pas masquée.
- **Conséquences sur le futur prototype :** les circuits observés et la baseline définiront les statuts, événements et indicateurs du MVP ; les indicateurs terrain I1-I6 seront réutilisés tels quels pour la comparaison avant/après SYSTRA.

### Décision n°3 — Prise en compte de l'absence de données structurées (constat P11)
- **Date :** 9 juillet 2026
- **Phase concernée :** analyse terrain (phase 2) — avec effet sur toutes les phases suivantes
- **Agents consultés :** Orchestrateur intelligent, Expert validation terrain, Expert données et indicateurs, Analyste métier administration publique, Rapporteur universitaire exigeant
- **Problème étudié :** l'administration observée ne suit pas ses données de manière structurée ou régulière ; il n'existe pas de suivi précis de l'étape où se trouve un document, des durées de séjour chez chaque acteur, des motifs de retard, de l'exécutant réel, du nombre de retours ni des délais de validation. Seules des traces simples existent : date de réception ou de mise en action, date de remise/transmission, mention occasionnelle d'un retard, observation ponctuelle (registre, cahier, post-it). Les délais sont souvent connus verbalement mais non mesurés.
- **Options discutées :**
  1. maintenir la baseline initiale en supposant les données disponibles ;
  2. renoncer à toute mesure et se contenter d'entretiens qualitatifs ;
  3. baseline construite à partir des traces minimales, avec classement des données par disponibilité et indicateurs progressifs.
- **Décision retenue :** option 3 — classer chaque donnée par disponibilité réelle (A : disponible dans les traces simples ; B : reconstituable par comptage/suivi de cas pendant l'étude ; C : non mesurable avant SYSTRA), étiqueter l'origine de chaque chiffre (relevé, comptage observé, déclaratif), et organiser les indicateurs en trois paliers progressifs (calculables maintenant / sur les cas suivis / seulement avec SYSTRA). Le problème est ajouté au contexte comme **P11** et la liste canonique des événements que SYSTRA enregistrera est fixée : réception, mise en action, affectation, traitement, transmission, validation, rejet, blocage, clôture.
- **Justification :** supposer des statistiques inexistantes aurait rendu la baseline infaisable et le mémoire attaquable ; renoncer à mesurer aurait privé le mémoire de preuves. L'option 3 est réaliste et transforme la contrainte en argument : documenter ce qui est impossible à mesurer aujourd'hui (niveau C) constitue la preuve même du problème.
- **Risques :** baseline partiellement déclarative (qualité de preuve moindre, à étiqueter honnêtement) ; tentation de présenter des estimations verbales comme des mesures ; échantillon réduit pour le palier 2.
- **Conséquences sur le mémoire :** l'apport de SYSTRA est reformulé comme **double** : (1) rendre les documents et tâches traçables, (2) rendre les délais, responsabilités et blocages mesurables — le système ne se contente pas d'exploiter des données, il **crée une mémoire administrative minimale** là où elle n'existe pas. Le chapitre méthodologie distinguera les trois qualités de preuve (relevé / observé / déclaratif) et la démonstration de l'amélioration inclura le passage « non mesurable → mesurable ».
- **Conséquences sur le futur prototype :** le MVP devra enregistrer les neuf événements canoniques dès la première version ; les indicateurs du palier 3 (délais par étape, séjours par acteur, alertes de blocage) deviennent des fonctions du système, pas des prérequis de l'étude ; la saisie doit rester minimale puisque les utilisateurs ne tiennent aujourd'hui presque aucun suivi.

### Décision n°4 — Acteurs et responsabilités à retenir
- **Date :** 9 juillet 2026
- **Phase concernée :** acteurs et responsabilités (phase 3)
- **Agents consultés :** Orchestrateur intelligent, Expert gouvernance administrative, Analyste métier administration publique, Expert processus et workflow, Expert validation terrain, Rapporteur universitaire exigeant
- **Problème étudié :** distinction entre responsabilités officielles et responsabilités réelles dans les circuits administratifs de la DANTIC (tâches exécutées hors attribution, titulaires absents, écarts invisibles dans les registres actuels)
- **Options discutées :**
  1. ne suivre que les postes officiels ;
  2. suivre les exécutants réels ;
  3. suivre les deux avec prudence.
- **Décision retenue :** option 3 — **suivi prudent de la double responsabilité**. SYSTRA enregistre le responsable officiel (par activité type, issu des attributions) ET l'exécutant réel (auteur factuel de chaque événement), avec motif d'écart facultatif choisi dans une liste neutre (délégation, absence, appui, urgence) et restitution **agrégée par processus ou bureau uniquement** (jamais de classement individuel). Sept rôles situationnels structurent le modèle : responsable officiel, exécutant réel, transmetteur, validateur, correcteur (retour), point de blocage, clôtureur. Acteurs du MVP : secrétaire, agent, chef de bureau, chef de division, secrétaire de la directrice, directrice, administrateur système. Acteurs secondaires (hors MVP) : Secrétariat Général (destinataire d'informations), auditeur (lecture seule en version standard), demandeurs externes (jamais utilisateurs). Définition retenue de la responsabilité réelle : fait, constaté par l'enregistrement d'un événement, qu'une personne a effectivement accompli une activité, indépendamment de l'attribution officielle — donnée factuelle, située et neutre. La matrice des responsabilités (8 colonnes, 13 activités) du livrable 03 devient la référence du projet.
- **Justification :** ne suivre que les postes officiels masquerait la réalité du terrain et priverait le projet de son originalité (la distinction officiel/réel est au cœur du sujet) ; suivre les exécutants réels sans précaution exposerait les personnes, créerait des conflits et ferait échouer l'adoption. Le suivi prudent concilie vérité factuelle, éthique et acceptabilité.
- **Risques :** saisie stratégique (s'attribuer ou non un traitement) ; refus de déclarer les écarts ; détournement des traces à des fins d'accusation personnelle ; attributions officielles non encore vérifiées sur les textes organiques de la DANTIC.
- **Conséquences sur le mémoire :** distinguer explicitement acteur métier et utilisateur du système ; vocabulaire strictement factuel (« point d'attente », « écart d'exécution » — jamais « fautif », « coupable ») ; déclarer en limites la dépendance à la saisie et l'absence éventuelle des textes d'attributions ; la matrice des responsabilités (colonne « trace actuelle » presque vide) devient une pièce maîtresse du chapitre d'analyse de l'existant.
- **Conséquences sur le futur prototype :** chaque événement enregistre son auteur (exécutant réel) ; le responsable officiel est paramétré par activité type ; motif d'écart facultatif en liste déroulante ; indicateurs agrégés uniquement ; l'administrateur gère les comptes mais n'a aucun droit sur les dossiers ; l'historique est en ajout seul ; la matrice des permissions fonctionnelles (livrable 03, section 15) sert de base à la phase sécurité.

### Décision n°5 — Circuits administratifs à retenir
- **Date :** 9 juillet 2026
- **Phase concernée :** circuits administratifs AS-IS / TO-BE (phase 4)
- **Agents consultés :** Orchestrateur intelligent, Expert processus et workflow, Analyste métier administration publique, Expert gouvernance administrative, Expert données et indicateurs, Expert validation terrain, Rapporteur universitaire exigeant
- **Problème étudié :** formalisation des circuits administratifs actuels (AS-IS) et amélioration proposée (TO-BE) pour les trois circuits représentatifs retenus en phase 2
- **Options discutées :**
  1. modéliser l'ensemble des circuits possibles de la DANTIC ;
  2. retenir trois circuits représentatifs (accusé de réception, demande de stage, note/dossier à valider) ;
  3. retenir un seul circuit central.
- **Décision retenue :** option 2 — conserver les **trois circuits représentatifs** avec leurs cycles de vie complets : **13 statuts** pour le document (RECU, ENREGISTRE, MIS_EN_ACTION, AFFECTE, EN_TRAITEMENT, TRANSMIS, EN_ATTENTE_VALIDATION, RETOURNE_CORRECTION, REJETE, BLOQUE, VALIDE, CLOTURE, ARCHIVE), **9 statuts** pour la tâche (CREEE, AFFECTEE, EN_COURS, EN_ATTENTE_VALIDATION, RETOURNEE_CORRECTION, REJETEE, BLOQUEE, TERMINEE, CLOTUREE), et les **9 événements canoniques** confirmés comme obligatoires au MVP. Le circuit 3 (note/dossier à valider) est désigné circuit de référence car il mobilise l'intégralité des événements et rôles situationnels ; le circuit 1 reste volontairement simplifié (illustration rapide) ; le circuit 2 sert d'exemple intermédiaire pédagogique pour le mémoire.
- **Justification :** modéliser l'ensemble des circuits est irréaliste et redondant (le circuit 3 couvre déjà tous les cas de figure) ; se limiter à un seul circuit central priverait le mémoire de la diversité nécessaire pour illustrer un circuit court sans validation (circuit 1), un circuit avec décision externe (circuit 2) et un circuit complet à trois niveaux de validation (circuit 3).
- **Risques :** le délai de référence du blocage (proposé à 5 jours ouvrés) reste une hypothèse non validée sur le terrain ; la densité des 13 statuts document risque d'alourdir le mémoire si présentée sans simplification ; la donnée d'exécution hors attribution (rupture RU4/RU9) reste sensible et dépend de la qualité de la saisie.
- **Conséquences sur le mémoire :** présenter un cycle de vie simplifié (6-7 statuts macro) dans le corps du texte et le détail complet en annexe ou section technique (recommandation du rapporteur) ; le tableau AS-IS/TO-BE et la table des transitions deviennent les pièces centrales du chapitre de conception, démontrant que le sujet est informatique et pas seulement administratif ; le vocabulaire des blocages reste strictement factuel, jamais imputatif.
- **Conséquences sur le futur prototype :** les statuts et la table des transitions du livrable 04 deviennent la base directe des diagrammes d'activité et d'états (phase 14) ; les modules fonctionnels (phase 9) devront s'appuyer sur les objets document, tâche, validation et événement de traçabilité déjà esquissés ; l'archivage est traité comme une extension de la clôture, pas comme un événement distinct, pour garder le MVP minimal.

### Décision n°6 — Proposition de valeur de SYSTRA
- **Date :** 9 juillet 2026
- **Phase concernée :** proposition de valeur (phase 5)
- **Agents consultés :** Orchestrateur intelligent, Expert innovation publique, Expert marketing B2B/B2G, Expert commercial institutionnel, Expert modèle économique, Expert produit MVP, Expert données et indicateurs, Rapporteur universitaire exigeant
- **Problème étudié :** clarification de ce que SYSTRA apporte réellement aux institutions et au mémoire
- **Options discutées :**
  1. simple application de tâches ;
  2. outil de suivi documentaire isolé ;
  3. mémoire administrative minimale et outil de contrôle des processus.
- **Décision retenue :** option 3 — SYSTRA est retenu comme **système de traçabilité, de mémoire numérique minimale et de contrôle des processus**, intégrant simultanément la traçabilité des documents et tâches, la mesure des délais et blocages, et la visibilité des responsabilités officielle/réelle. Proposition de valeur principale adoptée : « SYSTRA rend visible, daté et vérifiable ce qui aujourd'hui se perd dans la mémoire des personnes et sur des supports dispersés : SYSTRA permet à toute organisation administrative de Kinshasa de savoir, à tout moment, où se trouve un dossier, qui l'a réellement traité, combien de temps il y est resté et quelle décision a été prise — sans exiger de scanner, d'infrastructure lourde ni de bouleversement des circuits existants. » Les bénéfices mesurables (reliés aux indicateurs I1-I6 et à la table de correspondance de la phase 4) et les apports académique/informatique/institutionnel sont retenus pour le mémoire ; les formulations commerciales (slogans, argumentaire de vente) sont réservées aux phases marché et commercial.
- **Justification :** l'option 1 réduirait le projet à un logiciel banal, sans originalité défendable ; l'option 2 ne couvrirait pas la dimension responsabilité, pourtant centrale depuis la phase 3 ; l'option 3 est la seule cohérente avec l'ensemble des décisions précédentes (n°1 positionnement, n°3 création de mémoire, n°4 double responsabilité, n°5 circuits complets).
- **Risques :** confusion possible entre matériel académique et matériel commercial si les deux registres ne sont pas clairement séparés dans la rédaction ; tentation de présenter les bénéfices qualitatifs comme déjà démontrés plutôt que comme des effets attendus ; risque de surpromesse si la section « ce que SYSTRA ne promet pas » n'est pas conservée intégralement dans le mémoire.
- **Conséquences sur le mémoire :** le chapitre de conception s'appuie sur la proposition de valeur principale et les comparaisons avec les pratiques actuelles (cahier, WhatsApp, Excel, appli de tâches, GED) pour démontrer l'originalité de la solution ; les bénéfices qualitatifs sont présentés comme des effets attendus, non comme des résultats acquis ; la section « ce que SYSTRA ne promet pas » est conservée intégralement dans le chapitre des limites.
- **Conséquences sur le futur prototype :** les bénéfices mesurables (section 15 du livrable 05) confirment la liste des indicateurs à instrumenter en priorité dans le MVP ; les comparaisons avec les outils existants orientent les fonctions minimales à prévoir (numérotation automatique, historique en ajout seul, transmission à deux faces) pour que SYSTRA dépasse réellement le cahier, Excel et WhatsApp dès sa première version.

### Décision n°7 — Intégration obligatoire d'un prototype MVP conforme aux critères L4
- **Date :** 10 juillet 2026
- **Phase concernée :** alignement aux critères L4 FASI (livrable transversal `00_ALIGNEMENT_CRITERES_L4.md`)
- **Agents consultés :** Orchestrateur intelligent, Rapporteur universitaire exigeant, Expert produit MVP, Ingénieur logiciel, Architecte système d'information
- **Problème étudié :** conformité du projet SYSTRA aux critères d'acceptabilité des projets Génie Logiciel L4 FASI (Université Protestante au Congo, Commission de suivi des projets, décembre 2024) — le rapport d'alignement conclut : 0 critère conforme, 7 préparés, 9 non couverts, car aucun prototype n'existe.
- **Options discutées :**
  1. rester sur une conception théorique ;
  2. produire un prototype partiel ;
  3. produire un MVP fonctionnel conforme aux critères.
- **Décision retenue :** option 3 — le projet SYSTRA doit inclure un **prototype MVP fonctionnel** couvrant les critères essentiels : base PostgreSQL, authentification, rôles/permissions, CRUD, API REST (création et consommation d'une API externe), interface responsive, backoffice, historique en ajout seul, transactions et jointures, tests unitaires, Docker, GitHub et déploiement en ligne (instance de démonstration) doublé d'une installation locale pour la DANTIC.
- **Justification :** les critères FASI évaluent un logiciel réalisé et démontrable, pas seulement une conception. Le prototype est donc indispensable pour rendre le projet acceptable. Le travail conceptuel des phases 1 à 5 prépare déjà directement 7 critères sur 16 (modèle de données, rôles/permissions, transactions/jointures, backoffice, authentification) : la marche est haute mais franchissable.
- **Risques :** surcharge de travail si le périmètre est trop large (risque RNC5 du rapport d'alignement) ; risque de coder sans spécification claire si les phases modules/données/architecture/modélisation ne sont pas terminées avant le développement ; risque de ne pas terminer le déploiement ou les tests (critères périphériques classiquement sacrifiés : API externe, tests, Docker).
- **Conséquences sur le mémoire :** le mémoire doit annoncer clairement la conception **et** la réalisation d'un prototype MVP ; les phases restantes (modules fonctionnels, données minimales, architecture, modélisation) sont désormais conduites comme la spécification directe du prototype.
- **Conséquences sur le futur prototype :** le MVP est limité au **circuit de référence note/dossier à valider** (circuit 3, Décision n°5), avec extension minimale aux deux autres circuits (variantes de paramétrage, pas de code supplémentaire) ; le périmètre de 20 points du rapport d'alignement (section 9) sert de liste de référence ; le plan de tests dérive de la table des transitions du livrable 04.

### Décision n°8 — Formulation officielle du sujet
- **Date :** 10 juillet 2026
- **Phase concernée :** alignement académique et technique
- **Agents consultés :** Orchestrateur intelligent, Rapporteur universitaire exigeant, Expert rédaction mémoire, Ingénieur logiciel
- **Problème étudié :** rendre le titre du projet cohérent avec les critères L4 Génie Logiciel (décision D-B du rapport d'alignement : un titre limité à la « conception » expose le projet à l'objection « vous avez conçu, mais le critère exige de livrer »).
- **Options discutées :**
  1. garder une formulation centrée uniquement sur la conception ;
  2. adopter une formulation incluant conception et réalisation ;
  3. réduire le titre à une simple application de gestion des tâches.
- **Décision retenue :** option 2 — retenir officiellement le titre : **« Conception et réalisation d'une application web de traçabilité administrative pour le suivi des documents, tâches, validations et responsabilités dans une direction publique : cas de la DANTIC du Ministère du Plan à Kinshasa. »**
- **Justification :** cette formulation montre clairement que le projet inclut à la fois une analyse/conception et un prototype logiciel fonctionnel, conformément aux critères Génie Logiciel L4 FASI. Elle corrige aussi la faiblesse « titre trop large vs terrain unique » relevée par le rapporteur dès la phase 1 : le cas DANTIC est désormais annoncé dans le titre (étude de cas assumée), et « application web » remplace « système informatisé », plus vague. L'option 3 aurait détruit l'originalité du sujet (traçabilité, double responsabilité), contraire à la Décision n°6.
- **Risques :** titre assez long ; nécessité de produire réellement un prototype fonctionnel (engagement pris en Décision n°7) ; l'ancienne formulation subsiste dans les prompts des fichiers agents (non modifiables par consigne) — à corriger mentalement lors de leur utilisation.
- **Conséquences sur le mémoire :** le mémoire devra présenter la conception **et** la réalisation du prototype MVP ; la problématique et les objectifs du livrable 01 restent valides sur le fond mais l'objectif général est reformulé (« concevoir et réaliser une application web… ») ; l'expression « amélioration du contrôle des processus » reste un objectif de fond, désormais porté par le corps du mémoire plutôt que par le titre.
- **Conséquences sur le futur prototype :** le développement du MVP devient obligatoire pour respecter les critères ; la nature « application web » est actée (cohérente avec la stack recommandée dans le rapport d'alignement : PostgreSQL, MVC, responsive, API REST, déploiement en ligne).

### Décision n°9 — Périmètre MVP conforme aux critères L4
- **Date :** 10 juillet 2026
- **Phase concernée :** périmètre MVP (livrable `07_PERIMETRE_MVP.md`)
- **Agents consultés :** Orchestrateur intelligent, Ingénieur logiciel, Architecte système d'information, Expert produit MVP, Expert données et indicateurs, Rapporteur universitaire exigeant
- **Problème étudié :** définition du prototype minimal permettant de respecter les 16 critères Génie Logiciel L4 FASI sans rendre le projet trop large pour un étudiant seul
- **Options discutées :**
  1. réaliser tous les circuits comme des développements distincts ;
  2. réaliser seulement le circuit note/dossier à valider ;
  3. réaliser un MVP centré sur un circuit de référence avec variantes simples.
- **Décision retenue :** option 3 — MVP centré sur le **circuit de référence note/dossier à valider**, implémenté complètement (9 événements canoniques, transitions contrôlées par la table du livrable 04, historique en ajout seul, 3 niveaux de validation), les circuits accusé de réception et demande de stage étant traités comme des **types de documents paramétrés** sans code spécifique. Périmètre fermé : 12 modules fonctionnels, 10 modules techniques, 13 écrans, 10 règles métier, ~10 entités (livrable 07). Décisions techniques actées simultanément : **D-C** stack définitive Laravel 11 + PostgreSQL 16 + Bootstrap 5 (PHPUnit, JWT, repli Django uniquement si blocage constaté en semaine 0 d'apprentissage) ; **D-D** déploiement double : instance de démonstration en ligne + installation locale docker-compose pour la DANTIC ; **D-E** API externe consommée : Nager.Date (jours fériés) pour le calcul des délais de blocage en jours ouvrés, avec cache local de repli ; **D-F** dépôt Git distant : GitHub, créé avant la première ligne de code.
- **Justification :** réaliser les trois circuits comme des développements distincts triplerait le travail pour une même mécanique (événement + transition + historique) ; se limiter au seul circuit 3 sans variantes affaiblirait la démonstration devant le jury. Le circuit de référence mobilise déjà l'intégralité du modèle (Décision n°5) et couvre les 16 critères FASI ; les variantes paramétrées montrent la généralité sans coût de développement. Laravel l'emporte sur Django et Spring Boot pour l'hébergement low-cost (critère C4), la couverture native des critères FASI et la disponibilité des compétences PHP à Kinshasa.
- **Risques :** périmètre en limite haute pour un étudiant seul (13 écrans) — mitigé par l'ordre de construction par valeur (document/statuts/historique d'abord, rapports sacrifiables) ; chaîne d'ingénierie reportée en fin de projet — mitigé par le jalon impératif « GitHub + Docker + premier test vert avant le premier écran » ; compétence Laravel à acquérir — mitigé par une semaine 0 d'apprentissage avec décision de repli verrouillée à son issue ; API externe indisponible le jour J — mitigé par le cache local des jours fériés.
- **Conséquences sur le mémoire :** le livrable 07 devient la spécification de référence citée dans le chapitre de réalisation ; le tableau critère par critère (section 3 du livrable) sert de preuve de conformité ; le plan de démonstration de 7 minutes structure la soutenance ; chaque critère devra être démontrable le jour J (réserve du rapporteur), pas seulement présent dans le code.
- **Conséquences sur le futur prototype :** le développement suit l'ordre de construction par valeur ; la table des transitions est implémentée comme référentiel unique (une seule fonction de changement de statut) ; aucun module ne peut être ajouté sans nouvelle décision enregistrée dans ce journal ; les phases suivantes (modules fonctionnels détaillés, données minimales, modélisation) constituent la spécification complète avant la première ligne de code.

### Décision n°10 — Modules fonctionnels et techniques du MVP
- **Date :** 10 juillet 2026
- **Phase concernée :** modules fonctionnels détaillés (livrable `08_MODULES_FONCTIONNELS.md`)
- **Agents consultés :** Orchestrateur intelligent, Ingénieur logiciel, Architecte système d'information, Expert produit MVP, Expert données et indicateurs, Rapporteur universitaire exigeant
- **Problème étudié :** transformation du périmètre MVP en modules fonctionnels et techniques vérifiables, directement exploitables pour la modélisation et le codage
- **Options discutées :**
  1. détailler tous les modules possibles (y compris extensions futures) ;
  2. limiter les modules au strict minimum du circuit de référence sans distinction de priorité ;
  3. distinguer modules obligatoires (A), secondaires (B) et exclus, avec fiche détaillée par module.
- **Décision retenue :** option 3 — **20 modules fonctionnels** (MF01-MF20) et **12 modules techniques** (MT01-MT12) détaillés avec objectif, acteurs, entrées/sorties, règles, écrans, traces, tests et priorité. **17 modules fonctionnels en priorité A** (MF01-MF15, MF17, MF19) et **11 modules techniques en priorité A** (MT01-MT11) ; **3 modules fonctionnels en priorité B** (MF16 rapports, MF18 alertes, MF20 export) et **MT12** documentation. Pattern d'implémentation retenu : **service unique de transition + historique en transaction** (MF07 + MF13 + MT06). Ordre de construction en 17 étapes (Git/Docker jour 1 → métier → API/tests → déploiement). Checklist de 14 preuves pour la défense (P1-P14). Matrices modules/critères L4, modules/acteurs et modules/événements canoniques adoptées comme référence.
- **Justification :** l'option 1 diluerait le focus ; l'option 2 ne donnerait pas assez de matière pour coder sans improvisation. L'option 3 transforme le livrable 07 en spécification opérationnelle tout en gardant une soupape (priorité B) si le calendrier se resserre. Les 15 modules « métier » partagent une mécanique unique (événement → transition → historique), ce qui rend le volume acceptable pour un étudiant seul.
- **Risques :** charge cognitive élevée (20+12 modules) ; risque de duplication de logique si le service central n'est pas respecté ; matrice d'acteurs complexe (mitigé : implémenter 3 rôles d'abord, puis division/directrice) ; tentation de sacrifier tests et déploiement (mitigé : jalon tests + URL en ligne avant le tableau de bord).
- **Conséquences sur le mémoire :** le livrable 08 alimente le chapitre de conception détaillée et la section réalisation (modules implémentés vs exclus) ; les tableaux de correspondance (critères, acteurs, événements) sont repris en annexe ; le scénario de démonstration s'appuie sur la checklist P1-P14.
- **Conséquences sur le futur prototype :** aucune ligne de code avant la phase 9 (données minimales) au minimum ; implémentation selon l'ordre section 13 du livrable 08 ; ajout de module interdit sans nouvelle décision dans ce journal ; modules B sacrifiables dans l'ordre MF20 → MF16 → MF18 si retard.

### Décision n°11 — Données minimales et modèle informationnel du MVP
- **Date :** 10 juillet 2026
- **Phase concernée :** données minimales (livrable `09_DONNEES_MINIMALES.md`)
- **Agents consultés :** Orchestrateur intelligent, Expert données et indicateurs, Ingénieur logiciel, Architecte système d'information, Expert modélisation UML/Merise, Expert produit MVP, Rapporteur universitaire exigeant
- **Problème étudié :** définition des entités, champs, relations et contraintes nécessaires au MVP SYSTRA, en préparation du MCD, du MLD et des futures migrations PostgreSQL
- **Options discutées :**
  1. modèle très complet anticipant la version standard ;
  2. modèle minimal centré sur la seule traçabilité ;
  3. modèle hybride avec entités obligatoires et entités secondaires.
- **Décision retenue :** option 3 — modèle hybride de **14 entités** (16 tables avec les liaisons) : **11 entités obligatoires** (Utilisateur, Rôle, Permission, Bureau, TypeDocument, DocumentAdministratif, TacheAdministrative, Validation, HistoriqueAction, Statut + TransitionStatut, Motif) plus **JourFerieCache** (indispensable au repli hors ligne de l'API Nager.Date) ; **2 entités secondaires sacrifiables** (NotificationAlerte, Rapport — le rapport ne stocke que des paramètres, jamais de copie de données). Dictionnaire des données complet par entité (champs, types logiques, contraintes, exemples). **14 contraintes métier de données** (CM1-CM14), dont : transaction atomique statut + historique (CM5), historique en ajout seul (CM10), aucune suppression physique des objets sensibles (CM11), motif obligatoire pour rejet/retour/blocage (CM7-CM8). **Choix statuts** : tables de référence `statuts` et `transitions_statut` en base (référentiel unique des transitions, démontrable au jury pour le critère C1), doublées d'un enum PHP miroir pour les codes stables ; le champ `statut_courant` des documents/tâches est une dénormalisation assumée et documentée, la vérité restant dans l'historique. Double référence Utilisateur sur la tâche (`responsable_officiel_id`, `executant_reel_id`) comme traduction directe de la problématique. Jeu de démonstration défini : 7 utilisateurs métier + 1 admin, 4 bureaux, 3 types, 5 documents à stades variés, 8 tâches (dont 2 avec écart d'exécution), ~30 entrées d'historique, jours fériés RDC en cache.
- **Justification :** le modèle très complet violerait le principe des données minimales (P11 : chaque champ en trop est un risque de non-saisie) ; le modèle strictement minimal ne couvrirait ni les alertes ni les rapports attendus par la direction. Le modèle hybride découle mécaniquement des livrables 04 (statuts, transitions, événements) et 08 (modules) : chaque entité obligatoire est exigée par un module de priorité A, et tous les indicateurs sont calculables sans entité supplémentaire.
- **Risques :** incohérence entre `statut_courant` et l'historique si le service central de transition est contourné (mitigé : point d'écriture unique + test d'intégrité croisée) ; table des transitions incomplète en démonstration (mitigé : seeder copiant ligne à ligne la table du livrable 04 + test de complétude) ; granularité excessive des permissions (mitigé : plafond ~20 codes, repli par rôle+niveau accepté par le rapporteur) ; double référence utilisateur mal implémentée (mitigé : nommage explicite + cas de test dédié).
- **Conséquences sur le mémoire :** le dictionnaire des données et le schéma final figureront en annexe ; la dénormalisation `statut_courant` et la double référence responsable/exécutant sont présentées comme des choix de conception argumentés (traduction du sujet, pas bizarrerie technique) ; les sections MCD/MLD du livrable 09 alimentent directement le chapitre de conception.
- **Conséquences sur le futur prototype :** aucune migration Laravel avant validation du MCD/MLD en phase modélisation ; les 16 tables du MLD préliminaire servent de base aux migrations ; index prévu sur l'historique (document, date) ; le seeder de démonstration reprend exactement le jeu de données de la section 24 du livrable 09.

### Décision n°12 — Modélisation MCD / MLD / UML du MVP
- **Date :** 10 juillet 2026
- **Phase concernée :** modélisation (livrable `13_MODELISATION.md`)
- **Agents consultés :** Orchestrateur intelligent, Expert modélisation UML/Merise, Ingénieur logiciel, Architecte système d'information, Expert données et indicateurs, Expert produit MVP, Rapporteur universitaire exigeant
- **Problème étudié :** transformation des données minimales (livrable 09) et des modules fonctionnels (livrable 08) en modèles formels exploitables pour le mémoire et le prototype
- **Options discutées :**
  1. modèle complet avec toutes les entités et tous les diagrammes UML possibles ;
  2. modèle réduit centré sur documents/tâches/historique ;
  3. modèle hybride avec entités obligatoires et entités secondaires.
- **Décision retenue :** option 3, en continuité de la Décision n°11 — **MCD Merise de 15 entités** (13 obligatoires dont 3 référentiels, 2 secondaires sacrifiables : NotificationAlerte et Rapport), une seule association plusieurs-à-plusieurs (Rôle—Permission), règles de gestion RG1-RG10 annotées ; **MLD de 16 tables** en 3e forme normale avec dénormalisation documentée de `statut_courant` (garantie : point d'écriture unique TransitionService en transaction + test d'intégrité croisée), index de reconstitution `(document_id, survenu_le)` sur l'historique, contrainte CHECK « motif obligatoire si décision négative » ; **4 diagrammes UML retenus** (cas d'utilisation, activité du circuit de référence, classes conceptuel avec TransitionService, séquence principal alignée sur le plan de démonstration) livrés en **sources Mermaid**, MLD livré en **source dbdiagram.io** ; le **diagramme d'états est remplacé par la table des transitions** consolidée (statut départ, action, statut arrivée, rôle autorisé, condition, trace, erreur si interdite), chargée en base par seeder. Répartition actée : corps du mémoire = cas d'utilisation, activité, MCD simplifié (8 entités cœur), séquence, extrait des transitions ; annexes = modèles complets, dictionnaire, correspondance critères L4.
- **Justification :** le modèle complet aurait ajouté des diagrammes décoratifs (états, composants, déploiement) sans valeur pour un projet L4 ; le modèle réduit n'aurait pas couvert rôles/permissions et référentiels exigés par les critères. Le modèle hybride découle mécaniquement des livrables validés (04, 08, 09) : aucune invention nouvelle, donc risque de dérive minimal. La table des transitions est plus riche qu'un diagramme d'états (rôles, conditions, messages d'erreur) et directement testable puisque chargée en base.
- **Risques :** écart entre les modèles du mémoire et le code livré (mitigé : le MLD est la source directe des migrations ; toute divergence structurelle exigera une nouvelle décision) ; confusion diagramme de classes / MLD par le jury (mitigé : présentation conceptuel vs physique explicitée) ; cardinalités du double lien Tâche→Utilisateur mal dessinées (mitigé : associations nommées, multiplicités distinctes 1,1 vs 0,1) ; rendus Mermaid bruts peu esthétiques (mitigé : export d'images propres via mermaid.live et dbdiagram.io pour le document final).
- **Conséquences sur le mémoire :** le chapitre de conception s'appuie sur les 5 éléments retenus pour le corps du texte ; les annexes reçoivent les modèles complets ; trois argumentaires de soutenance sont préparés : dénormalisation `statut_courant`, remplacement du diagramme d'états par la table des transitions, include « Historiser l'action » comme signature du système ; le modèle présenté devra être celui du code réellement livré (révision du livrable en fin de développement si nécessaire).
- **Conséquences sur le futur prototype :** la modélisation est jugée suffisante pour commencer le développement — le prochain code écrit sera les migrations dérivées de la source dbdiagram.io (section 19 du livrable 13) ; l'ouverture du dépôt GitHub, l'initialisation docker-compose + Laravel + PostgreSQL et la semaine 0 d'apprentissage peuvent démarrer (étape 1 de l'ordre de construction du livrable 08) ; les phases 10-12 restantes (indicateurs, risques, architecture) sont des livrables courts complétables en parallèle.
