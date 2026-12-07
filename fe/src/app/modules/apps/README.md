# `modules/apps/`: business features

`apps.module.ts` is the lazy module mounted at **`/app`** (see `pages/routing.ts`). It only declares child routes:

| Route | Module | Feature |
|---|---|---|
| `/app/settings/*` | `../settings/SettingsModule` | [Master data](../settings/README.md) |
| `/app/usermanagement/*` | `../usermanagement/UserManagementModule` | [Users/roles/permissions](../usermanagement/README.md) |
| `/app/product` | `product/ProductModule` | [Product](product/README.md) |
| `/app/supplier` | `vendor/VendorModule` | [Vendor / supplier](vendor/README.md) |
| `/app/parties` | `parties/PartiesModule` | [Parties](parties/README.md) |
| `/app/party` | `parties/add-parties/AddPartiesModule` | Full-page "add party" form |
| `/app/tax-rates` | `tax-rate/TaxRateModule` | [Tax rates](tax-rate/README.md) |
| `/app/inventory` | `inventory/InventoryModule` | [Inventory](inventory/README.md) |
| `/app/purchase` | `purchase/PurchaseModule` | [Purchase list/details](purchase/README.md) |
| `/app/purchase/:id` | `PurchaseDetailsComponent` (declared directly) | duplicate of `purchase/:id` inside the module |
| `/app/sale` and `/app/sale/:id` | `sale/SaleModule` | [Sale list/details](sale/README.md) |
| `/app/direct-sale` | `direct-sale/DirectSaleModule` | [POS-style sale entry](direct-sale/README.md) |
| `/app/direct-purchase` | `direct-purchase/DirectPurchaseModule` | [Purchase entry](direct-purchase/README.md) |
| `/app/expense` | `expense/ExpenseModule` | [Expense / gain](expense/README.md) |

[`print/`](print/README.md) has no module of its own. `PrintComponent` is declared in `DirectSaleModule` (`/app/direct-sale/print/:id`).

`chat/` is the **Metronic chat demo** (private, group and drawer chat with static template content and no HTTP). It is routed separately at `/apps/chat` from `pages/routing.ts`, not through this module.

## Shared pattern

Most features follow the same layout:

| Piece | Convention |
|---|---|
| `X.component.ts/html` | List screen. A `MatTable` + `MatPaginator` + `MatSort`, a debounced search box (`fromEvent(keyup)` → `search.all`) and row actions. |
| `X.datasource.ts` | Extends [`core/BaseDataSource`](../core/README.md). `find(params)` calls the service and pushes `res.data` into the table and `res.total` into the paginator (Laravel paginator shape). |
| `X.service.ts` | `find(params)` → `GET {API_ENDPOINT}/<resource>`, `create` → `POST`, `update` → `PUT /<resource>/{id}`, `delete` → `DELETE /<resource>/{id}`. Params are serialised by `HttpUtils.toHttpParams`. Also has UI helpers `getItemCssClassByStatus` / `getItemStatusString` (0 Inactive, 1 Active, 2 Suspend). |
| `X.model.ts` | Plain class with a `clear()` method that returns an empty model |
| `add-X/` | Create/edit form, usually a `MatDialog` opened from the list with `data: { model, isEdit }`. Closing it with `true` reloads the list. |
| `X-details/` + `X-details-service.ts` | Read-only detail page at `/:id`. `findById(id, { with: [...] })` → `GET /<resource>/{id}?with[]=...`. Has a "Print" button that calls `CommonService.printHtmlContent()` on `#print-section`. |
| Delete | Opens `ConfirmationDialogComponent`, then calls `service.delete`, then shows a toastr message and reloads |
| Permissions | Add/edit/delete/view buttons are wrapped in `*ngxPermissionsOnly="['<perm>']"` |

**List query parameters** sent to the API: `page`, `pageSize`, `orderField`, `orderBy`, `filter` (JSON string such as `{"all":"text"}`), `with[]` (Eloquent relations to eager-load) and sometimes `cols[]`.

## Tax and discount conventions (sale/purchase)

These conventions come from the code:

- **Tax rate types**: 1 GST, 2 IGST, 3 CGST, 4 SGST, 5 VAT, 6 Service Tax, 7 Other. The label is sent as `"<TYPE>@<rate>"`.
- **Tax type** on a product-unit price (`sale_price_tax_type` / `purchase_price_tax_type`): `1` means the price is tax-inclusive, `2` (default) means tax-exclusive.
- **Discount type**: `1` is a flat ₹ amount, `2` is a percentage.
- **Payment method**: `1` Cash, `2` Online, `3` Split (cash + online).

## Feature READMEs

[direct-purchase](direct-purchase/README.md) · [direct-sale](direct-sale/README.md) · [expense](expense/README.md) · [inventory](inventory/README.md) · [parties](parties/README.md) · [print](print/README.md) · [product](product/README.md) · [purchase](purchase/README.md) · [sale](sale/README.md) · [tax-rate](tax-rate/README.md) · [vendor](vendor/README.md)
