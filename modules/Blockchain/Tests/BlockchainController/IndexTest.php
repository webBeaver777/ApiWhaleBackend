<?php

declare(strict_types=1);

namespace Modules\Blockchain\Tests\BlockchainController;

use Modules\Blockchain\Models\Blockchain;
use Modules\Blockchain\Tests\BlockchainBase;

class IndexTest extends BlockchainBase
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    public function test_index_returns_correct_structure(): void
    {
        $parent = Blockchain::query()
            ->select('inviter')
            ->first()?->inviter;

        $response = $this->getJson('/api/v1/blockchain/'.$parent);
        $response->assertOk()
            ->assertJsonStructure([
                'is-registered',
                'parent',
            ]);
    }
}
