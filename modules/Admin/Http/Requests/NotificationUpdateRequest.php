<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NotificationUpdateRequest extends FormRequest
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
            'title' => 'required|array',
            'title.*.language' => 'required|in:ru,en',
            'title.*.text' => 'required|max:255|string',
            'title.*.field' => 'required|string',

            'content' => 'required|array',
            'content.*.language' => 'required|in:ru,en',
            'content.*.text' => 'required|string',
            'content.*.field' => 'required|string',

            'type' => 'required',
        ];
    }
}
