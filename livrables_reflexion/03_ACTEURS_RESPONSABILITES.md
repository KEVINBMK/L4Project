# 03 — Acteurs et responsabilités SYSTRA

> Livrable de la phase 3, produit selon la méthode de l'orchestrateur intelligent.
> Agents consultés : 00 Orchestrateur, 02 Expert gouvernance administrative, 01 Analyste métier administration publique, 03 Expert processus et workflow, 15 Expert validation terrain, 12 Rapporteur universitaire exigeant, avec appui ponctuel de 06 Expert données et indicateurs (traces et mesurabilité).
> Sources : fichiers `contexte/`, `livrables_reflexion/01_CADRAGE_DU_PROBLEME.md`, `livrables_reflexion/02_ANALYSE_TERRAIN.md`, `JOURNAL_DECISIONS.md` (décisions n°1 à n°3).
> Date : 9 juillet 2026.

---

## 1. Objectif de la phase

Identifier clairement les acteurs du futur système SYSTRA : leurs rôles officiels, leurs responsabilités réelles, leurs besoins, leurs douleurs, leurs interactions et leur place dans les circuits administratifs de la DANTIC. Cette analyse servira directement : aux cas d'utilisation (phase modélisation), au workflow (règles de passage des statuts), au modèle de données (MCD/MLD), à la matrice des permissions (sécurité) et au chapitre d'analyse de l'existant du mémoire. Elle doit rester une **analyse** : pas de code, pas de diagrammes définitifs, pas de technologies.

## 2. Rappel du contexte

À la DANTIC, la chaîne hiérarchique officielle est : agent → chef de bureau → chef de division → directrice → Secrétariat Général, avec le secrétariat comme porte d'entrée des documents et la secrétaire de la directrice comme point de passage vers la direction. Mais le fonctionnement réel s'écarte de l'organigramme : des tâches sont exécutées hors attribution (P5), les responsables réellement actifs ne sont pas toujours les titulaires officiels (P6), les absences perturbent les validations (P4), et — constat P11 (Décision n°3) — **aucune donnée structurée ne permet aujourd'hui de savoir qui a réellement fait quoi**. Les seules traces sont simples et éparses : dates de réception ou de transmission, mentions occasionnelles. SYSTRA doit donc permettre de distinguer, pour chaque activité : le responsable officiel, l'exécutant réel, le transmetteur, le validateur, la personne qui retourne pour correction, le niveau où un dossier se bloque et la personne qui clôture — **sans accuser les personnes**.

## 3. Acteurs officiels identifiés

*Analyse de l'agent 02 (Gouvernance), enrichie par l'agent 01 (Analyste métier). Les difficultés proviennent des constats P1-P11 et devront être confirmées par les entretiens de la phase 2.*

### 3.1 Agent administratif

| Aspect | Description |
|---|---|
| Rôle officiel | Exécuter les tâches opérationnelles du bureau selon ses attributions. |
| Tâches habituelles | Saisie de données, rédaction de documents, préparation de dossiers, traitement des accusés de réception. |
| Documents manipulés | Dossiers en préparation, brouillons, pièces justificatives, courriers à traiter. |
| Décisions possibles | Aucune décision de validation ; choix opératoires dans les limites de l'instruction reçue. |
| Informations produites | Contenu des dossiers, projets de réponse, données saisies. |
| Informations consultées | Instruction reçue, motifs de retour (souvent oraux), documents sources. |
| Difficultés | Instructions imprécises, motifs de retour non conservés, travail refait plusieurs fois, tâches hors attribution acceptées par courtoisie, absence de preuve de remise. |

### 3.2 Secrétaire (secrétariat DANTIC)

| Aspect | Description |
|---|---|
| Rôle officiel | Recevoir, enregistrer et orienter les documents entrants ; délivrer les accusés de réception. |
| Tâches habituelles | Tenue du registre (date, numéro, désignation, provenance, destination), remise des accusés, orientation vers les bureaux. |
| Documents manipulés | Tous les documents entrants, registre, souches d'accusés. |
| Décisions possibles | Orientation de premier niveau (vers quel bureau), acceptation ou refus d'un dépôt manifestement erroné. |
| Informations produites | Enregistrements du registre, accusés de réception. |
| Informations consultées | Registre (pour les recherches), consignes d'orientation. |
| Difficultés | Enregistrement irrégulier (charge, absences), documents entrés sans passer par elle, recherches d'anciens documents longues et incertaines, aucune preuve de la remise effective aux bureaux. |

### 3.3 Chef de bureau

