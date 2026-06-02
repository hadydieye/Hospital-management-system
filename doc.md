# Hospital Management System — Documentation complète

## 1. Vue d'ensemble

**Nom :** Hospital Management System (HMS)  
**Nom de marque :** Smart Hospital (adaptation guinéenne)  
**Technologies :** PHP 7.2+ / PHP 8.x, MySQL / MariaDB, HTML5, CSS3, JavaScript (jQuery), Bootstrap 4.3, FontAwesome, TCPDF  
**Architecture :** Application web **monolithique sans framework** — fichiers PHP procéduraux en fichiers plats  
**Emplacement du projet :** `/home/attacker/PHP/Hospital-Management-System/`

---

## 2. Structure du dépôt

```
Hospital-Management-System/
├── index.php              # Page d'accueil (landing) — inscription patient / login doctor / login admin
├── index1.php             # Page de login Patient standalone
├── admin-panel.php        # Tableau de bord Patient (booking, historique, prescriptions, bill PDF)
├── admin-panel1.php       # Tableau de bord Réceptionniste/Admin (gestion doctors/patients/rdv)
├── doctor-panel.php       # Tableau de bord Médecin (rendez-vous, prescriptions)
├── prescribe.php          # Formulaire de prescription (interface médecin)
├── search.php             # Recherche patient (doctor panel)
├── contact.php            # Traitement POST du formulaire de contact
├── contact.php           # Page statique Contact
├── contact.css            # CSS de la page Contact
├── services.html          # Page statique About Us / Services
├── logout.php             # Déconnexion patient → redirige vers index1.php
├── logout1.php            # Déconnexion docteur/admin → redirige vers index.php
├── error.php              # Page d'erreur "Identifiants invalides"
├── error1.php             # Page d'erreur "Mots de passe non concordants"
├── error2.php             # Page d'erreur "Identifiants invalides (admin/doctor)"
├── func.php               # Authentification patient + requêtes SQL (insert doctor / update payment)
├── func1.php              # Authentification médecin + fonctions display_docs() + display_admin_panel()
├── func2.php              # Inscription patient + update payment + display_admin_panel()
├── func3.php              # Authentification admin + fonctions display_docs()
├── newfunc.php            # Fonctions display_docs() avec data-value + data-spec + display_specs() + update_data
├── appsearch.php          # Recherche appointments (admin)
├── doctorsearch.php       # Recherche médecins par email (admin)
├── patientsearch.php      # Recherche patients par téléphone (admin)
├── messearch.php          # Recherche messages de contact par téléphone (admin)
├── appointment.php        # Traitement POST création rendez-vous (admin panel)
├── myhmsdb.sql            # Schéma SQL complet + données d'exemple
├── composer.json          # Fichier vide (projet non-Composer, dépendances zipées)
├── header.php             # Template navbar utilisateur (dashboard utilisateur — include/)
├── footer.php             # Template footer (include/)
├── include/
│   ├── config.php         # Configuration DB (DB_SERVER, DB_USER, DB_PASS, DB_NAME=myhmsdb)
│   ├── checklogin.php     # Fonction check_login() (non utilisée dans les fichiers actifs)
│   ├── header.php         # Navbar dynamique utilisateur (lit $_SESSION['id'])
│   ├── footer.php         # Footer générique
│   ├── sidebar.php        # Sidebar navigation (dashboard/booking/history)
│   └── setting.php        # Panneau Style Selector thème UI (non actif)
├── master/                # Dossier présent — contenu non utilisé dans le flux principal
├── CSS/
│   └── style1.css         # Styles page d'accueil / login
├── style2.css             # Styles page index1.php (login patient)
├── style.css              # Styles admin-panel / doctor-panel
├── contact.css            # Styles page Contact
├── js/                    # Scripts JS frontend
├── images/                # Images du site (favicon, sweet.jpg, ambulance1.png, avatar-1.jpg…)
├── img/                   # Images diverses
├── bodybg/                # Fonds d'écran
├── fonts/                 # Polices web
├── font-awesome-4.7.0/    # FontAwesome 4.7 compilé localement
├── font-awesome/          # FontAwesome (autre version, chemin alternatif)
├── vendor/
│   └── fontawesome/       # FontAwesome logé ici aussi
├── plugins/               # Plugins jQuery/Bootstrap additionnels
├── fonts/                 # Polices Bootstrap/FontAwesome
├── color/                  # Fichiers couleur CSS
├── TCPDF/                 # Librairie TCPDF pour génération de factures PDF
├── .git/                  # Dépôt git
└── README.md              # Documentation du projet original
```

---

## 3. Base de données

### 3.1 Connexion

Tous les fichiers PHP se connectent directement à la base avec :

```php
mysqli_connect("localhost", "root", "", "myhmsdb");
```

Le fichier `include/config.php` centralise ces paramètres dans des constantes :

```php
define('DB_SERVER', 'localhost');
define('DB_USER',   'root');
define('DB_PASS',   '');
define('DB_NAME',   'myhmsdb');
```

### 3.2 Schéma — 6 tables

| Table | Description | Clé primaire |
|---|---|---|
| `patreg` | Patients enregistrés | `pid` (AI) |
| `doctb` | Médecins enregistrés | `username` |
| `admintb` | Comptes administrateurs | `username` |
| `appointmenttb` | Rendez-vous | `ID` (AI) |
| `prestb` | Prescriptions médicales | composée (`doctor`, `pid`, `ID`) |
| `contact` | Messages/feedback utilisateurs | pas de PK explicite |

### 3.3 Détails des tables

#### `patreg` (Patients)

```sql
pid        INT(11)     AUTO_INCREMENT  PK
fname      VARCHAR(20) NOT NULL
lname      VARCHAR(20) NOT NULL
gender     VARCHAR(10) NOT NULL
email      VARCHAR(30) NOT NULL
contact    VARCHAR(15) NOT NULL
password   VARCHAR(255) NOT NULL
cpassword  VARCHAR(255) NOT NULL
```

#### `doctb` (Médecins)

```sql
username   VARCHAR(50) NOT NULL  PK
password   VARCHAR(255) NOT NULL
email      VARCHAR(50) NOT NULL
spec       VARCHAR(50) NOT NULL
docFees    INT(10)     NOT NULL
```

Spécialisations présentes dans les données d'exemple : `Médecine Générale`, `Pédiatrie`, `Maternité / Gynécologie`, `Cardiologie`, `Paludologie`.

#### `admintb` (Administrateurs)

