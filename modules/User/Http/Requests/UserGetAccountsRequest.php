<?php

namespace Modules\User\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserGetAccountsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     *
     * @OA\Schema(
     *     schema="UserGetAccountsRequest",
     *     required={"accounts"},
     *
     *     @OA\Property(
     *         property="accounts",
     *         type="array",
     *
     *         @OA\Items(type="string")
     *     )
     * )
     */
    public function rules()
    {
        return [
            'accounts' => 'array|max:6|required',
        ];
    }
}
