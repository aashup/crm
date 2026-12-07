# Purchase (`/app/purchase`)

The list, edit and detail views for purchases. New purchases are created on [direct-purchase](../direct-purchase/README.md).

## Components

| Component | Route / usage |
|---|---|
| `PurchaseComponent` | `/app/purchase`, the paginated list. **Add** navigates to `/app/direct-purchase`. **Edit** opens `AddPurchaseComponent` in a dialog. **Delete** asks for confirmation first. **View** links to `/app/purchase/:id`. |
| `AddPurchaseComponent` (`add-purchase/`) | Edit dialog that mirrors the sale edit dialog (line items, tax, discount, payment). Saves with `PUT /purchase/{id}`, or `POST /purchase` when creating. |
| `PurchaseDetailsComponent` (`purchase-details/`) | `/app/purchase/:id`, a read-only view with a **Print** button (`#print-section`) |
| `PurchaseDatasource` | Standard [BaseDataSource](../../core/README.md) subclass |

## Services and endpoints

- `purchase.service.ts`: `GET/POST /purchase` and `PUT/DELETE /purchase/{id}`
- `purchase-details-service.ts`: `GET /purchase/{id}?with[]=purchaseDetails.product&with[]=party&with[]=party.billingAddress.city.state&with[]=purchaseDetails.unit&with[]=createdby`
- The list loads with `with = [purchaseDetails, purchaseDetails.product.units, purchaseDetails.unit, party, unit, createdby]`.
- The edit dialog loads `/unit`, `/product?with[]=units.unit` and `/party`.

## Permissions

`purchase.create`, `purchase.update`, `purchase.delete`, `purchase.show`

## Routes

`purchase.module.ts` routes `''` → list, `add` → `AddPurchaseComponent` and `:id` → details. `apps.module.ts` also declares `purchase/:id` → `PurchaseDetailsComponent` directly.
