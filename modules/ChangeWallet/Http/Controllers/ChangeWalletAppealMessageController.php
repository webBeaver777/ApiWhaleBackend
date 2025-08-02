<?php

namespace Modules\ChangeWallet\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Auth\Access\AuthorizationException;
use Modules\ChangeWallet\Http\OpenApi\Schemas\ChangeWalletAppealMessageFileSchema;
use Modules\ChangeWallet\Http\RequestQueries\ChangeWalletAppealMessageRequestQuery;
use Modules\ChangeWallet\Http\Requests\CreateChangeWalletAppealMessageRequest;
use Modules\ChangeWallet\Http\Requests\IndexChangeWalletAppealMessageRequest;
use Modules\ChangeWallet\Http\Resources\ChangeWalletAppealMessageResource;
use Modules\ChangeWallet\Http\Resources\ChangeWalletAppealMessageResourceCollection;
use Modules\ChangeWallet\Models\ChangeWalletAppeal;
use Modules\ChangeWallet\Repositories\ChangeWalletAppealMessageRepository;
use Modules\ChangeWallet\Services\ChangeWalletAppealMessageService;
use Modules\OpenApi\Attributes as OpenApi;
use OpenApi\Attributes as OA;

class ChangeWalletAppealMessageController extends BaseController
{
    private ChangeWalletAppealMessageService $service;

    private ChangeWalletAppealMessageRepository $repository;

    public function __construct(
        ChangeWalletAppealMessageService $service,
        ChangeWalletAppealMessageRepository $repository
    ) {
        $this->service = $service;
        $this->repository = $repository;
    }

    /**
     * Return a listing of the ticket messages.
     */
    #[OA\Get(path: '/api/v1/inner-balance/appeal/messages/{id}/index', tags: ['Change wallet appeal message'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Path\Id]
    #[OpenApi\Parameters\Query\PerPage]
    #[OpenApi\Parameters\Query\Page]
    #[OpenApi\Responses\Success('ChangeWalletAppealMessageCollection')]
    #[OpenApi\Responses\Unauthorized]
    public function index(
        IndexChangeWalletAppealMessageRequest $request,
        ChangeWalletAppeal $changeWalletAppeal
    ): ChangeWalletAppealMessageResourceCollection {

        $query = ChangeWalletAppealMessageRequestQuery::make($request, $changeWalletAppeal->id);

        $massages = $this->repository->getAll($query);

        return new ChangeWalletAppealMessageResourceCollection($massages);
    }

    /**
     * Return a listing of the ticket messages.
     *
     * @throws AuthorizationException
     */
    #[OA\Post(path: '/api/v1/inner-balance/appeal/messages/{id}/sendMessage', tags: ['Change wallet appeal message'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Path\Id]
    #[OA\RequestBody(
        description: 'Query object containing the query parameters',
        required: true,
        content: new OA\MediaType(
            mediaType: 'multipart/form-data',
            schema: new OA\Schema(
                properties: [
                    new OA\Property(
                        property: 'message',
                        type: 'text'
                    ),
                    new OA\Property(
                        property: 'files',
                        type: 'array',
                        items: new OA\Items(
                            ref: ChangeWalletAppealMessageFileSchema::class
                        )
                    ),
                ],
            )
        )
    )]
    #[OpenApi\Responses\Success('ChangeWalletAppealMessage')]
    #[OpenApi\Responses\Unauthorized]
    public function sendMessage(
        CreateChangeWalletAppealMessageRequest $request,
        ChangeWalletAppeal $changeWalletAppeal
    ): ChangeWalletAppealMessageResource {

        $message = $this->service->storeMessage($request, $changeWalletAppeal);

        return new ChangeWalletAppealMessageResource($message);
    }
}
