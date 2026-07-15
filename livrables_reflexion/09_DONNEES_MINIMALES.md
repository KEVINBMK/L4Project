# 09 — Données minimales du MVP SYSTRA

> Livrable de la phase 9 « Données minimales », produit selon la méthode de l'orchestrateur intelligent.
> Agents consultés : 00 Orchestrateur, 06 Expert données et indicateurs, 04 Ingénieur logiciel, 05 Architecte système d'information, 14 Expert modélisation UML/Merise, 19 Expert produit MVP, 12 Rapporteur universitaire exigeant.
> Sources : livrables 03, 04, 07, 08, `JOURNAL_DECISIONS.md` (décisions n°1 à n°10), fichiers `contexte/`.
> Date : 10 juillet 2026.

---

## 1. Objectif de la phase

Définir les **données minimales** à enregistrer dans SYSTRA pour permettre la traçabilité administrative : identification des documents, suivi des circuits, affectation des tâches, suivi des statuts, traçage des validations, distinction responsable officiel / exécutant réel, historisation des actions et production des indicateurs simples. Ce livrable est la **spécification des données** qui prépare le MCD (Merise), le MLD, puis les futures migrations PostgreSQL — sans écrire de SQL ni de code Laravel dans cette phase.

## 2. Rappel du principe des données minimales

*Règle des agents 06 et 19, héritée des décisions n°1, n°3 et n°4.*

