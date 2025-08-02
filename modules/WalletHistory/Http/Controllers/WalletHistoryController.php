<?php

namespace Modules\WalletHistory\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\OpenApi\Attributes as OpenApi;
use Modules\WalletHistory\Http\Requests\StoreWalletHistoryRequest;
use Modules\WalletHistory\Http\Resources\IndexWalletHistoryResource;
use Modules\WalletHistory\Http\Resources\StoreWalletHistoryResource;
use Modules\WalletHistory\Services\WalletHistoryService;
use OpenApi\Attributes as OA;

class WalletHistoryController extends BaseController
{
    private WalletHistoryService $service;

    public function __construct(WalletHistoryService $service)
    {
        $this->service = $service;
    }

    #[OA\Get(path: '/api/v1/wallet-history', tags: ['WalletHistory'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Query\Page]
    #[OpenApi\Responses\Unauthorized]
    #[OpenApi\Responses\Success('WalletHistoryIndexCollection')]
    public function index(): AnonymousResourceCollection
    {
        $wh = $this->service->index();

        return IndexWalletHistoryResource::collection($wh);
    }

    #[OA\Post(path: '/api/v1/wallet-history', tags: ['WalletHistory'], security: [['bearerAuth' => []]])]
    #[OA\RequestBody(
        description: 'Query object containing the query parameters',
        required: true,
        content: new OA\MediaType(
            mediaType: 'multipart/form-data',
            schema: new OA\Schema(
                properties: [
                    new OA\Property(
                        property: 'title',
                        type: 'text'
                    ),
                    new OA\Property(
                        property: 'amount',
                        type: 'int'
                    ),
                    new OA\Property(
                        property: 'amount_type',
                        type: 'text'
                    ),
                    new OA\Property(
                        property: 'status',
                        type: 'text'
                    ),
                    new OA\Property(
                        property: 'type',
                        type: 'text'
                    ),
                ],
            )
        )
    )]
    #[OpenApi\Responses\Unauthorized]
    #[OpenApi\Responses\Success('WalletHistoryStoreCollection')]
    public function store(StoreWalletHistoryRequest $request): StoreWalletHistoryResource
    {
        $wh = $this->service->store($request);

        return new StoreWalletHistoryResource($wh);
    }
}
