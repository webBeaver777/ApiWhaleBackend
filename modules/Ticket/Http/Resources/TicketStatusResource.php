<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Ticket\Http\OpenApi\Schemas\TicketStatusSchema;
use Modules\Ticket\Models\TicketStatus;

/**
 * @property TicketStatus $resource
 */
#[TicketStatusSchema]
class TicketStatusResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     *
     * @OA\Schema(
     *     schema="TicketStatusResource",
     *     title="Ticket Status Resource",
     *
     *     @OA\Property(
     *         property="id",
     *         type="integer",
     *         description="Ticket ID"
     *     ),
     *     @OA\Property(
     *         property="title",
     *         type="array",
     *         description="Title",
     *
     *         @OA\Items(
     *              type="string",
     *              example="123"
     *         ),
     *     ),
     * )
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'title' => [
                'en' => $this->resource->title_en,
                'ru' => $this->resource->title_ru,
                'cn' => $this->resource->title_ch,
            ],
            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
        ];
    }
}
