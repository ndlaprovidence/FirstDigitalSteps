# First Digital Steps

Application web Symfony destinée à la création de diaporamas, de thèmes et de questions à choix multiples.

## Prérequis

Avant l'installation, vérifiez que les logiciels suivants sont disponibles :

- PHP **8.4 ou supérieur**
- Composer
- MariaDB ou MySQL
- L'extension PHP `pdo_mysql`
- Symfony CLI (recommandée) ou le serveur web de votre choix
- Git

Vérifiez les versions installées :

```bash
php -v
composer --version
php -m | grep pdo_mysql
symfony -v
```

## 1. Récupérer le projet

```bash
git clone <URL_DU_DEPOT>
cd FirstDigitalSteps
```

Remplacez `<URL_DU_DEPOT>` par l'adresse réelle du dépôt Git.

## 2. Installer les dépendances PHP

```bash
composer install
```

Cette commande installe les bibliothèques Symfony et exécute les scripts nécessaires au projet.

## 3. Configurer la base de données

Connectez-vous à MariaDB/MySQL avec un compte administrateur :

```bash
mysql -u root -p
```

Créez ensuite une base et un utilisateur dédiés :

```sql
CREATE DATABASE FDS CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'fds_user'@'localhost' IDENTIFIED BY 'VotreMotDePasse';
GRANT ALL PRIVILEGES ON FDS.* TO 'fds_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

Créez ensuite un fichier `.env.local` à la racine du projet. Il est ignoré par Git et permet de conserver les informations propres à votre installation :

```dotenv
APP_ENV=dev
APP_SECRET=<clé-aléatoire-à-générer>

DATABASE_URL="mysql://fds_user:VotreMotDePasse@127.0.0.1:3306/FDS?serverVersion=11.8-MariaDB&charset=utf8mb4"

MAILER_DSN=null://null
```

La valeur de `serverVersion` doit correspondre à votre serveur de base de données. Utilisez par exemple `10.11-MariaDB` ou `11.8-MariaDB`.

Pour générer une clé secrète sur Linux :

```bash
openssl rand -hex 32
```

> Ne commitez jamais le fichier `.env.local` ni vos mots de passe.

## 4. Créer la structure de la base

Vérifiez d'abord la connexion à la base :

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

La seconde commande applique les migrations présentes dans le dossier `migrations/`.

Pour charger les comptes de démonstration :

```bash
php bin/console doctrine:fixtures:load
```

Attention : cette commande supprime les données déjà présentes dans la base.

Les comptes de démonstration sont :

| Rôle | Adresse e-mail | Mot de passe |
|---|---|---|
| Utilisateur | `user@example.com` | `user` |
| Administrateur | `admin@example.com` | `admin` |
| Super administrateur | `superadmin@example.com` | `superadmin` |

Changez immédiatement les mots de passe lorsqu'il s'agit d'une installation accessible depuis plusieurs postes.

## 5. Préparer les fichiers publics

Installez les assets et les dépendances de la zone AssetMapper :

```bash
php bin/console assets:install
php bin/console importmap:install
```

Le dossier `public/uploads/slides/` est utilisé pour les images téléversées. Il doit exister et être accessible en écriture par le serveur web :

```bash
mkdir -p public/uploads/slides
chmod -R 775 public/uploads
```

## 6. Vérifier l'installation

Avant de lancer le site, vérifiez la configuration Symfony :

```bash
php bin/console about
php bin/console lint:container
php bin/console doctrine:schema:validate
```

Lancez ensuite l'application :

```bash
symfony serve -d
```

Ouvrez ensuite :

- Application : <http://localhost:8000>
- Mailpit, si Docker est utilisé pour les services Symfony : <http://localhost:8025>

Pour consulter les logs :

```bash
php bin/console server:log
```

## 7. Rendre le site accessible sur le réseau local

Pour permettre à d'autres appareils d'accéder au serveur depuis le réseau :

```bash
symfony server:start --allow-all-ip
```

Vous pouvez ensuite ouvrir, depuis un autre poste :

```text
http://<adresse-ip-du-serveur>:8000
```

Pour connaître l'adresse IP du serveur Linux :

```bash
hostname -I
```

Autorisiez également le port `8000/tcp` dans le pare-feu :

```bash
sudo ufw allow 8000/tcp
```

> Cette méthode utilise le serveur de développement Symfony. Pour une installation permanente ou publique, utilisez Apache ou Nginx avec PHP-FPM et configurez la racine du virtual host sur le dossier `public/`.

## Mise à jour

Depuis la racine du projet :

```bash
git pull
composer install
php bin/console doctrine:migrations:migrate
php bin/console cache:clear
php bin/console assets:install
php bin/console importmap:install
```

## Dépannage

### Vérifier la connexion à la base

```bash
php bin/console doctrine:query:sql "SELECT 1"
```

### Erreur de permissions sur les fichiers

```bash
sudo chown -R $USER:www-data var public/uploads
sudo chmod -R 775 var public/uploads
```

Adaptez `www-data` au compte utilisé par votre serveur web.

### Vider le cache

```bash
php bin/console cache:clear
```

### Consulter les journaux Symfony

Les erreurs principales sont enregistrées dans :

```text
var/log/dev.log
```

## Tests

Pour lancer la suite de tests :

```bash
php bin/phpunit
```