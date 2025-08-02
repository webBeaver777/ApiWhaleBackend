<?php

namespace Modules\ForceCoin\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\ForceCoin\Models\FAQ;

class FAQFactory extends Factory
{
    protected $model = FAQ::class;

    public function definition(): array
    {
        return [
            'question' => $this->faker->sentence(),
            'answer' => $this->faker->sentence(),
        ];
    }
}
