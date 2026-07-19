# Phase 5 — Rapport final (SYSTRA)

**Branche :** `feature/phase-5-hardening-deployment`  
**Date :** 2026-07-20  
**Statut :** RÉUSSI (préparation déploiement ; aucun déploiement public)

---

## 1. Objectif

Durcir SYSTRA (sécurité, qualité, performances de base, Docker production, sauvegarde, CI) sans démarrer la Phase 6 (mémoire / défense).

## 2. Audit initial

Document : `docs/implementation/PHASE_5_AUDIT_SECURITE_PRODUCTION.md`

Forces : auth CSRF + throttling, voters, cookies HttpOnly/SameSite, MySQL isolé.  
Faiblesses traitées : headers, pages d’erreur, readiness, Docker prod, CI, scripts backup, config prod.

## 2 bis. Corrections post-vérification externe (obligatoires)

| Correction | Fichier | Validation |
|---|---|---|
| Exclure `.env` / `.env.*` du contexte Docker | `application/.dockerignore` | Vérifié dans le fichier |
| Dump sans `--databases` + restore vers `MYSQL_DATABASE` + `gzip -t` + fichier partiel | `scripts/backup-database.sh`, `scripts/restore-database.sh` | Testé sur `systra_phase5_restore_test` |
| Healthcheck web → `/api/v1/health/ready` | `compose.prod.yaml` | `compose … config` contient `health/ready` |
| `cache:warmup` sans `\|\| true` | `docker/app/entrypoint.prod.sh` | Fichier corrigé |
| `cookie_secure: true` en `when@prod` | `config/packages/framework.yaml` | Dev reste `auto` |
| Ne pas committer `config/reference.php` | — | Si modifié : `git restore application/config/reference.php` |
| Ne pas ajouter `end` | — | Fichier accidentel hors périmètre |

## 3. Dépendances

| Contrôle | Résultat |
|---|---|
| `composer validate --strict` | OK (session précédente) |
| `composer audit` | Aucune vulnérabilité signalée |
| Mises à jour majeures | Non effectuées (volontaire) |
| Monolog Bundle | Non ajouté (limite documentée ; logs Docker stdout/stderr) |

## 4. Sécurité livrée

- Sessions : nom `SYSTRASESSID`, HttpOnly, SameSite=Lax ; **dev/test** `cookie_secure: auto` ; **prod** `cookie_secure: true` ; lifetime 4 h
- Rate limiting login : `login_throttling` 5 / 15 min (+ `rate_limiter.yaml` documentaire)
- CSRF : conservé (login, logout POST, mutations Twig)
- Headers : `SecurityHeadersSubscriber` + nginx
- Erreurs : templates 403/404/500 + `ApiExceptionSubscriber` (JSON sans stack en prod)
- Health : `/api/v1/health` + `/api/v1/health/ready` (DB, sans secrets) ; healthcheck Docker prod = **ready**
- CORS : aucune origine `*` (monolithe same-origin)
- Secrets : `.env` / `.env.*` exclus du build Docker ; injection runtime uniquement

## 5. Docker

| Environnement | Fichier | État |
|---|---|---|
| Développement | `compose.yaml` (cible `development`) | `docker compose config` OK |
| Production | `compose.prod.yaml` (cibles `production` / `web_production`) | `config` OK ; images rebuild OK |

OPcache prod : `docker/php/opcache.prod.ini` (`validate_timestamps=0`).  
Entrypoint prod : warmup **bloquant** en cas d’échec.

## 6. Sauvegarde

- Dump : `mysqldump … "${MYSQL_DATABASE}"` (sans `--databases`), `--no-tablespaces`, gzip via fichier `.partial` puis `mv`
- Restore : `mysql … "${MYSQL_DATABASE}"` ; `gzip -t` avant `.gz` ; confirmation `RESTAURER`
- **Test réel** : dump de `systra` → restore dans `systra_phase5_restore_test` → tables présentes → base de test supprimée
- Doc : `docs/deployment/SAUVEGARDE_RESTAURATION.md`
- Dumps ignorés par Git

## 7. CI

`.github/workflows/ci.yml` : Composer validate/audit, lint YAML/container/Twig, Doctrine, migrations, PHPUnit, validation `compose.prod.yaml`.

## 8. Résultats techniques exacts (revalidation 2026-07-20)

| Indicateur | Valeur |
|---|---|
| PHP | 8.4.23 |
| Symfony | 7.4.14 |
| Templates Twig | 43 |
| Entités Doctrine | 10 |
| Routes | 68 |
| Migrations exécutées | 5 |
| Migrations nouvelles | 0 |
| Migration courante | `DoctrineMigrations\Version20260719180000` |
| lint YAML / container / Twig | OK |
| Cache prod clear + warmup | OK |
| Tests PHPUnit | **97** |
| Assertions | **335** |
| Erreurs / échecs / skipped / dépréciations | 0 |
| Durée PHPUnit | ~10,4 s |
| Health (dev stack) | `UP` |
| Ready (dev stack) | `READY` / database `UP` |
| Compose dev / prod config | OK |
| Build images prod | `app` + `web` OK |
| Backup/restore base de test | OK (`systra_phase5_restore_test`) |

## 9. Documentation créée

- `docs/implementation/PHASE_5_AUDIT_SECURITE_PRODUCTION.md`
- `docs/implementation/PHASE_5_REPORT.md`
- `docs/deployment/DEPLOIEMENT_PRODUCTION.md`
- `docs/deployment/SAUVEGARDE_RESTAURATION.md`
- `docs/deployment/VARIABLES_ENVIRONNEMENT.md`
- `docs/security/SECURITY_CHECKLIST.md`
- `docs/security/THREAT_MODEL_SYSTRA.md`
- `docs/testing/RECETTE_TECHNIQUE_FINALE.md`

## 10. Limites et risques résiduels

- CSP avec `'unsafe-inline'` (Bootstrap / styles)
- Mutations API session sans CSRF dédié (stratégie SameSite conservée)
- Exports rapports en GET
- Pas de Monolog Bundle
- Pas de pentest externe / certification
- Comptes démo interdits en production
- `cookie_secure: true` en prod exige HTTPS (ou proxy TLS correct)

## 11. Prochaine phase

**Phase 6** — démonstration, captures, mémoire, annexes, guide utilisateur, script de défense.  
Non démarrée ici.

## 12. Commit (Kevin uniquement)

Avant commit, si nécessaire :

```bash
git restore application/config/reference.php
```

Ne jamais ajouter : `end`, `.env.local`, `.env.prod`, dumps, `vendor/`, `var/`, mémoire, secrets.

Message :

```
chore: durcir sécuriser et préparer SYSTRA pour la production
```
