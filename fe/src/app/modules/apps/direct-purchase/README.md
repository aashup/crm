# Direct purchase (`/app/direct-purchase`)

This is the full-page form for **creating a purchase** bill. "Add" on the [purchase list](../purchase/README.md) navigates here. It is a near copy of [direct-sale](../direct-sale/README.md), with purchase fields in place of sale fields.

## Files

| File | Role |
|---|---|
| `direct-purchase.component.*` | `DirectPurchaseComponent`, the entry form |
| `direct-purchase.service.ts` | `DirectPurchaseService`: CRUD against **`/purchase`** |
| `direct-purchase.module.ts` | Route `''` → `DirectPurchaseComponent` |

## API calls

- `GET /product?pageSize=1000&with[]=units.unit`
- `GET /party?pageSize=1000`
- `GET /unit?pageSize=1000`
- `GET /tax-rate?pageSize=1000`
- `POST /purchase`

## Logic

The logic is the same as direct sale (line discount → tax → net, bill discount → `net_total`, cash/online/split payment, return and due amounts, `validateData()`), with these differences:

- Selecting a product uses the unit's `purchase_price`, `purchase_price_tax_type`, `purchase_price_discount_amount` and `purchase_price_discount_type`. A tax-inclusive price (`tax_type === 1`) is divided by `1 + rate/100`.
- The line items live in the `purchaseDetails` form array.
- After a save, the screen navigates to `/app/purchase`.

**Observed quirk**: "Save and Print" navigates to `/app/direct-sale/print/{id}` using the new **purchase** id. The print screen loads a **sale** with that id, so purchase printing from this screen looks broken. The purchase details page has its own print button.
