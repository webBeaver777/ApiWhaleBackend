<?php

namespace Modules\About\Tests;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\About\Tests\Seeders\TranslationSeeder;
use Tests\TestCase;

class AboutBase extends TestCase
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

        $this->seed(TranslationSeeder::class);
    }
}
