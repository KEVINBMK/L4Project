# PHASE 1 — Audit Organisation et Sécurité

**Date :** 19 juillet 2026  
**Agents :** 01 (Auditeur), 00 (Orchestrateur)  
**Périmètre :** Utilisateur, Role, Permission, Bureau, authentification, Voters, admin, API, tests  
**Mutation Git :** aucune  

---

## 1. État du dépôt

| Élément | Constat |
|---|---|
| Racine workspace | Pas de `.git` détecté à la racine immédiate du clone utilisé pour cette session |
| Application | `application/` Symfony 7.4 opérationnelle (Docker Compose) |
| Phase 0 | Présente (`PHASE_0_AUDIT.md`, `PHASE_0_REPORT.md`) |
| Migrations exécutées | `Version20260718230000`, `Version20260719010000` |

**Recommandation :** poursuivre la Phase 1 en **complétant** l’existant, sans recréer les modules déjà livrés.

---

## 2. Inventaire factuel — ce qui existe déjà

### 2.1 Entités Organisation

| Entité | Fichier | Statut |
|---|---|---|
| `User` | `src/Module/Organisation/Domain/Entity/User.php` | Présente (partielle) |
| `Role` | `…/Entity/Role.php` | Présente |
| `Permission` | `…/Entity/Permission.php` | Présente |
| `Bureau` | `…/Entity/Bureau.php` | Présente |

**Champs User présents :** email, password hashé, nom, prénom, fonction, actif, bureau, rôles (ManyToMany), `createdAt`/`updatedAt`, `publicId`.

**Champs User manquants vs Phase 1 :** `postnom`, `matricule` (facultatif), `derniereConnexion`.

### 2.2 Rôles seedés (migration `Version20260719010000`)

| Exigence Phase 1 | Code actuel | Écart |
|---|---|---|
| `ROLE_ADMIN` | `ROLE_ADMIN` | OK |
| `ROLE_SECRETARIAT` | `ROLE_SECRETAIRE` | À aligner |
| `ROLE_AGENT` | `ROLE_AGENT` | OK |
| `ROLE_CHEF_BUREAU` | `ROLE_CHEF_BUREAU` | OK |
| `ROLE_CHEF_DIVISION` | `ROLE_CHEF_DIVISION` | OK |
| `ROLE_DIRECTRICE` | `ROLE_DIRECTRICE` | OK |
| — | `ROLE_SECRETAIRE_DIRECTION`, `ROLE_AUDITEUR`, `ROLE_SYSTEME` | Conservés (hors liste minimale, déjà utilisés) |

### 2.3 Bureaux seedés

Alignés : Secrétariat DANTIC, Bureau Réseaux et Systèmes, Bureau Applications, Bureau Archives, Direction.

### 2.4 Authentification et sécurité technique

| Capacité | Statut | Preuve |
|---|---|---|
| Login email/mot de passe | OK | `SecurityController`, `security.yaml` form_login |
| PasswordHasher | OK | `auto` |
| Logout + CSRF | OK | `app_logout`, `csrf_token_id: logout` |
| Compte désactivé | OK | `ActiveUserChecker` |
| CSRF formulaires | OK | `framework.csrf_protection` |
| Cookie HttpOnly / Secure auto / SameSite lax | OK | `framework.yaml` |
| Fixation de session | OK (défaut Symfony `migrate`) | À expliciter |
| Message d’erreur neutre | PARTIEL | Compte désactivé révèle le statut |
| Limitation tentatives login | **MANQUANT** | Pas de `login_throttling` / `rate-limiter` |
| Changement de mot de passe (user connecté) | **MANQUANT** | — |

### 2.5 Politique métier et Voters

| Élément | Statut |
|---|---|
| `RolePolicy` | Présente — admin technique **ne valide pas** |
| `DocumentVoter` | Présent (`DOCUMENT_VIEW`, `DOCUMENT_TRANSITION`) |
| Voters validation niveaux 1/2/3 | **MANQUANT** (logique dans `RolePolicy` uniquement) |
| Voter administration organisation | **MANQUANT** |

### 2.6 Administration Twig