```sql
username   VARCHAR(50) NOT NULL  PK
password   VARCHAR(255) NOT NULL

#### `appointmenttb` (Rendez-vous)

```sql
pid          INT(11)      NOT NULL
ID           INT(11)      NOT NULL  PK, AUTO_INCREMENT
fname        VARCHAR(20)  NOT NULL
lname        VARCHAR(20)  NOT NULL
gender       VARCHAR(10)  NOT NULL
email        VARCHAR(30)  NOT NULL
contact      VARCHAR(15)  NOT NULL
doctor       VARCHAR(30)  NOT NULL
docFees      INT(5)       NOT NULL
appdate      DATE         NOT NULL
apptime      TIME         NOT NULL
userStatus   INT(5)       NOT NULL  -- 1 = confirmé par patient, 0 = annulé par patient
doctorStatus INT(5)       NOT NULL  -- 1 = confirmé par docteur, 0 = annulé par docteur
```

#### `prestb` (Prescriptions)

```sql
doctor      VARCHAR(50)  NOT NULL
pid         INT(11)      NOT NULL
ID          INT(11)      NOT NULL
fname       VARCHAR(50)  NOT NULL
lname       VARCHAR(50)  NOT NULL
appdate     DATE         NOT NULL
apptime     TIME         NOT NULL
disease     VARCHAR(250) NOT NULL
allergy     VARCHAR(250) NOT NULL
prescription VARCHAR(1000) NOT NULL
```

#### `contact` (Messages)

```sql
name     VARCHAR(30)  NOT NULL
email    TEXT         NOT NULL
contact VARCHAR(10)  NOT NULL
message  VARCHAR(200) NOT NULL
```

### 3.4 Données d'exemple pré-remplies

- **11 patients** (`Ram Kumar`, `Alia Bhatt`, `Shahrukh Khan`, `Kishan Lal`, `Gautam Shankararam`, etc.)
- **8 médecins** (`ashok`, `arun`, `Dinesh`, `Ganesh`, `Kumar`, `Amit`, `Abbis`, `Tiwary`) avec spécialisations et tarifs
- **13 rendez-vous** incluant statuts `userStatus`/`doctorStatus`
- **4 prescriptions** (vers `prestb`)
- **9 messages** de contact

---

## 4. Modules du projet

### 4.1 Module Patient

**Accès :** `http://localhost:8000/index.php` (onglet Patient) ou `http://localhost:8000/index1.php`

#### Inscription (index.php → onglet Patient)

- Formulaire : `method="post" action="func2.php"` depuis `index.php`
- Champs : `fname`, `lname`, `email`, `contact` (10 chiffres), `password`, `cpassword`, `gender`
- JS : vérification mot de passe en temps réel (`check()`), longueur min 6 (`checklen()`), lettres uniquement au clavier (`alphaOnly()`)
- Si `password == cpassword` → insertion dans `patreg` → redirection vers `admin-panel.php` (lancé la vue patient)
- Si mismatch → redirection vers `error1.php`

#### Connexion (index1.php)

- Formulaire : `method="POST" action="func.php"` avec champs `email`, `password2`
- `func.php` recherche dans `patreg` par `email` + `password`
- Si OK : session créée (`pid`, `username`, `fname`, `lname`, `gender`, `contact`, `email`) → `Location: admin-panel.php`
- Si KO : `alert('Invalid Username or Password!')` → `index1.php`

#### Dashboard Patient (`admin-panel.php`, quand connecté via `func.php`)

Onglets disponibles :

| Onglet | Description |
|---|---|
| Dashboard | Résumé avec liens rapides |
| Book Appointment | Créer un rendez-vous |
| Appointment History | Liste de ses rendez-vous passés et à venir |
| Prescriptions | Liste de ses prescriptions + paiement / téléchargement PDF |

**Création de rendez-vous :**
- Formulaire dans l'onglet "Book Appointment" de `admin-panel.php`
- Sélection par spécialisation (JS filtre) puis sélection du médecin
- Frais de consultation auto-rempli depuis `data-value` sur l'option
- Date + heure dans le futur uniquement
- Vérification de non-conflit : `select apptime from appointmenttb where doctor='$doctor' and appdate='$appdate' and apptime='$apptime'`
- Insertion avec `userStatus=1`, `doctorStatus=1`
- POST vers `action="admin-panel.php"` (traitement inline dans `admin-panel.php:18-66`)

**Annulation de rendez-vous (patient) :**
- `admin-panel.php?ID=X&cancel=update` → `UPDATE appointmenttb SET userStatus=0 WHERE ID=X`
- Affiche "Cancelled by You" dans le statut

**Historique des rendez-vous :**
- Requête : `select ID,doctor,docFees,appdate,apptime,userStatus,doctorStatus from appointmenttb where fname='$fname' and lname='$lname'`
- Statuts affichés :
  - `userStatus=1 && doctorStatus=1` → **Active**
  - `userStatus=0 && doctorStatus=1` → **Cancelled by You**
  - `userStatus=1 && doctorStatus=0` → **Cancelled by Doctor**

**Prescriptions du patient :**
- Requête : `select doctor,ID,appdate,apptime,disease,allergy,prescription from prestb where pid='$pid'`
- Bouton "Pay Bill" → génère un PDF avec TCPDF (`generate_bill()` dans `admin-panel.php:82-139`)
- Le PDF inclut : nom patient, nom médecin, date/rdv, maladie, allergies, prescription, frais payés

**Génération PDF (TCPDF) :**
- `generate_bill()` fait un `INNER JOIN` entre `prestb` et `appointmenttb` sur `ID`
- Utilise `TCPDF/tcpdf.php` inclut localement
- Output : fichier `bill.pdf` affiché inline (`'I'`)

---

### 4.2 Module Médecin

**Accès :** `http://localhost:8000/index.php` (onglet Doctor) → login vers `func1.php` → `Location: doctor-panel.php`

#### Comptes médecin par défaut

| Username | Password | Spécialisation | Frais |
|---|---|---|---|
| ashok | ashok123 | General | 500 |
| arun | arun123 | Cardiologist | 600 |
| Dinesh | dinesh123 | General | 700 |
| Ganesh | ganesh123 | Pediatrician | 550 |
| Kumar | kumar123 | Pediatrician | 800 |
| Amit | amit123 | Cardiologist | 1000 |
| Abbis | abbis123 | Neurologist | 1500 |
| Tiwary | tiwary123 | Pediatrician | 450 |

#### Connexion médecin (`func1.php`)

- `$_POST['username3']` + `$_POST['password3']`
- Authentifie sur `doctb` → `$_SESSION['dname'] = username`
- Redirection vers `doctor-panel.php`

#### Dashboard Médecin (`doctor-panel.php`)

Onglets :

| Onglet | Description |
|---|---|
| Dashboard | Liens rapides vers Appointments, Prescription List |
| Appointments | Liste des rendez-vous de ce médecin + action Cancel + Prescribe |
| Prescription List | Liste des prescriptions que ce médecin a émises |

