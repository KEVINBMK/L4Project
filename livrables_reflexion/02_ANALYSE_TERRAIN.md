# 02 — Analyse terrain SYSTRA

> Livrable de la phase 2, produit selon la méthode de l'orchestrateur intelligent.
> Agents consultés : 00 Orchestrateur, 15 Expert validation terrain, 01 Analyste métier administration publique, 06 Expert données et indicateurs, 12 Rapporteur universitaire exigeant, avec appui ponctuel de 02 Expert gouvernance administrative (questions sensibles sur les responsabilités).
> Sources : fichiers `contexte/` et `livrables_reflexion/01_CADRAGE_DU_PROBLEME.md`.
> Date : 9 juillet 2026.
>
> **Mise à jour du 9 juillet 2026 (Décision n°3)** : intégration du constat P11 — les données de suivi ne sont pas collectées de manière structurée à la DANTIC ; seules des traces simples existent (date de réception/mise en action, date de remise/transmission, mentions occasionnelles). Les sections 12 et 13 ont été révisées en conséquence : distinction entre données réellement disponibles et données souhaitées, et indicateurs progressifs. SYSTRA ne vient pas exploiter des données existantes : il vient **créer** la capacité de mesure.

---

## 1. Objectif de l'analyse terrain

Comprendre concrètement, par l'observation et l'entretien, comment les documents, tâches, validations et responsabilités circulent réellement à la DANTIC, et mesurer la situation actuelle (baseline) avant toute conception. La phase 2 doit produire des **constats vérifiables** et des **chiffres de référence** qui remplaceront les impressions générales : c'est sur eux que reposeront la conception de SYSTRA (phases 3 à 14) et la démonstration de l'amélioration dans le mémoire.

## 2. Rappel du contexte DANTIC

La DANTIC est une direction du Ministère du Plan composée de plusieurs bureaux (Archives, Réseaux et Systèmes, Applications, Secrétariat, etc.). Les documents arrivent souvent par le secrétariat, sont parfois enregistrés (date, numéro, désignation, destination, accusé de réception), puis circulent selon la chaîne : agent → chef de bureau → chef de division → directrice → Secrétariat Général. Les supports sont dispersés (papier, cahier, post-it, WhatsApp, appels, fichiers locaux), il n'y a pas de scanner, et les problèmes P1 à P10 du fichier `contexte/PROBLEMES_OBSERVES.md` ont été constatés ou rapportés.

## 3. Pourquoi l'analyse terrain est indispensable

*Position commune des agents 15 et 01.*

1. **Contre le système imaginé** : concevoir sans observer produit un système pour une administration idéale qui n'existe pas ; SYSTRA doit tracer les circuits réels, y compris leurs pratiques informelles (post-it, remises en main propre).
2. **Pour la baseline** : sans mesure de la situation actuelle (volumes, délais, pertes, retours), l'« amélioration du contrôle des processus » restera une affirmation invérifiable — c'était la réserve principale du rapporteur en phase 1.
3. **Pour la crédibilité académique** : l'étude de cas DANTIC n'a de valeur scientifique que si la méthode de collecte est explicite : qui a été interrogé, qu'est-ce qui a été observé, combien de cas, avec quelles limites.
4. **Pour vérifier les hypothèses** : H1 (les pertes se produisent aux étapes non tracées), H2 (peu de métadonnées suffisent à reconstituer un parcours) et H3 (les motifs de retour non conservés font répéter les rejets) doivent être confrontées aux faits.
5. **Pour l'adoption future** : les entretiens révèlent aussi les craintes et motivations des futurs utilisateurs, indispensables aux phases UX et déploiement.

## 4. Circuits administratifs à observer

*Sélection des agents 01 et 03 (référence), validée par l'orchestrateur : trois circuits représentatifs, du plus simple au plus complet, traversant le secrétariat, un bureau technique et la chaîne de validation.*

### 4.1 Circuit 1 — Accusé de réception

Le circuit le plus court : il matérialise la réception d'un document et sa première trace.

| Élément | Description |
|---|---|
| **Point de départ** | Arrivée d'un document (courrier, note, dossier) au secrétariat de la DANTIC. |
| **Acteurs impliqués** | Porteur du document (interne ou externe), secrétaire, éventuellement agent du bureau destinataire. |
| **Documents utilisés** | Document entrant, registre d'enregistrement (cahier), accusé de réception (souche, copie signée ou mention datée). |
| **Étapes** | 1. Réception du document ; 2. Enregistrement (date, numéro, désignation, provenance, destination) ; 3. Établissement/signature de l'accusé de réception ; 4. Remise de l'accusé au porteur ; 5. Orientation du document vers le bureau destinataire. |
| **Validations** | Signature ou visa de la personne qui réceptionne. |
| **Retours possibles** | Document refusé (destinataire erroné, pièce incomplète) et retourné au porteur. |
| **Blocages possibles** | Secrétaire absente (document déposé sans enregistrement) ; registre indisponible ; document reçu directement par un agent sans passer par le secrétariat. |
| **Point de clôture** | Document enregistré et remis au bureau destinataire, accusé délivré. |
| **Traces actuellement disponibles** | Registre du secrétariat (quand il est tenu), souche d'accusé de réception (quand elle existe). Aucune trace de l'orientation ni de la remise effective au bureau. |

