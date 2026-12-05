# VISIONIX COD Mexico

First isolated feature package for the VISIONIX project, built inside the existing Lunar monorepo without changing its existing application packages.

## COD profit calculator

Run the standalone checks:

```bash
php packages/cod-mexico/tests/run.php
```

The calculator estimates expected economics per dispatched order in MXN. It recognizes revenue only for successful delivery, charges outbound shipping on every dispatch, estimates return freight from the refusal rate, and makes supplier product-cost-on-refusal an explicit input.

Required inputs: `sale_price_mxn`, `product_cost_mxn`, `outbound_shipping_mxn`, `delivery_rate`, and `ad_cost_per_order_mxn`.

Optional inputs: `return_shipping_mxn`, `cod_fee_rate`, and `supplier_charges_product_on_refusal`.

This is an estimate until actual supplier invoices, delivery outcomes, COD fees, and payouts are reconciled. An order is not treated as received cash merely because it was created or dispatched.

## Next integration steps

1. Import supplier catalog and stock with source timestamps.
2. Reconcile Shopify orders with supplier dispatch, delivery, refusal, and payout events.
3. Add official Shopify, WhatsApp, and Telegram adapters.
4. Build product validation from observed delivery and payout data.