**Annulation de rendez-vous (médecin) :**
- `doctor-panel.php?ID=X&cancel=update` → `UPDATE appointmenttb SET doctorStatus=0 WHERE ID=X`
- Affiche "Cancelled by You" (vu du médecin)

**Recherche patient (dans navbar du doctor-panel) :**
- `search.php` — search by **contact number** filtré par `doctor='$docname'`

**Émission de prescription (`prescribe.php`)** :
- Accessible depuis `doctor-panel.php` onglet Appointments bouton "Prescribe"
- Paramètres passés en GET : `pid`, `ID`, `fname`, `lname`, `appdate`, `apptime`
- Formulaire POST vers `prescribe.php` avec champs : `disease`, `allergy`, `prescription`
- Insère dans `prestb` : `doctor, pid, ID, fname, lname, appdate, apptime, disease, allergy, prescription`

---

### 4.3 Module Administrateur / Réceptionniste

**Accès :** `http://localhost:8000/index.php` (onglet Receptionist) → login vers `func3.php` → `admin-panel1.php`

#### Compte admin par défaut

| Username | Password |
|---|---|
| admin | admin123 |

> Note : l'onglet est nommé "Receptionist" dans la page d'accueil mais utilise `admintb`.

#### Connexion admin (`func3.php`)

- `$_POST['username1']` + `$_POST['password2']`
- Authentifie sur `admintb` → `$_SESSION['username']` → `Location: admin-panel1.php`

#### Dashboard Admin (`admin-panel1.php`)

Onglets :

| Onglet | Description |
|---|---|
| Dashboard | Vue d'ensemble (liens rapides) |
| Doctor List | Liste tous les médecins (nom, spécialisation, email, password, fees) + recherche par email |
| Patient List | Liste tous les patients (pid, nom, genre, email, téléphone, password) + recherche par téléphone |
| Appointment Details | Liste tous les rendez-vous + statut + recherche par téléphone |
| Prescription List | Toutes les prescriptions du système |
| Add Doctor | Ajouter un nouveau médecin |
| Delete Doctor | Supprimer un médecin par email |
| Queries | Voir tous les messages de contact + recherche par téléphone |

**Ajout de médecin :**
- Champs : `doctor` (nom), `dpassword`, `cdpassword` (vérif), `demail`, `special` (select : General/Cardiologist/Neurologist/Pediatrician), `docFees`
- JS de vérification de mot de passe
- Insert dans `doctb` : `(username, password, email, spec, docFees)`

**Suppression de médecin :**
- Champ : `demail` → `DELETE FROM doctb WHERE email='$demail'`

---

## 5. Flux d'authentification

```
Page d'accueil (index.php)
  ├── [Onglet Patient] ──► inscription (func2.php) ──► admin-panel.php (dashboard patient)
  │                     └── ou login existant (func.php)   ────┘
  ├── [Onglet Doctor]  ──► login médecin (func1.php) ───► doctor-panel.php
  └── [Onglet Admin]   ──► login admin (func3.php)  ───► admin-panel1.php

Page login patient standalone (index1.php) ──► func.php ──► admin-panel.php

Déconnexion :
  logout.php  → patient → index1.php
  logout1.php → doctor/admin → index.php
```

---

## 6. Cycle de vie d'un rendez-vous / prescription

```
1. Patient choisit un médecin, date, heure → admin-panel.php
2. INSERT INTO appointmenttb (userStatus=1, doctorStatus=1)
3. → Rendez-vous est "Active"
4. Médecin consulte ses rendez-vous (doctor-panel.php)
5. Médecin clique "Prescribe" → prescribe.php
6. Médecin remplit : disease, allergy, prescription
7. INSERT INTO prestb
8. Patient/Admin peuvent consulter → facturation PDF via TCPDF
9. Patient ou médecin peut annuler :
   - Patient annule  → userStatus=0
   - Médecin annule → doctorStatus=0
```

---

## 7. Sécurité — État actuel ⚠️

| Aspect | État |
|---|---|---|
| Mots de passe | **Hachés** avec `password_hash()` / `password_verify()` — bcrypt |
| Requêtes SQL | **Requêtes préparées** (mysqli_prepare + bind_param) — injection SQL éliminée |
| Protection CSRF | **Token CSRF** sur tous les formulaires POST |
| Validation côté serveur | **Active** — regex téléphone guinéen, vérification email unique, validation dates |
| Sessions | **Session régénérée** après chaque login (`session_regenerate_id(true)`) |
| Échappement HTML | `htmlspecialchars()` sur tous les `echo $row['field']` |
| Authentification include/checklogin.php | **Appelée** dans chaque panel (`check_patient_auth()`, `check_doctor_auth()`, `check_admin_auth()`) |
| Fichiers include/ | `header.php`, `footer.php`, `sidebar.php`, `setting.php` — contenu mort non utilisé |

---

## 8. Fonctions PHP réutilisées

### `display_docs()` — définie dans 3 fichiers

| Fichier | Version |
|---|---|
| `func.php` :43 | Appelle `$row['name']` (inexistant — bug : devrait être `$row['username']`) |
| `func1.php` :39 | Appelle `$row['name']` (inexistant — même bug) |
| `newfunc.php` :53 | **Correcte** — appelle `$row['username']`, `$row['docFees']`, `$row['spec']`, génère `data-value` + `data-spec` |

### `display_specs()` — uniquement dans `newfunc.php` :42

```php
function display_specs() {
    $query = "select distinct(spec) from doctb";
    // Génère des <option> pour la liste des spécialisations
}
```

### `generate_bill()` — `admin-panel.php` :82

Joint `prestb` + `appointmenttb` sur `ID` + `pid` pour générer le HTML du PDF.

### `display_admin_panel()` — définie 3 fois

| Fichier | Utilisation |
|---|---|
| `func.php` :66 | Jamais appelée explicitement |
| `func1.php` :62 | Jamais appelée explicitement |
| `func2.php` :70 | Jamais appelée explicitement |

Ces trois fonctions génèrent du HTML complet identique — **code mort**.

---

## 9. Fichiers et routes

| Fichier | Route | Rôle |
|---|---|---|
| `index.php` | `/` | Page d'accueil + registration/login |
| `index1.php` | `/index1.php` | Login patient standalone |
| `admin-panel.php` | `/admin-panel.php` | Dashboard Patient |
| `admin-panel1.php` | `/admin-panel1.php` | Dashboard Admin/Receptionist |
| `doctor-panel.php` | `/doctor-panel.php` | Dashboard Médecin |
| `prescribe.php` | `/prescribe.php` | Formulaire prescription médecin |
| `func.php` | — (include) | Auth patient + CRUD doctors + update payment |
| `func1.php` | — (include) | Auth médecin + display_docs() |
| `func2.php` | — (include) | Inscription patient + display_docs() |
| `func3.php` | — (include) | Auth admin + display_docs() |
| `newfunc.php` | — (include) | display_specs() + display_docs() corrigé + update_data |
| `search.php` | — (POST) | Recherche patient par contact (doctor navbar) |
| `appsearch.php` | — (POST) | Recherche appointment par contact (admin) |
| `doctorsearch.php` | — (POST) | Recherche médecin par email (admin) |
| `patientsearch.php` | — (POST) | Recherche patient par contact (admin) |
| `messearch.php` | — (POST) | Recherche message par contact (admin) |
| `contact.php` | — (POST) |# Hospital Management System — Documentation complète

