# 01 — Cadrage du problème SYSTRA

> Livrable de la phase 1, produit selon la méthode de l'orchestrateur intelligent.
> Agents consultés : 00 Orchestrateur intelligent, 01 Analyste métier administration publique, 12 Rapporteur universitaire exigeant, 13 Expert rédaction mémoire.
> Sources : `contexte/NOTES_TERRAIN_MINISTERE_DU_PLAN.md`, `contexte/PROBLEMES_OBSERVES.md`, `contexte/VISION_PROJET.md`, `contexte/GLOSSAIRE_ADMINISTRATIF.md`.
> Date : 9 juillet 2026.
>
> **Mise à jour du 9 juillet 2026 (Décision n°3)** : le constat P11 (absence de données de suivi structurées ; seules des traces simples existent) précise le cadrage. L'apport de SYSTRA est désormais formulé comme **double** : (1) rendre les documents et tâches traçables ; (2) rendre les délais, responsabilités et blocages **mesurables** — le système ne vient pas exploiter des données existantes, il **crée une mémoire administrative minimale** en enregistrant les événements : réception, mise en action, affectation, traitement, transmission, validation, rejet, blocage, clôture. Cette formulation renforce la section 8 (ce que SYSTRA résout) et l'hypothèse générale (section 13).
>
> **Mise à jour du 10 juillet 2026 (Décisions n°7 et n°8)** : le titre officiel du sujet devient **« Conception et réalisation d'une application web de traçabilité administrative pour le suivi des documents, tâches, validations et responsabilités dans une direction publique : cas de la DANTIC du Ministère du Plan à Kinshasa »**. Ce nouveau titre (1) intègre la réalisation d'un prototype MVP conforme aux critères Génie Logiciel L4 FASI, et (2) corrige la faiblesse « titre trop large vs terrain unique » relevée en section 16 : l'étude de cas DANTIC est désormais assumée dans le titre. L'objectif général (section 14) est reformulé en conséquence ; la problématique, les questions et hypothèses restent valides sur le fond.

---

## 1. Compréhension générale du problème

À la DANTIC (Ministère du Plan, Kinshasa), les documents administratifs circulent selon un circuit hiérarchique bien établi : arrivée au secrétariat, enregistrement partiel, traitement par un agent, vérification par le chef de bureau, confirmation par le chef de division, approbation par la directrice, remontée éventuelle au Secrétariat Général. Ce circuit **existe et fonctionne**, mais il ne laisse **presque aucune trace exploitable** : les supports sont dispersés (papier, cahier, post-it, WhatsApp, appels, fichiers locaux), l'enregistrement est irrégulier, les motifs de retour sont oraux, et rien ne mémorise durablement qui a fait quoi, quand, et avec quelle décision.

La conséquence n'est pas seulement documentaire : c'est une **perte de contrôle des processus**. Quand un document se perd, personne ne peut retracer son parcours. Quand une validation traîne, personne ne peut localiser ni mesurer le blocage. Quand une tâche est exécutée par quelqu'un d'autre que son titulaire officiel, cet écart reste invisible. La direction pilote ainsi sur des souvenirs et des déclarations, pas sur des faits.

## 2. Problème central

**L'absence d'une mémoire fiable des circuits administratifs — qui a fait quoi, quand, pourquoi et avec quelle décision — prive les responsables de la DANTIC de tout contrôle réel sur leurs processus : parcours des documents non reconstituables, validations non mesurables, responsabilités réelles invisibles.**

Le problème n'est pas le manque d'outils de gestion des tâches. C'est le manque de **traçabilité** : les événements administratifs (réception, transmission, vérification, retour, confirmation, approbation, rejet) se produisent sans être enregistrés de façon durable, reliée et consultable.

## 3. Symptômes observés

Issus de `contexte/PROBLEMES_OBSERVES.md` :

