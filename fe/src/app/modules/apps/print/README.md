# Print (`/app/direct-sale/print/:id`)

`PrintComponent` renders a sale receipt and opens the browser print dialog. There is no `print.module.ts`. The component is declared in `DirectSaleModule` and routed as `print/:id` there.

## Flow

1. It reads `:id` from the route and calls `SaleDetailsService.findById(id, { with: ['saleDetails.product', 'party', 'saleDetails.unit', 'createdby'] })`, which is `GET /sale/{id}`.
2. The template `#receiptContent` renders the sale header, line items and totals. `getTotalTaxAmount()` sums `tax_amount` over the items.
3. `ngAfterViewInit` waits 200 ms, then calls `printInvoice()`, which runs `CommonService.printHtmlContent(html, '/app/sale')`:
   - It opens a blank window, writes the HTML into it and calls `print()`.
   - On `afterprint` it closes the window and navigates to `/app/sale`.

Note that the print fires only if the sale data has loaded within those 200 ms. Otherwise no print dialog appears automatically. This is inferred from the code and not tested.

It is reached from [direct-sale](../direct-sale/README.md) "Save and Print". [direct-purchase](../direct-purchase/README.md) navigates here too, with a purchase id, which is a known mismatch.

Other screens print without this component, by calling `CommonService.printHtmlContent()` on their own `#print-section` (sale, purchase, party and inventory details, and the product wizard summary).
