# Référence des fichiers — Smart Hospital

## Pages principales

### `index.php` — Landing page
Page d'accueil publique du site. Affiche une navbar avec logo, slideshow, section Héros, cartes Services (urgences, ambulances, médecins), statistiques, section Mission avec image, et footer. Lien CONNEXION dans la navbar pointe vers `login.php`. C'est une page purement marketing — aucun traitement PHP mis à part le header éventuel dans `include/config.php`.

### `login.php` — Authentification centralisée
Page unique de connexion avec 4 onglets (tabs Bootstrap) :
- **Connexion Patient** : formulaire email + mot de passe, POST vers `func.php`
- **Inscription Patient** : formulaire complet (nom, email, contact, mot de passe, genre), POST vers `func2.php`
- **Connexion Médecin** : formulaire nom d'utilisateur + mot de passe, POST vers `func1.php`
- **Connexion Réceptionniste** : formulaire identifiant + mot de passe, POST vers `func3.php`

Chaque onglet inclut un champ caché `csrf_token`.

### `index1.php` — Ancienne page login patient
Page conservée pour compatibilité. Affiche uniquement un formulaire de connexion patient (email + mot de passe). POST vers `func.php`. Redirigée vers `login.php` via `error.php`, `error1.php`, `error2.php`, `logout.php`. Son utilisation directe n'est plus recommandée.

---

## Dashboards

### `admin-panel.php` — Dashboard patient
Tableau de bord du patient connecté. Contient 5 onglets :

| Onglet | Rôle |
|--------|------|
| Dashboard | Liens rapides + bouton déconnexion |
| Book Appointment | Formulaire prise de rendez-vous (spécialisation → médecin → date → heure) |
| Appointment History | Liste des rendez-vous du patient avec statut |
| Prescriptions | Liste des prescriptions + bouton "Pay Bill" → PDF |
| *Settings* | *(retiré — conteneur vide)* |

**Traitement interne :**
- `POST` du booking traité en ligne (lignes 18-66) avec CSRF + vérification conflit horaire
- `GET?ID=X&cancel=update` annule le rendez-vous côté patient (`userStatus=0`)
- `GET?generate_bill=1&ID=X` génère un PDF via TCPDF
- Génération de facture : joint `prestb` et `appointmenttb` sur `ID`, utilise `TCPDF/tcpdf.php`

**Auth guard :** `check_patient_auth()` (vérifie `$_SESSION['pid']`)

### `doctor-panel.php` — Dashboard médecin
Tableau de bord du médecin connecté. Barre de recherche patient par contact + 3 onglets :

| Onglet | Rôle |
|--------|------|
| Dashboard | Liens rapides |
| Appointments | Liste des rendez-vous du médecin + boutons Prescribe / Cancel |
| Prescription List | Liste des prescriptions émises par ce médecin |

**Traitement interne :**
- `GET?ID=X&cancel=update` annule le rendez-vous côté médecin (`doctorStatus=0`)
- Lien Prescribe → `prescribe.php?pid=X&ID=Y&fname=...&lname=...`

**Auth guard :** `check_doctor_auth()` (vérifie `$_SESSION['dname']`)

### `admin-panel1.php` — Dashboard administrateur
Tableau de bord complet de l'admin/réceptionniste. 8 onglets :

| Onglet | Rôle |
|--------|------|
| Dashboard | Liens rapides |
| Doctor List | Liste des médecins + recherche par email + suppression |
| Patient List | Liste des patients + recherche par contact |
| Appointment Details | Liste de tous les rendez-vous + recherche par contact |
| Prescription List | Toutes les prescriptions du système |
| Add Doctor | Formulaire : nom, email, mot de passe, spécialité, honoraires |
| Delete Doctor | Champ email + confirmation → suppression |
| Queries | Messages du formulaire contact + recherche par contact |

**Traitement interne :**
- `POST['docsub']` → ajout médecin dans `doctb`
- `POST['docsub1']` → suppression médecin par email
- Les recherches redirigent vers des pages dédiées (`doctorsearch.php`, `patientsearch.php`, etc.)

**Auth guard :** `check_admin_auth()` (vérifie `$_SESSION['username']`)

---

## Traitements d'authentification

