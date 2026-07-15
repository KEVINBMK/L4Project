# Notes sur les images et captures — Mémoire SYSTRA

> Guide pratique pour produire les 28 images attendues par la version provisoire du mémoire.
> À lire avec `LISTE_IMAGES_A_INSERER.md` (tableau détaillé, formats, priorités).

## 1. Images que Kevin doit encore produire lui-même

### 1.1. Photos de terrain (à prendre à la DANTIC)

- **Registre ou cahier du secrétariat** (Figures 1 et A1) : photographier une double page représentative, avec l'accord du service.
- **Post-it administratif** (Figure 2) : photographier un post-it type sur un dossier (instruction courte : « à corriger », « voir chef », « urgent »).
- **Document administratif en circulation** (Figure 3) : photographier un document ordinaire (note, bordereau), de préférence avec son accusé de réception.

Conseils : lumière naturelle, cadrage droit, texte lisible ; demander l'autorisation avant toute photo ; ne jamais photographier un document confidentiel.

### 1.2. Schémas à dessiner (sans besoin du terrain)

- **Schéma du problème actuel** (Figure 4) : supports dispersés (papier, cahier, post-it, WhatsApp, appels, fichiers locaux) autour d'un circuit sans mémoire — réalisable dès maintenant avec draw.io ou PowerPoint.
- **Schéma AS-IS / TO-BE** (Figure 5) : deux colonnes, le même circuit avant (10 ruptures RU1-RU10) et après (traces à chaque étape) — contenu prêt dans le livrable `04_CIRCUITS_ADMINISTRATIFS.md`.
- **Cycles de vie et statuts** (Figure 12) : deux chaînes d'états (document : 13 statuts ; tâche : 9 statuts) — contenu prêt dans le livrable 04, sections 12-13.

## 2. Figures générables directement à partir des diagrammes existants

Les sources texte sont **prêtes à copier** dans le livrable `13_MODELISATION.md` :

| Figure | Source | Outil de rendu |
|---|---|---|
| Figure 6 — Cas d'utilisation | Livrable 13, section 15 (code Mermaid) | mermaid.live → export PNG |
| Figure 7 — Activité | Livrable 13, section 16 (code Mermaid) | mermaid.live → export PNG |
| Figure 10 — Classes | Livrable 13, section 17 (code Mermaid) | mermaid.live → export PNG |
| Figure 11 — Séquence | Livrable 13, section 18 (code Mermaid) | mermaid.live → export PNG |
| Figure 9 — MLD | Livrable 13, section 19 (code dbdiagram) | dbdiagram.io → export PNG |
| Figure 8 — MCD | Livrable 13, sections 4-5 (entités + associations) | Looping, JMerise ou draw.io (à dessiner à partir des tableaux) |

Procédure : coller le code dans l'outil, ajuster la disposition, exporter en PNG haute résolution (largeur ≥ 1600 px), insérer dans le document à l'emplacement réservé.

Remarque : pour le corps du mémoire, produire une version **simplifiée** du MCD (8 entités cœur : Utilisateur, Rôle, Bureau, TypeDocument, Document, Tâche, Validation, HistoriqueAction) ; le MCD complet à 15 entités va en annexe.

## 3. Captures du prototype (à produire pendant/après le développement)

Toutes les figures 13 à 26 dépendent de la réalisation du prototype. Recommandations :

1. **Charger d'abord le jeu de données de démonstration** (livrable 09, section 24 : 4 bureaux, 7 utilisateurs + admin, 5 documents à stades variés, 8 tâches, ~30 entrées d'historique) — des écrans vides ne prouvent rien.
2. Prendre les captures **dans l'ordre du scénario de démonstration** (livrable 07, section 17) : ainsi les captures racontent la même histoire que la défense.
3. Fenêtre de navigateur propre (pas d'onglets personnels), langue française de l'interface, zoom 100 %.
4. Pour la Figure 26 (déploiement), la **barre d'adresse avec l'URL en ligne doit être visible**.

## 4. Images pouvant être anonymisées

- Registre/cahier (Figures 1, A1) : flouter ou masquer les noms de personnes, numéros de téléphone et objets sensibles ; conserver les colonnes (date, numéro, désignation, destination) qui prouvent la structure.
- Post-it (Figure 2) : masquer les noms ; garder l'instruction.
- Document administratif (Figure 3) : masquer noms, signatures, cachets nominatifs ; en cas d'impossibilité, reconstituer un fac-similé neutre et l'indiquer en source (« fac-similé reconstitué par l'auteur »).
- Captures du prototype : utiliser uniquement les comptes fictifs du jeu de démonstration (jamais de vrais noms d'agents de la DANTIC).

## 5. Preuves techniques indispensables pour la défense

Par ordre d'importance (elles couvrent les critères L4 les plus scrutés) :

1. **Historique complet d'un dossier** (Figure 19) — la preuve que le problème central est résolu ; à montrer aussi en direct.
2. **Application en ligne** (Figure 26) — critère déploiement (C4) ; l'URL doit être active le jour de la défense.
3. **Tests PHPUnit verts** (Figure 25) — critère C11 ; prévoir aussi l'exécution en direct.
4. **Dépôt GitHub avec commits datés** (Figure 24) — critère C10 ; prouve la progression réelle du travail.
5. **docker-compose up** (Figure 23) — critère C12.
6. **Appel API** (Figure A2) : réponse JSON de l'API interne avec JWT **et** appel Nager.Date (ou son cache) — critère C8, le plus fragile ; les deux faces (création + consommation) doivent être prouvées.
7. **Backoffice** (Figure 21) — critère C15.
8. **Affectation avec exécutant réel différent** (Figure 17) — l'originalité du sujet (double responsabilité).

## 6. Ce qui reste à compléter dans le texte du mémoire (rappel)

Indépendamment des images, la version provisoire contient des mentions « à compléter » :

- page de garde : université, faculté, noms (étudiant, directeur, encadreur) ;
- dédicace et remerciements à personnaliser ;
- données chiffrées de la baseline terrain (section II.2.2) — après la campagne de collecte ;
- période exacte des observations (section 0.8) ;
- calendrier effectif de réalisation et difficultés rencontrées (section III.2) ;
- résultats observés : tests exécutés, mesures sur le jeu de démonstration (section III.6) ;
- bibliographie : éditions exactes, références e-gouvernement/contrôle interne, normes de citation de l'université.

## 7. Régénérer le PDF après modification

Le PDF est produit à partir du fichier Markdown via le script fourni :

1. modifier `MEMOIRE_SYSTRA_PROVISOIRE.md` ;
2. exécuter `python build_pdf.py` (produit le HTML) ;
3. imprimer le HTML en PDF via Edge (commande utilisée par le projet) ou par « Imprimer → Enregistrer en PDF » depuis le navigateur.

Les images pourront être insérées soit directement dans le Markdown (`![...](chemin.png)`) à la place des blocs réservés, soit dans un traitement de texte (Word) si Kevin préfère finaliser la mise en page manuellement.
