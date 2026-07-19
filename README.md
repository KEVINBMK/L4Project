# SYSTRA — Système de traçabilité administrative

Projet tutoré L4 de **BITUBISHA MBEMBA KEVIN**.

> Conception et réalisation d’une application web de traçabilité administrative pour le suivi des documents, tâches, validations et responsabilités dans une direction publique : cas de la DANTIC du Ministère du Plan à Kinshasa.

## Contenu du projet

- `application/` : prototype Symfony complet ;
- `agents/` : agents de réflexion et agents techniques d’implémentation ;
- `contexte/` : notes terrain et cadrage ;
- `livrables_reflexion/` : analyse métier, MVP et modélisation ;
- `memoire_systra/` : mémoire, diagrammes et annexes ;
- `docs/architecture/` : architecture, sécurité, workflow et API ;
- `docs/implementation/` : rapports multi-agents et preuves de réalisation.

## Résultat livré

Le MVP permet de :

1. se connecter selon un rôle ;
2. enregistrer un document sans scanner son contenu ;
3. affecter une tâche ;
4. distinguer responsable officiel et exécutant réel ;
5. suivre le traitement et la transmission ;
6. valider à trois niveaux ;
7. retourner, rejeter ou bloquer avec motif ;
8. clôturer ou archiver ;
9. reconstituer l’historique complet ;
10. consulter un tableau de bord et exporter un rapport CSV.

## Démarrage rapide

```bash
cd application
cp .env.example .env.local
# Remplacer les valeurs change_me...
docker compose up -d --build
docker compose exec -T app php bin/console doctrine:migrations:migrate --no-interaction
```

Ouvrir ensuite `http://localhost:8080`.

La documentation complète se trouve dans `application/README.md`.
