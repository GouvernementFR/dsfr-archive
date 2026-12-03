# Serveur Symfony de rendu Twig

Application PHP qui rend les composants Twig du DSFR. Elle lit les dossiers présents dans `releases/`.

PHP 8.2 ou plus récent et Composer sont requis. Le document root est `public/`. `var/` doit être accessible en écriture. Utiliser PHP-FPM ou Apache, pas un worker PHP qui conserve les classes d'une requête à l'autre.

Dans `.env.local` : `APP_ENV` (`preprod` ou `prod`), `APP_DEBUG=0` et `DSFR_RELEASES_DIR=releases`. `APP_SECRET` doit rester défini : Symfony l'exige pour démarrer, même sans authentification. La valeur `change-me` de `.env.example` suffit pour ce rendu.

## Première installation

Les scripts automatiques de Composer lancent `cache:clear` avant qu'une release soit en place. Les ignorer, puis préparer le cache de chaque version déjà présente dans `releases/` :

```bash
composer setup-env
composer install --no-dev --classmap-authoritative --no-scripts
APP_ENV=prod APP_DEBUG=0 DSFR_VERSION=2.0 php bin/console cache:warmup
```

`composer setup-env` crée `.env` à partir de `.env.example` s'il n'existe pas. Répéter `cache:warmup` une fois par dossier de `releases/`, avec le nom de ce dossier dans `DSFR_VERSION`.

## Cache d'une version

Chaque commande ne concerne qu'une version. Le cache est un dossier distinct par version.

`DSFR_VERSION` sert à `bin/console`. Une URL prend sa version dans le chemin, par exemple `/dsfr-twig/2.0/story/...`. Les URL sans version utilisent `DSFR_DEFAULT_VERSION`.

Pour une version qui n'a pas encore de cache, après avoir déposé `releases/<version>/` :

```bash
APP_ENV=prod APP_DEBUG=0 DSFR_VERSION=2.0 php bin/console cache:warmup
```

Remplacer `2.0` par le nom du dossier, par exemple `2.0.0-alpha.3.4`. En préproduction, utiliser `APP_ENV=preprod`.

## Mise à jour du serveur

Quand le code Symfony ou ses dépendances changent, réinstaller sans les scripts automatiques, puis reconstruire le cache de chaque version conservée. `cache:clear` ne vide que la version indiquée.

```bash
composer install --no-dev --classmap-authoritative --no-scripts
APP_ENV=prod APP_DEBUG=0 DSFR_VERSION=2.0 php bin/console cache:clear
APP_ENV=prod APP_DEBUG=0 DSFR_VERSION=2.0 php bin/console cache:warmup
APP_ENV=prod APP_DEBUG=0 DSFR_VERSION=2.1 php bin/console cache:clear
APP_ENV=prod APP_DEBUG=0 DSFR_VERSION=2.1 php bin/console cache:warmup
```

Ajouter une release sans changer le serveur ne demande pas ces nettoyages : déposer son dossier, puis lancer le `cache:warmup` de cette version.
