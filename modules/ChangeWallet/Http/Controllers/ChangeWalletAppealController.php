<?php

namespace Modules\ChangeWallet\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\ChangeWallet\DTO\CreateChangeWalletAppealDTO;
use Modules\ChangeWallet\Enums\Status;
use Modules\ChangeWallet\Http\Requests\CreateChangeWalletAppealRequest;
use Modules\ChangeWallet\Http\Resources\ChangeWalletAppealResource;
use Modules\ChangeWallet\Http\Resources\ChangeWalletAppealResourceCollection;
use Modules\ChangeWallet\Models\ChangeWallet;
use Modules\ChangeWallet\Models\ChangeWalletAppeal;
use Modules\ChangeWallet\Services\ChangeWalletAppealService;
use Modules\OpenApi\Attributes as OpenApi;
use OpenApi\Attributes as OA;

class ChangeWalletAppealController extends BaseController
{
    private ChangeWalletAppealService $service;

    public function __construct(ChangeWalletAppealService $service)
    {
        $this->service = $service;
    }

    /**
     * @OA\Post(
     *     path="/api/v1/inner-balance/appeal/create",
     *     tags={"Inner Balance"},
     *     summary="Create change wallet address appeal",
     *     operationId="createChangeWalletAppealPost",
     *
     *     @OA\RequestBody(
     *
     *         @OA\MediaType(
     *             mediaType="application/json",
     *
     *             @OA\Schema(
     *                 type="object",
     *
     *                 @OA\Property(
     *                     property="description",
     *                     description="Description",
     *                     example="the Description",
     *                     type="string"
     *                 )
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Create change wallet appeal",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(
     *                 property="id",
     *                 description="ID",
     *                 example="1",
     *                 type="integer"
     *             ),
     *             @OA\Property(
     *                 property="wallet_id",
     *                 description="Wallet ID",
     *                 example="1",
     *                 type="integer"
     *             ),
     *             @OA\Property(
     *                 property="description",
     *                 description="Description",
     *                 example="the Description",
     *                 type="string"
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation error"
     *     ),
     *     security={
     *         {"bearerAuth": {}}
     *     }
     * )
     */
    public function create(CreateChangeWalletAppealRequest $request): JsonResponse|ChangeWalletAppealResource
    {
        $changeWalletAppealDTO = new CreateChangeWalletAppealDTO($request);

        if (ChangeWallet::where('id', $changeWalletAppealDTO->getWalletId())
            ->whereHas('statuses', function ($query) {
                $query->where('name', '=', Status::InWork->value);
            })->doesntExist()) {
            return response()->json(['message' => "You don't have active change wallet applications yet"], 422);
        }

        if (
            ChangeWalletAppeal::where('wallet_id', $changeWalletAppealDTO->getWalletId())
                ->whereIn('status', [ChangeWalletAppeal::STATUS_NEW, ChangeWalletAppeal::STATUS_IN_PROGRESS])
                ->exists()
        ) {
            return response()->json(['message' => 'You already have an appeal in progress'], 422);
        }

        $changeWalletAppeal = $this->service->create($changeWalletAppealDTO);

        $message = $changeWalletAppeal->messages()->first();

        if ($files = $request->files->get('files')) {
            $attachments = [];
            foreach ($files as $file) {
                $hash = Str::random(32);

                $dir = 'change_wallet_appeal_files_tmp';

                $date = now()->format('Y-m');
                $path = sprintf('%s/%s', $dir, $date);
                $filename = sprintf('%s.%s', $hash, $file->getClientOriginalExtension());

                Storage::disk('do')->putFileAs(
                    $path,
                    $file,
                    $filename,
                );

                $attachments[] = [
                    'file' => sprintf('%s/%s', $path, $filename),
                ];
            }
            $message->attachments()->createMany($attachments);
        }

        return ChangeWalletAppealResource::make($changeWalletAppeal);
    }

    /**
     * @OA\Get(
     *        path="/api/v1/inner-balance/appeal",
     *        tags={"Inner Balance"},
     *        summary="Change wallet appeal flow",
     *        operationId="changeWalletAppealGet",
     *
     *      @OA\Response(
     *          response=200,
     *          description="Create change wallet appeal",
     *
     *          @OA\JsonContent(
     *
     *              @OA\Property(
     *                  property="id",
     *                  description="ID",
     *                  example="1",
     *                  type="integer"
     *              ),
     *              @OA\Property(
     *                  property="wallet_id",
     *                  description="Wallet ID",
     *                  example="1",
     *                  type="integer"
     *              ),
     *              @OA\Property(
     *                  property="description",
     *                  description="Description",
     *                  example="the Description",
     *                  type="string"
     *              )
     *          )
     *      ),
     *
     *      @OA\Response(
     *          response=422,
     *          description="Validation error"
     *      ),
     *      security={
     *          {"bearerAuth": {}}
     *      }
     *  )
     */
    public function index()
    {
        $user_id = auth()->id();
        $wallet = ChangeWallet::whereUserId($user_id)->first();

        if (! isset($wallet)) {
            return response()->json([
                'data' => [],
            ]);
        }

        $changeWalletAppeal = ChangeWalletAppeal::where('wallet_id', $wallet->id)->orderBy('id', 'desc')->get();

        return ChangeWalletAppealResourceCollection::make($changeWalletAppeal);
    }

    #[OA\Get(path: '/api/v1/inner-balance/appeal/{id}', tags: ['Inner Balance'], security: [['bearerAuth' => []]])]
    #[OpenApi\Parameters\Path\Id]
    #[OpenApi\Responses\Success('ChangeWalletAppeal')]
    #[OpenApi\Responses\Unauthorized]
    public function getById($id): ChangeWalletAppealResource
    {
        return ChangeWalletAppealResource::make(ChangeWalletAppeal::where('id', $id)->first());
    }
}