### 4.2 Circuit 2 — Demande de stage

Circuit intermédiaire : un document externe qui exige traitement, avis hiérarchique et réponse.

| Élément | Description |
|---|---|
| **Point de départ** | Dépôt d'une lettre de demande de stage au secrétariat (par l'étudiant ou son établissement). |
| **Acteurs impliqués** | Demandeur, secrétaire, agent chargé du traitement, chef de bureau concerné, chef de division, directrice, secrétaire de la directrice. |
| **Documents utilisés** | Lettre de demande, pièces jointes (attestation, CV), registre, fiche ou note de transmission, projet de réponse (acceptation/refus), accusé de réception. |
| **Étapes** | 1. Réception et enregistrement ; 2. Transmission à la direction pour orientation ; 3. Orientation vers le bureau d'accueil potentiel ; 4. Examen par le chef de bureau (capacité d'accueil) ; 5. Préparation de l'avis ou du projet de réponse par un agent ; 6. Vérification par le chef de bureau ; 7. Confirmation par le chef de division ; 8. Décision de la directrice (acceptation, refus, orientation) ; 9. Notification de la réponse au demandeur ; 10. Affectation du stagiaire le cas échéant. |
| **Validations** | Vérification du chef de bureau, confirmation du chef de division, décision de la directrice. |
| **Retours possibles** | Projet de réponse retourné à l'agent (erreurs, informations manquantes) ; demande retournée au bureau pour complément d'avis. |
| **Blocages possibles** | Demande en attente d'orientation ; chef ou directrice absent ; dossier oublié sur un bureau ; demandeur sans nouvelles qui multiplie les relances téléphoniques. |
| **Point de clôture** | Réponse signée notifiée au demandeur (et affectation du stagiaire si acceptation). |
| **Traces actuellement disponibles** | Enregistrement initial éventuel ; la décision finale signée. Entre les deux : pratiquement aucune trace (avis oraux, post-it, remises en main propre). |

### 4.3 Circuit 3 — Note administrative ou dossier à valider

Le circuit le plus complet : production interne d'un document remontant toute la hiérarchie. C'est le cœur du problème SYSTRA.

| Élément | Description |
|---|---|
| **Point de départ** | Instruction de la hiérarchie (directrice, chef de division) ou besoin du bureau : préparer une note, un rapport ou un dossier. |
| **Acteurs impliqués** | Agent rédacteur, chef de bureau, chef de division, directrice, secrétaire de la directrice, éventuellement Secrétariat Général. |
| **Documents utilisés** | Instruction initiale (écrite ou orale), brouillons successifs, dossier constitué (pièces justificatives), note ou rapport final, bordereau ou note de transmission. |
| **Étapes** | 1. Réception de l'instruction ; 2. Collecte des informations et préparation du dossier par l'agent ; 3. Remise au chef de bureau ; 4. Vérification du chef de bureau (retour ou confirmation) ; 5. Transmission au chef de division ; 6. Examen du chef de division (conseil, confirmation, orientation) ; 7. Transmission à la directrice via sa secrétaire ; 8. Décision de la directrice (approbation, rejet, orientation) ; 9. Enregistrement et transmission par la secrétaire de la directrice ; 10. Remontée au Secrétariat Général le cas échéant ; 11. Classement/archivage. |
| **Validations** | Trois niveaux successifs : chef de bureau, chef de division, directrice (plus le Secrétariat Général en aval). |
| **Retours possibles** | À chaque niveau, le travail peut redescendre : chef de bureau → agent ; chef de division → bureau ; directrice → division ou bureau. Motifs rarement écrits (oral, post-it). |
| **Blocages possibles** | Dossier en attente chez un responsable absent ou surchargé ; instruction initiale imprécise ; allers-retours répétés sans mémoire des corrections demandées ; dossier égaré entre deux niveaux. |
| **Point de clôture** | Note/dossier approuvé, transmis à son destinataire final et classé. |
| **Traces actuellement disponibles** | Éventuellement l'enregistrement de sortie par la secrétaire de la directrice et le document final signé. Les étapes intermédiaires (remises, retours, motifs, durées) ne laissent quasiment aucune trace. |

