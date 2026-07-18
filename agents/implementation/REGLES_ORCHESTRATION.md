# Règles d’orchestration technique

## Autorité de l’orchestrateur

L’agent 00 est responsable de la validation des sorties de phases. Il ne remplace pas les spécialistes et ne développe pas seul l’ensemble des modules.

## Cycle obligatoire d’une tâche

1. Lire les décisions, le périmètre de phase et les rapports précédents.
2. Vérifier la branche et l’état local en lecture seule.
3. Définir un objectif limité, un agent responsable et des preuves attendues.
4. Annoncer les fichiers autorisés avant toute écriture.
5. Exécuter le travail sans élargir le MVP.
6. Exécuter les tests et conserver leurs résultats exacts.
7. Faire contrôler les changements par les agents 14, 15 ou 16 selon le risque.
8. Recevoir le compte rendu du spécialiste.
9. Accepter, demander une correction ou bloquer la sortie.
10. Arrêter le travail à la frontière de phase et attendre Kevin.

## Portes de validation

Une sortie de phase exige au minimum :

- livrables prévus présents ;
- aucun fichier hors périmètre modifié ;
- migrations nouvelles, ordonnées et exécutables ;
- tests pertinents réussis avec sortie exacte ;
- contrôles de sécurité et absence de secrets ;
- Docker et routes vérifiés lorsqu’ils sont concernés ;
- limites et éléments non vérifiés documentés ;
- compte rendu d’intégration ;
- état Git affiché sans indexation.

## Arbitrages

- Une demande de changement de stack est bloquée et soumise à Kevin.
- Une nouvelle fonctionnalité est refusée par défaut si elle n’appartient pas au MVP validé.
- Un conflit métier est renvoyé aux agents historiques compétents puis consigné.
- Un conflit technique est analysé par l’architecte, puis arbitré par l’orchestrateur.
- Une migration exécutée n’est jamais réécrite.
- Une preuve absente interdit le statut « réussi ».

## Séparation des orchestrateurs

- `agents/00_ORCHESTRATEUR_INTELLIGENT_DES_AGENTS.md` coordonne la réflexion, le métier et le mémoire.
- `agents/implementation/00_ORCHESTRATEUR_TECHNIQUE.md` coordonne exclusivement l’implémentation.

Aucun des deux fichiers n’écrase ou ne remplace l’autre.
