<?php

declare(strict_types=1);

namespace Modules\Publication\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Publication\Models\Publication;

class PublicationFactory extends Factory
{
    protected $model = Publication::class;

    public function definition(): array
    {
        return [
            'creator_id' => 100,
            'content' => fake()->sentence(),
        ];
    }
}
