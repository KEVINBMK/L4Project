# PHASE 0 — Rapport final du socle technique SYSTRA

**Date :** 18 juillet 2026  
**Branche locale :** `develop/phase0-socle-symfony`  
**Statut :** **RÉUSSI**  
**Git distant :** aucun commit, aucun push, aucune Pull Request

---

## 1. Résumé

La Phase 0 a créé un socle Symfony exécutable dans `application/` sans modifier ni
supprimer les documents métier, les livrables de réflexion ou le mémoire.

Le socle contient :

- Symfony 7.4 LTS et PHP 8.4 ;
- Twig, Bootstrap 5 et une page d’accueil institutionnelle responsive ;
- Doctrine ORM et Doctrine Migrations ;
- MySQL 8.4.0 (InnoDB, `utf8mb4`) ;
- Symfony Security (sessions, cookies HttpOnly, CSRF) ;
- Symfony Workflow et Serializer ;
- une API versionnée avec `GET /api/v1/health` ;
- Docker Compose (`app`, `web`, `database`) ;
- PHPUnit avec trois tests fonctionnels ;
- documentation d’installation et d’architecture.

Aucun module métier complet (Document, Tâche, Validation ou workflow métier) n’a été
développé.

---

## 2. État initial du dépôt

- dépôt de mémoire et de préparation, sans application Symfony ;
- aucun `composer.json` à la racine ;
- `README.md` décrivant encore l’ancien sujet d’estimation d’effort ;
- documents SYSTRA présents dans `agents/`, `contexte/`, `livrables_reflexion/` et
  `memoire_systra/` ;
- branche locale `develop/phase0-socle-symfony` déjà existante et réutilisée ;
- plusieurs modifications mémoire préexistantes, laissées intactes ;
- Docker disponible ; PHP, Composer, Symfony CLI et curl absents de l’hôte.

Audit détaillé : `docs/implementation/PHASE_0_AUDIT.md`.

---

## 3. Décisions prises

1. Placer Symfony dans `application/` afin de préserver la documentation racine.
2. Adopter un monolithe modulaire (ADR-001).
3. Utiliser **MySQL 8.4.0**, jamais PostgreSQL, avec InnoDB et `utf8mb4`.
4. Utiliser Symfony 7.4 LTS : Symfony 7.2 et 7.3 ont été refusés par Composer à cause
   d’avis de sécurité actifs.
5. Utiliser PHP 8.4, requis par les versions Doctrine stables résolues.
6. Séparer les contrôleurs Web et API sous `Shared/Presentation`.
7. Retourner le JSON de santé via un DTO, jamais via une entité Doctrine.
8. Garder les secrets uniquement dans `application/.env.local` (ignoré par Git).

La décision antérieure du journal (Laravel + PostgreSQL) est contradictoire avec
l’instruction explicite actuelle (Symfony + MySQL). L’ADR documente cet arbitrage ; une
nouvelle entrée dans `JOURNAL_DECISIONS.md` reste à faire uniquement après validation de
Kevin.

---

## 4. Architecture créée

```text
Navigateur / client API
        |
        v
Nginx 1.27
        |
        v
Symfony 7.4 / PHP-FPM 8.4
  ├── Twig (Web)
  ├── API /api/v1 (DTO JSON)
  ├── Symfony Security
  ├── Symfony Workflow
  └── Doctrine ORM / Migrations
        |
        v
MySQL 8.4.0 — InnoDB — utf8mb4
```

Règles complètes : `docs/architecture/ARCHITECTURE.md`.

---

## 5. Dépendances principales installées

| Dépendance | Version vérifiée |
|---|---|
| Symfony Framework | 7.4.14 LTS |
| PHP | 8.4.23 |
| Twig | 3.28.0 |
| Doctrine ORM | 3.6.7 |
| Doctrine Bundle | 3.2.4 |
| Doctrine Migrations Bundle | 4.0.0 |
| Symfony Security Bundle | 7.4.14 |
| Symfony Workflow | 7.4.9 |
| Symfony Serializer | 7.4.14 |
| Symfony Validator | 7.4.14 |
| PHPUnit | 11.5.56 |
| MySQL | 8.4.0 |
| Nginx | 1.27.5 |

