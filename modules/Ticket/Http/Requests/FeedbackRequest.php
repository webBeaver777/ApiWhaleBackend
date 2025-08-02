<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FeedbackRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     *
     * @OA\Schema(
     *     schema="FeedbackRequest",
     *
     *     @OA\Property(property="feedback", type="string"),
     *     @OA\Property(property="rank", type="integer"),
     * )
     */
    public function prepareForValidation(): void
    {
        $this->merge([
            'rank' => isset($this->rank)
                ? $this->integer('rank')
                : null,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'feedback' => 'nullable|sometimes|string|max:500',
            'rank' => 'required|integer|min:1|max:5',
        ];
    }
}
