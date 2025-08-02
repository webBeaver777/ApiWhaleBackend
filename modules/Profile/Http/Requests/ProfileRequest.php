<?php

declare(strict_types=1);

namespace Modules\Profile\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
{
    public function rules(): array
    {
        $id = auth()->id();

        return [
            'file' => 'nullable|sometimes|mimes:gif,png,heic,jpg|max:5120',
            'cover' => 'nullable|sometimes|mimes:gif,png,heic,jpg|max:5120',

            'nickname' => 'nullable|required_without_all:bio,social_links,file,cover|unique:users,nickname,'.$id.'|max:100',
            'bio' => 'nullable|required_without_all:nickname,social_links,file,cover|max:1000',
            'social_links' => 'nullable|required_without_all:nickname,bio,file,cover',
        ];
    }

    public function messages()
    {
        return [
            // 'file.mimes' => ':attribute is required',
        ];
    }
}
