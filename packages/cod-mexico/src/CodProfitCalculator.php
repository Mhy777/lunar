<?php

declare(strict_types=1);

namespace Visionix\CodMexico;

use InvalidArgumentException;

final class CodProfitCalculator
{
    /**
     * Estimate expected MXN economics per order dispatched, not per order placed.
     *
     * Revenue is recognized only at successful delivery/collection. Outbound
     * freight is charged on every dispatched order. Product cost on refused
     * orders is controlled explicitly because supplier contracts differ.
     *
     * @param array{
     *   sale_price_mxn: int|float,
     *   product_cost_mxn: int|float,
     *   outbound_shipping_mxn: int|float,
     *   return_shipping_mxn?: int|float,
     *   delivery_rate: int|float,
     *   ad_cost_per_order_mxn: int|float,
     *   cod_fee_rate?: int|float,
     *   supplier_charges_product_on_refusal?: bool
     * } $input
     * @return array<string, int|float|null>
     */
    public static function calculate(array $input): array
    {
        foreach ([
            'sale_price_mxn',
            'product_cost_mxn',
            'outbound_shipping_mxn',
            'delivery_rate',
            'ad_cost_per_order_mxn',
        ] as $field) {
            if (! array_key_exists($field, $input) || ! is_numeric($input[$field])) {
                throw new InvalidArgumentException("Missing or invalid field: {$field}");
            }
        }

        $salePrice = (float) $input['sale_price_mxn'];
        $productCost = (float) $input['product_cost_mxn'];
        $outboundShipping = (float) $input['outbound_shipping_mxn'];
        $returnShipping = (float) ($input['return_shipping_mxn'] ?? 0);
        $deliveryRate = (float) $input['delivery_rate'];
        $adCost = (float) $input['ad_cost_per_order_mxn'];
        $codFeeRate = (float) ($input['cod_fee_rate'] ?? 0);
        $supplierChargesOnRefusal = (bool) ($input['supplier_charges_product_on_refusal'] ?? false);

        foreach ([
            'sale_price_mxn' => $salePrice,
            'product_cost_mxn' => $productCost,
            'outbound_shipping_mxn' => $outboundShipping,
            'return_shipping_mxn' => $returnShipping,
            'ad_cost_per_order_mxn' => $adCost,
            'cod_fee_rate' => $codFeeRate,
        ] as $field => $value) {
            if ($value < 0) {
                throw new InvalidArgumentException("Field cannot be negative: {$field}");
            }
        }

        if ($deliveryRate < 0 || $deliveryRate > 1) {
            throw new InvalidArgumentException('delivery_rate must be between 0 and 1');
        }

        if ($codFeeRate > 1) {
            throw new InvalidArgumentException('cod_fee_rate must be between 0 and 1');
        }

        $refusalRate = 1 - $deliveryRate;
        $expectedRevenue = $salePrice * $deliveryRate;
        $expectedProductCost = $productCost * (
            $deliveryRate + ($supplierChargesOnRefusal ? $refusalRate : 0)
        );
        $expectedShippingCost = $outboundShipping + ($returnShipping * $refusalRate);
        $expectedCodFees = $expectedRevenue * $codFeeRate;
        $maxBreakEvenAdCost = $expectedRevenue
            - $expectedProductCost
            - $expectedShippingCost
            - $expectedCodFees;
        $expectedProfit = $maxBreakEvenAdCost - $adCost;

        return [
            'currency' => 'MXN',
            'delivery_rate' => round($deliveryRate, 4),
            'refusal_rate' => round($refusalRate, 4),
            'expected_collected_revenue_per_dispatched_order' => round($expectedRevenue, 2),
            'expected_product_cost_per_dispatched_order' => round($expectedProductCost, 2),
            'expected_shipping_cost_per_dispatched_order' => round($expectedShippingCost, 2),
            'expected_cod_fees_per_dispatched_order' => round($expectedCodFees, 2),
            'ad_cost_per_dispatched_order' => round($adCost, 2),
            'max_break_even_ad_cost_per_dispatched_order' => round($maxBreakEvenAdCost, 2),
            'expected_net_profit_per_dispatched_order' => round($expectedProfit, 2),
            'expected_net_profit_per_delivered_order' => $deliveryRate > 0
                ? round($expectedProfit / $deliveryRate, 2)
                : null,
        ];
    }
}