## 1. Vue d'ensemble

**Nom :** Hospital Management System (HMS)  
**Nom de marque :** Smart Hospital (adaptation guinéenne)  
**Technologies :** PHP 7.2+ / PHP 8.x, MySQL / MariaDB, HTML5, CSS3, JavaScript (jQuery), Bootstrap 4.3, FontAwesome, TCPDF  
**Architecture :** Application web **monolithique sans framework** — fichiers PHP procéduraux en fichiers plats  
**Emplacement du projet :** `/home/attacker/PHP/Hospital-Management-System/`

---

## 2. Structure du dépôt

```
Hospital-Management-System/
├── index.php              # Page d'accueil (landing) — inscription patient / login doctor / login admin
├── index1.php             # Page de login Patient standalone
├── admin-panel.php        # Tableau de bord Patient (booking, historique, prescriptions, bill PDF)
├── admin-panel1.php       # Tableau de bord Réceptionniste/Admin (gestion doctors/patients/rdv)
├── doctor-panel.php       # Tableau de bord Médecin (rendez-vous, prescriptions)
├── prescribe.php          # Formulaire de prescription (interface médecin)
├── search.php             # Recherche patient (doctor panel)
├── contact.php            # Traitement POST du formulaire de contact
├── contact.php           # Page statique Contact
├── contact.css            # CSS de la page Contact
├── services.html          # Page statique About Us / Services
├── logout.php             # Déconnexion patient → redirige vers index1.php
├── logout1.php            # Déconnexion docteur/admin → redirige vers index.php
├── error.php              # Page d'erreur "Identifiants invalides"
├── error1.php             # Page d'erreur "Mots de passe non concordants"
├── error2.php             # Page d'erreur "Identifiants invalides (admin/doctor)"
├── func.php               # Authentification patient + requêtes SQL (insert doctor / update payment)
├── func1.php              # Authentification médecin + fonctions display_docs() + display_admin_panel()
├── func2.php              # Inscription patient + update payment + display_admin_panel()
├── func3.php              # Authentification admin + fonctions display_docs()
├── newfunc.php            # Fonctions display_docs() avec data-value + data-spec + display_specs() + update_data
├── appsearch.php          # Recherche appointments (admin)
├── doctorsearch.php       # Recherche médecins par email (admin)
├── patientsearch.php      # Recherche patients par téléphone (admin)
├── messearch.php          # Recherche messages de contact par téléphone (admin)
├── appointment.php        # Traitement POST création rendez-vous (admin panel)
├── myhmsdb.sql            # Schéma SQL complet + données d'exemple
├── composer.json          # Fichier vide (projet non-Composer, dépendances zipées)
├── header.php             # Template navbar utilisateur (dashboard utilisateur — include/)
├── footer.php             # Template footer (include/)
├── include/
│   ├── config.php         # Configuration DB (DB_SERVER, DB_USER, DB_PASS, DB_NAME=myhmsdb)
│   ├── checklogin.php     # Fonction check_login() (non utilisée dans les fichiers actifs)
│   ├── header.php         # Navbar dynamique utilisateur (lit $_SESSION['id'])
│   ├── footer.php         # Footer générique
│   ├── sidebar.php        # Sidebar navigation (dashboard/booking/history)
│   └── setting.php        # Panneau Style Selector thème UI (non actif)
├── master/                # Dossier présent — contenu non utilisé dans le flux principal
├── CSS/
│   └── style1.css         # Styles page d'accueil / login
├── style2.css             # Styles page index1.php (login patient)
├── style.css              # Styles admin-panel / doctor-panel
├── contact.css            # Styles page Contact
├── js/                    # Scripts JS frontend
├── images/                # Images du site (favicon, sweet.jpg, ambulance1.png, avatar-1.jpg…)
├── img/                   # Images diverses
├── bodybg/                # Fonds d'écran
├── fonts/                 # Polices web
├── font-awesome-4.7.0/    # FontAwesome 4.7 compilé localement
├── font-awesome/          # FontAwesome (autre version, chemin alternatif)
├── vendor/
│   └── fontawesome/       # FontAwesome logé ici aussi
├── plugins/               # Plugins jQuery/Bootstrap additionnels
├── fonts/                 # Polices Bootstrap/FontAwesome
├── color/                  # Fichiers couleur CSS
├── TCPDF/                 # Librairie TCPDF pour génération de factures PDF
├── .git/                  # Dépôt git
└── README.md              # Documentation du projet original
```

---

## 3. Base de données

### 3.1 Connexion

Tous les fichiers PHP se connectent directement à la base avec :

```php
mysqli_connect("localhost", "root", "", "myhmsdb");
```

Le fichier `include/config.php` centralise ces paramètres dans des constantes :

```php
define('DB_SERVER', 'localhost');
define('DB_USER',   'root');
define('DB_PASS',   '');
define('DB_NAME',   'myhmsdb');
```

### 3.2 Schéma — 6 tables

| Table | Description | Clé primaire |
|---|---|---|
| `patreg` | Patients enregistrés | `pid` (AI) |
| `doctb` | Médecins enregistrés | `username` |
| `admintb` | Comptes administrateurs | `username` |
| `appointmenttb` | Rendez-vous | `ID` (AI) |
| `prestb` | Prescriptions médicales | composée (`doctor`, `pid`, `ID`) |
| `contact` | Messages/feedback utilisateurs | pas de PK explicite |

### 3.3 Détails des tables

#### `patreg` (Patients)

```sql
pid        INT(11)     AUTO_INCREMENT  PK
fname      VARCHAR(20) NOT NULL
lname      VARCHAR(20) NOT NULL
gender     VARCHAR(10) NOT NULL
email      VARCHAR(30) NOT NULL
contact    VARCHAR(15) NOT NULL
password   VARCHAR(255) NOT NULL
cpassword  VARCHAR(255) NOT NULL
```

#### `doctb` (Médecins)

```sql
username   VARCHAR(50) NOT NULL  PK
password   VARCHAR(255) NOT NULL
email      VARCHAR(50) NOT NULL
spec       VARCHAR(50) NOT NULL
docFees    INT(10)     NOT NULL
```

