<?php

declare(strict_types=1);

namespace Modules\Blockchain\Tests;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\Blockchain\Tests\Seeders\BlockchainSeeder;
use Tests\TestCase;

class BlockchainBase extends TestCase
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

        $this->seed(BlockchainSeeder::class);
    }
}
