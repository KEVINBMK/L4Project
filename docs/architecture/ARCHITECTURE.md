# Architecture technique de SYSTRA

## 1. Objectif

SYSTRA est construit comme un **monolithe modulaire Symfony**. Le déploiement reste simple
(une application web et une base MySQL), tandis que le code sépare clairement les
responsabilités pour éviter les contrôleurs lourds et les dépendances entre modules.

## 2. Vue d’ensemble

```text
Navigateur / client API
        |
        v
Nginx (HTTP)
        |
        v
Symfony
  ├── Présentation Web (Twig)
  ├── Présentation API (/api/v1, DTO)
  ├── Cas d’utilisation partagés
  ├── Domaine et règles métier
  └── Infrastructure Doctrine / MySQL
        |
        v
MySQL 8.4 (InnoDB, utf8mb4)
```

## 3. Structure progressive

```text
application/
├── config/
├── docker/
├── migrations/
├── public/
├── src/
│   ├── Shared/
│   │   ├── Dto/
│   │   └── Presentation/
│   │       ├── Api/
│   │       └── Web/
│   └── Module/                 # créé progressivement à partir de la Phase 1
│       ├── Organisation/
│       ├── Security/
│       ├── Document/
│       ├── Tache/
│       ├── Validation/
│       ├── Tracabilite/
│       ├── Notification/
│       └── Administration/
├── templates/
├── tests/
├── translations/
├── compose.yaml
└── Dockerfile
```

La Phase 0 ne crée que `Shared`, les contrôleurs minimaux et les dossiers nécessaires au
socle. Les modules métier ne seront créés qu’au moment où leurs cas d’utilisation seront
implémentés.

## 4. Règles obligatoires

1. Les contrôleurs Twig et API appellent les **mêmes cas d’utilisation**.
2. Les contrôleurs ne contiennent aucune règle métier.
3. Les changements de statut passent par un service central de transition et Symfony Workflow.
4. Une transition et son événement d’historique sont enregistrés dans la même transaction.
5. Les réponses API utilisent des DTO ; aucune entité Doctrine n’est sérialisée directement.
6. Une migration exécutée est immuable ; toute évolution crée une nouvelle migration.
7. Le domaine ne dépend pas de Twig, HTTP, Doctrine ou MySQL.
8. L’administrateur technique ne prend aucune décision métier.
9. Les secrets résident dans `.env.local`, jamais dans Git.

## 5. Responsabilités des couches

| Couche | Responsabilité | Interdiction |
|---|---|---|
| Présentation Web | Requêtes HTTP, rendu Twig, formulaires, CSRF | Modifier directement une entité ou un statut |
| Présentation API | Validation des DTO, réponses JSON versionnées | Retourner une entité Doctrine |
| Application | Orchestrer les cas d’utilisation | Dépendre d’un contrôleur |
| Domaine | Règles, transitions, invariants | Dépendre de Symfony ou Doctrine |
| Infrastructure | Persistance Doctrine, services externes, notifications | Décider d’une règle métier |

## 6. Sécurité du socle

- sessions Symfony pour l’interface Twig ;
- cookies `HttpOnly`, `SameSite=Lax`, `Secure` automatiquement en HTTPS ;
- protection CSRF activée ;
- mots de passe gérés par Symfony PasswordHasher lors de la Phase 1 ;
- aucune authentification JWT principale pour l’interface web.

## 7. Infrastructure

- PHP 8.4 FPM ;
- Nginx 1.27 ;
- MySQL 8.4.0, InnoDB, `utf8mb4_unicode_ci` ;
- volumes persistants pour MySQL et les dépendances Composer ;
- réseau Docker interne ;
- healthchecks pour PHP-FPM, Nginx et MySQL.

## 8. API

La future API est versionnée sous `/api/v1`. La Phase 0 expose uniquement :

```text
GET /api/v1/health
```

Réponse :

```json
{
  "status": "UP",
  "application": "SYSTRA",
  "apiVersion": "v1"
}
```
