# Services

Namespace `App\Services`. Back to [app/README.md](../README.md).

## `DashboardService`

Instantiated directly by `DashboardController` (`new DashboardService()`). Every method takes `$rawWhere`, a raw MySQL condition on `created_at` chosen by the controller's `interval` map (e.g. `DATE(created_at) = CURDATE()`); for joined queries the method rewrites `created_at` to the qualified column.

| Method | Returns |
| --- | --- |
| `getTotalSales` / `getTotalPurchases` | `SUM(net_total)` of sales / purchases |
| `getTotalExpenses($rawWhere, $type)` | `SUM(amount)` from `expense_record` for `expense_type` `expense` or `gain` |
| `getExpensesByType` | sum per `expense_type` (not used by the controller) |
| `getTotalProducts` / `getTotalParties` | counts of products / parties created in the period |
| `getSalesByPaymentMethod` / `getPurchaseByPaymentMethod` | `SUM(net_total)` grouped by `payment_method` (1 Cash, 2 Online, 3 Split) |
| `getTopSellingProducts` / `getTopPurchasingProducts` | top 10 products by `SUM(net)` with `SUM(quantity)`, joined to `products` (purchase variant also aliases its sum as `total_sales`) |
| `getSalesByParty` / `getPurchaseByParty` | top 10 parties by `SUM(net_total)`, joined to `parties` |
| `downloadReport` | sales (with `party`, `saleDetails.product`, `saleDetails.unit`), purchases (same shape) and expenses for the period, returned as `BaseResponse::success(['message', 'data' => [...]])` – JSON, not a file |

The controller combines these into `card` totals plus `net_profit = (sales + gains) − (purchases + expenses)`; see the [controller table](../Http/Controllers/API/v1/README.md).

## `UserService`

Injected into `UserController` (constructor receives a `User` instance from the container).

| Method | Behaviour |
| --- | --- |
| `index(Request)` | Paginated users using base-model helpers; params `page`, `pageSize` (default 10), `cols`, `filter`, `orderField` (default `id`), `orderBy` (default `desc`), `with`. |
| `store($data)` | Hashes `password`, creates the user, syncs roles by **role id** if `roles` given. |
| `update($id, $data)` | Drops null values, re-hashes `password` if present, updates, then syncs roles only if they differ (`hasExactRoles`). Passing no roles syncs to an empty set. |
| `show($id)` | User with `roles.permissions`. |
| `destroy(Request)` | Deletes the user identified by the `{user}` route parameter; returns the exception instead of throwing on failure. |

Note: `UserController` wraps store/update in `DB::beginTransaction()` with `DB::commit()` in a `finally` block, so commit is also attempted after a rollback.
