# 00 — Alignement de SYSTRA sur les Critères d'Acceptabilité des Projets L4 LMD FASI

> Analyse de conformité produite à partir du document officiel `Criteres_L4.pdf` (Université Protestante au Congo, Faculté des Sciences Informatiques, Commission de suivi des projets, décembre 2024), section 2.1 « Projets Génie Logiciel » (pages 5-11).
> Livrables confrontés : `01_CADRAGE_DU_PROBLEME.md`, `02_ANALYSE_TERRAIN.md`, `03_ACTEURS_RESPONSABILITES.md`, `04_CIRCUITS_ADMINISTRATIFS.md`, `05_PROPOSITION_VALEUR.md`, `JOURNAL_DECISIONS.md` (décisions n°1 à n°6).
> Posture : sévérité de rapporteur — aucune conformité n'est déclarée « acquise » si elle n'est que préparée.
> Date : 10 juillet 2026.
>
> **Mise à jour du 10 juillet 2026** : les décisions D-A et D-B ont été actées. **Décision n°7** : le projet inclut obligatoirement un prototype MVP fonctionnel conforme aux critères. **Décision n°8** : le titre officiel devient « Conception et réalisation d'une application web de traçabilité administrative pour le suivi des documents, tâches, validations et responsabilités dans une direction publique : cas de la DANTIC du Ministère du Plan à Kinshasa ». Les décisions D-C à D-F restent à acter (stack, déploiement, API externe, dépôt Git) — voir `JOURNAL_DECISIONS.md`.

---

## 1. Résumé des critères Génie Logiciel L4 FASI

Le document impose, pour tout projet Génie Logiciel, le principe de **progression de la complexité** (taille, nombre de fonctionnalités, complexité technique, approfondissement théorique) et **16 critères techniques** :

