<?php

declare(strict_types=1);

namespace Modules\Publication\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Publication\Models\PublicationComment;

class PublicationCommentFactory extends Factory
{
    protected $model = PublicationComment::class;

    public function definition(): array
    {
        return [
            'user_id' => 400,
            'publication_id' => 1,
            'content' => $this->faker->word(),
        ];
    }
}
