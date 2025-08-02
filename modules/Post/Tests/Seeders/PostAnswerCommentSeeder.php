<?php

namespace Modules\Post\Tests\Seeders;

use Illuminate\Database\Seeder;
use Modules\Post\Models\PostAnswerComment;

class PostAnswerCommentSeeder extends Seeder
{
    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        PostAnswerComment::factory()
            ->count(10)
            ->create();
    }
}
