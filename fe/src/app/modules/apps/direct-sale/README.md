# Direct sale (`/app/direct-sale`)

This is the main screen for **creating a sale**: a full-page form for entering a bill. "Add" on the [sale list](../sale/README.md) navigates here, and the header menu "Sale" link points here.

## Files

| File | Role |
|---|---|
| `direct-sale.component.*` | The sale-entry form (`DirectSaleComponent`, OnPush) |
| `direct-sale.service.ts` | `DirectSaleService`: `find` / `create` / `update` / `delete` against **`/sale`** |
| `direct-sale.module.ts` | Routes `''` → `DirectSaleComponent` and `print/:id` → [`PrintComponent`](../print/README.md) |

## API calls

- `GET /product?pageSize=1000&with[]=units.unit` loads products with their units and prices.
- `GET /party?pageSize=1000` feeds the customer autocomplete by name or mobile.
- `GET /unit?pageSize=1000` loads all units.
- `GET /tax-rate?pageSize=1000` loads tax rates (through `product/add-product-unit/rate-service.ts`).
- `POST /sale` creates the sale.

## Form

Header fields: `party_id`, `partyName`, `mobile` (both autocomplete over parties), `amount`, `discount_amount`, `discount_type`, `net_total` (disabled, computed), `notes`, `status`, `payment_method`, `cash_amount`, `online_amount`, `transaction_id`.

`saleDetails` is a `FormArray` with one row per line item: product, unit, quantity, `price_per_unit`, discount (amount and type), `tax_rate` (id), `tax_amount`, `amount`, `net`. A product that is already in a row is removed from the product picker for the other rows.

## Calculations

1. **When a product is selected**, the row takes its first product unit (`units[0]`) and fills in the unit, price, discount and tax rate. If `sale_price_tax_type === 1` (tax inclusive), the stored price is converted to a base price with `price / (1 + rate/100)`.
2. **Line total** (`calculateItemNet`):
   - Apply the line discount (flat or %), floored at 0.
   - `tax = base × rate% × qty`.
   - `net = base × (1 + rate%) × qty`.
   - Values are rounded to 2 decimals.
3. **Bill total** (`calculateNetTotal`):
   - `amount = Σ net`. You can override `amount` manually; once you do, `isManualAmount` stops automatic updates.
   - The bill-level discount (flat or %) is then applied to give `net_total`.
   - For Cash or Online payment, the matching paid field is auto-filled with `net_total`.
4. **Return and due** (getters):
   - `returnAmount = paid − net_total` (if positive).
   - `dueAmount = max(0, net_total − paid)`.

## Validation and submit

`validateData()` blocks submission when:

- paid + due < net total
- any amount is negative
- a quantity or amount on a row is negative
- a row has no unit

On submit:

1. A mobile number without a `+` gets the prefix `+91`.
2. Each line is mapped to `rate`, `net`, `with_tax` and `tax_rate` (as a label such as `"GST@18"`). `price_per_unit` and `amount` are dropped from the rows.
3. The payload adds `name`, `return_amount` and `due_amount`, then is sent with `POST /sale`.
4. **"Save and Print"** navigates to `/app/direct-sale/print/{id}`. A plain save navigates to `/app/sale`.

Unit choice only filters the unit list. No unit-conversion maths happens on this screen (verified: there are no `conversion` references in the sale or purchase components).
