<?php

namespace Modules\Variable\Tests;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\User\Tests\Seeders\UserSeeder;
use Modules\Variable\Database\Seeders\VariableSeeder;
use Tests\TestCase;

class VariableBase extends TestCase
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
        $this->seed(VariableSeeder::class);
    }
}
