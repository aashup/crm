# Tax rates (`/app/tax-rates`)

Master list of tax rates. Product units refer to them by `tax_rate_id`, and sale and purchase lines use them to compute tax.

## Components

| Component | Usage |
|---|---|
| `TaxRateComponent` | `/app/tax-rates`, a paginated list. Add and edit open `AddTaxRateComponent` in a dialog. Delete asks for confirmation first. |
| `AddTaxRateComponent` (`add-tax-rate/`) | Fields: `rate` (0–100, required), `type` (1 GST, 2 IGST, 3 CGST, 4 SGST, 5 VAT, 6 Service Tax, 7 Other) and `is_active` (1 Active, 0 Inactive). Also routed at `/app/tax-rates/add`. |

## Service

`tax-rate.service.ts`: `GET/POST /tax-rate` and `PUT/DELETE /tax-rate/{id}`

A second copy, `product/add-product-unit/rate-service.ts` (`RateService`), hits the same endpoint and is what the sale and purchase forms inject.

## Permissions

The template gates buttons with **`state.create` / `state.update` / `state.delete`**. This looks copied from the State screen; there are no `tax-rate.*` permission names.