`composer audit` : **aucun avis de sécurité détecté**.

---

## 6. Fichiers créés

### Documentation

- `docs/implementation/PHASE_0_AUDIT.md`
- `docs/implementation/PHASE_0_REPORT.md`
- `docs/architecture/ADR-001-monolithe-modulaire.md`
- `docs/architecture/ARCHITECTURE.md`

### Socle Symfony

- `application/composer.json`, `composer.lock`, `symfony.lock`
- `application/bin/console`, `bin/phpunit`
- `application/config/` (Framework, Doctrine, Security, Twig, Workflow, routes)
- `application/public/index.php`
- `application/src/Kernel.php`
- `application/src/Shared/Dto/Output/HealthResponse.php`
- `application/src/Shared/Presentation/Api/HealthController.php`
- `application/src/Shared/Presentation/Web/HomeController.php`
- `application/templates/base.html.twig`
- `application/templates/home/index.html.twig`
- `application/public/styles/app.css`
- `application/migrations/Version20260718230000.php`
- `application/tests/bootstrap.php`
- `application/tests/Functional/HomeControllerTest.php`
- `application/tests/Functional/HealthControllerTest.php`
- `application/tests/Functional/DatabaseConnectionTest.php`
- `application/phpunit.dist.xml`
- `application/.env`, `.env.example`, `.gitignore`, `.dockerignore`, `.editorconfig`
- `application/README.md`

### Docker

- `application/Dockerfile`
- `application/compose.yaml`
- `application/compose.override.yaml`
- `application/docker/nginx/default.conf`

---

## 7. Fichiers modifiés

- `.gitignore` : exceptions pour les exemples Symfony et exclusions de `vendor`, `var`,
  caches et secrets locaux ;
- `README.md` : ancien sujet remplacé par la présentation et l’installation de SYSTRA.

### Fichiers supprimés par la Phase 0

**Aucun.**

Les suppressions de diagrammes visibles dans `git status` existaient avant cette Phase 0
et n’ont pas été réalisées ni corrigées par le socle technique.

---

## 8. Commandes exécutées et résultats

### Configuration et démarrage

```bash
docker compose config --quiet
docker compose up -d --build
```

Résultat final : **succès**.

```text
systra-app-1        healthy
systra-database-1   healthy
systra-web-1        healthy
```

### Symfony

```bash
docker compose exec -T app php bin/console about
```

Résultat : Symfony **7.4.14 LTS**, PHP **8.4.23**, environnement `dev`.

### MySQL et migrations

```bash
docker compose exec -T app php bin/console doctrine:database:create --if-not-exists
docker compose exec -T app php bin/console doctrine:migrations:migrate --no-interaction
docker compose exec -T app php bin/console doctrine:migrations:status
```

Résultat :

```text
Database `systra` already exists. Skipped.
1 migrations executed
Current: DoctrineMigrations\Version20260718230000
New: 0
```

Contrôle MySQL :

```text
Version : 8.4.0
Moteur par défaut : InnoDB
Jeu de caractères serveur : utf8mb4
Tables :
- application_metadata
- doctrine_migration_versions
```

### Tests

```bash
docker compose exec -T app php bin/phpunit
```

Résultat final exact :

```text
PHPUnit 11.5.56
Runtime: PHP 8.4.23
... 3 / 3 (100%)
OK (3 tests, 10 assertions)
```

Tests couverts :

1. page d’accueil Twig : HTTP 200 et contenu institutionnel ;
2. santé API : HTTP 200 et JSON exact ;
3. connexion MySQL + moteur InnoDB de la table migrée.

### HTTP

`curl` n’étant pas installé sur l’hôte, la validation équivalente a été exécutée avec
`wget`.

```text
GET /                  → HTTP 200, text/html
GET /api/v1/health     → HTTP 200, application/json
```

JSON obtenu :

```json
{"status":"UP","application":"SYSTRA","apiVersion":"v1"}
```

### Qualité

