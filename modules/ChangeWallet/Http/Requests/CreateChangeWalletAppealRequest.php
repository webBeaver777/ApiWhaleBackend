<?php

namespace Modules\ChangeWallet\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Ticket\Http\Rules\FileListSize;

class CreateChangeWalletAppealRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'description' => 'required|string',
            'files' => [
                'max:7',
                'array',
                new FileListSize(300),
            ],
            'files.*' => 'mimes:png,jpg,jpeg,mp4,heic,webp,pdf',
        ];
    }
}
