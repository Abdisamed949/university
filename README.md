# Admas University Website

Public marketing site, admin panel, and student portal for **Admas University** (Garowe, Puntland, Somalia).

Plain PHP (mysqli) + Bootstrap 5 — no framework. Built to run directly under XAMPP (Apache + MySQL).

## Tech Stack

- PHP (mysqli extension) — no framework
- MySQL / MariaDB
- Bootstrap 5
- Vanilla JavaScript (`assets/js/script.js`)
- XAMPP (Apache + MySQL) as the local dev/runtime environment

## Project Structure

- `index.html` — public homepage (static shell; content loaded client-side from `*-feed.php` endpoints)
- `admin.php` — single-file admin panel: auth, CRUD for all content types, DB schema bootstrap
- `student-portal.php` — student login, grades and attendance view
- `teachers.php`, `course-*.html` — standalone pages (not wired into the shared navbar/footer)
- `db.php` — shared mysqli connection
- `*-feed.php` — read-only JSON endpoints consumed by `assets/js/script.js`
- `assets/css/`, `assets/js/`, `assets/images/` — stylesheet, script, and images (including admin-uploaded content)
- `university.sql` — schema-only export (see below)

## Installation (XAMPP)

1. Install [XAMPP](https://www.apachefriends.org/) if you don't have it.
2. Clone or copy this repository into your XAMPP `htdocs` folder, e.g. `C:\xampp\htdocs\university`.
3. Start **Apache** and **MySQL** from the XAMPP Control Panel.
4. Create the database (see below).
5. Visit `http://localhost/university/` in your browser.

## Database Setup

There is **no migration system**. Every entry file (`admin.php`, `student-portal.php`, `teachers.php`, `apply.php`, each `*-feed.php`, etc.) independently runs its own `CREATE TABLE IF NOT EXISTS` on first request — so in most cases you can skip straight to step 3 and let the app create its own tables.

If you'd rather set up the schema explicitly up front:

1. In phpMyAdmin (or the MySQL CLI), create a database named `university`.
2. Import `university.sql` into it. This file is a **schema-only** export (table structure, no rows) generated from the live app schema — it does not contain any real student, admission, or contact data.
3. Visit any page of the site; missing tables (if any) will be auto-created on first request regardless.

Connection settings are in `db.php`:

```php
$host = "localhost";
$username = "root";
$password = "";
$database = "university";
```

These are XAMPP's stock local defaults (`root` with no password) — the same on every fresh XAMPP install. They are **not a secret specific to this project** and are fine for local development. **Do not use these credentials, or this connection setup, for a production deployment** — see Security Notes below.

## Default Login Credentials

On first run, the app auto-seeds default accounts if they don't already exist:

| Portal | Username | Password |
|---|---|---|
| Admin panel (`admin.php`) | `admin` | `admin123` |
| Student portal (`student-portal.php`) | `ST001` | `123456` |

**⚠️ Change or remove these before any real/public deployment.** They are well-known defaults seeded directly in the source code (`admin.php`, `student-portal.php`) and should never be left active outside local development.

## Known Security Limitations (local/dev-grade — not production-hardened)

This project is at a local-development stage. Before deploying it anywhere publicly reachable, be aware of:

- Default admin/student credentials are auto-seeded (see above).
- `db.php` has hardcoded plaintext DB credentials, no environment-based config split (dev vs. production).
- No CSRF tokens on admin POST forms.
- No login rate-limiting/lockout on the admin or student login forms.
- `admin.php`'s login does not call `session_regenerate_id()` after a successful login (`student-portal.php` does — inconsistent).
- Image uploads are extension allow-listed and gated behind admin auth, but do not verify actual file content (MIME sniffing); the upload directory is created with `0777` permissions.

What's already handled correctly and should stay that way: all SQL queries use prepared statements (`mysqli::prepare` + `bind_param`), passwords use `password_hash()`/`password_verify()`, and output is escaped with `htmlspecialchars()`.

## License

Not currently licensed for reuse. All rights reserved unless stated otherwise.
