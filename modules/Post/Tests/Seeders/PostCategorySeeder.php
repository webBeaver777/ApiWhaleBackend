<?php

namespace Modules\Post\Tests\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Post\Models\PostCategory;

class PostCategorySeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        PostCategory::factory()
            ->count(7)
            ->create();
    }
}
