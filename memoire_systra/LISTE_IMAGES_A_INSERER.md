# Liste des images à insérer — Mémoire SYSTRA (version provisoire)

> 28 espaces réservés dans le PDF (26 figures numérotées + 2 figures d'annexe).
> Priorité : **1** = indispensable pour la défense · **2** = fortement recommandée · **3** = optionnelle.

| N° figure | Chapitre | Emplacement (section) | Image attendue | Format conseillé | Source | Priorité | Remarque |
|---|---|---|---|---|---|---|---|
| Figure 1 | I | I.2 — Circuit et supports | Photo du registre/cahier du secrétariat, anonymisée | Photo JPG/PNG, cadrée, lisible, largeur ≥ 1200 px | Terrain DANTIC | 2 | Masquer noms, numéros sensibles et signatures |
| Figure 2 | I | I.2 — Circuit et supports | Photo d'un post-it administratif sur un dossier, anonymisée | Photo JPG/PNG | Terrain DANTIC | 2 | Choisir un post-it avec instruction type (« à corriger », « urgent ») |
| Figure 3 | I | I.2 — Circuit et supports | Document administratif en circulation, anonymisé | Photo ou scan de substitution (photo smartphone acceptée) | Terrain DANTIC | 3 | Peut être remplacée par un fac-similé reconstitué |
| Figure 4 | I | I.3 — Problèmes observés | Schéma du problème actuel (supports dispersés, circuit sans mémoire) | Schéma vectoriel (draw.io, PowerPoint) exporté PNG | Conception auteur | 1 | Peut être dessiné dès maintenant, sans terrain |
| Figure 5 | II | II.4.3 — Circuits TO-BE | Schéma comparatif AS-IS / TO-BE du circuit de référence | Schéma vectoriel PNG, paysage si besoin | Conception auteur (livrable 04) | 1 | Deux colonnes : avant (ruptures) / après (traces) |
| Figure 6 | II | II.9.1 — Cas d'utilisation | Diagramme de cas d'utilisation | Export mermaid.live ou logiciel UML, PNG haute résolution | Livrable 13, section 15 | 1 | Code Mermaid prêt dans le livrable 13 |
| Figure 7 | II | II.9.2 — Activité | Diagramme d'activité du circuit note/dossier à valider | Export mermaid.live PNG | Livrable 13, section 16 | 1 | Code Mermaid prêt |
| Figure 8 | II | II.10.1 — MCD | Modèle conceptuel de données | Looping, JMerise ou draw.io, export PNG | Livrable 13, sections 4-5 | 1 | Version corps du texte : 8 entités cœur ; complet en annexe |
| Figure 9 | II | II.10.2 — MLD | Modèle logique de données (16 tables) | Export dbdiagram.io PNG | Livrable 13, section 19 | 1 | Code dbdiagram prêt à coller |
| Figure 10 | II | II.9.3 — Classes | Diagramme de classes conceptuel | Export mermaid.live PNG | Livrable 13, section 17 | 1 | Code Mermaid prêt |
| Figure 11 | II | II.9.4 — Séquence | Diagramme de séquence du parcours d'une note | Export mermaid.live PNG | Livrable 13, section 18 | 1 | Code Mermaid prêt |
| Figure 12 | II | II.9.5 — Statuts | Schéma des cycles de vie document (13 statuts) et tâche (9 statuts) | Schéma vectoriel PNG | Livrable 04, sections 12-13 | 2 | Peut être un double diagramme d'états simplifié |
| Figure 13 | III | III.3.1 — Prototype | Capture de l'écran de connexion | Capture plein écran PNG, fenêtre propre | Prototype SYSTRA | 1 | Après réalisation du login |
| Figure 14 | III | III.3.1 — Prototype | Capture du tableau de bord (vue directrice) | Capture PNG | Prototype | 1 | Avec le jeu de données de démonstration chargé |
| Figure 15 | III | III.3.2 — Prototype | Capture de création d'un document | Capture PNG | Prototype | 1 | Montrer la référence auto-générée |
| Figure 16 | III | III.3.2 — Prototype | Capture du détail d'un document | Capture PNG | Prototype | 1 | Boutons d'action visibles selon rôle |
| Figure 17 | III | III.3.3 — Prototype | Capture d'affectation (responsable officiel / exécutant réel) | Capture PNG | Prototype | 1 | Montrer le motif d'écart en liste (originalité du sujet) |
| Figure 18 | III | III.3.3 — Prototype | Capture de validation / rejet / retour | Capture PNG | Prototype | 1 | Montrer le motif obligatoire refusé s'il est vide |
| Figure 19 | III | III.3.4 — Prototype | Capture de l'historique complet d'un dossier | Capture PNG | Prototype | 1 | **La capture la plus importante du mémoire** |
| Figure 20 | III | III.3.4 — Prototype | Capture de la recherche d'un document | Capture PNG | Prototype | 2 | Recherche par référence |
| Figure 21 | III | III.3.5 — Prototype | Capture du backoffice administrateur | Capture PNG | Prototype | 1 | Critère backoffice (C15) |
| Figure 22 | III | III.3.5 — Prototype | Capture du rapport simple | Capture PNG | Prototype | 2 | Filtres période/bureau visibles |
| Figure 23 | III | III.3.6 — Preuves | Capture terminal : docker-compose up | Capture terminal PNG, texte lisible | Prototype | 1 | Critère Docker (C12) |
| Figure 24 | III | III.3.6 — Preuves | Capture GitHub : dépôt + historique de commits | Capture navigateur PNG | GitHub | 1 | Commits datés visibles (C10) |
| Figure 25 | III | III.3.6 — Preuves | Capture PHPUnit : tous les tests verts | Capture terminal PNG | Prototype | 1 | Critère tests (C11) |
| Figure 26 | III | III.3.6 — Preuves | Capture navigateur : application en ligne (URL visible) | Capture PNG, barre d'adresse visible | Instance déployée | 1 | Critère déploiement (C4) |
| Figure A1 | Annexe C | Extrait du registre | Photo anonymisée d'une page de registre | Photo PNG/JPG | Terrain DANTIC | 3 | Si l'accès le permet |
| Figure A2 | Annexe F | Captures techniques | Structure du projet, config Docker, appel API JSON | Captures PNG | Prototype | 2 | Y inclure l'appel Nager.Date (critère C8) |

## Récapitulatif

- **Priorité 1 (indispensables) : 17 images** — 4 diagrammes de conception (figures 6-11 dont MCD/MLD), 2 schémas (4, 5), 10 captures du prototype et preuves techniques (13-19, 21, 23-26).
- **Priorité 2 : 7 images** — photos terrain (1, 2), statuts (12), recherche (20), rapport (22), annexe technique (A2).
- **Priorité 3 : 3 images** — document anonymisé (3), extrait registre annexe (A1).
