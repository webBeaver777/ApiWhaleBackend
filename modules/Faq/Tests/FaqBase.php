<?php

declare(strict_types=1);

namespace Modules\Faq\Tests;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\Faq\Tests\Seeders\FaqSeeder;
use Tests\TestCase;

class FaqBase extends TestCase
{
    use DatabaseTruncation;

    protected function migrateFreshUsing(): array
    {
        return parent::migrateFreshUsing();
    }

    public function setUp(): void
    {
        // Parent Setup
        parent::setUp();

        $this->seed(FaqSeeder::class);
    }
}