Spécialisations présentes dans les données d'exemple : `Médecine Générale`, `Pédiatrie`, `Maternité / Gynécologie`, `Cardiologie`, `Paludologie`.

#### `admintb` (Administrateurs)

```sql
username   VARCHAR(50) NOT NULL  PK
password   VARCHAR(255) NOT NULL

#### `appointmenttb` (Rendez-vous)

```sql
pid          INT(11)      NOT NULL
ID           INT(11)      NOT NULL  PK, AUTO_INCREMENT
fname        VARCHAR(20)  NOT NULL
lname        VARCHAR(20)  NOT NULL
gender       VARCHAR(10)  NOT NULL
email        VARCHAR(30)  NOT NULL
contact      VARCHAR(15)  NOT NULL
doctor       VARCHAR(30)  NOT NULL
docFees      INT(5)       NOT NULL
appdate      DATE         NOT NULL
apptime      TIME         NOT NULL
userStatus   INT(5)       NOT NULL  -- 1 = confirmé par patient, 0 = annulé par patient
doctorStatus INT(5)       NOT NULL  -- 1 = confirmé par docteur, 0 = annulé par docteur
```

#### `prestb` (Prescriptions)

```sql
doctor      VARCHAR(50)  NOT NULL
pid         INT(11)      NOT NULL
ID          INT(11)      NOT NULL
fname       VARCHAR(50)  NOT NULL
lname       VARCHAR(50)  NOT NULL
appdate     DATE         NOT NULL
apptime     TIME         NOT NULL
disease     VARCHAR(250) NOT NULL
allergy     VARCHAR(250) NOT NULL
prescription VARCHAR(1000) NOT NULL
```

#### `contact` (Messages)

```sql
name     VARCHAR(30)  NOT NULL
email    TEXT         NOT NULL
contact VARCHAR(10)  NOT NULL
message  VARCHAR(200) NOT NULL
```

### 3.4 Données d'exemple pré-remplies

- **11 patients** (`Ram Kumar`, `Alia Bhatt`, `Shahrukh Khan`, `Kishan Lal`, `Gautam Shankararam`, etc.)
- **8 médecins** (`ashok`, `arun`, `Dinesh`, `Ganesh`, `Kumar`, `Amit`, `Abbis`, `Tiwary`) avec spécialisations et tarifs
- **13 rendez-vous** incluant statuts `userStatus`/`doctorStatus`
- **4 prescriptions** (vers `prestb`)
- **9 messages** de contact

---

## 4. Modules du projet

### 4.1 Module Patient

**Accès :** `http://localhost:8000/index.php` (onglet Patient) ou `http://localhost:8000/index1.php`

#### Inscription (index.php → onglet Patient)

- Formulaire : `method="post" action="func2.php"` depuis `index.php`
- Champs : `fname`, `lname`, `email`, `contact` (10 chiffres), `password`, `cpassword`, `gender`
- JS : vérification mot de passe en temps réel (`check()`), longueur min 6 (`checklen()`), lettres uniquement au clavier (`alphaOnly()`)
- Si `password == cpassword` → insertion dans `patreg` → redirection vers `admin-panel.php` (lancé la vue patient)
- Si mismatch → redirection vers `error1.php`

#### Connexion (index1.php)

- Formulaire : `method="POST" action="func.php"` avec champs `email`, `password2`
- `func.php` recherche dans `patreg` par `email` + `password`
- Si OK : session créée (`pid`, `username`, `fname`, `lname`, `gender`, `contact`, `email`) → `Location: admin-panel.php`
- Si KO : `alert('Invalid Username or Password!')` → `index1.php`

#### Dashboard Patient (`admin-panel.php`, quand connecté via `func.php`)

Onglets disponibles :

| Onglet | Description |
|---|---|
| Dashboard | Résumé avec liens rapides |
| Book Appointment | Créer un rendez-vous |
| Appointment History | Liste de ses rendez-vous passés et à venir |
| Prescriptions | Liste de ses prescriptions + paiement / téléchargement PDF |

**Création de rendez-vous :**
- Formulaire dans l'onglet "Book Appointment" de `admin-panel.php`
- Sélection par spécialisation (JS filtre) puis sélection du médecin
- Frais de consultation auto-rempli depuis `data-value` sur l'option
- Date + heure dans le futur uniquement
- Vérification de non-conflit : `select apptime from appointmenttb where doctor='$doctor' and appdate='$appdate' and apptime='$apptime'`
- Insertion avec `userStatus=1`, `doctorStatus=1`
- POST vers `action="admin-panel.php"` (traitement inline dans `admin-panel.php:18-66`)

**Annulation de rendez-vous (patient) :**
- `admin-panel.php?ID=X&cancel=update` → `UPDATE appointmenttb SET userStatus=0 WHERE ID=X`
- Affiche "Cancelled by You" dans le statut

**Historique des rendez-vous :**
- Requête : `select ID,doctor,docFees,appdate,apptime,userStatus,doctorStatus from appointmenttb where fname='$fname' and lname='$lname'`
- Statuts affichés :
  - `userStatus=1 && doctorStatus=1` → **Active**
  - `userStatus=0 && doctorStatus=1` → **Cancelled by You**
  - `userStatus=1 && doctorStatus=0` → **Cancelled by Doctor**

**Prescriptions du patient :**
- Requête : `select doctor,ID,appdate,apptime,disease,allergy,prescription from prestb where pid='$pid'`
- Bouton "Pay Bill" → génère un PDF avec TCPDF (`generate_bill()` dans `admin-panel.php:82-139`)
- Le PDF inclut : nom patient, nom médecin, date/rdv, maladie, allergies, prescription, frais payés

**Génération PDF (TCPDF) :**
- `generate_bill()` fait un `INNER JOIN` entre `prestb` et `appointmenttb` sur `ID`
- Utilise `TCPDF/tcpdf.php` inclut localement
- Output : fichier `bill.pdf` affiché inline (`'I'`)

---

### 4.2 Module Médecin

**Accès :** `http://localhost:8000/index.php` (onglet Doctor) → login vers `func1.php` → `Location: doctor-panel.php`

#### Comptes médecin par défaut

| Username | Password | Spécialisation | Frais |
|---|---|---|---|
| ashok | ashok123 | General | 500 |
| arun | arun123 | Cardiologist | 600 |
| Dinesh | dinesh123 | General | 700 |
| Ganesh | ganesh123 | Pediatrician | 550 |
| Kumar | kumar123 | Pediatrician | 800 |
| Amit | amit123 | Cardiologist | 1000 |
| Abbis | abbis123 | Neurologist | 1500 |
| Tiwary | tiwary123 | Pediatrician | 450 |

#### Connexion médecin (`func1.php`)