### `func.php` — Auth patient + CRUD docteur
Deux modes :
1. **`POST['sub']`** (connexion patient) : cherche `patreg` par email, vérifie mot de passe avec `password_verify()`, crée la session, redirige vers `admin-panel.php`. Si échec : message + redirection vers `login.php`.
2. **`POST['doc_sub']`** (ajout médecin) : insère dans `doctb`, redirige vers `admin-panel1.php#list-doc`.

**CSRF :** vérifié sur les deux actions.
**Session créée :** `$_SESSION['pid','fname','lname','email','contact','gender']`

### `func1.php` — Auth médecin
Cherche `doctb` par `username`, vérifie mot de passe, crée `$_SESSION['dname']`. Redirige vers `doctor-panel.php`. Si échec : message + redirection vers `login.php`.

### `func2.php` — Inscription patient + update paiement
**Mode 1 — Inscription (`POST['submit']`) :**
- Validation : `ctype_digit` sur contact, format téléphone `+224XXXXXXXXX`, `password == cpassword`
- Vérification email unique dans `patreg`
- Hash bcrypt du mot de passe
- Insertion dans `patreg`
- Session créée, redirige vers `admin-panel.php`

**Mode 2 — Update paiement (`POST['update_data']`) :**
- Met à jour `payment` dans `appointmenttb` par contact

### `func3.php` — Auth admin + CRUD docteur
**Mode 1 — Connexion (`POST['adsub']`) :**
- Cherche `admintb` par username, vérifie mot de passe, crée `$_SESSION['username']`. Redirige vers `admin-panel1.php`.

**Mode 2 — Update paiement (`POST['update_data']`) :**
- Met à jour `payment` par contact.

**Mode 3 — Ajout médecin (`POST['doc_sub']`) :**
- INSERT dans `doctb` avec `spec`, redirige vers `adddoc.php`.

### `func3.php` — Fonctions auxiliaires
- `display_docs()` : génère `<option>` pour la liste des médecins (utilisé dans les formulaires de rendez-vous)

### `newfunc.php` — Fonctions corrigées
Inclut `config.php` et définit :
- `display_specs()` : liste distincte des spécialités → `<option>`
- `display_docs()` : version corrigée avec `data-value` (frais) et `data-spec` (spécialité)
- `update_data()` : met à jour le statut de paiement

Utilisé dans `doctor-panel.php` et `admin-panel.php` pour les sélecteurs de médecin/spécialité.

---

## Pages de recherche

### `search.php` — Recherche patient (médecin)
POST depuis la navbar du `doctor-panel.php`. Reçoit un numéro de contact, interroge `appointmenttb` filtré par `contact` ET `doctor` (session courante). Affiche les résultats dans un tableau. Auth guard `check_doctor_auth()` + CSRF.

### `patientsearch.php` — Recherche patient (admin)
POST depuis `admin-panel1.php`. Cherche dans `patreg` par `contact`. Auth guard `check_admin_auth()` + CSRF. Message si aucune entrée trouvée.

### `doctorsearch.php` — Recherche médecin (admin)
POST depuis `admin-panel1.php`. Cherche dans `doctb` par `email`. Auth guard `check_admin_auth()` + CSRF.

### `appsearch.php` — Recherche rendez-vous (admin)
POST depuis `admin-panel1.php`. Cherche dans `appointmenttb` par `contact`. Affiche statut du rendez-vous. Auth guard `check_admin_auth()` + CSRF.

### `messearch.php` — Recherche messages (admin)
POST depuis `admin-panel1.php`. Cherche dans `contact` par numéro de téléphone. Auth guard `check_admin_auth()` + CSRF.

---

## Pages fonctionnelles

### `appointment.php` — Création de rendez-vous
Handler POST recevant les données du formulaire de prise de rendez-vous depuis `admin-panel.php`. Vérifie CSRF, vérifie non-conflit horaire, insère dans `appointmenttb`. Redirige vers `admin-panel.php` avec message de confirmation.

### `prescribe.php` — Prescription médicale
Accessible depuis `doctor-panel.php` → lien Prescribe. Reçoit en GET : `pid`, `ID`, `fname`, `lname`, `appdate`, `apptime`. Formulaire POST avec champs : `disease`, `allergy`, `prescription`. Insère dans `prestb`. Affiche la prescription après soumission avec lien retour.

### `contact.php` — Page contact + traitement
Double rôle :
1. Affiche le formulaire de contact (nom, email, téléphone, message)
2. Traite le POST avec CSRF + insertion dans `contact`

