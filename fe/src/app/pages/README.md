# `pages/`

`routing.ts` exports `Routing`, the child routes of the authenticated Metronic layout (see [app README](../README.md#routing)). It mixes business routes (`dashboard`, `app`) with template demo routes.

## Dashboard (`/dashboard`, default page)

This is business code. `DashboardComponent` calls **`GET {API_ENDPOINT}/dashboard`** through `dashboard.service.ts` twice:

1. **Cards and graphs**: `GET /dashboard?interval=<n>[&start_date&end_date]`. Interval codes match the expense filter: 1 Today, 2 This Week, 3 Last 7 Days, 4 This Month, 5 Last 30 Days, 6 This Year, 7 Last 365 Days, 8 Current Quarter, 9–12 Q1–Q4, 13 Last Month. "Custom" is commented out. The response `data` is stored in `graphDetails`.
2. **Report data**: `GET /dashboard?download_report=1&interval=1&with[]=purchases.purchaseDetails.product`. `data.data` is kept for the PDF.

Summary cards (from `graphDetails.card`) show `total_sales`, `total_purchases`, `net_profit`, `total_parties`, `total_products`, `expenses.total_gains` and `expenses.total_expenses`. Balance is computed client-side as gains − expenses.

Graph widgets are ApexCharts components that receive data through an `@Input() data`:

| Component (folder) | Chart | Data |
|---|---|---|
| `sales-graph/sales-product` | bar | `sales.top_selling_products` |
| `sales-graph/sales-by-party` | bar | `sales.sales_by_party` |
| `sales-graph/sales-by-payment-method` | donut | `sales.sales_by_payment_method` |
| `purchase-graph/purchase-top-product` | bar | `purchase.top_purchasing_products` |
| `purchase-graph/purchase-by-party` | bar | `purchase.purchase_by_party` |
| `purchase-graph/purchase-by-payment-method` | donut | `purchase.purchase_by_payment_method` |
| `sales-graph/sales-by-channel` (pie), `sales-inventory`, `sales-receivable` (radialBar) | | Static or placeholder data with no `@Input`. Their usages in the template are commented out. |

**Download report**: `dashboard-report-service.ts` (`DashboardReportService.generateReport`) builds `business_report.pdf` client-side with `jspdf` + `jspdf-autotable`. It contains:

- Sales and Purchases tables, with line details for each bill
- an Expenses table
- a Summary: total sales, purchases, expenses and gain, and **net profit = (sales + gain) − (purchases + expenses)**, shown in red or green

## Builder (`/builder`)

This is template code. `BuilderComponent` is the Metronic layout builder. It edits the sidebar, header and toolbar config through `LayoutService` and stores it in localStorage. It has no sidebar entry.

## User / role / permission pages (`/apps/users`, `/apps/roles`, `/apps/permissions`)

This is template demo code.

- `user/`, `role/` and `permission/` each have a `*-listing` (an `angular-datatables` table through `CrudModule`'s `<app-crud>`) and a `*-details` page (`:id`).
- They use `src/app/_fake/services/*`, which call the public KeenThemes demo API (`preview.keenthemes.com/.../api/v1/users` etc.), **not** this project's API.

The real screens are under [`/app/usermanagement`](../modules/usermanagement/README.md).
