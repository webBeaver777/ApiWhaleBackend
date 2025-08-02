<?php

declare(strict_types=1);

namespace Modules\ChangeWallet\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\JsonResponse;
use Modules\ChangeWallet\DTO\UpdateInnerBalanceDTO;
use Modules\ChangeWallet\Http\Requests\ChangeWalletRequest;
use Modules\ChangeWallet\Http\Requests\CheckAccountRequest;
use Modules\ChangeWallet\Http\Requests\UpdateInnerBalanceRequests;
use Modules\ChangeWallet\Http\Resources\ChangeWalletResource;
use Modules\ChangeWallet\Services\ChangeWalletService;
use Modules\ChangeWallet\Services\InnerBalanceService;
use Modules\ChangeWallet\Support\Helpers\ChangeWalletHelper;
use OpenApi\Attributes as OA;

class ChangeWalletController extends BaseController
{
    /**
     * Constructor.
     */
    public function __construct(
        private readonly InnerBalanceService $innerBalanceService,
        private readonly ChangeWalletService $changeWalletService,
    ) {}

    /**
     * @OA\Put(
     *       path="/api/v1/inner-balance/wallet",
     *       tags={"Inner Balance"},
     *       summary="Change wallet get status",
     *       operationId="updateChangeWalletPut",
     *
     *       @OA\RequestBody(
     *
     *               @OA\MediaType(
     *                   mediaType="application/json",
     *
     *                   @OA\Schema(
     *                       type="object",
     *
     *                       @OA\Property(
     *                           property="new_account",
     *                           description="New account",
     *                           example="0xDf34s234saDftrRT4634d56ww4er324fwRWWdsf",
     *                           type="string",
     *                       ),
     *                  ),
     *             ),
     *        ),
     *
     *       @OA\Response(
     *            response=200,
     *            description="Change wallet put",
     *
     *            @OA\JsonContent(
     *
     *                 @OA\Property(
     *                      property="status",
     *                      description="Status",
     *                      type="string",
     *                      example="None"
     *                 ),
     *                 @OA\Property(
     *                      property="data",
     *                      description="Data",
     *                      type="array",
     *                      example={},
     *
     *                      @OA\Items(),
     *                 ),
     *            ),
     *       ),
     *
     *       @OA\Response(
     *             response=422,
     *             description="Validation error",
     *       ),
     *       security={
     *            {"bearerAuth": {}}
     *       }
     * ),
     *
     * @OA\Get(
     *       path="/api/v1/inner-balance/wallet",
     *       tags={"Inner Balance"},
     *       summary="Change wallet flow",
     *       operationId="updateChangeWalletGet",
     *
     *       @OA\Response(
     *             response=200,
     *              description="Change wallet get",
     *
     *             @OA\JsonContent(
     *
     *                  @OA\Property(
     *                       property="status",
     *                       description="Status",
     *                       type="string",
     *                       example="None"
     *                  ),
     *                  @OA\Property(
     *                       property="data",
     *                       description="Data",
     *                       type="array",
     *                       example={},
     *
     *                       @OA\Items(),
     *                  ),
     *             ),
     *        ),
     *
     *        @OA\Response(
     *              response=422,
     *              description="Validation error",
     *        ),
     *        security={
     *             {"bearerAuth": {}}
     *        }
     *   ),
     */
    public function updateChangeWallet(ChangeWalletRequest $request): ChangeWalletResource
    {
        $wallet = $this->changeWalletService->wallet(auth()->user());

        if ($request->isMethod('put')) {
            if ($request->new_account !== null) {
                if (isset($wallet->new_account) && $wallet->new_account !== $request->new_account) {
                    // change account
                    $this->changeWalletService->changeAccount($wallet, $request->new_account);
                } else {
                    // add new account
                    $this->changeWalletService->newAccount($wallet, $request->new_account);
                }
            }

            return ChangeWalletResource::make($this->changeWalletService->pipeline($wallet));
        }

        return ChangeWalletResource::make($wallet);
    }

    /**
     * @OA\Put(
     *       path="/api/v1/inner-balance/update",
     *       tags={"Inner Balance"},
     *       summary="Update user inner balance",
     *       operationId="updateInnerBalancePut",
     *
     *       @OA\RequestBody(
     *
     *               @OA\MediaType(
     *                   mediaType="application/json",
     *
     *                   @OA\Schema(
     *                       type="object",
     *
     *                       @OA\Property(
     *                           property="hash",
     *                           description="Hash",
     *                           example="0xDf34s234saDftrRT4634d56ww4er324fwRWWdsf",
     *                           type="string",
     *                       ),
     *                       @OA\Property(
     *                           property="blocked",
     *                           description="Blocked",
     *                           example="false",
     *                           type="boolean",
     *                       ),
     *                  ),
     *             ),
     *        ),
     *
     *       @OA\Response(
     *            response=200,
     *            description="User Inner balance put",
     *
     *            @OA\JsonContent(
     *
     *                 @OA\Property(
     *                            property="user_id",
     *                            description="User Id",
     *                            type="number",
     *                        ),
     *                 @OA\Property(
     *                            property="hash",
     *                            description="Hash",
     *                            example="0xDf34s234saDftrRT4634d56ww4er324fwRWWdsf",
     *                            type="string",
     *                        ),
     *                 @OA\Property(
     *                            property="blocked",
     *                            description="Blocked",
     *                            example="false",
     *                            type="boolean",
     *                        ),
     *            ),
     *       ),
     *
     *       @OA\Response(
     *             response=422,
     *             description="Validation error",
     *       ),
     *       security={
     *            {"bearerAuth": {}}
     *       }
     * )
     * /**
     */
    public function updateInnerBalance(
        UpdateInnerBalanceRequests $updateInnerBalanceRequests
    ): JsonResponse {
        $dto = new UpdateInnerBalanceDTO($updateInnerBalanceRequests);

        $userInnerBalance = $this->innerBalanceService->update($dto);

        return response()->json($userInnerBalance);
    }

    /**
     * @OA\Get(
     *       path="/api/v1/inner-balance/check-account",
     *       tags={"Inner Balance"},
     *       summary="Check if account exists",
     *       operationId="checkAccount",
     *
     *       @OA\Parameter(
     *          in="query",
     *          name="new_account",
     *          description="account to check",
     *
     *          @OA\Schema(
     *              type="string",
     *          ),
     *       ),
     *
     *       @OA\Response(
     *            response=200,
     *            description="Check if account exists",
     *
     *            @OA\JsonContent(
     *
     *                 @OA\Property(
     *                      property="is_used",
     *                      description="This account on change",
     *                      type="boolean",
     *                 ),
     *            ),
     *       ),
     *
     *       @OA\Response(
     *             response=422,
     *             description="Validation error",
     *       ),
     * )
     * /**
     */
    public function checkAccount(CheckAccountRequest $request): JsonResponse
    {
        return response()->json([
            'is_used' => ChangeWalletHelper::accountOnChanging($request->new_account),
        ]);
    }
}
