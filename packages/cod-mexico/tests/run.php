<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/CodProfitCalculator.php';

use Visionix\\CodMexico\\CodProfitCalculator;

function expectNear(float $actual, float $expected, string $label): void
{
    if (abs($actual - $expected) > 0.001) {
        throw new RuntimeException(sprintf('%s: expected %.2f, got %.2f', $label, $expected, $actual));
    }
}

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

expectNear((float) $chargedOnRefusal['expected_collected_revenue_per_dispatched_order'], 1049.30, 'collected revenue');
expectNear((float) $chargedOnRefusal['expected_net_profit_per_dispatched_order'], 57.84, 'profit when supplier charges refused orders');
expectNear((float) $chargedOnlyOnDelivery['expected_net_profit_per_dispatched_order'], 251.04, 'profit when supplier charges only delivered orders');
expectNear((float) $chargedOnRefusal['max_break_even_ad_cost_per_dispatched_order'], 157.84, 'break-even CAC');

echo "VISIONIX COD Mexico: 4 checks passed.\\n";