## 5. Acteurs à interroger

| Profil | Pourquoi cette personne est importante | Informations qu'elle peut fournir |
|---|---|---|
| **Agent administratif** | Il exécute les tâches ; il subit les retours et connaît les pratiques réelles. | Déroulement concret du traitement, gestion des retours, tâches faites hors attribution, difficultés quotidiennes, temps réels. |
| **Secrétaire (secrétariat DANTIC)** | Porte d'entrée des documents ; tient le registre ; délivre les accusés. | Volumes entrants, contenu exact du registre, part des documents non enregistrés, pratiques d'orientation, cas de perte. |
| **Chef de bureau** | Premier niveau de validation ; il retourne ou transmet. | Critères de vérification, fréquence et motifs des retours, suivi des dossiers du bureau, gestion des absences des agents. |
| **Chef de division** | Niveau intermédiaire ; vue transversale sur plusieurs bureaux. | Circulation entre bureaux, blocages récurrents, arbitrages, remontées vers la directrice, écarts entre attributions et pratiques. |
| **Secrétaire de la directrice** | Point de passage obligé vers la directrice et le Secrétariat Général ; enregistre provenances et destinations. | Registres de la direction, volumes transmis/approuvés, délais d'attente chez la directrice, documents en souffrance. |
| **Responsable ou auditeur (si possible : directrice, ou un cadre chargé du contrôle)** | Point de vue du contrôle : ce qu'il voudrait savoir et ne peut pas savoir aujourd'hui. | Besoins de pilotage, rapports souhaités, cas concrets où l'absence de traçabilité a posé problème, attentes vis-à-vis d'un système. |

Précautions communes (agents 15 et 02) : demander l'autorisation hiérarchique avant les entretiens, garantir l'anonymat des réponses, présenter la démarche comme une étude des **processus** et jamais comme un contrôle des **personnes**.

## 6. Guide d'entretien — Agent administratif

Introduction type : « Je prépare un travail universitaire sur la circulation des documents dans les directions administratives. Vos réponses sont anonymes ; aucune personne ne sera citée. Je m'intéresse au fonctionnement, pas aux individus. »

1. Quand un travail vous est confié, comment vous parvient-il : document remis en main, instruction orale, note écrite, message ?
2. Pouvez-vous me décrire, étape par étape, le dernier dossier que vous avez préparé ?
3. Comment savez-vous ce que vous avez à faire dans la journée : liste écrite, mémoire, instructions au fil de l'eau ?
4. Quand vous remettez un dossier au chef de bureau, gardez-vous une preuve de cette remise ?
5. Quand un travail vous est retourné, comment apprenez-vous ce qu'il faut corriger : oralement, par écrit, par post-it ? Retrouvez-vous ces motifs plus tard ?
6. Vous est-il arrivé de refaire plusieurs fois le même travail faute de savoir exactement ce qui était demandé ?
7. Vous arrive-t-il de faire des tâches qui ne relèvent pas normalement de votre poste ? Dans quelles circonstances ? *(question sensible : formulation neutre, sans relance insistante)*
8. Si on vous demande de retrouver un document traité il y a six mois, comment vous y prenez-vous ? Combien de temps cela prend-il ?
9. Quels supports utilisez-vous au quotidien : cahier personnel, fichiers sur l'ordinateur, WhatsApp, papier libre ?
10. Qu'est-ce qui vous fait perdre le plus de temps dans le traitement des dossiers ?
11. Si un outil enregistrait le parcours des dossiers, qu'est-ce qu'il devrait absolument vous faciliter ? Qu'est-ce qui vous inquiéterait ?

## 7. Guide d'entretien — Secrétaire

1. Combien de documents recevez-vous en moyenne par jour ou par semaine ?
2. Pouvez-vous me montrer (ou me décrire) le registre d'enregistrement : quelles colonnes contient-il exactement ?
3. Tous les documents qui arrivent sont-ils enregistrés ? Lesquels ne le sont pas, et pourquoi ?
4. Comment attribuez-vous un numéro à un document ? Y a-t-il déjà eu des doublons ou des trous dans la numérotation ?
5. Comment se passe la délivrance d'un accusé de réception ? En gardez-vous une trace de votre côté ?
6. Une fois enregistré, comment le document part-il vers son bureau : qui le porte, qui confirme qu'il est bien arrivé ?
7. Que se passe-t-il quand vous êtes absente : qui enregistre à votre place ? De la même façon ?
8. Quand quelqu'un cherche un document ancien, comment procédez-vous ? Quel est le cas le plus difficile que vous ayez connu ?
9. Y a-t-il des documents qui « disparaissent » après avoir quitté le secrétariat ? À votre avis, à quel moment se perdent-ils ?
10. Des personnes déposent-elles des documents directement dans les bureaux sans passer par vous ? Souvent ?
11. Qu'est-ce qui rendrait votre travail d'enregistrement plus simple ? Qu'est-ce qui le rendrait plus lourd ?

