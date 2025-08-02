<?php

namespace Modules\Search\Tests;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\Search\Tests\Seeders\SearchSeeder;
use Modules\User\Tests\Seeders\UserSeeder;
use Tests\TestCase;

class SearchBase extends TestCase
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
        $this->seed(SearchSeeder::class);
    }
}
