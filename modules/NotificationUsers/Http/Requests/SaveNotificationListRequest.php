<?php

namespace Modules\NotificationUsers\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Modules\NotificationUsers\Rules\NotificationUserRule;

class SaveNotificationListRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'notification_id' => [
                'required',
                'integer',
                new NotificationUserRule,
            ],
            'provider' => 'required|string|in:mail,app',
            'active' => 'required|boolean',
        ];
    }
}
