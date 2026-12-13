<?php

namespace Database\Factories;

use App\Models\PurchaseDetail;
use Illuminate\Database\Eloquent\Factories\Factory;

class PurchaseDetailFactory extends Factory
{
    protected $model = PurchaseDetail::class;

    public function definition(): array
    {
        $purchasedQty = $this->faker->numberBetween(10, 100);
        $wgtPerUnit   = $this->faker->randomFloat(2, 40, 70);
        $expectedWgt  = $purchasedQty * $wgtPerUnit;
        $shortageWgt  = 0;
        $receivedWgt  = $expectedWgt - $shortageWgt;
        $rate         = $this->faker->randomFloat(2, 100, 500);
        $amount       = $receivedWgt * $rate;

        return [
            'purchase_id'   => \App\Models\Purchase::factory(),
            'lot_no'        => 'LOT-' . $this->faker->unique()->numberBetween(10000, 99999),
            'garden_name'   => $this->faker->city(),
            'company'       => $this->faker->company(),
            'purchased_qty' => $purchasedQty,
            'wgt_per_unit'  => $wgtPerUnit,
            'expected_wgt'  => $expectedWgt,
            'shortage_wgt'  => $shortageWgt,
            'received_wgt'  => $receivedWgt,
            'rate_basis'    => 'per_wgt',
            'rate'          => $rate,
            'amount'        => $amount,
            'sold_qty'      => 0,
            'balance_qty'   => $purchasedQty,
        ];
    }
}