## 8. Guide d'entretien — Chef de bureau

1. Comment recevez-vous les dossiers préparés par vos agents : remise directe, dépôt sur le bureau, autre ?
2. Sur quels critères vérifiez-vous un travail avant de le transmettre ?
3. Quand un travail n'est pas bon, comment le retournez-vous : oralement, annotation, post-it ? Le motif est-il conservé quelque part ?
4. Sur dix dossiers, combien environ font au moins un aller-retour avec l'agent ? Quels sont les motifs les plus fréquents ?
5. Comment suivez-vous les dossiers en cours dans votre bureau : liste, cahier, mémoire ?
6. Quand vous transmettez au chef de division, gardez-vous une preuve de la transmission ?
7. Combien de temps un dossier reste-t-il en moyenne dans votre bureau ? Quel est le plus long cas récent, et pourquoi ?
8. Quand un agent est absent, comment son travail est-il repris ? Par qui ?
9. Vous est-il arrivé de chercher un dossier sans savoir s'il était chez vous, chez un agent ou déjà transmis ?
10. En tant que responsable, quelles informations aimeriez-vous avoir chaque matin sur les dossiers de votre bureau ?
11. Si le parcours des dossiers était enregistré, qu'est-ce que cela changerait pour vous ? Y voyez-vous des inconvénients ?

## 9. Guide d'entretien — Chef de division

1. Quels types de dossiers remontent jusqu'à vous, et par quel chemin ?
2. Quand vous recevez un dossier d'un bureau, comment savez-vous qui l'a préparé et qui l'a vérifié ?
3. Que faites-vous quand un dossier est incomplet : retour au bureau, correction directe, orientation ailleurs ? Ce choix laisse-t-il une trace ?
4. Comment suivez-vous les dossiers que vous avez transmis à la directrice ?
5. Où, selon vous, les dossiers attendent-ils le plus longtemps dans la direction ? Pourquoi ?
6. Comment gérez-vous les urgences : circuit normal accéléré, ou circuit parallèle (remise directe, appel, message) ?
7. Constatez-vous des écarts entre les attributions officielles des bureaux et ce qui s'y fait réellement ? Comment les gérez-vous ? *(question sensible : insister sur l'anonymat)*
8. Quand un responsable est absent, qui valide à sa place ? Est-ce formalisé ?
9. Pouvez-vous me raconter un cas où l'impossibilité de retracer un dossier a créé un vrai problème ?
10. Quelles informations de suivi voudriez-vous voir remonter automatiquement des bureaux ?

## 10. Guide d'entretien — Secrétaire de la directrice

1. Que recevez-vous exactement pour la directrice : de qui, sous quelle forme, à quelle fréquence ?
2. Comment enregistrez-vous ce qui arrive et ce qui sort : quel registre, quelles colonnes (provenance, destination, date) ?
3. Comment organisez-vous les dossiers en attente de décision de la directrice ? Combien y en a-t-il en ce moment, environ ?
4. Combien de temps un dossier attend-il en moyenne avant la décision ? Quel est le cas le plus long dont vous vous souvenez ?
5. Une fois la décision prise (approbation, rejet, orientation), comment est-elle notifiée et à qui ? Qui garde la trace de la décision et de son motif ?
6. Comment se passent les transmissions vers le Secrétariat Général ? En gardez-vous une preuve ?
7. Quand la directrice est absente ou en mission, que deviennent les dossiers en attente ?
8. Vous demande-t-on souvent de retrouver un dossier ancien ou de dire « où en est » un dossier ? Comment faites-vous ?
9. Y a-t-il des dossiers dont on perd la trace entre les bureaux et la direction ? Avez-vous un exemple (sans citer de personnes) ?
10. Qu'est-ce qui rendrait votre rôle d'enregistrement et de transmission plus fiable et plus simple ?

## 11. Grille d'observation terrain

Grille à remplir pour chaque document ou tâche suivi(e) réellement (une fiche par cas). Objectif : 5 à 10 cas au minimum (voir section 15).

