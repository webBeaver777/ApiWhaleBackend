<?php

namespace Modules\Publication\Http\Controllers;

use App\Facades\UserAction;
use App\Http\Controllers\Controller as BaseController;
use App\Services\ImageSendService;
use Exception;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\OpenApi\Attributes as OpenApi;
use Modules\Publication\DTO\StoreDTO;
use Modules\Publication\DTO\UpdateDTO;
use Modules\Publication\Http\Requests\CreatePublicationRequest;
use Modules\Publication\Http\Requests\UpdatePublicationRequest;
use Modules\Publication\Http\Resources\PublicationResource;
use Modules\Publication\Http\Resources\PublicationResourceCollection;
use Modules\Publication\Repositories\PublicationRepository;
use Modules\Publication\Services\PublicationService;
use OpenApi\Attributes as OA;

class PublicationController extends BaseController
{
    /**
     * Constructor.
     */
    public function __construct(
        private readonly PublicationRepository $publications,
        private readonly PublicationService $service,
        private readonly ImageSendService $imageSendService
    ) {}

    #[OA\Get(path: '/api/v1/publications-user-followers', tags: ['Publications'], security: [['bearerAuth' => []]])]
    #[OpenApi\Responses\Success('PublicationCollection')]
    #[OpenApi\Responses\Unauthorized]
    public function getWithUserFollowers(Request $request): JsonResponse
    {
        $publications = $this->publications->getPublicationsWithUserFollowers()->orderBy('created_at', 'desc')->paginate($request->get('limit'));

        return PublicationResourceCollection::make($publications)->toResponse($request);
    }

    #[OA\Get(path: '/api/v1/publications-user/{id}', tags: ['Publications'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Path\Id]
    #[OpenApi\Responses\Success('PublicationCollection')]
    #[OpenApi\Responses\Unauthorized]
    public function getUserPublications(Request $request, int $id): JsonResponse
    {
        $publications = $this->publications->getPublicationsWithUser($id)->orderBy('created_at', 'desc')->paginate($request->get('limit'));

        return PublicationResourceCollection::make($publications)->toResponse($request);
    }

    #[OA\Get(path: '/api/v1/publications-liked/{id}', tags: ['Publications'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Path\Id]
    #[OpenApi\Responses\Success('PublicationCollection')]
    #[OpenApi\Responses\Unauthorized]
    public function getLikedPublications(Request $request, int $id): JsonResponse
    {
        $publications = $this->publications->getLikedPublications($id, (int) $request->get('limit'));

        return PublicationResourceCollection::make($publications)->toResponse($request);
    }

    /**
     * @throws GuzzleException
     */
    #[OA\Post(path: '/api/v1/publications/', tags: ['Publications'], security: [['bearerAuth' => []]])]
    #[OA\RequestBody(
        description: 'Request object containing content and image file',
        required: false,
        content: new OA\MediaType(
            mediaType: 'multipart/form-data',
            schema: new OA\Schema(
                properties: [
                    new OA\Property(
                        property: 'image',
                        type: 'file'
                    ),
                    new OA\Property(
                        property: 'content',
                        type: 'text'
                    ),
                ],
            )
        )
    )]
    #[OpenApi\Responses\Success('Publication')]
    public function store(CreatePublicationRequest $request): PublicationResource
    {
        $dto = new StoreDTO($request);

        if ($request->has('image')) {
            $file = $request->file('image');

            $data = $this->imageSendService->send($file);

            $dto->setImageId($data[0]->id);
        }

        $publication = $this->service->store($dto);

        return new PublicationResource($publication);
    }

    #[OA\Get(path: '/api/v1/publications/{id}', tags: ['Publications'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Path\Id]
    #[OpenApi\Responses\Success('Publication')]
    #[OpenApi\Responses\Unauthorized]
    public function show(int $id): PublicationResource
    {
        $publication = $this->publications->find($id);

        UserAction::make('publication.view_link')
            ->entity($publication)
            ->execute();

        return new PublicationResource($publication);
    }

    #[OA\Post(path: '/api/v1/publications/{id}', tags: ['Publications'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Path\Id]
    #[OA\RequestBody(
        description: 'Request object containing content and image file',
        required: false,
        content: new OA\MediaType(
            mediaType: 'multipart/form-data',
            schema: new OA\Schema(
                properties: [
                    new OA\Property(
                        property: 'image',
                        type: 'file'
                    ),
                    new OA\Property(
                        property: 'content',
                        type: 'text'
                    ),
                ],
            )
        )
    )]
    #[OpenApi\Responses\Success('Publication')]
    public function update(UpdatePublicationRequest $request, int $id): PublicationResource
    {
        try {
            $publication = $this->publications->find($id);

            $dto = new UpdateDTO($request);
            if ($request->has('image')) {
                $file = $request->file('image');

                $data = $this->imageSendService->send($file);

                $dto->setImageId($data[0]->id);
            }
            $publication = $this->service->update($publication, $dto);

            return new PublicationResource($publication);
        } catch (Exception $exception) {
            abort(500, $exception->getMessage());
        }
    }

    #[OA\Delete(path: '/api/v1/publications/{id}', tags: ['Publications'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Path\Id]
    #[OpenApi\Responses\NotFound]
    #[OpenApi\Responses\NotContent]
    #[OpenApi\Responses\Unauthorized]
    #[OpenApi\Responses\ServerError]
    public function destroy(int $id): array
    {
        $deleted = $this->publications->delete($id);

        return [
            'deleted' => $deleted,
        ];
    }

    #[OA\Post(path: '/api/v1/publications/{id}/like', tags: ['Publications'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Path\Id]
    #[OpenApi\Responses\Success('PublicationCollection')]
    #[OpenApi\Responses\Unauthorized]
    public function like(int $id): array
    {
        $publication = $this->publications->find($id);

        return [
            'data' => $this->service->manageLikes($publication),
        ];
    }
}
