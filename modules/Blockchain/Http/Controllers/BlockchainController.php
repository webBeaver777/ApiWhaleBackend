<?php

declare(strict_types=1);

namespace Modules\Blockchain\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\Request;
use Modules\Blockchain\Http\Resources\IndexBlockchainResource;
use Modules\Blockchain\Services\BlockchainService;

class BlockchainController extends BaseController
{
    private BlockchainService $service;

    public function __construct(BlockchainService $service)
    {
        $this->service = $service;
    }

    /**
     * Получение данных блокчейна для аккаунта.
     *
     * @OA\Get(
     *     path="/api/v1/blockchain/{account}",
     *     summary="Получение данных блокчейна для аккаунта",
     *     tags={"Blockchain"},
     *
     *     @OA\Parameter(
     *         name="account",
     *         in="path",
     *         description="Идентификатор аккаунта",
     *         required=true,
     *
     *         @OA\Schema(type="string")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Успешный ответ",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="is-registered", type="boolean", description="Показывает, зарегистрирован ли аккаунт"),
     *             @OA\Property(property="parent", type="string", nullable=true, description="Инвайтер аккаунта, если существует")
     *         )
     *     ),
     * )
     */
    public function index(string $account): IndexBlockchainResource
    {
        $blockchain = $this->service->index($account);

        return new IndexBlockchainResource($blockchain);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/user-sign/{account}",
     *     summary="Получить подписанные данные пользователя",
     *     tags={"Blockchain"},
     *
     *     @OA\Parameter(
     *         name="account",
     *         in="path",
     *         required=true,
     *         description="Адрес аккаунта пользователя",
     *
     *         @OA\Schema(type="string", example="0xd9Ba33d24700122C6765a1d65Eeffe74E4cbAfF9")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Успешный ответ с подписанными данными",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="nonce", type="integer", example=335177),
     *             @OA\Property(property="signature", type="string", example="0x005230f849a63a9ca7688e759d8df68d018a7b670b748f32b29fc1360931de407e2f3de2195a22f002074d0fd86e07ff2934fc3f6c1e5a1c3f2a0f419e6926531b"),
     *             @OA\Property(property="address", type="string", example="0xd9Ba33d24700122C6765a1d65Eeffe74E4cbAfF9"),
     *             @OA\Property(property="level", type="integer", example=2),
     *             @OA\Property(property="hash", type="string", example="0x836cd2de94ff0e2c93ccba9a6f116f5f0ce36500b6f516367993aaa8dcc65c00")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Пользователь не найден",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="message", type="string", example="Пользователь не найден")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=500,
     *         description="Внутренняя ошибка сервера",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="message", type="string", example="Внутренняя ошибка сервера"),
     *             @OA\Property(property="error", type="string", example="Ошибка соединения с сервисом подписи")
     *         )
     *     )
     * )
     */
    public function getSignUser(string $account)
    {
        return response()->json($this->service->getSignUser($account));
    }

    /**
     * @OA\Post(
     *     path="/api/v1/get-upliners",
     *     summary="Получить список аплайнеров для указанного адреса",
     *     description="Возвращает список вышестоящих пользователей (аплайнеров) для указанного адреса. ",
     *     operationId="getUpliners",
     *     tags={"Blockchain"},
     *
     *     @OA\RequestBody(
     *         required=true,
     *         description="Данные для поиска аплайнеров",
     *
     *         @OA\JsonContent(
     *             required={"address"},
     *
     *             @OA\Property(property="address", type="string", example="0x6Fc65827f7CA804A96294972125294FcB29F7D45"),
     *             @OA\Property(property="deep", type="integer", example=10)
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Успешный ответ",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="address", type="string", example="0x6Fc65827f7CA804A96294972125294FcB29F7D45"),
     *             @OA\Property(property="upliner", type="string", example="0x6Fc65827f7CA804A96294972125294FcB29F7D45"),
     *             @OA\Property(
     *                 property="list",
     *                 type="array",
     *
     *                 @OA\Items(
     *                     type="object",
     *
     *                     @OA\Property(property="address", type="string", example="0x6Fc65827f7CA804A96294972125294FcB29F7D45"),
     *                     @OA\Property(property="upliner", type="string", example="0x6Fc65827f7CA804A96294972125294FcB29F7D45")
     *                 )
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Адрес не найден",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="Not Found")
     *         )
     *     )
     * )
     */
    public function getUpliners(Request $request)
    {
        return response()->json($this->service->getUpliners($request));
    }
}
