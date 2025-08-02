<?php

namespace Modules\ForceCoin\Tests\Controller;

use Modules\ForceCoin\Tests\ForceCoinBase;

class SmartContractsIndexTest extends ForceCoinBase
{
    /**
     * Test posts list.
     */
    public function test_get_list_of_smart_contracts_is_200()
    {
        $this
            ->get('/api/v1/forcecoin/smart-contracts')
            ->assertStatus(200)
            ->assertJsonStructure([
                '*' => [
                    'id',
                    'contract',
                    'title',
                ],
            ]);
    }
}
