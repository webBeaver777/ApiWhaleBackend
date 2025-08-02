<?php

namespace Modules\Footer\Tests;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\Footer\Tests\Seeders\FooterSeeder;
use Tests\TestCase;

class FooterBase extends TestCase
{
    use DatabaseTruncation;

    protected function migrateFreshUsing(): array
    {
        return parent::migrateFreshUsing();
    }

    protected function setUp(): void
    {
        // Parent Setup
        parent::setUp();

        $this->seed(FooterSeeder::class);
    }
}
