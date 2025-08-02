<?php

declare(strict_types=1);

namespace Modules\Notification\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property string $title
 * @property string $content
 * @property array $listeners
 * @property mixed $event
 */
class PushRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'event' => 'nullable|string',
            'title' => 'required|string|min:3',
            'content' => 'required|string|min:3',
            'listeners' => 'required|array',
            'listeners.*' => 'integer',
        ];
    }
}
