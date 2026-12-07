# Product (`/app/product`)

The product catalogue. Products are created and edited in a **six-step wizard**. Each product has one or more **product units**, and each unit carries its own sale and purchase price, tax and discount settings.

## Routes (`product.module.ts`)

| Route | Component |
|---|---|
| `/app/product` | `ProductComponent`, the list. It loads with `with[] = unit, productDetails` and is ordered by `id desc`. Add navigates to `add`, Edit to `add/:id`, View to `:id`, and Delete asks for confirmation first. |
| `/app/product/add`, `/app/product/add/:id` | `StepperComponent`, the wizard |
| `/app/product/:id` | `ProductDetailsComponent`, a read-only view. It loads `GET /product/{id}?with[]=units.unit,inventory,unitConversion` (via `product-details-service.ts`) and `/unit`. |

## Wizard (`stepper/`)

`StepperComponent` holds one parent `FormGroup` (`productInfo`, `unitInfo`, `unitConversionInfo`, `inventoryInfo`, `sellerInfo`) and a `currentStep$` from 1 to 6. In edit mode it loads `GET /product/{id}?with[]=units`. It reuses `ICreateAccount` from `modules/wizards/create-account.helper.ts`, a template leftover. `state.manager.ts` is a small BehaviorSubject state helper. Free navigation between steps (`gotoStep`) is disabled.

| Step | Component | What it does |
|---|---|---|
| 1 Product | `add-product/` | Fields `name`, `status`, `slug`, `hsn`, `item_code`. Saves with `POST /product` or `PUT /product/{id}`, then locks the form. |
| 2 Unit Settings | `product-unit/` + `add-product-unit/` dialog | Product units via `ProductUnitService`: `GET/POST /product/{pid}/product-unit` and `PUT/DELETE /product/{pid}/product-unit/{unit_id}`. Dialog fields: `unit_id`, `sale_price`, `sale_price_tax_type` (1 incl. / 2 excl.), `sale_price_discount_amount`, `sale_price_discount_type` (1 ₹ / 2 %), `purchase_price`, `purchase_price_tax_type`, `tax_rate_id` (from `RateService` → `/tax-rate`; `0` is sent as `null`), `notes`, `status`. Permission `units.create`. |
| 3 Unit Conversion | `unit-conversion/` + `add-unit-conversion/` | Conversion rules for this product, using the settings [`UnitConversionService`](../../settings/README.md) (`/unit-conversion`) filtered by `product_id`. Fields: `from_unit_id`, `to_unit_id`, `conversion_factor`, `description`, `status`. Permissions `unit.conversions.create/update/delete`. |
| 4 Inventory Setup | `product-inventory/` + `add-product-inventory/` | Stock rows via [`InventoryService`](../inventory/README.md) (`/inventory`). Permissions `inventory.*`. |
| 5 Seller Details | `product-seller/` + `add-product-seller/` | Supplier records via [`VendorService`](../vendor/README.md) (`/supplier`), using contacts and addresses. Permissions `suppliers.*`. |
| 6 Complete | `complete/` | Summary tables (units, inventory, conversions) and a **Print** button (`CommonService.printHtmlContent`) |

## Services

| File | Endpoint |
|---|---|
| `product.service.ts` | `GET/POST /product`, `GET/PUT/DELETE /product/{id}` |
| `product-unit/product-unit.service.ts` | `/product/{pid}/product-unit[/{unit_id}]` |
| `product-details/product-details-service.ts` | `GET /product/{id}` with `with[]` |
| `add-product-unit/rate-service.ts` | `/tax-rate` (also used by the sale and purchase forms) |

## How sale and purchase use product units

The sale and purchase forms load `/product?with[]=units.unit`. When you pick a product, they use **`units[0]`** for the default unit, price, tax and discount (see [direct-sale](../direct-sale/README.md)). Unit conversions are stored, but the front end does not use them in any sale or purchase calculation.

## Permissions

`products.create`, `products.update`, `products.delete`, plus the step-specific ones listed above.
