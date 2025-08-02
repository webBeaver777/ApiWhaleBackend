<?php

declare(strict_types=1);

namespace Modules\Blockchain\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Modules\User\Models\User;

class BlockchainService
{
    /**
     * Получение данных блокчейна для указанного аккаунта.
     *
     * @param  string  $account  Идентификатор аккаунта
     * @return array{is-registered: bool, parent: string|null} Ассоциативный массив с данными о регистрации и инвайтере
     */
    public function index(string $account): array
    {
        $accountData = User::query()
            ->select('parent')
            ->where('account', $account)
            ->first();

        return [
            'is-registered' => (bool) $accountData,
            'parent' => $accountData->parent ?? null,
        ];
    }

    public function getUpliners(Request $request)
    {
        // Валидация входных данных
        $validated = $request->validate([
            'address' => 'required|string',
            'deep' => 'nullable|integer|min:0',
        ]);

        $address = $validated['address'];
        $deep = $validated['deep'] ?? 10; // По умолчанию 10 уровней

        // Получаем данные самого аккаунта
        $account = User::where('account', $address)->first();

        if (! $account) {
            abort(404, 'Not Found');
        }

        $upliners = collect();
        $currentParent = $account->parent;
        $visited = [];
        $count = 0;

        while ($currentParent) {
            if (isset($visited[$currentParent])) {
                break;
            }

            $parentAccount = User::where('account', $currentParent)->first();

            if (! $parentAccount) {
                break;
            }

            $upliners->push([
                'address' => $parentAccount->account,
                'upliner' => $parentAccount->parent,
            ]);

            $visited[$currentParent] = true;
            $currentParent = $parentAccount->parent;
            $count++;

            if ($deep !== 0 && $count >= $deep) {
                break;
            }
        }

        return [
            'address' => $account->account,
            'upliner' => $account->parent,
            'list' => $upliners->all(),
        ];
    }

    public function getSignUser(string $account): array
    {
        $postData = [
            'address' => $account,
            'level' => 2,
            'hash' => 'qwerty',
        ];

        $url = config('services.sign_service.url').'/sign';

        try {
            $response = Http::post($url, $postData);

            if ($response->failed()) {
                return [
                    'message' => 'Ошибка при обращении к сервису подписи',
                    'error' => $response->json(),
                ];
            }

            // Возвращаем данные от сервиса подписи, дополненные transaction_hash
            return array_merge($response->json(), [
                'hash' => Str::random(140),
            ]);
        } catch (\Exception $e) {
            return [
                'message' => 'Внутренняя ошибка сервера',
                'error' => $e->getMessage(),
            ];
        }
    }
}
