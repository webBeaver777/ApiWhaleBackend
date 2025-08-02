<?php

namespace Modules\ForceCoin\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\ForceCoin\Models\Roadmap;

class RoadmapFactory extends Factory
{
    protected $model = Roadmap::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(),
            'progress' => $this->faker->numberBetween(1, 100),
            'quarterly_date' => $this->faker->sentence(),
            'color' => $this->faker->sentence(),
            'sort_id' => $this->faker->numberBetween(1, 10),
            'items' => json_encode([
                $this->faker->sentence(),
                $this->faker->sentence(),
                $this->faker->sentence(),
            ]),
        ];
    }
}