| Aspect | Description |
|---|---|
| Rôle officiel | Diriger le bureau ; répartir le travail ; vérifier les productions des agents ; transmettre au niveau supérieur. |
| Tâches habituelles | Affectation des tâches, vérification des dossiers, retours pour correction, confirmation et transmission. |
| Documents manipulés | Dossiers préparés par les agents, notes de transmission. |
| Décisions possibles | Retourner un travail (avec motif) ; confirmer et transmettre ; affecter ou réaffecter une tâche. |
| Informations produites | Décisions de vérification (confirmation/retour), motifs de retour (rarement écrits). |
| Informations consultées | Dossiers en cours du bureau, instructions de la hiérarchie. |
| Difficultés | Suivi des dossiers de mémoire, motifs de retour non conservés (allers-retours répétés), pas de preuve de transmission, gestion des absences des agents sans trace des réaffectations. |

### 3.4 Chef de division

| Aspect | Description |
|---|---|
| Rôle officiel | Coordonner plusieurs bureaux ; conseiller, confirmer ou orienter les dossiers avant la direction. |
| Tâches habituelles | Examen des dossiers transmis, conseils, confirmations, orientations vers d'autres bureaux, transmission à la directrice. |
| Documents manipulés | Dossiers confirmés par les chefs de bureau, notes d'orientation. |
| Décisions possibles | Confirmer ; retourner au bureau ; réorienter vers un autre bureau ; transmettre à la directrice. |
| Informations produites | Avis, orientations, confirmations. |
| Informations consultées | Dossiers transmis, historique des circuits (aujourd'hui : mémoire et échanges oraux). |
| Difficultés | Vue transversale sans outil (impossible de savoir ce qui est en cours dans les bureaux), blocages invisibles jusqu'à la relance, arbitrages non tracés. |

### 3.5 Secrétaire de la directrice

| Aspect | Description |
|---|---|
| Rôle officiel | Enregistrer ce qui arrive à la direction et ce qui en sort ; organiser les dossiers en attente de décision ; transmettre. |
| Tâches habituelles | Enregistrement (provenance, destination), file d'attente des dossiers, notification des décisions, transmissions vers le Secrétariat Général. |
| Documents manipulés | Dossiers soumis à la directrice, registres de la direction, courriers signés. |
| Décisions possibles | Ordre de présentation des dossiers (priorisation de fait) ; pas de décision de fond. |
| Informations produites | Enregistrements d'entrée/sortie de la direction, traces de transmission. |
| Informations consultées | Registres de la direction, décisions de la directrice. |
| Difficultés | Dossiers en souffrance pendant les absences de la directrice, demandes fréquentes de localisation (« où en est le dossier X ? »), pertes entre bureaux et direction. |

### 3.6 Directrice

| Aspect | Description |
|---|---|
| Rôle officiel | Diriger la DANTIC ; approuver, rejeter ou orienter les dossiers ; rendre compte au niveau supérieur. |
| Tâches habituelles | Décisions finales sur les dossiers, orientations, signatures, instructions à la hiérarchie interne. |
| Documents manipulés | Dossiers confirmés par les divisions, documents à signer. |
| Décisions possibles | Approbation ; rejet ; orientation ; instruction nouvelle. |
| Informations produites | Décisions finales et leurs motifs (rarement conservés au-delà de la signature). |
| Informations consultées | Dossiers soumis ; aujourd'hui aucune vue synthétique des circuits (volumes, retards, blocages). |
| Difficultés | Pilotage sans données (P10-P11), découverte tardive des blocages, impossibilité de contrôler les processus sur des faits. |

### 3.7 Secrétariat Général

| Aspect | Description |
|---|---|
| Rôle officiel | Niveau supérieur au ministère ; destinataire de certaines informations et dossiers approuvés. |
| Tâches habituelles | Réception des remontées, instructions descendantes. |
| Documents manipulés | Dossiers et rapports transmis par la direction. |
| Décisions possibles | Hors du périmètre interne de la DANTIC (acteur externe au système). |
| Informations produites | Instructions, accusés éventuels. |
| Informations consultées | Ce que la direction transmet. |
| Difficultés | Reçoit des informations tardives ou incomplètes, sans visibilité sur les circuits internes. |

### 3.8 Administrateur système (futur)

| Aspect | Description |
|---|---|
| Rôle officiel (futur) | Gérer les comptes utilisateurs, les rôles et le bon fonctionnement de SYSTRA ; probablement rattaché au Bureau Réseaux et Systèmes. |
| Tâches habituelles | Création/désactivation de comptes, attribution des rôles, sauvegardes, assistance de premier niveau. |
| Documents manipulés | Aucun document métier ; paramétrage du système. |
| Décisions possibles | Aucune décision métier ; gestion technique et des accès uniquement. |
| Difficultés anticipées | Cumul possible avec ses tâches actuelles, moyens limités, sollicitations d'assistance fréquentes au démarrage. |

### 3.9 Direction / auditeur (futur)

| Aspect | Description |
|---|---|
| Rôle officiel (futur) | Consulter l'historique et les rapports à des fins de contrôle interne ou d'audit, sans intervenir dans les circuits. |
| Tâches habituelles | Consultation d'historiques, vérification de parcours, lecture des indicateurs. |
| Décisions possibles | Aucune action sur les dossiers ; recommandations hors système. |
| Difficultés anticipées | Aujourd'hui, l'audit d'un parcours est simplement impossible (P8, P11) ; demain, risque de surinterprétation des traces individuelles — d'où les garde-fous de la section 17. |

## 4. Acteurs réels et responsabilités observables

*Analyse conjointe des agents 02 et 03. Le point clé : les rôles réels sont des **fonctions situationnelles**, pas des postes. Une même personne peut être exécutant réel sur un dossier et transmetteur sur un autre.*

### 4.1 Le constat

L'organigramme décrit des postes ; le terrain montre des **rôles joués au cas par cas**. Exemple observé (à intégrer tel quel dans l'analyse) : un agent du bureau Secrétariat peut être envoyé dans un autre bureau, comme Applications. Le chef de ce bureau lui demande une tâche ; il accepte par courtoisie. La personne officiellement responsable est absente ou indisponible. Le travail est donc fait par quelqu'un d'autre que le titulaire — et **aucune trace ne le montre**. Ni l'agent qui a rendu service, ni le titulaire absent, ni le chef qui a réaffecté ne sont visibles dans les registres actuels.

