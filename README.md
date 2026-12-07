# KISAN App — CRM / Inventory & Billing

A business management app for products, inventory, parties (customers/suppliers), sales, purchases, expenses and a reporting dashboard, with role/permission-based access.

The repository is a monorepo with two independent apps:

| Folder | What | Stack |
|---|---|---|
| [`api/`](api/README.md) | REST API | PHP 8.2, Laravel 11, Laravel Passport, spatie/laravel-permission, dompdf, MySQL |
| [`fe/`](fe/README.md) | Admin web UI | Angular 18, Metronic 8 template, Angular Material, ApexCharts, jsPDF |

## Architecture

```mermaid
flowchart LR
  B[Browser<br/>Angular app :4200] -- "Bearer token<br/>/api/v1/*" --> A[Laravel API :8000]
  A --> D[(MySQL)]
  A -- queued mail --> M[SMTP]
  M -. verify / reset links .-> A
  A -. redirect to UI_URL .-> B
```

- **API base:** `/api/v1`. Public routes: `login`, `register`, `forgot-password`, `reset-password`. Everything else needs `auth:api` (Passport personal access token).
- **Login** returns the token, the user, their permission names and a **menu tree filtered by permission**. The frontend stores this in localStorage, builds the sidebar from the menus, and uses the permission names (e.g. `sale.create`) to show or hide UI.
- **List endpoints** share one query convention: `page`, `pageSize`, `cols[]`, `filter` (JSON string), `with[]` (relations to eager-load), and they return Laravel paginator JSON.
- **Stock:** purchases add to inventory (`qty` / `rem_qty`); sales remove from it, and stock is checked during validation.

## Features

- **Products:** a 6-step wizard covering units with sale/purchase prices, tax and discount, unit conversions, inventory and sellers.
- **Inventory**, **parties** (customers and suppliers), **vendors** and **tax rates** (GST, IGST, CGST, SGST, VAT…).
- **Sales and purchases:** full-page "direct" bill forms with per-line discount and tax, a bill-level discount, and cash, online or split payment. Sales can be printed as a receipt.
- **Expenses and gains**, with a server-generated PDF report.
- **Dashboard:** totals, top products, sales and purchases by party and by payment method, and a client-side business report PDF.
- **Settings master data:** country, state, city, address, contact, unit, unit conversion, menu.
- **User management:** users, roles, permissions, and syncing permissions to a role.

## Quick start

**Backend** (see [api/README.md](api/README.md) for details):

```bash
cd api && composer install && cp .env.example .env
```

```bash
php artisan key:generate && php artisan migrate --seed && php artisan passport:keys
```

```bash
composer dev
```

`composer dev` starts the server on :8000, the queue worker (mails are queued), the log tail and Vite. Migrations create the Super Admin user and role, the menus, the permissions, the default tax rates and the Passport client. Seeders add location data, units and demo data.

**Frontend** (see [fe/README.md](fe/README.md) for details):

```bash
cd fe && npm install && npm start
```

The app runs at http://localhost:4200. It calls `API_ENDPOINT` from `fe/src/environments/environment.ts`, which defaults to `http://localhost:8000/api/v1`.

## Documentation map

**Backend**

- [api/app](api/app/README.md): app structure, traits, mail, providers
  - [Controllers (v1)](api/app/Http/Controllers/API/v1/README.md) · [Requests](api/app/Http/Requests/README.md) · [Models (ER diagram)](api/app/Models/README.md) · [Policies](api/app/Policies/README.md) · [Services](api/app/Services/README.md)
- [api/routes](api/routes/README.md): endpoint reference
- [api/database](api/database/README.md): migrations, seeders, factories
- [api/config](api/config/README.md) · [api/resources](api/resources/README.md) · [api/tests](api/tests/README.md)

**Frontend**

- [fe/src](fe/src/README.md) → [fe/src/app](fe/src/app/README.md): bootstrapping, routing, guards
- [_metronic](fe/src/app/_metronic/README.md): template layer
- [modules](fe/src/app/modules/README.md): what is business code and what is template leftover
  - [apps](fe/src/app/modules/apps/README.md): shared CRUD pattern
    - [product](fe/src/app/modules/apps/product/README.md) · [inventory](fe/src/app/modules/apps/inventory/README.md) · [parties](fe/src/app/modules/apps/parties/README.md) · [vendor](fe/src/app/modules/apps/vendor/README.md) · [tax-rate](fe/src/app/modules/apps/tax-rate/README.md)
    - [sale](fe/src/app/modules/apps/sale/README.md) · [direct-sale](fe/src/app/modules/apps/direct-sale/README.md) · [purchase](fe/src/app/modules/apps/purchase/README.md) · [direct-purchase](fe/src/app/modules/apps/direct-purchase/README.md) · [expense](fe/src/app/modules/apps/expense/README.md) · [print](fe/src/app/modules/apps/print/README.md)
  - [auth](fe/src/app/modules/auth/README.md) · [core](fe/src/app/modules/core/README.md) · [settings](fe/src/app/modules/settings/README.md) · [usermanagement](fe/src/app/modules/usermanagement/README.md) · [i18n](fe/src/app/modules/i18n/README.md) · [errors](fe/src/app/modules/errors/README.md)
- [pages](fe/src/app/pages/README.md): dashboard · [services](fe/src/app/services/README.md) · [shared](fe/src/app/shared/README.md)

## Known issues

These were found while writing the docs and have **not** been fixed. More detail is in each folder's README.

- **Security:** a Passport client secret and the default admin password are hard-coded in committed migrations.
- **Authorization:** only the Expense, Role and Inventory-show endpoints actually check permissions; every other endpoint is open to any logged-in user. A fresh Super Admin also lacks the `expense.*`, `parties.*` and `tax.rates.*` permissions.
- **Stock:** deleting a sale or purchase does not adjust stock.
- **Frontend:** direct-purchase "Save and Print" navigates to the *sale* print page.
- **Frontend:** the tax-rate screen checks `state.*` permissions instead of its own.
- **Frontend:** `production: true` and `isMockEnabled: true` are set in the dev environment.
- **Tests:** there are only the Laravel example tests.
- **Template leftovers:** the frontend still contains Metronic demo modules (account, profile, wizards, widgets-examples, chat, builder, `_fake`). See [modules/README.md](fe/src/app/modules/README.md) before deleting any of them.
