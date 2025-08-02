<?php

namespace Modules\SmartContract\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\JsonResponse;
use Modules\OpenApi\Attributes as OpenApi;
use Modules\SmartContract\Models\SmartContract;
use OpenApi\Attributes as OA;

class SmartContractController extends BaseController
{
    #[OA\Get(path: '/api/v1/smart-contract', tags: ['SmartContracts'])]
    #[OpenApi\Responses\Success('SmartContractCollection')]
    #[OpenApi\Responses\Unauthorized]
    public function index(): JsonResponse
    {
        $contracts = SmartContract::all();

        $allContract = [];
        foreach ($contracts as $contract) {
            $title = $contract->title;
            $text = $contract->label;
            $contract = $contract->contract_code;

            if (! isset($allContract[$title])) {
                $allContract[$title] = [
                    'title' => $title,
                    'items' => [],
                ];
            }

            $allContract[$title]['items'][] = [
                'text' => $text,
                'contract' => $contract,
            ];
        }

        return response()->json($allContract);
    }
}