### 4.2 Les sept rôles situationnels à distinguer

| Rôle situationnel | Définition courte | Exemple DANTIC |
|---|---|---|
| **Responsable officiel** | Titulaire du poste auquel l'activité est attribuée par les textes. | L'agent du bureau Applications chargé du dossier selon les attributions. |
| **Exécutant réel** | Personne qui accomplit effectivement la tâche. | L'agent du Secrétariat venu prêter main-forte. |
| **Transmetteur** | Personne qui fait passer physiquement ou formellement le dossier d'un acteur à un autre. | La secrétaire qui porte le dossier au bureau ; le chef qui transmet à la division. |
| **Validateur** | Personne qui se prononce favorablement (vérification, confirmation, approbation). | Chef de bureau, chef de division, directrice. |
| **Correcteur (retour)** | Personne qui renvoie le travail pour correction, avec ou sans motif exprimé. | Le chef de bureau qui retourne un dossier à l'agent. |
| **Point de blocage** | Niveau (acteur ou étape) où un dossier reste sans mouvement au-delà du délai normal. | Dossier en attente chez un responsable absent. |
| **Clôtureur** | Personne qui termine le circuit : notification, classement, archivage. | La secrétaire de la directrice qui enregistre la sortie ; le bureau Archives qui classe. |

### 4.3 Règle de neutralité

Ces rôles décrivent des **faits d'activité**, pas des fautes. En particulier, le « point de blocage » désigne l'endroit où le dossier attend — ce qui peut résulter d'une absence légitime, d'une surcharge ou d'une attente d'information — et jamais une culpabilité personnelle. Cette règle conditionne l'acceptabilité du système (voir sections 16-17).

## 5. Responsabilité officielle

**Définition proposée (académique, défendable) :** la responsabilité officielle est l'attribution formelle d'une activité à un poste, établie par les textes organiques, l'organigramme et les attributions écrites du poste, indépendamment de l'exécution effective. Elle répond à la question : « *qui devait faire ou décider ?* »

Caractéristiques : elle est **stable** (attachée au poste, pas à la personne), **opposable** (fondée sur des textes) et **antérieure à l'action**. Dans SYSTRA, elle sera renseignée une fois par activité type et par poste, à partir des attributions officielles — à recueillir en phase terrain (les textes d'attribution de la DANTIC restent à obtenir, voir section 21).

## 6. Responsabilité réelle

**Définition proposée (académique, défendable) :** la responsabilité réelle est le fait, constaté par l'enregistrement d'un événement, qu'une personne a effectivement accompli une activité donnée (traitement, transmission, validation, clôture), qu'elle soit ou non titulaire du poste officiellement attribué. Elle répond à la question : « *qui a effectivement fait ?* »

