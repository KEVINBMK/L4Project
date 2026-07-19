# Livraison finale — SYSTRA

## Projet

**SYSTRA — Système de traçabilité administrative**  
Projet tutoré L4 de **BITUBISHA MBEMBA KEVIN**.

L’application couvre le suivi minimal des documents papier, des tâches, des validations, des retours, des blocages et des responsabilités au sein de la DANTIC du Ministère du Plan à Kinshasa.

## Contenu principal

- `application/` : application Symfony 7.4 ;
- `agents/` : agents de réflexion et d’implémentation ;
- `docs/architecture/` : décisions d’architecture, sécurité, API et workflow ;
- `docs/implementation/` : rapports, preuves et scénario de démonstration ;
- `memoire_systra/` : mémoire, sources et diagrammes ;
- `livrables_reflexion/` : cadrage métier et décisions du MVP.

## Installation

```bash
cd application
cp .env.example .env.local
```

Remplacer toutes les valeurs `change_me...` dans `.env.local`, puis lancer :

```bash
docker compose config
docker compose up -d --build
docker compose exec -T app php bin/console doctrine:migrations:migrate --no-interaction
docker compose exec -T app php bin/phpunit
```

Ouvrir `http://localhost:8080`.

## Comptes fictifs de démonstration

| Profil | Adresse | Mot de passe |
|---|---|---|
| Administrateur | `admin@systra.local` | `Admin123!` |
| Secrétaire | `secretaire@systra.local` | `Systra123!` |
| Agent | `agent@systra.local` | `Systra123!` |
| Chef de bureau | `chef.bureau@systra.local` | `Systra123!` |
| Chef de division | `chef.division@systra.local` | `Systra123!` |
| Directrice | `directrice@systra.local` | `Systra123!` |
| Secrétaire de direction | `secretaire.direction@systra.local` | `Systra123!` |

Ces comptes ne doivent jamais être conservés dans un environnement réel.

## Contrôles exécutés pendant la livraison

- 80 fichiers PHP contrôlés syntaxiquement ;
- conteneur Symfony valide ;
- 17 templates Twig valides ;
- 23 routes enregistrées ;
- 10 entités Doctrine mappées ;
- schéma SQL Doctrine généré sans connexion à la base ;
- 6 contrôles métier rapides réussis ;
- `GET /` : HTTP 200 ;
- `GET /connexion` : HTTP 200 ;
- `GET /api/v1/health` : HTTP 200 avec le JSON attendu ;
- `GET /documents` sans connexion : redirection vers `/connexion` ;
- `GET /api/v1/documents` sans connexion : HTTP 401 JSON.

## Limites de l’environnement de génération

Docker et MySQL n’étaient pas disponibles dans le bac à sable de génération. La migration réelle et les tests PHPUnit connectés à MySQL doivent donc être exécutés sur la machine de destination avec Docker.

PHPUnit n’a pas pu être lancé directement sur l’hôte de génération à cause de l’absence des extensions PHP `dom`, `mbstring` et `xmlwriter`. Le `Dockerfile` installe ces extensions.

## Sécurité importante

- `.env.local` n’est pas livré ;
- aucun historique métier n’est modifiable ou supprimable depuis l’application ;
- l’administrateur technique est séparé des décideurs métier ;
- l’auditeur est limité à la lecture ;
- les transitions de statut sont centralisées ;
- les actions sensibles utilisent CSRF ;
- l’API protégée renvoie une erreur JSON 401 au lieu d’une redirection HTML.
