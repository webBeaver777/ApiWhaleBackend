<?php

declare(strict_types=1);

namespace Modules\Contest\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'perPage' => 'int',
        ];
    }

    public function getPerPage(): ?int
    {
        return (int) $this->input('perPage') ?: 50;
    }
}
