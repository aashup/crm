# `_metronic/`: Metronic 8 template layer

This is vendor code from the KeenThemes Metronic 8 Angular "demo1" template. Treat it as a third-party layer. It is only lightly customised, and there are no READMEs below this folder.

| Folder | Contents |
|---|---|
| `layout/` | `LayoutModule` and `LayoutComponent`, the authenticated shell. Child routes come from `../pages/routing.ts`. `components/` holds the sidebar (logo, menu, footer), header (menu, navbar), toolbar, footer, content and scripts-init. `core/` holds `LayoutService`, `LayoutInitService`, `PageInfoService` (page title and breadcrumbs, used by `CommonService.page`) and the layout configs (`dark-sidebar`, `light-sidebar`, `dark-header`, `light-header`). |
| `kt/` | Ported KT JavaScript components (`MenuComponent`, Drawer, Scroll, Sticky, Stepper, Toggle, Swapper, PasswordMeter, Cookie, Feedback, ScrollTop), DOM/event helpers (`_utils`) and `ThemeMode` |
| `partials/` | `content/`: widgets (charts, tables, lists, stats, mixed, tiles...), dropdown menus, cards and chat-inner. `layout/`: drawers, engages, extras (user, notification, search and quick-link dropdowns, scroll-top), modals, splash screen and the theme-mode switcher. |
| `shared/` | `SharedModule` and `keenicon/` (`<app-keenicon name="..." type="...">` renders Keenicons; `icons.json` lists the icon names) |

## Project customisations (checked against code and git history)

- **Sidebar menu** (`layout/components/sidebar/sidebar-menu/`): the template's hard-coded menu items are commented out. The menu is rendered from `SidebarMenuService.menuList$` ([shared](../shared/README.md)), which is populated from the `menus` array that the API returns at login. Items with `children` become accordions. Leaf items link to `menuItem.page`, and `menuItem.icon` is a Keenicon name. Menu records are managed under **Settings → Menu** ([settings](../modules/settings/README.md)).
- **Sidebar logo** uses `assets/media/logos/custom-2.png`.
- **Header menu** (`layout/components/header/header-menu/`): most template entries are commented out. It has a "Sale" link to `app/direct-sale`.
- **User dropdown** (`partials/layout/extras/dropdown-inner/user-inner/`): shows the logged-in user from `TokenStorageService.userUpdated$`. "Sign Out" calls `AuthService.logout()` (`POST /logout`), clears the token and navigates to `auth/login`.
- Smaller edits are visible in git history but their purpose is unclear: navbar, stats widgets 3/4, `page-info.service.ts`, `scripts-init`, and various modals or drawers (mostly import and standalone flag changes).

Everything else (widgets, drawers, modals, builder configs) is unchanged template code. `pages/dashboard` imports `WidgetsModule` and `ModalsModule` from `partials/`, but its charts are custom components (see [pages](../pages/README.md)).
