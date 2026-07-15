# 08 — Modules fonctionnels détaillés du MVP SYSTRA

> Livrable de la phase 8 « Modules fonctionnels détaillés », produit selon la méthode de l'orchestrateur intelligent.
> Agents consultés : 00 Orchestrateur, 04 Ingénieur logiciel, 05 Architecte système d'information, 19 Expert produit MVP, 06 Expert données et indicateurs, 12 Rapporteur universitaire exigeant.
> Sources : livrables 03, 04, 07, `JOURNAL_DECISIONS.md` (décisions n°1 à n°9), fichiers `contexte/`.
> Date : 10 juillet 2026.

---

## 1. Objectif de la phase

Transformer le périmètre MVP (livrable 07) en **modules fonctionnels et techniques précis, vérifiables et directement exploitables** pour la modélisation (phase 13), la spécification des données (phase 9) et le futur codage. Chaque module est décrit de manière concrète : objectif, utilisateurs, entrées, traitements, sorties, règles métier, écrans, droits, traces, tests attendus et priorité. Aucun code n'est produit dans cette phase.

## 2. Rappel du titre officiel

**« Conception et réalisation d'une application web de traçabilité administrative pour le suivi des documents, tâches, validations et responsabilités dans une direction publique : cas de la DANTIC du Ministère du Plan à Kinshasa. »** (Décision n°8)

## 3. Principe du MVP

1. **Un circuit porte la démonstration** : le circuit de référence note/dossier à valider est implémenté complètement ; les circuits accusé de réception et demande de stage sont des **variantes par type de document**, sans code ni module supplémentaire.
2. **Chaque module sert la traçabilité ou un critère L4** ; en cas de doute, la réponse par défaut est « hors MVP » (agent 19).
3. **La mécanique centrale est unique** : événement canonique → transition de statut autorisée → entrée d'historique en ajout seul. Les modules MF05 à MF13 ne font que paramétrer cette mécanique.
4. **Les modules sont démontrables** : chaque module obligatoire doit avoir une preuve visible le jour de la défense (écran, test, URL, log ou sortie API).

## 4. Circuit de référence

**Circuit 3 — Note administrative ou dossier à valider** (livrable 04) : réception → enregistrement → mise en action → affectation → traitement → transmission → validation à 3 niveaux (chef de bureau, chef de division, directrice) → retour/rejet/blocage si nécessaire → clôture → historique complet. Mobilise les 9 événements canoniques, les 7 rôles situationnels et la double responsabilité officielle/réelle (Décision n°4).

**Variantes sans module propre :**
- *Accusé de réception* : type « courrier simple » ; cycle raccourci (enregistrement → transmission → clôture).
- *Demande de stage* : type « demande externe » ; même cycle que le circuit de référence ; notification finale au demandeur hors système.

## 5. Modules fonctionnels obligatoires

| Code | Module | Priorité | Rôle dans le MVP |
|---|---|---|---|
| MF01 | Authentification | A | Accès sécurisé ; auteur de chaque trace |
| MF02 | Gestion des utilisateurs | A | Comptes des acteurs du circuit |
| MF03 | Gestion des rôles et permissions | A | Contrôle des actions par niveau hiérarchique |
| MF04 | Gestion des bureaux | A | Périmètre de visibilité et d'affectation |
| MF05 | Enregistrement des documents | A | Point d'entrée de la traçabilité |
| MF06 | Création et affectation des tâches | A | Lien document ↔ responsable officiel / exécutant réel |
| MF07 | Suivi des statuts | A | Machine à états ; cœur technique du système |
| MF08 | Traitement d'une tâche | A | Événement « traitement » |
| MF09 | Transmission d'un dossier | A | Preuve de remise entre acteurs |
| MF10 | Validation / rejet / retour pour correction | A | Chaîne de validation à 3 niveaux |
| MF11 | Blocage avec motif | A | Signalement et détection automatique des retards |
| MF12 | Clôture d'un dossier | A | Fin formelle du circuit |
| MF13 | Historique automatique | A | Mémoire administrative minimale (P11) |
| MF14 | Recherche et consultation d'un document | A | Reconstitution du parcours (indicateur I4) |
| MF15 | Tableau de bord | A | Pilotage direction ; critère backoffice (C15) |
| MF16 | Rapports simples | B | Liste filtrable et exportable |
| MF17 | Backoffice administrateur | A | Administration des comptes, rôles, bureaux, paramètres |
| MF18 | Notifications ou alertes simples | B | Alertes internes sur le tableau de bord |
| MF19 | Consommation API externe jours fériés | A | Calcul des jours ouvrés ; critère C8 (consommation) |
| MF20 | Export ou impression simple d'un rapport | B | Export CSV/PDF d'une liste de dossiers |

**Synthèse des priorités fonctionnelles :** 17 modules en priorité A (MVP obligatoire), 3 en priorité B (utiles mais réalisables après le cœur).

## 6. Détail des modules fonctionnels

### MF01 — Authentification

