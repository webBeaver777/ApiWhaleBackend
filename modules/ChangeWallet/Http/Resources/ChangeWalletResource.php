<?php

declare(strict_types=1);

namespace Modules\ChangeWallet\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Validation\ValidationException;
use Modules\ChangeWallet\Enums\Status;
use Modules\ChangeWallet\Support\Helpers\AMLBotHelper;
use Modules\ChangeWallet\Support\Helpers\ChangeWalletHelper;

class ChangeWalletResource extends JsonResource
{
    /**
     * @throws ValidationException
     */
    public function toArray(Request $request): array
    {
        if (empty($this->resource) || empty($this->resource->status)) {
            return [
                'status' => 'None',
                'data' => [],
            ];
        }

        $data = [
            'new_account' => ChangeWalletHelper::hideWalletSymbols($this->resource->new_account),
            'mode' => null,
        ];

        if (
            in_array($this->resource->status->name, [
                Status::Verification->value,
                Status::Waiting->value,
            ], true)
        ) {
            $mode = $request->get('mode');
            if (! $this->resource->on_verification && ! $this->resource->is_verified && $mode) {
                $formReq = AMLBotHelper::formRequest(auth()->user(), $mode);
                $data['link'] = $formReq->url;
                $data['mode'] = $formReq->mode;
            }
        }

        return [
            'status' => $this->resource->status->name,
            'data' => $data,
        ];
    }
}
