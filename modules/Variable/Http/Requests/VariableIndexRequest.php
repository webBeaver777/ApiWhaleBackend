<?php

declare(strict_types=1);

namespace Modules\Variable\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * @property array<int, string>|null $keys
 */
class VariableIndexRequest extends FormRequest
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
            'keys' => ['sometimes', 'array', 'max:10'],
            'keys.*' => ['required', 'string', 'max:255'],
        ];
    }
}
