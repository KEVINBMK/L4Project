# 04 — Circuits administratifs AS-IS / TO-BE SYSTRA

> Livrable de la phase 4, produit selon la méthode de l'orchestrateur intelligent.
> Agents consultés : 00 Orchestrateur, 03 Expert processus et workflow, 01 Analyste métier administration publique, 02 Expert gouvernance administrative, 06 Expert données et indicateurs, 15 Expert validation terrain, 12 Rapporteur universitaire exigeant.
> Sources : fichiers `contexte/`, `livrables_reflexion/01_CADRAGE_DU_PROBLEME.md`, `02_ANALYSE_TERRAIN.md`, `03_ACTEURS_RESPONSABILITES.md`, `JOURNAL_DECISIONS.md` (décisions n°1 à n°4).
> Date : 9 juillet 2026.

---

## 1. Objectif de la phase

Formaliser les circuits administratifs actuels (AS-IS) de la DANTIC, identifier précisément où et pourquoi ils se rompent, puis proposer des circuits améliorés (TO-BE) où SYSTRA crée progressivement la mémoire administrative minimale. Cette phase prépare directement les diagrammes d'activité, les cas d'utilisation, les diagrammes de séquence, le diagramme de classes et le MCD/MLD (phase 14), ainsi que le chapitre de conception du mémoire. Elle reste une analyse fonctionnelle : aucun code, aucun choix technique, aucun diagramme UML définitif.

## 2. Rappel du contexte

Trois circuits représentatifs ont été retenus en phase 2 (Décision n°2) : accusé de réception, demande de stage, note/dossier à valider. Sept acteurs officiels et sept rôles situationnels ont été définis en phase 3 (Décision n°4) : responsable officiel, exécutant réel, transmetteur, validateur, correcteur, point de blocage, clôtureur. Le constat P11 (Décision n°3) reste central : aucune donnée de suivi structurée n'existe aujourd'hui ; seules subsistent des traces simples (date de réception ou de mise en action, date de remise/transmission, mention occasionnelle de retard, observation ponctuelle dans un registre, un cahier, un post-it ou un échange verbal). Les circuits TO-BE doivent donc rester réalistes : ils créent la mémoire minimale à partir de ces traces, sans supposer de rupture technologique (pas de scanner, saisie légère).

## 3. Définition d'un circuit administratif

*Définition de l'agent 03, validée par l'agent 01.*

**Circuit administratif** : chemin concret que suit un document ou un dossier dans l'organisation, depuis son point d'entrée (réception ou création interne) jusqu'à son point de sortie (clôture, archivage ou notification finale), en passant par une succession d'acteurs, d'actions et de décisions. Le circuit est le **trajet observable** ; il se distingue du **processus**, qui est l'ensemble des règles et activités qui organisent ce trajet (défini dans `contexte/GLOSSAIRE_ADMINISTRATIF.md`).

Un circuit administratif se décrit toujours par : un point de départ, une suite d'étapes (chacune associée à un acteur et une action), des points de décision (validations, retours), des points de risque (blocages possibles) et un point de clôture.

## 4. Différence entre document, tâche, action, validation, transmission, clôture et trace

