<?php

namespace Modules\Publication\Tests\PublicationController;

use Modules\Publication\Models\Publication;
use Modules\Publication\Tests\PublicationBase;

class DeletePublicationTest extends PublicationBase
{
    public function test_response_for_route_publication_delete(): void
    {
        $publication = Publication::first();

        $this->authUserId(400)
            ->delete('/api/v1/publications/'.$publication->id)
            ->assertStatus(200);
    }

    public function test_response_for_route_publication_delete_unauth(): void
    {
        $publication = Publication::first();

        $this->delete('/api/v1/publications/'.$publication->id)
            ->assertStatus(401);
    }
}
