# CRM / Inventory API (Laravel backend)

REST API for a small-business CRM / inventory / point-of-sale app (internally branded "KISAN"/"KISSAN" in the old README and mail subjects). It manages products and units, parties (customers/suppliers), purchases, sales and POS billing with automatic stock updates, expenses (with PDF export), a dashboard with aggregates, and role/permission-driven menus for the Angular frontend in [`../fe`](../fe).

## Tech stack

| Area | Package / version (from `composer.json`) |
| --- | --- |
| Language / framework | PHP `^8.2`, Laravel `^11.31` |
| API auth | `laravel/passport ^12.4` (personal access tokens, `auth:api` guard) |
| Roles & permissions | `spatie/laravel-permission ^6.17` |
| PDF | `barryvdh/laravel-dompdf ^3.1` |
| Tests | `pestphp/pest ^3.7` + `pest-plugin-laravel` |
| Dev tooling | `laravel/pint`, `laravel/pail`, `laravel/sail`, Vite + Tailwind (only for the default welcome page assets) |
| Database | MySQL (`.env.example` sets `DB_CONNECTION=mysql`; dashboard/expense/filter queries use MySQL-only SQL such as `CURDATE()`, `YEARWEEK()`, `CONCAT_WS`) |

## Setup

```bash
cd api
composer install
cp .env.example .env          # then set DB_*, MAIL_*, APP_URL, and optionally UI_URL
php artisan key:generate
php artisan migrate --seed    # migrations also create the Super Admin, menus, permissions, tax rates and a Passport client
php artisan passport:keys     # generates storage/oauth-*.key used to sign tokens
php artisan serve             # http://127.0.0.1:8000
php artisan queue:work        # needed: the verification / forgot-password mailables implement ShouldQueue
```

Notes:

- **Passport client:** migration `2025_07_07_165521_create_client.php` inserts a personal-access client (id 1) directly into `oauth_clients` / `oauth_personal_access_clients`, so `passport:install` / `passport:client --personal` is not required after migrating. You still need encryption keys (`passport:keys`, or `PASSPORT_PRIVATE_KEY` / `PASSPORT_PUBLIC_KEY` env vars, see [`config/passport.php`](config/passport.php)).
- **Default admin:** a "Super Admin" user and role are created by migration `2025_05_05_061630_add_default_app_setup.php`, not by a seeder. The credentials are hard-coded in that file; change the password after first login.
- **Seed data:** `db:seed` loads countries, Indian states, Uttar Pradesh cities, units, and large faker sets (5,000 contacts, 5,000 addresses, 500 products, 10 parties). See [database/README.md](database/README.md).
- **URLs used in e-mails/redirects:** `config/services.php` → `services.urls.app_url` (`APP_URL`) and `services.urls.ui_url` (`UI_URL`, default `http://localhost:4200`). `UI_URL` is not present in `.env.example`; add it if the frontend runs elsewhere.
- **CORS:** [`config/cors.php`](config/cors.php) allows `api/*` from `*.xtrox.com` and `*localhost:*`.

## Scripts

From `composer.json`:

| Command | What it does |
| --- | --- |
| `composer dev` | Runs `php artisan serve`, `queue:listen --tries=1`, `pail` (log tail) and `npm run dev` (Vite) concurrently via `npx concurrently` |
| `post-root-package-install` / `post-create-project-cmd` | Stock Laravel hooks (copy `.env`, `key:generate`, create sqlite file, `migrate --graceful`) |

Other useful commands:

```bash
php artisan test            # or ./vendor/bin/pest  (see tests/README.md)
./vendor/bin/pint           # code style
php artisan route:list --path=api
php artisan migrate:fresh --seed
```

## Folder map

| Path | README |
| --- | --- |
| `app/` | [app/README.md](app/README.md) – Http, Models, Policies, Services, Repository, Traits, Mail, Providers, `helpers.php` |
| `app/Http/Controllers/API/v1/` | [Controllers](app/Http/Controllers/API/v1/README.md) |
| `app/Http/Requests/` | [Form requests](app/Http/Requests/README.md) |
| `app/Models/` | [Models & ER overview](app/Models/README.md) |
| `app/Policies/` | [Authorization](app/Policies/README.md) |
| `app/Services/` | [Services](app/Services/README.md) |
| `routes/` | [Endpoint reference](routes/README.md) |
| `database/` | [Migrations, seeders, factories](database/README.md) |
| `config/` | [Project-specific config](config/README.md) |
| `resources/` | [Views (mail, PDF, error pages)](resources/README.md) |
| `tests/` | [Tests](tests/README.md) |

## Auth flow (summary)

1. `POST /api/v1/register` – creates a user, assigns roles by name, queues an `EmailVerification` mail with a link to `GET /email-verification/{encryptedId}` (web route). Verification links expire 5 days after the account was created; on success the user is redirected to `{UI_URL}/auth/email-verified`.
2. `POST /api/v1/login` – requires a verified e-mail and `status = 1`. Returns `access_token` (Passport personal access token), `user`, `permissions` (names of all permissions) and `menus` (menu tree filtered by the user's permissions; Super Admin sees all active menus).
3. Send `Authorization: Bearer <access_token>` to every route inside the `auth:api` group.
4. `POST /api/v1/logout` revokes the current token.
5. Password reset: `POST /api/v1/forgot-password` stores a 160-char token in `password_reset_tokens` and queues a `ForgotPassword` mail → `GET /check-reset-password-link/{token}` (web route, valid 5 days) redirects to `{UI_URL}/auth/reset-password/{token}` → `POST /api/v1/reset-password`.

Authorization inside controllers uses Laravel policies, some of which check spatie permission names such as `expense.create`. See [app/Policies/README.md](app/Policies/README.md).

## Response format

Two helpers coexist, so clients must handle both shapes:

`App\Traits\ApiResponser` (used through the base `Controller` via `$this->success()` / `$this->error()`):

```json
{ "status": "Success", "message": "…", "data": { } }   // default HTTP 200
{ "status": "Error",   "message": "…", "data": null }  // default HTTP 422
```

`App\Http\Controllers\API\BaseResponse` (static `BaseResponse::success()` / `::error()`):

```json
{ "status": "success", "data": { } }   // default HTTP 200
{ "status": "error", "errors": "…" }   // default HTTP 422
```

Other shapes:

- Most `index` actions return Laravel's raw paginator JSON (`data`, `current_page`, `total`, …) without a wrapper.
- Failed `FormRequest` / `$request->validate()` validation returns Laravel's standard 422 `{ "message", "errors" }`.
- Unknown routes return `BaseResponse::error("Route not found.")` (configured in `bootstrap/app.php`).

Common list query parameters (handled by the base model, see [app/Models/README.md](app/Models/README.md)): `page`, `pageSize`, `cols[]`, `filter` (JSON string, `all` = fuzzy search), `orderField`, `orderBy`, `with[]`.

## Security notes found while documenting

- `routes/web.php` has **unauthenticated** `GET /migrate-fresh` (runs `migrate:fresh --seed`), `GET /migrate` and `GET /dump-autoload`. They are registered only when `APP_ENV=local`, so make sure production servers do not run with `APP_ENV=local`.
- The Passport client migration and the default-admin migration contain hard-coded secrets/credentials committed to the repo.
