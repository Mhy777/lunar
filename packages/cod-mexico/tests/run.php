<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/CodProfitCalculator.php';

use Visionix\CodMexico\CodProfitCalculator;

$base = [
    'sale_price_mxn' => 1499,
    'product_cost_mxn' => 644,
    'outbound_shipping_mxn' => 150,
    'return_shipping_mxn' => 150,
    'delivery_rate' => 0.70,
    'ad_cost_per_order_mxn' => 100,
    'cod_fee_rate' => 0.05,
];

$chargedOnRefusal = CodProfitCalculator::calculate($base + [
    'supplier_charges_product_on_refusal' => true,
]);
$chargedOnlyOnDelivery = CodProfitCalculator::calculate($base + [
    'supplier_charges_product_on_refusal' => false,
]);

assert($chargedOnRefusal['expected_collected_revenue_per_dispatched_order'] === 1049.3);
assert($chargedOnRefusal['expected_net_profit_per_dispatched_order'] === 57.84);
assert($chargedOnlyOnDelivery['expected_net_profit_per_dispatched_order'] === 251.04);
assert($chargedOnRefusal['max_break_even_ad_cost_per_dispatched_order'] === 157.84);

echo "VISIONIX COD Mexico: 4 checks passed.\n";
