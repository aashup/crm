# Config – project-specific changes

Back to [API README](../README.md). Only differences from a stock Laravel 11 install are listed; files not mentioned (`app`, `cache`, `database`, `filesystems`, `logging`, `mail`, `queue`, `session`) appear to be the published framework defaults and are driven by `.env`. This was checked by reading, not by a line-by-line diff (vendor is not installed in this checkout).

| File | Change |
| --- | --- |
| `auth.php` | Adds an **`api` guard** with `driver => passport`, provider `users`. Default guard remains `web`. API routes use `auth:api`. |
| `passport.php` | Published Passport config: `guard => web`, keys from `PASSPORT_PRIVATE_KEY` / `PASSPORT_PUBLIC_KEY` (otherwise key files in `storage/`), `client_uuids => false`, personal access client id/secret from `PASSPORT_PERSONAL_ACCESS_CLIENT_ID` / `_SECRET`. |
| `permission.php` | Published spatie/laravel-permission config: models still `Spatie\Permission\Models\Permission` / `Role` (not the `App\Models` subclasses), teams disabled, permission cache 24 h with key `spatie.permission.cache`. |
| `cors.php` | `paths`: `api/*`, `sanctum/csrf-cookie`; `allowed_origins`: `*.xtrox.com`, `*localhost:*`; all methods/headers; no credentials. |
| `services.php` | Adds `services.urls.ui_url` (`UI_URL`, default `http://localhost:4200` – the Angular app) and `services.urls.app_url` (`APP_URL`, default `http://127.0.0.1:8000`). Used to build e-mail links and post-verification redirects. |

Not present: there is no published `config/dompdf.php` (DomPDF runs with package defaults) and no `sanctum.php` (Sanctum is not installed even though the CORS path mentions it).

Relevant `.env` keys beyond the stock ones: `UI_URL` (not in `.env.example`), `PASSPORT_*` (optional), `DB_*` (MySQL), `MAIL_*` (needed for verification / reset mails), `QUEUE_CONNECTION` (mails are queued).
