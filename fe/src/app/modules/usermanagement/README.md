# User management (`/app/usermanagement/*`)

These are the real users, roles and permissions screens, backed by the API. Don't confuse them with the template pages `/apps/users`, `/apps/roles` and `/apps/permissions` in [`pages/`](../../pages/README.md), which use fake services.

| Route | Component | API |
|---|---|---|
| `/app/usermanagement/users` | `users/UsersComponent` + `AddUsersComponent` dialog | `GET/POST /user`, `PUT/DELETE /user/{id}`. Form fields: `name`, `email`, `status`, `password`, `cpassword`, `roles` (array of role ids, from `FindService.getRoles()` → `GET /role`). |
| `/app/usermanagement/roles` | `roles/RolesComponent` + `AddRolesComponent` dialog | `GET/POST /role`, `GET/PUT/DELETE /role/{id}` (`showRole(id, {with})`) |
| `/app/usermanagement/roles/edit-permission/:id` | `roles/edit-permission/EditPermissionComponent` | Loads the role with `with[]=permissions`, the menus with `GET /menu?with[]=permissions` (permissions grouped by menu "section") and all permissions. Has checkbox grid, select-all and copy-to-clipboard. Saves with **`POST /role/{id}/sync-permission`** `{ permissions }`. |
| (dialog) | `roles/edit-permission/add-permission-dialog/` | Creates a permission with `POST /permission` |
| `/app/usermanagement/roles/:id/sync-permission` | `roles/sync-permission/SyncPermissionComponent` | Empty stub component |
| `/app/usermanagement/permissions` | `permission/PermissionComponent` + `AddPermissionComponent` | `GET/POST /permission`, `PUT/DELETE /permission/{id}` |

Each sub-folder follows the [shared CRUD pattern](../apps/README.md#shared-pattern). In `permission/` the data source file is spelled `permission.datasouce.ts`.

## How permissions reach the UI

At login the API returns a `permissions` array. `TokenStorageService` loads it into `NgxPermissionsService`. Templates then show or hide buttons with `*ngxPermissionsOnly="['sale.create']"`. Route-level permission guards were not found; only `AuthGuard` protects routes.

The wildcard route redirects to the relative path `usermanagement/roles`, which probably doubles the prefix. This was not verified at runtime.
