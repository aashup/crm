# Errors (`/error/*`)

This is template code. `ErrorsModule` is lazy-loaded at `/error` (not guarded).

| Route | Component |
|---|---|
| `/error/404` (default, and fallback for `**`) | `error404/Error404Component` |
| `/error/500` | `error500/Error500Component` |

`ErrorsComponent` is the wrapper layout. Unknown routes at app level and inside the layout both redirect to `error/404`.
