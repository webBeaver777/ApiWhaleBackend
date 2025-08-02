<?php

namespace Modules\Home\Tests;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\User\Tests\Seeders\UserSeeder;
use Tests\TestCase;

class HomeBase extends TestCase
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
    }
}
