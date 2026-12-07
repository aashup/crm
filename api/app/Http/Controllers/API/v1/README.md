# API v1 controllers

Namespace `App\Http\Controllers\API\v1`. All extend `App\Http\Controllers\Controller` (so they have `$this->authorize()`, `$this->validate()`, `$this->success()` / `$this->error()`). Routes are in [`routes/api.php`](../../../../../routes/README.md). Back to [app/README.md](../../../../README.md).

## Common patterns

- **List (`index`)** – builds a query with the base-model helpers and returns Laravel's paginator JSON directly:
  ```php
  $model->handleWith($request->with)->selectCols($request->get('cols'))
        ->applyFilter($request->get('filter'))->sortOrder($request->orderField, $request->orderBy)
        ->getBuilder()->paginate($pageSize, ['*'], 'page', $request->page);
  ```
  `pageSize` defaults to the model's `$perPage` (20) when not given. See [Models/README.md](../../../../Models/README.md#base-model-behaviour).
- **show** – `$model->load($model->getWith($request->with))`; only relations whitelisted in the model's `$relations` can be eager-loaded.
- **Validation** – either a `Store*/Update*Request` form request, or inline `$request->validate($model->validationRule(), $model->validationMessage())` defined on the model.
- **Authorization** – `$this->authorize(...)` against a policy where present (see the *Authz* column). Many controllers do not authorize at all; every route still requires `auth:api` except the public auth routes.
- **Responses** – a mix of `$this->success/error` (`{status: "Success", message, data}`) and `BaseResponse::success/error` (`{status: "success", data}`). See [response format](../../../../../README.md#response-format).

## Controller table

| Controller | Domain | Key actions | Authz | Notable logic |
| --- | --- | --- | --- | --- |
| `AuthController` | Auth | `login`, `register`, `logout`, `forgotPassword`, `resetPassword`, `emailVerification` (web), `checkResetPasswordLink` (web) | – | Login requires `email_verified_at` and `status`; returns Passport token + `user` + `permissions` + `menus` (via `MenuRepository`). Register assigns roles by name and queues `EmailVerification`. Reset tokens are 160-char random strings, links valid 5 days; redirects go to `services.urls.ui_url`. |
| `DashboardController` | Reporting | `index` (any method) | – | Uses `DashboardService`. `interval` 1–7 picks a MySQL date filter (today, this week, last 7 days, this month, last 30 days, this year, last 365 days – default 7); intervals 8–13 are defined but rejected by the `in_array` check. Returns `card` totals (sales, purchases, expenses vs gains, products, parties, `net_profit = (sales + gains) − (purchases + expenses)`) and chart datasets (top 10 products, by payment method, top 10 parties, for both sales and purchases). `download_report=1` returns raw sales/purchases/expenses JSON (no PDF). |
| `SaleController` | Sales | CRUD | `viewAny`, `view`, `delete` (not on store/update) | Inside a DB transaction: creates a `Party` if `party_id` is empty (rejects duplicate names); auto-creates a `Product` + `ProductUnit` for line items given only `product_name`; upserts sale pricing on `product_has_unit`; **decrements `inventories.rem_qty`** per line with `lockForUpdate`, throwing if stock is missing/insufficient. Update first restores stock for old lines, deletes and recreates `saleDetails`, then decrements again. `destroy` deletes details and sale but does **not** restore stock. |
| `PurchaseController` | Purchases | CRUD | full | Same party/product auto-creation as sales (sets `purchase_price`). **Increments inventory**: adds to `qty` and recomputes `rem_qty = qty − total sold` for that product+unit, or creates an `Inventory` row with `unit_price = rate`. Update reverses old quantities first. Note: on exception `store` returns the raw exception object (debug leftover). `destroy` does not adjust stock. |
| `PosController` | Point of sale | `index`, `store` | – | `index` returns bootstrap data for the POS screen: all parties, active products with `productUnit` (+ `unit`, `taxRate`), active units. `store` validates with `StoreSaleRequest`, creates a `Sale` like `SaleController` but fails if a line's product-unit is missing; stock is decremented without a lock and may go negative if no inventory row exists. `show/update/destroy` are empty stubs. |
| `InventoryController` | Stock | CRUD | full | Manual stock entry; `store` sets `created_by` and `rem_qty = qty`. |
| `ExpenseController` | Expenses / gains | CRUD | full (permission-based) | `filter` JSON may include `expenseInterval` (1–13, same SQL map as dashboard), `start_date`, `end_date`. With `download=1` renders `resources/views/pdf/expenses.blade.php` via **DomPDF** and downloads `expense-report.pdf`. Inline model validation; validation errors returned via `BaseResponse::error`. |
| `ProductController` | Products | CRUD | – | `store` sets `created_by`. `update` doubles as RPC: `action=add-unit` creates a `ProductUnit` from `data`; `action=load-units` returns the product's units with `unit`. |
| `ProductUnitController` | Product ↔ unit pricing | nested CRUD under `product/{product}/product-unit` | – | `index` lists the product's units; `update` matches on `unit_id` (route key is the unit id, not a row id); `destroy` deletes from `product_has_unit` by product id + unit id and returns plain `{message}` JSON. |
| `UnitController` | Units | CRUD | – | Inline model validation. |
| `UnitConversionController` | Unit conversions | CRUD | full | Per-product `from_unit → to_unit` factor. Delete returns a friendly error on FK violation (SQLSTATE 23000). |
| `TaxRateController` | Tax rates | CRUD | full | Type codes 1–7 (GST, IGST, CGST, SGST, VAT, Service tax, Other). |
| `PartyController` | Parties (customers/suppliers) | CRUD | full | `store` creates a `Contact` when `contact_id` is empty (duplicate check compares `mob1` to name and `name` to mobile – looks swapped), inside a transaction. |
| `CustomerController` | Customers | CRUD | full | `Customer` model maps to the `parties` table, but `StoreCustomerRequest` validates `unique:customers,name` and there is no `customers` migration – likely broken/legacy. |
| `SupplierController` | Suppliers | CRUD | full | Uses `suppliers` table; FK-violation-aware delete. Success messages still say "Vendor". |
| `ContactController` | Contacts | CRUD | – | `store` sets `created_by` from the authenticated user. |
| `AddressController` | Addresses | CRUD | full | Form-request validated (`created_by` must be supplied by the client). |
| `CountryController`, `StateController`, `CityController` | Geography | CRUD | – | Inline model validation. City `index` only returns cities whose state is active. |
| `MenuController` | Sidebar menus | CRUD | – | Inline model validation. |
| `RoleController` | Roles | CRUD + `syncPermission` | `viewAny`, `syncPermission` | `syncPermission` expects `permissions` as an array of `{permissionName: bool}` maps and syncs the truthy keys. |
| `PermissionController` | Permissions | CRUD | – | Permission `name` is generated as `Str::slug("{menu name} {description}", '.')`, e.g. menu "Sale" + "view any" → `sale.view.any`. |
| `UserController` | Users | CRUD (via `UserService`) | commented out | Delegates to `UserService` (password hashing, role sync by role id). `show` returns `{title, user}` with `roles.permissions`. |
| `FindController` | Lookups | `handler($type)` | – | `GET find/{type}` dispatches to a method named after `type` (camel-cased): `city` (filter `state_id`), `state` (filter `country_id`), `country`, `role`, `menu`, `supplier`, `contact`, `address`, `product`, `unit`. Returns `id` + name for dropdowns, capped at 250–2000 rows. |
| `PaymentController` | Payments | – | – | Routed (`apiResource payment`) but every method is an empty stub. |
| `OrderController`, `ProductDetailController`, `PurchaseDetailController`, `SaleDetailController`, `LoginController` | – | – | – | Empty generated stubs; not referenced in `routes/api.php`. |

"full" = `viewAny`, `view`, `create`, `update`, `delete` are all checked. Whether a check is meaningful depends on the policy; most policies currently return `true` – see [Policies/README.md](../../../../Policies/README.md).
