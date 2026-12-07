# `src/`

## Entry files

| File | Role |
|---|---|
| `main.ts` | Calls `enableProdMode()` when `environment.production` is set, then bootstraps `AppModule` with `platformBrowserDynamic`. |
| `index.html` | Sets the title "KISAN App" and the favicon `assets/media/logos/custom-2.png`. Loads the Inter, Roboto and Material Icons Google fonts and `assets/splash-screen.css`. An inline script picks the light/dark theme from localStorage (`kt_theme_mode_value`) or the OS preference. The root component is `<body root>`. |
| `styles.scss` | Global styles. Imports Angular Material, the Metronic sass (`assets/sass/style.scss`, `plugins.scss`, `style.angular.scss`), the ngx-toastr css and the Keenicons fonts, then adds project overrides (fonts, `mat-icon`, utility classes). Commented lines show how to switch to the RTL css. |
| `polyfills.ts` | Imports `zone.js` only. |
| `test.ts` | Karma test bootstrap |
| `typings.d.ts` | Global type declarations |

`angular.json` also includes `@angular/material/prebuilt-themes/azure-blue.css`, the DataTables Bootstrap 5 css, `tippy.js` css and the ngx-spinner animation css. Its scripts list loads jQuery and DataTables.

## `environments/`

- `environment.ts` is used for dev and serve.
- `environment.prod.ts` replaces it in production builds (see the `fileReplacements` setting in `angular.json`).

The key that matters to this app is **`API_ENDPOINT`**, the Laravel API base URL including `/api/v1`. The other keys are template metadata or mock switches. See the [root README](../README.md#environments) for the full list.

## `assets/`

Mostly Metronic template assets. Don't edit them unless you are restyling the theme.

| Folder | Contents |
|---|---|
| `sass/` | Metronic SCSS sources (`style.scss`, `plugins.scss`, `style.angular.scss`, `components/`, `layout/`, `core/`) |
| `css/` | Generated `style.rtl.css` (output of `npm run rtl`) |
| `plugins/keenicons/` | Keenicons font (duotone, outline and solid) |
| `media/` | Images. `logos/custom-2.png` is the app logo used in the sidebar and favicon. `svg/general/green.png` and `red.png` appear in the expense PDF. Everything else is template media (avatars, flags, illustrations, demos). |
| `splash-screen.css` | Styles for the loading splash screen |

## `app/`

See [app/README.md](app/README.md).
