<?php

namespace Modules\Post\Tests;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\Post\Tests\Seeders\PostAnswerCommentSeeder;
use Modules\Post\Tests\Seeders\PostCategorySeeder;
use Modules\Post\Tests\Seeders\PostCommentSeeder;
use Modules\Post\Tests\Seeders\PostSeeder;
use Modules\User\Tests\Seeders\UserSeeder;
use Tests\TestCase;

class PostCommentBase extends TestCase
{
    use DatabaseTruncation;

    protected function migrateFreshUsing()
    {
        return parent::migrateFreshUsing();
    }

    protected function setUp(): void
    {
        // Parent Setup
        parent::setUp();

        $this->seed(UserSeeder::class);
        $this->seed(PostCategorySeeder::class);
        $this->seed(PostSeeder::class);
        $this->seed(PostCommentSeeder::class);
        $this->seed(PostAnswerCommentSeeder::class);
    }
}
