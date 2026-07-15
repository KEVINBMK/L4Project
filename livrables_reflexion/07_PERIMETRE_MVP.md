# 07 — Périmètre MVP conforme aux critères L4 SYSTRA

> Livrable de la phase prioritaire « Périmètre MVP », produit selon la méthode de l'orchestrateur intelligent.
> Agents consultés : 00 Orchestrateur, 04 Ingénieur logiciel, 05 Architecte système d'information, 19 Expert produit MVP, 06 Expert données et indicateurs, 12 Rapporteur universitaire exigeant.
> Sources : `00_ALIGNEMENT_CRITERES_L4.md`, livrables 01 à 05, fichiers `contexte/`, `JOURNAL_DECISIONS.md` (décisions n°1 à n°8), `Criteres_L4.pdf` (section 2.1).
> Date : 10 juillet 2026.

---

## 1. Objectif de la phase

Définir exactement ce qui doit être réalisé dans le prototype SYSTRA pour respecter les 16 critères Génie Logiciel L4 FASI **sans rendre le projet trop large**. Ce livrable est la spécification de référence du prototype : tout ce qui y figure doit être construit ; tout ce qui n'y figure pas est exclu ou reporté. Il acte également les décisions techniques restantes du rapport d'alignement (D-C stack, D-D déploiement, D-E API externe, D-F dépôt Git). Aucun code n'est produit dans cette phase.

## 2. Rappel du titre officiel

**« Conception et réalisation d'une application web de traçabilité administrative pour le suivi des documents, tâches, validations et responsabilités dans une direction publique : cas de la DANTIC du Ministère du Plan à Kinshasa. »** (Décision n°8)

Le prototype MVP est l'objet de la partie « réalisation » de ce titre (Décision n°7).

## 3. Rappel des critères Génie Logiciel L4 FASI et couverture par le MVP

| # | Critère FASI | Comment le MVP SYSTRA le couvre |
|---|---|---|
| C1 | Base de données relationnelle (E/A, clés, formes normales, CRUD, SQL) | Base PostgreSQL d'environ 10 tables normalisées (section 11), dérivée des objets métier des livrables 03-04 ; CRUD complet sur documents, tâches, utilisateurs, bureaux |
| C2 | Langage de programmation backend | PHP 8 avec Laravel (décision D-C, section 15) |
| C3 | Authentification | Connexion par mot de passe haché (bcrypt, natif Laravel) ; JWT pour l'API ; obligatoire par nature : chaque événement doit avoir un auteur identifié |
| C4 | Déploiement sur Internet | Instance de démonstration en ligne + installation locale Docker pour la DANTIC (décision D-D) |
| C5 | Responsive Design | Interface Bootstrap 5 (grille responsive), testée sur ordinateur et smartphone |
| C6 | Architecture MVC | MVC natif de Laravel : modèles Eloquent, vues Blade, contrôleurs |
| C7 | Rôles et permissions | 6 rôles (secrétaire, agent, chef de bureau, chef de division, directrice, administrateur) avec la matrice des permissions du livrable 03, section 15 |
| C8 | API RESTful (création + consommation) | Création : API REST exposant documents, statuts et historiques (lecture) ; consommation : API Nager.Date pour les jours fériés (calcul des délais en jours ouvrés, décision D-E) |
| C9 | POO | Classes dérivées des objets métier : Document, Tache, Validation, HistoriqueAction, etc. ; logique métier dans des services orientés objet |
| C10 | Git + dépôt distant | Dépôt GitHub créé avant la première ligne de code, commits réguliers (décision D-F) |
| C11 | Tests unitaires | PHPUnit ; cas dérivés de la table des transitions du livrable 04 (section 16) |
| C12 | Docker | docker-compose : conteneur application + conteneur PostgreSQL |
| C13 | Automatisation des tâches | Script de sauvegarde planifiée de la base + tâche planifiée de détection des blocages (scheduler Laravel) |
| C14 | Transactions et jointures | Transaction native du cœur métier : enregistrer un événement + changer le statut = opération atomique ; reconstitution d'un parcours = jointure Document-HistoriqueActions-Utilisateurs |
| C15 | Backoffice | Module d'administration : gestion des comptes, rôles, bureaux + tableau de bord des indicateurs |
| C16 | PostgreSQL ou SQL Server | PostgreSQL (décision D-C) |

