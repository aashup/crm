# Policies & authorization

Back to [app/README.md](../README.md).

## How it works

1. **Authentication** – API routes use the `auth:api` guard (Passport driver, see [config/README.md](../../config/README.md)).
2. **Roles & permissions** – `spatie/laravel-permission`. `User` uses `HasRoles`; roles and permissions are created with `guard_name = 'api'`. App models `App\Models\Role` / `App\Models\Permission` extend the spatie models (but `config/permission.php` still points at the spatie classes).
3. **Policies** – controllers call `$this->authorize('ability', Model|instance)`. Policies may check a spatie permission (`$user->can('expense.create')`) or simply return a constant.
4. **Menus** – permissions carry a `menu_id`; at login `MenuRepository` returns only menus the user has at least one permission for (Super Admin gets all active menus). The frontend also receives the flat list of permission names.

## Registration

`App\Providers\AuthServiceProvider::$policies` is empty, and nothing calls `Gate::policy()` or `Gate::before()`. Policies are found by Laravel's auto-discovery convention: `App\Models\Sale` → `App\Policies\SalePolicy`. Consequences:

- There is **no Super Admin bypass** (`Gate::before`). Super Admin only passes permission-based checks for permissions it was actually granted. The initial setup migration and the Unit Conversions migration grant their permissions to Super Admin, but the Expense, Parties and Tax Rates migrations create permissions **without** granting them, so on a fresh install Super Admin gets 403 on the Expense endpoints until `expense.*` permissions are synced to the role (via `role/{role}/sync-permission`). `RolePolicy::syncPermission` additionally allows the "Super Admin" role by name.
- `userPolicy.php` declares class `userPolicy` (lower-case `u`). Whether discovery resolves it for `User` depends on case-insensitive class/file lookup; it is effectively unused because `UserController`'s authorize calls are commented out (except the unrouted `edit`).

## Permission naming convention

Permission names are generated as `Str::slug("{Menu name} {action}", '.')`:

| Menu | Example permission names |
| --- | --- |
| Sale | `sale.view.any`, `sale.show`, `sale.create`, `sale.update`, `sale.delete` |
| Role | `role.view.any` … plus `role.sync.permission` |
| Unit Conversions | `unit.conversions.view.any`, … |
| Tax Rates | `tax.rates.view.any`, … |
| Parties | `parties.view.any`, … |

Standard actions created per menu: `view any`, `show`, `create`, `update`, `delete`. The same rule is used by `PermissionController` when permissions are added through the API. Seeding is described in [database/README.md](../../database/README.md).

## Current policy behaviour

Abilities in order: `viewAny`, `view`, `create`, `update`, `delete`, `restore`, `forceDelete`.

| Policy | Behaviour |
| --- | --- |
| `ExpensePolicy` | Permission-based: `expense.view.any`, `expense.show`, `expense.create`, `expense.update`, `expense.delete`; restore/forceDelete `false`. |
| `RolePolicy` | `viewAny` → `role.view.any`; `syncPermission` → `role.sync.permission` or role "Super Admin"; all others `false` (not called by the controller). |
| `InventoryPolicy` | `view` → `inventory.show`; others `true` (restore/forceDelete `false`). |
| `SalePolicy`, `PurchasePolicy`, `ProductPolicy`, `ProductDetailPolicy`, `UnitPolicy`, `UnitConversionPolicy`, `CountryPolicy`, `OrderPolicy` | Always `true`. |
| `AddressPolicy`, `CustomerPolicy`, `PartyPolicy`, `SupplierPolicy`, `TaxRatePolicy` | `true` for CRUD, `false` for restore/forceDelete. |
| `CityPolicy`, `ContactPolicy`, `StatePolicy`, `PaymentPolicy`, `PermissionPolicy`, `PurchaseDetailPolicy`, `SaleDetailPolicy` | Always `false` – harmless today because the corresponding controllers never call `authorize`. |
| `userPolicy` | `viewAny` `true`, everything else `false`. |

In practice, only Expense, Role (list/sync) and Inventory (show) are restricted by permissions; everything else is open to any authenticated user. Which controllers call `authorize` is listed in the [controller table](../Http/Controllers/API/v1/README.md).
