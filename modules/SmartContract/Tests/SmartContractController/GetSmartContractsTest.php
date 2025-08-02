<?php

namespace Modules\SmartContract\Tests\SmartContractController;

use Modules\SmartContract\Tests\SmartContractBase;

class GetSmartContractsTest extends SmartContractBase
{
    public function test_smart_contracts_is_200()
    {
        $this
            ->get('/api/v1/smart-contract')
            ->assertStatus(200)
            ->assertJsonStructure([
                '*' => [
                    'items' => [
                        '*' => [
                            'text',
                            'contract',
                        ],
                    ],
                ],
            ]);
    }
}