1. documents papier perdus, sans possibilité de retracer leur parcours (P2) ;
2. enregistrement irrégulier à l'arrivée : certains documents entrent sans trace (P1, P9) ;
3. instructions et motifs de retour portés par des post-it ou donnés oralement, puis perdus (P8, P9) ;
4. validations lentes ou bloquées sans que le blocage soit localisable (P7) ;
5. dossiers en attente lors des absences, sans mécanisme de suivi (P4) ;
6. tâches exécutées hors des attributions officielles, écart invisible dans les registres (P5, P6) ;
7. information dispersée entre papier, cahiers, WhatsApp, appels et fichiers locaux (P9) ;
8. incapacité de la direction à produire des rapports fiables sur les délais, volumes et blocages (P10).

## 4. Causes profondes

*Analyse de l'agent 01 (Analyste métier).* Derrière les symptômes, quatre causes structurelles :

1. **Absence de mémoire d'événements** : aucune pratique ni aucun support ne capture systématiquement les événements du circuit (remise, vérification, retour, transmission). Le registre du secrétariat, quand il est tenu, ne couvre que l'entrée, pas le parcours.
2. **Supports non reliés** : chaque support (cahier, post-it, WhatsApp) capture un fragment isolé ; aucun ne relie un document à ses tâches, ses validations et ses acteurs successifs.
3. **Contrainte matérielle assumée mais non contournée** : l'absence de scanner a conduit à renoncer à toute numérisation — alors que la traçabilité n'exige pas la numérisation des contenus, seulement l'enregistrement des métadonnées et des événements.
4. **Écart non instrumenté entre organisation officielle et fonctionnement réel** : les attributions officielles existent, mais rien ne permet de constater ni de mesurer qui exécute réellement les tâches, ni de gérer les délégations lors des absences.

## 5. Enjeux administratifs

- **Continuité du service** : un document perdu ou bloqué est un usager, un dossier ou une décision en souffrance ;
- **Redevabilité** : sans trace des décisions (qui a confirmé, retourné, approuvé), personne ne peut rendre compte ni être protégé par la preuve de son travail ;
- **Équité interne** : les agents réellement actifs ne sont pas reconnus ; les retards ne sont pas attribuables à leur véritable étape ;
- **Qualité du travail** : les motifs de retour non conservés empêchent les agents d'apprendre de leurs erreurs et font répéter les mêmes rejets.

## 6. Enjeux informatiques

Le sujet est un problème de **système d'information** à part entière :

- concevoir une **structure de données minimale** (documents, tâches, validations, acteurs, événements) capable de reconstituer tout parcours ;
- définir un **modèle d'états et de transitions** (statuts des documents et tâches, règles de passage, acteurs autorisés) ;
- garantir l'**intégrité de l'historique** (journal en ajout seul, jamais effacé) ;
- modéliser la **double responsabilité** (officielle vs réelle), problème de modélisation non trivial ;
- concevoir sous **contraintes fortes** : pas de scanner, internet instable, coupures, budget minimal, utilisateurs peu technophiles — des contraintes qui structurent l'architecture et l'ergonomie.

## 7. Enjeux institutionnels

- la DANTIC est une direction du **Ministère du Plan** : améliorer son contrôle interne a valeur d'exemple pour d'autres directions et ministères ;
- le problème observé (supports dispersés, pertes, validations bloquées) est **générique** dans les organisations de Kinshasa : administrations, universités, hôpitaux, ONG, communes ;
- le projet s'inscrit dans les dynamiques de **modernisation de l'administration** et d'e-gouvernement en RDC, avec une approche adaptée aux moyens réels plutôt qu'importée ;
- la remontée d'informations fiables vers le **Secrétariat Général** renforce la chaîne de décision de l'État.

## 8. Ce que SYSTRA cherche à résoudre

1. rendre les circuits administratifs **visibles** (où est chaque document, à quelle étape, chez qui) ;
2. constituer une **mémoire numérique minimale** des documents, tâches et validations (métadonnées et événements, sans numérisation) ;
3. **suivre les documents sans scanner** ;
4. tracer les **validations et leurs motifs** (confirmation, retour, rejet, approbation, orientation) ;
5. rendre visible l'écart entre **responsabilité officielle et responsabilité réelle** ;
6. **réduire les pertes** de documents (tout mouvement laissant une trace) ;
7. **identifier les blocages** et **mesurer les retards** ;
8. produire des **rapports utiles** à chaque niveau hiérarchique ;
9. donner à la direction un **contrôle des processus fondé sur des faits**.

