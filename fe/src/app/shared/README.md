# `shared/`

| File | Purpose |
|---|---|
| `services/sidebar-menu.service.ts` | `SidebarMenuService` holds `menuList$`, a `BehaviorSubject<any[]>`. `TokenStorageService.storeToken()` fills it with the `menus` array from the login response (also on refresh, from localStorage). The Metronic sidebar (`_metronic/layout/components/sidebar/sidebar-menu`) renders it: items with `children` become accordions, and each item uses `name`, `icon` (Keenicon) and `page` (router link). Menus are maintained in [Settings → Menu](../modules/settings/README.md). |
| `interface.ts` | An empty file |

For HTTP and auth infrastructure see [`modules/core`](../modules/core/README.md). For the spinner see [`services/`](../services/README.md).
