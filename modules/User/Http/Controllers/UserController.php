<?php

declare(strict_types=1);

namespace Modules\User\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\OpenApi\Attributes as OpenApi;
use Modules\Transaction\Models\Transaction;
use Modules\User\Http\Requests\AccountRequest;
use Modules\User\Http\Requests\GetAccountRequest;
use Modules\User\Http\Requests\IndexRequest;
use Modules\User\Http\Requests\PrivacyRequest;
use Modules\User\Http\Requests\UpdateEmailRequest;
use Modules\User\Http\Requests\UserGetAccountsRequest;
use Modules\User\Http\Requests\UserTransactionsRequest;
use Modules\User\Http\Resources\PrivacyShowResource;
use Modules\User\Http\Resources\TransactionCollection;
use Modules\User\Http\Resources\UserCountChildrenResource;
use Modules\User\Http\Resources\UserResource;
use Modules\User\Http\Resources\UserResourceCollection;
use Modules\User\Http\Resources\UserShortResource;
use Modules\User\Models\User;
use Modules\User\Repositories\UserRepository;
use Modules\User\Services\SettingsService;
use OpenApi\Attributes as OA;

class UserController extends BaseController
{
    public function __construct(
        private UserRepository $userRepository,
        private SettingsService $settings,
    ) {}

    #[OA\Get(path: '/api/v1/users', tags: ['User'])]
    #[OpenApi\Responses\Success('User')]
    #[OpenApi\Parameters\Query\PerPage]
    #[OpenApi\Responses\Unprocessable]
    #[OpenApi\Responses\Unauthorized]
    #[OpenApi\Responses\ServerError]
    public function index(IndexRequest $request): UserResourceCollection
    {
        return UserResourceCollection::make($this->userRepository->getByFilters($request));
    }

    /**
     * Get a user.
     *
     * @throws AuthorizationException
     */
    #[OA\Get(path: '/api/v1/users/{id}', security: [['bearerAuth' => []]], tags: ['User'])]
    #[OpenApi\Parameters\Path\Id]
    #[OpenApi\Responses\Success('User')]
    #[OpenApi\Responses\Unprocessable]
    #[OpenApi\Responses\Unauthorized]
    #[OpenApi\Responses\ServerError]
    public function show(User $user): UserResource
    {
        $this->authorize('view', $user);

        return new UserResource($user);
    }

