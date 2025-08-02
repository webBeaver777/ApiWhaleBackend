<?php

namespace Modules\Footer\Tests\FooterController;

use Modules\Footer\Tests\FooterBase;

class IndexTest extends FooterBase
{
    public function test_index_200(): void
    {
        $this
            ->get('api/v1/footer/')
            ->assertJsonStructure([
                'data' => [
                    'socialNetworks' => ['*' => [
                        'id',
                        'name',
                        'link',
                    ]],
                    'serviceInfo' => ['*' => [
                        'id',
                        'name',
                        'languages' => ['*' => ['*']],
                    ]],
                    'menu' => ['*' => [
                        'id',
                        'name',
                        'languages' => ['*' => ['*']],
                        'children' => ['*' => ['*']],
                    ]],
                    'allRight' => ['*' => [
                        'id',
                        'name',
                        'languages' => ['*' => ['*']],
                    ]],
                ],
            ])
            ->assertStatus(200);
    }
}
