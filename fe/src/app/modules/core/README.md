# Core (`modules/core/`)

Project infrastructure shared by every business feature. It has no NgModule; the services are `providedIn: 'root'`.

| File | Purpose |
|---|---|
| `token.interceptor.ts` | `TokenInterceptor`, the only HTTP interceptor (registered in `app.module.ts`). It sets `Content-Type: application/json` unless the request has an `X-Dev` header. When logged in, it sets `Authorization: Bearer <token>` unless the request has an `X-Auth` header. On an HTTP **401** it shows a snackbar, clears the token and navigates to `auth/login`. |
| `token-storage.service.ts` | `TokenStorageService`, which holds the session. `storeToken(data)` saves `access_token`, `user`, `menus` and `permissions` (from the login response) to localStorage `user-data`, pushes the menus to `SidebarMenuService` and the permissions to `NgxPermissionsService`. `isAuth` lazily rehydrates from storage. `clearToken()` removes the `token` and `user-data` keys. `userUpdated$` is a BehaviorSubject of the current user. |
| `storage.service.ts` | A thin JSON wrapper around `localStorage` |
| `common.service.ts` | `CommonService`, a bag of helpers that features inject. It exposes `toastr`, `loader` (ngx-spinner), `page` (Metronic `PageInfoService`), `location` and `titleService`. `handleError(e)` formats Laravel `error.errors` messages into a toastr. `markFormGroupTouched(form)` touches every control recursively. `printHtmlContent(html, redirectUrl?)` opens a popup, prints it and optionally navigates afterwards; it is used by every Print button. `saveOfGetData(key, …)` is a localStorage cache. Also `clone()` and a file-size formatter. |
| `http-util.ts` | `HttpUtils.toHttpParams(obj)` flattens nested objects and arrays into query params (`with[0]=party`, `a.b=c`) and serialises dates as ISO strings. It is used by all `find()` calls. |
| `base.datasource.ts` | `BaseDataSource`, a CDK `DataSource` with `entitySubject`, `loadingSubject`, `paginatorTotalSubject`, `hasItems` and `originalData`, plus client-side `sortArray` and `searchInArray` helpers. Each feature's `*.datasource.ts` extends it. |
| `subscription.handler.ts` | `SubscriptionHandler` collects subscriptions (with `handler.subscribe = obs.subscribe(...)` or `add`) and unsubscribes them all in `ngOnDestroy`. |
| `find.service.ts` | `FindService`, lookup endpoints under `GET /find/*` (city, state, country, product, menu, contact-types, company...). Many methods (premise, ahj, geofence, hazmat...) look copied from another project and are unlikely to exist in this API. It also has `getRoles()` → `GET /role`. |
| `snack-bar.service.ts` | `SnackBarService`, a MatSnackBar wrapper (top-right, 10 s, success/error/info colours) |
| `confirmation-dialog/` | Standalone `ConfirmationDialogComponent`, a MatDialog with `{ title, body, okBtnName, cancelBtnName, okAction, cancelAction }`. Used before every delete. |
| `pipes/` | `firstLetter` (initials, max 2 characters) and standalone `safePipe` (DomSanitizer bypass by type: html, style, script, url, resourceUrl) |
