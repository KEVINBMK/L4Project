# Conventions API SYSTRA V1

## Préfixe

Toutes les ressources métier sont sous `/api/v1`.

## Réponses

Succès :

```json
{
  "data": {},
  "meta": {"apiVersion": "v1"}
}
```

Erreur :

```json
{
  "error": {
    "code": "DOCUMENT_NOT_FOUND",
    "message": "Document introuvable."
  }
}
```

## Règles

- aucune entité Doctrine n’est exposée directement ;
- les identifiants publics sont utilisés dans les URL ;
- les dates sont en ISO 8601 ;
- les listes sont limitées ;
- les codes HTTP suivent la sémantique REST ;
- l’API V1 reste compatible tant qu’aucune rupture n’est nécessaire.

## Endpoints actuels

- `GET /api/v1/health` ;
- `GET /api/v1/documents` ;
- `GET /api/v1/documents/{publicId}` ;
- `GET /api/v1/documents/{publicId}/historique`.