| Route exigée | Statut |
|---|---|
| `/administration` | OK (hub) |
| `/administration/utilisateurs` | **MANQUANT** |
| `/administration/utilisateurs/nouveau` | OK |
| `/administration/utilisateurs/{id}` | **MANQUANT** |
| `/administration/utilisateurs/{id}/modifier` | **MANQUANT** |
| `/administration/bureaux` | **MANQUANT** (création `…/nouveau` seule) |
| `/administration/roles` | **MANQUANT** |
| Réinitialisation MDP / activation | PARTIEL (création seule) |
| Suppression définitive utilisateur | Absente (conforme) |

### 2.7 Fixtures

| Attendu | Constat |
|---|---|
| Fixtures Doctrine opt-in | **Absentes** |
| Données démo | Seed SQL dans migration exécutée (auto à `migrate`) |
| Non-chargement sur base peuplée | **Non garanti** pour un futur reload |

### 2.8 API v1

| Endpoint | Statut |
|---|---|
| `GET /api/v1/health` | OK |
| `GET /api/v1/documents` | OK |
| `GET /api/v1/me` | **MANQUANT** |
| `GET /api/v1/bureaux` | **MANQUANT** |
| `GET /api/v1/utilisateurs` (admin) | **MANQUANT** |
| DTOs de sortie | **MANQUANT** (mapping inline documents) |

### 2.9 Tests existants liés

| Test | Couverture |
|---|---|
| `LoginPageTest` | Affichage formulaire + champ CSRF |
| `ApiAuthenticationTest` | 401 sur `/api/v1/documents` |
| `RolePolicyTest` | Admin ne valide pas ; niveaux partiels |

**Manquants :** connexion réussie/refusée, user désactivé, admin routes, CSRF invalide, API `/me`, absence password dans JSON, voters niveaux.

---

## 3. Décisions d’implémentation (orchestrateur)

1. **Ne pas recréer** User/Role/Permission/Bureau, `RolePolicy`, login/logout, `ActiveUserChecker`, hub admin, seeds bureaux.
2. **Migration additive** uniquement (ne pas modifier `Version20260719010000`) : colonnes User + renommage `ROLE_SECRETAIRE` → `ROLE_SECRETARIAT`.
3. **Conserver** `ROLE_SECRETAIRE_DIRECTION`, `ROLE_AUDITEUR`, `ROLE_SYSTEME` (déjà en production locale).
4. **Ajouter** `symfony/rate-limiter` (justifié par la limitation de tentatives exigée Phase 1).
5. **Fixtures** via commande console opt-in (pas de chargement auto ; refus si utilisateurs déjà présents) — sans bundle Fixtures pour limiter les dépendances.
6. **Voters** : compléter validation hiérarchique + administration ; conserver `RolePolicy` comme source de règles.
7. **Aucun** `git add` / commit / push.

---

## 4. Plan de travaux Phase 1

| Priorité | Travail | Agents |
|---|---|---|
| P1 | Champs User + migration + `ROLE_SECRETARIAT` | 05 Organisation |
| P1 | Login throttling, message neutre, session, last login, password change | 04 Sécurité |
| P1 | Voters validation + admin | 04 Sécurité |
| P1 | Pages admin CRUD utilisateurs / bureaux / rôles | 05 + 12 Twig |
| P1 | API `/me`, `/bureaux`, `/utilisateurs` + DTOs | 13 API |
| P1 | Fixtures commande opt-in | 05 Organisation |
| P1 | Suite de tests PHPUnit | 14 Tests |
| P2 | Lint, HTTP réel, rapport | 16 Intégration + 17 Doc |

---

## 5. Risques

| Risque | Mitigation |
|---|---|
| Renommage rôle casse templates / seeds | Migration UPDATE + grep + tests |
| Volume vendor Docker | `composer require` dans le conteneur `app` |
| Fixtures vs seeds migration | Commande refuse si base non vide |
| Dépendance rate-limiter | Documentée et justifiée |

---

## 6. Verdict auditeur

**Statut :** RÉUSSI (audit)  
**Recommandation pour l’orchestrateur :** **POURSUIVRE** la Phase 1 en mode complément, sans reconstruction.

Seul l’orchestrateur technique valide la sortie de phase après preuves.
