<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class VoucherFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => Str::uuid(),
            'sold' => false,
            'sold_at' => null,
            'redeemed' => false,
            'redeemed_at' => null,
            'redeemed_at_store_id' => null,
        ];
    }
}
