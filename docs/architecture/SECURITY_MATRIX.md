# Matrice de sécurité SYSTRA

| Fonction | Secrétaire | Agent | Chef bureau | Chef division | Directrice | Admin | Auditeur |
|---|---:|---:|---:|---:|---:|---:|---:|
| Enregistrer un document | Oui | Non | Non | Non | Non | Non | Non |
| Affecter une tâche | Non | Non | Oui | Oui | Oui | Non | Non |
| Traiter une tâche | Non | Oui* | Oui* | Non | Oui | Non | Non |
| Valider niveau 1 | Non | Non | Oui | Non | Non | Non | Non |
| Valider niveau 2 | Non | Non | Non | Oui | Non | Non | Non |
| Valider niveau 3 | Non | Non | Non | Non | Oui | Non | Non |
| Retourner / rejeter | Non | Non | Oui | Oui | Oui | Non | Non |
| Clôturer | Oui | Non | Oui | Non | Oui | Non | Non |
| Consulter l’historique | Oui | Oui | Oui | Oui | Oui | Non | Oui |
| Gérer utilisateurs et bureaux | Non | Non | Non | Non | Non | Oui | Non |

`*` uniquement pour le responsable officiel, l’exécutant réel ou la directrice.

## Principes

- refus par défaut ;
- administrateur technique sans décision métier ;
- comptes désactivés interdits de connexion ;
- CSRF sur formulaires et mutations ;
- mots de passe hachés ;
- historique append-only ;
- API métier protégée par la session Symfony dans le MVP.