- `$_POST['username3']` + `$_POST['password3']`
- Authentifie sur `doctb` → `$_SESSION['dname'] = username`
- Redirection vers `doctor-panel.php`

#### Dashboard Médecin (`doctor-panel.php`)

Onglets :

| Onglet | Description |
|---|---|
| Dashboard | Liens rapides vers Appointments, Prescription List |
| Appointments | Liste des rendez-vous de ce médecin + action Cancel + Prescribe |
| Prescription List | Liste des prescriptions que ce médecin a émises |

**Annulation de rendez-vous (médecin) :**
- `doctor-panel.php?ID=X&cancel=update` → `UPDATE appointmenttb SET doctorStatus=0 WHERE ID=X`
- Affiche "Cancelled by You" (vu du médecin)

**Recherche patient (dans navbar du doctor-panel) :**
- `search.php` — search by **contact number** filtré par `doctor='$docname'`

**Émission de prescription (`prescribe.php`)** :
- Accessible depuis `doctor-panel.php` onglet Appointments bouton "Prescribe"
- Paramètres passés en GET : `pid`, `ID`, `fname`, `lname`, `appdate`, `apptime`
- Formulaire POST vers `prescribe.php` avec champs : `disease`, `allergy`, `prescription`
- Insère dans `prestb` : `doctor, pid, ID, fname, lname, appdate, apptime, disease, allergy, prescription`

---

### 4.3 Module Administrateur / Réceptionniste

**Accès :** `http://localhost:8000/index.php` (onglet Receptionist) → login vers `func3.php` → `admin-panel1.php`

#### Compte admin par défaut

| Username | Password |
|---|---|
| admin | admin123 |

> Note : l'onglet est nommé "Receptionist" dans la page d'accueil mais utilise `admintb`.

#### Connexion admin (`func3.php`)

- `$_POST['username1']` + `$_POST['password2']`
- Authentifie sur `admintb` → `$_SESSION['username']` → `Location: admin-panel1.php`

#### Dashboard Admin (`admin-panel1.php`)

Onglets :

| Onglet | Description |
|---|---|
| Dashboard | Vue d'ensemble (liens rapides) |
| Doctor List | Liste tous les médecins (nom, spécialisation, email, password, fees) + recherche par email |
| Patient List | Liste tous les patients (pid, nom, genre, email, téléphone, password) + recherche par téléphone |
| Appointment Details | Liste tous les rendez-vous + statut + recherche par téléphone |
| Prescription List | Toutes les prescriptions du système |
| Add Doctor | Ajouter un nouveau médecin |
| Delete Doctor | Supprimer un médecin par email |
| Queries | Voir tous les messages de contact + recherche par téléphone |

**Ajout de médecin :**
- Champs : `doctor` (nom), `dpassword`, `cdpassword` (vérif), `demail`, `special` (select : General/Cardiologist/Neurologist/Pediatrician), `docFees`
- JS de vérification de mot de passe
- Insert dans `doctb` : `(username, password, email, spec, docFees)`

**Suppression de médecin :**
- Champ : `demail` → `DELETE FROM doctb WHERE email='$demail'`

---

## 5. Flux d'authentification

```
Page d'accueil (index.php)
  ├── [Onglet Patient] ──► inscription (func2.php) ──► admin-panel.php (dashboard patient)
  │                     └── ou login existant (func.php)   ────┘
  ├── [Onglet Doctor]  ──► login médecin (func1.php) ───► doctor-panel.php
  └── [Onglet Admin]   ──► login admin (func3.php)  ───► admin-panel1.php

Page login patient standalone (index1.php) ──► func.php ──► admin-panel.php

Déconnexion :
  logout.php  → patient → index1.php
  logout1.php → doctor/admin → index.php
```

---

## 6. Cycle de vie d'un rendez-vous / prescription

```
1. Patient choisit un médecin, date, heure → admin-panel.php
2. INSERT INTO appointmenttb (userStatus=1, doctorStatus=1)
3. → Rendez-vous est "Active"
4. Médecin consulte ses rendez-vous (doctor-panel.php)
5. Médecin clique "Prescribe" → prescribe.php
6. Médecin remplit : disease, allergy, prescription
7. INSERT INTO prestb
8. Patient/Admin peuvent consulter → facturation PDF via TCPDF
9. Patient ou médecin peut annuler :
   - Patient annule  → userStatus=0
   - Médecin annule → doctorStatus=0
```

---

## 7. Sécurité — État actuel ⚠️

| Aspect | État |
|---|---|---|
| Mots de passe | **Hachés** avec `password_hash()` / `password_verify()` — bcrypt |
| Requêtes SQL | **Requêtes préparées** (mysqli_prepare + bind_param) — injection SQL éliminée |
| Protection CSRF | **Token CSRF** sur tous les formulaires POST |
| Validation côté serveur | **Active** — regex téléphone guinéen, vérification email unique, validation dates |
| Sessions | **Session régénérée** après chaque login (`session_regenerate_id(true)`) |
| Échappement HTML | `htmlspecialchars()` sur tous les `echo $row['field']` |
| Authentification include/checklogin.php | **Appelée** dans chaque panel (`check_patient_auth()`, `check_doctor_auth()`, `check_admin_auth()`) |
| Fichiers include/ | `header.php`, `footer.php`, `sidebar.php`, `setting.php` — contenu mort non utilisé |

---

## 8. Fonctions PHP réutilisées

### `display_docs()` — définie dans 3 fichiers

| Fichier | Version |
|---|---|
| `func.php` :43 | Appelle `$row['name']` (inexistant — bug : devrait être `$row['username']`) |
| `func1.php` :39 | Appelle `$row['name']` (inexistant — même bug) |
| `newfunc.php` :53 | **Correcte** — appelle `$row['username']`, `$row['docFees']`, `$row['spec']`, génère `data-value` + `data-spec` |

### `display_specs()` — uniquement dans `newfunc.php` :42

```php
function display_specs() {
    $query = "select distinct(spec) from doctb";
    // Génère des <option> pour la liste des spécialisations
}
```

### `generate_bill()` — `admin-panel.php` :82

Joint `prestb` + `appointmenttb` sur `ID` + `pid` pour générer le HTML du PDF.

### `display_admin_panel()` — définie 3 fois

| Fichier | Utilisation |
|---|---|
| `func.php` :66 | Jamais appelée explicitement |
| `func1.php` :62 | Jamais appelée explicitement |
| `func2.php` :70 | Jamais appelée explicitement |

Ces trois fonctions génèrent du HTML complet identique — **code mort**.

---

## 9. Fichiers et routes

