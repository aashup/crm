# Models

Namespace `App\Models`. Back to [app/README.md](../README.md). Schema history is in [database/README.md](../../database/README.md).

## Base model behaviour

Most models extend **`App\Models\Model`** (not `Illuminate\Database\Eloquent\Model` directly). Models that must extend something else use **`App\Traits\BaseModelTrait`**, which provides the same helpers: `User`, `Role`, `Permission`, `UnitConversion` (the latter extends Eloquent's `Model` + trait).

Each model describes itself through three methods and one property, which drive generic list/filter endpoints:

| Member | Purpose |
| --- | --- |
| `getAllColumns()` | `column => type` map (`int`, `text`, `array`, `date`, …). Only these columns can be selected, filtered or sorted. |
| `getDefaultColumns()` | Columns selected when the client sends no `cols`. |
| `searchableColumns()` | Columns concatenated for the fuzzy `all` search. |
| `$relations` | Whitelist of relation names that may be eager-loaded through the `with` query param. |

Helper chain used by controllers (`->handleWith()->selectCols()->applyFilter()->sortOrder()->getBuilder()`):

- `handleWith($with)` – eager-loads only whitelisted relations (supports `rel.nested` and `rel:cols` syntax; the first segment is checked).
- `selectCols($cols)` – selects requested columns that exist in `getAllColumns()`, prefixed with the table name; otherwise `getDefaultColumns()`.
- `applyFilter($filterJson)` – decodes the `filter` JSON string. `all` → `CONCAT_WS('', searchable cols) LIKE %word%word%`. Other keys: `text` type → `LIKE` with relevance ordering, `array` type → `whereIn`, anything else → `=`.
- `sortOrder($col, $dir)` – orders by `$col` if it is a known column (`asc`/`desc`, default `desc`). The trait version falls back to `id`.
- `getBuilder()` – returns the accumulated builder.
- `fullTextWildcards($term)` – helper for MySQL boolean full-text search terms (not currently called).
- `scopeActive()` – `where('status', 1)` (base model only).
- `$perPage = 20` (base model).

Models that are validated inline expose `validationRule()` / `validationMessage()`: `City`, `Country`, `State`, `Unit`, `Menu`, `Product`, `ProductUnit`, `Expense`.

> Caution: Eloquent itself uses the `protected $relations` property to store *loaded* relations. This project reuses that property name for the eager-load whitelist, so a fresh model instance starts with the whitelist strings inside its loaded-relations array. It works today because string entries are skipped during serialization, but keep it in mind when debugging relation behaviour.

## Model table

| Model | Table | Key relationships | Notes |
| --- | --- | --- | --- |
| `User` | `users` | spatie `roles` / `permissions` (via `HasRoles`) | `Authenticatable` + Passport `HasApiTokens`; `status` 1/0; password hidden. |
| `Role` | `roles` | `permissions` | Extends `Spatie\Permission\Models\Role`; `status` enum active/inactive. |
| `Permission` | `permissions` | `menu` (belongsTo `Menu`) | Extends spatie `Permission`; extra `description`, `menu_id`. |
| `Menu` | `menus` | `parent` (self), `permissions` (hasMany) | Soft deletes. Sidebar tree; see `MenuRepository`. |
| `Country` | `countries` | `state` (hasMany) | Soft deletes. |
| `State` | `states` | `country` | Soft deletes. `city()` relation uses wrong FK (`city_id`). |
| `City` | `cities` | `state`, `country` | Soft deletes. |
| `Contact` | `contacts` | `createdBy` | Soft deletes. |
| `Address` | `addresses` | `city`, `createdBy` | `vendor()` references a non-existent `Vendor` model. |
| `Party` | `parties` | `contact`, `billingAddress`, `shippingAddress`, `state` | Soft deletes. Customer/supplier ledger entity used by sales and purchases. |
| `Customer` | `parties` | `contact` | Alternate view over `parties`. |
| `Supplier` | `suppliers` | `contact`, `billingAddress`, `shippingAddress` | Whitelist uses `BillingAddress`/`ShippingAddress` (capitalised) – `with` loading by the lowercase name is rejected. |
| `Unit` | `units` | – | Soft deletes. |
| `Product` | `products` | `units` / `productUnit` (hasMany `ProductUnit`), `inventory`, `unitConversion` | Soft deletes. `hsn`, `item_code` added later. |
| `ProductUnit` | `product_has_unit` | `unit`, `taxRate` | Per product+unit prices: `sale_price`, `purchase_price`, tax types, sale discount, `tax_rate_id`. Unique (`product_id`,`unit_id`). |
| `UnitConversion` | `unit_conversions` | `product`, `fromUnit`, `toUnit` | `conversion_factor` decimal(12,6). |
| `TaxRate` | `tax_rates` | – | `type` 1–7, `rate`, `is_active`. Table has `deleted_at` but the model does not use `SoftDeletes`. |
| `Inventory` | `inventories` | `product`, `unit`, `createdBy` | `qty` (total received) and `rem_qty` (remaining). Updated by sale/purchase/POS controllers. |
| `Purchase` | `purchases` | `party`, `createdBy`, `purchaseDetails` | Payment fields: `payment_method`, `cash_amount`, `online_amount`, `return_amount`, `due_amount`, `transaction_id`. |
| `PurchaseDetail` | `purchase_details` | `purchase`, `product`, `unit` | Line items. |
| `Sale` | `sales` | `party`, `unit`, `createdBy`, `saleDetails`, `vouchers` (morphMany) | Same payment fields as purchases. |
| `SaleDetail` | `sale_details` | `sale`, `product`, `unit` | Line items; `tax_rate` stored as text. |
| `Voucher` | default `vouchers` | `party`, `reference` (morphTo via `reference_model`/`reference_id`) | The migration creates table `voucher` (singular) and the model sets no `$table`, so queries would target `vouchers`. Not used by any controller. |
| `Expense` | `expense_record` | – | Soft deletes. `expense_type` enum `expense`/`gain`, `amount`, `note`. |
| `PasswordResetToken` | `password_reset_tokens` | – | Primary key `email`, no timestamps. |
| `Order`, `Payment`, `ProductDetail` | – | – | Empty model classes. |
| `PermissionRole`, `RoleUser` | – | – | Empty `Pivot` classes, unused (spatie uses its own pivot tables). |

## Entity-relationship overview

Based on foreign keys in the migrations and model relationships (geography, user/role tables and audit `created_by` links omitted for clarity).

```mermaid
erDiagram
    PARTIES ||--o{ SALES : "party_id"
    PARTIES ||--o{ PURCHASES : "party_id"
    PARTIES ||--o{ VOUCHER : "party_id"
    CONTACTS |o--o{ PARTIES : "contact_id"
    ADDRESSES |o--o{ PARTIES : "billing/shipping_address_id"
    STATES |o--o{ PARTIES : "state_id"
    CONTACTS |o--o{ SUPPLIERS : "contact_id"
    CITIES ||--o{ ADDRESSES : "city_id"

    SALES ||--|{ SALE_DETAILS : "sale_id"
    PURCHASES ||--|{ PURCHASE_DETAILS : "purchase_id"
    PRODUCTS ||--o{ SALE_DETAILS : "product_id"
    PRODUCTS ||--o{ PURCHASE_DETAILS : "product_id"
    UNITS ||--o{ SALE_DETAILS : "unit_id"
    UNITS ||--o{ PURCHASE_DETAILS : "unit_id"

    PRODUCTS ||--o{ PRODUCT_HAS_UNIT : "product_id"
    UNITS ||--o{ PRODUCT_HAS_UNIT : "unit_id"
    TAX_RATES |o--o{ PRODUCT_HAS_UNIT : "tax_rate_id"
    PRODUCTS ||--o{ INVENTORIES : "product_id"
    UNITS ||--o{ INVENTORIES : "unit_id"
    PRODUCTS ||--o{ UNIT_CONVERSIONS : "product_id"
    UNITS ||--o{ UNIT_CONVERSIONS : "from/to_unit_id"

    MENUS ||--o{ PERMISSIONS : "menu_id"
    MENUS |o--o{ MENUS : "parent_id"
```

Stock model in short: each (`product_id`, `unit_id`) pair has one pricing row in `product_has_unit` and (normally) one row in `inventories`. Purchases add to `qty`/`rem_qty`; sales and POS sales subtract from `rem_qty`. Sales are blocked at validation time if `rem_qty` is insufficient.
