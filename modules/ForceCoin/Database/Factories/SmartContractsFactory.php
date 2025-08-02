<?php

namespace Modules\ForceCoin\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\ForceCoin\Models\SmartContract;

class SmartContractsFactory extends Factory
{
    protected $model = SmartContract::class;

    public function definition(): array
    {
        return [
            'contract' => $this->faker->sentence(),
            'title' => $this->faker->sentence(),
        ];
    }
}
