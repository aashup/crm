# CRM / Inventory Frontend (Angular)

Single-page admin app for a small trading business: products and units, inventory, parties (customers/suppliers), sales, purchases, expenses, tax rates, users/roles/permissions and a reporting dashboard. The browser title is **"KISAN App"** (`src/index.html`).

It is built on the **Metronic 8 Angular admin template** (demo1, `package.json` name `demo1`). The business code lives in `src/app/modules/apps`, `src/app/modules/settings`, `src/app/modules/usermanagement` and `src/app/pages/dashboard`. Most other folders are template code. The backend is the Laravel API in [`../api`](../api).

## Stack

| Area | Library |
|---|---|
| Framework | Angular 18 (NgModule-based, lazy-loaded feature modules), TypeScript 5.5, RxJS 7 |
| UI | Metronic 8 (Bootstrap 5.3 + Keenicons), Angular Material/CDK 18 (tables, dialogs, form fields, paginator), ng-bootstrap 17 |
| Tables | `MatTable` + custom `BaseDataSource` (business screens); `angular-datatables` (template user/role/permission pages) |
| Charts | ApexCharts via `ng-apexcharts` (dashboard) |
| PDF / print | `jspdf` + `jspdf-autotable` (dashboard and expense reports); `window.print()` of HTML snippets (invoices/receipts) |
| Permissions | `ngx-permissions` (`*ngxPermissionsOnly="['sale.create']"` etc.) |
| Feedback | `ngx-toastr`, `ngx-spinner`, `sweetalert2`, `MatSnackBar` |
| i18n | `@ngx-translate/core` (en, ch, es, jp, de, fr vocabularies inherited from the template) |
| Misc | lodash, moment, tippy.js, `angular-in-memory-web-api` (template mock) |

## Prerequisites

- Node.js compatible with Angular 18 (18.19+ or 20+) and npm
- The Laravel API running (by default the dev environment calls `http://localhost:8000/api/v1`)

## Scripts

| Command | What it does |
|---|---|
| `npm install` | Installs dependencies. Also runs `prepare` → `husky`, which installs the git hooks. |
| `npm start` | `ng serve`, the dev server at http://localhost:4200 (default serve configuration: `development`) |
| `npm run build` | `ng build`. The default configuration is `production` and output goes to `dist/`. |
| `npm run watch` | `ng build --watch --configuration development` |
| `npm test` | `ng test` (Karma + Jasmine). Most `*.spec.ts` files are generated "should create" stubs. |
| `npm run lint` | `ng lint` (`@angular-eslint/builder`) |
| `npm run rtl` | `webpack --config=rtl.config.js`. Compiles `src/assets/sass/style.scss` into `src/assets/css/style.rtl.css` (right-to-left stylesheet from the template). |

## Environments

Files are in `src/environments/`. `angular.json` replaces `environment.ts` with `environment.prod.ts` in production builds.

| Key | Purpose |
|---|---|
| `API_ENDPOINT` | Base URL of the Laravel API (`.../api/v1`). Every business service builds `${API_ENDPOINT}/<resource>`. The dev value is localhost:8000; the prod file points at the hosted API. |
| `production` | Enables `enableProdMode()` in `main.ts`. It is set to `true` in **both** files. |
| `appVersion`, `USERDATA_KEY` | Used by the template `AuthService` to build a localStorage key. The real login does not use them (see [auth](src/app/modules/auth/README.md)). |
| `isMockEnabled` | When `true`, registers `HttpClientInMemoryWebApiModule` (template fake `api/users`). Unknown URLs pass through to the real API. It is `true` in both files. |
| `apiUrl` | Template-only prefix (`api`) used by the fake auth HTTP service |
| `appThemeName`, `appPurchaseUrl`, `appPreview*`, `appDemos` | Metronic template metadata |

No secrets are stored in these files. The API issues the auth token at runtime.

## Code quality hooks

- `.husky/pre-commit` runs `npx lint-staged`.
- `lint-staged` (in `package.json`):
  - `*.ts` → `prettier --write`
  - `*.{css,json,md,scss,ts}` → `prettier --write` and `ng lint --quiet`
- Prettier config (`.prettierrc`): single quotes, 2 spaces, print width 120, trailing commas `es5`.

## Folder map

```
fe/
├── angular.json, tsconfig*.json, karma.conf.js, .eslintrc.json
├── rtl.config.js            # RTL css build (npm run rtl)
├── .husky/                  # pre-commit → lint-staged
└── src/                     → src/README.md
    ├── environments/
    ├── assets/
    └── app/                 → src/app/README.md
        ├── _metronic/       → template layer
        ├── _fake/           # template mock data/services
        ├── modules/         → module map (business + template)
        │   ├── apps/        → business features (sale, purchase, product, ...)
        │   ├── settings/    → master data (city, state, unit, menu, ...)
        │   ├── usermanagement/
        │   ├── auth/ core/ i18n/ errors/ ...
        ├── pages/           → dashboard, builder, template user/role/permission pages
        ├── services/        → SpinnerService
        └── shared/          → SidebarMenuService
```

- [src/](src/README.md)
- [src/app/](src/app/README.md)
- [src/app/_metronic/](src/app/_metronic/README.md)
- [src/app/modules/](src/app/modules/README.md) and [apps/](src/app/modules/apps/README.md)
- [src/app/pages/](src/app/pages/README.md)
- [src/app/services/](src/app/services/README.md), [src/app/shared/](src/app/shared/README.md)