## 4. Principe du MVP SYSTRA

*Règle de l'agent 19, arbitrée par l'orchestrateur.*

1. **Un seul circuit porte la démonstration** : le circuit de référence (note/dossier à valider) est implémenté complètement ; les autres sont des variantes de paramétrage.
2. **Chaque fonctionnalité doit servir un critère FASI ou une douleur terrain documentée** (P1-P11) ; en cas de doute, la réponse par défaut est « hors MVP ».
3. **La chaîne d'ingénierie (Git, tests, Docker, déploiement) démarre au jour 1**, pas en fin de projet — c'est le risque d'échec classique identifié dans le rapport d'alignement (RNC2).
4. **Le MVP se définit en valeur utilisateur** : « la directrice retrouve un dossier et son historique en moins d'une minute » — pas en composants techniques.

## 5. Circuit de référence retenu

**Circuit 3 — Note administrative ou dossier à valider** (livrable 04, section 7 et 11) : de la réception de l'instruction à la clôture, avec les 9 événements canoniques, les 3 niveaux de validation (chef de bureau, chef de division, directrice), les retours avec motif, le blocage avec motif et l'historique complet. C'est le circuit qui mobilise l'intégralité du modèle (livrable 04, section 15) et qui démontre le mieux la double responsabilité officielle/réelle.

## 6. Circuits secondaires

- **Circuit 1 — Accusé de réception** : couvert par le sous-ensemble « enregistrement + transmission avec confirmation de réception + clôture » du circuit de référence ; aucun code spécifique, seulement un type de document « courrier simple » dont le cycle s'arrête après la remise au bureau.
- **Circuit 2 — Demande de stage** : couvert comme un type de document « demande externe » suivant le circuit de référence avec notification finale au demandeur (hors système). Utilisé dans la démonstration comme exemple concret parlant, sans développement propre.

## 7. Modules fonctionnels obligatoires

| # | Module | Contenu | Justification |
|---|---|---|---|
| MF1 | Enregistrement des documents | Création avec référence unique auto-générée, métadonnées minimales (date, désignation, provenance, destination, type) | P1, P2, RU1 ; critère C1 |
| MF2 | Affectation des tâches | Création d'une tâche liée à un document, avec responsable officiel et exécutant réel (motif d'écart facultatif en liste) | Décision n°4 ; originalité du sujet |
| MF3 | Suivi des statuts | Cycle de vie du document et de la tâche selon les transitions autorisées (livrable 04, section 14) | Cœur du système ; C14 |
| MF4 | Traitement | Déclaration de début/fin de traitement par l'exécutant réel | Événement canonique 4 |
| MF5 | Transmission | Envoi + confirmation de réception croisée (deux faces) | RU2 ; preuve de remise |
| MF6 | Validation / rejet / retour | Décision du validateur avec motif obligatoire en cas de rejet ou retour | RU6 ; événements 6-7 |
| MF7 | Blocage avec motif | Déclaration manuelle + détection automatique par dépassement de délai en jours ouvrés | P7 ; C13 ; API externe (C8) |
| MF8 | Clôture | Fermeture formelle du circuit ; un dossier non clôturé reste « en cours » | RU10 ; événement 9 |
| MF9 | Historique automatique | Chaque action importante génère une entrée d'historique en ajout seul (qui, quoi, quand, décision, motif) | P8, P11 ; C14 |
| MF10 | Recherche de document | Par référence, désignation, provenance, statut, bureau | P2 ; test I4 (reconstituabilité) |
| MF11 | Tableau de bord | Dossiers en cours / en attente / bloqués ; 3 indicateurs (I1 taux d'enregistrement, I4 reconstituabilité, I6 stock en attente/bloqués) | P10 ; C15 |
| MF12 | Rapports simples | Liste exportable des dossiers par période/bureau/statut | Besoin directrice (livrable 03, section 13) |

## 8. Modules techniques obligatoires

| # | Module | Contenu | Critère |
|---|---|---|---|
| MT1 | Authentification | Login/logout, mots de passe hachés (bcrypt), sessions ; JWT pour l'API | C3 |
| MT2 | Gestion des utilisateurs | CRUD des comptes par l'administrateur ; désactivation (jamais de suppression, pour préserver l'historique) | C15, C7 |
| MT3 | Rôles et permissions | 6 rôles avec permissions par périmètre (matrice du livrable 03) ; l'administrateur n'a aucun droit sur les dossiers | C7 |
| MT4 | Gestion des bureaux | CRUD des bureaux de la direction (Archives, Réseaux et Systèmes, Applications, Secrétariat…) | Structure DANTIC |
| MT5 | Backoffice administrateur | Interface d'administration : utilisateurs, rôles, bureaux, paramètres (délai de blocage) | C15 |
| MT6 | API REST créée | Endpoints en lecture : documents, statuts, historique d'un dossier (authentifiés par JWT) | C8 |
| MT7 | API externe consommée | Nager.Date (jours fériés) pour le calcul des délais en jours ouvrés, avec repli local si l'API est indisponible (cache des jours fériés de l'année) | C8, réalisme terrain |
| MT8 | Automatisation | Script de sauvegarde de la base + tâche planifiée quotidienne de détection des blocages | C13 |
| MT9 | Tests unitaires | PHPUnit, cas de la section 16 | C11 |
| MT10 | Conteneurisation et déploiement | docker-compose (app + PostgreSQL) ; instance en ligne + installation locale | C12, C4 |

