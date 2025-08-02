<?php

namespace Modules\SmartContract\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\SmartContract\Models\SmartContract;

class SmartContractFactory extends Factory
{
    protected $model = SmartContract::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(),
            'contract_code' => $this->faker->sentence(),
            'label' => $this->faker->sentence(),
        ];
    }
}
