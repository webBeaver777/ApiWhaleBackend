<?php

namespace Modules\Publication\Tests;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\Publication\Tests\Seeders\PublicationSeeder;
use Modules\User\Tests\Seeders\UserSeeder;
use Tests\TestCase;

class PublicationBase extends TestCase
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
        $this->seed(PublicationSeeder::class);
    }
}
