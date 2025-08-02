<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Ticket\Http\OpenApi\Schemas\TicketMessageAttachmentSchema;
use Modules\Ticket\Models\TicketMessageAttachment;

/**
 * @property TicketMessageAttachment $resource
 *
 * @OA\Schema(
 *     schema="TicketMessageAttachmentResource",
 *
 *     @OA\Property(property="file", type="string")
 * )
 */
#[TicketMessageAttachmentSchema]
class TicketMessageAttachmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'file' => config('filesystems.disks.do.url').'/'.$this->resource->path,
        ];
    }
}
