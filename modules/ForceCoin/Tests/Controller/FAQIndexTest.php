<?php

namespace Modules\ForceCoin\Tests\Controller;

use Modules\ForceCoin\Tests\ForceCoinBase;

class FAQIndexTest extends ForceCoinBase
{
    /**
     * Test posts list.
     */
    public function test_get_list_of_faqs_is_200()
    {
        $this
            ->get('/api/v1/forcecoin/faq')
            ->assertStatus(200)
            ->assertJsonStructure([
                '*' => [
                    'id',
                    'question',
                    'answer',
                ],
            ]);
    }
}
