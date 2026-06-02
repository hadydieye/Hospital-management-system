# AGENTS.md — Hospital Management System

## Project type
Monolithic procedural PHP/MySQL hospital management app. No framework, no Composer, no tests, no CI, no build/lint/typecheck tooling.

## Quick start
```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS myhmsdb"
mysql -u root myhmsdb < myhmsdb.sql
php -S 0.0.0.0:8000
```
DB: `myhmsdb`, user `root`, pass empty. Single DB config at `include/config.php`.

## Roles & entry points
| Role | Login page | Auth handler | Dashboard |
|------|-----------|-------------|-----------|
| Patient | `index.php` (Patient tab) or `index1.php` | `func.php` | `admin-panel.php` |
| Doctor | `index.php` (Doctor tab) | `func1.php` | `doctor-panel.php` |
| Admin | `index.php` (Receptionist tab) | `func3.php` | `admin-panel1.php` |

**Test account**: admin/admin123. Doctors login by username (see myhmsdb.sql for hashes). Patients login by email.

## Auth guards
All dashboards include `include/checklogin.php` which provides:
- `check_patient_auth()` — redirects to `index1.php`
- `check_doctor_auth()` — redirects to `index.php`
- `check_admin_auth()` — redirects to `index.php`

## Key file roles
| File | Purpose |
|------|---------|
| `func.php` | Patient login + admin panel add-doctor |
| `func1.php` | Doctor login |
| `func2.php` | Patient registration + payment update |
| `func3.php` | Admin login, add-doctor (with `spec`), payment update |
| `newfunc.php` | Stub — only includes `config.php` |
| `include/config.php` | DB connection, CSRF token init, `display_specs()`/`display_docs()` |
| `include/checklogin.php` | Auth guard functions |
| `appointment.php` | Appointment booking handler (POST from patient panel) |
| `prescribe.php` | Doctor writes prescription + saves to `prestb` |
| `search.php` | Doctor searches patient appointments by contact |
| `contact.php` | Contact form → `contact` table |

## Key quirks
- **`include("config.php")` in root files** — `func.php`, `func1.php`, `func2.php`, `func3.php`, `appointment.php`, `contact.php` do bare `include("config.php")` with no root `config.php` existing. Works only if PHP include path includes `include/`. If adding new files, prefer `include("include/config.php")`.
- **Logout mismatch**: `logout.php` → `index1.php` (patient), `logout1.php` → `index.php` (doctor/admin)
- **Cancel appointment**: `?ID=X&cancel=update` on `admin-panel.php` (patient) or `doctor-panel.php` (doctor); sets `userStatus=0` or `doctorStatus=0`. CSRF token required in query string.
- **PDF generation**: TCPDF in `TCPDF/` dir; triggered by `?generate_bill` on `admin-panel.php`
- **Prescription flow**: Doctor clicks on appointment in `doctor-panel.php` → `prescribe.php?pid=X&ID=Y&...` → saves to `prestb`
- **Multiple Bootstrap/jQuery versions loaded** across pages — risk of conflicts
- **Session keys**: Patient → `$_SESSION['pid','fname','lname','email','contact','gender']`, Doctor → `$_SESSION['dname']`, Admin → `$_SESSION['username']`
- **Booking slot validation**: Client-side via hardcoded `<select>` (08:00, 10:00, 12:00, 14:00, 16:00); server-side checks future date/time and slot availability

## Localization (Guinea)
- Timezone: `Africa/Conakry` (set in `admin-panel.php`, `doctor-panel.php`)
- Phone format: `+224XXXXXXXXX` (validated in `func2.php`)
- UI: French; currency GNF (Guinean Franc)
- Names in `doctb` are first-name-only usernames (e.g. "Mamadou", "Aissatou")

## Schema notes
- `doctb` columns: `username`, `password` (bcrypt), `email`, `spec`, `docFees`
- `appointmenttb` columns: `pid`, `ID` (PK), `fname`, `lname`, `gender`, `email`, `contact`, `doctor`, `docFees`, `appdate`, `apptime`, `userStatus`, `doctorStatus`, `payment`
- `patreg` columns: `pid` (PK, auto-increment), `fname`, `lname`, `gender`, `email`, `contact`, `password` (bcrypt), `cpassword` (same hash)
- `prestb` columns: `doctor`, `pid`, `ID`, `fname`, `lname`, `appdate`, `apptime`, `disease`, `allergy`, `prescription`
- `contact` columns: `name`, `email`, `contact`, `message`

## Security (already applied)
- Passwords hashed with bcrypt (`password_hash`/`password_verify`)
- All SQL uses prepared statements (`mysqli_prepare` + `bind_param`)
- CSRF tokens on all POST forms and cancel/generate_bill links
- `session_regenerate_id(true)` after login/logout
- `htmlspecialchars()` on all output
- Contact phone regex validation (`+224[0-9]{9}`)
- Duplicate email check on patient registration