| Fichier | Route | Rôle |
|---|---|---|
| `index.php` | `/` | Page d'accueil + registration/login |
| `index1.php` | `/index1.php` | Login patient standalone |
| `admin-panel.php` | `/admin-panel.php` | Dashboard Patient |
| `admin-panel1.php` | `/admin-panel1.php` | Dashboard Admin/Receptionist |
| `doctor-panel.php` | `/doctor-panel.php` | Dashboard Médecin |
| `prescribe.php` | `/prescribe.php` | Formulaire prescription médecin |
| `func.php` | — (include) | Auth patient + CRUD doctors + update payment |
| `func1.php` | — (include) | Auth médecin + display_docs() |
| `func2.php` | — (include) | Inscription patient + display_docs() |
| `func3.php` | — (include) | Auth admin + display_docs() |
| `newfunc.php` | — (include) | display_specs() + display_docs() corrigé + update_data |
| `search.php` | — (POST) | Recherche patient par contact (doctor navbar) |
| `appsearch.php` | — (POST) | Recherche appointment par contact (admin) |
| `doctorsearch.php` | — (POST) | Recherche médecin par email (admin) |
| `patientsearch.php` | — (POST) | Recherche patient par contact (admin) |
| `messearch.php` | — (POST) | Recherche message par contact (admin) |
| `contact.php` | — (POST) | Envoi message de contact |
| `contact.php` | `/contact.php` | Page Contact statique |
| `services.html` | `/services.html` | Page About Us statique |
| `appointment.php` | — (POST) | ⚠️ Fichier manquant — POST depuis `admin-panel.php` et `func.php` pointent vers lui mais le fichier n'existe pas |
| `logout.php` | — | Déconnexion patient |
| `logout1.php` | — | Déconnexion docteur/admin |
| `error.php` | — | Erreur login invalide (générique) |
| `error1.php` | — | Erreur passwords non concordants |
| `error2.php` | — | Erreur login admin/doctor invalide |
| `updated.php` | — | Page de confirmation après mise à jour paiement |
| `adddoc.php` | — | Page de confirmation après ajout docteur |
| `patientdetails.php` | — | Lien depuis sidebar admin (lien mort probable) |
| `header.php` (include/) | — | Navbar dynamique utilisateur — **mort** |
| `footer.php` (include/) | — | Footer — **mort** |
| `sidebar.php` (include/) | — | Sidebar — **mort** |
| `setting.php` (include/) | — | Style selector — **mort** |
| `checklogin.php` (include/) | — | check_login() — **jamais appelé** |

---

## 10. Bugs connus

| # | Description | Localisation |
|---|---|---|
| 1 | `display_docs()` dans `func.php:43` et `func1.php:39` utilise `$row['name']` qui n'existe pas dans `doctb` (devrait être `$row['username']`) | `func.php`, `func1.php` |
| 2 | `include/config.php` utilisait `DB_NAME = 'hms'` au lieu de `'myhmsdb'` — **corrigé** | `include/config.php` |
| 3 | `appointment.php` n'existe pas mais est référencé en `action` dans `admin-panel.php` et `func.php` | `admin-panel.php`, `func.php` |
| 4 | Session `$_SESSION['pid']` assignée mais `$row` pas défini dans `func2.php:28` | `func2.php` |
| 5 | `user-status` / `payment` dans `appointmenttb` — pas de colonne `payment` dans le schéma SQL, mais utilisée dans les formulaires de paiement | schéma + tous les fichiers |
| 6 | `$_SESSION['id']` utilisé dans `include/header.php:35` mais jamais initialisé dans le flux principal (cassera le header si inclus) | `include/header.php` |
| 7 | Mots de passe en clair partout | toutes les tables + tous les fichiers |
| 8 | Injection SQL sur toutes les requêtes | tous les fichiers |
| 9 | Pas de vérification `ctype_digit` sur les numéros de téléphone | tous les formulaires |
| 10 | `index.php` charge **deux versions** de Bootstrap JS (4.3.1 ET 3.4.1 + 4.0.0-beta) — risque de conflit | `index.php` |
| 11 | Chemin `font-awesome-4.7.0/` vs `font-awesome/` vs `vendor/fontawesome/` — triple référence | divers |
| 12 | `display_admin_panel()` dupliquée 3 fois identiquement | `func.php`, `func1.php`, `func2.php` |
| 13 | `spec` dans `doctb` — la colonne `spec` existe dans la table mais `$row['name']` est utilisé à la place | `func.php`, `func1.php` |

---

## 11. TODOs du README original

1. ✅ Approbation de rendez-vous par le médecin (implémenté partiellement via `doctorStatus`)
2. ❌ Empêcher inscription avec un email déjà utilisé (pas de vérification `SELECT` avant `INSERT`)
3. ❌ Chiffrement des mots de passe + masquage dans le panneau admin
4. ❌ Pagination pour toutes les listes
5. ❌ Bug facture PDF avec doublons si même patient revoit plusieurs fois le même médecin
6. ❌ Ajouter des champs dans la prescription
7. ❌ Détails de paiement (date, montant)
8. ❌ Bouton d'export Excel dans le module admin

---

## 12. Configuration / Déploiement

### Prérequis

- PHP ≥ 7.2 (testé avec 8.5.6)
- MariaDB ≥ 10.1 (testé avec 12.2.2)
- Serveur web (Apache, Nginx, ou PHP built-in server)

### Démarrage rapide

```bash
# Créer la base
mysql -u root -e "CREATE DATABASE IF NOT EXISTS myhmsdb;"

# Importer le schéma + données
mysql -u root myhmsdb < myhmsdb.sql

# Lancer le serveur intégré PHP
php -S 0.0.0.0:8000
```

### Paramètres DB (actuels)

```
Host     : localhost
User     : root
Password : (vide)
Database : myhmsdb
```

Pour modifier : éditer `include/config.php` et tous les `mysqli_connect("localhost","root","","myhmsdb")` présents en dur dans les fichiers PHP.

### URL d'accès

```
http://localhost:8000/          → Page d'accueil (index.php)
http://localhost:8000/index1.php → Page login patient
```

---

## 13. Design et dépendances frontend

- **CSS** : Bootstrap 4.0.0-beta, Bootstrap 4.3.1, Bootstrap 3.4.1, style1.css, style2.css, style.css, contact.css
- **Fonts** : `IBM Plex Sans` (Google Fonts), FontAwesome 4.7
- **JS** : jQuery 3.2.1-slim, Popper.js 1.11.0, Bootstrap JS 4.0.0-beta + 3.4.1 + 4.3.1, SweetAlert2 6.10.1 / 7.33.1
- **PDF** : TCPDF (inclus dans `TCPDF/`)

> Attention : plusieurs versions de Bootstrap et jQuery sont chargées en même temps.

---

## 14. Organigramme des sessions

