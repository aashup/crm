# Routes

Back to [API README](../README.md). Controllers are described in [app/Http/Controllers/API/v1/README.md](../app/Http/Controllers/API/v1/README.md).

| File | Contents |
| --- | --- |
| `api.php` | All JSON endpoints. Laravel adds the `/api` prefix and `api` middleware group; the file adds `/v1`. |
| `web.php` | Welcome page, e-mail-link landing routes and maintenance helpers (see warning below). |
| `console.php` | Only the stock `inspire` command. No scheduled tasks. |

Laravel 11 also registers a health check at `GET /up` (`bootstrap/app.php`). Unknown routes return `BaseResponse::error("Route not found.")`.

## `api.php` – base path `/api/v1`

Controller namespace below is `App\Http\Controllers\API\v1`.

### Public

| Method | Path | Action |
| --- | --- | --- |
| POST | `/api/v1/login` | `AuthController@login` |
| POST | `/api/v1/register` | `AuthController@register` |
| POST | `/api/v1/forgot-password` | `AuthController@forgotPassword` |
| POST | `/api/v1/reset-password` | `AuthController@resetPassword` |

### Authenticated – middleware `auth:api` (Passport bearer token)

Custom routes:

| Method | Path | Action |
| --- | --- | --- |
| POST | `/api/v1/logout` | `AuthController@logout` |
| GET | `/api/v1/find/{type}` | `FindController@handler` (`type` ∈ city, state, country, role, menu, supplier, contact, address, product, unit) |
| ANY | `/api/v1/role/{role}/sync-permission` | `RoleController@syncPermission` (route name `role.permission`) |
| ANY | `/api/v1/dashboard` | `DashboardController@index` (query `interval`, `download_report`) |

`Route::apiResource` resources – each expands to:

| Method | Path | Action |
| --- | --- | --- |
| GET | `/{resource}` | `index` |
| POST | `/{resource}` | `store` |
| GET | `/{resource}/{id}` | `show` |
| PUT/PATCH | `/{resource}/{id}` | `update` |
| DELETE | `/{resource}/{id}` | `destroy` |

| Group | Resource path (under `/api/v1`) | Controller |
| --- | --- | --- |
| Geography | `country`, `state`, `city` | `CountryController`, `StateController`, `CityController` |
| Units & tax | `unit`, `unit-conversion`, `tax-rate` | `UnitController`, `UnitConversionController`, `TaxRateController` |
| Access control | `role`, `permission`, `user`, `menu` | `RoleController`, `PermissionController`, `UserController`, `MenuController` |
| Catalogue | `product`, `product/{product}/product-unit` | `ProductController`, `ProductUnitController` |
| Contacts & parties | `contact`, `address`, `supplier`, `customer`, `party` | `ContactController`, `AddressController`, `SupplierController`, `CustomerController`, `PartyController` |
| Transactions | `purchase`, `sale`, `pos`, `payment` | `PurchaseController`, `SaleController`, `PosController`, `PaymentController` |
| Stock & expenses | `inventory`, `expense` | `InventoryController`, `ExpenseController` |

Notes:

- `permission` is registered twice with `apiResource` (harmless duplicate).
- `pos` only implements `index` (POS bootstrap data) and `store`; `show`/`update`/`destroy` are empty.
- `payment` routes exist but `PaymentController` is an empty stub.
- `PUT product/{product}` also accepts `action=add-unit` / `action=load-units` (see controller docs).
- `product/{product}/product-unit/{product_unit}`: for `update`/`destroy` the last segment is treated as the **unit id**.
- Common list query params: `page`, `pageSize`, `cols[]`, `filter` (JSON string), `orderField`, `orderBy`, `with[]`.

## `web.php`

| Method | Path | Action |
| --- | --- | --- |
| GET | `/` | `welcome` view |
| GET | `/email-verification/{id}` | `AuthController@emailVerification` – link sent in the verification e-mail; redirects to the UI or shows an error view |
| GET | `/check-reset-password-link/{token}` | `AuthController@checkResetPasswordLink` – redirects to `{UI_URL}/auth/reset-password/{token}` or shows `errors.token-expire` |
| GET | `/migrate-fresh` | Runs `migrate:fresh --seed` *(local only)* |
| GET | `/migrate` | Runs `migrate` *(local only)* |
| GET | `/dump-autoload` | Runs `composer dump-autoload` via `exec` *(local only)* |

> **Note:** `/migrate-fresh`, `/migrate` and `/dump-autoload` have no authentication, and `/migrate-fresh` wipes the database. They are therefore registered only when `APP_ENV=local`. In any other environment they return 404; run the artisan/composer commands from a shell instead.
