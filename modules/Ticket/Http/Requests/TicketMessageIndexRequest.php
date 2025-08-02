<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * @property int $per_page
 * @property int $page
 */
class TicketMessageIndexRequest extends FormRequest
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
            'per_page' => $this->integer('per_page', 20),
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
            'per_page' => ['required', 'integer', 'min:1', 'max:20'],
            'page' => ['required', 'integer', 'min:1'],
        ];
    }
}
