# Admas University — Project Notes

Public marketing site + admin panel + student portal for **Admas University** (Garowe, Puntland, Somalia). Plain PHP (mysqli) + Bootstrap 5, no framework, runs directly under XAMPP (Apache + MySQL). Not currently under version control.

## Stack & Entry Points

- `index.html` — the real homepage. Static HTML shell; all dynamic content (news, staff, departments, testimonials, about, events) is loaded client-side via `assets/js/script.js` calling the `*-feed.php` JSON endpoints.
- `admin.php` — single-file admin panel (auth + CRUD for every content type + DB schema bootstrap). ~2,300 lines.
- `student-portal.php` — student login + grades/attendance view. Self-contained (auth + schema + view).
- `teachers.php`, `course-*.html` — standalone pages, **not** connected to the shared navbar/footer/theme in `index.html`.
- `db.php` — shared mysqli connection, included via `require_once` everywhere. Hardcoded local XAMPP creds (`root` / empty password).
- `assets/css/style.css`, `assets/js/script.js` — single shared stylesheet/script for `index.html`.

## Database

There is **no migration system**. Every entry file (`admin.php`, `student-portal.php`, `teachers.php`, `apply.php`, each `*-feed.php`, etc.) independently runs its own `CREATE TABLE IF NOT EXISTS` on every request. Treat these inline statements as the source of truth for the schema.

Live tables: `admin_users`, `students`, `student_grades`, `student_attendance`, `news_announcements`, `staff_members`, `admission_applications`, `about_posts`, `event_posts`, `testimonials`, `courses`, `departments`, `home_settings`, `contact_messages`.

**`university.sql` at the project root is stale — do not use it.** It defines a different, incompatible schema (`admins`, `faculty`, `news`, `admissions` — none of which match the live table names above). It looks like an early draft that was abandoned once the app switched to inline `CREATE TABLE IF NOT EXISTS`. Importing it will not set up a working database.

## Known Security Gaps (local/dev-grade site, not production-hardened)

- Default admin login `admin` / `admin123` and demo student login `ST001` / `123456` are auto-seeded on first run if the row doesn't exist (`admin.php`, `student-portal.php`). Change or remove before any real deployment.
- `db.php` has hardcoded plaintext DB credentials, no environment-based config (no `.env` / dev vs prod split).
- No CSRF tokens on any admin POST form (dozens of create/update/delete actions).
- No login rate-limiting/lockout on either the admin or student login form.
- `admin.php` login doesn't call `session_regenerate_id()` after a successful login; `student-portal.php` does. Inconsistent — align both.
- Image uploads (`admin.php`'s `uploadImage()`) allow-list extensions and are gated behind admin auth, but do not verify actual file content (MIME sniffing), and `mkdir()` uses `0777`.

**What's already done right, keep doing it:** every SQL query found in the codebase uses prepared statements (`$conn->prepare()` + `bind_param`) — no raw string-concatenated SQL was found. Passwords use `password_hash()`/`password_verify()`. Output is escaped with `htmlspecialchars()`. Keep this standard for any new code.

## Known Functional Gap

`admin.php` has a full "Events" CRUD panel (`event_posts` table) and `events-feed.php` returns that data, and `assets/js/script.js` even fetches it (`loadEventPosts()`) — but `index.html` has no element with id `eventsPostsContainer`, so the fetch runs and silently renders nothing. Events created in the admin panel currently never appear on the public site. Fix by adding an events section/container to `index.html`, or remove the dead feature.

Also note: `courses-feed.php` and the `courses` table exist but are never fetched by `assets/js/script.js` — currently orphaned. The 4 static `course-*.html` pages are what's actually linked instead, and they duplicate content that the `courses` system was presumably meant to serve dynamically.

## Conventions

- `*-feed.php` = read-only JSON API pattern consumed by `assets/js/script.js`.
- Uploaded images are named `<folder>_<unixtime>_<rand>.<ext>` by `uploadImage()` in `admin.php`; hand-placed brand assets use descriptive names (e.g. `admas-logo.png`).
- Branding: navy (`--navy` / `--primary-deep` `#082d46`) for the top info bar and footer, sky blue (`--sky` `#2e9de0` → `--sky-deep` `#0ea5e9`) for the main navbar, gold (`--accent-gold` `#f2c94c`) as the accent color. Defined once in `assets/css/style.css:root`.

## Roadmap (not yet done — prioritized)

**High — security:**
1. Replace/rotate default admin & student credentials; don't auto-seed known passwords.
2. Add CSRF tokens to all admin POST forms.
3. Add login rate-limiting/lockout to both login forms.
4. Call `session_regenerate_id()` consistently on both login flows.

**Medium — cleanup:**
5. Delete or regenerate `university.sql` so it matches the real schema (or remove it entirely).
6. Consolidate the repeated `CREATE TABLE IF NOT EXISTS` blocks (scattered across 8+ files) into one shared bootstrap/schema file.
7. Fix or remove the dead Events display path and the orphaned `courses-feed.php` (see above).
8. Update `assets/README.txt` (references a `logo.png` path that isn't actually used).

**Medium — structure:**
9. Split `admin.php` (2,300+ lines) into smaller pieces — auth, per-section CRUD, views.
10. Extract a shared `auth.php`/session-check include instead of reimplementing login checks per file.

**Low — polish:**
11. Environment-based DB config (dev vs. production) instead of hardcoded creds in `db.php`.
12. Add a root `README.md` with setup/deploy instructions.
13. Add `.htaccess` to block direct access to `.sql` files and other non-public assets.
14. Bring `teachers.php` and `course-*.html` onto the same navbar/footer/branding as `index.html` (currently bare Bootstrap pages, disconnected from the rest of the site).