### `services.html` — Page À propos
Page statique HTML décrivant les services de l'hôpital. Navbar complète avec bouton CONNEXION.

---

## Pages d'information / redirection

### `logout.php` — Déconnexion patient
Détruit la session, régénère l'ID, redirige vers `login.php`.

### `logout1.php` — Déconnexion médecin/admin
Détruit la session, régénère l'ID, redirige vers `login.php`.

### `error.php` — Erreur "Identifiants invalides"
Message d'erreur générique pour login patient invalide. Lien retour vers `login.php`.

### `error1.php` — Erreur "Mots de passe non concordants"
Message d'erreur lors de l'inscription si `password != cpassword`. Lien retour vers `login.php`.

### `error2.php` — Erreur "Identifiants invalides (admin/doctor)"
Message d'erreur pour login admin ou médecin invalide. Lien retour vers `login.php`.

### `updated.php` — Confirmation mise à jour
Message de succès après mise à jour du statut de paiement. Lien retour vers `admin-panel1.php`.

### `adddoc.php` — Confirmation ajout médecin
Message de succès après ajout d'un médecin. Lien retour vers `admin-panel1.php`.

---

## Fichiers d'include

### `include/config.php` — Configuration et fonctions globales
- Connexion MySQL via `mysqli_connect()` avec constantes `DB_SERVER`, `DB_USER`, `DB_PASS`, `DB_NAME`
- Initialisation du token CSRF dans la session (`$_SESSION['csrf_token']`)
- Fonction `display_specs()` : liste des spécialités distinctes
- Fonction `display_docs()` : liste des médecins avec frais

### `include/checklogin.php` — Guards d'authentification
4 fonctions :
- `check_login()` : vérifie `$_SESSION['pid']` — non utilisée
- `check_patient_auth()` : redirige vers `login.php` si `$_SESSION['pid']` absent
- `check_doctor_auth()` : redirige vers `login.php` si `$_SESSION['dname']` absent
- `check_admin_auth()` : redirige vers `login.php` si `$_SESSION['username']` absent

### `include/header.php` — Template navbar (inutilisé)
Ancien template de navbar utilisateur. Dépend de `$_SESSION['id']` qui n'est jamais défini dans le flux principal. **Code mort** — non inclus dans les pages actuelles.

### `include/footer.php` — Template footer (inutilisé)
Footer générique. **Code mort**.

### `include/sidebar.php` — Template sidebar (inutilisé)
Sidebar de navigation. **Code mort**.

### `include/setting.php` — Style selector (inutilisé)
Panneau de sélection de thème CSS. **Code mort**.

---

## Base de données

### `myhmsdb.sql` — Schéma complet + données de test
Crée la base `myhmsdb` et les 6 tables :

| Table | Rôle |
|-------|------|
| `patreg` | Patients inscrits (pid, fname, lname, gender, email, contact, password, cpassword) |
| `doctb` | Médecins (username, password, email, spec, docFees) |
| `admintb` | Administrateurs (username, password) |
| `appointmenttb` | Rendez-vous (pid, ID, fname, lname, gender, email, contact, doctor, docFees, appdate, apptime, userStatus, doctorStatus, payment) |
| `prestb` | Prescriptions (doctor, pid, ID, fname, lname, appdate, apptime, disease, allergy, prescription) |
| `contact` | Messages (name, email, contact, message) |

Contient également les données de test : 11 patients, 8 médecins, 1 admin, 13 rendez-vous, 4 prescriptions, 9 messages.

---

## Autres fichiers

### `TCPDF/` — Bibliothèque TCPDF
Librairie externe pour la génération de factures PDF. Incluse localement dans `admin-panel.php` au moment de `generate_bill()`.

### `composer.json` — Dépendances
Fichier vide. Le projet n'utilise pas Composer — toutes les dépendances (Bootstrap, jQuery, Popper, FontAwesome, TCPDF) sont incluses manuellement via CDN ou fichiers locaux.

### `SETUP.md` — Guide d'installation (obsolète)
Ancien guide d'installation — voir `docs/SETUP-GUIDE.md` pour la version à jour.

### `doc.md` — Documentation technique détaillée (obsolète)
Ancienne documentation technique — voir `docs/CODE-REFERENCE.md` pour la version à jour.