```text
Composer validate --strict : OK
Composer audit : aucune vulnérabilité
lint:container : OK
lint:yaml config : 15 fichiers valides
lint:twig templates : 2 fichiers valides
IDE lints src/tests : aucune erreur
```

---

## 9. Incidents rencontrés et corrections

| Incident | Cause | Correction |
|---|---|---|
| Symfony 7.2/7.3 refusé | Avis de sécurité Composer | Symfony 7.4 LTS |
| Premier build Docker échoué | Doctrine stable exige PHP 8.4 | Image PHP-FPM passée à 8.4 |
| Premier PHPUnit : 3 erreurs | `APP_ENV=dev` injecté par Docker | Laisser PHPUnit imposer `APP_ENV=test` |
| Cache PHPUnit non inscriptible | Projet monté en lecture selon UID | Cache de résultat désactivé |
| Nginx restait `starting` | Healthcheck `localhost` tentait IPv6 | Healthcheck sur `127.0.0.1` |
| `curl` absent | Outil non installé sur l’hôte | Validation HTTP avec `wget` |

Une commande facultative `doctrine:schema:validate` retourne « database schema not in
sync » parce qu’aucune classe métier Doctrine n’existe encore alors que la migration
technique Phase 0 a créé `application_metadata`. Le mapping est déclaré correct et
`doctrine:schema:update --dump-sql` répond « No Metadata Classes to process ». Cela ne
bloque ni MySQL, ni les migrations, ni les tests ; l’écart disparaîtra avec le modèle
Doctrine de la Phase 1.

---

## 10. Contrôle des secrets

- `application/.env.local` contient les secrets générés localement ;
- ce fichier est ignoré par `.gitignore` et n’apparaît pas dans `git status` ;
- `.env.example` ne contient que des valeurs `change_me...` ;
- aucun secret réel n’est présent dans les fichiers Phase 0 destinés à Git.

---

## 11. État Git final

```text
Branche : develop/phase0-socle-symfony
Modifiés Phase 0 : .gitignore, README.md
Non suivis Phase 0 : application/, docs/
Index Git : vide (aucun git add)
Commit créé : aucun
Push : aucun
Pull Request : aucune
```

Le dépôt contenait déjà d’autres modifications et suppressions relatives au mémoire. Kevin
doit les examiner séparément afin de ne pas les inclure accidentellement dans le commit du
socle.

### Message de commit suggéré

```text
feat: initialiser le socle Symfony et MySQL de SYSTRA
```

### Commandes proposées à Kevin (non exécutées)

```bash
git status
git diff
git add .gitignore README.md application/ docs/
git commit -m "feat: initialiser le socle Symfony et MySQL de SYSTRA"
git push -u origin develop/phase0-socle-symfony
```

---

## 12. Éléments restant à faire

1. Valider la Phase 0 et l’ADR-001.
2. Enregistrer officiellement le remplacement Laravel/PostgreSQL par Symfony/MySQL dans
   `JOURNAL_DECISIONS.md` après validation explicite.
3. Faire valider par l’encadrement l’écart avec le critère C16 du livrable
   `00_ALIGNEMENT_CRITERES_L4.md`, actuellement formulé « PostgreSQL ou SQL Server » :
   MySQL est l’instruction actuelle, mais ne satisfait pas littéralement cette formulation.
4. Éviter d’indexer les modifications mémoire préexistantes avec le socle.
5. Remplacer le chargement CDN de Bootstrap par des assets locaux si le mode hors ligne
   devient une exigence de démonstration.

---

## 13. Proposition de Phase 1

La Phase 1 devrait traiter uniquement **Organisation et Sécurité** :

1. entités minimales `Bureau`, `Role`, `Utilisateur` ;
2. authentification Symfony par formulaire et sessions ;
3. rôles et permissions de base ;
4. fixtures de démonstration sans données personnelles réelles ;
5. tests d’accès et de séparation des rôles ;
6. migrations additives, sans modifier la migration Phase 0.

Les modules Document, Tâche, Validation et Workflow métier resteront hors périmètre jusqu’à
validation de cette base.