| Champ | Contenu à noter |
|---|---|
| N° de fiche d'observation | Identifiant de la fiche (OBS-001, OBS-002…) |
| Type de document | Courrier, demande de stage, note, rapport, dossier… |
| Numéro ou référence | Numéro d'enregistrement s'il existe ; « aucun » sinon |
| Date d'arrivée / de création | Date (et heure si possible) |
| Provenance | Expéditeur ou service d'origine |
| Destination | Destinataire ou service visé |
| Bureau concerné | Bureau chargé du traitement |
| Personne ayant reçu | Fonction (pas le nom) de la personne qui a réceptionné |
| Personne chargée du traitement | Fonction du titulaire officiel de la tâche |
| Personne ayant réellement traité | Fonction de l'exécutant réel (peut différer du titulaire) |
| Validateur(s) | Fonctions des personnes ayant vérifié/confirmé/approuvé |
| Statut actuel | Reçu / enregistré / en traitement / en vérification / retourné / transmis / approuvé / rejeté / classé / introuvable |
| Support utilisé | Papier, registre, post-it, WhatsApp, fichier local, oral… |
| Preuve existante | Accusé, mention au registre, signature, aucune… |
| Délai observé | Durée par étape si mesurable, sinon durée totale estimée |
| Blocage constaté | Oui/non ; si oui : à quelle étape, chez qui (fonction), motif apparent |
| Retour constaté | Oui/non ; si oui : motif, forme (oral, post-it), nombre d'allers-retours |
| Remarque terrain | Tout fait notable : pratique informelle, contournement, incident |

Règles d'usage : noter des **fonctions**, jamais des noms ; remplir au fil de l'observation, pas de mémoire ; si une information est inaccessible, écrire « non observable » plutôt que d'estimer.

## 12. Données de baseline à collecter

*Section révisée (Décision n°3). Constat P11 : il n'existe aucune statistique préexistante à la DANTIC. Les seules traces disponibles sont simples : date de réception ou de mise en action, date de remise/transmission, mention occasionnelle d'un retard, observation ponctuelle dans un registre, un cahier ou un post-it. Les délais sont souvent connus verbalement mais non mesurés. La baseline doit donc être construite à partir de ces traces minimales, sans jamais supposer que les chiffres existent déjà.*

### 12.1 Classement des données par disponibilité réelle

| Niveau | Signification | Méthode de collecte |
|---|---|---|
| **A — Disponible** | Trace simple existante, consultable dès maintenant | Relevé direct (registre, souches, dates portées sur les documents) |
| **B — Reconstituable** | N'existe pas en tant que donnée, mais peut être produite pendant la période d'étude | Comptage manuel, suivi de cas avec la grille d'observation, entretiens croisés, estimations verbales notées comme telles |
| **C — Non mesurable avant SYSTRA** | Exige un enregistrement d'événements qui n'existe pas encore | Sera mesurable seulement quand SYSTRA enregistrera les événements ; la baseline se limite à des estimations qualitatives déclarées |

### 12.2 Données de baseline

| # | Donnée | Source | Niveau | Priorité |
|---|---|---|---|---|
| B1 | Nombre de documents reçus par jour/semaine | Registre du secrétariat (si tenu) + comptage pendant la période d'étude | A/B | Indispensable |
| B2 | Part des documents enregistrés à l'arrivée (sur le total entrant) | Observation au secrétariat (comptage sur quelques jours) | B | Indispensable |
| B3 | Délai de traitement de bout en bout sur les cas suivis (date de réception → date de transmission finale) | Traces A (dates de réception/transmission) + fiches d'observation | A/B | Indispensable |
| B4 | Délai de validation par niveau, sur les cas suivis uniquement | Fiches d'observation (les registres ne le donnent pas) + estimations verbales notées « déclaratif » | B | Indispensable |
| B5 | Nombre de retours pour correction et motifs, sur les cas suivis et par entretien | Entretiens chefs de bureau + observation (aucun registre ne les compte) | B | Indispensable |
| B6 | Test de reconstituabilité : rechercher 5 documents anciens et tenter de retracer leur parcours | Test de recherche avec la secrétaire | B | Indispensable |
| B7 | Tâches exécutées par un autre que le titulaire officiel (échantillon observé) | Grille d'observation (« chargé » vs « réellement traité ») | B | Fortement souhaitée |
| B8 | Validations en attente à un instant donné (photo des dossiers en souffrance) | Comptage physique avec secrétaire de direction et chefs | B | Fortement souhaitée |
| B9 | Dossiers bloqués (sans mouvement depuis plus de 5 jours ouvrés) | Comptage + entretiens (repérage approximatif, faute d'historique) | B | Fortement souhaitée |
| B10 | Inventaire des supports utilisés par étape | Observation + entretiens | A/B | Facultative (qualitative) |
| B11 | Délais fins par étape, fréquence exacte des retours, durée de séjour chez chaque acteur, motifs systématiques des retards | — | **C** | Hors baseline : c'est précisément ce que SYSTRA rendra mesurable |

### 12.3 Règles de collecte (agent 06)

1. **Ne jamais supposer qu'une statistique existe** : chaque chiffre de la baseline est soit relevé sur une trace (niveau A), soit produit par comptage/suivi pendant l'étude (niveau B).
2. **Marquer l'origine de chaque chiffre** : « relevé registre », « comptage observé », « déclaratif (entretien) » — le mémoire distinguera ces trois qualités de preuve.
3. **Les estimations verbales sont admises mais étiquetées** : « délai estimé verbalement à X jours, non mesuré ».
4. **Le niveau C est un résultat en soi** : documenter ce qui est impossible à mesurer aujourd'hui constitue la preuve du problème P11 et justifie SYSTRA.

## 13. Indicateurs terrain proposés

*Section révisée (Décision n°3). Les indicateurs sont désormais **progressifs**, organisés en trois paliers selon la disponibilité réelle des données :*

| Palier | Quand calculable | Indicateurs |
|---|---|---|
| **Palier 1 — Maintenant, avec les traces simples** | Dès la période d'étude, à la main | I1 (taux d'enregistrement), I4 (reconstituabilité), I6 (stock en attente/bloqués) |
| **Palier 2 — Pendant l'étude, sur les cas suivis uniquement** | Sur le mini-échantillon de 5-10 cas, valeurs indicatives | I2 (délais), I3 (retours), I5 (hors attribution) |
| **Palier 3 — Seulement avec SYSTRA** | Quand le système enregistrera les événements (réception, mise en action, affectation, traitement, transmission, validation, rejet, blocage, clôture) | I2/I3/I5 en continu et par étape, délais de séjour par acteur, motifs de retard systématiques, alertes de blocage automatiques |

