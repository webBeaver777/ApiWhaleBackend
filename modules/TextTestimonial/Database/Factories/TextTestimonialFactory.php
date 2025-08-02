<?php

declare(strict_types=1);

namespace Modules\TextTestimonial\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\TextTestimonial\Models\TestimonialText;

class TextTestimonialFactory extends Factory
{
    protected $model = TestimonialText::class;

    public function definition(): array
    {
        return [
            'user_id' => $this->faker->unique()->randomDigit(),
            'wallet_address' => $this->faker->sentence(),
            'name' => $this->faker->word(),
            'estimation' => '5',
            'description' => $this->faker->sentence(),
            'favorite' => 1,
        ];
    }
}
