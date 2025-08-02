<?php

namespace Modules\User\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PrivacyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tactile' => 'required|integer|in:0,1,2',
            'nft' => 'required|integer|in:0,1,2',
            'uniteverse' => 'required|integer|in:0,1,2',
            'likes' => 'required|integer|in:0,1,2',
        ];
    }
}
