<?php

declare(strict_types=1);

namespace Modules\Notification\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NotificationIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation(): void
    {
        //
        /*
        $this->merge([
            'user_id' => $this->integer('user_id'),
        ]);
        */
    }

    public function rules(): array
    {
        return [];
    }
}
