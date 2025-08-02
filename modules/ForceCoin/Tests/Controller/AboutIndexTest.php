<?php

namespace Modules\ForceCoin\Tests\Controller;

use Modules\ForceCoin\Tests\ForceCoinBase;

class AboutIndexTest extends ForceCoinBase
{
    public function test_get_list_of_about_is_200()
    {
        $this
            ->get('/api/v1/forcecoin/about')
            ->assertStatus(200)
            ->assertJsonStructure([
                '*' => [
                    'id',
                    'content',
                    'translations',
                ],
            ]);
    }
}
