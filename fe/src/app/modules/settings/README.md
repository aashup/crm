# Settings / master data (`/app/settings/*`)

`settings.module.ts` lazy-loads one sub-module per entity. Every entity follows the [shared CRUD pattern](../apps/README.md#shared-pattern):

- `X.component` is the list.
- `add-X/` is the create/edit dialog, also routed at `add`.
- `X.service.ts` is the CRUD service on `{API_ENDPOINT}/<resource>`.
- `X.datasource.ts` and `X.model.ts` complete the set.

| Route | Folder | API resource | Form fields (from `add-X`) | Used by |
|---|---|---|---|---|
| `/app/settings/country` | `country/` | `/country` | `name`, `status` | State |
| `/app/settings/state` | `state/` | `/state` | `name`, `status`, `country_id` | Parties (`state_id`), city |
| `/app/settings/city` | `city/` | `/city` | `name`, `status`, `country_id`, `state_id` | Addresses, list displays |
| `/app/settings/address` | `address/` | `/address` | `address`, `type`, `city`, `mob1`, `mob2`, `pin`, `status` | Party billing/shipping, supplier, product seller. `AddAddressComponent` is also opened from the party form. |
| `/app/settings/contact` | `contact/` | `/contact` | `name` (3–200), `mob1`, `mob2`, `status` | Parties, suppliers |
| `/app/settings/unit` | `unit/` | `/unit` | `name`, `status` | Product units, sale/purchase/inventory unit pickers |
| `/app/settings/unit-conversion` | `unit-conversion/` | `/unit-conversion` | `product_id`, `from_unit_id`, `to_unit_id`, `conversion_factor`, `description`, `status` | Product wizard step 3, which reuses `UnitConversionService` and `UnitConversionDatasource` |
| `/app/settings/menu` | `menu/` | `/menu` | `name`, `root`, `icon` (Keenicon name), `page` (router path), `parent_id`, `order_by`, `status` | **Drives the sidebar.** The API returns the user's menus at login and `SidebarMenuService` renders them. Also used by the role-permission editor (`menu?with[]=permissions`). |

## Notes

- The wildcard route `**` redirects to `setting/city`, a relative path with a probable typo (`setting` instead of `settings`). It most likely does not resolve to the city list.
- Permission names used by the buttons: `country.*`, `state.*`, `city.create`, `address.*`, `contact.*`, `units.*`, `unit.conversions.*` and `menu.*`, where `*` stands for `create`, `update` and `delete`.