| Notion | Définition courte | Exemple DANTIC |
|---|---|---|
| **Document** | Pièce administrative identifiable (numéro, date, désignation) qui entre, circule ou sort de la direction. | Une lettre de demande de stage, une note interne. |
| **Tâche** | Travail confié à un acteur, généralement lié à un document : saisir, rédiger, préparer, vérifier. | « Préparer le dossier de réponse à la demande de stage. » |
| **Action** | Geste concret et daté accompli par un acteur sur un document ou une tâche à un instant donné. | L'agent remet le dossier au chef de bureau. |
| **Validation** | Action par laquelle un responsable se prononce (vérifie, confirme, approuve ou rejette) sur un document ou une tâche. | Le chef de bureau confirme le dossier. |
| **Transmission** | Action par laquelle un document ou dossier passe d'un acteur à un autre. | La secrétaire porte le dossier enregistré au bureau destinataire. |
| **Clôture** | Action qui termine formellement le circuit : notification, classement ou archivage. | La secrétaire de la directrice enregistre la sortie du dossier approuvé. |
| **Trace** | Enregistrement conservé (aujourd'hui rare) d'une action : qui, quoi, quand, avec quelle décision. | Une mention au registre ; demain, un événement SYSTRA. |

Un circuit est donc une **suite ordonnée d'actions** (dont certaines sont des transmissions et des validations) portant sur un document et/ou ses tâches associées, et dont la clôture marque la fin ; la trace est ce qui permet de **reconstituer** cette suite après coup — c'est précisément ce qui manque aujourd'hui (P11).

## 5. Circuit AS-IS n°1 — Accusé de réception

| Élément | Description |
|---|---|
| **Point de départ** | Arrivée d'un document au secrétariat (porteur interne ou externe). |
| **Acteurs impliqués** | Porteur, secrétaire, agent du bureau destinataire (réception finale). |
| **Étapes actuelles** | 1. Remise du document au secrétariat ; 2. Enregistrement partiel (date, numéro, désignation, provenance, destination) ; 3. Établissement de l'accusé (souche ou mention datée) ; 4. Remise de l'accusé au porteur ; 5. Orientation du document vers le bureau. |
| **Documents manipulés** | Document entrant, registre, souche d'accusé. |
| **Traces actuelles disponibles** | Date d'enregistrement (quand le registre est tenu) ; souche de l'accusé (quand elle existe). |
| **Informations souvent absentes** | Confirmation que le document est bien arrivé au bureau destinataire ; identité de la personne qui l'a réceptionné au bureau ; heure exacte. |
| **Points de blocage** | Secrétaire absente (dépôt sans enregistrement) ; registre indisponible ; document remis directement à un agent sans passer par le secrétariat. |
| **Retours possibles** | Refus du dépôt (destinataire erroné, pièce incomplète), document retourné au porteur. |
| **Validations possibles** | Signature ou visa de la personne qui réceptionne au bureau (rarement conservé). |
| **Point de clôture** | Document remis au bureau destinataire, accusé délivré. |
| **Risques si non tracé** | Le document « existe » selon le porteur (il a un accusé) mais peut disparaître entre le secrétariat et le bureau sans que personne ne puisse le prouver ; contestations impossibles à trancher. |

## 6. Circuit AS-IS n°2 — Demande de stage

| Élément | Description |
|---|---|
| **Point de départ** | Dépôt d'une lettre de demande de stage (avec pièces jointes) au secrétariat. |
| **Acteurs impliqués** | Demandeur, secrétaire, agent, chef de bureau, chef de division, directrice, secrétaire de la directrice. |
| **Étapes actuelles** | 1. Réception et enregistrement ; 2. Transmission à la direction pour orientation ; 3. Orientation vers le bureau d'accueil potentiel ; 4. Examen de la capacité d'accueil par le chef de bureau ; 5. Préparation d'un avis/projet de réponse par un agent ; 6. Vérification par le chef de bureau ; 7. Confirmation par le chef de division ; 8. Décision de la directrice ; 9. Notification au demandeur ; 10. Affectation du stagiaire si acceptation. |
| **Documents manipulés** | Lettre de demande, pièces jointes, note de transmission, projet de réponse, réponse signée. |
| **Traces actuelles disponibles** | Enregistrement initial éventuel ; décision finale signée. |
| **Informations souvent absentes** | Durée d'attente à chaque étape ; motifs des avis intermédiaires ; identité de l'agent réel ayant préparé l'avis ; nombre d'allers-retours. |
| **Points de blocage** | Demande en attente d'orientation ; chef ou directrice absent ; dossier oublié sur un bureau. |
| **Retours possibles** | Projet de réponse retourné à l'agent (erreurs, informations manquantes) ; demande retournée au bureau pour complément d'avis. |
| **Validations possibles** | Vérification du chef de bureau, confirmation du chef de division, décision de la directrice. |
| **Point de clôture** | Réponse signée notifiée au demandeur, affectation effective si acceptation. |
| **Risques si non tracé** | Le demandeur relance sans réponse claire sur l'état du dossier ; la direction ne peut pas savoir combien de demandes sont en attente ni depuis quand ; aucune mémoire pour traiter des demandes similaires à l'avenir. |

## 7. Circuit AS-IS n°3 — Note administrative ou dossier à valider

| Élément | Description |
|---|---|
| **Point de départ** | Instruction de la hiérarchie ou besoin du bureau de préparer une note, un rapport ou un dossier. |
| **Acteurs impliqués** | Agent rédacteur (titulaire ou exécutant de circonstance), chef de bureau, chef de division, directrice, secrétaire de la directrice, éventuellement Secrétariat Général. |
| **Étapes actuelles** | 1. Réception de l'instruction ; 2. Collecte d'informations et préparation par l'agent ; 3. Remise au chef de bureau ; 4. Vérification (retour ou confirmation) ; 5. Transmission au chef de division ; 6. Examen (conseil, confirmation, orientation) ; 7. Transmission à la directrice via sa secrétaire ; 8. Décision (approbation, rejet, orientation) ; 9. Enregistrement et transmission par la secrétaire de la directrice ; 10. Remontée éventuelle au Secrétariat Général ; 11. Classement/archivage. |
| **Documents manipulés** | Instruction initiale, brouillons successifs, dossier constitué, note/rapport final, bordereau de transmission. |
| **Traces actuelles disponibles** | Éventuel enregistrement de sortie ; document final signé. |
| **Informations souvent absentes** | Durée de séjour chez chaque acteur ; motifs précis des retours ; identité de l'exécutant réel si différent du titulaire ; nombre d'allers-retours ; localisation du dossier à un instant donné. |
| **Points de blocage** | Dossier chez un responsable absent ou surchargé ; instruction initiale imprécise ; allers-retours répétés sans mémoire des corrections. |
| **Retours possibles** | À chaque niveau : chef de bureau → agent, chef de division → bureau, directrice → division ou bureau. Motifs rarement écrits. |
| **Validations possibles** | Trois niveaux successifs (chef de bureau, chef de division, directrice), plus Secrétariat Général en aval. |
| **Point de clôture** | Note/dossier approuvé, transmis à son destinataire final et classé. |
| **Risques si non tracé** | C'est le circuit où la perte de contrôle est maximale : impossible de savoir qui a fait quoi, quand, pourquoi, avec quelle décision (P8) ; c'est le cœur du problème central formulé en phase 1. |

## 8. Ruptures observées dans les circuits actuels

*Synthèse transversale des agents 03 et 15, applicable aux trois circuits.*

| # | Rupture | Circuit(s) concerné(s) | Conséquence |
|---|---|---|---|
| RU1 | Document reçu mais mal enregistré (ou pas enregistré) | 1, 2, 3 | Perte de la première trace ; document « invisible » dès l'entrée |
| RU2 | Document transmis sans preuve de remise | 1, 2, 3 | Contestation impossible entre deux acteurs (« je ne l'ai jamais reçu ») |
| RU3 | Tâche confiée oralement | 2, 3 | Instruction non vérifiable, exécution imprécise |
| RU4 | Exécution hors attribution non visible | 3 (et ponctuellement 2) | L'exécutant réel n'apparaît nulle part (cf. phase 3) |
| RU5 | Validation en cours sans date claire de début | 2, 3 | Impossible de mesurer un délai de validation |
| RU6 | Retour pour correction non enregistré | 1 (rare), 2, 3 | Motif perdu, erreurs répétées, retravail |
| RU7 | Retard connu verbalement mais non mesuré | 1, 2, 3 | Confirme P11 : le retard existe dans les têtes, pas dans les données |
| RU8 | Document difficile à retrouver a posteriori | 1, 2, 3 | Preuve directe du problème central (test I4, phase 2) |
| RU9 | Responsable officiel différent de l'exécutant réel, non documenté | 2, 3 | Écart de responsabilité invisible (cf. phase 3) |
| RU10 | Absence d'historique fiable de bout en bout | 1, 2, 3 | Aucun circuit n'est reconstituable dans son intégralité aujourd'hui |

Constat commun : les ruptures ne se situent presque jamais **à l'intérieur** d'une étape (chacun sait faire son travail) mais **entre** deux étapes ou deux acteurs — c'est exactement là que SYSTRA doit porter son effort de traçabilité.

## 9. Circuit TO-BE n°1 — Accusé de réception avec SYSTRA

| Étape TO-BE | Événement canonique | Rôle situationnel | Ce que SYSTRA change |
|---|---|---|---|
| 1. Remise du document au secrétariat | **Réception** | Exécutant réel (secrétaire) | Enregistrement minimal immédiat : numéro, date, provenance, destination, auteur de l'événement |
| 2. Émission de l'accusé | Réception (suite) | Exécutant réel | L'accusé devient une conséquence directe de l'enregistrement, pas un acte séparé |
| 3. Orientation vers le bureau | **Transmission** (envoi) | Transmetteur (secrétaire) | Trace de l'envoi : vers quel bureau, à quelle date |
| 4. Réception au bureau | **Transmission** (réception croisée) | Exécutant réel (agent/chef du bureau) | Confirmation de réception au bureau = équivalent numérique de l'accusé ; ferme la boucle ouverte par RU2 |
| 5. Clôture du circuit court | **Clôture** | Clôtureur | Le document entre officiellement « en vie » dans le système, prêt pour un traitement (circuits 2 ou 3) |

**Indicateurs possibles** : taux d'enregistrement à l'arrivée (I1), délai entre réception et confirmation de réception au bureau (nouveau), taux de transmissions sans confirmation (mesure directe de RU2).

## 10. Circuit TO-BE n°2 — Demande de stage avec SYSTRA

| Étape TO-BE | Événement canonique | Rôle situationnel | Ce que SYSTRA change |
|---|---|---|---|
| 1. Réception et enregistrement | Réception | Exécutant réel (secrétaire) | Comme circuit 1 |
| 2. Orientation vers la direction puis le bureau | Transmission | Transmetteur | Trace de chaque transmission, avec confirmation |
| 3. Mise en action par le chef de bureau (examen de capacité) | **Mise en action** | Responsable officiel ou exécutant réel | Horodatage du démarrage effectif du traitement, distinct de la simple réception |
| 4. Affectation à un agent pour préparer l'avis | **Affectation** | Responsable officiel (qui affecte) → exécutant réel (qui reçoit) | Le système enregistre qui affecte et à qui, même si l'exécutant diffère du titulaire habituel |
| 5. Préparation de l'avis/réponse | **Traitement** | Exécutant réel | Horodatage de début et de fin de traitement |
| 6. Vérification par le chef de bureau | **Validation** ou **rejet** (retour) | Validateur / correcteur | Motif de retour conservé et consultable par l'agent |
| 7. Confirmation par le chef de division | Validation | Validateur | Avis et motif tracés |
| 8. Décision de la directrice | Validation ou rejet | Validateur | Décision et motif tracés, horodatés |
| 9. Notification au demandeur | Transmission (externe) | Transmetteur | Trace de la notification (date, moyen) |
| 10. Affectation du stagiaire si acceptation | Clôture | Clôtureur | Dossier clos, historique consultable dans son intégralité |

**Indicateurs possibles** : délai entre réception et mise en action, délai de traitement, nombre de retours et motifs, délai total jusqu'à notification, taux de demandes en attente à un instant donné.

## 11. Circuit TO-BE n°3 — Note administrative ou dossier à valider avec SYSTRA

| Étape TO-BE | Événement canonique | Rôle situationnel | Ce que SYSTRA change |
|---|---|---|---|
| 1. Réception de l'instruction | Réception (ou création interne) | Responsable officiel | Le dossier existe dans le système dès l'instruction, avec son responsable officiel désigné |
| 2. Mise en action par le bureau | Mise en action | Responsable officiel ou exécutant réel | Horodatage du démarrage réel des travaux |
| 3. Affectation à l'agent chargé (titulaire ou exécutant de circonstance) | Affectation | Responsable officiel → exécutant réel | Écart officiel/réel visible et daté, avec motif facultatif (délégation, absence, appui) |
| 4. Préparation du dossier | Traitement | Exécutant réel | Durée de traitement mesurable |
| 5. Remise au chef de bureau | Transmission | Transmetteur | Preuve de remise, fin de l'attente côté agent |
| 6. Vérification | Validation ou rejet (retour) | Validateur / correcteur | Motif du retour conservé, consultable par l'agent, compteur d'allers-retours |
| 7. Transmission au chef de division | Transmission | Transmetteur | Preuve de transmission inter-niveaux |
| 8. Examen (conseil, confirmation, orientation) | Validation | Validateur | Décision et motif tracés |
| 9. Transmission à la directrice via sa secrétaire | Transmission | Transmetteur | File d'attente visible côté direction |
| 10. Décision de la directrice | Validation ou rejet | Validateur | Décision, motif et date, base du tableau de bord de la directrice |
| 11. Enregistrement et transmission (secrétaire de la directrice) | Transmission | Transmetteur / clôtureur partiel | Remontée fiable vers le Secrétariat Général |
| 12. Classement/archivage | **Clôture** | Clôtureur | Dossier fermé, parcours intégralement consultable |

**Événement transversal** : à toute étape, un acteur peut déclarer un **blocage** (dossier sans mouvement, motif facultatif) — c'est l'événement qui rend visibles les points de blocage (rôle situationnel n°6) sans attendre la relance hiérarchique.

**Indicateurs possibles** : tous les indicateurs du palier 2/3 de la phase 2 (délais par étape, taux de retours, taux d'exécution hors attribution, dossiers bloqués) deviennent calculables en continu sur ce circuit, qui est le plus riche et le plus représentatif du problème central.

## 12. Cycle de vie minimal d'un document administratif

*Le cycle de vie couvre les trois circuits ; certains statuts ne s'appliquent qu'au circuit 3 (le plus complet).*

| Statut | Signification | Acteur qui peut le déclencher | Trace attendue | Risque si non suivi |
|---|---|---|---|---|
| **RECU** | Le document est arrivé au secrétariat ou dans le système. | Secrétaire (ou agent, réception directe) | Événement réception : date, auteur, provenance | Document non comptabilisé dès l'entrée (RU1) |
| **ENREGISTRE** | Le document a reçu un numéro et ses métadonnées de base. | Secrétaire | Numéro unique, date, désignation, provenance, destination | Doublons ou trous de numérotation |
| **MIS_EN_ACTION** | Le traitement démarre effectivement (le dossier n'attend plus dans une pile). | Responsable officiel ou exécutant réel du bureau destinataire | Date de démarrage, auteur | Délai réception → action non mesurable (RU7) |
| **AFFECTE** | Une personne précise est désignée pour traiter (peut différer du titulaire officiel). | Chef de bureau (ou responsable officiel) | Affecté officiel + exécutant réel désigné | Exécution hors attribution invisible (RU4, RU9) |
| **EN_TRAITEMENT** | Le dossier est en cours de préparation par l'exécutant réel. | Exécutant réel | Début/fin de traitement | Durée réelle de préparation inconnue |
| **TRANSMIS** | Le document a été remis à l'acteur suivant. | Transmetteur | Émetteur, destinataire, date d'envoi | Perte entre deux acteurs, sans preuve (RU2) |
| **EN_ATTENTE_VALIDATION** | Le document attend une décision d'un niveau hiérarchique. | Système (déclenché par la transmission) | Date d'entrée en attente, niveau concerné | Délai de validation non mesurable (RU5) |
| **RETOURNE_CORRECTION** | Le document a été renvoyé à son auteur avec un motif. | Validateur (correcteur) | Motif, date, auteur du retour | Motif perdu, erreurs répétées (RU6) |
| **REJETE** | Le document est refusé définitivement à ce niveau. | Validateur | Motif, date, auteur | Décision sans justification tracée |
| **BLOQUE** | Le document est sans mouvement au-delà du délai de référence. | Système (détection) ou acteur (déclaration) | Date de constat, niveau/acteur concerné, motif facultatif | Blocage découvert seulement à la relance (P7) |
| **VALIDE** | Le document a reçu une décision favorable à ce niveau. | Validateur | Date, auteur, décision | — |
| **CLOTURE** | Le circuit est formellement terminé (notification/décision finale rendue). | Clôtureur | Date de clôture, auteur | Dossier « fantôme », ni fini ni suivi (RU8, RU10) |
| **ARCHIVE** | Le document est classé pour conservation. | Bureau Archives ou clôtureur | Date et lieu de classement (référence) | Mémoire perdue après clôture (P1) |

## 13. Cycle de vie minimal d'une tâche administrative

| Statut | Signification | Acteur qui peut le déclencher | Événement associé | Trace attendue |
|---|---|---|---|---|
| **CREEE** | La tâche est identifiée et rattachée à un document. | Responsable officiel (ou système, à la mise en action du document) | Mise en action / affectation | Date de création, document lié |
| **AFFECTEE** | La tâche est confiée à un exécutant précis. | Chef de bureau | Affectation | Titulaire officiel + exécutant réel |
| **EN_COURS** | L'exécutant travaille effectivement sur la tâche. | Exécutant réel | Traitement | Date de début |
| **EN_ATTENTE_VALIDATION** | La tâche est achevée par l'exécutant et transmise pour vérification. | Exécutant réel (par la transmission) | Transmission | Date de transmission |
| **RETOURNEE_CORRECTION** | La tâche est renvoyée à l'exécutant avec un motif. | Validateur | Rejet (retour) | Motif, date |
| **REJETEE** | La tâche est abandonnée ou refusée définitivement. | Validateur ou responsable officiel | Rejet | Motif, date |
| **BLOQUEE** | La tâche est sans progression au-delà du délai de référence. | Système ou acteur | Blocage | Date de constat, motif facultatif |
| **TERMINEE** | La tâche est achevée et validée. | Validateur | Validation | Date, auteur |
| **CLOTUREE** | La tâche est formellement close (rattachée à la clôture du document). | Clôtureur | Clôture | Date |

## 14. Table des transitions entre statuts

*Table de référence commune aux documents et tâches (les deux cycles de vie partagent la même logique de transitions). « Objet concerné » précise si la transition s'applique au document, à la tâche, ou aux deux.*

| Objet concerné | Statut de départ | Action | Statut d'arrivée | Acteur / rôle situationnel | Trace générée | Condition | Risque si non tracé |
|---|---|---|---|---|---|---|---|
| Document | — | Réceptionner | RECU | Exécutant réel (secrétaire) | Événement réception | Document physiquement ou formellement reçu | RU1 |
| Document | RECU | Enregistrer | ENREGISTRE | Exécutant réel (secrétaire) | Numéro + métadonnées | Informations minimales disponibles | RU1, RU8 |
| Document | ENREGISTRE | Mettre en action | MIS_EN_ACTION | Responsable officiel / exécutant réel | Événement mise en action | Dossier pris en charge par le bureau destinataire | RU7 |
| Document + Tâche | MIS_EN_ACTION | Affecter | AFFECTE / CREEE→AFFECTEE | Responsable officiel (affecte) | Affectation : officiel + réel | Un exécutant est désigné | RU4, RU9 |
| Tâche | AFFECTEE | Traiter | EN_COURS | Exécutant réel | Événement traitement | Travail démarré | — |
| Document + Tâche | EN_TRAITEMENT / EN_COURS | Transmettre | TRANSMIS / EN_ATTENTE_VALIDATION | Transmetteur | Événement transmission (envoi + réception croisée) | Travail jugé achevé par l'exécutant | RU2 |
| Document + Tâche | TRANSMIS | Demander validation | EN_ATTENTE_VALIDATION | Système (à réception) ou transmetteur | Entrée en file d'attente, horodatée | Destinataire de validation identifié | RU5 |
| Document + Tâche | EN_ATTENTE_VALIDATION | Valider | VALIDE / TERMINEE | Validateur | Décision, date, auteur | Décision favorable rendue | — |
| Document + Tâche | EN_ATTENTE_VALIDATION | Rejeter | REJETE / REJETEE | Validateur | Décision + motif | Décision défavorable définitive | — |
| Document + Tâche | EN_ATTENTE_VALIDATION | Retourner pour correction | RETOURNE_CORRECTION / RETOURNEE_CORRECTION | Validateur (correcteur) | Motif + date + auteur | Travail incomplet ou incorrect | RU6 |
| Document + Tâche | RETOURNE_CORRECTION | Traiter (à nouveau) | EN_TRAITEMENT / EN_COURS | Exécutant réel | Nouvel événement traitement, lié au retour précédent | Corrections engagées | RU6 |
| Document + Tâche | tout statut actif | Déclarer blocage | BLOQUE / BLOQUEE | Système (délai dépassé) ou tout acteur concerné | Date de constat, motif facultatif | Absence de mouvement au-delà du délai de référence | RU7, P7 |
| Document + Tâche | BLOQUE / BLOQUEE | Reprendre | (retour au statut précédent) | Acteur concerné ou sa hiérarchie | Événement de reprise | Motif du blocage levé | — |
| Document | VALIDE (dernier niveau) | Clôturer | CLOTURE / CLOTUREE | Clôtureur | Date de clôture, auteur | Décision finale rendue et notifiée | RU10 |
| Document | CLOTURE | Archiver | ARCHIVE | Bureau Archives ou clôtureur | Référence de classement | Dossier physiquement/numériquement classé | P1 |

## 15. Correspondance avec les 9 événements canoniques

| Événement canonique | Circuit 1 (Accusé) | Circuit 2 (Demande de stage) | Circuit 3 (Note/dossier) |
|---|---|---|---|
| 1. Réception | ✔ (point de départ) | ✔ (point de départ) | ✔ (point de départ) |
| 2. Mise en action | — (circuit trop court) | ✔ (examen de capacité) | ✔ (démarrage des travaux) |
| 3. Affectation | — | ✔ (agent chargé de l'avis) | ✔ (agent chargé du dossier — point sensible de l'écart officiel/réel) |
| 4. Traitement | — | ✔ (préparation de l'avis) | ✔ (préparation du dossier) |
| 5. Transmission | ✔ (orientation vers le bureau) | ✔ (plusieurs transmissions inter-niveaux) | ✔ (transmissions à chaque niveau hiérarchique) |
| 6. Validation | (✔) visa de réception, optionnel | ✔ (3 niveaux) | ✔ (3 niveaux + Secrétariat Général) |
| 7. Rejet | (✔) refus de dépôt | ✔ (refus de la demande) | ✔ (rejet à tout niveau) |
| 8. Blocage | (✔) rare (absence secrétaire) | ✔ (attente d'orientation, absence) | ✔ (fréquent : c'est le circuit le plus exposé) |
| 9. Clôture | ✔ (remise au bureau) | ✔ (notification + affectation stagiaire) | ✔ (classement/archivage) |

Lecture : le circuit 3 mobilise **tous** les événements canoniques et constitue le cas le plus complet ; le circuit 1 n'en mobilise que trois (réception, transmission, clôture) et sert de brique de base ; le circuit 2 est un cas intermédiaire pédagogiquement utile pour le mémoire (concret, compréhensible par un jury non spécialiste).

## 16. Correspondance avec les 7 rôles situationnels

| Rôle situationnel | Où il apparaît dans les circuits | Événement porteur |
|---|---|---|
| 1. Responsable officiel | Désigné dès l'affectation (circuits 2 et 3) | Affectation |
| 2. Exécutant réel | Systématiquement présent, peut différer du responsable officiel (RU4, RU9) | Affectation, traitement |
| 3. Transmetteur | Présent à chaque passage entre acteurs, dans les trois circuits | Transmission |
| 4. Validateur | Présent aux niveaux chef de bureau, chef de division, directrice (circuits 2 et 3) | Validation |
| 5. Correcteur (retour) | Présent chaque fois qu'un travail est retourné (circuits 2 et 3, exceptionnellement circuit 1) | Rejet (retour) |
| 6. Point de blocage | Peut survenir à toute étape active, surtout circuit 3 | Blocage |
| 7. Clôtureur | Présent à la fin de chaque circuit | Clôture |

Ce tableau confirme la cohérence du modèle : les 7 rôles de la phase 3 s'incarnent exactement dans les 9 événements canoniques et la table des transitions (section 14), sans notion supplémentaire à inventer.

## 17. Indicateurs rendus possibles par les circuits

| Indicateur | Formule / principe | Circuit(s) source | Palier (phase 2) |
|---|---|---|---|
| Délai entre réception et mise en action | Date MIS_EN_ACTION − date RECU | 2, 3 | Palier 3 (mesurable seulement avec SYSTRA en continu ; palier 2 sur l'échantillon terrain) |
| Délai entre traitement et validation | Date VALIDE (ou rejet) − date TRANSMIS | 2, 3 | Palier 3 |
| Nombre de retours pour correction | Comptage des transitions vers RETOURNE_CORRECTION | 2, 3 (rare : 1) | Palier 2 puis 3 |
| Nombre de documents bloqués | Comptage des statuts BLOQUE à un instant donné | 1, 2, 3 | Palier 1 (comptage possible dès aujourd'hui par observation) puis 3 |
| Nombre de documents clôturés (sur une période) | Comptage des transitions vers CLOTURE | 1, 2, 3 | Palier 3 |
| Taux de reconstituabilité | Part des documents dont l'historique complet est consultable | 1, 2, 3 | Palier 1 (test actuel, I4) puis 3 (100 % visé avec SYSTRA) |
| Taux de dossiers sans mouvement | Part des dossiers actifs sans événement depuis N jours | 2, 3 | Palier 3 |
| Taux d'exécution hors attribution (si donnée disponible) | Part des affectations où exécutant réel ≠ responsable officiel | 2, 3 | Palier 2 (échantillon, sensible) puis 3 (agrégé, cf. Décision n°4) |

Ce tableau relie directement les circuits formalisés dans cette phase aux indicateurs I1-I6 déjà proposés en phase 2, sans en créer de nouveaux : la cohérence inter-phases est ainsi assurée.

## 18. Analyse AS-IS / TO-BE : apport de SYSTRA

| Dimension | AS-IS (aujourd'hui) | TO-BE (avec SYSTRA) |
|---|---|---|
| Première trace | Parfois (registre irrégulier) | Systématique (événement réception + numéro unique) |
| Preuve de transmission | Absente (RU2) | Événement à deux faces : envoi et réception croisée |
| Motif de retour | Oral ou post-it, perdu (RU6) | Conservé, daté, consultable par l'agent |
| Exécutant réel | Invisible (RU4, RU9) | Enregistré à l'affectation, distinct du responsable officiel, motif d'écart facultatif |
| Détection des blocages | À la relance uniquement (P7) | Déclaration ou détection automatique par dépassement de délai |
| Reconstitution d'un parcours | Rare et longue, souvent impossible (RU8, RU10) | Historique consultable en continu (principe d'ajout seul) |
| Mesure des délais | Verbale, non mesurée (P11) | Calculée automatiquement à partir des événements horodatés |
| Numérisation requise | — | Aucune : la traçabilité repose sur les métadonnées et événements, pas sur le contenu (cohérent avec Décision n°1) |
| Charge de saisie | Aucune (mais aucune trace non plus) | Minimale : chaque événement se déclare en quelques secondes (listes, valeurs par défaut) |

**Apport résumé** : SYSTRA ne remplace aucune étape humaine des circuits (Décision n°1 : les circuits et la hiérarchie sont respectés) ; il ajoute, à chaque étape déjà existante, un enregistrement minimal qui referme les dix ruptures identifiées en section 8. C'est un apport de **traçabilité et de mesure**, pas de réorganisation.

## 19. Critique du rapporteur universitaire

*Consultation virtuelle de l'agent 12.*

1. **Nombre de circuits : raisonnable.** Trois circuits, du plus simple au plus complet, avec le circuit 3 qui mobilise tous les événements : c'est pédagogiquement efficace et suffisant pour un mémoire de niveau L4. Ne pas en ajouter d'autres à ce stade.
2. **Statuts : nombre à surveiller, mais justifiés.** 13 statuts pour le document, 9 pour la tâche : c'est dense mais chaque statut correspond à une rupture réelle identifiée (section 8) ou à un événement canonique. Recommandation : dans le mémoire, présenter d'abord un cycle de vie **simplifié** (6-7 statuts macro : reçu, en traitement, en validation, retourné, validé/rejeté, clôturé) puis détailler la version complète en annexe ou en section technique. Ne pas alourdir le corps du texte.
3. **Réalisme sans scanner : confirmé.** Aucune étape TO-BE n'exige de numérisation ; tous les événements portent sur des métadonnées et des décisions, cohérent avec la Décision n°1 et le principe de mémoire minimale.
4. **Apport informatique bien démontré.** Le tableau AS-IS/TO-BE (section 18) et la table des transitions (section 14) montrent un vrai travail de modélisation, pas une simple description administrative : c'est la preuve que le sujet est informatique et pas seulement administratif (cf. section 6 du cadrage, phase 1).
5. **Différence AS-IS/TO-BE : claire.** Chaque étape TO-BE référence explicitement la rupture AS-IS qu'elle referme (colonne « ce que SYSTRA change »). C'est exactement la démonstration qu'un jury attend.
6. **Point de vigilance :** le statut BLOQUE et le rôle « point de blocage » doivent rester factuels dans la rédaction (rappel de la Décision n°4) : jamais de vocabulaire imputant une faute. Le délai de référence (proposé à 5 jours ouvrés en phase 2) reste une hypothèse à confirmer sur le terrain.

**Verdict : accepté avec réserves** — (a) présenter un cycle de vie simplifié en corps de texte et détaillé en annexe, (b) ne pas dépasser les trois circuits actuels, (c) maintenir le vocabulaire factuel sur les blocages.

## 20. Consensus des agents

- **Circuits retenus officiellement** : les trois circuits (accusé de réception, demande de stage, note/dossier à valider), sans en ajouter d'autres — confirmé par le rapporteur.
- **Statuts retenus pour le document** : les 13 statuts de la section 12 (RECU à ARCHIVE), avec présentation simplifiée en 6-7 statuts macro pour le corps du mémoire.
- **Statuts retenus pour la tâche** : les 9 statuts de la section 13 (CREEE à CLOTUREE).
- **Événements obligatoires dans le MVP** : les 9 événements canoniques confirmés (réception, mise en action, affectation, traitement, transmission, validation, rejet, blocage, clôture) ; l'archivage est traité comme une extension de la clôture, pas comme un événement distinct au MVP.
- **Limites à déclarer** : le délai de référence pour le blocage (5 jours ouvrés) est une hypothèse à valider sur le terrain ; la donnée d'exécution hors attribution reste sensible et dépend de la saisie (cf. Décision n°4) ; le circuit 1 est volontairement simplifié (3 événements sur 9) et ne doit pas être présenté comme représentatif de la complexité du problème.
- **Suite après la phase 4** : les statuts et transitions de ce livrable deviennent la base directe des diagrammes d'activité et d'états (phase 14, agent 14 UML/MERISE) ; avant cela, les modules fonctionnels doivent être définis (phase 9, agent 04 Ingénieur logiciel) à partir des objets « document », « tâche », « validation », « événement de traçabilité » déjà esquissés ici.

## 21. Décision recommandée

Adopter les **trois circuits représentatifs avec cycles de vie complets** (13 statuts document, 9 statuts tâche, 9 événements canoniques) comme référence unique du projet, plutôt que de modéliser l'ensemble des circuits possibles de la DANTIC (irréaliste et redondant, le circuit 3 couvrant déjà tous les cas de figure) ou de se limiter à un seul circuit central (insuffisant pour illustrer la diversité des situations : circuit court sans validation, circuit avec décision externe, circuit complet avec trois niveaux de validation). Cette décision est enregistrée comme **Décision n°5** dans `JOURNAL_DECISIONS.md`.

## 22. Questions à poser à Kevin avant la suite

1. **Délai de référence du blocage** : 5 jours ouvrés te semble-t-il réaliste pour la DANTIC, ou faut-il l'ajuster selon ce que tu observes sur le terrain ?
2. **Circuit 1 dans le mémoire** : penses-tu qu'il faille le garder comme circuit à part entière, ou seulement comme illustration rapide en introduction du chapitre, le circuit 3 portant l'essentiel de la démonstration ?
3. **Présentation des statuts** : préfères-tu présenter directement les 13 statuts détaillés dans le corps du mémoire, ou suivre la recommandation du rapporteur (version simplifiée en corps de texte, détail en annexe) ?
4. **Archivage** : le Bureau Archives a-t-il un fonctionnement propre qu'il faudrait documenter séparément, ou peut-il rester une simple extension de la clôture au niveau du MVP ?
5. **Validation terrain des ruptures** : parmi les dix ruptures listées (section 8), lesquelles as-tu déjà pu confirmer par observation ou entretien, et lesquelles restent à vérifier ?

## 23. Prochaine phase recommandée

**Phase 5 — Analyse des responsabilités (approfondissement)** ou, selon la feuille de route de l'orchestrateur, **Phase 6 — Proposition de valeur**, conduite avec les agents **16 (Innovation publique)** et **08 (Marketing B2B/B2G)**. Objectif : formuler la proposition de valeur de SYSTRA en une phrase puis la décliner, en s'appuyant directement sur l'apport démontré dans ce livrable (section 18 : traçabilité + mesure là où rien n'existait). Livrable attendu : `livrables_reflexion/05_PROPOSITION_VALEUR.md`.

Critère de fin de phase 4 (orchestrateur) : circuits AS-IS et TO-BE formalisés et cohérents entre eux, cycles de vie et table des transitions produits, correspondance avec les événements canoniques et les rôles situationnels vérifiée — **atteint**, sous réserve des vérifications terrain listées en section 22.
