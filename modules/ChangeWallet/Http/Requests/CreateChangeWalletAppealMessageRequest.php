<?php

namespace Modules\ChangeWallet\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Ticket\Http\Rules\FileListSize;

class CreateChangeWalletAppealMessageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'message' => 'required_without:files|string',
            'files' => [
                'required_without:message',
                'max:7',
                'array',
                new FileListSize(300),
            ],
            'files.*' => 'mimes:png,jpg,jpeg,mp4,heic,webp,pdf',
        ];
    }
}
