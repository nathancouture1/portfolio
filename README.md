
# Portfolio

## À propos

Ce portfolio a été réalisé a la main, j'ai très peu utilisé l'IA (uniquement pour corriger ma base de système de filtrage des projets en js et pour corriger ma base pour afficher la barre en dessous des liens dans le header en js). Il est responsive en fonction des appareils utilisés.

Il présente mes réalisations : sites web, designs, audiovisuel, communication et graphisme.

Site en ligne : https://nathancouture.vercel.app

## Table des matières

- 🪧 [À propos](#à-propos)
- 📦 [Prérequis](#prérequis)
- 🚀 [Installation](#installation)
- 🛠️ [Utilisation](#utilisation)
- 🤝 [Contribution](#contribution)
- 🏗️ [Construit avec](#construit-avec)
- 📚 [Documentation](#documentation)
- 🏷️ [Gestion des versions](#gestion-des-versions)
- 📝 [Licence](#licence)

## Prérequis

- [PHP](https://www.php.net/docs.php) : exécute l'application (8.4 en production).
- [Composer](https://getcomposer.org/doc/) : installe les dépendances PHP.
- [Node.js et npm](https://nodejs.org/docs/latest/api/) : compilent les fichiers front (Node 22 en production).
- [MySQL](https://dev.mysql.com/doc/) : base de données locale.
- [Git](https://git-scm.com/doc) : récupère et versionne le code.

## Installation

```bash
git clone https://github.com/nathancouture1/portfolio.git
cd portfolio
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Renseigner les variables `DB_...` dans `.env`, puis créer les tables :

```bash
php artisan migrate
```

## Utilisation

### Serveur PHP

```bash
php artisan serve
```

### Serveur Vite

À lancer dans un second terminal.

```bash
npm run dev
```
Ou 

```bash
composer run dev
```
Pour lancer les deux à la fois.

### Compilation pour la production

```bash
npm run build
```

### Vérification des dépendances

```bash
composer audit
npm audit
```

## Contribution

### Créer une branche

```bash
git switch -c feature/ma-modification
```

### Enregistrer et envoyer les changements

```bash
git add .
git commit -m "Description de la modification"
git push -u origin feature/ma-modification
```

### Proposer la modification

Ouvrir une pull request vers `main` sur GitHub, puis la fusionner après vérification.

## Construit avec

### Langages & Frameworks

- [Laravel](https://laravel.com/docs) : framework PHP et vues Blade.
- [Vite](https://vite.dev/guide/) : compilation du CSS, du JavaScript et des médias.
- [JavaScript](https://developer.mozilla.org/fr/docs/Web/JavaScript) : filtres des projets et menu mobile.
- [Font Awesome](https://docs.fontawesome.com/) : icônes.

### Outils

#### CI

Aucun pipeline de tests automatisés n'est en place.

#### Déploiement

- [Vercel](https://vercel.com/docs) : hébergement, redéploiement à chaque `git push` sur `main`.
- [Docker](https://docs.docker.com/) et [FrankenPHP](https://frankenphp.dev/docs/) : image du serveur PHP.
- [TiDB Cloud](https://docs.pingcap.com/tidbcloud/) : base de données en ligne compatible MySQL.

Comptes nécessaires : GitHub (`nathancouture1`), Vercel et TiDB Cloud.

## Documentation

- [Laravel avec Vite](https://laravel.com/docs/vite)
- [Déployer Laravel sur Vercel avec Docker](https://vercel.com/kb/guide/laravel-php-with-docker)

## Gestion des versions

Afin de maintenir un cycle de publication clair et de favoriser la rétrocompatibilité, la dénomination des versions suit la spécification décrite par la [Gestion sémantique de version](https://semver.org/lang/fr/).

Les versions disponibles et les journaux des changements sont accessibles depuis [la page des Releases](https://github.com/nathancouture1/portfolio/releases).

## Licence

Voir le fichier [LICENSE](./LICENSE.md) du dépôt.
