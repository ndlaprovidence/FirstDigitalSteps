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
- Le hub Mercure, pour les mises à jour en temps réel (installation à l'étape 6, Docker n'est pas nécessaire)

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

## 3. Configurer l'environnement et la base de données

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

MERCURE_URL=http://127.0.0.1:3000/.well-known/mercure
MERCURE_PUBLIC_URL=http://127.0.0.1:3000/.well-known/mercure
MERCURE_JWT_SECRET="!ChangeThisMercureHubJWTSecretKey!"
MERCURE_JWT_ISSUER=https://localhost
```

La valeur de `serverVersion` doit correspondre à votre serveur de base de données. Utilisez par exemple `10.11-MariaDB` ou `11.8-MariaDB`.

Les variables Mercure :

| Variable | Rôle |
|---|---|
| `MERCURE_URL` | Adresse du hub utilisée par PHP pour publier |
| `MERCURE_PUBLIC_URL` | Adresse du hub utilisée par le navigateur pour écouter |
| `MERCURE_JWT_SECRET` | Clé de signature des jetons, identique à celle du hub |
| `MERCURE_JWT_ISSUER` | Émetteur des jetons, identique à `MERCURE_TRUSTED_ISSUERS` côté hub |

La clé Mercure ci-dessus est réservée au développement local.

Pour générer une clé secrète sur Linux :

```bash
openssl rand -hex 32
```

> Ne commitez jamais le fichier `.env.local` ni vos mots de passe.

## 4. Créer la structure de la base

Vérifiez d'abord la connexion à la base :

```bash
php bin/console doctrine:database:create --if-not-exists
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

## 6. Installer le hub Mercure (une seule fois)

Le salon se met à jour en direct grâce à un hub Mercure, à lancer en plus du serveur Symfony.

1. Ouvrez la page des versions : <https://github.com/dunglas/mercure/releases>
2. Dans **Assets**, téléchargez l'archive correspondant à votre système (évitez les fichiers `legacy`) :

| Système | Fichier |
|---|---|
| Windows 64 bits | `mercure_Windows_x86_64.zip` |
| Linux 64 bits | `mercure_Linux_x86_64.tar.gz` |
| Mac Apple Silicon | `mercure_Darwin_arm64.tar.gz` |
| Mac Intel | `mercure_Darwin_x86_64.tar.gz` |

3. Extrayez-la dans un dossier **en dehors du projet** (exemple : `C:\mercure` ou `~/mercure`).

## 7. Vérifier l'installation

Avant de lancer le site, vérifiez la configuration Symfony :

```bash
php bin/console about
php bin/console lint:container
php bin/console doctrine:schema:validate
```

## 8. Lancer l'application

L'application a besoin de deux programmes : le hub Mercure et le serveur Symfony.

### Terminal 1 : le hub Mercure

Ouvrez un terminal dans le dossier du hub.

**Windows (invite de commandes, cmd)**

```bat
set "SERVER_NAME=:3000"
set "MERCURE_PUBLISHER_JWT_KEY=!ChangeThisMercureHubJWTSecretKey!"
set "MERCURE_SUBSCRIBER_JWT_KEY=!ChangeThisMercureHubJWTSecretKey!"
set "MERCURE_TRUSTED_ISSUERS=https://localhost"
set "MERCURE_EXTRA_DIRECTIVES=playground"
mercure.exe run --config Caddyfile
```

**Windows (PowerShell)**

```powershell
$env:SERVER_NAME=':3000'
$env:MERCURE_PUBLISHER_JWT_KEY='!ChangeThisMercureHubJWTSecretKey!'
$env:MERCURE_SUBSCRIBER_JWT_KEY='!ChangeThisMercureHubJWTSecretKey!'
$env:MERCURE_TRUSTED_ISSUERS='https://localhost'
$env:MERCURE_EXTRA_DIRECTIVES='playground'
.\mercure.exe run --config Caddyfile
```

**Linux / macOS**

```bash
SERVER_NAME=':3000' \
MERCURE_PUBLISHER_JWT_KEY='!ChangeThisMercureHubJWTSecretKey!' \
MERCURE_SUBSCRIBER_JWT_KEY='!ChangeThisMercureHubJWTSecretKey!' \
MERCURE_TRUSTED_ISSUERS='https://localhost' \
MERCURE_EXTRA_DIRECTIVES='playground' \
./mercure run --config Caddyfile
```

Sur macOS, si le programme est bloqué au premier lancement : `xattr -d com.apple.quarantine ./mercure`

Laissez ce terminal ouvert.

### Terminal 2 : le serveur Symfony

À la racine du projet :

```bash
symfony server:start --no-tls -d
```

Ouvrez ensuite :

- Application : <http://localhost:8000>
- Page de test du hub : <http://127.0.0.1:3000/.well-known/mercure/debug/>
- Mailpit, si Docker est utilisé pour les services Symfony : <http://localhost:8025>

Pour vérifier le temps réel, ouvrez un salon dans deux navigateurs (ou une fenêtre privée) : l'arrivée ou l'expulsion d'un joueur doit apparaître sans recharger manuellement la page.

Pour consulter les logs :

```bash
php bin/console server:log
```

## 9. Rendre le site accessible sur le réseau local

Pour connaître l'adresse IP du serveur Linux :

```bash
hostname -I
```

Les autres appareils doivent aussi pouvoir joindre le hub. Dans `.env.local`, remplacez `127.0.0.1` par cette adresse :

```dotenv
MERCURE_URL=http://<adresse-ip-du-serveur>:3000/.well-known/mercure
MERCURE_PUBLIC_URL=http://<adresse-ip-du-serveur>:3000/.well-known/mercure
```

Lancez le hub (voir étape 8), puis le serveur Symfony :

```bash
symfony server:stop
symfony server:start --no-tls --allow-all-ip -d
```

Vous pouvez ensuite ouvrir, depuis un autre poste :

```text
http://<adresse-ip-du-serveur>:8000
```

Autorisez également les ports `8000/tcp` et `3000/tcp` dans le pare-feu :

```bash
sudo ufw allow 8000/tcp
sudo ufw allow 3000/tcp
```

> Cette méthode utilise le serveur de développement Symfony et le mode `playground` de Mercure, sur un réseau de confiance uniquement. Pour une installation permanente ou publique, utilisez Apache ou Nginx avec PHP-FPM, configurez la racine du virtual host sur le dossier `public/`, retirez le mode `playground` (le salon écoute sans jeton : adaptez alors la configuration du hub) et changez les clés.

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

### Le salon ne se met pas à jour

| Problème | À vérifier |
|---|---|
| Connexion refusée | Le hub est lancé et le port 3000 est libre |
| `a JWT key or the URL of a JWK Set must be provided` | Les variables n'ont pas été définies : utilisez les commandes correspondant à votre terminal (cmd ou PowerShell) |
| Erreur 401 | La clé et l'émetteur sont identiques dans `.env.local` et dans la commande du hub |
| La page ne se met pas à jour | La requête `mercure` reste ouverte dans l'onglet Réseau (F12) |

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