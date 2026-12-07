# Sale (`/app/sale`)

The list, edit and detail views for sales. New sales are created on [direct-sale](../direct-sale/README.md).

## Components

| Component | Route / usage |
|---|---|
| `SaleComponent` (`sale.component.*`) | `/app/sale`, the paginated list. **Add** navigates to `/app/direct-sale` (the old dialog code is commented out). **Edit** opens `AddSaleComponent` in a dialog. **Delete** asks for confirmation first. **View** links to `/app/sale/:id`. A tippy tooltip shows party contact details. |
| `AddSaleComponent` (`add-sale/`) | Edit dialog (80% × 80%). It rebuilds the `saleDetails` form array from the existing sale and uses the same tax/discount/payment calculations as direct sale. Saves with `PUT /sale/{id}`, or `POST /sale` when it is not editing. |
| `SaleDetailsComponent` (`sale-details/`) | `/app/sale/:id`, a read-only invoice view with a **Print** button (`CommonService.printHtmlContent` on `#print-section`) |
| `SaleDatasource` | Standard [BaseDataSource](../../core/README.md) subclass |

## Services and endpoints

- `sale.service.ts` (`SaleService`): `GET/POST /sale` and `PUT/DELETE /sale/{id}`
- `sale-details-service.ts` (`SaleDetailsService.findById`): `GET /sale/{id}?with[]=saleDetails.product&with[]=party.billingAddress.city.state&with[]=saleDetails.unit&with[]=createdby`. [Print](../print/README.md) uses it too.
- The list loads with `with = [saleDetails.product.units, party, saleDetails.unit]`. The list also loads cities (`CityService.find`).
- The edit dialog loads `/unit`, `/product?with[]=units.unit` and `/party`.

## Permissions

`sale.create`, `sale.update`, `sale.delete`, `sale.show`

## Module

`sale.module.ts` routes `''` → list, `add` → `AddSaleComponent` and `:id` → details. `apps.module.ts` also maps `sale/:id` to this module.
