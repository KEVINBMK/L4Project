# Intégration de l’identité visuelle ministérielle SYSTRA

## Statut

**RÉUSSI AVEC RÉSERVE DE TEST ENVIRONNEMENTAL**

## Agents de référence

- **00 — Orchestrateur technique** : périmètre, absence de changement métier et contrôle final.
- **12 — Expert Interface Twig** : layouts, composants, responsive, accessibilité et animations légères.
- **14 — Expert Tests et qualité** : lint Twig, lint conteneur, syntaxe JavaScript et contrôles HTTP.
- **15 — Réviseur de code** : vérification de l’absence de logique métier dans Twig/JavaScript et de dépendance front supplémentaire.
- **16 — Agent d’intégration** : vérification des routes, assets et réponses HTTP.
- **17 — Expert Documentation** : documentation des ressources visuelles et de la nouvelle structure.

## Objectif réalisé

L’application reprend une identité proche du portail du Ministère du Plan tout en conservant une navigation interne adaptée à SYSTRA.

### Header

- fond blanc institutionnel ;
- barre nationale bleu-jaune-rouge ;
- emblème compact SYSTRA ;
- navigation horizontale métier ;
- menu mobile offcanvas ;
- header sticky avec ombre légère au défilement ;
- accès notifications, identité utilisateur et déconnexion.

### Footer

- dégradé bleu institutionnel ;
- coins supérieurs arrondis ;
- barre nationale ;
- armoiries de la RDC en filigrane ;
- lignes décoratives en arrière-plan ;
- logo officiel SYSTRA ;
- accès rapides, assistance et informations système.

### Pages publiques

- nouvelle page d’accueil avec logo officiel ;
- présentation claire du projet ;
- cartes fonctionnelles ;
- circuit administratif en cinq étapes ;
- page de connexion harmonisée.

### Animations

- apparition progressive des cartes et tableaux avec `IntersectionObserver` ;
- parallaxe léger limité aux éléments décoratifs ;
- compteurs animés sur le tableau de bord ;
- header réactif au défilement ;
- bouton de retour en haut ;
- désactivation automatique des mouvements avec `prefers-reduced-motion`.

## Fichiers créés

```text
application/public/images/README.md
application/public/images/branding/logo-systra-officiel.png
application/public/images/branding/embleme-systra.png
application/public/images/branding/armoiries-rdc-watermark.png
application/public/images/branding/systra-mark-192.png
application/public/images/backgrounds/network-pattern.svg
application/public/images/backgrounds/footer-lines.svg
application/public/images/decor/document-outline.svg
application/public/images/decor/folder-outline.svg
application/public/images/decor/workflow-outline.svg
application/public/js/app.js
application/templates/components/tricolor_bar.html.twig
application/templates/components/brand_lockup.html.twig
application/templates/components/public_navigation.html.twig
application/templates/components/app_navigation.html.twig
application/templates/components/decorative_background.html.twig
application/templates/components/institutional_footer.html.twig
```

## Fichiers modifiés

```text
application/templates/base.html.twig
application/templates/public_base.html.twig
application/templates/home/index.html.twig
application/templates/security/login.html.twig
application/templates/dashboard/index.html.twig
application/templates/components/sidebar.html.twig
application/public/styles/app.css
application/README.md
```

## Contrôles exécutés

| Contrôle | Résultat |
|---|---|
| `php bin/console lint:twig templates` | OK — 23 fichiers Twig valides |
| `php bin/console lint:container` | OK |
| `node --check public/js/app.js` | OK |
| `php bin/console debug:router` | OK — 23 routes reconnues |
| `GET /` | HTTP 200 |
| `GET /connexion` | HTTP 200 |
| `GET /api/v1/health` | HTTP 200, JSON attendu |
| CSS, JS, PNG et SVG via routeur de prévisualisation | HTTP 200 |

## Réserve

La suite PHPUnit n’a pas pu être exécutée dans l’environnement de génération, car les extensions PHP `dom`, `mbstring` et `xmlwriter` n’y sont pas disponibles. Aucun test n’a été désactivé ou modifié. Les contrôles HTTP ciblés ont confirmé que l’accueil, la connexion et l’API de santé fonctionnent après l’intégration.

Commande à exécuter dans Docker sur la machine de Kevin :

```bash
docker compose exec -T app php bin/phpunit
```

## Sécurité et périmètre

- aucune migration créée ou modifiée ;
- aucune entité ou règle métier modifiée ;
- aucune dépendance front ajoutée ;
- aucun secret affiché ;
- aucun `git add`, commit, push ou changement distant.
