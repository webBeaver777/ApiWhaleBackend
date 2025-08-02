<?php

declare(strict_types=1);

namespace Modules\Ticket\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Ticket\Models\TicketTopic;

class TicketTopicFactory extends Factory
{
    protected $model = TicketTopic::class;

    public function definition(): array
    {
        return [
            'title_ru' => $this->faker->sentence(),
            'title_en' => $this->faker->sentence(),
            'title_ch' => $this->faker->sentence(),
        ];
    }
}