Caractéristiques : elle est **factuelle** (constatée, pas déclarée), **située** (attachée à un dossier et à une date précis) et **neutre** (elle n'emporte aucun jugement : l'écart avec la responsabilité officielle peut être parfaitement légitime — entraide, délégation, absence). Conformément à P11, cette donnée **n'existe pas aujourd'hui** : c'est SYSTRA qui la rendra observable, en enregistrant l'auteur de chaque événement (réception, mise en action, affectation, traitement, transmission, validation, rejet, blocage, clôture).

## 7. Exécution hors attribution

**Définition proposée :** il y a exécution hors attribution lorsque l'exécutant réel d'une activité n'est pas le responsable officiel de cette activité (personne différente, ou poste différent). C'est un **écart constaté**, mesurable par la comparaison de deux champs factuels : « responsable officiel de l'activité » et « auteur de l'événement d'exécution ».

Précisions importantes (agents 02 et 12) :
- l'écart n'est **pas une faute** : il peut traduire une délégation décidée par un chef, une entraide en cas d'absence, ou une compétence particulière ;
- SYSTRA enregistrera l'écart **avec un motif facultatif** (délégation, absence du titulaire, urgence, appui) proposé sous forme de liste, jamais en texte accusatoire ;
- l'indicateur associé (I5, phase 2) sera restitué **agrégé par processus ou par bureau**, jamais sous forme de palmarès individuel.

## 8. Responsabilité de transmission

**Définition proposée :** responsabilité de la personne qui fait passer un dossier d'un acteur à un autre, matérialisée par l'événement de transmission (qui transmet, à qui, quand). Aujourd'hui, c'est le maillon le plus fragile : les remises se font en main propre sans preuve, et c'est entre deux acteurs que les documents se perdent (P2). Avec SYSTRA, chaque transmission crée une trace à deux faces : l'envoi (par le transmetteur) et la réception (par le destinataire, équivalent numérique de l'accusé de réception). Un dossier « envoyé mais jamais reçu » devient immédiatement visible.

## 9. Responsabilité de validation

**Définition proposée :** responsabilité de la personne qui se prononce sur un travail ou un document à un niveau hiérarchique donné : vérification (chef de bureau), confirmation ou orientation (chef de division), approbation ou rejet (directrice). La validation est un **acte hiérarchique personnel** : elle engage son auteur et doit donc être tracée avec auteur, date, décision et motif (surtout en cas de retour ou de rejet). SYSTRA respecte strictement les niveaux existants (Décision n°1 : le système trace les circuits, il ne les réforme pas) : aucune validation ne saute un niveau, aucun subordonné ne valide à la place d'un supérieur — sauf délégation explicite, elle-même tracée.

## 10. Responsabilité de blocage

**Définition proposée :** situation dans laquelle un dossier reste sans mouvement au-delà d'un délai de référence (proposition phase 2 : 5 jours ouvrés, à ajuster) au niveau d'un acteur ou d'une étape identifiable. La « responsabilité » est ici **positionnelle et non fautive** : le système constate *où* le dossier attend, pas *à cause de qui* au sens moral. Le blocage peut être qualifié par un motif déclaré (absence, attente d'information, surcharge, attente de décision supérieure) — déclaré par l'acteur concerné ou par sa hiérarchie. Sans SYSTRA, les blocages ne se découvrent qu'à la relance ; avec SYSTRA, ils deviennent visibles et mesurables (palier 3 des indicateurs).

## 11. Responsabilité de clôture

**Définition proposée :** responsabilité de la personne qui termine formellement le circuit d'un dossier : notification de la décision au destinataire, enregistrement de sortie, classement ou archivage. La clôture est l'événement qui distingue un dossier « terminé » d'un dossier « abandonné en cours de route » — distinction impossible aujourd'hui. Avec SYSTRA, tout dossier non clôturé reste visible comme « en cours », ce qui élimine la zone grise des dossiers dont on ne sait plus s'ils sont finis ou perdus.

## 12. Matrice des responsabilités administratives

*Matrice inspirée de RACI, adaptée au terrain (agents 02 et 03). « Trace actuelle » reflète le constat P11.*

