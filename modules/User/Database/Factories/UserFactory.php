<?php

declare(strict_types=1);

namespace Modules\User\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\User\Models\User;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        $accountParent = Str::uuid();

        return [
            'account' => $accountParent,
            'email' => $this->faker->email(),
            'remember_token' => bcrypt('password'),
            'parent' => $accountParent,
        ];
    }
}
