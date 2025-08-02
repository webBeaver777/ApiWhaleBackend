<?php

declare(strict_types=1);

namespace Modules\Ticket\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Ticket\Models\FaqCategory;

class FaqCategoryFactory extends Factory
{
    protected $model = FaqCategory::class;

    public function definition(): array
    {
        return [
            'category_ru' => $this->faker->title(),
            'category_en' => $this->faker->title(),
            'category_ch' => $this->faker->title(),
        ];
    }
}