| Activité | Responsable officiel | Exécutant réel possible | Validateur | Informé | Trace actuellement disponible | Trace attendue avec SYSTRA | Risque si non tracé |
|---|---|---|---|---|---|---|---|
| Réception d'un document | Secrétaire | Secrétaire ; parfois un agent (dépôt direct au bureau) | — | Bureau destinataire | Parfois : date au registre | Événement réception (qui, quand, de qui) | Document entré « invisible », introuvable ensuite |
| Enregistrement au registre | Secrétaire | Secrétaire ; remplaçant occasionnel non formé | — | Direction | Registre (tenue irrégulière) | Enregistrement systématique avec numéro unique | Numérotation trouée, documents sans identité |
| Orientation vers un bureau | Secrétaire / direction | Secrétaire ; secrétaire de la directrice | Chef de division ou directrice (cas ambigus) | Bureau destinataire | Aucune (mention orale) | Événement orientation (vers quel bureau, par qui) | Dossier orienté « nulle part », perdu entre secrétariat et bureau |
| Préparation du dossier | Agent désigné | Autre agent (entraide, absence, prêt inter-bureaux) | — | Chef de bureau | Aucune | Événement affectation + événement traitement (exécutant réel) | Travail invisible, exécutant réel inconnu, charge mal répartie |
| Traitement du dossier | Agent désigné | Autre agent ; parfois le chef lui-même | — | Chef de bureau | Aucune | Événement traitement daté avec auteur | Impossible de savoir qui a fait quoi (P8) |
| Vérification par chef de bureau | Chef de bureau | Chef de bureau ; intérimaire en cas d'absence | Chef de bureau | Agent | Aucune (décision orale) | Événement validation ou retour, avec motif | Allers-retours sans mémoire, retards inexpliqués |
| Retour pour correction | Chef de bureau | Chef de bureau | — | Agent | Post-it ou oral (perdu) | Événement retour avec motif conservé | Mêmes erreurs répétées, retravail (P8) |
| Transmission au chef de division | Chef de bureau | Agent porteur ; secrétaire | — | Chef de division | Parfois : bordereau | Événement transmission + réception croisée | Perte entre deux niveaux, « je ne l'ai jamais reçu » |
| Validation ou orientation (division) | Chef de division | Chef de division ; intérimaire | Chef de division | Chef de bureau, directrice | Aucune | Événement confirmation / orientation avec motif | Arbitrages invisibles, dossiers réorientés sans trace |
| Approbation par la directrice | Directrice | Directrice | Directrice | Division, bureau, secrétaire de direction | Signature sur le document final | Événement approbation / rejet avec motif | Décisions sans motif conservé, contestations impossibles à trancher |
| Compte rendu (remontée) | Directrice / secrétaire de la directrice | Secrétaire de la directrice | Directrice | Secrétariat Général | Parfois : registre de sortie | Événement transmission externe tracé | Remontées tardives ou perdues, direction non protégée |
| Archivage | Bureau Archives | Bureau Archives ; parfois le bureau d'origine garde le dossier | — | Direction | Classement physique inégal | Événement clôture + localisation du classement | Dossiers « terminés » introuvables, mémoire perdue (P1) |
| Recherche d'un document ancien | Secrétaire / Archives | Quiconque a du temps | — | Demandeur | Registre + mémoire des personnes | Consultation de l'historique par numéro ou désignation | Heures perdues, échec fréquent (test I4) |

## 13. Besoins par acteur

