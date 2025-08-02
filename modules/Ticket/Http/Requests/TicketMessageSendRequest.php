<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Ticket\Http\Rules\FileListSize;

/**
 * @property int $per_page
 * @property int $page
 *
 * @OA\Schema(
 *     schema="TicketMessageSendRequest",
 *
 *     @OA\Property(property="message", type="string"),
 *     @OA\Property(property="files", type="array", @OA\Items(type="string", format="binary", description="File data")),
 * )
 */
class TicketMessageSendRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'message' => 'required_without:files|min:1',
            'files' => [
                'required_without:message',
                'max:7',
                'array',
                new FileListSize(300),
            ],
            'files.*' => 'mimes:png,jpg,mp4,heic,webp,pdf',
        ];
    }
}
