<?php

declare(strict_types=1);

namespace Modules\Notification\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Notification\Enums\NotificationType;
use Modules\Notification\Models\Notification;
use Modules\User\Models\User;

/**
 * @extends Factory<Notification>
 */
class NotificationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Notification::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        /** @var User $user */
        $user = User::query()->inRandomOrder()->first('id');

        return [
            'user_id' => null, // fake()->boolean() ? $user->id : null,
            'type' => fake()->randomElement(NotificationType::getSlugs()),
        ];
    }
}
