# Workflow du document SYSTRA

## Statuts

`ENREGISTRE → MIS_EN_ACTION → AFFECTE → EN_TRAITEMENT → TRANSMIS → EN_ATTENTE_VALIDATION → VALIDE → CLOTURE → ARCHIVE`

Branches possibles :

- `EN_ATTENTE_VALIDATION → RETOURNE_CORRECTION → EN_TRAITEMENT` ;
- `EN_ATTENTE_VALIDATION → REJETE → CLOTURE` ;
- tout statut actif autorisé → `BLOQUE` → reprise vers le statut adapté.

## Validation hiérarchique

1. Chef de bureau ;
2. Chef de division ;
3. Directrice.

Le statut macro reste `EN_ATTENTE_VALIDATION` pendant les validations intermédiaires. Le champ `niveauValidation` mémorise le dernier niveau accepté.

## Règles

- motifs obligatoires pour retour, rejet et blocage ;
- toutes les transitions passent par `DocumentTransitionService` ;
- transition, validation, historique et notification sont regroupés dans une transaction ;
- la tâche est synchronisée avec l’état du document ;
- une transition interdite ne produit aucune trace.
