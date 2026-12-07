# Parties (`/app/parties`, `/app/party`)

Customers and suppliers, called "parties". They are picked by name or mobile on the sale and purchase forms.

## Components

| Component | Route / usage |
|---|---|
| `PartiesComponent` | `/app/parties`. The list loads with `with[] = state, contact`. **Add** navigates to `/app/party` (full page). **Edit** opens `AddPartiesComponent` as a dialog. **Delete** asks for confirmation first. Clicking a row goes to `/app/parties/:id`. It also loads addresses and cities for display. |
| `AddPartiesComponent` (`add-parties/`, own `AddPartiesModule`) | `/app/party`, or a dialog when editing. Fields: `name`, `gstin`, `mobile`, `email`, `contact_id`, `opening_balance`, `opening_balance_date`, `credit_limit` (toggle), `credit_limit_amount`, `billing_address_id` (required), `shipping_address_id`, `state_id`, `gst_type`. Address dropdowns have an "add new" option that opens `settings/address`'s `AddAddressComponent`. After a save it closes the dialog or navigates to `/app/parties`. |
| `PartyDetailsComponent` (`party-details/`) | `/app/parties/:id`. Loads `GET /party/{id}?with[]=createdby,contact,billingAddress.city,shippingAddress.city,state`. Has a print button. |

## API calls

- `parties.service.ts`: `GET/POST /party` and `PUT/DELETE /party/{id}`
- The add form also calls `GET /state` (sorted by name), `GET /address` and `GET /contact` (`pageSize=10000`).

## Permissions

`parties.create`, `parties.update`, `parties.delete`