## 9. Ce que SYSTRA ne cherche pas à résoudre

1. la **numérisation des contenus** des documents (pas de GED, pas d'archivage électronique intégral) ;
2. la **réforme de la structure administrative** : SYSTRA trace les circuits existants, il ne réorganise ni les bureaux ni les attributions ;
3. la **gestion des ressources humaines** (présences, paie, évaluation, sanction des personnes) ;
4. la **lutte contre la corruption** en tant que telle : la transparence produite peut y contribuer, mais ce n'est pas un objectif démontrable du mémoire ;
5. la **transformation numérique globale** du ministère ou de l'État ;
6. l'équipement matériel de la DANTIC (achat de scanners, réseau, énergie).

## 10. Problématique proposée

*Formulation de l'agent 13 (Rédaction mémoire), après critique de l'agent 12.*

Dans les organisations de Kinshasa, illustrées par la DANTIC du Ministère du Plan, les circuits administratifs reposent sur des supports dispersés et non reliés (papier, cahiers, post-it, messages, fichiers locaux) qui ne conservent aucune mémoire fiable des parcours, des validations et des responsabilités réelles. Il en résulte des pertes de documents, des validations lentes ou bloquées et une incapacité des responsables à contrôler leurs processus. Les solutions classiques de gestion électronique de documents, fondées sur la numérisation et une infrastructure robuste, sont inapplicables dans ce contexte (absence de scanner, budget limité, connectivité instable).

**Dès lors, comment concevoir un système informatisé de traçabilité — fondé sur une mémoire numérique minimale d'événements plutôt que sur la numérisation des contenus — qui permette d'améliorer le contrôle des processus administratifs dans ce contexte contraint ?**

## 11. Question principale de recherche

**En quoi un système informatisé de traçabilité des documents, des tâches et des validations, fondé sur une mémoire numérique minimale et conçu pour les contraintes locales, peut-il améliorer le contrôle des processus administratifs dans une direction publique à Kinshasa telle que la DANTIC ?**

## 12. Questions spécifiques

1. Quelles sont les caractéristiques réelles des circuits administratifs de la DANTIC (acteurs, documents, tâches, validations, supports), et où se situent précisément les pertes, retards et blocages ?
2. Quelles données minimales faut-il enregistrer, et sous quelle forme, pour reconstituer intégralement le parcours d'un document sans numériser son contenu ?
3. Comment représenter dans un système d'information la distinction entre responsabilité officielle et responsabilité réelle, ainsi que les validations et leurs motifs ?
4. Quels indicateurs permettent de mesurer objectivement l'amélioration du contrôle des processus (délais, blocages, pertes, reconstituabilité des parcours) ?
5. Quelle conception fonctionnelle et quelle modélisation (processus, données, états) rendent un tel système réalisable et utilisable dans les contraintes de la DANTIC (pas de scanner, internet instable, budget faible, utilisateurs peu technophiles) ?

## 13. Hypothèse générale

**L'enregistrement systématique et infalsifiable des événements administratifs — qui a fait quoi, quand, sur quel document, avec quelle décision et quel motif — sous forme d'une mémoire numérique minimale, permettrait d'améliorer significativement le contrôle des processus administratifs de la DANTIC : parcours des documents reconstituables, blocages localisables, retards mesurables, pertes réduites et responsabilités réelles rendues visibles, sans exiger de numérisation ni d'infrastructure lourde.**

Hypothèses secondaires (à affiner en phase méthodologie) :
- H1 : la majorité des pertes et blocages observés se produisent aux étapes dont aucun support actuel ne garde la trace ;
- H2 : un ensemble réduit de métadonnées et d'événements suffit à reconstituer intégralement un parcours documentaire ;
- H3 : la traçabilité des validations et des motifs de retour réduit les rejets répétés et les délais de traitement.

## 14. Objectif général

**Concevoir et réaliser une application web de traçabilité administrative (SYSTRA), fondée sur une mémoire numérique minimale et adaptée aux contraintes locales, pour le suivi des documents, tâches, validations et responsabilités, afin d'améliorer le contrôle des processus administratifs — à partir de l'étude du cas de la DANTIC du Ministère du Plan à Kinshasa.**

*(Reformulé le 10 juillet 2026 conformément aux Décisions n°7 et n°8 : l'objectif inclut désormais la réalisation d'un prototype MVP.)*

## 15. Objectifs spécifiques

1. **Analyser** le fonctionnement réel des circuits administratifs de la DANTIC : acteurs, documents, tâches, validations, supports, dysfonctionnements ;
2. **Identifier** les points de perte, de blocage et de retard dans ces circuits, ainsi que les écarts entre responsabilités officielles et réelles ;
3. **Déterminer** les données minimales et les événements à tracer pour reconstituer tout parcours documentaire sans numérisation ;
4. **Définir** les indicateurs de mesure du contrôle des processus (délais, blocages, pertes, taux de reconstituabilité) et leur mode de calcul ;
5. **Concevoir** le système SYSTRA : périmètre MVP, modules fonctionnels, règles de gestion, modélisation des processus et des données (UML/MERISE), architecture conceptuelle adaptée aux contraintes locales ;
6. **Évaluer** la capacité du système conçu à répondre aux problèmes observés, et en dégager les limites et les conditions de réussite.

## 16. Critique du rapporteur universitaire

*Consultation virtuelle de l'agent 12 (Rapporteur universitaire exigeant).*

**Faiblesses sérieuses identifiées et traitement :**

1. **Titre trop large vs terrain unique.** Le titre annonce « les organisations à Kinshasa » mais l'étude porte sur une seule direction. → Traitement : assumer explicitement une **étude de cas** (la DANTIC), présentée comme illustrative d'un problème générique ; ne jamais prétendre à une généralisation statistique ; formuler les conclusions comme transférables sous conditions. À défendre ainsi en méthodologie.
2. **« Conception » sans réalisation.** Que défend-on si rien n'est construit ? → Traitement : le mémoire défend une **démarche complète d'analyse et de conception** (terrain → processus → données → indicateurs → modèles), validée par des critères mesurables et préparant un prototype ; la conception EST le livrable scientifique. La démonstration de l'« amélioration » reposera sur la baseline terrain et une évaluation par scénarios, pas sur un déploiement.
3. **« Amélioration du contrôle » difficile à prouver.** → Traitement : la phase indicateurs (agent 06) devra définir des mesures calculables et un protocole de comparaison avant/après ou par simulation sur cas réels ; toute affirmation non mesurable sera reformulée.
4. **Risque de confusion avec une GED.** → Traitement : la distinction est conceptuelle et doit être défendue dès l'introduction : SYSTRA trace des **événements et métadonnées**, une GED archive des **contenus numérisés**. La « mémoire numérique minimale » doit être définie rigoureusement (fait en `contexte/GLOSSAIRE_ADMINISTRATIF.md`, à approfondir avec l'agent 16).
5. **« Responsabilité réelle » : concept séduisant mais sensible.** Risque de glissement vers la surveillance des personnes, et difficulté de collecte honnête. → Traitement : cadrage éthique strict (le système mesure des processus, pas des personnes) ; définition opérationnelle précise à établir en phase 3 avec l'agent 02.

