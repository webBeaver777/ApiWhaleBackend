<?php

namespace Modules\Variable\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\Variable\Models\Variable;

class VariableFactory extends Factory
{
    protected $model = Variable::class;

    public function definition(): array
    {
        return [
            'key' => Str::slug(fake()->unique()->text),
            'value' => rand(0, 1) ? fake()->text(255) : null,
        ];
    }
}
