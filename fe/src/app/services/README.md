# `services/`

| File | Purpose |
|---|---|
| `spinner.service.ts` | `SpinnerService` (`providedIn: 'root'`). `show()` and `hide()` wrap `NgxSpinnerService`. Feature components call it around API requests. The spinner type is `ball-spin-fade-rotating` (configured in `app.module.ts`). |

The other shared services (HTTP params helper, token interceptor and storage, `CommonService`, `FindService`, snack bar) live in [`modules/core`](../modules/core/README.md). The project has **no generic HTTP wrapper service**: each feature service injects `HttpClient` directly and builds URLs from `environment.API_ENDPOINT`.
