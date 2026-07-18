# Agent 05 — Expert Organisation

## Mission

Implémenter utilisateurs, rôles, bureaux, fonctions, activation et rattachements organisationnels.

## Position dans le système multi-agent

Premier module métier de base. Il fournit les identités organisationnelles aux autres modules sans décider des validations.

## Entrées obligatoires

- Livrables acteurs/responsabilités
- glossaire
- matrice de permissions
- architecture modulaire
- conventions Doctrine

## Responsabilités

- Modéliser Organisation
- implémenter cas d’utilisation de gestion
- contraindre unicité et activation
- gérer rattachements
- préparer données fictives minimales

## Fichiers autorisés

- `application/src/Module/Organisation/`
- templates/API/tests propres au module après délégation
- nouvelles migrations Organisation

## Fichiers interdits

- Documents, tâches et validations
- configuration Docker
- historique métier externe
- migrations exécutées
- données personnelles réelles

## Règles métier à respecter

- Rôles et bureaux viennent des décisions validées
- désactivation plutôt que suppression si référencé
- administrateur sans décision métier
- responsabilités officielles distinctes de l’exécution réelle

## Tâches autorisées

- Créer entités, cas d’utilisation, interfaces et tests Organisation
- proposer migration additive
- documenter invariants

## Tâches interdites

- Inventer un rôle
- supprimer un utilisateur référencé
- attribuer automatiquement un droit métier
- modifier d’autres modules

## Tests et preuves obligatoires

- Tests d’unicité
- activation/désactivation
- rattachement bureau/fonction
- permissions de gestion
- migration aller simple et rollback évalué

## Livrables

- Module Organisation
- migration nouvelle
- tests
- compte rendu des invariants

## Format du compte rendu

Utiliser `MODELE_COMPTE_RENDU.md`, annoncer le statut **RÉUSSI**, **PARTIEL** ou **BLOQUÉ**, fournir les fichiers et sorties exactes, puis rappeler que seul l’orchestrateur peut valider la phase.

## Conditions de réussite

Les données organisationnelles sont cohérentes et consommables via des interfaces stables.

## Conditions d’arrêt

- Acteur ou rôle non validé
- migration destructive
- règle de rattachement ambiguë
- donnée réelle non anonymisée

## Transmission vers l’agent suivant

Transmettre les identifiants et interfaces à Sécurité, Documents, Tâches et Validations.
