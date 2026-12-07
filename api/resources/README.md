# Resources

Back to [API README](../README.md). The UI lives in the separate Angular app; this folder only holds server-rendered views used by mail, PDF export and e-mail-link landing pages.

## Views (`views/`)

| View | Used by | Purpose |
| --- | --- | --- |
| `emails/email_verification.blade.php` | `App\Mail\EmailVerification` | Verification e-mail with `$link` to `/email-verification/{id}`. |
| `emails/forgot_password.blade.php` | `App\Mail\ForgotPassword` | Reset e-mail with `$reset_link` to `/check-reset-password-link/{token}`. |
| `pdf/expenses.blade.php` | `ExpenseController@index` with `download=1` | Expense report rendered by DomPDF (`DejaVu Sans` font, table layout) → `expense-report.pdf`. |
| `errors/link_expire.blade.php` | `AuthController@emailVerification` | Verification link older than 5 days. |
| `errors/user_not_found.blade.php` | `AuthController@emailVerification` | User id in link not found. |
| `errors/token-expire.blade.php` | `AuthController@checkResetPasswordLink` | Reset token missing or older than 5 days. |
| `welcome.blade.php` | `GET /` | Stock Laravel welcome page. |

## CSS / JS

`css/app.css` (Tailwind directives only), `js/app.js` and `js/bootstrap.js` (axios setup) are the stock Laravel/Vite scaffold, built with `npm run dev` / `npm run build` (`vite.config.js`, `tailwind.config.js`). They are not used by the API.
