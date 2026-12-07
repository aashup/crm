# Invoice (`modules/invoice/`): stub

This module contains only placeholders:

- `InvoiceModule` has no declarations or routes.
- `InvoiceComponent` is standalone with an empty template.
- `InvoiceService` is empty.

Nothing imports or routes these files. Invoice and receipt printing is actually done by [`apps/print`](../apps/print/README.md) and the details pages via `CommonService.printHtmlContent()`.
