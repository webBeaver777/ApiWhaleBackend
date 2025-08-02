<?php

namespace Modules\Publication\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreatePublicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return string[]
     */
    public function rules(): array
    {
        return [
            'content' => 'string|required_without:image|max:1000',
            'image' => 'file|max:10240|mimes:png,jpg,mp4,jpeg,webp,pdf,gif|required_without:content',
        ];
    }
}
