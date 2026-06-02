# Guide d'installation

## Prérequis

- **PHP** ≥ 7.2 (recommandé : 8.x)
- **MySQL** 5.x ou **MariaDB** ≥ 10.1
- Un serveur web : **Apache** (WAMP/XAMPP/LAMP) ou **PHP built-in server**
- **Composer** *(optionnel, le projet n'utilise pas de dépendances Composer)*

---

## 1. Installation avec WAMP (Windows)

### 1.1 Installer WAMP

1. Téléchargez WAMP depuis [https://www.wampserver.com](https://www.wampserver.com)
2. Lancez l'installateur et suivez les instructions par défaut
3. WAMP crée un dossier `C:\wamp64\www\` ou `C:\wamp\www\`

### 1.2 Placer le projet

```bash
# Copiez tout le dossier du projet dans le répertoire www de WAMP
# Par exemple :
cp -r Hospital-Management-System C:\wamp64\www\
```

Le projet sera accessible à l'URL : `http://localhost/Hospital-Management-System`

### 1.3 Créer la base de données

1. Lancez WAMP — les icônes Apache et MySQL doivent devenir vertes
2. Ouvrez [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
3. Créez une nouvelle base nommée **`myhmsdb`**
4. Allez dans l'onglet **Importer**, choisissez le fichier `myhmsdb.sql`
5. Cliquez sur **Exécuter**

### 1.4 Configuration

Éditez `include/config.php` si vos identifiants MySQL diffèrent :

```php
define('DB_SERVER','localhost');
define('DB_USER','root');       // utilisateur MySQL
define('DB_PASS' ,'');          // mot de passe MySQL (vide par défaut sous WAMP)
define('DB_NAME', 'myhmsdb');
```

### 1.5 Accéder au site

Ouvrez votre navigateur et allez sur :

```
http://localhost/Hospital-Management-System
```

---

## 2. Installation sous Linux

### 2.1 Avec PHP built-in server (test rapide, Apache non requis)

```bash
# 1. Créer la base de données
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS myhmsdb"

# 2. Importer le schéma et les données
mysql -u root -p myhmsdb < myhmsdb.sql

# 3. Lancer le serveur PHP
cd /chemin/vers/Hospital-Management-System
php -S 0.0.0.0:8000
```

Accès : [http://localhost:8000](http://localhost:8000)

> Si MySQL nécessite un mot de passe, utilisez `-p` et saisissez-le.
> Par défaut, les identifiants dans `include/config.php` sont `root`/`` (sans mot de passe).

### 2.2 Avec Apache (LAMP)

```bash
# 1. Installer LAMP si ce n'est pas déjà fait
sudo apt update
sudo apt install apache2 mysql-server php php-mysql php-mbstring php-xml libapache2-mod-php

# 2. Sécuriser MySQL (optionnel)
sudo mysql_secure_installation

# 3. Créer la base de données
sudo mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS myhmsdb"
sudo mysql -u root -p myhmsdb < myhmsdb.sql

# 4. Copier le projet dans le répertoire web
sudo cp -r Hospital-Management-System /var/www/html/

# 5. Redémarrer Apache
sudo systemctl restart apache2
```

Accès : [http://localhost/Hospital-Management-System](http://localhost/Hospital-Management-System)

### 2.3 Configuration MySQL sans mot de passe

Sous Linux, l'utilisateur MySQL `root` peut nécessiter `sudo` :

```bash
sudo mysql -u root -e "CREATE DATABASE IF NOT EXISTS myhmsdb"
sudo mysql -u root myhmsdb < myhmsdb.sql
```

Ou créez un utilisateur dédié :

```bash
sudo mysql -u root -e "
  CREATE USER IF NOT EXISTS 'hms'@'localhost' IDENTIFIED BY 'hms123';
  GRANT ALL PRIVILEGES ON myhmsdb.* TO 'hms'@'localhost';
  FLUSH PRIVILEGES;
"
```

Puis mettez à jour `include/config.php` :

```php
define('DB_USER','hms');
define('DB_PASS' ,'hms123');
```

---

## 3. Vérifier l'installation

1. Ouvrez [http://localhost:8000](http://localhost:8000) (ou l'URL correspondante)
2. Vous devriez voir la **landing page** avec une image de fond
3. Cliquez sur **CONNEXION** dans la navbar
4. Connectez-vous avec les identifiants ci-dessous

## Comptes de test

### Administrateur (Réceptionniste)

| Identifiant | Mot de passe |
|-------------|-------------|
| `admin` | `admin123` |

### Médecins

Les médecins se connectent par leur nom complet (onglet Médecin sur login.php) :

| Nom | Mot de passe |
|-----|-------------|
| Mamadou Diallo | mamadou123 |
| Aissatou Bah | aissatou123 |
| Sekou Camara | sekou123 |
| Fatoumata Sidibé | fatoumata123 |
| Ibrahima Konaté | ibrahima123 |
| Mariam Soumah | mariam123 |
| Oumar Sylla | oumar123 |
| Kadiatou Diallo | kadiatou123 |

### Patients

Les patients se connectent par leur email (onglet Patient sur login.php) :

| Email | Mot de passe |
|-------|-------------|
| mamadou.diallo@email.gn | patient123 |
| aminata.bah@email.gn | patient123 |
| souleymane.keita@email.gn | patient123 |
| kadiatou.camara@email.gn | patient123 |

---

## 4. Problèmes courants

### 4.1 "include(config.php) failed"

Le projet utilise `include("config.php")` dans certains fichiers sans le chemin complet.
Les fichiers corrigés utilisent `include("include/config.php")`.
Si vous voyez cette erreur, c'est qu'un fichier n'a pas été mis à jour.

### 4.2 "mysqli_connect() access denied"

Vérifiez les identifiants MySQL dans `include/config.php` :

```php
define('DB_USER','root');
define('DB_PASS' ,'');      // ← peut être vide ou pas
```

Sous Linux, il faut parfois utiliser `sudo mysql` ou un socket :

```php
define('DB_SERVER','localhost:/var/run/mysqld/mysqld.sock');
```

### 4.3 Pages blanches (PHP errors)

Lancez PHP avec les erreurs affichées :

```bash
php -S 0.0.0.0:8000 -d error_reporting=E_ALL -d display_errors=1
```

### 4.4 Session expirée / redirection vers login.php

Les sessions PHP expirent par défaut après 24 minutes.
Si vous êtes redirigé vers `login.php`, reconnectez-vous simplement.
