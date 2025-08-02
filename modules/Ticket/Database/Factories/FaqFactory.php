<?php

declare(strict_types=1);

namespace Modules\Ticket\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Ticket\Models\Faq;
use Modules\Ticket\Models\FaqCategory;

class FaqFactory extends Factory
{
    protected $model = Faq::class;

    public function definition(): array
    {
        $faq_category = FaqCategory::all()->random();

        return [
            'faq_category_id' => $faq_category,
            'title_ru' => $this->faker->sentence(3),
            'content_ru' => $this->faker->sentence(),
            'title_en' => $this->faker->sentence(3),
            'content_en' => $this->faker->sentence(),
            'title_ch' => $this->faker->sentence(3),
            'content_ch' => $this->faker->sentence(),
        ];
    }
}
