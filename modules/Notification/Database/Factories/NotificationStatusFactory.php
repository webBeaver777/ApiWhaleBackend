<?php

declare(strict_types=1);

namespace Modules\Notification\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Notification\Models\Notification;
use Modules\Notification\Models\NotificationStatus;
use Modules\User\Models\User;

/**
 * @extends Factory<Notification>
 */
class NotificationStatusFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = NotificationStatus::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        /** @var Notification $notification */
        $notification = Notification::query()->inRandomOrder()->first('id');

        /** @var User $user */
        $user = User::query()->inRandomOrder()->first('id');

        return [
            'notification_id' => $notification->id,
            'user_id' => $user->id,
            'read_at' => fake()->dateTime(),
        ];
    }
}
