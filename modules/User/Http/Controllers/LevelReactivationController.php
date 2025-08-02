<?php

declare(strict_types=1);

namespace Modules\User\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\User\Repositories\LevelReactivationRepository;
use OpenApi\Attributes as OA;

class LevelReactivationController extends BaseController
{
    public function __construct(
        private LevelReactivationRepository $repository
    ) {}

    /**
     * @OA\Get(
     *     path="/api/v1/user/level-reactivation",
     *     tags={"User"},
     *     summary="Get user level reactivation status",
     *     operationId="getLevelReactivation",
     *     security={{"bearerAuth": {}}},
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(
     *                 property="reactivated",
     *                 type="boolean",
     *                 example=false
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized"
     *     )
     * )
     */
    public function getStatus(): JsonResponse
    {
        $user = auth()->user();

        $reactivation = $this->repository->getByUser($user);

        return response()->json([
            'reactivated' => $reactivation ? $reactivation->reactivated : false,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/user/level-reactivation",
     *     tags={"User"},
     *     summary="Update user level reactivation status",
     *     operationId="updateLevelReactivation",
     *     security={{"bearerAuth": {}}},
     *     @OA\RequestBody(
     *         description="Reactivation status",
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(
     *                 property="reactivated",
     *                 type="boolean",
     *                 example=true
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(
     *                 property="message",
     *                 type="string",
     *                 example="Статус реактивации успешно обновлен"
     *             ),
     *             @OA\Property(
     *                 property="reactivated",
     *                 type="boolean",
     *                 example=true
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error"
     *     )
     * )
     */
    public function updateStatus(Request $request): JsonResponse
    {
        $request->validate([
            'reactivated' => 'required|boolean',
        ]);

        $user = auth()->user();

        $this->repository->updateOrCreate($user, $request->reactivated);

        return response()->json([
            'message' => 'Статус реактивации успешно обновлен',
            'reactivated' => $request->reactivated,
        ]);
    }
}