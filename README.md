# ERP

ERP is a modern ....

## Environnement de développement

### Pré-requis

* PHP 8.3
* Composer
* MySQL 8.3.0
* Symfony CLI

### Commande pour voir sa version php et Liste des extensions actives

```bash
php -v
php -m
```

Vous pouvez vérifier les pré-requis avec la commande suivante (depuis la CLI Symfony) :

```bash
symfony book:check-requirements
symfony check:requirements
```

### Commande pour installer les dépendances

placer-vous a la racine du projet

```bash
composer install
```

### Commande pour faire la mise à jour de composer

placer-vous a la racine du projet

```bash
composer update
```

### Commande pour Auditer des compsant

placer-vous a la racine du projet

```bash
composer audit
```

### Commande pour démarrer le serveur, lancer l'application et arrêter le serveur

placer-vous a la racine du projet

```bash
symfony serve -d
symfony open:local
symfony server:stop
```

### Commande pour ouvrir le projet dans VSCode

placer-vous a la racine du projet

```bash
code .
```

### Commande pour hacher un mot de passe

```bash
symfony console security:hash-password
```

### Commande pour créer une base de données, supprimer

```bash
symfony console doctrine:database:create
symfony console doctrine:database:drop --force
```

### Commande pour creer une entite et l'entite User

```bash
symfony console make:entity
symfony console make:user
```

### Commande pour générer des fichiers de migration

```bash
symfony console make:migration
```

### Commande pour effectuer des migrations

```bash
symfony console doctrine:migrations:migrate
```

### Commande pour mettre Installer translation

Placer-vous a la racine du projet

```bash
composer require symfony/translation
```

### Commande pour mettre à jour le fichier de traduction en/fr

Traduit en francais pour les text par defaut en angalis

```bash
symfony console translation:extract fr --force --domain=messages
```

Traduit en anglais pour les text par defaut en francais

```bash
symfony console translation:extract en --force --domain=messages
```

### Commande pour consommation de messages (exécution de travailleur)

https://symfony.com/doc/current/messenger.html

```bash
php bin/console messenger:consume async
php bin/console messenger:consume async -vv
```

### Commande pour mettre en place l'authetification avec JWT

```bash
composer require "lexik/jwt-authentication-bundle"
mkdir -p config/jwt
openssl genrsa -out config/jwt/private.pem -aes256 4096
openssl rsa -pubout -in config/jwt/private.pem -out config/jwt/public.pem
chmod 755 config/jwt
chmod 600 config/jwt/private.pem
chmod 644 config/jwt/public.pem
composer require api-platform/core
```
