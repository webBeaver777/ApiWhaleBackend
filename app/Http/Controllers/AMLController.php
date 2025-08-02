<?php

namespace App\Http\Controllers;

use App\Services\AMLService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AMLController
{
    private int $errorStatus = 406;

    public function __construct(
        private readonly AMLService $service,
    ) {}

    public function callback(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required',
            'request_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
            ], $this->errorStatus);
        }

        return $this->service->callback($request->all());
    }
}
