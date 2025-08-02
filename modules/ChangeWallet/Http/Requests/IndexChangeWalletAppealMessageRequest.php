<?php

namespace Modules\ChangeWallet\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class IndexChangeWalletAppealMessageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * {@inheritDoc}
     */
    public function prepareForValidation(): void
    {
        $this->merge([
            'per_page' => $this->integer('per_page', 20),
            'page' => $this->integer('page', 1),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'per_page' => ['required', 'integer', 'min:1', 'max:20'],
            'page' => ['required', 'integer', 'min:1'],
        ];
    }
}
