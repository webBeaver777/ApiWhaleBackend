<?php

namespace Modules\Publication\Tests\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Publication\Models\PublicationComment;

class PublicationCommentSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        PublicationComment::factory()
            ->count(10)
            ->create();
    }
}