| Élément | Description |
|---|---|
| **Objectif** | Permettre à chaque acteur de se connecter de manière sécurisée et d'être identifié comme auteur de chaque action tracée. |
| **Acteur principal** | Tous les utilisateurs du système. |
| **Acteurs secondaires** | Administrateur (réinitialisation de mot de passe). |
| **Problème résolu** | P8 (qui a fait quoi) ; P11 (chaque événement doit avoir un auteur identifié). |
| **Données d'entrée** | Identifiant (e-mail ou login), mot de passe. |
| **Traitements** | Vérification des identifiants ; hachage bcrypt ; création de session web ; émission de JWT pour l'API ; refus si compte désactivé. |
| **Données de sortie** | Session active ; redirection vers le tableau de bord selon le rôle ; token JWT (API). |
| **Règles métier** | RM8 : toute connexion/déconnexion sensible peut être journalisée ; compte désactivé = accès refusé ; 3 échecs consécutifs → message d'alerte (sans verrouillage complexe au MVP). |
| **Permissions** | Tous : se connecter / se déconnecter. Administrateur : réinitialiser un mot de passe. |
| **Écran** | Login ; déconnexion (menu). |
| **Traces historique** | Connexion réussie / échouée (journal technique, pas dans l'historique métier du dossier). |
| **Critères d'acceptation** | Un utilisateur valide accède au tableau de bord ; un mot de passe incorrect est refusé ; un compte désactivé ne peut pas se connecter ; l'API refuse les requêtes sans JWT valide. |
| **Tests à prévoir** | Connexion réussie ; connexion échouée ; compte désactivé ; JWT valide / expiré / absent. |
| **Priorité** | **MVP obligatoire (A)** — C3. |

### MF02 — Gestion des utilisateurs

| Élément | Description |
|---|---|
| **Objectif** | Créer et maintenir les comptes des acteurs de la DANTIC sans supprimer l'historique. |
| **Acteur principal** | Administrateur système. |
| **Acteurs secondaires** | — |
| **Problème résolu** | Besoin de comptes par rôle pour le circuit de démonstration ; continuité malgré les absences (désactivation, pas suppression). |
| **Données d'entrée** | Nom, prénom, e-mail/login, rôle, bureau de rattachement, mot de passe initial. |
| **Traitements** | CRUD (Create, Read, Update) ; désactivation (jamais suppression physique) ; attribution d'un rôle et d'un bureau. |
| **Données de sortie** | Compte créé/modifié/désactivé ; liste des utilisateurs actifs. |
| **Règles métier** | RM8 : modification de compte historisée dans le journal technique ; un utilisateur désactivé conserve son historique métier ; l'administrateur n'a aucun droit sur les dossiers (Décision n°4). |
| **Permissions** | Administrateur : créer, consulter, modifier, désactiver. Autres : aucun accès. |
| **Écran** | Administration des utilisateurs (backoffice). |
| **Traces historique** | Création/modification/désactivation de compte (journal technique). |
| **Critères d'acceptation** | L'administrateur crée un compte agent ; modifie le bureau d'un utilisateur ; désactive un compte sans effacer son historique. |
| **Tests à prévoir** | Création utilisateur ; désactivation ; impossibilité de connexion après désactivation. |
| **Priorité** | **MVP obligatoire (A)** — C7, C15. |

### MF03 — Gestion des rôles et permissions

| Élément | Description |
|---|---|
| **Objectif** | Contrôler quelles actions chaque rôle peut accomplir dans le périmètre de son bureau ou de la direction. |
| **Acteur principal** | Administrateur système (paramétrage) ; système (application des droits). |
| **Acteurs secondaires** | Tous les rôles métier (sujets des permissions). |
| **Problème résolu** | P5-P7 (tâches hors attribution, validations bloquées) ; besoin de chaîne de validation hiérarchique. |
| **Données d'entrée** | Rôle ; liste des permissions associées (matrice livrable 03, section 15). |
| **Traitements** | Attribution d'un rôle à un utilisateur ; vérification des permissions avant chaque action ; refus si non autorisé. |
| **Données de sortie** | Matrice des droits appliquée ; message d'erreur « action non autorisée ». |
| **Règles métier** | RM3 : seul le rôle autorisé valide au niveau prévu ; RM8 : changement de rôle historisé ; 6 rôles MVP : secrétaire, agent, chef de bureau, chef de division, secrétaire de la directrice, directrice, administrateur. |
| **Permissions** | Administrateur : administrer les rôles. Système : appliquer les permissions à chaque requête. |
| **Écran** | Administration des rôles (backoffice) ; boutons d'action conditionnels sur le détail document. |
| **Traces historique** | Modification de rôle (journal technique). |
| **Critères d'acceptation** | Un agent ne peut pas valider ; un chef de bureau valide au niveau bureau uniquement ; la directrice voit tous les dossiers. |
| **Tests à prévoir** | Validation autorisée selon rôle ; validation refusée selon rôle (cas 5-6 livrable 07). |
| **Priorité** | **MVP obligatoire (A)** — C7. |

### MF04 — Gestion des bureaux

| Élément | Description |
|---|---|
| **Objectif** | Représenter la structure de la DANTIC (Archives, Réseaux et Systèmes, Applications, Secrétariat…) comme périmètre d'affectation et de visibilité. |
| **Acteur principal** | Administrateur système. |
| **Acteurs secondaires** | Chefs de bureau, chefs de division (consultation de leur périmètre). |
| **Problème résolu** | Organisation réelle de la direction ; filtrage des dossiers par bureau. |
| **Données d'entrée** | Code bureau, libellé, description (optionnelle), état actif/inactif. |
| **Traitements** | CRUD des bureaux ; rattachement des utilisateurs et des documents. |
| **Données de sortie** | Liste des bureaux ; bureau courant d'un document. |
| **Règles métier** | Un document a un bureau courant ; un chef de bureau ne voit que son bureau ; un chef de division voit les bureaux de sa division (paramétrage simple : liste de bureaux rattachés). |
| **Permissions** | Administrateur : créer, consulter, modifier, désactiver. Autres : consulter (liste pour affectation). |
| **Écran** | Administration des bureaux (backoffice). |
| **Traces historique** | Création/modification de bureau (journal technique). |
| **Critères d'acceptation** | 4 bureaux de démonstration créés ; un document est affecté à un bureau ; un chef ne voit que les dossiers de son bureau. |
| **Tests à prévoir** | Création bureau ; filtrage par bureau sur la liste des documents. |
| **Priorité** | **MVP obligatoire (A)** — structure métier. |

### MF05 — Enregistrement des documents

| Élément | Description |
|---|---|
| **Objectif** | Créer la fiche minimale d'un document administratif et initier sa traçabilité. |
| **Acteur principal** | Secrétaire. |
| **Acteurs secondaires** | Secrétaire de la directrice ; agent (dans son périmètre, si autorisé). |
| **Problème résolu** | P1, P2 (pas d'archivage fiable, perte de documents) ; P11 (création de la mémoire là où elle n'existe pas). |
| **Données d'entrée** | Type de document (note administrative, courrier simple, demande externe), désignation, provenance, destination, date de réception, observations (optionnel). |
| **Traitements** | Génération automatique de la référence unique ; enregistrement en base ; statut initial RECU puis ENREGISTRE ; déclenchement événements « réception » et « mise en action » si applicable. |
| **Données de sortie** | Document créé avec référence ; entrée(s) d'historique ; redirection vers le détail. |
| **Règles métier** | RM1 : référence auto-générée ; RM2 : historique à la création ; type de document détermine le circuit (variante simple ou complet). |
| **Permissions** | Secrétaire, secrétaire de la directrice : créer. Agent, chef de bureau : créer dans leur périmètre (optionnel MVP). Autres : consulter selon périmètre. |
| **Écran** | Création d'un document ; liste des documents. |
| **Traces historique** | Événements **réception**, **mise en action** (si déclenchée à l'enregistrement). |
| **Critères d'acceptation** | Référence unique générée ; statut ENREGISTRE ; historique contient la création ; les 3 types de documents sont sélectionnables. |
| **Tests à prévoir** | Création document ; unicité de référence ; historique généré (cas 1 livrable 07). |
| **Priorité** | **MVP obligatoire (A)** — cœur métier, C1. |

### MF06 — Création et affectation des tâches

| Élément | Description |
|---|---|
| **Objectif** | Lier un travail à un document et désigner le responsable officiel et l'exécutant réel. |
| **Acteur principal** | Chef de bureau. |
| **Acteurs secondaires** | Chef de division, directrice (affectation transversale). |
| **Problème résolu** | P5-P7 (tâches hors attribution, responsabilités floues) ; originalité du sujet (double responsabilité). |
| **Données d'entrée** | Document concerné, intitulé de la tâche, responsable officiel, exécutant réel (optionnel, défaut = responsable officiel), motif d'écart (liste : délégation, absence, appui, urgence), échéance (optionnelle). |
| **Traitements** | Création de la tâche ; statut AFFECTEE ; mise à jour statut document AFFECTE ; événement « affectation ». |
| **Données de sortie** | Tâche créée ; document mis à jour ; historique. |
| **Règles métier** | RM5 : responsable officiel obligatoire ; exécutant réel optionnel avec motif d'écart facultatif ; RM2 : trace d'affectation. |
| **Permissions** | Chef de bureau, chef de division, directrice : créer/affecter dans leur périmètre. |
| **Écran** | Création/affectation de tâche (depuis le détail document). |
| **Traces historique** | Événement **affectation**. |
| **Critères d'acceptation** | Tâche liée au document ; responsable officiel enregistré ; exécutant réel différent enregistré avec motif ; historique mis à jour. |
| **Tests à prévoir** | Affectation tâche ; exécutant réel différent (cas 2 livrable 07). |
| **Priorité** | **MVP obligatoire (A)** — Décision n°4. |

### MF07 — Suivi des statuts

| Élément | Description |
|---|---|
| **Objectif** | Gérer le cycle de vie du document (13 statuts) et de la tâche (9 statuts) selon les transitions autorisées. |
| **Acteur principal** | Système (moteur de transitions) ; acteurs métier (déclencheurs). |
| **Acteurs secondaires** | Tous les acteurs du circuit. |
| **Problème résolu** | P11 (pas de suivi structuré de l'étape où se trouve un document). |
| **Données d'entrée** | Objet (document ou tâche), statut actuel, action demandée, contexte (rôle, bureau). |
| **Traitements** | Consultation de la table des transitions (livrable 04, section 14) ; validation de la transition ; mise à jour du statut ; refus si transition interdite. |
| **Données de sortie** | Nouveau statut ou message d'erreur ; déclenchement MF13 (historique). |
| **Règles métier** | RM6 : toute transition non listée est refusée ; RM7 : clôture conditionnée ; une seule fonction centrale de changement de statut (Décision n°9). |
| **Permissions** | Selon l'action et le rôle (MF03). |
| **Écran** | Détail document (affichage du statut) ; boutons d'action selon transitions possibles. |
| **Traces historique** | Chaque transition génère une entrée via MF13. |
| **Critères d'acceptation** | Transition valide acceptée ; transition interdite refusée ; statut affiché cohérent sur document et tâches liées. |
| **Tests à prévoir** | Transition valide ; transition interdite (cas 3-4 livrable 07). |
| **Priorité** | **MVP obligatoire (A)** — C14, cœur technique. |

### MF08 — Traitement d'une tâche

| Élément | Description |
|---|---|
| **Objectif** | Permettre à l'exécutant réel de déclarer le début et la fin du travail sur un dossier. |
| **Acteur principal** | Agent (exécutant réel). |
| **Acteurs secondaires** | Secrétaire, chef de bureau (dans leur périmètre). |
| **Problème résolu** | P8 (qui a réellement traité) ; reconnaissance du travail effectif. |
| **Données d'entrée** | Tâche concernée, action (démarrer / terminer), commentaire (optionnel). |
| **Traitements** | Démarrer → statut tâche EN_COURS, document EN_TRAITEMENT ; terminer → statut tâche TERMINEE ; événement « traitement ». |
| **Données de sortie** | Statuts mis à jour ; historique. |
| **Règles métier** | RM2, RM5 : l'auteur de l'événement = exécutant réel connecté ; seul l'exécutant désigné ou le responsable officiel peut traiter. |
| **Permissions** | Agent : traiter ses tâches. Chef de bureau : traiter dans son bureau. |
| **Écran** | Traitement d'une tâche (depuis détail document ou liste « mes tâches »). |
| **Traces historique** | Événement **traitement**. |
| **Critères d'acceptation** | Démarrage et fin de traitement tracés ; auteur = utilisateur connecté. |
| **Tests à prévoir** | Démarrage traitement ; fin traitement ; historique généré. |
| **Priorité** | **MVP obligatoire (A)**. |

### MF09 — Transmission d'un dossier

| Élément | Description |
|---|---|
| **Objectif** | Enregistrer l'envoi d'un dossier d'un acteur/bureau à un autre avec preuve de remise. |
| **Acteur principal** | Agent, chef de bureau (selon l'étape). |
| **Acteurs secondaires** | Secrétaire, chef de division, directrice. |
| **Problème résolu** | Ruptures RU2 (transmission sans preuve) ; P2 (perte en cours de route). |
| **Données d'entrée** | Document, destinataire (utilisateur ou bureau), commentaire (optionnel). |
| **Traitements** | Statut TRANSMIS ; attente de confirmation de réception par le destinataire ; mise à jour bureau courant ; événement « transmission » puis confirmation. |
| **Données de sortie** | Document transmis ; notification interne (MF18) ; historique. |
| **Règles métier** | Transmission à deux faces : émetteur transmet, destinataire confirme la réception ; RM2. |
| **Permissions** | Selon matrice livrable 03 : transmettre dans son périmètre. |
| **Écran** | Détail document (bouton transmettre + confirmation réception). |
| **Traces historique** | Événement **transmission** (+ confirmation enregistrée comme sous-événement ou entrée distincte). |
| **Critères d'acceptation** | Transmission tracée avec émetteur et destinataire ; confirmation de réception obligatoire ; bureau courant mis à jour. |
| **Tests à prévoir** | Transmission ; confirmation ; historique à deux entrées. |
| **Priorité** | **MVP obligatoire (A)**. |

### MF10 — Validation / rejet / retour pour correction

| Élément | Description |
|---|---|
| **Objectif** | Permettre la chaîne de validation hiérarchique et les décisions négatives motivées. |
| **Acteur principal** | Chef de bureau (vérification), chef de division (confirmation), directrice (approbation). |
| **Acteurs secondaires** | — |
| **Problème résolu** | P7-P8 (validations lentes, décisions non tracées) ; RU6 (retours sans motif). |
| **Données d'entrée** | Document/tâche, type de décision (valider / rejeter / retourner), motif (obligatoire si rejet ou retour), commentaire. |
| **Traitements** | Vérification du niveau de validation ; mise à jour statut (VALIDE, REJETE, RETOURNE_CORRECTION, EN_ATTENTE_VALIDATION) ; événements « validation » ou « rejet ». |
| **Données de sortie** | Statut mis à jour ; historique avec motif ; retour déclenche réaffectation possible. |
| **Règles métier** | RM3, RM4 : niveau non sauté ; motif obligatoire pour rejet et retour ; RM6 : transitions conformes. |
| **Permissions** | Chef de bureau : valider niveau bureau. Chef de division : niveau division. Directrice : approbation finale. |
| **Écran** | Validation / rejet / retour / blocage (écran ou modal depuis détail document). |
| **Traces historique** | Événements **validation**, **rejet** (retour = rejet partiel avec motif). |
| **Critères d'acceptation** | Validation à 3 niveaux fonctionne ; rejet sans motif refusé ; retour avec motif trace l'aller-retour. |
| **Tests à prévoir** | Validation autorisée ; refusée selon rôle ; rejet sans motif refusé (cas 5-6 livrable 07). |
| **Priorité** | **MVP obligatoire (A)** — démonstration centrale. |

### MF11 — Blocage avec motif

| Élément | Description |
|---|---|
| **Objectif** | Signaler qu'un dossier est arrêté et détecter automatiquement les dossiers sans mouvement. |
| **Acteur principal** | Tout acteur du circuit (déclaration manuelle) ; système (détection automatique). |
| **Acteurs secondaires** | Chef de division, directrice (consultation des blocages). |
| **Problème résolu** | P7, P10 (blocages invisibles, contrôle difficile) ; indicateur I6. |
| **Données d'entrée** | Document, motif (liste + texte libre), type (manuel / automatique). |
| **Traitements** | Déclaration manuelle → statut BLOQUE ; tâche planifiée quotidienne : si N jours ouvrés sans mouvement (RM9, MF19) → blocage automatique avec motif « délai dépassé » ; alerte MF18. |
| **Données de sortie** | Statut BLOQUE ; historique ; alerte tableau de bord. |
| **Règles métier** | RM4 : motif obligatoire ; RM9 : N paramétrable (défaut 5 jours ouvrés) ; RM10 : indicateurs agrégés. |
| **Permissions** | Tous les rôles métier : déclarer un blocage. Système : détection automatique. |
| **Écran** | Détail document (bouton bloquer) ; tableau de bord (liste des bloqués). |
| **Traces historique** | Événement **blocage**. |
| **Critères d'acceptation** | Blocage manuel avec motif ; blocage sans motif refusé ; détection automatique après N jours ouvrés. |
| **Tests à prévoir** | Blocage avec motif obligatoire (cas 8 livrable 07) ; calcul jours ouvrés (mock API). |
| **Priorité** | **MVP obligatoire (A)** — C13, lien MF19. |

### MF12 — Clôture d'un dossier

| Élément | Description |
|---|---|
| **Objectif** | Fermer formellement un dossier dont le traitement et la décision finale sont terminés. |
| **Acteur principal** | Secrétaire, chef de bureau, secrétaire de la directrice, directrice. |
| **Acteurs secondaires** | — |
| **Problème résolu** | Fin de circuit non identifiable ; dossiers « fantômes » en cours indéfiniment. |
| **Données d'entrée** | Document, type de clôture (approuvé / rejeté définitif / classé), commentaire (optionnel). |
| **Traitements** | Vérification RM7 (traitement terminé + décision finale) ; statut CLOTURE ; tâches liées CLOTUREE ; événement « clôture ». |
| **Données de sortie** | Document clôturé ; historique ; retrait des listes « en cours ». |
| **Règles métier** | RM7 : clôture impossible si validation finale manquante ; archivage physique = hors MVP (statut ARCHIVE optionnel en extension, non obligatoire au MVP). |
| **Permissions** | Secrétaire, chef de bureau, secrétaire directrice, directrice : clôturer dans leur périmètre. |
| **Écran** | Détail document (bouton clôturer). |
| **Traces historique** | Événement **clôture**. |
| **Critères d'acceptation** | Clôture après validation finale ; clôture prématurée refusée ; dossier absent des « en cours ». |
| **Tests à prévoir** | Clôture valide ; clôture refusée si statut incorrect. |
| **Priorité** | **MVP obligatoire (A)**. |

### MF13 — Historique automatique

| Élément | Description |
|---|---|
| **Objectif** | Constituer la mémoire administrative minimale : journal en ajout seul de tous les événements importants. |
| **Acteur principal** | Système (génération automatique). |
| **Acteurs secondaires** | Tous (consultation selon périmètre). |
| **Problème résolu** | P8, P11 (pas d'historique fiable) ; apport central du sujet. |
| **Données d'entrée** | Événement déclenché par MF05-MF12 ; auteur (utilisateur connecté), horodatage, objet, décision, motif. |
| **Traitements** | Création d'une entrée HistoriqueAction en transaction avec le changement de statut (MT06) ; aucune modification ni suppression. |
| **Données de sortie** | Chronologie complète consultable ; base des indicateurs et rapports. |
| **Règles métier** | RM2, RM8 : ajout seul ; correction = nouvelle entrée ; champs : qui, quoi, quand, décision, motif. |
| **Permissions** | Consultation selon matrice livrable 03 ; directrice et futur auditeur : tout. |
| **Écran** | Historique d'un dossier (onglet ou section du détail document). |
| **Traces historique** | Le module EST la trace ; meta-trace pour actions backoffice sensibles. |
| **Critères d'acceptation** | Chaque événement canonique crée exactement une entrée ; entrées non modifiables ; reconstitution complète du parcours possible. |
| **Tests à prévoir** | Historique après chaque action (cas 7 livrable 07) ; transaction atomique (cas 10 livrable 07). |
| **Priorité** | **MVP obligatoire (A)** — C14, cœur du sujet. |

### MF14 — Recherche et consultation d'un document

| Élément | Description |
|---|---|
| **Objectif** | Retrouver rapidement un dossier et consulter son état et son historique. |
| **Acteur principal** | Secrétaire, directrice. |
| **Acteurs secondaires** | Tous (selon périmètre). |
| **Problème résolu** | P2 (documents difficiles à retrouver) ; indicateur I4 (reconstituabilité). |
| **Données d'entrée** | Critères : référence, désignation, provenance, statut, bureau, période. |
| **Traitements** | Requête filtrée ; affichage liste ; accès au détail + historique (MF13). |
| **Données de sortie** | Liste de documents correspondants ; détail complet. |
| **Règles métier** | Filtrage par périmètre du rôle ; recherche par référence exacte ou partielle. |
| **Permissions** | Consulter selon périmètre (matrice section 10). |
| **Écran** | Recherche ; liste des documents ; détail document. |
| **Traces historique** | Consultation sensible (optionnel : log technique, pas obligatoire au MVP). |
| **Critères d'acceptation** | Recherche par référence en moins de 3 secondes ; résultats filtrés par bureau pour un chef ; historique accessible depuis le détail. |
| **Tests à prévoir** | Recherche par référence ; filtrage par statut. |
| **Priorité** | **MVP obligatoire (A)** — démonstration minute 5-6 (livrable 07). |

### MF15 — Tableau de bord

| Élément | Description |
|---|---|
| **Objectif** | Offrir une vue synthétique de l'activité pour le pilotage : dossiers en cours, en attente, bloqués, indicateurs simples. |
| **Acteur principal** | Directrice. |
| **Acteurs secondaires** | Chef de division, chef de bureau (vue réduite à leur périmètre), agent (ses tâches). |
| **Problème résolu** | P10 (contrôle des processus difficile) ; besoin direction (livrable 03). |
| **Données d'entrée** | Données agrégées : comptages par statut, par bureau, indicateurs I1, I4, I6. |
| **Traitements** | Requêtes d'agrégation (jointures Document-Historique-Bureau) ; affichage adapté au rôle. |
| **Données de sortie** | Widgets : dossiers en cours, en attente validation, bloqués ; 3 indicateurs ; liens vers listes filtrées. |
| **Règles métier** | RM10 : agrégation par bureau/processus, jamais classement individuel. |
| **Permissions** | Tous : tableau adapté à leur rôle. Directrice : vue direction complète. |
| **Écran** | Tableau de bord (page d'accueil après login). |
| **Traces historique** | Aucune (module de lecture). |
| **Critères d'acceptation** | Compteurs cohérents avec les données ; chef voit son bureau uniquement ; directrice voit toute la direction. |
| **Tests à prévoir** | Comptage dossiers bloqués ; filtrage par rôle. |
| **Priorité** | **MVP obligatoire (A)** — C15, démonstration minute 6-7. |

### MF16 — Rapports simples

| Élément | Description |
|---|---|
| **Objectif** | Produire une liste de dossiers filtrable par période, bureau et statut pour la direction. |
| **Acteur principal** | Directrice, chef de division. |
| **Acteurs secondaires** | Chef de bureau (son bureau). |
| **Problème résolu** | Besoin de rapports vers le Secrétariat Général (livrable 03) ; preuve de l'exploitation des données créées par SYSTRA. |
| **Données d'entrée** | Période (date début/fin), bureau, statut, type de document. |
| **Traitements** | Requête filtrée ; génération de liste ; lien vers MF20 pour export. |
| **Données de sortie** | Tableau de dossiers (référence, désignation, statut, bureau, dates clés). |
| **Règles métier** | RM10 : rapports agrégés, pas de rapport « performance individuelle ». |
| **Permissions** | Chef de bureau, chef de division, directrice : consulter et générer dans leur périmètre. |
| **Écran** | Rapport simple. |
| **Traces historique** | Génération de rapport (log technique optionnel). |
| **Critères d'acceptation** | Liste filtrée correcte ; au moins 3 colonnes utiles ; export disponible via MF20. |
| **Tests à prévoir** | Filtre par période ; filtre par bureau. |
| **Priorité** | **Utile mais secondaire (B)** — réductible à une liste filtrée sans export dédié si le temps manque. |

### MF17 — Backoffice administrateur

| Élément | Description |
|---|---|
| **Objectif** | Regrouper l'administration technique du système : utilisateurs, rôles, bureaux, paramètres (délai de blocage N). |
| **Acteur principal** | Administrateur système. |
| **Acteurs secondaires** | — |
| **Problème résolu** | Critère C15 (backoffice) ; séparation administration technique / métier. |
| **Données d'entrée** | Données des modules MF02, MF03, MF04 ; paramètre N (jours ouvrés avant blocage auto). |
| **Traitements** | Agrégation des écrans d'administration ; navigation dédiée ; aucun accès aux dossiers métier. |
| **Données de sortie** | Interface d'administration complète. |
| **Règles métier** | Administrateur : comptes et paramètres uniquement ; RM8 pour actions sensibles. |
| **Permissions** | Administrateur : administrer. Autres : aucun accès. |
| **Écran** | Administration utilisateurs ; administration rôles/bureaux ; paramètres système. |
| **Traces historique** | Journal technique des actions admin. |
| **Critères d'acceptation** | Backoffice accessible uniquement à l'admin ; paramètre N modifiable ; aucun dossier visible dans le backoffice. |
| **Tests à prévoir** | Accès admin refusé aux rôles métier ; modification paramètre N. |
| **Priorité** | **MVP obligatoire (A)** — C15. |

### MF18 — Notifications ou alertes simples

| Élément | Description |
|---|---|
| **Objectif** | Alerter les responsables des dossiers bloqués ou en attente de validation, sans e-mail ni SMS. |
| **Acteur principal** | Système. |
| **Acteurs secondaires** | Chefs, directrice (destinataires des alertes sur le tableau de bord). |
| **Problème résolu** | P7 (validations bloquées sans visibilité). |
| **Données d'entrée** | Événements de blocage (MF11), dossiers en attente > seuil, transmissions non confirmées. |
| **Traitements** | Génération d'alertes internes ; affichage sur MF15 (badge ou section « alertes »). |
| **Données de sortie** | Liste d'alertes sur le tableau de bord ; lien vers le dossier concerné. |
| **Règles métier** | Pas de notification externe au MVP ; alertes non nominatives (par dossier, pas par personne). |
| **Permissions** | Consultation selon périmètre du rôle. |
| **Écran** | Section alertes du tableau de bord. |
| **Traces historique** | Aucune entrée métier spécifique (l'alerte renvoie au dossier). |
| **Critères d'acceptation** | Un dossier bloqué apparaît dans les alertes du responsable concerné ; alerte disparaît après traitement. |
| **Tests à prévoir** | Alerte après blocage automatique. |
| **Priorité** | **Utile mais secondaire (B)** — peut être réduit à la liste « dossiers bloqués » du tableau de bord. |

### MF19 — Consommation API externe jours fériés

| Élément | Description |
|---|---|
| **Objectif** | Calculer les délais en jours ouvrés pour la détection automatique des blocages (MF11). |
| **Acteur principal** | Système (service métier). |
| **Acteurs secondaires** | Administrateur (visualisation du cache). |
| **Problème résolu** | Réalisme du calcul de délai (week-ends et jours fériés RDC) ; critère C8 (consommation d'API). |
| **Données d'entrée** | Pays (CD), année ; date du dernier mouvement du document ; paramètre N. |
| **Traitements** | Appel API Nager.Date ; cache local des jours fériés de l'année ; calcul jours ouvrés écoulés ; repli sur cache si API injoignable. |
| **Données de sortie** | Nombre de jours ouvrés ; déclenchement blocage si ≥ N. |
| **Règles métier** | RM9 ; cache obligatoire pour la démonstration hors ligne. |
| **Permissions** | Système uniquement ; démonstration visible par l'administrateur ou dans la doc technique. |
| **Écran** | Aucun écran dédié ; preuve via log, test ou page technique minimale. |
| **Traces historique** | Appels API logués (journal technique). |
| **Critères d'acceptation** | Appel Nager.Date fonctionne ; week-end exclu ; jour férié exclu ; repli cache si API down. |
| **Tests à prévoir** | Calcul jours ouvrés avec mock API (cas 9 livrable 07). |
| **Priorité** | **MVP obligatoire (A)** — C8, D-E. |

### MF20 — Export ou impression simple d'un rapport

| Élément | Description |
|---|---|
| **Objectif** | Permettre d'exporter la liste de dossiers générée par MF16 (CSV ou PDF simple). |
| **Acteur principal** | Directrice, chef de division. |
| **Acteurs secondaires** | Chef de bureau. |
| **Problème résolu** | Remontée d'information vers le Secrétariat Général ; preuve d'exploitation des données. |
| **Données d'entrée** | Résultat du rapport MF16 (filtres appliqués). |
| **Traitements** | Génération fichier CSV (prioritaire) ou PDF minimal ; téléchargement. |
| **Données de sortie** | Fichier exporté. |
| **Règles métier** | Export respecte les mêmes filtres de périmètre que MF16 ; pas de données hors périmètre du rôle. |
| **Permissions** | Mêmes que MF16. |
| **Écran** | Bouton « Exporter » sur l'écran rapport. |
| **Traces historique** | Log technique optionnel. |
| **Critères d'acceptation** | CSV téléchargeable avec les colonnes du rapport ; contenu cohérent avec l'écran. |
| **Tests à prévoir** | Export CSV non vide ; périmètre respecté. |
| **Priorité** | **Utile mais secondaire (B)** — sacrifiable si le temps manque (MF16 liste à l'écran suffit pour la démo). |

## 7. Modules techniques obligatoires

| Code | Module | Critère(s) L4 | Priorité |
|---|---|---|---|
| MT01 | Base de données PostgreSQL | C1, C16 | A |
| MT02 | Architecture MVC Laravel | C2, C6, C9 | A |
| MT03 | API RESTful interne | C8 (création) | A |
| MT04 | Authentification JWT | C3, C8 | A |
| MT05 | Responsive design Bootstrap | C5 | A |
| MT06 | Transactions et intégrité des données | C14 | A |
| MT07 | Tests unitaires PHPUnit | C11 | A |
| MT08 | Docker et docker-compose | C12 | A |
| MT09 | GitHub et gestion de version | C10 | A |
| MT10 | Déploiement de démonstration en ligne | C4 | A |
| MT11 | Sauvegarde ou script d'initialisation | C13 | A |
| MT12 | Documentation technique minimale | Transversal (défense) | B |

## 8. Détail des modules techniques

| Code | Rôle dans le projet | Critère L4 | Preuve attendue le jour de la défense | Risque si absent | Priorité |
|---|---|---|---|---|---|
| **MT01** | Stockage relationnel normalisé (~10 tables), CRUD, requêtes SQL, jointures pour historique et rapports | C1, C16 | Schéma en annexe mémoire ; requête de reconstitution d'un parcours montrée ; données persistantes après redémarrage Docker | Pas de conformité BD ; mémoire incomplet | **A** — semaine 1 |
| **MT02** | Séparation Modèle (Eloquent) / Vue (Blade) / Contrôleur ; services métier en POO | C2, C6, C9 | Arborescence du projet expliquée ; un contrôleur et un modèle commentés à l'oral | Architecture non démontrable | **A** — semaine 1 |
| **MT03** | Endpoints REST en lecture : `GET /api/documents`, `GET /api/documents/{id}/historique`, authentification requise | C8 | Appel Postman ou navigateur avec JWT ; réponse JSON affichée | Critère C8 non satisfait (moitié) | **A** — après MF13 |
| **MT04** | JWT émis à la connexion ; middleware sur routes API ; sessions web pour l'interface | C3, C8 | Login + token affiché ; requête API sans token refusée | API et auth non conformes | **A** — semaine 2 |
| **MT05** | Grille Bootstrap 5 ; formulaires et tableaux responsives ; test sur smartphone ou outil responsive | C5 | Redimensionnement navigateur ou capture mobile pendant la démo | Critère responsive non prouvé | **A** — continu |
| **MT06** | Transaction DB : changement statut + insertion historique = une opération atomique ; rollback si échec | C14 | Test unitaire transaction ; explication à l'oral ; requête JOIN parcours | Intégrité historique compromise | **A** — avec MF07/MF13 |
| **MT07** | Suite PHPUnit : ≥ 8 cas métier (section 16 livrable 07 + compléments phase 8) | C11 | `phpunit` exécuté en direct ou capture récente ; tous les tests verts | Critère tests non satisfait | **A** — continu dès semaine 3 |
| **MT08** | `docker-compose.yml` : service app (PHP/Laravel) + service PostgreSQL ; volumes pour persistance | C12 | `docker-compose up` en direct ou vidéo ; application accessible en local | Environnement non reproductible | **A** — jour 1 |
| **MT09** | Dépôt GitHub public ou privé (accès jury) ; historique de commits datés | C10 | URL GitHub ouverte ; commits visibles | Critère versioning non satisfait | **A** — jour 1 |
| **MT10** | Instance hébergée (PHP compatible) ; même version que le dépôt ; URL stable | C4 | URL en ligne fonctionnelle ; login depuis l'instance distante | Projet « non déployé » | **A** — dès login OK |
| **MT11** | Script de sauvegarde DB (`pg_dump` planifié ou commande artisan) + seeder de données de démo (3 bureaux, 8 utilisateurs, ~20 dossiers) | C13 | Commande de sauvegarde montrée ; scheduler listé ; données de démo rechargées | Automatisation et démo pauvres | **A** — avec MT08 |
| **MT12** | README : prérequis, installation Docker, variables d'environnement, lancement tests, URL démo | Transversal | README dans le dépôt GitHub ; 1 page suffit | Jury ne peut pas reproduire ; questions pièges | **B** — avant soutenance |

## 9. Correspondance modules / critères L4

| Critère L4 | Module(s) qui couvrent le critère | Preuve attendue | Niveau de risque | Comment réduire le risque |
|---|---|---|---|---|
| C1 — BD relationnelle | MT01, MF05, MF06, MF13 | Schéma + CRUD document + requête JOIN historique | Moyen | Modéliser tôt (phase 9) ; ne pas coder sans MLD |
| C2 — Langage backend | MT02 | Arborescence Laravel ; code PHP visible | Faible | Stack actée (D-C) |
| C3 — Authentification | MF01, MT04 | Login live ; mot de passe haché expliqué | Faible | Utiliser l'auth Laravel native |
| C4 — Déploiement Internet | MT10, MT08 | URL en ligne + docker local | **Élevé** | Déployer dès que le login fonctionne ; ne pas attendre la fin |
| C5 — Responsive | MT05 | Redimensionnement ou mobile en démo | Faible | Bootstrap dès le premier écran |
| C6 — MVC | MT02 | Séparation M/V/C montrée | Faible | Respecter les conventions Laravel |
| C7 — Rôles/permissions | MF02, MF03, MF10 | Démo agent vs chef vs directrice | Moyen | Implémenter la matrice section 10 tôt |
| C8 — API REST (création + consommation) | MT03, MT04, MF19 | Appel API JSON + appel Nager.Date | **Élevé** | Prévoir les deux preuves dans le scénario de démo |
| C9 — POO | MT02, MF07 | Classes métier et services | Faible | Extraire la logique des contrôleurs |
| C10 — Git distant | MT09 | URL GitHub + historique commits | Faible | Dépôt créé jour 1 |
| C11 — Tests unitaires | MT07, tous MF (tests métier) | PHPUnit vert en direct | **Élevé** | Écrire un test par règle RM critique |
| C12 — Docker | MT08 | docker-compose up | Moyen | Valider l'environnement avant de coder les écrans |
| C13 — Automatisation | MT11, MF11, MF19 | Scheduler blocages + script sauvegarde | Moyen | Une commande artisan planifiée suffit |
| C14 — Transactions/jointures | MT06, MF07, MF13 | Test transaction + requête parcours | Moyen | Une seule fonction de changement de statut |
| C15 — Backoffice | MF17, MF15, MF02-MF04 | Écran admin + tableau de bord direction | Faible | Séparer clairement admin et métier |
| C16 — PostgreSQL | MT01 | Type de SGBD affiché dans la config | Faible | Décision D-C actée |

## 10. Correspondance modules / acteurs

Légende : **C** = créer · **L** = consulter · **M** = modifier · **V** = valider · **A** = administrer · **—** = aucun accès

| Module | Secrétaire | Agent | Chef bureau | Chef division | Secr. directrice | Directrice | Administrateur | Auditeur* |
|---|---|---|---|---|---|---|---|---|
| MF01 Authentification | L | L | L | L | L | L | L | L |
| MF02 Utilisateurs | — | — | — | — | — | — | C,L,M,A | — |
| MF03 Rôles/permissions | — | — | — | — | — | — | A | — |
| MF04 Bureaux | — | — | L | L | — | L | C,L,M,A | — |
| MF05 Documents | C,L | L | C,L | L | C,L | L | — | L |
| MF06 Tâches | — | L | C,M | C,M | — | C,M | — | L |
| MF07 Statuts | L | L | L,M | L,M | L | L,M | — | L |
| MF08 Traitement | L,M | C,M | L,M | — | L,M | — | — | L |
| MF09 Transmission | C,M | C,M | C,M | C,M | C,M | C,M | — | L |
| MF10 Validation | — | — | V | V | — | V | — | L |
| MF11 Blocage | C,M | C,M | C,M | C,M | C,M | C,M | — | L |
| MF12 Clôture | C,M | — | C,M | — | C,M | C,M | — | L |
| MF13 Historique | L | L | L | L | L | L | — | L |
| MF14 Recherche | L | L | L | L | L | L | — | L |
| MF15 Tableau de bord | L | L | L | L | L | L | — | L |
| MF16 Rapports | — | — | L | L | L | L | — | L |
| MF17 Backoffice | — | — | — | — | — | — | A | — |
| MF18 Alertes | L | L | L | L | L | L | — | L |
| MF19 API jours fériés | — | — | — | — | — | — | L | — |
| MF20 Export | — | — | L | L | L | L | — | L |

\* *Auditeur : rôle futur, lecture seule sur tout le périmètre métier ; non implémenté comme compte distinct au MVP, mais la directrice démontre la consultation globale.*

## 11. Correspondance modules / événements canoniques

| Événement canonique | Module(s) qui déclenchent | Module qui enregistre la trace |
|---|---|---|
| **Réception** | MF05 (création document, statut RECU) | MF13 |
| **Mise en action** | MF05 (passage ENREGISTRE / MIS_EN_ACTION) | MF13 |
| **Affectation** | MF06 | MF13 |
| **Traitement** | MF08 | MF13 |
| **Transmission** | MF09 | MF13 |
| **Validation** | MF10 (décision positive) | MF13 |
| **Rejet** | MF10 (rejet définitif ou retour) | MF13 |
| **Blocage** | MF11 (manuel ou automatique via MF19) | MF13 |
| **Clôture** | MF12 | MF13 |

*Tous les événements passent par MF07 (transition de statut) et MF13 (historique) en transaction (MT06).*

## 12. Priorités de développement

### Priorité A — Indispensable pour la conformité et la démonstration

**Fonctionnels :** MF01 à MF15, MF17, MF19 (17 modules).
**Techniques :** MT01 à MT11 (11 modules).

Sans ces modules, le projet ne respecte pas les critères L4 ou ne peut pas être démontré en 7 minutes.

### Priorité B — Utile mais réalisable après le cœur

**Fonctionnels :** MF16 (rapports), MF18 (alertes — réductible au compteur « bloqués » du tableau de bord), MF20 (export).
**Techniques :** MT12 (documentation README).

À livrer si le temps le permet, après validation du scénario de démonstration complet avec les modules A.

### Priorité C — À garder en perspective si le temps manque

Aucun module du présent livrable n'est en priorité C : les exclusions sont listées en section 15. Si retard majeur, **sacrifier dans l'ordre** : MF20 → MF16 (garder liste filtrée) → MF18 (garder compteur bloqués dans MF15) → MT12 (README minimal de 10 lignes).

## 13. Ordre de construction recommandé

| Étape | Contenu | Modules | Justification |
|---|---|---|---|
| 1 | GitHub + Docker + Laravel + PostgreSQL | MT09, MT08, MT01, MT02 | Jalon ingénierie obligatoire (Décision n°9, RR2) ; environnement reproductible avant tout écran |
| 2 | Authentification | MF01, MT04 | Chaque action ultérieure a un auteur ; critère C3 |
| 3 | Utilisateurs / rôles / bureaux | MF02, MF03, MF04, MF17 | Matrice de permissions opérationnelle avant le métier ; C7 |
| 4 | Documents | MF05 | Objet central ; premier CRUD métier ; C1 |
| 5 | Tâches | MF06 | Double responsabilité ; lien document-tâche |
| 6 | Statuts et transitions | MF07, MT06 | Moteur unique ; toute la suite en dépend |
| 7 | Historique automatique | MF13 | Mémoire minimale ; doit suivre immédiatement les transitions |
| 8 | Traitement + transmission | MF08, MF09 | Enchaînement naturel du circuit de démo |
| 9 | Validation / rejet / retour / blocage | MF10, MF11, MF19, MT11 (scheduler) | Chaîne de validation ; API externe ; automatisation |
| 10 | Clôture | MF12 | Fin du circuit |
| 11 | Recherche + consultation | MF14 | Preuve I4 ; minute 5-6 de la démo |
| 12 | Tableau de bord | MF15, MF18 (si temps) | Pilotage direction ; minute 6-7 |
| 13 | API REST interne | MT03 | Critère C8 (création) ; peut être branchée dès l'étape 7 mais démontrée ici |
| 14 | Tests | MT07 | Continu dès l'étape 6, mais suite complète avant déploiement |
| 15 | Rapports + export | MF16, MF20 | Priorité B |
| 16 | Déploiement en ligne | MT10 | Tôt si possible (après étape 2), finalisé ici |
| 17 | Documentation | MT12 | README avant soutenance |

**Pourquoi cet ordre réduit le risque :** (1) la conformité technique (Git, Docker, tests) n'est pas reportée ; (2) le métier est testable dès l'étape 7 (document + historique = valeur visible) ; (3) les modules complexes (validation, API) s'appuient sur un moteur de statuts déjà testé ; (4) le déploiement en ligne commence tôt pour éviter la panne de dernière minute (C4).

## 14. Critères d'acceptation globaux du MVP

Le MVP est **accepté** lorsque tous les critères suivants sont vérifiés :

1. Un utilisateur peut se connecter avec son rôle et accéder à un tableau de bord adapté.
2. Un document peut être créé avec référence unique auto-générée et type sélectionnable (3 types).
3. Une tâche peut être affectée avec responsable officiel et exécutant réel optionnel.
4. Le statut d'un document change uniquement selon les transitions autorisées (table livrable 04).
5. Chaque action importante (9 événements canoniques) génère une entrée d'historique non modifiable.
6. Un chef de bureau peut valider, rejeter ou retourner pour correction (motif obligatoire si négatif).
7. Un blocage exige un motif ; un blocage automatique se déclenche après N jours ouvrés.
8. L'historique permet de reconstituer le parcours complet d'un dossier en moins d'une minute.
9. Le tableau de bord affiche les dossiers en cours, en attente et bloqués, avec indicateurs agrégés par bureau.
10. L'API REST retourne l'historique d'un dossier authentifié par JWT.
11. L'API Nager.Date est consommée pour le calcul des jours ouvrés (ou le cache de repli est démontré).
12. La suite PHPUnit s'exécute avec tous les tests verts (≥ 8 cas métier).
13. Le projet se lance avec `docker-compose up` en local.
14. Le code source est disponible sur GitHub avec historique de commits.
15. L'application est accessible via une URL en ligne stable.
16. Le backoffice permet de gérer utilisateurs, rôles et bureaux sans accès aux dossiers métier.
17. Le scénario de démonstration de 7 minutes (livrable 07, section 17) est rejouable sans erreur.

## 15. Modules exclus ou reportés

| Exclu / reporté | Raison |
|---|---|
| GED complète, scan, OCR | Décision n°1 et n°9 ; hors traçabilité minimale |
| Signature électronique | Complexité juridique ; validation tracée suffit |
| WhatsApp, e-mail, SMS | MF18 = alertes internes uniquement |
| IA, workflow national, gestion tout le ministère | Hors périmètre mémoire L4 |
| Statistiques avancées, prédictions | MF15 indicateurs simples suffisent |
| Archivage physique (statut ARCHIVE distinct) | Extension de MF12 ; reporté version standard |
| Compte auditeur distinct | Directrice démontre la lecture globale ; auditeur = version future |
| Secrétariat Général comme utilisateur | Acteur externe ; remontée via rapport MF16 |
| Application mobile native | MT05 responsive couvre le besoin |
| Notifications push / e-mail | Reporté version standard |

## 16. Preuves à préparer pour la défense

| # | Preuve | Module(s) | Moment de la démo |
|---|---|---|---|
| P1 | Login réussi (secrétaire puis directrice) | MF01 | 0-1 min |
| P2 | Création document + référence auto | MF05 | 1-2 min |
| P3 | Affectation avec exécutant réel différent | MF06 | 1-2 min |
| P4 | Traitement + transmission + confirmation | MF08, MF09 | 2-4 min |
| P5 | Retour avec motif puis re-validation | MF10 | 3-5 min |
| P6 | Historique complet du dossier | MF13, MF14 | 5-6 min |
| P7 | Tableau de bord + dossiers bloqués | MF15, MF11 | 6-7 min |
| P8 | Backoffice admin (changement paramètre N) | MF17 | Hors chronomètre |
| P9 | Appel API REST (JSON historique) | MT03, MT04 | Hors chronomètre |
| P10 | Appel ou cache Nager.Date | MF19 | Hors chronomètre |
| P11 | `phpunit` tous verts | MT07 | Hors chronomètre |
| P12 | URL GitHub + commits | MT09 | Hors chronomètre |
| P13 | URL instance en ligne | MT10 | Introduction |
| P14 | `docker-compose up` (local) | MT08 | Si demandé par le jury |

## 17. Risques de réalisation

| # | Risque | Gravité |
|---|---|---|
| RR1 | 20 modules fonctionnels = charge cognitive élevée pour un étudiant seul | Sérieuse |
| RR2 | Duplication de logique si MF07/MF13 ne sont pas centralisés | Sérieuse |
| RR3 | Matrice d'acteurs (section 10) complexe à implémenter correctement | Moyenne |
| RR4 | API externe + API interne + interface web = triple surface | Moyenne |
| RR5 | Tests et déploiement sacrifiés sous la pression des écrans | Sérieuse |
| RR6 | Documentation (MT12) oubliée | Mineure |

## 18. Réponses réalistes aux risques

| Risque | Réponse |
|---|---|
| RR1 | Les modules MF08-MF12 partagent la même mécanique ; seuls MF05, MF06, MF07, MF13 sont réellement distincts ; MF16-MF20 sont priorité B |
| RR2 | Service unique `TransitionService` (changement statut + historique en transaction) ; interdiction de changer un statut ailleurs dans le code |
| RR3 | Implémenter d'abord 3 rôles (secrétaire, agent, chef de bureau) pour le cœur ; ajouter division et directrice à l'étape 9 |
| RR4 | API interne en lecture seule, 2-3 endpoints ; Nager.Date appelée par un seul service ; démonstration API hors chronomètre principal |
| RR5 | Jalon : tests verts et URL en ligne avant l'étape 12 (tableau de bord) ; MT07 en continu dès l'étape 6 |
| RR6 | README minimal (10 lignes + commandes Docker) suffit ; rédiger à l'étape 1 et compléter à l'étape 17 |

## 19. Critique du rapporteur universitaire

*Consultation virtuelle de l'agent 12.*

1. **Nombre de modules :** 20 fonctionnels + 12 techniques paraissent nombreux, mais **15 modules métier sont des variantes d'une même mécanique** (événement → transition → historique). Le rapporteur accepte à condition que la priorité B soit sacrifiable sans invalider le sujet.
2. **Faisabilité :** Réaliste pour un étudiant seul sur 8 à 12 semaines si l'ordre de construction (section 13) est respecté et si les rôles division/directrice sont ajoutés progressivement (RR3).
3. **Couverture L4 :** Complète ; chaque critère a au moins un module et une preuve (section 16). Vigilance sur C4, C8 et C11 (risque élevé).
4. **Vérifiabilité le jour J :** Bonne si la liste des preuves P1-P14 est préparée comme checklist ; chaque preuve doit être reproductible en moins de 30 secondes.
5. **Centrage traçabilité :** Le livrable reste centré sur la mémoire administrative minimale (MF13) et la reconstitution de parcours (MF14), pas sur la gestion de tâches générique. Le vocabulaire « document », « dossier », « événement », « historique » est cohérent avec le glossaire.
6. **Clarté pour le jury :** Éviter le jargon technique dans les écrans (libellés en français administratif : « Transmettre », « Retourner pour correction », « Motif »). Le jury L4 appréciera la démonstration du parcours plus que la liste des modules.

**Verdict : accepté** — à condition de traiter MF16, MF18, MF20 et MT12 en priorité B et de ne pas ajouter de module sans Décision n°11+.

## 20. Consensus des agents

- **Modules obligatoires (A) :** MF01-MF15, MF17, MF19 ; MT01-MT11.
- **Modules secondaires (B) :** MF16, MF18, MF20 ; MT12.
- **Modules exclus :** section 15 (GED, scan, WhatsApp, IA, etc.).
- **Ordre de développement :** section 13 (17 étapes), avec jalon ingénierie jour 1 et déploiement en ligne dès le login.
- **Preuves défense :** checklist P1-P14 (section 16).
- **Risques à surveiller :** centralisation MF07/MF13 (RR2), critères C4/C8/C11, surcharge RR1.

## 21. Décision recommandée

Adopter l'**option 3** : distinguer modules obligatoires (A), secondaires (B) et exclus, en détaillant les 20 modules fonctionnels et 12 modules techniques comme spécification directe du codage. Retenir le **service unique de transition + historique** comme pattern d'implémentation. Ne pas coder avant la phase 9 (données minimales) au minimum, idéalement après la phase 13 (modélisation). Enregistrer cette décision comme **Décision n°10** dans `JOURNAL_DECISIONS.md`.

## 22. Prochaine phase recommandée

**Phase 9 — Données minimales** (`09_DONNEES_MINIMALES.md`, agents 06 et 04) : produire le dictionnaire des données par entité (section 11 du livrable 07, enrichi par les modules MF01-MF20), les attributs, types, contraintes, clés et relations — base du MCD/MLD. Enchaîner ensuite sur la **phase 13 — Modélisation** (diagrammes cas d'utilisation, états, classes, MCD/MLD) avant d'ouvrir le dépôt GitHub et de coder.

Critère de fin de phase 8 (orchestrateur) : chaque module MF et MT est décrit avec entrées/sorties, règles, tests et priorité ; tableaux critères/acteurs/événements produits ; ordre de construction et critères d'acceptation globaux actés — **atteint**.
