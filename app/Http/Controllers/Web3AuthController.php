<?php

namespace App\Http\Controllers;

use App\Http\Requests\VerifyTokenRequest;
use App\Http\Resources\UnAuthResource;
use App\Http\Resources\User\MetamaskMessageResource;
use App\Http\Resources\User\TokenResource;
use App\Models\User;
use Elliptic\EC;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use kornrunner\Keccak;

class Web3AuthController extends Controller
{
    /**
     * Get authentication message for Metamask.
     *
     * @OA\Get(
     *     path="/api/v1/users/auth/message",
     *     tags={"User authentication"},
     *     summary="Get authentication message for Metamask",
     *     operationId="getMessage",
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(
     *                 property="message",
     *                 type="string",
     *                 example="Sign this message to confirm you own this wallet address. This action will not cost any gas fees.\n\nNonce: abc123"
     *             )
     *         )
     *     )
     * )
     */
    public function message(): JsonResource
    {
        $nonce = Str::random();
        $message = "Sign this message to confirm you own this wallet address. This action will not cost any gas fees.\n\nNonce: ".$nonce;

        return MetamaskMessageResource::make($message);
    }

    /**
     * Verify authentication token.
     *
     * @OA\Post(
     *     path="/api/v1/users/auth/verify",
     *     tags={"User authentication"},
     *     summary="Verify authentication token",
     *     operationId="verifyToken",
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(
     *                 property="message",
     *                 type="string",
     *                 description="The message to verify",
     *                 example="Sign this message to confirm you own this wallet address. This action will not cost any gas fees.\n\nNonce: abc123"
     *             ),
     *             @OA\Property(
     *                 property="signature",
     *                 type="string",
     *                 description="The signature of the message",
     *                 example="0x123456789abcdef..."
     *             ),
     *             @OA\Property(
     *                 property="address",
     *                 type="string",
     *                 description="The wallet address",
     *                 example="0xabcde..."
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful verification",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(
     *                 property="token",
     *                 type="string",
     *                 description="The authentication token",
     *                 example="eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9"
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(
     *                 property="error",
     *                 type="integer",
     *                 description="Unauthorized",
     *                 example=1
     *             )
     *         )
     *     )
     * )
     */
    public function verify(VerifyTokenRequest $request): JsonResource
    {
        $result = $this->verifySignature($request->input('message'), $request->input('signature'), $request->input('address'));

        if ($result) {

            $user = User::whereAccount($request->input('address'))->first();

            if (empty($user)) {
                return UnAuthResource::make(1);
            }

            $token = Hash::make(Str::random(32));
            $user->update(['remember_token' => $token]);

            return TokenResource::make($token);
        }

        return UnAuthResource::make(1);
    }

    private function verifySignature(string $message, string $signature, string $address): bool
    {
        if (app()->environment('testing')) {
            return $signature === $address;
        }

        $hash = Keccak::hash(sprintf("\x19Ethereum Signed Message:\n%s%s", strlen($message), $message), 256);
        $sign = [
            'r' => substr($signature, 2, 64),
            's' => substr($signature, 66, 64),
        ];
        $recid = ord(hex2bin(substr($signature, 130, 2))) - 27;

        if ($recid != ($recid & 1)) {
            return false;
        }

        $pubkey = (new EC('secp256k1'))->recoverPubKey($hash, $sign, $recid);
        $derived_address = '0x'.substr(Keccak::hash(substr(hex2bin($pubkey->encode('hex')), 1), 256), 24);

        return Str::lower($address) === $derived_address;
    }
}
