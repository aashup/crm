# Form requests

Namespace `App\Http\Requests`. Back to [app/README.md](../../README.md).

## Organization & conventions

- One pair per resource: `Store{Model}Request` (create) and `Update{Model}Request` (update), generated with `php artisan make:model -a` style naming. Update rules are mostly copies of the store rules.
- Requests are type-hinted in controller methods, so Laravel validates before the action runs and returns the standard 422 `{message, errors}` response on failure.
- `authorize()` returns `true` in every request that is actually used. Real authorization (where it exists) happens in controllers via policies, not here.
- Controllers read `$request->validated()` (sales, purchases, parties, users) or `$request->all()` (others).
- Enum-like integers are validated with `in:` and documented in comments, e.g. `discount_type` 1 = fixed / 2 = percentage, `payment_method` 1 = Cash / 2 = Online / 3 = Split, `status` 1 = active / 2 = inactive (sales/purchases), tax `type` 1–7.
- Mobile numbers for parties/sales/purchases must match `^\+[0-9\s\-\(\)\.]{7,20}$` (international format with leading `+`).
- Nested line items are validated with wildcard rules (`saleDetails.*.quantity`, `purchaseDetails.*.net`, …).
- Cross-field business rules live in `withValidator()` → `$validator->after(...)`.
- Custom messages are provided via `messages()` in the sale/purchase/party requests.
- Several resources do **not** use these classes and validate inline with rules defined on the model (`$model->validationRule()` / `validationMessage()`): Country, State, City, Unit, Menu, Product, ProductUnit, Expense.

## By domain

### Sales & purchases

| Request | Notes |
| --- | --- |
| `StoreSaleRequest` / `UpdateSaleRequest` | Header: `party_id` (nullable; otherwise `name` + `mobile` required), `amount`, `discount_*`, `net_total`, `status`, `payment_method`, `cash_amount` / `online_amount` (required by method), `transaction_id`, `return_amount`, `due_amount`. Lines `saleDetails[]`: `product_id` or `product_name`, `unit_id`, `quantity ≥ 1`, `rate`, `discount_*`, `tax_amount`, `tax_rate` (string like `GST@18`), `net`, `with_tax`. `after` hook checks: paid amounts − return + due = `net_total` for the chosen payment method; **stock availability** per line against `inventories.rem_qty` (update adds back the quantity already on the sale); `amount ≥ Σ net`; discount ≤ amount; `net_total ≤ amount`. Also used by `PosController@store`. |
| `StorePurchaseRequest` / `UpdatePurchaseRequest` | Same shape with `purchaseDetails[]`; same payment and amount checks, no stock check. |

### Inventory & products

| Request | Notes |
| --- | --- |
| `StoreInventoryRequest` / `UpdateInventoryRequest` | `product_id`, `unit_id` (exist), `qty` integer ≥ 0, `unit_price`, `notes`, `status`. |
| `StoreUnitConversionRequest` / `UpdateUnitConversionRequest` | `product_id`, `from_unit_id`, `to_unit_id`, `conversion_factor`, `description`, `status`. |
| `StoreTaxRateRequest` / `UpdateTaxRateRequest` | `rate` 0–100, `type` in 1–7, `is_active`. |
| `StoreProductRequest`, `UpdateProductRequest`, `StoreUnitRequest`, `UpdateUnitRequest`, `StoreProductDetailRequest`, `UpdateProductDetailRequest` | Unused stubs (`authorize()` returns `false`, no rules). |

### Parties, contacts, addresses

| Request | Notes |
| --- | --- |
| `StorePartyRequest` / `UpdatePartyRequest` | `contact_id` or `name` + `mobile`; `gstin`, `opening_balance(_date)`, `gst_type` 1–3 (unregistered / regular / composition), `credit_limit` + `credit_limit_amount`, `billing_address_id` (required), `shipping_address_id`, `state_id`, `email`. |
| `StoreSupplierRequest` / `UpdateSupplierRequest` | `name` unique in `suppliers`, `contact_id`, billing/shipping address ids, `gst`, `notes`, `type`, `level`, `status`. |
| `StoreCustomerRequest` / `UpdateCustomerRequest` | `name` (`unique:customers,name` – there is no `customers` table), `contact_id`, `address_id`. |
| `StoreContactRequest` / `UpdateContactRequest` | `name`, `mob1`, `mob2`, `status`. |
| `StoreAddressRequest` / `UpdateAddressRequest` | `address`, `pin`, `mob1`, `mob2`, `type`, `city_id`, `status`, `created_by`. |

### Users, roles, permissions

| Request | Notes |
| --- | --- |
| `StoreUserRequest` / `UpdateUserRequest` | `name`, `email` (unique on store), `password` min 6 + `cpassword` same, `status`, `roles[]` (role **ids**). On update password/roles are optional. The update e-mail rule is written as `email:unique:users,email,{id}` (colon instead of pipe), so uniqueness is not actually enforced on update. |
| `StoreRoleRequest` / `UpdateRoleRequest` | `name`, `guard_name` in `api,web`. |
| `StorePermissionRequest` / `UpdatePermissionRequest` | `description` (unique), `guard_name` in `api,web`, `menu_id`. The permission `name` is derived in the controller. |

### Unused stubs

`Store/Update` for `City`, `Country`, `State`, `Order`, `Payment`, `PurchaseDetail`, `SaleDetail` have no rules and (except `UpdateCountryRequest`, which returns `true`) `authorize()` returns `false`. `CountryController@update` type-hints `UpdateCountryRequest` but then validates with the model rules.
