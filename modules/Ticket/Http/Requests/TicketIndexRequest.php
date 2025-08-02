<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * @property int $user_id
 * @property int $per_page
 * @property int $page
 */
class TicketIndexRequest extends FormRequest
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
            'user_id' => auth()->id(),
            'limit' => $this->integer('limit', 5),
            'page' => $this->integer('page', 1),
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
            // 'user_id' => ['required', 'exists:users,id'],
            'limit' => ['required', 'integer', 'min:1', 'max:20'],
            'page' => ['required', 'integer', 'min:1'],
        ];
    }
}
