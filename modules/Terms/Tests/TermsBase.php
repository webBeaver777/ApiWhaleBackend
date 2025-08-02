<?php

namespace Modules\Terms\Tests;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\Terms\Tests\Seeders\TermsSeeder;
use Tests\TestCase;

class TermsBase extends TestCase
{
    use DatabaseTruncation;

    protected function migrateFreshUsing()
    {
        return parent::migrateFreshUsing();
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(TermsSeeder::class);
    }
}
