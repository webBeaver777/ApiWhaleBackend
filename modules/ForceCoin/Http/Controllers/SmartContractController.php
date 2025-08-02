<?php

namespace Modules\ForceCoin\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Modules\ForceCoin\Models\SmartContract;

class SmartContractController extends BaseController
{
    public function index(): \Illuminate\Http\JsonResponse
    {
        $contracts = SmartContract::all();

        return response()->json($contracts);
    }
}