| Acteur | Ce qu'il attendrait de SYSTRA |
|---|---|
| **Agent** | Savoir clairement ce qui lui est affecté ; recevoir les motifs de retour par écrit et les retrouver ; garder la preuve de ses remises ; être reconnu pour le travail réellement fait. |
| **Secrétaire** | Enregistrement rapide (pas plus lourd que le cahier) ; numérotation fiable ; retrouver un document en quelques instants ; preuve de la remise aux bureaux. |
| **Chef de bureau** | Vue des dossiers en cours du bureau (qui a quoi, depuis quand) ; motifs de retour conservés ; preuve des transmissions ; réaffecter une tâche en cas d'absence en gardant la trace. |
| **Chef de division** | Vue transversale des bureaux ; repérer les dossiers en souffrance avant la relance ; tracer ses orientations et confirmations. |
| **Directrice** | Tableau de bord simple : volumes, dossiers en attente, blocages, délais ; localiser n'importe quel dossier ; motifs des décisions conservés ; rapports fiables vers le Secrétariat Général. |
| **Secrétariat Général** | Recevoir des remontées fiables, datées et complètes (acteur externe : destinataire d'information, pas utilisateur du système au MVP). |
| **Auditeur / direction (futur)** | Reconstituer le parcours complet d'un dossier ; consulter des indicateurs agrégés par processus et par bureau. |
| **Administrateur système** | Gestion simple des comptes et rôles ; procédures de sauvegarde réalistes ; peu de sollicitations grâce à une interface simple. |

## 14. Douleurs par acteur

| Acteur | Perd du temps à | Sources d'erreurs | Difficultés / mises en difficulté | Ce que SYSTRA peut améliorer |
|---|---|---|---|---|
| **Agent** | Refaire des travaux, chercher ce qu'on attend de lui | Instructions orales, motifs de retour perdus | Accusé à tort de retard ; travail réel invisible (surtout hors attribution) | Motifs écrits conservés, preuve des remises, reconnaissance factuelle du travail |
| **Secrétaire** | Recherches d'anciens documents, relances | Enregistrements sautés, numéros en double | Tenue du registre pendant les pics et absences ; documents entrés sans elle | Enregistrement unique et rapide, recherche par numéro/désignation |
| **Chef de bureau** | Relancer, reconstituer l'état des dossiers de mémoire | Suivi mental, transmissions sans preuve | Ne peut prouver qu'il a transmis ; découvre les retards tard | Vue du bureau en temps réel, traces de transmission et de retour |
| **Chef de division** | S'informer bureau par bureau, arbitrer sans données | Informations partielles ou datées | Blocages découverts à la relance de la direction | Vue transversale, alertes sur dossiers sans mouvement |
| **Directrice** | Demander « où en est le dossier X », attendre des comptes rendus | Décisions sur informations incomplètes | Pilotage sans faits (P10) ; responsabilité devant le Secrétariat Général sans preuves | Tableau de bord, localisation immédiate, historique des décisions |
| **Secrétaire de la directrice** | Gérer la file d'attente et les demandes de localisation | Enregistrements manuels doubles (entrée + sortie) | Dossiers en souffrance pendant les absences de la directrice | File d'attente visible, traces d'entrée/sortie automatiques d'événements |
| **Secrétariat Général** | Attendre les remontées | Informations incomplètes | Ne peut s'appuyer sur les données de la direction | Remontées datées et complètes |
| **Administrateur (futur)** | — | Comptes mal gérés (départs, mutations) | Cumul avec ses tâches actuelles | Rôles simples, procédures claires |

## 15. Permissions fonctionnelles futures

*Proposition conceptuelle (sans technologie) : quelles actions chaque rôle peut accomplir dans SYSTRA. ✔ = autorisé ; (✔) = autorisé dans son périmètre (son bureau, ses dossiers) ; — = non autorisé. À affiner en phase sécurité avec l'agent 11.*

| Action fonctionnelle | Secrétaire | Agent | Chef de bureau | Chef de division | Secr. directrice | Directrice | Administrateur | Auditeur (futur) |
|---|---|---|---|---|---|---|---|---|
| Créer / enregistrer un document | ✔ | (✔) | (✔) | — | ✔ | — | — | — |
| Affecter une tâche | — | — | (✔) son bureau | (✔) ses bureaux | — | ✔ | — | — |
| Traiter une tâche (événement traitement) | (✔) | ✔ | (✔) | — | (✔) | — | — | — |
| Transmettre un dossier | ✔ | (✔) | ✔ | ✔ | ✔ | ✔ | — | — |
| Demander validation | — | ✔ | ✔ | ✔ | — | — | — | — |
| Valider (vérifier / confirmer / approuver) | — | — | (✔) niveau bureau | (✔) niveau division | — | ✔ niveau direction | — | — |
| Rejeter / retourner pour correction avec motif | — | — | (✔) | (✔) | — | ✔ | — | — |
| Signaler un blocage avec motif | ✔ | ✔ | ✔ | ✔ | ✔ | ✔ | — | — |
| Clôturer (notification, classement) | (✔) | — | (✔) | — | ✔ | ✔ | — | — |
| Consulter l'historique d'un dossier | (✔) ses enregistrements | (✔) ses dossiers | (✔) son bureau | (✔) ses bureaux | (✔) direction | ✔ tout | — | ✔ tout (lecture seule) |
| Produire un rapport / indicateurs | — | — | (✔) son bureau | (✔) ses bureaux | (✔) | ✔ | — | ✔ |
| Administrer les utilisateurs et rôles | — | — | — | — | — | — | ✔ | — |

Principes retenus : (1) chacun voit son périmètre, la directrice et l'auditeur voient tout ; (2) l'administrateur gère les comptes mais **n'a aucun droit sur les dossiers** (séparation des pouvoirs) ; (3) aucune validation ne peut être faite par un niveau inférieur à celui prévu ; (4) l'historique n'est modifiable par personne — corrections par ajout tracé uniquement (principe de l'agent 11).

## 16. Risques humains et organisationnels

*Analyse des agents 02 et 15.*

