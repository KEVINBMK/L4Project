# Écarts de schéma Doctrine — décision technique

**Date :** 19 juillet 2026  
**Contexte :** mise en route locale Docker du MVP SYSTRA  
**Décision :** option A — arrêter les corrections de mapping ; conserver les écarts restants comme **cosmétiques connus**  
**Interdictions respectées :** pas de migration nouvelle, pas de modification MySQL, pas de `doctrine:schema:update --force`, pas de listener Doctrine, aucune mutation Git

## Synthèse

| Contrôle | Résultat |
|---|---|
| Mapping Doctrine | **OK** (10 entités) |
| `schema_filter` | `application_metadata` ignorée (table technique Phase 0, hors ORM) |
| `doctrine:schema:validate` (Database) | **ERROR** attendu — écarts cosmétiques documentés ci-dessous |
| Tables / colonnes métier manquantes | **Aucune** |
| Types métier incorrects | **Aucun** constaté en introspection MySQL |
| UNIQUE absentes | **Aucune** |
| FK ou `ON DELETE` incorrects | **Aucun** — seules les appellations diffèrent pour les tables de jointure |

Les propositions de `doctrine:schema:update --dump-sql` **ne doivent pas être exécutées** dans l’état actuel.

## Table technique `application_metadata`

| Élément | Détail |
|---|---|
| Origine | Migration `Version20260718230000` (socle Phase 0) |
| Usage applicatif | Aucune lecture/écriture dans `src/` |
| Traitement | `schema_filter: '~^(?!application_metadata$)~'` dans `config/packages/doctrine.yaml` |
| Effet | Plus aucun `DROP TABLE application_metadata` dans `--dump-sql` |
| Décision | Conserver la table en base ; ne pas créer d’entité artificielle ; ne pas la supprimer |

## Écarts restants proposés par `--dump-sql`

### 1. Faux positifs `ALTER TABLE … CHANGE` (datetime / date)

**Requêtes typiques :**

```sql
ALTER TABLE taches CHANGE echeance echeance DATETIME DEFAULT NULL, CHANGE demarree_le demarree_le DATETIME DEFAULT NULL, CHANGE transmise_le transmise_le DATETIME DEFAULT NULL, CHANGE created_at created_at DATETIME NOT NULL, CHANGE updated_at updated_at DATETIME NOT NULL;
ALTER TABLE historique_actions CHANGE created_at created_at DATETIME NOT NULL;
ALTER TABLE bureaux CHANGE created_at created_at DATETIME NOT NULL, CHANGE updated_at updated_at DATETIME NOT NULL;
ALTER TABLE utilisateurs CHANGE created_at created_at DATETIME NOT NULL, CHANGE updated_at updated_at DATETIME NOT NULL;
ALTER TABLE validations CHANGE created_at created_at DATETIME NOT NULL;
ALTER TABLE documents CHANGE date_reception date_reception DATE NOT NULL, CHANGE cloture_le cloture_le DATETIME DEFAULT NULL, CHANGE created_at created_at DATETIME NOT NULL, CHANGE updated_at updated_at DATETIME NOT NULL;
ALTER TABLE notifications CHANGE lue_le lue_le DATETIME DEFAULT NULL, CHANGE created_at created_at DATETIME NOT NULL;
```

| Critère | Analyse |
|---|---|
| Cause probable | Comparateur Doctrine MySQL vs colonnes `datetime_immutable` / `date_immutable` déjà annotées en base avec `COMMENT '(DC2Type:…)'` — faux positif de plateforme |
| Impact fonctionnel | **Aucun** — types, nullabilité et commentaires Doctrine déjà corrects en base |
| Décision | **Ne pas modifier la base** |

### 2. Renommage cosmétique des FK / index des tables de jointure

**Requêtes typiques :**

```sql
ALTER TABLE roles_permissions DROP FOREIGN KEY `FK_ROLE_PERMISSION_PERMISSION`;
ALTER TABLE roles_permissions DROP FOREIGN KEY `FK_ROLE_PERMISSION_ROLE`;
ALTER TABLE roles_permissions ADD CONSTRAINT FK_CEC2E043D60322AC FOREIGN KEY (role_id) REFERENCES roles (id);
ALTER TABLE roles_permissions ADD CONSTRAINT FK_CEC2E043FED90CCA FOREIGN KEY (permission_id) REFERENCES permissions (id);
ALTER TABLE roles_permissions RENAME INDEX idx_role_permission_role TO IDX_CEC2E043D60322AC;
ALTER TABLE roles_permissions RENAME INDEX idx_role_permission_permission TO IDX_CEC2E043FED90CCA;
-- idem utilisateurs_roles → FK_55B6AB38… / IDX_55B6AB38…
```

| Critère | Analyse |
|---|---|
| Noms actuels en base | `FK_ROLE_PERMISSION_*`, `IDX_ROLE_PERMISSION_*`, `FK_USER_ROLE_*`, `IDX_USER_ROLE_*` (migration `Version20260719010000`) |
| Noms attendus par Doctrine | Hash `FK_CEC2E043…` / `FK_55B6AB38…` (naming ManyToMany ORM) |
| Différence | **Purement cosmétique** (même colonnes, mêmes tables référencées, même sémantique `ON DELETE CASCADE`) |
| Impact fonctionnel | **Aucun** |
| Décision | **Ne pas renommer** ; pas de listener ; pas de migration |

### 3. Index redondant `idx_document_reference`

**Requête proposée :**

```sql
DROP INDEX idx_document_reference ON documents;
```

| Critère | Analyse |
|---|---|
| Cause | Index non unique sur `reference`, créé par la migration ; la contrainte `UNIQ_DOCUMENT_REFERENCE` couvre déjà la même colonne. Retiré du mapping `Document` pour éviter une double déclaration Doctrine |
| Impact fonctionnel | **Aucun** — l’unicité et l’accès par référence restent assurés par `UNIQ_DOCUMENT_REFERENCE` |
| Décision | **Conserver l’index en base** (interdit de le supprimer dans MySQL dans le cadre de cette mission) ; accepter l’écart de validation |

## Ce qui n’apparaît PAS dans les écarts

- aucune table métier manquante ;
- aucune colonne manquante ;
- aucun mauvais type métier observé ;
- aucune contrainte UNIQUE manquante ;
- aucune clé étrangère pointant vers une mauvaise table ;
- aucune règle `ON DELETE` incorrecte constatée.

## Décision finale

Les écarts restants sont **acceptés comme cosmétiques connus**.  
`doctrine:schema:validate` peut signaler Database ERROR sans bloquer l’exploitation du MVP local.  
Toute exécution future de `doctrine:schema:update --force` ou de SQL dérivé de `--dump-sql` est **refusée** sauf décision explicite de Kevin.

## Preuves de contrôles associés (19 juillet 2026)

Voir également les sorties collectées lors de la validation locale :

- migrations : 2 exécutées, aucune nouvelle ;
- lint:container OK ;
- lint:twig OK (17 templates) ;
- PHPUnit : 13 tests, 29 assertions, 1 ignoré ;
- HTTP : `GET /` 200, `GET /api/v1/health` 200, `GET /connexion` 200, `GET /api/v1/documents` 401 JSON.
