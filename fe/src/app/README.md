# `src/app/`

## Root module: `app.module.ts`

- Imports `BrowserModule`, the animations module, `HttpClientModule`, `TranslateModule.forRoot()`, `InlineSVGModule`, `NgbModule`, `SweetAlert2Module`, `ToastrModule`, `NgxSpinnerModule` and `NgxPermissionsModule.forRoot()`.
- When `environment.isMockEnabled` is set, it adds `HttpClientInMemoryWebApiModule.forRoot(FakeAPIService, { passThruUnknownUrl: true })`. This is the template mock: only `api/users` is faked and every other request goes to the real API.
- Providers:
  - **`TokenInterceptor`** (`HTTP_INTERCEPTORS`) adds `Content-Type: application/json` and `Authorization: Bearer <token>`. On a 401 it clears the token and redirects to `/auth/login`. See [modules/core](modules/core/README.md).
  - `APP_INITIALIZER` calls `AuthService.getUserByToken()`. This is template code and is effectively a no-op with the real login (see [auth](modules/auth/README.md)).
  - Material defaults: form-field appearance `outline`, paginator page sizes `[5, 10, 20, 50, 100]` with a default of 20.
  - `DatePipe`
- `app.component.ts` (selector `body[root]`) registers the translation vocabularies and initialises the theme mode.

## Routing

`app-routing.module.ts`:

| Path | Target | Guard |
|---|---|---|
| `auth` | `modules/auth/AuthModule` (lazy) | none |
| `error` | `modules/errors/ErrorsModule` (lazy) | none |
| `''` | `_metronic/layout/LayoutModule` (lazy) | `AuthGuard` |
| `**` | redirect to `error/404` | |

`LayoutModule` renders the Metronic shell (sidebar, header, toolbar). Its child routes come from **`pages/routing.ts`**:

| Path | Module |
|---|---|
| `dashboard` (default, `''` redirects here) | `pages/dashboard` |
| `builder` | `pages/builder` (template layout builder) |
| **`app`** | **`modules/apps/AppsModule`**, the business features. Inside it are `app/settings/*`, `app/usermanagement/*`, `app/product`, `app/sale`, and so on. See [modules/apps](modules/apps/README.md). |
| `apps/chat` | template chat demo |
| `apps/users`, `apps/roles`, `apps/permissions` | template datatable pages in `pages/` (they use `_fake` services) |
| `crafted/pages/profile`, `crafted/account`, `crafted/pages/wizards`, `crafted/widgets` | template demo modules |

Every feature is lazy loaded with `loadChildren`. Nesting is three levels deep: app → `AppsModule` → feature module. For example, `/app/settings/unit` loads `AppsModule` → `SettingsModule` → `UnitModule`.

**Auth guard** (`modules/auth/services/auth.guard.ts`): `canActivate` checks `TokenStorageService.isAuth`. That check uses the in-memory token or rehydrates it from localStorage `user-data`. If there is no token, the guard navigates to `/auth/login?forwardUrl=<url>`. It is applied only at the layout root, so every page under the shell is protected. Individual buttons are additionally gated by `ngx-permissions`.

## Folders

| Folder | What it is |
|---|---|
| [`_metronic/`](_metronic/README.md) | Metronic template layer: layout shell, KT JS helpers, partials and widgets, keenicon component. Partly customised (sidebar menu). |
| `_fake/` | Template mock code. `fake-api.service.ts` + `users.table.ts` feed the in-memory web API. `services/user-service.ts`, `role.service.ts` and `permission.service.ts` call a public KeenThemes demo API and are used only by the template pages `pages/user`, `pages/role` and `pages/permission`. Not used by business features. |
| [`modules/`](modules/README.md) | Feature modules, both business ones and template leftovers |
| [`pages/`](pages/README.md) | Dashboard (business), layout builder and template user/role/permission pages, plus `routing.ts` |
| [`services/`](services/README.md) | `SpinnerService` |
| [`shared/`](shared/README.md) | `SidebarMenuService`, which drives the server-defined sidebar menu. `interface.ts` is empty. |