| # | Risque | Description |
|---|---|---|
| R1 | **Peur d'être contrôlé** | Les agents perçoivent la traçabilité comme une surveillance individuelle ; méfiance dès l'enquête terrain, avant même le système. |
| R2 | **Refus de déclarer les tâches hors attribution** | L'exécutant réel « rend service » ; le déclarer peut sembler dénoncer le titulaire absent ou s'exposer soi-même. |
| R3 | **Résistance passive** | Saisies omises ou retardées, maintien des circuits parallèles (papier, WhatsApp), système contourné jusqu'à l'abandon. |
| R4 | **Surcharge de saisie** | Si enregistrer un événement prend plus de temps que le post-it, la saisie ne sera pas faite (constat P11 : la culture du suivi n'existe pas encore). |
| R5 | **Conflit officiel / réel** | Rendre visible l'écart peut créer des tensions : titulaires exposés, exécutants réels revendiquant une reconnaissance, chefs interrogés sur leurs réaffectations. |
| R6 | **Risque d'accusation personnelle** | Les traces (blocages, retours, écarts) utilisées pour blâmer des personnes — détournement qui tuerait l'adhésion et poserait un problème éthique. |

## 17. Réponses réalistes aux risques

| Risque | Réponse réaliste |
|---|---|
| R1 — Peur du contrôle | Discours constant (enquête ET système) : on trace des **processus et des dossiers**, pas des personnes ; restitutions agrégées par bureau/processus ; les fiches d'observation notent des fonctions, jamais des noms. |
| R2 — Non-déclaration du hors attribution | L'écart est enregistré **factuellement et sans justification obligatoire** ; motif facultatif choisi dans une liste neutre (délégation, absence, appui, urgence) ; aucun rapport individuel « hors attribution » ; valoriser le bénéfice pour l'exécutant réel : son travail devient visible et reconnu. |
| R3 — Résistance passive | Démarrer sur un circuit pilote avec des volontaires ; montrer vite un bénéfice concret (retrouver un dossier en quelques secondes) ; impliquer les chefs comme premiers bénéficiaires ; ne pas interdire le papier — SYSTRA trace, le papier circule (Décision n°1). |
| R4 — Surcharge de saisie | Règle produit : un événement = quelques secondes de saisie (listes déroulantes, valeurs par défaut, champs minimaux — charte de l'agent 07) ; ne tracer que les 9 événements canoniques (Décision n°3), rien de plus au MVP. |
| R5 — Conflit officiel/réel | Présenter la double responsabilité comme un outil de **continuité du service** (qui peut reprendre un dossier en cas d'absence) et de **juste répartition de la charge**, pas comme un contrôle des titulaires ; associer la hiérarchie à la formulation des messages internes. |
| R6 — Accusation personnelle | Garde-fous inscrits dans la conception : indicateurs agrégés uniquement, pas de classement individuel, motifs de blocage déclaratifs et neutres, accès à l'historique individuel limité aux besoins fonctionnels (matrice section 15) ; charte d'usage à faire valider par la direction avant tout déploiement. |

## 18. Critique du rapporteur universitaire

*Consultation virtuelle de l'agent 12.*

1. **Clarté des acteurs : bonne, avec une exigence.** La liste est complète et documentée. Exigence : distinguer explicitement dans le mémoire **acteur métier** (rôle dans le circuit administratif : la directrice approuve) et **utilisateur du système** (rôle dans SYSTRA : la directrice consulte et approuve dans l'outil — ou sa secrétaire opère pour elle). Ce sont deux notions différentes ; la modélisation des cas d'utilisation (phase 14) en dépend. Le point « la directrice utilisera-t-elle elle-même le système ? » doit être tranché par le terrain (section 21).
2. **Définition de la responsabilité réelle : acceptable et défendable**, car factuelle (constatée par événement) et neutre (sans jugement). Réserve : le mémoire devra assumer que cette donnée est **auto-produite par le système** — elle n'existe que si les acteurs saisissent. Le risque de saisie stratégique (s'attribuer ou ne pas s'attribuer un traitement) doit figurer dans les limites.
3. **Sujet sensible : traité, mais vigilance rédactionnelle.** Les garde-fous (sections 7, 16, 17) sont solides. Dans le mémoire : bannir tout vocabulaire moral (« coupable », « fautif », « responsable du retard ») au profit du vocabulaire factuel (« point d'attente », « écart d'exécution ») ; anonymiser tous les exemples ; présenter la double responsabilité comme un apport de connaissance, pas comme un dispositif disciplinaire.
4. **Cohérence avec P11 : conforme.** La matrice (section 12) montre bien que la colonne « trace actuelle » est presque vide — c'est la démonstration visuelle de P11 et l'un des tableaux les plus convaincants du futur mémoire. Suggestion : le reprendre tel quel dans le chapitre d'analyse de l'existant.
5. **Point faible à corriger avant la modélisation :** les attributions officielles restent présumées (aucun texte organique de la DANTIC n'a encore été consulté). Tant que ces textes ne sont pas obtenus, la colonne « responsable officiel » est déclarative. À vérifier en phase terrain, sinon le déclarer comme limite.

**Verdict : accepté avec réserves** — (a) distinguer acteur métier / utilisateur du système, (b) documenter le risque de saisie stratégique, (c) obtenir ou déclarer manquants les textes d'attributions officielles.

## 19. Consensus des agents

- **Acteurs du périmètre MVP (utilisateurs directs)** : secrétaire, agent, chef de bureau, chef de division, secrétaire de la directrice, directrice, administrateur système. Ce sont les sept rôles nécessaires pour tracer les trois circuits retenus en phase 2.
- **Acteurs secondaires (hors utilisateurs MVP)** : Secrétariat Général (destinataire d'informations, pas de compte au MVP), auditeur/direction de contrôle (rôle en lecture seule prévu conceptuellement, activé en version standard), demandeurs externes comme les stagiaires (jamais utilisateurs ; leurs dossiers sont tracés, pas leurs personnes).
- **Définition retenue de la responsabilité réelle** : celle de la section 6 — fait, constaté par l'enregistrement d'un événement, qu'une personne a effectivement accompli une activité, indépendamment de l'attribution officielle ; donnée factuelle, située et neutre, avec motif d'écart facultatif.
- **Matrice retenue** : la matrice de la section 12 (8 colonnes, 13 activités) devient la référence du projet ; elle alimentera les cas d'utilisation, le workflow (phase 4), le MCD et le chapitre d'analyse de l'existant.
- **Limites à déclarer** : attributions officielles non encore vérifiées sur textes ; responsabilité réelle dépendante de la saisie (risque de saisie stratégique) ; permissions de la section 15 provisoires jusqu'à la phase sécurité ; comportements observés susceptibles d'évoluer sous observation.

## 20. Décision recommandée

Adopter le **suivi prudent de la double responsabilité** : SYSTRA enregistre à la fois le responsable officiel (par activité type, issu des attributions) et l'exécutant réel (auteur factuel de chaque événement), avec motif d'écart facultatif et restitution agrégée uniquement — plutôt que de ne suivre que les postes officiels (qui masquerait la réalité et priverait le projet de son originalité) ou de suivre les exécutants réels sans précaution (qui exposerait les personnes et ferait échouer l'adoption). Les sept rôles situationnels (officiel, exécutant, transmetteur, validateur, correcteur, point de blocage, clôtureur) structurent le futur modèle d'événements. Cette décision est enregistrée comme **Décision n°4** dans `JOURNAL_DECISIONS.md`.

## 21. Questions à poser à Kevin avant la suite

1. **Textes officiels** : peux-tu obtenir (ou consulter) les textes définissant les attributions des bureaux et postes de la DANTIC (arrêté, note de service, organigramme officiel) ? Sans eux, la colonne « responsable officiel » restera déclarative.
2. **La directrice et le système** : d'après ce que tu as observé, la directrice utiliserait-elle SYSTRA elle-même, ou passerait-elle exclusivement par sa secrétaire ? (Cela change les cas d'utilisation.)
3. **Bureaux à couvrir** : pour le pilote, quels bureaux sont les plus réalistes : Secrétariat + un bureau technique (Applications ?) ? Lequel est le plus coopératif ?
4. **Intérims** : quand un chef de bureau est absent, qui vérifie et transmet à sa place dans les faits ? Est-ce toujours la même personne ?
5. **Sensibilité du hors attribution** : l'exemple de l'agent « prêté » à un autre bureau est-il fréquent ? Penses-tu que les intéressés accepteraient que cet écart soit enregistré avec un motif neutre (appui, absence), si aucun rapport individuel n'est produit ?

## 22. Prochaine phase recommandée

**Phase 4 — Analyse des circuits administratifs**, conduite par l'orchestrateur avec les agents **03 (Processus et workflow)** et **01 (Analyste métier)**. Objectifs : formaliser les trois circuits retenus (note/dossier à valider, accusé de réception, demande de stage) en circuits AS-IS étape par étape ; définir le cycle de vie des documents et tâches (statuts, nombre minimal) ; construire la table des transitions (quel rôle peut faire passer quel statut à quel autre, avec quelles données enregistrées — en s'appuyant sur les 7 rôles situationnels et la matrice de la section 12) ; localiser blocages et retours ; esquisser les circuits TO-BE avec SYSTRA. Livrable : `livrables_reflexion/04_CIRCUITS_ADMINISTRATIFS.md`.

Critère de fin de phase 3 (orchestrateur) : acteurs et rôles définis avec définitions défendables, matrice des responsabilités validée, périmètre MVP des acteurs arrêté — **atteint**, sous réserve des vérifications terrain listées en section 21.
