<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Ticket\Http\Rules\FileListSize;

class CreateTicketRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     *
     * @OA\Schema(
     *     schema="CreateTicketRequest",
     *     required={"topic_id", "custom_topic", "incident_date", "message", "email", "files"},
     *
     *     @OA\Property(property="topic_id", type="integer"),
     *     @OA\Property(property="custom_topic", type="string", maxLength=50),
     *     @OA\Property(property="incident_date", type="string", format="date"),
     *     @OA\Property(property="message", type="string", minLength=10),
     *     @OA\Property(property="email", type="string", format="email"),
     *     @OA\Property(property="files", type="array", maxItems=7, @OA\Items(type="string", format="binary", description="Supported file types: png, jpg, mp4, jpeg, heic, webp, pdf"))
     * )
     */
    public function rules()
    {
        return [
            'topic_id' => 'required_without:custom_topic|prohibits:custom_topic|integer|exists:topics,id',
            'custom_topic' => 'required_without:topic_id|prohibits:topic_id|string|max:50',
            'incident_date' => 'date',
            'message' => 'required|min:10',
            'email' => 'email',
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
