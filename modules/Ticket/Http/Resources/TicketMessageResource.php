<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Ticket\Http\OpenApi\Schemas\TicketMessageSchema;
use Modules\Ticket\Models\TicketMessage;
use Modules\User\Http\Resources\UserResource;

/**
 * @property TicketMessage $resource
 */
#[TicketMessageSchema]
class TicketMessageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     *
     * @OA\Schema(
     *     schema="TicketMessageResource",
     *
     *     @OA\Property(property="id", type="integer", example=1),
     *     @OA\Property(property="message", type="string"),
     *     @OA\Property(property="files", type="array", @OA\Items(ref="#/components/schemas/TicketMessageAttachmentResource")),
     *     @OA\Property(property="author", ref="#/components/schemas/UserShortResource"),
     *     @OA\Property(property="created_at", type="string", format="date-time", example="2023-05-23 10:30")
     * )
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'message' => $this->resource->message,
            'files' => TicketMessageAttachmentResourceCollection::make($this->resource->attachments),
            'author' => UserResource::make($this->resource->user),
            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
        ];
    }
}
