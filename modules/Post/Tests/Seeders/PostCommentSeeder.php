<?php

namespace Modules\Post\Tests\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Post\Models\PostComment;

class PostCommentSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        PostComment::factory()
            ->count(10)
            ->create();
    }
}