    /**
     * Store user privacy
     */
    #[OA\Post(path: '/api/v1/user/privacy', tags: ['User'], security: [['bearerAuth' => []]])]
    #[OA\RequestBody(
        description: 'Request object containing user ID and avatar file',
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(
                    property: 'tactile',
                    type: 'integer',
                ),
                new OA\Property(
                    property: 'nft',
                    type: 'integer',
                ),
                new OA\Property(
                    property: 'uniteverse',
                    type: 'integer',
                ),
                new OA\Property(
                    property: 'likes',
                    type: 'integer',
                ),
            ],
        )
    )]
    #[OpenApi\Responses\Success('PrivacyShow')]
    public function privacyStore(PrivacyRequest $request)
    {
        $user = auth()->user();

        $settings = $this->settings->store($user, $request->only([
            'tactile',
            'nft',
            'uniteverse',
            'likes',
        ]));

        return PrivacyShowResource::make($user);
    }

    /**
     * Show user privacy
     */
    #[OA\Get(path: '/api/v1/user/privacy', tags: ['User'], security: [['bearerAuth' => []]])]
    #[OpenApi\Responses\Success('PrivacyShow')]
    public function privacyShow()
    {
        return PrivacyShowResource::make(auth()->user());
    }

    /**
     * Old methods
     */

    /**
     * @OA\Get(
     *     path="/api/v1/users/methods/isaccount",
     *     summary="Check if account exists",
     *     tags={"User (methods)"},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="query",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="string"
     *         ),
     *         description="User Account"
     *     ),
     *
     *     @OA\Response(
     *         response="200",
     *         description="OK",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(
     *                 property="exists",
     *                 type="integer",
     *                 description="1 if account exists, 0 if not"
     *             )
     *         )
     *     )
     * )
     */
    public function isAccount(Request $request): int
    {
        $user = User::where('account', $request->id)->first();

        return $user ? 1 : 0;
    }

    /**
     * @OA\Get(
     *     path="/api/v1/users/methods/transactions",
     *     tags={"User (methods)"},
     *     summary="Retrieve user transactions",
     *     operationId="userTransactions",
     *
     *     @OA\Parameter(
     *         name="account",
     *         in="query",
     *         description="User account",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="string"
     *         )
     *     ),
     *
     *     @OA\Parameter(
     *         name="limit",
     *         in="query",
     *         description="Number of transactions per page (default: 8)",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="integer",
     *             format="int32"
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *
     *         @OA\JsonContent(ref="#/components/schemas/TransactionCollection")
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     )
     * )
     */
    public function userTransactions(UserTransactionsRequest $request): JsonResource
    {
        $transactions = Transaction::where('from', $request->account)
            ->orWhere('to', $request->account)
            ->orderBy('created_at', 'desc')
            ->paginate($request->limit ?? 8);

        return TransactionCollection::make($transactions);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/users/methods/getaccaount",
     *     tags={"User (methods)"},
     *     summary="Show user account",
     *     operationId="showAccount",
     *
     *     @OA\RequestBody(
     *         description="Request object containing account or name",
     *         required=true,
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="account", type="string"),
     *             @OA\Property(property="name", type="string"),
     *             @OA\Property(property="id", type="integer")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="status", type="string", example="done"),
     *             @OA\Property(
     *                 property="users",
     *                 ref="#/components/schemas/UserShortResource"
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     )
     * )
     * )
     */
    public function showAccount(GetAccountRequest $request)
    {
        if ($request->id) {
            $user = User::find($request->id);

            if ($user instanceof User) {
                return $this->getUserData($user);
            }
        }

        if ($request->account) {
            $user = User::where('account', $request->account)->first();

            if ($user instanceof User) {
                return $this->getUserData($user);
            }
        }

        if ($request->name) {
            $user = User::where('name', $request->name)->first();

            if ($user instanceof User) {
                return $this->getUserData($user);
            }
        }

        return ['status' => 'error'];
    }

    /**
     * private class
     */
    private function getUserData($user)
    {
        return [
            'status' => 'done',
            'users' => $user,
        ];
    }

    /**
     * @OA\Post(
     *     path="/api/v1/users/methods/get-accounts",
     *     tags={"User (methods)"},
     *     summary="Retrieve user accounts",
     *     operationId="getAccounts",
     *
     *     @OA\RequestBody(
     *         description="UserGetAccountsRequest object containing account IDs",
     *         required=true,
     *
     *         @OA\JsonContent(ref="#/components/schemas/UserGetAccountsRequest")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UserShortResource")
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     )
     * )
     *
     * @OA\Schema(
     *     schema="ErrorResponse",
     *
     *     @OA\Property(
     *         property="status",
     *         type="string",
     *         example="error"
     *     )
     * )
     */
    public function getAccounts(UserGetAccountsRequest $request): JsonResource
    {
        $users = User::whereIn('account', $request->accounts)->get();

        return UserShortResource::collection($users);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/users/methods/getparentscount",
     *     tags={"User (methods)"},
     *     summary="Get parents count",
     *     operationId="getParentsCount",
     *
     *     @OA\RequestBody(
     *         description="User account",
     *         required=true,
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="account", type="string")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="success", type="boolean", example=true),
     *                 @OA\Property(property="count", type="integer", example=5)
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=400,
     *         description="Bad request",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="error", type="string")
     *         )
     *     )
     * )
     */
    public function getParentsCount(Request $request)
    {
        if ($request->account) {
            $parents = Transaction::where([
                'to' => $request->account,
                'type' => 'registration',
            ])->get();

            $count = $parents->count();

            return response([
                'data' => [
                    'success' => true,
                    'count' => $count,
                ],
            ]);
        } else {
            return response(['error' => 'Invalid user'], 400);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/v1/users/methods/userChildren",
     *     tags={"User (methods)"},
     *     summary="Get user children",
     *     operationId="userChildren",
     *
     *     @OA\Parameter(
     *         name="account",
     *         in="query",
     *         description="User account",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="string"
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *
     *         @OA\JsonContent(
     *             ref="#/components/schemas/UserCountChildrenResource"
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Invalid input",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="error", type="string")
     *         )
     *     )
     * )
     */
    public function userChildren(AccountRequest $request)
    {
        $user = User::where('account', $request->account)->first();

        return UserCountChildrenResource::make($user);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/users/methods/userbywallet",
     *     summary="Get user by wallet",
     *     tags={"User (methods)"},
     *
     *     @OA\Parameter(
     *         name="wallet",
     *         in="query",
     *         description="User wallet",
     *
     *         @OA\Schema(
     *             type="string"
     *         )
     *     ),
     *
     *     @OA\Parameter(
     *           name="wallets[]",
     *           in="query",
     *
     *           @OA\Schema(
     *               type="array",
     *
     *               @OA\Items(
     *                   type="string",
     *                   example=""
     *               ),
     *           ),
     *           description="array of wallets"
     *      ),
     *
     *     @OA\Response(response="200", description="OK"),
     *     @OA\Response(response="404", description="User not found")
     * )
     */
    public function getUserByWallet(Request $request)
    {
        if (null !== $wallet = $request->input('wallet')) {
            $user = User::where('account', $wallet)->first();

            if ($user && $user->account !== null) {
                return response([
                    'data' => [
                        'status' => 'success',
                        'user' => $user,
                    ],
                ]);
            }
        }

        if (null !== $wallets = $request->input('wallets')) {
            return UserResourceCollection::make(User::whereIn('account', $wallets)->get());
        }

        return response([
            'error' => [
                'status' => 'error',
                'message' => 'User not found',
            ],
        ], 404);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/users/methods/get-structure-followers",
     *     tags={"User (methods)"},
     *     summary="Retrieve user data for multiple accounts",
     *     operationId="getStructureFollowers",
     *
     *     @OA\RequestBody(
     *         description="Array of user account IDs",
     *         required=true,
     *
     *         @OA\JsonContent(
     *             type="object",
     *             required={"account"},
     *
     *             @OA\Property(
     *                 property="account",
     *                 type="array",
     *
     *                 @OA\Items(
     *                     type="string",
     *                     example="0xfE53b1a1aE303EeD13AB7a9998DAD326Aac1F71f"
     *                 )
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(
     *                 property="status",
     *                 type="string",
     *                 example="done"
     *             ),
     *             @OA\Property(
     *                 property="users",
     *                 type="array",
     *
     *                 @OA\Items(ref="#/components/schemas/UserShortResource")
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     )
     * )
     */
    public function getStructureFollowers(Request $request): array
    {
        if ($request->account) {
            $users = [];

            foreach ($request->account as $accounts) {
                $user = User::where('account', $accounts)->first();

                if ($user) {
                    $users[] = $user;
                }
            }

            if (! empty($users)) {
                return [
                    'status' => 'done',
                    'users' => $users,
                ];
            }
        }

        return ['status' => 'error'];
    }

    /**
     * @OA\Get(
     *     path="/api/v1/users/methods/myfollowers",
     *     tags={"User (methods)"},
     *     summary="Get user followers list",
     *     operationId="getMyFollowers",
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(
     *                 property="status",
     *                 type="string",
     *                 example="done"
     *             ),
     *             @OA\Property(
     *                 property="users",
     *                 type="array",
     *
     *                 @OA\Items(ref="#/components/schemas/UserShortResource")
     *             )
     *         )
     *     ),
     *     security={
     *         {"bearerAuth": {}}
     *     }
     * )
     */
    public function getMyFollowers()
    {
        $users = auth()->user()->getMyFollowers();

        return [
            'status' => 'done',
            'users' => UserResourceCollection::make($users),
        ];
    }

    /**
     * @OA\Post(
     *     path="/api/v1/users/methods/islevelactive",
     *     tags={"User (methods)"},
     *     summary="Check if level is active",
     *     operationId="isLevelActive",
     *     deprecated=true,
     *
     *     @OA\RequestBody(
     *         description="Request object containing account and level information",
     *         required=true,
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="account", type="string"),
     *             @OA\Property(property="level", type="string")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="status", type="string", example="done"),
     *             @OA\Property(property="isActive", type="boolean")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     )
     * )
     */
    public function isLevelActive(Request $request): array
    {
        if ($request->account) {

            $user = User::where('account', $request->account)->first();

            if (empty($user)) {
                return ['status' => 'error'];
            }

            if (empty($user->classic)) {
                return ['status' => 'error'];
            }

            $levels = $user->classic;
            $levels = json_decode($levels, true, 512, JSON_THROW_ON_ERROR);
            $active = $levels[$request->level]['active'];

            return [
                'status' => 'done',
                'isActive' => $active,
            ];
        }

        return ['status' => 'error'];
    }

    /**
     * @OA\Post(
     *     path="/api/v1/users/methods/setlevel",
     *     tags={"User (methods)"},
     *     summary="Set level as active",
     *     operationId="setLevel",
     *     deprecated=true,
     *
     *     @OA\RequestBody(
     *         description="Request object containing account and level information",
     *         required=true,
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="account", type="string"),
     *             @OA\Property(property="level", type="string")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="status", type="string", example="done")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     )
     * )
     */
    public function setLevel(Request $request): array
    {
        if ($request->account) {

            $user = User::where('account', $request->account)->first();

            if (empty($user)) {
                return ['status' => 'error'];
            }

            if (empty($user->classic)) {
                return ['status' => 'error'];
            }

            $levels = $user->classic;
            $levels = json_decode($levels, true, 512, JSON_THROW_ON_ERROR);
            $levels[$request->level]['active'] = true;
            $levels = json_encode($levels, JSON_THROW_ON_ERROR);
            User::where('account', $request->account)->update([
                'classic' => $levels,
            ]);

            return [
                'status' => 'done',
            ];
        }

        return ['status' => 'error'];
    }

    /**
     * @OA\Post(
     *     path="/api/v1/users/methods/get-level",
     *     tags={"User (methods)"},
     *     summary="Get user level",
     *     operationId="getLevel",
     *     deprecated=true,
     *
     *     @OA\RequestBody(
     *         description="User account",
     *         required=true,
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="account", type="string")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="success", type="boolean", example=true),
     *                 @OA\Property(property="level", type="integer", example=2)
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=400,
     *         description="Bad request",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="error", type="string")
     *         )
     *     )
     * )
     */
    public function getLevel(Request $request): array
    {
        return ['status' => 'error'];
    }

    /**
     * @OA\Post(
     *     path="/api/v1/users/methods/updateEmail",
     *     tags={"User (methods)"},
     *     summary="Update user email",
     *     operationId="updateEmail",
     *
     *     @OA\RequestBody(
     *         description="User account",
     *         required=true,
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="email", type="string")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *
     *         @OA\JsonContent(
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=400,
     *         description="Bad request",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="error", type="string")
     *         )
     *     ),
     *     security={
     *         {"bearerAuth": {}}
     *     }
     * )
     */
    public function updateEmail(UpdateEmailRequest $request)
    {
        $user = auth()->user();
        $user->update([
            'email' => $request->email,
            'update_email' => true,
        ]);

        return response()->json(['status' => 'Done']);
    }
}