*Le palier 3 n'est pas une faiblesse du dispositif : c'est l'argument central du mémoire. SYSTRA crée la capacité de mesure qui n'existe pas. La comparaison avant/après portera sur les paliers 1 et 2 (mesurés à la main aujourd'hui, automatiquement demain) et sur le passage « non mesurable → mesurable » pour le palier 3.*

**I1 — Taux d'enregistrement à l'arrivée**
- Définition : part des documents entrants qui reçoivent un enregistrement (numéro, date) au secrétariat.
- Formule : (documents enregistrés ÷ documents entrants observés) × 100.
- Donnée nécessaire : B1, B2.
- Utilité pour la direction : mesure la couverture de la première trace ; sans elle, aucun suivi n'est possible.
- Limite : l'observation peut modifier le comportement (on enregistre mieux quand on est observé) ; à noter dans le mémoire.

**I2 — Délai moyen de traitement par étape**
- Définition : durée moyenne entre l'arrivée d'un dossier à une étape et son passage à l'étape suivante.
- Formule : somme des durées observées à l'étape ÷ nombre de dossiers observés à cette étape.
- Donnée nécessaire : B3, B4 (fiches d'observation datées).
- Utilité : localise les étapes lentes ; base de la mesure des retards.
- Limite : petit échantillon → moyenne indicative, pas statistique ; les délais « normaux » de référence restent à établir.

**I3 — Taux de retours pour correction**
- Définition : part des dossiers faisant au moins un aller-retour agent ↔ chef avant transmission.
- Formule : (dossiers retournés au moins une fois ÷ dossiers observés) × 100.
- Donnée nécessaire : B5.
- Utilité : mesure la charge de retravail et l'enjeu de la conservation des motifs.
- Limite : les retours oraux rapides peuvent échapper à l'observation ; croiser avec les entretiens.

**I4 — Taux de reconstituabilité des parcours**
- Définition : part des documents anciens dont on peut retracer le parcours complet (qui les a reçus, traités, validés, où ils sont).
- Formule : (parcours intégralement reconstitués ÷ documents testés) × 100 — test sur 5 à 10 documents anciens.
- Donnée nécessaire : B6 (test de recherche).
- Utilité : c'est l'indicateur emblématique de SYSTRA ; il chiffre directement le problème central.
- Limite : le choix des documents testés peut biaiser le résultat ; tirer des cas variés (récents/anciens, simples/complexes).

**I5 — Taux de tâches hors attribution**
- Définition : part des tâches observées exécutées par une autre personne que le titulaire officiel.
- Formule : (tâches où exécutant réel ≠ titulaire officiel ÷ tâches observées) × 100.
- Donnée nécessaire : B7 (grille : « chargé du traitement » vs « réellement traité »).
- Utilité : objective l'écart responsabilité officielle/réelle, concept central du mémoire.
- Limite : donnée sensible ; collecte par fonctions anonymisées uniquement ; l'écart peut être légitime (délégation) — noter le contexte.

**I6 — Stock de dossiers en attente et bloqués**
- Définition : nombre de dossiers en attente de validation à un instant donné, dont ceux sans mouvement depuis plus de 5 jours ouvrés (bloqués).
- Formule : comptage direct ; taux de blocage = (bloqués ÷ en attente) × 100.
- Donnée nécessaire : B8, B9.
- Utilité : photo de l'engorgement ; permettra de mesurer la résorption après SYSTRA.
- Limite : mesure ponctuelle ; répéter le comptage 2 fois si possible pour éviter un jour atypique.

## 14. Risques de collecte et réponses

| Risque | Réponse réaliste |
|---|---|
| **Agents qui refusent de parler** | Passer par l'autorisation hiérarchique, garantir l'anonymat, commencer par les profils les plus ouverts ; remplacer l'entretien refusé par l'observation. |
| **Réponses incomplètes ou de façade** | Croiser systématiquement déclaré et observé (règle de l'agent 15) ; reformuler les questions sur des cas concrets (« le dernier dossier ») plutôt qu'en général. |
| **Peur d'être contrôlé** | Présenter l'étude comme portant sur les processus, jamais sur les personnes ; ne noter que des fonctions ; le redire en début de chaque entretien. |
| **Manque de documents disponibles** | Travailler sur les registres existants même imparfaits ; à défaut, reconstituer des parcours par entretiens croisés (deux sources par cas). |
| **Absence de statistiques** | C'est un constat en soi (à valoriser dans le mémoire) ; produire les chiffres soi-même par comptage sur une période courte. |
| **Informations sensibles (absences, tâches hors attribution)** | Questions en fin d'entretien, formulation neutre, anonymisation totale, ne jamais insister ; signaler la limite si la donnée reste inaccessible. |
| **Observation limitée (accès partiel aux bureaux)** | Concentrer l'observation sur le secrétariat (point de passage obligé) et suivre les documents depuis là ; compléter par entretiens. |
| **Temps réduit sur le terrain** | Appliquer la stratégie de la section 15 : mini-échantillon, entretiens courts, priorisation stricte des données indispensables (B1-B6). |

## 15. Stratégie en cas d'accès limité au terrain

*Plan B de l'agent 15, validé par le rapporteur : la valeur scientifique se conserve si la méthode et les limites sont explicites.*

1. **Entretiens courts ciblés** : 20 à 30 minutes, 3 profils prioritaires — secrétaire, un agent, un chef de bureau. Si un seul entretien est possible : la secrétaire (elle voit passer tous les documents).
2. **Observation indirecte** : examiner les traces existantes (registre, souches d'accusés, post-it conservés, bordereaux) sans suivre les personnes ; photographier ou recopier des exemples anonymisés avec autorisation.
3. **Reconstruction de circuits à partir des notes** : formaliser les circuits 1 à 3 à partir des notes déjà prises (`contexte/NOTES_TERRAIN_MINISTERE_DU_PLAN.md`), puis les faire **valider ou corriger** par une seule personne fiable de la DANTIC — validation moins coûteuse qu'une observation complète.
4. **Mini-échantillon de 5 à 10 cas** : suivre 5 à 10 documents réels (ou reconstituer leur parcours a posteriori) avec la grille de la section 11. C'est le minimum pour calculer I2, I3, I4 et I5 à titre indicatif.
5. **Hypothèses prudentes** : toute donnée non mesurée reste une hypothèse marquée « à vérifier » ; aucune extrapolation chiffrée à partir de moins de 5 cas.
6. **Limites à déclarer dans le mémoire** : taille réduite de l'échantillon, période courte, effet de l'observateur, accès partiel aux bureaux, données déclaratives non recoupées le cas échéant. Ces limites, formulées honnêtement, protègent le mémoire au lieu de l'affaiblir.

## 16. Critique du rapporteur universitaire

*Consultation virtuelle de l'agent 12.*

1. **Réalisme : acceptable.** Le dispositif (3 circuits, 5-6 profils, grille, baseline sur 1-2 semaines) est proportionné à un mémoire. Alerte : ne pas promettre les 10 données B1-B10 si l'accès est limité ; le mémoire doit annoncer ce qui a été **réellement** collecté.
2. **Exploitabilité des questions : bonne, à une condition.** Les guides sont concrets (« le dernier dossier »), mais il faudra consigner les réponses de façon systématique (fiche d'entretien datée, profil, durée) pour pouvoir les citer en méthodologie. Exiger une trace écrite de chaque entretien.
3. **Mesurabilité des indicateurs : oui, avec prudence.** I1-I6 sont calculables à la main. Réserve : avec 5-10 cas, présenter les résultats comme des **ordres de grandeur d'une étude de cas**, jamais comme des statistiques. Bannir les pourcentages à décimales sur petits échantillons.
4. **Surpromesse : risque contenu.** La distinction indispensable/souhaitée/facultative (section 12) protège le projet. Vigilance sur I5 (tâches hors attribution) : si la donnée est trop sensible pour être collectée, le mémoire devra le dire et traiter ce point qualitativement.
5. **Étude de cas assumée : conforme.** Le dispositif s'inscrit bien dans la décision n°1 (cas DANTIC, 2-3 circuits, pas de généralisation). Rappel : le chapitre méthodologie devra décrire précisément échantillon, période, protocole et limites.

**Verdict : accepté avec réserves** — (a) tracer chaque entretien par écrit, (b) présenter les chiffres comme ordres de grandeur, (c) prévoir explicitement le repli qualitatif pour I5.

## 17. Consensus des agents

- **Circuits prioritaires** : les trois circuits retenus, dans cet ordre de priorité — Circuit 3 (note/dossier à valider, cœur du problème), Circuit 1 (accusé de réception, rapide à observer), Circuit 2 (demande de stage, cas concret et parlant pour le jury). Si le temps manque : circuits 3 et 1 seulement.
- **Données à collecter absolument** : B1 à B6 (volumes, taux d'enregistrement, délais, retours, test de reconstituabilité). Le test de recherche de 5 documents anciens (B6/I4) est déclaré « preuve reine » du mémoire par tous les agents.
- **Données fortement souhaitées** : B7 à B9 (hors attribution, en attente, bloqués) — collecte si l'accès le permet, avec anonymisation stricte.
- **Données facultatives** : B10 (inventaire qualitatif des supports) — utile mais non bloquant.
- **Limites à déclarer** : échantillon réduit, période courte, effet de l'observateur, éventuel repli qualitatif sur les données sensibles.
- **Suite après la phase 2** : réinjecter les constats dans `contexte/NOTES_TERRAIN_MINISTERE_DU_PLAN.md`, puis enchaîner phase 3 (acteurs et responsabilités) qui exploitera les entretiens des chefs et de la secrétaire de direction.

## 18. Décision recommandée

Adopter la **méthode d'étude ciblée** : observation et mesure limitées à 2-3 circuits représentatifs et à un mini-échantillon de 5-10 cas documentés, avec baseline B1-B6 obligatoire, plutôt qu'une observation exhaustive de tous les bureaux (irréaliste) ou une collecte purement déclarative par entretiens (insuffisante pour prouver). Cette décision est enregistrée comme **Décision n°2** dans `JOURNAL_DECISIONS.md`.

Complément (**Décision n°3**) : la baseline est construite à partir des **traces minimales réellement disponibles** (dates de réception et de transmission, mentions occasionnelles), sans supposer aucune statistique préexistante. Les indicateurs sont progressifs (paliers 1, 2 et 3 de la section 13), et l'incapacité actuelle à mesurer (données de niveau C) est documentée comme **preuve du problème** : SYSTRA rend les documents traçables **et** rend les délais, responsabilités et blocages mesurables — une capacité qui n'existe pas aujourd'hui.

## 19. Questions à poser à Kevin avant la suite

1. **Accès terrain** : combien de visites à la DANTIC peux-tu réellement faire, et sur quelle période ? As-tu déjà une autorisation (ou un contact) pour mener des entretiens ?
2. **Registre** : peux-tu consulter le registre du secrétariat et en recopier des exemples anonymisés (colonnes, quelques lignes) ?
3. **Profils accessibles** : parmi les 6 profils listés (agent, secrétaire, chef de bureau, chef de division, secrétaire de la directrice, responsable/auditeur), lesquels accepteront probablement un entretien ?
4. **Période de comptage** : peux-tu être présent (ou obtenir les chiffres) sur une ou deux semaines pour la baseline B1-B2, même partiellement ?
5. **Cas sensibles** : te sens-tu en mesure de collecter la donnée « tâches hors attribution » (B7/I5), ou préfères-tu d'emblée le repli qualitatif (entretiens sans comptage) ?

## 20. Prochaine phase recommandée

Après exécution de la collecte terrain (entretiens + observations + baseline) et mise à jour des fichiers de contexte :

**Phase 3 — Analyse des acteurs et responsabilités**, conduite par l'orchestrateur avec les agents **02 (Gouvernance administrative)** et **01 (Analyste métier)**. Objectifs : organigramme officiel vs réel, fiches de rôles par niveau, matrice des responsabilités (officielle/réelle/validation/information), gestion des absences et délégations, et définition opérationnelle — mesurable et non stigmatisante — de la « responsabilité réelle ». Livrable : `livrables_reflexion/03_ACTEURS_RESPONSABILITES.md`.

Critère de fin de phase 2 (orchestrateur) : guides et grilles prêts à l'emploi (fait), collecte réalisée sur au moins les circuits 3 et 1 avec 5 cas documentés minimum et baseline B1-B6 mesurée ou planifiée avec dates — **cette partie dépend du passage de Kevin sur le terrain**.
