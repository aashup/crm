# Auth (`/auth/*`)

These are the Metronic auth screens, wired to the Laravel API. The module is not behind the guard.

## Routes (`auth-routing.module.ts`, all inside `AuthComponent`)

| Path | Component | API |
|---|---|---|
| `login` (default) | `LoginComponent` | `POST {API_ENDPOINT}/login` `{ email, password }` |
| `registration` | `RegistrationComponent` (+ `confirm-password.validator.ts`) | `POST /register` |
| `forgot-password` | `ForgotPasswordComponent` | `POST /forgot-password` `{ email }` |
| `reset-password/:token` | `ResetPasswordComponent` | `POST /reset-password` `{ token, password, cpassword }`, then navigates to `/auth/login` |
| `vrfcn-message` | `VrfcnMessageComponent` | Shows the "verify your e-mail" message |
| `email-verified` | `EmailVerificationSuccessMessageComponent` | Shows the "e-mail verified" message |
| `**` | redirects to `login` | |

## Token flow

1. `AuthService.login()` posts the credentials. On success it calls `TokenStorageService.storeToken(response.data)` ([core](../core/README.md)).
2. `storeToken` does the following:
   - keeps `access_token` in memory
   - saves the whole payload to **localStorage `user-data`**
   - publishes `user` on `userUpdated$`
   - pushes `menus` to `SidebarMenuService` (this builds the sidebar)
   - loads `permissions` into `NgxPermissionsService`
3. `LoginComponent` navigates to `/`.
4. `TokenInterceptor` adds `Authorization: Bearer <access_token>` to every request. A 401 clears the token and redirects to `/auth/login`.
5. `AuthGuard` (`services/auth.guard.ts`) allows the layout routes only when `TokenStorageService.isAuth` is true. On a page refresh, `isAuth` rehydrates from `user-data`, which also restores the menu and permissions. When it is false, the guard redirects to `/auth/login?forwardUrl=...`.
6. Logout is the user dropdown in `_metronic`. It calls `POST /logout`, then `clearToken()`.

The token lives in localStorage. There is no refresh-token handling in the front end.

## Template leftovers

- `AuthService.getUserByToken()` (also run by `APP_INITIALIZER`) reads the localStorage key `${appVersion}-${USERDATA_KEY}`. The real login never writes that key, so in practice this returns `undefined`.
- `services/auth-http/index.ts` exports the **fake** `AuthHTTPService` (`fake/auth-fake-http.service.ts`, backed by the in-memory `api/users`). `auth-http.service.ts` is the template's "real" variant and is not used.
- `models/`: template `UserModel`, `AuthModel`, address and social-network models
