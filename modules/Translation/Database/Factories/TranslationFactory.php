<?php

declare(strict_types=1);

namespace Modules\Translation\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Translation\Models\Translation;

/**
 * @extends Factory<Translation>
 */
class TranslationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Translation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'field' => fake()->word,
            'language' => fake()->unique()->languageCode,
            'text' => fake()->text,
        ];
    }

    /**
     * Define a translation as a "title".
     */
    public function title(): Factory
    {
        return $this->state(fn () => [
            'field' => 'title',
            'text' => fake()->sentence,
        ]);
    }

    /**
     * Define a translation as a "content".
     */
    public function content(): Factory
    {
        return $this->state(fn () => [
            'field' => 'content',
            'text' => fake()->text,
        ]);
    }
}
