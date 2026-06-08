# Smart Hospital — Système de Gestion Hospitalière

> Adaptation guinéenne du projet [Hospital Management System](https://github.com/kishan0725/Hospital-Management-System)

Application web de gestion hospitalière avec 3 rôles : **Patient**, **Médecin**, **Administrateur**. Prise de rendez-vous, prescriptions médicales, facturation PDF, gestion des médecins/patients.

## Démarrage rapide

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS myhmsdb"
mysql -u root myhmsdb < myhmsdb.sql
php -S 0.0.0.0:8000
```

Accès : [http://localhost:8000](http://localhost:8000)

## Comptes de test

| Rôle | Identifiant | Mot de passe |
|------|------------|-------------|
| Admin (Réceptionniste) | `admin` | `admin123` |
| Médecins (tous) | nom d'utilisateur (ex: `Mamadou`, `Aissatou`) | `doctor123` |
| Patients (tous) | email (ex: `mamadou.diallo@email.gn`) | `patient123` |

## Technologies

- **PHP 8.x** (procédural, sans framework)
- **MySQL / MariaDB**
- **Bootstrap 4.3**, jQuery 3.3.1, Popper 1.14.7
- **TCPDF** (génération de factures PDF)
- FontAwesome 4.7, SweetAlert2

## Fonctionnalités

### Patient
- Inscription et connexion
- Prise de rendez-vous par spécialité médicale
- Historique des rendez-vous et annulation
- Consultation des prescriptions
- Téléchargement de facture PDF

### Médecin
- Connexion par nom d'utilisateur
- Liste des rendez-vous avec annulation possible
- Prescription médicale (maladie, allergies, traitement)
- Recherche de patient par numéro de contact

### Administrateur
- Tableau de bord complet
- Gestion des médecins (ajout / suppression)
- Liste des patients, rendez-vous, prescriptions
- Consultation des messages du formulaire de contact
- Recherche par contact ou email

## Documentation

- [Guide d'installation (WAMP & Linux)](docs/SETUP-GUIDE.md)
- [Référence des fichiers](docs/CODE-REFERENCE.md)

## Structure du projet

```
├── index.php              # Page d'accueil (landing)
├── login.php              # Page d'authentification centralisée
├── patient-panel.php      # Dashboard patient
├── admin-panel.php        # Dashboard admin (réceptionniste)
├── doctor-panel.php       # Dashboard médecin
├── func.php               # Auth patient
├── func1.php              # Auth médecin
├── func2.php              # Inscription patient
├── func3.php              # Auth admin + CRUD docteur
├── appointment.php        # Création de rendez-vous
├── prescribe.php          # Prescription médicale
├── search.php             # Recherche patient (médecin)
├── contact.php            # Formulaire de contact
├── include/
│   ├── config.php         # Configuration DB + CSRF
│   └── checklogin.php     # Guards d'authentification
└── TCPDF/                 # Génération de factures PDF
```

## Licence

Projet open source — fork de [kishan0725/Hospital-Management-System](https://github.com/kishan0725/Hospital-Management-System)
