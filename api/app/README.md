# `app/`

Application code. Back to [API README](../README.md).

| Folder | Purpose | Docs |
| --- | --- | --- |
| `Http/Controllers/API/v1/` | All API controllers (one per resource) | [README](Http/Controllers/API/v1/README.md) |
| `Http/Controllers/API/BaseResponse.php` | Static JSON response helper (`{status, data}` / `{status, errors}`) | [response format](../README.md#response-format) |
| `Http/Controllers/Controller.php` | Abstract base controller: `AuthorizesRequests`, `DispatchesJobs`, `ValidatesRequests`, `ApiResponser` | below |
| `Http/Requests/` | Form request validation classes | [README](Http/Requests/README.md) |
| `Http/helpers.php` | Global helper functions (autoloaded via `composer.json` → `autoload.files`) | below |
| `Models/` | Eloquent models + custom base `Model` | [README](Models/README.md) |
| `Policies/` | Model policies (authorization) | [README](Policies/README.md) |
| `Services/` | `DashboardService`, `UserService` | [README](Services/README.md) |
| `Repository/` | `MenuRepository` | below |
| `Traits/` | `ApiResponser`, `BaseModelTrait` | below |
| `Mail/` | `EmailVerification`, `ForgotPassword` | below |
| `Providers/` | `AppServiceProvider`, `AuthServiceProvider` | below |

There is no `app/Http/Middleware`, `app/Console`, `app/Jobs`, `app/Events` or `app/Http/Resources` folder; middleware is configured in `bootstrap/app.php` (nothing custom besides a 404 renderer).

## `Http/helpers.php`

Defines one global function:

- `getTaxRateIdFromString(string $taxString): ?int` – parses strings like `"GST@18"` into a type (`GST`=1, `IGST`=2, `CGST`=3, `SGST`=4, `VAT`=5, `SERVICE TAX`=6, `OTHER`=7) and rate, then returns the id of the matching active, non-deleted row in `tax_rates` (or `null`). Used by Sale/Purchase/POS controllers when they auto-create product units from line items.

## `Traits/`

- **`ApiResponser`** – `success(?string $message, $data = null, int $code = 200)` and `error(?string $message, $data = null, int $code = 422)` returning `{status: "Success"|"Error", message, data}`. Mixed into the base `Controller`, so every controller has `$this->success()` / `$this->error()`. Note the argument order is *(message, data, code)*; several controllers call `$this->error("…", 500)`, which puts `500` in `data` and still responds with HTTP 422.
- **`BaseModelTrait`** – same query-builder helpers as the base `App\Models\Model` (`selectCols`, `applyFilter`, `sortOrder`, `handleWith`, `getWith`, `getBuilder`, `fullTextWildcards`). Used by models that cannot extend `App\Models\Model`: `User` (extends `Authenticatable`), `Role` / `Permission` (extend spatie models) and `UnitConversion`. Minor difference: its `sortOrder` falls back to `id desc` for unknown columns, while the base model skips ordering. See [Models/README.md](Models/README.md#base-model-behaviour).

## `Repository/MenuRepository.php`

`getMenu(User $user)` builds the sidebar menu returned at login:

- Super Admin (`hasRole('Super Admin')`): all menus with `status = 1`.
- Others: menus whose id appears in `menu_id` of the permissions granted via the user's roles.
- Ordered by `order_by`, then folded into a tree: top-level items (`parent_id` null/0) get a `children` array.

## `Mail/`

Both mailables implement `ShouldQueue`, so a queue worker must be running (`QUEUE_CONNECTION=database` in `.env.example`).

| Mailable | View | Link |
| --- | --- | --- |
| `EmailVerification(User)` | `emails.email_verification` | `{services.urls.app_url}/email-verification/{encrypt(user id)}` |
| `ForgotPassword(User, PasswordResetToken)` | `emails.forgot_password`, subject "KISSAN :: Forgot Password" | `{services.urls.app_url}/check-reset-password-link/{token}` |

## `Providers/`

Registered in `bootstrap/providers.php`.

- **`AppServiceProvider`** – empty (stock).
- **`AuthServiceProvider`** – `$policies` array is empty and `boot()` only calls `registerPolicies()` (Passport route registration is commented out). Policies are therefore resolved by Laravel's naming-convention auto-discovery (`App\Models\Foo` → `App\Policies\FooPolicy`). See [Policies/README.md](Policies/README.md).
