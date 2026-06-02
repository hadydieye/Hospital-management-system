# Smart Hospital — Guide d'installation manuelle

## 📋 Prérequis

- **PHP** ≥ 7.2 (recommandé : 8.x)
- **MySQL** ou **MariaDB** ≥ 10.1
- Un navigateur web

## 🚀 Installation

### 1. Cloner / copier le projet

```bash
cd /chemin/vers/votre/serveur
# Copiez le dossier Hospital-Management-System dans votre serveur web
```

### 2. Créer la base de données

```bash
# Avec MySQL/MariaDB en ligne de commande :
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS myhmsdb;"
mysql -u root -p myhmsdb < myhmsdb.sql
```

Ou via phpMyAdmin :
1. Créez une base nommée `myhmsdb`
2. Importez le fichier `myhmsdb.sql`

### 3. Configuration

Éditez `include/config.php` si vos identifiants MySQL sont différents :

```php
define('DB_SERVER','localhost');
define('DB_USER','root');       // ← votre utilisateur MySQL
define('DB_PASS' ,'');          // ← votre mot de passe MySQL
define('DB_NAME', 'myhmsdb');
```

### 4. Lancer le serveur

#### Option A — Serveur PHP intégré (test rapide)

```bash
cd /chemin/vers/Hospital-Management-System
php -S 0.0.0.0:8080
```

Accès : http://localhost:8080

#### Option B — Apache / Nginx

Placez le dossier dans `/var/www/html/` (ou équivalent) :

```bash
sudo cp -r Hospital-Management-System /var/www/html/
```

Accès : http://localhost/Hospital-Management-System

## 👤 Comptes de test

### Administrateur
| Identifiant | Mot de passe |
|-------------|-------------|
| `admin` | `admin123` |

### Médecins (connexion onglet "Médecin" avec nom complet)
| Nom | Mot de passe |
|-----|-------------|
| Mamadou Diallo | mamadou123 |
| Aïssatou Bah | aissatou123 |
| Sékou Camara | sekou123 |
| Fatoumata Sidibé | fatoumata123 |
| Ibrahima Konaté | ibrahima123 |
| Mariam Soumah | mariam123 |
| Oumar Sylla | oumar123 |
| Kadiatou Diallo | kadiatou123 |

### Patients (connexion onglet "Patient" avec email)
| Email | Mot de passe |
|-------|-------------|
| mamadou.diallo@email.gn | patient123 |
| aminata.bah@email.gn | patient123 |
| souleymane.keita@email.gn | patient123 |
| kadiatou.camara@email.gn | patient123 |

## 📁 Structure des pages

| URL | Rôle |
|-----|------|
| `/index.php` | Page d'accueil (inscription patient / connexions) |
| `/index1.php` | Connexion patient seule |
| `/admin-panel.php` | Tableau de bord patient |
| `/admin-panel1.php` | Tableau de bord réceptionniste/admin |
| `/doctor-panel.php` | Tableau de bord médecin |
| `/services.html` | À propos |
| `/contact.php` | Contact |