## 9. Écrans minimaux du prototype

1. **Login** (MT1) ;
2. **Tableau de bord** (adapté au rôle : agent → ses tâches ; chef → son bureau ; directrice → toute la direction) ;
3. **Liste des documents** (filtrable par statut, bureau, période) ;
4. **Création d'un document** (formulaire minimal : type, désignation, provenance, destination — référence auto-générée) ;
5. **Détail d'un document** (métadonnées + statut + tâches liées + boutons d'action selon le rôle) ;
6. **Création / affectation de tâche** (responsable officiel, exécutant réel, motif d'écart facultatif) ;
7. **Traitement d'une tâche** (démarrer, terminer, transmettre) ;
8. **Validation / rejet / retour / blocage** (décision + motif obligatoire pour rejet, retour et blocage) ;
9. **Historique d'un dossier** (chronologie complète des événements : qui, quoi, quand, décision, motif) ;
10. **Recherche** (multi-critères) ;
11. **Administration des utilisateurs** (backoffice) ;
12. **Administration des rôles et bureaux** (backoffice) ;
13. **Rapport simple** (dossiers par période/bureau/statut, exportable).

Treize écrans : c'est le maximum acceptable pour un étudiant seul ; aucun écran supplémentaire ne sera ajouté sans passer par la procédure d'arbitrage de l'agent 19.

## 10. Règles métier minimales

1. **RM1** — Tout document doit avoir une référence unique générée par le système (jamais saisie manuellement).
2. **RM2** — Chaque action importante (les 9 événements canoniques) crée automatiquement une entrée d'historique, en ajout seul : aucune entrée n'est modifiable ni supprimable ; une correction est une nouvelle entrée.
3. **RM3** — Seul un rôle autorisé peut valider, au niveau prévu : chef de bureau (vérification), chef de division (confirmation), directrice (approbation). Aucun niveau ne peut être sauté.
4. **RM4** — Un rejet, un retour pour correction ou un blocage doit obligatoirement avoir un motif (liste + texte libre optionnel).
5. **RM5** — Une tâche doit avoir un responsable officiel et peut avoir un exécutant réel différent, avec motif d'écart facultatif choisi dans une liste neutre (délégation, absence, appui, urgence).
6. **RM6** — Tout changement de statut doit respecter la table des transitions (livrable 04, section 14) ; toute transition non listée est refusée par le système.
7. **RM7** — La clôture n'est possible que si le traitement est terminé et la validation finale rendue (approbation ou rejet définitif).
8. **RM8** — Les actions sensibles (validation, rejet, blocage, modification de compte, changement de rôle) sont historisées avec leur auteur, même dans le backoffice.
9. **RM9** — Un document est déclaré « bloqué » automatiquement après N jours ouvrés sans mouvement (N paramétrable, valeur initiale 5, calcul via l'API de jours fériés).
10. **RM10** — Les indicateurs sont restitués agrégés par bureau ou processus, jamais sous forme de classement individuel (Décision n°4).

## 11. Données minimales du MVP

| Entité | Rôle dans le MVP |
|---|---|
| **Utilisateur** | Compte d'accès d'un acteur : identité, bureau de rattachement, rôle, état (actif/désactivé). Auteur de chaque action historisée. |
| **Rôle** | Niveau fonctionnel (secrétaire, agent, chef de bureau, chef de division, directrice, administrateur) déterminant les permissions. |
| **Bureau** | Subdivision de la direction (Archives, Applications, Secrétariat…) ; périmètre de visibilité des chefs et lieu d'affectation des documents. |
| **Document** | Objet central : référence unique, métadonnées (type, désignation, provenance, destination, dates), statut courant, bureau courant. |
| **Tâche** | Travail lié à un document : responsable officiel, exécutant réel, motif d'écart, statut, dates. |
| **Validation** | Décision d'un validateur sur un document/tâche : niveau, décision (confirmation, approbation, rejet, retour), motif, date, auteur. |
| **HistoriqueAction** | Journal en ajout seul : événement canonique, objet concerné, auteur, date/heure, décision, motif. Cœur de la traçabilité (C14). |
| **Statut** | Référentiel des statuts du document (13) et de la tâche (9), avec transitions autorisées (peut être implémenté en référentiel ou en énumération contrôlée — choix d'implémentation laissé à la phase de réalisation). |
| **Motif** | Référentiel des motifs types (retour, rejet, blocage, écart d'exécution) pour une saisie rapide en liste déroulante. |
| **Notification/Alerte** | Alerte interne minimale : dossiers bloqués et dossiers en attente affichés au tableau de bord du responsable concerné (pas d'e-mail/SMS au MVP). |
| **Rapport** | Vue agrégée paramétrable (période, bureau, statut) produite à partir des historiques ; pas une table stockée mais un résultat de requêtes (jointures, C14). |

Une dizaine de tables au total : conforme au niveau L4 (clés primaires/étrangères, 1re-2e formes normales, relations 1:N), sans complexité inutile.

## 12. Critères couverts par le MVP

Les 16 critères sont couverts (tableau de la section 3). Points de vigilance signalés par l'agent 04 :

- **C8** est le critère le plus fragile : la création ET la consommation d'API doivent être démontrables le jour de l'évaluation (prévoir la démonstration de l'appel Nager.Date et du repli en cache) ;
- **C11** exige des tests qui tournent (pas seulement des fichiers de test) : intégrer leur exécution à la démonstration ;
- **C4** exige que l'instance en ligne soit stable avant la soutenance : déployer tôt, pas la veille.

## 13. Ce qui est exclu du MVP

Exclusions fermes, avec justification :

| Exclu | Justification |
|---|---|
| GED complète (stockage/consultation des contenus numérisés) | Contraire au positionnement (Décision n°1 : traçabilité sans numérisation) ; pas de scanner |
| Signature électronique avancée | Complexité juridique et technique hors périmètre L4 ; la validation tracée suffit |
| Scan automatique / OCR | Pas de matériel ; contraire au concept de mémoire minimale |
| Messagerie ou intégration WhatsApp | Hors périmètre ; SYSTRA remplace la dispersion, il ne l'intègre pas |
| Intelligence artificielle | Aucune valeur démontrable au MVP ; effet de mode (interdit par l'agent 19) |
| Gestion complète de tout le ministère | Périmètre = une direction (DANTIC) ; extension = version future |
| Workflow national inter-institutions | Très au-delà du MVP et du mémoire |
| Statistiques avancées (prédictions, tendances) | Les 3 indicateurs du tableau de bord suffisent à démontrer la valeur |
| Archivage physique complet | SYSTRA trace, il ne gère pas la salle d'archives (Décision n°5 : l'archivage est une extension de la clôture) |
| Notifications e-mail/SMS | Réservé à la version standard ; le tableau de bord alerte suffit au MVP |
| Application mobile native | L'interface responsive (C5) couvre l'usage sur smartphone |

## 14. Stack technique recommandée

### Comparaison rapide (agents 04 et 05)

| Critère de choix | Laravel (PHP) | Django (Python) | Spring Boot (Java) |
|---|---|---|---|
| Rapidité de développement | Très bonne (scaffolding, écosystème) | Très bonne (admin auto) | Moyenne (verbosité, configuration) |
| MVC | Natif | Natif (MTV équivalent) | Natif (plus complexe) |
| POO | Oui | Oui | Oui (la plus stricte) |
| API REST | Simple (routes + resources) | Simple (DRF à ajouter) | Simple mais lourde |
| Authentification | Intégrée (bcrypt, sessions) + JWT par paquet | Intégrée | Spring Security (courbe d'apprentissage raide) |
| Rôles/permissions | Gates/Policies natifs | Groupes/permissions natifs | Possible, plus verbeux |
| PostgreSQL | Support natif | Support natif | Support natif |
| Tests | PHPUnit intégré | unittest/pytest intégré | JUnit intégré |
| Docker | Simple | Simple | Simple mais images lourdes |
| Déploiement simple et peu coûteux | Très large choix d'hébergeurs PHP low-cost | Bon choix | Hébergement plus exigeant (RAM) |
| Niveau étudiant L4 | Adapté, documentation abondante en français | Adapté | Exigeant pour un étudiant seul |
| Compétences disponibles à Kinshasa (maintenance) | Très répandues | Répandues | Moins répandues |

### Recommandation

**Laravel 11 (PHP 8) + PostgreSQL + Bootstrap 5.** Spring Boot est écarté (temps de développement et courbe d'apprentissage incompatibles avec un étudiant seul et un calendrier serré). Django est une alternative honorable, mais Laravel l'emporte sur trois points décisifs pour ce projet : l'hébergement PHP low-cost très accessible (critère C4 avec budget étudiant), la prévalence des compétences PHP à Kinshasa (maintenabilité locale, argument terrain), et la couverture native de presque tous les critères FASI sans paquet supplémentaire. Bootstrap est préféré à Tailwind : grille responsive immédiate, composants prêts (formulaires, tableaux), aucune chaîne de compilation CSS à maîtriser — cohérent avec la charte de simplicité du projet. **Si Kevin maîtrise nettement mieux Python que PHP, Django reste un choix de repli valide** — à trancher selon la compétence réelle avant le premier commit.

## 15. Décisions techniques D-C, D-D, D-E, D-F

| Décision | Choix acté | Justification |
|---|---|---|
| **D-C — Stack définitive** | Laravel 11 + PostgreSQL 16 + Bootstrap 5 (+ PHPUnit, JWT pour l'API) | Section 14 ; couvre C1-C3, C5-C7, C9, C11, C14, C16 nativement |
| **D-D — Stratégie de déploiement** | Double niveau : instance de démonstration en ligne (hébergeur supportant PHP/Docker, déployée tôt) + installation locale docker-compose pour la DANTIC | Résout la tension C4 vs internet instable (rapport d'alignement, section 7) |
| **D-E — API externe consommée** | **Nager.Date** (API publique et gratuite de jours fériés) pour calculer les délais de blocage en jours ouvrés ; cache local des jours fériés de l'année en repli si l'API est injoignable | Ancrage métier réel (RM9) ; gratuite ; démontre C8 sans dépendance critique |
| **D-F — Dépôt Git distant** | **GitHub**, dépôt créé avant la première ligne de code, commits réguliers et messages datés (preuve de progression pour la commission) | C10 ; gratuit ; standard |

Ces choix sont enregistrés dans la Décision n°9 du journal.

## 16. Tests unitaires prévus

Dérivés de la table des transitions (livrable 04, section 14) et des règles métier (section 10) :

1. **Création d'un document** : référence unique générée, statut initial RECU/ENREGISTRE, entrée d'historique créée (RM1, RM2).
2. **Affectation d'une tâche** : responsable officiel obligatoire, exécutant réel optionnel, historique généré (RM5).
3. **Transition de statut valide** : EN_ATTENTE_VALIDATION → VALIDE par un chef de bureau sur un dossier de son bureau (RM3, RM6).
4. **Transition de statut interdite** : EN_TRAITEMENT → CLOTURE directement → refus (RM6, RM7).
5. **Validation autorisée** : le chef de division confirme un dossier transmis par un chef de bureau (RM3).
6. **Validation refusée selon le rôle** : un agent tente de valider → refus ; un chef de bureau tente d'approuver au niveau direction → refus (RM3).
7. **Historique généré après action** : chaque événement canonique crée exactement une entrée, non modifiable (RM2, RM8).
8. **Blocage avec motif obligatoire** : déclaration de blocage sans motif → refus ; avec motif → statut BLOQUE + historique (RM4, RM9).
9. **(Complémentaire) Calcul des jours ouvrés** : délai calculé en excluant week-ends et jours fériés (mock de l'API Nager.Date) — protège le critère C8.
10. **(Complémentaire) Transaction atomique** : si l'écriture de l'historique échoue, le changement de statut est annulé (C14).

## 17. Plan de démonstration (5 à 7 minutes)

Scénario « le parcours d'une note administrative », joué avec des comptes de démonstration :

| Min. | Étape | Compte | Ce que le jury voit |
|---|---|---|---|
| 0-1 | Connexion et enregistrement d'un document | Secrétaire | Login (C3), création avec référence auto (C1), historique initialisé |
| 1-2 | Affectation de la tâche à un agent, avec exécutant réel différent du titulaire (motif : absence) | Chef de bureau | Double responsabilité — l'originalité du sujet |
| 2-3 | Traitement puis transmission au chef | Agent | Événements traitement + transmission, confirmation de réception |
| 3-4 | Retour pour correction avec motif, puis re-traitement et validation | Chef de bureau | Motif conservé, compteur d'allers-retours, transition contrôlée |
| 4-5 | Confirmation division puis approbation directrice | Chef de division, Directrice | Chaîne de validation à 3 niveaux (C7) |
| 5-6 | Consultation de l'historique complet du dossier + recherche | Directrice | La « reconstitution de parcours » : réponse au problème central |
| 6-7 | Tableau de bord (dossiers bloqués détectés en jours ouvrés) + backoffice + exécution des tests en direct | Directrice, puis Administrateur | Indicateurs (C15), API externe (C8), tests verts (C11) |

Préparer aussi, hors chronomètre : l'URL de l'instance en ligne (C4), le dépôt GitHub ouvert (C10) et le `docker-compose up` en local (C12).

## 18. Risques de réalisation

| # | Risque | Gravité |
|---|---|---|
| RR1 | Périmètre encore trop large pour un étudiant seul (13 écrans, 22 modules) | Sérieuse |
| RR2 | Chaîne d'ingénierie reportée en fin de projet (tests, Docker, déploiement bâclés) — RNC2 du rapport d'alignement | Sérieuse |
| RR3 | Compétence Laravel à acquérir en parallèle du développement | Moyenne |
| RR4 | API externe indisponible le jour de la démonstration | Moyenne |
| RR5 | Machine à états mal implémentée (transitions incohérentes avec le livrable 04) | Sérieuse |
| RR6 | Données de démonstration pauvres (démo peu convaincante) | Mineure |

## 19. Réponses réalistes aux risques

| Risque | Réponse |
|---|---|
| RR1 | Ordre de construction par valeur : d'abord MF1-MF3-MF9 (document + statuts + historique), puis MF5-MF6 (transmission + validation), puis le reste ; si le temps manque, MF12 (rapports) se réduit à une liste filtrable — le tableau de bord (MF11) reste obligatoire |
| RR2 | Jalon impératif : dépôt GitHub + docker-compose + premier test vert **avant** le premier écran ; déploiement en ligne dès que le login fonctionne |
| RR3 | Semaine 0 dédiée : tutoriel officiel Laravel + mini-CRUD d'entraînement jetable avant de coder SYSTRA ; repli Django si blocage majeur constaté dès la semaine 0 (décision à re-acter le cas échéant) |
| RR4 | Cache local des jours fériés de l'année chargé au démarrage ; la démonstration montre l'appel réel puis le repli |
| RR5 | La table des transitions du livrable 04 est implémentée comme référentiel unique (une seule fonction de changement de statut, testée par les cas 3-4 de la section 16) — jamais de changement de statut dispersé dans le code |
| RR6 | Jeu de données de démonstration préparé : 3 bureaux, 8 utilisateurs, ~20 documents à des stades variés (dont 2 bloqués, 1 rejeté, 1 clôturé) |

## 20. Critique du rapporteur universitaire

*Consultation virtuelle de l'agent 12.*

1. **Couverture des critères : complète sur le papier.** Les 16 critères ont chacun une réponse concrète (section 3). Exigence : la couverture devra être **démontrable** (instance en ligne active, tests qui s'exécutent, appel d'API visible) — un critère couvert « dans le code » mais non démontrable sera contesté par la commission.
2. **Réalisme du périmètre : limite haute acceptable.** 12 modules fonctionnels + 10 techniques + 13 écrans, c'est le maximum pour un étudiant seul. Deux garde-fous imposés : l'ordre de construction par valeur (RR1) et l'interdiction absolue d'ajout sans arbitrage. Le rapporteur note favorablement que les notifications e-mail/SMS et le mobile sont exclus.
3. **Modules pas trop nombreux ?** Acceptable uniquement parce que la plupart des modules « fonctionnels » sont des variantes d'une même mécanique (événement + transition + historique). Si l'implémentation révèle que chaque module demande un développement propre, réduire immédiatement en sacrifiant MF12 puis la partie rapport de MT5.
4. **Faisabilité : conditionnée à la discipline.** La semaine 0 d'apprentissage (RR3) et le jalon ingénierie (RR2) sont des conditions de réussite, pas des options.
5. **Sujet défendable : oui, renforcé.** Le prototype rend le mémoire complet (conception + réalisation) ; la démonstration de 7 minutes raconte exactement le problème central de la phase 1 (le parcours reconstituable). Cohérence titre-contenu vérifiée : « application web » (Laravel, en ligne) ✔, « traçabilité administrative » (historique en ajout seul) ✔, « documents, tâches, validations et responsabilités » (MF1-MF9) ✔, « cas de la DANTIC » (bureaux, rôles, circuits observés) ✔.
6. **Réserve unique** : le repli Django (RR3) doit être décidé au plus tard à la fin de la semaine 0 — changer de stack en cours de développement serait fatal au calendrier.

**Verdict : accepté avec réserves** — (a) chaque critère doit être démontrable le jour J, (b) ordre de construction par valeur obligatoire, (c) décision de repli de stack verrouillée à la fin de la semaine 0.

## 21. Consensus des agents

- **Périmètre MVP retenu** : circuit de référence complet (note/dossier à valider) + variantes de paramétrage pour les circuits 1 et 2 ; 12 modules fonctionnels, 10 modules techniques, 13 écrans, 10 règles métier, ~10 entités.
- **Stack recommandée** : Laravel 11 + PostgreSQL 16 + Bootstrap 5, PHPUnit, JWT, Docker, GitHub ; repli Django uniquement si blocage constaté en semaine 0.
- **Modules obligatoires** : MF1 à MF12 et MT1 à MT10, avec ordre de construction par valeur (document/statuts/historique d'abord).
- **Modules exclus** : les 11 exclusions de la section 13, fermes.
- **Scénario de démonstration** : le parcours d'une note administrative en 7 étapes chronométrées (section 17), avec préparation hors chronomètre de l'URL en ligne, du dépôt GitHub et du docker-compose.
- **Décisions techniques enregistrées** : D-C, D-D, D-E, D-F actées (section 15) et consignées dans la Décision n°9.

## 22. Décision recommandée

Adopter le **MVP centré sur le circuit de référence avec variantes simples** (option 3) : implémentation complète du circuit note/dossier à valider avec les 9 événements canoniques, les transitions contrôlées et l'historique en ajout seul, les circuits accusé de réception et demande de stage étant traités comme des types de documents paramétrés — plutôt que de réaliser les trois circuits comme des développements distincts (triple travail pour une même mécanique) ou de se limiter au seul circuit 3 sans variantes (démonstration moins parlante pour le jury). Stack, déploiement, API externe et dépôt Git actés (section 15). Cette décision est enregistrée comme **Décision n°9** dans `JOURNAL_DECISIONS.md`.

## 23. Prochaine phase recommandée

**Phase 8 — Modules fonctionnels détaillés** (`08_MODULES_FONCTIONNELS.md`, agents 04 Ingénieur logiciel et 19 MVP) : transformer chaque module MF/MT de ce livrable en spécification détaillée (fonctions précises, entrées/sorties, écrans associés, exigences vérifiables), puis enchaîner sur les **données minimales** (`09_DONNEES_MINIMALES.md`, dictionnaire des données par entité) et la **modélisation** (diagrammes de cas d'utilisation, d'états, de classes, MCD/MLD) — l'ensemble constituant la spécification complète à partir de laquelle le développement pourra commencer sans improvisation.

Critère de fin de phase (orchestrateur) : périmètre fermé (inclusions et exclusions listées), 16 critères couverts avec preuve prévue, décisions techniques actées, plan de démonstration écrit — **atteint**.
