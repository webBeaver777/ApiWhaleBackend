<?php

namespace Modules\ForceCoin\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\ForceCoin\Models\About;

class AboutFactory extends Factory
{
    protected $model = About::class;

    public function definition(): array
    {
        return [
            'content' => $this->faker->sentence(),
        ];
    }
}
