<?php

namespace Modules\Home\Tests\HomeController;

use Modules\Home\Tests\HomeBase;
use Modules\User\Models\User;

class PublicationsTest extends HomeBase
{
    public function test_get_publications_data_if_user_not_approve_403()
    {
        $name = User::first()->name;

        $this->get(sprintf('/api/v1/public/publications/%s', $name))
            ->assertStatus(403);
    }

    public function test_get_publications_data_if_user_not_found_404()
    {
        $this->get(sprintf('/api/v1/public/publications/%s', 'abc123'))
            ->assertStatus(404);
    }

    public function test_get_publications_if_user_approve_200()
    {
        $name = User::first()->name;

        $this->post(sprintf('/api/v1/public/dashboards/%s', $name), [
            'tactile' => [
                '34%',
                '10%',
                '30%',
                '17%',
                '12%',
                '58%',
                '74%',
                '34%',
                '56%',
                '10%',
                '23%',
                '37%',
            ],
            'uniteverse' => [
                'uv' => 5,
            ],
            'nft' => [
                1,
                1,
            ],
        ])
            ->assertStatus(201);

        $this->get(sprintf('/api/v1/public/publications/%s', $name))
            ->assertStatus(200);
    }
}
