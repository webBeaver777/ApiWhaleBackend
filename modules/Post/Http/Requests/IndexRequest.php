<?php

declare(strict_types=1);

namespace Modules\Post\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Post\Services\PostService;

/**
 * @property int|null $limit
 * @property array<array-key, int>|null $category_ids
 * @property string|null $category_topic
 */
class IndexRequest extends FormRequest
{
    public function __construct(
        private readonly PostService $service
    ) {}

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * {@inheritDoc}
     */
    public function prepareForValidation(): void
    {
        $this->merge([
            'favorite' => $this->integer('favorite', 0),
            'page' => $this->integer('page', 1),
            'limit' => $this->integer('limit', 12),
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
            // Limit
            'favorite' => ['sometimes', 'integer', 'in:0,1'],
            'limit' => ['sometimes', 'integer', 'min:1', 'max:1000'],
            'page' => ['sometimes', 'integer', 'min:1', 'max:1000'],
            // Category IDs
            'category_ids' => ['sometimes', 'array'],
            'category_ids.*' => ['required', 'integer', 'min:1'],
            // Category topic
            'category_topic' => ['sometimes', 'in:events,news'],
        ];
    }
}
