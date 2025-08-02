<?php

namespace Modules\User\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Modules\User\DTO\IndexDTOInterface;

class IndexRequest extends FormRequest implements IndexDTOInterface
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'per_page' => 'nullable|integer',
            'name' => 'nullable|string',
        ];
    }

    public function getPerPage(): ?int
    {
        return (int) $this->input('per_page') ?: 15;
    }

    public function getName(): ?string
    {
        return $this->input('name');
    }
}
