# `modules/`

## Map

| Module | Kind | Routed at | Notes |
|---|---|---|---|
| [`apps/`](apps/README.md) | **Business** | `/app/*` | Product, inventory, parties, supplier, tax rates, sale, purchase, direct sale/purchase, expense, print. Also wires `settings` and `usermanagement`. |
| [`settings/`](settings/README.md) | **Business** (master data) | `/app/settings/*` | Address, city, contact, country, menu, state, unit, unit-conversion |
| [`usermanagement/`](usermanagement/README.md) | **Business** | `/app/usermanagement/*` | Users, roles, permissions, role-permission editor |
| [`auth/`](auth/README.md) | **Business** (adapted from template) | `/auth/*` | Login, registration, forgot/reset password, e-mail verification screens |
| [`core/`](core/README.md) | **Business infrastructure** | none | Token interceptor and storage, `CommonService`, `BaseDataSource`, `FindService`, confirmation dialog, pipes |
| `shared-material-module/` | Infrastructure | none | `SharedMaterialModuleModule`, which re-exports about 30 Angular Material modules used by the feature modules |
| [`i18n/`](i18n/README.md) | Template | none | ngx-translate service and vocabularies |
| [`errors/`](errors/README.md) | Template | `/error/404`, `/error/500` | Error pages |
| [`invoice/`](invoice/README.md) | Stub | not routed | Empty module, component and service |
| [`purchase/`](purchase/README.md) | Stub | not routed | Empty `PurchaseModule` and `PurchaseService`. The real purchase feature is `apps/purchase`. |
| [`sale/`](sale/README.md) | Stub | not routed | Empty `SaleModule` and `SaleService`. The real sale feature is `apps/sale`. |
| `payment/` | Stub | not routed | Only an empty `PaymentModule`. No README. |
| `crud/` | Template | none | `CrudModule` / `<app-crud>`, an `angular-datatables` wrapper used only by the template pages `pages/user`, `pages/role` and `pages/permission` |
| `account/` | Template demo | `/crafted/account` | Metronic account overview/settings. The sidebar link is commented out. |
| `profile/` | Template demo | `/crafted/pages/profile` | Metronic profile tabs (overview, projects, campaigns, documents, connections) |
| `wizards/` | Template demo | `/crafted/pages/wizards` | Metronic horizontal/vertical wizards. **`create-account.helper.ts` is imported by `apps/product/stepper`**, so don't delete this module without moving that file. |
| `widgets-examples/` | Template demo | `/crafted/widgets` | Showcase of Metronic widgets |
| `apps/chat/` | Template demo | `/apps/chat` | Static Metronic chat screens with no API calls. See the [apps README](apps/README.md). |

"Template demo" modules are still routed in `pages/routing.ts`, but they have no sidebar entries and make no calls to the CRM API.
