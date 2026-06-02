# AGENTS.md — Hospital Management System

## Project type
Monolithic procedural PHP/MySQL hospital management app. No framework, no Composer, no tests, no CI, no build/lint/typecheck tooling.

## Quick start
```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS myhmsdb"
mysql -u root myhmsdb < myhmsdb.sql
php -S 0.0.0.0:8000
```
DB: `myhmsdb`, user `root`, pass empty. Edit `include/config.php` or hardcoded `mysqli_connect()` calls to change.

## Roles & entry points
| Role | Login page | Auth handler | Dashboard |
|------|-----------|-------------|-----------|
| Patient | `index.php` (Patient tab) or `index1.php` | `func.php` | `admin-panel.php` |
| Doctor | `index.php` (Doctor tab) | `func1.php` | `doctor-panel.php` |
| Admin | `index.php` (Receptionist tab) | `func3.php` | `admin-panel1.php` |

**Test accounts**: admin/admin123. Doctors login by username (see SETUP.md or myhmsdb.sql). Patients login by email.

## Key quirks
- **Logout mismatch**: `logout.php`→`index1.php` (patient), `logout1.php`→`index.php` (doctor/admin)
- **`appointment.php` is missing** — referenced by `action` attributes in `admin-panel.php` and `func.php` but the file doesn't exist
- **`display_docs()` bug** in `func.php:43` and `func1.php:39` — uses `$row['name']` (nonexistent); should be `$row['username']`. The correct version is in `include/config.php` and `newfunc.php`
- **`display_admin_panel()`** defined identically in `func.php`, `func1.php`, `func2.php` — dead code, never called
- **Session keys**: Patient→`$_SESSION['pid','fname','lname','email','contact','gender']`, Doctor→`$_SESSION['dname']`, Admin→`$_SESSION['username']`
- **Cancel appointment**: `?ID=X&cancel=update` on `admin-panel.php` (patient) or `doctor-panel.php` (doctor); sets `userStatus=0` or `doctorStatus=0`
- **PDF generation**: TCPDF in `TCPDF/` dir; `generate_bill()` in `admin-panel.php:82`
- **Multiple Bootstrap/jQuery versions loaded** — risk of conflicts
- **`payment` column** referenced in code but missing from `appointmenttb` schema
- **Doctor `spec` column** exists but `func.php`/`func1.php` reference `$row['name']` instead

## Known security status (already applied)
- Passwords hashed with bcrypt (`password_hash`/`password_verify`)
- Prepared statements (`mysqli_prepare` + `bind_param`)
- CSRF tokens on all POST forms
- `session_regenerate_id(true)` after login
- `htmlspecialchars()` on output