| # | Critère | Exigence essentielle |
|---|---|---|
| C1 | Base de données | BDD relationnelle : modèle entité-association, relations 1:1 / 1:N, clés primaires et étrangères, 1re et 2e formes normales, opérations CRUD, SQL |
| C2 | Langage de programmation | Backend obligatoire dans un langage de programmation (PHP, Python, Java, C#, Node.js…) |
| C3 | Authentification | Identification des utilisateurs : mot de passe (haché, ex. SHA-256), 2FA possible, JWT pour les sessions |
| C4 | Déploiement sur Internet | Application (ou au minimum une partie, connexions sécurisées) accessible en ligne |
| C5 | Responsive Design | Interface adaptée à tous les écrans (media queries CSS) |
| C6 | Architecture MVC | Séparation Modèle / Vue / Contrôleur |
| C7 | Rôles et permissions | Niveaux d'accès différenciés (administrateur vs utilisateurs standards) |
| C8 | API RESTful | **Création** d'une API RESTful ET **consommation** d'une API externe (service tiers) |
| C9 | Programmation Orientée Objet | Structuration du code en classes et objets |
| C10 | Git + dépôt distant | Utilisation obligatoire de Git ; hébergement sur GitHub, GitLab ou BitBucket |
| C11 | Tests unitaires | Vérification des unités individuelles du logiciel |
| C12 | Docker | Conteneurisation de l'application |
| C13 | Automatisation des tâches | Scripts pour tâches répétitives (sauvegardes, tests…) |
| C14 | Transactions et jointures | Opérations atomiques en BDD ; requêtes multi-tables |
| C15 | Backoffice d'administration | Interface de gestion interne : utilisateurs, suivi, rapports |
| C16 | PostgreSQL ou SQL Server | SGBD imposé parmi ces deux |

**Lecture stricte** : ces critères portent sur un logiciel **réalisé et déployé**, pas seulement conçu. Un mémoire purement conceptuel, sans prototype fonctionnel, ne satisfait aucun de ces critères.

## 2. Tableau critère par critère

Barème utilisé : **Conforme** (déjà satisfait) / **Préparé** (le travail conceptuel rend la conformité directe et naturelle, mais rien n'est implémenté) / **Non couvert** (rien dans les livrables actuels ne s'y rapporte).

| # | Critère | État SYSTRA | Justification |
|---|---|---|---|
| C1 | Base de données | **Préparé** | Objets métier identifiés (Document, Tâche, Validation, Acteur, Bureau, Événement de traçabilité) avec attributs, relations et cycles de vie (livrables 03 et 04). Le MCD/MLD est prévu en phase modélisation. Aucune table n'existe. |
| C2 | Langage de programmation | **Non couvert** | Aucun langage choisi — conséquence assumée de la contrainte « pas de technologies » (décisions n°1 à n°6). Décision à prendre. |
| C3 | Authentification | **Préparé** | L'authentification est une nécessité fonctionnelle native de SYSTRA : chaque événement doit être attribué à un auteur identifié (exécutant réel, Décision n°4). Rien d'implémenté. |
| C4 | Déploiement sur Internet | **Non couvert — point de tension** | L'architecture visée est locale d'abord (internet instable, contrainte terrain). Le critère exige pourtant un déploiement en ligne. Résolution proposée en section 7. |
| C5 | Responsive Design | **Non couvert** | Aucun écran conçu (la phase UX n'est pas encore lancée). Aucun élément contradictoire non plus. |
| C6 | Architecture MVC | **Non couvert** | Aucune architecture logicielle définie ; la phase architecture conceptuelle (livrable 12) est prévue mais pas produite. |
| C7 | Rôles et permissions | **Préparé (fortement)** | Matrice complète des permissions fonctionnelles par rôle produite (livrable 03, section 15) : 12 actions × 8 rôles, avec principes (périmètres, séparation des pouvoirs de l'administrateur, historique non modifiable). C'est l'un des points les plus solides du projet. |
| C8 | API RESTful (création + consommation) | **Non couvert** | Aucune API prévue dans les livrables. La consommation d'une API **externe** n'a même pas de candidat identifié. Décision à prendre (proposition en section 7). |
| C9 | POO | **Préparé (partiellement)** | Les fiches d'objets métier avec attributs, relations et règles de gestion (livrables 03-04) se traduisent naturellement en classes. Aucun code. |
| C10 | Git + dépôt distant | **Non couvert** | Le projet est dans un dépôt Git local (dossier de travail), mais aucun dépôt distant du **code** n'existe puisque le code n'existe pas. |
| C11 | Tests unitaires | **Non couvert** | Rien. À prévoir dès la conception du prototype : la table des transitions (livrable 04, section 14) fournit déjà des cas de test tout désignés. |
| C12 | Docker | **Non couvert** | Rien. |
| C13 | Automatisation des tâches | **Préparé (partiellement)** | Le besoin est identifié conceptuellement : sauvegardes régulières (exigence de la future phase sécurité), détection automatique des blocages par dépassement de délai (livrable 04). Aucun script. |
| C14 | Transactions et jointures | **Préparé (fortement)** | Le cœur de SYSTRA l'exige par nature : enregistrer un événement + changer le statut du document doit être atomique (transaction) ; reconstituer un parcours = jointures Document-Événements-Acteurs. Le modèle conceptuel s'y prête idéalement. |
| C15 | Backoffice | **Préparé** | Le rôle « administrateur système » est défini (gestion des comptes et rôles, livrable 03) ainsi que les tableaux de bord direction (rapports, indicateurs). C'est fonctionnellement spécifié, pas construit. |
| C16 | PostgreSQL ou SQL Server | **Non couvert** | Aucun SGBD choisi. Décision simple à prendre (recommandation section 8). |

**Bilan chiffré strict : 0 critère conforme, 7 préparés, 9 non couverts.**

## 3. Ce que SYSTRA respecte déjà

Au-delà des critères techniques (tous non acquis à ce stade), SYSTRA satisfait déjà pleinement **l'esprit** du document FASI :

1. **Progression de la complexité** (principe fondamental 2.1.2) : le projet dépasse largement un CRUD simple — machine à états (13 statuts document, 9 statuts tâche), historisation en ajout seul, double responsabilité officielle/réelle, indicateurs calculés : c'est un niveau de complexité L4 crédible.
2. **Réponse à un besoin réel** (avant-propos : « répondre à des besoins réels ») : terrain documenté (DANTIC), problème observé et non inventé, baseline mesurable.
3. **Démarche méthodique et décisions réfléchies** : 6 décisions tracées dans un journal, critique systématique par un rapporteur interne, cohérence inter-livrables vérifiée à chaque phase.
4. **Préparation directe du modèle de données** (C1, C14) : les entités, relations, statuts et transitions sont d'une précision qui rend le passage au MCD/MLD quasi mécanique.
5. **Spécification des rôles et permissions** (C7, C15) : matrice complète, rare à ce niveau de détail avant implémentation.
6. **Justification fonctionnelle de l'authentification** (C3) : dans SYSTRA, l'authentification n'est pas une case à cocher, c'est la condition d'existence de la traçabilité (attribution des événements).

## 4. Ce qui manque encore

Par ordre de gravité décroissante :

1. **Un prototype réalisé.** C'est le manque majeur et englobant : les 16 critères s'évaluent sur du logiciel qui tourne. Sans prototype, le projet est **non acceptable** au regard du document FASI, quelle que soit la qualité de la conception.
2. **La cohérence du titre.** Le mémoire s'intitule « *Conception* d'un système informatisé… ». Or les critères exigent une réalisation (déploiement, tests, Docker…). Un jury FASI pourra objecter : « vous avez conçu, mais le critère exige de livrer ». Le titre ou le périmètre doit être mis en cohérence (voir section 5).
3. **Le choix de la stack** (C2, C16) : aucun langage, aucun SGBD, aucune architecture logicielle décidés — choix volontairement reportés, mais qui deviennent bloquants.
4. **La stratégie de déploiement Internet** (C4) : contradiction apparente entre le critère (application en ligne) et l'architecture terrain (locale d'abord, internet instable). Elle doit être résolue explicitement, pas ignorée.
5. **L'API externe à consommer** (C8) : aucune idée candidate dans les livrables. Ce critère est souvent négligé par les étudiants et sanctionné par les commissions.
6. **Toute la chaîne d'ingénierie** : Git distant, tests unitaires, Docker, scripts d'automatisation, responsive (C5, C10-C13) — rien n'existe, tout est à planifier dans la phase prototype.

## 5. Les décisions à prendre

| # | Décision | Échéance recommandée | Options |
|---|---|---|---|
| D-A | **Confirmer que le projet inclut un prototype fonctionnel** répondant aux 16 critères (pas seulement une conception) — **✔ ACTÉE (Décision n°7, 10 juillet 2026)** | Immédiate — conditionne tout | Option (1) retenue : prototype MVP complet |
| D-B | **Ajuster le titre ou le périmètre annoncé** — **✔ ACTÉE (Décision n°8, 10 juillet 2026)** : nouveau titre « Conception et réalisation d'une application web de traçabilité administrative… cas de la DANTIC » | Avant la rédaction du mémoire (phase 14) | Titre incluant conception et réalisation, étude de cas assumée |
| D-C | **Choisir la stack technique** (langage, framework MVC, SGBD) | Phase architecture conceptuelle (livrable 12) | Recommandation en section 8 |
| D-D | **Trancher la stratégie de déploiement** : instance de démonstration en ligne pour le jury + installation locale pour la DANTIC | Phase architecture | Voir section 7 |
| D-E | **Choisir l'API externe à consommer** | Phase modules fonctionnels (livrable 08) | Voir section 7 |
| D-F | **Créer le dépôt Git distant** dès la première ligne de code, pas à la fin | Début de la phase prototype | GitHub recommandé (gratuit, standard) |

Ces décisions devront être enregistrées dans `JOURNAL_DECISIONS.md` (décision n°7 et suivantes) lorsqu'elles seront prises.

## 6. Les risques de non-conformité

| # | Risque | Gravité | Probabilité si rien ne change |
|---|---|---|---|
| RNC1 | **Projet rejeté car purement conceptuel** : aucun des 16 critères n'est satisfait sans prototype | Rédhibitoire | Certaine (c'est l'état actuel) |
| RNC2 | **Prototype bâclé en fin de parcours** : la conception a consommé le temps, la réalisation est faite en urgence, les critères « périphériques » (tests, Docker, API externe, responsive) sont sacrifiés | Sérieuse | Élevée — c'est le scénario d'échec classique en L4 |
| RNC3 | **Critère C8 oublié** (création ET consommation d'API) : la consommation d'une API externe n'a aucun lien naturel avec le cœur de SYSTRA si elle n'est pas anticipée | Sérieuse | Élevée |
| RNC4 | **Critère C4 contourné** au motif de l'internet instable à la DANTIC : la commission évalue le critère, pas le contexte du client final | Sérieuse | Moyenne |
| RNC5 | **Périmètre MVP trop large** : 13 statuts, 9 événements, 7 rôles — si tout est implémenté d'un coup, rien ne sera fini ; les critères exigent un logiciel qui fonctionne, pas un logiciel ambitieux inachevé | Sérieuse | Moyenne — la Décision n°5 (statuts complets) doit être relue comme un maximum conceptuel, pas comme le périmètre du prototype |
| RNC6 | **Tests unitaires cosmétiques** (2-3 tests écrits pour la forme) : la table des transitions fournit ~15 cas de test naturels ; ne pas les couvrir serait une négligence visible | Mineure à sérieuse | Moyenne |

## 7. Les corrections recommandées

1. **Requalifier officiellement le projet** : SYSTRA = conception rigoureuse (déjà faite, phases 1-5) **+ prototype MVP conforme aux 16 critères**. Enregistrer cette requalification comme décision n°7 du journal. Les phases restantes (modules, données, architecture, modélisation) deviennent la spécification directe du prototype.
2. **Résoudre la tension déploiement (C4)** par une stratégie à deux niveaux, parfaitement défendable : une **instance de démonstration déployée en ligne** (pour l'évaluation FASI et les démonstrations commerciales) + une **installation locale** pour la DANTIC (contrainte terrain documentée). Cette dualité renforce le mémoire au lieu de l'affaiblir : elle montre que la contrainte terrain a été pensée sans esquiver le critère.
3. **Ancrer l'API externe (C8) dans le métier** au lieu de la plaquer artificiellement. Candidats naturels et réalistes :
   - une API de **calendrier des jours fériés / jours ouvrés** (ex. Nager.Date, gratuite) pour calculer correctement les délais de blocage en jours ouvrés — lien direct avec le cœur de SYSTRA ;
   - ou une API d'**envoi de notifications** (e-mail transactionnel ou SMS) pour alerter un chef qu'un dossier attend sa validation.
   La création d'API RESTful, elle, est naturelle : exposer les événements et statuts des dossiers.
4. **Dériver le plan de tests de la table des transitions** (livrable 04, section 14) : chaque ligne de la table (statut de départ, action, acteur autorisé, statut d'arrivée, condition) est un cas de test unitaire prêt à écrire. Couvrir aussi les cas interdits (un agent qui tente de valider, une transition illégale).
5. **Faire du journal en ajout seul l'argument C14** : démontrer dans le mémoire qu'un enregistrement d'événement est une **transaction** (insertion de l'événement + mise à jour du statut, atomiques) et que la reconstitution d'un parcours est une **jointure** multi-tables — les deux exigences du critère deviennent des arguments métier, pas des exercices imposés.
6. **Planifier la chaîne d'ingénierie dès le premier jour du prototype** : dépôt GitHub créé avant la première ligne de code, Dockerfile dès la première semaine, un script d'automatisation utile (sauvegarde de la base = exigence sécurité déjà identifiée), et non un rattrapage final.
7. **Relire la Décision n°5 à la lumière des critères** : le prototype implémente le **circuit 3 complet** (le circuit de référence) avec un sous-ensemble des statuts si nécessaire ; les circuits 1 et 2 sont des variantes de paramétrage, pas du code supplémentaire.

## 8. Stack technique recommandée

*Recommandation argumentée (à valider en phase architecture — décision D-C). Elle lève, pour ce livrable uniquement, la contrainte « pas de technologies » puisque les critères FASI l'exigent.*

| Couche | Recommandation | Justification au regard des critères |
|---|---|---|
| SGBD | **PostgreSQL** | Imposé par C16 (PostgreSQL ou SQL Server) ; gratuit, open-source, adapté au contexte budgétaire ; transactions et jointures natives (C14) ; recommandé par le document lui-même pour les projets académiques |
| Langage backend | **PHP 8 avec Laravel** (alternative sérieuse : Python avec Django) | C2 (langage obligatoire) ; MVC natif (C6) ; POO structurante (C9) ; authentification intégrée avec hachage bcrypt (C3) ; API RESTful rapide à créer (C8) ; écosystème très répandu à Kinshasa donc maintenable localement (argument terrain) |
| Frontend | **Blade (vues Laravel) + Bootstrap 5** | C5 (responsive par défaut via la grille Bootstrap) ; pas de framework JavaScript lourd : simplicité adaptée aux utilisateurs peu technophiles (charte UX du projet) et au niveau L4 |
| Authentification | Sessions Laravel + mots de passe hachés ; **JWT pour l'API** | C3 (les deux options citées par le document) |
| API | API RESTful Laravel (endpoints dossiers/événements) + consommation de **Nager.Date** (jours fériés, pour les délais en jours ouvrés) ou d'un service d'e-mail | C8 (création ET consommation) avec ancrage métier |
| Versionnage | **Git + GitHub** (dépôt privé puis public à la soutenance) | C10 |
| Tests | **PHPUnit** (fourni avec Laravel), cas dérivés de la table des transitions | C11 |
| Conteneurisation | **Docker + docker-compose** (app + PostgreSQL) | C12 ; garantit aussi l'installabilité locale à la DANTIC |
| Automatisation | Script de sauvegarde de la base (planifié) + tâche de détection des blocages (scheduler Laravel) | C13, aligné sur les exigences sécurité et le statut BLOQUE |
| Déploiement | Instance de démonstration en ligne (hébergeur gratuit/low-cost supportant Docker ou PHP) + installation locale Docker pour la DANTIC | C4, stratégie à deux niveaux (section 7) |
| Backoffice | Module d'administration Laravel : gestion des comptes/rôles + tableaux de bord indicateurs | C15, déjà spécifié fonctionnellement (livrable 03) |

*Pourquoi Laravel plutôt que Django ?* Les deux couvrent 100 % des critères ; Laravel est préféré pour la disponibilité des compétences PHP dans l'écosystème local (maintenance par le Bureau Réseaux et Systèmes, recrutement à Kinshasa) et la rapidité de mise en œuvre du MVC classique. Si Kevin maîtrise mieux Python, Django est un choix équivalent — trancher selon la compétence réelle, pas selon la mode.

## 9. MVP minimal conforme aux critères

Périmètre minimal qui satisfait **les 16 critères** tout en restant réalisable par un étudiant seul :

**Fonctionnel (le cœur SYSTRA, circuit 3 en référence) :**
1. Enregistrement d'un document (numéro unique, métadonnées minimales) — C1, C14 ;
2. Affectation d'une tâche avec distinction responsable officiel / exécutant réel — originalité du mémoire ;
3. Enregistrement des 9 événements canoniques avec auteur et horodatage (journal en ajout seul) — C14 (transactions) ;
4. Transitions de statuts contrôlées par rôle (table du livrable 04) — C7 ;
5. Retour pour correction avec motif conservé ;
6. Détection des blocages par dépassement de délai en jours ouvrés (via l'API externe de jours fériés) — C8 (consommation), C13 ;
7. Consultation de l'historique complet d'un dossier (la « reconstitution de parcours ») — jointures C14 ;
8. Tableau de bord simple : dossiers en cours, en attente, bloqués + 3 indicateurs (I1, I4, I6) — C15.

**Technique (chaîne d'ingénierie) :**
9. Authentification par mot de passe haché, sessions + JWT sur l'API — C3 ;
10. Rôles : secrétaire, agent, chef de bureau, chef de division, directrice, administrateur — C7 ;
11. API RESTful exposant dossiers et événements (lecture au minimum) — C8 (création) ;
12. Architecture MVC, code en POO — C6, C9 ;
13. Base PostgreSQL : ~7 tables (acteurs, bureaux, documents, tâches, événements, affectations, rôles), clés étrangères, 2FN — C1, C16 ;
14. Interface responsive (Bootstrap) — C5 ;
15. Dépôt GitHub avec historique de commits régulier — C10 ;
16. Tests unitaires sur les transitions de statuts et les permissions — C11 ;
17. Docker-compose (application + base) — C12 ;
18. Script de sauvegarde automatisée de la base — C13 ;
19. Instance de démonstration déployée en ligne — C4 ;
20. Backoffice : gestion des comptes et des rôles par l'administrateur — C15.

**Explicitement exclu du MVP** (conforme à l'esprit de la Décision n°5 et au risque RNC5) : notifications avancées, gestion multi-directions, rapports sophistiqués, gestion fine des intérims, statuts d'archivage détaillés, application mobile.

## 10. Phrase de défense

> « Mon projet respecte le cadre FASI en deux temps indissociables : une conception ancrée dans un terrain réel — la DANTIC — qui m'a donné le modèle de données, les rôles, les permissions et la machine à états du système ; puis un prototype MVP qui implémente ce modèle en respectant chacun des seize critères de la commission : base PostgreSQL normalisée avec transactions et jointures au cœur même de la traçabilité, backend MVC orienté objet, authentification indispensable puisque chaque événement doit avoir un auteur identifié, rôles et permissions dérivés de la hiérarchie administrative observée, API RESTful créée pour exposer les dossiers et API externe consommée pour calculer les délais en jours ouvrés, le tout versionné sur GitHub, testé unitairement à partir de ma table des transitions, conteneurisé avec Docker et déployé en ligne pour la démonstration — la version locale restant destinée au contexte réel de la DANTIC. »

---

## Verdict global du rapporteur

**Non conforme en l'état — conformité atteignable et bien préparée.** Le travail conceptuel des phases 1 à 5 est d'une qualité supérieure à ce qu'exige un L4 et prépare idéalement 7 critères sur 16 ; mais tant qu'aucun prototype n'existe, aucun des 16 critères n'est satisfait et le projet serait rejeté par la commission. La priorité absolue est d'acter la décision D-A (prototype MVP conforme), d'ajuster le titre ou le périmètre annoncé (D-B), et de planifier les phases restantes (modules, données, architecture, modélisation) comme la **spécification directe du prototype**, en intégrant dès maintenant les critères transversaux les plus souvent sacrifiés : API externe, tests unitaires, Docker et déploiement en ligne.