**Faiblesses mineures :** le nombre de questions spécifiques (5) est acceptable mais devra être aligné sur les chapitres ; les hypothèses secondaires H1-H3 exigent des données terrain qui restent à collecter (phase 2).

**Verdict du rapporteur : accepté avec réserves** — le cadrage est défendable à condition (a) d'assumer l'étude de cas, (b) de rendre les indicateurs mesurables en phase 11, (c) de verrouiller les définitions de « mémoire numérique minimale » et « responsabilité réelle ».

## 17. Consensus des agents

**Accords :**
- les quatre agents convergent : le cœur du sujet est la **traçabilité** (mémoire d'événements), pas la gestion de tâches ni la numérisation ;
- le positionnement « mémoire numérique minimale » est à la fois original, adapté au terrain et défendable académiquement ;
- l'étude de cas DANTIC est la bonne échelle : assez riche pour être significative, assez réduite pour être analysable.

**Désaccords arbitrés :**
- l'agent 01 souhaitait inclure l'analyse détaillée de tous les bureaux ; le rapporteur (12) a alerté sur la dispersion → arbitrage : concentrer l'analyse sur **2 ou 3 circuits représentatifs** traversant les bureaux clés (secrétariat + un bureau technique + hiérarchie de validation) ;
- l'agent 13 proposait d'élargir la problématique aux « organisations publiques d'Afrique centrale » ; refusé : le périmètre énoncé reste « les organisations à Kinshasa », avec la DANTIC comme cas, et la transférabilité discutée en conclusion seulement.

**Points faibles reconnus collectivement :** la mesurabilité de l'amélioration (à résoudre en phases 2 et 11) et la sensibilité du concept de responsabilité réelle (à cadrer en phase 3).

## 18. Décision recommandée

Adopter le cadrage suivant (enregistré comme Décision n°1 dans `JOURNAL_DECISIONS.md`) :

1. SYSTRA est positionné comme **système de traçabilité administrative et de mémoire numérique minimale** (ni gestionnaire de tâches, ni GED, ni projet de transformation numérique globale) ;
2. le mémoire est une **étude de cas** de la DANTIC, illustrative des organisations de Kinshasa, sans prétention de généralisation statistique ;
3. la problématique, la question principale, les questions spécifiques, l'hypothèse générale et les objectifs formulés aux sections 10 à 15 sont adoptés comme **version de travail v1**, révisable uniquement via le journal des décisions ;
4. l'analyse portera sur **2 ou 3 circuits représentatifs**, pas sur l'exhaustivité des bureaux.

## 19. Points à clarifier plus tard

| Point | Phase | Agents |
|---|---|---|
| Volumes réels : documents/jour, part enregistrée, délais par étape (baseline) | 2 — Analyse terrain | 15, 01, 06 |
| Liste exhaustive des bureaux et attributions officielles écrites | 3 — Acteurs | 02, 01 |
| Définition opérationnelle de la « responsabilité réelle » (mesurable, non stigmatisante) | 3 — Acteurs | 02, 06 |
| Choix des 2-3 circuits représentatifs à modéliser | 4 — Circuits | 03, 01 |
| Formules exactes des indicateurs et protocole de comparaison avant/après | 10-11 | 06, 12 |
| Exigences formelles de l'université (plan imposé, volume, normes de citation) | 15 — Mémoire | 13 |
| Références théoriques à mobiliser (GED, workflow, e-gouvernement, contrôle interne) | 15 — Mémoire | 13, 12 |

## 20. Prochaine phase recommandée

**Phase 2 — Analyse terrain**, sous la conduite de l'orchestrateur avec les agents **15 (Validation terrain)** et **01 (Analyste métier)**, appuyés par **06 (Données)** pour la baseline.

Objectifs de la phase 2 :
1. préparer le plan de collecte : visites, autorisations, personnes à interroger ;
2. produire les guides d'entretien par profil et les grilles d'observation du parcours des documents ;
3. mesurer la baseline : volumes, part de documents enregistrés, délais par étape, retours, pertes constatées ;
4. vérifier les hypothèses de cadrage (H1 notamment) et compléter `contexte/NOTES_TERRAIN_MINISTERE_DU_PLAN.md` ;
5. produire le livrable `02_ANALYSE_TERRAIN.md`.

Critère de fin de phase (orchestrateur) : notes terrain transformées en constats vérifiables, baseline chiffrée ou plan de mesure prêt à exécuter.