```
$_SESSION clés utilisées par rôle :

Patient (après login via func.php) :
  ['pid'], ['username'], ['fname'], ['lname'], ['gender'], ['contact'], ['email']

Patient (après inscription via func2.php) :
  ['username'], ['fname'], ['lname'], ['gender'], ['contact'], ['email']
  [pid est assigné mais $row n'existe pas → bug]

Médecin (après login via func1.php) :
  ['dname']

Admin  (après login via func3.php) :
  ['username']
```

---

## 15. Git

```
Repository : https://github.com/kishan0725/Hospital-Management-System
README src  : /home/attacker/PHP/Hospital-Management-System/README.md
Branche     : pas de branches multiples détectées
Extras      : .git/ présent
```
 Envoi message de contact |
| `contact.php` | `/contact.php` | Page Contact statique |
| `services.html` | `/services.html` | Page About Us statique |
| `appointment.php` | — (POST) | ⚠️ Fichier manquant — POST depuis `admin-panel.php` et `func.php` pointent vers lui mais le fichier n'existe pas |
| `logout.php` | — | Déconnexion patient |
| `logout1.php` | — | Déconnexion docteur/admin |
| `error.php` | — | Erreur login invalide (générique) |
| `error1.php` | — | Erreur passwords non concordants |
| `error2.php` | — | Erreur login admin/doctor invalide |
| `updated.php` | — | Page de confirmation après mise à jour paiement |
| `adddoc.php` | — | Page de confirmation après ajout docteur |
| `patientdetails.php` | — | Lien depuis sidebar admin (lien mort probable) |
| `header.php` (include/) | — | Navbar dynamique utilisateur — **mort** |
| `footer.php` (include/) | — | Footer — **mort** |
| `sidebar.php` (include/) | — | Sidebar — **mort** |
| `setting.php` (include/) | — | Style selector — **mort** |
| `checklogin.php` (include/) | — | check_login() — **jamais appelé** |

---

## 10. Bugs connus

| # | Description | Localisation |
|---|---|---|
| 1 | `display_docs()` dans `func.php:43` et `func1.php:39` utilise `$row['name']` qui n'existe pas dans `doctb` (devrait être `$row['username']`) | `func.php`, `func1.php` |
| 2 | `include/config.php` utilisait `DB_NAME = 'hms'` au lieu de `'myhmsdb'` — **corrigé** | `include/config.php` |
| 3 | `appointment.php` n'existe pas mais est référencé en `action` dans `admin-panel.php` et `func.php` | `admin-panel.php`, `func.php` |
| 4 | Session `$_SESSION['pid']` assignée mais `$row` pas défini dans `func2.php:28` | `func2.php` |
| 5 | `user-status` / `payment` dans `appointmenttb` — pas de colonne `payment` dans le schéma SQL, mais utilisée dans les formulaires de paiement | schéma + tous les fichiers |
| 6 | `$_SESSION['id']` utilisé dans `include/header.php:35` mais jamais initialisé dans le flux principal (cassera le header si inclus) | `include/header.php` |
| 7 | Mots de passe en clair partout | toutes les tables + tous les fichiers |
| 8 | Injection SQL sur toutes les requêtes | tous les fichiers |
| 9 | Pas de vérification `ctype_digit` sur les numéros de téléphone | tous les formulaires |
| 10 | `index.php` charge **deux versions** de Bootstrap JS (4.3.1 ET 3.4.1 + 4.0.0-beta) — risque de conflit | `index.php` |
| 11 | Chemin `font-awesome-4.7.0/` vs `font-awesome/` vs `vendor/fontawesome/` — triple référence | divers |
| 12 | `display_admin_panel()` dupliquée 3 fois identiquement | `func.php`, `func1.php`, `func2.php` |
| 13 | `spec` dans `doctb` — la colonne `spec` existe dans la table mais `$row['name']` est utilisé à la place | `func.php`, `func1.php` |

---

## 11. TODOs du README original

1. ✅ Approbation de rendez-vous par le médecin (implémenté partiellement via `doctorStatus`)
2. ❌ Empêcher inscription avec un email déjà utilisé (pas de vérification `SELECT` avant `INSERT`)
3. ❌ Chiffrement des mots de passe + masquage dans le panneau admin
4. ❌ Pagination pour toutes les listes
5. ❌ Bug facture PDF avec doublons si même patient revoit plusieurs fois le même médecin
6. ❌ Ajouter des champs dans la prescription
7. ❌ Détails de paiement (date, montant)
8. ❌ Bouton d'export Excel dans le module admin

---

## 12. Configuration / Déploiement

### Prérequis

- PHP ≥ 7.2 (testé avec 8.5.6)
- MariaDB ≥ 10.1 (testé avec 12.2.2)
- Serveur web (Apache, Nginx, ou PHP built-in server)

### Démarrage rapide

```bash
# Créer la base
mysql -u root -e "CREATE DATABASE IF NOT EXISTS myhmsdb;"

# Importer le schéma + données
mysql -u root myhmsdb < myhmsdb.sql

# Lancer le serveur intégré PHP
php -S 0.0.0.0:8000
```

### Paramètres DB (actuels)

```
Host     : localhost
User     : root
Password : (vide)
Database : myhmsdb
```

Pour modifier : éditer `include/config.php` et tous les `mysqli_connect("localhost","root","","myhmsdb")` présents en dur dans les fichiers PHP.

### URL d'accès

```
http://localhost:8000/          → Page d'accueil (index.php)
http://localhost:8000/index1.php → Page login patient
```

---

## 13. Design et dépendances frontend

- **CSS** : Bootstrap 4.0.0-beta, Bootstrap 4.3.1, Bootstrap 3.4.1, style1.css, style2.css, style.css, contact.css
- **Fonts** : `IBM Plex Sans` (Google Fonts), FontAwesome 4.7
- **JS** : jQuery 3.2.1-slim, Popper.js 1.11.0, Bootstrap JS 4.0.0-beta + 3.4.1 + 4.3.1, SweetAlert2 6.10.1 / 7.33.1
- **PDF** : TCPDF (inclus dans `TCPDF/`)

> Attention : plusieurs versions de Bootstrap et jQuery sont chargées en même temps.

---

## 14. Organigramme des sessions

```
$_SESSION clés utilisées par rôle :

Patient (après login via func.php) :
  ['pid'], ['username'], ['fname'], ['lname'], ['gender'], ['contact'], ['email']

Patient (après inscription via func2.php) :
  ['username'], ['fname'], ['lname'], ['gender'], ['contact'], ['email']
  [pid est assigné mais $row n'existe pas → bug]

Médecin (après login via func1.php) :
  ['dname']

Admin  (après login via func3.php) :
  ['username']
```

---

## 15. Git

```
Repository : https://github.com/kishan0725/Hospital-Management-System
README src  : /home/attacker/PHP/Hospital-Management-System/README.md
Branche     : pas de branches multiples détectées
Extras      : .git/ présent
```
