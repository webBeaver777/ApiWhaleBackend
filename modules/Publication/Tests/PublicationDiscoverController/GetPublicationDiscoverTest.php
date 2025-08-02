<?php

namespace Modules\Publication\Tests\PublicationDiscoverController;

use Modules\Publication\Models\Publication;
use Modules\Publication\Models\PublicationDiscoverConfig;
use Modules\Publication\Tests\PublicationBase;

class GetPublicationDiscoverTest extends PublicationBase
{
    public function test_publication_discover_index_with_auth(): void
    {
        // set global rates
        // PublicationDiscoverConfig::whereType('like')->first()->delete();
        PublicationDiscoverConfig::whereType('comment')->first()->delete();

        // find publication
        $publication1 = Publication::find(8);

        // set like
        $like1 = $publication1->likes()->create([
            'user_id' => 401,
        ]);

        // set like
        $like2 = $publication1->likes()->create([
            'user_id' => 403,
        ]);

        // delete like
        $like2->delete();

        // dump($publication1->config);

        // find publication
        $publication2 = Publication::find(3);

        // write comment
        $comment1 = $publication2->comments()->create([
            'user_id' => 401,
            'content' => 'This is comment',
        ]);

        $response = $this
            ->authUserId(400)
            ->get('/api/v1/publications-discover')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'content',
                        'comments',
                        'creator',
                        'created_at',
                    ],
                ],
            ]);

        $result = [];
        foreach ($this->getResponseData($response) as $publication) {
            $result[$publication->id] = [
                'id' => $publication->id,
                'content' => $publication->content,
                'rating' => $publication->rating,
                'image_desktop' => $publication->image_desktop,
                'computed_rating' => $publication->computed_rating,
                'created_at' => $publication->created_at,
            ];
        }

        $first_publication = collect($result)->first();

        $this->assertEquals(4, $first_publication['id']);
        //        $this->assertGreaterThan(
        //            500000,
        //            $result[4]['computed_rating'],
        //            "actual value is not greater than expected"
        //        );

    }

    public function test_publication_discover_index_without_auth(): void
    {
        $this
            ->get('/api/v1/publications-discover')
            ->assertStatus(200);
    }

    public function getResponseData($response)
    {
        return json_decode($response->getContent(), false, 512, JSON_THROW_ON_ERROR)?->data;
    }
}
