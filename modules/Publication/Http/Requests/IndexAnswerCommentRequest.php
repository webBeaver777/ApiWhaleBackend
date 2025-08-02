<?php

namespace Modules\Publication\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IndexAnswerCommentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'limit' => $this->integer('limit', 10),
        ]);
    }

    /**
     * @return string[]
     */
    public function rules(): array
    {
        return [
            'limit' => 'integer|min:1',
        ];
    }
}
