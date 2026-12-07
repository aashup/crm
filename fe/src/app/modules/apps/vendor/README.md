# Vendor / supplier (`/app/supplier`)

The folder is named `vendor`, but the route and API resource are **`supplier`**.

## Components

| Component | Usage |
|---|---|
| `VendorComponent` | `/app/supplier`. The list loads with `with[] = contact, BillingAddress, ShippingAddress`. Add, edit and delete use dialogs and confirmation. It also loads addresses and cities. |
| `AddVendorComponent` (`add-vendor/`) | Fields: `name` (3–200 chars), `contact_id`, `billing_address_id`, `shipping_address_id`, `level`, `status`, `type`, all required. Loads `/contact` and `/address`. Also routed at `/app/supplier/add`. |

## Service

`vendor.service.ts`: `GET/POST /supplier` and `PUT/DELETE /supplier/{id}`

`VendorService` is reused by the "seller" step of the [product wizard](../product/README.md) (`product/product-seller`).

## Permissions

`suppliers.create`, `suppliers.update`, `suppliers.delete`

Sales and purchases are linked to **parties**, not suppliers. How the supplier entity relates to parties on the backend is unclear from the front end.