1. **SYSTRA ne collecte pas trop de données** : dans une administration où la culture du suivi n'existe pas encore (P11), chaque champ supplémentaire est un risque de non-saisie. Un événement = quelques secondes de saisie.
2. **On enregistre des métadonnées et des événements, jamais des contenus numérisés** : pas de fichier scanné, pas de texte intégral du document (Décision n°1 : traçabilité sans scanner).
3. **Chaque donnée doit servir au moins un des huit besoins** : identifier un document ; suivre son circuit ; affecter une tâche ; suivre les statuts ; tracer les validations ; distinguer responsable officiel et exécutant réel ; historiser les actions ; produire les indicateurs simples.
4. **Toute donnée qui ne sert aucun de ces besoins est exclue du MVP**, même si elle serait « intéressante » (règle par défaut de l'agent 19 : hors MVP).

## 3. Entités principales du MVP

| Code | Entité | Définition | Rôle dans le système | Pourquoi nécessaire | Module(s) lié(s) | Acteur(s) concerné(s) |
|---|---|---|---|---|---|---|
| E01 | **Utilisateur** | Compte d'accès d'un acteur de la DANTIC | Identifie l'auteur de chaque action ; porte le rôle et le bureau | Sans auteur identifié, aucune trace n'a de valeur (P8) | MF01, MF02, tous | Tous |
| E02 | **Rôle** | Niveau fonctionnel (secrétaire, agent, chef de bureau, chef de division, directrice, administrateur) | Détermine les actions autorisées | Critère C7 ; chaîne de validation hiérarchique (RM3) | MF03 | Tous |
| E03 | **Permission** | Action fonctionnelle élémentaire autorisable (créer document, valider niveau bureau…) | Décompose les droits d'un rôle | Matrice des permissions du livrable 03 ; flexibilité sans code | MF03 | Administrateur |
| E04 | **Bureau** | Subdivision de la direction (Archives, Applications, Secrétariat…) | Périmètre d'affectation et de visibilité | Structure réelle DANTIC ; filtrage des vues par chef | MF04 | Chefs, administrateur |
| E05 | **TypeDocument** | Catégorie de document (note administrative, courrier simple, demande externe) | Détermine la variante de circuit (Décision n°9) | Les 3 circuits sont des types paramétrés, pas du code | MF05 | Secrétaire |
| E06 | **DocumentAdministratif** | Fiche minimale d'un document réel qui circule | Objet central de la traçabilité | P1, P2 : c'est le document qu'on perd et qu'on veut retrouver | MF05, MF07, MF09-MF14 | Tous |
| E07 | **TacheAdministrative** | Travail confié à quelqu'un sur un document | Porte la double responsabilité officielle/réelle | Décision n°4 : originalité du sujet | MF06, MF07, MF08 | Agents, chefs |
| E08 | **Validation** | Décision d'un validateur à un niveau donné | Trace la chaîne de validation à 3 niveaux | RU6 : décisions et motifs perdus aujourd'hui | MF10 | Chefs, directrice |
| E09 | **HistoriqueAction** | Entrée du journal en ajout seul (qui, quoi, quand, décision, motif) | Mémoire administrative minimale | P8, P11 : cœur du sujet ; critère C14 | MF13, tous | Tous (lecture) |
| E10 | **Statut** | Référentiel des états du document (13) et de la tâche (9) avec transitions autorisées | Machine à états contrôlée | RM6 : transitions refusées si non listées | MF07 | Système |
| E11 | **Motif** | Référentiel des motifs types (retour, rejet, blocage, écart d'exécution) | Saisie rapide et neutre en liste déroulante | RM4 ; R2 (liste neutre pour les écarts) | MF10, MF11, MF06 | Tous |
| E12 | **NotificationAlerte** | Alerte interne liée à un dossier (bloqué, en attente) | Affichage au tableau de bord du responsable | P7 : blocages invisibles aujourd'hui | MF18, MF15 | Chefs, directrice |
| E13 | **Rapport** | Paramètres d'un rapport généré (période, bureau, statut) | Trace des rapports produits ; **pas** une copie des données | Besoin directrice ; remontée Secrétariat Général | MF16, MF20 | Directrice, chefs |
| E14 | **JourFerieCache** | Cache local des jours fériés récupérés de Nager.Date | Calcul des jours ouvrés même sans internet | D-E ; RM9 ; démonstration hors ligne | MF19, MF11 | Système |

**14 entités** : 11 obligatoires (E01-E11), 3 secondaires (E12-E14 — simples et à faible coût, E14 étant indispensable au repli hors ligne).

## 4. Dictionnaire des données — Utilisateur (E01)

| Champ | Signification | Type logique | Obligatoire | Unique | Défaut | Contrainte | Exemple | Remarque |
|---|---|---|---|---|---|---|---|---|
| id | Identifiant technique | Entier auto | Oui | Oui | auto | Clé primaire | 12 | — |
| nom | Nom de famille | Texte court | Oui | Non | — | 2-100 caractères | Kabongo | — |
| prenom | Prénom | Texte court | Oui | Non | — | 2-100 caractères | Kevin | — |
| email | Identifiant de connexion | Texte court | Oui | Oui | — | Format e-mail | k.kabongo@plan.gouv.cd | Login unique |
| mot_de_passe | Mot de passe haché | Texte | Oui | Non | — | Haché bcrypt, jamais en clair | (haché) | Jamais affiché ni exporté |
| role_id | Rôle de l'utilisateur | Référence E02 | Oui | Non | — | Clé étrangère | 3 | Un seul rôle au MVP |
| bureau_id | Bureau de rattachement | Référence E04 | Oui* | Non | — | Clé étrangère | 2 | *Facultatif pour directrice et administrateur |
| fonction_officielle | Intitulé du poste | Texte court | Non | Non | — | — | Agent de saisie | Utile pour la double responsabilité |
| actif | Compte actif ou désactivé | Booléen | Oui | Non | vrai | — | vrai | Jamais de suppression physique (RM8) |
| cree_le | Date de création du compte | Date-heure | Oui | Non | maintenant | — | 2026-07-10 08:00 | — |

## 5. Dictionnaire des données — Rôle (E02)

| Champ | Signification | Type logique | Obligatoire | Unique | Défaut | Contrainte | Exemple | Remarque |
|---|---|---|---|---|---|---|---|---|
| id | Identifiant technique | Entier auto | Oui | Oui | auto | Clé primaire | 3 | — |
| code | Code stable du rôle | Texte court | Oui | Oui | — | Majuscules, sans espace | CHEF_BUREAU | Utilisé dans le code, jamais modifié |
| libelle | Nom affiché | Texte court | Oui | Oui | — | — | Chef de bureau | — |
| niveau_validation | Niveau hiérarchique de validation | Entier | Non | Non | nul | 1=bureau, 2=division, 3=direction | 1 | Nul pour rôles non validateurs |
| description | Description du rôle | Texte long | Non | Non | — | — | Vérifie les dossiers du bureau | — |

Rôles du MVP : SECRETAIRE, AGENT, CHEF_BUREAU, CHEF_DIVISION, SECRETAIRE_DIRECTION, DIRECTRICE, ADMINISTRATEUR.

## 6. Dictionnaire des données — Permission (E03)

| Champ | Signification | Type logique | Obligatoire | Unique | Défaut | Contrainte | Exemple | Remarque |
|---|---|---|---|---|---|---|---|---|
| id | Identifiant technique | Entier auto | Oui | Oui | auto | Clé primaire | 7 | — |
| code | Code stable de la permission | Texte court | Oui | Oui | — | Majuscules | VALIDER_NIVEAU_BUREAU | Vérifié par le système avant chaque action |
| libelle | Nom affiché | Texte court | Oui | Non | — | — | Valider au niveau bureau | — |
| description | Description | Texte long | Non | Non | — | — | — | — |

Association **Rôle ↔ Permission** : table de liaison (plusieurs-à-plusieurs), issue de la matrice du livrable 03 section 15. Une vingtaine de permissions suffisent (créer document, affecter tâche, traiter, transmettre, valider par niveau, rejeter, bloquer, clôturer, consulter historique, produire rapport, administrer).

## 7. Dictionnaire des données — Bureau (E04)

| Champ | Signification | Type logique | Obligatoire | Unique | Défaut | Contrainte | Exemple | Remarque |
|---|---|---|---|---|---|---|---|---|
| id | Identifiant technique | Entier auto | Oui | Oui | auto | Clé primaire | 2 | — |
| code | Code court du bureau | Texte court | Oui | Oui | — | — | APP | — |
| libelle | Nom du bureau | Texte court | Oui | Oui | — | — | Bureau Applications | — |
| description | Attributions résumées | Texte long | Non | Non | — | — | Développement et maintenance des applications | — |
| actif | Bureau actif | Booléen | Oui | Non | vrai | — | vrai | Désactivation, pas suppression |

*Simplification MVP : pas d'entité « Division » distincte — le chef de division voit une liste paramétrée de bureaux (champ ou table de liaison simple `chef_division_bureaux`). À réévaluer si le terrain l'exige.*

## 8. Dictionnaire des données — TypeDocument (E05)

| Champ | Signification | Type logique | Obligatoire | Unique | Défaut | Contrainte | Exemple | Remarque |
|---|---|---|---|---|---|---|---|---|
| id | Identifiant technique | Entier auto | Oui | Oui | auto | Clé primaire | 1 | — |
| code | Code stable | Texte court | Oui | Oui | — | — | NOTE_ADMIN | — |
| libelle | Nom affiché | Texte court | Oui | Oui | — | — | Note administrative / dossier à valider | — |
| circuit_complet | Suit le circuit complet à 3 validations | Booléen | Oui | Non | vrai | — | vrai | faux = variante courte (courrier simple) |
| prefixe_reference | Préfixe de numérotation | Texte court | Oui | Oui | — | — | NA | Référence = NA-2026-0001 |

Types du MVP : NOTE_ADMIN (circuit complet), COURRIER_SIMPLE (accusé de réception, circuit court), DEMANDE_EXTERNE (demande de stage, circuit complet).

## 9. Dictionnaire des données — DocumentAdministratif (E06)

| Champ | Signification | Type logique | Obligatoire | Unique | Défaut | Contrainte | Exemple | Remarque |
|---|---|---|---|---|---|---|---|---|
| id | Identifiant technique | Entier auto | Oui | Oui | auto | Clé primaire | 45 | — |
| reference | Référence unique lisible | Texte court | Oui | Oui | générée | Générée par le système (RM1), jamais saisie | NA-2026-0045 | Préfixe type + année + séquence |
| type_document_id | Type du document | Référence E05 | Oui | Non | — | Clé étrangère | 1 | Détermine la variante de circuit |
| designation | Objet/désignation du document | Texte court | Oui | Non | — | 3-255 caractères | Note sur l'inventaire du parc informatique | Pas le contenu, seulement l'objet |
| provenance | Origine du document | Texte court | Oui | Non | — | — | Secrétariat Général | Texte libre au MVP |
| destination | Destination prévue | Texte court | Non | Non | — | — | Bureau Applications | — |
| date_reception | Date de réception physique | Date | Oui | Non | aujourd'hui | ≤ aujourd'hui | 2026-07-08 | Base de l'indicateur délai |
| statut_courant | Statut actuel du document | Code statut (E10) | Oui | Non | RECU | Parmi les 13 statuts document | EN_TRAITEMENT | Dénormalisation assumée pour les listes ; la vérité reste l'historique |
| bureau_courant_id | Bureau où se trouve le dossier | Référence E04 | Non | Non | — | Clé étrangère | 2 | Mis à jour à chaque transmission |
| cree_par_id | Utilisateur créateur | Référence E01 | Oui | Non | — | Clé étrangère | 5 | — |
| observations | Remarques libres | Texte long | Non | Non | — | — | Urgent — demandé par la directrice | — |
| cree_le | Date-heure d'enregistrement | Date-heure | Oui | Non | maintenant | — | 2026-07-08 09:12 | ≠ date_reception (papier peut arriver avant la saisie) |

## 10. Dictionnaire des données — TacheAdministrative (E07)

| Champ | Signification | Type logique | Obligatoire | Unique | Défaut | Contrainte | Exemple | Remarque |
|---|---|---|---|---|---|---|---|---|
| id | Identifiant technique | Entier auto | Oui | Oui | auto | Clé primaire | 12 | — |
| document_id | Document concerné | Référence E06 | Oui | Non | — | Clé étrangère | 45 | Une tâche est toujours liée à un document |
| intitule | Description courte du travail | Texte court | Oui | Non | — | — | Préparer le projet de réponse | — |
| responsable_officiel_id | Titulaire officiel de la tâche | Référence E01 | Oui | Non | — | Clé étrangère (RM5) | 8 | Qui devrait faire |
| executant_reel_id | Personne qui fait réellement | Référence E01 | Non | Non | = responsable | Clé étrangère | 9 | Qui fait vraiment (Décision n°4) |
| motif_ecart_id | Motif si exécutant ≠ responsable | Référence E11 | Non | Non | nul | Liste neutre : délégation, absence, appui, urgence | 3 | Facultatif, jamais imposé (R2) |
| statut_courant | Statut actuel de la tâche | Code statut (E10) | Oui | Non | CREEE | Parmi les 9 statuts tâche | EN_COURS | — |
| echeance | Date limite souhaitée | Date | Non | Non | — | — | 2026-07-15 | Optionnelle au MVP |
| affectee_par_id | Utilisateur ayant affecté | Référence E01 | Oui | Non | — | Clé étrangère | 4 | — |
| cree_le | Date-heure de création | Date-heure | Oui | Non | maintenant | — | 2026-07-08 10:00 | — |

## 11. Dictionnaire des données — Validation (E08)

| Champ | Signification | Type logique | Obligatoire | Unique | Défaut | Contrainte | Exemple | Remarque |
|---|---|---|---|---|---|---|---|---|
| id | Identifiant technique | Entier auto | Oui | Oui | auto | Clé primaire | 6 | — |
| document_id | Document concerné | Référence E06 | Oui | Non | — | Clé étrangère | 45 | La validation porte sur le dossier |
| tache_id | Tâche concernée (si applicable) | Référence E07 | Non | Non | nul | Clé étrangère | 12 | Nul si validation du dossier global |
| validateur_id | Utilisateur qui décide | Référence E01 | Oui | Non | — | Rôle autorisé au niveau requis (RM3) | 4 | — |
| niveau | Niveau de validation | Entier | Oui | Non | — | 1=bureau, 2=division, 3=direction | 1 | Aucun niveau sauté (RM3) |
| decision | Décision rendue | Énuméré | Oui | Non | — | VALIDE / REJETE / RETOURNE | RETOURNE | — |
| motif_id | Motif de la décision | Référence E11 | Oui si négatif | Non | nul | Obligatoire si REJETE ou RETOURNE (RM4) | 5 | — |
| commentaire | Précision libre | Texte long | Non | Non | — | — | Compléter la section budget | — |
| decide_le | Date-heure de la décision | Date-heure | Oui | Non | maintenant | — | 2026-07-09 14:30 | Base de l'indicateur délai validation |

## 12. Dictionnaire des données — HistoriqueAction (E09)

| Champ | Signification | Type logique | Obligatoire | Unique | Défaut | Contrainte | Exemple | Remarque |
|---|---|---|---|---|---|---|---|---|
| id | Identifiant technique | Entier auto | Oui | Oui | auto | Clé primaire | 230 | — |
| document_id | Document concerné | Référence E06 | Oui | Non | — | Clé étrangère | 45 | Toute entrée se rattache à un document |
| tache_id | Tâche concernée (si applicable) | Référence E07 | Non | Non | nul | Clé étrangère | 12 | — |
| evenement | Événement canonique | Énuméré | Oui | Non | — | Parmi les 9 : RECEPTION, MISE_EN_ACTION, AFFECTATION, TRAITEMENT, TRANSMISSION, VALIDATION, REJET, BLOCAGE, CLOTURE | TRANSMISSION | Décision n°3 |
| statut_avant | Statut avant l'action | Code statut | Non | Non | — | — | EN_TRAITEMENT | Permet de rejouer le parcours |
| statut_apres | Statut après l'action | Code statut | Non | Non | — | — | TRANSMIS | — |
| auteur_id | Utilisateur auteur (exécutant réel) | Référence E01 | Oui | Non | — | Clé étrangère | 9 | Jamais nul : chaque trace a un auteur |
| motif_id | Motif associé | Référence E11 | Non | Non | nul | Obligatoire pour REJET et BLOCAGE (RM4) | 5 | — |
| details | Précisions (destinataire, commentaire) | Texte long | Non | Non | — | — | Transmis au chef de bureau APP | — |
| survenu_le | Date-heure de l'événement | Date-heure | Oui | Non | maintenant | Non modifiable | 2026-07-09 11:05 | Horodatage système |

**Contrainte structurelle (RM2)** : table en **ajout seul** — aucune mise à jour ni suppression permise après création ; une correction est une nouvelle entrée. C'est la mémoire administrative minimale, cœur du sujet.

## 13. Dictionnaire des données — Statut (E10)

| Champ | Signification | Type logique | Obligatoire | Unique | Défaut | Contrainte | Exemple | Remarque |
|---|---|---|---|---|---|---|---|---|
| id | Identifiant technique | Entier auto | Oui | Oui | auto | Clé primaire | 5 | — |
| code | Code stable | Texte court | Oui | Oui | — | Majuscules | EN_TRAITEMENT | Utilisé dans le code |
| libelle | Nom affiché | Texte court | Oui | Non | — | — | En traitement | Français administratif |
| objet | Objet concerné | Énuméré | Oui | Non | — | DOCUMENT ou TACHE | DOCUMENT | 13 statuts document + 9 statuts tâche |
| ordre_affichage | Ordre logique | Entier | Non | Non | — | — | 5 | Pour les listes et rapports |

Table associée **TransitionStatut** : statut_depart, action, statut_arrivee, objet, permission_requise — matérialise la table des transitions du livrable 04 section 14 comme **référentiel unique** consulté par le service central de transition (Décision n°9).

## 14. Dictionnaire des données — Motif (E11)

| Champ | Signification | Type logique | Obligatoire | Unique | Défaut | Contrainte | Exemple | Remarque |
|---|---|---|---|---|---|---|---|---|
| id | Identifiant technique | Entier auto | Oui | Oui | auto | Clé primaire | 5 | — |
| code | Code stable | Texte court | Oui | Oui | — | — | PIECE_MANQUANTE | — |
| libelle | Nom affiché | Texte court | Oui | Non | — | — | Pièce manquante au dossier | Formulation neutre, jamais imputative |
| categorie | Contexte d'usage | Énuméré | Oui | Non | — | RETOUR / REJET / BLOCAGE / ECART_EXECUTION | RETOUR | Filtre les listes déroulantes |
| actif | Motif proposé à la saisie | Booléen | Oui | Non | vrai | — | vrai | — |

Motifs d'écart d'exécution (Décision n°4) : DELEGATION, ABSENCE, APPUI, URGENCE — liste neutre, non extensible par les utilisateurs métier.

## 15. Dictionnaire des données — NotificationAlerte (E12)

| Champ | Signification | Type logique | Obligatoire | Unique | Défaut | Contrainte | Exemple | Remarque |
|---|---|---|---|---|---|---|---|---|
| id | Identifiant technique | Entier auto | Oui | Oui | auto | Clé primaire | 3 | — |
| document_id | Document concerné | Référence E06 | Oui | Non | — | Clé étrangère | 45 | Alerte par dossier, jamais par personne |
| tache_id | Tâche concernée (si applicable) | Référence E07 | Non | Non | nul | Clé étrangère | 12 | — |
| type_alerte | Nature de l'alerte | Énuméré | Oui | Non | — | BLOCAGE / EN_ATTENTE / TRANSMISSION_NON_CONFIRMEE | BLOCAGE | — |
| destinataire_id | Responsable alerté | Référence E01 | Oui | Non | — | Clé étrangère | 4 | Selon périmètre du rôle |
| message | Texte de l'alerte | Texte court | Oui | Non | généré | — | Dossier NA-2026-0045 sans mouvement depuis 5 jours ouvrés | Générée par le système |
| lue | Alerte consultée | Booléen | Oui | Non | faux | — | faux | Disparaît du tableau de bord après traitement |
| creee_le | Date-heure de création | Date-heure | Oui | Non | maintenant | — | 2026-07-10 06:00 | Scheduler quotidien |

*Priorité B (MF18) — entité simple, sacrifiable : le tableau de bord peut se contenter de requêtes directes sur les statuts.*

## 16. Dictionnaire des données — Rapport (E13)

| Champ | Signification | Type logique | Obligatoire | Unique | Défaut | Contrainte | Exemple | Remarque |
|---|---|---|---|---|---|---|---|---|
| id | Identifiant technique | Entier auto | Oui | Oui | auto | Clé primaire | 2 | — |
| genere_par_id | Utilisateur générateur | Référence E01 | Oui | Non | — | Clé étrangère | 6 | — |
| periode_debut | Début de la période | Date | Oui | Non | — | ≤ periode_fin | 2026-06-01 | — |
| periode_fin | Fin de la période | Date | Oui | Non | — | — | 2026-06-30 | — |
| bureau_id | Bureau filtré | Référence E04 | Non | Non | nul | Clé étrangère | 2 | Nul = toute la direction |
| statut_filtre | Statut filtré | Code statut | Non | Non | nul | — | BLOQUE | — |
| genere_le | Date-heure de génération | Date-heure | Oui | Non | maintenant | — | 2026-07-01 09:00 | — |

**Important (agent 06)** : le rapport stocke les **paramètres** de génération, pas une copie des données — le contenu est recalculé par requêtes (jointures, C14). Entité en priorité B ; peut même être omise au MVP si MF16 reste une simple liste filtrée à l'écran.

## 17. Dictionnaire des données — JourFerieCache (E14)

| Champ | Signification | Type logique | Obligatoire | Unique | Défaut | Contrainte | Exemple | Remarque |
|---|---|---|---|---|---|---|---|---|
| id | Identifiant technique | Entier auto | Oui | Oui | auto | Clé primaire | 4 | — |
| date_ferie | Date du jour férié | Date | Oui | Oui | — | Unique | 2026-06-30 | Fête de l'indépendance |
| libelle | Nom du jour férié | Texte court | Oui | Non | — | — | Indépendance | — |
| annee | Année concernée | Entier | Oui | Non | — | — | 2026 | Rafraîchi par année |
| source | Origine de la donnée | Énuméré | Oui | Non | API | API / MANUEL | API | MANUEL = saisie de secours par l'admin |
| recupere_le | Date-heure de récupération | Date-heure | Oui | Non | maintenant | — | 2026-01-05 07:00 | — |

Rempli par l'appel à Nager.Date (MF19) ; consulté par le calcul de jours ouvrés (RM9) même si l'API est injoignable — condition de la démonstration hors ligne (D-E).

## 18. Relations entre les entités

| # | Entité source | Entité cible | Cardinalité | Signification métier | Clé étrangère probable | Règle associée |
|---|---|---|---|---|---|---|
| R1 | Utilisateur | Bureau | N,1 — 0,N | Un utilisateur appartient à un bureau ; un bureau a plusieurs utilisateurs | `utilisateurs.bureau_id` | Facultatif pour directrice/admin |
| R2 | Utilisateur | Rôle | N,1 — 1,N | Un utilisateur possède un rôle ; un rôle est porté par plusieurs utilisateurs | `utilisateurs.role_id` | Un seul rôle par utilisateur au MVP |
| R3 | Rôle | Permission | N,N | Un rôle possède plusieurs permissions ; une permission appartient à plusieurs rôles | table de liaison `role_permission` | Matrice livrable 03 |
| R4 | DocumentAdministratif | Bureau | N,1 — 0,N | Un document se trouve dans un bureau courant ; un bureau reçoit plusieurs documents | `documents.bureau_courant_id` | Mis à jour à chaque transmission |
| R5 | DocumentAdministratif | TypeDocument | N,1 — 1,N | Un document appartient à un type ; un type regroupe plusieurs documents | `documents.type_document_id` | Type = variante de circuit |
| R6 | TacheAdministrative | DocumentAdministratif | N,1 — 0,N | Une tâche est liée à un document ; un document peut avoir plusieurs tâches | `taches.document_id` | Obligatoire (contrainte CM3) |
| R7 | TacheAdministrative | Utilisateur (responsable) | N,1 — 0,N | Une tâche a un responsable officiel | `taches.responsable_officiel_id` | Obligatoire (RM5) |
| R8 | TacheAdministrative | Utilisateur (exécutant) | N,0..1 — 0,N | Une tâche peut avoir un exécutant réel différent | `taches.executant_reel_id` | Facultatif ; motif d'écart facultatif |
| R9 | Validation | DocumentAdministratif / TacheAdministrative | N,1 — 0,N | Un document/une tâche peut avoir plusieurs validations (3 niveaux + retours) | `validations.document_id`, `validations.tache_id` | Niveau non sauté (RM3) |
| R10 | Validation | Utilisateur | N,1 — 0,N | Une validation est faite par un utilisateur autorisé | `validations.validateur_id` | Rôle vérifié avant écriture |
| R11 | HistoriqueAction | DocumentAdministratif / TacheAdministrative | N,1 — 1,N | Un document (et ses tâches) a plusieurs entrées d'historique | `historique_actions.document_id`, `.tache_id` | Au moins 1 entrée dès la création |
| R12 | HistoriqueAction | Utilisateur | N,1 — 0,N | Chaque entrée a un auteur | `historique_actions.auteur_id` | Jamais nul |
| R13 | Validation / HistoriqueAction / TacheAdministrative | Motif | N,0..1 — 0,N | Un motif explique un rejet, retour, blocage ou écart | `*.motif_id` | Obligatoire selon contexte (RM4) |
| R14 | NotificationAlerte | DocumentAdministratif / TacheAdministrative / Utilisateur | N,1 — 0,N | Une alerte concerne un dossier et un destinataire | `notifications.document_id`, `.destinataire_id` | Par dossier, pas par personne |
| R15 | Rapport | Utilisateur / Bureau | N,1 — 0,N | Un rapport est généré par un utilisateur, éventuellement filtré par bureau | `rapports.genere_par_id`, `.bureau_id` | Contenu recalculé, non stocké |
| R16 | TransitionStatut | Statut | N,1 — 0,N (x2) | Une transition relie un statut de départ et un statut d'arrivée | `transitions.statut_depart_id`, `.statut_arrivee_id` | Référentiel unique (RM6) |

## 19. Contraintes métier de données

| # | Contrainte | Entité(s) | Règle source |
|---|---|---|---|
| CM1 | Un document doit avoir une référence unique, générée par le système | E06 | RM1 |
| CM2 | Un document doit avoir un type | E06, E05 | Décision n°9 (variantes par type) |
| CM3 | Une tâche doit être liée à un document | E07, E06 | R6 |
| CM4 | Une tâche doit avoir un responsable officiel | E07 | RM5 |
| CM5 | Tout changement de statut crée une ligne dans HistoriqueAction, dans la même transaction | E06/E07, E09 | RM2, C14 |
| CM6 | Une validation doit être faite par un utilisateur ayant le rôle autorisé au niveau requis | E08, E02 | RM3 |
| CM7 | Un rejet ou un retour doit avoir un motif | E08, E11 | RM4 |
| CM8 | Un blocage doit avoir un motif | E09, E11 | RM4, RM9 |
| CM9 | Une clôture doit être historisée et n'est possible que si la décision finale est rendue | E09, E06 | RM7 |
| CM10 | Une entrée d'historique n'est jamais modifiée ni supprimée après création | E09 | RM2 |
| CM11 | Aucune suppression physique pour les objets sensibles (utilisateur, document, tâche, validation, historique) — désactivation ou statut uniquement | E01, E06-E09 | RM8 |
| CM12 | Toute transition de statut doit exister dans le référentiel TransitionStatut | E10 | RM6 |
| CM13 | L'auteur d'un événement est toujours l'utilisateur connecté (exécutant réel), jamais saisi manuellement | E09 | Décision n°4 |
| CM14 | Les restitutions d'indicateurs sont agrégées par bureau/processus, jamais nominatives | E09 (lecture) | RM10 |

## 20. Statuts document et tâche

**Statuts document (13)** : RECU, ENREGISTRE, MIS_EN_ACTION, AFFECTE, EN_TRAITEMENT, TRANSMIS, EN_ATTENTE_VALIDATION, RETOURNE_CORRECTION, REJETE, BLOQUE, VALIDE, CLOTURE, ARCHIVE.
**Statuts tâche (9)** : CREEE, AFFECTEE, EN_COURS, EN_ATTENTE_VALIDATION, RETOURNEE_CORRECTION, REJETEE, BLOQUEE, TERMINEE, CLOTUREE.

### Table `statuts` ou enums ? — Choix : **table de référence + codes stables**

| Option | Avantages | Inconvénients |
|---|---|---|
| Enum PostgreSQL / enum PHP seul | Simple, performant | Ajout/modification = migration ; libellés français non stockés ; table de transitions impossible à référencer proprement |
| Table `statuts` + table `transitions_statut` | Libellés affichables, transitions en base (référentiel unique RM6), démontre C1 (clés étrangères, jointures) ; paramétrable sans redéploiement | Deux tables de plus ; jointures supplémentaires |

**Décision des agents 04 et 05** : **table `statuts` et table `transitions_statut` en base**, doublées d'un **enum PHP en miroir** (codes stables) pour la lisibilité du code Laravel. Justification : (1) la table des transitions est le cœur défendable du système — la stocker en base la rend visible, testable et démontrable au jury (critère C1) ; (2) les libellés français administratifs sont servis par la base ; (3) l'enum PHP miroir évite les chaînes magiques dans le code sans dupliquer la logique. Le champ `statut_courant` des documents/tâches stocke le **code** (chaîne stable), la table `statuts` fournissant libellés et ordre.

## 21. Données nécessaires aux indicateurs

| Indicateur | Données nécessaires | Entités/champs sources |
|---|---|---|
| Délai réception → mise en action | Date réception ; date-heure événement MISE_EN_ACTION ; jours fériés | E06.date_reception, E09 (evenement, survenu_le), E14 |
| Délai traitement → validation | Date-heure fin TRAITEMENT ; date-heure VALIDATION | E09 (deux événements du même document) |
| Nombre de retours pour correction | Comptage décisions RETOURNE | E08.decision ou E09 (evenement REJET + statut_apres RETOURNE_CORRECTION) |
| Nombre de blocages | Comptage événements BLOCAGE | E09.evenement |
| Nombre de documents clôturés | Comptage statut CLOTURE sur une période | E06.statut_courant, E09 (CLOTURE, survenu_le) |
| Taux de reconstituabilité (I4) | Documents dont le parcours complet est rejouable (≥ 1 entrée par étape franchie) | E09 (complétude par document) |
| Dossiers sans mouvement | Date-heure du dernier événement par document ; seuil N jours ouvrés | E09 (max survenu_le), E14, paramètre N |
| Actions historisées | Comptage total des entrées | E09 |
| Exécutions hors attribution (si disponible) | Tâches où exécutant réel ≠ responsable officiel, agrégées par bureau | E07 (comparaison des deux références), restitution agrégée (CM14) |

*Constat de l'agent 06 : tous les indicateurs du palier 3 (Décision n°3) sont calculables à partir de E06, E07, E08, E09 et E14 — aucune entité supplémentaire n'est nécessaire.*

## 22. Préparation du MCD

**Entités (14)** : Utilisateur, Rôle, Permission, Bureau, TypeDocument, DocumentAdministratif, TacheAdministrative, Validation, HistoriqueAction, Statut, TransitionStatut, Motif, NotificationAlerte, Rapport, JourFerieCache *(JourFerieCache et Rapport sans association forte — entités techniques)*.

**Associations et cardinalités principales :**

| Association | Entités | Cardinalités |
|---|---|---|
| appartient_a | Utilisateur — Bureau | Utilisateur (0,1) — Bureau (0,N) |
| possede | Utilisateur — Rôle | Utilisateur (1,1) — Rôle (0,N) |
| dispose_de | Rôle — Permission | Rôle (0,N) — Permission (0,N) |
| est_de_type | DocumentAdministratif — TypeDocument | Document (1,1) — Type (0,N) |
| se_trouve_dans | DocumentAdministratif — Bureau | Document (0,1) — Bureau (0,N) |
| porte_sur | TacheAdministrative — DocumentAdministratif | Tâche (1,1) — Document (0,N) |
| est_confiee_a | TacheAdministrative — Utilisateur (responsable) | Tâche (1,1) — Utilisateur (0,N) |
| est_executee_par | TacheAdministrative — Utilisateur (exécutant) | Tâche (0,1) — Utilisateur (0,N) |
| decide | Validation — Utilisateur | Validation (1,1) — Utilisateur (0,N) |
| concerne_v | Validation — DocumentAdministratif | Validation (1,1) — Document (0,N) |
| trace | HistoriqueAction — DocumentAdministratif | Historique (1,1) — Document (1,N) |
| est_auteur_de | HistoriqueAction — Utilisateur | Historique (1,1) — Utilisateur (0,N) |
| explique | Motif — Validation / HistoriqueAction / Tâche | Motif (0,N) — objet (0,1) |
| relie | TransitionStatut — Statut (départ, arrivée) | Transition (1,1)x2 — Statut (0,N) |

**Règles de gestion à porter sur le MCD** : RG1 référence unique générée (CM1) ; RG2 historique en ajout seul (CM10) ; RG3 validation par niveau non sauté (CM6) ; RG4 motif obligatoire si décision négative ou blocage (CM7-CM8) ; RG5 double responsabilité tâche (CM4 + R8) ; RG6 transitions contrôlées par référentiel (CM12).

**Attributs clés (identifiants naturels)** : reference (Document), code (Rôle, Permission, Bureau, TypeDocument, Statut, Motif), email (Utilisateur), date_ferie (JourFerieCache).

## 23. Préparation du MLD

*Première transformation logique — pas de SQL dans cette phase. Convention Laravel : tables au pluriel, clés `id`, horodatages.*

| Table | Clé primaire | Clés étrangères | Champs principaux | Contraintes importantes |
|---|---|---|---|---|
| `roles` | id | — | code, libelle, niveau_validation | code UNIQUE |
| `permissions` | id | — | code, libelle | code UNIQUE |
| `role_permission` | (role_id, permission_id) | role_id → roles, permission_id → permissions | — | Liaison N,N |
| `bureaux` | id | — | code, libelle, actif | code UNIQUE |
| `utilisateurs` | id | role_id → roles, bureau_id → bureaux (nullable) | nom, prenom, email, mot_de_passe, actif | email UNIQUE ; pas de suppression physique |
| `types_document` | id | — | code, libelle, circuit_complet, prefixe_reference | code UNIQUE, prefixe UNIQUE |
| `statuts` | id | — | code, libelle, objet, ordre_affichage | (code, objet) UNIQUE |
| `transitions_statut` | id | statut_depart_id → statuts, statut_arrivee_id → statuts | action, objet, permission_requise | (départ, action, objet) UNIQUE |
| `motifs` | id | — | code, libelle, categorie, actif | code UNIQUE |
| `documents_administratifs` | id | type_document_id → types_document, bureau_courant_id → bureaux (nullable), cree_par_id → utilisateurs | reference, designation, provenance, destination, date_reception, statut_courant, observations | reference UNIQUE ; statut_courant vérifié contre `statuts` |
| `taches_administratives` | id | document_id → documents, responsable_officiel_id → utilisateurs, executant_reel_id → utilisateurs (nullable), motif_ecart_id → motifs (nullable), affectee_par_id → utilisateurs | intitule, statut_courant, echeance | document_id NOT NULL ; responsable NOT NULL |
| `validations` | id | document_id → documents, tache_id → taches (nullable), validateur_id → utilisateurs, motif_id → motifs (nullable) | niveau, decision, commentaire, decide_le | motif NOT NULL si decision ∈ {REJETE, RETOURNE} (contrainte applicative + CHECK) |
| `historique_actions` | id | document_id → documents, tache_id → taches (nullable), auteur_id → utilisateurs, motif_id → motifs (nullable) | evenement, statut_avant, statut_apres, details, survenu_le | **Ajout seul** (pas d'UPDATE/DELETE applicatif) ; auteur NOT NULL |
| `notifications_alertes` | id | document_id → documents, tache_id → taches (nullable), destinataire_id → utilisateurs | type_alerte, message, lue, creee_le | Priorité B |
| `rapports` | id | genere_par_id → utilisateurs, bureau_id → bureaux (nullable) | periode_debut, periode_fin, statut_filtre, genere_le | Priorité B ; paramètres seuls |
| `jours_feries_cache` | id | — | date_ferie, libelle, annee, source, recupere_le | date_ferie UNIQUE |

**16 tables** (14 entités + 2 liaisons/référentiels) : volume conforme au niveau L4 (relations 1,1/1,N/N,N, 1re-3e formes normales, clés étrangères) sans complexité excessive. Le champ `statut_courant` en chaîne (code) sur documents et tâches est une **dénormalisation assumée et documentée** : la vérité historique reste dans `historique_actions` (statut_avant/statut_apres) — à expliquer ainsi devant le jury.

## 24. Données de démonstration

Jeu de données initial (seeder MT11) pour la défense :

- **5 rôles utilisés** (+2 en réserve) : SECRETAIRE, AGENT, CHEF_BUREAU, CHEF_DIVISION, DIRECTRICE (+ SECRETAIRE_DIRECTION, ADMINISTRATEUR).
- **7 utilisateurs** : 1 secrétaire (Bureau Secrétariat), 2 agents (Applications, Archives), 2 chefs de bureau (Applications, Archives), 1 chef de division, 1 directrice — plus 1 compte administrateur technique (8e compte, hors décompte métier).
- **4 bureaux** : Secrétariat, Applications, Archives, Réseaux et Systèmes.
- **3 types de documents** : NOTE_ADMIN, COURRIER_SIMPLE, DEMANDE_EXTERNE.
- **5 documents** à des stades variés : 1 EN_TRAITEMENT, 1 EN_ATTENTE_VALIDATION, 1 BLOQUE (motif « pièce manquante », détecté automatiquement), 1 RETOURNE_CORRECTION (1 aller-retour), 1 CLOTURE (parcours complet, pièce maîtresse de la démonstration de reconstitution).
- **8 tâches** réparties sur les 5 documents, dont **2 avec exécutant réel ≠ responsable officiel** (motifs ABSENCE et APPUI) pour démontrer la double responsabilité.
- **Validations** : chaîne complète à 3 niveaux sur le document clôturé ; 1 retour motivé ; 1 validation de niveau bureau en attente de division.
- **Historiques** : ~30 entrées couvrant les 9 événements canoniques (le document clôturé en contient au moins 9).
- **Motifs** : ~12 motifs répartis dans les 4 catégories (RETOUR, REJET, BLOCAGE, ECART_EXECUTION).
- **Jours fériés en cache** : les jours fériés RDC de l'année courante (dont le 30 juin et le 1er janvier), source API + 1 entrée MANUEL pour démontrer le secours.

## 25. Risques de modélisation

| # | Risque | Gravité |
|---|---|---|
| RM-A | Sur-modélisation : 16 tables tentent d'anticiper la version standard | Moyenne |
| RM-B | Dénormalisation `statut_courant` incohérente avec l'historique si le service central est contourné | Sérieuse |
| RM-C | Double référence Utilisateur sur Tâche (responsable/exécutant) mal comprise ou mal implémentée | Moyenne |
| RM-D | Table `transitions_statut` incomplète → transitions légitimes refusées en démonstration | Sérieuse |
| RM-E | Historique volumineux non indexé → lenteur des reconstitutions et rapports | Faible (volumes MVP) |
| RM-F | Contrainte « motif obligatoire si négatif » gérée seulement côté interface | Moyenne |

## 26. Réponses réalistes aux risques

| Risque | Réponse |
|---|---|
| RM-A | E12 (alertes) et E13 (rapports) sont en priorité B et sacrifiables ; les 11 entités obligatoires sont toutes exigées par un module A du livrable 08 — rien d'anticipatoire |
| RM-B | Le `TransitionService` (Décision n°10) est le seul point d'écriture de `statut_courant` ET de `historique_actions`, en transaction (CM5) ; test unitaire d'intégrité croisée (statut courant = statut_apres de la dernière entrée) |
| RM-C | Nommer explicitement les deux clés (`responsable_officiel_id`, `executant_reel_id`) ; valeur par défaut exécutant = responsable ; cas de test dédié (cas 2 livrable 07) |
| RM-D | La table est remplie par seeder directement depuis la table des transitions du livrable 04 section 14 (copie ligne à ligne) ; test « toutes les transitions du livrable 04 sont en base » |
| RM-E | Index sur `historique_actions(document_id, survenu_le)` prévu dès la migration ; suffisant pour les volumes MVP |
| RM-F | Double contrôle : interface (champ requis) + contrainte applicative dans le service + CHECK en base si simple — la défense doit pouvoir montrer le refus côté serveur |

## 27. Critique du rapporteur universitaire

*Consultation virtuelle de l'agent 12.*

1. **Nombre d'entités : acceptable.** 14 entités / 16 tables restent dans la norme d'un projet L4 (les critères FASI exigent précisément clés, formes normales, relations 1,1/1,N/N,N — ce modèle les démontre toutes). Les entités B (alertes, rapports) sont correctement isolées et sacrifiables.
2. **Faisabilité : bonne.** Le modèle découle mécaniquement des livrables 04 (statuts, transitions, événements) et 08 (modules) — aucune invention nouvelle, donc peu de risque de dérive.
3. **Couverture des modules prioritaires : complète.** Chaque module A du livrable 08 a ses entités ; l'agent 06 confirme que tous les indicateurs sont calculables sans entité supplémentaire (section 21).
4. **Compréhensibilité des relations : bonne, avec deux points à soigner dans le mémoire** : (a) la double référence Utilisateur sur Tâche doit être expliquée comme la traduction directe de la problématique (responsabilité officielle vs réelle) — c'est un argument de soutenance, pas une bizarrerie technique ; (b) la dénormalisation `statut_courant` doit être présentée comme un choix documenté avec sa justification (performance des listes) et sa garantie d'intégrité (service central + test).
5. **Préparation MCD/MLD : conforme.** Les sections 22-23 donnent tout ce qu'il faut à l'agent 14 pour dessiner le MCD Merise et dériver le MLD ; les règles de gestion RG1-RG6 sont explicites.
6. **Critères L4 base de données : satisfaits sur le papier.** C1 (E/A, clés, formes normales, CRUD), C14 (transaction CM5, jointures indicateurs), C16 (PostgreSQL). Exigence : le schéma final devra figurer en annexe du mémoire avec le dictionnaire des données — ce livrable en est la matrice.
7. **Réserve** : ne pas laisser la table `permissions` devenir une usine à gaz — une vingtaine de permissions maximum, alignées sur la matrice du livrable 03 ; si la gestion fine s'avère lourde, un contrôle par rôle + niveau suffit académiquement (à trancher au codage, sans nouvelle décision nécessaire).

**Verdict : accepté** — avec l'exigence de documenter la dénormalisation et de plafonner la granularité des permissions.

## 28. Consensus des agents

- **Entités à garder (obligatoires)** : E01-E11 + TransitionStatut + E14 (JourFerieCache, indispensable au repli hors ligne D-E).
- **Entités à simplifier** : Permission (≈ 20 codes maximum, contrôle par rôle+niveau en solution de repli) ; Bureau (pas d'entité Division distincte au MVP).
- **Entités à reporter (priorité B)** : E12 NotificationAlerte (réductible à des requêtes directes), E13 Rapport (réductible à une liste filtrée sans stockage des paramètres).
- **Contraintes obligatoires** : CM1 à CM14, en particulier CM5 (transaction statut+historique) et CM10 (ajout seul).
- **Choix statuts** : table `statuts` + table `transitions_statut` en base, enum PHP miroir pour les codes — le référentiel de transitions en base est la pièce démontrable du système.
- **Préparation MCD/MLD** : sections 22-23 transmises telles quelles à la phase modélisation (agent 14).

## 29. Décision recommandée

Adopter le **modèle hybride** (option 3) : 11 entités obligatoires centrées sur la traçabilité (+ référentiel de transitions + cache jours fériés), 2 entités secondaires sacrifiables, 14 contraintes métier de données, statuts et transitions en tables de référence avec enum PHP miroir, dictionnaire des données complet comme matrice de l'annexe du mémoire. Ne pas écrire de migration avant la phase modélisation (MCD/MLD validés). Enregistrer cette décision comme **Décision n°11** dans `JOURNAL_DECISIONS.md`.

## 30. Prochaine phase recommandée

**Phase 10 — Indicateurs** (`10_INDICATEURS.md`, agents 06 et 02) : formaliser chaque indicateur (nom, définition, formule, données sources — désormais précisément identifiées en section 21 —, palier de disponibilité, restitution agrégée, limites), puis enchaîner sur la **phase 13 — Modélisation** (MCD/MLD dessinés à partir des sections 22-23, diagrammes UML de cas d'utilisation, d'états et de classes). Alternative acceptable si Kevin veut accélérer vers le prototype : passer directement à la modélisation, la phase indicateurs pouvant se nourrir du présent livrable.

Critère de fin de phase 9 (orchestrateur) : chaque entité a son dictionnaire complet ; relations, cardinalités et contraintes listées ; choix statuts justifié ; MCD/MLD préparés ; jeu de démonstration défini — **atteint**.
