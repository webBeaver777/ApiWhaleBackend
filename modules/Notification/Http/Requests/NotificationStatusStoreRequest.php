<?php

declare(strict_types=1);

namespace Modules\Notification\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * @property int $user_id
 * @property bool $is_read
 */
class NotificationStatusStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * {@inheritDoc}
     */
    public function prepareForValidation(): void
    {
        $this->merge([
            'user_id' => $this->integer('user_id'),
            'is_read' => $this->boolean('is_read'),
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
            'user_id' => ['required', 'exists:users,id'],
            'is_read' => ['required', 'boolean'],
        ];
    }
}
