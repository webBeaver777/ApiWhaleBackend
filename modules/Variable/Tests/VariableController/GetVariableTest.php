<?php

namespace Modules\Variable\Tests\VariableController;

use Modules\Variable\Tests\VariableBase;

class GetVariableTest extends VariableBase
{
    public function test_response_for_route_variable_is_variable_index(): void
    {
        $this->get('/api/v1/variables')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'key',
                        'value',
                    ],
                ],
            ]);
    }
}
