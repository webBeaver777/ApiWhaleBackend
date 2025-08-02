<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostUpdateRequest extends FormRequest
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
            'img' => 'required',
            'img_ru' => 'required',
            'name' => 'required',
            'name_ru' => 'required',
            'body' => 'required',
            'body_ru' => 'required',
            'is_favorite' => 'required|integer|in:0,1',
            'views' => 'required|integer',
            'is_archive' => 'required|boolean',
            'type' => 'required|string|in:news,events',
        ];
    }

    public function messages(): array
    {
        return [
            'is_favorite.in' => 'expected :values',
            'type.in' => 'expected :values',
        ];
    }
}
