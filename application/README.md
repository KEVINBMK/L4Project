# Application SYSTRA

Application web de traçabilité administrative pour la DANTIC du Ministère du Plan.

## Fonctionnalités du MVP

- authentification par session Symfony avec CSRF ;
- gestion des utilisateurs, rôles et bureaux ;
- enregistrement des métadonnées d’un document ;
- référence administrative unique ;
- affectation d’une tâche avec responsable officiel et exécutant réel ;
- workflow centralisé des statuts ;
- trois niveaux de validation ;
- retour pour correction, rejet et blocage avec motif ;
- historique append-only ;
- notifications internes ;
- tableau de bord ;
- export CSV ;
- API REST versionnée sous `/api/v1` ;
- détection automatisée des tâches échues ;
- sauvegarde MySQL ;
- Docker Compose avec Nginx, PHP-FPM et MySQL.

## Stack

- PHP 8.4 ;
- Symfony 7.4 LTS ;
- Twig et Bootstrap 5.3.6 servi localement ;
- Doctrine ORM et Doctrine Migrations ;
- MySQL 8.4, InnoDB et `utf8mb4` ;
- Symfony Security et Symfony Workflow ;
- PHPUnit 11 ;
- Docker Compose.

## Démarrage

```bash
cp .env.example .env.local
```

Modifier les valeurs `change_me...` de `.env.local`. Le mot de passe présent dans
`MYSQL_PASSWORD` doit également être utilisé dans `DATABASE_URL`.

```bash
docker compose config
docker compose up -d --build
docker compose exec -T app php bin/console doctrine:database:create --if-not-exists
docker compose exec -T app php bin/console doctrine:migrations:migrate --no-interaction
```

L’application est disponible sur `http://localhost:8080`.

## Comptes de démonstration

| Profil | Adresse électronique | Mot de passe | Rôle |
|---|---|---|---|
| Administrateur | `admin@systra.local` | `Admin123!` | `ROLE_ADMIN` |
| Secrétariat | `secretaire@systra.local` | `Systra123!` | `ROLE_SECRETARIAT` |
| Agent | `agent@systra.local` | `Systra123!` | `ROLE_AGENT` |
| Chef de bureau | `chef.bureau@systra.local` | `Systra123!` | `ROLE_CHEF_BUREAU` |
| Chef de division | `chef.division@systra.local` | `Systra123!` | `ROLE_CHEF_DIVISION` |
| Directrice | `directrice@systra.local` | `Systra123!` | `ROLE_DIRECTRICE` |
| Secrétaire de direction | `secretaire.direction@systra.local` | `Systra123!` | `ROLE_SECRETAIRE_DIRECTION` |

Ces comptes sont fictifs et destinés uniquement à la démonstration locale.
Ne jamais utiliser ces mots de passe hors environnement de développement.

### Fixtures organisation (opt-in)

Sur une **base vide** (aucun utilisateur) :

```bash
docker compose exec -T app php bin/console app:fixtures:organisation
```

La commande **refuse** le chargement si des utilisateurs existent déjà.

## Routes principales

| Méthode | Route | Description |
|---|---|---|
| GET | `/` | Page institutionnelle publique |
| GET/POST | `/connexion` | Authentification |
| GET | `/tableau-de-bord` | Tableau de bord |
| GET/POST | `/mon-compte/mot-de-passe` | Changement de mot de passe |
| GET/POST | `/documents` | Recherche et enregistrement |
| GET | `/taches` | Tâches de l’utilisateur |
| GET | `/validations` | File de validation hiérarchique |
| GET | `/historique` | Historique append-only |
| GET | `/administration` | Hub administration |
| GET | `/administration/utilisateurs` | Liste utilisateurs |
| GET/POST | `/administration/utilisateurs/nouveau` | Création utilisateur |
| GET | `/administration/utilisateurs/{id}` | Détail utilisateur |
| GET/POST | `/administration/utilisateurs/{id}/modifier` | Modification / réinit. MDP |
| GET | `/administration/bureaux` | Liste bureaux |
| GET | `/administration/roles` | Consultation des rôles |
| GET | `/rapports` | Page de consultation des rapports |
| GET | `/rapports/export.pdf` | Export PDF (téléchargement explicite) |
| GET | `/rapports/export.csv` | Export CSV (téléchargement explicite) |
| GET | `/api/v1/health` | Santé de l’application |
| GET | `/api/v1/me` | Profil de l’utilisateur connecté |
| GET | `/api/v1/bureaux` | Liste des bureaux |
| GET | `/api/v1/utilisateurs` | Liste utilisateurs (admin) |
| GET | `/api/v1/documents` | Liste API des documents |
| GET | `/api/v1/documents/{id}` | Détail API |
| GET | `/api/v1/documents/{id}/historique` | Historique API |

## Tests et contrôles

```bash
php bin/smoke-tests.php
php bin/console lint:container
php bin/console lint:twig templates
php bin/console doctrine:schema:validate --skip-sync
```

Dans Docker :

```bash
docker compose exec -T app php bin/phpunit
docker compose exec -e RUN_DB_TESTS=1 -T app php bin/phpunit --group database
```

## Automatisation

Détection des tâches échues :

```bash
docker compose exec -T app php bin/console systra:detecter-blocages
```

Sauvegarde MySQL :

```bash
./bin/backup-database.sh
```

Un exemple de planification se trouve dans `docs/cron.example`.

## Sécurité

- ne jamais versionner `.env.local` ;
- changer les mots de passe de démonstration avant toute utilisation réelle ;
- l’administrateur technique ne peut pas prendre de décision métier ;
- limitation des tentatives de connexion (5 / 15 min) ;
- cookie de session HttpOnly, Secure auto, SameSite lax ;
- changement de mot de passe disponible pour l’utilisateur connecté ;
- les historiques ne peuvent être ni modifiés ni supprimés depuis l’application ;
- les actions Web sensibles sont protégées par CSRF ;
- la déconnexion utilise une requête POST avec jeton CSRF ;
- l’auditeur est strictement en lecture ;
- les routes API protégées répondent en JSON avec HTTP 401 lorsqu’aucune session valide n’est présente ;
- les réponses API n’exposent ni mot de passe ni hash.


## Livraison

Le fichier `../LIVRAISON_SYSTRA.md` résume les contrôles exécutés et les limites de l’environnement de génération.

## Identité visuelle ministérielle

L’interface intègre désormais :

- le logo officiel SYSTRA dans `public/images/branding/` ;
- un header blanc avec barre bleu-jaune-rouge et navigation métier ;
- un footer bleu institutionnel avec armoiries de la RDC en filigrane ;
- des motifs de réseau, document, dossier et workflow à faible opacité ;
- des animations légères au défilement via `public/js/app.js` ;
- la prise en charge de `prefers-reduced-motion` pour l’accessibilité.

Les principaux fichiers d’interface sont :

```text
templates/base.html.twig
templates/public_base.html.twig
templates/components/
public/styles/app.css
public/js/app.js
public/images/
```

Aucune librairie JavaScript supplémentaire n’a été ajoutée.
