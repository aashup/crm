# Inventory (`/app/inventory`)

Stock entries per product and unit.

## Components

| Component | Route / usage |
|---|---|
| `InventoryComponent` | `/app/inventory`. The list loads with `with[] = product, unit`. **Add** and **Edit** open `AddInventoryComponent` as a dialog. **Delete** asks for confirmation first. Clicking a row goes to `/app/inventory/:id`. The list also loads users (`UsersService.find`). |
| `AddInventoryComponent` (`add-inventory/`) | Form fields: `product_id`, `unit_id`, `qty` (≥0), `rem_qty` (remaining qty, ≥0), `unit_price` (≥0), `notes`, `status`. Loads `/product?pageSize=10000` and `/unit?pageSize=1000`. Also routed at `/app/inventory/add`. |
| `InventoryDetailsComponent` (`inventory-details/`) | `/app/inventory/:id`. Loads `GET /inventory/{id}?with[]=product&with[]=unit` via `inventory-details-service.ts`. Has a print button. Added in the most recent commit ("inventory details page"). |

## Service

`inventory.service.ts`: `GET/POST /inventory` and `PUT/DELETE /inventory/{id}`

The same service backs the inventory step of the [product wizard](../product/README.md) (`product/product-inventory`).

## Permissions

`inventory.create`, `inventory.update`, `inventory.delete`

The front end does not decrement stock on sale or purchase. Whether the API adjusts `rem_qty` is not visible from this code.
