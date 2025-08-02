<?php

namespace Modules\User\Tests\Seeders;

use App\Models\AdminList;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;
use Modules\User\Models\User;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    // 1xx - admins
    // 4xx - users
    private array $overrideIds = [
        0 => 100,
        2 => 400,
    ];

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        User::factory()
            ->count(8)
            ->sequence(fn (Sequence $sequence) => [
                'id' => $this->overrideIds[$sequence->index] ?? null,
                'name' => sprintf('user%s', $sequence->index + 1),
            ])
            ->create();

        // insert admins
        AdminList::insert([
            $this->user(100),
            $this->user(101),
        ]);
    }

    private function user($user_id)
    {
        $user = User::find($user_id);

        return [
            'id' => $user->id,
            'name' => $user->name,
            'account' => $user->account,
            'email' => $user->email,
            'password' => bcrypt('password'),
        ];
    }
}
