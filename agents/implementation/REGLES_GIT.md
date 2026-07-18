# Règles Git des agents techniques

## Commandes interdites

Les agents n’exécutent jamais :

- `git add` ;
- `git commit` ;
- `git push` ;
- `git merge` ;
- `git rebase` ;
- `git tag` ;
- `git reset --hard` ;
- `git clean` ;
- création ou modification de Pull Request ;
- modification de `user.name`, `user.email` ou de toute configuration Git ;
- écriture directe sur `main` ou `master`.

Ils ne contournent pas ces règles avec un outil graphique, une API ou une autre commande.

## Commandes de lecture autorisées

Selon leur mission :

- `git status` et `git status --short` ;
- `git diff` et `git diff --stat` ;
- `git log` ;
- `git branch --show-current` ;
- `git show`.

Aucune commande de lecture ne doit être combinée à une écriture.

## Contrôle préalable

Avant toute modification, l’agent vérifie :

1. qu’il n’est pas sur `main` ou `master` ;
2. que les modifications préexistantes sont identifiées ;
3. que son périmètre ne les écrasera pas ;
4. qu’aucun secret ne sera ajouté.

S’il se trouve sur une branche protégée, il s’arrête et demande à Kevin d’effectuer le changement de branche.

## Remise à Kevin

Le compte rendu contient : état Git final, fichiers créés/modifiés, fichiers supprimés, tests, risques et message de commit suggéré. Le message est proposé mais jamais exécuté.
