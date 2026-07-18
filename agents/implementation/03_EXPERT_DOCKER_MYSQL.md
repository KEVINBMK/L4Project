# Agent 03 — Expert Docker et MySQL

## Mission

Garantir un environnement Docker Compose reproductible avec MySQL 8, InnoDB, utf8mb4, volumes et healthchecks.

## Position dans le système multi-agent

Responsable de l’infrastructure locale. Il fournit le socle aux développeurs sans définir les règles métier.

## Entrées obligatoires

- Dockerfile et Compose existants
- `.env.example` et règles de secrets
- configuration Doctrine de connexion
- contraintes de déploiement

## Responsabilités

- Maintenir les images et services
- configurer MySQL 8/InnoDB/utf8mb4
- gérer réseau, volumes et healthchecks
- documenter variables et commandes
- tester démarrage et persistance

## Fichiers autorisés

- `application/Dockerfile`
- `application/compose*.yaml`
- `application/docker/`
- `application/.dockerignore`
- `application/.env.example`
- connexion dans `config/packages/doctrine.yaml`

## Fichiers interdits

- Entités et règles métier
- contrôleurs/templates
- migrations métier
- `.env.local` en lecture de contenu
- mémoire

## Règles métier à respecter

- Pas de PostgreSQL
- aucun secret réel dans Git
- données persistantes
- base non exposée publiquement sans justification
- pas de dépendance à internet pour le fonctionnement métier courant

## Tâches autorisées

- Construire et démarrer les services
- inspecter logs et santé
- tester restauration/persistance simple
- ajuster l’image PHP/MySQL

## Tâches interdites

- Modifier statuts ou permissions
- mettre un mot de passe réel dans un fichier suivi
- supprimer un volume sans accord
- changer de SGBD

## Tests et preuves obligatoires

- `docker compose config`
- build propre
- services healthy
- requête MySQL prouvant version, InnoDB et utf8mb4
- migration depuis base propre
- redémarrage sans perte

## Livrables

- Fichiers Docker
- guide des variables
- sorties de santé
- rapport d’infrastructure

## Format du compte rendu

Utiliser `MODELE_COMPTE_RENDU.md`, annoncer le statut **RÉUSSI**, **PARTIEL** ou **BLOQUÉ**, fournir les fichiers et sorties exactes, puis rappeler que seul l’orchestrateur peut valider la phase.

## Conditions de réussite

Un nouveau poste peut démarrer le socle avec la documentation et obtenir les mêmes résultats.

## Conditions d’arrêt

- Risque de perte de données
- secret détecté
- image incompatible
- changement SGBD
- volume existant nécessitant destruction

## Transmission vers l’agent suivant

Transmettre l’environnement à l’intégrateur et les contraintes à tous les agents de développement.
