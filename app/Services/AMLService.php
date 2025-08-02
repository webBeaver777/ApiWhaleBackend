<?php

namespace App\Services;

use Illuminate\Http\JsonResponse;
use Modules\User\Models\UserVerification;

// use Illuminate\Http\Exceptions\HttpResponseException;

class AMLService
{
    private int $errorStatus = 406;

    public function callback(array $input): JsonResponse
    {
        return match ($input['type']) {
            'VERIFICATION_STATUS_CHANGED' => $this->verificationStatusChanged($input),
            'VERIFICATION_COMPLETED' => $this->verificationCompleted($input),
            default => response()->json([
                'status' => 'error',
            ], $this->errorStatus),
        };
    }

    private function verificationStatusChanged($input): JsonResponse
    {
        $verification = $this->findByVerificationId($input['verification_id']);

        if (empty($verification)) {
            return response()->json([
                'status' => 'error',
            ], $this->errorStatus);
        }

        $verification->update([
            'applicant_id' => $input['applicant_id'],
            'status' => $input['verification_status'],
        ]);

        return response()->json(['status' => 'done']);
    }

    private function verificationCompleted($input): JsonResponse
    {
        $verification = $this->findByVerificationId($input['verification_id']);

        if (empty($verification)) {
            return response()->json([
                'status' => 'error',
            ], $this->errorStatus);
        }

        $verification->update([
            'status' => $input['status'],
            'verified' => $input['verified'],
        ]);

        return response()->json(['status' => 'done']);
    }

    private function findByVerificationId($verification_id)
    {
        return UserVerification::whereVerificationId($verification_id)->first();
    }
}
