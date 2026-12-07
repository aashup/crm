# Expense (`/app/expense`)

Records **expenses** and **gains** (miscellaneous income) and produces a PDF report.

## Files

| File | Role |
|---|---|
| `expense.component.*` | List with search, a date-range filter, selection checkboxes, add/edit/delete and a report download |
| `add-expense/` | `AddExpenseComponent` dialog. Fields: `expense_type` (`expense` or `gain`), `amount` and `note`, all required. |
| `expense.service.ts` | CRUD on **`/expense`**, plus `download(params)` (the same `GET /expense` with `responseType: blob`) |
| `expense.datasource.ts`, `expense.model.ts` | Standard pattern (see [apps](../README.md#shared-pattern)) |
| `expense.module.ts` | Routes `''` → list and `add` → `AddExpenseComponent` |

## Filters

`filter` is sent as JSON: `{ all, expenseInterval, start_date, end_date }`.

`expenseInterval` codes: 1 Today, 2 This Week, 3 Last 7 Days, 4 This Month, 5 Last 30 Days, 6 This Year, 7 Last 365 Days, 8 Current Quarter, 9–12 Quarters 1–4, 13 Last Month. Choosing `custom` enables start and end dates.

## Reports

- **Used by the UI**: `downloadExpenseReport()` calls `GET /expense?...&download=1` and saves the returned blob as `expense-report.pdf`, so the PDF is generated **server-side**.
- **Not wired to the template**: `downloadPDF()` builds the PDF client-side with `jspdf` + `jspdf-autotable`. It lists the rows, totals gain and expense, computes balance = gain − expense, and adds a green or red marker image from `assets/media/svg/general/`. It still contains a `debugger;` statement.

## Permissions

`expense.create`, `expense.update`, `expense.delete`. The component also has a `checkPermissions()` helper that reads the stored user.
