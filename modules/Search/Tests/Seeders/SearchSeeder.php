<?php

namespace Modules\Search\Tests\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Modules\User\Models\User;

class SearchSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        User::factory()
            ->count(9)
            ->state(new Sequence(
                fn (Sequence $sequence) => [
                    'nickname' => $sequence->index === 3 ? 'searchNickname' : null,
                    'name' => $sequence->index === 5 ? 'searchName' : sprintf('user%s', $sequence->index + 1 + 8),
                    'account' => $sequence->index === 1 ? 'searchAccount' : Str::uuid(),
                ],
            ))
            ->create();
    }
}
