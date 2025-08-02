<?php

declare(strict_types=1);

namespace Modules\Search\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Modules\OpenApi\Attributes as OpenApi;
use Modules\Search\Http\Requests\IndexRequest;
use Modules\User\Http\Resources\UserResourceCollection;
use Modules\User\Models\User;
use OpenApi\Attributes as OA;
use Search;

class SearchController extends BaseController
{
    /**
     * Search users by account, name, nickname together.
     */
    #[OA\Get(path: '/api/v1/search/users', tags: ['Search'], security: [['bearerAuth' => []]])]

    #[OpenApi\Parameters\Query\Str('term')]
    #[OpenApi\Parameters\Query\Page]
    #[OpenApi\Responses\Success('UserCollection')]
    #[UserCollectionSchema]
    public function getUsers(IndexRequest $request)
    {
        $searchResult = Search::term($request->term)
            ->model(new User)
            ->execute();

        return [
            'data' => [
                'total' => (int) $searchResult->total(),
                'users' => UserResourceCollection::make($searchResult->items()),
            ],
        ];
    }
}
